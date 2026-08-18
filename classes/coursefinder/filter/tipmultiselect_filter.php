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
 * Course finder filter for tipmultiselect fields.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\coursefinder\filter;

use local_tipmultiselect\api;
use local_tipmultiselect\coursefinder\filter_interface;
use MoodleQuickForm;
use stdClass;

/**
 * Filter for customfield_tipmultiselect fields.
 *
 * Multiple autocomplete over the options of the bound category; a course
 * matches when it has ANY of the selected options (comma-wrapped CSV
 * matching on charvalue).
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tipmultiselect_filter implements filter_interface {
    /**
     * Adds the multiple autocomplete with the category options.
     *
     * Options that are hidden (or no longer exist) but are part of the
     * applied filter are added to the list, so the current selection is
     * always displayable.
     *
     * @param  MoodleQuickForm $mform The course finder form.
     * @param  stdClass        $field Field descriptor from the API.
     * @param  mixed           $value The currently applied option ids, or null.
     * @return void
     */
    public function add_form_element(MoodleQuickForm $mform, stdClass $field, $value = null): void {
        $options = api::get_options($field->categoryid);

        $selected = api::validate_ids($field->categoryid, (array) ($value ?? []));
        $missing = array_diff($selected, array_keys($options));
        if ($missing !== []) {
            $options += api::get_option_names($missing);
        }

        $mform->addElement(
            'autocomplete',
            'field' . $field->id,
            $field->name,
            $options,
            ['multiple' => true]
        );
    }

    /**
     * Reads the submitted option ids, discarding forged ones.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @return int[]|null The valid option ids, or null when none survive.
     */
    public function read_value(stdClass $field) {
        $name = 'field' . $field->id;
        // An empty multiple autocomplete submits a scalar hidden marker with
        // the element name; only read the parameter when it is a real array.
        // phpcs:ignore moodle.PHP.ForbiddenGlobalUse.BadGlobal
        if (!is_array($_GET[$name] ?? null)) {
            return null;
        }
        $submitted = optional_param_array($name, [], PARAM_INT);
        $optionids = api::validate_ids($field->categoryid, $submitted);
        return $optionids === [] ? null : $optionids;
    }

    /**
     * Serialises the option ids as field{id}[n] URL parameters.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Option ids.
     * @return string[] URL parameters indexed by parameter name.
     */
    public function value_to_params(stdClass $field, $value): array {
        $params = [];
        foreach (array_values((array) $value) as $position => $optionid) {
            $params["field{$field->id}[{$position}]"] = (int) $optionid;
        }
        return $params;
    }

    /**
     * Serialises the option ids as form data.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Option ids.
     * @return array Form values indexed by element name.
     */
    public function value_to_formdata(stdClass $field, $value): array {
        return ['field' . $field->id => array_values((array) $value)];
    }

    /**
     * Formats the stored option names, flagging the filtered ones.
     *
     * @param  stdClass      $field Field descriptor from the API.
     * @param  stdClass|null $data  The customfield_data row of the course, or null.
     * @param  mixed         $value The applied option ids, or null.
     * @return array List of value descriptors [{label, matched}].
     */
    public function course_values(stdClass $field, ?stdClass $data, $value): array {
        $storedids = api::decode_ids((string) ($data->charvalue ?? ''));
        if ($storedids === []) {
            return [];
        }

        $filtered = api::validate_ids($field->categoryid, (array) ($value ?? []));
        $values = [];
        foreach (api::get_option_names($storedids) as $optionid => $label) {
            $values[] = (object) [
                'label' => $label,
                'matched' => in_array($optionid, $filtered, true),
            ];
        }
        return $values;
    }

    /**
     * Builds the EXISTS fragment with an OR of CSV matches.
     *
     * @param  stdClass $field  Field descriptor from the API.
     * @param  mixed    $value  Untrusted option ids.
     * @param  array    $params SQL parameters to append to (by reference).
     * @param  int      $index  Unique parameter counter (by reference).
     * @return string The EXISTS fragment, or '' when no valid id survives.
     */
    public function build_where(stdClass $field, $value, array &$params, int &$index): string {
        global $DB;

        $optionids = api::validate_ids($field->categoryid, (array) $value);
        if ($optionids === []) {
            return '';
        }

        $likes = [];
        foreach ($optionids as $optionid) {
            $likes[] = $DB->sql_like('cfd.charvalue', ":val{$index}");
            $params["val{$index}"] = '%,' . $optionid . ',%';
            $index++;
        }
        $params["field{$index}"] = $field->id;
        $sql = "EXISTS (SELECT 1
                          FROM {customfield_data} cfd
                         WHERE cfd.fieldid = :field{$index}
                               AND cfd.instanceid = c.id
                               AND (" . implode(' OR ', $likes) . '))';
        $index++;
        return $sql;
    }
}
