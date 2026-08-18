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
 * Tests for the public API of local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect;

use advanced_testcase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for {@see api}.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(api::class)]
final class api_test extends advanced_testcase {
    /**
     * Returns the plugin data generator.
     *
     * @return \local_tipmultiselect_generator The plugin generator.
     */
    private function get_generator(): \local_tipmultiselect_generator {
        return $this->getDataGenerator()->get_plugin_generator('local_tipmultiselect');
    }

    /**
     * get_categories() returns all categories indexed by id and ordered by name.
     */
    public function test_get_categories(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $zebra = $generator->create_category(['shortname' => 'zebra', 'name' => 'Zebra']);
        $alpha = $generator->create_category(['shortname' => 'alpha', 'name' => 'Alpha']);

        $categories = api::get_categories();

        $this->assertSame([$alpha->id => 'Alpha', $zebra->id => 'Zebra'], $categories);
    }

    /**
     * get_options() honours category, visibility filter and sortorder.
     */
    public function test_get_options(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $other = $generator->create_category();

        $second = $generator->create_option(['categoryid' => $category->id, 'name' => 'Second', 'sortorder' => 2]);
        $first = $generator->create_option(['categoryid' => $category->id, 'name' => 'First', 'sortorder' => 1]);
        $hidden = $generator->create_option(['categoryid' => $category->id, 'name' => 'Hidden', 'visible' => 0]);
        $generator->create_option(['categoryid' => $other->id, 'name' => 'Other category']);

        $visible = api::get_options($category->id);
        $this->assertSame([$first->id => 'First', $second->id => 'Second'], $visible);

        $all = api::get_options($category->id, false);
        $this->assertArrayHasKey($hidden->id, $all);
        $this->assertCount(3, $all);
    }

    /**
     * Options created without explicit sortorder are appended at the end.
     */
    public function test_option_sortorder_is_appended(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $generator->create_option(['categoryid' => $category->id, 'name' => 'A', 'sortorder' => 5]);
        $appended = $generator->create_option(['categoryid' => $category->id, 'name' => 'B']);

        $this->assertSame(6, $appended->sortorder);
        $this->assertSame(['A', 'B'], array_values(api::get_options($category->id)));
    }

    /**
     * get_option_names() keeps input order, skips missing ids and ignores visibility.
     */
    public function test_get_option_names(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $one = $generator->create_option(['categoryid' => $category->id, 'name' => 'One']);
        $hidden = $generator->create_option(['categoryid' => $category->id, 'name' => 'Hidden', 'visible' => 0]);

        $names = api::get_option_names([$hidden->id, 999999, $one->id]);

        $this->assertSame([$hidden->id => 'Hidden', $one->id => 'One'], $names);
    }

    /**
     * validate_ids() drops forged ids, ids from other categories and duplicates.
     */
    public function test_validate_ids(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $other = $generator->create_category();

        $valid = $generator->create_option(['categoryid' => $category->id]);
        $foreign = $generator->create_option(['categoryid' => $other->id]);

        $result = api::validate_ids($category->id, [
            $valid->id,
            $valid->id,
            $foreign->id,
            999999,
            -3,
            0,
            'abc',
        ]);

        $this->assertSame([$valid->id], $result);
    }

    /**
     * encode_ids() and decode_ids() implement the comma-wrapped CSV convention.
     */
    public function test_encode_decode_ids(): void {
        $this->assertSame('', api::encode_ids([]));
        $this->assertSame('', api::encode_ids([0, -1]));
        $this->assertSame(',3,7,12,', api::encode_ids([3, 7, 12]));
        $this->assertSame(',3,7,', api::encode_ids([3, 7, 3]));

        $this->assertSame([], api::decode_ids(null));
        $this->assertSame([], api::decode_ids(''));
        $this->assertSame([], api::decode_ids(',,'));
        $this->assertSame([3, 7, 12], api::decode_ids(',3,7,12,'));
        $this->assertSame([3, 7, 12], api::decode_ids('3,7,12'));

        $this->assertSame([3, 7, 12], api::decode_ids(api::encode_ids([3, 7, 12])));
    }

