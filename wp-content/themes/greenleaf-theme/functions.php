<?php

// ===============================
// Theme Setup
// ===============================
function greenleaf_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('menus');
}
add_action('after_setup_theme', 'greenleaf_theme_setup');

// ===============================
// Define Theme Constants
// ===============================
define('THEME_URL', get_template_directory_uri());
define('THEME_DIR', get_template_directory());

// ===============================
// Enqueue CSS & JS
// ===============================
function greenleaf_enqueue_scripts() {
    // Main style.css
    wp_enqueue_style(
        'greenleaf-style',
        get_stylesheet_uri(),
        array(), // No dependencies
        wp_get_theme()->get('Version') // Use theme version for cache busting
    );
}
add_action('wp_enqueue_scripts', 'greenleaf_enqueue_scripts');

// ===============================
// Register Menu
// ===============================
function greenleaf_register_menu() {
    register_nav_menu('main-menu', __('Main Menu', 'greenleaf'));
}
add_action('init', 'greenleaf_register_menu');

// ===============================
// Default Menu Fallback
// ===============================
function greenleaf_default_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . home_url() . '">Home</a></li>';
    echo '<li><a href="' . home_url('/about') . '">About</a></li>';
    echo '<li><a href="' . home_url('/services') . '">Services</a></li>';
    echo '<li><a href="' . home_url('/contact') . '">Contact</a></li>';
    echo '</ul>';
}

// ===============================
// Add Post Thumbnail Support
// ===============================
function greenleaf_theme_features() {
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ]);
}
add_action('after_setup_theme', 'greenleaf_theme_features');

