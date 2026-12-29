<?php

namespace ThemeAtelier\EventfulForElementor\Frontend\Helpers;

use ThemeAtelier\EventfulForElementor\Includes\EventSource;

/**
 * The file of query insides.
 *
 * @package Eventful_for_elementor
 * @subpackage public
 *
 * @since 2.2.0
 */

/**
 * The query inside class to process the query.
 *
 * @since 2.2.0
 */
class EventfulForElementorQueryinside
{

	/**
	 * The post ID.
	 *
	 * @var string post ID.
	 */

	/**
	 * Filtered content.
	 *
	 * @param integer $efpe_gl_id Shortcode ID.
	 * @return statement
	 */
	public static function get_filtered_content($view_options, $id, $layout_preset, $event_per_page, $event_limit, $elementor_settings, $on_screen = null)
	{
		// Normalize so missing post meta (returned as '') doesn't crash array-offset reads.
		$view_options       = is_array($view_options) ? $view_options : array();
		$elementor_settings = is_array($elementor_settings) ? $elementor_settings : array();
		// Strip Pro-only values (event type, pagination type, Pro filter rows) before they reach the query.
		$view_options       = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($view_options);
		$elementor_settings = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($elementor_settings);
		$efpe_post_type    	= EventSource::id('EVENT');
		$view_post_per_page = isset($view_options['post_per_page']) ? $view_options['post_per_page'] : $event_per_page;
		$event_per_page 		= !empty($event_per_page) ? $event_per_page : $view_post_per_page;

		$event_limit 		= isset($event_limit) ? $event_limit : $view_options['eventful_for_elementor_post_limit'];
		$show_pagination 	= true;
		$event_per_page   	= ($event_per_page > $event_limit) ? $event_limit : $event_per_page;
		$event_per_page   	= (!$show_pagination) ? $event_limit : $event_per_page;

		if ('filter_layout' === $layout_preset) {
			$pagination_type = isset($view_options['filter_pagination_type']) ? $view_options['filter_pagination_type'] : '';
		} else {
			$pagination_type = isset($view_options['post_pagination_type']) ? $view_options['post_pagination_type'] : '';
			if ('on_mobile' === $on_screen) {
				$pagination_type = isset($view_options['post_pagination_type_mobile']) ? $view_options['post_pagination_type_mobile'] : '';
			}
		}

		$paged            = (get_query_var('paged')) ? get_query_var('paged') : 1;
		$filter_url_value = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
		if (!empty($filter_url_value)) {
			$shortcode_id = isset($_GET['pop']) ? sanitize_text_field(wp_unslash($_GET['pop'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			if ($shortcode_id == $id) {
				$efpe_page = isset($_GET['eventful_for_elementor_page']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_page'])) : '1'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if (!empty($efpe_page)) {
					$paged = $efpe_page;
				}
			}
		}

		$event_per_page = EventfulForElementorFunctions::eventful_for_elementor_post_per_page($event_limit, $event_per_page, $paged);
		if ($event_per_page < 1) {
			$view_post_per_page = isset($view_options['post_per_page']) ? $view_options['post_per_page'] : $view_post_per_page;
			$event_per_page = isset($elementor_settings['post_per_page']) ? $elementor_settings['post_per_page'] : $view_post_per_page;
		}
		$offset               = (int) $event_per_page * ($paged - 1);
		if ('carousel_layout' === $layout_preset) {
			$event_per_page = ($event_limit > 0) ? $event_limit : 999999;
			$args          = array(
				'post_type'           => $efpe_post_type,
				'suppress_filters'    => false,
				'posts_per_page'      => $event_per_page,
			);
		} else {
			$args = array(
				'post_type'           => $efpe_post_type,
				'suppress_filters'    => false,
				'posts_per_page'      => $event_per_page,
				'paged'               => $paged,
			);
		}
		// Include specific events.
		$efpe_include_only_posts = isset($view_options['eventful_for_elementor_include_only_posts']) ? $view_options['eventful_for_elementor_include_only_posts'] : array();
		$include_posts = isset($elementor_settings['eventful_for_elementor_include_only_posts']) ? $elementor_settings['eventful_for_elementor_include_only_posts'] : $efpe_include_only_posts;
		$include_posts = EventSource::saved_ids($include_posts, 'event');
		// Exclude events.
		$efpe_exclude_too = !empty($view_options['eventful_for_elementor_exclude_too']) ? $view_options['eventful_for_elementor_exclude_too'] : array();
		$exclude_too       = isset($elementor_settings['eventful_for_elementor_exclude_too']) && !empty($elementor_settings['eventful_for_elementor_exclude_too']) ? $elementor_settings['eventful_for_elementor_exclude_too'] : $efpe_exclude_too;

		$current_post_id   = in_array('current', $exclude_too, true) ? array(get_the_ID()) : array();
		$efpe_exclude_post_set = isset($view_options['eventful_for_elementor_exclude_post_set']) ? $view_options['eventful_for_elementor_exclude_post_set'] : array();
		$exclude_posts     = !empty($elementor_settings['eventful_for_elementor_exclude_post_set']) && isset($elementor_settings['eventful_for_elementor_exclude_post_set']) ? $elementor_settings['eventful_for_elementor_exclude_post_set'] : $efpe_exclude_post_set;
		$exclude_posts     = EventSource::saved_ids($exclude_posts, 'event');
		$exclude_posts_int = array();
		if (!empty($exclude_posts)) {
			foreach ($exclude_posts as $exclude_post) {
				$exclude_posts_int[] = intval($exclude_post);
			}
		}
		$exclude_post_list = array_merge($exclude_posts_int, $current_post_id);
		if (!empty($exclude_post_list) && !empty($include_posts)) {
			$include_posts = array_diff($include_posts, $exclude_post_list);
		} elseif (!empty($exclude_post_list)) {
			$args['post__not_in'] = ($exclude_post_list); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Excludes only a small, user-chosen set of events.
		}
		// Include specific posts.
		if (!empty($include_posts)) {
			$args['post__in'] = $include_posts;
			$args['orderby']  = 'ID';
		}

		// Exclude password protected posts.
		$password_protected = in_array('password_protected', $exclude_too, true);
		if ($password_protected) {
			$args['has_password'] = false;
		}
		$args['post_status'] = 'publish';
		// Order By / Order default to start date ascending — what every widget rendered
		// with before these options existed.
		$filter_order_by = isset($elementor_settings['filter_order_by']) && '' !== $elementor_settings['filter_order_by']
			? $elementor_settings['filter_order_by']
			: (isset($view_options['filter_order_by']) && '' !== $view_options['filter_order_by'] ? $view_options['filter_order_by'] : '_EventStartDate');
		$filter_order    = isset($elementor_settings['filter_order']) && '' !== $elementor_settings['filter_order']
			? $elementor_settings['filter_order']
			: (isset($view_options['filter_order']) && '' !== $view_options['filter_order'] ? $view_options['filter_order'] : 'ASC');
		$filter_order    = strtoupper((string) $filter_order);
		$orderby_map     = array(
			'id'              => 'ID',
			'title'           => 'title',
			'_EventStartDate' => '_EventStartDate',
			'post_slug'       => 'name',
			'rand'            => 'rand',
		);
		$args['orderby'] = isset($orderby_map[$filter_order_by]) ? $orderby_map[$filter_order_by] : '_EventStartDate';
		$args['order']   = in_array($filter_order, array('ASC', 'DESC'), true) ? $filter_order : 'ASC';

		// Featured events only.
		$event_filter = isset($elementor_settings['event_filter']) && '' !== $elementor_settings['event_filter']
			? $elementor_settings['event_filter']
			: (isset($view_options['event_filter']) && '' !== $view_options['event_filter'] ? $view_options['event_filter'] : 'latest');
		if ('feature' === $event_filter) {
			$args['featured'] = true;
		}

		if (empty($include_posts)) {
			// Past / All are Pro; the guard above already normalised the saved value,
			// so an unset setting must fall back to the free default too.
			$efpe_event_type = isset($elementor_settings['eventful_for_elementor_event_type']) ? $elementor_settings['eventful_for_elementor_event_type'] : (isset($view_options['eventful_for_elementor_event_type']) ? $view_options['eventful_for_elementor_event_type'] : 'future');
			$args['meta_key']    = '_EventStartDate'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
			$meta_date_compare = '>=';
			// An event counts as upcoming until it ends, unless "Determine status by start
			// date" is on, in which case it becomes past as soon as it starts.
			$upcoming_by_start_date = isset($elementor_settings['upcoming_by_start_date'])
				? $elementor_settings['upcoming_by_start_date']
				: (isset($view_options['upcoming_by_start_date']) ? $view_options['upcoming_by_start_date'] : '');
			$status_date_key = 'yes' === $upcoming_by_start_date ? '_EventStartDate' : '_EventEndDate';
			if ($efpe_event_type == 'past') {
				$meta_date_compare = '<';
			} elseif ($efpe_event_type == 'all') {
				$meta_date_compare = '';
			}
			$attribute['key']       = '_EventStartDate';
			$attribute['meta_date'] = '';
			$meta_date_date         = '';
			if ($meta_date_compare != '') {
				$meta_date_date         = current_time('Y-m-d H:i:s');
				$attribute['key']       = '_EventStartDate';
				$attribute['meta_date'] = array(
					array(
						'key'     => $status_date_key,
						'value'   => $meta_date_date,
						'compare' => $meta_date_compare,
						'type'    => 'DATETIME',
					),
				);
			}
			$ect_args = apply_filters(
				'eventful_for_elementor_event_args_filter',
				array(
					'meta_key'       => $attribute['key'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
					'meta_query'     => $attribute['meta_date'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
				),
				$attribute,
				$meta_date_date,
				$meta_date_compare
			);
			$args                      = array_merge($args, $ect_args);
		} else {
			$args['meta_key']    = '_EventStartDate'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
		}

		$meta_query = array();
		/**
		 * 🔹 Hide free events (no price)
		 */
		$hide_free_events = isset($elementor_settings['hide_free_events']) ? $elementor_settings['hide_free_events'] : (isset($view_options['hide_free_events']) ? $view_options['hide_free_events'] : '');
		if (!empty($hide_free_events)) {
			$meta_query[] = array(
				'key'     => '_EventCost',
				'compare' => 'EXISTS',
			);

			$meta_query[] = array(
				'key'     => '_EventCost',
				'value'   => '',
				'compare' => '!=',
			);

			// The Events Calendar saves a free event's cost as 0 (shown as "Free").
			$meta_query[] = array(
				'key'     => '_EventCost',
				'value'   => array('0', '0.0', '0.00', 'Free', 'free'),
				'compare' => 'NOT IN',
			);
		}

		/**
		 * 🔹 Hide events without featured image
		 */
		$hide_event_without_thumbnail = isset($elementor_settings['hide_event_without_thumbnail']) ? $elementor_settings['hide_event_without_thumbnail'] : (isset($view_options['hide_event_without_thumbnail']) ? $view_options['hide_event_without_thumbnail'] : '');
		if (!empty($hide_event_without_thumbnail)) {
			$meta_query[] = array(
				'key'     => '_thumbnail_id',
				'compare' => 'EXISTS',
			);
		}

		// Merge with existing meta_query (event type date filter) rather than overwriting it.
		$existing_meta_query = isset($args['meta_query']) && is_array($args['meta_query']) ? $args['meta_query'] : array();
		$args['meta_query'] = array_merge($existing_meta_query, $meta_query); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
		if (count($args['meta_query']) > 1) {
			$args['meta_query']['relation'] = 'AND';
		}

		// Advanced Filtering — single repeater shape (mirrors eventful).
		$adv_enable_settings = isset($elementor_settings['eventful_for_elementor_advanced_filter_enable']) ? $elementor_settings['eventful_for_elementor_advanced_filter_enable'] : null;
		$adv_enable_view     = isset($view_options['eventful_for_elementor_advanced_filter_enable']) ? $view_options['eventful_for_elementor_advanced_filter_enable'] : 'yes';
		$advanced_enable     = (null !== $adv_enable_settings) ? $adv_enable_settings : $adv_enable_view;

		if ('yes' === $advanced_enable) {
			$filter_options_group = isset($elementor_settings['filter_options_group']) && !empty($elementor_settings['filter_options_group']) ? $elementor_settings['filter_options_group'] : (isset($view_options['filter_options_group']) ? $view_options['filter_options_group'] : array());

			if (!empty($filter_options_group)) {
				$tax_settings  = array();
				$meta_settings = isset($args['meta_query']) && is_array($args['meta_query']) ? $args['meta_query'] : array();

				foreach ($filter_options_group as $tax_type) {
					$filter_option   = isset($tax_type['filter_option']) ? $tax_type['filter_option'] : '';
					$category        = isset($tax_type['eventful_select_categories']) ? $tax_type['eventful_select_categories'] : '';
					$tags            = isset($tax_type['eventful_select_tags']) ? $tax_type['eventful_select_tags'] : '';
					$show_live       = isset($tax_type['add_filter_option_event']) && 'yes' === $tax_type['add_filter_option_event'];
					$all_button_label = isset($tax_type['ajax_rename_all_text']) ? $tax_type['ajax_rename_all_text'] : '';

					$terms = array();
					$resolved_key = '';

					if ('category' === $filter_option) {
						$all_cat_ids = wp_list_pluck(get_terms(array('taxonomy' => EventSource::id('CATEGORY'), 'hide_empty' => false)), 'term_id');
						$terms = !empty($category) ? $category : $all_cat_ids;
						$resolved_key = 'tribe_events_cat';
					} elseif ('event_tag' === $filter_option) {
						$terms = !empty($tags) ? $tags : '';
						$resolved_key = 'post_tag';
					} else {
						continue;
					}

					if ('tribe_events_cat' === $resolved_key || 'post_tag' === $resolved_key) {
						if (!empty($terms)) {
							$operator = isset($tax_type['filter_option_operator']) ? $tax_type['filter_option_operator'] : 'IN';
							if ('AND' === $operator && 1 == count((array) $terms)) {
								$operator = 'IN';
							}
							$terms_arr = is_array($terms) ? $terms : array($terms);
							$tax_settings[] = array(
								'taxonomy'         => $resolved_key,
								'field'            => 'term_id',
								'terms'            => ($show_live || $all_button_label) ? $terms_arr : $terms_arr[0],
								'operator'         => $operator,
								'include_children' => ('AND' === $operator ? false : true),
							);
						}
					}
				}

				if (count($tax_settings) > 1) {
					$tax_settings['relation'] = isset($elementor_settings['taxonomy_relation']) ? $elementor_settings['taxonomy_relation'] : (isset($view_options['taxonomy_relation']) ? $view_options['taxonomy_relation'] : 'AND');
				}
				if (!empty($tax_settings)) {
					$args = array_merge($args, array('tax_query' => $tax_settings)); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
				}
				if (!empty($meta_settings)) {
					$meta_settings['relation'] = isset($meta_settings['relation']) ? $meta_settings['relation'] : 'AND';
					$args['meta_query'] = $meta_settings; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
				}
			}
		}

		// Filter by URL Parameter (e.g. ?state=hawaii). Added after Advanced Filtering, which
		// replaces tax_query, and ANDed with whatever is there.
		$args = self::apply_url_parameter_filter($args, $view_options, $elementor_settings);

		// Match Current Page's Terms (e.g. the state and category of the guide being viewed).
		$args = self::apply_current_terms_filter($args, $view_options, $elementor_settings);

		// Keyword search.
		$keyword_enabled = isset($elementor_settings['eventful_for_elementor_filter_by_keyword']) ? $elementor_settings['eventful_for_elementor_filter_by_keyword'] : (isset($view_options['eventful_for_elementor_filter_by_keyword']) ? $view_options['eventful_for_elementor_filter_by_keyword'] : '');
		if ('yes' === $keyword_enabled) {
			$set_post_keyword = isset($view_options['eventful_for_elementor_set_post_keyword']) ? $view_options['eventful_for_elementor_set_post_keyword'] : '';
			$keyword_value    = isset($elementor_settings['eventful_for_elementor_set_post_keyword']) && !empty($elementor_settings['eventful_for_elementor_set_post_keyword']) ? $elementor_settings['eventful_for_elementor_set_post_keyword'] : $set_post_keyword;
			if ($keyword_value) {
				$args = array_merge($args, array('s' => $keyword_value));
			}
		}


		$filter_url_value = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
		if (!empty($filter_url_value)) {
			$shortcode_id = isset($_GET['pop']) ? sanitize_text_field(wp_unslash($_GET['pop'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			if ($shortcode_id == $id) {
				$url_args = $args;
				$relation = isset($elementor_settings['taxonomies_relation']) ? $elementor_settings['taxonomies_relation'] : 'AND';


				$taxonomies          = get_object_taxonomies($efpe_post_type);
				$tax_settings_by_url = array();
				foreach ($taxonomies as $taxonomy) {
					$filter_url_value = isset($_GET["tx_$taxonomy"]) ? sanitize_text_field(wp_unslash($_GET["tx_$taxonomy"])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
					if (!empty($filter_url_value)) {
						if (strpos($filter_url_value, ',') !== false) {
							$filter_url_value = explode(',', $filter_url_value);
						}
						$tax_settings_by_url[] = array(
							'taxonomy' => $taxonomy,
							'field'    => 'term_id',
							'terms'    => $filter_url_value,
							'operator' => 'IN',
						);
					}
				}
				if (!empty($tax_settings_by_url)) {

					if (count($tax_settings_by_url) > 1) {
						$tax_settings_by_url['relation'] = $relation;
					}
					if ('OR' === $relation) {
						$url_args['posts_per_page'] = '10000';
					}
					$url_post_ids     = wp_list_pluck( EventSource::query( $url_args ), 'ID' );
					$args             = array_merge($args, array('tax_query' => $tax_settings_by_url)); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
					$args['post__in'] = $url_post_ids;
				}
				$final_author_url_value = isset($_GET['eventful_for_elementor_author_id']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_author_id'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if (!empty($final_author_url_value)) {
					$args['author__in'] = $final_author_url_value;
				}
				$final_orderby_url_value = isset($_GET['eventful_for_elementor_orderby']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_orderby'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if (!empty($final_orderby_url_value)) {
					$args['orderby'] = $final_orderby_url_value;
				}
				$final_order_url_value = isset($_GET['eventful_for_elementor_order']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_order'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if (!empty($final_order_url_value)) {
					$args['order'] = $final_order_url_value;
				}
				$final_search_url_value = isset($_GET['eventful_for_elementor_keyword']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_keyword'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if (!empty($final_search_url_value)) {
					$args['s'] = $final_search_url_value;
				}
			}
		}
		if ('attachment' == $efpe_post_type) {
			$args['post_status'] = 'inherit';
		}

		/**
		 * Filters the final event query of an Eventful widget, after every widget setting and
		 * URL filter has been applied. Runs for the first render and for every AJAX request
		 * (pagination, live filter), so a change made here holds on every page of the widget.
		 *
		 * @since 2.5.1
		 *
		 * @param array  $args               Arguments passed to EventSource::query().
		 * @param string $id                 Elementor widget (element) ID.
		 * @param array  $view_options       Widget settings.
		 * @param array  $elementor_settings Settings carried on an AJAX request (empty on the first render).
		 */
		return apply_filters('eventful_for_elementor_query_args', $args, $id, $view_options, $elementor_settings);
	}

	/**
	 * Applies the "Filter by URL Parameter" setting to the query.
	 *
	 * @since 2.5.1
	 *
	 * @param array $args               Query arguments.
	 * @param array $view_options       Widget settings.
	 * @param array $elementor_settings Settings carried on an AJAX request.
	 * @return array
	 */
	private static function apply_url_parameter_filter($args, $view_options, $elementor_settings)
	{
		if ('yes' !== EventfulForElementorPremade::setting('efpe_url_filter_enable', $view_options, $elementor_settings, '')) {
			return $args;
		}

		$param = preg_replace('/[^A-Za-z0-9_-]/', '', (string) EventfulForElementorPremade::setting('efpe_url_filter_param', $view_options, $elementor_settings, 'state'));
		if ('' === $param) {
			return $args;
		}
		$taxonomy = EventSource::translate((string) EventfulForElementorPremade::setting('efpe_url_filter_taxonomy', $view_options, $elementor_settings, 'post_tag'));
		$taxonomy = is_object_in_taxonomy(EventSource::id('EVENT'), $taxonomy) ? $taxonomy : 'post_tag';
		$field    = ('term_id' === EventfulForElementorPremade::setting('efpe_url_filter_field', $view_options, $elementor_settings, 'slug')) ? 'term_id' : 'slug';
		$fallback = EventfulForElementorPremade::setting('efpe_url_filter_fallback', $view_options, $elementor_settings, 'all');

		// Keep only the values that name an existing term.
		$terms = array();
		foreach (explode(',', self::page_url_parameter($param)) as $value) {
			$value = ('term_id' === $field) ? absint($value) : sanitize_title($value);
			if (!$value) {
				continue;
			}
			$term = get_term_by($field, $value, $taxonomy);
			if ($term && !is_wp_error($term)) {
				$terms[] = (int) $term->term_id;
			}
		}

		if (empty($terms)) {
			if ('none' === $fallback) {
				$args['post__in'] = array(0);
			}
			return $args;
		}

		$terms = array_values(array_unique($terms));

		// Tags go through post__in: a post_tag clause makes WP_Query copy its first term into
		// tag_id, and The Events Calendar parses the query again, which then adds that tag as
		// a second required clause, so ?state=a,b would only ever match "a".
		if ('post_tag' === $taxonomy) {
			$ids = get_objects_in_term($terms, 'post_tag');
			$ids = is_array($ids) ? array_map('intval', $ids) : array();
			if (!empty($args['post__in'])) {
				$ids = array_intersect($ids, array_map('intval', (array) $args['post__in']));
			}
			$args['post__in'] = !empty($ids) ? array_values(array_unique($ids)) : array(0);
			return $args;
		}

		$clause = array(
			'taxonomy' => $taxonomy,
			'field'    => 'term_id',
			'terms'    => $terms,
			'operator' => 'IN',
		);
		$existing = isset($args['tax_query']) && is_array($args['tax_query']) ? $args['tax_query'] : array();
		// Nested, so an OR relation among the widget's own filters stays inside its group.
		$args['tax_query'] = empty($existing) ? array($clause) : array('relation' => 'AND', $existing, $clause); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy is the core feature; the query is paginated.

		return $args;
	}

	/**
	 * Applies the "Match Current Page's Terms" setting to the query.
	 *
	 * For each chosen taxonomy the events must share at least one of the current page's terms
	 * (child terms included for hierarchical taxonomies); the taxonomies are combined with the
	 * chosen relation. Resolved to post IDs and narrowed through post__in, as for tags in
	 * apply_url_parameter_filter(): a post_tag tax_query clause is parsed a second time by The
	 * Events Calendar, and post__in also keeps the AND with the widget's own filters intact.
	 *
	 * @since 2.5.2
	 *
	 * @param array $args               Query arguments.
	 * @param array $view_options       Widget settings.
	 * @param array $elementor_settings Settings carried on an AJAX request.
	 * @return array
	 */
	private static function apply_current_terms_filter($args, $view_options, $elementor_settings)
	{
		if ('yes' !== EventfulForElementorPremade::setting('efpe_current_terms_enable', $view_options, $elementor_settings, '')) {
			return $args;
		}

		$taxonomies = array();
		foreach ((array) EventfulForElementorPremade::setting('efpe_current_terms_taxonomies', $view_options, $elementor_settings, array()) as $taxonomy) {
			$taxonomy = EventSource::translate($taxonomy);
			if (is_string($taxonomy) && is_object_in_taxonomy(EventSource::id('EVENT'), $taxonomy)) {
				$taxonomies[] = $taxonomy;
			}
		}
		$taxonomies = array_unique($taxonomies);
		if (empty($taxonomies)) {
			return $args;
		}

		$relation = ('OR' === EventfulForElementorPremade::setting('efpe_current_terms_relation', $view_options, $elementor_settings, 'AND')) ? 'OR' : 'AND';
		$fallback = ('none' === EventfulForElementorPremade::setting('efpe_current_terms_fallback', $view_options, $elementor_settings, 'ignore')) ? 'none' : 'ignore';
		$post_id  = self::current_page_post_id();

		$matched = null;
		foreach ($taxonomies as $taxonomy) {
			$terms = $post_id ? get_the_terms($post_id, $taxonomy) : false;
			if (empty($terms) || is_wp_error($terms)) {
				if ('none' === $fallback && 'AND' === $relation) {
					$args['post__in'] = array(0);
					return $args;
				}
				continue;
			}

			$term_ids = array_map('intval', wp_list_pluck($terms, 'term_id'));
			if (is_taxonomy_hierarchical($taxonomy)) {
				foreach ($term_ids as $term_id) {
					$children = get_term_children($term_id, $taxonomy);
					if (is_array($children)) {
						$term_ids = array_merge($term_ids, array_map('intval', $children));
					}
				}
			}

			$ids = get_objects_in_term(array_unique($term_ids), $taxonomy);
			$ids = is_array($ids) ? array_map('intval', $ids) : array();

			if (null === $matched) {
				$matched = $ids;
			} else {
				$matched = ('AND' === $relation) ? array_intersect($matched, $ids) : array_merge($matched, $ids);
			}
		}

		// No usable term at all: leave the widget as it is, unless told to show nothing.
		if (null === $matched) {
			if ('none' === $fallback) {
				$args['post__in'] = array(0);
			}
			return $args;
		}

		if (!empty($args['post__in'])) {
			$matched = array_intersect($matched, array_map('intval', (array) $args['post__in']));
		}
		$args['post__in'] = !empty($matched) ? array_values(array_unique($matched)) : array(0);

		return $args;
	}

	/**
	 * ID of the post the widget is shown on.
	 *
	 * On the first render that is the post being viewed (in an Elementor Single template, the
	 * post the template is applied to; in the editor, its preview post). AJAX requests go to
	 * admin-ajax.php, so efpe-common.js sends the page's post ID along as efpe_page_id; the
	 * referrer is the fallback. Only posts the visitor may read are used.
	 *
	 * @since 2.5.2
	 *
	 * @return int 0 when unknown.
	 */
	private static function current_page_post_id()
	{
		$post_id = 0;
		// phpcs:disable WordPress.Security.NonceVerification -- Read-only: only selects which public terms narrow the listing.
		if (wp_doing_ajax() && isset($_POST['efpe_page_id'])) {
			$post_id = absint(wp_unslash($_POST['efpe_page_id']));
		}
		// phpcs:enable WordPress.Security.NonceVerification
		if (!$post_id) {
			$post_id = (int) get_the_ID();
		}
		if (!$post_id && !wp_doing_ajax()) {
			$post_id = (int) get_queried_object_id();
		}
		if (!$post_id && wp_doing_ajax()) {
			$referer = wp_get_raw_referer();
			$post_id = $referer ? (int) url_to_postid($referer) : 0;
		}

		$post = $post_id ? get_post($post_id) : null;
		if (!$post || (!is_post_publicly_viewable($post) && !current_user_can('read_post', $post->ID))) {
			return 0;
		}

		return (int) $post->ID;
	}

	/**
	 * Reads a parameter from the URL of the page showing the widget.
	 *
	 * On the first render that is the current request. AJAX requests (pagination, live filter)
	 * go to admin-ajax.php, so efpe-common.js sends the page's query string along as
	 * efpe_page_query; the referrer is the fallback.
	 *
	 * @since 2.5.1
	 *
	 * @param string $name Parameter name.
	 * @return string Sanitized value, '' when absent.
	 */
	private static function page_url_parameter($name)
	{
		// phpcs:disable WordPress.Security.NonceVerification -- Read-only filter value from the page URL; nothing is changed.
		if (!wp_doing_ajax()) {
			return isset($_GET[$name]) && is_scalar($_GET[$name]) ? sanitize_text_field(wp_unslash($_GET[$name])) : '';
		}

		$query_string = '';
		if (isset($_POST['efpe_page_query']) && is_string($_POST['efpe_page_query'])) {
			$query_string = wp_unslash($_POST['efpe_page_query']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Parsed below; the one value used is sanitized.
		} else {
			$referer = wp_get_raw_referer();
			$query_string = $referer ? (string) wp_parse_url($referer, PHP_URL_QUERY) : '';
		}
		// phpcs:enable WordPress.Security.NonceVerification

		$query = array();
		parse_str(ltrim((string) $query_string, '?'), $query);

		return isset($query[$name]) && is_scalar($query[$name]) ? sanitize_text_field($query[$name]) : '';
	}

	/**
	 * Filter posts with date.
	 *
	 * @param array $args The arguments of the query.
	 * @param array $view_options The Array of the Metabox fields.
	 * @return void
	 */
	public static function eventful_for_elementor_filter_by_date(&$args, $view_options, $elementor_settings)
	{
		$view_options       = is_array($view_options) ? $view_options : array();
		$elementor_settings = is_array($elementor_settings) ? $elementor_settings : array();

		$advanced_filters = isset($elementor_settings['eventful_for_elementor_advanced_filter']) && !empty($elementor_settings['eventful_for_elementor_advanced_filter']) ? $elementor_settings['eventful_for_elementor_advanced_filter'] : (isset($view_options['eventful_for_elementor_advanced_filter']) ? $view_options['eventful_for_elementor_advanced_filter'] : array());

		if (is_array($advanced_filters) && in_array('date', $advanced_filters, true)) {
			$_date_type_to_filter = isset($elementor_settings['select_date']) && !empty($elementor_settings['select_date']) ? $elementor_settings['select_date'] : (isset($view_options['select_date']) ? $view_options['select_date'] : '');
			$now                  = new \DateTime('now');
			$today                = $now->format('j'); // A numeric representation of a month without 0.
			$this_month           = $now->format('n'); // A numeric representation of a month without 0.
			$this_year            = $now->format('Y');
			$date_query           = array();
			if ($_date_type_to_filter) {
				switch ($_date_type_to_filter) {
					case 'yesterday':
						$yesterday = gmdate('Y-m-d', strtotime('yesterday'));
						$date      = date_parse($yesterday);

						$date_query = array(
							'year'  => $date['year'],
							'month' => $date['month'],
							'day'   => $date['day'],
						);
						break;

					case 'today_only':
						$date_query = array(
							'year'  => $this_year,
							'month' => $this_month,
							'day'   => $today,
						);
						break;

					case 'today_onwards':
						$yesterday  = gmdate('Y-m-d', strtotime('yesterday'));
						$date_query = array(
							'after' => $yesterday,
						);
						break;

					case 'this_week':
						$date_query = array(
							'year' => $this_year,
							'week' => $now->format('W'),
						);
						break;

					case 'this_month':
						$date_query = array(
							'year'  => $this_year,
							'month' => $this_month,
						);
						break;

					case 'this_year':
						$date_query = array(
							'year' => $this_year,
						);
						break;

					case 'week_ago':
					case 'month_ago':
					case 'year_ago':
						$date_query = array(
							'column' => 'post_date',
							'after'  => sprintf('1 %s ago', str_replace('_ago', '', $_date_type_to_filter)),
						);
						break;

					case 'specific_date':
						$_specific_date = isset($elementor_settings['select_post_specific_date']) && !empty($elementor_settings['select_post_specific_date']) ? $elementor_settings['select_post_specific_date'] : (isset($view_options['select_post_specific_date']) ? $view_options['select_post_specific_date'] : '');
						$specific_date  = date_parse($_specific_date);
						$date_query     = array(
							'year'  => $specific_date['year'],
							'month' => $specific_date['month'],
							'day'   => $specific_date['day'],
						);
						break;

					case 'specific_month':
						$post_published_in_month = isset($elementor_settings['select_specific_month']) && !empty($elementor_settings['select_specific_month']) ? $elementor_settings['select_specific_month'] : (isset($view_options['select_specific_month']) ? $view_options['select_specific_month'] : '');
						$date_query              = array(
							'month' => $post_published_in_month,
						);
						break;

					case 'specific_year':
						$post_published_in_year = isset($elementor_settings['select_post_specific_year']) && !empty($elementor_settings['select_post_specific_year']) ? $elementor_settings['select_post_specific_year'] : (isset($view_options['select_post_specific_year']) ? $view_options['select_post_specific_year'] : '');

						$date_query = array(
							'year' => $post_published_in_year,
						);
						break;

					case 'specific_period':
						$_date_from = isset($elementor_settings['select_post_date_from']) ? $elementor_settings['select_post_date_from'] : (isset($view_options['select_post_date_from']) ? $view_options['select_post_date_from'] : '');
						$_date_to = isset($elementor_settings['select_post_date_to']) ? $elementor_settings['select_post_date_to'] : (isset($view_options['select_post_date_to']) ? $view_options['select_post_date_to'] : '');

						$_date_from    = isset($_date_from) ? $_date_from : $today;
						$_date_to      = isset($_date_to) ? $_date_to : $today;
						$date_from     = date_parse($_date_from);
						$date_to       = date_parse($_date_to);
						if ($date_from && $date_to) {
							$date_query = array(
								'after'     => array(
									'year'  => $date_from['year'],
									'month' => $date_from['month'],
									'day'   => $date_from['day'],
								),
								'before'    => array(
									'year'  => $date_to['year'],
									'month' => $date_to['month'],
									'day'   => $date_to['day'],
								),
								'inclusive' => true,
							);
						}
						break;
				}
				if ($date_query) {
					$args['date_query'] = array($date_query);
				}
			}
		}
	}
}
