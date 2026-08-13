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
 * Option category domain model.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\models;

use stdClass;

/**
 * Domain model for an option category (option set).
 *
 * A category groups the options offered by one multiselect field instance.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class category {
    /** @var string Database table name (without prefix). */
    public const TABLE = 'local_tipmultiselect_category';

    /** @var int Record id (0 when not persisted yet). */
    public int $id = 0;

    /** @var string Unique machine name of the category. */
    public string $shortname = '';

    /** @var string Display name; may contain multilang syntax. */
    public string $name = '';

    /** @var int Creation timestamp. */
    public int $timecreated = 0;

    /** @var int Last modification timestamp. */
    public int $timemodified = 0;

    /**
     * Builds a model instance from a database record.
     *
     * @param  stdClass $record Database record of the category table.
     * @return self             The hydrated model.
     */
    public static function from_record(stdClass $record): self {
        $category = new self();
        $category->id = (int) $record->id;
        $category->shortname = $record->shortname;
        $category->name = $record->name;
        $category->timecreated = (int) $record->timecreated;
        $category->timemodified = (int) $record->timemodified;
        return $category;
    }

    /**
     * Fetches a category by id.
     *
     * @param  int $id Category id.
     * @return self|null The category, or null if it does not exist.
     */
    public static function get(int $id): ?self {
        global $DB;

        $record = $DB->get_record(self::TABLE, ['id' => $id]);
        return $record ? self::from_record($record) : null;
    }

    /**
     * Fetches a category by its unique shortname.
     *
     * @param  string $shortname Category shortname.
     * @return self|null The category, or null if it does not exist.
     */
    public static function get_by_shortname(string $shortname): ?self {
        global $DB;

        $record = $DB->get_record(self::TABLE, ['shortname' => $shortname]);
        return $record ? self::from_record($record) : null;
    }

    /**
     * Fetches all categories.
     *
     * @return self[] Categories indexed by id, ordered by name.
     */
    public static function get_all(): array {
        global $DB;

        $categories = [];
        foreach ($DB->get_records(self::TABLE, [], 'name ASC') as $record) {
            $categories[(int) $record->id] = self::from_record($record);
        }
        return $categories;
    }

    /**
     * Inserts or updates the category, managing timestamps.
     *
     * @return void
     */
    public function save(): void {
        global $DB;

        $this->timemodified = time();
        if ($this->id === 0) {
            $this->timecreated = $this->timemodified;
            $this->id = (int) $DB->insert_record(self::TABLE, $this->to_record());
        } else {
            $DB->update_record(self::TABLE, $this->to_record());
        }
    }

    /**
     * Deletes the category and all its options.
     *
     * Business rules about whether a category may be deleted (e.g. while in
     * use by a field instance) belong to the API layer, not here.
     *
     * @return void
     */
    public function delete(): void {
        global $DB;

        $DB->delete_records(option::TABLE, ['categoryid' => $this->id]);
        $DB->delete_records(self::TABLE, ['id' => $this->id]);
        $this->id = 0;
    }

    /**
     * Maps the model to a database record.
     *
     * @return stdClass The record ready for insert/update.
     */
    private function to_record(): stdClass {
        $record = new stdClass();
        if ($this->id > 0) {
            $record->id = $this->id;
        }
        $record->shortname = $this->shortname;
        $record->name = $this->name;
        $record->timecreated = $this->timecreated;
        $record->timemodified = $this->timemodified;
        return $record;
    }
}
