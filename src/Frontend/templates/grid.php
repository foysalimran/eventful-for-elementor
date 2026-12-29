<?php

/**
 *  Grid view
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/grid.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorFunctions;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorLoopHtml;

if (!defined('ABSPATH')) {
	exit;
}


?>
<div id="eventful_for_elementor_wrapper-<?php echo esc_attr($efpe_gl_id); ?>" class="<?php self::eventful_for_elementor_wrapper_classes($layout_preset, $efpe_gl_id, $grid_style, $item_same_height_class); ?>" <?php self::wrapper_data($pagination_type, $pagination_type_mobile, $efpe_gl_id, $options, $layout_preset); ?> data-lang="<?php echo esc_attr($efpe_lang); ?>">
	<?php
	EventfulForElementorLoopHtml::eventful_for_elementor_section_title($section_title_text, $show_section_title, $section_title_tag);
	EventfulForElementorLoopHtml::eventful_for_elementor_preloader($show_preloader);
	require EventfulForElementorFunctions::eventful_for_elementor_locate_template('filter-bar.php');
	?>
	<?php self::no_events_status($efpe_query); ?>
	<div class="efpe-events">
		<div class="ta_efpe ta-margin elementor-grid ppfe-grid-container">
			<?php self::eventful_for_elementor_get_posts($options, $layout_preset, $event_content_sorter, $efpe_query, $efpe_gl_id, $efpe_settings); ?>
		</div>
	</div>
	<?php
	require EventfulForElementorFunctions::eventful_for_elementor_locate_template('pagination.php');
	?>
</div>