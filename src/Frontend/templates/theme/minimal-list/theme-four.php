<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

/**
 * Pre-made Template Four — Minimal List.
 *
 * Table-style rows joined in one bordered box: the event type (Virtual / In-Person), the title
 * with a one-line description, the date and time, and a Register link that reads "Event Ended"
 * once the event is over. No image.
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/theme/minimal-list/theme-four.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/Frontend/templates
 * @since      2.4.0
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

// Event type: virtual events (The Events Calendar: Virtual Events) or in person.
$efpe_is_virtual = EventSource::is_truthy(EventSource::meta($post->ID, 'META_IS_VIRTUAL'));
$efpe_type_label = $efpe_is_virtual ? esc_html__('Virtual Event', 'eventful-for-elementor') : esc_html__('In-Person Event', 'eventful-for-elementor');
$efpe_type_label = apply_filters('eventful_for_elementor_minimal_list_theme_four_type_label', $efpe_type_label, $post, $efpe_is_virtual);

// The date, plus the time range unless it is an all-day event.
if (EventSource::is_multiday($post->ID)) {
	$efpe_schedule = EventSource::start_date($post->ID, false, 'F j') . ' - ' . EventSource::end_date($post->ID, false, 'F j, Y');
} else {
	$efpe_schedule = EventSource::start_date($post->ID, false, 'F j, Y');
	if (!EventSource::is_all_day($post->ID)) {
		$efpe_schedule .= ', ' . EventSource::start_date($post->ID, false, 'g:i A') . ' - ' . EventSource::end_date($post->ID, false, 'g:i A');
	}
}

$efpe_is_past     = EventSource::is_ready() && EventSource::is_past($post);
$efpe_ended_label = apply_filters('eventful_for_elementor_minimal_list_theme_four_ended_label', esc_html__('Event Ended', 'eventful-for-elementor'), $post);

EventfulForElementorPremade::open_item($data, $post, $item_wrapper_class, $data['list_orientation']);

echo '<div class="event__type"><span class="event__type-icon"><i class="fas fa-calendar-alt" aria-hidden="true"></i></span><span class="event__type-label">' . esc_html($efpe_type_label) . '</span></div>';

echo '<div class="event__wrapper">';
EventfulForElementorPremade::title_html($data);
if ($data['show_content']) {
	$efpe_allowed_tags = apply_filters('ta_wp_eventful_for_elementor_allowed_tags', EventfulForElementorFunctions::allowed_tags()); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a public hook kept unchanged for backward compatibility.
	echo '<div class="event__content">' . wp_kses($data['content'], $efpe_allowed_tags) . '</div>';
}
echo '</div>';

echo '<div class="event__schedule">' . esc_html($efpe_schedule) . '</div>';

if ($data['show_read_more']) {
	echo '<div class="event__buttons">';
	if ($efpe_is_past) {
		echo '<span class="event__btn event__btn--ended">' . esc_html($efpe_ended_label) . '</span>';
	} else {
		$efpe_label = '' !== trim((string) $data['read_more_label']) ? $data['read_more_label'] : esc_html__('Register', 'eventful-for-elementor');
		echo '<a class="event__btn" ' . wp_kses_post($data['link_attr']) . '>' . wp_kses_post(EventfulForElementorFunctions::read_more_text($efpe_label, $post)) . '<i class="fas fa-arrow-right" aria-hidden="true"></i></a>';
	}
	echo '</div>';
}

echo '</div>';
