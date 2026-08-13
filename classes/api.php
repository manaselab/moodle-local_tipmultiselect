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
 * Public API of local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect;

use context_system;
use local_tipmultiselect\models\category;
use local_tipmultiselect\models\option;

/**
 * Public API of the shared options catalogue.
 *
 * Single entry point for the field plugins (profilefield_tipmultiselect and
 * customfield_tipmultiselect) and any other consumer. All names returned by
 * this class are already passed through format_string(), so multilang
 * syntax resolves to the current user's language.
 *
 * Selected option ids are stored by the field plugins as a comma-wrapped
 * CSV string (e.g. ",3,7,12,"); encode_ids() and decode_ids() implement
 * that shared convention so both plugins behave identically.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api {
    /**
     * Returns all categories as a menu for configuration forms.
     *
     * @return string[] Formatted category names indexed by category id, ordered by name.
     */
    public static function get_categories(): array {
        $menu = [];
        foreach (category::get_all() as $category) {
            $menu[$category->id] = self::format_name($category->name);
        }
        return $menu;
    }

    /**
     * Returns the options of a category as a menu for form elements.
     *
     * @param  int  $categoryid  Category id.
     * @param  bool $onlyvisible Whether to return only visible options.
     * @return string[] Formatted option names indexed by option id, ordered by sortorder.
     */
    public static function get_options(int $categoryid, bool $onlyvisible = true): array {
        $menu = [];
        foreach (option::get_by_category($categoryid, $onlyvisible) as $option) {
            $menu[$option->id] = self::format_name($option->name);
        }
        return $menu;
    }

    /**
     * Returns the formatted names of the given option ids.
     *
     * Ids that no longer exist are silently skipped. Visibility is ignored:
     * a stored selection must keep displaying even if the option was hidden.
     *
     * @param  int[] $ids Option ids.
     * @return string[] Formatted names indexed by option id, in the order of $ids.
     */
    public static function get_option_names(array $ids): array {
        global $DB;

        $ids = self::clean_ids($ids);
        if ($ids === []) {
            return [];
        }

        [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        $records = $DB->get_records_select(option::TABLE, "id $insql", $params, '', 'id, name');

        $names = [];
        foreach ($ids as $id) {
            if (isset($records[$id])) {
                $names[$id] = self::format_name($records[$id]->name);
            }
        }
        return $names;
    }

    /**
     * Filters a list of ids down to options that exist in the given category.
     *
     * Used by the field plugins on save to discard forged or stale ids.
     *
     * @param  int   $categoryid Category the field instance is bound to.
     * @param  int[] $ids        Submitted option ids.
     * @return int[] The valid ids, in the order they were submitted.
     */
    public static function validate_ids(int $categoryid, array $ids): array {
        global $DB;

        $ids = self::clean_ids($ids);
        if ($ids === []) {
            return [];
        }

        [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        $params['categoryid'] = $categoryid;
        $existing = $DB->get_fieldset_select(
            option::TABLE,
            'id',
            "categoryid = :categoryid AND id $insql",
            $params
        );
        $existing = array_map('intval', $existing);

        return array_values(array_intersect($ids, $existing));
    }

    /**
     * Checks whether an option is referenced by any stored field data.
     *
     * Looks into the user profile field data (user_info_data) and the
     * custom field data (customfield_data) of the tipmultiselect field
     * types, matching the comma-wrapped CSV storage format.
     *
     * @param  int $optionid Option id.
     * @return bool True if any user or instance has the option selected.
     */
    public static function is_option_referenced(int $optionid): bool {
        global $DB;

        $pattern = '%,' . $optionid . ',%';

        $sql = "SELECT 1
                  FROM {user_info_data} uda
                  JOIN {user_info_field} uif ON uif.id = uda.fieldid
                 WHERE uif.datatype = :datatype
                       AND " . $DB->sql_like('uda.data', ':pattern');
        if ($DB->record_exists_sql($sql, ['datatype' => 'tipmultiselect', 'pattern' => $pattern])) {
            return true;
        }

        $sql = "SELECT 1
                  FROM {customfield_data} cfd
                  JOIN {customfield_field} cff ON cff.id = cfd.fieldid
                 WHERE cff.type = :type
                       AND " . $DB->sql_like('cfd.charvalue', ':pattern');
        return $DB->record_exists_sql($sql, ['type' => 'tipmultiselect', 'pattern' => $pattern]);
    }

    /**
     * Checks whether a category is in use and therefore cannot be deleted.
     *
     * A category is in use when any tipmultiselect field (profile or custom
     * field) is configured with it, or when any of its options is referenced
     * by stored data.
     *
     * @param  int $categoryid Category id.
     * @return bool True if the category is in use.
     */
    public static function is_category_in_use(int $categoryid): bool {
        global $DB;

        $sql = "datatype = :datatype AND " . $DB->sql_compare_text('param1') . " = :categoryid";
        if (
            $DB->record_exists_select('user_info_field', $sql, [
            'datatype' => 'tipmultiselect',
            'categoryid' => (string) $categoryid,
            ])
        ) {
            return true;
        }

        foreach ($DB->get_records('customfield_field', ['type' => 'tipmultiselect']) as $field) {
            $configdata = json_decode($field->configdata ?: '{}', true);
            if ((int) ($configdata['categoryid'] ?? 0) === $categoryid) {
                return true;
            }
        }

        foreach (option::get_by_category($categoryid) as $option) {
            if (self::is_option_referenced($option->id)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns the users whose profile selections match the course selections.
     *
     * For every tipmultiselect custom field of the course with a non-empty
     * selection, users are matched through the profile fields bound to the
     * SAME option category: a user matches when they share at least one
     * selected option with the course. Deleted users are excluded.
     *
     * This method encapsulates all the matching SQL: if mapping tables are
     * ever introduced for performance, only this method changes.
     *
     * @param  int $courseid Course id.
     * @return int[] Matching user ids.
     */
    public static function get_matching_users(int $courseid): array {
        global $DB;

        // Course selections grouped by option category.
        $sql = "SELECT cfd.id, cff.configdata, cfd.charvalue
                  FROM {customfield_data} cfd
                  JOIN {customfield_field} cff ON cff.id = cfd.fieldid
                  JOIN {customfield_category} cfc ON cfc.id = cff.categoryid
                 WHERE cff.type = :type
                       AND cfc.component = :component
                       AND cfc.area = :area
                       AND cfd.instanceid = :courseid";
        $records = $DB->get_records_sql($sql, [
            'type' => 'tipmultiselect',
            'component' => 'core_course',
            'area' => 'course',
            'courseid' => $courseid,
        ]);

        $optionsbycategory = [];
        foreach ($records as $record) {
            $configdata = json_decode($record->configdata ?: '{}', true);
            $categoryid = (int) ($configdata['categoryid'] ?? 0);
            $optionids = self::decode_ids($record->charvalue);
            if ($categoryid <= 0 || $optionids === []) {
                continue;
            }
            $optionsbycategory[$categoryid] = array_unique(
                array_merge($optionsbycategory[$categoryid] ?? [], $optionids)
            );
        }

        $userids = [];
        foreach ($optionsbycategory as $categoryid => $optionids) {
            // Profile fields bound to the same option category.
            $fieldids = $DB->get_fieldset_select(
                'user_info_field',
                'id',
                "datatype = :datatype AND " . $DB->sql_compare_text('param1') . " = :categoryid",
                ['datatype' => 'tipmultiselect', 'categoryid' => (string) $categoryid]
            );
            if ($fieldids === []) {
                continue;
            }

            [$fieldsql, $params] = $DB->get_in_or_equal($fieldids, SQL_PARAMS_NAMED, 'f');
            $likes = [];
            foreach (array_values($optionids) as $index => $optionid) {
                $likes[] = $DB->sql_like('uda.data', ":opt{$index}");
                $params["opt{$index}"] = '%,' . $optionid . ',%';
            }

            $sql = "SELECT DISTINCT uda.userid
                      FROM {user_info_data} uda
                      JOIN {user} u ON u.id = uda.userid AND u.deleted = 0
                     WHERE uda.fieldid $fieldsql
                           AND (" . implode(' OR ', $likes) . ')';
            foreach ($DB->get_fieldset_sql($sql, $params) as $userid) {
                $userids[(int) $userid] = (int) $userid;
            }
        }

        return array_values($userids);
    }

    /**
     * Returns the course custom fields available as course finder filters.
     *
     * Only tipmultiselect fields of the course area are considered. The
     * admin setting local_tipmultiselect/filterfields (comma-separated
     * field shortnames) restricts the list; when the setting has never
     * been saved, all fields are enabled. Fields without a valid bound
     * category are skipped.
     *
     * @return \stdClass[] Field descriptors (id, shortname, formatted name,
     *                     categoryid) indexed by field id, in field order.
     */
    public static function get_filter_fields(): array {
        $enabled = get_config('local_tipmultiselect', 'filterfields');
        if ($enabled === false) {
            return self::get_course_fields();
        }

        $enabledshortnames = array_values(array_filter(array_map('trim', explode(',', (string) $enabled))));
        return array_filter(
            self::get_course_fields(),
            fn(\stdClass $field): bool => in_array($field->shortname, $enabledshortnames, true)
        );
    }

    /**
     * Returns all valid tipmultiselect course custom fields, unfiltered.
     *
     * Used to build the filterfields admin setting choices; consumers of
     * the course finder must use get_filter_fields() instead, which
     * applies that setting. Fields without a valid bound category are
     * skipped.
     *
     * @return \stdClass[] Field descriptors (id, shortname, formatted name,
     *                     categoryid) indexed by field id, in field order.
     */
    public static function get_course_fields(): array {
        global $DB;

        $sql = "SELECT cff.id, cff.shortname, cff.name, cff.configdata
                  FROM {customfield_field} cff
                  JOIN {customfield_category} cfc ON cfc.id = cff.categoryid
                 WHERE cff.type = :type
                       AND cfc.component = :component
                       AND cfc.area = :area
              ORDER BY cff.sortorder ASC, cff.id ASC";
        $records = $DB->get_records_sql($sql, [
            'type' => 'tipmultiselect',
            'component' => 'core_course',
            'area' => 'course',
        ]);

        $fields = [];
        foreach ($records as $record) {
            $configdata = json_decode($record->configdata ?: '{}', true);
            $categoryid = (int) ($configdata['categoryid'] ?? 0);
            if ($categoryid <= 0) {
                continue;
            }
            $fields[(int) $record->id] = (object) [
                'id' => (int) $record->id,
                'shortname' => $record->shortname,
                'name' => self::format_name($record->name),
                'categoryid' => $categoryid,
            ];
        }
        return $fields;
    }

    /**
     * Returns the user's profile values mapped onto the course finder filters.
     *
     * For each enabled filter field, the values of the user's tipmultiselect
     * profile fields bound to the SAME option category are merged.
     *
     * @param  int $userid User id.
     * @return int[][] Option ids indexed by course custom field id.
     */
    public static function get_profile_prefill(int $userid): array {
        global $DB;

        $fields = self::get_filter_fields();
        if ($fields === []) {
            return [];
        }

        $sql = "SELECT uif.id, uif.param1, uda.data
                  FROM {user_info_field} uif
                  JOIN {user_info_data} uda ON uda.fieldid = uif.id AND uda.userid = :userid
                 WHERE uif.datatype = :datatype";
        $records = $DB->get_records_sql($sql, ['userid' => $userid, 'datatype' => 'tipmultiselect']);

        $valuesbycategory = [];
        foreach ($records as $record) {
            $categoryid = (int) $record->param1;
            $optionids = self::decode_ids($record->data);
            if ($categoryid <= 0 || $optionids === []) {
                continue;
            }
            $valuesbycategory[$categoryid] = array_unique(
                array_merge($valuesbycategory[$categoryid] ?? [], $optionids)
            );
        }

        $prefill = [];
        foreach ($fields as $field) {
            if (!empty($valuesbycategory[$field->categoryid])) {
                $prefill[$field->id] = array_values($valuesbycategory[$field->categoryid]);
            }
        }
        return $prefill;
    }

    /**
     * Returns the visible courses matching the given course finder filters.
     *
     * Semantics: OR within a field (the course has ANY of the selected
     * options) and AND between fields. Filters on unknown or disabled
     * fields, and forged option ids, are discarded. With no effective
     * filter the result is empty (the finder never lists the whole
     * catalogue). The site course and hidden courses are excluded.
     *
     * This method encapsulates all the search SQL: if mapping tables are
     * ever introduced for performance, only this method changes.
     *
     * @param  int[][] $filters Option ids indexed by course custom field id.
     * @param  int     $limit   Maximum number of courses (0 = no limit).
     * @param  int     $offset  Number of courses to skip.
     * @return \stdClass[] Course records (id, fullname, shortname, category)
     *                     indexed by id, ordered by fullname.
     */
    public static function get_matching_courses(array $filters, int $limit = 0, int $offset = 0): array {
        global $DB;

        $query = self::build_courses_where($filters);
        if ($query === null) {
            return [];
        }
        [$where, $params] = $query;

        $sql = "SELECT c.id, c.fullname, c.shortname, c.category
                  FROM {course} c
                 WHERE $where
              ORDER BY c.fullname ASC, c.id ASC";
        return $DB->get_records_sql($sql, $params, $offset, $limit);
    }

    /**
     * Counts the visible courses matching the given course finder filters.
     *
     * @param  int[][] $filters Option ids indexed by course custom field id.
     * @return int The number of matching courses.
     */
    public static function count_matching_courses(array $filters): int {
        global $DB;

        $query = self::build_courses_where($filters);
        if ($query === null) {
            return 0;
        }
        [$where, $params] = $query;

        return $DB->count_records_sql("SELECT COUNT(1) FROM {course} c WHERE $where", $params);
    }

    /**
     * Builds the WHERE clause of the course finder query.
     *
     * @param  int[][] $filters Option ids indexed by course custom field id.
     * @return array|null [where sql, params], or null when no filter survives sanitising.
     */
    private static function build_courses_where(array $filters): ?array {
        global $DB;

        $fields = self::get_filter_fields();

        $where = ['c.visible = 1', 'c.id <> :siteid'];
        $params = ['siteid' => SITEID];
        $index = 0;
        $hasfilter = false;

        foreach ($filters as $fieldid => $optionids) {
            $fieldid = (int) $fieldid;
            if (!isset($fields[$fieldid])) {
                continue;
            }
            $optionids = self::validate_ids($fields[$fieldid]->categoryid, (array) $optionids);
            if ($optionids === []) {
                continue;
            }

            $likes = [];
            foreach ($optionids as $optionid) {
                $likes[] = $DB->sql_like('cfd.charvalue', ":val{$index}");
                $params["val{$index}"] = '%,' . $optionid . ',%';
                $index++;
            }
            $params["field{$index}"] = $fieldid;
            $where[] = "EXISTS (SELECT 1
                                  FROM {customfield_data} cfd
                                 WHERE cfd.fieldid = :field{$index}
                                       AND cfd.instanceid = c.id
                                       AND (" . implode(' OR ', $likes) . '))';
            $index++;
            $hasfilter = true;
        }

        if (!$hasfilter) {
            return null;
        }
        return [implode(' AND ', $where), $params];
    }

    /**
     * Encodes option ids into the shared comma-wrapped CSV storage format.
     *
     * The leading and trailing commas make SQL matching exact:
     * LIKE '%,<id>,%' cannot match a partial id.
     *
     * @param  int[] $ids Option ids.
     * @return string The encoded value (e.g. ",3,7,12,"), or '' for an empty selection.
     */
    public static function encode_ids(array $ids): string {
        $ids = self::clean_ids($ids);
        return $ids === [] ? '' : ',' . implode(',', $ids) . ',';
    }

    /**
     * Decodes a comma-wrapped CSV storage value back into option ids.
     *
     * @param  string|null $value The stored value (e.g. ",3,7,12,", '' or null).
     * @return int[] The decoded option ids.
     */
    public static function decode_ids(?string $value): array {
        if ($value === null || trim($value, ', ') === '') {
            return [];
        }
        return self::clean_ids(explode(',', trim($value, ',')));
    }

    /**
     * Normalises a list of ids: integers, positive, unique, reindexed.
     *
     * @param  array $ids Raw ids.
     * @return int[] Clean ids preserving the original order.
     */
    private static function clean_ids(array $ids): array {
        $clean = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id > 0 && !in_array($id, $clean, true)) {
                $clean[] = $id;
            }
        }
        return $clean;
    }

    /**
     * Formats a category or option name for output.
     *
     * @param  string $name Raw name, possibly containing multilang syntax.
     * @return string The formatted name in the current user's language.
     */
    private static function format_name(string $name): string {
        return format_string($name, true, ['context' => context_system::instance()]);
    }
}