    /**
     * Inserts a tipmultiselect profile field definition.
     *
     * @param  string $param1 Bound category id as stored in param1.
     * @return int The field id.
     */
    private function create_profile_field(string $param1 = ''): int {
        global $DB;

        $categoryid = $DB->insert_record('user_info_category', (object) ['name' => 'Other', 'sortorder' => 1]);
        return (int) $DB->insert_record('user_info_field', (object) [
            'shortname' => 'field' . rand(1, 100000),
            'name' => 'Field',
            'datatype' => 'tipmultiselect',
            'description' => '',
            'descriptionformat' => FORMAT_HTML,
            'categoryid' => $categoryid,
            'sortorder' => 1,
            'required' => 0,
            'locked' => 0,
            'visible' => 2,
            'forceunique' => 0,
            'signup' => 0,
            'defaultdata' => '',
            'defaultdataformat' => FORMAT_HTML,
            'param1' => $param1,
        ]);
    }

    /**
     * Stores a profile field value for a user.
     *
     * @param  int    $fieldid Profile field id.
     * @param  int    $userid  User id.
     * @param  string $csv     Stored CSV value.
     * @return void
     */
    private function set_profile_data(int $fieldid, int $userid, string $csv): void {
        global $DB;

        $DB->insert_record('user_info_data', (object) [
            'userid' => $userid,
            'fieldid' => $fieldid,
            'data' => $csv,
            'dataformat' => 0,
        ]);
    }

    /**
     * Inserts a tipmultiselect course custom field definition.
     *
     * @param  int         $categoryid Bound option category id stored in configdata.
     * @param  string|null $shortname  Field shortname (random when null).
     * @return int The field id.
     */
    private function create_course_field(int $categoryid = 0, ?string $shortname = null): int {
        return $this->create_core_field('tipmultiselect', ['categoryid' => $categoryid], $shortname);
    }

