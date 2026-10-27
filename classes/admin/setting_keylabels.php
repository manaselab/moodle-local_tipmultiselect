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
 * Admin setting for the dropdown option key labels.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\admin;

use local_tipmultiselect\coursefinder\key_labels;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/adminlib.php');

/**
 * Textarea that rejects malformed "fieldshortname|component|prefix" lines.
 *
 * Unknown field shortnames and missing strings are accepted: the field or
 * the strings may be created later, and the finder falls back to the
 * stored text meanwhile.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_keylabels extends \admin_setting_configtextarea {
    /**
     * Validates every non-blank line.
     *
     * @param  string $data The submitted value.
     * @return true|string True when valid, or the error message.
     */
    public function validate($data) {
        $invalid = [];
        foreach (preg_split('/\R/', (string) $data) as $number => $line) {
            if (trim($line) !== '' && key_labels::parse_line($line) === null) {
                $invalid[] = $number + 1;
            }
        }
        if ($invalid !== []) {
            return get_string('keylabels_invalid', 'local_tipmultiselect', implode(', ', $invalid));
        }
        return true;
    }
}
