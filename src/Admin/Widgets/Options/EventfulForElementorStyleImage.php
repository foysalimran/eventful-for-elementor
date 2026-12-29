<?php
namespace ThemeAtelier\EventfulForElementor\Admin\Widgets\Options;

class EventfulForElementorStyleImage
{
    public static function eventful_for_elementorstyle_image_options($widget)
    {
        // Image.
        $widget->start_controls_section(
            'section_image',
            [
                'label' => esc_html__('Image', 'eventful-for-elementor'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_image' => 'yes',
                ],
            ]
        );

        // List and Minimal List: how the image beside the text is sized. Auto keeps each
        // layout's own sizing, as before; Fill card stretches it to the card's height. The
        // class comes from prefix_class, so the editor preview updates without a re-render.
        if (in_array($widget->get_name(), ['eventful-event-list-widget', 'eventful-event-minimal-list-widget'], true)) {
            $widget->add_control(
                'list_image_height',
                [
                    'label'        => esc_html__('Image Height', 'eventful-for-elementor'),
                    'description'  => esc_html__('Fill card stretches the image to the full height of the card, so no empty space is left under it.', 'eventful-for-elementor'),
                    'type'         => \Elementor\Controls_Manager::SELECT,
                    'options'      => [
                        'auto' => esc_html__('Auto', 'eventful-for-elementor'),
                        'fill' => esc_html__('Fill card', 'eventful-for-elementor'),
                    ],
                    'default'      => 'auto',
                    'prefix_class' => 'efpe-list-img-',
                    'render_type'  => 'ui',
                ]
            );

            $widget->add_control(
                'list_image_object_fit',
                [
                    'label'     => esc_html__('Object Fit', 'eventful-for-elementor'),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
                        'cover'   => esc_html__('Cover', 'eventful-for-elementor'),
                        'contain' => esc_html__('Contain', 'eventful-for-elementor'),
                    ],
                    'default'   => 'cover',
                    'selectors' => [
                        '{{WRAPPER}} .ta-efpe-section' => '--efpe-list-img-fit: {{VALUE}};',
                    ],
                    'condition' => [
                        'list_image_height' => 'fill',
                    ],
                ]
            );
        }

        // Image border radius.
        $widget->add_control(
            'grid_image_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .efpe-item .eventful__item--thumbnail img, {{WRAPPER}} .efpe-item .event__image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $widget->add_responsive_control(
            'grid_style_image_margin',
            [
                'label'      => esc_html__('Margin', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
					'top' => 0,
					'right' => 0,
					'bottom' => 15,
					'left' => 0,
					'unit' => 'px',
					'isLinked' => false,
				],
                'selectors'  => [
                    '{{WRAPPER}} .efpe-item .eventful__item--thumbnail, {{WRAPPER}} .efpe-item .event__image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $widget->end_controls_section();
    }
}
