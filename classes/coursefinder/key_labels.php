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
 * Translated labels for dropdown options that store neutral keys.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect\coursefinder;

/**
 * Resolves dropdown option keys to language strings.
 *
 * The admin setting local_tipmultiselect/keylabels holds one rule per line
 * with the format "fieldshortname|component|prefix". For a field with a
 * rule, the option text is taken as a key and shown as the string
 * "prefix . key" of the component when it exists; otherwise the original
 * text is kept. The plugin knows nothing about the component that owns the
 * strings.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class key_labels {
    /**
     * Parses the setting text into rules, skipping malformed lines.
     *
     * @param  string $config The raw setting value.
     * @return array[] Rules ['component' => string, 'prefix' => string] indexed by field shortname.
     */
    public static function parse(string $config): array {
        $rules = [];
        foreach (preg_split('/\R/', $config) as $line) {
            $rule = self::parse_line($line);
            if ($rule !== null) {
                $rules[$rule['shortname']] = ['component' => $rule['component'], 'prefix' => $rule['prefix']];
            }
        }
        return $rules;
    }

    /**
     * Parses one setting line.
     *
     * @param  string $line One line of the setting.
     * @return array|null ['shortname', 'component', 'prefix'], or null when the
     *                    line is blank or malformed.
     */
    public static function parse_line(string $line): ?array {
        $line = trim($line);
        if ($line === '') {
            return null;
        }
        $parts = array_map('trim', explode('|', $line));
        if (count($parts) !== 3) {
            return null;
        }
        [$shortname, $component, $prefix] = $parts;
        if ($shortname === '' || clean_param($shortname, PARAM_ALPHANUMEXT) !== $shortname) {
            return null;
        }
        if ($component === '' || clean_param($component, PARAM_COMPONENT) !== $component) {
            return null;
        }
        if ($prefix !== '' && clean_param($prefix, PARAM_STRINGID) !== $prefix) {
            return null;
        }
        return ['shortname' => $shortname, 'component' => $component, 'prefix' => $prefix];
    }

    /**
     * Returns the rules of the current setting.
     *
     * @return array[] Rules indexed by field shortname.
     */
    public static function get_rules(): array {
        return self::parse((string) get_config('local_tipmultiselect', 'keylabels'));
    }

    /**
     * Returns the translated label of an option key, if any.
     *
     * @param  string $shortname The field shortname.
     * @param  string $key       The option text, taken as a key.
     * @param  array|null $rules Rules from parse(); null reads the setting.
     * @return string|null The language string, or null when the field has no
     *                     rule or the string does not exist.
     */
    public static function resolve(string $shortname, string $key, ?array $rules = null): ?string {
        $rules = $rules ?? self::get_rules();
        $rule = $rules[$shortname] ?? null;
        if ($rule === null) {
            return null;
        }
        $identifier = $rule['prefix'] . trim($key);
        if (clean_param($identifier, PARAM_STRINGID) !== $identifier || $identifier === '') {
            return null;
        }
        if (!get_string_manager()->string_exists($identifier, $rule['component'])) {
            return null;
        }
        return get_string($identifier, $rule['component']);
    }
}
