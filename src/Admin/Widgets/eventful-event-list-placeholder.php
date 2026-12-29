<?php

/**
 * Placeholder for List widgets saved by Eventful for Elementor 1.0.0.
 *
 * The List widget moved to Eventful Pro in 1.1.0. Without Pro, a page that still
 * holds one shows an explanation in the Elementor editor and nothing on the site.
 * Hidden from the widget panel; the panel's padlocked "Eventful List" entry is
 * unchanged.
 *
 * @package Eventful_For_Elementor
 * @since   2.2.0
 */

namespace Elementor;

if (!defined('ABSPATH')) {
    exit;
}

class Eventful_Event_List_Placeholder_Widget extends Widget_Base
{
    public function get_name()
    {
        return 'eventful-event-list-widget';
    }

    public function get_title()
    {
        return esc_html__('Eventful List (Pro)', 'eventful-for-elementor');
    }

    public function get_icon()
    {
        return 'eicon-post-list';
    }

    public function get_categories()
    {
        return ['eventful-for-elementor'];
    }

    public function show_in_panel()
    {
        return false;
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'section_pro_notice',
            ['label' => esc_html__('Eventful List', 'eventful-for-elementor')]
        );
        $this->add_control(
            'pro_notice',
            [
                'type'            => Controls_Manager::RAW_HTML,
                'raw'             => esc_html(self::message()),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
            ]
        );
        $this->end_controls_section();
    }

    private static function message()
    {
        return __('The List widget is part of Eventful Pro; switch to Grid or upgrade.', 'eventful-for-elementor');
    }

    protected function render()
    {
        // Visitors see nothing; only the editor shows the notice.
        if (!Plugin::$instance->editor->is_edit_mode() && !Plugin::$instance->preview->is_preview_mode()) {
            return;
        }
        printf(
            '<div class="elementor-alert elementor-alert-info" role="note">%1$s <a href="%2$s" target="_blank" rel="noopener">%3$s</a></div>',
            esc_html(self::message()),
            esc_url('https://wpeventful.com/elementor/pricing/?utm_source=eventful_for_elementor_plugin&utm_medium=list_widget&utm_campaign=regular'),
            esc_html__('See Eventful Pro', 'eventful-for-elementor')
        );
    }
}

Plugin::instance()->widgets_manager->register(new Eventful_Event_List_Placeholder_Widget());
