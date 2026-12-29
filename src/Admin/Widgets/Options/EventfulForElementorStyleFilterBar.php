<?php
namespace ThemeAtelier\EventfulForElementor\Admin\Widgets\Options;

use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

class EventfulForElementorStyleFilterBar
{
    public static function eventful_for_elementorstyle_filter_bar($widget)
    {
        $widget->start_controls_section(
            'filter_bar_tab',
            [
                'label' => esc_html__('Filter Bar', 'eventful-for-elementor'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $widget->start_controls_tabs('filter_bar_color_style');

        // Normal tab.
        $widget->start_controls_tab(
            'filter_bar_normal',
            array(
                'label' => esc_html__('Normal', 'eventful-for-elementor'),
            )
        );

        // Navigation color.
        $widget->add_control(
            'filter_bar_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Color', 'eventful-for-elementor'),
                'global' => [
                    'default' => Global_Colors::COLOR_TEXT,
                ],
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-bar .efpe-filter-by.efpe-bar.fl_button input ~ div' => 'color: {{VALUE}}',
                ],
                'default'   => '#5e5e5e',
            ]
        );

        // Navigation background.
        $widget->add_control(
            'filter_bar_background',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Background', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-bar .efpe-filter-by.efpe-bar.fl_button input ~ div' => 'background: {{VALUE}};',
                ],
                'default'   => 'transparent',
            ]
        );

        // Navigation border.
        $widget->add_control(
            'filter_bar_border',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Border Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-bar .efpe-filter-by.efpe-bar.fl_button input ~ div' => 'border-color: {{VALUE}};',
                ],
                'default'   => '#bbbbbb',
            ]
        );

        $widget->end_controls_tab();

        // Hover tab.
        $widget->start_controls_tab(
            'filter_bar_active_tab',
            array(
                'label' => esc_html__('Active', 'eventful-for-elementor'),
            )
        );

        // Navigation active color.
        $widget->add_control(
            'filter_bar_active_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-bar .efpe-filter-by.efpe-bar.fl_button input:checked ~ div' => 'color: {{VALUE}};',
                ],
                'default'   => '#ffffff',
            ]
        );

        // Navigation active background.
        $widget->add_control(
            'filter_bar_active_background',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Background', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-bar .efpe-filter-by.efpe-bar.fl_button input:checked ~ div' => 'background: {{VALUE}};',
                ],
                'default'   => '#000000',
            ]
        );

        // Navigation border.
        $widget->add_control(
            'filter_bar_active_border',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Border', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-bar .efpe-filter-by.efpe-bar.fl_button input:checked ~ div' => 'border-color: {{VALUE}};',
                ],
                'default'   => '#000000',
            ]
        );

        $widget->end_controls_tabs();

        // Space below the whole filter area — Eventful's "Filter Wrapper Margin Bottom".
        $widget->add_responsive_control(
            'filter_wrapper_margin_bottom',
            [
                'label'      => esc_html__('Filter Wrapper Margin Bottom', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 200],
                    'em' => ['min' => 0, 'max' => 10, 'step' => 0.1],
                ],
                'separator'  => 'before',
                'selectors'  => [
                    '{{WRAPPER}} .ta-efpe-section .efpe-filter-section' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Show / Hide Filter button.
        $widget->add_control(
            'show_hide_filter_button_heading',
            [
                'label'     => esc_html__('Show/Hide Filter Button', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'show_hide_filter_button' => 'yes',
                ],
            ]
        );

        $widget->start_controls_tabs(
            'show_hide_filter_button_style',
            [
                'condition' => [
                    'show_hide_filter_button' => 'yes',
                ],
            ]
        );

        $widget->start_controls_tab(
            'show_hide_filter_button_normal',
            array(
                'label' => esc_html__('Normal', 'eventful-for-elementor'),
            )
        );
        $widget->add_control(
            'show_hide_filter_button_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-section .efpe_show_hide_filter' => 'color: {{VALUE}};',
                ],
            ]
        );
        $widget->add_control(
            'show_hide_filter_button_background',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Background', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-section .efpe_show_hide_filter' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $widget->end_controls_tab();

        $widget->start_controls_tab(
            'show_hide_filter_button_hover',
            array(
                'label' => esc_html__('Hover', 'eventful-for-elementor'),
            )
        );
        $widget->add_control(
            'show_hide_filter_button_hover_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-section .efpe_show_hide_filter:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $widget->add_control(
            'show_hide_filter_button_hover_background',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Background', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-section .efpe_show_hide_filter:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $widget->end_controls_tab();

        $widget->end_controls_tabs();

        $widget->end_controls_section();
    }
}
