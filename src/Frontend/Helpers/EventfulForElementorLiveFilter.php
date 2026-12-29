<?php

namespace ThemeAtelier\EventfulForElementor\Frontend\Helpers;

use ThemeAtelier\EventfulForElementor\Includes\EventSource;

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * The file of live filter.
 *
 * @package Eventful_for_elementor
 * @subpackage Eventful_for_elementor/helper
 *
 * @since 2.0.0
 */

/**
 * Live filter helper method.
 *
 * @since 2.0.0
 */
class EventfulForElementorLiveFilter
{
	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    2.0.0
	 */
	public function __construct()
	{
		add_action('wp_ajax_eventful_for_elementor_live_filter_reset', array($this, 'eventful_for_elementor_live_filter_reset'));
		add_action('wp_ajax_eventful_for_elementor_admin_live_filter_reset', array($this, 'eventful_for_elementor_admin_live_filter_reset'));
		add_action('wp_ajax_nopriv_eventful_for_elementor_live_filter_reset', array($this, 'eventful_for_elementor_live_filter_reset'));
	}
	/**
	 * Live filter markup style.
	 *
	 * @param string $btn_type Filter type.
	 * @param string $taxonomy Current taxonomy to view.
	 * @param string $label filter label.
	 * @param string $all_text all text.
	 * @param string $align alignment.
	 * @param bool   $show_count show hide post count.
	 * @param int    $term term id.
	 * @param string $name term name.
	 * @param int    $p_count term found post.
	 * @param int    $id   post id.
	 * @param string $pre_selected selected.
	 * @param string $pre_checked  checked.
	 * @return array
	 */
	public static function eventful_for_elementor_filter_style($btn_type, $taxonomy, $label, $all_text, $align = 'center', $show_count = false, $term = null, $name = null, $p_count = null, $id = '', $pre_selected = '', $pre_checked = '', $icon_html = '')
	{
		if ($show_count) {
			$post_count_markup = '<span class="efpe-count">(' . esc_html($p_count) . ')</span>';
		} else {
			$post_count_markup = '';
		}
		$is_checked       = $pre_checked;
		$is_selected      = $pre_selected;
		$checked          = $pre_checked;
		$selected         = $pre_selected;
		$filter_url_value = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
		if (!empty($filter_url_value)) {
			$shortcode_id = isset($_GET['sps']) ? sanitize_text_field(wp_unslash($_GET['sps'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			if ($shortcode_id == $id) {
				$filter_url_value = isset($_GET["tx_$taxonomy"]) ? sanitize_text_field(wp_unslash($_GET["tx_$taxonomy"])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if (!empty($filter_url_value)) {
					if (strpos($filter_url_value, ',') !== false) {
						$filter_url_value = explode(',', $filter_url_value);
					}
					if (is_array($filter_url_value)) {
						if (in_array($term, $filter_url_value)) {
							$is_checked  = 'checked';
							$is_selected = 'selected';
						} else {
							$is_checked  = $pre_checked;
							$is_selected = $pre_selected;
						}
					} else {
						if ($filter_url_value == $term) {
							$is_checked  = 'checked';
							$is_selected = 'selected';
						} else {
							$is_checked  = $pre_checked;
							$is_selected = $pre_selected;
						}
					}
				}
			}
		}

		$checked  = $pre_checked;
		$selected = $pre_selected;

		if ('fl_checkbox' === $btn_type) {
			$all_label  = !empty($all_text) ? esc_html($all_text) : '';
			$all_button = !empty($all_text) ? '<div class="fl_checkbox"><label><input checked type="checkbox" name="' . esc_attr($taxonomy) . '" data-taxonomy="' . esc_attr($taxonomy) . '"value="all">' . $all_label . '</label></div>' : '';

			$first_item = '<form class="efpe-filter-by-checkbox efpe-bar" data-taxonomy="' . esc_attr($taxonomy) . '" style="display: flex; flex-wrap: wrap; justify-content:' . esc_attr($align) . ';">' .
				(! empty($label) ? '<p>' . esc_html($label) . '</p>' : '');
			$push_item  = '<div class="fl_checkbox"><label><input ' . $is_checked . ' name="' . esc_attr($taxonomy) . '" type="checkbox" ' . $checked . ' data-taxonomy="' . esc_attr($taxonomy) . '" value="' . esc_attr($term) . '">' . esc_html($name) . $post_count_markup . '</span></label></div>';
		} elseif ('fl_radio' === $btn_type) {
			$all_label  = !empty($all_text) ? esc_html($all_text) : '';
			$all_button = !empty($all_text) ? '<div class="fl_radio"><label><input checked type="radio" name="' . esc_attr($taxonomy) . '" data-taxonomy="' . esc_attr($taxonomy) . '"value="all">' . $all_label . '</label></div>' : '';
			$first_item = '<form class="efpe-filter-by efpe-bar" style="display: flex; flex-wrap: wrap; justify-content:' . esc_attr($align) . ';">' .
				(! empty($label) ? '<p>' . esc_html($label) . '</p>' : '') .
				$all_button;
			$push_item  = '<div class="fl_radio"><label><input ' . $is_checked . ' name="' . esc_attr($taxonomy) . '" type="radio" ' . $checked . ' data-taxonomy="' . esc_attr($taxonomy) . '" value="' . esc_attr($term) . '">' . esc_html($name) . $post_count_markup . '</span></label></div>';
		} elseif ('fl_btn' === $btn_type) {
			$all_label  = !empty($all_text) ? '<div>' . $icon_html . esc_html($all_text) . '</div>' : '';
			$all_button = !empty($all_text) ? '<div class="fl_radio"><label><input checked type="radio" name="' . esc_attr($taxonomy) . '" data-taxonomy="' . esc_attr($taxonomy) . '" value="all">' . $all_label . '</label></div>' : '';

			$first_item =
				'<form class="efpe-filter-by efpe-bar fl_button filter-' . esc_attr($taxonomy) . '" style="display: flex; flex-wrap: wrap; justify-content:' . esc_attr($align) . ';">' .
				(! empty($label) ? '<p>' . esc_html($label) . '</p>' : '') .
				$all_button;
			$push_item  = '<div class="fl_radio"><label><input ' . $is_checked . ' name="' . esc_attr($taxonomy) . '" type="radio" ' . $checked . ' data-taxonomy="' . esc_attr($taxonomy) . '" value="' . esc_attr($term) . '"><div>' . esc_html($name) . $post_count_markup . '</div></label></div>';
		} else {
			$all_label  = !empty($all_text) ? esc_html($all_text) : '';
			$all_button = !empty($all_text) ? '<option value="all"  data-taxonomy="' . esc_attr($taxonomy) . '">' . $all_label . '</option>' : '';

			// The select is named by its visible label, or by an aria-label when there is none.
			$select_id  = wp_unique_id('efpe-filter-' . ('' !== (string) $id ? sanitize_html_class($id) . '-' : ''));
			$first_item = '<form class="efpe-filter-by efpe-bar" style="display: flex; flex-wrap: wrap; justify-content:' . esc_attr($align) . ';">' .
				(! empty($label) ? '<label class="efpe-label" for="' . esc_attr($select_id) . '">' . esc_html($label) . '</label>' : '') .
				('' !== $icon_html ? '<div class="efpe_select_area">' . $icon_html : '') .
				'<select id="' . esc_attr($select_id) . '"' . (empty($label) ? ' aria-label="' . esc_attr(self::filter_select_name($taxonomy)) . '"' : '') . '>' . $all_button;
			// Options hold text only, so the count is plain text (a <span> is dropped by the browser).
			$push_item  = '<option data-taxonomy="' . esc_attr($taxonomy) . '" ' . $selected . ' ' . $is_selected . ' value="' . esc_attr($term) . '">' . esc_html($name) . ($show_count ? ' (' . esc_html($p_count) . ')' : '') . '</option>';
		}
		$filter_output = array(
			'first_item' => $first_item,
			'push_item'  => $push_item,
		);
		return $filter_output;
	}
	/**
	 * Multi dimensional to flatten array.
	 *
	 * @param array $array input array.
	 * @return array
	 */
	public static function eventful_for_elementor_filter_icon_html($tax_type, $btn_style)
	{
		if (!in_array($btn_style, array('fl_btn', 'fl_dropdown'), true) || empty($tax_type['ajax_filter_icon']) || !is_array($tax_type['ajax_filter_icon'])) {
			return '';
		}
		return EventfulForElementorFunctions::eventful_for_elementor_icon_html($tax_type['ajax_filter_icon']);
	}

	/**
	 * Multi dimensional to flatten array.
	 *
	 * @param array $array input array.
	 * @return array
	 */
	public static function array_flatten($array)
	{
		if (!is_array($array)) {
			return false;
		}
		$result = array();
		foreach ($array as $key => $value) {
			if (is_array($value)) {
				$result = array_merge($result, self::array_flatten($value));
			} else {
				$result[$key] = $value;
			}
		}
		return $result;
	}
	/**
	 * Term id list after ajax filter.
	 *
	 * @param object $efpe_query Event query array.
	 * @param object $taxonomies select Taxonomies.
	 * @return Array
	 */
	public static function eventful_for_elementor_all_other_taxonomy_term($efpe_query, $taxonomies)
	{
		$post_ids         = $efpe_query;
		$y                = 0;
		$final_term_list  = array();
		$taxonomies_count = count($taxonomies);
		while ($y < $taxonomies_count) {
			$term_list = array();
			foreach ($post_ids as $key => $id) {
				$ct_term = wp_get_post_terms($id, $taxonomies[$y], array('fields' => 'ids'));
				if (is_array($ct_term) && !empty($ct_term)) {
					array_push($term_list, $ct_term);
				}
			}
			$term_list                            = array_unique(self::array_flatten($term_list));
			$final_term_list[$taxonomies[$y]] = $term_list;
			$y++;
		}
		return $final_term_list;
	}

	/**
	 * All terms form the query
	 *
	 * @param  array  $efpe_query query arg.
	 * @param  string $taxonomy taxonomy.
	 * @return array
	 */
	public static function eventful_for_elementor_all_taxonomy_terms_form_the_query($efpe_query, $taxonomy)
	{
		$post_ids  = $efpe_query;
		$term_list = array();
		foreach ($post_ids as $key => $id) {
			$ct_term = wp_get_post_terms($id, $taxonomy, array('fields' => 'ids'));
			if (is_array($ct_term) && !empty($ct_term)) {
				array_push($term_list, $ct_term);
			}
		}
		return array_unique(self::array_flatten($term_list));
	}
	/**
	 * Live Filter reset after ajax request.
	 */
	public static function eventful_for_elementor_live_filter_reset()
	{
		if (isset($_POST['nonce']) && !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'ta_eventful_for_elementor_nonce')) {
			return false;
		}
		$efpe_gl_id          = isset($_POST['id']) ? absint($_POST['id']) : '';
		// Initialize sanitized settings
		$efpe_settings = isset($_POST['eventful_for_elementor_settings']) ? wp_unslash($_POST['eventful_for_elementor_settings']) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Array of widget settings; each value is escaped where it is rendered.
		$efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
		// Every widget request carries its settings; without them there is nothing to render.
		if (empty($efpe_settings['layout_preset'])) {
			wp_send_json_error(array('message' => esc_html__('Missing widget settings.', 'eventful-for-elementor')), 400);
		}
		$event_per_page       = isset($_POST['post_per_page']) ? sanitize_text_field(wp_unslash($_POST['post_per_page'])) : '';
		$efpe_event_limit     = isset($_POST['eventful_for_elementor_post_limit']) ? sanitize_text_field(wp_unslash($_POST['eventful_for_elementor_post_limit'])) : '';
		$author_id           = isset($_POST['author_id']) ? sanitize_text_field(wp_unslash($_POST['author_id'])) : '';
		$keyword             = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
		$orderby             = isset($_POST['orderby']) ? sanitize_text_field(wp_unslash($_POST['orderby'])) : '';
		$order               = isset($_POST['order']) ? sanitize_text_field(wp_unslash($_POST['order'])) : '';
		$taxonomy            = isset($_POST['taxonomy']) ? sanitize_text_field(wp_unslash($_POST['taxonomy'])) : '';
		$term_id             = isset($_POST['term_id']) ? sanitize_text_field(wp_unslash($_POST['term_id'])) : '';
		$efpe_lang           = isset($_POST['lang']) ? sanitize_text_field(wp_unslash($_POST['lang'])) : '';
		$last_filter         = isset($_POST['last_filter']) ? sanitize_text_field(wp_unslash($_POST['last_filter'])) : '';
		$paged               = isset($_POST['page']) ? sanitize_text_field(wp_unslash($_POST['page'])) : '';
		$custom_fields_array = isset($_POST['custom_fields_array']) ? map_deep(wp_unslash($_POST['custom_fields_array']), 'sanitize_text_field') : '';
		$selected_term_list  = isset($_POST['term_list']) ? map_deep(wp_unslash($_POST['term_list']), 'sanitize_text_field') : '';

		$view_options                 = get_post_meta($efpe_gl_id, 'ta_eventful_for_elementor_view_options', true);
		$query_args                   = EventfulForElementorQueryinside::get_filtered_content($view_options, $efpe_gl_id, $layout_preset = 'default', $event_per_page, $efpe_event_limit, $efpe_settings);
		$event_limit                   = isset($efpe_event_limit) && !empty($efpe_event_limit) ? $efpe_event_limit : 10000;
		$query_args['posts_per_page'] = $event_limit;
		$query_post_ids               = wp_list_pluck(EventSource::query($query_args), 'ID');
		$relation                     = isset($efpe_settings['taxonomy_relation']) ? $efpe_settings['taxonomy_relation'] : 'AND';
		$is_term_intersect            = true;
		if ('AND' !== $relation) {
			$is_term_intersect = false;
		}
		$query_args = EventfulForElementorFunctions::modify_query_params($query_args, $keyword, $author_id, $custom_fields_array, $orderby, $order, $selected_term_list, $relation, $query_post_ids, $efpe_lang);
		$efpe_query  = array();
		self::eventful_for_elementor_live_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args, $efpe_gl_id, $is_term_intersect, $selected_term_list, $last_filter);
		self::eventful_for_elementor_author_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args, $author_id);

		wp_die();
	}

	/**
	 * Render live-filter bars for the new `filter_options_group` repeater shape.
	 *
	 * Supports: category, event_tag, venue, organizer, event_type_time,
	 * event_timeframe, event_month.
	 */
	public static function eventful_for_elementor_render_filter_group($filter_options_group, $query_args, $id, $is_term_intersect, $selected_term_list, $last_filter, $efpe_settings, $view_options)
	{
		$relation = isset($efpe_settings['taxonomy_relation']) ? $efpe_settings['taxonomy_relation'] : (isset($view_options['taxonomy_relation']) ? $view_options['taxonomy_relation'] : 'AND');

		// Follow eventful's contract: $query_args arrives with the right
		// posts_per_page for the context — event_per_page on the default render
		// (so counts reflect the visible page), event_limit on the AJAX click
		// (so counts reflect the filterable pool). Don't override here.

		$timeframe_labels = array(
			'yesterday'        => esc_html__('Yesterday', 'eventful-for-elementor'),
			'today_only'       => esc_html__('Today', 'eventful-for-elementor'),
			'today_onwards'    => esc_html__('Today and Onwards', 'eventful-for-elementor'),
			'this_week'        => esc_html__('This Week', 'eventful-for-elementor'),
			'next_week'        => esc_html__('Next Week', 'eventful-for-elementor'),
			'upcoming_weekend' => esc_html__('Upcoming Weekend', 'eventful-for-elementor'),
			'this_month'       => esc_html__('This Month', 'eventful-for-elementor'),
			'next_month'       => esc_html__('Next Month', 'eventful-for-elementor'),
			'this_year'        => esc_html__('This Year', 'eventful-for-elementor'),
			'week_ago'         => esc_html__('Last Week', 'eventful-for-elementor'),
			'month_ago'        => esc_html__('Last Month', 'eventful-for-elementor'),
			'year_ago'         => esc_html__('Last Year', 'eventful-for-elementor'),
		);
		$month_labels = array(
			'january'   => esc_html__('January', 'eventful-for-elementor'),
			'february'  => esc_html__('February', 'eventful-for-elementor'),
			'march'     => esc_html__('March', 'eventful-for-elementor'),
			'april'     => esc_html__('April', 'eventful-for-elementor'),
			'may'       => esc_html__('May', 'eventful-for-elementor'),
			'june'      => esc_html__('June', 'eventful-for-elementor'),
			'july'      => esc_html__('July', 'eventful-for-elementor'),
			'august'    => esc_html__('August', 'eventful-for-elementor'),
			'september' => esc_html__('September', 'eventful-for-elementor'),
			'october'   => esc_html__('October', 'eventful-for-elementor'),
			'november'  => esc_html__('November', 'eventful-for-elementor'),
			'december'  => esc_html__('December', 'eventful-for-elementor'),
		);
		$event_type_labels = array(
			'upcoming' => esc_html__('Upcoming', 'eventful-for-elementor'),
			'past'     => esc_html__('Past', 'eventful-for-elementor'),
		);

		$output       = '';
		$index        = 0;

		foreach ($filter_options_group as $tax_type) {
			$show_live = isset($tax_type['add_filter_option_event']) && 'yes' === $tax_type['add_filter_option_event'];
			if (!$show_live) {
				$index++;
				continue;
			}

			$filter_option = isset($tax_type['filter_option']) ? $tax_type['filter_option'] : '';
			$btn_style     = isset($tax_type['ajax_filter_style']) ? $tax_type['ajax_filter_style'] : 'fl_btn';
			$label_raw     = isset($tax_type['ajax_filter_label']) ? $tax_type['ajax_filter_label'] : '';
			$all_text      = isset($tax_type['ajax_rename_all_text']) ? $tax_type['ajax_rename_all_text'] : '';
			$hide_empty    = isset($tax_type['ajax_hide_empty']) && 'yes' === $tax_type['ajax_hide_empty'];
			$show_count    = isset($tax_type['ajax_show_count']) && 'yes' === $tax_type['ajax_show_count'];
			$align         = isset($tax_type['eventful_live_filter_align']) ? $tax_type['eventful_live_filter_align'] : 'center';
			$icon_html     = self::eventful_for_elementor_filter_icon_html($tax_type, $btn_style);

			$taxonomy_key   = '';
			$selected_terms = array();
			$entries        = array();

			if ('category' === $filter_option) {
				$taxonomy_key   = EventSource::id('CATEGORY');
				$selected_terms = isset($tax_type['eventful_select_categories']) ? (array) EventSource::saved_ids((array) $tax_type['eventful_select_categories'], 'category') : array();
				$all_terms      = get_terms(array('taxonomy' => $taxonomy_key, 'hide_empty' => false));
				if (!is_wp_error($all_terms)) {
					foreach ($all_terms as $term) {
						if (!empty($selected_terms) && !in_array($term->term_id, $selected_terms)) {
							continue;
						}
						$entries[] = array(
							'value' => $term->term_id,
							'name'  => $term->name,
							'count' => self::eventful_for_elementor_count_taxonomy_posts($query_args, $taxonomy_key, $term->term_id),
						);
					}
				}
			} elseif ('event_tag' === $filter_option) {
				$taxonomy_key   = 'post_tag';
				$selected_terms = isset($tax_type['eventful_select_tags']) ? (array) $tax_type['eventful_select_tags'] : array();
				$all_terms      = get_terms(array('taxonomy' => $taxonomy_key, 'hide_empty' => false));
				if (!is_wp_error($all_terms)) {
					foreach ($all_terms as $term) {
						if (!empty($selected_terms) && !in_array($term->term_id, $selected_terms)) {
							continue;
						}
						$entries[] = array(
							'value' => $term->term_id,
							'name'  => $term->name,
							'count' => self::eventful_for_elementor_count_taxonomy_posts($query_args, $taxonomy_key, $term->term_id),
						);
					}
				}
			} else {
				$index++;
				continue;
			}

			if (empty($entries) || empty($taxonomy_key)) {
				$index++;
				continue;
			}

			$label  = !empty($label_raw) ? $label_raw : '';
			$bar    = self::eventful_for_elementor_filter_style($btn_style, $taxonomy_key, $label, $all_text, $align, false, null, null, null, '', '', '', $icon_html);
			$pieces = array($bar['first_item']);

			foreach ($entries as $entry) {
				$value      = $entry['value'];
				$name       = $entry['name'];
				$post_count = (int) $entry['count'];

				if ($hide_empty && $post_count < 1) {
					continue;
				}

				$selected = '';
				$checked  = '';
				if (!empty($selected_term_list) && is_array($selected_term_list)) {
					foreach ($selected_term_list as $sel) {
						$sel_tax   = isset($sel['taxonomy']) ? $sel['taxonomy'] : '';
						$sel_terms = isset($sel['term_id']) ? $sel['term_id'] : '';
						$sel_arr   = is_array($sel_terms) ? $sel_terms : (strpos($sel_terms, ',') !== false ? explode(',', $sel_terms) : array($sel_terms));
						if ($sel_tax === $taxonomy_key && in_array($value, $sel_arr)) {
							$selected = 'selected';
							$checked  = 'checked';
							break;
						}
					}
				}

				$push = self::eventful_for_elementor_filter_style(
					$btn_style,
					$taxonomy_key,
					$label,
					$all_text,
					$align,
					$show_count,
					$value,
					$name,
					$post_count,
					$id,
					$selected,
					$checked
				);
				$pieces[] = $push['push_item'];
			}

			// If "All" was suppressed, pre-select the first item.
			if (!$all_text && count($pieces) > 1) {
				$pieces[1] = preg_replace('/ type=/i', ' selected checked type=', $pieces[1]);
			}

			// Close dropdown <select>.
			if ('fl_dropdown' === $btn_style) {
				$pieces[] = '</select>';
			}
			$pieces[] = '</form>';

			$output .= force_balance_tags(implode('', $pieces));
			$index++;
		}

		echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every value in the filter markup is escaped where it is built.
	}

	/**
	 * Count posts matching the current query that also have a given meta key/value.
	 */
	public static function eventful_for_elementor_count_meta_posts($query_args, $meta_key, $meta_value)
	{
		$base_query = self::eventful_for_elementor_base_count_query($query_args, '', $meta_key);
		$base_ids   = wp_list_pluck(EventSource::query($base_query), 'ID');
		if (!is_array($base_ids) || empty($base_ids)) {
			return 0;
		}
		$count_query = array(
			'post_type'      => isset($base_query['post_type']) ? $base_query['post_type'] : 'tribe_events',
			'post__in'       => $base_ids,
			'posts_per_page' => -1,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
				array(
					'key'     => $meta_key,
					'value'   => $meta_value,
					'compare' => '=',
				),
			),
		);
		$results = EventSource::query($count_query);
		return is_array($results) ? count($results) : 0;
	}

