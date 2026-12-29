<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * Content
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/item/content.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/public
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorFunctions;

?>
<div class="eventful__item__content">
	<?php
	if ($show_content) {
		$content_to_sanitize = EventfulForElementorFunctions::eventful_for_elementor_content($options, $post, $efpe_settings);

		// Check if $content_to_sanitize is not null before using wp_kses
		if ($content_to_sanitize !== null) {
			$allowed_tags = apply_filters('ta_wp_eventful_for_elementor_allowed_tags', EventfulForElementorFunctions::allowed_tags()); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
			$sanitized_content = wp_kses($content_to_sanitize, $allowed_tags);

			// Output or use the sanitized content
			echo wp_kses_post($sanitized_content);
		} else {
			// Handle the case where $content_to_sanitize is null, e.g., provide a default value
			echo esc_html('Default content');
		}
	}
	if ($show_read_more) {
		$readmore_content = self::eventful_for_elementor_readmore($options, $post, $efpe_settings);
		if ($readmore_content !== null) {
			$sanitized_content = wp_kses_data(wp_strip_all_tags($readmore_content));
		} else {
			$sanitized_content = wp_kses_post('Default content');
		}
	}
	?>
</div>