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
 * Admin settings for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $ADMIN->add('localplugins', new admin_category(
        'local_tipmultiselect_category',
        get_string('pluginname', 'local_tipmultiselect')
    ));

    $ADMIN->add('local_tipmultiselect_category', new admin_externalpage(
        'local_tipmultiselect_manage',
        get_string('managecategories', 'local_tipmultiselect'),
        new moodle_url('/local/tipmultiselect/manage.php'),
        'moodle/site:config'
    ));

    $settings = new admin_settingpage(
        'local_tipmultiselect_settings',
        get_string('settings'),
        'moodle/site:config'
    );
    if ($ADMIN->fulltree) {
        $choices = [];
        foreach (local_tipmultiselect\api::get_course_fields() as $field) {
            $choices[$field->shortname] = $field->name . ' (' . s($field->shortname) . ')';
        }
        $settings->add(new admin_setting_configmulticheckbox(
            'local_tipmultiselect/filterfields',
            get_string('filterfields', 'local_tipmultiselect'),
            get_string('filterfields_desc', 'local_tipmultiselect'),
            array_fill_keys(array_keys($choices), 1),
            $choices
        ));
        $settings->add(new local_tipmultiselect\admin\setting_keylabels(
            'local_tipmultiselect/keylabels',
            get_string('keylabels', 'local_tipmultiselect'),
            get_string('keylabels_desc', 'local_tipmultiselect'),
            '',
            PARAM_RAW_TRIMMED
        ));
    }
    $ADMIN->add('local_tipmultiselect_category', $settings);
}
