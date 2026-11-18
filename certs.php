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
 * LTI 1.3 public keyset (JWKS) of the Moodle platform for the evasys LTI tool.
 *
 * This URL is registered in evasys as public keyset of the Moodle platform, so it has to stay. It delegates to
 * mod/lti/certs.php of Moodle core, which returns the same keys.
 *
 * @package    block_onlinesurvey
 * @copyright  2026 Dennis Pfahl <dpfahl@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// The core script includes config.php itself, after defining NO_MOODLE_COOKIES, so config.php must not be included here.
// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalGlobalState
require(__DIR__ . '/../../mod/lti/certs.php');
