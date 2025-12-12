<?php
/*
Plugin Name: Obras – Construction Projects
Description: Custom post type and taxonomy for construction projects (Obras).
Version: 1.0
Author: You
*/

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', 'obras_register_cpt');
function obras_register_cpt() {
    $labels = array(
        'name'          => 'Obras',
        'singular_name' => 'Obra',
        'menu_name'     => 'Obras',
        'add_new_item'  => 'Adicionar Nova Obra',
        'edit_item'     => 'Editar Obra',
        'new_item'      => 'Nova Obra',
        'view_item'     => 'Ver Obra',
        'search_items'  => 'Pesquisar Obras',
    );

    $args = array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'obras'),
        'menu_icon'    => 'dashicons-hammer',
        'supports'     => array('title', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    );

    register_post_type('obra', $args);
}

add_action('init', 'obras_register_taxonomy');
function obras_register_taxonomy() {
    register_taxonomy(
        'obra_categoria',
        'obra',
        array(
            'label'        => 'Categorias de Obras',
            'hierarchical' => true,
            'rewrite'      => array('slug' => 'categoria-obra'),
            'show_in_rest' => true,
        )
    );
}

// Add meta box
add_action('add_meta_boxes', 'obras_add_meta_box');
function obras_add_meta_box() {
    add_meta_box(
        'obra_details',
        'Detalhes da Obra',
        'obras_render_meta_box',
        'obra',
        'normal',
        'high'
    );

    add_meta_box(
        'obra_gallery',
        'Galeria de Imagens',
        'obras_render_gallery_meta_box',
        'obra',
        'normal',
        'default'
    );
}

function obras_render_gallery_meta_box($post) {
    wp_nonce_field('obras_save_gallery', 'obras_gallery_nonce');

    $gallery_ids = get_post_meta($post->ID, '_obra_gallery', true);
    $ids_array   = $gallery_ids ? explode(',', $gallery_ids) : array();
    ?>
    <div id="obra-gallery-wrapper">
        <input type="hidden"
               id="obra_gallery_ids"
               name="obra_gallery_ids"
               value="<?php echo esc_attr($gallery_ids); ?>">

        <p>
            <button type="button" class="button" id="obra_gallery_add">
                Selecionar / Alterar imagens da galeria
            </button>
        </p>

        <ul id="obra_gallery_preview" style="display:flex;flex-wrap:wrap;gap:10px;margin:0;padding:0;">
            <?php
                if (!empty($ids_array)) {
                    foreach ($ids_array as $id) {
                        $id = (int) $id;
                        if ($id) {
                            echo '<li class="obra-gallery-item" data-id="' . esc_attr($id) . '" style="list-style:none;position:relative;cursor:move;">';
                            echo wp_get_attachment_image($id, 'thumbnail', false, array('style' => 'max-width:100px;height:auto;display:block;'));
                            echo '<button type="button" class="button-link obra-remove-image" style="color:#b32d2e;margin-top:4px;">Remover</button>';
                            echo '</li>';
                        }
                    }
                }
            ?>
        </ul>

    </div>

    <script>
        jQuery(function($){
            var frame;
            var $idsField = $('#obra_gallery_ids');
            var $preview  = $('#obra_gallery_preview');

            function refreshIdsFromPreview() {
                var ids = [];
                $preview.find('.obra-gallery-item').each(function(){
                    var id = $(this).data('id');
                    if (id) {
                        ids.push(id);
                    }
                });
                $idsField.val(ids.join(','));
            }

            $('#obra_gallery_add').on('click', function(e){
                e.preventDefault();

                // Reuse frame if already created
                if (frame) {
                    frame.open();
                    return;
                }

                frame = wp.media({
                    title: 'Selecionar imagens da galeria',
                    button: { text: 'Usar estas imagens' },
                    multiple: true
                });

                // When opening, pre-select existing images
                frame.on('open', function(){
                    var selection = frame.state().get('selection');
                    var idsVal    = $idsField.val();

                    if (!idsVal) return;

                    var ids = idsVal.split(',');

                    ids.forEach(function(id){
                        id = parseInt(id, 10);
                        if (!id) return;

                        var attachment = wp.media.attachment(id);
                        if (!attachment) return;

                        attachment.fetch();
                        selection.add(attachment);
                    });
                });

                // When selecting images in the modal
                frame.on('select', function(){
                    var selection = frame.state().get('selection');
                    $preview.empty();

                    selection.each(function(attachment){
                        attachment = attachment.toJSON();
                        var id      = attachment.id;
                        var thumbUrl = attachment.sizes && attachment.sizes.thumbnail
                            ? attachment.sizes.thumbnail.url
                            : attachment.url;

                        var item = '' +
                            '<li class="obra-gallery-item" data-id="'+ id +'" style="list-style:none;position:relative;">' +
                                '<img src="'+ thumbUrl +'" style="max-width:100px;height:auto;display:block;" />' +
                                '<button type="button" class="button-link obra-remove-image" style="color:#b32d2e;margin-top:4px;">Remover</button>' +
                            '</li>';

                        $preview.append(item);
                    });

                    refreshIdsFromPreview();
                });

                frame.open();
            });

            // Enable drag & drop sorting
            $preview.sortable({
                items: '.obra-gallery-item',
                cursor: 'move',
                update: function() {
                    refreshIdsFromPreview();
                }
            });

            // Remove single image from gallery
            $preview.on('click', '.obra-remove-image', function(e){
                e.preventDefault();
                $(this).closest('.obra-gallery-item').remove();
                refreshIdsFromPreview();
            });
        });
    </script>

    <?php
}


