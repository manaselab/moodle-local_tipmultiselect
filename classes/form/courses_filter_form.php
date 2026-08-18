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
 * Course finder filter form.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

use local_tipmultiselect\coursefinder\filter_factory;
use moodleform;

/**
 * GET form with one multiselect autocomplete per enabled filter field.
 *
 * Uses the GET method on purpose: searches are shareable URLs and the
 * pagination can preserve the filters.
 *
 * Custom data:
 * - fields: filter field descriptors as returned by api::get_filter_fields().
 * - filters: currently applied filter values indexed by field id.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class courses_filter_form extends moodleform {
    /**
     * Defines one autocomplete per filter field plus the action buttons.
     *
     * @return void
     */
    public function definition(): void {
        $mform = $this->_form;

        $filters = $this->_customdata['filters'] ?? [];
        foreach ($this->_customdata['fields'] as $field) {
            $filter = filter_factory::get($field->type);
            if ($filter === null) {
                continue;
            }
            $filter->add_form_element($mform, $field, $filters[$field->id] ?? null);
        }

        $mform->addElement('select', 'mode', get_string('matchmode', 'local_tipmultiselect'), [
            'any' => get_string('matchany', 'local_tipmultiselect'),
            'all' => get_string('matchall', 'local_tipmultiselect'),
        ]);
        $mform->setType('mode', PARAM_ALPHA);
        $mform->setDefault('mode', 'any');
        $mform->addHelpButton('mode', 'matchmode', 'local_tipmultiselect');

        $buttons = [];
        $buttons[] = $mform->createElement('submit', 'submitbutton', get_string('search'));
        $buttons[] = $mform->createElement('submit', 'myvalues', get_string('usemyvalues', 'local_tipmultiselect'));
        $mform->addGroup($buttons, 'buttonar', '', ' ', false);
    }
}
