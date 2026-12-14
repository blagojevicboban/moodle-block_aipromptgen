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
 * Tests for the Markdown helpers of block_aipromptgen (run with: node --test tests/*.test.mjs).
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {test} from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {fileURLToPath} from 'node:url';
import {dirname, join} from 'node:path';

// The AMD module has no dependencies, so a minimal define() is enough to load it.
let markdown;
globalThis.define = (deps, factory) => {
    markdown = factory();
};
const source = readFileSync(join(dirname(fileURLToPath(import.meta.url)), '..', 'amd', 'src', 'markdown.js'), 'utf8');
(0, eval)(source);

const fix = markdown.autofixMarkdown;
const html = markdown.renderMarkdown;

test('emphasis closed by an asterisk stays emphasis', () => {
    assert.equal(fix('Use *italic* here'), 'Use *italic* here');
    assert.equal(fix('A & *x* b'), 'A & *x* b');
    assert.equal(html('Use *italic* here'), '<p>Use <em>italic</em> here</p>');
});

test('a clumped numbered list is split onto lines', () => {
    assert.equal(fix('cars.2. Machine'), 'cars.\n2. Machine');
});

test('spaces inside bold markers are removed', () => {
    assert.equal(fix('** Title **'), '**Title**');
});

test('empty input is returned unchanged', () => {
    assert.equal(fix(''), '');
    assert.equal(fix(null), null);
});

test('headings and lists render', () => {
    assert.equal(html('# Title\n\n* a\n* b'), '<h1>Title</h1><ul><li>a</li><li>b</li></ul>');
});

test('scripts are escaped, never rendered', () => {
    const out = html('<script>alert(1)</script> **bold**');
    assert.ok(!out.includes('<script'));
    assert.ok(out.includes('&lt;script&gt;'));
    assert.ok(out.includes('<strong>bold</strong>'));
});

test('javascript: links are dropped, https links keep rel and target', () => {
    assert.ok(!html('[x](javascript:alert(1))').includes('<a'));
    const out = html('[ok](https://example.com)');
    assert.ok(out.includes('href="https://example.com"'));
    assert.ok(out.includes('rel="noopener noreferrer"'));
});

test('images accept only http(s) sources', () => {
    assert.ok(html('![i](https://example.com/a.png)').includes('<img src="https://example.com/a.png"'));
    assert.ok(!html('![i](javascript:alert(1))').includes('<img'));
});
