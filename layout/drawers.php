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
 * Main layout: Boost's drawers plus the dashboard banner, course hero and activity strip.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->dirroot . '/theme/dipeouni/lib.php');

global $DB, $USER;

$addblockbutton = $OUTPUT->addblockbutton();

if (isloggedin()) {
    $courseindexopen = (get_user_preferences('drawer-open-index', true) == true);
    $blockdraweropen = (get_user_preferences('drawer-open-block') == true);
} else {
    $courseindexopen = false;
    $blockdraweropen = false;
}
if (defined('BEHAT_SITE_RUNNING') && get_user_preferences('behat_keep_drawer_closed') != 1) {
    $blockdraweropen = true;
}

$extraclasses = ['uses-drawers'];
if ($courseindexopen) {
    $extraclasses[] = 'drawer-open-index';
}

$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
if (!$hasblocks) {
    $blockdraweropen = false;
}
$courseindex = core_course_drawer();
if (!$courseindex) {
    $courseindexopen = false;
}

$forceblockdraweropen = $OUTPUT->firstview_fakeblocks();

$secondarynavigation = false;
$overflow = '';
if ($PAGE->has_secondary_navigation()) {
    $tablistnav = $PAGE->has_tablist_secondary_navigation();
    $moremenu = new \core\navigation\output\more_menu($PAGE->secondarynav, 'nav-tabs', true, $tablistnav);
    $secondarynavigation = $moremenu->export_for_template($OUTPUT);
    $overflowdata = $PAGE->secondarynav->get_overflow_menu_data();
    if (!is_null($overflowdata)) {
        $selectmenu = new \core\output\select_menu(
            'tertiarynavigation',
            $overflowdata->urls,
            $overflowdata->selected,
        );
        $selectmenu->set_label($overflowdata->label, $overflowdata->labelattributes);
        $overflow = $selectmenu->export_for_template($OUTPUT);
    }
}

$primary = new core\navigation\output\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$primarymenu = $primary->export_for_template($renderer);
$buildregionmainsettings = !$PAGE->include_region_main_settings_in_header_actions() && !$PAGE->has_secondary_navigation();
$regionmainsettingsmenu = $buildregionmainsettings ? $OUTPUT->region_main_settings_menu() : false;

$header = $PAGE->activityheader;
$headercontent = $header->export_for_template($renderer);

// Dashboard welcome banner.
$dashboard = false;
if ($PAGE->pagelayout === 'mydashboard' && isloggedin() && !isguestuser() && theme_dipeouni_get_setting('dashboardbanner', '1')) {
    $mycourses = enrol_get_my_courses(['summary', 'summaryformat'], 'ul.timeaccess DESC, visible DESC, sortorder ASC');
    $completed = 0;
    $inprogress = 0;
    foreach ($mycourses as $c) {
        $pct = \core_completion\progress::get_course_progress_percentage($c);
        if ($pct !== null && $pct >= 100) {
            $completed++;
        } else {
            $inprogress++;
        }
    }
    $continue = [];
    foreach (array_slice($mycourses, 0, 3, true) as $c) {
        $continue[] = theme_dipeouni_course_card($c);
    }
    $hour = (int) userdate(time(), '%H');
    $greeting = $hour < 12 ? 'greetingmorning' : ($hour < 18 ? 'greetingafternoon' : 'greetingevening');
    $dashboard = [
        'greeting' => get_string($greeting, 'theme_dipeouni', format_string($USER->firstname)),
        'subtitle' => get_string('dashboardsubtitle', 'theme_dipeouni'),
        'enrolled' => count($mycourses),
        'completed' => $completed,
        'inprogress' => $inprogress,
        'continue' => $continue,
        'hascontinue' => !empty($continue),
        'mycoursesurl' => (new moodle_url(theme_dipeouni_page_enabled('/my/courses.php') ? '/my/courses.php' : '/course/index.php'))
            ->out(false),
    ];
    $extraclasses[] = 'du-has-dashboard';
}

