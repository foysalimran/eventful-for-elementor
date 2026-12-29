<?php

/**
 * Pre-made Template Two — Minimal List.
 *
 * A bordered square thumbnail with the date badge on its corner, then the category /
 * time, the title and the venue.
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/theme/minimal-list/theme-two.php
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

EventfulForElementorPremade::open_item($data, $post, $item_wrapper_class, $data['list_orientation']);

ob_start();
EventfulForElementorPremade::thumb_meta($post, 'top_left');
echo wp_kses_post(apply_filters('eventful_for_elementor_premade_thumb_date', ob_get_clean()));

echo '<div class="event__image">';
EventfulForElementorPremade::image_html($data, $post);
echo '</div>';

echo '<div class="event__wrapper">';
EventfulForElementorPremade::meta_html($data, $post, $options, $efpe_settings);
EventfulForElementorPremade::title_html($data);
EventfulForElementorPremade::venue_html($data);
echo '</div>';

echo '</div>';