    /**
     * Inserts a course custom field definition of any type.
     *
     * @param  string      $type       Custom field type name.
     * @param  array       $configdata Field configdata.
     * @param  string|null $shortname  Field shortname (random when null).
     * @return int The field id.
     */
    private function create_core_field(string $type, array $configdata = [], ?string $shortname = null): int {
        global $DB;

        $now = time();
        $cfcategoryid = $DB->insert_record('customfield_category', (object) [
            'name' => 'Course fields',
            'component' => 'core_course',
            'area' => 'course',
            'contextid' => \context_system::instance()->id,
            'sortorder' => 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
        return (int) $DB->insert_record('customfield_field', (object) [
            'shortname' => $shortname ?? 'field' . rand(1, 100000),
            'name' => 'Field ' . ($shortname ?? ''),
            'type' => $type,
            'categoryid' => $cfcategoryid,
            'configdata' => json_encode($configdata),
            'sortorder' => 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
    }

    /**
     * Stores an integer course custom field value (select, checkbox, date).
     *
     * @param  int $fieldid  Custom field id.
     * @param  int $courseid Course id.
     * @param  int $intvalue Stored integer value.
     * @return void
     */
    private function set_course_intvalue(int $fieldid, int $courseid, int $intvalue): void {
        global $DB;

        $now = time();
        $DB->insert_record('customfield_data', (object) [
            'fieldid' => $fieldid,
            'instanceid' => $courseid,
            'contextid' => \context_course::instance($courseid)->id,
            'intvalue' => $intvalue,
            'value' => (string) $intvalue,
            'valueformat' => 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
    }

    /**
     * Stores a course custom field value.
     *
     * @param  int    $fieldid  Custom field id.
     * @param  int    $courseid Course id.
     * @param  string $csv      Stored CSV value.
     * @return void
     */
    private function set_course_data(int $fieldid, int $courseid, string $csv): void {
        global $DB;

        $now = time();
        $DB->insert_record('customfield_data', (object) [
            'fieldid' => $fieldid,
            'instanceid' => $courseid,
            'contextid' => \context_course::instance($courseid)->id,
            'charvalue' => $csv,
            'value' => $csv,
            'valueformat' => 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
    }

    /**
     * Inserts a tipmultiselect profile field with stored user data.
     *
     * @param  string $csv    Stored CSV value.
     * @param  string $param1 Bound category id as stored in param1.
     * @return void
     */
    private function insert_profile_reference(string $csv, string $param1 = ''): void {
        $fieldid = $this->create_profile_field($param1);
        if ($csv !== '') {
            $user = $this->getDataGenerator()->create_user();
            $this->set_profile_data($fieldid, (int) $user->id, $csv);
        }
    }

    /**
     * Inserts a tipmultiselect custom field with stored data.
     *
     * @param  string $csv        Stored CSV value.
     * @param  int    $categoryid Bound option category id stored in configdata.
     * @return void
     */
    private function insert_customfield_reference(string $csv, int $categoryid = 0): void {
        $fieldid = $this->create_course_field($categoryid);
        if ($csv !== '') {
            $course = $this->getDataGenerator()->create_course();
            $this->set_course_data($fieldid, (int) $course->id, $csv);
        }
    }

    /**
     * get_matching_users() matches users and courses through the same category.
     */
    public function test_get_matching_users(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id, 'name' => 'A']);
        $b = $generator->create_option(['categoryid' => $category->id, 'name' => 'B']);

        $othercategory = $generator->create_category();
        $c = $generator->create_option(['categoryid' => $othercategory->id, 'name' => 'C']);

        $profilefield = $this->create_profile_field((string) $category->id);
        $otherprofilefield = $this->create_profile_field((string) $othercategory->id);

        $course = $this->getDataGenerator()->create_course();
        $coursefield = $this->create_course_field($category->id);
        $this->set_course_data($coursefield, (int) $course->id, api::encode_ids([$a->id]));

        $matcher = $this->getDataGenerator()->create_user();
        $this->set_profile_data($profilefield, (int) $matcher->id, api::encode_ids([$a->id, $b->id]));

        $nonmatcher = $this->getDataGenerator()->create_user();
        $this->set_profile_data($profilefield, (int) $nonmatcher->id, api::encode_ids([$b->id]));

        // Same option id stored in a field bound to ANOTHER category must not match.
        $crosscategory = $this->getDataGenerator()->create_user();
        $this->set_profile_data($otherprofilefield, (int) $crosscategory->id, api::encode_ids([$a->id]));

        $this->assertSame([(int) $matcher->id], api::get_matching_users((int) $course->id));

        // A second course field bound to the other category adds its own matches.
        $coursefield2 = $this->create_course_field($othercategory->id);
        $this->set_course_data($coursefield2, (int) $course->id, api::encode_ids([$c->id]));

        $viaother = $this->getDataGenerator()->create_user();
        $this->set_profile_data($otherprofilefield, (int) $viaother->id, api::encode_ids([$c->id]));

        $this->assertEqualsCanonicalizing(
            [(int) $matcher->id, (int) $viaother->id],
            api::get_matching_users((int) $course->id)
        );

        // Deleted users are excluded.
        $DB->set_field('user', 'deleted', 1, ['id' => $matcher->id]);
        $this->assertSame([(int) $viaother->id], api::get_matching_users((int) $course->id));
    }

    /**
     * get_filter_fields() lists course fields and honours the admin setting.
     */
    public function test_get_filter_fields(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $cat1 = $generator->create_category();
        $cat2 = $generator->create_category();

        $fielda = $this->create_course_field($cat1->id, 'areas');
        $fieldb = $this->create_course_field($cat2->id, 'spaces');
        $this->create_course_field(0, 'broken');

        // Setting never saved: all valid fields enabled; broken one skipped.
        $fields = api::get_filter_fields();
        $this->assertSame([$fielda, $fieldb], array_keys($fields));
        $this->assertSame($cat1->id, $fields[$fielda]->categoryid);
        $this->assertSame('spaces', $fields[$fieldb]->shortname);

        // Setting restricts by shortname.
        set_config('filterfields', 'spaces', 'local_tipmultiselect');
        $this->assertSame([$fieldb], array_keys(api::get_filter_fields()));

        // Explicitly empty setting disables all.
        set_config('filterfields', '', 'local_tipmultiselect');
        $this->assertSame([], api::get_filter_fields());
    }

    /**
     * get_profile_prefill() maps profile values onto filter fields by category.
     */
    public function test_get_profile_prefill(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $cat1 = $generator->create_category();
        $cat2 = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $cat1->id]);
        $b = $generator->create_option(['categoryid' => $cat1->id]);
        $generator->create_option(['categoryid' => $cat2->id]);

        $coursefield1 = $this->create_course_field($cat1->id, 'areas');
        $this->create_course_field($cat2->id, 'spaces');

        $profilefield = $this->create_profile_field((string) $cat1->id);
        $user = $this->getDataGenerator()->create_user();
        $this->set_profile_data($profilefield, (int) $user->id, api::encode_ids([$a->id, $b->id]));

        // Only the field sharing the category is prefilled.
        $this->assertSame([$coursefield1 => [$a->id, $b->id]], api::get_profile_prefill((int) $user->id));

        // A user without profile values gets nothing.
        $other = $this->getDataGenerator()->create_user();
        $this->assertSame([], api::get_profile_prefill((int) $other->id));
    }

    /**
     * get_matching_courses() applies OR within a field and AND between fields.
     */
    public function test_get_matching_courses(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $cat1 = $generator->create_category();
        $cat2 = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $cat1->id]);
        $b = $generator->create_option(['categoryid' => $cat1->id]);
        $x = $generator->create_option(['categoryid' => $cat2->id]);

        $fieldareas = $this->create_course_field($cat1->id, 'areas');
        $fieldspaces = $this->create_course_field($cat2->id, 'spaces');

        $withaandx = $this->getDataGenerator()->create_course(['fullname' => 'Course A+X']);
        $this->set_course_data($fieldareas, (int) $withaandx->id, api::encode_ids([$a->id]));
        $this->set_course_data($fieldspaces, (int) $withaandx->id, api::encode_ids([$x->id]));

        $withb = $this->getDataGenerator()->create_course(['fullname' => 'Course B']);
        $this->set_course_data($fieldareas, (int) $withb->id, api::encode_ids([$b->id]));

        $hidden = $this->getDataGenerator()->create_course(['fullname' => 'Hidden', 'visible' => 0]);
        $this->set_course_data($fieldareas, (int) $hidden->id, api::encode_ids([$a->id]));

        // OR within a field.
        $courses = api::get_matching_courses([$fieldareas => [$a->id, $b->id]]);
        $this->assertEqualsCanonicalizing(
            [(int) $withaandx->id, (int) $withb->id],
            array_map('intval', array_keys($courses))
        );

        // AND between fields.
        $courses = api::get_matching_courses([$fieldareas => [$a->id, $b->id], $fieldspaces => [$x->id]]);
        $this->assertSame([(int) $withaandx->id], array_map('intval', array_keys($courses)));

        // Hidden courses never match.
        $courses = api::get_matching_courses([$fieldareas => [$a->id]]);
        $this->assertSame([(int) $withaandx->id], array_map('intval', array_keys($courses)));
    }

    /**
     * get_matching_courses() sanitises filters and paginates.
     */
    public function test_get_matching_courses_sanitising_and_pagination(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $cat1 = $generator->create_category();
        $cat2 = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $cat1->id]);
        $foreign = $generator->create_option(['categoryid' => $cat2->id]);

        $fieldareas = $this->create_course_field($cat1->id, 'areas');

        $course1 = $this->getDataGenerator()->create_course(['fullname' => 'Alpha']);
        $course2 = $this->getDataGenerator()->create_course(['fullname' => 'Beta']);
        $this->set_course_data($fieldareas, (int) $course1->id, api::encode_ids([$a->id]));
        $this->set_course_data($fieldareas, (int) $course2->id, api::encode_ids([$a->id]));

        // No filters, forged ids only, unknown field or foreign-category ids: empty.
        $this->assertSame([], api::get_matching_courses([]));
        $this->assertSame(0, api::count_matching_courses([]));
        $this->assertSame([], api::get_matching_courses([$fieldareas => [999999]]));
        $this->assertSame([], api::get_matching_courses([999999 => [$a->id]]));
        $this->assertSame([], api::get_matching_courses([$fieldareas => [$foreign->id]]));

        // Count and pagination ordered by fullname.
        $this->assertSame(2, api::count_matching_courses([$fieldareas => [$a->id]]));
        $page1 = api::get_matching_courses([$fieldareas => [$a->id]], 1, 0);
        $page2 = api::get_matching_courses([$fieldareas => [$a->id]], 1, 1);
        $this->assertSame([(int) $course1->id], array_map('intval', array_keys($page1)));
        $this->assertSame([(int) $course2->id], array_map('intval', array_keys($page2)));
    }

