<?php

/*
 * Plugin Name:       Eventful For Elementor
 * Plugin URI:        https://wpeventful.com/elementor/
 * Description:       Seamlessly showcase events from The Events Calendar or Eventful in Elementor with customizable widgets and dynamic layouts.
 * Version:           2.6.3
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            ThemeAtelier
 * Author URI:        https://themeatelier.net/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       eventful-for-elementor
 * Domain Path:       /languages
 * Elementor tested up to: 4.3.5
 * Elementor Pro tested up to: 3.34.0
 */

use ThemeAtelier\EventfulForElementor\Includes\EventfulForElementor;

if (!defined('ABSPATH')) exit();

require_once __DIR__ . '/vendor/autoload.php';

if (!defined('EVENTFUL_ELEMENTOR_VERSION')) {
    define('EVENTFUL_ELEMENTOR_VERSION', '2.6.3');
}
if (!defined('MINIMUM_ELEMENTOR_VERSION')) {
    define('MINIMUM_ELEMENTOR_VERSION', '3.5.0');
}
if (!defined('MINIMUM_PHP_VERSION')) {
    define('MINIMUM_PHP_VERSION', '7.4');
}
if (!defined('EVENTFUL_ELEMENTOR_EA_PREFIX')) {
    define('EVENTFUL_ELEMENTOR_EA_PREFIX', 'efe_ea_');
}
if (!defined('EVENTFUL_ELEMENTOR_PLUGIN_URL')) {
    define('EVENTFUL_ELEMENTOR_PLUGIN_URL', trailingslashit(plugins_url('/', __FILE__)));
}
if (!defined('EVENTFUL_ELEMENTOR_PLUGIN_PATH')) {
    define('EVENTFUL_ELEMENTOR_PLUGIN_PATH', trailingslashit(plugin_dir_path(__FILE__)));
}
if (!defined('EVENTFUL_ELEMENTOR_BASENAME')) {
    define('EVENTFUL_ELEMENTOR_BASENAME', plugin_basename(__FILE__));
}
if (!defined('EVENTFUL_ELEMENTOR_URL_ASSETS')) {
    define('EVENTFUL_ELEMENTOR_URL_ASSETS', plugin_dir_url(__FILE__) . 'src/Frontend/assets/');
}
if (!defined('EVENTFUL_ELEMENTOR_DEMO_URL')) {
    define('EVENTFUL_ELEMENTOR_DEMO_URL', 'https://wpeventful.com/elementor/');
}

function eventful_for_elementor_run()
{
    // Launch the plugin.
    $EVENTFUL_FOR_ELEMENTOR = new EventfulForElementor();
    $EVENTFUL_FOR_ELEMENTOR->run();
}

// kick-off the plugin
include_once ABSPATH . 'wp-admin/includes/plugin.php';
if (! (is_plugin_active('eventful-pro-for-elementor/eventful-pro-for-elementor.php') || is_plugin_active_for_network('eventful-pro-for-elementor/eventful-pro-for-elementor.php'))) {
    eventful_for_elementor_run();
}

if (!function_exists('efpe_is_the_events_calendar_installed')) {

    function efpe_is_the_events_calendar_installed() // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Uses efpe_, the plugin's established prefix; renaming would break existing callers.
    {
        $file_path = 'the-events-calendar/the-events-calendar.php';
        $installed_plugins = get_plugins();

        return isset($installed_plugins[$file_path]);
    }
}



/**
 * Remove what the former Appsero usage-tracking SDK stored (2.2.0 removed the SDK).
 *
 * Runs only while something is left, so it is a no-op once the site is clean.
 *
 * @return void
 */
function efpe_remove_appsero_data() // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Uses efpe_, the plugin's established prefix.
{
    $prefix = 'eventful-for-elementor';
    $hook   = $prefix . '_tracker_send_event';
    if (false === get_option($prefix . '_allow_tracking') && false === get_option($prefix . '_tracking_notice') && !wp_next_scheduled($hook)) {
        return;
    }
    foreach (array('_allow_tracking', '_tracking_notice', '_tracking_last_send', '_tracking_skipped', '_tracker_data') as $suffix) {
        delete_option($prefix . $suffix);
    }
    wp_clear_scheduled_hook($hook);
}
add_action('plugins_loaded', 'efpe_remove_appsero_data');
