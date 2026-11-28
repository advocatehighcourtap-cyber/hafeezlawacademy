<?php
if (!defined('ABSPATH')) exit;

function nlac_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'nlac'),
        'footer'  => __('Footer Menu', 'nlac'),
    ));
}
add_action('after_setup_theme', 'nlac_setup');

function nlac_assets() {
    wp_enqueue_style(
        'nlac-fonts',
        'https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,400;1,6..72,500&family=Source+Sans+3:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
        array(), null
    );
    wp_enqueue_style('nlac-style', get_stylesheet_uri(), array('nlac-fonts'), '1.0.0');
    wp_enqueue_script('nlac-js', get_template_directory_uri() . '/assets/theme.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'nlac_assets');

function nlac_fallback_menu() {
    $items = array(
        '/' => 'Home',
        '/section/supreme-court/' => 'Supreme Court',
        '/section/high-court/' => 'High Courts',
        '/section/criminal/' => 'Criminal',
        '/section/constitutional/' => 'Constitutional',
        '/section/tax/' => 'Tax',
        '/section/civil/' => 'Civil',
        '/section/opinions/' => 'Opinions',
        '/videos/' => 'Videos',
        '/about/' => 'About',
    );
    echo '<ul class="nav-list">';
    foreach ($items as $url => $label) {
        printf('<li><a href="%s">%s</a></li>', esc_url(home_url($url)), esc_html($label));
    }
    echo '</ul>';
}

function nlac_video_id($url) {
    $parts = wp_parse_url(trim($url));
    if (!$parts || empty($parts['host'])) return '';
    $host = strtolower($parts['host']);
    if (strpos($host, 'youtu.be') !== false) {
        return trim($parts['path'], '/');
    }
    if (strpos($host, 'youtube.com') !== false) {
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
            if (!empty($query['v'])) return sanitize_text_field($query['v']);
        }
        if (!empty($parts['path']) && preg_match('~/embed/([^/]+)~', $parts['path'], $m)) return sanitize_text_field($m[1]);
    }
    return '';
}
