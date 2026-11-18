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
use curl;
use onlinesurvey_soap_client;
use ReflectionClass;

defined('MOODLE_INTERNAL') || die();

global $CFG;

require_once($CFG->libdir . '/filelib.php');
require_once($CFG->dirroot . '/mod/lti/locallib.php');
require_once($CFG->dirroot . '/blocks/onlinesurvey/locallib.php');
require_once($CFG->dirroot . '/blocks/onlinesurvey/onlinesurvey_soap_client.php');

/**
 * Regression tests for runtime defects in the SOAP client and the LTI configuration handling.
 *
 * @package    block_onlinesurvey
 * @category   test
 * @copyright  2026 Dennis Pfahl <dpfahl@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \onlinesurvey_soap_client
 * @covers     ::block_onlinesurvey_get_publickeyset
 * @covers     ::block_onlinesurvey_settings_updated
 */
final class runtime_defects_test extends advanced_testcase {
    /**
     * An empty SOAP response body is turned into a SOAP fault instead of failing with a TypeError (undefined $ch).
     */
    public function test_empty_soap_response_returns_fault(): void {
        $this->resetAfterTest();
        // Skip the constructor, it would fetch the WSDL.
        $client = (new ReflectionClass(onlinesurvey_soap_client::class))->newInstanceWithoutConstructor();
        $client->timeout = 5;
        curl::mock_response('');

        $response = $client->__doRequest('<request/>', 'https://evasys.example/soapserver.php', 'GetPswdsByParticipant', 1);

        $xml = simplexml_load_string($response);
        $this->assertNotFalse($xml);
        $this->assertStringContainsString('<faultcode>SOAP-ENV:Server</faultcode>', $response);
        $this->assertStringContainsString('<detail>HTTP status 200</detail>', $response);
    }

    /**
     * The cached tool keyset URL is stored as plugin setting, not as core setting "block_onlinesurvey/lti_publickeyset".
     */
    public function test_publickeyset_is_stored_as_plugin_setting(): void {
        global $DB;
        $this->resetAfterTest();
        set_config('typeid', 4711, 'block_onlinesurvey');
        unset_config('lti_publickeyset', 'block_onlinesurvey');
        $DB->insert_record('lti_types_config', (object)[
            'typeid' => 4711,
            'name' => 'publickeyset',
            'value' => 'https://evasys.example/keyset',
        ]);

        $this->assertSame('https://evasys.example/keyset', block_onlinesurvey_get_publickeyset());

        $this->assertSame('https://evasys.example/keyset', get_config('block_onlinesurvey', 'lti_publickeyset'));
        $this->assertFalse(get_config('core', 'block_onlinesurvey/lti_publickeyset'));
    }

    /**
     * On the first save of the LTI settings the LTI type is created and its client id is stored in the plugin settings.
     */
    public function test_first_settings_save_stores_clientid(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('connectiontype', LTI_VERSION_1P3, 'block_onlinesurvey');
        set_config('lti_url', 'https://evasys.example/customer/lti/lti_provider.php', 'block_onlinesurvey');
        set_config('lti_initiatelogin', 'https://evasys.example/customer/lti/lti_provider.php', 'block_onlinesurvey');
        set_config('lti_redirectionuris', 'https://evasys.example/customer/lti/lti_provider.php', 'block_onlinesurvey');
        set_config('lti_keytype', LTI_RSA_KEY, 'block_onlinesurvey');
        set_config('lti_publickey', 'public key', 'block_onlinesurvey');
        unset_config('typeid', 'block_onlinesurvey');

        // Before the fix this read $config->typeid from before the LTI type was created (undefined property).
        block_onlinesurvey_settings_updated('block_onlinesurvey/lti_url');

        $typeid = get_config('block_onlinesurvey', 'typeid');
        $this->assertNotEmpty($typeid);
        $clientid = $DB->get_field('lti_types', 'clientid', ['id' => $typeid], MUST_EXIST);
        $this->assertNotEmpty($clientid);
        $this->assertSame($clientid, get_config('block_onlinesurvey', 'lti_clientid'));
    }
}
