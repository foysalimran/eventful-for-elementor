<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

/**
 * Pre-made Template Five — Minimal List (Launch Countdown).
 *
 * Each row leads with a live flip-clock (days / hours / minutes / seconds) that ticks down to
 * the start in the browser, turns into a pulsing "Live now" while the event is on and an
 * "Ended" stamp afterwards. Beside it: the date and time, the title and the venue, a
 * "Remind me" link that adds the event to Google Calendar, and an arrow to the event. A fuse
 * along the bottom fills over the last 30 days before the start. As in Eventful 2.5.0.
 *
 * The values are rendered here, so the clock is right on load without JavaScript;
 * efpe-common.js only keeps it ticking (rows are found by `.efpe-countdown[data-start]`).
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/theme/minimal-list/theme-five.php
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

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorPremade;
use ThemeAtelier\EventfulForElementor\Includes\EventSource;

if (!defined('ABSPATH')) {
	exit;
}

$efpe_when       = EventfulForElementorPremade::when_line($post, false);
$efpe_is_virtual = EventfulForElementorPremade::is_virtual($post);
$efpe_where      = $efpe_is_virtual ? esc_html__('Online', 'eventful-for-elementor') : $data['venue_name'];

// The clock: counting down, live, or over — and its starting values.
$efpe_times = EventfulForElementorPremade::event_timestamps($post);
$efpe_now   = time();
if ($efpe_times['start'] && $efpe_now < $efpe_times['start']) {
	$efpe_state = 'counting';
} elseif ($efpe_times['start'] && $efpe_now <= $efpe_times['end']) {
	$efpe_state = 'live';
} else {
	$efpe_state = 'ended';
}
$efpe_left  = ('counting' === $efpe_state) ? $efpe_times['start'] - $efpe_now : 0;
$efpe_units = array(
	'd' => array((int) floor($efpe_left / DAY_IN_SECONDS), esc_html__('Days', 'eventful-for-elementor')),
	'h' => array((int) floor(($efpe_left % DAY_IN_SECONDS) / HOUR_IN_SECONDS), esc_html__('Hrs', 'eventful-for-elementor')),
	'm' => array((int) floor(($efpe_left % HOUR_IN_SECONDS) / MINUTE_IN_SECONDS), esc_html__('Min', 'eventful-for-elementor')),
	's' => array((int) ($efpe_left % MINUTE_IN_SECONDS), esc_html__('Sec', 'eventful-for-elementor')),
);
// The fuse: how much of the last 30 days before the start has gone by.
$efpe_window = 30 * DAY_IN_SECONDS;
$efpe_fuse   = ('counting' === $efpe_state) ? max(0.03, 1 - min($efpe_left, $efpe_window) / $efpe_window) : 1;

$efpe_remind = ('ended' !== $efpe_state && EventSource::supports('gcal_link')) ? EventSource::gcal_link($post->ID) : '';

// The countdown state rides on the item itself, beside the shared design styles.
$data['wrapper_style'] .= '--fuse:' . round($efpe_fuse, 4) . ';';
$efpe_classes = trim($item_wrapper_class . ' ta-efpe-post ' . $data['theme'] . ' efpe-countdown content_' . $data['alignment'] . ' ' . $data['list_orientation']);

echo '<div style="' . esc_attr($data['wrapper_style']) . '" class="' . esc_attr($efpe_classes) . '" data-id="' . esc_attr($post->ID) . '" data-state="' . esc_attr($efpe_state) . '" data-start="' . esc_attr($efpe_times['start']) . '" data-end="' . esc_attr($efpe_times['end']) . '">';

/* translators: %s: the event's date and time. */
echo '<div class="event__clock" role="timer" aria-label="' . esc_attr(sprintf(__('Starts %s', 'eventful-for-elementor'), wp_strip_all_tags($efpe_when))) . '">';
echo '<div class="event__clock-units" aria-hidden="true">';
foreach ($efpe_units as $efpe_unit_key => $efpe_unit) {
	$efpe_value = ('d' === $efpe_unit_key) ? (string) $efpe_unit[0] : str_pad((string) $efpe_unit[0], 2, '0', STR_PAD_LEFT);
	echo '<span class="event__clock-unit"><span class="event__clock-value" data-unit="' . esc_attr($efpe_unit_key) . '">' . esc_html($efpe_value) . '</span><span class="event__clock-label">' . esc_html($efpe_unit[1]) . '</span></span>';
}
echo '</div>';
echo '<span class="event__clock-live">' . esc_html__('Live now', 'eventful-for-elementor') . '</span>';
echo '<span class="event__clock-ended">' . esc_html__('Ended', 'eventful-for-elementor') . '</span>';
echo '</div>';

echo '<div class="event__wrapper">';
echo '<div class="event__kicker"><i class="far fa-calendar-alt" aria-hidden="true"></i>' . esc_html($efpe_when) . '</div>';
EventfulForElementorPremade::title_html($data);
if ($data['show_venue'] && '' !== (string) $efpe_where) {
	echo '<div class="event__facts"><span class="event__fact"><i class="' . ($efpe_is_virtual ? 'fas fa-laptop' : 'fas fa-map-marker-alt') . '" aria-hidden="true"></i>' . esc_html($efpe_where) . '</span></div>';
}
echo '</div>';

echo '<div class="event__actions">';
if ('' !== $efpe_remind) {
	echo '<a class="event__remind" href="' . esc_url($efpe_remind) . '" target="_blank" rel="noopener nofollow"><i class="far fa-bell" aria-hidden="true"></i><span>' . esc_html__('Remind me', 'eventful-for-elementor') . '</span></a>';
}
if ($data['show_read_more'] && 'none' !== $data['link_type']) {
	/* translators: %s: event title. */
	echo '<a class="event__go" ' . wp_kses_post($data['link_attr']) . ' aria-label="' . esc_attr(sprintf(__('View %s', 'eventful-for-elementor'), wp_strip_all_tags($data['title']))) . '"><i class="fas fa-arrow-right" aria-hidden="true"></i></a>';
}
echo '</div>';

echo '<div class="event__fuse" aria-hidden="true"><span class="event__fuse-bar"></span></div>';

echo '</div>';
