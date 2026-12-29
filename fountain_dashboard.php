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

define('FD_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('FD_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once FD_PLUGIN_PATH . 'includes/post-types.php';
require_once FD_PLUGIN_PATH . 'includes/permissions.php';
require_once FD_PLUGIN_PATH . 'includes/functions.php';

function fd_register_admin_menu() {
    add_menu_page(
        'Fountaindashboard',         // Paginatitel
        'Fountains',                 // Naam in sidebar
        'fd_view_dashboard',         // Benodigde rechten
        'fountain-dashboard',        // Unieke slug
        'fd_render_dashboard',       // Functie die de pagina toont
        'dashicons-admin-site-alt3', // WordPress icoon
        25                           // Positie in sidebar
    );
}

function fd_create_customer_role() {
    add_role(
        'fd_customer',
        'Fonteinen klant',
        [
            'read' => true,
            'fd_view_dashboard' => true,
        ]
    );
}


function fd_init() {
    
}

add_action('plugins_loaded', 'fd_init');
register_activation_hook(__FILE__, 'fd_create_customer_role');
register_activation_hook(__FILE__, 'fd_add_capabilities');

require_once FD_PLUGIN_PATH . 'admin/dashboard.php';
require_once FD_PLUGIN_PATH . 'admin/fountains.php';