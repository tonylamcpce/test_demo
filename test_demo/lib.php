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
 * Library callbacks for the calculator activity module.
 *
 * @package    mod_calculator
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Supported Moodle features.
 *
 * @param string $feature The feature constant.
 * @return mixed
 */
function calculator_supports($feature) {
    switch ($feature) {
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_SHOW_DESCRIPTION:
            return true;
        case FEATURE_COMPLETION_TRACKS_VIEWS:
            return true;
        case FEATURE_BACKUP_MOODLE2:
            return false;
        default:
            return null;
    }
}

/**
 * Add a calculator instance.
 *
 * @param stdClass $data Form data.
 * @param mod_calculator_mod_form|null $mform The activity form.
 * @return int New instance id.
 */
function calculator_add_instance($data, $mform = null) {
    global $DB;

    $data->timecreated = time();
    $data->timemodified = $data->timecreated;

    return $DB->insert_record('calculator', $data);
}

/**
 * Update a calculator instance.
 *
 * @param stdClass $data Form data.
 * @param mod_calculator_mod_form|null $mform The activity form.
 * @return bool
 */
function calculator_update_instance($data, $mform = null) {
    global $DB;

    $data->timemodified = time();
    $data->id = $data->instance;

    return $DB->update_record('calculator', $data);
}

/**
 * Delete a calculator instance.
 *
 * @param int $id Instance id.
 * @return bool
 */
function calculator_delete_instance($id) {
    global $DB;

    if (!$DB->record_exists('calculator', ['id' => $id])) {
        return false;
    }

    $DB->delete_records('calculator', ['id' => $id]);

    return true;
}
