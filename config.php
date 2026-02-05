<?php
defined('MOODLE_INTERNAL') || die();

$THEME->name = 'kings_theme';
$THEME->parents = ['boost'];
$THEME->enable_dock = false;
$THEME->scss = function($theme) {
    return theme_kings_theme_get_main_scss_content($theme);
};
$THEME->layouts = [
    'course' => [
        'file' => 'course.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
        'options' => ['langmenu' => true]
    ],
    'default' => [
        'file' => 'default.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre'
    ],
];
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
