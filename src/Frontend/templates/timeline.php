<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.

/**
 *  Timeline view
 *
 * The vertical timeline: events alternate either side of a centre line, with an optional
 * month and year label between groups. Eventful reserves the horizontal timeline for Pro,
 * so this template only renders the vertical one.
 *
 * This template can be overridden by copying it to
 * yourtheme/eventful-for-elementor/timeline.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorFunctions;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorLoopHtml;

if (!defined('ABSPATH')) {
	exit;
}

$timeline_style          = EventfulForElementorLoopHtml::eventful_for_elementor_timeline_style($view_options, $efpe_settings);
$vertical_timeline_style = EventfulForElementorLoopHtml::eventful_for_elementor_vertical_timeline_style($view_options, $efpe_settings);
?>
<div id="eventful_for_elementor_wrapper-<?php echo esc_attr($efpe_gl_id); ?>" class="<?php self::eventful_for_elementor_wrapper_classes($layout_preset, $efpe_gl_id, $timeline_style, $item_same_height_class); ?>" <?php self::wrapper_data($pagination_type, $pagination_type_mobile, $efpe_gl_id, $options, $layout_preset); ?> data-lang="<?php echo esc_attr($efpe_lang); ?>">
	<?php
	EventfulForElementorLoopHtml::eventful_for_elementor_section_title($section_title_text, $show_section_title, $section_title_tag);
	EventfulForElementorLoopHtml::eventful_for_elementor_preloader($show_preloader);
	require EventfulForElementorFunctions::eventful_for_elementor_locate_template('filter-bar.php');
	?>
	<?php self::no_events_status($efpe_query); ?>
	<div class="efpe-events">
		<div class="efpe-timeline-grid layout_timeline <?php echo esc_attr($vertical_timeline_style); ?>">
			<?php self::eventful_for_elementor_get_posts($options, $layout_preset, $event_content_sorter, $efpe_query, $efpe_gl_id, $efpe_settings); ?>
		</div>
	</div>
	<?php
	require EventfulForElementorFunctions::eventful_for_elementor_locate_template('pagination.php');
	?>
</div>
