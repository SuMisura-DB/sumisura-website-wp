<?php
if (!defined('ABSPATH')) exit;

/**
 * Add metabox to Case Study edit screen
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'hp_case_details',
        'Detalhes do Caso',
        'hp_render_case_details_metabox',
        'case_study',
        'normal',
        'high'
    );
});

/**
 * Render metabox
 */
function hp_render_case_details_metabox($post) {
    wp_nonce_field('hp_case_details_save', 'hp_case_details_nonce');

    $description = get_post_meta($post->ID, '_hp_case_description', true);
    ?>
    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="hp_case_description">Descrição</label>
            </th>
            <td>
                <textarea
                    name="hp_case_description"
                    id="hp_case_description"
                    rows="6"
                    class="large-text"
                ><?php echo esc_textarea($description); ?></textarea>

                <p class="description">
                    Descrição detalhada do caso de sucesso (texto livre).
                </p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save metabox data
 */
add_action('save_post_case_study', function ($post_id) {

    if (
        !isset($_POST['hp_case_details_nonce']) ||
        !wp_verify_nonce($_POST['hp_case_details_nonce'], 'hp_case_details_save')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['hp_case_description'])) {
        update_post_meta(
            $post_id,
            '_hp_case_description',
            sanitize_textarea_field($_POST['hp_case_description'])
        );
    } else {
        delete_post_meta($post_id, '_hp_case_description');
    }
});
