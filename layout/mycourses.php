<?php
// Custom layout for /my/courses.php using the same header treatment as the course page.
defined('MOODLE_INTERNAL') || die();

$strings      = theme_kings_theme_course_template_strings();
$myurl        = new moodle_url('/my/courses.php');
$dashboardurl = new moodle_url('/my/');

// Capture the core My courses content so it can be injected inside .course-format.
$maincontent = $OUTPUT->main_content();

$templatecontext = [
    'pageheading'    => $PAGE->heading,
    'nav_site_title' => $strings['nav_site_title'],
    'nav_mycourses'  => $strings['nav_mycourses'],
    'nav_dashboard'  => $strings['nav_dashboard'],
    'mycoursesurl'   => $myurl->out(false),
    'dashboardurl'   => $dashboardurl->out(false),
    'maincontent'    => $maincontent,
];

echo $OUTPUT->doctype();
echo '<html ' . $OUTPUT->htmlattributes() . '><head>';
echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Source+Sans+Pro:wght@400;600;700&display=swap">';
echo '<title>' . s($OUTPUT->page_title()) . '</title>';
echo '<link rel="shortcut icon" href="' . s($OUTPUT->favicon()) . '" />';
echo $OUTPUT->standard_head_html();
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0"></head>';

echo '<body ' . $OUTPUT->body_attributes([]) . '>';
echo $OUTPUT->standard_top_of_body_html();

echo '<div id="page-wrapper" class="d-print-block">';
echo '<div id="page" class="container-fluid d-print-block" data-region="mainpage">';
echo '<div id="page-content" class="row pb-3 d-print-block">';
echo '<div id="region-main-box" class="col-12"><div id="region-main">';
echo '<span id="user-notifications" aria-live="polite"></span>';

echo $OUTPUT->render_from_template('theme_kings_theme/mycourses', $templatecontext);

echo '</div></div></div></div></div></div>';

echo $OUTPUT->standard_after_main_region_html();
echo $OUTPUT->standard_end_of_body_html();
echo '</body></html>';
