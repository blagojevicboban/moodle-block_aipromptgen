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
 * Tests for the prompt templates and their admin setting.
 *
 * @package    block_aipromptgen
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_aipromptgen;

/**
 * Tests for the prompt templates and their admin setting.
 *
 * @package    block_aipromptgen
 * @covers     \block_aipromptgen\admin_setting_templates
 * @covers     \block_aipromptgen\helper::get_templates
 */
final class templates_test extends \advanced_testcase {
    /**
     * The admin setting classes are not loaded in unit tests.
     */
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        require_once($CFG->libdir . '/adminlib.php');
    }

    /**
     * The built-in templates have a title and a prompt, and none is empty.
     */
    public function test_default_templates(): void {
        $this->resetAfterTest();
        $templates = helper::get_templates();
        $this->assertGreaterThanOrEqual(9, count($templates));
        foreach ($templates as $template) {
            $this->assertNotSame('', trim($template->title));
            $this->assertNotSame('', trim($template->prompt));
            $this->assertStringNotContainsString('[[', $template->title);
        }
    }

    /**
     * A configured JSON array replaces the built-in templates.
     */
    public function test_configured_templates(): void {
        $this->resetAfterTest();
        set_config('templates', json_encode([['title' => 'Mine', 'prompt' => 'Do {topic}']]), 'block_aipromptgen');
        $templates = helper::get_templates();
        $this->assertCount(1, $templates);
        $this->assertSame('Mine', $templates[0]->title);
    }

    /**
     * Data for the validation test.
     *
     * @return array[] Value and whether it is valid.
     */
    public static function validation_provider(): array {
        return [
            'empty' => ['', true],
            'valid' => ['[{"title":"A","prompt":"B {topic}"}]', true],
            'not json' => ['[{"title":', false],
            'object not array' => ['{"title":"A","prompt":"B"}', false],
            'empty array' => ['[]', false],
            'missing prompt' => ['[{"title":"A"}]', false],
            'blank title' => ['[{"title":" ","prompt":"B"}]', false],
            'title not a string' => ['[{"title":1,"prompt":"B"}]', false],
            'second is invalid' => ['[{"title":"A","prompt":"B"},{"prompt":"C"}]', false],
        ];
    }

    /**
     * The admin setting accepts only valid template JSON.
     *
     * @dataProvider validation_provider
     * @param string $value The submitted value.
     * @param bool $valid Whether it should be accepted.
     */
    public function test_setting_validation(string $value, bool $valid): void {
        $setting = new admin_setting_templates('block_aipromptgen/templates', 'Templates', 'Description', '');
        $result = $setting->validate($value);
        if ($valid) {
            $this->assertTrue($result);
        } else {
            $this->assertIsString($result);
            $this->assertNotSame('', $result);
        }
    }
}
