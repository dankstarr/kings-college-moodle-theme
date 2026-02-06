<?php
// Library of helper functions for the King's theme.
defined('MOODLE_INTERNAL') || die();

/** Section image dimensions for placeholder (width, height). */
define('THEME_KINGS_THEME_SECTION_IMAGE_WIDTH', 600);
define('THEME_KINGS_THEME_SECTION_IMAGE_HEIGHT', 300);

/** Upcoming events: weeks ahead and max count. */
define('THEME_KINGS_THEME_EVENTS_WEEKS_AHEAD', 4);
define('THEME_KINGS_THEME_EVENTS_LIMIT', 5);

/**
 * Default copy and labels for the course and mycourses templates.
 *
 * Centralising these strings keeps templates clean and makes it easy
 * to change copy in one place.
 *
 * @return array keyed by identifier (e.g. 'label_lessons').
 */
function theme_kings_theme_course_template_strings(): array {
    global $CFG;

    return [
        'infomessage'      => "This course starts on Monday. You can view all of the course content now, but you will only be able to access the discussion forums on the scheduled day from 00:05 UTC*.",
        'tutorname'        => 'Dr Emma Carter',
        'tutorbio'         => "Hello, welcome to your King's College London online course. I teach at King's College London in the Department of Physics and Astronomy, specialising in planetary science and space exploration. I have over 12 years of experience in teaching and research, focusing on topics such as lunar geology, space mission design, and human exploration of the Moon. My work includes collaborations with international space agencies and contributions to research on lunar surface composition.\n\nIn addition to teaching, I have developed learning resources for space science and led workshops on the future of human spaceflight. I am passionate about helping students understand the scientific, technological, and societal challenges of exploring the Moon and beyond.\n\nI look forward to guiding you through this fascinating subject and supporting your learning journey.",
        // Simple configurable image URL for the tutor profile picture.
        // By default this points at theme/kings_theme/pix/tutor.png.
        'tutorimage'       => $CFG->wwwroot . '/theme/kings_theme/pix/tutor.png',
        'label_lessons'    => 'Lessons',
        'label_quicklinks' => 'Quick links',
        'label_tutor'      => 'Meet the course tutor',
        'label_events'     => 'Upcoming events',
        'label_progress'   => '% progress',
        'nav_course'       => 'Course',
        'nav_getting_started' => 'Getting started',
        'nav_completion'   => 'Completion',
        'nav_participants' => 'Participants',
        'nav_checklist'    => 'Checklist',
        'link_assignments' => 'Assignments and deadlines',
        'link_forums'      => 'Discussion Forums',
        'link_reading'     => 'Reading list',
        'link_downloads'   => 'Downloads',
        'meta_reading'     => ' reading',
        'meta_activity'    => ' activity',
        'nav_mycourses'    => 'My courses',
        'nav_dashboard'    => 'Dashboard',
        'nav_site_title'   => 'About Moodle4Mac',
    ];
}

/**
 * Load Boost's default preset SCSS plus the King's theme SCSS.
 *
 * @param \theme_config $theme theme instance (unused but kept for signature).
 * @return string compiled SCSS source.
 */
function theme_kings_theme_get_main_scss_content(\theme_config $theme): string {
    global $CFG;

    // Start from Boost's default preset so we inherit core styling.
    $scss = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');

    // Append this theme's custom SCSS.
    $scss .= file_get_contents(__DIR__ . '/scss/main.scss');

    return $scss;
}

/**
 * Build a list of course sections for the lessons grid.
 *
 * - Skips section 0 (intro) and hidden sections.
 * - Counts visible activities per section.
 * - Provides a placeholder image URL per section.
 *
 * @param stdClass $course course record.
 * @return array[] list of section data for the Mustache template.
 */
function theme_kings_theme_get_course_sections(stdClass $course): array {
    global $CFG;

    require_once($CFG->libdir . '/modinfolib.php');

    $modinfo  = get_fast_modinfo($course);
    $sections = [];

    foreach ($modinfo->get_section_info_all() as $sectionnum => $sectioninfo) {
        // Skip section 0 (intro) and hidden sections.
        if ($sectionnum == 0 || !$sectioninfo->visible) {
            continue;
        }

        $activitycount = 0;
        if (!empty($modinfo->sections[$sectionnum])) {
            foreach ($modinfo->sections[$sectionnum] as $cmid) {
                if (!empty($modinfo->cms[$cmid]) && $modinfo->cms[$cmid]->visible) {
                    $activitycount++;
                }
            }
        }

        $sections[] = [
            'title'      => format_string($sectioninfo->name),
            'summary'    => format_text($sectioninfo->summary, FORMAT_HTML),
            'image'      => theme_kings_theme_get_section_image($course->id, $sectionnum),
            'readings'   => 0, // Placeholder until we wire up real reading counts.
            'activities' => $activitycount,
            'url'        => (new moodle_url('/course/view.php', [
                'id'      => $course->id,
                'section' => $sectionnum,
            ]))->out(false),
        ];
    }

    return $sections;
}

/**
 * Get a placeholder section image URL.
 *
 * Uses picsum.photos with a deterministic seed so sections
 * always show the same image across requests.
 *
 * @param int $courseid  course id.
 * @param int $sectionnum section number.
 * @return string URL to a placeholder image.
 */
function theme_kings_theme_get_section_image(int $courseid, int $sectionnum): string {
    $w    = THEME_KINGS_THEME_SECTION_IMAGE_WIDTH;
    $h    = THEME_KINGS_THEME_SECTION_IMAGE_HEIGHT;
    $seed = $courseid . '-' . $sectionnum;

    return "https://picsum.photos/seed/{$seed}/{$w}/{$h}";
}

/**
 * Calculate the course completion percentage for the current user.
 *
 * Falls back to 0 when completion is disabled or no progress is available.
 *
 * @param stdClass $course course record.
 * @return int percentage complete, 0–100.
 */
function theme_kings_theme_get_course_progress(stdClass $course): int {
    require_once(__DIR__ . '/../../lib/completionlib.php');

    $completion = new completion_info($course);
    if (!$completion->is_enabled()) {
        return 0;
    }

    $progress = \core_completion\progress::get_course_progress_percentage($course);
    if ($progress === null) {
        return 0;
    }

    return (int) floor($progress);
}
