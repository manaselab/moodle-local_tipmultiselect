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
 * Data generator for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_tipmultiselect\models\category;
use local_tipmultiselect\models\option;

/**
 * Data generator class for local_tipmultiselect tests.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_tipmultiselect_generator extends component_generator_base {
    /** @var int Counter for generated categories. */
    protected int $categorycount = 0;

    /** @var int Counter for generated options. */
    protected int $optioncount = 0;

    /**
     * Resets the generator counters.
     *
     * @return void
     */
    public function reset() {
        $this->categorycount = 0;
        $this->optioncount = 0;
    }

    /**
     * Creates an option category.
     *
     * @param  array|null $record Optional overrides: shortname, name.
     * @return category The persisted category.
     */
    public function create_category(?array $record = null): category {
        $this->categorycount++;
        $record = (array) $record;

        $categorymodel = new category();
        $categorymodel->shortname = $record['shortname'] ?? 'category' . $this->categorycount;
        $categorymodel->name = $record['name'] ?? 'Category ' . $this->categorycount;
        $categorymodel->save();

        return $categorymodel;
    }

    /**
     * Creates an option inside a category.
     *
     * @param  array|null $record Overrides: categoryid (required), shortname, name, sortorder, visible.
     * @return option The persisted option.
     * @throws coding_exception If categoryid is missing.
     */
    public function create_option(?array $record = null): option {
        $this->optioncount++;
        $record = (array) $record;

        if (empty($record['categoryid'])) {
            throw new coding_exception('create_option() requires a categoryid.');
        }

        $optionmodel = new option();
        $optionmodel->categoryid = (int) $record['categoryid'];
        $optionmodel->shortname = $record['shortname'] ?? 'option' . $this->optioncount;
        $optionmodel->name = $record['name'] ?? 'Option ' . $this->optioncount;
        $optionmodel->sortorder = array_key_exists('sortorder', $record) ? (int) $record['sortorder'] : null;
        $optionmodel->visible = (int) ($record['visible'] ?? 1);
        $optionmodel->save();

        return $optionmodel;
    }
}