    /**
     * The select filter matches by stored option index with OR semantics.
     */
    public function test_select_filter_matching(): void {
        $this->resetAfterTest();

        $fieldid = $this->create_core_field('select', ['options' => "Red\nBlue"], 'colours');

        $red = $this->getDataGenerator()->create_course(['fullname' => 'Red course']);
        $blue = $this->getDataGenerator()->create_course(['fullname' => 'Blue course']);
        $this->set_course_intvalue($fieldid, (int) $red->id, 1);
        $this->set_course_intvalue($fieldid, (int) $blue->id, 2);

        $this->assertSame([(int) $red->id], array_map('intval', array_keys(api::get_matching_courses([$fieldid => [1]]))));
        $this->assertCount(2, api::get_matching_courses([$fieldid => [1, 2]]));

        // Forged indexes are discarded; with nothing left the search is empty.
        $this->assertSame([], api::get_matching_courses([$fieldid => [9, -1]]));
    }

    /**
     * The checkbox filter is a tri-state and ignores courses without data.
     */
    public function test_checkbox_filter_matching(): void {
        $this->resetAfterTest();

        $fieldid = $this->create_core_field('checkbox', [], 'certified');

        $checked = $this->getDataGenerator()->create_course(['fullname' => 'Checked']);
        $unchecked = $this->getDataGenerator()->create_course(['fullname' => 'Unchecked']);
        $this->getDataGenerator()->create_course(['fullname' => 'No data']);
        $this->set_course_intvalue($fieldid, (int) $checked->id, 1);
        $this->set_course_intvalue($fieldid, (int) $unchecked->id, 0);

        $this->assertSame(
            [(int) $checked->id],
            array_map('intval', array_keys(api::get_matching_courses([$fieldid => 1])))
        );
        // The "no" state only matches courses WITH a stored value of 0.
        $this->assertSame(
            [(int) $unchecked->id],
            array_map('intval', array_keys(api::get_matching_courses([$fieldid => 0])))
        );
        // Anything else means "any": no effective filter, empty search.
        $this->assertSame([], api::get_matching_courses([$fieldid => 'x']));
    }

