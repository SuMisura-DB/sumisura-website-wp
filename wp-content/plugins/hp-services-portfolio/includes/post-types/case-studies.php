<?php
if (!defined('ABSPATH')) exit;

add_action('init', function () {

    $labels = [
        'name'               => 'Casos de Sucesso',
        'singular_name'      => 'Caso de Sucesso',
        'menu_name'          => 'Casos de Sucesso',
        'add_new'            => 'Adicionar novo',
        'add_new_item'       => 'Adicionar novo caso',
        'edit_item'          => 'Editar caso',
        'new_item'           => 'Novo caso',
        'view_item'          => 'Ver caso',
        'search_items'       => 'Pesquisar casos',
        'not_found'          => 'Nenhum caso encontrado',
        'not_found_in_trash' => 'Nenhum caso no lixo',
    ];

    register_post_type('case_study', [
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'casos-de-sucesso'],
        'supports'     => ['title', 'thumbnail'], // form-like, no editor
        'show_in_rest' => true,

        // Put this CPT inside the "Serviços" top-level menu
        'show_in_menu' => 'hp_servicos_menu',
    ]);
});

// Disable Gutenberg for this CPT
add_filter('use_block_editor_for_post_type', function ($use, $post_type) {
    if ($post_type === 'case_study') return false;
    return $use;
}, 10, 2);
