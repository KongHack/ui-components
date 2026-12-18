# Changelog

## Unreleased

## 1.0.0 - 2026-12-17

Initial stable release of GCWorld UI Components for PHP 8.4 and later.

### Added

- Eleven standard actions share labels, icons and colors across buttons, badges
  and standalone icons. Applications can register custom actions and explicitly
  override defaults.
- Immutable PHP button builders support navigation, form submission, compact
  and outline styles, disabled states and accessible names for icon-only controls.
- The Bootstrap 5 renderer uses Font Awesome 6 Solid, escapes HTML and supports
  opt-in desktop protocols. A Foundry example demonstrates custom actions.
- The optional Twig extension provides `ui_button`, `ui_icon`, `ui_badge` and
  `ui_label` using the same definitions as PHP.
- Applications can export a merged registry to deterministic JSON and load
  it during deployment, or supply a custom renderer.

### Requirements

- PHP 8.4 or later. The core has no runtime Composer dependencies.
- Twig integration requires `twig/twig:^3.19`.
- The host application supplies CSS and icon assets for the chosen renderer.
