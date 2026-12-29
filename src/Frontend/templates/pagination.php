<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

/**
 * Pagination display provider
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/pagination.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/public
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorLoopHtml;

if (! defined('ABSPATH')) {
	exit;
}

// Initialize sanitized settings
$efpe_settings = isset($_POST['eventful_for_elementor_settings']) ? wp_unslash($_POST['eventful_for_elementor_settings']) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- Array of widget settings, read while rendering an AJAX response whose handler verifies the nonce first; each value is escaped where it is rendered.
$event_per_page       = isset($_POST['post_per_page']) ? sanitize_text_field(wp_unslash($_POST['post_per_page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Read while rendering an AJAX response whose handler verifies the nonce first.
$efpe_event_limit     = isset($_POST['eventful_for_elementor_post_limit']) ? sanitize_text_field(wp_unslash($_POST['eventful_for_elementor_post_limit'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Read while rendering an AJAX response whose handler verifies the nonce first.

if ($show_pagination) {
	// Paged argument.
	if (get_query_var('paged')) {
		$efpe_paged = get_query_var('paged');
	} elseif (get_query_var('page')) {
		$efpe_paged = get_query_var('page');
	} else {
		$efpe_paged = 1;
	}
	$load_more_text    = isset($efpe_settings['load_more_text']) ? $efpe_settings['load_more_text'] : $view_options['load_more_text'];
	$pagination_message = isset($efpe_settings['pagination_message']) ? $efpe_settings['pagination_message'] : $view_options['pagination_message'];
?>
	<span class="ta-efpe-pagination-data" data-loadmoretext="<?php echo esc_attr($load_more_text); ?>" data-endingtext="<?php echo esc_attr($pagination_message); ?>"></span>

	<nav class="efpe-post-pagination efpe-on-desktop <?php echo esc_attr($pagination_type); ?>">
		<?php
		EventfulForElementorLoopHtml::efpe_pagination_bar($events_found, $view_options, $layout_preset, $efpe_gl_id, $efpe_settings, $event_per_page);
		?>
	</nav>
<?php
}
?>