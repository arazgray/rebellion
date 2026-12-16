<?php
defined( 'ABSPATH' ) || exit;

function rebellion_options_menu() {
    add_theme_page( 'Rebellion', 'Rebellion', 'manage_options', 'theme-panel', 'rebellion_options_page' );
}
add_action( 'admin_menu', 'rebellion_options_menu' );

function rebellion_options_register() {
    register_setting( 'rebellion_header', 'title', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'rebellion_header', 'description', array( 'sanitize_callback' => 'wp_kses_post' ) );
    register_setting( 'rebellion_header', 'contact', array( 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    register_setting( 'rebellion_header', 'background', array( 'sanitize_callback' => 'esc_url_raw' ) );
}
add_action( 'admin_init', 'rebellion_options_register' );

function rebellion_options_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Rebellion Theme', 'rebellion' ); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'rebellion_header' ); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="title"><?php esc_html_e( 'Title', 'rebellion' ); ?></label></th>
                    <td><input class="regular-text" type="text" name="title" id="title" value="<?php echo esc_attr( get_option( 'title' ) ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="description"><?php esc_html_e( 'Description', 'rebellion' ); ?></label></th>
                    <td><textarea class="large-text" rows="6" name="description" id="description"><?php echo esc_textarea( get_option( 'description' ) ); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Contact button', 'rebellion' ); ?></th>
                    <td><label><input type="checkbox" name="contact" value="1" <?php checked( true, (bool) get_option( 'contact' ) ); ?>> <?php esc_html_e( 'Show on the home page', 'rebellion' ); ?></label></td>
                </tr>
                <tr>
                    <th scope="row"><label for="background"><?php esc_html_e( 'Header Background', 'rebellion' ); ?></label></th>
                    <td><input class="large-text" type="url" name="background" id="background" value="<?php echo esc_attr( rebellion_header_background() ); ?>"></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
