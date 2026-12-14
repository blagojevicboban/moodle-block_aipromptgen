/**
 * This file is part of Moodle - http://moodle.org/
 *
 * Moodle is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * Moodle is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
 */

/**
 * Turn an AI response into a hidden Page or Label of the course.
 *
 * @module     block_aipromptgen/activity
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['core/str', 'block_aipromptgen/markdown'], function(Str, Markdown) {
    /**
     * A name for the activity: the first heading or line of the response.
     *
     * @param {string} raw The response text.
     * @returns {string}
     */
    const suggestName = function(raw) {
        const line = (raw || '').split(/\r?\n/).map(function(l) {
            return l.replace(/^[#>*\-\s]+/, '').replace(/[*_`]+/g, '').trim();
        }).find(function(l) {
            return l !== '';
        });
        return (line || '').substring(0, 100);
    };

    /**
     * Show a message in the status element, optionally followed by a link.
     *
     * @param {Element} status The status element.
     * @param {string} text The message.
     * @param {?{url: string, name: string}} link A link to append.
     */
    const show = function(status, text, link) {
        status.textContent = text + ' ';
        if (link) {
            const a = document.createElement('a');
            a.href = link.url;
            a.textContent = link.name;
            status.appendChild(a);
        }
        status.style.display = 'inline';
    };

    /**
     * Bind the "Create activity" button of the response dialog.
     *
     * @param {string} url The createactivity.php URL.
     * @param {number} courseid The course id.
     * @param {string} sesskey The session key.
     */
    const init = function(url, courseid, sesskey) {
        const button = document.getElementById('ai4t-activity-create');
        const body = document.getElementById('ai4t-airesponse-body');
        const nameInput = document.getElementById('ai4t-activity-name');
        const status = document.getElementById('ai4t-activity-status');
        if (!button || !body || !nameInput || !status) {
            return;
        }

        // Suggest a name the first time the dialog has a response.
        const prefill = function() {
            if (nameInput.value === '') {
                nameInput.value = suggestName(body.textContent);
            }
        };
        new MutationObserver(prefill).observe(body, {childList: true, characterData: true, subtree: true});
        prefill();

        button.addEventListener('click', async() => {
            const raw = body.textContent;
            if (raw.trim() === '') {
                return;
            }
            const data = new FormData();
            data.append('courseid', courseid);
            data.append('sesskey', sesskey);
            data.append('type', document.getElementById('ai4t-activity-type').value);
            data.append('section', document.getElementById('ai4t-activity-section').value);
            data.append('name', nameInput.value || suggestName(raw));
            data.append('content', Markdown.renderMarkdown(raw));
            button.disabled = true;
            try {
                const response = await fetch(url, {method: 'POST', body: data, credentials: 'same-origin'});
                const json = await response.json();
                if (json.error) {
                    show(status, await Str.get_string('activity:failed', 'block_aipromptgen', json.error), null);
                } else {
                    show(status, await Str.get_string('activity:created', 'block_aipromptgen'), json);
                }
            } catch (error) {
                show(status, await Str.get_string('activity:failed', 'block_aipromptgen', String(error)), null);
            } finally {
                button.disabled = false;
            }
        });
    };

    return {
        init: init,
        suggestName: suggestName
    };
});
