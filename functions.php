<?php
if (!defined('ABSPATH')) {
    exit;
}

function la_march_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'la_march_theme_setup');
