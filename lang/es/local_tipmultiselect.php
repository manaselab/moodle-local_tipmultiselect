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
 * Spanish language strings for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcategory'] = 'Añadir categoría';
$string['addoption'] = 'Añadir opción';
$string['backtocategories'] = 'Volver a las categorías';
$string['categorydeleted'] = 'Categoría eliminada.';
$string['categoryinuse'] = 'La categoría no se puede eliminar: hay un campo configurado con ella o alguna de sus opciones está en uso por datos existentes.';
$string['coursefinder'] = 'Buscador de cursos';
$string['datefrom'] = 'desde';
$string['dateto'] = 'hasta';
$string['deletecategory'] = 'Eliminar categoría';
$string['deletecategoryconfirm'] = '¿Seguro que quiere eliminar la categoría "{$a}" y todas sus opciones?';
$string['deleteoption'] = 'Eliminar opción';
$string['deleteoptionconfirm'] = '¿Seguro que quiere eliminar la opción "{$a}"?';
$string['editcategory'] = 'Editar categoría';
$string['editoption'] = 'Editar opción';
$string['errorshortnametaken'] = 'Este nombre corto ya está en uso.';
$string['filterfields'] = 'Campos disponibles en el buscador de cursos';
$string['filterfields_desc'] = 'Campos personalizados de curso de tipo "Multiselección (opciones compartidas)" ofrecidos como filtros en el buscador de cursos. Nota: una vez guardado este ajuste, los campos creados después quedan sin seleccionar hasta que se vuelva a guardar.';
$string['keylabels'] = 'Etiquetas de opciones por clave';
$string['keylabels_desc'] = 'Para los campos de curso de tipo menú desplegable cuyas opciones son claves neutras, muestra una cadena de idioma en lugar de la clave en los filtros y las tarjetas del buscador de cursos. Un campo por línea con el formato <code>nombrecorto|componente|prefijo</code>; p. ej., <code>projectsector|theme_example|sector_</code> muestra la cadena <code>sector_health</code> de <code>theme_example</code> para la opción <code>health</code>. Si la cadena no existe, se muestra el texto de la opción tal cual.';
$string['keylabels_invalid'] = 'Líneas mal formadas: {$a}. Usa el formato nombrecorto|componente|prefijo.';
$string['managecategories'] = 'Categorías de opciones multiselección';
$string['manageoptions'] = 'Opciones de "{$a}"';
$string['matchall'] = 'Coincidencia en todos los campos';
$string['matchany'] = 'Al menos una coincidencia';
$string['matchcount'] = '{$a} coincidencia(s)';
$string['matchingcourses'] = '{$a} curso(s) coincidente(s)';
$string['matchmode'] = 'Modo de coincidencia';
$string['matchmode_help'] = 'Cómo se combinan los filtros multiselección: "Al menos una coincidencia" muestra cualquier curso que comparta al menos un valor seleccionado (a más valores compartidos, más arriba); "Coincidencia en todos los campos" exige que el curso comparta algún valor en cada filtro multiselección relleno. Los filtros de desplegable, casilla y fecha siempre restringen los resultados en ambos modos.';
$string['name'] = 'Nombre';
$string['name_help'] = 'Nombre visible para los usuarios. Admite la sintaxis del filtro de contenido multilenguaje de Moodle, p. ej. <code>&lt;span lang="en" class="multilang"&gt;Marketing&lt;/span&gt;&lt;span lang="es" class="multilang"&gt;Márketing&lt;/span&gt;</code>. El filtro de contenido multilenguaje debe estar activado (aplicado a contenido y encabezados) para que las traducciones se apliquen. Si está instalado el plugin de terceros filter_multilang2, puede usarse la sintaxis más corta <code>{mlang en}Marketing{mlang}{mlang es}Márketing{mlang}</code>.';
$string['nocourses'] = 'No se han encontrado cursos coincidentes.';
$string['nofilters'] = 'Seleccione al menos un filtro para buscar.';
$string['optioncount'] = 'Opciones';
$string['optiondeleted'] = 'Opción eliminada.';
$string['optionhiddennotdeleted'] = 'La opción está en uso por datos existentes, así que se ha ocultado en lugar de eliminarse.';
$string['pluginname'] = 'Opciones de campos multiselección';
$string['privacy:metadata'] = 'El plugin Opciones de campos multiselección solo almacena el catálogo de categorías de opciones y sus opciones. No guarda ningún dato personal; las selecciones de los usuarios las almacenan los plugins de campo que lo consumen.';
$string['shortname'] = 'Nombre corto';
$string['shortname_help'] = 'Nombre máquina estable. Es único dentro de su ámbito (el sitio para las categorías, la categoría para las opciones) y no se muestra a los usuarios finales.';
$string['usemyvalues'] = 'Usar mis valores del perfil';
$string['viewoptions'] = 'Gestionar opciones';
