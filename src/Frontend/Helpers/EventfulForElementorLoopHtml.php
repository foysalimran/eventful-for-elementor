<?php

namespace ThemeAtelier\EventfulForElementor\Frontend\Helpers;

use ThemeAtelier\EventfulForElementor\Includes\EventSource;

/**
 * The file of query insides.
 *
 * @package Eventful_for_elementor
 * @subpackage Eventful_for_elementor/public
 *
 * @since 2.0.0
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
	die;
}
/**
 * Event all html method.
 *
 * @since 2.0.0
 */
class EventfulForElementorLoopHtml
{
	/**
	 * Event title html.
	 *
	 * @param array  $sorter post content option array.
	 * @param string $layout layout preset.
	 * @return void
	 */
	public static function eventful_for_elementor_post_title($options, $efpe_settings, $post,  $is_table = false)
	{
		$show_post_title	= isset($efpe_settings['show_title']) ? $efpe_settings['show_title'] : $options['show_title'];
		$efpe_page_link_type     = isset($efpe_settings['eventful_for_elementor_page_link_type']) ? $efpe_settings['eventful_for_elementor_page_link_type'] : $options['eventful_for_elementor_page_link_type'];
		$efpe_link_rel     = isset($efpe_settings['eventful_for_elementor_link_rel']) ? $efpe_settings['eventful_for_elementor_link_rel'] : $options['eventful_for_elementor_link_rel'];
		$efpe_link_rel_text    = '1' === $efpe_link_rel ? "rel='nofollow'" : '';
		$efpe_link_target     = isset($efpe_settings['eventful_for_elementor_link_target']) ? $efpe_settings['eventful_for_elementor_link_target'] : $options['eventful_for_elementor_link_target'];
		$efpe_post_title = get_the_title($post->ID);

		if ($show_post_title && !empty($efpe_post_title)) {
			// Event Title Settings.
			$post_title_tag    = isset($options['title_tag']) ? $options['title_tag'] : 'h2';
			$limit_post_title = isset($options['title_limit']) ? $options['title_limit'] : "";
			if ($limit_post_title) {
				$post_title_length = isset($options['title_length']) ? $options['title_length'] : '';
				$efpe_post_title    = EventfulForElementorFunctions::limit_post_title($efpe_post_title, $post_title_length);
			}

			$allowed_html_tags = array(
				'em'     => array(),
				'strong' => array(),
				'sup'    => array(),
				'i'      => array(),
				'small'  => array(),
				'del'    => array(),
				'ins'    => array(),
				'span'   => array(
					'style' => array(),
					'class' => array(),
				),
			);
			$td                = self::table_td($is_table);
			$allow_tag         = array('td' => array());

			ob_start();
			echo wp_kses($td['start'], $allow_tag);
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('item/title.php');
			echo wp_kses($td['end'], $allow_tag);
			$title = apply_filters('eventful_for_elementor_item_title', ob_get_clean());
			echo wp_kses_post($title);
		}
	}

	/**
	 * Show Event Content html.
	 *
	 * @param array $sorter The field ID array.
	 * @param array $options options.
	 * @return void
	 */
	public static function eventful_for_elementor_content_html($options, $efpe_settings, $post, $is_table = false)
	{
		$show_content    = isset($efpe_settings['show_content']) ? $efpe_settings['show_content'] : $options['show_content'];
		$show_read_more       = isset($efpe_settings['show_read_more']) ? $efpe_settings['show_read_more'] : $options['show_read_more'];

		$td                  = self::table_td($is_table);
		$allow_tag           = array('td' => array());
		if ($show_content || $show_read_more) {
			ob_start();
			echo wp_kses($td['start'], $allow_tag);
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('item/content.php');
			echo wp_kses($td['end'], $allow_tag);
			$description = apply_filters('eventful_for_elementor_item_description', ob_get_clean());
			echo wp_kses_post($description);
		}
	}


	/**
	 * Read more function
	 *
	 * @param array $post The post.
	 * @param array $efpe_settings The eventful_for_elementor_settings.
	 */
	public static function eventful_for_elementor_readmore($options, $post, $efpe_settings)
	{
		$show_read_more 		= isset($efpe_settings['show_read_more']) ? $efpe_settings['show_read_more'] : $options['show_read_more'];
		$content_type 			= isset($efpe_settings['content_type']) ? $efpe_settings['content_type'] : $options['content_type'];
		$read_more_text 		= isset($efpe_settings['read_more_text']) ? $efpe_settings['read_more_text'] : $options['read_more_text'];
		$content_type 			= isset($efpe_settings['content_type']) ? $efpe_settings['content_type'] : $options['content_type'];
		$read_more_type     	= isset($efpe_settings['read_more_type']) ? $efpe_settings['read_more_type'] : $options['read_more_type'];
		$efpe_read_label     	= isset($efpe_settings['read_more_text']) ? $efpe_settings['read_more_text'] : $options['read_more_text'];
		$efpe_page_link_type    = isset($efpe_settings['eventful_for_elementor_page_link_type']) ? $efpe_settings['eventful_for_elementor_page_link_type'] : $options['eventful_for_elementor_page_link_type'];
		$efpe_link_rel     		= isset($efpe_settings['eventful_for_elementor_link_rel']) ? $efpe_settings['eventful_for_elementor_link_rel'] : $options['eventful_for_elementor_link_rel'];
		$efpe_link_rel_text    	= '1' === $efpe_link_rel ? "rel='nofollow'" : '';
		$efpe_link_target     	= isset($efpe_settings['eventful_for_elementor_link_target']) ? $efpe_settings['eventful_for_elementor_link_target'] : $options['eventful_for_elementor_link_target'];

		if (!$show_read_more || 'full_content' === $content_type) {
			return '';
		}

		ob_start();
		include EventfulForElementorFunctions::eventful_for_elementor_locate_template('item/read-more.php');
		$read_more_button = apply_filters('eventful_for_elementor_read_more_btn', ob_get_clean(), $link = get_permalink($post));
		echo wp_kses_post($read_more_button);
	}

	/**
	 * Event thumb HTML.
	 *
	 * @param array $sorter post content option array.
	 * @param int   $scode_id Shortcode ID.
	 * @param int   $slide_id The slide/post ID.
	 * @param array $options The slide/post ID.
	 * @return void
	 */
	public static function eventful_for_elementor_post_thumb_html($sorter, $post, $options, $efpe_settings, $layout, $is_table = false)
	{
		$show_image 	= isset($efpe_settings['show_image']) ? $efpe_settings['show_image'] : $options['show_image'];
		$efpe_page_link_type     = isset($efpe_settings['eventful_for_elementor_page_link_type']) ? $efpe_settings['eventful_for_elementor_page_link_type'] : $options['eventful_for_elementor_page_link_type'];
		$efpe_link_rel     = isset($efpe_settings['eventful_for_elementor_link_rel']) ? $efpe_settings['eventful_for_elementor_link_rel'] : $options['eventful_for_elementor_link_rel'];
		$efpe_link_rel_text    = '1' === $efpe_link_rel ? "rel='nofollow'" : '';
		$efpe_link_target     = isset($efpe_settings['eventful_for_elementor_link_target']) ? $efpe_settings['eventful_for_elementor_link_target'] : $options['eventful_for_elementor_link_target'];

		if ($show_image) {
			$efpe_image_attr  = EventfulForElementorFunctions::eventful_for_elementor_sized_thumb($options, $post->ID, $efpe_settings);
			$thumb_url       = $efpe_image_attr['src'];
			$retina_img_src  = $efpe_image_attr['2x_src'];
			$retina_img_attr = '';
			if (!empty($retina_img_src)) {
				$retina_img_attr = 'srcset="' . esc_attr($thumb_url) . ', ' . esc_attr($retina_img_src) . ' 2x"';
			}

			$alter_text       = EventfulForElementorFunctions::eventful_for_elementor_thumb_alter_text($post->ID);

			$td               = self::table_td($is_table);
			$allow_tag        = array('td' => array());
			if (!empty($thumb_url)) {
				ob_start();
				echo wp_kses($td['start'], $allow_tag);
				include EventfulForElementorFunctions::eventful_for_elementor_locate_template('item/thumbnail.php');
				echo wp_kses($td['end'], $allow_tag);
				$item_thumb = apply_filters('eventful_for_elementor_item_thumbnail', ob_get_clean());
				echo $item_thumb; // phpcs:ignore
			}
		}
	}

