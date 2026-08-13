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
 * Option domain model.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\models;

use stdClass;

/**
 * Domain model for an option belonging to a category.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class option {
    /** @var string Database table name (without prefix). */
    public const TABLE = 'local_tipmultiselect_options';

    /** @var int Record id (0 when not persisted yet). */
    public int $id = 0;

    /** @var int Category this option belongs to. */
    public int $categoryid = 0;

    /** @var string Machine name, unique within its category. */
    public string $shortname = '';

    /** @var string Display name; may contain multilang syntax. */
    public string $name = '';

    /** @var int|null Order within the category; null = append at the end on save. */
    public ?int $sortorder = null;

    /** @var int Whether the option is selectable in forms (1) or hidden (0). */
    public int $visible = 1;

    /** @var int Creation timestamp. */
    public int $timecreated = 0;

    /** @var int Last modification timestamp. */
    public int $timemodified = 0;

    /**
     * Builds a model instance from a database record.
     *
     * @param  stdClass $record Database record of the options table.
     * @return self             The hydrated model.
     */
    public static function from_record(stdClass $record): self {
        $option = new self();
        $option->id = (int) $record->id;
        $option->categoryid = (int) $record->categoryid;
        $option->shortname = $record->shortname;
        $option->name = $record->name;
        $option->sortorder = (int) $record->sortorder;
        $option->visible = (int) $record->visible;
        $option->timecreated = (int) $record->timecreated;
        $option->timemodified = (int) $record->timemodified;
        return $option;
    }

    /**
     * Fetches an option by id.
     *
     * @param  int $id Option id.
     * @return self|null The option, or null if it does not exist.
     */
    public static function get(int $id): ?self {
        global $DB;

        $record = $DB->get_record(self::TABLE, ['id' => $id]);
        return $record ? self::from_record($record) : null;
    }

    /**
     * Fetches the options of a category.
     *
     * @param  int  $categoryid  Category id.
     * @param  bool $onlyvisible Whether to return only visible options.
     * @return self[] Options indexed by id, ordered by sortorder.
     */
    public static function get_by_category(int $categoryid, bool $onlyvisible = false): array {
        global $DB;

        $conditions = ['categoryid' => $categoryid];
        if ($onlyvisible) {
            $conditions['visible'] = 1;
        }

        $options = [];
        foreach ($DB->get_records(self::TABLE, $conditions, 'sortorder ASC, id ASC') as $record) {
            $options[(int) $record->id] = self::from_record($record);
        }
        return $options;
    }

    /**
     * Fetches an option by shortname within a category.
     *
     * @param  int    $categoryid Category id.
     * @param  string $shortname  Option shortname.
     * @return self|null The option, or null if it does not exist.
     */
    public static function get_by_shortname(int $categoryid, string $shortname): ?self {
        global $DB;

        $record = $DB->get_record(self::TABLE, ['categoryid' => $categoryid, 'shortname' => $shortname]);
        return $record ? self::from_record($record) : null;
    }

    /**
     * Moves the option one position up or down within its category.
     *
     * All siblings are renumbered sequentially, so duplicate sortorder
     * values are normalised as a side effect. This instance is not
     * refreshed; reload it if you need its new sortorder.
     *
     * @param  int $direction -1 to move up, 1 to move down.
     * @return void
     */
    public function move(int $direction): void {
        $siblings = array_values(self::get_by_category($this->categoryid));

        $pos = null;
        foreach ($siblings as $index => $sibling) {
            if ($sibling->id === $this->id) {
                $pos = $index;
                break;
            }
        }

        $newpos = ($pos ?? 0) + $direction;
        if ($pos === null || $newpos < 0 || $newpos >= count($siblings)) {
            return;
        }

        [$siblings[$pos], $siblings[$newpos]] = [$siblings[$newpos], $siblings[$pos]];

        foreach ($siblings as $index => $sibling) {
            if ($sibling->sortorder !== $index) {
                $sibling->sortorder = $index;
                $sibling->save();
            }
        }
    }

    /**
     * Inserts or updates the option, managing timestamps and sortorder.
     *
     * When inserting without an explicit sortorder, the option is appended
     * after the current last option of its category.
     *
     * @return void
     */
    public function save(): void {
        global $DB;

        $this->timemodified = time();
        if ($this->id === 0) {
            $this->timecreated = $this->timemodified;
            if ($this->sortorder === null) {
                $max = $DB->get_field(self::TABLE, 'MAX(sortorder)', ['categoryid' => $this->categoryid]);
                $this->sortorder = $max === null ? 0 : ((int) $max) + 1;
            }
            $this->id = (int) $DB->insert_record(self::TABLE, $this->to_record());
        } else {
            if ($this->sortorder === null) {
                $this->sortorder = 0;
            }
            $DB->update_record(self::TABLE, $this->to_record());
        }
    }

    /**
     * Deletes the option.
     *
     * Business rules about whether an option may be deleted (e.g. while
     * referenced by stored field data) belong to the API layer, not here.
     *
     * @return void
     */
    public function delete(): void {
        global $DB;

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
        $record->categoryid = $this->categoryid;
        $record->shortname = $this->shortname;
        $record->name = $this->name;
        $record->sortorder = (int) $this->sortorder;
        $record->visible = $this->visible;
        $record->timecreated = $this->timecreated;
        $record->timemodified = $this->timemodified;
        return $record;
    }
}
