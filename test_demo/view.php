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
 * View page for the calculator activity module.
 *
 * @package    mod_calculator
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/calculator/lib.php');

$id = optional_param('id', 0, PARAM_INT);
$c = optional_param('c', 0, PARAM_INT);

if ($id) {
    $cm = get_coursemodule_from_id('calculator', $id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
    $calculator = $DB->get_record('calculator', ['id' => $cm->instance], '*', MUST_EXIST);
} else {
    $calculator = $DB->get_record('calculator', ['id' => $c], '*', MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $calculator->course], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('calculator', $calculator->id, $course->id, false, MUST_EXIST);
}

require_login($course, true, $cm);

$context = context_module::instance($cm->id);
require_capability('mod/calculator:view', $context);

$PAGE->set_url('/mod/calculator/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($calculator->name));
$PAGE->set_heading(format_string($course->fullname));

$completion = new completion_info($course);
$completion->set_module_viewed($cm);

echo $OUTPUT->header();

if ($calculator->intro) {
    echo $OUTPUT->box(format_module_intro('calculator', $calculator, $cm->id), 'generalbox mod_introbox', 'calculatorintro');
}

echo html_writer::start_div('calculator-activity', ['data-region' => 'calculator']);
echo html_writer::tag('label', get_string('expression', 'calculator'), ['for' => 'calculator-expression']);
echo html_writer::empty_tag('input', [
    'id' => 'calculator-expression',
    'class' => 'form-control',
    'type' => 'text',
    'inputmode' => 'decimal',
    'autocomplete' => 'off',
    'placeholder' => get_string('expressionplaceholder', 'calculator'),
]);
echo html_writer::tag('button', get_string('calculate', 'calculator'), [
    'class' => 'btn btn-primary mt-3',
    'type' => 'button',
    'data-action' => 'calculate',
]);
echo html_writer::tag('div', '', [
    'class' => 'mt-3 h4',
    'role' => 'status',
    'aria-live' => 'polite',
    'data-region' => 'result',
]);
echo html_writer::end_div();

$PAGE->requires->js_call_amd('mod_calculator/calculator', 'init');

echo $OUTPUT->footer();
