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
 * Remember the form values of the teacher in this course, so they are filled in next time.
 *
 * @module     block_aipromptgen/remember
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([], function() {
    const FIELDS = ['agerange', 'classtype', 'lessoncount', 'lessonduration', 'language', 'purpose', 'audience'];

    /**
     * Watch the remembered fields and save them one second after the last change.
     *
     * @param {string} url The ajax.php URL.
     * @param {number} courseid The course id.
     * @param {string} sesskey The session key.
     */
    const init = function(url, courseid, sesskey) {
        let timer = null;

        const save = async function() {
            const values = {};
            FIELDS.forEach(function(name) {
                const el = document.getElementById('id_' + name);
                if (el) {
                    values[name] = el.value;
                }
            });
            const body = new URLSearchParams({
                courseid: courseid, sesskey: sesskey, action: 'savefields', fields: JSON.stringify(values),
            });
            try {
                await fetch(url, {method: 'POST', credentials: 'same-origin', body: body});
            } catch (e) {
                // Remembering the values is a convenience: ignore network errors.
            }
        };

        FIELDS.forEach(function(name) {
            const el = document.getElementById('id_' + name);
            if (!el) {
                return;
            }
            ['input', 'change'].forEach(function(type) {
                el.addEventListener(type, function() {
                    clearTimeout(timer);
                    timer = setTimeout(save, 1000);
                });
            });
        });
    };

    return {init: init};
});
