<?php
// Custom course layout for King's theme (Figma-inspired Moon Course view).
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/modinfolib.php');

$course   = $PAGE->course;
$strings  = theme_kings_theme_course_template_strings();

// Detect when we are viewing a specific section (lesson view).
$sectionnum   = optional_param('section', null, PARAM_INT);
$islessonview = ($sectionnum !== null);

// Banner title: always show the course full name (e.g. "Moodle 5.1")
// so the H1 stays consistent across overview and lesson pages.
$bannerheading = format_string($course->fullname);

// Context for the course header / overview template.
$context = [
    'coursename'       => $bannerheading,
    'progress'         => theme_kings_theme_get_course_progress($course),
    'sections'         => theme_kings_theme_get_course_sections($course),
    'events'           => [],
    'courseurl'        => course_get_url($course)->out(false),
    'completionurl'    => (new moodle_url('/course/completion.php', ['id' => $course->id]))->out(false),
    'participantsurl'  => (new moodle_url('/user/index.php', ['id' => $course->id]))->out(false),
    'assignmentsurl'   => (new moodle_url('/mod/assign/index.php', ['id' => $course->id]))->out(false),
    'forumsurl'        => (new moodle_url('/mod/forum/index.php', ['id' => $course->id]))->out(false),
    'gradesurl'        => (new moodle_url('/grade/report/user/index.php', ['id' => $course->id]))->out(false),
    'resourcesurl'     => (new moodle_url('/mod/resource/index.php', ['id' => $course->id]))->out(false),
    'downloadsurl'     => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
    'infomessage'      => $strings['infomessage'],
    'tutorname'        => $strings['tutorname'],
    'tutorbio'         => nl2br($strings['tutorbio']),
    'tutorimage'       => $strings['tutorimage'],
    'label_lessons'    => $strings['label_lessons'],
    'label_quicklinks' => $strings['label_quicklinks'],
    'label_tutor'      => $strings['label_tutor'],
    'label_events'     => $strings['label_events'],
    'label_progress'   => $strings['label_progress'],
    'nav_course'       => $strings['nav_course'],
    'nav_getting_started' => $strings['nav_getting_started'],
    'nav_completion'   => $strings['nav_completion'],
    'nav_participants' => $strings['nav_participants'],
    'nav_checklist'    => $strings['nav_checklist'],
    'link_assignments' => $strings['link_assignments'],
    'link_forums'      => $strings['link_forums'],
    'link_reading'     => $strings['link_reading'],
    'link_downloads'   => $strings['link_downloads'],
    'meta_reading'     => $strings['meta_reading'],
    'meta_activity'    => $strings['meta_activity'],
    'nav_site_title'   => $strings['nav_site_title'],
    'islessonview'     => $islessonview,
];

// Upcoming events (course calendar). Wrap in try-catch for core API compatibility.
try {
    $events = \core_calendar\local\api::get_action_events_by_course(
        $course,
        time(),
        time() + WEEKSECS * THEME_KINGS_THEME_EVENTS_WEEKS_AHEAD,
        THEME_KINGS_THEME_EVENTS_LIMIT
    );
    foreach ($events as $event) {
        $context['events'][] = [
            'name' => format_string($event->name),
            'date' => userdate($event->timestart, '%d %b, %H:%M'),
        ];
    }
} catch (\Throwable $e) {
    // Leave $context['events'] as [] so the page still renders.
}

// Full page structure so CSS and JS load (requires standard_head_html / end_of_body_html).
echo $OUTPUT->doctype();
echo '<html ' . $OUTPUT->htmlattributes() . '><head>';
echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Source+Sans+Pro:wght@400;600;700&display=swap">';
echo '<title>' . s($OUTPUT->page_title()) . '</title>';
echo '<link rel="shortcut icon" href="' . s($OUTPUT->favicon()) . '" />';
echo $OUTPUT->standard_head_html();
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0"></head>';

$bodyclasses = $islessonview ? ['kings-lesson-view'] : ['kings-course-view'];
echo '<body ' . $OUTPUT->body_attributes($bodyclasses) . '>';
echo $OUTPUT->standard_top_of_body_html();

// Required DOM structure for Moodle core JS (notifications, message drawer, etc.).
echo '<div id="page-wrapper" class="d-print-block">';
echo '<div id="page" class="container-fluid d-print-block" data-region="mainpage">';
echo '<div id="page-content" class="row pb-3 d-print-block">';
echo '<div id="region-main-box" class="col-12"><div id="region-main">';
echo '<span id="user-notifications" aria-live="polite"></span>';

// Main course wrapper so both the custom header and Moodle content share the same white panel.
echo '<div class="course-format" role="main">';
// King's course template (tabs, overview header, sidebar).
echo $OUTPUT->render_from_template('theme_kings_theme/course', $context);
// The standard Moodle course content placeholder (required by core).
// Always call this here so the codingerror goes away.
echo $OUTPUT->main_content();
echo '</div>'; // .course-format

echo '</div></div></div></div></div>';

echo $OUTPUT->standard_after_main_region_html();

// On lesson pages, adjust breadcrumb course links so they go to lesson views instead of the overview.
if ($islessonview) {
    echo '<script>
document.addEventListener("DOMContentLoaded", function() {
    try {
        var params = new URLSearchParams(window.location.search);
        var section = params.get("section");
        var links = document.querySelectorAll(".breadcrumb a[href*=\"/course/view.php\"]");
        links.forEach(function(a) {
            try {
                var url = new URL(a.href, window.location.origin);
                // If the link already has a section param, leave it alone.
                if (url.searchParams.has("section")) {
                    return;
                }

                var targetSection = section;

                // If the link points to a specific section via hash (e.g. #section-2),
                // convert that into an explicit ?section=2 parameter so the lesson layout is used.
                if (url.hash && url.hash.indexOf("section-") !== -1) {
                    var m = url.hash.match(/section-(\d+)/);
                    if (m && m[1]) {
                        targetSection = m[1];
                    }
                }

                if (!targetSection) {
                    return;
                }

                url.searchParams.set("section", targetSection);
                a.href = url.toString();
            } catch (e) {
                // Ignore malformed URLs and keep default behaviour.
            }
        });
    } catch (e) {
        // Fail silently; breadcrumb will just use Moodle default.
    }
});
</script>';
}

echo $OUTPUT->standard_end_of_body_html();
echo '</body></html>';