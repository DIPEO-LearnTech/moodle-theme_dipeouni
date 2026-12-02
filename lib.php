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
 * Library functions for DIPEO Modern University.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Colour presets: primary, accent, dark surface, gradient end.
 *
 * @return array
 */
function theme_dipeouni_presets(): array {
    return [
        'indigo' => ['#4F46E5', '#F59E0B', '#111432', '#06B6D4'],
        'emerald' => ['#059669', '#F97316', '#062925', '#0EA5E9'],
        'crimson' => ['#BE123C', '#F59E0B', '#1F0A14', '#7C3AED'],
        'ocean' => ['#0369A1', '#22C55E', '#082032', '#14B8A6'],
        'royal' => ['#6D28D9', '#EC4899', '#1A1033', '#2563EB'],
        'sunset' => ['#EA580C', '#2563EB', '#1C1917', '#DB2777'],
    ];
}

/**
 * Fonts bundled with the theme (SIL Open Font License).
 *
 * @return array key => [family name, file]
 */
function theme_dipeouni_fonts(): array {
    return [
        'manrope' => ['Manrope', 'Manrope-latin.woff2'],
        'inter' => ['Inter', 'Inter-latin.woff2'],
        'jakarta' => ['Plus Jakarta Sans', 'PlusJakartaSans-latin.woff2'],
    ];
}

/**
 * Returns a theme setting, or the default when it is empty.
 *
 * @param string $name
 * @param string $default
 * @return string
 */
function theme_dipeouni_get_setting(string $name, string $default = ''): string {
    $value = get_config('theme_dipeouni', $name);
    return ($value === false || trim((string) $value) === '') ? $default : (string) $value;
}

/**
 * Whether a site-relative page is switched on (Moodle can turn off the dashboard and My courses).
 *
 * @param string $url Site-relative or absolute URL.
 * @return bool
 */
function theme_dipeouni_page_enabled(string $url): bool {
    global $CFG;
    $path = rtrim((string) parse_url($url, PHP_URL_PATH), '/');
    if ($path === '/my/courses.php') {
        return !isset($CFG->enablemycourses) || !empty($CFG->enablemycourses);
    }
    if ($path === '/my' || $path === '/my/index.php') {
        return !isset($CFG->enabledashboard) || !empty($CFG->enabledashboard);
    }
    return true;
}

/**
 * Splits a "one item per line, fields separated by |" setting into arrays.
 *
 * @param string $text
 * @param array $keys Field names in order.
 * @return array
 */
function theme_dipeouni_parse_lines(string $text, array $keys): array {
    $items = [];
    foreach (preg_split('/\R/', $text) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts = array_map('trim', explode('|', $line));
        $item = [];
        foreach ($keys as $i => $key) {
            $item[$key] = $parts[$i] ?? '';
        }
        $items[] = $item;
    }
    return $items;
}

/**
 * Main SCSS: Boost's preset followed by the theme's own layers.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_dipeouni_get_main_scss_content($theme) {
    global $CFG;
    $scss = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    foreach (['tokens', 'base', 'components', 'course', 'pages'] as $file) {
        $scss .= "\n" . file_get_contents($CFG->dirroot . '/theme/dipeouni/scss/' . $file . '.scss');
    }
    return $scss;
}

/**
 * Variables injected before compiling, so Bootstrap and the theme use the chosen palette and font.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_dipeouni_get_pre_scss($theme) {
    global $CFG;
    $presets = theme_dipeouni_presets();
    $preset = $theme->settings->preset ?? 'indigo';
    [$primary, $accent, $dark, $grad] = $presets[$preset] ?? $presets['indigo'];
    $pick = function (string $name, string $fallback) use ($theme): string {
        $value = trim((string) ($theme->settings->$name ?? ''));
        return preg_match('/^#[0-9a-fA-F]{3,8}$/', $value) ? $value : $fallback;
    };
    $fonts = theme_dipeouni_fonts();
    $font = $theme->settings->font ?? 'manrope';
    $family = isset($fonts[$font]) ? "'" . $fonts[$font][0] . "', " : '';
    $radius = ['sharp' => 8, 'soft' => 14, 'round' => 20][$theme->settings->radius ?? 'soft'] ?? 14;

    $scss = '$du-primary: ' . $pick('primarycolour', $primary) . ";\n";
    $scss .= '$du-accent: ' . $pick('accentcolour', $accent) . ";\n";
    $scss .= '$du-dark: ' . $pick('darkcolour', $dark) . ";\n";
    $scss .= '$du-grad-end: ' . $pick('gradientcolour', $grad) . ";\n";
    $scss .= '$du-radius: ' . $radius . "px;\n";
    $scss .= '$du-font: ' . $family . "system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;\n";
    $scss .= file_get_contents($CFG->dirroot . '/theme/dipeouni/scss/pre.scss');
    if (!empty($theme->settings->scsspre)) {
        $scss .= "\n" . $theme->settings->scsspre;
    }
    return $scss;
}

/**
 * Font faces and the administrator's raw SCSS, appended last.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_dipeouni_get_extra_scss($theme) {
    $css = '';
    foreach (theme_dipeouni_fonts() as [$family, $file]) {
        $css .= "@font-face { font-family: '$family'; font-style: normal; font-weight: 100 900; font-display: swap; " .
            "src: url('[[font:theme_dipeouni|$file]]') format('woff2'); }\n";
    }
    if (!empty($theme->settings->scss)) {
        $css .= "\n" . $theme->settings->scss;
    }
    return $css;
}

/**
 * Serves files uploaded in the theme settings.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_dipeouni_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    $areas = ['logo', 'logodark', 'favicon', 'heroimage', 'loginimage', 'partners', 'defaultcourseimage'];
    if ($context->contextlevel == CONTEXT_SYSTEM && in_array($filearea, $areas)) {
        $theme = theme_config::load('dipeouni');
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    }
    send_file_not_found();
}

/**
 * URL of a file uploaded to a theme setting, or null.
 *
 * @param string $setting
 * @return string|null
 */
