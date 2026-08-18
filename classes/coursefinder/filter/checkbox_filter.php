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
 * Course finder filter for core checkbox fields.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\coursefinder\filter;

use local_tipmultiselect\coursefinder\filter_interface;
use MoodleQuickForm;
use stdClass;

/**
 * Filter for core customfield_checkbox fields.
 *
 * Tri-state select (any / yes / no) matched by equality on the stored
 * intvalue. Courses without a stored value for the field never match
 * "yes" nor "no": only stored data is compared.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class checkbox_filter implements filter_interface {
    /**
     * Adds the tri-state select.
     *
     * @param  MoodleQuickForm $mform The course finder form.
     * @param  stdClass        $field Field descriptor from the API.
     * @param  mixed           $value The currently applied filter value, or null (unused: states are fixed).
     * @return void
     */
    public function add_form_element(MoodleQuickForm $mform, stdClass $field, $value = null): void {
        $mform->addElement('select', 'field' . $field->id, $field->name, [
            '' => get_string('any'),
            '1' => get_string('yes'),
            '0' => get_string('no'),
        ]);
        $mform->setType('field' . $field->id, PARAM_ALPHANUM);
    }

    /**
     * Reads the submitted tri-state value.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @return int|null 1, 0, or null when "any" (or anything else) was submitted.
     */
    public function read_value(stdClass $field) {
        $submitted = optional_param('field' . $field->id, '', PARAM_ALPHANUM);
        return $this->sanitise($submitted);
    }

    /**
     * Serialises the tri-state value as a scalar URL parameter.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Tri-state value.
     * @return string[] URL parameters indexed by parameter name.
     */
    public function value_to_params(stdClass $field, $value): array {
        $state = $this->sanitise($value);
        return $state === null ? [] : ['field' . $field->id => (string) $state];
    }

    /**
     * Serialises the tri-state value as form data.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Tri-state value.
     * @return array Form values indexed by element name.
     */
    public function value_to_formdata(stdClass $field, $value): array {
        $state = $this->sanitise($value);
        return $state === null ? [] : ['field' . $field->id => (string) $state];
    }

    /**
     * Formats the stored yes/no value, flagging it when filtered.
     *
     * @param  stdClass      $field Field descriptor from the API.
     * @param  stdClass|null $data  The customfield_data row of the course, or null.
     * @param  mixed         $value The applied tri-state value, or null.
     * @return array List with at most one value descriptor [{label, matched}].
     */
    public function course_values(stdClass $field, ?stdClass $data, $value): array {
        if ($data === null || $data->intvalue === null) {
            return [];
        }

        $stored = (int) $data->intvalue;
        $state = $this->sanitise($value);
        return [(object) [
            'label' => $stored === 1 ? get_string('yes') : get_string('no'),
            'matched' => $state !== null && $state === $stored,
        ]];
    }

    /**
     * Builds the EXISTS fragment with an equality on intvalue.
     *
     * @param  stdClass $field  Field descriptor from the API.
     * @param  mixed    $value  Untrusted tri-state value.
     * @param  array    $params SQL parameters to append to (by reference).
     * @param  int      $index  Unique parameter counter (by reference).
     * @return string The EXISTS fragment, or '' when the value means "any".
     */
    public function build_where(stdClass $field, $value, array &$params, int &$index): string {
        $state = $this->sanitise($value);
        if ($state === null) {
            return '';
        }

        $params["cbx{$index}"] = $state;
        $params["field{$index}"] = $field->id;
        $sql = "EXISTS (SELECT 1
                          FROM {customfield_data} cfd
                         WHERE cfd.fieldid = :field{$index}
                               AND cfd.instanceid = c.id
                               AND cfd.intvalue = :cbx{$index})";
        $index++;
        return $sql;
    }

    /**
     * Normalises a tri-state value: 1, 0 or null (any/invalid).
     *
     * @param  mixed $value Untrusted value.
     * @return int|null 1, 0 or null.
     */
    private function sanitise($value): ?int {
        if ($value === 1 || $value === '1') {
            return 1;
        }
        if ($value === 0 || $value === '0') {
            return 0;
        }
        return null;
    }
}
