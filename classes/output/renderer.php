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
 * Plugin renderer.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\output;

use plugin_renderer_base;

/**
 * Renderer for local_tipmultiselect views.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class renderer extends plugin_renderer_base {
    /**
     * Renders the categories management view.
     *
     * @param  manage_view $view The view to render.
     * @return string The rendered HTML.
     */
    public function render_manage_view(manage_view $view): string {
        return $this->render_from_template(
            'local_tipmultiselect/manage_view',
            $view->export_for_template($this)
        );
    }

    /**
     * Renders the options management view of a category.
     *
     * @param  options_view $view The view to render.
     * @return string The rendered HTML.
     */
    public function render_options_view(options_view $view): string {
        return $this->render_from_template(
            'local_tipmultiselect/options_view',
            $view->export_for_template($this)
        );
    }

    /**
     * Renders the course finder results view.
     *
     * @param  courses_view $view The view to render.
     * @return string The rendered HTML.
     */
    public function render_courses_view(courses_view $view): string {
        return $this->render_from_template(
            'local_tipmultiselect/courses_view',
            $view->export_for_template($this)
        );
    }
}