function theme_dipeouni_setting_file_url(string $setting): ?string {
    $theme = theme_config::load('dipeouni');
    $url = $theme->setting_file_url($setting, $setting);
    return $url ? (new moodle_url($url))->out(false) : null;
}

/**
 * Card data for one course: image, category, teachers, progress and enrolment state.
 *
 * @param stdClass|core_course_list_element $course
 * @return array
 */
function theme_dipeouni_course_card($course): array {
    global $USER, $OUTPUT;
    if (!($course instanceof core_course_list_element)) {
        $course = new core_course_list_element($course);
    }
    $context = context_course::instance($course->id);
    $image = '';
    foreach ($course->get_course_overviewfiles() as $file) {
        if ($file->is_valid_image()) {
            $image = moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                null,
                $file->get_filepath(),
                $file->get_filename()
            )->out(false);
            break;
        }
    }
    if (!$image) {
        $image = theme_dipeouni_setting_file_url('defaultcourseimage') ?? '';
    }
    $pattern = '';
    if (!$image) {
        $pattern = $OUTPUT->get_generated_image_for_id($course->id);
    }
    $category = core_course_category::get($course->category, IGNORE_MISSING, true);
    $teachers = [];
    foreach ($course->get_course_contacts() as $contact) {
        $teachers[] = $contact['username'];
        if (count($teachers) >= 2) {
            break;
        }
    }
    $summary = trim(html_to_text(format_text($course->summary, $course->summaryformat, ['context' => $context]), 0, false));
    if (core_text::strlen($summary) > 140) {
        $summary = core_text::substr($summary, 0, 137) . '...';
    }
    $enrolled = isloggedin() && !isguestuser() && is_enrolled($context, $USER, '', true);
    $progress = null;
    if ($enrolled) {
        $value = \core_completion\progress::get_course_progress_percentage(get_course($course->id));
        $progress = $value === null ? null : (int) round($value);
    }
    $count = count(get_fast_modinfo($course->id)->get_cms());
    return [
        'id' => $course->id,
        'name' => format_string($course->fullname, true, ['context' => $context]),
        'url' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
        'image' => $image,
        'pattern' => $pattern,
        'category' => $category ? format_string($category->get_formatted_name()) : '',
        'summary' => $summary,
        'teachers' => implode(', ', $teachers),
        'hasteachers' => !empty($teachers),
        'enrolled' => $enrolled,
        'hasprogress' => $progress !== null,
        'progress' => $progress ?? 0,
        'activities' => $count,
    ];
}

/**
 * Line icon as inline SVG.
 *
 * @param string $key One of: book, video, award, users, clock, globe, chart, shield, phone, chat, cap, lab.
 * @return string
 */
function theme_dipeouni_icon(string $key): string {
    $icons = [
        'book' => '<path d="M4 4h6a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4z"/><path d="M20 4h-6a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h7z"/>',
        'video' => '<rect x="3" y="5" width="13" height="14" rx="2"/><path d="M16 10l5-3v10l-5-3z"/>',
        'award' => '<circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/>'
            . '<path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'chart' => '<path d="M3 3v18h18"/><path d="M7 15v3M12 10v8M17 6v12"/>',
        'shield' => '<path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z"/><path d="M9 12l2 2 4-4"/>',
        'phone' => '<rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/>',
        'chat' => '<path d="M21 12a8 8 0 0 1-11.8 7L3 21l2-5.5A8 8 0 1 1 21 12z"/>',
        'cap' => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>',
        'lab' => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/><path d="M7 15h10"/>',
    ];
    return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" ' .
        'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($icons[$key] ?? $icons['book']) . '</svg>';
}
