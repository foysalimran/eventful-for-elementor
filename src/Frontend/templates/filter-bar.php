<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 *  Shuffle filter bar file
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/filter-bar.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorLiveFilter;

$efpe_adv_enable = isset($efpe_settings['eventful_for_elementor_advanced_filter_enable'])
	? $efpe_settings['eventful_for_elementor_advanced_filter_enable']
	: (isset($view_options['eventful_for_elementor_advanced_filter_enable']) ? $view_options['eventful_for_elementor_advanced_filter_enable'] : 'yes');
$efpe_keyword_enable = isset($efpe_settings['eventful_for_elementor_filter_by_keyword'])
	? $efpe_settings['eventful_for_elementor_filter_by_keyword']
	: (isset($view_options['eventful_for_elementor_filter_by_keyword']) ? $view_options['eventful_for_elementor_filter_by_keyword'] : '');
$efpe_has_filter_group = !empty($view_options['filter_options_group']) || !empty($efpe_settings['filter_options_group']);
$efpe_show_bar = ('yes' === $efpe_adv_enable && $efpe_has_filter_group) || 'yes' === $efpe_keyword_enable || is_array($advanced_filter);

if ($efpe_show_bar) {

	ob_start();
	EventfulForElementorLiveFilter::eventful_for_elementor_live_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args, $efpe_gl_id);
	EventfulForElementorLiveFilter::eventful_for_elementor_author_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args);
	$filter_bar = ob_get_clean();

	ob_start();
	EventfulForElementorLiveFilter::eventful_for_elementor_live_search_bar($view_options, $efpe_settings, $efpe_gl_id);
	$ex_filter_bar = ob_get_clean();

	$show_reset = isset($efpe_settings['keyword_show_reset_button'])
		? $efpe_settings['keyword_show_reset_button']
		: (isset($view_options['keyword_show_reset_button']) ? $view_options['keyword_show_reset_button'] : 'yes');

	$reset_text_setting = isset($efpe_settings['keyword_reset_button_text']) && '' !== $efpe_settings['keyword_reset_button_text']
		? $efpe_settings['keyword_reset_button_text'] : '';
	$reset_text = '' !== $reset_text_setting
		? $reset_text_setting
		: (isset($view_options['keyword_reset_button_text']) && '' !== $view_options['keyword_reset_button_text']
			? $view_options['keyword_reset_button_text']
			: esc_html__('Reset', 'eventful-for-elementor'));

	// Show / Hide Filter button: only when both the search bar and advanced filters render.
	$efpe_show_hide_setting = isset($efpe_settings['show_hide_filter_button'])
		? $efpe_settings['show_hide_filter_button']
		: (isset($view_options['show_hide_filter_button']) ? $view_options['show_hide_filter_button'] : '');
	$efpe_search_in_filters = isset($efpe_settings['add_search_filter_post'])
		? $efpe_settings['add_search_filter_post']
		: (isset($view_options['add_search_filter_post']) ? $view_options['add_search_filter_post'] : '');
	$efpe_show_hide_filter = 'yes' === $efpe_keyword_enable
		&& 'yes' === $efpe_adv_enable
		&& 'yes' === $efpe_search_in_filters
		&& 'yes' === $efpe_show_hide_setting
		&& ! empty($ex_filter_bar)
		&& ! empty($filter_bar);

	echo '<div class="efpe-filter-section' . ($efpe_show_hide_filter ? ' efpe-show-hide-active' : '') . '">';

	// Search bar — rendered first, above the advanced filters.
	if (! empty($ex_filter_bar)) {
		echo '<div class="eventful_for_elementor_ex_filter_bar">';
		echo $ex_filter_bar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filter markup, escaped where it is built.
		if ($efpe_show_hide_filter) {
			$efpe_show_text_setting = isset($efpe_settings['show_button_text']) && '' !== $efpe_settings['show_button_text']
				? $efpe_settings['show_button_text'] : '';
			$efpe_show_text = '' !== $efpe_show_text_setting
				? $efpe_show_text_setting
				: (isset($view_options['show_button_text']) && '' !== $view_options['show_button_text']
					? $view_options['show_button_text']
					: esc_html__('Show Filter', 'eventful-for-elementor'));

			$efpe_hide_text_setting = isset($efpe_settings['hide_button_text']) && '' !== $efpe_settings['hide_button_text']
				? $efpe_settings['hide_button_text'] : '';
			$efpe_hide_text = '' !== $efpe_hide_text_setting
				? $efpe_hide_text_setting
				: (isset($view_options['hide_button_text']) && '' !== $view_options['hide_button_text']
					? $view_options['hide_button_text']
					: esc_html__('Hide Filter', 'eventful-for-elementor'));

			echo '<button type="button" class="efpe_show_hide_filter" data-show_button="' . esc_attr($efpe_show_text) . '" data-hide_button="' . esc_attr($efpe_hide_text) . '">' . esc_html($efpe_show_text) . '</button>';
		}
		echo '</div>';
	}

	// Advanced filter bar.
	if (! empty($filter_bar)) {
		echo '<div class="efpe-filter-bar">';
		echo $filter_bar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filter markup, escaped where it is built.
		echo '</div>';
	}

	// Shared reset button — outside both filter bars so AJAX updates don't remove it.
	// JS shows/hides this based on whether any filter is active.
	if ('yes' === $show_reset) {
		echo '<div class="efpe-filter-reset-wrap">';
		echo '<button type="button" class="reset_search_filter" style="display:none;"><i class="elementor-icons-manager__tab__item__icon fas fa-undo"></i> ' . esc_html($reset_text) . '</button>';
		echo '</div>';
	}

	echo '</div>';
} ?>
