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
 * Tests the LTI 1.3 login initiation form.
 *
 * @package    block_onlinesurvey
 * @category   test
 * @copyright  2026 Dennis Pfahl <dpfahl@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     ::block_onlinesurvey_lti_initiate_login
 */
final class lti_initiate_login_test extends advanced_testcase {
    /**
     * Returns the plugin configuration for a login initiation with the given URL.
     *
     * @param string $initiatelogin The configured initiate login URL.
     * @return \stdClass
     */
    private function get_config(string $initiatelogin): \stdClass {
        set_config('typeid', 1, 'block_onlinesurvey');
        return (object)[
            'lti_url' => 'https://evasys.example/evasys/lti_provider.php',
            'lti_clientid' => 'clientid',
            'lti_initiatelogin' => $initiatelogin,
        ];
    }

    /**
     * Returns the action attribute of the login initiation form.
     *
     * @param string $html The form HTML.
     * @return string
     */
    private function get_form_action(string $html): string {
        $this->assertSame(1, preg_match('/<form action="([^"]*)" name="ltiInitiateLoginForm"/', $html, $matches));
        return $matches[1];
    }

    /**
     * A valid URL is encoded for the action attribute.
     */
    public function test_valid_url_is_encoded(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = block_onlinesurvey_lti_initiate_login(
            $this->get_config('https://evasys.example/evasys/lti_provider.php?a=1&b=2'));

        $this->assertSame('https://evasys.example/evasys/lti_provider.php?a=1&amp;b=2', $this->get_form_action($html));
    }

    /**
     * A URL with a double quote does not break out of the action attribute.
     */
    public function test_quote_does_not_break_out_of_attribute(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = block_onlinesurvey_lti_initiate_login(
            $this->get_config('https://evasys.example/lti.php" onmouseover="alert(1)'));

        $this->get_form_action($html);
        $this->assertStringNotContainsString('onmouseover', $html);
    }

    /**
     * A javascript: URL is not used as form action.
     */
    public function test_javascript_url_is_rejected(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = block_onlinesurvey_lti_initiate_login($this->get_config('javascript:alert(1)'));

        $this->assertSame('', $this->get_form_action($html));
        $this->assertStringNotContainsString('javascript:', $html);
    }
}
