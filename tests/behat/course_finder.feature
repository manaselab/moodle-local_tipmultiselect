@local @local_tipmultiselect @javascript
Feature: Find courses by multiselect fields
  In order to find the courses that match my interests
  As a user
  I need to filter courses by the shared multiselect fields

  Background:
    Given the following "local_tipmultiselect > categories" exist:
      | shortname | name      |
      | interests | Interests |
    And the following "local_tipmultiselect > options" exist:
      | category  | shortname | name   |
      | interests | music     | Music  |
      | interests | sports    | Sports |
    And the following "courses" exist:
      | fullname     | shortname |
      | Music course | C1        |
      | Other course | C2        |
    And the following "custom field categories" exist:
      | name          | component   | area   | itemid |
      | Course fields | core_course | course | 0      |
    And I log in as "admin"
    # Create the course custom field via UI choosing the category by name.
    And I navigate to "Courses > Default settings > Course custom fields" in site administration
    And I click on "Add field" "link"
    And I click on "Multiselect (shared options)" "link"
    And I set the following fields to these values:
      | Name            | Areas     |
      | Short name      | areas     |
      | Option category | Interests |
    And I click on "Save changes" "button" in the "Adding a new Multiselect (shared options)" "dialogue"
    # Tag the first course with Music.
    And I am on the "C1" "course editing" page
    And I expand all fieldsets
    And I set the field "Areas" to "Music"
    And I press "Save and display"

  Scenario: Search courses by a multiselect filter
    When I visit "/local/tipmultiselect/courses.php"
    And I set the field "Areas" to "Music"
    And I press "Search"
    Then I should see "Music course"
    And I should not see "Other course"

  Scenario: Search courses by a core select filter combined with a multiselect one
    # Create a core dropdown course field via UI.
    Given I navigate to "Courses > Default settings > Course custom fields" in site administration
    And I click on "Add field" "link"
    And I click on "Dropdown menu" "link"
    And I set the following fields to these values:
      | Name       | Space |
      | Short name | space |
    And I set the field "Menu options (one per line)" to multiline:
      """
      Lab
      Classroom
      """
    And I click on "Save changes" "button" in the "Adding a new Dropdown menu" "dialogue"
    # Tag the second course with Classroom.
    And I am on the "C2" "course editing" page
    And I expand all fieldsets
    And I set the field "Space" to "Classroom"
    And I press "Save and display"
    When I visit "/local/tipmultiselect/courses.php"
    And I set the field "Space" to "Classroom"
    And I press "Search"
    Then I should see "Other course"
    And I should not see "Music course"
    When I set the field "Areas" to "Music"
    And I press "Search"
    Then I should see "No matching courses found."

  Scenario: Dropdown options that store keys show translated labels
    # Country codes stand in for neutral keys translated by another component.
    Given the following config values are set as admin:
      | keylabels | country\|core_countries\| | local_tipmultiselect |
    And I navigate to "Courses > Default settings > Course custom fields" in site administration
    And I click on "Add field" "link"
    And I click on "Dropdown menu" "link"
    And I set the following fields to these values:
      | Name       | Country |
      | Short name | country |
    And I set the field "Menu options (one per line)" to multiline:
      """
      ES
      FR
      """
    And I click on "Save changes" "button" in the "Adding a new Dropdown menu" "dialogue"
    And I am on the "C2" "course editing" page
    And I expand all fieldsets
    And I set the field "Country" to "FR"
    And I press "Save and display"
    When I visit "/local/tipmultiselect/courses.php"
    And I set the field "Country" to "France"
    And I press "Search"
    Then I should see "Other course"
    And I should see "France" in the ".card" "css_element"
    And I should not see "Music course"

  Scenario: The match mode rescues partial matches
    Given the following "local_tipmultiselect > categories" exist:
      | shortname | name   |
      | skills    | Skills |
    And the following "local_tipmultiselect > options" exist:
      | category | shortname | name   |
      | skills   | coding    | Coding |
    And I navigate to "Courses > Default settings > Course custom fields" in site administration
    And I click on "Add field" "link"
    And I click on "Multiselect (shared options)" "link"
    And I set the following fields to these values:
      | Name            | Skills |
      | Short name      | skills |
      | Option category | Skills |
    And I click on "Save changes" "button" in the "Adding a new Multiselect (shared options)" "dialogue"
    When I visit "/local/tipmultiselect/courses.php"
    And I set the field "Areas" to "Music"
    And I set the field "Skills" to "Coding"
    And I press "Search"
    # Default mode: at least one match — the course matching only Areas appears.
    Then I should see "Music course"
    When I set the field "Match mode" to "Match in every field"
    And I press "Search"
    Then I should see "No matching courses found."

  Scenario: Prefill the filters with my profile values
    Given I navigate to "Users > Accounts > User profile fields" in site administration
    And I click on "Create a new profile field" "link"
    And I click on "Multiselect (shared options)" "link"
    And I set the following fields to these values:
      | Short name      | interests |
      | Name            | Interests |
      | Option category | Interests |
    And I press "Save changes"
    And I open my profile in edit mode
    And I expand all fieldsets
    And I set the field "Interests" to "Music"
    And I press "Update profile"
    When I visit "/local/tipmultiselect/courses.php"
    And I press "Use my profile values"
    And I press "Search"
    Then I should see "Music course"
    And I should not see "Other course"
