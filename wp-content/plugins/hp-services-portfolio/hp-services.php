<?php
/*
Plugin Name: HP Services + Case Studies
Description: "Serviços" taxonomy + "Casos de Sucesso" CPT grouped under a single admin menu.
Version: 1.0.0
Author: You
*/

if (!defined('ABSPATH')) exit;

define('HP_SERVICES_PATH', plugin_dir_path(__FILE__));

$includes = [
    HP_SERVICES_PATH . 'includes/post-types/case-studies.php',
    HP_SERVICES_PATH . 'includes/taxonomies/services.php',
    HP_SERVICES_PATH . 'includes/admin/menu.php',
    HP_SERVICES_PATH . 'includes/admin/case-study-metaboxes.php',
];

foreach ($includes as $file) {
    if (file_exists($file)) {
        require_once $file;
    } else {
        // This prevents white screen fatal and gives you a readable reason.
        add_action('admin_notices', function () use ($file) {
            echo '<div class="notice notice-error"><p><strong>HP Services plugin:</strong> Missing include file: <code>' .
                 esc_html(str_replace(ABSPATH, '/', $file)) .
                 '</code></p></div>';
        });
    }
}
