# King's Theme – Moodle Theme Plugin

A custom Moodle theme for the King's Digital Web Developer (Digital Education) interview task (2026). It implements the provided Figma course design within Moodle’s theming system.

**Figma reference:** [Web-Dev-task](https://www.figma.com/design/QOeF0F6UE0cauJAH5usJDo/Web-Dev-task?node-id=0-1&p=f&m=dev) (password: kd2026)

**Related docs:** [README_IMPLEMENTATION.md](README_IMPLEMENTATION.md) – technical log of everything implemented and changed. [README_THINKING_PROCESS.md](README_THINKING_PROCESS.md) – steps, prompts, and fixes from the development process.

---

## 1. Approach and key decisions

### Thinking process

- **Scope:** I treated this as a *course-view* theme: one custom layout for the course page that matches the Figma prototype, while other pages fall back to Boost. That keeps the plugin small and maintainable and avoids re-theming the whole site.
- **Layout vs. override:** I chose a **custom layout file** (`course.php`) instead of only overriding the Boost course template. The design needs a different page structure (full-width blue header, overlapping white content, sidebar, no Boost navbar). A dedicated layout gives full control over `<head>`, DOM order, and regions without fighting Boost’s default structure.
- **Data source:** Sections, progress, and events should come from **real Moodle data** where possible: `get_fast_modinfo()` for sections, completion API for progress, and `core_calendar\local\api::get_action_events_by_course()` for upcoming events. That shows integration with Moodle rather than static mock content.
- **CSS strategy:** One custom SCSS file (`scss/main.scss`) appended to Boost’s default preset so we keep Boost’s variables and base styles and only add/override what the design needs. No separate “additional” CSS files—everything lives in the theme.
- **JavaScript:** Kept extremely light. I relied on **Moodle core JS** for almost everything, and added only a small inline script on lesson pages to rewrite breadcrumb course links so they stay on the lesson view instead of jumping back to the overview.
- **Links:** Every nav item and quick link points to **real Moodle URLs** (course view, completion, participants, assignments, forums, grades, resources) so the theme is usable, not just a mock.

### Key decisions summary

| Decision | Choice | Reason |
|----------|--------|--------|
| Parent theme | Boost | Standard, maintained, good SCSS base. |
| Custom layout | Yes, for `course` only | Needed for header/content/sidebar structure and to avoid Boost navbar. |
| Template engine | Mustache (Moodle core) | Fits Moodle’s renderer; no extra dependencies. |
| Section images | Placeholder URL (picsum) | Figma shows images; real section images would need a separate plugin or format setting. Documented as a limitation. |
| Info banner text | Static | Design shows one message; could be driven by a setting or activity later. |
| Responsive | CSS only (grid, media query) | Strip decorations hidden on small viewports; layout stacks. |

---

## 2. What the theme does

- **Course page (overview):** Renders the Figma-style course view when you land on `/course/view.php?id=…` without a `section` parameter:
  - **Blue header** with horizontal nav: Course, Getting started, Completion, Participants, Checklist (all linked to real Moodle pages).
  - **White content area** overlapping the header, with course title and an info banner (icon + text).
  - **Lessons section:** Grid of section cards (image, title, summary, readings/activities count) from the actual course sections (section 0 and hidden sections excluded).
  - **Sidebar:** Progress bar (real completion %), Quick links (Assignments, Discussion Forums, Reading list), and Upcoming events (next 4 weeks, up to 5 events from the course calendar).
  - **Decorative strips:** Vertical coloured strips on the left and right edges (hidden on narrow screens).
- **Lesson pages:** When you click into a specific section (`/course/view.php?id=…&section=N`), the same blue header and bands are shown but the middle of the page displays **standard Moodle lesson/topic content** inside the white panel (no custom overview cards or sidebar). A tiny JS helper keeps breadcrumb links pointing at section views instead of the plain course overview.
- **Other pages:** Use Boost’s default layout (`default.php`), so the rest of Moodle looks unchanged.
- **Styling:** Custom SCSS compiles with Boost; navbar is hidden on the course and mycourses layouts so the custom header is the only top bar. SCSS also visually pulls Moodle’s `course-content` into the same white box as the custom header so they feel like a single component.

---

## 3. How it applies the Figma design

- **Layout:** Full-width blue bar at top; white rounded content block overlapping it; main content (lessons) and sidebar in a two-column layout (responsive).
- **Colours:** Blue header (`#2C6FF2`), light blue info background and progress/links (`#EFF6FF`, `#2563eb`), strip colour (`#A5D6ED`) aligned to the design intent.
- **Typography and spacing:** Heading sizes, margins, and padding on header, content area, cards, and sidebar follow the prototype; exact pixel values may vary.
- **Components:** Nav links with active state (bottom border), info banner with circular icon, lesson cards with image on top and meta line, sidebar progress bar, quick links with icons (bell, comments, book), and event list with calendar icon and date.
- **Interactions:** Hover on nav links and lesson cards (e.g. lift/shadow) implemented in CSS; no custom JS.
- **Accessibility:** Semantic HTML, `aria-hidden` on decorative icons, progress bar with `role="progressbar"` and `aria-valuenow`; focus styles on nav links.

---

## 4. Assumptions and limitations

- **Assumptions:**
  - Moodle 4.x / 5.x with Boost available and SCSS compilation (e.g. via `grunt` or Moodle’s built-in compiler).
  - Course view is the primary target; other pages are fine with Boost.
  - “Getting started” and “Checklist” map to course URL and grades URL respectively for the task; labels can be changed in the template.
- **Limitations:**
  - **Section images:** Cards use a placeholder image URL (e.g. picsum) per section. Real section images would require a course format or plugin that stores an image per section, or a theme setting plus file API.
  - **Info banner:** Text is static in the Mustache template. Making it configurable would need a theme setting and passing it through the layout.
  - **Readings count:** Currently fixed at 0 in section data; would need integration with a resource/book plugin or custom logic to be real.
  - **Single course layout:** Only the main course view uses this design; course format modules (e.g. topics, weeks) still output their content via `main_content()`—the theme wraps it with the custom header, info block, and sidebar.

---

## 5. What I would improve with more time

- **Theme settings:** Admin options for header colour, strip colour, and info banner text so the look can be tuned without editing SCSS/Mustache.
- **Section images:** Integrate with a way to set a section image (e.g. section summary with an image, or a small custom plugin) and fall back to placeholder only when none is set.
- **Readings:** Count actual resources/books per section and expose in section data.
- **Accessibility:** Full keyboard navigation and screen-reader testing; ensure all interactive elements and live regions are announced correctly.
- **JavaScript (optional):** If the design had tab-like behaviour without leaving the page, a small JS module could toggle content or sync the “active” nav state with the current view.
- **RTL:** Add RTL-aware margins and layout if required.
- **Documentation:** Inline comments in `layout/course.php` and `lib.php` are in place; a short “Theme development” section could be added for future maintainers.

---

## 6. Step-by-step installation

1. **Obtain the plugin**
   - Download or copy the theme folder so it is named exactly `kings_theme`.

2. **Install into Moodle**
   - Place the `kings_theme` folder inside Moodle’s `theme/` directory so the path is:
     - `[moodleroot]/theme/kings_theme/`
   - Ensure all files (e.g. `config.php`, `version.php`, `lib.php`, `layout/course.php`, `templates/course.mustache`, `scss/main.scss`) are present.

3. **Upgrade Moodle**
   - Log in as an administrator and go to **Site administration → Notifications**. Moodle will detect the new theme and run the upgrade. Follow the prompts to complete the upgrade.

4. **Compile SCSS (if your install doesn’t do it automatically)**
   - If your site uses Grunt for themes:
     - From the Moodle root: `npx grunt exec:theme_kings_theme` then `npx grunt sass:theme_kings_theme`
   - Or use **Site administration → Development → Theme selector** and switch to King’s theme temporarily to trigger compilation if your setup does it on first use.

5. **Enable the theme**
   - Go to **Site administration → Appearance → Themes → Theme selector**.
   - Choose **King's theme** (or “kings_theme”) as the default theme, or allow users to select it.
   - Save changes.

6. **View a course**
   - Navigate to any course (e.g. course view). The course page should use the new blue header, lesson cards, and sidebar. Other pages will use Boost (or the default layout).

7. **Purge caches (if needed)**
   - **Site administration → Development → Purge all caches** if styles or layout don’t update after changes.

---

## 7. How the theme works (structure, CSS/JS, key files)

### High-level structure

- The theme **extends Boost** and overrides only what’s needed for the course view.
- For the **course** layout, the layout file outputs a full HTML document (doctype, `<html>`, `<head>`, `<body>`) and the required Moodle wrapper divs, then renders a single Mustache template that contains the header, content area, lessons grid, and sidebar. Moodle’s main content (e.g. from the course format) is injected via `main_content()` inside that structure.
- **CSS** is provided as SCSS; Moodle (or Grunt) compiles it and appends it to Boost’s preset, so the course page gets both Boost base and the custom rules.
- **JavaScript** is Moodle core only; no custom JS files. The layout ensures the presence of `#page-wrapper`, `#page`, `#region-main`, and `#user-notifications` so core scripts (notifications, reactive components, etc.) work.

### Key files

| File | Purpose |
|------|--------|
| `config.php` | Theme name, parent (Boost), SCSS callback, layout definitions (course + default), renderer factory. |
| `version.php` | Plugin version and Moodle dependency; used by the installer and upgrade. |
| `lib.php` | `get_main_scss_content()`: concatenates Boost preset + `scss/main.scss`. `get_course_sections()`: builds section list (title, summary, image URL, readings, activities, link). `get_section_image()`: returns placeholder image URL per section. `get_course_progress()`: returns course completion percentage. |
| `layout/course.php` | Builds template data (course name, progress, sections, events, nav/quick-link URLs), outputs full HTML and Moodle wrappers, renders `theme_kings_theme/course` template, then `main_content()`, then closes wrappers and outputs `standard_end_of_body_html()`. |
| `templates/course.mustache` | Markup for header nav, course title, info banner, lessons grid (loop over sections), sidebar (progress, quick links, events). Uses Bootstrap grid classes where appropriate. |
| `scss/main.scss` | Resets for course layout (no top margin/padding, navbar hidden), header and nav, content panel, info banner, lesson cards and grid, sidebar and progress, quick links and event list, decorative strips (with responsive hide). |

### CSS/JS usage

- **CSS:** All custom styling is in `scss/main.scss` (variables at top, then layout and component rules). It is loaded as part of the theme’s compiled CSS; no separate “additional” CSS file. Course layout is targeted with `.pagelayout-course` and descendant selectors where needed.
- **JS:** No theme-specific JavaScript. The layout intentionally outputs the standard Moodle DOM so that core JS (e.g. notifications, message drawer) continues to work on the custom course layout.

---

## 8. Screenshots of the working implementation

*(Add your own screenshots here after testing on your Moodle instance.)*

Suggested captures:

1. **Course view – full page:** Blue header, white content area, lesson cards, and sidebar visible.
2. **Course view – sidebar detail:** Progress bar, Quick links, and Upcoming events.
3. **Course view – narrow viewport (optional):** Stacked layout and strips hidden.

Example placeholder:

```
[Screenshot 1: Course page – full layout]
[Screenshot 2: Sidebar and lesson cards]
[Screenshot 3: Optional – mobile/narrow view]
```

---

## 9. Optional supporting plugin

No additional plugin (e.g. local or block) is included. The theme uses only:

- Moodle core APIs (course, completion, calendar, modinfo),
- The theme’s own layout and template,
- One custom SCSS file.

If section images or configurable banner text were required in production, a small **local plugin** or **theme setting** could provide that; it would be documented in the README and the theme would call it from `lib.php` or the layout. For this task, the theme alone is sufficient.

---

## 10. Submitting the task

- **Deliverables:** Zip the `kings_theme` folder (or the whole `theme` directory if you prefer) and submit the plugin source code.
- **README:** This file covers approach, key decisions, what the theme does, how it matches the Figma design, assumptions/limitations, possible improvements, installation steps, how the theme works, and a place for screenshots.
- **Screenshots:** Add them in Section 8 above before submission.
- **Optional plugin:** Not used; explanation in Section 9.

Thank you for considering this submission. I’m happy to discuss the approach and any part of the implementation in the interview.
