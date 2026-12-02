<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace theme_dipeouni\output\core;

use coursecat_helper;
use core_course_list_element;
use html_writer;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/renderer.php');
require_once($CFG->dirroot . '/theme/dipeouni/lib.php');

/**
 * Course renderer: modern course cards in the catalogue and category listings.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_renderer extends \core_course_renderer {
    /**
     * Renders one course as a card, keeping the attributes core JavaScript relies on.
     *
     * @param coursecat_helper $chelper
     * @param core_course_list_element|stdClass $course
     * @param string $additionalclasses
     * @return string
     */
    protected function coursecat_coursebox(coursecat_helper $chelper, $course, $additionalclasses = '') {
        if ($chelper->get_show_courses() <= self::COURSECAT_SHOW_COURSES_COUNT) {
            return '';
        }
        $card = theme_dipeouni_course_card($course);
        return html_writer::div(
            $this->render_from_template('theme_dipeouni/coursecard', $card),
            trim('coursebox du-coursebox ' . $additionalclasses),
            [
                'data-courseid' => $card['id'],
                'data-type' => self::COURSECAT_TYPE_COURSE,
            ]
        );
    }
}
