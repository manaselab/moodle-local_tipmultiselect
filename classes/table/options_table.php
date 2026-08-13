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
 * Options listing table.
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
use pix_icon;
use stdClass;
use table_sql;

/**
 * SQL table listing the options of a category with their actions.
 *
 * The rows keep the admin-defined order (sortorder); user sorting is
 * disabled on purpose because the order is part of the data.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class options_table extends table_sql {
    /** @var int Category whose options are listed. */
    private int $categoryid;

    /**
     * Defines columns, headers and the SQL of the table.
     *
     * @param string $uniqueid   Unique id of the table.
     * @param int    $categoryid Category whose options are listed.
     */
    public function __construct(string $uniqueid, int $categoryid) {
        parent::__construct($uniqueid);
        $this->categoryid = $categoryid;

        $this->define_columns(['name', 'shortname', 'visible', 'actions']);
        $this->define_headers([
            get_string('name', 'local_tipmultiselect'),
            get_string('shortname', 'local_tipmultiselect'),
            get_string('visible'),
            get_string('actions'),
        ]);
        $this->sortable(false);
        $this->collapsible(false);
        $this->is_downloadable(false);

        $this->set_sql(
            'id, categoryid, shortname, name, sortorder, visible',
            '{local_tipmultiselect_options}',
            'categoryid = :categoryid',
            ['categoryid' => $categoryid]
        );
    }

    /**
     * Forces the admin-defined order regardless of UI sorting.
     *
     * @return string The ORDER BY clause.
     */
    public function get_sql_sort(): string {
        return 'sortorder ASC, id ASC';
    }

    /**
     * Renders the name column formatted for output.
     *
     * @param  stdClass $row The table row.
     * @return string The formatted option name.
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
     * Renders the visible column.
     *
     * @param  stdClass $row The table row.
     * @return string Yes/No in the current language.
     */
    public function col_visible(stdClass $row): string {
        return $row->visible ? get_string('yes') : get_string('no');
    }

    /**
     * Renders the actions column (move, edit, hide/show and delete icons).
     *
     * @param  stdClass $row The table row.
     * @return string The actions HTML.
     */
    public function col_actions(stdClass $row): string {
        global $OUTPUT;

        $baseurl = new moodle_url('/local/tipmultiselect/options.php', [
            'categoryid' => $this->categoryid,
            'id' => $row->id,
            'sesskey' => sesskey(),
        ]);

        $actions = [];

        $actions[] = $OUTPUT->action_icon(
            new moodle_url($baseurl, ['action' => 'moveup']),
            new pix_icon('t/up', get_string('moveup'))
        );
        $actions[] = $OUTPUT->action_icon(
            new moodle_url($baseurl, ['action' => 'movedown']),
            new pix_icon('t/down', get_string('movedown'))
        );
        $actions[] = $OUTPUT->action_icon(
            new moodle_url('/local/tipmultiselect/edit_option.php', ['id' => $row->id]),
            new pix_icon('t/edit', get_string('editoption', 'local_tipmultiselect'))
        );
        if ($row->visible) {
            $actions[] = $OUTPUT->action_icon(
                new moodle_url($baseurl, ['action' => 'hide']),
                new pix_icon('t/hide', get_string('hide'))
            );
        } else {
            $actions[] = $OUTPUT->action_icon(
                new moodle_url($baseurl, ['action' => 'show']),
                new pix_icon('t/show', get_string('show'))
            );
        }
        $actions[] = $OUTPUT->action_icon(
            new moodle_url($baseurl, ['action' => 'delete']),
            new pix_icon('t/delete', get_string('deleteoption', 'local_tipmultiselect'))
        );

        return implode(' ', $actions);
    }
}
