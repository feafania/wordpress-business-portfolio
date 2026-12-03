# Accessibility Audit (WCAG 2.1 AA)

This file records the accessibility audit of the Pixelcraft Studio site and the fixes applied. Fill in the results while testing.

## Tools used

| Tool | Purpose |
|---|---|
| Lighthouse (Chrome DevTools, Accessibility category) | Automated score and common issues |
| WAVE browser extension | Structure, contrast, ARIA and label errors |
| axe DevTools (free browser extension) | Automated WCAG rule checks |
| Keyboard only (Tab, Shift+Tab, Enter, Space, Esc) | Navigation, focus order, focus visibility |
| macOS VoiceOver (Cmd+F5) | Screen-reader sanity check of landmarks, headings and form |
| Browser zoom 200% and 320px width | Reflow and text resize |

## Pages tested

| Page | Lighthouse A11y | WAVE errors | axe issues | Notes |
|---|---|---|---|---|
| Home |100|0|0| |
| About |100|0|0| |
| Services |100|0|0| |
| Contact (form) |96|0|0| |
| Projects archive |100|0|0| |
| Project type archive |100|0|0| |
| Single project |96|0|0| |
| 404 page |100|0|0| |

## Built-in accessibility features (by design)

- Skip link ("Skip to content") that becomes visible on focus and is offset below the WordPress admin bar.
- Semantic landmarks: `header`, `nav` (labelled Primary, Footer, Breadcrumb, Filter projects by type), `main`, `footer`.
- Primary menu with `aria-current="page"` on the active link; mobile toggle button with `aria-controls` and `aria-expanded`, closes with Esc.
- Visible focus states (`:focus-visible`), with a white ring plus dark outline on dark Elementor sections.
- Colour tokens chosen for contrast of at least 4.5:1 for text; active states are not conveyed by colour alone.
- Form (Forminator): visible labels linked to inputs, required indicators, error text linked with `aria-describedby`, `aria-invalid`, summary message with `role="alert"`, `autocomplete` attributes.
- Images: descriptive alt text set in the Media Library; decorative card image links are hidden from assistive technology because the title link has the same destination.
- External links opening in a new tab include screen-reader text "(opens in a new tab)".
- `prefers-reduced-motion` respected for transitions.
- `<html lang="en-GB">`.

## Manual checklist

| Check | Result | Notes |
|---|---|---|
| One `h1` per page, no skipped heading levels |Pass| |
| Landmarks present and not duplicated without labels |Pass| |
| Tab order follows visual order on every page |Pass| |
| Focus visible on every interactive element, including on dark backgrounds |Pass| |
| Menu works with keyboard on desktop and mobile widths |Pass| |
| Contact form can be completed and submitted by keyboard |Pass| |
| Error messages are announced and readable (text, not colour only) |Pass| |
| All links have meaningful text (no "#" placeholders, no "click here") |Pass| |
| Images have appropriate alt text |Pass| |
| Map iframe has a title |Pass| |
| Text contrast at least 4.5:1, UI components and focus ring at least 3:1 |Pass| |
| Page works at 200% zoom and at 320px width without horizontal scroll |Pass| |
| Touch targets at least 44 x 44 px for main controls |Pass| |

## Issues found and fixes

| # | Issue | Page | Fix | Status |
|---|---|---|---|---|
| 1 |0| | | |
| 2 |0| | | |
| 3 |0| | | |

## Known limitations

- Third-party output (Elementor widgets, Forminator, Google Maps) is only partly controllable. Overrides are placed in the theme `style.css`.
- Automated tools find roughly a third of accessibility issues, so manual keyboard and screen-reader checks were added.