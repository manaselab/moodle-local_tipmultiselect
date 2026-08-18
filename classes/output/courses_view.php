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
 * Course finder results view.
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
 * Renderable for the course finder result cards.
 *
 * Pure view: it receives the prepared card items (course record, image
 * URL, score and field values with their matched flag), the total and the
 * already rendered paging bar from the controller; it performs no
 * database access.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class courses_view implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param array  $items         Card items: {course, imageurl, score, fields}.
     * @param int    $total         Total number of matching courses.
     * @param bool   $searched      Whether any effective filter was applied.
     * @param string $pagingbarhtml Rendered paging bar HTML.
     */
    public function __construct(
        /** @var array Card items of the current page. */
        private readonly array $items,
        /** @var int Total number of matching courses. */
        private readonly int $total,
        /** @var bool Whether any effective filter was applied. */
        private readonly bool $searched,
        /** @var string Rendered paging bar HTML. */
        private readonly string $pagingbarhtml,
    ) {
    }

    /**
     * Exports the data for the mustache template.
     *
     * @param  renderer_base $output The renderer.
     * @return array The template context.
     */
    public function export_for_template(renderer_base $output): array {
        $courses = [];
        foreach ($this->items as $item) {
            $fields = [];
            foreach ($item->fields as $field) {
                $fields[] = [
                    'name' => $field->name,
                    'values' => array_map(fn($value) => [
                        'label' => $value->label,
                        'matched' => $value->matched,
                    ], $field->values),
                ];
            }

            $courses[] = [
                'fullname' => format_string($item->course->fullname, true, ['context' => \context_system::instance()]),
                'url' => (new moodle_url('/course/view.php', ['id' => $item->course->id]))->out(false),
                'imageurl' => $item->imageurl,
                'hasscore' => $item->score > 0,
                'scorelabel' => get_string('matchcount', 'local_tipmultiselect', $item->score),
                'hasfields' => $fields !== [],
                'fields' => $fields,
            ];
        }

        return [
            'searched' => $this->searched,
            'hascourses' => $courses !== [],
            'courses' => $courses,
            'totalmessage' => get_string('matchingcourses', 'local_tipmultiselect', $this->total),
            'nocoursesmessage' => get_string('nocourses', 'local_tipmultiselect'),
            'nofiltersmessage' => get_string('nofilters', 'local_tipmultiselect'),
            'pagingbar' => $this->pagingbarhtml,
        ];
    }
}
