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
 * Category create/edit page for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.RequireLogin.Missing -- admin_externalpage_setup() handles access control.
require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use core\output\notification;
use local_tipmultiselect\form\category_edit_form;
use local_tipmultiselect\models\category;

admin_externalpage_setup('local_tipmultiselect_manage');

$id = optional_param('id', 0, PARAM_INT);

$manageurl = new moodle_url('/local/tipmultiselect/manage.php');
$pageurl = new moodle_url('/local/tipmultiselect/edit_category.php', $id > 0 ? ['id' => $id] : []);
$PAGE->set_url($pageurl);

$category = null;
if ($id > 0) {
    $category = category::get($id);
    if ($category === null) {
        throw new moodle_exception('invalidrecordunknown', 'error');
    }
}

$form = new category_edit_form($pageurl);
if ($category !== null) {
    $form->set_data([
        'id' => $category->id,
        'shortname' => $category->shortname,
        'name' => $category->name,
    ]);
}

if ($form->is_cancelled()) {
    redirect($manageurl);
}

if ($data = $form->get_data()) {
    if ($category === null) {
        $category = new category();
    }
    $category->shortname = trim($data->shortname);
    $category->name = trim($data->name);
    $category->save();

    redirect($manageurl, get_string('changessaved'), null, notification::NOTIFY_SUCCESS);
}

$heading = $category === null
    ? get_string('addcategory', 'local_tipmultiselect')
    : get_string('editcategory', 'local_tipmultiselect');

echo $OUTPUT->header();
echo $OUTPUT->heading($heading);
$form->display();
echo $OUTPUT->footer();
