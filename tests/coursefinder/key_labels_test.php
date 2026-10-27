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
 * Tests for the dropdown option key labels of local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\coursefinder;

use advanced_testcase;
use local_tipmultiselect\admin\setting_keylabels;
use local_tipmultiselect\coursefinder\filter\select_filter;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for {@see key_labels}.
 *
 * The strings of this plugin stand in for the ones of a theme: the rule
 * "field|local_tipmultiselect|match" maps the key "any" to the existing
 * string "matchany" ("At least one match").
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(key_labels::class)]
#[CoversClass(select_filter::class)]
#[CoversClass(setting_keylabels::class)]
final class key_labels_test extends advanced_testcase {
    /**
     * Builds a dropdown field descriptor as returned by the API.
     *
     * @param  string $shortname The field shortname.
     * @param  string $options   Options, one per line.
     * @return \stdClass The field descriptor.
     */
    private function select_field(string $shortname, string $options): \stdClass {
        return (object) [
            'id' => 1,
            'shortname' => $shortname,
            'name' => 'Field',
            'type' => 'select',
            'configdata' => ['options' => $options],
        ];
    }

    /**
     * Valid lines become rules; blank and malformed lines are skipped.
     */
    public function test_parse(): void {
        $config = "projectsector|theme_manaselab|sector_\r\n"
            . "\n"
            . "  projectstage | theme_manaselab | state_project_  \n"
            . "nopipes\n"
            . "too|many|pipes|here\n"
            . "bad name|theme_manaselab|x_\n"
            . "field|not a component|x_\n"
            . "field|theme_manaselab|bad prefix\n"
            . "plain|local_tipmultiselect|";

        $this->assertSame([
            'projectsector' => ['component' => 'theme_manaselab', 'prefix' => 'sector_'],
            'projectstage' => ['component' => 'theme_manaselab', 'prefix' => 'state_project_'],
            'plain' => ['component' => 'local_tipmultiselect', 'prefix' => ''],
        ], key_labels::parse($config));
    }

    /**
     * A key with an existing string resolves to it; otherwise null.
     */
    public function test_resolve(): void {
        $rules = key_labels::parse("field|local_tipmultiselect|match");

        $this->assertSame(get_string('matchany', 'local_tipmultiselect'), key_labels::resolve('field', 'any', $rules));
        $this->assertSame(get_string('matchall', 'local_tipmultiselect'), key_labels::resolve('field', ' all ', $rules));
        // No string for the key.
        $this->assertNull(key_labels::resolve('field', 'nonexisting', $rules));
        // The text is not a valid string identifier.
        $this->assertNull(key_labels::resolve('field', 'Two words', $rules));
        // Field without rule.
        $this->assertNull(key_labels::resolve('other', 'any', $rules));
        // Component that does not exist.
        $this->assertNull(key_labels::resolve('x', 'any', key_labels::parse('x|local_doesnotexist|match')));
    }

    /**
     * Resolution reads the admin setting when no rules are given.
     */
    public function test_resolve_reads_setting(): void {
        $this->resetAfterTest();

        $this->assertNull(key_labels::resolve('field', 'any'));
        set_config('keylabels', 'field|local_tipmultiselect|match', 'local_tipmultiselect');
        $this->assertSame(get_string('matchany', 'local_tipmultiselect'), key_labels::resolve('field', 'any'));
    }

    /**
     * The dropdown filter shows translated labels in cards, keeping the stored index.
     */
    public function test_select_filter_course_values(): void {
        $this->resetAfterTest();
        $filter = new select_filter();
        $field = $this->select_field('field', "any\nall\nunknown");

        // Without rule the key shows as is.
        $values = $filter->course_values($field, (object) ['intvalue' => 1], null);
        $this->assertSame('any', $values[0]->label);

        set_config('keylabels', 'field|local_tipmultiselect|match', 'local_tipmultiselect');

        $values = $filter->course_values($field, (object) ['intvalue' => 2], [2]);
        $this->assertSame(get_string('matchall', 'local_tipmultiselect'), $values[0]->label);
        $this->assertTrue($values[0]->matched);

        // Key without string falls back to the stored text.
        $values = $filter->course_values($field, (object) ['intvalue' => 3], null);
        $this->assertSame('unknown', $values[0]->label);

        // Other fields are not affected.
        $values = $filter->course_values($this->select_field('other', "any"), (object) ['intvalue' => 1], null);
        $this->assertSame('any', $values[0]->label);
    }

    /**
     * The setting rejects malformed lines and reports their numbers.
     */
    public function test_setting_validation(): void {
        $setting = new setting_keylabels('local_tipmultiselect/keylabels', 'Key labels', '', '', PARAM_RAW_TRIMMED);

        $this->assertTrue($setting->validate(''));
        $this->assertTrue($setting->validate("a|theme_manaselab|sector_\n\nb|local_unknownplugin|x_"));
        $this->assertSame(
            get_string('keylabels_invalid', 'local_tipmultiselect', '2, 3'),
            $setting->validate("a|theme_manaselab|sector_\nbroken\nc|theme_manaselab")
        );
    }
}
