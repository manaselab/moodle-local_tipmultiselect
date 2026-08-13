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
 * Option create/edit form.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

use local_tipmultiselect\models\option;
use moodleform;

/**
 * Form to create or edit an option within a category.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class option_edit_form extends moodleform {
    /**
     * Defines the form fields.
     *
     * @return void
     */
    public function definition(): void {
        $mform = $this->_form;

        $mform->addElement('hidden', 'id', 0);
        $mform->setType('id', PARAM_INT);

        $mform->addElement('hidden', 'categoryid', 0);
        $mform->setType('categoryid', PARAM_INT);

        $mform->addElement('text', 'shortname', get_string('shortname', 'local_tipmultiselect'), ['maxlength' => 100]);
        $mform->setType('shortname', PARAM_TEXT);
        $mform->addRule('shortname', null, 'required');
        $mform->addRule('shortname', get_string('maximumchars', '', 100), 'maxlength', 100);
        $mform->addHelpButton('shortname', 'shortname', 'local_tipmultiselect');

        $mform->addElement('text', 'name', get_string('name', 'local_tipmultiselect'), ['size' => 60]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required');
        $mform->addHelpButton('name', 'name', 'local_tipmultiselect');

        $mform->addElement('advcheckbox', 'visible', get_string('visible'));
        $mform->setDefault('visible', 1);

        $this->add_action_buttons();
    }

    /**
     * Validates that the shortname is unique within the category.
     *
     * @param  array $data  Submitted data.
     * @param  array $files Submitted files.
     * @return array Validation errors indexed by field name.
     */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);

        $existing = option::get_by_shortname((int) $data['categoryid'], trim($data['shortname']));
        if ($existing !== null && $existing->id !== (int) $data['id']) {
            $errors['shortname'] = get_string('errorshortnametaken', 'local_tipmultiselect');
        }

        return $errors;
    }
}
