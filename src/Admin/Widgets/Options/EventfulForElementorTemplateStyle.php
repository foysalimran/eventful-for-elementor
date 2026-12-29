<?php

namespace ThemeAtelier\EventfulForElementor\Admin\Widgets\Options;

/**
 * Template Styles (Pre-made Templates) controls.
 *
 * A widget either renders the built-in "Custom" markup driven by the Display Options /
 * Content Fields controls, or one of the ready-made designs (Template One / Two / Three),
 * which carry their own markup and their own show/hide + content controls registered here.
 *
 * The Grid and Carousel widgets share the same designs (templates/theme/grid/*).
 */
class EventfulForElementorTemplateStyle
{
    /**
     * Preview image URL for a design.
     *
     * @param string $theme Design id: theme-one|theme-two|theme-three|theme-four.
     * @param string $group Design group directory: grid|minimal-list.
     * @return string
     */
    public static function preview_url($theme, $group = 'grid')
    {
        return EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/Widgets/assets/theme/' . $group . '/' . $theme . '.webp';
    }

    /**
     * Whether a preview image ships for a design.
     *
     * @param string $theme Design id.
     * @param string $group Design group directory.
     * @return bool
     */
    protected static function has_preview($theme, $group = 'grid')
    {
        return file_exists(EVENTFUL_ELEMENTOR_PLUGIN_PATH . 'src/Admin/Widgets/assets/theme/' . $group . '/' . $theme . '.webp');
    }

    /**
     * Preview markup for a design (used by the RAW_HTML preview controls).
     *
     * @param string $theme Design id.
     * @param string $group Design group directory.
     * @return string
     */
    protected static function preview_markup($theme, $group = 'grid')
    {
        return '<img class="efpe-template-preview" style="width:100%;height:auto;display:block;border-radius:3px;" src="'
            . esc_url(self::preview_url($theme, $group)) . '" alt="' . esc_attr__('Template preview', 'eventful-for-elementor') . '" />';
    }

    /**
     * Template Styles section.
     *
     * @param \Elementor\Widget_Base $widget The widget instance.
     * @return void
     */
    /**
     * The event parts that can be reordered, keyed as Eventful keys them so a layout
     * arranged here means the same thing in the Eventful plugin.
     *
     * Custom Fields is listed by Eventful but renders nothing in either plugin, so it is
     * not offered here.
     *
     * @return array
     */
    public static function sorter_elements()
    {
        return [
            'eventful_event_thumb'        => esc_html__('Thumbnail', 'eventful-for-elementor'),
            'eventful_event_title'        => esc_html__('Title', 'eventful-for-elementor'),
            'eventful_event_meta'         => esc_html__('Event Meta', 'eventful-for-elementor'),
            'eventful_event_content'      => esc_html__('Content', 'eventful-for-elementor'),
            'eventful_event_social_share' => esc_html__('Social Share', 'eventful-for-elementor'),
        ];
    }

    /**
     * The default row set: the order every widget already renders in.
     *
     * @return array
     */
    public static function sorter_default_rows()
    {
        $rows = [];
        foreach (array_keys(self::sorter_elements()) as $element) {
            $rows[] = ['event_element' => $element];
        }
        return $rows;
    }

