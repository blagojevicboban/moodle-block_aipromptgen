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
 * Panel with the saved prompts of the teacher: reuse a prompt, show its response, delete.
 *
 * @module     block_aipromptgen/history
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['core/str', 'core/notification'], function(Str, Notification) {
    const COMPONENT = 'block_aipromptgen';

    /**
     * Send one action to ajax.php.
     *
     * @param {string} url The ajax.php URL.
     * @param {number} courseid The course id.
     * @param {string} sesskey The session key.
     * @param {Object} params Action and its parameters.
     * @returns {Promise<Object>}
     */
    const call = async function(url, courseid, sesskey, params) {
        const body = new URLSearchParams(Object.assign({courseid: courseid, sesskey: sesskey}, params));
        const response = await fetch(url, {method: 'POST', credentials: 'same-origin', body: body});
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        return response.json();
    };

    /**
     * Show a saved response in the response dialog.
     *
     * @param {string} text The response text.
     */
    const showResponse = function(text) {
        const modal = document.getElementById('ai4t-airesponse-modal');
        const backdrop = document.getElementById('ai4t-modal-backdrop');
        const body = document.getElementById('ai4t-airesponse-body');
        if (!modal || !body) {
            return;
        }
        body.textContent = text;
        modal.style.display = 'block';
        if (backdrop) {
            backdrop.style.display = 'block';
        }
        const rich = document.getElementById('ai4t-btn-rich');
        if (rich) {
            rich.click();
        }
    };

    /**
     * Put a saved prompt in the prompt box.
     *
     * @param {string} text The prompt.
     */
    const usePrompt = function(text) {
        const area = document.getElementById('ai4t-generated');
        if (!area) {
            return;
        }
        area.value = text;
        area.dispatchEvent(new Event('input', {bubbles: true}));
        area.focus();
    };

    /**
     * Bind the saved prompts panel.
     *
     * @param {string} url The ajax.php URL.
     * @param {number} courseid The course id.
     * @param {string} sesskey The session key.
     */
    const init = async function(url, courseid, sesskey) {
        const toggle = document.getElementById('ai4t-history-toggle');
        const panel = document.getElementById('ai4t-history-panel');
        const list = document.getElementById('ai4t-history-list');
        const message = document.getElementById('ai4t-history-message');
        const clear = document.getElementById('ai4t-history-clear');
        if (!toggle || !panel || !list || !message || !clear) {
            return;
        }
        const strings = await Str.get_strings(['use', 'response', 'delete', 'empty', 'disabled', 'failed', 'clear_confirm']
            .map(function(name) {
                return {key: 'history:' + name, component: COMPONENT};
            }));
        const [useLabel, responseLabel, deleteLabel, emptyText, disabledText, failedText, confirmText] = strings;

        const render = async function() {
            list.textContent = '';
            message.textContent = '';
            clear.style.display = 'none';
            let data;
            try {
                data = await call(url, courseid, sesskey, {action: 'list'});
            } catch (e) {
                message.textContent = failedText;
                return;
            }
            if (!data.enabled) {
                message.textContent = disabledText;
                return;
            }
            if (!data.items.length) {
                message.textContent = emptyText;
                return;
            }
            clear.style.display = '';
            data.items.forEach(function(item) {
                const row = document.createElement('li');
                row.className = 'list-group-item d-flex flex-wrap align-items-center';
                const info = document.createElement('span');
                info.className = 'flex-grow-1 mr-2';
                info.textContent = item.time + ' (' + item.provider + '): ' + item.prompt;
                row.appendChild(info);
                [[useLabel, 'use'], [responseLabel, 'response'], [deleteLabel, 'delete']].forEach(function(def) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'btn btn-sm ml-1 ' + (def[1] === 'delete' ? 'btn-outline-danger' : 'btn-outline-secondary');
                    button.textContent = def[0];
                    button.dataset.action = def[1];
                    button.dataset.id = item.id;
                    row.appendChild(button);
                });
                list.appendChild(row);
            });
        };

        toggle.addEventListener('click', function() {
            const open = panel.style.display === 'none';
            panel.style.display = open ? 'block' : 'none';
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                render();
            }
        });

        list.addEventListener('click', async function(e) {
            const button = e.target.closest('button[data-action]');
            if (!button) {
                return;
            }
            const id = button.dataset.id;
            try {
                if (button.dataset.action === 'delete') {
                    await call(url, courseid, sesskey, {action: 'delete', id: id});
                    await render();
                    return;
                }
                const data = await call(url, courseid, sesskey, {action: 'get', id: id});
                if (button.dataset.action === 'use') {
                    usePrompt(data.prompt);
                } else {
                    showResponse(data.response);
                }
            } catch (err) {
                message.textContent = failedText;
            }
        });

        clear.addEventListener('click', function() {
            Notification.saveCancel(deleteLabel, confirmText, deleteLabel, async function() {
                try {
                    await call(url, courseid, sesskey, {action: 'clear'});
                } catch (e) {
                    message.textContent = failedText;
                    return;
                }
                await render();
            });
        });
    };

    return {init: init};
});
