# King's Theme – Implementation Log

This document records **everything that was implemented and changed** in the King's theme from initial build through to the final layout fix. It is a technical reference for what exists and why.

---

## 1. Theme overview

- **Name:** King's theme (`kings_theme`)
- **Parent:** Boost
- **Scope:** Custom layout for **course** and **mycourses**; all other pages use Boost default layout.
- **Tech:** Custom layout PHP, Mustache templates, one SCSS file (`scss/main.scss`) appended to Boost preset. No custom JavaScript.

---

## 2. Layouts and templates

| Layout    | File                | Template              | Use case                          |
|----------|---------------------|------------------------|-----------------------------------|
| `course` | `layout/course.php` | `templates/course.mustache` | Main course view page             |
| `mycourses` | `layout/mycourses.php` | `templates/mycourses.mustache` | `/my/courses.php` (My courses)    |
| `default` | (Boost)            | —                      | All other Moodle pages            |

- **Course layout:** Full HTML document from the layout; template provides header, banner, main column (info, lessons grid, tutor block), and sidebar (progress, quick links, events). Moodle content is injected via `main_content()`.
- **My courses layout:** Same header style (dark blue band, light blue band, white navbar) and banner (page heading); no lessons/sidebar, so the page is simpler.
- Boost navbar is hidden on course and mycourses via CSS and layout options (`nonavbar` for mycourses).

---

## 3. Header structure (final)

The header and bands were restructured so that:

1. **Dark blue band** (110px) is the top bar with the **white navbar** (nav links) positioned 16px from the top inside it.
2. **Light blue band** (190px) is a **full-width band** (like the dark blue) that sits **under** the white content area.
3. **White body** (banner + main content row) starts **just below the navbar** and sits **on top** of the light blue band.

### DOM structure (course and mycourses)

```
.kings-course-content
├── header.kings-course-header
│   ├── .kings-header-band--primary   (dark blue, 110px)
│   └── .kings-navbar                 (white, 16px from top)
├── .kings-header-band--secondary     (light blue, 190px, full width)
├── .kings-course-banner              (white, overlaps light blue)
└── .row                              (main content + sidebar, white)
```

### CSS approach

- **Header:** `min-height: 110px` only; contains only the primary band and navbar. Full width via `100vw` and `margin-left: calc(-50vw + 50%)`.
- **Light blue band:** Moved **outside** the header; full width (`100vw`, same breakout); height 190px; `margin-top: -32px` so it sits directly under the header (no gap from flex).
- **White body:** `.kings-course-banner` has `margin-top: -(190px + 32px)` so it overlaps the light blue and starts at 110px (just below navbar); `position: relative`, `z-index: 1`, `background: #fff`. The `.row` also has `position: relative`, `z-index: 1`, and white background so all main content sits on top of the light blue.

---

## 4. Page content structure (course)

- **Banner:** Course title only.
- **Main column (col-lg-9):** Info alert (icon + message), “Lessons” heading, lesson cards grid (from real sections), then “Meet the course tutor” block with avatar and bio.
- **Sidebar (col-lg-3):** Progress bar (real completion %), “Quick links” (Assignments, Discussion Forums, Reading list, etc.), “Upcoming events” (course calendar, next 4 weeks, up to 5 events).
- **Body:** 24px horizontal padding; content max-width 1232px; white panel with rounded top corners and shadow.

---

## 5. Data and copy

- **Sections:** From `get_fast_modinfo()`; section 0 and hidden sections excluded. Each section has title, summary, placeholder image URL (picsum with section id as seed), readings count (0), activities count, and link via `moodle_url` with `section` parameter.
- **Progress:** From Moodle completion API; percentage passed to template.
- **Events:** From `core_calendar\local\api::get_action_events_by_course()` inside a **try/catch** so missing or differing calendar API does not break the page.
- **Copy and labels:** All in `theme_kings_theme_course_template_strings()` in `lib.php`; templates use Mustache variables only; no hard-coded strings in templates. Includes nav labels, quick link labels, “Lessons”, “Quick links”, “Upcoming events”, “Meet the course tutor”, progress label, meta text (reading/activity), and mycourses/dashboard/site title.

---

## 6. SCSS and design tokens

- **File:** `scss/main.scss` only; appended to Boost preset in `lib.php` via `get_main_scss_content()`.
- **Variables (top of file):** Colours (e.g. `$kings-page-bg`, `$kings-header-blue`, `$kings-accent`), heights (`$kings-header-primary-height`, `$kings-header-secondary-height`), spacing, radii, max-width. Used consistently so colours and layout can be tuned in one place.
- **Layout resets:** Course and mycourses: no top margin/padding on body, `#page-wrapper`, `#page`, `#page-content`, `#region-main-box`, `#region-main`; Boost navbar hidden.
- **Components:** Header bands, navbar, content panel, banner, info block, lesson cards and grid, sidebar (progress, quick links, events), tutor block. Decorative side strips were removed in a later pass.

---

## 7. Bugs and fixes applied

| Issue | Fix |
|-------|-----|
| Calendar API not available or different (e.g. event type constant) | Wrapped `get_action_events_by_course()` in try/catch; template receives empty events array on failure. |
| Section links wrong or broken | Section URLs built with `moodle_url('/course/view.php', ['id' => $course->id, 'section' => $section->section])`. |
| Section images changing on every load | Placeholder image uses section id as seed (e.g. picsum) so the same section always gets the same image. |
| White body not “just below” navbar; light blue not behind white body | Restructured: light blue band moved out of header; banner + row pulled up with negative margin and given higher z-index and white background so white body sits just below navbar on top of light blue. |

---

## 8. File summary

| File | Role |
|------|------|
| `config.php` | Theme name, parent Boost, SCSS callback, layouts (course, default, mycourses), renderer factory. |
| `version.php` | Plugin version and Moodle dependency. |
| `lib.php` | Template strings, `get_main_scss_content`, `get_course_sections`, `get_section_image`, `get_course_progress`; calendar events in try/catch. |
| `layout/course.php` | Template data (course, sections, events, URLs, strings), full HTML, Moodle wrappers, render course template, then `main_content()`, then close and `standard_end_of_body_html()`. |
| `layout/mycourses.php` | Same shell as course; renders mycourses template (header + banner with page heading). |
| `templates/course.mustache` | Header (primary band + navbar), light blue band, banner, row (main + sidebar). |
| `templates/mycourses.mustache` | Same header + light blue band + banner (page heading). |
| `scss/main.scss` | Variables, layout resets, header/bands/navbar, content/banner/row, info, lessons, sidebar, tutor. |

---

## 9. What was removed or not implemented

- **Decorative side strips:** Previously present; removed so layout matches the “white body on top of light blue” design.
- **Custom JavaScript:** Not required; all links and structure work with Moodle core.
- **Theme settings (admin UI):** Not added; colours and copy are in SCSS and `lib.php`; could be added later.

This implementation log is accurate as of the last change that placed the white body just below the navbar with the light blue band beneath it.
