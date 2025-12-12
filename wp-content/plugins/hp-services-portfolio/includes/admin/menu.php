<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {

    add_menu_page(
        'Serviços',
        'Serviços',
        'edit_posts',
        'hp_servicos_menu',
        'hp_servicos_menu_redirect',
        'dashicons-hammer',
        25
    );

    // ✅ DO NOT add "Casos de Sucesso" or "Adicionar Caso" manually
    // WordPress adds them automatically because the CPT uses show_in_menu => 'hp_servicos_menu'.

    // ✅ Keep only the taxonomy management page under the same menu
    add_submenu_page(
        'hp_servicos_menu',
        'Serviços',
        'Serviços',
        'manage_categories',
        'edit-tags.php?taxonomy=service&post_type=case_study'
    );
});

add_action('admin_menu', function () {
    global $submenu;

    $parent = 'edit.php?post_type=obra';

    if (empty($submenu[$parent])) {
        return;
    }

    foreach ($submenu[$parent] as $index => $item) {
        // $item[2] is the submenu slug/url
        if (!empty($item[2]) && strpos($item[2], 'edit-tags.php?taxonomy=service') !== false) {
            unset($submenu[$parent][$index]);
        }
    }
}, 9999);


function hp_servicos_menu_redirect() {
    wp_safe_redirect(admin_url('edit.php?post_type=case_study'));
    exit;
}
