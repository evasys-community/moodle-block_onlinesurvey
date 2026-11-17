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

namespace block_onlinesurvey;

use advanced_testcase;

defined('MOODLE_INTERNAL') || die();

global $CFG;

require_once($CFG->dirroot . '/blocks/onlinesurvey/locallib.php');

/**
 * Tests for the handling of cookies which the evasys server sets on server-side LTI requests.
 *
 * @package    block_onlinesurvey
 * @category   test
 * @copyright  2026 Dennis Pfahl <dpfahl@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     ::block_onlinesurvey_store_remote_cookies
 * @covers     ::block_onlinesurvey_get_remote_cookies
 * @covers     ::block_onlinesurvey_remove_outdated_cookies
 */
final class remote_cookies_test extends advanced_testcase {
    /**
     * Reset the session store before each test.
     */
    protected function setUp(): void {
        global $SESSION;
        parent::setUp();
        $this->resetAfterTest();
        unset($SESSION->block_onlinesurvey_cookies, $SESSION->lti_state, $SESSION->wantsurl);
    }

    /**
     * Expected evasys cookies are stored in the dedicated session namespace and the LTI state is returned.
     */
    public function test_expected_cookies_are_stored(): void {
        $state = block_onlinesurvey_store_remote_cookies([
            'HTTP/1.1 200 OK',
            'Set-Cookie: lti1p3_state-abc123=state-abc123; path=/; secure',
            'set-cookie: evasys_session_cookie=s3ss10n; HttpOnly',
            'Set-Cookie: LEGACY_lti1p3_state-abc123=legacy',
        ]);

        $this->assertSame('state-abc123', $state);
        $this->assertSame([
            'lti1p3_state-abc123' => 'state-abc123',
            'evasys_session_cookie' => 's3ss10n',
            'LEGACY_lti1p3_state-abc123' => 'legacy',
        ], block_onlinesurvey_get_remote_cookies());
    }

    /**
     * Unexpected cookies must neither be stored nor overwrite arbitrary session properties.
     */
    public function test_unexpected_cookies_are_ignored(): void {
        global $SESSION;
        $SESSION->wantsurl = 'https://moodle.example/my/';

        $state = block_onlinesurvey_store_remote_cookies([
            'Set-Cookie: MoodleSession=attackerchosen; path=/',
            'Set-Cookie: wantsurl=https://evil.example; path=/',
            'Set-Cookie: lang=xx',
            'Set-Cookie: PHPSESSID=abc',
        ]);

        // Previously, every cookie name without "lti1p3_" overwrote the LTI state (strpos() == 0 bug).
        $this->assertNull($state);
        $this->assertSame([], block_onlinesurvey_get_remote_cookies());
        $this->assertSame('https://moodle.example/my/', $SESSION->wantsurl);
        $this->assertObjectNotHasProperty('MoodleSession', $SESSION);
        $this->assertObjectNotHasProperty('lang', $SESSION);
    }

    /**
     * Cookie values are reduced to characters which are allowed in a Cookie header.
     */
    public function test_cookie_values_are_cleaned(): void {
        block_onlinesurvey_store_remote_cookies([
            "Set-Cookie: evasys_session_cookie=abc\"def,ghi\\jkl mno; path=/",
        ]);

        $this->assertSame(['evasys_session_cookie' => 'abcdefghijklmno'], block_onlinesurvey_get_remote_cookies());
    }

    /**
     * Cookies of outdated LTI states are removed from the session store.
     */
    public function test_outdated_state_cookies_are_removed(): void {
        block_onlinesurvey_store_remote_cookies([
            'Set-Cookie: lti1p3_state-old=state-old',
            'Set-Cookie: LEGACY_lti1p3_state-old=legacy-old',
            'Set-Cookie: lti1p3_state-new=state-new',
            'Set-Cookie: evasys_session_cookie=s3ss10n',
        ]);

        block_onlinesurvey_remove_outdated_cookies('state-new');

        $this->assertSame([
            'lti1p3_state-new' => 'state-new',
            'evasys_session_cookie' => 's3ss10n',
        ], block_onlinesurvey_get_remote_cookies());
    }
}
