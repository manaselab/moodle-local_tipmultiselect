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
 * Kyrgyz language strings for local_tipmultiselect.
 *
 * DRAFT: machine-assisted translation, pending native review (DC-13).
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcategory'] = 'Категория кошуу';
$string['addoption'] = 'Вариант кошуу';
$string['backtocategories'] = 'Категорияларга кайтуу';
$string['categorydeleted'] = 'Категория өчүрүлдү.';
$string['categoryinuse'] = 'Категорияны өчүрүүгө болбойт: ал талаанын жөндөөлөрүндө колдонулат же анын айрым варианттары бар маалыматтарда колдонулат.';
$string['coursefinder'] = 'Курстарды издөө';
$string['datefrom'] = 'баштап';
$string['dateto'] = 'чейин';
$string['deletecategory'] = 'Категорияны өчүрүү';
$string['deletecategoryconfirm'] = '«{$a}» категориясын жана анын бардык варианттарын өчүрүүнү каалайсызбы?';
$string['deleteoption'] = 'Вариантты өчүрүү';
$string['deleteoptionconfirm'] = '«{$a}» вариантын өчүрүүнү каалайсызбы?';
$string['editcategory'] = 'Категорияны түзөтүү';
$string['editoption'] = 'Вариантты түзөтүү';
$string['errorshortnametaken'] = 'Бул кыска аталыш мурунтан эле колдонулууда.';
$string['filterfields'] = 'Курстарды издөөдө жеткиликтүү талаалар';
$string['filterfields_desc'] = 'Курстарды издөөдө чыпка катары сунушталган «Көп тандоо (жалпы варианттар)» түрүндөгү курстун кошумча талаалары. Эскертүү: бул жөндөө сакталгандан кийин түзүлгөн талаалар ал кайра сакталмайынча тандалбай калат.';
$string['keylabels'] = 'Ачкыч боюнча варианттардын аталыштары';
$string['keylabels_desc'] = 'Варианттары нейтралдуу ачкычтар болгон «Ачылуучу меню» түрүндөгү курс талаалары үчүн курстарды издөөнүн чыпкаларында жана карточкаларында ачкычтын ордуна тил сабын көрсөтүү. Ар бир сапка бир талаа, <code>fieldshortname|component|prefix</code> форматында, мисалы <code>projectsector|theme_example|sector_</code> <code>health</code> варианты үчүн <code>theme_example</code> компонентинин <code>sector_health</code> сабын көрсөтөт. Сап жок болсо, варианттын тексти ошол бойдон көрсөтүлөт.';
$string['keylabels_invalid'] = 'Туура эмес саптар: {$a}. fieldshortname|component|prefix форматын колдонуңуз.';
$string['managecategories'] = 'Көп тандоо варианттарынын категориялары';
$string['manageoptions'] = '«{$a}» варианттары';
$string['matchall'] = 'Бардык талааларда дал келүү';
$string['matchany'] = 'Жок дегенде бир дал келүү';
$string['matchcount'] = 'Дал келүүлөр: {$a}';
$string['matchingcourses'] = 'Табылган курстар: {$a}';
$string['matchmode'] = 'Дал келүү режими';
$string['matchmode_help'] = 'Көп тандоо чыпкалары кантип айкалышат: «Жок дегенде бир дал келүү» тандалган маанилердин жок дегенде бирөөсү бар ар бир курсту көрсөтөт (жалпы маанилер канчалык көп болсо, курс ошончолук жогору турат); «Бардык талааларда дал келүү» курста ар бир толтурулган көп тандоо чыпкасында жалпы маани болушун талап кылат. Ачылуучу меню, белги жана күн чыпкалары эки режимде тең жыйынтыктарды ар дайым чектейт.';
$string['name'] = 'Аталышы';
$string['name_help'] = 'Колдонуучуларга көрсөтүлүүчү аталыш. Moodle көп тилдүү мазмун чыпкасынын синтаксисин колдойт, мисалы <code>&lt;span lang="en" class="multilang"&gt;Marketing&lt;/span&gt;&lt;span lang="ky" class="multilang"&gt;Маркетинг&lt;/span&gt;</code>. Котормолор колдонулушу үчүн көп тилдүү мазмун чыпкасы күйгүзүлүшү керек (мазмун жана аталыштар үчүн). Эгер filter_multilang2 үчүнчү тараптын плагини орнотулса, кыскараак <code>{mlang en}Marketing{mlang}{mlang ky}Маркетинг{mlang}</code> синтаксисин колдонсо болот.';
$string['nocourses'] = 'Ылайыктуу курстар табылган жок.';
$string['nofilters'] = 'Издөө үчүн жок дегенде бир чыпка тандаңыз.';
$string['optioncount'] = 'Варианттар';
$string['optiondeleted'] = 'Вариант өчүрүлдү.';
$string['optionhiddennotdeleted'] = 'Вариант бар маалыматтарда колдонулат, ошондуктан ал өчүрүлгөн жок, жашырылды.';
$string['pluginname'] = 'Көп тандоо талааларынын варианттары';
$string['privacy:metadata'] = '«Көп тандоо талааларынын варианттары» плагини категориялар жана варианттар каталогун гана сактайт. Ал жеке маалыматтарды сактабайт; колдонуучулардын тандоолорун аны колдонгон талаа плагиндери сактайт.';
$string['shortname'] = 'Кыска аталыш';
$string['shortname_help'] = 'Туруктуу машиналык аталыш. Ал өз чөйрөсүндө уникалдуу (категориялар үчүн сайт, варианттар үчүн категория) жана колдонуучуларга көрсөтүлбөйт.';
$string['usemyvalues'] = 'Профилимдеги маанилерди колдонуу';
$string['viewoptions'] = 'Варианттарды башкаруу';
