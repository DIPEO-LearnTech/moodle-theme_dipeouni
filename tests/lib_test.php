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

namespace theme_dipeouni;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/theme/dipeouni/lib.php');

/**
 * Unit tests for the theme library.
 *
 * @package    theme_dipeouni
 * @copyright  2026 DIPEO LearnTech (Pty) Ltd
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_dipeouni_parse_lines')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_dipeouni_presets')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_dipeouni_get_pre_scss')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_dipeouni_course_card')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_dipeouni_page_enabled')]
final class lib_test extends \advanced_testcase {
    /**
     * Pipe-separated lines are split into named fields, and blank lines are skipped.
     */
    public function test_parse_lines(): void {
        $items = theme_dipeouni_parse_lines("A|One|book\n\n B | Two ", ['title', 'text', 'icon']);
        $this->assertCount(2, $items);
        $this->assertSame(['title' => 'A', 'text' => 'One', 'icon' => 'book'], $items[0]);
        $this->assertSame(['title' => 'B', 'text' => 'Two', 'icon' => ''], $items[1]);
    }

    /**
     * Every preset has four valid hex colours.
     *
     */
    public function test_presets(): void {
        foreach (theme_dipeouni_presets() as $colours) {
            $this->assertCount(4, $colours);
            foreach ($colours as $colour) {
                $this->assertMatchesRegularExpression('/^#[0-9A-F]{6}$/i', $colour);
            }
        }
    }

    /**
     * The pre-SCSS uses the chosen preset and ignores invalid custom colours.
     *
     */
    public function test_pre_scss(): void {
        $this->resetAfterTest();
        set_config('preset', 'emerald', 'theme_dipeouni');
        set_config('primarycolour', 'not-a-colour', 'theme_dipeouni');
        $scss = theme_dipeouni_get_pre_scss(\theme_config::load('dipeouni'));
        $this->assertStringContainsString('$du-primary: #059669;', $scss);
        set_config('primarycolour', '#123456', 'theme_dipeouni');
        $scss = theme_dipeouni_get_pre_scss(\theme_config::load('dipeouni'));
        $this->assertStringContainsString('$du-primary: #123456;', $scss);
    }

    /**
     * Course cards report enrolment and the activity count.
     *
     */
    public function test_course_card(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course(['fullname' => 'Card course']);
        $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $user = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($user);
        $card = theme_dipeouni_course_card($course);
        $this->assertSame('Card course', $card['name']);
        $this->assertTrue($card['enrolled']);
        $this->assertSame(1, $card['activities']);
    }

    /**
     * Links to pages the site has switched off are detected.
     *
     */
    public function test_page_enabled(): void {
        $this->resetAfterTest();
        set_config('enablemycourses', 1);
        set_config('enabledashboard', 1);
        $this->assertTrue(theme_dipeouni_page_enabled('/my/courses.php'));
        $this->assertTrue(theme_dipeouni_page_enabled('/my/'));
        set_config('enablemycourses', 0);
        set_config('enabledashboard', 0);
        $this->assertFalse(theme_dipeouni_page_enabled('/my/courses.php'));
        $this->assertFalse(theme_dipeouni_page_enabled('/my/'));
        $this->assertTrue(theme_dipeouni_page_enabled('/course/index.php'));
    }
}
