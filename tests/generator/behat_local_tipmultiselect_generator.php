<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Behat data generator for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_tipmultiselect\models\category;

/**
 * Behat data generator exposing categories and options as creatable entities.
 *
 * Usage in features:
 *   Given the following "local_tipmultiselect > categories" exist:
 *     | shortname | name      |
 *   And the following "local_tipmultiselect > options" exist:
 *     | category  | shortname | name |
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_local_tipmultiselect_generator extends behat_generator_base {
    /**
     * Declares the entities this component can generate in Behat.
     *
     * @return array The entity definitions.
     */
    protected function get_creatable_entities(): array {
        return [
            'categories' => [
                'singular' => 'category',
                'datagenerator' => 'category',
                'required' => ['shortname', 'name'],
                'switchids' => [],
            ],
            'options' => [
                'singular' => 'option',
                'datagenerator' => 'option',
                'required' => ['category', 'shortname', 'name'],
                'switchids' => ['category' => 'categoryid'],
            ],
        ];
    }

    /**
     * Resolves an option category shortname to its id (used by switchids).
     *
     * Overrides the base course-category lookup with a signature-compatible
     * implementation: inside this generator, "category" always means a
     * local_tipmultiselect option category.
     *
     * @param  string $idnumber The option category shortname.
     * @return int The category id.
     * @throws Exception If the category does not exist.
     */
    protected function get_category_id($idnumber) {
        $categorymodel = category::get_by_shortname((string) $idnumber);
        if ($categorymodel === null) {
            throw new Exception("The option category '{$idnumber}' does not exist");
        }
        return $categorymodel->id;
    }
}
