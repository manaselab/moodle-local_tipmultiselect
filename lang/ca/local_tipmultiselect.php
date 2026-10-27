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
 * Catalan language strings for local_tipmultiselect.
 *
 * @package    local_tipmultiselect
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcategory'] = 'Afegeix una categoria';
$string['addoption'] = 'Afegeix una opció';
$string['backtocategories'] = 'Torna a les categories';
$string['categorydeleted'] = 'Categoria eliminada.';
$string['categoryinuse'] = 'La categoria no es pot eliminar: hi ha un camp configurat amb ella o alguna de les seves opcions és en ús per dades existents.';
$string['coursefinder'] = 'Cercador de cursos';
$string['datefrom'] = 'des de';
$string['dateto'] = 'fins a';
$string['deletecategory'] = 'Elimina la categoria';
$string['deletecategoryconfirm'] = 'Segur que voleu eliminar la categoria "{$a}" i totes les seves opcions?';
$string['deleteoption'] = 'Elimina l\'opció';
$string['deleteoptionconfirm'] = 'Segur que voleu eliminar l\'opció "{$a}"?';
$string['editcategory'] = 'Edita la categoria';
$string['editoption'] = 'Edita l\'opció';
$string['errorshortnametaken'] = 'Aquest nom curt ja està en ús.';
$string['filterfields'] = 'Camps disponibles al cercador de cursos';
$string['filterfields_desc'] = 'Camps personalitzats de curs de tipus "Multiselecció (opcions compartides)" oferts com a filtres al cercador de cursos. Nota: un cop desat aquest paràmetre, els camps creats després queden sense seleccionar fins que es torni a desar.';
$string['keylabels'] = 'Etiquetes d\'opcions per clau';
$string['keylabels_desc'] = 'Per als camps de curs de tipus menú desplegable les opcions dels quals són claus neutres, mostra una cadena d\'idioma en lloc de la clau als filtres i les targetes del cercador de cursos. Un camp per línia amb el format <code>nomcurt|component|prefix</code>; p. ex., <code>projectsector|theme_example|sector_</code> mostra la cadena <code>sector_health</code> de <code>theme_example</code> per a l\'opció <code>health</code>. Si la cadena no existeix, es mostra el text de l\'opció tal qual.';
$string['keylabels_invalid'] = 'Línies mal formades: {$a}. Utilitzeu el format nomcurt|component|prefix.';
$string['managecategories'] = 'Categories d\'opcions multiselecció';
$string['manageoptions'] = 'Opcions de "{$a}"';
$string['matchall'] = 'Coincidència a tots els camps';
$string['matchany'] = 'Almenys una coincidència';
$string['matchcount'] = '{$a} coincidència(es)';
$string['matchingcourses'] = '{$a} curs(os) coincident(s)';
$string['matchmode'] = 'Mode de coincidència';
$string['matchmode_help'] = 'Com es combinen els filtres multiselecció: "Almenys una coincidència" mostra qualsevol curs que comparteixi almenys un valor seleccionat (com més valors compartits, més amunt); "Coincidència a tots els camps" exigeix que el curs comparteixi algun valor a cada filtre multiselecció omplert. Els filtres de desplegable, casella i data sempre restringeixen els resultats en tots dos modes.';
$string['name'] = 'Nom';
$string['name_help'] = 'Nom visible per als usuaris. Admet la sintaxi del filtre de contingut multilingüe de Moodle, p. ex. <code>&lt;span lang="en" class="multilang"&gt;Marketing&lt;/span&gt;&lt;span lang="ca" class="multilang"&gt;Màrqueting&lt;/span&gt;</code>. El filtre de contingut multilingüe ha d\'estar activat (aplicat a contingut i encapçalaments) perquè les traduccions s\'apliquin. Si hi ha instal·lat el connector de tercers filter_multilang2, es pot fer servir la sintaxi més curta <code>{mlang en}Marketing{mlang}{mlang ca}Màrqueting{mlang}</code>.';
$string['nocourses'] = 'No s\'han trobat cursos coincidents.';
$string['nofilters'] = 'Seleccioneu almenys un filtre per cercar.';
$string['optioncount'] = 'Opcions';
$string['optiondeleted'] = 'Opció eliminada.';
$string['optionhiddennotdeleted'] = 'L\'opció és en ús per dades existents, així que s\'ha ocultat en lloc d\'eliminar-se.';
$string['pluginname'] = 'Opcions de camps multiselecció';
$string['privacy:metadata'] = 'El connector Opcions de camps multiselecció només emmagatzema el catàleg de categories d\'opcions i les seves opcions. No desa cap dada personal; les seleccions dels usuaris les emmagatzemen els connectors de camp que el consumeixen.';
$string['shortname'] = 'Nom curt';
$string['shortname_help'] = 'Nom màquina estable. És únic dins del seu àmbit (el lloc per a les categories, la categoria per a les opcions) i no es mostra als usuaris finals.';
$string['usemyvalues'] = 'Fes servir els meus valors del perfil';
$string['viewoptions'] = 'Gestiona les opcions';
