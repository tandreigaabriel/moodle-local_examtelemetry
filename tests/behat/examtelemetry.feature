@local @local_examtelemetry
Feature: Exam Telemetry report access
  In order to protect telemetry reports
  As a Moodle user
  I need the report to enforce its licence and permissions

  Scenario: Administrator sees the licence notice when unlicensed
    Given I log in as "admin"
    When I visit "/local/examtelemetry/report.php"
    Then I should see "A valid licence is required"

  Scenario: A user without report access cannot open the report
    Given the following "users" exist:
      | username | firstname | lastname | email |
      | learner1 | Test | Learner | learner1@example.invalid |
    And I log in as "learner1"
    Then visiting the Exam Telemetry report displays the permission error
