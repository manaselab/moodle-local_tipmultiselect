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
 * Options management view.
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
 * Renderable for the options management page of a category.
 *
 * Pure view: it receives the already rendered table HTML and the URLs from
 * the controller; it performs no database access.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class options_view implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param string     $tablehtml Rendered HTML of the options table.
     * @param moodle_url $addurl    URL to the option creation form.
     * @param moodle_url $backurl   URL back to the categories page.
     */
    public function __construct(
        /** @var string Rendered HTML of the options table. */
        private readonly string $tablehtml,
        /** @var moodle_url URL to the option creation form. */
        private readonly moodle_url $addurl,
        /** @var moodle_url URL back to the categories page. */
        private readonly moodle_url $backurl,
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
            'addlabel' => get_string('addoption', 'local_tipmultiselect'),
            'backurl' => $this->backurl->out(false),
            'backlabel' => get_string('backtocategories', 'local_tipmultiselect'),
        ];
    }
}
