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
 * Theme configuration for DIPEO Modern University.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/lib.php');

$THEME->name = 'dipeouni';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->editor_scss = [];
$THEME->usefallback = true;
$THEME->scss = function ($theme) {
    return theme_dipeouni_get_main_scss_content($theme);
};
$THEME->prescsscallback = 'theme_dipeouni_get_pre_scss';
$THEME->extrascsscallback = 'theme_dipeouni_get_extra_scss';

$drawers = ['file' => 'drawers.php', 'regions' => ['side-pre'], 'defaultregion' => 'side-pre'];
$THEME->layouts = [
    'base' => ['file' => 'drawers.php', 'regions' => []],
    'standard' => $drawers,
    'course' => $drawers + ['options' => ['langmenu' => true]],
    'coursecategory' => $drawers,
    'incourse' => $drawers,
    'frontpage' => ['file' => 'frontpage.php', 'regions' => ['side-pre'], 'defaultregion' => 'side-pre',
        'options' => ['nonavbar' => true]],
    'admin' => $drawers,
    'mycourses' => $drawers + ['options' => ['nonavbar' => true]],
    'mydashboard' => $drawers + ['options' => ['nonavbar' => true, 'langmenu' => true]],
    'mypublic' => $drawers,
    'login' => ['file' => 'login.php', 'regions' => [], 'options' => ['langmenu' => true]],
    'popup' => ['file' => 'columns1.php', 'regions' => [], 'options' => ['nofooter' => true, 'nonavbar' => true,
        'activityheader' => ['notitle' => true, 'nocompletion' => true, 'nodescription' => true]]],
    'frametop' => ['file' => 'columns1.php', 'regions' => [], 'options' => ['nofooter' => true, 'nocoursefooter' => true,
        'activityheader' => ['nocompletion' => true]]],
    'embedded' => ['file' => 'embedded.php', 'regions' => ['side-pre'], 'defaultregion' => 'side-pre'],
    'maintenance' => ['file' => 'maintenance.php', 'regions' => []],
    'print' => ['file' => 'columns1.php', 'regions' => [], 'options' => ['nofooter' => true, 'nonavbar' => false,
        'noactivityheader' => true]],
    'redirect' => ['file' => 'embedded.php', 'regions' => []],
    'report' => $drawers,
    'secure' => ['file' => 'secure.php', 'regions' => ['side-pre'], 'defaultregion' => 'side-pre',
        'options' => ['activityheader' => ['notitle' => false]]],
];

$THEME->enable_dock = false;
$THEME->yuicssmodules = [];
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;
$THEME->activityheaderconfig = ['notitle' => true];
