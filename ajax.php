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
 * Saved prompts (history) and remembered form values: AJAX actions of the prompt page.
 *
 * @package    block_aipromptgen
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('AJAX_SCRIPT', true);

require_once(__DIR__ . '/../../config.php');

$courseid = required_param('courseid', PARAM_INT);
$action = required_param('action', PARAM_ALPHA);

require_login($courseid);
require_sesskey();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    throw new \moodle_exception('invalidrequest', 'error');
}
require_capability('block/aipromptgen:manage', context_course::instance($courseid));

use block_aipromptgen\history;

$preview = function (string $text, int $length): string {
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    return \core_text::strlen($text) > $length ? \core_text::substr($text, 0, $length) . '...' : $text;
};

switch ($action) {
    case 'savefields':
        $values = json_decode(required_param('fields', PARAM_RAW), true);
        if (is_array($values)) {
            history::remember($courseid, $values);
        }
        $result = ['ok' => true];
        break;
    case 'list':
        $items = [];
        foreach (history::get_for_user($courseid) as $record) {
            $items[] = [
                'id' => (int)$record->id,
                'provider' => $record->provider,
                'time' => userdate($record->timecreated, get_string('strftimedatetimeshort', 'langconfig')),
                'prompt' => $preview($record->prompt, 120),
            ];
        }
        $result = ['enabled' => history::enabled(), 'items' => $items];
        break;
    case 'get':
        $record = history::get(required_param('id', PARAM_INT), $courseid);
        if (!$record) {
            throw new \moodle_exception('invalidrecord', 'error');
        }
        $result = ['prompt' => $record->prompt, 'response' => $record->response];
        break;
    case 'delete':
        history::delete(required_param('id', PARAM_INT), $courseid);
        $result = ['ok' => true];
        break;
    case 'clear':
        history::clear($courseid);
        $result = ['ok' => true];
        break;
    default:
        throw new \moodle_exception('invalidparameter', 'debug');
}

echo json_encode($result);
