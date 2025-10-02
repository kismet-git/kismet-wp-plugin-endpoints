<?php
/**
 * Plugin Name: Kismet Custom Endpoints
 * Description: Adds REST API endpoints and admin settings for third-party integrations.
 * Version: 1.0
 * Author: Kismet Dursun
 */

// Register REST route
add_action('rest_api_init', function () {
  register_rest_route('kismet/v1', '/ping', [
    'methods' => 'GET',
    'callback' => function () {
      return new WP_REST_Response(['message' => 'pong'], 200);
    },
    'permission_callback' => '__return_true'
  ]);
});

// Register admin menu
add_action('admin_menu', function () {
  add_options_page('Kismet API Settings', 'Kismet API', 'manage_options', 'kismet-api-settings', 'kismet_api_settings_page');
});

function kismet_api_settings_page() {
  ?>
  <div class="wrap">
    <h1>Kismet API Settings</h1>
    <form method="post" action="options.php">
      <?php
        settings_fields('kismet_settings');
        do_settings_sections('kismet_settings');
        submit_button();
      ?>
    </form>
  </div>
  <?php
}

// Register setting
add_action('admin_init', function () {
  register_setting('kismet_settings', 'kismet_api_key');
  add_settings_section('kismet_main_section', 'API Config', null, 'kismet_settings');
  add_settings_field('kismet_api_key', 'API Key', function () {
    echo '<input type="text" name="kismet_api_key" value="' . esc_attr(get_option('kismet_api_key')) . '" size="50">';
  }, 'kismet_settings', 'kismet_main_section');
});