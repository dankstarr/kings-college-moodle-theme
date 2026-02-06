<?php
// Configuration for the King's theme.
defined('MOODLE_INTERNAL') || die();

$THEME->name         = 'kings_theme';
$THEME->parents      = ['boost'];
$THEME->enable_dock  = false;

// Load Boost preset SCSS plus this theme's SCSS (see lib.php).
$THEME->scss = function($theme): string {
    return theme_kings_theme_get_main_scss_content($theme);
};

// Layouts used by this theme.
$THEME->layouts = [
    // Custom Figma-inspired course layout.
    'course' => [
        'file'          => 'course.php',
        'regions'       => ['side-pre'],
        'defaultregion' => 'side-pre',
        'options'       => ['langmenu' => true],
    ],

    // Everything else falls back to Boost's default layout.
    'default' => [
        'file'          => 'default.php',
        'regions'       => ['side-pre'],
        'defaultregion' => 'side-pre',
    ],

    // Custom layout for /my/courses.php using the same header treatment.
    'mycourses' => [
        'file'          => 'mycourses.php',
        'regions'       => ['side-pre'],
        'defaultregion' => 'side-pre',
        'options'       => ['nonavbar' => true],
    ],
];

$THEME->rendererfactory = 'theme_overridden_renderer_factory';
