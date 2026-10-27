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
 * Russian language strings for local_tipmultiselect.
 *
 * DRAFT: machine-assisted translation, pending native review (DC-13).
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcategory'] = 'Добавить категорию';
$string['addoption'] = 'Добавить вариант';
$string['backtocategories'] = 'Назад к категориям';
$string['categorydeleted'] = 'Категория удалена.';
$string['categoryinuse'] = 'Категорию нельзя удалить: она используется в настройках поля или некоторые её варианты используются в существующих данных.';
$string['coursefinder'] = 'Поиск курсов';
$string['datefrom'] = 'с';
$string['dateto'] = 'по';
$string['deletecategory'] = 'Удалить категорию';
$string['deletecategoryconfirm'] = 'Вы уверены, что хотите удалить категорию «{$a}» и все её варианты?';
$string['deleteoption'] = 'Удалить вариант';
$string['deleteoptionconfirm'] = 'Вы уверены, что хотите удалить вариант «{$a}»?';
$string['editcategory'] = 'Редактировать категорию';
$string['editoption'] = 'Редактировать вариант';
$string['errorshortnametaken'] = 'Это краткое имя уже используется.';
$string['filterfields'] = 'Поля, доступные в поиске курсов';
$string['filterfields_desc'] = 'Настраиваемые поля курса типа «Множественный выбор (общие варианты)», которые предлагаются как фильтры в поиске курсов. Примечание: после сохранения этой настройки поля, созданные позже, остаются невыбранными, пока настройку не сохранят снова.';
$string['keylabels'] = 'Подписи вариантов по ключу';
$string['keylabels_desc'] = 'Для полей курса типа «Выпадающее меню», варианты которых являются нейтральными ключами, показывать в фильтрах и карточках поиска курсов языковую строку вместо ключа. Одно поле на строку в формате <code>fieldshortname|component|prefix</code>, например <code>projectsector|theme_example|sector_</code> показывает строку <code>sector_health</code> компонента <code>theme_example</code> для варианта <code>health</code>. Если строки нет, текст варианта показывается как есть.';
$string['keylabels_invalid'] = 'Строки с ошибками: {$a}. Используйте формат fieldshortname|component|prefix.';
$string['managecategories'] = 'Категории вариантов множественного выбора';
$string['manageoptions'] = 'Варианты «{$a}»';
$string['matchall'] = 'Совпадение во всех полях';
$string['matchany'] = 'Хотя бы одно совпадение';
$string['matchcount'] = 'Совпадений: {$a}';
$string['matchingcourses'] = 'Найдено курсов: {$a}';
$string['matchmode'] = 'Режим совпадения';
$string['matchmode_help'] = 'Как сочетаются фильтры множественного выбора: «Хотя бы одно совпадение» показывает любой курс, у которого есть хотя бы одно выбранное значение (чем больше общих значений, тем выше курс в списке); «Совпадение во всех полях» требует, чтобы у курса было общее значение в каждом заполненном фильтре множественного выбора. Фильтры выпадающего меню, флажка и даты всегда ограничивают результаты в обоих режимах.';
$string['name'] = 'Название';
$string['name_help'] = 'Отображаемое название для пользователей. Поддерживает синтаксис фильтра многоязычного содержимого Moodle, например <code>&lt;span lang="en" class="multilang"&gt;Marketing&lt;/span&gt;&lt;span lang="ru" class="multilang"&gt;Маркетинг&lt;/span&gt;</code>. Чтобы переводы применялись, фильтр многоязычного содержимого должен быть включён (для содержимого и заголовков). Если установлен сторонний плагин filter_multilang2, можно использовать более короткий синтаксис <code>{mlang en}Marketing{mlang}{mlang ru}Маркетинг{mlang}</code>.';
$string['nocourses'] = 'Подходящих курсов не найдено.';
$string['nofilters'] = 'Выберите хотя бы один фильтр для поиска.';
$string['optioncount'] = 'Варианты';
$string['optiondeleted'] = 'Вариант удалён.';
$string['optionhiddennotdeleted'] = 'Вариант используется в существующих данных, поэтому он скрыт, а не удалён.';
$string['pluginname'] = 'Варианты полей множественного выбора';
$string['privacy:metadata'] = 'Плагин «Варианты полей множественного выбора» хранит только каталог категорий и вариантов. Он не хранит персональные данные; выбор пользователей хранят плагины полей, которые его используют.';
$string['shortname'] = 'Краткое имя';
$string['shortname_help'] = 'Постоянное машинное имя. Оно уникально в своей области (сайт для категорий, категория для вариантов) и не показывается пользователям.';
$string['usemyvalues'] = 'Использовать значения из моего профиля';
$string['viewoptions'] = 'Управлять вариантами';
