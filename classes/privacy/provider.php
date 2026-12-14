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
 * Privacy Subsystem implementation for block_aipromptgen.
 *
 * @package    block_aipromptgen
 * @copyright  2025 AI4Teachers
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_aipromptgen\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy Subsystem implementation for block_aipromptgen.
 *
 * The plugin stores the prompts a teacher sent (with the responses) and the form values it remembers.
 * The prompts also go to the AI provider the teacher chooses.
 *
 * @package    block_aipromptgen
 * @copyright  2025 AI4Teachers
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\user_preference_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describe the data stored in Moodle and the data sent to external AI services.
     *
     * @param collection $collection The collection to add metadata to.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(\block_aipromptgen\history::TABLE, [
            'userid' => 'privacy:metadata:history:userid',
            'courseid' => 'privacy:metadata:history:courseid',
            'provider' => 'privacy:metadata:history:provider',
            'prompt' => 'privacy:metadata:history:prompt',
            'response' => 'privacy:metadata:history:response',
            'timecreated' => 'privacy:metadata:history:timecreated',
        ], 'privacy:metadata:history');
        $collection->add_user_preference(\block_aipromptgen\history::FIELDS_PREFERENCE, 'privacy:metadata:preference:fields');

        foreach (\block_aipromptgen\ai_client::PROVIDERS as $provider) {
            if ($provider === 'coreai') {
                // Requests go through the Moodle AI subsystem, which declares its own data.
                $collection->add_subsystem_link('core_ai', [], 'privacy:metadata:coreai');
                continue;
            }
            $collection->add_external_location_link(
                $provider,
                ['prompt' => 'privacy:metadata:prompt'],
                'privacy:metadata:' . $provider
            );
        }
        return $collection;
    }

    /**
     * Courses in which the user saved prompts.
     *
     * @param int $userid The user ID.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $contextlist->add_from_sql(
            'SELECT ctx.id
               FROM {context} ctx
               JOIN {' . \block_aipromptgen\history::TABLE . '} h ON h.courseid = ctx.instanceid
              WHERE ctx.contextlevel = :level AND h.userid = :userid',
            ['level' => CONTEXT_COURSE, 'userid' => $userid]
        );
        return $contextlist;
    }

    /**
     * Users who saved prompts in a course.
     *
     * @param userlist $userlist The userlist to fill.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_COURSE) {
            return;
        }
        $userlist->add_from_sql(
            'userid',
            'SELECT userid FROM {' . \block_aipromptgen\history::TABLE . '} WHERE courseid = :courseid',
            ['courseid' => $context->instanceid]
        );
    }

    /**
     * Export the saved prompts of the user.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_COURSE) {
                continue;
            }
            $records = $DB->get_records(
                \block_aipromptgen\history::TABLE,
                ['userid' => $userid, 'courseid' => $context->instanceid],
                'timecreated ASC, id ASC'
            );
            $items = [];
            foreach ($records as $record) {
                $items[] = (object)[
                    'provider' => $record->provider,
                    'prompt' => $record->prompt,
                    'response' => $record->response,
                    'timecreated' => \core_privacy\local\request\transform::datetime($record->timecreated),
                ];
            }
            if ($items) {
                writer::with_context($context)->export_data(
                    [get_string('pluginname', 'block_aipromptgen')],
                    (object)['prompts' => $items]
                );
            }
        }
    }

    /**
     * Export the remembered form values of the user.
     *
     * @param int $userid The user ID.
     */
    public static function export_user_preferences(int $userid) {
        $value = \block_aipromptgen\history::get_all_remembered($userid);
        if ($value) {
            writer::export_user_preference(
                'block_aipromptgen',
                \block_aipromptgen\history::FIELDS_PREFERENCE,
                json_encode($value),
                get_string('privacy:metadata:preference:fields', 'block_aipromptgen')
            );
        }
    }

    /**
     * Delete the saved prompts of all users in a course.
     *
     * @param \context $context The context.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;
        if ($context->contextlevel === CONTEXT_COURSE) {
            $DB->delete_records(\block_aipromptgen\history::TABLE, ['courseid' => $context->instanceid]);
        }
    }

    /**
     * Delete the saved prompts of one user in the approved courses.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel === CONTEXT_COURSE) {
                $DB->delete_records(\block_aipromptgen\history::TABLE, ['userid' => $userid, 'courseid' => $context->instanceid]);
            }
        }
    }

    /**
     * Delete the saved prompts of several users in a course.
     *
     * @param approved_userlist $userlist The approved users.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_COURSE) {
            return;
        }
        [$insql, $params] = $DB->get_in_or_equal($userlist->get_userids(), SQL_PARAMS_NAMED);
        $params['courseid'] = $context->instanceid;
        $DB->delete_records_select(\block_aipromptgen\history::TABLE, "courseid = :courseid AND userid $insql", $params);
    }
}
