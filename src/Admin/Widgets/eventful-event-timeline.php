<?php

namespace Elementor;

use Elementor\Widget_Base;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorContents;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorDetailssettings;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorLayout;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorPagination;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorTemplateStyle;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorTimeline;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleBox;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleSectionTitle;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleCategory;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleContent;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleEventMeta;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleFilterBar;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleImage;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStylePagination;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleReadmore;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorStyleTitle;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorLoopHtml;

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Eventful Timeline: events alternating either side of a centre line.
 *
 * Timeline is a free layout in Eventful, alongside Carousel, Slider, Grid and Minimal
 * List. The free version ships the vertical timeline with Style 01; the horizontal
 * timeline and Styles 02-05 are Pro. The widget name matches the Pro plugin's, so a widget
 * saved here keeps working after an upgrade to Eventful Pro for Elementor.
 */
class Eventful_Event_Timeline_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'eventful-event-timeline-widget';
    }

    public function get_title()
    {
        return esc_html__('Eventful Timeline', 'eventful-for-elementor');
    }

    public function get_style_depends()
    {
        return \ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorAssets::styles($this, 'timeline');
    }

    public function get_script_depends()
    {
        return \ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorAssets::scripts($this, 'timeline');
    }

    public function get_icon()
    {
        return 'eicon-time-line';
    }

    public function get_categories()
    {
        return ['eventful-for-elementor'];
    }

    protected function register_controls()
    {
        EventfulForElementorLayout::eventful_for_elementorcontent_layout_options($this);
        EventfulForElementorContents::eventful_for_elementorcontent_contents_options($this);
        EventfulForElementorTemplateStyle::eventful_for_elementorcontent_template_style_options($this);
        EventfulForElementorTimeline::eventful_for_elementorcontent_timeline_options($this);
        EventfulForElementorPagination::eventful_for_elementorcontent_pagination_options($this);
        EventfulForElementorDetailssettings::eventful_for_elementorcontent_detailsettings_options($this);
        EventfulForElementorStyleSectionTitle::eventful_for_elementorstyle_section_title_options($this);
        EventfulForElementorStyleBox::eventful_for_elementorstyle_box_options($this);
        EventfulForElementorStyleCategory::eventful_for_elementorstyle_category_options($this);
        EventfulForElementorStyleImage::eventful_for_elementorstyle_image_options($this);
        EventfulForElementorStyleTitle::eventful_for_elementorstyle_title_options($this);
        EventfulForElementorStyleEventMeta::eventful_for_elementorstyle_event_meta_options($this);
        EventfulForElementorStyleContent::eventful_for_elementorstyle_content_options($this);
        EventfulForElementorStyleReadmore::eventful_for_elementorstyle_readmore_options($this);
        EventfulForElementorStylePagination::eventful_for_elementorstyle_pagination($this);
        EventfulForElementorStyleFilterBar::eventful_for_elementorstyle_filter_bar($this);
    }

    protected function render()
    {
        $view_options = $this->get_settings_for_display();
        $efpe_gl_id = $this->get_id();
        EventfulForElementorLoopHtml::eventful_for_elementor_html_show($view_options, $layout_preset = 'timeline', $efpe_gl_id);
    }
}

$efpe_widgets_manager = Plugin::instance()->widgets_manager; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- The file is required from Admin::init_widgets(), so this variable is local to that method.
if (method_exists($efpe_widgets_manager, "register")) {
    $efpe_widgets_manager->register(new Eventful_Event_Timeline_Widget());
} else {
    $efpe_widgets_manager->register_widget_type(new Eventful_Event_Timeline_Widget());
}
