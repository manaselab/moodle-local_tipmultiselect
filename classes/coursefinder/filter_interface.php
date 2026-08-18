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
 * Course finder filter contract.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\coursefinder;

use MoodleQuickForm;
use stdClass;

/**
 * Contract of a course finder filter for one custom field type.
 *
 * Each implementation knows how to render its form control, read and
 * sanitise its request parameters, serialise a value back to URL
 * parameters, and build its parametrised EXISTS fragment against
 * customfield_data. Implementations must treat every incoming value as
 * untrusted, even when it does not come from the request.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
interface filter_interface {
    /**
     * Adds the filter form control for the field.
     *
     * @param  MoodleQuickForm $mform The course finder form.
     * @param  stdClass        $field Field descriptor from the API.
     * @param  mixed           $value The currently applied filter value, or null.
     *                                Implementations whose choices can be hidden
     *                                must keep the selected ones displayable.
     * @return void
     */
    public function add_form_element(MoodleQuickForm $mform, stdClass $field, $value = null): void;

    /**
     * Reads and sanitises the filter value from the current request.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @return mixed The sanitised value, or null when no effective filter was submitted.
     */
    public function read_value(stdClass $field);

    /**
     * Serialises a filter value into URL parameters.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value A value previously returned by read_value().
     * @return string[] URL parameters indexed by parameter name.
     */
    public function value_to_params(stdClass $field, $value): array;

    /**
     * Serialises a filter value into form data for $form->set_data().
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value A value previously returned by read_value().
     * @return array Form values indexed by element name.
     */
    public function value_to_formdata(stdClass $field, $value): array;

    /**
     * Formats the stored course value(s) of the field for the result cards.
     *
     * @param  stdClass      $field Field descriptor from the API.
     * @param  stdClass|null $data  The customfield_data row of the course, or null.
     * @param  mixed         $value The applied filter value, or null.
     * @return array List of value descriptors [{label: string, matched: bool}];
     *               empty when the course has no displayable value.
     */
    public function course_values(stdClass $field, ?stdClass $data, $value): array;

    /**
     * Builds the parametrised SQL fragment for the field filter.
     *
     * @param  stdClass $field  Field descriptor from the API.
     * @param  mixed    $value  Untrusted filter value; must be sanitised here.
     * @param  array    $params SQL parameters to append to (by reference).
     * @param  int      $index  Unique parameter counter (by reference).
     * @return string An EXISTS fragment over {customfield_data} aliased cfd
     *                against course alias c, or '' when the value yields no
     *                effective filter.
     */
    public function build_where(stdClass $field, $value, array &$params, int &$index): string;
}
