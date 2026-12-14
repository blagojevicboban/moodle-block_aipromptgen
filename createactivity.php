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
 * Create a hidden Page or Label from an AI response (called from the response dialog).
 *
 * @package    block_aipromptgen
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('AJAX_SCRIPT', true);

require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');

$courseid = required_param('courseid', PARAM_INT);
$type = required_param('type', PARAM_ALPHA);
$sectionnum = required_param('section', PARAM_INT);
$name = required_param('name', PARAM_TEXT);
$content = required_param('content', PARAM_RAW);

require_login($courseid);
require_sesskey();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    throw new \moodle_exception('invalidrequest', 'error');
}
$context = context_course::instance($courseid);
require_capability('block/aipromptgen:manage', $context);
require_capability('moodle/course:manageactivities', $context);

$course = get_course($courseid);
$id = \block_aipromptgen\helper::create_activity($course, $type, $sectionnum, $name, $content);

$cm = get_coursemodule_from_id($type, $id, $courseid, false, MUST_EXIST);
echo json_encode([
    'cmid' => (int)$cm->id,
    'name' => format_string($cm->name),
    'url' => (new moodle_url('/mod/' . $type . '/view.php', ['id' => $cm->id]))->out(false),
]);
