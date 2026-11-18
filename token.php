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
 * LTI 1.3 access token service (OAuth 2 client credentials grant) for the evasys LTI tool.
 *
 * This URL is registered in evasys as "Access Token URL", so it has to stay. It delegates to the access token
 * service of Moodle core (mod/lti/token.php), which works for any LTI type by its client id, including the LTI
 * type of this plugin. This way security fixes of Moodle core apply automatically.
 *
 * Until v4.5-r7 this file was a copy of mod/lti/token.php (identical in Moodle 4.0 to 4.5) with an additional
 * runtime restore of a deleted LTI type, which was removed as this endpoint is called without authentication.
 *
 * @package    block_onlinesurvey
 * @copyright  2026 Dennis Pfahl <dpfahl@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// The core script includes config.php itself, after defining NO_MOODLE_COOKIES, so config.php must not be included here.
// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalGlobalState
require(__DIR__ . '/../../mod/lti/token.php');
