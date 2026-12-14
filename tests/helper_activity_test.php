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
 * Tests for turning an AI response into a course activity.
 *
 * @package    block_aipromptgen
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_aipromptgen;

/**
 * Tests for turning an AI response into a course activity.
 *
 * @package    block_aipromptgen
 * @covers     \block_aipromptgen\helper
 */
final class helper_activity_test extends \advanced_testcase {
    /**
     * A course with a teacher who is logged in.
     *
     * @return \stdClass The course.
     */
    private function course_with_teacher(): \stdClass {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course(['numsections' => 2]);
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->setUser($teacher);
        return $course;
    }

    /**
     * A Page is created hidden, in the chosen section, with cleaned HTML.
     */
    public function test_creates_hidden_page(): void {
        global $DB;
        $course = $this->course_with_teacher();
        $cmid = helper::create_activity($course, 'page', 2, 'Lesson one', '<h2>Plan</h2><script>alert(1)</script><p>Text</p>');

        $cm = get_coursemodule_from_id('page', $cmid, $course->id, false, MUST_EXIST);
        $this->assertEquals(0, $cm->visible);
        $this->assertEquals(2, get_fast_modinfo($course)->get_cm($cmid)->sectionnum);
        $this->assertSame('Lesson one', $cm->name);
        $content = $DB->get_field('page', 'content', ['id' => $cm->instance]);
        $this->assertStringContainsString('<h2>Plan</h2>', $content);
        $this->assertStringNotContainsString('script', $content);
    }

    /**
     * A Label keeps the response in its text, and a missing section is created.
     */
    public function test_creates_label_and_missing_section(): void {
        global $DB;
        $course = $this->course_with_teacher();
        $cmid = helper::create_activity($course, 'label', 4, 'Intro', '<p>Hello</p>');

        $cm = get_coursemodule_from_id('label', $cmid, $course->id, false, MUST_EXIST);
        $this->assertEquals(4, get_fast_modinfo($course)->get_cm($cmid)->sectionnum);
        $this->assertStringContainsString('Hello', $DB->get_field('label', 'intro', ['id' => $cm->instance]));
    }

    /**
     * Only Page and Label are allowed.
     */
    public function test_rejects_other_types(): void {
        $course = $this->course_with_teacher();
        $this->expectException(\moodle_exception::class);
        helper::create_activity($course, 'forum', 1, 'Forum', '<p>x</p>');
    }

    /**
     * A name and content are required.
     */
    public function test_rejects_empty_content(): void {
        $course = $this->course_with_teacher();
        $this->expectException(\moodle_exception::class);
        helper::create_activity($course, 'page', 1, 'Empty', '<script>x</script>');
    }

    /**
     * A student cannot add activities.
     */
    public function test_student_is_refused(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($student);
        $this->expectException(\moodle_exception::class);
        helper::create_activity($course, 'page', 1, 'Nope', '<p>x</p>');
    }

    /**
     * The section list has one option per section, numbered from 0.
     */
    public function test_section_options(): void {
        $course = $this->course_with_teacher();
        $options = helper::get_section_options($course);
        $this->assertCount(3, $options);
        $this->assertSame([0, 1, 2], array_column($options, 'value'));
    }
}
