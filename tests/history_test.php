<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tests for the saved prompts, the remembered form values and the privacy provider.
 *
 * @package    block_aipromptgen
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_aipromptgen;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\writer;
use block_aipromptgen\privacy\provider;

/**
 * Tests for the saved prompts, the remembered form values and the privacy provider.
 *
 * @package    block_aipromptgen
 * @covers     \block_aipromptgen\history
 * @covers     \block_aipromptgen\privacy\provider
 * @covers     \block_aipromptgen\task\cleanup_history
 */
final class history_test extends \core_privacy\tests\provider_testcase {
    /**
     * A saved prompt can be read back, and only by its owner.
     */
    public function test_add_and_get(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $id = history::add($course->id, 'openai', 'Prompt text', 'Response text');
        $this->assertNotNull($id);
        $this->assertSame('Response text', history::get($id, $course->id)->response);
        $this->assertCount(1, history::get_for_user($course->id));

        $this->setUser($other);
        $this->assertNull(history::get($id, $course->id));
        $this->assertCount(0, history::get_for_user($course->id));
    }

    /**
     * Empty prompts and responses are not saved, and nothing is saved when the setting is off.
     */
    public function test_nothing_to_save(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_user());

        $this->assertNull(history::add($course->id, 'openai', ' ', 'Response'));
        $this->assertNull(history::add($course->id, 'openai', 'Prompt', ''));

        set_config('history_enabled', 0, 'block_aipromptgen');
        $this->assertFalse(history::enabled());
        $this->assertNull(history::add($course->id, 'openai', 'Prompt', 'Response'));
    }

    /**
     * Only the newest 50 prompts of a course are kept.
     */
    public function test_limit_per_course(): void {
        global $DB;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        for ($i = 1; $i <= history::MAX_PER_COURSE + 3; $i++) {
            history::add($course->id, 'openai', 'Prompt ' . $i, 'Response ' . $i);
        }
        $this->assertSame(history::MAX_PER_COURSE, $DB->count_records(history::TABLE, ['userid' => $user->id]));
        $this->assertSame('Prompt ' . (history::MAX_PER_COURSE + 3), history::get_for_user($course->id)[0]->prompt);
    }

    /**
     * A prompt can be deleted, and all prompts of a course can be cleared.
     */
    public function test_delete_and_clear(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $other = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_user());

        $first = history::add($course->id, 'openai', 'One', 'Response');
        history::add($course->id, 'openai', 'Two', 'Response');
        history::add($other->id, 'openai', 'Three', 'Response');

        history::delete($first, $course->id);
        $this->assertCount(1, history::get_for_user($course->id));
        history::clear($course->id);
        $this->assertCount(0, history::get_for_user($course->id));
        $this->assertCount(1, history::get_for_user($other->id));
    }

    /**
     * Expired prompts are deleted by the scheduled task; 0 days keeps everything.
     */
    public function test_purge_expired(): void {
        global $DB;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_user());

        $old = history::add($course->id, 'openai', 'Old', 'Response');
        $new = history::add($course->id, 'openai', 'New', 'Response');
        $DB->set_field(history::TABLE, 'timecreated', time() - 100 * DAYSECS, ['id' => $old]);

        set_config('history_days', 0, 'block_aipromptgen');
        $this->assertSame(0, history::purge_expired());

        set_config('history_days', 90, 'block_aipromptgen');
        $this->assertSame(1, history::purge_expired());
        $this->assertFalse($DB->record_exists(history::TABLE, ['id' => $old]));
        $this->assertTrue($DB->record_exists(history::TABLE, ['id' => $new]));
    }

    /**
     * Form values are remembered per course, only for the allowed fields.
     */
    public function test_remember_fields(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());

        history::remember(5, ['agerange' => '12', 'language' => 'German', 'topic' => 'Secret', 'purpose' => ['x']]);
        $values = history::get_remembered(5);
        $this->assertSame(['agerange' => '12', 'language' => 'German'], $values);
        $this->assertSame([], history::get_remembered(6));
    }

    /**
     * Only the latest courses are remembered.
     */
    public function test_remember_course_limit(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());

        for ($i = 1; $i <= history::MAX_REMEMBERED_COURSES + 2; $i++) {
            history::remember($i, ['agerange' => (string)$i]);
        }
        $this->assertCount(history::MAX_REMEMBERED_COURSES, history::get_all_remembered());
        $this->assertSame([], history::get_remembered(1));
        $this->assertSame('32', history::get_remembered(history::MAX_REMEMBERED_COURSES + 2)['agerange']);
    }

    /**
     * The privacy metadata describes the table and the preference.
     */
    public function test_metadata(): void {
        $collection = provider::get_metadata(new collection('block_aipromptgen'));
        $this->assertNotEmpty($collection->get_collection());
    }

    /**
     * Export and delete cover the saved prompts and the remembered values of the user only.
     */
    public function test_privacy_export_and_delete(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $context = \context_course::instance($course->id);

        $this->setUser($user);
        history::add($course->id, 'openai', 'My prompt', 'My response');
        history::remember($course->id, ['agerange' => '14']);
        $this->setUser($other);
        history::add($course->id, 'openai', 'Other prompt', 'Other response');

        $contextlist = provider::get_contexts_for_userid($user->id);
        $this->assertContainsEquals($context->id, $contextlist->get_contextids());

        $approved = new approved_contextlist($user, 'block_aipromptgen', [$context->id]);
        provider::export_user_data($approved);
        $this->assertTrue(writer::with_context($context)->has_any_data());

        provider::delete_data_for_user($approved);
        $this->setUser($user);
        $this->assertCount(0, history::get_for_user($course->id));
        $this->setUser($other);
        $this->assertCount(1, history::get_for_user($course->id));
    }
}
