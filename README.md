# Opciones de campos multiselección (`local_tipmultiselect`)

Catálogo centralizado de opciones para campos multiselección de Moodle.
Permite definir **categorías de opciones** (p. ej. "Áreas de conocimiento",
"Idiomas") y sus valores desde una página de administración, para que los
plugins de campo `profilefield_tipmultiselect` (perfil de usuario) y
`customfield_tipmultiselect` (campos de curso) ofrezcan exactamente las
mismas opciones. No modifica el núcleo de Moodle ni el tema.

## Qué hace

- Gestiona categorías de opciones y sus valores (crear, editar, ordenar,
  ocultar) desde la administración del sitio.
- Sirve las opciones a los campos multiselección de perfil de usuario y de
  curso, de modo que los valores de ambos siempre coinciden.
- Los nombres de categorías y opciones admiten la sintaxis del filtro de
  contenido multilenguaje de Moodle
  (`<span lang="xx" class="multilang">…</span>`), por lo que se muestran en
  el idioma de cada usuario. Si se instala el plugin de terceros
  filter_multilang2, también puede usarse la sintaxis `{mlang}`.
- Protege los datos existentes: una opción ya usada no se puede borrar (se
  oculta), y una categoría en uso no se puede eliminar.
- Incluye un **buscador de cursos** (`/local/tipmultiselect/courses.php`,
  enlazado desde el perfil de cada usuario) que filtra por los campos de
  curso multiselección y también por los campos de curso del núcleo de
  tipo menú desplegable (selección múltiple), casilla (cualquiera/sí/no) y
  fecha (rango desde/hasta). Los resultados se muestran como **tarjetas**
  con la imagen del curso y sus valores, resaltando en negrita los que
  coinciden con los filtros, **ordenados por número de coincidencias**.
  El **modo de coincidencia** de los filtros multiselección es elegible:
  "al menos una coincidencia" (por defecto) o "coincidencia en todos los
  campos"; los filtros de desplegable, casilla y fecha siempre restringen.
  El botón "Usar mis valores del perfil" pre-rellena los filtros
  multiselección con las selecciones del perfil del usuario.
  Las opciones de los desplegables que guardan **claves neutras** pueden
  mostrarse traducidas con cadenas de idioma de otro componente (ajuste
  "Etiquetas de opciones por clave").

## Cómo funciona

- Las categorías y opciones se guardan en dos tablas propias del plugin; los
  plugins de campo las consultan a través de una API interna única.
- Al crear un campo de perfil o de curso de tipo multiselección, se elige la
  categoría de opciones que ofrecerá ese campo.
- Ocultar una opción impide seleccionarla en el futuro, pero los usuarios y
  cursos que ya la tenían la conservan y se sigue mostrando.
- Para que los nombres multilenguaje se muestren traducidos, el filtro
  **Contenido multilenguaje** debe estar activado en
  **Administración del sitio › Extensiones › Filtros** y aplicado a
  **contenido y encabezados**.

## Requisitos

- Moodle 4.5 o superior.
- No requiere otros plugins. Los plugins de campo
  `profilefield_tipmultiselect` y `customfield_tipmultiselect` dependen de
  este.

## Instalación

1. Copiar el código en `local/tipmultiselect/` (o
   `public/local/tipmultiselect/` en sitios Moodle 5.x con layout `public/`).
2. Completar la instalación desde **Administración del sitio › Notificaciones**
   (o por línea de comandos: `php admin/cli/upgrade.php --non-interactive`).
3. Purgar las cachés (**Administración del sitio › Desarrollo › Purgar cachés**
   o `php admin/cli/purge_caches.php`).

## Ajustes

En **Administración del sitio › Extensiones › Extensiones locales › Opciones
de campos multiselección** (requiere permisos de administración del sitio):

| Ajuste | Efecto |
|---|---|
| **Multiselect option categories** | Gestión de categorías de opciones y sus valores. |
| **Campos disponibles en el buscador de cursos** | Qué campos de curso multiselección se ofrecen como filtros en el buscador. Por defecto, todos. Nota: una vez guardado, los campos creados después quedan sin seleccionar hasta volver a guardar. |
| **Etiquetas de opciones por clave** (`keylabels`) | Para campos de curso de tipo menú desplegable cuyas opciones son claves neutras (`health`, `stage2_validation`…), el buscador muestra una cadena de idioma en filtros y tarjetas. Una línea por campo: `nombrecorto\|componente\|prefijo` (ver ejemplo abajo). Si la cadena `prefijo` + clave no existe en el componente, se ve el texto de la opción tal cual. Las líneas mal formadas se rechazan al guardar. Vacío por defecto. |

Ejemplo de `keylabels` (cadenas del tema del sitio):

```
spacetype|theme_manaselab|spacetype_
projectsector|theme_manaselab|sector_
projectstage|theme_manaselab|state_project_
callstatus|theme_manaselab|state_call_
```

El plugin no depende del componente que aporta las cadenas: si este se
desinstala o le falta una cadena, el buscador muestra la clave.

## Desinstalación

El plugin se desinstala desde **Administración del sitio › Extensiones** y
elimina sus dos tablas. Desinstalar antes los plugins de campo que dependen
de él; los valores guardados por esos campos hacen referencia a opciones de
este catálogo y dejarían de poder mostrarse.

## Desarrollo

- Tests: `vendor/bin/phpunit --testsuite local_tipmultiselect_testsuite`.
- Los valores seleccionados se almacenan como CSV de ids envuelto en comas
  (p. ej. `,3,7,12,`) por los plugins de campo; la codificación y
  decodificación vive en la API de este plugin.

## Licencia

GNU GPL v3 or later — 2026 3iPunt (contacte@tresipunt.com)
