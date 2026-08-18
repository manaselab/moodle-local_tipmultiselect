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
 * Course finder filter for core date fields.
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
 * Filter for core customfield_date fields.
 *
 * Optional from/to range matched against the stored timestamp (intvalue).
 * The "to" bound is inclusive of the whole day. An inverted range yields
 * no results by construction.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class date_filter implements filter_interface {
    /**
     * Adds the optional from/to date selectors.
     *
     * @param  MoodleQuickForm $mform The course finder form.
     * @param  stdClass        $field Field descriptor from the API.
     * @param  mixed           $value The currently applied filter value, or null (unused: bounds are free).
     * @return void
     */
    public function add_form_element(MoodleQuickForm $mform, stdClass $field, $value = null): void {
        $mform->addElement(
            'date_selector',
            'field' . $field->id . 'from',
            $field->name . ' (' . get_string('datefrom', 'local_tipmultiselect') . ')',
            ['optional' => true]
        );
        $mform->addElement(
            'date_selector',
            'field' . $field->id . 'to',
            $field->name . ' (' . get_string('dateto', 'local_tipmultiselect') . ')',
            ['optional' => true]
        );
    }

    /**
     * Reads the submitted range from the date selector parameters.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @return array|null ['from' => ts, 'to' => ts] (0 = open bound), or null when both are open.
     */
    public function read_value(stdClass $field) {
        $range = [
            'from' => $this->read_date('field' . $field->id . 'from'),
            'to' => $this->read_date('field' . $field->id . 'to'),
        ];
        return $this->sanitise($range);
    }

    /**
     * Serialises the range as date_selector URL parameters.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Range value.
     * @return string[] URL parameters indexed by parameter name.
     */
    public function value_to_params(stdClass $field, $value): array {
        $range = $this->sanitise($value);
        if ($range === null) {
            return [];
        }

        $params = [];
        foreach (['from', 'to'] as $bound) {
            if ($range[$bound] <= 0) {
                continue;
            }
            $date = usergetdate($range[$bound]);
            $name = 'field' . $field->id . $bound;
            $params["{$name}[enabled]"] = 1;
            $params["{$name}[day]"] = $date['mday'];
            $params["{$name}[month]"] = $date['mon'];
            $params["{$name}[year]"] = $date['year'];
        }
        return $params;
    }

    /**
     * Serialises the range as form data (timestamps).
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Range value.
     * @return array Form values indexed by element name.
     */
    public function value_to_formdata(stdClass $field, $value): array {
        $range = $this->sanitise($value);
        if ($range === null) {
            return [];
        }

        $formdata = [];
        if ($range['from'] > 0) {
            $formdata['field' . $field->id . 'from'] = $range['from'];
        }
        if ($range['to'] > 0) {
            $formdata['field' . $field->id . 'to'] = $range['to'];
        }
        return $formdata;
    }

    /**
     * Formats the stored date, flagging it when inside the filtered range.
     *
     * @param  stdClass      $field Field descriptor from the API.
     * @param  stdClass|null $data  The customfield_data row of the course, or null.
     * @param  mixed         $value The applied range value, or null.
     * @return array List with at most one value descriptor [{label, matched}].
     */
    public function course_values(stdClass $field, ?stdClass $data, $value): array {
        $stored = (int) ($data->intvalue ?? 0);
        if ($stored <= 0) {
            return [];
        }

        $range = $this->sanitise($value);
        $matched = $range !== null
            && ($range['from'] <= 0 || $stored >= $range['from'])
            && ($range['to'] <= 0 || $stored <= $range['to'] + DAYSECS - 1);

        return [(object) [
            'label' => userdate($stored, get_string('strftimedate', 'langconfig')),
            'matched' => $matched,
        ]];
    }

    /**
     * Builds the EXISTS fragment with the range conditions on intvalue.
     *
     * @param  stdClass $field  Field descriptor from the API.
     * @param  mixed    $value  Untrusted range value.
     * @param  array    $params SQL parameters to append to (by reference).
     * @param  int      $index  Unique parameter counter (by reference).
     * @return string The EXISTS fragment, or '' when both bounds are open.
     */
    public function build_where(stdClass $field, $value, array &$params, int &$index): string {
        $range = $this->sanitise($value);
        if ($range === null) {
            return '';
        }

        $conditions = ['cfd.intvalue > 0'];
        if ($range['from'] > 0) {
            $conditions[] = "cfd.intvalue >= :datefrom{$index}";
            $params["datefrom{$index}"] = $range['from'];
        }
        if ($range['to'] > 0) {
            // Inclusive of the whole "to" day.
            $conditions[] = "cfd.intvalue <= :dateto{$index}";
            $params["dateto{$index}"] = $range['to'] + DAYSECS - 1;
        }
        $params["field{$index}"] = $field->id;
        $sql = "EXISTS (SELECT 1
                          FROM {customfield_data} cfd
                         WHERE cfd.fieldid = :field{$index}
                               AND cfd.instanceid = c.id
                               AND " . implode(' AND ', $conditions) . ')';
        $index++;
        return $sql;
    }

    /**
     * Reads one optional date_selector parameter group as a timestamp.
     *
     * @param  string $name The element name.
     * @return int The timestamp, or 0 when disabled or incomplete.
     */
    private function read_date(string $name): int {
        $raw = optional_param_array($name, [], PARAM_INT);
        if (empty($raw['enabled']) || empty($raw['year'])) {
            return 0;
        }
        return make_timestamp($raw['year'], $raw['month'] ?? 1, $raw['day'] ?? 1);
    }

    /**
     * Normalises a range value.
     *
     * @param  mixed $value Untrusted value.
     * @return array|null ['from' => ts, 'to' => ts] with ints >= 0, or null when both are open.
     */
    private function sanitise($value): ?array {
        if (!is_array($value)) {
            return null;
        }
        $range = [
            'from' => max(0, (int) ($value['from'] ?? 0)),
            'to' => max(0, (int) ($value['to'] ?? 0)),
        ];
        return $range['from'] === 0 && $range['to'] === 0 ? null : $range;
    }
}
