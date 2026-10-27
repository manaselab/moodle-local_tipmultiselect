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
 * English language strings for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcategory'] = 'Add category';
$string['addoption'] = 'Add option';
$string['backtocategories'] = 'Back to categories';
$string['categorydeleted'] = 'Category deleted.';
$string['categoryinuse'] = 'The category cannot be deleted: a field is configured with it or some of its options are used by existing data.';
$string['coursefinder'] = 'Course finder';
$string['datefrom'] = 'from';
$string['dateto'] = 'until';
$string['deletecategory'] = 'Delete category';
$string['deletecategoryconfirm'] = 'Are you sure you want to delete the category "{$a}" and all its options?';
$string['deleteoption'] = 'Delete option';
$string['deleteoptionconfirm'] = 'Are you sure you want to delete the option "{$a}"?';
$string['editcategory'] = 'Edit category';
$string['editoption'] = 'Edit option';
$string['errorshortnametaken'] = 'This shortname is already in use.';
$string['filterfields'] = 'Fields available in the course finder';
$string['filterfields_desc'] = 'Course custom fields of type "Multiselect (shared options)" offered as filters in the course finder. Note: once this setting is saved, fields created afterwards stay unselected until it is saved again.';
$string['keylabels'] = 'Option labels by key';
$string['keylabels_desc'] = 'For dropdown menu course fields whose options are neutral keys, show a language string instead of the key in the course finder filters and cards. One field per line with the format <code>fieldshortname|component|prefix</code>, e.g. <code>projectsector|theme_example|sector_</code> shows the string <code>sector_health</code> of <code>theme_example</code> for the option <code>health</code>. When the string does not exist, the option text is shown as is.';
$string['keylabels_invalid'] = 'Malformed lines: {$a}. Use the format fieldshortname|component|prefix.';
$string['managecategories'] = 'Multiselect option categories';
$string['manageoptions'] = 'Options of "{$a}"';
$string['matchall'] = 'Match in every field';
$string['matchany'] = 'At least one match';
$string['matchcount'] = '{$a} match(es)';
$string['matchingcourses'] = '{$a} matching course(s)';
$string['matchmode'] = 'Match mode';
$string['matchmode_help'] = 'How the multiselect filters combine: "At least one match" lists any course sharing at least one selected value (more shared values rank higher); "Match in every field" requires the course to share a value in every filled multiselect filter. Dropdown, checkbox and date filters always restrict the results in both modes.';
$string['name'] = 'Name';
$string['name_help'] = 'Display name shown to users. It supports the Moodle multi-language content filter syntax, e.g. <code>&lt;span lang="en" class="multilang"&gt;Marketing&lt;/span&gt;&lt;span lang="es" class="multilang"&gt;Márketing&lt;/span&gt;</code>. The multi-language content filter must be enabled (applied to content and headings) for the translations to apply. If the third-party filter_multilang2 plugin is installed, the shorter <code>{mlang en}Marketing{mlang}{mlang es}Márketing{mlang}</code> syntax can be used instead.';
$string['nocourses'] = 'No matching courses found.';
$string['nofilters'] = 'Select at least one filter to search.';
$string['optioncount'] = 'Options';
$string['optiondeleted'] = 'Option deleted.';
$string['optionhiddennotdeleted'] = 'The option is used by existing data, so it has been hidden instead of deleted.';
$string['pluginname'] = 'Multiselect field options';
$string['privacy:metadata'] = 'The Multiselect field options plugin only stores the catalogue of option categories and options. It does not store any personal data; user selections are stored by the field plugins that consume it.';
$string['shortname'] = 'Shortname';
$string['shortname_help'] = 'Stable machine name. It is unique within its scope (site for categories, category for options) and is not shown to end users.';
$string['usemyvalues'] = 'Use my profile values';
$string['viewoptions'] = 'Manage options';