    /**
     * The date filter applies an optional inclusive range.
     */
    public function test_date_filter_matching(): void {
        $this->resetAfterTest();

        $fieldid = $this->create_core_field('date', [], 'opening');

        $january = $this->getDataGenerator()->create_course(['fullname' => 'January']);
        $march = $this->getDataGenerator()->create_course(['fullname' => 'March']);
        $jants = make_timestamp(2026, 1, 15);
        $marts = make_timestamp(2026, 3, 10);
        $this->set_course_intvalue($fieldid, (int) $january->id, $jants);
        $this->set_course_intvalue($fieldid, (int) $march->id, $marts);

        $feb = make_timestamp(2026, 2, 1);

        $this->assertSame(
            [(int) $march->id],
            array_map('intval', array_keys(api::get_matching_courses([$fieldid => ['from' => $feb]])))
        );
        $this->assertSame(
            [(int) $january->id],
            array_map('intval', array_keys(api::get_matching_courses([$fieldid => ['to' => $feb]])))
        );
        // The "to" bound includes the whole day.
        $this->assertCount(1, api::get_matching_courses([$fieldid => ['from' => $marts, 'to' => $marts]]));
        // Inverted range yields no results.
        $this->assertSame([], api::get_matching_courses([$fieldid => ['from' => $marts, 'to' => $jants]]));
    }

