<?php

namespace Elementor;

use Elementor\Widget_Base;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorContents;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorDetailssettings;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorLayout;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorPagination;
use ThemeAtelier\EventfulForElementor\Admin\Widgets\Options\EventfulForElementorTemplateStyle;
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
 * Eventful Minimal List: a compact row with the image beside the details.
 *
 * Minimal List is a free layout in Eventful, alongside Carousel, Slider, Grid and
 * Timeline. The widget name matches the Pro plugin's, so a widget saved here keeps working
 * after an upgrade to Eventful Pro for Elementor.
 */
class Eventful_Event_Minimal_List_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'eventful-event-minimal-list-widget';
    }

    public function get_title()
    {
        return esc_html__('Eventful Minimal List', 'eventful-for-elementor');
    }

    public function get_style_depends()
    {
        return \ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorAssets::styles($this, 'minimal_list');
    }

    public function get_script_depends()
    {
        return \ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorAssets::scripts($this, 'minimal_list');
    }

    public function get_icon()
    {
        return 'eicon-bullet-list';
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
        EventfulForElementorPagination::eventful_for_elementorcontent_pagination_options($this);
        EventfulForElementorDetailssettings::eventful_for_elementorcontent_detailsettings_options($this);
        EventfulForElementorStyleSectionTitle::eventful_for_elementorstyle_section_title_options($this);
        EventfulForElementorStyleBox::eventful_for_elementorstyle_box_options($this);
        // The thumbnail sits flush against the card edge and the details carry their own
        // padding, as in Eventful. Updated after the Box section has registered the control,
        // otherwise this would define a second one and the original default would still win.
        $this->update_control('grid_items_style_padding', [
            'default' => [
                'top'      => 0,
                'right'    => 0,
                'bottom'   => 0,
                'left'     => 0,
                'unit'     => 'px',
                'isLinked' => true,
            ],
        ]);
        // Space between the rows, which Eventful sets on the row itself (20px by default).
        $this->update_control('grid_items_style_margin', [
            'default' => [
                'top'      => 0,
                'right'    => 0,
                'bottom'   => 20,
                'left'     => 0,
                'unit'     => 'px',
                'isLinked' => false,
            ],
        ]);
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
        EventfulForElementorLoopHtml::eventful_for_elementor_html_show($view_options, $layout_preset = 'minimal_list', $efpe_gl_id);
    }
}

$efpe_widgets_manager = Plugin::instance()->widgets_manager; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- The file is required from Admin::init_widgets(), so this variable is local to that method.
if (method_exists($efpe_widgets_manager, "register")) {
    $efpe_widgets_manager->register(new Eventful_Event_Minimal_List_Widget());
} else {
    $efpe_widgets_manager->register_widget_type(new Eventful_Event_Minimal_List_Widget());
}
