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
 * This file responds to a login authentication request (LTI 1.3 OIDC authentication request) of the evasys LTI tool.
 *
 * Derived from mod/lti/auth.php of Moodle core, MOODLE_401_STABLE to MOODLE_405_STABLE (identical in these versions).
 * It cannot delegate to the core script, as the core script is bound to an LTI activity (course module) or to a
 * course, while the launch of this block is neither. Intended deviations from the core script:
 * - The LTI type is the one of this plugin (typeid setting), the launch id in the session contains only the message
 *   type, the user id and title/text, not course, type and course module.
 * - Instead of require_login($course, true, $cm) and require_capability('mod/lti:view') on the course module,
 *   require_login() and the capability block/onlinesurvey:view in the system context are checked.
 * - The launch data is built by block_onlinesurvey_lti_get_launch_data() in auth_compactmode.php (brief
 *   presentation, server-side request to evasys) or auth_detailedmode.php (browser posts to evasys), not by
 *   lti_get_launch_data() / lti_build_content_item_selection_request().
 * - The lti_message_hint is additionally URL- and HTML-decoded, as it is sent encoded by the plugin.
 * - The launch data is kept in $SESSION->block_onlinesurvey_launches, not in a session property named after the
 *   launch id.
 * When updating, compare with mod/lti/auth.php of the supported Moodle versions.
 *
 * @package    block_onlinesurvey
 * @copyright  2019 Stephen Vickers
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/lti/locallib.php');
require_once(__DIR__ . '/locallib.php');

$post = (array) data_submitted();
if (!isloggedin() && empty($post['repost'])) {
    header_remove("Set-Cookie");
    $PAGE->set_pagelayout('popup');
    $PAGE->set_context(context_system::instance());
    $output = $PAGE->get_renderer('mod_lti');
    $page = new \mod_lti\output\repost_crosssite_page($_SERVER['REQUEST_URI'], $post);
    echo $output->header();
    echo $output->render($page);
    echo $output->footer();
    return;
}
$PAGE->set_context(context_system::instance());
$scope = optional_param('scope', '', PARAM_TEXT);
$responsetype = optional_param('response_type', '', PARAM_TEXT);
$clientid = optional_param('client_id', '', PARAM_TEXT);
$redirecturi = optional_param('redirect_uri', '', PARAM_URL);
$loginhint = optional_param('login_hint', '', PARAM_TEXT);
$ltimessagehintenc = optional_param('lti_message_hint', '', PARAM_TEXT);
$ltimessagehintenc = htmlspecialchars_decode(urldecode($ltimessagehintenc));
$state = optional_param('state', '', PARAM_TEXT);
$responsemode = optional_param('response_mode', '', PARAM_TEXT);
$nonce = optional_param('nonce', '', PARAM_TEXT);
$prompt = optional_param('prompt', '', PARAM_TEXT);
$typeid = block_onlinesurvey_get_lti_typeid();

$ok = !empty($scope) && !empty($responsetype) && !empty($clientid) &&
      !empty($redirecturi) && !empty($loginhint) &&
      !empty($nonce);

if (!$ok) {
    $error = 'invalid_request';
}
$ltimessagehint = json_decode($ltimessagehintenc);
$ok = $ok && isset($ltimessagehint->launchid);
if (!$ok) {
    $error = 'invalid_request';
    $desc = 'No launch id in LTI hint';
}
if ($ok && ($scope !== 'openid')) {
    $ok = false;
    $error = 'invalid_scope';
}
if ($ok && ($responsetype !== 'id_token')) {
    $ok = false;
    $error = 'unsupported_response_type';
}
if ($ok) {
    $launchid = $ltimessagehint->launchid;
    // The launch id must belong to a launch started in this session (e.g. not expired or already used).
    $ok = is_string($launchid) && isset($SESSION->block_onlinesurvey_launches[$launchid]);
    if (!$ok) {
        $error = 'invalid_request';
        $desc = 'Unknown launch id';
    }
}
if ($ok) {
    list($messagetype, $foruserid, $titleb64, $textb64) = explode(',', $SESSION->block_onlinesurvey_launches[$launchid], 7);
    unset($SESSION->block_onlinesurvey_launches[$launchid]);
    $config = lti_get_type_type_config($typeid);
    $ok = ($clientid === $config->lti_clientid);
    if (!$ok) {
        $error = 'unauthorized_client';
    }
}
if ($ok && ($loginhint !== $USER->id)) {
    $ok = false;
    $error = 'access_denied';
}

// If we're unable to load up config; we cannot trust the redirect uri for POSTing to.
if (empty($config)) {
    throw new moodle_exception('invalidrequest', 'error');
} else {
    $uris = array_map("trim", explode("\n", $config->lti_redirectionuris));
    if (!in_array($redirecturi, $uris)) {
        throw new moodle_exception('invalidrequest', 'error');
    }
}
if ($ok) {
    if (isset($responsemode)) {
        $ok = ($responsemode === 'form_post');
        if (!$ok) {
            $error = 'invalid_request';
            $desc = 'Invalid response_mode';
        }
    } else {
        $ok = false;
        $error = 'invalid_request';
        $desc = 'Missing response_mode';
    }
}
if ($ok && !empty($prompt) && ($prompt !== 'none')) {
    $ok = false;
    $error = 'invalid_request';
    $desc = 'Invalid prompt';
}
if ($ok) {
    // Core's mod/lti/auth.php checks the login and mod/lti:view on the course module here, before the id_token is
    // issued. The launch of this block is not bound to a course module, so check the block's view capability like
    // show_surveys.php does.
    require_login();
    require_capability('block/onlinesurvey:view', context_system::instance());
}

$config = get_config('block_onlinesurvey');
if (isset($SESSION->block_onlinesurvey_modalzoom)) {
    $modalzoom = $SESSION->block_onlinesurvey_modalzoom;
    unset($SESSION->block_onlinesurvey_modalzoom);
} else {
    $modalzoom = optional_param('modalZoom', 0, PARAM_INT);
}

if ($config->presentation == BLOCK_ONLINESURVEY_PRESENTATION_BRIEF &&  $modalzoom == 0) {
    include(__DIR__ . '/auth_compactmode.php');
} else {
    include(__DIR__ . '/auth_detailedmode.php');
}

