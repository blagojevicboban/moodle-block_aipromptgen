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
 * Saved prompts (history) and remembered form values of a teacher.
 *
 * @package    block_aipromptgen
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_aipromptgen;

/**
 * Saved prompts with their responses, and the form values remembered per course.
 *
 * @package    block_aipromptgen
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class history {
    /** @var string Table with the saved prompts. */
    public const TABLE = 'block_aipromptgen_history';

    /** @var string User preference with the remembered form values. */
    public const FIELDS_PREFERENCE = 'block_aipromptgen_fields';

    /** @var int Saved prompts kept per user and course. */
    public const MAX_PER_COURSE = 50;

    /** @var int Longest saved prompt, in characters. */
    public const MAX_PROMPT = 20000;

    /** @var int Longest saved response, in characters. */
    public const MAX_RESPONSE = 100000;

    /** @var int Courses whose form values are remembered per user. */
    public const MAX_REMEMBERED_COURSES = 30;

    /** @var string[] Form fields that are remembered (not the topic, lesson or outcomes: they change every time). */
    public const REMEMBERED_FIELDS = ['agerange', 'classtype', 'lessoncount', 'lessonduration', 'language', 'purpose', 'audience'];

    /**
     * Whether prompts are saved (the admin setting; on when it was never saved).
     *
     * @return bool
     */
    public static function enabled(): bool {
        $value = get_config('block_aipromptgen', 'history_enabled');
        return $value === false ? true : (bool)$value;
    }

    /**
     * Days a saved prompt is kept; 0 keeps them until the user deletes them.
     *
     * @return int
     */
    public static function retention_days(): int {
        $value = get_config('block_aipromptgen', 'history_days');
        return $value === false || $value === '' ? 90 : max(0, (int)$value);
    }

    /**
     * Save a prompt and its response for the current user, keeping only the newest ones.
     *
     * @param int $courseid The course.
     * @param string $provider The AI provider used.
     * @param string $prompt The prompt that was sent.
     * @param string $response The response text.
     * @return int|null The record id, or null when saving is off or there is nothing to save.
     */
    public static function add(int $courseid, string $provider, string $prompt, string $response): ?int {
        global $DB, $USER;
        if (!self::enabled() || trim($prompt) === '' || trim($response) === '') {
            return null;
        }
        $id = $DB->insert_record(self::TABLE, (object)[
            'userid' => $USER->id,
            'courseid' => $courseid,
            'provider' => \core_text::substr($provider, 0, 20),
            'prompt' => \core_text::substr($prompt, 0, self::MAX_PROMPT),
            'response' => \core_text::substr($response, 0, self::MAX_RESPONSE),
            'timecreated' => time(),
        ]);
        $old = array_keys($DB->get_records_select(
            self::TABLE,
            'userid = ? AND courseid = ?',
            [$USER->id, $courseid],
            'timecreated DESC, id DESC',
            'id'
        ));
        if (count($old) > self::MAX_PER_COURSE) {
            [$insql, $params] = $DB->get_in_or_equal(array_slice($old, self::MAX_PER_COURSE));
            $DB->delete_records_select(self::TABLE, 'id ' . $insql, $params);
        }
        return (int)$id;
    }

    /**
     * The current user's saved prompts of a course, newest first.
     *
     * @param int $courseid The course.
     * @return \stdClass[] Records with id, provider, prompt, response and timecreated.
     */
    public static function get_for_user(int $courseid): array {
        global $DB, $USER;
        return array_values($DB->get_records(
            self::TABLE,
            ['userid' => $USER->id, 'courseid' => $courseid],
            'timecreated DESC, id DESC',
            'id, provider, prompt, response, timecreated',
            0,
            self::MAX_PER_COURSE
        ));
    }

    /**
     * One saved prompt of the current user.
     *
     * @param int $id The record id.
     * @param int $courseid The course it must belong to.
     * @return \stdClass|null
     */
    public static function get(int $id, int $courseid): ?\stdClass {
        global $DB, $USER;
        $record = $DB->get_record(self::TABLE, ['id' => $id, 'userid' => $USER->id, 'courseid' => $courseid]);
        return $record ?: null;
    }

    /**
     * Delete one saved prompt of the current user.
     *
     * @param int $id The record id.
     * @param int $courseid The course it must belong to.
     */
    public static function delete(int $id, int $courseid): void {
        global $DB, $USER;
        $DB->delete_records(self::TABLE, ['id' => $id, 'userid' => $USER->id, 'courseid' => $courseid]);
    }

    /**
     * Delete all saved prompts of the current user in a course.
     *
     * @param int $courseid The course.
     */
    public static function clear(int $courseid): void {
        global $DB, $USER;
        $DB->delete_records(self::TABLE, ['userid' => $USER->id, 'courseid' => $courseid]);
    }

    /**
     * Delete saved prompts older than the retention period.
     *
     * @return int Number of records deleted.
     */
    public static function purge_expired(): int {
        global $DB;
        $days = self::retention_days();
        if ($days <= 0) {
            return 0;
        }
        $cutoff = time() - $days * DAYSECS;
        $count = $DB->count_records_select(self::TABLE, 'timecreated < ?', [$cutoff]);
        $DB->delete_records_select(self::TABLE, 'timecreated < ?', [$cutoff]);
        return $count;
    }

    /**
     * The remembered form values of every course, as stored.
     *
     * @param int|null $userid The user; the current user when null.
     * @return array Course id => [field => value].
     */
    public static function get_all_remembered(?int $userid = null): array {
        $json = get_user_preferences(self::FIELDS_PREFERENCE, '', $userid);
        $data = $json === '' ? [] : json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    /**
     * The form values the current user used last in a course.
     *
     * @param int $courseid The course.
     * @return string[] Field => value, only for the remembered fields.
     */
    public static function get_remembered(int $courseid): array {
        $all = self::get_all_remembered();
        $values = $all[$courseid] ?? [];
        return is_array($values) ? array_intersect_key($values, array_flip(self::REMEMBERED_FIELDS)) : [];
    }

    /**
     * Remember the form values of the current user in a course.
     *
     * @param int $courseid The course.
     * @param array $values Field => value; other fields are ignored.
     */
    public static function remember(int $courseid, array $values): void {
        $clean = [];
        foreach (self::REMEMBERED_FIELDS as $field) {
            if (isset($values[$field]) && is_scalar($values[$field])) {
                $clean[$field] = \core_text::substr(trim(clean_param((string)$values[$field], PARAM_TEXT)), 0, 200);
            }
        }
        $all = self::get_all_remembered();
        unset($all[$courseid]);
        $all[$courseid] = $clean;
        $all = array_slice($all, -self::MAX_REMEMBERED_COURSES, null, true);
        set_user_preference(self::FIELDS_PREFERENCE, json_encode($all));
    }
}
