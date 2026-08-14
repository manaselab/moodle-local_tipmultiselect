# Changelog — local_tipmultiselect

All notable changes to this plugin are documented here.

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
