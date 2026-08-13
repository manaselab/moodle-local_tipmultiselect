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
 * Option create/edit page for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.RequireLogin.Missing -- admin_externalpage_setup() handles access control.
require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use core\output\notification;
use local_tipmultiselect\form\option_edit_form;
use local_tipmultiselect\models\category;
use local_tipmultiselect\models\option;

admin_externalpage_setup('local_tipmultiselect_manage');

$id = optional_param('id', 0, PARAM_INT);
$categoryid = optional_param('categoryid', 0, PARAM_INT);

$option = null;
if ($id > 0) {
    $option = option::get($id);
    if ($option === null) {
        throw new moodle_exception('invalidrecordunknown', 'error');
    }
    $categoryid = $option->categoryid;
}

$category = category::get($categoryid);
if ($category === null) {
    throw new moodle_exception('invalidrecordunknown', 'error');
}

$optionsurl = new moodle_url('/local/tipmultiselect/options.php', ['categoryid' => $categoryid]);
$pageurl = new moodle_url(
    '/local/tipmultiselect/edit_option.php',
    $id > 0 ? ['id' => $id] : ['categoryid' => $categoryid]
);
$PAGE->set_url($pageurl);

$form = new option_edit_form($pageurl);
$form->set_data([
    'id' => $option->id ?? 0,
    'categoryid' => $categoryid,
    'shortname' => $option->shortname ?? '',
    'name' => $option->name ?? '',
    'visible' => $option->visible ?? 1,
]);

if ($form->is_cancelled()) {
    redirect($optionsurl);
}

if ($data = $form->get_data()) {
    if ($option === null) {
        $option = new option();
        $option->categoryid = $categoryid;
    }
    $option->shortname = trim($data->shortname);
    $option->name = trim($data->name);
    $option->visible = (int) $data->visible;
    $option->save();

    redirect($optionsurl, get_string('changessaved'), null, notification::NOTIFY_SUCCESS);
}

$heading = $option === null
    ? get_string('addoption', 'local_tipmultiselect')
    : get_string('editoption', 'local_tipmultiselect');

echo $OUTPUT->header();
echo $OUTPUT->heading($heading);
$form->display();
echo $OUTPUT->footer();
