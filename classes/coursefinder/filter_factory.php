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
 * Course finder filter factory.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\coursefinder;

use local_tipmultiselect\coursefinder\filter\checkbox_filter;
use local_tipmultiselect\coursefinder\filter\date_filter;
use local_tipmultiselect\coursefinder\filter\select_filter;
use local_tipmultiselect\coursefinder\filter\tipmultiselect_filter;

/**
 * Factory mapping custom field types to their course finder filters.
 *
 * The list of supported types is closed by design: adding one means
 * writing a filter implementation and registering it here.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class filter_factory {
    /** @var string[] Filter class indexed by custom field type. */
    private const MAP = [
        'tipmultiselect' => tipmultiselect_filter::class,
        'select' => select_filter::class,
        'checkbox' => checkbox_filter::class,
        'date' => date_filter::class,
    ];

    /**
     * Returns the supported custom field types.
     *
     * @return string[] The type names.
     */
    public static function get_supported_types(): array {
        return array_keys(self::MAP);
    }

    /**
     * Returns the filter for a custom field type.
     *
     * @param  string $type The custom field type name.
     * @return filter_interface|null The filter, or null for unsupported types.
     */
    public static function get(string $type): ?filter_interface {
        $class = self::MAP[$type] ?? null;
        return $class === null ? null : new $class();
    }
}
