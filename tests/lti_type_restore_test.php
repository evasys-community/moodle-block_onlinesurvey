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

require_once($CFG->dirroot . '/mod/lti/locallib.php');
require_once($CFG->dirroot . '/blocks/onlinesurvey/locallib.php');

/**
 * Tests for restoring the plugin's LTI type after it was deleted from the LTI tools page.
 *
 * @package    block_onlinesurvey
 * @category   test
 * @copyright  2026 Dennis Pfahl <dpfahl@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     ::block_onlinesurvey_check_lti_exists
 * @covers     ::block_onlinesurvey_restore_deleted_lti_type
 */
final class lti_type_restore_test extends advanced_testcase {
    /** @var string Client id of the test LTI type. */
    private const CLIENTID = 'block_onlinesurvey_test_client';

    /**
     * Create an LTI 1.3 type like the plugin does, configure the plugin with it and save the plugin's backup copy.
     *
     * @return int the id of the LTI type
     */
    private function create_plugin_lti_type(): int {
        $this->setAdminUser();
        $type = (object)[
            'name' => 'block_onlinesurvey',
            'baseurl' => 'https://evasys.example/customer/lti/lti_provider.php',
            'clientid' => self::CLIENTID,
            'ltiversion' => LTI_VERSION_1P3,
            'state' => LTI_TOOL_STATE_CONFIGURED,
            'coursevisible' => LTI_COURSEVISIBLE_NO,
        ];
        $config = (object)[
            'lti_keytype' => LTI_RSA_KEY,
            'lti_publickey' => 'public key',
            'lti_initiatelogin' => 'https://evasys.example/customer/lti/lti_provider.php',
            'lti_redirectionuris' => 'https://evasys.example/customer/lti/lti_provider.php',
        ];
        $typeid = lti_add_type($type, $config);
        set_config('typeid', $typeid, 'block_onlinesurvey');
        block_onlinesurvey_save_lti_type_backup($typeid);
        return $typeid;
    }

    /**
     * Returns the LTI type config as name => value.
     *
     * @param int $typeid
     * @return array
     */
    private function get_type_config(int $typeid): array {
        global $DB;
        return $DB->get_records_menu('lti_types_config', ['typeid' => $typeid], 'name', 'name, value');
    }

    /**
     * A deleted LTI type is restored with its original id, client id and config, without duplicates.
     */
    public function test_deleted_type_is_restored_with_original_id(): void {
        global $DB;
        $this->resetAfterTest();
        $typeid = $this->create_plugin_lti_type();
        $originalconfig = $this->get_type_config($typeid);
        $this->assertNotEmpty($originalconfig);

        lti_delete_type($typeid);
        $this->assertFalse($DB->record_exists('lti_types', ['id' => $typeid]));

        // Runs on every block render. It threw a dml_write_exception before and left the type without config.
        block_onlinesurvey_check_lti_exists();

        $restored = $DB->get_record('lti_types', ['id' => $typeid], '*', MUST_EXIST);
        // The type id is the LTI deployment id registered in evasys, so it must not change.
        $this->assertEquals($typeid, get_config('block_onlinesurvey', 'typeid'));
        $this->assertSame(self::CLIENTID, $restored->clientid);
        $this->assertEquals(1, $DB->count_records('lti_types', ['clientid' => self::CLIENTID]));
        $this->assertEquals($originalconfig, $this->get_type_config($typeid));

        // A second render does not create duplicates.
        block_onlinesurvey_check_lti_exists();
        $this->assertEquals(1, $DB->count_records('lti_types', ['clientid' => self::CLIENTID]));
        $this->assertEquals($originalconfig, $this->get_type_config($typeid));

        // No sequence reset is needed after the restore: a new LTI type still gets a new, unused id.
        $othertypeid = lti_add_type((object)[
            'name' => 'Other tool',
            'baseurl' => 'https://other.example/launch.php',
            'state' => LTI_TOOL_STATE_CONFIGURED,
            'coursevisible' => LTI_COURSEVISIBLE_NO,
        ], (object)[]);
        $this->assertGreaterThan($typeid, $othertypeid);
    }

    /**
     * If only the config of the LTI type is missing, the config is restored and the type is left as it is.
     */
    public function test_missing_config_is_restored(): void {
        global $DB;
        $this->resetAfterTest();
        $typeid = $this->create_plugin_lti_type();
        $originalconfig = $this->get_type_config($typeid);
        $DB->delete_records('lti_types_config', ['typeid' => $typeid]);

        $this->assertTrue(block_onlinesurvey_restore_deleted_lti_type($typeid));

        $this->assertEquals(1, $DB->count_records('lti_types', ['clientid' => self::CLIENTID]));
        $this->assertEquals($originalconfig, $this->get_type_config($typeid));
    }
}