	/**
	 * Event Social Html
	 *
	 * @param array  $field_id post content option array.
	 * @param array  $options options.
	 * @param object $post post.
	 * @param object $efpe_settings eventful_for_elementor_settings.
	 * @param bool   $is_table is table layout.
	 * @return void
	 */
	public static function eventful_for_elementor_social_share_html($field_id, $options, $post, $efpe_settings, $is_table = false)
	{
		$show_social_share   = isset($efpe_settings['show_social_share']) ? $efpe_settings['show_social_share'] : $options['show_social_share'];
		$opt_sharing_media = !empty($options['social_sharing_media']) ? $options['social_sharing_media'] : [];

		$social_sharing_media    = isset($efpe_settings['social_sharing_media']) ? $efpe_settings['social_sharing_media'] : $opt_sharing_media;

		$td                   = self::table_td($is_table);
		$allow_tag            = array('td' => array());

		if (!empty($social_sharing_media) && $show_social_share) {
			ob_start();
			echo wp_kses($td['start'], $allow_tag);
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('item/social-share.php');
			echo wp_kses($td['end'], $allow_tag);
			$social_share = apply_filters('eventful_for_elementor_item_social_share', ob_get_clean());
			echo wp_kses_post($social_share);
		}
	}

	/**
	 * Event fildes HTML
	 *
	 * @param array $sorter post content option array.
	 * @param int   $visitor_count views count.
	 * @return void
	 */
	public static function eventful_for_elementor_event_fildes_html($visitor_count, $post, $options, $efpe_settings, $scode_id, $is_table = false)
	{
		$show_event_meta   = isset($efpe_settings['show_event_meta']) ? $efpe_settings['show_event_meta'] : $options['show_event_meta'];
		if ($show_event_meta) {
			// Printed outside the buffer below: wp_kses_post() strips <style>.
			$event_meta_separator = isset($efpe_settings['event_meta_separator']) ? $efpe_settings['event_meta_separator'] : (isset($options['event_meta_separator']) ? $options['event_meta_separator'] : '');
			EventfulForElementorFunctions::eventful_for_elementor_print_meta_separator_css($scode_id, $event_meta_separator);

			ob_start();
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('item/event-fildes.php');
			$item_meta = apply_filters('eventful_for_elementor_item_meta', ob_get_clean());
			echo wp_kses_post($item_meta);
		}
	}

	/**
	 * The parts of an event, in the order they render when the widget has no saved
	 * Sortable Event Elements rows — the order every widget rendered in before that
	 * control existed. Keys match Eventful's, so an arrangement means the same thing in
	 * both plugins.
	 */
	const CONTENT_ELEMENTS = array(
		'eventful_event_thumb',
		'eventful_event_title',
		'eventful_event_meta',
		'eventful_event_content',
		'eventful_event_social_share',
	);

	/**
	 * Event content with thumb.
	 *
	 * @param array  $sorter post sorting option.
	 * @param string $layout Layout preset.
	 * @param int    $visitor_count visitor number.
	 * @param int    $scode_id The Shortcode ID.
	 * @param object $post The Event object.
	 * @return void
	 */
	public static function eventful_for_elementor_post_content_with_thumb($sorter, $layout, $visitor_count, $scode_id, $post, $options, $efpe_settings, $is_table = false)
	{
		foreach (self::eventful_for_elementor_sorted_elements($sorter) as $efpe_element) {
			self::eventful_for_elementor_render_element($efpe_element, $sorter, $layout, $visitor_count, $scode_id, $post, $options, $efpe_settings, $is_table);
		}
	}

	/**
	 * The order the parts of an event render in.
	 *
	 * Reads the Sortable Event Elements rows, keeping only known elements and ignoring
	 * duplicates. A widget saved before that control existed has no rows, so it falls back
	 * to CONTENT_ELEMENTS — the order every widget rendered in until now.
	 *
	 * @param mixed $sorter The `event_content_sorter` repeater value.
	 * @return array Ordered element keys.
	 */
	public static function eventful_for_elementor_sorted_elements($sorter)
	{
		$order = array();
		if (is_array($sorter)) {
			foreach ($sorter as $efpe_row) {
				$element = is_array($efpe_row) && isset($efpe_row['event_element']) ? $efpe_row['event_element'] : '';
				if (in_array($element, self::CONTENT_ELEMENTS, true) && !in_array($element, $order, true)) {
					$order[] = $element;
				}
			}
		}

		return !empty($order) ? $order : self::CONTENT_ELEMENTS;
	}

	/**
	 * Render one part of an event.
	 *
	 * @param string $element       Element key.
	 * @param mixed  $sorter        The sorter value, passed on unchanged.
	 * @param string $layout        Layout preset.
	 * @param int    $visitor_count Visitor number.
	 * @param int    $scode_id      The Shortcode ID.
	 * @param object $post          The Event object.
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @param bool   $is_table      Table layout.
	 * @return void
	 */
	public static function eventful_for_elementor_render_element($element, $sorter, $layout, $visitor_count, $scode_id, $post, $options, $efpe_settings, $is_table = false)
	{
		switch ($element) {
			case 'eventful_event_thumb':
				self::eventful_for_elementor_post_thumb_html($sorter, $post, $options, $efpe_settings, $layout, $is_table);
				break;
			case 'eventful_event_title':
				self::eventful_for_elementor_post_title($options, $efpe_settings, $post, $is_table);
				break;
			case 'eventful_event_meta':
				self::eventful_for_elementor_event_fildes_html($visitor_count, $post, $options, $efpe_settings, $scode_id);
				break;
			case 'eventful_event_content':
				self::eventful_for_elementor_content_html($options, $efpe_settings, $post);
				break;
			case 'eventful_event_social_share':
				self::eventful_for_elementor_social_share_html($sorter, $options, $post, $efpe_settings, $is_table);
				break;
		}
	}

	/**
	 * Event content without thumb.
	 *
	 * @param array  $sorter post sorting option.
	 * @param string $layout Layout preset.
	 * @param int    $visitor_count visitor number.
	 * @param object $post visitor number.
	 * @param array  $options Shortcode options.
	 * @return void
	 */
	public static function eventful_for_elementor_post_content_without_thumb($sorter, $layout, $visitor_count, $scode_id, $post, $options, $efpe_settings, $is_table = false)
	{
		// The thumbnail is rendered by the caller in these layouts, so it is skipped here.
		foreach (self::eventful_for_elementor_sorted_elements($sorter) as $efpe_element) {
			if ('eventful_event_thumb' === $efpe_element) {
				continue;
			}
			self::eventful_for_elementor_render_element($efpe_element, $sorter, $layout, $visitor_count, $scode_id, $post, $options, $efpe_settings, $is_table);
		}
	}

