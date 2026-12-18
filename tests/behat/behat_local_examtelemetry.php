<?php
// This file is part of Moodle - http://moodle.org/.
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
 * Behat steps for report access.
 *
 * @package    local_examtelemetry
 * @copyright  2026 TAG Digital Solutions Ltd <https://tandreig.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Report access steps.
 */
class behat_local_examtelemetry extends behat_base {
    /**
     * Check and leave the fatal error page in the same step.
     *
     * @Then /^visiting the Exam Telemetry report displays the permission error$/
     */
    public function report_permission_error(): void {
        $this->getSession()->visit($this->locate_path('/local/examtelemetry/report.php'));
        $page = $this->getSession()->getPage();
        if (
            !$page->find('css', '[data-rel="fatalerror"]') ||
            strpos($page->getText(), 'Sorry, but you do not currently have permissions to do that') === false
        ) {
            throw new Exception('Expected report permission error was not displayed');
        }
        $this->getSession()->visit($this->locate_path('/'));
    }
}
