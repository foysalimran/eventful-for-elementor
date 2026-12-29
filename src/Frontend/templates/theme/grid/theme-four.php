<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

/**
 * Pre-made Template Four — Grid / Carousel (Ticket).
 *
 * An admission-ticket card: the image carries a live status pill (Happening Now, Today,
 * Tomorrow, In 3 days, Ended) and the category; the body lists when and where; a perforated
 * tear-off stub holds the date, the price and the call to action, which reads "Event Ended"
 * once the event is over. As in Eventful 2.5.0.
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/theme/grid/theme-four.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/Frontend/templates
 * @since      2.5.0
 *
 * @var array  $data               Prepared template data.
 * @var array  $options            Widget settings.
 * @var array  $efpe_settings      Serialized settings from the AJAX request.
 * @var object $post               The event post.
 * @var string $item_wrapper_class Shared item classes.
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorFunctions;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorPremade;
use ThemeAtelier\EventfulForElementor\Includes\EventSource;

if (!defined('ABSPATH')) {
	exit;
}

// Where: "Online" for virtual events, otherwise the venue and its city.
$efpe_is_virtual = EventfulForElementorPremade::is_virtual($post);
$efpe_where      = '';
if ($efpe_is_virtual) {
	$efpe_where = esc_html__('Online', 'eventful-for-elementor');
} elseif (!empty($data['venue_name'])) {
	$efpe_where = $data['venue_name'];
	$efpe_city  = EventSource::city($post->ID);
	if (!empty($efpe_city)) {
		$efpe_where .= ', ' . $efpe_city;
	}
}

$efpe_status      = EventfulForElementorPremade::event_status($post);
$efpe_is_past     = ('ended' === $efpe_status['key']);
$efpe_ended_label = apply_filters('eventful_for_elementor_grid_theme_four_ended_label', esc_html__('Event Ended', 'eventful-for-elementor'), $post);

// The stock "Read More" label reads "Get Tickets" on a ticket; any other label is kept.
$efpe_label = trim((string) $data['read_more_label']);
if ('' === $efpe_label || esc_html__('Read More', 'eventful-for-elementor') === $efpe_label) {
	$efpe_label = esc_html__('Get Tickets', 'eventful-for-elementor');
}

EventfulForElementorPremade::open_item($data, $post, $item_wrapper_class, 'efpe-ticket' . ($efpe_is_past ? ' is-ended' : ''));

echo '<div class="event__image">';
EventfulForElementorPremade::image_html($data, $post);
echo '<span class="event__status event__status--' . esc_attr($efpe_status['key']) . '">' . esc_html($efpe_status['label']) . '</span>';
if ($data['show_category']) {
	ob_start();
	EventfulForElementorPremade::category($post);
	echo wp_kses_post(apply_filters('eventful_for_elementor_premade_after_taxonomy', ob_get_clean()));
}
echo '</div>';

echo '<div class="event__wrapper">';
EventfulForElementorPremade::title_html($data);
if ($data['show_content'] && '' !== trim(wp_strip_all_tags($data['content']))) {
	$efpe_allowed_tags = apply_filters('ta_wp_eventful_for_elementor_allowed_tags', EventfulForElementorFunctions::allowed_tags()); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a public hook kept unchanged for backward compatibility.
	echo '<div class="' . esc_attr(EventfulForElementorPremade::content_class($data)) . '">' . wp_kses($data['content'], $efpe_allowed_tags) . '</div>';
}
echo '<ul class="event__facts">';
echo '<li class="event__fact"><i class="far fa-clock" aria-hidden="true"></i><span>' . esc_html(EventfulForElementorPremade::when_line($post)) . '</span></li>';
if ($data['show_venue'] && '' !== $efpe_where) {
	echo '<li class="event__fact"><i class="' . ($efpe_is_virtual ? 'fas fa-laptop' : 'fas fa-map-marker-alt') . '" aria-hidden="true"></i><span>' . esc_html($efpe_where) . '</span></li>';
}
echo '</ul>';
echo '</div>';

echo '<div class="event__stub">';
echo '<div class="event__stub-date"><span class="day">' . esc_html($data['day']) . '</span><span class="month">' . esc_html($data['month']) . '</span></div>';
echo '<div class="event__stub-price">';
if ($data['show_price']) {
	echo wp_kses_post(EventfulForElementorPremade::price_content($data['price'], $post->ID));
}
echo '</div>';
if ($data['show_read_more']) {
	echo '<div class="event__buttons">';
	if ($efpe_is_past) {
		echo '<span class="event__btn event__btn--ended">' . esc_html($efpe_ended_label) . '</span>';
	} elseif ('none' !== $data['link_type']) {
		echo '<a class="event__btn" ' . wp_kses_post($data['link_attr']) . '>' . wp_kses_post(EventfulForElementorFunctions::read_more_text($efpe_label, $post)) . '</a>';
	} else {
		echo '<span class="event__btn">' . esc_html($efpe_label) . '</span>';
	}
	echo '</div>';
}
echo '</div>';

echo '</div>';
