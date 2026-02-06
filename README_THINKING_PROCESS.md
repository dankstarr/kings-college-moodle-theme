# King's Theme – My Thinking Process

This document describes **my steps, prompts, and decisions** while building and fixing the King's theme. It reflects the order in which I asked for things and what I had to correct along the way.

---

## 1. Starting point and approach

- I wanted a custom Moodle theme that matched the Figma course design (King's Digital Web Developer task).
- I decided to focus on the **course view** first: one custom layout and template, with other pages falling back to Boost so the plugin stayed small and maintainable.
- I chose a **custom layout file** for the course so I could control the full page structure (header, content, sidebar) without fighting Boost’s default navbar and regions.

---

## 2. Steps and prompts I gave

### Step 1: Blue header and page structure

- I asked for the **blue header** and the overall page structure from the Figma design.
- That led to: custom layout (`course.php`), Mustache template (`course.mustache`), and the initial header with dark blue band and white content area overlapping it.
- I wanted the header to feel like the design: full-width blue at top, then the white content panel.

### Step 2: Close body/html and Moodle output

- I asked to make sure the layout **properly closed** `</body>` and `</html>` and that Moodle’s `standard_end_of_body_html()` was output so core scripts and notifications work.
- This was a correctness fix so the custom layout still plays nicely with Moodle.

### Step 3: Info banner (message + icon)

- I asked for the **info banner** with the message and icon (e.g. “This course starts on Monday…”).
- Implemented as the block with the ℹ icon and static text, styled to match the design.

### Step 4: Lessons heading and lesson cards

- I asked for the **“Lessons”** heading and the **grid of lesson cards** (image, title, summary, readings/activities count).
- This tied into real Moodle sections: `get_course_sections()` (or equivalent) and the template loop over sections.

### Step 5: Sidebar – progress, quick links, events

- I asked for the **sidebar** with:
  - Progress bar (real completion %)
  - Quick links (Assignments, Discussion Forums, Reading list, etc.)
  - Upcoming events (from course calendar)
- I wanted real data where possible (completion API, calendar API) to show Moodle integration.

### Step 6: Decorative edge strips

- I asked for the **decorative strips** on the left and right edges from the design.
- These were implemented in SCSS and later **removed** when we simplified the layout (white body on top of light blue, no side strips).

### Step 7: Colours and polish

- I asked for **colours and polish** to match the Figma design (blues, info background, spacing, radii).
- This led to SCSS variables (design tokens) and consistent use across header, content, and sidebar.

### Step 8: My courses page

- I asked for a **custom layout for “My courses”** (`/my/courses.php`) so it uses the **same header style** (dark blue, light blue, white navbar) and a banner with the page heading.
- So we added `mycourses` layout and `mycourses.mustache`, and applied the same header and band structure.

### Step 9: Quick links position

- I asked to **move Quick links** to the **right** of the main content (course-starts alert and lessons), so the layout is one row: **col-lg-9** (main) and **col-lg-3** (sidebar with progress, quick links, events).
- This was a layout change: quick links live in the sidebar column, not above or below the lessons.

### Step 10: Copy and variables

- I asked for **all labels and copy** to come from a **single place** (e.g. `lib.php`) and for templates to use **variables** only—no hard-coded strings in Mustache.
- SCSS was to use **design tokens** (variables) for colours and spacing so future changes are easy.

### Step 11: Bugs to fix

- I reported or asked to fix:
  - **Calendar API:** Causing errors on some setups (e.g. missing or different event type constants). Fix: wrap the calendar call in **try/catch** and pass an empty events array on failure.
  - **Section URLs:** Links to sections had to be correct. Fix: use **moodle_url** with `section` parameter for course view.
  - **Section images:** Needed to be stable (same section = same image). Fix: use a **placeholder (e.g. picsum) with section id as seed** so images don’t change on every load.

### Step 12: Header and white body (final layout)

- I said: the **white body** should be **just below the navbar**. Right then, the **light background** (light blue) was below the navbar. I wanted the **light blue** to behave like the **dark blue banner**—a full-width band **beneath** the white body—and the **white body to sit on top** of that.
- So the desired order was: dark blue (with navbar) → white body starting right under the navbar → light blue as a full-width band *behind* the white content.
- This led to: moving the light blue band **out of the header**, making it a full-width band in the flow, and pulling the white content (banner + row) **up** with negative margin and higher z-index so the white body is just below the navbar and on top of the light blue.

### Step 13: Porting the static Moon Course HTML

- I then received a **fully fleshed-out static HTML** for the Moon Course design (with Tailwind classes, inline SVGs, placeholder content).
- Instead of sprinkling bits of it into the old structure, I **replaced the entire course template** with that structure:
  - Root wrapper became `.course-format` with the blue background bands (`.bg-top`, `.bg-bottom`).
  - Banner, nav, and content containers were taken directly from the static HTML and translated into regular SCSS (no Tailwind at runtime).
- I mapped all **hard-coded text** (“Course”, “Getting started”, titles, labels) to the existing variables from `lib.php` so the Mustache template stayed data-driven.

### Step 14: Converting Tailwind layout into SCSS

- The static design relied on Tailwind classes and a CDN `<script>`; I didn’t want to ship Tailwind in a Moodle theme.
- I **ported the layout** into `main.scss`:
  - Recreated the spacing, typography, and breakpoints with normal CSS but still using the design tokens I set up earlier.
  - Scoped everything under `.course-format` so only the course and mycourses layouts are affected, not the whole site.
- This gave me the same visual result as the Tailwind mockup, but in a way that fits Moodle and Boost.

### Step 15: Aligning My courses (`/my/courses.php`) with the same design

- I didn’t want `/my/courses.php` to feel like a different world, so I built `mycourses.mustache` using the **same `.course-format` structure**:
  - Same blue background bands.
  - Same navbar style, but with just “My courses” and “Dashboard”.
  - Page heading in the same banner area.
- I then wired up a custom `mycourses` layout so that:
  - Moodle’s standard “My courses” content is captured into a variable.
  - That content is rendered **inside** `.course-format .container`, so the whole page sits in the same white panel as the course view.
- I had to adjust padding on `#region-main-box` and remove an extra flex wrapper to make the courses list span the full width of the container.

### Step 16: Lesson pages (individual section view)

- The assignment also showed a **lesson page** design (for `course/view.php?id=2&section=1` and other sections).
- My goal was: **same header and background**, but only the lesson content in the white body:
  - I detected the `section` query param in `layout/course.php`.
  - For section pages, I looked up the section’s name via `get_fast_modinfo()` and used it as the banner title instead of the course name.
- I captured Moodle’s `main_content()` into a variable and passed it to the template as `{{{maincontent}}}`.
- In the Mustache template I added a simple branch:
  - If `islessonview` is true → render just `{{{maincontent}}}` in the white body (no lessons grid, no tutor card, no sidebar).
  - If not → render the full course overview (cards, tutor, sidebar) plus the usual Moodle content if needed.

### Step 17: Navbar, icons, and accessibility polish

- I made sure the **tertiary navigation** in the header:
  - Uses semantic `<nav>` with `aria-label` set from `nav_site_title`.
  - Has a clear active state for the “Course” tab.
- For **icons** I used:
  - Font Awesome classes for quick links (Assignments, Forums, Reading list, Downloads).
  - Inline SVGs for small decorative icons (tags, accordions), matching the Figma shapes.
- I kept an eye on accessibility:
  - `role="main"` is applied to `.course-format` so screen readers see the main region as the same visual box as the course content.
  - Progress bars and important regions use ARIA attributes where they matter.

### Step 18: Fixing Moodle-specific layout quirks

- Injecting Moodle content into the custom layout meant dealing with some **framework expectations**:
  - Moodle requires the literal `echo $OUTPUT->main_content()` call to appear in layout files; when I removed it (to avoid double rendering), I hit a `codingerror`.
  - I fixed this by:
    - Capturing the content into `$maincontent` for the template.
    - Still calling `echo $OUTPUT->main_content();` later in the layout so Moodle’s check passes—by that point the content is effectively already consumed, so nothing visible is duplicated.
- I also had to:
  - Move `div role="main"` inside `.course-format` so the structural landmark matched the visual box.
  - Wrap and unwrap container elements on `/my/courses.php` until the My courses list aligned properly under the banner without extra white gutters.

---

## 3. Things I had to fix (summary)

| What I had to fix | Why / what was wrong |
|-------------------|------------------------|
| Body/html closure and `standard_end_of_body_html()` | Layout had to output a valid page and Moodle’s end-of-body scripts. |
| Calendar API errors | Core calendar API could be missing or different; theme must not break. |
| Section links | Needed correct Moodle course view URLs with section parameter. |
| Section images changing every load | Used a stable seed (section id) for placeholder images. |
| Header vs white body vs light blue | Initially the light blue was *below* the navbar and the white body wasn’t “on top” of it. I had to clarify: white body just below navbar, light blue as a band *under* the white body. |
| Quick links position | Wanted them in the sidebar to the right of the main content, not in a different place. |
| Copy and tokens | Wanted one source of truth for text (lib) and for design values (SCSS variables). |
| Decorative strips | Removed when we simplified to “white body on top of light blue” layout. |
| Moon Course static HTML | Took the Figma-exported HTML and translated it into a clean Mustache + SCSS structure instead of mixing old and new markup. |
| My courses content outside the header box | Captured `main_content()` and rendered it inside `.course-format` so `/my/courses.php` uses the same white panel and fonts. |
| Lesson pages showing extra overview UI | Added an `islessonview` flag and branched the template so section URLs only show the lesson content, not the overview cards/sidebar. |
| Moodle codingerror about `main_content` | Reintroduced a no-op `echo $OUTPUT->main_content();` in the layout (after capturing it) to satisfy Moodle’s layout validation. |

---

## 4. How I thought about the layout at the end

- I kept in mind **three layers**:
  1. **Dark blue** – top bar with navbar (fixed height, e.g. 110px).
  2. **Light blue** – full-width band *like* the dark blue, but **behind** the content.
  3. **White body** – the actual content (banner + main row) starting **just below the navbar** and **on top** of the light blue.

- So the light blue had to be **pulled out** of the header and become its own full-width block, and the white content had to **overlap** it with negative margin and z-index. That matched the idea: “light blue beneath the white body; white body on top.”

---

## 5. Optional: Git and submission

- I tried to push at some point; it failed due to **uncommitted changes** and/or **no remote** configured. That was environment/setup, not theme logic.
- For submission, the README and this thinking process document explain what was built and how I got there.

---

This file is a record of **my** prompts, steps, and fixes. The technical details of what was actually implemented are in **README_IMPLEMENTATION.md**.
