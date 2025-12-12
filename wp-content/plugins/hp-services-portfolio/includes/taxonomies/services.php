<?php
if (!defined('ABSPATH')) exit;

add_action('init', function () {

    $object_types = ['case_study', 'obra'];

    $labels = [
        'name'              => 'Serviços',
        'singular_name'     => 'Serviço',
        'search_items'      => 'Pesquisar serviços',
        'all_items'         => 'Todos os serviços',
        'parent_item'       => 'Serviço pai',
        'parent_item_colon' => 'Serviço pai:',
        'edit_item'         => 'Editar serviço',
        'update_item'       => 'Atualizar serviço',
        'add_new_item'      => 'Adicionar novo serviço',
        'new_item_name'     => 'Novo serviço',
        'menu_name'         => 'Serviços',
    ];

    register_taxonomy('service', $object_types, [
        'labels'            => $labels,
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => 'servico'],
        'show_in_rest'      => true,
    ]);
});