    public static function eventful_for_elementorcontent_template_style_options($widget)
    {
        // The control holding the chosen design. Each layout with a design set of its own
        // keeps its own control, so switching widget does not carry a design across — and
        // the key matches the Pro plugin's, so the choice survives an upgrade. Only the
        // Minimal List has one here; the List, Table and Accordion design sets are Pro.
        $theme_controls = [
            'eventful-event-minimal-list-widget' => 'theme_style_minimal_list',
        ];
        $theme_control  = isset($theme_controls[$widget->get_name()]) ? $theme_controls[$widget->get_name()] : 'theme_style';
        $is_minimal     = 'theme_style_minimal_list' === $theme_control;
        $design_group   = $is_minimal ? 'minimal-list' : 'grid';

        // The designs on offer. The Grid designs (shared by Grid, Carousel, Slider and
        // Timeline) add Template Four (Ticket); the Minimal List adds Template Four
        // (table-style rows) and Template Five (Launch Countdown).
        $designs = [
            'theme-one'   => esc_html__('Template One', 'eventful-for-elementor'),
            'theme-two'   => esc_html__('Template Two', 'eventful-for-elementor'),
            'theme-three' => esc_html__('Template Three', 'eventful-for-elementor'),
            'theme-four'  => esc_html__('Template Four', 'eventful-for-elementor'),
        ];
        if ($is_minimal) {
            $designs['theme-five'] = esc_html__('Template Five', 'eventful-for-elementor');
        }

        $widget->start_controls_section(
            'section_template_style',
            [
                'label' => esc_html__('Template Styles', 'eventful-for-elementor'),
            ]
        );

        $widget->add_control(
            'template_style',
            [
                'label'       => esc_html__('Template Type', 'eventful-for-elementor'),
                'description' => esc_html__('Custom lets you fully control the layout. Pre-made Templates provide ready-to-use designs you can customize.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'custom'   => esc_html__('Custom', 'eventful-for-elementor'),
                    'pre-made' => esc_html__('Pre-made Templates', 'eventful-for-elementor'),
                ],
                'default'     => 'custom',
            ]
        );

        // Event Content Position — Eventful's `content_template_style`.
        $widget->add_control(
            'content_orientation',
            [
                'label' => esc_html__('Event Content Position', 'eventful-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'default' => esc_html__('Default', 'eventful-for-elementor'),
                    'overlay' => esc_html__('Overlay (Pro)', 'eventful-for-elementor'),
                ],
                // Everything after the first option is Pro — greys them out on first paint.
                'classes' => 'some_option_pro_only',
                'default' => 'default',
                'condition' => [
                    'widget_name!' => ['eventful-event-list-widget', 'eventful-event-minimal-list-widget'],
                ]
            ]
        );

        // Content Position — Eventful's `list_template`, for the list-style layouts.
        $widget->add_control(
            'post_list_orientation',
            [
                'label' => esc_html__('Content Position', 'eventful-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'left-thumb' => esc_html__('Left Image', 'eventful-for-elementor'),
                    'right-thumb' => esc_html__('Right Image (Pro)', 'eventful-for-elementor'),
                ],
                // Right Image is Pro in Eventful; the stored value is also normalised on
                // render, so a Pro value can never take effect here.
                'classes' => 'some_option_pro_only',
                'default' => 'left-thumb',
                'condition' => [
                    'widget_name' => ['eventful-event-list-widget', 'eventful-event-minimal-list-widget']
                ]
            ]
        );

        // Stack on Mobile (List and Minimal List): the image goes above the text, full width,
        // when the list is no wider than the breakpoint, so it also applies in a narrow column on
        // a wide screen. efpe-common.js measures the list (no container queries: container-type
        // on the cards broke Elementor's flex sizing) and toggles efpe-list-stacked; the rules
        // are in the stylesheet. Off by default.
        if (in_array($widget->get_name(), ['eventful-event-list-widget', 'eventful-event-minimal-list-widget'], true)) {
            $widget->add_control(
                'list_stack_on_mobile',
                [
                    'label'              => esc_html__('Stack on Mobile', 'eventful-for-elementor'),
                    'description'        => esc_html__('Puts the image above the text, full width, when the list is no wider than the breakpoint: on phones, and in narrow columns on any screen.', 'eventful-for-elementor'),
                    'type'               => \Elementor\Controls_Manager::SWITCHER,
                    'return_value'       => 'yes',
                    'default'            => '',
                    'prefix_class'       => 'efpe-list-stack-',
                    'render_type'        => 'template',
                    'frontend_available' => true,
                ]
            );

            $widget->add_control(
                'list_stack_breakpoint',
                [
                    'label'              => esc_html__('Breakpoint (px)', 'eventful-for-elementor'),
                    'description'        => esc_html__('Width of the list at which it stacks. 767 matches phones for a full-width list.', 'eventful-for-elementor'),
                    'type'               => \Elementor\Controls_Manager::NUMBER,
                    'min'                => 200,
                    'max'                => 3000,
                    'step'               => 1,
                    'default'            => 767,
                    'render_type'        => 'ui',
                    'frontend_available' => true,
                    'condition'          => [
                        'list_stack_on_mobile' => 'yes',
                    ],
                ]
            );

            $widget->add_control(
                'list_stack_image_ratio',
                [
                    'label'        => esc_html__('Image Aspect Ratio', 'eventful-for-elementor'),
                    'description'  => esc_html__('Shape of the image when stacked.', 'eventful-for-elementor'),
                    'type'         => \Elementor\Controls_Manager::SELECT,
                    'options'      => [
                        ''     => esc_html__('Original', 'eventful-for-elementor'),
                        '16-9' => '16:9',
                        '3-2'  => '3:2',
                        '4-3'  => '4:3',
                        '1-1'  => '1:1',
                        '2-1'  => '2:1',
                    ],
                    'default'      => '',
                    'prefix_class' => 'efpe-list-stack-ratio-',
                    'render_type'  => 'ui',
                    'condition'    => [
                        'list_stack_on_mobile' => 'yes',
                    ],
                ]
            );
        }

        // Alignment of the event content. Eventful offers this for the Custom template
        // only, and not for the list-style layouts, which have their own orientation.
        $widget->add_control(
            'event_alignment',
            [
                'label'     => esc_html__('Alignment', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::CHOOSE,
                'options'   => [
                    'left'   => [
                        'title' => esc_html__('Left', 'eventful-for-elementor'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'eventful-for-elementor'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__('Right', 'eventful-for-elementor'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                // No default: Elementor emits a control's CSS as soon as it has one, and a
                // stored "left" would change how existing widgets look wherever the design
                // or theme centred the text. Eventful Pro for Elementor leaves it unset too.
                //
                // Each part of the event also has its own Alignment control, defaulting to
                // left and targeting that part directly, so aligning the box alone never
                // showed: the more specific rule won. These selectors match the same parts
                // one level deeper, so this control wins on specificity rather than on the
                // order the sections happen to be registered in. Eventful has no
                // per-element Alignment, so this is the behaviour it describes.
                'selectors' => [
                    '{{WRAPPER}} .efpe-events .efpe-item .ta-efpe-post' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .efpe-events .efpe-item .ta-efpe-post .eventful__item--title' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .efpe-events .efpe-item .ta-efpe-post .eventful__item__content' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .efpe-events .efpe-item .ta-efpe-post .eventful__item__socail-share' => 'text-align: {{VALUE}};',
                    // The meta row is a flex list, so it aligns with justify-content.
                    '{{WRAPPER}} .efpe-events .efpe-item .ta-efpe-post .eventful__item--meta.event_meta ul' => 'justify-content: {{VALUE}};',
                ],
                'condition' => [
                    'template_style' => 'custom',
                    'widget_name!'   => ['eventful-event-list-widget', 'eventful-event-minimal-list-widget'],
                ],
            ]
        );

        // Sortable Event Elements — Eventful's `event_content_sorter`. The rows carry the
        // order only: whether an element shows is still its own toggle in Display Options,
        // so there is a single source of truth for visibility. Removing a row leaves that
        // element out of the layout. Widgets saved before this control existed have no
        // value here, and fall back to the order they already rendered in.
        $efpe_sorter = new \Elementor\Repeater();

        $efpe_sorter->add_control(
            'event_element',
            [
                'label'   => esc_html__('Element', 'eventful-for-elementor'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => self::sorter_elements(),
                'default' => 'eventful_event_title',
            ]
        );

        $widget->add_control(
            'event_content_sorter',
            [
                'label'         => esc_html__('Sortable Event Elements', 'eventful-for-elementor'),
                'description'   => esc_html__('Drag to reorder the parts of each event. Remove a row to leave that element out.', 'eventful-for-elementor'),
                'type'          => \Elementor\Controls_Manager::REPEATER,
                'fields'        => $efpe_sorter->get_controls(),
                'title_field'   => '{{{ event_element.replace("eventful_event_", "").replace(/_/g, " ").replace(/\\b\\w/g, function (c) { return c.toUpperCase(); }) }}}',
                'prevent_empty' => false,
                'default'       => self::sorter_default_rows(),
                'condition'     => [
                    'template_style' => 'custom',
                ],
            ]
        );

        $widget->add_control(
            $theme_control,
            [
                'label'       => esc_html__('Template Style', 'eventful-for-elementor'),
                'description' => esc_html__('Select which template style you want to display.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => $designs,
                'default'     => 'theme-one',
                'condition'   => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        // Live preview of the selected design — one RAW_HTML control per design, only the
        // matching one is visible.
        foreach (array_keys($designs) as $theme) {
            if (!self::has_preview($theme, $design_group)) {
                continue;
            }
            $widget->add_control(
                'template_preview_' . str_replace('-', '_', $theme),
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => self::preview_markup($theme, $design_group),
                    'content_classes' => 'efpe-template-preview-wrap',
                    'condition'       => [
                        'template_style' => 'pre-made',
                        $theme_control   => $theme,
                    ],
                ]
            );
        }

        $widget->add_control(
            'premade_color_heading',
            [
                'label'     => esc_html__('Theme Color Scheme', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'event_thumb_meta_color_non_featured',
            [
                'label'     => esc_html__('Non Featured', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#222222',
                'condition' => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'event_thumb_meta_color_featured',
            [
                'label'       => esc_html__('Featured', 'eventful-for-elementor'),
                'description' => esc_html__('Used for events flagged as featured in The Events Calendar.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::COLOR,
                'default'     => '#222222',
                'condition'   => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'template_content_alignment',
            [
                'label'     => esc_html__('Alignment', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::CHOOSE,
                'options'   => [
                    'left'   => [
                        'title' => esc_html__('Left', 'eventful-for-elementor'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'eventful-for-elementor'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__('Right', 'eventful-for-elementor'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default'   => 'left',
                'condition' => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        // ── Date strip (Template Two) ─────────────────────────────────────────────────────
        $widget->add_control(
            'event_thumb_meta_background',
            [
                'label'     => esc_html__('Date Strip Background', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(0,0,0,0.8)',
                'separator' => 'before',
                'condition' => [
                    'template_style' => 'pre-made',
                    $theme_control   => 'theme-two',
                ],
            ]
        );

        $widget->add_control(
            'event_thumb_meta_background_gradient',
            [
                'label'     => esc_html__('Date Strip Gradient', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(0,0,0,0.8)',
                'condition' => [
                    'template_style' => 'pre-made',
                    $theme_control   => 'theme-two',
                ],
            ]
        );

        $widget->add_control(
            'event_thumb_meta_background_direction',
            [
                'label'     => esc_html__('Gradient Direction', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'to right'  => esc_html__('To Right', 'eventful-for-elementor'),
                    'to left'   => esc_html__('To Left', 'eventful-for-elementor'),
                    'to bottom' => esc_html__('To Bottom', 'eventful-for-elementor'),
                    'to top'    => esc_html__('To Top', 'eventful-for-elementor'),
                ],
                'default'   => 'to right',
                'condition' => [
                    'template_style' => 'pre-made',
                    $theme_control   => 'theme-two',
                ],
            ]
        );

        // ── Content fields ────────────────────────────────────────────────────────────────
        $widget->add_control(
            'premade_fields_heading',
            [
                'label'     => esc_html__('Content Fields', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'event_category_display',
            [
                'label'        => esc_html__('Event Category', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Hide', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                // Per-field show/hide on the pre-made designs is Pro in Eventful. Defaults
                // are unchanged, so every field still shows; only the switch is locked.
                'classes'      => 'switcher_pro_only',
                'condition'    => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'event_title_display',
            [
                'label'        => esc_html__('Event Title', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Hide', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'classes'      => 'switcher_pro_only',
                'condition'    => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'template_title_limit_unit',
            [
                'label'     => esc_html__('Title Length Unit', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'words'      => esc_html__('Words', 'eventful-for-elementor'),
                    'characters' => esc_html__('Characters', 'eventful-for-elementor'),
                ],
                'default'   => 'words',
                'condition' => [
                    'template_style'      => 'pre-made',
                    'event_title_display' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'template_title_limit',
            [
                'label'       => esc_html__('Title Length', 'eventful-for-elementor'),
                'description' => esc_html__('Leave it empty to show the full event title.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'min'         => 1,
                'default'     => '',
                'condition'   => [
                    'template_style'      => 'pre-made',
                    'event_title_display' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'event_content_display',
            [
                'label'        => esc_html__('Event Content', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Hide', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
                'classes'      => 'switcher_pro_only',
                'condition'    => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'template_content_type',
            [
                'label'     => esc_html__('Content Display Type', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'excerpt'       => esc_html__('Excerpt', 'eventful-for-elementor'),
                    'limit_content' => esc_html__('Content with Limit', 'eventful-for-elementor'),
                    'full_content'  => esc_html__('Full Content', 'eventful-for-elementor'),
                ],
                'default'   => 'limit_content',
                'condition' => [
                    'template_style'        => 'pre-made',
                    'event_content_display' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'template_content_length_unit',
            [
                'label'     => esc_html__('Content Length Unit', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'words'      => esc_html__('Words', 'eventful-for-elementor'),
                    'characters' => esc_html__('Characters', 'eventful-for-elementor'),
                ],
                'default'   => 'words',
                'condition' => [
                    'template_style'        => 'pre-made',
                    'event_content_display' => 'yes',
                    'template_content_type' => 'limit_content',
                ],
            ]
        );

        $widget->add_control(
            'template_content_length',
            [
                'label'       => esc_html__('Content Length', 'eventful-for-elementor'),
                'description' => esc_html__('Leave it empty to show the full event content.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'min'         => 1,
                'default'     => 20,
                'condition'   => [
                    'template_style'        => 'pre-made',
                    'event_content_display' => 'yes',
                    'template_content_type' => 'limit_content',
                ],
            ]
        );

        $widget->add_control(
            'event_venue_display',
            [
                'label'        => esc_html__('Event Venue', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Hide', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
                'classes'      => 'switcher_pro_only',
                'condition'    => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'event_price_display',
            [
                'label'        => esc_html__('Event Price', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Hide', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'condition'    => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'event_price_position',
            [
                'label'     => esc_html__('Price Position', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'left_side'        => esc_html__('Left Side', 'eventful-for-elementor'),
                    'right_side'       => esc_html__('Right Side', 'eventful-for-elementor'),
                    'before_read_more' => esc_html__('Before Read More', 'eventful-for-elementor'),
                    'after_read_more'  => esc_html__('After Read More', 'eventful-for-elementor'),
                ],
                'default'   => 'right_side',
                'condition' => [
                    'template_style'      => 'pre-made',
                    'event_price_display' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'event_read_more_button_display',
            [
                'label'        => esc_html__('Read More Button', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Hide', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
                'classes'      => 'switcher_pro_only',
                'condition'    => [
                    'template_style' => 'pre-made',
                ],
            ]
        );

        $widget->add_control(
            'event_read_more_button_label',
            [
                'label'     => esc_html__('Read More Button Label', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => esc_html__('Read More', 'eventful-for-elementor'),
                'condition' => [
                    'template_style'                 => 'pre-made',
                    'event_read_more_button_display' => 'yes',
                ],
            ]
        );

        $widget->end_controls_section();
    }
}
