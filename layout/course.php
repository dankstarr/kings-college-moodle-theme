<?php
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/completionlib.php');

$course = $PAGE->course;
$templatecontext = [
    'coursename'     => format_string($course->fullname),
    'progress'       => theme_kings_theme_get_course_progress($course),
    'sections'      => theme_kings_theme_get_course_sections($course),
    'events'         => [],
    'courseurl'      => course_get_url($course)->out(false),
    'completionurl'  => (new moodle_url('/course/completion.php', ['id' => $course->id]))->out(false),
    'participantsurl'=> (new moodle_url('/user/index.php', ['id' => $course->id]))->out(false),
    'assignmentsurl' => (new moodle_url('/mod/assign/index.php', ['id' => $course->id]))->out(false),
    'forumsurl'      => (new moodle_url('/mod/forum/index.php', ['id' => $course->id]))->out(false),
    'gradesurl'      => (new moodle_url('/grade/report/user/index.php', ['id' => $course->id]))->out(false),
    'resourcesurl'   => (new moodle_url('/mod/resource/index.php', ['id' => $course->id]))->out(false),
];

// Upcoming events (course calendar) - pass course object
$events = \core_calendar\local\api::get_action_events_by_course(
    $course,
    time(),
    time() + WEEKSECS * 4,
    5
);
foreach ($events as $event) {
    $templatecontext['events'][] = [
        'name' => format_string($event->name),
        'date' => userdate($event->timestart, '%d %b, %H:%M')
    ];
}

// Full page structure so CSS and JS load (theme requires <head> with standard_head_html).
echo $OUTPUT->doctype() . '<html ' . $OUTPUT->htmlattributes() . '><head>';
echo '<title>' . s($OUTPUT->page_title()) . '</title>';
echo '<link rel="shortcut icon" href="' . s($OUTPUT->favicon()) . '" />' . $OUTPUT->standard_head_html();
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0"></head>';
echo '<body ' . $OUTPUT->body_attributes([]) . '>' . $OUTPUT->standard_top_of_body_html();

// Required DOM structure for Moodle core JS (notification, reactive, message drawer, process monitor).
echo '<div id="page-wrapper" class="d-print-block"><div id="page" class="container-fluid d-print-block" data-region="mainpage">';
echo '<div id="page-content" class="row pb-3 d-print-block"><div id="region-main-box" class="col-12"><div id="region-main">';
echo '<span id="user-notifications" aria-live="polite"></span>';

// Kings course template (tabs, progress, sections, sidebar).
echo $OUTPUT->render_from_template('theme_kings_theme/course', $templatecontext);

// The **main content placeholder is required** in layout files.
echo $OUTPUT->main_content();

echo '</div></div></div></div></div>';

echo $OUTPUT->standard_after_main_region_html();
echo $OUTPUT->standard_end_of_body_html();
echo '</body></html>';
