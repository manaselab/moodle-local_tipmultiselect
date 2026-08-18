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
 * Course finder page for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use core_course\external\course_summary_exporter;
use local_tipmultiselect\api;
use local_tipmultiselect\coursefinder\filter_factory;
use local_tipmultiselect\form\courses_filter_form;
use local_tipmultiselect\output\courses_view;

require_login();

$context = context_system::instance();
$PAGE->set_context($context);

$fields = api::get_filter_fields();

// Sanitised filters from the request, read by each field type filter.
$filters = [];
foreach ($fields as $field) {
    $filter = filter_factory::get($field->type);
    if ($filter === null) {
        continue;
    }
    $value = $filter->read_value($field);
    if ($value !== null) {
        $filters[$field->id] = $value;
    }
}

// Match mode for the multiselect filters (whitelisted).
$mode = optional_param('mode', 'any', PARAM_ALPHA);
$mode = $mode === 'all' ? 'all' : 'any';

// My values action: replace the filters with the profile prefill and
// redirect to a clean, shareable URL.
if (optional_param('myvalues', '', PARAM_RAW) !== '') {
    $prefillurl = new moodle_url('/local/tipmultiselect/courses.php', ['mode' => $mode]);
    foreach (api::get_profile_prefill((int) $USER->id) as $fieldid => $optionids) {
        $field = $fields[$fieldid] ?? null;
        $filter = $field === null ? null : filter_factory::get($field->type);
        if ($filter === null) {
            continue;
        }
        foreach ($filter->value_to_params($field, $optionids) as $name => $paramvalue) {
            $prefillurl->param($name, $paramvalue);
        }
    }
    redirect($prefillurl);
}

$page = optional_param('page', 0, PARAM_INT);
$perpage = 20;

// Canonical URL with the sanitised filters only (also used by the paging bar).
$pageurl = new moodle_url('/local/tipmultiselect/courses.php', ['mode' => $mode]);
$formdata = ['mode' => $mode];
foreach ($filters as $fieldid => $value) {
    $field = $fields[$fieldid];
    $filter = filter_factory::get($field->type);
    foreach ($filter->value_to_params($field, $value) as $name => $paramvalue) {
        $pageurl->param($name, $paramvalue);
    }
    $formdata += $filter->value_to_formdata($field, $value);
}
$PAGE->set_url($pageurl);
$PAGE->set_title(get_string('coursefinder', 'local_tipmultiselect'));
$PAGE->set_heading(get_string('coursefinder', 'local_tipmultiselect'));

$form = new courses_filter_form($pageurl, ['fields' => $fields, 'filters' => $filters], 'get');
$form->set_data($formdata);

$searched = $filters !== [];
$items = [];
$total = 0;
$pagingbarhtml = '';
if ($searched) {
    $total = api::count_search_courses($filters, $mode);
    $courses = api::search_courses($filters, $mode, $perpage, $page * $perpage);
    $cards = api::get_course_card_data(array_keys($courses), $filters);

    foreach ($courses as $course) {
        $imageurl = course_summary_exporter::get_course_image($course);
        if (!$imageurl) {
            $imageurl = $OUTPUT->get_generated_image_for_id($course->id);
        }
        $items[] = (object) [
            'course' => $course,
            'imageurl' => $imageurl,
            'score' => (int) $course->score,
            'fields' => array_values($cards[(int) $course->id] ?? []),
        ];
    }

    $pagingbar = new paging_bar($total, $page, $perpage, $pageurl);
    $pagingbarhtml = $OUTPUT->render($pagingbar);
}

$view = new courses_view($items, $total, $searched, $pagingbarhtml);
$renderer = $PAGE->get_renderer('local_tipmultiselect');

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('coursefinder', 'local_tipmultiselect'));
$form->display();
echo $renderer->render_courses_view($view);
echo $OUTPUT->footer();
