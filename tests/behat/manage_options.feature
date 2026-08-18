@local @local_tipmultiselect
Feature: Manage shared multiselect option categories and options
  In order to offer consistent multiselect fields for users and courses
  As an admin
  I need to manage option categories and their options

  Background:
    Given the following "local_tipmultiselect > categories" exist:
      | shortname | name      |
      | interests | Interests |
    And the following "local_tipmultiselect > options" exist:
      | category  | shortname | name   |
      | interests | music     | Music  |
      | interests | sports    | Sports |

  Scenario: Admin manages categories and options from the UI
    Given I log in as "admin"
    When I navigate to "Plugins > Local plugins > Multiselect option categories" in site administration
    Then I should see "Interests"
    When I click on "Add category" "link"
    And I set the following fields to these values:
      | Shortname | areas           |
      | Name      | Knowledge areas |
    And I press "Save changes"
    Then I should see "Knowledge areas"
    When I click on "Manage options" "link" in the "Interests" "table_row"
    Then I should see "Music"
    And I should see "Sports"
    When I click on "Add option" "link"
    And I set the following fields to these values:
      | Shortname | cinema |
      | Name      | Cinema |
    And I press "Save changes"
    Then I should see "Cinema"

  Scenario: Admin deletes an unused category after confirming
    Given I log in as "admin"
    And I navigate to "Plugins > Local plugins > Multiselect option categories" in site administration
    When I click on "Delete category" "link" in the "Interests" "table_row"
    Then I should see "Are you sure you want to delete the category"
    When I press "Continue"
    Then I should see "Category deleted."
    And I should not see "Interests"

  @javascript
  Scenario: A user selects options in a multiselect profile field
    Given I log in as "admin"
    And I navigate to "Users > Accounts > User profile fields" in site administration
    And I click on "Create a new profile field" "link"
    And I click on "Multiselect (shared options)" "link"
    And I set the following fields to these values:
      | Short name      | interests |
      | Name            | Interests |
      | Option category | Interests |
    And I press "Save changes"
    When I open my profile in edit mode
    And I expand all fieldsets
    And I set the field "Interests" to "Music, Sports"
    And I press "Update profile"
    And I follow "Profile" in the user menu
    Then I should see "Music, Sports"
