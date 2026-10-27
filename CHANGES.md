# Changelog — local_tipmultiselect

All notable changes to this plugin are documented here.

## 0.5.1 — 2026-10-26 (`2026102600`)

Patch release: Russian and Kyrgyz translations.

### Added

- **Russian (`ru`) and Kyrgyz (`ky`) language packs** with all the plugin
  strings. Before, the course finder showed its labels in English to users
  browsing in those languages.
- Both translations are a **draft pending native review** (marked in the
  file header). Fix them in the plugin files, not with the language
  customisation tool, so the fixes travel with the plugin.

## 0.5.0 — 2026-10-22 (`2026102200`)

Minor release: translated labels for dropdown options that store keys.
Requires Moodle 4.5+.

### Added

- **New admin setting "Option labels by key"** (`keylabels`) — one line
  per dropdown menu course field with the format
  `fieldshortname|component|prefix`. For those fields the course finder
  filters and cards show the string `prefix . option` of the component
  instead of the stored option text (e.g. `health` → "Health and
  wellbeing" in the user's language). When the string does not exist the
  stored text is shown, as before. The plugin is not coupled to the
  component that owns the strings.
- Malformed lines are rejected when saving the setting; unknown fields and
  missing strings are accepted (they may be created later).

### Notes

- Only dropdown menu fields are affected; multiselect (shared options)
  fields already translate through multilang names.
- Search and stored values are unchanged: the filter still matches by the
  option position.

## 0.4.2 — 2026-08-18 (`2026081802`)

Patch release.

### Fixed

- **The course finder title no longer shows twice** — the page printed its
  own heading on top of the one the theme already renders.

## 0.4.1 — 2026-08-18 (`2026081801`)

Patch release: fixes surfaced by the first execution of the acceptance
(Behat) suite.

### Fixed

- **Empty multiselect filters no longer emit a developer warning** — an
  empty multiple autocomplete submits a scalar marker instead of an array;
  the finder now ignores it silently instead of tripping
  `optional_param_array()` (visible as a debugging message with developer
  debug enabled, and as a failure under Behat).

### Notes

- The Behat suite (7 scenarios) now runs and passes; see the plugin
  `tests/behat/` features.

## 0.4.0 — 2026-08-18 (`2026081800`)

Minor release: relevance-based course finder. Requires Moodle 4.5+.

### Added

- **Result cards** — results now display as cards with the course image
  (or the generated pattern), the linked course name, a match-count badge
  and the course field values, highlighting in bold the values that match
  the applied filters.
- **Match mode selector** — multiselect filters can combine as "At least
  one match" (new default: any course sharing at least one selected value
  is listed) or "Match in every field" (previous behaviour). Dropdown,
  checkbox and date filters keep restricting results in both modes.
- **Relevance ordering** — results are ordered by the number of matched
  multiselect values (the bold values), descending.
- New API: `search_courses()` / `count_search_courses()` with match mode
  and score, and `get_course_card_data()` for the card display data.

### Changed

- **Default search behaviour is now "At least one match"**: searches that
  previously returned nothing because not every multiselect filter
  matched will now return partially matching courses, ranked by
  relevance. Use the match mode selector to restore the strict behaviour.
- `get_matching_courses()` / `count_matching_courses()` are kept as
  compatibility wrappers with the strict ("all") semantics.

## 0.3.0 — 2026-08-14 (`2026081400`)

Minor release: course finder filters for core field types. Requires
Moodle 4.5+.

### Added

- **Filters for core course custom fields** — the course finder now also
  offers filters for fields of type dropdown menu (multiple pick, ANY-of),
  checkbox (any / yes / no) and date (optional from/until range, inclusive
  of the whole "until" day). Different fields still combine with ALL-of.
- The "Fields available in the course finder" admin setting now lists the
  fields of every supported type.

### Fixed

- **Selected options hidden in the catalogue now display in the finder
  filters** — previously a selection pointing at a hidden option (e.g.
  coming from "Use my profile values") was applied to the results but not
  shown in the filter control.

### Notes

- Checkbox filters only compare courses with a stored value: a course that
  never saved the field does not match "no".
- Dropdown menu filters match by the option position stored by Moodle
  core; reordering the options of the field redefines the meaning of
  stored values (core behaviour).

## 0.2.0 — 2026-08-13 (`2026081300`)

Minor release: course finder. Requires Moodle 4.5+.

### Added

- **Course finder** — a new page (linked from each user's profile) where
  authenticated users search courses by the multiselect course fields: one
  filter per field, ANY-of semantics within a field, ALL-of between fields,
  shareable URLs and pagination. Only visible courses are listed.
- **"Use my profile values"** — one click prefills the filters with the
  user's profile selections (fields sharing the same option category); the
  prefilled values can be adjusted before searching.
- **New admin setting** — "Fields available in the course finder" selects
  which multiselect course fields are offered as filters (default: all).
  Note: once saved, fields created afterwards stay unselected until the
  setting is saved again.

### Notes

- Only fields of type "Multiselect (shared options)" are offered as
  filters; other custom field types are not searchable yet.

## 0.1.0 — 2026-08-12 (`2026081200`)

Initial release: shared catalogue of option categories for the
tipmultiselect field plugins. Requires Moodle 4.5+.

### Added

- **Option categories and options catalogue** — admins manage categories
  (option sets) and their options (create, edit, reorder, hide) from
  Site administration › Plugins › Local plugins.
- **Public API** — single entry point used by the field plugins: option
  menus, name resolution, id validation, and the shared comma-wrapped CSV
  encoding of selections.
- **User-course matching** — `get_matching_users()` returns the users whose
  profile selections intersect a course's selections, matching only fields
  bound to the same category; deleted users are excluded.
- **Data protection rules** — options referenced by existing data are hidden
  instead of deleted; categories in use cannot be deleted.
- **Multilang names** — category and option names support the Moodle
  multi-language content filter syntax and render in each user's language.

### Notes

- The multi-language content filter must be enabled (applied to content and
  headings) for translated names. The `{mlang}` shorthand additionally
  requires the third-party filter_multilang2 plugin.
- Option ids are site-local: selections restored on a different site will
  not resolve against that site's catalogue.