	/**
	 * Build a counting base query that mirrors the widget's actual visible set
	 * (so counts respect event_type, hide_free_events, limit, etc.) but with
	 * the facet's own constraint removed so per-term counts don't collapse to
	 * 0 when the user has clicked another value of the same facet.
	 */
	public static function eventful_for_elementor_base_count_query($query_args, $taxonomy = '', $meta_key = '')
	{
		$base = is_array($query_args) ? $query_args : array();

		if ($taxonomy && isset($base['tax_query']) && is_array($base['tax_query'])) {
			foreach ($base['tax_query'] as $k => $clause) {
				if (is_array($clause) && isset($clause['taxonomy']) && EventSource::translate($clause['taxonomy']) === EventSource::translate($taxonomy)) {
					unset($base['tax_query'][$k]);
				}
			}
			if (count($base['tax_query']) <= 1) {
				unset($base['tax_query']['relation']);
			}
		}

		if ($meta_key && isset($base['meta_query']) && is_array($base['meta_query'])) {
			foreach ($base['meta_query'] as $k => $clause) {
				if (is_array($clause) && isset($clause['key']) && EventSource::translate($clause['key']) === EventSource::translate($meta_key)) {
					unset($base['meta_query'][$k]);
				}
			}
		}

		return $base;
	}

