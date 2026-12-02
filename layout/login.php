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

/**
 * Login layout: split screen or centred card over an image.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/theme/dipeouni/lib.php');

$layout = theme_dipeouni_get_setting('loginlayout', 'split');
$image = theme_dipeouni_setting_file_url('loginimage') ?? $OUTPUT->image_url('login-default', 'theme_dipeouni')->out(false);
$points = theme_dipeouni_parse_lines(
    theme_dipeouni_get_setting('loginpoints', get_string('defaultloginpoints', 'theme_dipeouni')),
    ['text']
);

$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), 'escape' => false]),
    'output' => $OUTPUT,
    'bodyattributes' => $OUTPUT->body_attributes(['du-login-page', 'du-login-' . $layout]),
    'login' => [
        'image' => $image,
        'split' => $layout !== 'centered',
        'heading' => format_string(theme_dipeouni_get_setting('loginheading', get_string('defaultloginheading', 'theme_dipeouni'))),
        'text' => format_string(theme_dipeouni_get_setting('logintext', get_string('defaultlogintext', 'theme_dipeouni'))),
        'sideheading' => format_string(theme_dipeouni_get_setting(
            'loginsideheading',
            get_string('defaultloginsideheading', 'theme_dipeouni')
        )),
        'points' => array_map(fn($p) => ['text' => format_string($p['text'])], $points),
        'haspoints' => !empty($points),
    ],
];

echo $OUTPUT->render_from_template('theme_dipeouni/login', $templatecontext);
