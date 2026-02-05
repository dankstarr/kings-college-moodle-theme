<?php
defined('MOODLE_INTERNAL') || die();

/**
 * Load Boost SCSS + kings-theme SCSS
 */
function theme_kings_theme_get_main_scss_content($theme) {
    global $CFG;
    // Load Boost default preset
    $scss = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    // Load kings-theme custom styles
    $scss .= file_get_contents(__DIR__ . '/scss/main.scss');
    return $scss;
}

/**
 * Get real Moodle course sections and map them to cards
 */
function theme_kings_theme_get_course_sections($course) {
    global $CFG;
    require_once($CFG->libdir . '/modinfolib.php');

    $modinfo = get_fast_modinfo($course);
    $sections = [];

    foreach ($modinfo->get_section_info_all() as $sectionnum => $sectioninfo) {
        // Skip section 0 (intro) and hidden sections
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
            'readings'   => 0,
            'activities' => $activitycount,
            'url'        => course_get_url($course, $sectioninfo->section)->out(false),
        ];
    }
    return $sections;
}

/**
 * Get section image (fallback-safe)
 * Later you can replace this with real section summary images
 */
function theme_kings_theme_get_section_image($courseid, $sectionnum) {
    return "https://picsum.photos/600/300?course={$courseid}&section={$sectionnum}";
}

/**
 * Calculate real course completion percentage
 */
function theme_kings_theme_get_course_progress($course) {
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
