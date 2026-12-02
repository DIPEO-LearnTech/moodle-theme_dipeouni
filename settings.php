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
 * Settings for DIPEO Modern University.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    require_once(__DIR__ . '/lib.php');
    $c = 'theme_dipeouni';
    $str = fn(string $id) => get_string($id, $c);
    $reset = 'theme_reset_all_caches';
    $settings = new theme_boost_admin_settingspage_tabs('themesettingdipeouni', $str('configtitle'));

    // Add a stored-file setting that resets theme caches when changed.
    $file = function (admin_settingpage $page, string $name, array $options = []) use ($c, $str, $reset) {
        $s = new admin_setting_configstoredfile(
            "$c/$name",
            $str($name),
            $str($name . '_desc'),
            $name,
            0,
            $options + ['maxfiles' => 1, 'accepted_types' => ['web_image']]
        );
        $s->set_updatedcallback($reset);
        $page->add($s);
    };
    $text = function (admin_settingpage $page, string $name, string $default = '', $type = PARAM_TEXT) use ($c, $str) {
        $page->add(new admin_setting_configtext("$c/$name", $str($name), $str($name . '_desc'), $default, $type));
    };
    $area = function (admin_settingpage $page, string $name, string $default = '') use ($c, $str) {
        $page->add(new admin_setting_configtextarea("$c/$name", $str($name), $str($name . '_desc'), $default));
    };
    $check = function (admin_settingpage $page, string $name, int $default = 1) use ($c, $str) {
        $page->add(new admin_setting_configcheckbox("$c/$name", $str($name), $str($name . '_desc'), $default));
    };

    // Brand.
    $page = new admin_settingpage('theme_dipeouni_brand', $str('tabbrand'));
    $presets = [];
    foreach (array_keys(theme_dipeouni_presets()) as $key) {
        $presets[$key] = $str('preset' . $key);
    }
    $s = new admin_setting_configselect("$c/preset", $str('preset'), $str('preset_desc'), 'indigo', $presets);
    $s->set_updatedcallback($reset);
    $page->add($s);
    foreach (['primarycolour', 'accentcolour', 'darkcolour', 'gradientcolour'] as $name) {
        $s = new admin_setting_configcolourpicker("$c/$name", $str($name), $str($name . '_desc'), '');
        $s->set_updatedcallback($reset);
        $page->add($s);
    }
    $fonts = ['manrope' => 'Manrope', 'inter' => 'Inter', 'jakarta' => 'Plus Jakarta Sans', 'system' => $str('fontsystem')];
    $s = new admin_setting_configselect("$c/font", $str('font'), $str('font_desc'), 'manrope', $fonts);
    $s->set_updatedcallback($reset);
    $page->add($s);
    $s = new admin_setting_configselect(
        "$c/radius",
        $str('radius'),
        $str('radius_desc'),
        'soft',
        ['sharp' => $str('radiussharp'), 'soft' => $str('radiussoft'), 'round' => $str('radiusround')]
    );
    $s->set_updatedcallback($reset);
    $page->add($s);
    $file($page, 'logo', ['accepted_types' => ['.png', '.svg', '.jpg', '.webp']]);
    $file($page, 'favicon', ['accepted_types' => ['.png', '.ico', '.svg']]);
    $text($page, 'tagline');
    $text($page, 'headerctalabel');
    $text($page, 'headerctaurl', '', PARAM_URL);
    $settings->add($page);

    // Home page.
    $page = new admin_settingpage('theme_dipeouni_home', $str('tabhome'));
    $page->add(new admin_setting_heading("$c/headinghero", $str('headinghero'), ''));
    $check($page, 'herosection');
    $file($page, 'heroimage');
    $text($page, 'herokicker');
    $text($page, 'heroheading');
    $area($page, 'herotext');
    $check($page, 'herosearch');
    $text($page, 'herobutton1');
    $text($page, 'herobutton1url', '', PARAM_URL);
    $text($page, 'herobutton2');
    $text($page, 'herobutton2url', '', PARAM_URL);
    $page->add(new admin_setting_heading("$c/headingsections", $str('headingsections'), ''));
    $check($page, 'statssection');
    $area($page, 'stats');
    $check($page, 'coursessection');
    $text($page, 'coursesheading');
    $text($page, 'featuredcourses', '', PARAM_SEQUENCE);
    $text($page, 'coursecount', '6', PARAM_INT);
    $check($page, 'categoriessection');
    $text($page, 'categoriesheading');
    $check($page, 'featuressection');
    $text($page, 'featuresheading');
    $area($page, 'features');
    $check($page, 'testimonialssection');
    $text($page, 'testimonialsheading');
    $area($page, 'testimonials');
    $check($page, 'partnerssection');
    $file($page, 'partners', ['maxfiles' => 12]);
    $check($page, 'ctasection');
    $text($page, 'ctaheading');
    $area($page, 'ctatext');
    $text($page, 'ctabutton');
    $text($page, 'ctaurl', '', PARAM_URL);
    $settings->add($page);

    // Courses and dashboard.
    $page = new admin_settingpage('theme_dipeouni_courses', $str('tabcourses'));
    $file($page, 'defaultcourseimage');
    $check($page, 'dashboardbanner');
    $settings->add($page);

    // Login.
    $page = new admin_settingpage('theme_dipeouni_login', $str('tablogin'));
    $page->add(new admin_setting_configselect(
        "$c/loginlayout",
        $str('loginlayout'),
        $str('loginlayout_desc'),
        'split',
        ['split' => $str('loginsplit'), 'centered' => $str('logincentered')]
    ));
    $file($page, 'loginimage');
    $text($page, 'loginheading');
    $text($page, 'logintext');
    $text($page, 'loginsideheading');
    $area($page, 'loginpoints');
    $settings->add($page);

    // Footer.
    $page = new admin_settingpage('theme_dipeouni_footer', $str('tabfooter'));
    $area($page, 'footerabout');
    foreach ([1, 2] as $n) {
        $text($page, "footercol{$n}title");
        $area($page, "footercol{$n}links");
    }
    $text($page, 'contactemail');
    $text($page, 'contactphone');
    $text($page, 'contactaddress');
    foreach (['facebook', 'x', 'linkedin', 'instagram', 'youtube', 'tiktok', 'whatsapp'] as $network) {
        $page->add(new admin_setting_configtext("$c/social$network", $str("social$network"), '', '', PARAM_URL));
    }
    $text($page, 'copyright');
    $settings->add($page);

    // Advanced.
    $page = new admin_settingpage('theme_dipeouni_advanced', $str('tabadvanced'));
    foreach (['scsspre', 'scss'] as $name) {
        $s = new admin_setting_scsscode("$c/$name", $str($name), $str($name . '_desc'), '', PARAM_RAW);
        $s->set_updatedcallback($reset);
        $page->add($s);
    }
    $settings->add($page);
}