	/**
	 * HTML classes for Event.
	 *
	 * @return string
	 */
	/**
	 * Timeline direction.
	 *
	 * Eventful reserves the horizontal timeline for Pro, and the stored value is normalised
	 * on render, so this only ever resolves to vertical in the free version.
	 *
	 * @param array $options       Widget settings.
	 * @param array $efpe_settings Serialized settings from the AJAX request.
	 * @return string
	 */
	public static function eventful_for_elementor_timeline_style($options, $efpe_settings)
	{
		$style = EventfulForElementorPremade::setting('timeline_style', $options, $efpe_settings, 'vertical');

		return 'horizontal' === $style ? 'horizontal' : 'vertical';
	}

	/**
	 * Vertical timeline design. Styles 02-05 are Pro; the value is normalised on render.
	 *
	 * @param array $options       Widget settings.
	 * @param array $efpe_settings Serialized settings from the AJAX request.
	 * @return string
	 */
	public static function eventful_for_elementor_vertical_timeline_style($options, $efpe_settings)
	{
		$style = EventfulForElementorPremade::setting('vertical_timeline_style', $options, $efpe_settings, 'style_01');

		return in_array($style, array('style_01', 'style_02', 'style_03', 'style_04', 'style_05'), true) ? $style : 'style_01';
	}

	/**
	 * Layouts whose events are Swiper slides.
	 *
	 * The Carousel and the Slider share the carousel template and its script, so every
	 * place that adds the `swiper-slide` classes asks here rather than repeating the
	 * comparison.
	 *
	 * @param string $layout_preset The resolved layout name.
	 * @return bool
	 */
	public static function eventful_for_elementor_is_slide_layout($layout_preset)
	{
		return in_array($layout_preset, array('carousel_layout', 'slider'), true);
	}

	public static function eventful_for_elementor_alt_post_class($layout_preset, $content_orientation, $options, $efpe_settings)
	{
		$post_list_orientation = isset($efpe_settings['post_list_orientation']) ? $efpe_settings['post_list_orientation'] : $options['post_list_orientation'];
		if ('list_layout' === $layout_preset || 'minimal_list' === $layout_preset) {
			if ('left-thumb' === $post_list_orientation) {
				$efpe_alt_post_class = ' efpe-item left-thumb';
			} else {
				$efpe_alt_post_class = ' efpe-item right-thumb';
			}
		} elseif (self::eventful_for_elementor_is_slide_layout($layout_preset) || 'grid_layout' === $layout_preset) {
			if ('overlay' === $content_orientation) {
				$efpe_alt_post_class = ' ta-overlay efpe-item';
			} else {
				$efpe_alt_post_class = 'efpe-item ';
			}
		} else {
			$efpe_alt_post_class = ' efpe-item';
		}
		return apply_filters('post_post_class_name', $efpe_alt_post_class); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
	}

