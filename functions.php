<?php

/**
 * Theme Functions
 *
 * @package Aquata
 */

use AQUATA_THEME\Inc\AQUATA_THEME;

if (! defined('AQUATA_DIR_PATH')) {
    define('AQUATA_DIR_PATH', untrailingslashit(get_template_directory()));
}

if (! defined('AQUATA_DIR_URI')) {
    define('AQUATA_DIR_URI', untrailingslashit(get_template_directory_uri()));
}

require_once AQUATA_DIR_PATH . '/inc/helpers/autoloader.php';

function aquata_get_theme_instance()
{
    AQUATA_THEME::get_instance();
}

aquata_get_theme_instance();

function aquata_enqueue_scripts() {}
