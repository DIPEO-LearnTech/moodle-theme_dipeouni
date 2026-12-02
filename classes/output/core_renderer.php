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

namespace theme_dipeouni\output;

use moodle_url;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/theme/dipeouni/lib.php');

/**
 * Core renderer: brand, header and footer data for the templates.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /**
     * Brand data: logo (theme setting, then site logo) and a monogram fallback.
     *
     * @return array
     */
    public function dipeouni_brand(): array {
        global $SITE;
        $logo = theme_dipeouni_setting_file_url('logo');
        if (!$logo) {
            $core = $this->get_logo_url(null, 150);
            $logo = $core ? $core->out(false) : null;
        }
        $name = format_string($SITE->fullname, true, ['context' => \context_system::instance()]);
        $short = format_string($SITE->shortname, true, ['context' => \context_system::instance()]);
        $words = preg_split('/\s+/', trim($short));
        $initials = \core_text::strtoupper(\core_text::substr($words[0] ?? 'U', 0, 1) .
            (isset($words[1]) ? \core_text::substr($words[1], 0, 1) : ''));
        return [
            'logo' => $logo,
            'haslogo' => !empty($logo),
            'name' => $short,
            'fullname' => $name,
            'tagline' => theme_dipeouni_get_setting('tagline', get_string('defaulttagline', 'theme_dipeouni')),
            'initials' => $initials,
            'homeurl' => (new moodle_url('/'))->out(false),
        ];
    }

    /**
     * Optional call-to-action button in the header.
     *
     * @return array|null
     */
    public function dipeouni_header_cta(): ?array {
        $label = theme_dipeouni_get_setting('headerctalabel');
        $url = theme_dipeouni_get_setting('headerctaurl');
        if ($label === '' || $url === '') {
            return null;
        }
        return ['label' => format_string($label), 'url' => $url];
    }

    /**
     * Footer content.
     *
     * @return array
     */
    public function dipeouni_footer(): array {
        global $CFG;
        $columns = [];
        foreach ([1, 2] as $n) {
            $title = theme_dipeouni_get_setting("footercol{$n}title", get_string("defaultfootercol{$n}title", 'theme_dipeouni'));
            $links = [];
            $raw = theme_dipeouni_get_setting("footercol{$n}links", get_string("defaultfootercol{$n}links", 'theme_dipeouni'));
            foreach (theme_dipeouni_parse_lines($raw, ['text', 'url']) as $link) {
                if ($link['text'] === '' || $link['url'] === '' || !theme_dipeouni_page_enabled($link['url'])) {
                    continue;
                }
                $url = (strpos($link['url'], '/') === 0) ? $CFG->wwwroot . $link['url'] : $link['url'];
                $links[] = ['text' => format_string($link['text']), 'url' => $url];
            }
            if ($links) {
                $columns[] = ['title' => format_string($title), 'links' => $links];
            }
        }
        $social = [];
        foreach (['facebook', 'x', 'linkedin', 'instagram', 'youtube', 'tiktok', 'whatsapp'] as $network) {
            $url = theme_dipeouni_get_setting('social' . $network);
            if ($url !== '') {
                $social[] = ['network' => $network, 'url' => $url, 'label' => get_string('social' . $network, 'theme_dipeouni'),
                    'icon' => $this->dipeouni_social_icon($network)];
            }
        }
        $brand = $this->dipeouni_brand();
        $contact = [];
        foreach (['email' => 'mail', 'phone' => 'phone', 'address' => 'pin'] as $key => $icon) {
            $value = theme_dipeouni_get_setting('contact' . $key);
            if ($value !== '') {
                $url = '';
                if ($key === 'email') {
                    $url = 'mailto:' . $value;
                } else if ($key === 'phone') {
                    $url = 'tel:' . preg_replace('/[^0-9+]/', '', $value);
                }
                $contact[] = ['text' => format_string($value), 'icon' => $icon, 'url' => $url];
            }
        }
        return [
            'brand' => $brand,
            'about' => format_text(
                theme_dipeouni_get_setting('footerabout', get_string('defaultfooterabout', 'theme_dipeouni')),
                FORMAT_PLAIN,
                ['para' => false]
            ),
            'columns' => $columns,
            'social' => $social,
            'hassocial' => !empty($social),
            'contact' => $contact,
            'hascontact' => !empty($contact),
            'copyright' => format_string(theme_dipeouni_get_setting(
                'copyright',
                '© ' . userdate(time(), '%Y') . ' ' . $brand['fullname']
            )),
        ];
    }

    /**
     * Inline SVG for a social network.
     *
     * @param string $network
     * @return string
     */
    protected function dipeouni_social_icon(string $network): string {
        $paths = [
            'facebook' => 'M15 3h-2a4 4 0 0 0-4 4v3H7v4h2v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2z',
            'x' => 'M4 4l16 16M20 4L4 20',
            'linkedin' => 'M4 9h4v11H4zM6 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h4v2a4 4 0 0 1 7 3v6h-4v-6a2 2 0 0 0-4 0v6h-3z',
            'instagram' => 'M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4z'
                . 'm5 5a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm5.5-1.5h.01',
            'youtube' => 'M22 12s0-4-1-5-5-1-9-1-8 0-9 1-1 5-1 5 0 4 1 5 5 1 9 1 8 0 9-1 1-5 1-5zM10 9l5 3-5 3z',
            'tiktok' => 'M14 3v11a3 3 0 1 1-3-3M14 3c1 3 3 4 6 4',
            'whatsapp' => 'M21 12a9 9 0 0 1-13.3 7.9L3 21l1.2-4.5A9 9 0 1 1 21 12z',
        ];
        return '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" ' .
            'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . ($paths[$network] ?? '') . '"/></svg>';
    }

    /**
     * Favicon from the theme setting, if uploaded.
     *
     * @return moodle_url
     */
    public function favicon() {
        $url = theme_dipeouni_setting_file_url('favicon');
        return $url ? new moodle_url($url) : parent::favicon();
    }
}
