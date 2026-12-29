<?php

if (!defined('ABSPATH')) {
    exit;
}

// Menu-item toevoegen aan WordPress
function fd_register_admin_menu() {
    add_menu_page(
        'Fonteinenbeheer',          // Paginatitel
        'Fonteinen',                // Naam in sidebar
        'manage_options',           // Benodigde rechten
        'fountain-dashboard',       // Unieke slug
        'fd_render_dashboard',      // Functie die de pagina toont
        'dashicons-admin-site-alt3', // WordPress icoon
        25                          // Positie in sidebar
    );
}

add_action('admin_menu', 'fd_register_admin_menu');


// Dashboardpagina weergeven
function fd_render_dashboard() {
    ?>
    <div class="wrap">
        <h1>Fonteinenbeheer</h1>
        <p>Welkom bij het Fountain Dashboard.</p>
    </div>
    <?php
}
