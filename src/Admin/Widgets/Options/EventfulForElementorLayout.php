<?php

namespace ThemeAtelier\EventfulForElementor\Admin\Widgets\Options;

class EventfulForElementorLayout
{
    /**
     * Content Layout Options.
     */
    public static function eventful_for_elementorcontent_layout_options($widget)
    {
        $widget->start_controls_section(
            'section_layout',
            [
                'label' => esc_html__('Filter Events', 'eventful-for-elementor'),
            ]
        );

        $widget->add_control(
            'widget_name',
            [
                'label' => esc_html__('Widget Name', 'eventful-for-elementor'),
                'type' => \Elementor\Controls_Manager::HIDDEN,
                'default' => $widget->get_name(),
            ]
        );

        $widget->add_control(
            'event_filter',
            [
                'label'       => esc_html__('Filter Events', 'eventful-for-elementor'),
                'description' => esc_html__('Show the latest events, or only events marked as featured in The Events Calendar.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'latest'  => esc_html__('Latest', 'eventful-for-elementor'),
                    'feature' => esc_html__('Featured', 'eventful-for-elementor'),
                ],
                'default'     => 'latest',
            ]
        );

        $widget->add_control(
            'include_or_exclude',
            [
                'label' => esc_html__('Include Or Exclude', 'eventful-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'label_block'   => true,
                'options'    => array(
                    'include' => esc_html__('Include Only', 'eventful-for-elementor'),
                    'exclude'        => esc_html__('Exclude', 'eventful-for-elementor'), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Excludes only a small, user-chosen set of events.
                ),
                'default' => 'include',
            ]
        );

        $widget->add_control(
            'eventful_for_elementor_include_only_posts',
            [
                'label'         => esc_html__('Include Only', 'eventful-for-elementor'),
                'type'          => \Elementor\Controls_Manager::SELECT2,
                'label_block'   => true,
                'multiple'      => true,
                'options'       => EventfulForElementorUtlitiesFunctions::include_only_post(),
                'condition' => [
                    'include_or_exclude' => ['include'],
                ],
            ]
        );

        $widget->add_control(
            'eventful_for_elementor_exclude_post_set',
            [
                'label'         => esc_html__('Exclude', 'eventful-for-elementor'),
                'type'          => \Elementor\Controls_Manager::SELECT2,
                'label_block'   => true,
                'multiple'      => true,
                'options'       => EventfulForElementorUtlitiesFunctions::include_only_post(),
                'condition' => [
                    'include_or_exclude' => ['exclude'],
                ],
            ]
        );

        $widget->add_control(
            'eventful_for_elementor_exclude_too',
            [
                'label'         => esc_html__('Exclude by event type', 'eventful-for-elementor'),
                'type'          => \Elementor\Controls_Manager::SELECT2,
                'label_block'   => true,
                'separator' => 'after',
                'multiple'      => true,
                'options'       => array(
                    'current'               => esc_html__('Current Event', 'eventful-for-elementor'),
                    'password_protected'    => esc_html__('Password Protected Events', 'eventful-for-elementor'),
                ),
            ]
        );

        $widget->add_control(
            'eventful_for_elementor_event_type',
            [
                'label'         => esc_html__('Type of Event', 'eventful-for-elementor'),
                'type'          => \Elementor\Controls_Manager::SELECT,
                'options'       => array(
                    'future'    => esc_html__('Upcoming Events', 'eventful-for-elementor'),
                    'past'      => esc_html__('Past Events (Pro)', 'eventful-for-elementor'),
                    'all'       => esc_html__('All (Upcoming + Past) (Pro)', 'eventful-for-elementor'),
                ),
                // Everything after the first option is Pro — greys them out on first paint.
                'classes'       => 'some_option_pro_only',
                'default' => 'future',
            ]
        );

        $widget->add_control(
            'upcoming_by_start_date',
            [
                'label'        => esc_html__('Determine Status by Start Date', 'eventful-for-elementor'),
                'description'  => esc_html__('Events are upcoming until they begin, and past once they start. When off, an event stays upcoming until it ends.', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'condition'    => [
                    'eventful_for_elementor_event_type!' => 'all',
                ],
            ]
        );
        $widget->add_control(
            'hide_free_events',
            [
                'label' => esc_html__('Hide Free Events', 'eventful-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'eventful-for-elementor'),
                'label_off' => esc_html__('Hide', 'eventful-for-elementor'),
                'separator' => 'before',
            ]
        );
        $widget->add_control(
            'hide_event_without_thumbnail',
            [
                'label' => esc_html__('Hide Events Without Featured Images', 'eventful-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'eventful-for-elementor'),
                'label_off' => esc_html__('Hide', 'eventful-for-elementor'),
                'separator' => 'before',
            ]
        );

        $widget->add_control(
            'filter_order_by',
            [
                'label'   => esc_html__('Order By', 'eventful-for-elementor'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'id'              => esc_html__('ID', 'eventful-for-elementor'),
                    'title'           => esc_html__('Title', 'eventful-for-elementor'),
                    '_EventStartDate' => esc_html__('Event Start Date', 'eventful-for-elementor'),
                    'post_slug'       => esc_html__('Event Slug', 'eventful-for-elementor'),
                    'rand'            => esc_html__('Random', 'eventful-for-elementor'),
                ],
                'default' => '_EventStartDate',
            ]
        );

        $widget->add_control(
            'filter_order',
            [
                'label'   => esc_html__('Order', 'eventful-for-elementor'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'ASC'  => esc_html__('Ascending', 'eventful-for-elementor'),
                    'DESC' => esc_html__('Descending', 'eventful-for-elementor'),
                ],
                'default' => 'ASC',
            ]
        );

        $widget->add_control(
            'eventful_for_elementor_post_limit',
            [
                'label'         => esc_html__('Limit', 'eventful-for-elementor'),
                'description'   => esc_html__('Number of total items to display.', 'eventful-for-elementor'),
                'type'          => \Elementor\Controls_Manager::NUMBER,
                'default'       => 20,
            ]
        );

        // Keyword Search (separate block, mirrors eventful keyword search).
        $widget->add_control(
            'eventful_for_elementor_filter_by_keyword',
            [
                'label'        => esc_html__('Keyword Search', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'separator'    => 'before',
            ]
        );

        $widget->add_control(
            'eventful_for_elementor_set_post_keyword',
            [
                'label'       => esc_html__('Type Keyword', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => esc_html__('Enter keyword(s).', 'eventful-for-elementor'),
                'condition'   => [
                    'eventful_for_elementor_filter_by_keyword' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'add_search_filter_post',
            [
                'label'        => esc_html__('Show Search in Live Filters', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'condition'    => [
                    'eventful_for_elementor_filter_by_keyword' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'keyword_filter_label',
            [
                'label'       => esc_html__('Label', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => esc_html__('Type live filter label.', 'eventful-for-elementor'),
                'condition'   => [
                    'add_search_filter_post' => 'yes',
                    'eventful_for_elementor_filter_by_keyword' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'keyword_filter_placeholder',
            [
                'label'       => esc_html__('Placeholder', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Search...', 'eventful-for-elementor'),
                'condition'   => [
                    'add_search_filter_post' => 'yes',
                    'eventful_for_elementor_filter_by_keyword' => 'yes',
                ],
            ]
        );

        $widget->add_responsive_control(
            'keyword_filter_max_width',
            [
                'label'      => esc_html__('Max Width', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => ['min' => 100, 'max' => 1200, 'step' => 1],
                    '%'  => ['min' => 10,  'max' => 100,  'step' => 1],
                ],
                'default'    => ['unit' => 'px', 'size' => 600],
                'selectors'  => [
                    '{{WRAPPER}} .efpe_filter_wrapper' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'add_search_filter_post' => 'yes',
                    'eventful_for_elementor_filter_by_keyword' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'keyword_live_filter_align',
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
                'default'   => 'center',
                'condition' => [
                    'add_search_filter_post' => 'yes',
                    'eventful_for_elementor_filter_by_keyword' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eventful_for_elementor_ex_filter_bar' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $widget->add_control(
            'advanced_filtering',
            [
                'label'     => esc_html__('Advanced Filtering', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        // Enable / disable the advanced filtering block.
        $widget->add_control(
            'eventful_for_elementor_advanced_filter_enable',
            [
                'label'        => esc_html__('Enable Advanced Filtering', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
            ]
        );

        // Single repeater that mirrors the eventful `filter_options_group` shape.
        $repeater = new \Elementor\Repeater();

        // Also used for the repeater row titles.
        $filter_options = [
            'category'        => esc_html__('Categories', 'eventful-for-elementor'),
            'event_tag'       => esc_html__('Tags', 'eventful-for-elementor'),
        ];

        $repeater->add_control(
            'filter_option',
            [
                'label'       => esc_html__('Select Option', 'eventful-for-elementor'),
                'description' => esc_html__('Select which event data you want to filter by.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'label_block' => true,
                'options'     => $filter_options,
                'default'     => 'category',
            ]
        );

        // Categories.
        $repeater->add_control(
            'eventful_select_categories',
            [
                'label'       => esc_html__('Choose Category(s)', 'eventful-for-elementor'),
                'description' => esc_html__('Leave empty to display events from all available categories.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'label_block' => true,
                'options'     => EventfulForElementorUtlitiesFunctions::get_eventful_categories(),
                'condition'   => [
                    'filter_option' => 'category',
                ],
                'default'     => array(),
            ]
        );

        // Tags.
        $repeater->add_control(
            'eventful_select_tags',
            [
                'label'       => esc_html__('Choose Tag(s)', 'eventful-for-elementor'),
                'description' => esc_html__('Leave empty to include events from all tags.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'label_block' => true,
                'options'     => EventfulForElementorUtlitiesFunctions::get_eventful_tags(),
                'condition'   => [
                    'filter_option' => 'event_tag',
                ],
                'default'     => array(),
            ]
        );

        // Venue, Organizer, Event Type (Time-Based), Timeframe and Month filters are
        // Pro-only. They are not offered in `filter_option` above, so no controls for
        // them are registered here and the query layer ignores any legacy saved rows.

        // Operator (only for taxonomy-style options: category & event_tag).
        $repeater->add_control(
            'filter_option_operator',
            [
                'label'       => esc_html__('Operator', 'eventful-for-elementor'),
                'description' => esc_html__('IN: associated with one or more terms. AND: matches all terms. NOT IN: excludes the terms.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'IN'     => esc_html__('IN', 'eventful-for-elementor'),
                    'AND'    => esc_html__('AND', 'eventful-for-elementor'),
                    'NOT IN' => esc_html__('NOT IN', 'eventful-for-elementor'),
                ],
                'default'     => 'IN',
                'conditions'  => [
                    'relation' => 'or',
                    'terms'    => [
                        ['name' => 'filter_option', 'operator' => '==', 'value' => 'category'],
                        ['name' => 'filter_option', 'operator' => '==', 'value' => 'event_tag'],
                    ],
                ],
            ]
        );

        // Ajax Live Filter toggle.
        $repeater->add_control(
            'add_filter_option_event',
            [
                'label'        => esc_html__('Show Ajax Live Filter', 'eventful-for-elementor'),
                'description'  => esc_html__('Enable to show this filter in the Ajax Live Filter bar.', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
            ]
        );

        // Ajax filter style.
        $repeater->add_control(
            'ajax_filter_style',
            [
                'label'     => esc_html__('Filter Type', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'fl_btn'      => esc_html__('Button', 'eventful-for-elementor'),
                    'fl_dropdown' => esc_html__('Dropdown (Pro)', 'eventful-for-elementor'),
                    'fl_radio'    => esc_html__('Radio (Pro)', 'eventful-for-elementor'),
                    'fl_checkbox' => esc_html__('Checkbox (Pro)', 'eventful-for-elementor'),
                ],
                // Only the Button filter is free in Eventful; the rest are Pro.
                'classes'   => 'some_option_pro_only',
                'default'   => 'fl_btn',
                'condition' => [
                    'add_filter_option_event' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'ajax_filter_icon',
            [
                'label'       => esc_html__('Filter Icon', 'eventful-for-elementor'),
                'description' => esc_html__('Shown in the "All" button, or beside the dropdown.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::ICONS,
                'skin'        => 'inline',
                'label_block' => false,
                'condition'   => [
                    'add_filter_option_event' => 'yes',
                    'ajax_filter_style'       => ['fl_btn', 'fl_dropdown'],
                ],
            ]
        );

        $repeater->add_control(
            'ajax_filter_label',
            [
                'label'     => esc_html__('Label', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'add_filter_option_event' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'ajax_rename_all_text',
            [
                'label'     => esc_html__('Rename "All" Text', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => esc_html__('All', 'eventful-for-elementor'),
                'condition' => [
                    'add_filter_option_event' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'ajax_hide_empty',
            [
                'label'        => esc_html__('Hide Empty Option(s)', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'condition'    => [
                    'add_filter_option_event' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'ajax_show_count',
            [
                'label'        => esc_html__('Show Event Count', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'condition'    => [
                    'add_filter_option_event' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'eventful_live_filter_align',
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
                'default'   => 'center',
                'condition' => [
                    'add_filter_option_event' => 'yes',
                ],
            ]
        );

        // The repeater itself.
        $widget->add_control(
            'filter_options_group',
            [
                'label'         => esc_html__('Filter Options', 'eventful-for-elementor'),
                'type'          => \Elementor\Controls_Manager::REPEATER,
                'fields'        => $repeater->get_controls(),
                // Row title: the option's label, not its key ("Categories", not "category").
                'title_field'   => '{{{ (' . wp_json_encode($filter_options) . ')[ filter_option ] || _.escape( filter_option ) }}}',
                'prevent_empty' => false,
                'default'       => [
                    [
                        'filter_option'           => 'category',
                        'filter_option_operator'  => 'IN',
                        'add_filter_option_event' => 'yes',
                        'ajax_filter_style'       => 'fl_btn',
                        'ajax_rename_all_text'    => esc_html__('All Category', 'eventful-for-elementor'),
                        'ajax_show_count'         => 'yes',
                    ],
                    [
                        'filter_option'           => 'event_tag',
                        'filter_option_operator'  => 'IN',
                        'add_filter_option_event' => 'yes',
                        'ajax_filter_style'       => 'fl_btn',
                        'ajax_rename_all_text'    => esc_html__('All Tags', 'eventful-for-elementor'),
                        'ajax_show_count'         => 'yes',
                    ],
                ],
                'condition'     => [
                    'eventful_for_elementor_advanced_filter_enable' => 'yes',
                ],
            ]
        );

        // Cross-filter relation (used when more than one taxonomy is in play).
        $widget->add_control(
            'taxonomy_relation',
            [
                'label'     => esc_html__('Filter Relation', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'AND' => esc_html__('AND', 'eventful-for-elementor'),
                    'OR'  => esc_html__('OR', 'eventful-for-elementor'),
                ],
                'default'   => 'AND',
                'condition' => [
                    'eventful_for_elementor_advanced_filter_enable' => 'yes',
                ],
            ]
        );

        // Filter layout: columns and margin between columns.
        $widget->add_responsive_control(
            'filter_option_columns',
            [
                'label'     => esc_html__('Filter Option Column(s)', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'default'      => '1',
                'tablet_default' => '1',
                'mobile_default' => '1',
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .efpe-filter-bar > .efpe-bar' => 'flex: 0 0 calc(100% / {{VALUE}}); max-width: calc(100% / {{VALUE}}); box-sizing: border-box;',
                ],
                'condition' => [
                    'eventful_for_elementor_advanced_filter_enable' => 'yes',
                ],
            ]
        );

        $widget->add_responsive_control(
            'margin_between_filter',
            [
                'label'      => esc_html__('Margin Between Columns', 'eventful-for-elementor'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 100, 'step' => 1],
                ],
                'default'    => ['unit' => 'px', 'size' => 10],
                'selectors'  => [
                    '{{WRAPPER}} .efpe-filter-bar'             => 'margin-left: calc(-1 * {{SIZE}}{{UNIT}} / 2); margin-right: calc(-1 * {{SIZE}}{{UNIT}} / 2);',
                    '{{WRAPPER}} .efpe-filter-bar > .efpe-bar' => 'padding-left: calc({{SIZE}}{{UNIT}} / 2); padding-right: calc({{SIZE}}{{UNIT}} / 2);',
                ],
                'condition' => [
                    'eventful_for_elementor_advanced_filter_enable' => 'yes',
                ],
            ]
        );

        // Filter by URL Parameter: one widget serves many pages, e.g. ?state=hawaii narrows the
        // listing to the "hawaii" tag on top of every other filter set here.
        $widget->add_control(
            'efpe_url_filter_enable',
            [
                'label'        => esc_html__('Filter by URL Parameter', 'eventful-for-elementor'),
                'description'  => esc_html__('Narrow the events by a term taken from the page URL, e.g. ?state=hawaii shows only events tagged "hawaii". It is combined (AND) with the other filters of this widget.', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => '',
                'separator'    => 'before',
            ]
        );

        $widget->add_control(
            'efpe_url_filter_param',
            [
                'label'       => esc_html__('Parameter Name', 'eventful-for-elementor'),
                'description' => esc_html__('Letters, numbers, - and _ only. Avoid names WordPress uses itself, such as tag, cat, category, s, p or page.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'state',
                'placeholder' => 'state',
                'condition'   => [
                    'efpe_url_filter_enable' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'efpe_url_filter_taxonomy',
            [
                'label'       => esc_html__('Filter By', 'eventful-for-elementor'),
                'description' => esc_html__('Any taxonomy registered on events, including custom ones.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => EventfulForElementorUtlitiesFunctions::get_eventful_taxonomies(),
                'default'     => 'post_tag',
                'condition' => [
                    'efpe_url_filter_enable' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'efpe_url_filter_field',
            [
                'label'       => esc_html__('Match Value By', 'eventful-for-elementor'),
                'description' => esc_html__('Separate several values with commas to show events in any of them, e.g. ?state=hawaii,alaska.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'slug'    => esc_html__('Slug', 'eventful-for-elementor'),
                    'term_id' => esc_html__('ID', 'eventful-for-elementor'),
                ],
                'default'     => 'slug',
                'condition'   => [
                    'efpe_url_filter_enable' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'efpe_url_filter_fallback',
            [
                'label'       => esc_html__('Missing or Unknown Value', 'eventful-for-elementor'),
                'description' => esc_html__('What to show when the URL has no value for the parameter, or a value that matches no term.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'all'  => esc_html__('Events Without This Filter', 'eventful-for-elementor'),
                    'none' => esc_html__('No Events', 'eventful-for-elementor'),
                ],
                'default'     => 'all',
                'condition'   => [
                    'efpe_url_filter_enable' => 'yes',
                ],
            ]
        );

        // Match Current Page's Terms: a widget in a reusable Single template shows, on each
        // post, only the events that share that post's terms (e.g. a "Hawaii – Education"
        // guide lists only events in resource_state "Hawaii" AND resource_category "Education").
        $widget->add_control(
            'efpe_current_terms_enable',
            [
                'label'        => esc_html__("Match Current Page's Terms", 'eventful-for-elementor'),
                'description'  => esc_html__('Show only the events that share the terms of the page the widget is on, for the taxonomies chosen below. Made for Single templates: one widget serves every post. The taxonomies must be assigned to both that post type and events. Combined (AND) with the other filters of this widget.', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => '',
                'separator'    => 'before',
            ]
        );

        $widget->add_control(
            'efpe_current_terms_taxonomies',
            [
                'label'       => esc_html__('Taxonomies to Match', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'label_block' => true,
                'options'     => EventfulForElementorUtlitiesFunctions::get_eventful_taxonomies(),
                'default'     => array(),
                'condition'   => [
                    'efpe_current_terms_enable' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'efpe_current_terms_relation',
            [
                'label'       => esc_html__('Match', 'eventful-for-elementor'),
                'description' => esc_html__('All: an event must share a term in every taxonomy (state AND category). Any: one shared taxonomy is enough. Within one taxonomy, an event matching any of the page\'s terms counts.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'AND' => esc_html__('All Taxonomies', 'eventful-for-elementor'),
                    'OR'  => esc_html__('Any Taxonomy', 'eventful-for-elementor'),
                ],
                'default'     => 'AND',
                'condition'   => [
                    'efpe_current_terms_enable' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'efpe_current_terms_fallback',
            [
                'label'       => esc_html__('Page Without Terms', 'eventful-for-elementor'),
                'description' => esc_html__('What to do when the page has no term in one of the taxonomies.', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'options'     => [
                    'ignore' => esc_html__('Skip That Taxonomy', 'eventful-for-elementor'),
                    'none'   => esc_html__('Show No Events', 'eventful-for-elementor'),
                ],
                'default'     => 'ignore',
                'condition'   => [
                    'efpe_current_terms_enable' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'keyword_show_reset_button',
            [
                'label'        => esc_html__('Show Reset Button', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'eventful-for-elementor'),
                'label_off'    => esc_html__('No', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator' => 'before',
            ]
        );

        $widget->add_control(
            'keyword_reset_button_text',
            [
                'label'       => esc_html__('Reset Button Text', 'eventful-for-elementor'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Reset', 'eventful-for-elementor'),
                'condition'   => [
                    'keyword_show_reset_button' => 'yes',
                ],
            ]
        );

        // Show / Hide Filter button — collapses the advanced filters behind a button next
        // to the search bar, as in Eventful.
        $widget->add_control(
            'show_hide_filter_button',
            [
                'label'        => esc_html__('Show/Hide Filter Button', 'eventful-for-elementor'),
                'description'  => esc_html__('Collapse the advanced filters behind a button placed next to the search bar.', 'eventful-for-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'eventful-for-elementor'),
                'label_off'    => esc_html__('Hide', 'eventful-for-elementor'),
                'return_value' => 'yes',
                'separator'    => 'before',
                'condition'    => [
                    'eventful_for_elementor_filter_by_keyword'      => 'yes',
                    'add_search_filter_post'                        => 'yes',
                    'eventful_for_elementor_advanced_filter_enable' => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'show_button_text',
            [
                'label'     => esc_html__('Show Button Text', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => esc_html__('Show Filter', 'eventful-for-elementor'),
                'condition' => [
                    'eventful_for_elementor_filter_by_keyword'      => 'yes',
                    'add_search_filter_post'                        => 'yes',
                    'eventful_for_elementor_advanced_filter_enable' => 'yes',
                    'show_hide_filter_button'                       => 'yes',
                ],
            ]
        );

        $widget->add_control(
            'hide_button_text',
            [
                'label'     => esc_html__('Hide Button Text', 'eventful-for-elementor'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => esc_html__('Hide Filter', 'eventful-for-elementor'),
                'condition' => [
                    'eventful_for_elementor_filter_by_keyword'      => 'yes',
                    'add_search_filter_post'                        => 'yes',
                    'eventful_for_elementor_advanced_filter_enable' => 'yes',
                    'show_hide_filter_button'                       => 'yes',
                ],
            ]
        );

        $widget->end_controls_section();
    }
}
