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
 * Categories management page for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.RequireLogin.Missing -- admin_externalpage_setup() handles access control.
require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use core\output\notification;
use local_tipmultiselect\api;
use local_tipmultiselect\models\category;
use local_tipmultiselect\output\manage_view;
use local_tipmultiselect\table\category_table;

admin_externalpage_setup('local_tipmultiselect_manage');

$action = optional_param('action', '', PARAM_ALPHA);
$id = optional_param('id', 0, PARAM_INT);

$pageurl = new moodle_url('/local/tipmultiselect/manage.php');

if ($action === 'delete' && $id > 0) {
    require_sesskey();

    $category = category::get($id);
    if ($category === null) {
        throw new moodle_exception('invalidrecordunknown', 'error');
    }

    if (api::is_category_in_use($category->id)) {
        redirect(
            $pageurl,
            get_string('categoryinuse', 'local_tipmultiselect'),
            null,
            notification::NOTIFY_ERROR
        );
    }

    if (optional_param('confirm', 0, PARAM_BOOL)) {
        $category->delete();
        redirect($pageurl, get_string('categorydeleted', 'local_tipmultiselect'), null, notification::NOTIFY_SUCCESS);
    }

    $categoryname = format_string($category->name, true, ['context' => context_system::instance()]);
    $confirmurl = new moodle_url($pageurl, [
        'action' => 'delete',
        'id' => $id,
        'confirm' => 1,
        'sesskey' => sesskey(),
    ]);

    echo $OUTPUT->header();
    echo $OUTPUT->confirm(
        get_string('deletecategoryconfirm', 'local_tipmultiselect', $categoryname),
        $confirmurl,
        $pageurl
    );
    echo $OUTPUT->footer();
    die();
}

$table = new category_table('local-tipmultiselect-categories');
$table->define_baseurl($pageurl);
ob_start();
$table->out(50, false);
$tablehtml = ob_get_clean();

$view = new manage_view($tablehtml, new moodle_url('/local/tipmultiselect/edit_category.php'));
$renderer = $PAGE->get_renderer('local_tipmultiselect');

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('managecategories', 'local_tipmultiselect'));
echo $renderer->render_manage_view($view);
echo $OUTPUT->footer();
