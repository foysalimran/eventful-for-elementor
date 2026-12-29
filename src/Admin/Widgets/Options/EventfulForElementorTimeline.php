<?php

namespace ThemeAtelier\EventfulForElementor\Admin\Widgets\Options;

/**
 * Timeline controls.
 *
 * Eventful ships the vertical timeline in its free version, with Style 01 as the design.
 * The horizontal timeline and Styles 02–05 are Pro, so they are shown here greyed out and
 * the stored value is normalised on render (see `eventful_for_elementor_free_allowed_settings()`).
 */
class EventfulForElementorTimeline
{
    public static function eventful_for_elementorcontent_timeline_options($widget)
    {
        $widget->start_controls_section(
            'section_timeline',
            [
                'label' => esc_html__('Timeline', 'eventful-for-elementor'),
            ]
        );

        $widget->add_control(
            'timeline_style',
            [
                'label'   => esc_html__('Timeline Style', 'eventful-for-elementor'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'vertical'   => esc_html__('Vertical', 'eventful-for-elementor'),
                    'horizontal' => esc_html__('Horizontal (Pro)', 'eventful-for-elementor'),
                ],
                'classes' => 'some_option_pro_only',
                'default' => 'vertical',
            ]
        );

        $widget->add_control(
            'vertical_timeline_style',
            [
                'label'       => esc_html__('Vertical Timeline Style', 'eventful-for-elementor'),
                'description' => esc_html__('Choose a design style for the vertical timeline layout.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'style_01' => esc_html__('Style 01 — Alternating', 'eventful-for-elementor'),
                    'style_02' => esc_html__('Style 02 — Staggered Columns (Pro)', 'eventful-for-elementor'),
                    'style_03' => esc_html__('Style 03 — Two Columns (Pro)', 'eventful-for-elementor'),
                    'style_04' => esc_html__('Style 04 — Line on Left (Pro)', 'eventful-for-elementor'),
                    'style_05' => esc_html__('Style 05 — Line on Right (Pro)', 'eventful-for-elementor'),
                ],
                'classes'     => 'some_option_pro_only',
                'default'     => 'style_01',
                'condition'   => [
                    'timeline_style' => 'vertical',
                ],
            ]
        );

        $widget->add_control(
            'timeline_show_month_separator',
            [
                'label'        => esc_html__('Month/Year Separator', 'eventful-for-elementor'),
                'description'  => esc_html__('Show a month and year label on the timeline line between event groups.', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'condition'    => [
                    'timeline_style' => 'vertical',
                ],
            ]
        );

        $widget->add_control(
            'timeline_items_gap',
            [
                'label'      => esc_html__('Space Between Events', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 150],
                ],
                'default'    => ['unit' => 'px', 'size' => 20],
                'selectors'  => [
                    '{{WRAPPER}} .ta-efpe-section' => '--margin_between_event: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'timeline_style' => 'vertical',
                ],
            ]
        );

        $widget->add_control(
            'timeline_colors_heading',
            [
                'label'     => esc_html__('Timeline Colors', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $widget->add_control(
            'date_badge_color',
            [
                'label'       => esc_html__('Date Badge Color', 'eventful-for-elementor'),
                'description' => esc_html__('Background of the month and year badge shown above each event group.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::COLOR,
                'default'     => '#1e1e2f',
                'selectors'   => [
                    '{{WRAPPER}} .ta-efpe-section' => '--date_badge_color: {{VALUE}};',
                ],
                'condition'   => [
                    'timeline_style'                => 'vertical',
                    'timeline_show_month_separator' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'timeline_line_thickness',
            [
                'label'       => esc_html__('Timeline Line Thickness', 'eventful-for-elementor'),
                'description' => esc_html__('Width of the line that runs through the timeline.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => ['px'],
                'range'       => [
                    'px' => ['min' => 1, 'max' => 20],
                ],
                'default'     => ['unit' => 'px', 'size' => 5],
                'selectors'   => [
                    '{{WRAPPER}} .ta-efpe-section' => '--timeline_line_thickness: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // On: the line fills as the page scrolls, as before this switch existed. Off: no fill,
        // only the track. The wrapper class is set by prefix_class, so the editor preview
        // updates without re-rendering the events.
        $widget->add_control(
            'timeline_fill_on_scroll',
            [
                'label'        => esc_html__('Fill on Scroll', 'eventful-for-elementor'),
                'description'  => esc_html__('The line fills as the visitor scrolls past the events. Off: a solid line in Track Color.', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('On', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Off', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'prefix_class' => 'efpe-timeline-fill-',
                'render_type'  => 'ui',
            ]
        );

        // No stored default: an empty value keeps today's grey (#e0e0e0), so existing timelines
        // look the same.
        $widget->add_control(
            'timeline_track_color',
            [
                'label'       => esc_html__('Track Color', 'eventful-for-elementor'),
                'description' => esc_html__('The unfilled part of the line. Leave empty for the default light grey.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::COLOR,
                'selectors'   => [
                    '{{WRAPPER}} .ta-efpe-section' => '--timeline_track_color: {{VALUE}};',
                ],
            ]
        );

        // Control ID kept from 2.2.0 ("Timeline Line Color"); it has only ever coloured the fill.
        $widget->add_control(
            'timeline_line_color',
            [
                'label'       => esc_html__('Fill Color', 'eventful-for-elementor'),
                'description' => esc_html__('Color of the line as it fills.', 'eventful-for-elementor'),
                'condition'   => [
                    'timeline_fill_on_scroll' => 'yes',
                ],
                'type'        => \Elementor\Controls_Manager::COLOR,
                'default'     => '#1e1e2f',
                'selectors'   => [
                    '{{WRAPPER}} .ta-efpe-section' => '--timeline_line_color: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'event_dot_color',
            [
                'label'       => esc_html__('Event Dot Color', 'eventful-for-elementor'),
                'description' => esc_html__('Color of the dot marker shown next to each event on the timeline line.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::COLOR,
                'default'     => '#1e1e2f',
                'selectors'   => [
                    '{{WRAPPER}} .ta-efpe-section' => '--event_dot_color: {{VALUE}};',
                ],
            ]
        );

        $widget->end_controls_section();
    }
}
