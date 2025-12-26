<?php
function flavor_add_social_fields($user){
    ?>
    <div>
        <h3><?php echo esc_html('Social Profile', 'flavor'); ?></h3>
        <table class="form-table">
            <tr>
                <th><label for="twitter">X</label></th>
                <td><input type="text" name="twitter" id="twiter" value="<?php echo esc_attr( get_the_author_meta('twitter', $user->ID) ); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="facebook">Facebook</label></th>
                <td><input type="text" name="facebook" id="facebook" value="<?php echo esc_attr( get_the_author_meta('facebook', $user->ID) ); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="instagram">Instagram</label></th>
                <td><input type="text" name="instagram" id="instagram" value="<?php echo esc_attr( get_the_author_meta('instagram', $user->ID) ); ?>" class="regular-text" /></td>
            </tr>
        </table>
    </div>
    <?php
}
add_action('show_user_profile', 'flavor_add_social_fields');
add_action('edit_user_profile', 'flavor_add_social_fields');

// Save fields
function flavor_save_social_fields($user_id){
    update_user_meta( $user_id, 'twitter', sanitize_text_field( $_POST['twitter'] ) );
    update_user_meta( $user_id, 'facebook', sanitize_text_field( $_POST['facebook'] ) );
    update_user_meta( $user_id, 'instagram', sanitize_text_field( $_POST['instagram'] ) );
}
add_action('personal_options_update', 'flavor_save_social_fields');
add_action('edit_user_profile_update', 'flavor_save_social_fields');

//enqueue
function flavor_social_enqueue(){
    wp_enqueue_style( 'flavor-social', get_template_directory_uri() . '/public/css/social.css', array(), '1.0', 'all' );
}
add_action( 'wp_enqueue_scripts', 'flavor_social_enqueue' );