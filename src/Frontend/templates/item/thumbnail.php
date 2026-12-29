<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorFunctions;

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * Item thumbnail
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/item/thumbnail.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/public
 */

$lazy_load = isset($_post_thumb_setting['eventful_for_elementor_img_lazy_load']) ? $_post_thumb_setting['eventful_for_elementor_img_lazy_load'] : true;
$lazy_load = apply_filters('eventful_for_elementor_img_lazy_load', $lazy_load);

// With no featured image (and no video/audio thumb) there is nothing to show, so the whole
// thumbnail wrapper is skipped rather than emitting an empty <img src="">. This lets
// image-less cards collapse to their natural height; in a carousel the .swiper-wrapper flex
// row is sized by its tallest slide, so a stray oversized placeholder used to inflate every
// slide and leave a large empty area under the normal cards.
if (empty($thumb_url) && empty($efpe_image_attr['video']) && empty($efpe_image_attr['audio'])) {
	return;
}

if ('carousel_layout' !== $layout && $lazy_load && !is_admin()) {

	wp_enqueue_script('efe-lazyload');
	// Reserve the image's shape while the placeholder is shown (it would render square).
	$efpe_lazy_ratio = ((int) $efpe_image_attr['width'] > 0 && (int) $efpe_image_attr['height'] > 0)
		? ' style="aspect-ratio:' . (int) $efpe_image_attr['width'] . ' / ' . (int) $efpe_image_attr['height'] . '"'
		: '';
	$image = sprintf('<img data-eventful_for_elementor_src="%1$s" %5$s class="efpe-lazyload" width="%2$s"  height="%3$s"%6$s alt="%4$s">', $thumb_url, $efpe_image_attr['width'], $efpe_image_attr['height'], $alter_text, $retina_img_attr, $efpe_lazy_ratio);
} else {
	$image = sprintf('<img %5$s src="%1$s" width="%2$s" height="%3$s" alt="%4$s">', $thumb_url, $efpe_image_attr['width'], $efpe_image_attr['height'], $alter_text, $retina_img_attr);
}

?>
<div class="eventful__item--thumbnail">
	<?php if ('none' === $efpe_page_link_type) { ?>
		<a class="ta-efpe-thumb" aria-label="<?php echo esc_attr($efpe_image_attr['aria_label']); ?>" <?php echo esc_attr($efpe_link_rel_text); ?>>
		<?php } else { ?>
			<a class="ta-efpe-thumb" aria-label="<?php echo esc_attr($efpe_image_attr['aria_label']); ?>" href="<?php the_permalink($post); ?>" target="<?php echo esc_attr($efpe_link_target); ?>" <?php echo esc_attr($efpe_link_rel_text); ?>>
			<?php
		}
		if (empty($efpe_image_attr['video']) && empty($efpe_image_attr['audio'])) {
			echo wp_kses_post($image);
		} elseif ($efpe_image_attr['video']) {
			?>
				<div class='ta-efpe-post-video-thumb-area'><?php echo wp_kses_post($efpe_image_attr['video']); ?></div>
			<?php
		} elseif ($efpe_image_attr['audio']) {
			?>
				<div class='ta-efpe-post-audio-thumb-area'><?php echo wp_kses_post($efpe_image_attr['audio']); ?></div>
			<?php } ?>
			</a>
</div>