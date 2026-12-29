<?php

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @link       https://themeatelier.net
 * @since      1.0.0
 *
 * @package     eventful-for-elementor
 * @subpackage  eventful-for-elementor/src/Frontend
 * @author      ThemeAtelier<themeatelierbd@gmail.com>
 */

namespace ThemeAtelier\EventfulForElementor\Frontend;

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorFunctions;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorLiveFilter;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorLoopHtml;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorQueryinside;
use ThemeAtelier\EventfulForElementor\Includes\EventSource;

// don't call the file directly.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * The Frontend class to manage all public facing stuffs.
 *
 * @since 1.0.0
 */
class Frontend
{
    /**
     * The slug of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_slug   The slug of this plugin.
     */
    private $plugin_slug;

    /**
     * The min of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $min   The slug of this plugin.
     */
    private $min;
    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string $plugin_name       The name of the plugin.
     * @param      string $version    The version of this plugin.
     */
    public function __construct()
    {
        $this->min   = defined('WP_DEBUG') && WP_DEBUG ? '' : '.min';
        $this->load_public_dependencies();
        $this->eventful_for_elemenotr_public_action();
    }

    private function load_public_dependencies()
    {
        new EventfulForElementorLiveFilter();
    }

    private function eventful_for_elemenotr_public_action()
    {
        add_action('wp_ajax_event_grid_ajax', array($this, 'event_grid_ajax'));
        add_action('wp_ajax_nopriv_event_grid_ajax', array($this, 'event_grid_ajax'));

        add_action('wp_ajax_event_pagination_bar', array($this, 'event_pagination_bar'));
        add_action('wp_ajax_nopriv_event_pagination_bar', array($this, 'event_pagination_bar'));

        add_action('wp_ajax_event_pagination_bar_mobile', array($this, 'event_pagination_bar_mobile'));
        add_action('wp_ajax_nopriv_event_pagination_bar_mobile', array($this, 'event_pagination_bar_mobile'));

        add_action('wp_ajax_eventful_for_elementor_event_order', array($this, 'eventful_for_elementor_event_order'));
        add_action('wp_ajax_nopriv_eventful_for_elementor_event_order', array($this, 'eventful_for_elementor_event_order'));
    }

