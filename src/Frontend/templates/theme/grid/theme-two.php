<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

/**
 * Pre-made Template Two — Grid / Carousel.
 *
 * A full-width date strip sits at the bottom of the thumbnail; the content block below only
 * carries the category, so the date is never repeated.
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/theme/grid/theme-two.php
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

if (!defined('ABSPATH')) {
	exit;
}

$efpe_strip_start     = EventfulForElementorPremade::setting('event_thumb_meta_background', $options, $efpe_settings, 'rgba(0,0,0,0.8)');
$efpe_strip_end       = EventfulForElementorPremade::setting('event_thumb_meta_background_gradient', $options, $efpe_settings, 'rgba(0,0,0,0.8)');
$efpe_strip_direction = EventfulForElementorPremade::setting('event_thumb_meta_background_direction', $options, $efpe_settings, 'to right');
$efpe_strip_style     = '--gradient_bg_start:' . $efpe_strip_start . ';--gradient_bg_end:' . $efpe_strip_end . ';--gradient_direction:' . $efpe_strip_direction . ';';

EventfulForElementorPremade::open_item($data, $post, $item_wrapper_class);

echo '<div class="event__image">';
EventfulForElementorPremade::image_html($data, $post);
EventfulForElementorPremade::thumb_meta($post, 'thumb_bottom', $efpe_strip_style);
echo '</div>';

echo '<div class="event__wrapper">';
EventfulForElementorPremade::meta_html($data, $post, $options, $efpe_settings, false);
EventfulForElementorPremade::body_html($data, $post, $options, $efpe_settings);
echo '</div>';

echo '</div>';
