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
 * Course finder filter for core select fields.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\coursefinder\filter;

use context_system;
use local_tipmultiselect\coursefinder\filter_interface;
use local_tipmultiselect\coursefinder\key_labels;
use MoodleQuickForm;
use stdClass;

/**
 * Filter for core customfield_select fields.
 *
 * Multiple autocomplete over the field options; a course matches when its
 * stored value (intvalue, the 1-based index of the option as stored by
 * customfield_select) is ANY of the selected ones.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class select_filter implements filter_interface {
    /**
     * Adds the multiple autocomplete with the field options.
     *
     * @param  MoodleQuickForm $mform The course finder form.
     * @param  stdClass        $field Field descriptor from the API.
     * @param  mixed           $value The currently applied filter value, or null (unused: options are fixed).
     * @return void
     */
    public function add_form_element(MoodleQuickForm $mform, stdClass $field, $value = null): void {
        $mform->addElement(
            'autocomplete',
            'field' . $field->id,
            $field->name,
            $this->get_options($field),
            ['multiple' => true]
        );
    }

    /**
     * Reads the submitted option indexes, discarding forged ones.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @return int[]|null The valid option indexes, or null when none survive.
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
        $indexes = $this->sanitise($field, $submitted);
        return $indexes === [] ? null : $indexes;
    }

    /**
     * Serialises the option indexes as field{id}[n] URL parameters.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Option indexes.
     * @return string[] URL parameters indexed by parameter name.
     */
    public function value_to_params(stdClass $field, $value): array {
        $params = [];
        foreach (array_values((array) $value) as $position => $indexvalue) {
            $params["field{$field->id}[{$position}]"] = (int) $indexvalue;
        }
        return $params;
    }

    /**
     * Serialises the option indexes as form data.
     *
     * @param  stdClass $field Field descriptor from the API.
     * @param  mixed    $value Option indexes.
     * @return array Form values indexed by element name.
     */
    public function value_to_formdata(stdClass $field, $value): array {
        return ['field' . $field->id => array_values((array) $value)];
    }

    /**
     * Formats the stored option name, flagging it when filtered.
     *
     * @param  stdClass      $field Field descriptor from the API.
     * @param  stdClass|null $data  The customfield_data row of the course, or null.
     * @param  mixed         $value The applied option indexes, or null.
     * @return array List with at most one value descriptor [{label, matched}].
     */
    public function course_values(stdClass $field, ?stdClass $data, $value): array {
        $stored = (int) ($data->intvalue ?? 0);
        $options = $this->get_options($field);
        if ($stored <= 0 || !isset($options[$stored])) {
            return [];
        }

        $filtered = $this->sanitise($field, (array) ($value ?? []));
        return [(object) [
            'label' => $options[$stored],
            'matched' => in_array($stored, $filtered, true),
        ]];
    }

    /**
     * Builds the EXISTS fragment with an IN over intvalue.
     *
     * @param  stdClass $field  Field descriptor from the API.
     * @param  mixed    $value  Untrusted option indexes.
     * @param  array    $params SQL parameters to append to (by reference).
     * @param  int      $index  Unique parameter counter (by reference).
     * @return string The EXISTS fragment, or '' when no valid index survives.
     */
    public function build_where(stdClass $field, $value, array &$params, int &$index): string {
        global $DB;

        $indexes = $this->sanitise($field, (array) $value);
        if ($indexes === []) {
            return '';
        }

        [$insql, $inparams] = $DB->get_in_or_equal($indexes, SQL_PARAMS_NAMED, "sel{$index}x");
        $params = array_merge($params, $inparams);
        $params["field{$index}"] = $field->id;
        $sql = "EXISTS (SELECT 1
                          FROM {customfield_data} cfd
                         WHERE cfd.fieldid = :field{$index}
                               AND cfd.instanceid = c.id
                               AND cfd.intvalue $insql)";
        $index++;
        return $sql;
    }

    /**
     * Returns the field options indexed by their stored 1-based index.
     *
     * Mirrors how customfield_select builds its options from configdata.
     * Options of fields with a key label rule show the matching language
     * string instead of the stored text (see key_labels).
     *
     * @param  stdClass $field Field descriptor from the API.
     * @return string[] Formatted option names indexed by stored index.
     */
    private function get_options(stdClass $field): array {
        $raw = trim(str_replace("\r", '', (string) ($field->configdata['options'] ?? '')));
        if ($raw === '') {
            return [];
        }

        $rules = key_labels::get_rules();
        $options = [];
        $lines = preg_split("/\s*\n\s*/", $raw, -1, PREG_SPLIT_NO_EMPTY);
        foreach (array_values($lines) as $position => $line) {
            $options[$position + 1] = key_labels::resolve((string) ($field->shortname ?? ''), $line, $rules)
                ?? format_string($line, true, ['context' => context_system::instance()]);
        }
        return $options;
    }

    /**
     * Keeps only indexes that exist among the field options.
     *
     * @param  stdClass $field  Field descriptor from the API.
     * @param  array    $values Untrusted indexes.
     * @return int[] The valid, unique indexes.
     */
    private function sanitise(stdClass $field, array $values): array {
        $options = $this->get_options($field);
        $indexes = [];
        foreach ($values as $indexvalue) {
            $indexvalue = (int) $indexvalue;
            if (isset($options[$indexvalue]) && !in_array($indexvalue, $indexes, true)) {
                $indexes[] = $indexvalue;
            }
        }
        return $indexes;
    }
}