// Render fields
function obras_render_meta_box($post) {
    wp_nonce_field('obras_save_meta', 'obras_meta_nonce');

    // Get existing values
    $fields = array(
        'ref',
        'client_name',
        'description',
        'summary',
        'in_development',
        'completion_date',
        'net_area',
        'gross_area',
        'terrain_area',
        'floors',
        'address',
        'zipcode1',
        'zipcode2',
        'latitude',
        'longitude',
        'youtube_id',
        'is_featured',
        'visibility',
        'active',
    );

    $values = array();
    foreach ($fields as $field) {
        $values[$field] = get_post_meta($post->ID, "_obra_{$field}", true);
    }

    ?>
    <table class="form-table">
    <tr>
        <th><label for="obra_ref">Ref</label></th>
        <td>
            <?php
            $ref_value = !empty($values['ref']) ? $values['ref'] : '';
            $placeholder = $ref_value ? '' : 'Será gerada após guardar';
            ?>
            <input type="text"
                name="obra_ref_display"
                id="obra_ref"
                value="<?php echo esc_attr($ref_value); ?>"
                placeholder="<?php echo esc_attr($placeholder); ?>"
                class="regular-text"
                disabled>
            <p class="description">Este código é gerado automaticamente (ex: SM1, SM2...).</p>
        </td>
    </tr>

        <tr>
            <th><label for="obra_client_name">Cliente</label></th>
            <td><input type="text" name="obra_client_name" id="obra_client_name" value="<?php echo esc_attr($values['client_name']); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="obra_description">Descrição</label></th>
            <td>
                <textarea name="obra_description" id="obra_description" rows="4" class="large-text"><?php echo esc_textarea($values['description']); ?></textarea>
            </td>
        </tr>
        <tr>
            <th><label for="obra_summary">Resumo</label></th>
            <td>
                <textarea name="obra_summary" id="obra_summary" rows="3" class="large-text"><?php echo esc_textarea($values['summary']); ?></textarea>
            </td>
        </tr>
        <tr>
            <th><label for="obra_in_development">Em construção?</label></th>
            <td><input type="checkbox" name="obra_in_development" id="obra_in_development" value="1" <?php checked($values['in_development'], '1'); ?>></td>
        </tr>
        <tr>
            <th><label for="obra_completion_date">Data conclusão</label></th>
            <td><input type="date" name="obra_completion_date" id="obra_completion_date" value="<?php echo esc_attr($values['completion_date']); ?>"></td>
        </tr>
        <tr>
            <th>Áreas (m²)</th>
            <td>
                <label>Área útil:
                    <input type="number" name="obra_net_area" value="<?php echo esc_attr($values['net_area']); ?>" style="width: 100px;">
                </label>
                &nbsp;&nbsp;
                <label>Área bruta:
                    <input type="number" name="obra_gross_area" value="<?php echo esc_attr($values['gross_area']); ?>" style="width: 100px;">
                </label>
                &nbsp;&nbsp;
                <label>Área terreno:
                    <input type="number" name="obra_terrain_area" value="<?php echo esc_attr($values['terrain_area']); ?>" style="width: 100px;">
                </label>
            </td>
        </tr>
        <tr>
            <th><label for="obra_floors">Nº pisos</label></th>
            <td><input type="number" name="obra_floors" id="obra_floors" value="<?php echo esc_attr($values['floors']); ?>" style="width: 80px;"></td>
        </tr>
        <tr>
            <th>Morada</th>
            <td>
                <input type="text" name="obra_address" value="<?php echo esc_attr($values['address']); ?>" class="regular-text"><br><br>
                <label>Código postal:
                    <input type="number" name="obra_zipcode1" value="<?php echo esc_attr($values['zipcode1']); ?>" style="width: 80px;"> -
                    <input type="number" name="obra_zipcode2" value="<?php echo esc_attr($values['zipcode2']); ?>" style="width: 80px;">
                </label>
            </td>
        </tr>
        <tr>
            <th>Coordenadas</th>
            <td>
                <label>Latitude:
                    <input type="text" name="obra_latitude" value="<?php echo esc_attr($values['latitude']); ?>" style="width: 120px;">
                </label>
                &nbsp;&nbsp;
                <label>Longitude:
                    <input type="text" name="obra_longitude" value="<?php echo esc_attr($values['longitude']); ?>" style="width: 120px;">
                </label>
            </td>
        </tr>
        <tr>
            <th><label for="obra_youtube_id">YouTube ID</label></th>
            <td><input type="text" name="obra_youtube_id" id="obra_youtube_id" value="<?php echo esc_attr($values['youtube_id']); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th>Destaques</th>
            <td>
                <label>
                    <input type="checkbox" name="obra_is_featured" value="1" <?php checked($values['is_featured'], '1'); ?>>
                    Obra em destaque
                </label>
            </td>
        </tr>
    </table>
    <?php
}

