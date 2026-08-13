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
 * Categories listing table.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\table;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/tablelib.php');

use context_system;
use moodle_url;
use stdClass;
use table_sql;

/**
 * SQL table listing the option categories with their actions.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class category_table extends table_sql {
    /**
     * Defines columns, headers and the SQL of the table.
     *
     * @param string $uniqueid Unique id of the table.
     */
    public function __construct(string $uniqueid) {
        parent::__construct($uniqueid);

        $this->define_columns(['name', 'shortname', 'optioncount', 'actions']);
        $this->define_headers([
            get_string('name', 'local_tipmultiselect'),
            get_string('shortname', 'local_tipmultiselect'),
            get_string('optioncount', 'local_tipmultiselect'),
            get_string('actions'),
        ]);
        $this->sortable(true, 'name', SORT_ASC);
        $this->no_sorting('actions');
        $this->collapsible(false);
        $this->is_downloadable(false);

        $optioncountsql = '(SELECT COUNT(1)
                              FROM {local_tipmultiselect_options} o
                             WHERE o.categoryid = c.id)';
        $this->set_sql(
            "c.id, c.shortname, c.name, $optioncountsql AS optioncount",
            '{local_tipmultiselect_category} c',
            '1 = 1'
        );
    }

    /**
     * Renders the name column formatted for output.
     *
     * @param  stdClass $row The table row.
     * @return string The formatted category name.
     */
    public function col_name(stdClass $row): string {
        return format_string($row->name, true, ['context' => context_system::instance()]);
    }

    /**
     * Renders the shortname column.
     *
     * @param  stdClass $row The table row.
     * @return string The escaped shortname.
     */
    public function col_shortname(stdClass $row): string {
        return s($row->shortname);
    }

    /**
     * Renders the option count as a link to the options page.
     *
     * @param  stdClass $row The table row.
     * @return string The linked option count.
     */
    public function col_optioncount(stdClass $row): string {
        $optionsurl = new moodle_url('/local/tipmultiselect/options.php', ['categoryid' => $row->id]);
        return \html_writer::link($optionsurl, (string) $row->optioncount);
    }

    /**
     * Renders the actions column (options, edit and delete icons).
     *
     * @param  stdClass $row The table row.
     * @return string The actions HTML.
     */
    public function col_actions(stdClass $row): string {
        global $OUTPUT;

        $actions = [];

        $optionsurl = new moodle_url('/local/tipmultiselect/options.php', ['categoryid' => $row->id]);
        $actions[] = $OUTPUT->action_icon(
            $optionsurl,
            new \pix_icon('t/viewdetails', get_string('viewoptions', 'local_tipmultiselect'))
        );

        $editurl = new moodle_url('/local/tipmultiselect/edit_category.php', ['id' => $row->id]);
        $actions[] = $OUTPUT->action_icon(
            $editurl,
            new \pix_icon('t/edit', get_string('editcategory', 'local_tipmultiselect'))
        );

        $deleteurl = new moodle_url('/local/tipmultiselect/manage.php', [
            'action' => 'delete',
            'id' => $row->id,
            'sesskey' => sesskey(),
        ]);
        $actions[] = $OUTPUT->action_icon(
            $deleteurl,
            new \pix_icon('t/delete', get_string('deletecategory', 'local_tipmultiselect'))
        );

        return implode(' ', $actions);
    }
}
