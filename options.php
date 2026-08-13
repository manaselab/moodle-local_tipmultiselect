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
 * Options management page of a category for local_tipmultiselect.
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
use local_tipmultiselect\models\option;
use local_tipmultiselect\output\options_view;
use local_tipmultiselect\table\options_table;

admin_externalpage_setup('local_tipmultiselect_manage');

$categoryid = required_param('categoryid', PARAM_INT);
$action = optional_param('action', '', PARAM_ALPHA);
$id = optional_param('id', 0, PARAM_INT);

$category = category::get($categoryid);
if ($category === null) {
    throw new moodle_exception('invalidrecordunknown', 'error');
}

$pageurl = new moodle_url('/local/tipmultiselect/options.php', ['categoryid' => $categoryid]);
$PAGE->set_url($pageurl);

if ($action !== '' && $id > 0) {
    require_sesskey();

    $option = option::get($id);
    if ($option === null || $option->categoryid !== $categoryid) {
        throw new moodle_exception('invalidrecordunknown', 'error');
    }

    switch ($action) {
        case 'hide':
            $option->visible = 0;
            $option->save();
            redirect($pageurl);
            break;

        case 'show':
            $option->visible = 1;
            $option->save();
            redirect($pageurl);
            break;

        case 'moveup':
            $option->move(-1);
            redirect($pageurl);
            break;

        case 'movedown':
            $option->move(1);
            redirect($pageurl);
            break;

        case 'delete':
            if (api::is_option_referenced($option->id)) {
                $option->visible = 0;
                $option->save();
                redirect(
                    $pageurl,
                    get_string('optionhiddennotdeleted', 'local_tipmultiselect'),
                    null,
                    notification::NOTIFY_WARNING
                );
            }

            if (optional_param('confirm', 0, PARAM_BOOL)) {
                $option->delete();
                redirect($pageurl, get_string('optiondeleted', 'local_tipmultiselect'), null, notification::NOTIFY_SUCCESS);
            }

            $optionname = format_string($option->name, true, ['context' => context_system::instance()]);
            $confirmurl = new moodle_url($pageurl, [
                'action' => 'delete',
                'id' => $id,
                'confirm' => 1,
                'sesskey' => sesskey(),
            ]);

            echo $OUTPUT->header();
            echo $OUTPUT->confirm(
                get_string('deleteoptionconfirm', 'local_tipmultiselect', $optionname),
                $confirmurl,
                $pageurl
            );
            echo $OUTPUT->footer();
            die();

        default:
            throw new moodle_exception('invalidaction', 'error');
    }
}

$table = new options_table('local-tipmultiselect-options-' . $categoryid, $categoryid);
$table->define_baseurl($pageurl);
ob_start();
$table->out(100, false);
$tablehtml = ob_get_clean();

$view = new options_view(
    $tablehtml,
    new moodle_url('/local/tipmultiselect/edit_option.php', ['categoryid' => $categoryid]),
    new moodle_url('/local/tipmultiselect/manage.php')
);
$renderer = $PAGE->get_renderer('local_tipmultiselect');

$categoryname = format_string($category->name, true, ['context' => context_system::instance()]);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('manageoptions', 'local_tipmultiselect', $categoryname));
echo $renderer->render_options_view($view);
echo $OUTPUT->footer();