	/**
	 * Pagination function
	 *
	 * @param object $loop Query array.
	 * @param array  $view_options options.
	 * @param array  $layout layout.
	 * @param array  $views_id id.
	 * @param array  $paged paged.
	 * @param array  $on_screen screen type.
	 */
	public static function efpe_pagination_bar($events_found, $view_options, $layout, $views_id, $efpe_settings, $event_per_page, $on_screen = null)
	{
		// Pro pagination types (Ajax number, Infinite Scroll, No Ajax) never render in the free version.
		$view_options   = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($view_options);
		$efpe_settings  = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($efpe_settings);
		$event_offset   = 0;
		$events_found   = (int) $events_found - (int) $event_offset;
		$event_limit    = !empty($view_options['eventful_for_elementor_post_limit']) ? $view_options['eventful_for_elementor_post_limit'] : 100000;
		$event_limit    = ($event_limit > 0 && $events_found > $event_limit) ? $event_limit : $events_found;
		$event_per_page = !empty($event_per_page) ? (int) $event_per_page : (isset($view_options['post_per_page']) ? (int) $view_options['post_per_page'] : 12);
		$event_per_page = ($event_per_page > $event_limit) ? $event_limit : $event_per_page;

		$layout_preset = isset($layout['eventful_for_elementor_layout_preset']) ? $layout['eventful_for_elementor_layout_preset'] : '';
		// Event display settings.
		if ('filter_layout' === $layout_preset) {
			$pagination_type = isset($view_options['filter_pagination_type']) && !empty($view_options['filter_pagination_type'])
				? $view_options['filter_pagination_type']
				: (isset($efpe_settings['filter_pagination_type']) ? $efpe_settings['filter_pagination_type'] : '');
		} else {
			$pagination_type = isset($view_options['post_pagination_type']) && !empty($view_options['post_pagination_type'])
				? $view_options['post_pagination_type']
				: (isset($efpe_settings['post_pagination_type']) && !empty($efpe_settings['post_pagination_type']) ? $efpe_settings['post_pagination_type'] : 'ajax_load_more');
			if ('on_mobile' === $on_screen) {
				$pagination_type = isset($view_options['post_pagination_type_mobile']) && !empty($view_options['post_pagination_type_mobile'])
					? $view_options['post_pagination_type_mobile']
					: (isset($efpe_settings['post_pagination_type_mobile']) ? $efpe_settings['post_pagination_type_mobile'] : 'ajax_load_more');
			}
		}
		$event_limit = (int) $event_limit;
		if ($event_limit < 1) {
			$pages = 0;
		} else {
			$pages = EventfulForElementorFunctions::eventful_for_elementor_max_pages($event_limit, $event_per_page);
		}
		$big = 999999999; // need an unlikely integer.
		if ($pages > 1) {
			$page_current     = max(1, get_query_var('paged'));
			$filter_url_value = isset($_SERVER['QUERY_STRING']) ? sanitize_text_field(wp_unslash($_SERVER['QUERY_STRING'])) : '';
			if (!empty($filter_url_value)) {
				$shortcode_id = isset($_GET['sps']) ? sanitize_text_field(wp_unslash($_GET['sps'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
				if ($shortcode_id == $views_id) {
					$efpe_page = isset($_GET['eventful_for_elementor_page']) ? sanitize_text_field(wp_unslash($_GET['eventful_for_elementor_page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.
					if (!empty($efpe_page)) {
						$page_current = $efpe_page;
					}
				}
			}

			if ('ajax_pagination' === $pagination_type) {
				$page_links = paginate_links(
					array(
						'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
						'format'    => '?paged=%#%',
						'current'   => $page_current,
						'total'     => $pages,
						'show_all'  => true,
						'prev_next' => false,
						'type'      => 'array',
						'prev_text' => '<i class="elementor-icons-manager__tab__item__icon fas fa-angle-left"></i>',
						'next_text' => '<i class="elementor-icons-manager__tab__item__icon fas fa-angle-right"></i>',
					)
				);
				$prev_link  = '<a class="next page-numbers" href="#"><i class="elementor-icons-manager__tab__item__icon fas fa-angle-right"></i></a>';
				$next_link  = '<a class="prev page-numbers active" href="#"><i class="elementor-icons-manager__tab__item__icon fas fa-angle-left"></i></a>';
				array_unshift($page_links, $next_link);
				$page_links[] = $prev_link;
				$html         = '';
				$p_num        = 0;
				foreach ($page_links as $link) {
					$class = 'page-numbers ';
					if (strpos($link, 'current') !== false) {
						$class .= 'active';
					}
					if (strpos($link, 'next') !== false) {
						$data_page = 'data-page="next" aria-label="' . esc_attr__('Next page', 'eventful-for-elementor') . '"';
						$class    .= 'eventful_for_elementor_next ';
					} elseif (strpos($link, 'prev') !== false) {
						$data_page = 'data-page="prev" aria-label="' . esc_attr__('Previous page', 'eventful-for-elementor') . '"';
						$class    .= 'eventful_for_elementor_prev';
					} else {
						$data_page = 'data-page="' . $p_num . '"';
					}
					$link  = preg_replace('/<span[^>]*>/', '<a href="#" class="' . $class . '" ' . $data_page . '>', $link);
					$link  = preg_replace('/<a [^>]*>/', '<a href="#" class="' . $class . '" ' . $data_page . '>', $link);
					$link  = str_replace('</span>', '</a>', $link);
					$html .= $link;
					$p_num++;
				}
				$allowed_html = array(
					'a' => array(
						'href'       => true,
						'class'      => true,
						'data-page'  => true,
						'aria-label' => true,
					),
					'i' => array(
						'class' => true,
					),
				);
				echo wp_kses($html, $allowed_html);
			} elseif ('no_ajax' === $pagination_type) {

				$paged_var    = 'paged' . $views_id;
				$page_current = (!empty($_GET["$paged_var"])) ? sanitize_text_field(wp_unslash($_GET["$paged_var"])) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter / pagination value from the page URL; nothing is changed.

				$page_links = paginate_links(
					array(
						'format'    => '?' . $paged_var . '=%#%',
						'current'   => $page_current,
						'total'     => $pages,
						'show_all'  => apply_filters('eventful_for_elementor_show_all_normal_pagination', true),
						'prev_next' => true,
						'end_size'  => 2,
						'mid_size'  => 1,
						'type'      => 'array',
						'prev_text' => '<i class="elementor-icons-manager__tab__item__icon fas fa-angle-left"></i>',
						'next_text' => '<i class="elementor-icons-manager__tab__item__icon fas fa-angle-right"></i>',
					)
				);
				echo wp_kses_post(implode($page_links));
			} else {
				$page_links = paginate_links(
					array(
						'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
						'format'    => '?paged=%#%',
						'current'   => $page_current,
						'total'     => $pages,
						'show_all'  => true,
						'prev_next' => false,
						'type'      => 'array',
						'prev_text' => '<i class="elementor-icons-manager__tab__item__icon fas fa-angle-left"></i>',
						'next_text' => '<i class="elementor-icons-manager__tab__item__icon fas fa-angle-right"></i>',
					)
				);
				$html       = '';
				$p_num      = 1;
				foreach ($page_links as $link) {
					$class = 'page-numbers ';
					if (strpos($link, 'current') !== false) {
						$class .= 'active';
					}
					if (strpos($link, 'next') !== false) {
						$data_page = 'data-page="next" aria-label="' . esc_attr__('Next page', 'eventful-for-elementor') . '"';
						$class    .= 'eventful_for_elementor_next ';
					} elseif (strpos($link, 'prev') !== false) {
						$data_page = 'data-page="prev" aria-label="' . esc_attr__('Previous page', 'eventful-for-elementor') . '"';
						$class    .= 'eventful_for_elementor_prev active';
					} else {
						$data_page = 'data-page="' . $p_num . '"';
					}
					$link  = preg_replace('/<span[^>]*>/', '<a href="#" class="' . $class . '" ' . $data_page . '>', $link);
					$link  = preg_replace('/<a [^>]*>/', '<a href="#" class="' . $class . '" ' . $data_page . '>', $link);
					$link  = str_replace('</span>', '</a>', $link);
					$html .= $link;
					$p_num++;
				}
				echo wp_kses_post($html);
			}
		}
	}

	/**
	 * Section title
	 *
	 * @param int $efpe_id Shortcode id.
	 * @return void
	 */

	public static function eventful_for_elementor_section_title($section_title_text, $show_section_title, $section_title_tag = 'h2')
	{

		if ($show_section_title && '' !== trim((string) $section_title_text)) {
			$section_title_tag  = in_array($section_title_tag, array('h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p'), true) ? $section_title_tag : 'h2';
			$section_title_text = apply_filters('eventful_for_elementor_section_title_text', $section_title_text);
			ob_start();
			do_action('eventful_for_elementor_before_section_title');
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('section-title.php');
			do_action('eventful_for_elementor_after_section_title');
			$section_title = apply_filters('eventful_for_elementor_filter_section_title', ob_get_clean());
			echo wp_kses_post($section_title);
		}
	}

	/**
	 * Preloader
	 *
	 * @param bool $preloader show preloader.
	 * @return void
	 */
	public static function eventful_for_elementor_preloader($preloader)
	{
		if ($preloader && !is_admin()) {
			ob_start();
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('preloader.php');
			$preloader = apply_filters('eventful_for_elementor_preloader', ob_get_clean());
			echo wp_kses_post($preloader);
		}
	}

	/**
	 * The text for a widget, search or filter without any event.
	 *
	 * @return string
	 */
	public static function no_events_text()
	{
		return __('No events found based on your criteria.', 'eventful-for-elementor');
	}

	/**
	 * Status line above the results: empty, or the "no events" text. Eventful's stylesheet
	 * hides the results and the pagination while it has text, so keep it directly before
	 * `.efpe-events`. It is on the page before a search fills it (efpe_no_events() in
	 * efpe-common.js), so screen readers announce the change.
	 *
	 * @param array|object $efpe_query Events, or a query with them.
	 * @return void
	 */
	public static function no_events_status($efpe_query)
	{
		$events = is_array($efpe_query) ? $efpe_query : $efpe_query->posts;
		echo '<div class="efpe-no-events" role="status">' . ($events ? '' : esc_html(self::no_events_text())) . '</div>';
	}

	/**
	 * Get all query posts.
	 *
	 * @param array $options Views options.
	 * @param array $layout Layout preset.
	 * @param array $sorter  Event sorting options.
	 * @param object $efpe_query post query.
	 * @param int   $view_id Shortcode ID.
	 * @return void
	 */
	public static function eventful_for_elementor_get_posts($options, $layout_preset, $sorter, $efpe_query, $view_id, $efpe_settings, $start_count = 1)
	{
		// $start_count lets AJAX "Load More" continue the Timeline left / right alternation
		// from where the previous batch ended.
		$efpe_count = (int) $start_count > 0 ? (int) $start_count : 1;
		$all_posts = is_array($efpe_query) ? $efpe_query : $efpe_query->posts;

		// Timeline: optional month / year label between event groups.
		$show_separator = 'timeline' === $layout_preset
			&& !empty(EventfulForElementorPremade::setting('timeline_show_month_separator', $options, $efpe_settings, ''));
		$prev_month_year = '';

		foreach ($all_posts as $key => $post) {
			if ($show_separator) {
				$current_month_year = EventSource::start_date($post->ID, false, 'M Y');
				if ($current_month_year !== $prev_month_year) {
					echo '<div class="timeline-month-separator"><span>' . esc_html($current_month_year) . '</span></div>';
					$prev_month_year = $current_month_year;
				}
			}
			$visitor_count = get_post_meta($post->ID, '_post_views_count', true);
			self::eventful_for_elementor_post_loop($options, $layout_preset, $sorter, $efpe_count, $view_id, $post, $efpe_settings);
			$efpe_count++;
		}
	}

	/**
	 * Table td markup.
	 *
	 * @param  mixed $is_table check table layout.
	 * @return array
	 */
	public static function table_td($is_table = false)
	{
		$td_before = '';
		$td_after  = '';
		if ($is_table) {
			$td_before = '<td>';
			$td_after  = '</td>';
		}
		return array(
			'start' => $td_before,
			'end'   => $td_after,
		);
	}

	/**
	 * Event Loop.
	 *
	 * @param array  $options Views options.
	 * @param string $layout Layout preset.
	 * @param array  $sorter Event sorting options.
	 * @param int    $scode_id Shortcode ID.
	 * @return void
	 */
	public static function eventful_for_elementor_post_loop($options, $layout_preset, $sorter, $efpe_count, $scode_id, $post, $efpe_settings)
	{
		if ('timeline' === $layout_preset) {
			// Odd events sit on one side of the centre line, even events on the other.
			$timeline_class = 'timeline_layout ' . ((0 !== $efpe_count % 2) ? 'timeline-left' : 'timeline-right');
			echo '<div class="' . esc_attr($timeline_class) . '">';
			self::eventful_for_elementor_item_markup($options, $layout_preset, $sorter, $efpe_count, $scode_id, $post, $efpe_settings);
			echo '</div>';
			return;
		}

		self::eventful_for_elementor_item_markup($options, $layout_preset, $sorter, $efpe_count, $scode_id, $post, $efpe_settings);
	}

	/**
	 * One event with the card / list markup (Custom Content Fields or a pre-made design).
	 *
	 * Split out of the loop above so a layout that wraps each event in markup of its own —
	 * the Timeline — can do so without duplicating any of this.
	 *
	 * @param array  $options       Widget settings.
	 * @param string $layout_preset The resolved layout name.
	 * @param array  $sorter        Event content sorting options.
	 * @param int    $efpe_count    1-based index of this event in the loop.
	 * @param int    $scode_id      Widget ID.
	 * @param object $post          The event post.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @return void
	 */
	public static function eventful_for_elementor_item_markup($options, $layout_preset, $sorter, $efpe_count, $scode_id, $post, $efpe_settings)
	{
		// Strip Pro-only image features (zoom, image mode, media replace) in the free version.
		$options       = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($options);
		$efpe_settings = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($efpe_settings);
		$thumb_zoom 			= isset($efpe_settings['thumb_zoom']) ? $efpe_settings['thumb_zoom'] : $options['thumb_zoom'];
		$thumb_gray_scale 		= isset($efpe_settings['thumb_gray_scale']) ? $efpe_settings['thumb_gray_scale'] : $options['thumb_gray_scale'];
		$content_orientation 	= isset($efpe_settings['content_orientation']) ? $efpe_settings['content_orientation'] : $options['content_orientation'];
		$visitor_count     		= get_post_meta($post->ID, '_post_views_count', true);

		// Pre-made Templates replace the Content Fields markup entirely: one of the ready-made
		// designs is rendered instead, driven by the Template Styles controls.
		if (EventfulForElementorPremade::is_premade($options, $efpe_settings)) {
			$item_wrapper_class = 'efpe-item efpe-item-' . $post->ID;
			if (EventSource::meta($post->ID, 'META_FEATURED')) {
				$item_wrapper_class .= ' eventful_featured';
			}
			if ($thumb_zoom && 'none' !== $thumb_zoom) {
				$item_wrapper_class .= ' ' . $thumb_zoom;
			}
			if ($thumb_gray_scale && 'none' !== $thumb_gray_scale) {
				$item_wrapper_class .= ' ' . $thumb_gray_scale;
			}
?>
			<div class="<?php if (self::eventful_for_elementor_is_slide_layout($layout_preset)) : ?>swiper-slide swiper-lazy<?php endif; ?>">
				<?php EventfulForElementorPremade::render($options, $efpe_settings, $post, $layout_preset, $item_wrapper_class); ?>
			</div>
<?php
			return;
		}

		if ((self::eventful_for_elementor_is_slide_layout($layout_preset) || 'grid_layout' === $layout_preset) && 'default' === $content_orientation) {
?>
			<div class="efpe-item <?php echo esc_attr($thumb_gray_scale); ?> <?php echo esc_attr($thumb_zoom); ?> <?php if (self::eventful_for_elementor_is_slide_layout($layout_preset)) : ?> swiper-slide swiper-lazy <?php endif; ?>">

				<div class="ta-efpe-post efp-item-<?php echo esc_attr($post->ID); ?>" data-id="<?php echo esc_attr($post->ID); ?>">

					<?php
					self::eventful_for_elementor_post_content_with_thumb($sorter, $layout_preset, $visitor_count, $scode_id, $post, $options, $efpe_settings);
					?>
				</div>
			</div>
		<?php
		} else {
			$animation_class = '';
			if (('overlay' === $content_orientation || 'overlay-box' === $content_orientation)) {
				$animation_class = ('on_hover' === EventfulForElementorFunctions::eventful_for_elementor_metabox_value('post_overlay_content_visibility', $options)) ? EventfulForElementorFunctions::eventful_for_elementor_metabox_value('post_animation', $options) . ' animated' : '';
			}
			if (in_array($layout_preset, array('list_layout', 'minimal_list', 'zigzag_layout'), true)) {
				$animation_class = '';
			}
		?>
			<div class="<?php if (self::eventful_for_elementor_is_slide_layout($layout_preset)) : ?> swiper-slide swiper-lazy swiper-lazy-loaded <?php endif; ?>">

				<div class="<?php echo esc_attr(self::eventful_for_elementor_alt_post_class($layout_preset, $content_orientation, $options, $efpe_settings)); ?> <?php echo esc_attr($thumb_zoom); ?> <?php echo esc_attr($thumb_gray_scale); ?> efpe-item-<?php echo esc_attr($post->ID); ?>" data-id="<?php echo esc_attr($post->ID); ?>">
					<div class="ta-efpe-post">
						<?php
						self::eventful_for_elementor_post_thumb_html($sorter, $post, $options, $efpe_settings, $layout_preset);
						?>
						<div class="eventful__item__details <?php echo esc_html($animation_class); ?>">
							<?php
							self::eventful_for_elementor_post_content_without_thumb($sorter, $layout_preset, $visitor_count, $scode_id, $post, $options, $efpe_settings);
							?>
						</div>
					</div>
				</div>
			</div>
<?php
		}
	}

	/**
	 * PCP shortcode markup wrapper classes.
	 *
	 * @param string $layout_preset The selected layout name.
	 * @param int    $shortcode_id The shortcode ID.
	 *
	 */
	public static function eventful_for_elementor_wrapper_classes($layout_preset, $shortcode_id, $grid_style = null, $item_same_height_class = '')
	{
		$wrapper_class = "ta-efpe-section efpe-wrapper-{$shortcode_id}";
		switch ($layout_preset) {
			case 'carousel_layout':
				$wrapper_class .= " efpe-carousel-wrapper{$item_same_height_class}";
				break;
			case 'slider':
				$wrapper_class .= " efpe-carousel-wrapper efpe-slider-wrapper{$item_same_height_class}";
				break;
			case 'minimal_list':
				$wrapper_class .= ' efpe-minimal-list-wrapper';
				break;
			case 'timeline':
				// $grid_style carries the timeline direction for this layout.
				$wrapper_class .= ' efpe-timeline-wrapper ' . ('horizontal' === $grid_style ? 'horizontal_timeline' : 'vertical_timeline') . $item_same_height_class;
				break;
			case 'grid_layout':
				$wrapper_class .= 'even' === $grid_style ? ' efpe-even' : ' efpe-masonry';
				$wrapper_class .= $item_same_height_class;
				break;
		}

		echo esc_attr($wrapper_class);
	}

	/**
	 * Shortcode Wrapper data attributes.
	 *
	 * @param int    $shortcode_id The shortcode ID.
	 * @return void
	 */
	public static function wrapper_data($pagination_type, $pagination_type_mobile, $shortcode_id, $options, $layout_preset)
	{
		$settings_args = [];
		$wrapper_data = '';
		if ($pagination_type) {
			$wrapper_data .= " data-pagination={$pagination_type}";
		}
		if ($pagination_type_mobile) {
			$wrapper_data .= " data-pagination_mobile={$pagination_type_mobile}";
		}
		if ($shortcode_id) {
			$wrapper_data .= " data-sid={$shortcode_id}";
		}
		// Slide layouts show every event in one Swiper, so they carry no per-page count.
		// The Carousel was named here directly; the Slider has the same shape and does not
		// register the Pagination controls either, so it is covered by the same test.
		if (!self::eventful_for_elementor_is_slide_layout($layout_preset)) {
			if ($options['post_per_page']) {
				$wrapper_data .= " data-post_per_page={$options['post_per_page']}";
			}
		}
		if ($options['eventful_for_elementor_post_limit']) {
			$wrapper_data .= " data-eventful_for_elementor_post_limit={$options['eventful_for_elementor_post_limit']}";
		}

		$settings_args['layout_preset'] = $layout_preset;
		$settings_args['post_list_orientation'] = isset($options['post_list_orientation']) ? $options['post_list_orientation'] : "";
		$settings_args['eventful_for_elementor_exclude_post_set'] = isset($options['eventful_for_elementor_exclude_post_set']) ? $options['eventful_for_elementor_exclude_post_set'] : '';
		$settings_args['eventful_for_elementor_exclude_too'] = isset($options['eventful_for_elementor_exclude_too']) ? $options['eventful_for_elementor_exclude_too'] : '';
		$settings_args['eventful_for_elementor_event_type'] = isset($options['eventful_for_elementor_event_type']) ? $options['eventful_for_elementor_event_type'] : '';
		$settings_args['content_orientation'] = isset($options['content_orientation']) ? $options['content_orientation'] : '';
		$settings_args['show_title'] = isset($options['show_title']) ? $options['show_title'] : '';
		$settings_args['show_image'] = isset($options['show_image']) ? $options['show_image'] : '';
		$settings_args['post_thumbnail_size'] = isset($options['post_thumbnail_size']) ? $options['post_thumbnail_size'] : '';
		$settings_args['post_thumbnail_custom_dimension'] = isset($options['post_thumbnail_custom_dimension']) ? $options['post_thumbnail_custom_dimension'] : '';
		$settings_args['eventful_for_elementor_page_link_type'] = isset($options['eventful_for_elementor_page_link_type']) ? $options['eventful_for_elementor_page_link_type'] : '';
		$settings_args['eventful_for_elementor_link_target'] = isset($options['eventful_for_elementor_link_target']) ? $options['eventful_for_elementor_link_target'] : '';
		$settings_args['eventful_for_elementor_link_rel'] = isset($options['eventful_for_elementor_link_rel']) ? $options['eventful_for_elementor_link_rel'] : '';
		$settings_args['thumb_meta_position'] = isset($options['thumb_meta_position']) ? $options['thumb_meta_position'] : '';
		$settings_args['thumb_lazy_load'] = isset($options['thumb_lazy_load']) ? $options['thumb_lazy_load'] : '';
		$settings_args['load_2x_image'] = isset($options['load_2x_image']) ? $options['load_2x_image'] : '';
		$settings_args['thumb_src_replace'] = isset($options['thumb_src_replace']) ? $options['thumb_src_replace'] : '';
		$settings_args['thumb_zoom'] = isset($options['thumb_zoom']) ? $options['thumb_zoom'] : '';
		$settings_args['thumb_gray_scale'] = isset($options['thumb_gray_scale']) ? $options['thumb_gray_scale'] : '';
		$settings_args['show_content'] = isset($options['show_content']) ? $options['show_content'] : '';
		$settings_args['content_type'] = isset($options['content_type']) ? $options['content_type'] : '';
		$settings_args['content_length_type'] = isset($options['content_length_type']) ? $options['content_length_type'] : '';
		$settings_args['content_limit'] = isset($options['content_limit']) ? $options['content_limit'] : '';
		$settings_args['content_characters_limit'] = isset($options['content_characters_limit']) ? $options['content_characters_limit'] : '';
		$settings_args['strip_tags'] = isset($options['strip_tags']) ? $options['strip_tags'] : '';
		$settings_args['allow_tag_name'] = isset($options['allow_tag_name']) ? $options['allow_tag_name'] : '';
		$settings_args['content_ellipsis'] = isset($options['content_ellipsis']) ? $options['content_ellipsis'] : '';
		$settings_args['show_read_more'] = isset($options['show_read_more']) ? $options['show_read_more'] : '';
		$settings_args['read_more_type'] = isset($options['read_more_type']) ? $options['read_more_type'] : '';
		$settings_args['read_more_text'] = isset($options['read_more_text']) ? $options['read_more_text'] : '';
		$settings_args['content_alignment'] = isset($options['content_alignment']) ? $options['content_alignment'] : '';
		$settings_args['show_meta'] = isset($options['show_meta']) ? $options['show_meta'] : '';
		$settings_args['meta_data'] = isset($options['meta_data']) ? $options['meta_data'] : '';
		$settings_args['select_author'] = isset($options['select_author']) ? $options['select_author'] : '';
		$settings_args['author_live_filters'] = isset($options['author_live_filters']) ? $options['author_live_filters'] : '';
		$settings_args['author_filter_style'] = isset($options['author_filter_style']) ? $options['author_filter_style'] : '';
		$settings_args['author_filter_label'] = isset($options['author_filter_label']) ? $options['author_filter_label'] : '';
		$settings_args['author_rename_all_text'] = isset($options['author_rename_all_text']) ? $options['author_rename_all_text'] : '';
		$settings_args['author_hide_empty'] = isset($options['author_hide_empty']) ? $options['author_hide_empty'] : '';
		$settings_args['author_show_count'] = isset($options['author_show_count']) ? $options['author_show_count'] : '';
		$settings_args['author_live_filter_align'] = isset($options['author_live_filter_align']) ? $options['author_live_filter_align'] : '';
		$settings_args['select_not_author'] = isset($options['select_not_author']) ? $options['select_not_author'] : '';
		$settings_args['author_icon'] = isset($options['author_icon']) ? $options['author_icon'] : '';
		$settings_args['eventful_for_elementor_live_filter_align'] = isset($options['eventful_for_elementor_live_filter_align']) ? $options['eventful_for_elementor_live_filter_align'] : '';
		$settings_args['select_status'] = isset($options['select_status']) ? $options['select_status'] : '';
		$settings_args['select_date'] = isset($options['select_date']) ? $options['select_date'] : '';
		$settings_args['select_post_specific_date'] = isset($options['select_post_specific_date']) ? $options['select_post_specific_date'] : '';
		$settings_args['select_post_date_from'] = isset($options['select_post_date_from']) ? $options['select_post_date_from'] : '';
		$settings_args['select_post_date_to'] = isset($options['select_post_date_to']) ? $options['select_post_date_to'] : '';
		$settings_args['select_specific_month'] = isset($options['select_specific_month']) ? $options['select_specific_month'] : '';
		$settings_args['select_post_specific_year'] = isset($options['select_post_specific_year']) ? $options['select_post_specific_year'] : '';
		$settings_args['eventful_for_elementor_set_post_keyword'] = isset($options['eventful_for_elementor_set_post_keyword']) ? $options['eventful_for_elementor_set_post_keyword'] : '';
		$settings_args['add_search_filter_post'] = isset($options['add_search_filter_post']) ? $options['add_search_filter_post'] : '';
		$settings_args['keyword_filter_label'] = isset($options['keyword_filter_label']) ? $options['keyword_filter_label'] : '';
		$settings_args['keyword_live_filter_align'] = isset($options['keyword_live_filter_align']) ? $options['keyword_live_filter_align'] : '';
		$settings_args['meta_separator'] = isset($options['meta_separator']) ? $options['meta_separator'] : '';
		$settings_args['meta_date_format'] = isset($options['meta_date_format']) ? $options['meta_date_format'] : '';
		$settings_args['meta_custom_date_format'] = isset($options['meta_custom_date_format']) ? $options['meta_custom_date_format'] : '';
		$settings_args['date_icon'] = isset($options['date_icon']) ? $options['date_icon'] : '';
		$settings_args['meta_categories'] = isset($options['meta_categories']) ? $options['meta_categories'] : '';
		$settings_args['categories_icon'] = isset($options['categories_icon']) ? $options['categories_icon'] : '';
		$settings_args['comments_icon'] = isset($options['comments_icon']) ? $options['comments_icon'] : '';
		$settings_args['word_per_minute'] = isset($options['word_per_minute']) ? $options['word_per_minute'] : '';
		$settings_args['reading_time_postfix'] = isset($options['reading_time_postfix']) ? $options['reading_time_postfix'] : '';
		$settings_args['reading_time_icon'] = isset($options['reading_time_icon']) ? $options['reading_time_icon'] : '';
		$settings_args['show_social_share'] = isset($options['show_social_share']) ? $options['show_social_share'] : '';
		$settings_args['social_sharing_media'] = isset($options['social_sharing_media']) ? $options['social_sharing_media'] : '';
		$settings_args['eventful_for_elementor_advanced_filter'] = isset($options['eventful_for_elementor_advanced_filter']) ? $options['eventful_for_elementor_advanced_filter'] : '';
		$settings_args['taxonomy_options'] = isset($options['taxonomy_options']) ? $options['taxonomy_options'] : '';
		$settings_args['taxonomy_relation'] = isset($options['taxonomy_relation']) ? $options['taxonomy_relation'] : '';
		// New advanced-filtering repeater shape (must be passed through to AJAX handlers).
		$settings_args['eventful_for_elementor_advanced_filter_enable'] = isset($options['eventful_for_elementor_advanced_filter_enable']) ? $options['eventful_for_elementor_advanced_filter_enable'] : '';
		$settings_args['filter_options_group'] = isset($options['filter_options_group']) ? $options['filter_options_group'] : '';
		$settings_args['eventful_for_elementor_filter_by_keyword'] = isset($options['eventful_for_elementor_filter_by_keyword']) ? $options['eventful_for_elementor_filter_by_keyword'] : '';
		$settings_args['keyword_filter_placeholder'] = isset($options['keyword_filter_placeholder']) ? $options['keyword_filter_placeholder'] : '';
		$settings_args['keyword_show_reset_button'] = isset($options['keyword_show_reset_button']) ? $options['keyword_show_reset_button'] : '';
		$settings_args['keyword_reset_button_text'] = isset($options['keyword_reset_button_text']) ? $options['keyword_reset_button_text'] : '';
		$settings_args['hide_free_events'] = isset($options['hide_free_events']) ? $options['hide_free_events'] : '';
		$settings_args['hide_event_without_thumbnail'] = isset($options['hide_event_without_thumbnail']) ? $options['hide_event_without_thumbnail'] : '';
		if ('carousel_layout' != $layout_preset) {
			$settings_args['show_post_pagination'] = isset($options['show_post_pagination']) ? $options['show_post_pagination'] : '';
			$settings_args['post_pagination_type'] = isset($options['post_pagination_type']) ? $options['post_pagination_type'] : '';
		}
		$settings_args['show_event_meta'] = isset($options['show_event_meta']) ? $options['show_event_meta'] : '';
		$settings_args['event_meta_data'] = isset($options['event_meta_data']) ? $options['event_meta_data'] : '';
		$settings_args['venue_settings'] = isset($options['venue_settings']) ? $options['venue_settings'] : '';
		$settings_args['venue_map_link'] = isset($options['venue_map_link']) ? $options['venue_map_link'] : '';
		$settings_args['event_venue_icon'] = isset($options['event_venue_icon']) ? $options['event_venue_icon'] : '';
		$settings_args['event_organizer_icon'] = isset($options['event_organizer_icon']) ? $options['event_organizer_icon'] : '';
		$settings_args['event_price_icon'] = isset($options['event_price_icon']) ? $options['event_price_icon'] : '';
		$settings_args['event_date_icon'] = isset($options['event_date_icon']) ? $options['event_date_icon'] : '';
		$settings_args['event_fildes_date_type'] = isset($options['event_fildes_date_type']) ? $options['event_fildes_date_type'] : '';
		$settings_args['event_fildes_date_format'] = isset($options['event_fildes_date_format']) ? $options['event_fildes_date_format'] : '';
		$settings_args['eventful_for_elementor_custom_event_date_format'] = isset($options['eventful_for_elementor_custom_event_date_format']) ? $options['eventful_for_elementor_custom_event_date_format'] : '';
		$settings_args['event_meta_separator'] = isset($options['event_meta_separator']) ? $options['event_meta_separator'] : '';
		// Filter by URL Parameter has to hold on AJAX pagination / live filters too.
		$settings_args['efpe_url_filter_enable'] = isset($options['efpe_url_filter_enable']) ? $options['efpe_url_filter_enable'] : '';
		$settings_args['efpe_url_filter_param'] = isset($options['efpe_url_filter_param']) ? $options['efpe_url_filter_param'] : '';
		$settings_args['efpe_url_filter_taxonomy'] = isset($options['efpe_url_filter_taxonomy']) ? $options['efpe_url_filter_taxonomy'] : '';
		$settings_args['efpe_url_filter_field'] = isset($options['efpe_url_filter_field']) ? $options['efpe_url_filter_field'] : '';
		$settings_args['efpe_url_filter_fallback'] = isset($options['efpe_url_filter_fallback']) ? $options['efpe_url_filter_fallback'] : '';
		// Match Current Page's Terms, likewise.
		foreach (array('efpe_current_terms_enable', 'efpe_current_terms_taxonomies', 'efpe_current_terms_relation', 'efpe_current_terms_fallback') as $key) {
			$settings_args[$key] = isset($options[$key]) ? $options[$key] : '';
		}
		// Which events the widget shows, and the Timeline's month labels, have to hold on search
		// and filters too.
		foreach (array('event_filter', 'eventful_for_elementor_include_only_posts', 'timeline_show_month_separator') as $key) {
			$settings_args[$key] = isset($options[$key]) ? $options[$key] : '';
		}
		// Pre-made Templates — every Template Styles control has to survive an AJAX request
		// (pagination / live filter), where the widget settings are no longer available.
		foreach (
			array(
				'template_style',
				'theme_style',
				'theme_style_minimal_list',
				'event_thumb_meta_color_featured',
				'event_thumb_meta_color_non_featured',
				'template_content_alignment',
				'event_thumb_meta_background',
				'event_thumb_meta_background_gradient',
				'event_thumb_meta_background_direction',
				'event_category_display',
				'event_title_display',
				'template_title_limit',
				'template_title_limit_unit',
				'event_content_display',
				'template_content_type',
				'template_content_length',
				'template_content_length_unit',
				'event_venue_display',
				'event_price_display',
				'event_price_position',
				'event_read_more_button_display',
				'event_read_more_button_label',
			) as $premade_key
		) {
			$settings_args[$premade_key] = isset($options[$premade_key]) ? $options[$premade_key] : '';
		}
		$wrapper_data .= ' data-eventful_for_elementor_settings="' . esc_attr(wp_json_encode($settings_args)) . '"';

		echo wp_kses_post($wrapper_data);
	}

	/**
	 * Full html show.
	 *
	 * @param array  $view_options all options.
	 * @param array  $layout show layout.
	 * @param array  $efpe_gl_id Shortcode ID.
	 * @param array  $section_title section title.
	 * @param object $query layout query.
	 */
	public static function eventful_for_elementor_html_show($view_options, $layout_preset, $efpe_gl_id, $query = array())
	{
		// The widget renders nothing at all without The Events Calendar; every
		// query below goes through EventSource::query().
		if (!EventSource::is_ready()) {
			if (function_exists('is_admin') && is_admin()) {
				echo '<p>' . esc_html__('Eventful requires The Events Calendar to be installed and activated.', 'eventful-for-elementor') . '</p>';
			}
			return;
		}

		// Strip Pro-only features (Same Height, zoom, image mode, media replace) in the free version.
		$view_options = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($view_options);
		$options              	= $view_options;
		// Initialize sanitized settings
		$efpe_settings = isset($_POST['eventful_for_elementor_settings']) ? wp_unslash($_POST['eventful_for_elementor_settings']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- Array of widget settings, read while rendering an AJAX response whose handler verifies the nonce first; each value is escaped where it is rendered.
		$efpe_settings = EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings($efpe_settings);
		$view_post_per_page 	= isset($view_options['post_per_page']) ? $view_options['post_per_page'] : 12;
		$event_per_page          = isset($_POST['post_per_page']) ? sanitize_text_field(wp_unslash($_POST['post_per_page'])) : $view_post_per_page; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Read while rendering an AJAX response whose handler verifies the nonce first.
		$efpe_event_limit        = isset($_POST['eventful_for_elementor_post_limit']) ? sanitize_text_field(wp_unslash($_POST['eventful_for_elementor_post_limit'])) : $view_options['eventful_for_elementor_post_limit']; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Read while rendering an AJAX response whose handler verifies the nonce first.
		$grid_style           	= isset($view_options['eventful_for_elementor_grid_style']) ? $view_options['eventful_for_elementor_grid_style'] : 'even';
		$event_content_sorter  	= isset($view_options['event_content_sorter']) ? $view_options['event_content_sorter'] : '';
		$efpe_content_position 	= isset($view_options['post_content_orientation']) ? $view_options['post_content_orientation'] : '';
		$carousel_style_columns_margin  	= isset($view_options['carousel_style_columns_margin']) ? $view_options['carousel_style_columns_margin'] : '';
		$margin_between_post  	= !empty($carousel_style_columns_margin['size']) ? $carousel_style_columns_margin['size'] : 15;
		$show_preloader       	= !empty($view_options['show_preloader']) ? $view_options['show_preloader'] : 0;
		$item_same_height_class = !empty($view_options['item_same_height']) ? ' eventful_for_elementor_same_height ' : '';
		$show_section_title     = isset($view_options['section_title']) && 'yes' === $view_options['section_title'];
		$section_title_text     = isset($view_options['section_title_text']) ? $view_options['section_title_text'] : '';
		$section_title_tag      = isset($view_options['section_title_tag']) && '' !== $view_options['section_title_tag'] ? $view_options['section_title_tag'] : 'h2';


		$query_args                         = EventfulForElementorQueryinside::get_filtered_content($view_options, $efpe_gl_id, $layout_preset, $event_per_page, $efpe_event_limit, $efpe_settings);
		$efpe_query   = EventSource::query($query_args);
		$total_count_args                   = $query_args;
		$total_count_args['posts_per_page'] = -1;
		unset($total_count_args['offset'], $total_count_args['paged']);
		$events_found                   = count(EventSource::query($total_count_args));
		// Pagination.
		$show_pagination = isset($view_options['show_post_pagination']) ? $view_options['show_post_pagination'] : true;
		if ('filter_layout' === $layout_preset) {
			$pagination_type        = isset($view_options['filter_pagination_type']) ? $view_options['filter_pagination_type'] : '';
			$pagination_type_mobile = isset($view_options['filter_pagination_type']) ? $view_options['filter_pagination_type'] : '';
		} else {
			$pagination_type        = isset($view_options['post_pagination_type']) ? $view_options['post_pagination_type'] : 'ajax_load_more';
			$pagination_type_mobile = isset($view_options['post_pagination_type_mobile']) ? $view_options['post_pagination_type_mobile'] : 'ajax_load_more';
		}
		$accordion_mode  = isset($view_options['accordion_mode']) ? $view_options['accordion_mode'] : '';
		$advanced_filter = isset($view_options['eventful_for_elementor_advanced_filter']) ? $view_options['eventful_for_elementor_advanced_filter'] : false;

		$efpe_lang = '';
		if (function_exists('pll_current_language')) {
			$efpe_lang = pll_current_language();
		}

		// Carousel modes this plugin runs. A mode only Eventful Pro has (Multi Row), still saved
		// in a widget after switching to the free plugin, falls back to Standard: carousel
		// scripts start Standard, Center and Ticker only, so the carousel was left uninitialised.
		// Done here rather than in carousel.php so theme template overrides get it too.
		if (isset($view_options['carousel_mode']) && !in_array($view_options['carousel_mode'], array('standard', 'center', 'ticker'), true)) {
			$view_options['carousel_mode'] = 'standard';
		}

		if (self::eventful_for_elementor_is_slide_layout($layout_preset)) {
			// The Slider runs through the carousel template, as it does in Eventful.
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('carousel.php');
		} elseif ('grid_layout' === $layout_preset) {
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('grid.php');
		} elseif ('minimal_list' === $layout_preset) {
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('list.php');
			self::list_stack_script($view_options);
		} elseif ('timeline' === $layout_preset) {
			include EventfulForElementorFunctions::eventful_for_elementor_locate_template('timeline.php');
		}
	}

	/**
	 * Stack on Mobile (List and Minimal List): sets efpe-list-stacked on the widget before the
	 * first paint, so a stacked list does not jump when efpe-common.js takes over (it keeps
	 * the class in step as the list is resized). Only printed when the switch is on.
	 *
	 * @param array $view_options Widget settings.
	 */
	public static function list_stack_script($view_options)
	{
		if (empty($view_options['list_stack_on_mobile']) || 'yes' !== $view_options['list_stack_on_mobile']) {
			return;
		}
		$breakpoint = isset($view_options['list_stack_breakpoint']) ? absint($view_options['list_stack_breakpoint']) : 767;
		if ($breakpoint < 1) {
			$breakpoint = 767;
		}
		$js = '(function(s){var w=s&&s.closest(".elementor-widget"),l=w&&w.querySelector(".ta-efpe-section");if(l){w.classList.toggle("efpe-list-stacked",l.getBoundingClientRect().width<=' . $breakpoint . ');}})(document.currentScript);';
		wp_print_inline_script_tag($js);
	}
}
