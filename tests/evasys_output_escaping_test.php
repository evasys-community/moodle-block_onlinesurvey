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
use SoapFault;

defined('MOODLE_INTERNAL') || die();

global $CFG;

require_once($CFG->dirroot . '/blocks/onlinesurvey/locallib.php');

/**
 * Tests that data coming from the evasys server is escaped before it is output on the Moodle origin.
 *
 * @package    block_onlinesurvey
 * @category   test
 * @copyright  2026 Dennis Pfahl <dpfahl@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     ::block_onlinesurvey_get_soap_content
 * @covers     ::block_onlinesurvey_print_exceptions
 */
final class evasys_output_escaping_test extends advanced_testcase {
    /** @var string Malicious course name as it could be returned by a compromised evasys server. */
    private const COURSENAME = '<img src=x onerror=alert(1)>Math & Physics';

    /** @var string Malicious transaction number breaking out of the href attribute. */
    private const TAN = 'AB12"><script>alert(2)</script>';

    /**
     * The SOAP survey list escapes course name and transaction number.
     */
    public function test_soap_survey_list_is_escaped(): void {
        global $SESSION;
        $this->resetAfterTest();

        $config = (object)[
            'connectiontype' => 'SOAP',
            'survey_server' => 'https://evasys.example/evasys/services/soapserver-v101.wsdl',
            'survey_login' => 'https://evasys.example/evasys/',
            'survey_user' => '',
            'survey_pwd' => '',
            'survey_debug' => 0,
            'survey_hide_empty' => 0,
            'offer_zoom' => 1,
            'presentation' => 'detailed',
            'soap_request_eachtime' => 0,
            'useridentifier' => 'email',
            'customfieldnumber' => 1,
            'survey_show_popupinfo' => 0,
        ];
        // Survey keys as cached in the session after a SOAP request, so no request to evasys is made.
        $SESSION->block_onlinesurvey_surveykeys = (object)[
            'OnlineSurveyKeys' => [(object)['TransactionNumber' => self::TAN, 'CourseName' => self::COURSENAME]],
        ];
        unset($SESSION->block_onlinesurvey_error);

        $html = block_onlinesurvey_get_soap_content($config, 'student', 'student@example.com', 0);

        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('<script>alert(2)', $html);
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;Math &amp; Physics</a>', $html);
        $this->assertStringContainsString(
            'href="https://evasys.example/evasys/indexstud.php?type=html&amp;user_tan=' . rawurlencode(self::TAN) . '"',
            $html
        );
        $this->assertStringContainsString('id="surveylink_1"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
    }

    /**
     * SOAP fault strings and details are escaped, also for users who see the debug details.
     */
    public function test_soap_fault_is_escaped(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $fault = new SoapFault('Server', '<script>alert(3)</script>', null, '<img src=x onerror=alert(4)>');
        $msg = block_onlinesurvey_print_exceptions($fault);

        $this->assertStringNotContainsString('<script>', $msg);
        $this->assertStringNotContainsString('<img', $msg);
        $this->assertStringContainsString('&lt;script&gt;alert(3)&lt;/script&gt;', $msg);
        $this->assertStringContainsString('<br>&lt;img src=x onerror=alert(4)&gt;', $msg);
    }
}
