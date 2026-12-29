<?php

/**
 * Pre-made Template Three — Grid / Carousel.
 *
 * A tall date badge overlaps the bottom of the thumbnail, beside the event time and venue.
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/theme/grid/theme-three.php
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

EventfulForElementorPremade::open_item($data, $post, $item_wrapper_class);

echo '<div class="event__image">';
EventfulForElementorPremade::image_html($data, $post);
EventfulForElementorPremade::date_badge_html($data, $post, $options, $efpe_settings);
echo '</div>';

echo '<div class="event__wrapper">';
EventfulForElementorPremade::body_html($data, $post, $options, $efpe_settings);
echo '</div>';

echo '</div>';