	/**
	 * Count posts matching the current widget query AND a given taxonomy term.
	 * Intersects with the pre-filtered widget query so counts respect limit,
	 * exclusions, event_type, hide_free_events, etc.
	 */
	public static function eventful_for_elementor_count_taxonomy_posts($query_args, $taxonomy, $term_id)
	{
		$base_query = self::eventful_for_elementor_base_count_query($query_args, $taxonomy, '');
		$base_ids   = wp_list_pluck(EventSource::query($base_query), 'ID');
		if (!is_array($base_ids) || empty($base_ids)) {
			return 0;
		}
		$term_query = array(
			'post_type'      => isset($base_query['post_type']) ? $base_query['post_type'] : 'tribe_events',
			'post__in'       => $base_ids,
			'posts_per_page' => -1,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
				array(
					'taxonomy'         => $taxonomy,
					'field'            => 'term_id',
					'terms'            => $term_id,
					'include_children' => false,
				),
			),
		);
		$results = EventSource::query($term_query);
		return is_array($results) ? count($results) : 0;
	}

	/**
	 * Count posts matching the current query under a virtual filter key
	 * (event_type_time / event_timeframe / event_month value).
	 */
	public static function eventful_for_elementor_count_virtual_posts($query_args, $value)
	{
		// Reuse the QueryInside meta-condition shape via a tiny inline mapping.
		$now   = new \DateTime('now');
		$today = $now->format('Y-m-d');
		$year  = $now->format('Y');
		$month = $now->format('m');
		$condition = null;
		switch ($value) {
			case 'upcoming':
				$condition = array('key' => '_EventStartDate', 'value' => current_time('Y-m-d H:i:s'), 'compare' => '>=', 'type' => 'DATETIME');
				break;
			case 'past':
				$condition = array('key' => '_EventStartDate', 'value' => current_time('Y-m-d H:i:s'), 'compare' => '<', 'type' => 'DATETIME');
				break;
			case 'yesterday':
				$y = (new \DateTime('yesterday'))->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($y, $y));
				break;
			case 'today_only':
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($today, $today));
				break;
			case 'today_onwards':
				$condition = array('key' => '_EventStartDate', 'compare' => '>=', 'type' => 'DATETIME', 'value' => current_time('Y-m-d H:i:s'));
				break;
			case 'this_week':
				$s = (clone $now)->modify('monday this week')->format('Y-m-d');
				$e = (clone $now)->modify('sunday this week')->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $e));
				break;
			case 'next_week':
				$s = (clone $now)->modify('monday next week')->format('Y-m-d');
				$e = (clone $now)->modify('sunday next week')->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $e));
				break;
			case 'upcoming_weekend':
				$s = (clone $now)->modify('saturday this week')->format('Y-m-d');
				$e = (clone $now)->modify('sunday this week')->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $e));
				break;
			case 'this_month':
				$s = $year . '-' . $month . '-01';
				$e = (new \DateTime($s))->modify('last day of this month')->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $e));
				break;
			case 'next_month':
				$s = (new \DateTime('first day of next month'))->format('Y-m-d');
				$e = (new \DateTime('last day of next month'))->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $e));
				break;
			case 'this_year':
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($year . '-01-01', $year . '-12-31'));
				break;
			case 'week_ago':
				$s = (clone $now)->modify('-1 week')->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $today));
				break;
			case 'month_ago':
				$s = (clone $now)->modify('-1 month')->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $today));
				break;
			case 'year_ago':
				$s = (clone $now)->modify('-1 year')->format('Y-m-d');
				$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $today));
				break;
			case 'january':
			case 'february':
			case 'march':
			case 'april':
			case 'may':
			case 'june':
			case 'july':
			case 'august':
			case 'september':
			case 'october':
			case 'november':
			case 'december':
				$mn = gmdate('m', strtotime('1 ' . $value . ' 1000'));
				$condition = array('key' => '_EventStartDate', 'value' => '-' . $mn . '-', 'compare' => 'LIKE');
				break;
		}
		if (!$condition) {
			return 0;
		}
		// Virtual filters all key off _EventStartDate, so strip prior _EventStartDate
		// meta clauses from the base so per-bucket counts don't collapse to 0.
		$base_query = self::eventful_for_elementor_base_count_query($query_args, '', '_EventStartDate');
		$base_ids   = wp_list_pluck(EventSource::query($base_query), 'ID');
		if (!is_array($base_ids) || empty($base_ids)) {
			return 0;
		}
		$count_query = array(
			'post_type'      => isset($base_query['post_type']) ? $base_query['post_type'] : 'tribe_events',
			'post__in'       => $base_ids,
			'posts_per_page' => -1,
			'meta_query'     => array($condition), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
		);
		$results = EventSource::query($count_query);
		return is_array($results) ? count($results) : 0;
	}

	/**
	 * Taxonomy Filter.
	 *
	 * @param array  $view_options options array.
	 * @param  array  $query_args  query array.
	 * @param  string $id shortcode id.
	 * @param  bool   $is_term_intersect is_ajax.
	 * @param  array  $selected_term_list selected term list.
	 * @param  string $last_filter last filter.
	 * @return void
	 */
	public static function eventful_for_elementor_live_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args = '', $id = '', $is_term_intersect = true, $selected_term_list = array(), $last_filter = '')
	{
		$view_options                        = is_array($view_options) ? $view_options : array();
		$efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
		// Drop any advanced-filter row that targets a Pro-only filter type.
		$view_options  = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($view_options);
		$efpe_settings = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($efpe_settings);
		$adv_enable_settings = isset($efpe_settings['eventful_for_elementor_advanced_filter_enable']) ? $efpe_settings['eventful_for_elementor_advanced_filter_enable'] : null;
		$adv_enable_view     = isset($view_options['eventful_for_elementor_advanced_filter_enable']) ? $view_options['eventful_for_elementor_advanced_filter_enable'] : 'yes';
		$advanced_enable     = (null !== $adv_enable_settings) ? $adv_enable_settings : $adv_enable_view;

		$event_limit                  = isset($efpe_event_limit) && !empty($efpe_event_limit) ? $efpe_event_limit : (isset($view_options['eventful_for_elementor_post_limit']) ? $view_options['eventful_for_elementor_post_limit'] : 100);
		$query_args                   = is_array($query_args) ? $query_args : array();
		$query_args['posts_per_page'] = $event_limit;

		// Anchor count queries to the exact pool of events that will be displayed.
		// Without post__in, base_count_query() (which removes one facet constraint) can
		// return different events than the actual display pool when non-matching events
		// precede matching ones in sort order, causing counts to be wrong.
		// In the AJAX path this is already handled by modify_query_params(); this covers
		// the initial PHP render path where post__in has not yet been set.
		if (empty($query_args['post__in'])) {
			$pool_ids = wp_list_pluck(EventSource::query($query_args), 'ID');
			if (!empty($pool_ids)) {
				$query_args['post__in'] = $pool_ids;
			}
		}

		if ('yes' === $advanced_enable) {
			$filter_options_group = isset($efpe_settings['filter_options_group']) && !empty($efpe_settings['filter_options_group']) ? $efpe_settings['filter_options_group'] : (isset($view_options['filter_options_group']) ? $view_options['filter_options_group'] : array());
			if (!empty($filter_options_group)) {
				self::eventful_for_elementor_render_filter_group($filter_options_group, $query_args, $id, $is_term_intersect, $selected_term_list, $last_filter, $efpe_settings, $view_options);
			}
		}

		// Legacy taxonomy_options path retained for backward compatibility.
		$filter_by = isset($efpe_settings['eventful_for_elementor_advanced_filter']) ? $efpe_settings['eventful_for_elementor_advanced_filter'] : (isset($view_options['eventful_for_elementor_advanced_filter']) ? $view_options['eventful_for_elementor_advanced_filter'] : array());
		if (is_array($filter_by) && in_array('taxonomy', $filter_by, true)) {
			$taxonomy_types = isset($efpe_settings['taxonomy_options']) && !empty($efpe_settings['taxonomy_options']) ? $efpe_settings['taxonomy_options'] : (isset($view_options['taxonomy_options']) ? $view_options['taxonomy_options'] : array());

			$relation       = isset($efpe_settings['taxonomy_relation']) ? $efpe_settings['taxonomy_relation'] : $view_options['taxonomy_relation'];
			if (!empty($taxonomy_types)) {
				$output         = '';
				$newterm_array  = array();
				$index          = 0;
				$taxonomies     = array();
				$taxonomy_count = count($taxonomy_types);

				while ($index < $taxonomy_count) {
					$add_filter = isset($taxonomy_types[$index]['add_filter_post']) ? $taxonomy_types[$index]['add_filter_post'] : '';

					if ($add_filter) {
						$taxonomy        = isset($taxonomy_types[$index]['select_taxonomy']) ? EventSource::translate($taxonomy_types[$index]['select_taxonomy']) : '';
						$all_terms = get_terms($taxonomy);
						$all_term_ids = wp_list_pluck($all_terms, 'term_id');
						$terms           = isset($taxonomy_types[$index]['eventful_for_elementor_select_terms']) ? $taxonomy_types[$index]['eventful_for_elementor_select_terms'] : $all_term_ids;
						if (EventSource::id('CATEGORY') === $taxonomy) {
							$terms = EventSource::saved_ids($terms, 'category');
						}
						$all_post_ids    = wp_list_pluck(EventSource::query($query_args), 'ID');
						$event_limit      = count($all_post_ids);
						$url_last_filter = isset($_GET['slf']) ? sanitize_text_field(wp_unslash($_GET['slf'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.

						if (!empty($selected_term_list) && is_array($selected_term_list)) {
							if ($last_filter == $taxonomy && 'AND' === $relation) {
								$new_query = $query_args;
								$tax_query = isset($new_query['tax_query']) ? $new_query['tax_query'] : array();
								if (!empty($tax_query)) {
									foreach ($tax_query as $key => $value) {
										if (is_array($value)) {
											if ($value['taxonomy'] == $taxonomy) {
												unset($tax_query[$key]);
											}
										}
									}
									$new_query['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
									$all_post_ids           = wp_list_pluck(EventSource::query($new_query), 'ID');
									$event_limit             = count($all_post_ids);
								}
							}
						} elseif ($url_last_filter == $taxonomy && 'AND' === $relation) {
							$new_query = $query_args;
							$tax_query = isset($new_query['tax_query']) ? $new_query['tax_query'] : array();
							if (!empty($tax_query)) {
								foreach ($tax_query as $key => $value) {
									if (is_array($value)) {
										if ($value['taxonomy'] == $taxonomy) {
											unset($tax_query[$key]);
										}
									}
								}
								$new_query['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
								$all_post_ids           = wp_list_pluck(EventSource::query($new_query), 'ID');
								$event_limit             = count($all_post_ids);
							}
						}

						$filter_options = isset($taxonomy_types[$index]['ajax_filter_options']) ? $taxonomy_types[$index]['ajax_filter_options'] : '';
						$all_text       = isset($taxonomy_types[$index]['ajax_rename_all_text']) && !empty($taxonomy_types[$index]['ajax_rename_all_text']) ? $taxonomy_types[$index]['ajax_rename_all_text'] : '';
						if ($is_term_intersect) {
							$new_terms = self::eventful_for_elementor_all_taxonomy_terms_form_the_query($all_post_ids, $taxonomy);
							$terms     = is_array($terms) ? $terms : array($terms);
							$terms     = array_intersect($terms, $new_terms);
						}

						$btn_style          = isset($taxonomy_types[$index]['ajax_filter_style']) ? $taxonomy_types[$index]['ajax_filter_style'] : 'fl_dropdown';
						$hide_taxonomy_name = isset($taxonomy_types[$index]['hide_taxonomy_name']) ? $taxonomy_types[$index]['hide_taxonomy_name'] : false;
						$show_taxonomy      = !$hide_taxonomy_name ? $taxonomy : '';
						$label              = isset($taxonomy_types[$index]['ajax_filter_label']) && !empty($taxonomy_types[$index]['ajax_filter_label']) ? $taxonomy_types[$index]['ajax_filter_label'] : $show_taxonomy;

						$hide_empty = isset($taxonomy_types[$index]['ajax_hide_empty']) ? $taxonomy_types[$index]['ajax_hide_empty'] : '';
						$show_count = isset($taxonomy_types[$index]['ajax_show_count']) ? $taxonomy_types[$index]['ajax_show_count'] : '';

						$efpe_live_filter_align = isset($taxonomy_types[$index]['eventful_for_elementor_live_filter_align']) ? $taxonomy_types[$index]['eventful_for_elementor_live_filter_align'] : 'center';
						if ($add_filter && !empty($terms) && !empty($taxonomy)) {
							$filter_item             = self::eventful_for_elementor_filter_style($btn_style, $taxonomy, $label, $all_text, $efpe_live_filter_align);
							$newterm_array[$index] = array($filter_item['first_item']);
							foreach ($terms as $term) {
								$selected = '';
								$checked  = '';
								if (!empty($selected_term_list) && is_array($selected_term_list)) {
									foreach ($selected_term_list as $key => $tax_type) {
										$cr_taxonomy = $tax_type['taxonomy'];
										$cr_terms    = $tax_type['term_id'];
										if (strpos($cr_terms, ',') !== false) {
											$cr_terms = explode(',', $cr_terms);
										} else {
											$cr_terms = array($cr_terms);
										}
										if ($cr_taxonomy == $taxonomy && in_array($term, $cr_terms)) {
											$selected = 'selected';
											$checked  = 'checked';
											break;
										}
									}
								}
								$p_term = get_term($term, $taxonomy);
								if (!is_wp_error($p_term) && !empty($p_term)) {
									$term_post_count = $p_term->count;
									$term_post_count = $term_post_count > $event_limit ? $event_limit : $term_post_count;
									if ($show_count && 'AND' == $relation) {
										$count_query              = $query_args;
										$count_query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
											array(
												'taxonomy' => $taxonomy,
												'field'    => 'term_id',
												'terms'    => $term,
											),
										);
										$count_post_posts         = wp_list_pluck(EventSource::query($count_query), 'ID');
										$term_post_count          = count(array_intersect($count_post_posts, $all_post_ids));
									}

									if (!$hide_empty) {
										$push_item = self::eventful_for_elementor_filter_style($btn_style, $taxonomy, $label, $all_text, $efpe_live_filter_align, $show_count, $term, $p_term->name, $term_post_count, $id, $selected, $checked)['push_item'];
										array_push($newterm_array[$index], $push_item);
									} elseif ($hide_empty && $term_post_count > 0) {
										$push_item = self::eventful_for_elementor_filter_style($btn_style, $taxonomy, $label, $all_text, $efpe_live_filter_align, $show_count, $term, $p_term->name, $term_post_count, $id, $selected, $checked)['push_item'];
										array_push($newterm_array[$index], $push_item);
									}
								}
							}
							if (!$all_text) {
								$newterm_array[$index][1] = preg_replace('/ type=/i', ' selected checked type=', $newterm_array[$index][1]);
							}
							$tax_html = implode('', $newterm_array[$index]);
							$output   = $output . force_balance_tags($tax_html);
						}
					}
					$index++;
				}
				echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every value in the filter markup is escaped where it is built.
			}
		}
	}

	/**
	 * Live Filter reset after ajax request.
	 */
	public static function eventful_for_elementor_admin_live_filter_reset()
	{
		if (isset($_POST['nonce']) && !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'ta_eventful_for_elementor_nonce')) {
			return false;
		}
		$efpe_gl_id           = isset($_POST['id']) ? absint($_POST['id']) : '';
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
		$efpe_lang            = isset($_POST['lang']) ? sanitize_text_field(wp_unslash($_POST['lang'])) : '';
		$term_id             = isset($_POST['term_id']) ? sanitize_text_field(wp_unslash($_POST['term_id'])) : '';
		$last_filter         = isset($_POST['last_filter']) ? sanitize_text_field(wp_unslash($_POST['last_filter'])) : '';
		$paged               = isset($_POST['page']) ? sanitize_text_field(wp_unslash($_POST['page'])) : '';
		$custom_fields_array = isset($_POST['custom_fields_array']) ? map_deep(wp_unslash($_POST['custom_fields_array']), 'sanitize_text_field') : '';
		$selected_term_list  = isset($_POST['term_list']) ? map_deep(wp_unslash($_POST['term_list']), 'sanitize_text_field') : '';
		$settings            = array();
		parse_str(isset($_POST['data']) ? wp_unslash($_POST['data']) : '', $settings); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- URL-encoded form string; sanitize_text_field() would strip its %XX escapes. Values are escaped where used.
		$layout                       = $settings['ta_eventful_for_elementor_layouts'];
		$layout_preset                = isset($layout['eventful_for_elementor_layout_preset']) ? $layout['eventful_for_elementor_layout_preset'] : '';
		$view_options                 = $settings['ta_eventful_for_elementor_view_options'];
		$query_args                   = EventfulForElementorQueryinside::get_filtered_content($view_options, $efpe_gl_id, $layout_preset = 'default', $event_per_page, $efpe_event_limit, $efpe_settings);
		$event_limit                   = isset($view_options['eventful_for_elementor_post_limit']) && !empty($view_options['eventful_for_elementor_post_limit']) ? $view_options['eventful_for_elementor_post_limit'] : 10000;
		$query_args['posts_per_page'] = $event_limit;
		$query_post_ids               = wp_list_pluck(EventSource::query($query_args), 'ID');

		$relation          = isset($efpe_settings['taxonomies_relation']) ? $efpe_settings['taxonomies_relation'] : 'AND';
		$is_term_intersect = true;
		if ('AND' !== $relation) {
			$is_term_intersect = false;
		}
		$query_args = EventfulForElementorFunctions::modify_query_params($query_args, $keyword, $author_id, $custom_fields_array, $orderby, $order, $selected_term_list, $relation, $query_post_ids, $efpe_lang);
		self::eventful_for_elementor_live_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args, $efpe_gl_id, $is_term_intersect, $selected_term_list, $last_filter);
		self::eventful_for_elementor_author_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args, $author_id);
		wp_die();
	}


	/**
	 * Final showing terms list
	 *
	 * @param string $taxonomy taxonomy.
	 * @param string $selected_taxonomy Selected taxonomy.
	 * @param array  $all_term all terms id.
	 * @param array  $terms terms.
	 * @param int    $tax_settings_count taxonomy count.
	 * @param array  $selected_taxs Selected taxonomys.
	 * @param array  $is_other_query_active query.
	 * @return object
	 */
	public static function eventful_for_elementor_showing_term($taxonomy, $selected_taxonomy, $all_term, $terms, $tax_settings_count, $selected_taxs, $is_other_query_active = false)
	{
		if ($selected_taxs) {
			if (($selected_taxonomy === $taxonomy && $tax_settings_count < 1) || (count($selected_taxs) <= 1 && $selected_taxs[0] === $taxonomy)) {
				$final_terms = $terms;
			} else {
				$final_terms = array_intersect($all_term, $terms);
			}
		} else {
			if ($is_other_query_active) {
				$final_terms = array_intersect($all_term, $terms);
			} else {
				$final_terms = $terms;
			}
		}

		return $final_terms;
	}

	/**
	 * Author filter bar.
	 *
	 * @param mixed  $view_options options.
	 * @param array  $query_args custom query array.
	 * @param string $current_author current author.
	 * @return void
	 */
	public static function eventful_for_elementor_author_filter($view_options, $efpe_settings, $efpe_event_limit, $query_args, $current_author = '')
	{
		$view_options                        = is_array($view_options) ? $view_options : array();
		$efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
		$filter_by            = isset($efpe_settings['eventful_for_elementor_advanced_filter']) ? $efpe_settings['eventful_for_elementor_advanced_filter'] : (isset($view_options['eventful_for_elementor_advanced_filter']) ? $view_options['eventful_for_elementor_advanced_filter'] : array());
		$event_limit           = isset($efpe_event_limit) && !empty($efpe_event_limit) ? $efpe_event_limit : (isset($view_options['eventful_for_elementor_post_limit']) ? $view_options['eventful_for_elementor_post_limit'] : 100);
		$efpe_select_post_type = 'tribe_events';
		if (is_array($filter_by) && in_array('author', $filter_by, true)) {
			$add_filter_post       = isset($efpe_settings['author_live_filters']) ? $efpe_settings['author_live_filters'] : (isset($view_options['author_live_filters']) ? $view_options['author_live_filters'] : '');
			$efpe_select_author_by  = isset($efpe_settings['select_author']) ? $efpe_settings['select_author'] : (isset($view_options['select_author']) ? $view_options['select_author'] : '');
			$btn_type              = isset($efpe_settings['author_filter_style']) ? $efpe_settings['author_filter_style'] : (isset($view_options['author_filter_style']) ? $view_options['author_filter_style'] : '');
			$author_label                 = isset($view_options['author_filter_label']) && !empty($view_options['author_filter_label']) ? $view_options['author_filter_label'] : 'Author';
			$label                 = isset($efpe_settings['author_filter_label']) && !empty($efpe_settings['author_filter_label']) ? $efpe_settings['author_filter_label'] : $author_label;
			$all_text              = isset($efpe_settings['author_rename_all_text']) ? $efpe_settings['author_rename_all_text'] : (isset($view_options['author_rename_all_text']) ? $view_options['author_rename_all_text'] : '');
			$hide_empty            = isset($efpe_settings['author_hide_empty']) ? $efpe_settings['author_hide_empty'] : (isset($view_options['author_hide_empty']) ? $view_options['author_hide_empty'] : '');
			$show_count            = isset($efpe_settings['author_show_count']) ? $efpe_settings['author_show_count'] : (isset($view_options['author_show_count']) ? $view_options['author_show_count'] : '');
			$efpe_live_filter_align = isset($efpe_settings['author_live_filter_align']) ? $efpe_settings['author_live_filter_align'] : (isset($view_options['author_live_filter_align']) ? $view_options['author_live_filter_align'] : '');

			if ($add_filter_post  && is_array($efpe_select_author_by)) {
				$filter_item   = self::eventful_for_elementor_author_filter_style($btn_type, $label, $all_text, $efpe_live_filter_align);
				$newterm_array = array($filter_item['first_item']);
				foreach ($efpe_select_author_by as $author_id) {
					$author_name = get_the_author_meta('display_name', $author_id);
					// Prepare the query arguments.
					$query_args['posts_per_page'] = (int) $event_limit;
					$query_args['author__in']     = $author_id;
					if ($current_author === $author_id) {
						$selected = 'selected';
						$checked  = 'checked';
					} else {
						$selected = '';
						$checked  = '';
					}
					$author_posts      = EventSource::query($query_args);
					$author_post_count = count($author_posts);
					if (!$hide_empty) {
						$push_item = self::eventful_for_elementor_author_filter_style($btn_type, $label, $all_text, $efpe_live_filter_align, $author_id, $author_name, $author_post_count, $show_count, $selected, $checked)['push_item'];
						array_push($newterm_array, $push_item);
					} elseif ($hide_empty && $author_post_count > 0) {
						$push_item = self::eventful_for_elementor_author_filter_style($btn_type, $label, $all_text, $efpe_live_filter_align, $author_id, $author_name, $author_post_count, $show_count, $selected, $checked)['push_item'];
						array_push($newterm_array, $push_item);
					}
				}
				$tax_html = implode('', $newterm_array);
				$output   = '';
				$output   = $output . force_balance_tags($tax_html);
				echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every value in the filter markup is escaped where it is built.
			}
		}
	}

	/**
	 * Author filter type.
	 *
	 * @param string  $btn_type button type.
	 * @param string  $label author filter label.
	 * @param string  $all_text all text.
	 * @param int     $align alignment.
	 * @param int     $author_id author id.
	 * @param string  $author_name user name.
	 * @param int     $author_post_count  user post count.
	 * @param boolean $show_count show/hide post count.
	 * @param string  $selected select.
	 * @param string  $checked check.
	 */
	public static function eventful_for_elementor_author_filter_style($btn_type, $label, $all_text, $align = 'center', $author_id = null, $author_name = null, $author_post_count = null, $show_count = true, $selected = '', $checked = '')
	{
		if ($show_count) {
			$post_count_markup = '<span class="efpe-count">(' . esc_html($author_post_count) . ')</span>';
		} else {
			$post_count_markup = '';
		}

		$final_author_url_value = isset($_GET['eventful_for_elementor_author_id']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_author_id'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
		if ($final_author_url_value == $author_id) {
			$a_selected = 'selected';
			$a_checked  = 'checked';
		} else {
			$a_selected = $selected;
			$a_checked  = $checked;
		}
		if ('fl_radio' === $btn_type) {
			$all_label  = !empty($all_text) ? esc_html($all_text) : '';
			$first_item = '<div class="efpe-author-filter efpe-bar" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p><div class="fl_radio"><label><input checked type="radio" name="author" value="all">' . $all_label . '</label></div>';
			$push_item  = '<div class="fl_radio"><label><input name="author" type="radio" ' . $a_checked . ' value="' . esc_attr($author_id) . '">' . esc_attr($author_name) . $post_count_markup . '</label></div>';
		} elseif ('fl_btn' === $btn_type) {
			$all_label  = !empty($all_text) ? '<div>' . esc_html($all_text) . '</div>' : '';
			$first_item = '<div class="efpe-author-filter efpe-bar fl_button" style="text-align:' . esc_attr($align) . ';"> <p>' . esc_html($label) . '</p><div class="fl_radio"><label><input checked type="radio" name="author" value="all">' . $all_label . '</label></div>';
			$push_item  = '<div class="fl_radio"><label><input name="author" type="radio" ' . $a_checked . ' value="' . esc_attr($author_id) . '"><div>' . esc_attr($author_name) . $post_count_markup . '</div></label></div>';
		} else {
			$all_label  = !empty($all_text) ? esc_html($all_text) : '';
			$select_id  = wp_unique_id('efpe-filter-');
			$first_item = '<div class="efpe-author-filter efpe-bar" style="text-align:' . esc_attr($align) . ';"> <label class="efpe-label" for="' . esc_attr($select_id) . '">' . esc_html($label) . '</label><select id="' . esc_attr($select_id) . '"' . ('' === (string) $label ? ' aria-label="' . esc_attr__('Author', 'eventful-for-elementor') . '"' : '') . '><option  name="author" value="all">' . $all_label . '</option>';
			$push_item  = '<option name="author" value="' . esc_attr($author_id) . '" ' . $a_selected . '>' . esc_attr($author_name) . ($show_count ? ' (' . esc_html($author_post_count) . ')' : '') . ' </option>';
		}
		$filter_output = array(
			'first_item' => $first_item,
			'push_item'  => $push_item,
		);
		return $filter_output;
	}

	/**
	 * Custom field filter style
	 *
	 * @param  string $btn_type btn_type.
	 * @param  string $label label.
	 * @param  string $all_text all text.
	 * @param  string $align alignment.
	 * @param  string $field_key key.
	 * @param  string $value  field value.
	 * @param  string $p_count post count.
	 * @param  string $id shortcode id.
	 * @param  string $selected selected text.
	 * @param  string $checked checked.
	 * @param  bool   $show_count is show post count.
	 * @return statement
	 */
	public static function eventful_for_elementor_custom_field_filter_style($btn_type, $label = 'Custom field', $all_text = 'All', $align = 'center', $field_key = null, $value = null, $p_count = '', $id = '', $selected = '', $checked = '', $show_count = false)
	{
		$post_count_markup = '';
		if ($show_count) {
			$post_count_markup = '<span class="efpe-count">(' . esc_html($p_count) . ')</span>';
		}
		$a_selected       = $selected;
		$a_checked        = $checked;
		$capitalize_value = ucfirst(apply_filters('ta_eventful_for_elementor_custom_meta_filter_value', $value, $field_key)) . $post_count_markup; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.

		$filter_url_value = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
		if (!empty($filter_url_value)) {
			$shortcode_id = isset($_GET['sps']) ? sanitize_text_field(wp_unslash($_GET['sps'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			if ($shortcode_id == $id) {
				$filter_value = isset($_GET["cf$field_key"]) ? sanitize_text_field(wp_unslash($_GET["cf$field_key"])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if (!empty($filter_value)) {
					if (strpos($filter_value, ',') !== false) {
						$filter_value = explode(',', $filter_value);
					}

					if (is_array($filter_value)) {
						if (in_array($value, $filter_value)) {
							$a_checked  = 'checked';
							$a_selected = 'selected';
						} else {
							$is_checked  = $checked;
							$is_selected = $selected;
						}
					} else {
						if ($filter_value == $value) {
							$a_checked  = 'checked';
							$a_selected = 'selected';
						} else {
							$a_checked  = $checked;
							$a_selected = $selected;
						}
					}
				}
			}
		}

		if ('fl_checkbox' === $btn_type) {
			$first_item = '<div class="efpe-custom-field-filter-checkbox efpe-bar" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p>';
			$push_item  = '<div class="fl_checkbox"><label><input name="' . esc_attr($field_key) . '" type="checkbox" ' . $a_checked . '  value="' . esc_attr($value) . '">' . wp_kses_post($capitalize_value) . '</span></label></div>';
		} elseif ('fl_radio' === $btn_type) {
			$all_label  = !empty($all_text) ? esc_html($all_text) : '';
			$first_item = '<div class="efpe-custom-field-filter efpe-bar" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p><div class="fl_radio"><label><input checked type="radio" name="' . esc_attr($field_key) . '" value="all">' . $all_label . '</label></div>';
			$push_item  = '<div class="fl_radio"><label><input name="' . esc_attr($field_key) . '" type="radio" ' . $a_checked . ' value="' . esc_attr($value) . '">' . wp_kses_post($capitalize_value) . '</label></div>';
		} elseif ('fl_btn' === $btn_type) {
			$all_label  = !empty($all_text) ? '<div>' . esc_html($all_text) . '</div>' : '';
			$first_item = '<div class="efpe-custom-field-filter efpe-bar fl_button filter-' . esc_attr($field_key) . '" style="text-align:' . esc_attr($align) . ';"> <p>' . esc_html($label) . '</p><div class="fl_radio"><label><input checked type="radio" name="' . esc_attr($field_key) . '" value="all">' . $all_label . '</label></div>';
			$push_item  = '<div class="fl_radio"><label><input name="' . esc_attr($field_key) . '" type="radio" ' . $a_checked . ' value="' . esc_attr($value) . '"><div>' . wp_kses_post($capitalize_value) . '</div></label></div>';
		} else {
			$all_label  = !empty($all_text) ? esc_html($all_text) : '';
			$first_item = '<div class="efpe-custom-field-filter efpe-bar" style="text-align:' . esc_attr($align) . ';"> <label class="efpe-label" for="' . esc_attr($select_id = wp_unique_id('efpe-filter-')) . '">' . esc_html($label) . '</label><select id="' . esc_attr($select_id) . '"><option  name="' . esc_attr($field_key) . '" value="all">' . $all_label . '</option>';
			$push_item  = '<option name="' . esc_attr($field_key) . '" value="' . esc_attr($value) . '" ' . $a_selected . '>' . wp_kses_post($capitalize_value) . ' </option>';
		}
		$filter_output = array(
			'first_item' => $first_item,
			'push_item'  => $push_item,
		);
		return $filter_output;
	}
	/**
	 * Order by filter bar style.
	 *
	 * @param string $btn_type button type.
	 * @param string $label order by label.
	 * @param string $align alignment.
	 * @param string $orderby order text.
	 * @param string $sid shortcode id.
	 * @return array
	 */
	public static function eventful_for_elementor_orderby_filter_style($btn_type, $label, $all_text = 'None', $align = 'center', $orderby = null, $sid = null)
	{
		$filter_url_value        = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
		$final_orderby_url_value = '';
		if (!empty($filter_url_value)) {
			$shortcode_id = isset($_GET['sps']) ? sanitize_text_field(wp_unslash($_GET['sps'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			if ($shortcode_id == $sid) {
				$final_orderby_url_value = isset($_GET['eventful_for_elementor_orderby']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_orderby'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			}
		}

		if ($final_orderby_url_value == $orderby) {
			$is_selected = 'selected';
			$is_checked  = 'checked';
		} else {
			$is_selected = '';
			$is_checked  = '';
		}

		if ('fl_radio' === $btn_type) {
			$first_item = '<div class="efpe-order-by efpe-bar" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p><div class="fl_radio"><label><input checked type="radio" name="orderby" value="">' . esc_html($all_text) . '</label></div>';
			$push_item  = '<div class="fl_radio"><label><input name="orderby" type="radio"  ' . $is_checked . ' value="' . esc_attr($orderby) . '">' . esc_html($orderby) . '</label></div>';
		} elseif ('fl_btn' === $btn_type) {
			$first_item = '<div class="efpe-order-by efpe-bar fl-btn" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p> <div class="fl_radio"><label><input checked type="radio" name="orderby" value=""><div>' . esc_html($all_text) . '</div></label></div>';
			$push_item  = '<div class="fl_radio"><label><input type="radio" name="orderby" ' . $is_checked . ' value="' . esc_attr($orderby) . '"><div>' . esc_html($orderby) . '</div></label></div>';
		} else {
			$first_item = '<div class="efpe-order-by efpe-bar" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p><select aria-label="' . esc_attr($label) . '"><option  name="orderby" value="">' . esc_html($all_text) . '</option>';
			$push_item  = '<option name="orderby" ' . $is_selected . ' value="' . esc_attr($orderby) . '">' . esc_html($orderby) . '</option>';
		}
		$filter_output = array(
			'first_item' => $first_item,
			'push_item'  => $push_item,
		);
		return $filter_output;
	}

	/**
	 * Order filter style
	 *
	 * @param string $btn_type button type.
	 * @param string $label order filter label.
	 * @param string $align alignment text.
	 * @param string $order order text.
	 * @param string $select_order selected order.
	 * @param string $sid shortcode id.
	 */
	public static function eventful_for_elementor_order_filter_style($btn_type, $label, $align = 'center', $order = null, $select_order = null, $sid = null)
	{
		$final_order_url_value = '';
		$filter_url_value      = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
		if (!empty($filter_url_value)) {
			$shortcode_id = isset($_GET['sps']) ? sanitize_text_field(wp_unslash($_GET['sps'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			if ($shortcode_id == $sid) {
				$final_order_url_value = isset($_GET['eventful_for_elementor_order']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_order'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			}
		}

		if ($final_order_url_value == $order) {
			$checked  = 'checked';
			$selected = 'selected';
		} else {
			$selected = '';
			$checked  = '';
		}
		if ('fl_radio' === $btn_type) {
			$first_item = '<div class="efpe-order efpe-bar" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p>';
			$push_item  = '<div class="fl_radio"><label><input name="order" ' . $checked . ' type="radio" value="' . esc_attr($order) . '">' . esc_html($order) . '</label></div>';
		} elseif ('fl_btn' === $btn_type) {
			$first_item = '<div class="efpe-order efpe-bar fl-btn" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p>';
			$push_item  = '<div class="fl_radio"><label><input type="radio" ' . $checked . ' name="order" value="' . esc_attr($order) . '"><div>' . esc_html($order) . '</div></label></div>';
		} else {
			$first_item = '<div class="efpe-order efpe-bar" style="text-align:' . esc_attr($align) . ';"><p>' . esc_html($label) . '</p><select aria-label="' . esc_attr($label) . '">';
			$push_item  = '<option name="order" ' . $selected . ' value="' . esc_attr($order) . '">' . esc_html($order) . '</option>';
		}
		$filter_output = array(
			'first_item' => $first_item,
			'push_item'  => $push_item,
		);
		return $filter_output;
	}

	/**
	 * Live search bar
	 *
	 * @param int    $view_options options.
	 * @param string $sid shortcode id.
	 * @return void
	 */
	public static function eventful_for_elementor_live_search_bar($view_options, $efpe_settings, $sid = null)
	{
		$view_options                        = is_array($view_options) ? $view_options : array();
		$efpe_settings = is_array($efpe_settings) ? $efpe_settings : array();
		$filter_by        = isset($efpe_settings['eventful_for_elementor_advanced_filter']) ? $efpe_settings['eventful_for_elementor_advanced_filter'] : (isset($view_options['eventful_for_elementor_advanced_filter']) ? $view_options['eventful_for_elementor_advanced_filter'] : array());
		$keyword_enabled  = isset($efpe_settings['eventful_for_elementor_filter_by_keyword']) ? $efpe_settings['eventful_for_elementor_filter_by_keyword'] : (isset($view_options['eventful_for_elementor_filter_by_keyword']) ? $view_options['eventful_for_elementor_filter_by_keyword'] : '');
		$final_keyword    = '';
		$filter_url_value = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
		if (!empty($filter_url_value)) {
			$shortcode_id = isset($_GET['sps']) ? sanitize_text_field(wp_unslash($_GET['sps'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			if ($shortcode_id == $sid) {
				$final_keyword = isset($_GET['eventful_for_elementor_keyword']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_keyword'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
			}
		}
		$show_keyword_bar = 'yes' === $keyword_enabled || (is_array($filter_by) && in_array('keyword', $filter_by, true));
		if ($show_keyword_bar) {
			$add_filter_post = isset($efpe_settings['add_search_filter_post']) ? $efpe_settings['add_search_filter_post'] : (isset($view_options['add_search_filter_post']) ? $view_options['add_search_filter_post'] : '');
			if ($add_filter_post) {
				$label_setting = isset($efpe_settings['keyword_filter_label']) && !empty($efpe_settings['keyword_filter_label']) ? $efpe_settings['keyword_filter_label'] : '';
				$label         = !empty($label_setting) ? $label_setting : (isset($view_options['keyword_filter_label']) ? $view_options['keyword_filter_label'] : '');
				$align         = isset($efpe_settings['keyword_live_filter_align']) ? $efpe_settings['keyword_live_filter_align'] : (isset($view_options['keyword_live_filter_align']) ? $view_options['keyword_live_filter_align'] : 'center');
				$placeholder_setting = isset($efpe_settings['keyword_filter_placeholder']) && '' !== $efpe_settings['keyword_filter_placeholder'] ? $efpe_settings['keyword_filter_placeholder'] : '';
				$placeholder   = '' !== $placeholder_setting ? $placeholder_setting : (isset($view_options['keyword_filter_placeholder']) && '' !== $view_options['keyword_filter_placeholder'] ? $view_options['keyword_filter_placeholder'] : esc_html__('Search...', 'eventful-for-elementor'));
				echo '<div class="efpe_filter_wrapper" style="text-align:' . esc_attr($align) . ';">';
				if ($label) {
					echo '<label class="efpe-label" for="efpe-search-' . esc_attr($sid) . '">' . wp_kses_post($label) . '</label>';
				}
				echo '<div class="efpe-ajax-search efpe-bar">';
				echo '<div class="search_input_area"><i class="elementor-icons-manager__tab__item__icon fas fa-search"></i><input id="efpe-search-' . esc_attr($sid) . '" type="text" value="' . esc_attr($final_keyword) . '" class="efpe-search-field" placeholder="' . esc_attr($placeholder) . '"></div>';
				echo '</div>';
				echo '</div>';
			}
		}
	}

	/**
	 * Accessible name for a filter dropdown that has no visible label.
	 *
	 * @param string $filter Taxonomy name or filter type (venue, organizer, ...).
	 * @return string
	 */
	public static function filter_select_name($filter)
	{
		$filter = EventSource::translate($filter);
		$tax = taxonomy_exists($filter) ? get_taxonomy($filter) : null;
		if ($tax && !empty($tax->labels->singular_name)) {
			return $tax->labels->singular_name;
		}
		$names = array(
			'category'        => __('Category', 'eventful-for-elementor'),
			'event_tag'       => __('Tag', 'eventful-for-elementor'),
			EventSource::id('META_VENUE_ID')     => __('Venue', 'eventful-for-elementor'),
			EventSource::id('META_ORGANIZER_ID') => __('Organizer', 'eventful-for-elementor'),
			'venue'           => __('Venue', 'eventful-for-elementor'),
			'organizer'       => __('Organizer', 'eventful-for-elementor'),
			'event_type_time' => __('Event Type', 'eventful-for-elementor'),
			'event_timeframe' => __('Event Timeframe', 'eventful-for-elementor'),
			'event_month'     => __('Event Month', 'eventful-for-elementor'),
			'event_year'      => __('Event Year', 'eventful-for-elementor'),
		);
		return isset($names[$filter]) ? $names[$filter] : __('Filter events', 'eventful-for-elementor');
	}
}
