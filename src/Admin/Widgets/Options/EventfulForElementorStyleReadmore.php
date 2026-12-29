<?php

namespace ThemeAtelier\EventfulForElementor\Admin\Widgets\Options;

use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

class EventfulForElementorStyleReadmore
{
    public static function eventful_for_elementorstyle_readmore_options($widget)
    {
        $widget->start_controls_section(
            'section_grid_readmore_style',
            [
                'label' => esc_html__('Read More', 'eventful-for-elementor'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        // Readmore typography.
        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'      => 'grid_readmore_style_typography',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_ACCENT,
                ],
                'selector'  => '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn',
                'fields_options' => [
                    'typography' => [
                        'default' => 'custom',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 16,
                        ],
                    ],
                ],
            ]
        );

        $widget->start_controls_tabs('grid_readmore_color_style');

        // Normal tab.
        $widget->start_controls_tab(
            'grid_readmore_style_normal',
            array(
                'label' => esc_html__('Normal', 'eventful-for-elementor'),
            )
        );

        // Readmore color.
        $widget->add_control(
            'grid_readmore_style_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn' => 'color: {{VALUE}};',
                ],
                'default'   => '#000000',
            ]
        );

        // Readmore background color.
        $widget->add_control(
            'grid_readmore_style_background_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Background Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn' => 'background-color: {{VALUE}};',
                ],
                'default'   => '#ffffff',
            ]
        );

        // Readmore border color.
        $widget->add_control(
            'grid_readmore_style_border_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Border Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn' => 'border-color: {{VALUE}};',
                ],
                'default'   => '#000000',
            ]
        );

        $widget->end_controls_tab();

        // Hover tab.
        $widget->start_controls_tab(
            'grid_readmore_style_color_hover_tab',
            array(
                'label' => esc_html__('Hover', 'eventful-for-elementor'),
            )
        );

        // Readmore hover color.
        $widget->add_control(
            'grid_readmore_style_hover_color',
            array(
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Color', 'eventful-for-elementor'),
                'selectors' => array(
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a:hover, {{WRAPPER}} .efpe-events .efpe-item .event__btn:hover' => 'color: {{VALUE}};',
                ),
                'default'   => '#ffffff',
            )
        );

        // Readmore hover background color.
        $widget->add_control(
            'grid_readmore_style_hover_background_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Background Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a:hover, {{WRAPPER}} .efpe-events .efpe-item .event__btn:hover' => 'background-color: {{VALUE}};',
                ],
                'default'   => '#000000',
            ]
        );

        // Readmore hover border color.
        $widget->add_control(
            'grid_readmore_style_hover_border_color',
            [
                'type'      => \Elementor\Controls_Manager::COLOR,
                'label'     => esc_html__('Border Color', 'eventful-for-elementor'),
                'selectors' => [
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a:hover, {{WRAPPER}} .efpe-events .efpe-item .event__btn:hover' => 'border-color: {{VALUE}};',
                ],
                'default'   => '#000000',
            ]
        );

        $widget->end_controls_tab();

        $widget->end_controls_tabs();

        // Readmore border width.
        $widget->add_control(
            'grid_readmore_style_border_width',
            [
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'label'      => esc_html__('Border Width', 'eventful-for-elementor'),
                'separator'  => 'before',
                'size_units' => array('px'),
                'selectors'  => [
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn' => 'border-style: solid; border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ],
            ]
        );

        // Readmore border radius.
        $widget->add_control(
            'grid_readmore_style_border_radius',
            array(
                'label'     => esc_html__('Border Radius', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => array(
                    'size' => 0,
                ),
                'range'     => array(
                    'px' => array(
                        'min' => 0,
                        'max' => 100,
                    ),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn' => 'border-radius: {{SIZE}}{{UNIT}}',
                ),
            )
        );

        // Readmore button padding.
        $widget->add_responsive_control(
            'grid_readmore_style_button_padding',
            array(
                'label'      => esc_html__('Padding', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array('px'),
                'selectors'  => array(
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ),
            )
        );

        // Readmore margin.
        $widget->add_responsive_control(
            'grid_readmore_style_margin',
            [
                'label'      => esc_html__('Margin', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 0,
                    'right' => 0,
                    'bottom' => 10,
                    'left' => 0,
                    'unit' => 'px',
                    'isLinked' => false,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .efpe-events .efpe-item .eventful__item__content__readmore a, {{WRAPPER}} .efpe-events .efpe-item .event__btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Text Link: the controls above style the button (and the pre-made templates'
        // buttons); a text link is styled here. No defaults, so a text link only
        // changes once one of these is set.
        $text_link = ['read_more_type' => 'text_link'];

        $widget->add_control(
            'grid_readmore_text_heading',
            [
                'label'     => esc_html__('Text Link', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => $text_link,
            ]
        );

        $widget->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'      => 'grid_readmore_text_typography',
                'selector'  => '{{WRAPPER}} .efpe-events .efpe-item a.eventful__item__btn',
                'condition' => $text_link,
            ]
        );

        $widget->add_control(
            'grid_readmore_text_color',
            [
                'label'     => esc_html__('Color', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .efpe-events .efpe-item a.eventful__item__btn' => 'color: {{VALUE}};'],
                'condition' => $text_link,
            ]
        );

        $widget->add_control(
            'grid_readmore_text_hover_color',
            [
                'label'     => esc_html__('Hover Color', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .efpe-events .efpe-item a.eventful__item__btn:hover, {{WRAPPER}} .efpe-events .efpe-item a.eventful__item__btn:focus' => 'color: {{VALUE}};'],
                'condition' => $text_link,
            ]
        );

        $widget->add_responsive_control(
            'grid_readmore_text_padding',
            [
                'label'      => esc_html__('Padding', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => ['{{WRAPPER}} .efpe-events .efpe-item a.eventful__item__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
                'condition'  => $text_link,
            ]
        );

        $widget->add_responsive_control(
            'grid_readmore_text_margin',
            [
                'label'      => esc_html__('Margin', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => ['{{WRAPPER}} .efpe-events .efpe-item a.eventful__item__btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
                'condition'  => $text_link,
            ]
        );

        // Keeps a multi-word label ("Event details") from breaking across two lines.
        $widget->add_control(
            'grid_readmore_text_nowrap',
            [
                'label'        => esc_html__('Keep on One Line', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'nowrap',
                'selectors'    => ['{{WRAPPER}} .efpe-events .efpe-item a.eventful__item__btn' => 'white-space: {{VALUE}};'],
                'condition'    => $text_link,
            ]
        );

        $widget->end_controls_section();
    }
}
