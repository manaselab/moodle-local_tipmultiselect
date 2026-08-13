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
 * Tests for the option model of local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_tipmultiselect;

use advanced_testcase;
use local_tipmultiselect\models\option;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for {@see option}.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(option::class)]
final class option_test extends advanced_testcase {
    /**
     * Returns the plugin data generator.
     *
     * @return \local_tipmultiselect_generator The plugin generator.
     */
    private function get_generator(): \local_tipmultiselect_generator {
        return $this->getDataGenerator()->get_plugin_generator('local_tipmultiselect');
    }

    /**
     * Returns the ordered option names of a category.
     *
     * @param  int $categoryid The category id.
     * @return string[] Names ordered by sortorder.
     */
    private function ordered_names(int $categoryid): array {
        return array_values(array_map(
            fn(option $option): string => $option->name,
            option::get_by_category($categoryid)
        ));
    }

    /**
     * move() swaps the option with its neighbour and renumbers siblings.
     */
    public function test_move(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id, 'name' => 'A']);
        $b = $generator->create_option(['categoryid' => $category->id, 'name' => 'B']);
        $c = $generator->create_option(['categoryid' => $category->id, 'name' => 'C']);

        $this->assertSame(['A', 'B', 'C'], $this->ordered_names($category->id));

        $c->move(-1);
        $this->assertSame(['A', 'C', 'B'], $this->ordered_names($category->id));

        $a->move(1);
        $this->assertSame(['C', 'A', 'B'], $this->ordered_names($category->id));

        // Siblings are renumbered sequentially after a move.
        $sortorders = array_values(array_map(
            fn(option $option): int => $option->sortorder,
            option::get_by_category($category->id)
        ));
        $this->assertSame([0, 1, 2], $sortorders);
    }

    /**
     * move() is a no-op at the edges of the list.
     */
    public function test_move_at_edges(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $a = $generator->create_option(['categoryid' => $category->id, 'name' => 'A']);
        $b = $generator->create_option(['categoryid' => $category->id, 'name' => 'B']);

        $a->move(-1);
        $b->move(1);

        $this->assertSame(['A', 'B'], $this->ordered_names($category->id));
    }

    /**
     * move() only affects siblings of the same category.
     */
    public function test_move_does_not_cross_categories(): void {
        $this->resetAfterTest();
        $generator = $this->get_generator();

        $category = $generator->create_category();
        $other = $generator->create_category();

        $a = $generator->create_option(['categoryid' => $category->id, 'name' => 'A']);
        $generator->create_option(['categoryid' => $category->id, 'name' => 'B']);
        $foreign = $generator->create_option(['categoryid' => $other->id, 'name' => 'Foreign']);

        $a->move(1);

        $this->assertSame(['B', 'A'], $this->ordered_names($category->id));
        $this->assertSame(['Foreign'], $this->ordered_names($other->id));
        $this->assertSame(0, option::get($foreign->id)->sortorder);
    }
}
