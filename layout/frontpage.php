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
 * Site home: a configurable university landing page.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/theme/dipeouni/lib.php');

global $DB, $USER;

$s = fn(string $name, string $default = '') => theme_dipeouni_get_setting($name, $default);
$str = fn(string $id) => get_string($id, 'theme_dipeouni');
$on = fn(string $name) => (bool) $s($name, '1');

$addblockbutton = $OUTPUT->addblockbutton();
$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
$blockdraweropen = $hasblocks && isloggedin() && (get_user_preferences('drawer-open-block') == true);

$primary = new core\navigation\output\primary($PAGE);
$primarymenu = $primary->export_for_template($PAGE->get_renderer('core'));
$loggedin = isloggedin() && !isguestuser();

// Hero.
$hero = false;
if ($on('herosection')) {
    $hero = [
        'kicker' => format_string($s('herokicker', $str('defaultherokicker'))),
        'heading' => format_string($s('heroheading', $str('defaultheroheading'))),
        'text' => format_string($s('herotext', $str('defaultherotext'))),
        'image' => theme_dipeouni_setting_file_url('heroimage') ?? $OUTPUT->image_url('hero-default', 'theme_dipeouni')->out(false),
        'button1' => format_string($s('herobutton1', $str('defaultherobutton1'))),
        'button1url' => $s('herobutton1url', (new moodle_url('/course/index.php'))->out(false)),
        'button2' => $loggedin ? $str('gotodashboard') : format_string($s('herobutton2', $str('defaultherobutton2'))),
        'button2url' => $loggedin
            ? (new moodle_url('/my/'))->out(false)
            : $s('herobutton2url', (new moodle_url('/login/index.php'))->out(false)),
        'search' => $on('herosearch'),
        'searchurl' => (new moodle_url('/course/search.php'))->out(false),
    ];
}

// Stats: manual lines, otherwise live counts.
$stats = [];
if ($on('statssection')) {
    $manual = theme_dipeouni_parse_lines($s('stats'), ['value', 'label']);
    if ($manual) {
        $stats = array_map(fn($x) => ['value' => format_string($x['value']), 'label' => format_string($x['label'])], $manual);
    } else {
        $stats = [
            ['value' => $DB->count_records_select('course', 'id <> ? AND visible = 1', [SITEID]), 'label' => $str('statcourses')],
            [
                'value' => $DB->count_records_select('user', 'deleted = 0 AND suspended = 0 AND id > 2'),
                'label' => $str('statlearners'),
            ],
            ['value' => $DB->count_records('course_categories', ['visible' => 1]), 'label' => $str('statfaculties')],
            ['value' => '24/7', 'label' => $str('statonline')],
        ];
    }
}

// Featured courses: chosen ids or the newest visible courses.
$courses = [];
if ($on('coursessection')) {
    $ids = array_filter(array_map('intval', explode(',', $s('featuredcourses'))));
    $limit = max(1, (int) $s('coursecount', '6'));
    if ($ids) {
        [$in, $params] = $DB->get_in_or_equal($ids);
        $records = $DB->get_records_select('course', "id $in AND visible = 1", $params);
        foreach ($ids as $id) {
            if (isset($records[$id])) {
                $courses[] = theme_dipeouni_course_card($records[$id]);
            }
        }
    } else {
        foreach ($DB->get_records_select('course', 'id <> ? AND visible = 1', [SITEID], 'timecreated DESC', '*', 0, $limit) as $c) {
            $courses[] = theme_dipeouni_course_card($c);
        }
    }
    $courses = array_slice($courses, 0, $limit);
}

// Top-level categories.
$categories = [];
if ($on('categoriessection')) {
    $i = 0;
    foreach (core_course_category::top()->get_children() as $cat) {
        $i++;
        $categories[] = [
            'name' => $cat->get_formatted_name(),
            'count' => $cat->get_courses_count(['recursive' => true]),
            'url' => (new moodle_url('/course/index.php', ['categoryid' => $cat->id]))->out(false),
            'n' => (($i - 1) % 6) + 1,
            'initial' => core_text::strtoupper(core_text::substr($cat->get_formatted_name(), 0, 1)),
        ];
        if ($i >= 8) {
            break;
        }
    }
}

// Features.
$features = [];
if ($on('featuressection')) {
    $i = 0;
    foreach (theme_dipeouni_parse_lines($s('features', $str('defaultfeatures')), ['title', 'text', 'icon']) as $f) {
        $i++;
        $features[] = ['title' => format_string($f['title']), 'text' => format_string($f['text']),
            'icon' => theme_dipeouni_icon($f['icon'] ?: 'book'), 'n' => (($i - 1) % 6) + 1];
    }
}

// Testimonials.
$testimonials = [];
if ($on('testimonialssection')) {
    foreach (theme_dipeouni_parse_lines($s('testimonials', $str('defaulttestimonials')), ['quote', 'name', 'role']) as $t) {
        $words = preg_split('/\s+/', trim($t['name']));
        $initials = core_text::substr($words[0] ?? '', 0, 1) . core_text::substr(end($words) ?: '', 0, 1);
        $testimonials[] = [
            'quote' => format_string($t['quote']),
            'name' => format_string($t['name']),
            'role' => format_string($t['role']),
            'initials' => core_text::strtoupper($initials),
        ];
    }
}

// Partner logos.
$partners = [];
if ($on('partnerssection')) {
    $fs = get_file_storage();
    foreach ($fs->get_area_files(context_system::instance()->id, 'theme_dipeouni', 'partners', 0, 'filename', false) as $file) {
        if ($file->is_valid_image()) {
            $partners[] = ['url' => moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                'theme_dipeouni',
                'partners',
                0,
                $file->get_filepath(),
                $file->get_filename()
            )->out(false), 'name' => $file->get_filename()];
        }
    }
}

$cta = false;
if ($on('ctasection')) {
    $cta = [
        'heading' => format_string($s('ctaheading', $str('defaultctaheading'))),
        'text' => format_string($s('ctatext', $str('defaultctatext'))),
        'button' => format_string($s('ctabutton', $str('defaultctabutton'))),
        'url' => $s('ctaurl', (new moodle_url('/login/signup.php'))->out(false)),
    ];
}

$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), 'escape' => false]),
    'output' => $OUTPUT,
    'bodyattributes' => $OUTPUT->body_attributes(['uses-drawers', 'du-frontpage']),
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'blockdraweropen' => $blockdraweropen,
    'addblockbutton' => $addblockbutton,
    'primarymoremenu' => $primarymenu['moremenu'],
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'hero' => $hero,
    'stats' => $stats,
    'hasstats' => !empty($stats),
    'courses' => $courses,
    'hascourses' => !empty($courses),
    'coursesheading' => format_string($s('coursesheading', $str('defaultcoursesheading'))),
    'allcoursesurl' => (new moodle_url('/course/index.php'))->out(false),
    'categories' => $categories,
    'hascategories' => !empty($categories),
    'categoriesheading' => format_string($s('categoriesheading', $str('defaultcategoriesheading'))),
    'features' => $features,
    'hasfeatures' => !empty($features),
    'featuresheading' => format_string($s('featuresheading', $str('defaultfeaturesheading'))),
    'testimonials' => $testimonials,
    'hastestimonials' => !empty($testimonials),
    'testimonialsheading' => format_string($s('testimonialsheading', $str('defaulttestimonialsheading'))),
    'partners' => $partners,
    'haspartners' => !empty($partners),
    'cta' => $cta,
    'editing' => $PAGE->user_is_editing(),
];

echo $OUTPUT->render_from_template('theme_dipeouni/frontpage', $templatecontext);
