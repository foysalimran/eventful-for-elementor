<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

/**
 * Pre-made Template Three — Minimal List.
 *
 * Text only: the date range on the left, the title and venue on the right.
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/theme/minimal-list/theme-three.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/Frontend/templates
 *
 * @var array  $data               Prepared template data.
 * @var array  $options            Widget settings.
 * @var array  $efpe_settings      Serialized settings from the AJAX request.
 * @var object $post               The event post.
 * @var string $item_wrapper_class Shared item classes.
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorPremade;
use ThemeAtelier\EventfulForElementor\Includes\EventSource;

if (!defined('ABSPATH')) {
	exit;
}

EventfulForElementorPremade::open_item($data, $post, $item_wrapper_class, $data['list_orientation']);

$efpe_end_date = EventSource::end_date($post->ID, false, 'd') . ' ' . EventSource::end_date($post->ID, false, 'M') . ' ' . EventSource::end_date($post->ID, false, 'Y');

echo '<div class="theme_three_meta_wrapper"><span class="meta_wrapper">'
	. '<span class="day">' . esc_html($data['day']) . '</span>'
	. '<span class="weekday_wrap">'
	. '<span class="weekday">' . esc_html(EventSource::start_date($post->ID, false, 'l')) . '</span>'
	. '<span class="month">' . esc_html($data['month']) . ' - ' . esc_html($efpe_end_date) . '</span>'
	. '</span></span>';
ob_start();
EventfulForElementorPremade::date($post, $options, $efpe_settings);
echo wp_kses_post(apply_filters('eventful_for_elementor_premade_after_date', ob_get_clean()));
echo '</div>';

echo '<div class="event__wrapper">';
EventfulForElementorPremade::title_html($data);
EventfulForElementorPremade::venue_html($data);
echo '</div>';

echo '</div>';
