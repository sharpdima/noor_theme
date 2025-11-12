<?php
defined('MOODLE_INTERNAL') || die();
$THEME->name = 'noor_theme';
$THEME->version = '2025111200'; // تاریخ امروز
$THEME->maturity = MATURITY_STABLE;
$THEME->min_moodle_version = '2024051300'; // Moodle 5.1
$THEME->parents = ['degrade']; // **مهم: والد را مشخص می‌کند**
$THEME->scss = function ($theme) {
    return theme_noor_theme_get_main_scss_content($theme);
};
