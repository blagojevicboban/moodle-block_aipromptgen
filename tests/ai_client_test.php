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
 * Tests for the Moodle AI (core_ai) provider of the AI client.
 *
 * @package    block_aipromptgen
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_aipromptgen;

use core_ai\aiactions\responses\response_generate_text;

/**
 * Tests for the Moodle AI (core_ai) provider of the AI client.
 *
 * @package    block_aipromptgen
 * @covers     \block_aipromptgen\ai_client
 */
final class ai_client_test extends \advanced_testcase {
    /**
     * Skip when the Moodle AI subsystem is missing or has the Moodle 4.5 static API (it cannot be mocked).
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        if (!class_exists(\core_ai\manager::class)) {
            $this->markTestSkipped('Moodle AI subsystem is not available.');
        }
        if ((new \ReflectionMethod(\core_ai\manager::class, 'is_action_available'))->isStatic()) {
            $this->markTestSkipped('Moodle 4.5 core_ai uses a static API.');
        }
    }

    /**
     * Replace the Moodle AI manager with a mock.
     *
     * @param bool $available Whether text generation is available.
     * @param response_generate_text|null $response The response process_action returns.
     * @return \core_ai\manager The mock.
     */
    private function mock_manager(bool $available, ?response_generate_text $response = null): \core_ai\manager {
        $manager = $this->createMock(\core_ai\manager::class);
        $manager->method('is_action_available')->willReturn($available);
        if (method_exists($manager, 'is_action_enabled_in_context')) {
            $manager->method('is_action_enabled_in_context')->willReturn(true);
        }
        if ($response !== null) {
            $manager->method('process_action')->willReturn($response);
        }
        \core\di::set(\core_ai\manager::class, $manager);
        return $manager;
    }

    /**
     * Build a text response; the constructor arguments differ between Moodle versions.
     *
     * @param bool $success Whether the request succeeded.
     * @return response_generate_text
     */
    private function response(bool $success): response_generate_text {
        $args = ['success' => $success];
        if (!$success) {
            $args += ['errorcode' => 500, 'error' => 'Server error', 'errormessage' => 'Boom'];
        }
        $params = (new \ReflectionMethod(response_generate_text::class, '__construct'))->getParameters();
        $known = array_map(fn(\ReflectionParameter $p) => $p->getName(), $params);
        return new response_generate_text(...array_intersect_key($args, array_flip($known)));
    }

    /**
     * A user who accepted the Moodle AI policy.
     */
    private function login_user_with_policy(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        \cache::make('core', 'ai_policy')->set($user->id, true);
    }

    /**
     * The provider is configured only when Moodle AI can generate text.
     */
    public function test_is_configured(): void {
        $client = new ai_client();
        $this->mock_manager(false);
        $this->assertFalse($client->is_configured('coreai'));
        $this->mock_manager(true);
        $this->assertTrue($client->is_configured('coreai'));
    }

    /**
     * A successful response is returned as text, and streaming passes it to the callback in one piece.
     */
    public function test_generates_text(): void {
        $this->login_user_with_policy();
        $response = $this->response(true);
        $response->set_response_data(['generatedcontent' => 'Hello class', 'id' => null, 'fingerprint' => null,
            'finishreason' => 'stop', 'prompttokens' => null, 'completiontokens' => null]);
        $this->mock_manager(true, $response);

        $client = new ai_client();
        $this->assertSame('Hello class', $client->send_request('coreai', 'Write a hello'));

        $chunks = [];
        $error = $client->stream_request('coreai', 'Write a hello', function (string $text) use (&$chunks): void {
            $chunks[] = $text;
        });
        $this->assertNull($error);
        $this->assertSame(['Hello class'], $chunks);
    }

    /**
     * A failed response becomes an error message, and nothing is streamed.
     */
    public function test_provider_failure(): void {
        $this->login_user_with_policy();
        $response = $this->response(false);
        $this->mock_manager(true, $response);

        $client = new ai_client();
        $this->assertStringContainsString('Boom', $client->send_request('coreai', 'x'));

        $chunks = [];
        $error = $client->stream_request('coreai', 'x', function (string $text) use (&$chunks): void {
            $chunks[] = $text;
        });
        $this->assertStringContainsString('Boom', $error);
        $this->assertSame([], $chunks);
    }

    /**
     * Without an accepted Moodle AI policy no request is made.
     */
    public function test_policy_not_accepted(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        \cache::make('core', 'ai_policy')->set($user->id, false);
        $manager = $this->mock_manager(true);
        $manager->expects($this->never())->method('process_action');

        $client = new ai_client();
        $this->assertSame(get_string('error_coreai_policy', 'block_aipromptgen'), $client->send_request('coreai', 'x'));
    }

    /**
     * When Moodle AI is unavailable the user gets the set-up message.
     */
    public function test_unavailable(): void {
        $this->login_user_with_policy();
        $this->mock_manager(false);
        $client = new ai_client();
        $this->assertSame(get_string('error_nocoreai', 'block_aipromptgen'), $client->send_request('coreai', 'x'));
    }
}
