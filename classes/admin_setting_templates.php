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
 * Admin setting for the predefined prompt templates (JSON), checked when it is saved.
 *
 * @package    block_aipromptgen
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_aipromptgen;

/**
 * Textarea setting that accepts an empty value or a JSON array of objects with a "title" and a "prompt".
 *
 * @package    block_aipromptgen
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class admin_setting_templates extends \admin_setting_configtextarea {
    /**
     * Check the JSON.
     *
     * @param string $data The submitted value.
     * @return true|string True when valid, otherwise the error message.
     */
    public function validate($data) {
        $result = parent::validate($data);
        if ($result !== true) {
            return $result;
        }
        $data = trim((string)$data);
        if ($data === '') {
            return true;
        }
        $templates = json_decode($data);
        if (!is_array($templates) || !$templates) {
            return get_string('setting:templates_invalid', 'block_aipromptgen', json_last_error_msg());
        }
        foreach ($templates as $i => $template) {
            $valid = is_object($template) && isset($template->title, $template->prompt)
                && is_string($template->title) && trim($template->title) !== ''
                && is_string($template->prompt) && trim($template->prompt) !== '';
            if (!$valid) {
                return get_string('setting:templates_invalid', 'block_aipromptgen', '#' . ($i + 1));
            }
        }
        return true;
    }
}
