<?php
/**
 * @wordpress-plugin
 * Plugin Name: WP Realtime Sports Engine
 * Description: WP Realtime Data Update Sport the World
 * Version: 1.0.0
 * Author: Stave Dev
 */

if (!defined('WPINC')) {
    die;
}
define('REALTIME_SPORT_DIR', trailingslashit(dirname(__FILE__)));
define('REALTIME_SPORT_URL', plugin_dir_url(__FILE__));

global $wpdb;
global $settings;



// Conf
if (!function_exists('is_plugin_active')) {
    include_once(ABSPATH . 'wp-admin/includes/plugin.php');
}

require_once REALTIME_SPORT_DIR . 'vendor/autoload.php';

register_activation_hook(__FILE__, function () {
    $starter = REALTIME_SPORT_DIR . 'service/Starter.php';
    if (file_exists($starter)) {
        require_once $starter;
        if (function_exists('\\RSport\\run_starter_setup')) {
            \RSport\run_starter_setup();
        }
    }
});


require_once REALTIME_SPORT_DIR . 'class.php';

add_action('plugins_loaded', function () {

    $plugin = new \RSport\SPORT();
    $plugin->register();
    $plugin->run();
});

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
  require_once __DIR__ . '/vendor/autoload.php';
}