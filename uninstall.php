<?php
/**
 * Uninstall Eventful for Elementor.
 *
 * Removes the data left by the former Appsero usage-tracking SDK and the
 * answer to the email sign-up card. Widget
 * settings live in Elementor's page data and are not touched.
 *
 * @package Eventful_For_Elementor
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}

foreach (array('_allow_tracking', '_tracking_notice', '_tracking_last_send', '_tracking_skipped', '_tracker_data') as $efpe_suffix) {
	delete_option('eventful-for-elementor' . $efpe_suffix);
}
wp_clear_scheduled_hook('eventful-for-elementor_tracker_send_event');

// The answer to the "setup tips by email" card.
delete_option('eventful_for_elementor_email_signup');