    /**
     * Filters of different field types combine with AND.
     */
    public function test_mixed_type_filters_combine_with_and(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id]);

        $areasfield = $this->create_course_field($category->id, 'areas');
        $selectfield = $this->create_core_field('select', ['options' => "Lab\nClassroom"], 'spacetype');

        $both = $this->getDataGenerator()->create_course(['fullname' => 'Both']);
        $this->set_course_data($areasfield, (int) $both->id, api::encode_ids([$a->id]));
        $this->set_course_intvalue($selectfield, (int) $both->id, 1);

        $onlyareas = $this->getDataGenerator()->create_course(['fullname' => 'Only areas']);
        $this->set_course_data($areasfield, (int) $onlyareas->id, api::encode_ids([$a->id]));

        $this->assertSame(
            [(int) $both->id],
            array_map('intval', array_keys(api::get_matching_courses([
                $areasfield => [$a->id],
                $selectfield => [1],
            ])))
        );
    }

    /**
     * get_course_fields() lists the supported core types with their type.
     */
    public function test_get_course_fields_includes_core_types(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $tipfield = $this->create_course_field($category->id, 'areas');
        $selectfield = $this->create_core_field('select', ['options' => "A\nB"], 'sel');
        $checkboxfield = $this->create_core_field('checkbox', [], 'chk');
        $datefield = $this->create_core_field('date', [], 'dat');
        $this->create_core_field('text', [], 'txt');

        $fields = api::get_course_fields();
        $this->assertSame([$tipfield, $selectfield, $checkboxfield, $datefield], array_keys($fields));
        $this->assertSame('select', $fields[$selectfield]->type);
        $this->assertSame(['options' => "A\nB"], $fields[$selectfield]->configdata);
    }

    /**
     * search_courses() scores by matched values and orders by relevance.
     */
    public function test_search_courses_scoring_and_order(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id]);
        $b = $generator->create_option(['categoryid' => $category->id]);
        $c = $generator->create_option(['categoryid' => $category->id]);
        $fieldid = $this->create_course_field($category->id, 'areas');

        $three = $this->getDataGenerator()->create_course(['fullname' => 'ZZZ three matches']);
        $this->set_course_data($fieldid, (int) $three->id, api::encode_ids([$a->id, $b->id, $c->id]));
        $one = $this->getDataGenerator()->create_course(['fullname' => 'AAA one match']);
        $this->set_course_data($fieldid, (int) $one->id, api::encode_ids([$a->id]));

        $results = api::search_courses([$fieldid => [$a->id, $b->id, $c->id]], 'any');

        // Higher score first, despite the alphabetical order saying otherwise.
        $this->assertSame(
            [(int) $three->id, (int) $one->id],
            array_map('intval', array_keys($results))
        );
        $this->assertEquals(3, reset($results)->score);
        $this->assertEquals(1, end($results)->score);
        $this->assertSame(2, api::count_search_courses([$fieldid => [$a->id, $b->id, $c->id]], 'any'));
    }

    /**
     * Mode 'any' rescues partial matches that mode 'all' excludes.
     */
    public function test_search_courses_mode_any_vs_all(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $cat1 = $generator->create_category();
        $cat2 = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $cat1->id]);
        $s = $generator->create_option(['categoryid' => $cat2->id]);
        $areas = $this->create_course_field($cat1->id, 'areas');
        $skills = $this->create_course_field($cat2->id, 'skills');

        $both = $this->getDataGenerator()->create_course(['fullname' => 'Both']);
        $this->set_course_data($areas, (int) $both->id, api::encode_ids([$a->id]));
        $this->set_course_data($skills, (int) $both->id, api::encode_ids([$s->id]));

        $partial = $this->getDataGenerator()->create_course(['fullname' => 'Partial']);
        $this->set_course_data($areas, (int) $partial->id, api::encode_ids([$a->id]));

        $filters = [$areas => [$a->id], $skills => [$s->id]];

        // Any: both courses appear, the double match first.
        $any = api::search_courses($filters, 'any');
        $this->assertSame(
            [(int) $both->id, (int) $partial->id],
            array_map('intval', array_keys($any))
        );

        // All: only the course matching every multiselect field.
        $all = api::search_courses($filters, 'all');
        $this->assertSame([(int) $both->id], array_map('intval', array_keys($all)));
    }

    /**
     * Core-type filters stay hard in 'any' mode.
     */
    public function test_search_courses_hard_filters_apply_in_any_mode(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id]);
        $areas = $this->create_course_field($category->id, 'areas');
        $checkbox = $this->create_core_field('checkbox', [], 'certified');

        $certified = $this->getDataGenerator()->create_course(['fullname' => 'Certified']);
        $this->set_course_data($areas, (int) $certified->id, api::encode_ids([$a->id]));
        $this->set_course_intvalue($checkbox, (int) $certified->id, 1);

        $uncertified = $this->getDataGenerator()->create_course(['fullname' => 'Uncertified']);
        $this->set_course_data($areas, (int) $uncertified->id, api::encode_ids([$a->id]));
        $this->set_course_intvalue($checkbox, (int) $uncertified->id, 0);

        $results = api::search_courses([$areas => [$a->id], $checkbox => 1], 'any');
        $this->assertSame([(int) $certified->id], array_map('intval', array_keys($results)));
    }

    /**
     * get_course_card_data() flags exactly the matched values per field.
     */
    public function test_get_course_card_data(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id, 'name' => 'Alpha']);
        $b = $generator->create_option(['categoryid' => $category->id, 'name' => 'Beta']);
        $areas = $this->create_course_field($category->id, 'areas');
        $selectfield = $this->create_core_field('select', ['options' => "Lab\nClassroom"], 'space');

        $course = $this->getDataGenerator()->create_course();
        $this->set_course_data($areas, (int) $course->id, api::encode_ids([$a->id, $b->id]));
        $this->set_course_intvalue($selectfield, (int) $course->id, 2);

        $cards = api::get_course_card_data([(int) $course->id], [$areas => [$a->id], $selectfield => [1]]);
        $card = $cards[(int) $course->id];

        // Multiselect: Alpha matched, Beta not.
        $labels = array_map(fn($v) => [$v->label, $v->matched], $card[$areas]->values);
        $this->assertSame([['Alpha', true], ['Beta', false]], $labels);

        // Select: stored Classroom (2), filtered Lab (1) → shown, not matched.
        $this->assertSame('Classroom', $card[$selectfield]->values[0]->label);
        $this->assertFalse($card[$selectfield]->values[0]->matched);

        // A course without values yields an empty card.
        $bare = $this->getDataGenerator()->create_course();
        $cards = api::get_course_card_data([(int) $bare->id], []);
        $this->assertSame([], $cards[(int) $bare->id]);
    }

    /**
     * The course finder form keeps offering hidden options that are selected.
     *
     * Regression test: "use my profile values" pointing at an option hidden
     * after being stored must still render the selection in the filter.
     */
    public function test_course_finder_form_keeps_hidden_selected_option(): void {
        global $PAGE;
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $hidden = $generator->create_option(['categoryid' => $category->id, 'name' => 'Hidden', 'visible' => 0]);
        $fieldid = $this->create_course_field($category->id, 'areas');

        $PAGE->set_url(new \moodle_url('/local/tipmultiselect/courses.php'));
        $fields = api::get_filter_fields();
        $form = new \local_tipmultiselect\form\courses_filter_form(
            new \moodle_url('/local/tipmultiselect/courses.php'),
            ['fields' => $fields, 'filters' => [$fieldid => [$hidden->id]]],
            'get'
        );
        $form->set_data(['field' . $fieldid => [$hidden->id]]);

        $html = $form->render();
        $this->assertMatchesRegularExpression(
            '/<option value="' . $hidden->id . '"[^>]*selected[^>]*>Hidden</',
            $html
        );

        // Without an applied filter the hidden option is not offered.
        $emptyform = new \local_tipmultiselect\form\courses_filter_form(
            new \moodle_url('/local/tipmultiselect/courses.php'),
            ['fields' => $fields, 'filters' => []],
            'get'
        );
        $this->assertStringNotContainsString('>Hidden<', $emptyform->render());
    }

    /**
     * get_matching_users() returns an empty list when the course selects nothing.
     */
    public function test_get_matching_users_empty_course(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id]);

        $profilefield = $this->create_profile_field((string) $category->id);
        $user = $this->getDataGenerator()->create_user();
        $this->set_profile_data($profilefield, (int) $user->id, api::encode_ids([$a->id]));

        // Course without any tipmultiselect data.
        $course = $this->getDataGenerator()->create_course();
        $this->assertSame([], api::get_matching_users((int) $course->id));

        // Course field exists but with an empty selection.
        $coursefield = $this->create_course_field($category->id);
        $this->set_course_data($coursefield, (int) $course->id, '');
        $this->assertSame([], api::get_matching_users((int) $course->id));
    }

    /**
     * is_option_referenced() detects profile and custom field data, with exact id matching.
     */
    public function test_is_option_referenced(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $option = $generator->create_option(['categoryid' => $category->id]);

        $this->assertFalse(api::is_option_referenced($option->id));

        // A partial id match must not count: ",<id>0," does not reference <id>.
        $this->insert_profile_reference(',' . $option->id . '0,');
        $this->assertFalse(api::is_option_referenced($option->id));

        $this->insert_profile_reference(api::encode_ids([$option->id]));
        $this->assertTrue(api::is_option_referenced($option->id));

        $other = $generator->create_option(['categoryid' => $category->id]);
        $this->assertFalse(api::is_option_referenced($other->id));

        $this->insert_customfield_reference(api::encode_ids([$other->id]));
        $this->assertTrue(api::is_option_referenced($other->id));
    }

    /**
     * is_category_in_use() detects configured fields and referenced options.
     */
    public function test_is_category_in_use(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $fresh = $generator->create_category();
        $this->assertFalse(api::is_category_in_use($fresh->id));

        // Configured in a profile field definition.
        $byprofile = $generator->create_category();
        $this->insert_profile_reference('', (string) $byprofile->id);
        $this->assertTrue(api::is_category_in_use($byprofile->id));

        // Configured in a custom field definition.
        $bycustom = $generator->create_category();
        $this->insert_customfield_reference('', $bycustom->id);
        $this->assertTrue(api::is_category_in_use($bycustom->id));

        // Not configured anywhere, but one of its options is referenced.
        $byoption = $generator->create_category();
        $option = $generator->create_option(['categoryid' => $byoption->id]);
        $this->insert_profile_reference(api::encode_ids([$option->id]));
        $this->assertTrue(api::is_category_in_use($byoption->id));
    }

    /**
     * Names with multilang syntax resolve to the current language.
     */
    public function test_names_resolve_multilang(): void {
        global $CFG;
        require_once($CFG->libdir . '/filterlib.php');

        $this->resetAfterTest();
        $generator = $this->get_generator();

        filter_set_global_state('multilang', TEXTFILTER_ON);
        set_config('filterall', 1);
        set_config('stringfilters', 'multilang');
        \filter_manager::reset_caches();

        $name = '<span lang="en" class="multilang">Marketing EN</span>'
            . '<span lang="es" class="multilang">Marketing ES</span>';
        $category = $generator->create_category(['name' => $name]);
        $option = $generator->create_option(['categoryid' => $category->id, 'name' => $name]);

        // Tests run with language 'en': the English span must win.
        $this->assertSame('Marketing EN', api::get_categories()[$category->id]);
        $this->assertSame('Marketing EN', api::get_options($category->id)[$option->id]);
        $this->assertSame('Marketing EN', api::get_option_names([$option->id])[$option->id]);
    }
}
