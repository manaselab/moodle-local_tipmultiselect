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
 * Categories management view.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\output;

use moodle_url;
use renderable;
use renderer_base;
use templatable;

/**
 * Renderable for the categories management page.
 *
 * Pure view: it receives the already rendered table HTML and the add URL
 * from the controller; it performs no database access.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class manage_view implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param string     $tablehtml Rendered HTML of the categories table.
     * @param moodle_url $addurl    URL to the category creation form.
     */
    public function __construct(
        /** @var string Rendered HTML of the categories table. */
        private readonly string $tablehtml,
        /** @var moodle_url URL to the category creation form. */
        private readonly moodle_url $addurl,
    ) {
    }

    /**
     * Exports the data for the mustache template.
     *
     * @param  renderer_base $output The renderer.
     * @return array The template context.
     */
    public function export_for_template(renderer_base $output): array {
        return [
            'tablehtml' => $this->tablehtml,
            'addurl' => $this->addurl->out(false),
            'addlabel' => get_string('addcategory', 'local_tipmultiselect'),
        ];
    }
}
