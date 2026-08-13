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
 * Hook callbacks for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Adds the course finder link to the user's own profile page.
 *
 * @param  \core_user\output\myprofile\tree $tree           The myprofile tree.
 * @param  stdClass                         $user           The profile owner.
 * @param  bool                             $iscurrentuser  Whether the viewer is the owner.
 * @param  stdClass|null                    $course         The course context of the profile, if any.
 * @return bool True.
 */
function local_tipmultiselect_myprofile_navigation(
    \core_user\output\myprofile\tree $tree,
    $user,
    $iscurrentuser,
    $course
): bool {
    if (!$iscurrentuser) {
        return true;
    }

    $node = new \core_user\output\myprofile\node(
        'miscellaneous',
        'tipmultiselectcoursefinder',
        get_string('coursefinder', 'local_tipmultiselect'),
        null,
        new moodle_url('/local/tipmultiselect/courses.php')
    );
    $tree->add_node($node);

    return true;
}