add_action('admin_enqueue_scripts', 'obras_admin_enqueue');
function obras_admin_enqueue($hook) {
    global $post;

    // Only load on obra edit/create screens
    if (
        ($hook === 'post-new.php' || $hook === 'post.php') &&
        isset($post) && $post->post_type === 'obra'
    ) {
        wp_enqueue_media(); // needed for the media frame
        wp_enqueue_script('jquery-ui-sortable'); // drag & drop ordering
    }
}


// Save fields
add_action('save_post_obra', 'obras_save_meta');
function obras_save_meta($post_id) {
    if (!isset($_POST['obras_meta_nonce']) || !wp_verify_nonce($_POST['obras_meta_nonce'], 'obras_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // Helper to store
    $map = array(
        // 'ref'             => 'sanitize_text_field',
        'client_name'     => 'sanitize_text_field',
        'description'     => 'sanitize_textarea_field',
        'summary'         => 'sanitize_textarea_field',
        'completion_date' => 'sanitize_text_field',
        'net_area'        => 'intval',
        'gross_area'      => 'intval',
        'terrain_area'    => 'intval',
        'floors'          => 'intval',
        'address'         => 'sanitize_text_field',
        'zipcode1'        => 'intval',
        'zipcode2'        => 'intval',
        'latitude'        => 'floatval',
        'longitude'       => 'floatval',
        'youtube_id'      => 'sanitize_text_field',
    );

    foreach ($map as $key => $sanitize) {
        $field_name = "obra_{$key}";
        if (isset($_POST[$field_name])) {
            $value = call_user_func($sanitize, $_POST[$field_name]);
            update_post_meta($post_id, "_obra_{$key}", $value);
        } else {
            delete_post_meta($post_id, "_obra_{$key}");
        }
    }

    // Booleans
    $bools = array('in_development', 'is_featured', 'visibility', 'active');
    foreach ($bools as $key) {
        $field_name = "obra_{$key}";
        $value = isset($_POST[$field_name]) ? '1' : '0';
        update_post_meta($post_id, "_obra_{$key}", $value);
    }

    // ---------- AUTO-GENERATE REF IF EMPTY ----------
    $current_ref = get_post_meta($post_id, '_obra_ref', true);

    if (empty($current_ref)) {
        // Here you can change "SM" to whatever prefix you want
        $new_ref = 'SM' . $post_id;
        update_post_meta($post_id, '_obra_ref', $new_ref);
    }

    // ---------- SAVE GALLERY ----------
    if (
        isset($_POST['obras_gallery_nonce']) &&
        wp_verify_nonce($_POST['obras_gallery_nonce'], 'obras_save_gallery')
    ) {
        if (isset($_POST['obra_gallery_ids'])) {
            // Just basic sanitize: allow numbers and commas
            $raw   = sanitize_text_field($_POST['obra_gallery_ids']);
            $ids   = array_filter(array_map('absint', explode(',', $raw)));
            $value = implode(',', $ids);

            update_post_meta($post_id, '_obra_gallery', $value);
        } else {
            delete_post_meta($post_id, '_obra_gallery');
        }
    }

}