    /**
     * Event Ajax Pagination.
     */
    public function event_grid_ajax()
    {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'ta_eventful_for_elementor_nonce')) {
            return false;
        }

        // Every handler below queries The Events Calendar; calling into it
        // without that plugin active is a fatal error.
        if (!EventSource::is_ready()) {
            return false;
        }

        $views_id = isset($_POST['id']) ? sanitize_text_field(wp_unslash($_POST['id'])) : '';
        // Initialize sanitized settings
        $efpe_settings = isset($_POST['eventful_for_elementor_settings']) ? wp_unslash($_POST['eventful_for_elementor_settings']) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Array of widget settings; each value is escaped where it is rendered.
        $efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
        // Every widget request carries its settings; without them there is nothing to render.
        if (empty($efpe_settings['layout_preset'])) {
            wp_send_json_error(array('message' => esc_html__('Missing widget settings.', 'eventful-for-elementor')), 400);
        }
        $pagination_type     = isset($_POST['pagination_type']) ? sanitize_text_field(wp_unslash($_POST['pagination_type'])) : '';
        $event_per_page       = isset($_POST['post_per_page']) ? sanitize_text_field(wp_unslash($_POST['post_per_page'])) : '';
        $efpe_event_limit     = isset($_POST['eventful_for_elementor_post_limit']) ? sanitize_text_field(wp_unslash($_POST['eventful_for_elementor_post_limit'])) : '';
        $author_id           = isset($_POST['author_id']) ? sanitize_text_field(wp_unslash($_POST['author_id'])) : '';
        $keyword             = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
        $orderby             = isset($_POST['orderby']) ? sanitize_text_field(wp_unslash($_POST['orderby'])) : '';
        $order               = isset($_POST['order']) ? sanitize_text_field(wp_unslash($_POST['order'])) : '';
        $taxonomy            = isset($_POST['taxonomy']) ? sanitize_text_field(wp_unslash($_POST['taxonomy'])) : '';
        $term_id             = isset($_POST['term_id']) ? sanitize_text_field(wp_unslash($_POST['term_id'])) : '';
        $efpe_lang           = isset($_POST['lang']) ? sanitize_text_field(wp_unslash($_POST['lang'])) : '';
        $paged               = isset($_POST['page']) ? max(1, absint(wp_unslash($_POST['page']))) : 1; // A missing or non-numeric page means the first page.
        $custom_fields_array = isset($_POST['custom_fields_array']) ? map_deep(wp_unslash($_POST['custom_fields_array']), 'sanitize_text_field') : '';
        $selected_term_list  = isset($_POST['term_list']) ? map_deep(wp_unslash($_POST['term_list']), 'sanitize_text_field') : '';
        $layout_preset         = isset($efpe_settings['layout_preset']) ? $efpe_settings['layout_preset'] : 'grid_layout';
        $view_options          = get_post_meta($views_id, 'ta_eventful_for_elementor_view_options', true);
        // Event display settings.
        if ('ajax_number' === $pagination_type) {
            if (empty($paged)) {
                $paged = isset($_POST['page']) ? max(1, absint(wp_unslash($_POST['page']))) : 1; // A missing or non-numeric page means the first page.
            }
        }

        $event_content_sorter              = isset($view_options['event_content_sorter']) ? $view_options['event_content_sorter'] : '';
        $query_args                       = EventfulForElementorQueryinside::get_filtered_content($view_options, $views_id, $layout_preset, $event_per_page, $efpe_event_limit, $efpe_settings);

        $event_limit                       = isset($efpe_event_limit) && !empty($efpe_event_limit) ? $efpe_event_limit : 10000;
        $new_query_args                   = $query_args;
        $new_query_args['posts_per_page'] = $event_limit;
        $query_post_ids                   = wp_list_pluck( EventSource::query( $new_query_args ), 'ID' );
        $relation                         = isset($efpe_settings['taxonomies_relation']) ? $efpe_settings['taxonomies_relation'] : 'AND';
        $query_args                       = EventfulForElementorFunctions::modify_query_params($query_args, $keyword, $author_id, $custom_fields_array, $orderby, $order, $selected_term_list, $relation, $query_post_ids, $efpe_lang);
        $new_query_args                   = $query_args;
        $new_query_args['posts_per_page'] = $event_limit;
        $total_events                      = count( EventSource::query( $new_query_args ) );
        $event_limit                       = $total_events;

        if ($event_limit > 0) {
            $event_per_page = ($event_per_page > $event_limit) ? $event_limit : $event_per_page;
            if ($event_limit < 1) {
                $total_page = 0;
            } else {
                $total_page = EventfulForElementorFunctions::eventful_for_elementor_max_pages($event_limit, $event_per_page);
            }
            if ($paged > $total_page) {
                return false;
            }

        }
        unset($query_args['offset']);
        $query_args['paged'] = max(1, (int) $paged);
        $efpe_query           = EventSource::query( $query_args );
        EventfulForElementorLoopHtml::eventful_for_elementor_get_posts($view_options, $layout_preset, $event_content_sorter, $efpe_query, $views_id, $efpe_settings);
        die();
    }

    /**
     * Event Ajax Pagination.
     */
    public static function event_pagination_bar()
    {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'ta_eventful_for_elementor_nonce')) {
            return false;
        }

        // Every handler below queries The Events Calendar; calling into it
        // without that plugin active is a fatal error.
        if (!EventSource::is_ready()) {
            return false;
        }

        $views_id            = isset($_POST['id']) ? absint($_POST['id']) : '';
        // Initialize sanitized settings        
        $efpe_settings = isset($_POST['eventful_for_elementor_settings']) ? wp_unslash($_POST['eventful_for_elementor_settings']) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Array of widget settings; each value is escaped where it is rendered.
        $efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
        // Every widget request carries its settings; without them there is nothing to render.
        if (empty($efpe_settings['layout_preset'])) {
            wp_send_json_error(array('message' => esc_html__('Missing widget settings.', 'eventful-for-elementor')), 400);
        }
        $event_per_page            = isset($_POST['post_per_page']) ? sanitize_text_field(wp_unslash($_POST['post_per_page'])) : '';
        $efpe_event_limit            = isset($_POST['eventful_for_elementor_post_limit']) ? sanitize_text_field(wp_unslash($_POST['eventful_for_elementor_post_limit'])) : '';

        $author_id           = isset($_POST['author_id']) ? sanitize_text_field(wp_unslash($_POST['author_id'])) : '';
        $keyword             = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
        $orderby             = isset($_POST['orderby']) ? sanitize_text_field(wp_unslash($_POST['orderby'])) : '';
        $order               = isset($_POST['order']) ? sanitize_text_field(wp_unslash($_POST['order'])) : '';
        $taxonomy            = isset($_POST['taxonomy']) ? sanitize_text_field(wp_unslash($_POST['taxonomy'])) : '';
        $term_id             = isset($_POST['term_id']) ? sanitize_text_field(wp_unslash($_POST['term_id'])) : '';
        $efpe_lang            = isset($_POST['lang']) ? sanitize_text_field(wp_unslash($_POST['lang'])) : '';
        $paged               = isset($_POST['page']) ? max(1, absint(wp_unslash($_POST['page']))) : 1; // A missing or non-numeric page means the first page.
        $custom_fields_array = isset($_POST['custom_fields_array']) ? map_deep(wp_unslash($_POST['custom_fields_array']), 'sanitize_text_field') : '';
        $selected_term_list  = isset($_POST['term_list']) ? map_deep(wp_unslash($_POST['term_list']), 'sanitize_text_field') : '';
        $view_options        = get_post_meta($views_id, 'ta_eventful_for_elementor_view_options', true);
        $layout_preset       = isset($efpe_settings['layout_preset']) ? $efpe_settings['layout_preset'] : 'grid_layout';
        $pagination_type     = isset($efpe_settings['post_pagination_type']) ? $efpe_settings['post_pagination_type'] : '';
        $pagination_type     = isset($view_options['post_pagination_type_mobile']) ? $view_options['post_pagination_type_mobile'] : '';
        $query_args          = EventfulForElementorQueryinside::get_filtered_content($view_options, $views_id, $layout_preset, $event_per_page, $efpe_event_limit, $efpe_settings);

        $new_query_args                   = $query_args;
        $event_limit                       = !empty($efpe_event_limit) ? $efpe_event_limit : (isset($efpe_settings['eventful_for_elementor_post_limit']) && !empty($efpe_settings['eventful_for_elementor_post_limit']) ? $efpe_settings['eventful_for_elementor_post_limit'] : 10000);
        $new_query_args['posts_per_page'] = $event_limit;
        $query_post_ids                   = wp_list_pluck( EventSource::query( $new_query_args ), 'ID' );

        $relation           = isset($efpe_settings['taxonomies_relation']) ? $efpe_settings['taxonomies_relation'] : 'AND';
        $query_args         = EventfulForElementorFunctions::modify_query_params($query_args, $keyword, $author_id, $custom_fields_array, $orderby, $order, $selected_term_list, $relation, $query_post_ids, $efpe_lang);
        $query_args['lang'] = '';
        $total_count_args                   = $query_args;
        $total_count_args['posts_per_page'] = -1;
        unset( $total_count_args['offset'], $total_count_args['paged'] );
        $events_found                   = count( EventSource::query( $total_count_args ) );

        EventfulForElementorLoopHtml::efpe_pagination_bar($events_found, $view_options, $layout_preset, $views_id, $efpe_settings, $event_per_page);
        die();
    }

    /**
     * Event Ajax mobile Pagination.
     */
    public static function event_pagination_bar_mobile()
    {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'ta_eventful_for_elementor_nonce')) {
            return false;
        }

        // Every handler below queries The Events Calendar; calling into it
        // without that plugin active is a fatal error.
        if (!EventSource::is_ready()) {
            return false;
        }

        $views_id            = isset($_POST['id']) ? absint($_POST['id']) : '';
        // Initialize sanitized settings
        $efpe_settings = isset($_POST['eventful_for_elementor_settings']) ? wp_unslash($_POST['eventful_for_elementor_settings']) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Array of widget settings; each value is escaped where it is rendered.
        $efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
        // Every widget request carries its settings; without them there is nothing to render.
        if (empty($efpe_settings['layout_preset'])) {
            wp_send_json_error(array('message' => esc_html__('Missing widget settings.', 'eventful-for-elementor')), 400);
        }
        $event_per_page            = isset($_POST['post_per_page']) ? sanitize_text_field(wp_unslash($_POST['post_per_page'])) : '';
        $efpe_event_limit            = isset($_POST['eventful_for_elementor_post_limit']) ? sanitize_text_field(wp_unslash($_POST['eventful_for_elementor_post_limit'])) : '';
        $author_id           = isset($_POST['author_id']) ? sanitize_text_field(wp_unslash($_POST['author_id'])) : '';
        $keyword             = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
        $orderby             = isset($_POST['orderby']) ? sanitize_text_field(wp_unslash($_POST['orderby'])) : '';
        $order               = isset($_POST['order']) ? sanitize_text_field(wp_unslash($_POST['order'])) : '';
        $taxonomy            = isset($_POST['taxonomy']) ? sanitize_text_field(wp_unslash($_POST['taxonomy'])) : '';
        $term_id             = isset($_POST['term_id']) ? sanitize_text_field(wp_unslash($_POST['term_id'])) : '';
        $efpe_lang            = isset($_POST['lang']) ? sanitize_text_field(wp_unslash($_POST['lang'])) : '';
        $paged               = isset($_POST['page']) ? max(1, absint(wp_unslash($_POST['page']))) : 1; // A missing or non-numeric page means the first page.
        $selected_term_list  = isset($_POST['term_list']) ? map_deep(wp_unslash($_POST['term_list']), 'sanitize_text_field') : '';
        $custom_fields_array = isset($_POST['custom_fields_array']) ? map_deep(wp_unslash($_POST['custom_fields_array']), 'sanitize_text_field') : '';
        $view_options        = get_post_meta($views_id, 'ta_eventful_for_elementor_view_options', true);
        $layout              = get_post_meta($views_id, 'ta_eventful_for_elementor_layouts', true);
        $layout_preset       = isset($efpe_settings['layout_preset']) ? $efpe_settings['layout_preset'] : 'grid_layout';
        $pagination_type     = isset($view_options['post_pagination_type']) ? $view_options['post_pagination_type'] : '';
        $pagination_type     = isset($view_options['post_pagination_type_mobile']) ? $view_options['post_pagination_type_mobile'] : '';
        $query_args          = EventfulForElementorQueryinside::get_filtered_content($view_options, $views_id, $layout_preset, $event_per_page, $efpe_event_limit, $efpe_settings);
        $tax_settings        = array();

        $new_query_args                   = $query_args;
        $event_limit                       = !empty($efpe_event_limit) ? $efpe_event_limit : (isset($view_options['eventful_for_elementor_post_limit']) && !empty($view_options['eventful_for_elementor_post_limit']) ? $view_options['eventful_for_elementor_post_limit'] : 10000);
        $new_query_args['posts_per_page'] = $event_limit;
        $query_post_ids                   = wp_list_pluck( EventSource::query( $new_query_args ), 'ID' );

        $relation   = isset($efpe_settings['taxonomies_relation']) ? $efpe_settings['taxonomies_relation'] : 'AND';
        $query_args = EventfulForElementorFunctions::modify_query_params($query_args, $keyword, $author_id, $custom_fields_array, $orderby, $order, $selected_term_list, $relation, $query_post_ids, $efpe_lang);
        $total_count_args                   = $query_args;
        $total_count_args['posts_per_page'] = -1;
        unset( $total_count_args['offset'], $total_count_args['paged'] );
        $events_found                   = count( EventSource::query( $total_count_args ) );
        EventfulForElementorLoopHtml::efpe_pagination_bar($events_found, $view_options, $layout_preset, $views_id, $efpe_settings, $event_per_page);
        die();
    }

    /**
     * Event Ajax filter.
     */
    public static function eventful_for_elementor_event_order()
    {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'ta_eventful_for_elementor_nonce')) {
            return false;
        }

        // Every handler below queries The Events Calendar; calling into it
        // without that plugin active is a fatal error.
        if (!EventSource::is_ready()) {
            return false;
        }

        $views_id               = isset($_POST['id']) ? absint($_POST['id']) : '';
        // Initialize sanitized settings
        $efpe_settings = isset($_POST['eventful_for_elementor_settings']) ? wp_unslash($_POST['eventful_for_elementor_settings']) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Array of widget settings; each value is escaped where it is rendered.
        $efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
        // Every widget request carries its settings; without them there is nothing to render.
        if (empty($efpe_settings['layout_preset'])) {
            wp_send_json_error(array('message' => esc_html__('Missing widget settings.', 'eventful-for-elementor')), 400);
        }
        $event_per_page          = isset($_POST['post_per_page']) ? sanitize_text_field(wp_unslash($_POST['post_per_page'])) : '';
        $efpe_event_limit        = isset($_POST['eventful_for_elementor_post_limit']) ? sanitize_text_field(wp_unslash($_POST['eventful_for_elementor_post_limit'])) : '';
        $author_id              = isset($_POST['author_id']) ? sanitize_text_field(wp_unslash($_POST['author_id'])) : '';
        $keyword                = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
        $orderby                = isset($_POST['orderby']) ? sanitize_text_field(wp_unslash($_POST['orderby'])) : '';
        $order                  = isset($_POST['order']) ? sanitize_text_field(wp_unslash($_POST['order'])) : '';
        $taxonomy               = isset($_POST['taxonomy']) ? sanitize_text_field(wp_unslash($_POST['taxonomy'])) : '';
        $term_id                = isset($_POST['term_id']) ? sanitize_text_field(wp_unslash($_POST['term_id'])) : '';
        $efpe_lang              = isset($_POST['lang']) ? sanitize_text_field(wp_unslash($_POST['lang'])) : '';
        $selected_term_list     = isset($_POST['term_list']) ? map_deep(wp_unslash($_POST['term_list']), 'sanitize_text_field') : '';
        $custom_fields_array    = isset($_POST['custom_fields_array']) ? map_deep(wp_unslash($_POST['custom_fields_array']), 'sanitize_text_field') : '';
        $layout                 = get_post_meta($views_id, 'ta_eventful_for_elementor_layouts', true);
        $layout_preset          = isset($efpe_settings['layout_preset']) ? $efpe_settings['layout_preset'] : 'grid_layout';
        $view_options           = get_post_meta($views_id, 'ta_eventful_for_elementor_view_options', true);
        $pagination_type        = isset($efpe_settings['post_pagination_type']) ? $efpe_settings['post_pagination_type'] : '';
        $pagination_type_mobile = isset($view_options['post_pagination_type_mobile']) ? $view_options['post_pagination_type_mobile'] : '';
        $event_content_sorter    = isset($view_options['event_content_sorter']) ? $view_options['event_content_sorter'] : '';
        $query_args             = EventfulForElementorQueryinside::get_filtered_content($view_options, $views_id, $layout_preset, $event_per_page, $efpe_event_limit, $efpe_settings);

        $new_query_args                   = $query_args;
        $event_limit                       = isset($efpe_event_limit) && !empty($efpe_event_limit) ? $efpe_event_limit : 10000;
        $new_query_args['posts_per_page'] = $event_limit;
        $query_post_ids                   = wp_list_pluck( EventSource::query( $new_query_args ), 'ID' );
        $relation                         = isset($efpe_settings['taxonomies_relation']) ? $efpe_settings['taxonomies_relation'] : 'AND';
        $query_args                       = EventfulForElementorFunctions::modify_query_params($query_args, $keyword, $author_id, $custom_fields_array, $orderby, $order, $selected_term_list, $relation, $query_post_ids, $efpe_lang);
        $efpe_query                        = EventSource::query( $query_args );

        if ($efpe_query) {
            EventfulForElementorLoopHtml::eventful_for_elementor_get_posts($view_options, $layout_preset, $event_content_sorter, $efpe_query, $views_id, $efpe_settings);
        } else {
            echo '<div class="efpe-no-events">' . esc_html(EventfulForElementorLoopHtml::no_events_text()) . '</div>';
        }
        die();
    }
}