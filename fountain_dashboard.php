<?php
/**
 * Plugin Name: Fountain Dashboard
 * Description: Dashboard for fountain management.
 * Version: 1.0.0
 * Author: IvanhoCodes
 */

if (!defined('ABSPATH')) {
    exit;
}

// Plugin constanten
define('FD_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('FD_PLUGIN_URL', plugin_dir_url(__FILE__));

// Bestanden laden
require_once FD_PLUGIN_PATH . 'includes/post-types.php';
require_once FD_PLUGIN_PATH . 'includes/permissions.php';
require_once FD_PLUGIN_PATH . 'includes/functions.php';
require_once FD_PLUGIN_PATH . 'admin/admin.php';

// Plugin initialiseren
function fd_init() {
    // Hier komt de initialisatie.
}
add_action('plugins_loaded', 'fd_init');
