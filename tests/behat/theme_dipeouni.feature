# This file is part of Moodle - https://moodle.org/
#
# Moodle is free software: you can redistribute it and/or modify
# it under the terms of the GNU General Public License as published by
# the Free Software Foundation, either version 3 of the License, or
# (at your option) any later version.
#
# Moodle is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
# GNU General Public License for more details.
#
# You should have received a copy of the GNU General Public License
# along with Moodle.  If not, see <https://www.gnu.org/licenses/>.
#
# Acceptance tests for the DIPEO Modern University theme.
#
# @package    theme_dipeouni
# @copyright  2026 DIPEO LearnTech (Pty) Ltd
# @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later

@theme @theme_dipeouni
Feature: DIPEO Modern University pages
  In order to use the theme
  As a visitor and a learner
  I need the landing page, login page and course template to work

  Background:
    Given the following config values are set as admin:
      | theme | dipeouni |
      | enablemyhome | 1 |
      | forcelogin | 0 |
    And the following "courses" exist:
      | fullname           | shortname | enablecompletion |
      | Introductory Maths | MATHS1    | 1                |
    And the following "users" exist:
      | username | firstname | lastname |
      | student1 | Thandi    | Learner  |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | MATHS1 | student |

  Scenario: Visitors see the landing page and the login page
    When I am on site homepage
    Then I should see "Learn without limits at a modern university"
    And I should see "Introductory Maths"
    And I follow "Log in"
    And I should see "Welcome back"

  Scenario: Learners see the course hero and the dashboard banner
    Given I log in as "student1"
    When I am on "Introductory Maths" course homepage
    Then I should see "Introductory Maths" in the ".du-hero-course" "css_element"
    And I follow "Dashboard"
    And I should see "Thandi" in the ".du-welcome" "css_element"