// Course hero on the course home page.
$coursehero = false;
if ($PAGE->course->id != SITEID && strpos($PAGE->pagetype, 'course-view-') === 0) {
    $course = $PAGE->course;
    $card = theme_dipeouni_course_card($course);
    $modinfo = get_fast_modinfo($course);
    $completion = new completion_info($course);
    $total = 0;
    $done = 0;
    $resume = null;
    $sections = 0;
    foreach ($modinfo->get_section_info_all() as $section) {
        if ($section->section > 0 && $section->uservisible) {
            $sections++;
        }
    }
    foreach ($modinfo->get_cms() as $cm) {
        if (!$cm->uservisible || $cm->deletioninprogress) {
            continue;
        }
        if ($completion->is_enabled($cm) != COMPLETION_TRACKING_NONE) {
            $total++;
            $state = $completion->get_data($cm, true)->completionstate;
            if (in_array($state, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS])) {
                $done++;
            } else if (!$resume && $cm->url) {
                $resume = ['url' => $cm->url->out(false), 'name' => $cm->get_formatted_name()];
            }
        }
    }
    $context = context_course::instance($course->id);
    $canedit = has_capability('moodle/course:update', $context);
    $coursehero = $card + [
        'sections' => $sections,
        'tracked' => $total,
        'done' => $done,
        'progresslabel' => get_string('doneoftotal', 'theme_dipeouni', (object) ['done' => $done, 'total' => $total]),
        'hasresume' => $card['enrolled'] && $resume !== null,
        'resume' => $resume,
        'started' => $card['enrolled'] && $done > 0,
        'complete' => $total > 0 && $done >= $total,
        'startdate' => $course->startdate ? userdate($course->startdate, get_string('strftimedate', 'langconfig')) : '',
        'canedit' => $canedit,
        'editing' => $PAGE->user_is_editing(),
        'participantsurl' => (new moodle_url('/user/index.php', ['id' => $course->id]))->out(false),
        'gradesurl' => (new moodle_url('/grade/report/index.php', ['id' => $course->id]))->out(false),
    ];
    $extraclasses[] = 'du-has-coursehero';
}

// Progress strip inside activities.
$activitystrip = false;
if (!empty($PAGE->cm) && $PAGE->course->id != SITEID && isloggedin() && !isguestuser()) {
    $pct = \core_completion\progress::get_course_progress_percentage($PAGE->course);
    $activitystrip = [
        'coursename' => format_string($PAGE->course->fullname, true, ['context' => context_course::instance($PAGE->course->id)]),
        'courseurl' => (new moodle_url('/course/view.php', ['id' => $PAGE->course->id]))->out(false),
        'hasprogress' => $pct !== null,
        'progress' => $pct === null ? 0 : (int) round($pct),
    ];
}

$bodyattributes = $OUTPUT->body_attributes($extraclasses);

$coursefullname = ($PAGE->course?->fullname) ? format_string(
    $PAGE->course->fullname,
    true,
    ['context' => context_course::instance($PAGE->course->id), 'escape' => false],
) : '';
$courseurl = $PAGE->course ? new \core\url('/course/view.php', ['id' => $PAGE->course->id]) : null;

$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), 'escape' => false]),
    'output' => $OUTPUT,
    'coursefullname' => $coursefullname,
    'courseurl' => $courseurl ? $courseurl->out(false) : null,
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'bodyattributes' => $bodyattributes,
    'courseindexopen' => $courseindexopen,
    'blockdraweropen' => $blockdraweropen,
    'courseindex' => $courseindex,
    'primarymoremenu' => $primarymenu['moremenu'],
    'secondarymoremenu' => $secondarynavigation ?: false,
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'forceblockdraweropen' => $forceblockdraweropen,
    'regionmainsettingsmenu' => $regionmainsettingsmenu,
    'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
    'overflow' => $overflow,
    'headercontent' => $headercontent,
    'addblockbutton' => $addblockbutton,
    'dashboard' => $dashboard,
    'coursehero' => $coursehero,
    'activitystrip' => $activitystrip,
];

echo $OUTPUT->render_from_template('theme_boost/drawers', $templatecontext);
