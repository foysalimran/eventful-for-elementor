<?php

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * Section title
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/section-title.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/public
 *
 * @var string $section_title_text Heading text.
 * @var string $section_title_tag  Whitelisted heading tag.
 */
?>
<<?php echo esc_attr($section_title_tag); ?> class="efpe-section-title"><?php echo wp_kses_post($section_title_text); ?></<?php echo esc_attr($section_title_tag); ?>>
