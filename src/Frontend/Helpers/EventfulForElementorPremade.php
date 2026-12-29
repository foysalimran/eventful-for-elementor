<?php

namespace ThemeAtelier\EventfulForElementor\Frontend\Helpers;

use ThemeAtelier\EventfulForElementor\Includes\EventSource;

/**
 * Pre-made Template helpers.
 *
 * The "Pre-made Templates" mode renders one of the ready-made designs
 * (templates/theme/grid/theme-*.php, shared by the Grid and Carousel widgets) instead of
 * the Content Fields driven "Custom" markup. Every design shares the same data preparation
 * and the same small building blocks, so all of it lives here once and the design
 * templates only deal with markup.
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/Frontend/Helpers
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
	die;
}

class EventfulForElementorPremade
{
	/**
	 * The design ids shipped with the plugin.
	 *
	 * @var array
	 */
	const THEMES = array('theme-one', 'theme-two', 'theme-three');

	/**
	 * Designs added on top of THEMES, by design group: Grid Template Four (Ticket, since
	 * 2.5.0), Minimal List Template Four (since 2.4.0) and Five (Launch Countdown, since 2.5.0).
	 *
	 * @var array
	 */
	const EXTRA_THEMES = array(
		'grid'         => array('theme-four'),
		'minimal-list' => array('theme-four', 'theme-five'),
	);

	/**
	 * Resolve a widget setting.
	 *
	 * On the front end the values come from the widget settings (`$options`); during an AJAX
	 * request (pagination / live filter) the widget is not available, so the values are read
	 * back from the serialized settings carried on the wrapper (`$efpe_settings`) — the same
	 * precedence used everywhere else in the plugin.
	 *
	 * @param string $key           Setting id.
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @param mixed  $default       Value used when the setting was never saved.
	 * @return mixed
	 */
	public static function setting($key, $options, $efpe_settings, $default = '')
	{
		if (is_array($efpe_settings) && isset($efpe_settings[$key]) && '' !== $efpe_settings[$key]) {
			return $efpe_settings[$key];
		}
		if (is_array($options) && isset($options[$key]) && '' !== $options[$key]) {
			return $options[$key];
		}
		// A saved "off" switcher is an empty string, so an explicitly stored key still wins
		// over the default.
		if (is_array($efpe_settings) && array_key_exists($key, $efpe_settings)) {
			return $efpe_settings[$key];
		}
		if (is_array($options) && array_key_exists($key, $options)) {
			return $options[$key];
		}
		return $default;
	}

	/**
	 * Whether the widget is in Pre-made Templates mode.
	 *
	 * @param array $options       Widget settings.
	 * @param array $efpe_settings Serialized settings from the AJAX request.
	 * @return bool
	 */
	public static function is_premade($options, $efpe_settings)
	{
		return 'pre-made' === self::setting('template_style', $options, $efpe_settings, 'custom');
	}

	/**
	 * The selected design id, validated against the shipped designs.
	 *
	 * @param array $options       Widget settings.
	 * @param array $efpe_settings Serialized settings from the AJAX request.
	 * @return string
	 */
	public static function theme_style($options, $efpe_settings, $layout_preset = '')
	{
		// Each layout with its own design set keeps its own control, so switching layout
		// does not carry a design across. Only the Minimal List has one here; the List,
		// Table and Accordion design sets are Pro.
		$keys  = array(
			'minimal_list' => 'theme_style_minimal_list',
		);
		$key   = isset($keys[$layout_preset]) ? $keys[$layout_preset] : 'theme_style';
		$theme = self::setting($key, $options, $efpe_settings, 'theme-one');

		return in_array($theme, self::themes($layout_preset), true) ? $theme : 'theme-one';
	}

	/**
	 * Every design id a layout preset offers.
	 *
	 * @param string $layout_preset Resolved layout preset.
	 * @return array
	 */
	public static function themes($layout_preset)
	{
		$group = self::theme_group($layout_preset);

		return isset(self::EXTRA_THEMES[$group]) ? array_merge(self::THEMES, self::EXTRA_THEMES[$group]) : self::THEMES;
	}

	/**
	 * Template directory for a layout preset. The Grid, Carousel and Slider share the grid
	 * designs; the Minimal List has its own.
	 *
	 * @param string $layout_preset Resolved layout preset.
	 * @return string
	 */
	public static function theme_group($layout_preset)
	{
		return ('minimal_list' === $layout_preset) ? 'minimal-list' : 'grid';
	}

	/**
	 * Render one event with the selected pre-made design.
	 *
	 * @param array  $options            Widget settings.
	 * @param array  $efpe_settings      Serialized settings from the AJAX request.
	 * @param object $post               The event post.
	 * @param string $layout_preset      Resolved layout preset.
	 * @param string $item_wrapper_class Shared item classes (effects / featured).
	 * @return void
	 */
	public static function render($options, $efpe_settings, $post, $layout_preset, $item_wrapper_class)
	{
		$theme = self::theme_style($options, $efpe_settings, $layout_preset);
		$group = self::theme_group($layout_preset);
		$data  = self::prepare($options, $efpe_settings, $post, $layout_preset, $theme);

		$template = EventfulForElementorFunctions::eventful_for_elementor_locate_template('theme/' . $group . '/' . $theme . '.php');

		if (!file_exists($template)) {
			return;
		}

		include $template;
	}

	/**
	 * Collect everything a design template needs.
	 *
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @param object $post          The event post.
	 * @param string $layout_preset Resolved layout preset.
	 * @param string $theme         Design id.
	 * @return array
	 */
	public static function prepare($options, $efpe_settings, $post, $layout_preset, $theme)
	{
		$featured     = self::setting('event_thumb_meta_color_featured', $options, $efpe_settings, '#222222');
		$non_featured = self::setting('event_thumb_meta_color_non_featured', $options, $efpe_settings, '#222222');
		$featured     = !empty($featured) ? $featured : '#222222';
		$non_featured = !empty($non_featured) ? $non_featured : '#222222';
		$alignment    = self::setting('template_content_alignment', $options, $efpe_settings, 'left');
		$alignment    = in_array($alignment, array('left', 'center', 'right'), true) ? $alignment : 'left';

		$link_type   = self::setting('eventful_for_elementor_page_link_type', $options, $efpe_settings, 'single_page');
		$link_target = self::setting('eventful_for_elementor_link_target', $options, $efpe_settings, '_self');
		$link_rel    = self::setting('eventful_for_elementor_link_rel', $options, $efpe_settings, '');
		$permalink   = get_permalink($post);

		$link_attr = '';
		if ('none' !== $link_type) {
			$link_attr = 'href="' . esc_url($permalink) . '" target="' . esc_attr($link_target ? $link_target : '_self') . '"';
			if ('yes' === $link_rel || '1' === (string) $link_rel) {
				$link_attr .= ' rel="nofollow"';
			}
		}

		$venue_details = EventSource::venue_details($post->ID);
		$venue_details = (is_array($venue_details) && array_key_exists('linked_name', $venue_details))
			? implode(',', $venue_details)
			: '';

		$data = array(
			'theme'            => $theme,
			'layout_preset'    => $layout_preset,
			'featured'         => $featured,
			'non_featured'     => $non_featured,
			'alignment'        => $alignment,
			'wrapper_style'    => '--featured:' . $featured . ';--non_featured:' . $non_featured . ';--content_alignment:' . $alignment . ';',
			'link_type'        => $link_type,
			'link_attr'        => $link_attr,
			'permalink'        => $permalink,
			'image'            => EventfulForElementorFunctions::eventful_for_elementor_sized_thumb($options, $post->ID, $efpe_settings),
			'show_image'       => (bool) self::setting('show_image', $options, $efpe_settings, 'yes'),
			'title'            => self::title($options, $efpe_settings, $post),
			'content'          => self::content($options, $efpe_settings, $post),
			'content_type'     => self::setting('template_content_type', $options, $efpe_settings, 'limit_content'),
			'venue_details'    => $venue_details,
			'venue_id'         => EventSource::venue_id($post->ID),
			'map_link'         => EventSource::map_link($post->ID),
			'price'            => EventSource::cost($post->ID, true),
			'price_position'   => self::setting('event_price_position', $options, $efpe_settings, 'right_side'),
			'read_more_label'  => self::setting('event_read_more_button_label', $options, $efpe_settings, esc_html__('Read More', 'eventful-for-elementor')),
			'show_category'    => (bool) self::setting('event_category_display', $options, $efpe_settings, 'yes'),
			'show_title'       => (bool) self::setting('event_title_display', $options, $efpe_settings, 'yes'),
			'show_content'     => (bool) self::setting('event_content_display', $options, $efpe_settings, 'yes'),
			'show_venue'       => (bool) self::setting('event_venue_display', $options, $efpe_settings, 'yes'),
			'show_price'       => (bool) self::setting('event_price_display', $options, $efpe_settings, 'yes'),
			'show_read_more'   => (bool) self::setting('event_read_more_button_display', $options, $efpe_settings, 'yes'),
			'list_orientation' => self::list_orientation($options, $efpe_settings),
			'day'              => EventSource::start_date($post->ID, false, 'd'),
			'month'            => EventSource::start_date($post->ID, false, 'M'),
		);

		// Venue pages only exist when the post type is public (Events Calendar Pro); otherwise
		// /venue/<slug>/ lands on the home page, so the name is shown without a link.
		$venue_type         = get_post_type_object(EventSource::id('VENUE'));
		$data['venue_url']  = ($data['venue_id'] && $venue_type && $venue_type->publicly_queryable) ? get_permalink($data['venue_id']) : '';
		$data['venue_name'] = $data['venue_id'] ? get_the_title($data['venue_id']) : '';

		return apply_filters('eventful_for_elementor_premade_data', $data, $options, $efpe_settings, $post);
	}

	/**
	 * Event title, honouring the pre-made "Title Length" option.
	 *
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @param object $post          The event post.
	 * @return string
	 */
	public static function title($options, $efpe_settings, $post)
	{
		$title = get_the_title($post->ID);
		$limit = (int) self::setting('template_title_limit', $options, $efpe_settings, 0);

		if ($limit < 1) {
			return $title;
		}

		$unit  = self::setting('template_title_limit_unit', $options, $efpe_settings, 'words');
		$after = apply_filters('eventful_for_elementor_premade_title_limit_after', '...');

		if ('characters' === $unit) {
			return wp_html_excerpt($title, $limit, $after);
		}

		return wp_trim_words($title, $limit, $after);
	}

	/**
	 * Event content, honouring the pre-made "Content Display Type" / "Content Length" options.
	 *
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @param object $post          The event post.
	 * @return string
	 */
	public static function content($options, $efpe_settings, $post)
	{
		$type = self::setting('template_content_type', $options, $efpe_settings, 'limit_content');

		if ('excerpt' === $type) {
			return get_the_excerpt($post);
		}

		$content  = apply_filters('ta_eventful_for_elementor_the_content', $post->post_content); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
		$ellipsis = apply_filters('eventful_for_elementor_premade_content_ellipsis', ' [...]');

		if ('full_content' === $type) {
			return $content;
		}

		$limit = (int) self::setting('template_content_length', $options, $efpe_settings, 20);

		if ($limit < 1) {
			return $content;
		}

		$unit = self::setting('template_content_length_unit', $options, $efpe_settings, 'words');

		// Block markup goes before the cut, never after it.
		$content = EventfulForElementorFunctions::eventful_for_elementor_strip_block_markup($content);

		$trimmed = ('characters' === $unit)
			? EventfulForElementorFunctions::limit_content_chr($content, $limit, $ellipsis)
			: EventfulForElementorFunctions::eventful_for_elementor_limit_text($content, $limit, $ellipsis);

		return force_balance_tags($trimmed);
	}

	/**
	 * Class of the content block. The Grid designs show three lines of the description
	 * (premade-templates.scss); "Full Content" is marked so it shows all of it.
	 *
	 * @param array $data Prepared template data.
	 * @return string
	 */
	public static function content_class($data)
	{
		return 'event__content' . ('full_content' === $data['content_type'] ? ' event__content--full' : '');
	}

	/**
	 * Opening tag of a pre-made item.
	 *
	 * @param array  $data               Prepared template data.
	 * @param object $post               The event post.
	 * @param string $item_wrapper_class Shared item classes (effects / featured).
	 * @param string $extra_class        Extra design specific classes.
	 * @return void
	 */
	public static function open_item($data, $post, $item_wrapper_class, $extra_class = '')
	{
		// `ta-efpe-post` is what the Same Height equalizer and the carousel measure; in the
		// Custom template it is an inner element, here the item itself plays that role. All
		// the styles bound to that class use a descendant combinator, so they do not leak in.
		$classes = trim($item_wrapper_class . ' ta-efpe-post ' . $data['theme'] . ' content_' . $data['alignment'] . ' ' . $extra_class);

		echo '<div style="' . esc_attr($data['wrapper_style']) . '" class="' . esc_attr($classes) . '" data-id="' . esc_attr($post->ID) . '">';
	}

	/**
	 * The linked event image.
	 *
	 * @param array  $data Prepared template data.
	 * @param object $post The event post.
	 * @return void
	 */
	public static function image_html($data, $post)
	{
		if (!$data['show_image'] || empty($data['image']['src'])) {
			return;
		}

		echo '<a ' . wp_kses_post($data['link_attr']) . '>'
			. '<img src="' . esc_url($data['image']['src']) . '" alt="' . esc_attr(wp_strip_all_tags($data['title'])) . '"'
			. ' width="' . esc_attr($data['image']['width']) . '" height="' . esc_attr($data['image']['height']) . '" />'
			. '</a>';
	}

	/**
	 * The `.event__meta` block: event category and start/end time.
	 *
	 * @param array  $data          Prepared template data.
	 * @param object $post          The event post.
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @param bool   $with_date     Whether the time range is part of this block.
	 * @return void
	 */
	public static function meta_html($data, $post, $options, $efpe_settings, $with_date = true)
	{
		if (!$data['show_category'] && !$with_date) {
			return;
		}

		echo '<div class="event__meta">';

		if ($data['show_category']) {
			ob_start();
			self::category($post);
			echo wp_kses_post(apply_filters('eventful_for_elementor_premade_after_taxonomy', ob_get_clean()));
		}

		if ($with_date) {
			ob_start();
			self::date($post, $options, $efpe_settings);
			echo wp_kses_post(apply_filters('eventful_for_elementor_premade_after_date', ob_get_clean()));
		}

		echo '</div>';
	}

	/**
	 * The shared tail of every design: title, content, venue and the price / read-more row.
	 *
	 * @param array  $data          Prepared template data.
	 * @param object $post          The event post.
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @return void
	 */
	public static function body_html($data, $post, $options, $efpe_settings)
	{
		if ($data['show_title']) {
			echo '<div class="event__title"><h2><a ' . wp_kses_post($data['link_attr']) . '>' . wp_kses_post($data['title']) . '</a></h2></div>';
		}

		if ($data['show_content']) {
			$allowed_tags = apply_filters('ta_wp_eventful_for_elementor_allowed_tags', EventfulForElementorFunctions::allowed_tags()); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
			echo '<div class="' . esc_attr(self::content_class($data)) . '">' . wp_kses($data['content'], $allowed_tags) . '</div>';
		}

		if ($data['show_venue'] && !empty($data['venue_details'])) {
			$venue = $data['venue_details'];
			if (!empty($data['map_link'])) {
				$venue .= '<a href="' . esc_url($data['map_link']) . '" target="_blank" rel="nofollow noopener">' . esc_html__(' + Google Map', 'eventful-for-elementor') . '</a>';
			}
			echo '<div class="event__venue"><i class="elementor-icons-manager__tab__item__icon fas fa-map-marker-alt"></i><span class="venue_content">' . wp_kses_post($venue) . '</span></div>';
		}

		if (!$data['show_read_more'] && !$data['show_price']) {
			return;
		}

		$position = $data['price_position'];

		echo '<div class="event__buttons event_price_' . esc_attr($position) . '">';

		if ($data['show_price'] && in_array($position, array('before_read_more', 'left_side'), true)) {
			echo wp_kses_post(self::price_content($data['price'], $post->ID));
		}

		if ($data['show_read_more']) {
			$label = !empty($data['read_more_label']) ? $data['read_more_label'] : esc_html__('Read More', 'eventful-for-elementor');
			echo '<a class="event__btn" ' . wp_kses_post($data['link_attr']) . '>' . wp_kses_post(EventfulForElementorFunctions::read_more_text($label, $post)) . '</a>';
		}

		if ($data['show_price'] && in_array($position, array('after_read_more', 'right_side'), true)) {
			echo wp_kses_post(self::price_content($data['price'], $post->ID));
		}

		echo '</div>';
	}

	/**
	 * The date badge + inline meta used by the Template Three designs.
	 *
	 * @param array  $data          Prepared template data.
	 * @param object $post          The event post.
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @return void
	 */
	public static function date_badge_html($data, $post, $options, $efpe_settings)
	{
		echo '<div class="thumb_meta_wrapper"><span class="date_meta">'
			. '<span class="day">' . esc_html($data['day']) . '</span><br>'
			. '<span class="month">' . esc_html($data['month']) . '</span>'
			. '</span>';

		echo '<div class="event__meta">';

		ob_start();
		self::date($post, $options, $efpe_settings);
		echo wp_kses_post(apply_filters('eventful_for_elementor_premade_after_date', ob_get_clean()));

		if (!empty($data['venue_url'])) {
			echo '<a href="' . esc_url($data['venue_url']) . '"><i class="elementor-icons-manager__tab__item__icon fas fa-map-marker-alt"></i>' . esc_html($data['venue_name']) . '</a>';
		} elseif (!empty($data['venue_name'])) {
			echo '<span class="event__venue"><i class="elementor-icons-manager__tab__item__icon fas fa-map-marker-alt"></i>' . esc_html($data['venue_name']) . '</span>';
		}

		echo '</div></div>';
	}

	/**
	 * The date badge drawn over the event thumbnail.
	 *
	 * Two variants: the stacked day / month block in the top-left corner (Template One) and
	 * the full-width strip across the bottom of the image (Template Two).
	 *
	 * @param object $post     The event post.
	 * @param string $position top_left|thumb_bottom.
	 * @param string $gradient Inline CSS custom properties for the strip gradient.
	 * @return void
	 */
	public static function thumb_meta($post, $position = 'top_left', $gradient = '')
	{
		if ('thumb_bottom' === $position) {
			$icon    = '<i class="elementor-icons-manager__tab__item__icon far fa-clock"></i>';
			$content = '<span class="meta_wrapper">' . $icon
				. '<span class="date">' . esc_html(self::strip_date($post)) . '</span></span>';
		} else {
			$content = '<span class="meta_wrapper">'
				. '<span class="day">' . esc_html(EventSource::start_date($post->ID, false, 'd')) . '</span><br>'
				. '<span class="month">' . esc_html(EventSource::start_date($post->ID, false, 'M')) . '</span>'
				. '</span>';
		}

		echo '<div class="eventful__item__thumb_meta ' . esc_attr($position) . ' date"'
			. ('' !== $gradient ? ' style="' . esc_attr($gradient) . '"' : '') . '>'
			. wp_kses_post($content)
			. '</div>';
	}

	/**
	 * Date shown on the Template Two strip.
	 *
	 * The shape follows the event itself: an event spanning several days shows the full
	 * span ("13 December, 2026 - 15 December, 2026"), while a single-day event leads with
	 * its time range and closes with the date ("10:00 - 12:00 13 December, 2026").
	 *
	 * @param object $post The event post.
	 * @return string
	 */
	public static function strip_date($post)
	{
		$date_format = apply_filters('eventful_for_elementor_premade_strip_date_format', 'j F, Y');
		$time_format = apply_filters('eventful_for_elementor_premade_strip_time_format', 'H:i');
		$separator   = apply_filters('eventful_for_elementor_premade_strip_date_separator', ' - ');

		$start_date = EventSource::start_date($post->ID, false, $date_format);
		$start_day  = EventSource::start_date($post->ID, false, 'Y-m-d');
		$end_day    = EventSource::end_date($post->ID, false, 'Y-m-d');

		// No usable end date — nothing to pair the start with.
		if (empty($end_day)) {
			return $start_date;
		}

		// Multi-day event: start date through end date.
		if ($start_day !== $end_day) {
			return $start_date . $separator . EventSource::end_date($post->ID, false, $date_format);
		}

		// Single-day event: time range first, then the date.
		return EventSource::start_date($post->ID, false, $time_format)
			. $separator . EventSource::end_date($post->ID, false, $time_format)
			. ' ' . $start_date;
	}

	/**
	 * First event category, linked.
	 *
	 * @param object $post The event post.
	 * @return void
	 */
	public static function category($post)
	{
		$terms = get_the_terms($post->ID, EventSource::id('CATEGORY'));

		if (empty($terms) || is_wp_error($terms)) {
			return;
		}

		$first = reset($terms);
		if (!$first) {
			return;
		}

		$term_link = get_term_link($first);
		$term_link = is_wp_error($term_link) ? '' : $term_link;

		echo '<a class="event_category" href="' . esc_url($term_link) . '">' . esc_html($first->name) . '</a>';
	}

	/**
	 * Event date block used inside `.event__meta`.
	 *
	 * @param object $post          The event post.
	 * @param array  $options       Widget settings.
	 * @param array  $efpe_settings Serialized settings from the AJAX request.
	 * @return void
	 */
	public static function date($post, $options = array(), $efpe_settings = array())
	{
		$start = EventSource::start_date($post->ID, false, 'g:i a');
		$end   = EventSource::end_date($post->ID, false, 'g:i a');

		echo '<span class="event_date"><i class="elementor-icons-manager__tab__item__icon far fa-clock"></i>'
			. esc_html($start) . ' - ' . esc_html($end) . '</span>';
	}

	/**
	 * Price block, including the Event Tickets buy button when the add-on is active.
	 *
	 * @param string $price   Formatted event cost.
	 * @param int    $post_id The event ID.
	 * @return string
	 */
	public static function price_content($price, $post_id)
	{
		if (empty($price)) {
			return '';
		}

		$html = '<span class="event_price"><span><i class="elementor-icons-manager__tab__item__icon fas fa-ticket-alt"></i>' . esc_html($price) . '</span>';

		if (EventSource::supports('tickets') && class_exists('Tribe__Tickets__Tickets')) {
			$html .= '<span class="ect-ticket-info">' . self::tickets_buy_button($post_id) . '</span>';
		}

		return $html . '</span>';
	}

	/**
	 * Event Tickets buy / RSVP button markup.
	 *
	 * @param int $post_id The event ID.
	 * @return string
	 */
	public static function tickets_buy_button($post_id)
	{
		if (!EventSource::supports('tickets') || !class_exists('Tribe__Tickets__Tickets')) {
			return '';
		}

		$types = \Tribe__Tickets__Tickets::get_ticket_counts($post_id);

		if (!$types) {
			return '';
		}

		$html  = array();
		$parts = array();

		// If we have tickets or RSVP, but everything is sold out, show the "Sold out" message.
		foreach ($types as $type => $data) {
			if (!$data['count']) {
				continue;
			}

			if (!$data['available']) {
				$parts[$type . '-stock'] = '<span class="tribe-out-of-stock">' . esc_html_x('Sold out', 'list view stock sold out', 'eventful-for-elementor') . '</span>';

				// Only re-apply if we don't have a stock yet.
				if (empty($html['stock'])) {
					$html['stock'] = $parts[$type . '-stock'];
				}

				continue;
			}

			$stock = $data['stock'];

			// Unlimited tickets, or tickets with no stock: hide the remaining count.
			if ($data['unlimited'] || !$data['stock']) {
				$stock = false;
			}

			$stock_html = '';

			if ($stock) {
				$threshold = class_exists('Tribe__Settings_Manager')
					? \Tribe__Settings_Manager::get_option('ticket-display-tickets-left-threshold', 0)
					: 0;
				$threshold = absint(apply_filters('tribe_display_tickets_left_threshold', $threshold, $data, $post_id)); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.

				if (!$threshold || $stock <= $threshold) {
					$number = number_format_i18n($stock);
					if ('rsvp' === $type) {
						/* translators: %s: number of spots left. */
						$text = _n('%s spot left', '%s spots left', $stock, 'eventful-for-elementor');
					} else {
						/* translators: %s: number of tickets left. */
						$text = _n('%s ticket left', '(%s tickets left)', $stock, 'eventful-for-elementor');
					}

					$stock_html = '<span class="tribe-tickets-left">' . esc_html(sprintf($text, $number)) . '</span>';
				}
			}

			$parts[$type . '-stock'] = $stock_html;
			$html['stock']           = $stock_html;

			if ('rsvp' === $type) {
				$button_label  = esc_html__('RSVP Now', 'eventful-for-elementor');
				$button_anchor = '#rsvp-now';
			} else {
				$button_label  = esc_html__('Buy Now', 'eventful-for-elementor');
				$button_anchor = '#tpp-buy-tickets';
			}

			$permalink    = get_the_permalink($post_id);
			$html['link'] = '<a href="' . esc_url($permalink . $button_anchor) . '">' . $button_label . '</a>';
		}

		$html = apply_filters('tribe_tickets_buy_button', $html, $parts, $types, $post_id); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.

		return implode("\n", (array) $html);
	}

	/**
	 * Which side the thumbnail sits on in the list designs.
	 *
	 * Eventful offers Left Image in the free version and reserves Right Image for Pro, so
	 * the stored value is normalised to the free one before it reaches here (see
	 * `eventful_for_elementor_free_allowed_settings()`); this simply maps it to the class
	 * name the designs use.
	 *
	 * @param array $options       Widget settings.
	 * @param array $efpe_settings Serialized settings from the AJAX request.
	 * @return string
	 */
	public static function list_orientation($options, $efpe_settings)
	{
		$orientation = self::setting('post_list_orientation', $options, $efpe_settings, 'left-thumb');

		return ('right-thumb' === $orientation) ? 'right_thumb' : 'left_thumb';
	}

	/**
	 * The linked event title.
	 *
	 * @param array $data Prepared template data.
	 * @return void
	 */
	public static function title_html($data)
	{
		if ($data['show_title']) {
			echo '<div class="event__title"><h2><a ' . wp_kses_post($data['link_attr']) . '>' . wp_kses_post($data['title']) . '</a></h2></div>';
		}
	}

	/**
	 * The venue line with its Google Map link.
	 *
	 * @param array $data Prepared template data.
	 * @return void
	 */
	public static function venue_html($data)
	{
		if ($data['show_venue'] && !empty($data['venue_details'])) {
			$venue = $data['venue_details'];
			if (!empty($data['map_link'])) {
				$venue .= '<a href="' . esc_url($data['map_link']) . '" target="_blank" rel="nofollow noopener">' . esc_html__(' + Google Map', 'eventful-for-elementor') . '</a>';
			}
			echo '<div class="event__venue"><i class="elementor-icons-manager__tab__item__icon fas fa-map-marker-alt"></i><span class="venue_content">' . wp_kses_post($venue) . '</span></div>';
		}
	}

	/**
	 * Where an event stands right now, for the status badges of the pre-made designs.
	 *
	 * Keys: live (Happening Now), today, tomorrow, upcoming (In N days) and ended. Days are
	 * counted in the site's timezone.
	 *
	 * @param object|int $post The event post or its ID.
	 * @return array{key:string,label:string,days:int}
	 */
	public static function event_status($post)
	{
		$event_id = is_object($post) ? (int) $post->ID : (int) $post;
		$timezone = wp_timezone();
		$now      = new \DateTimeImmutable('now', $timezone);
		$start    = self::event_moment($event_id, 'Start', $timezone);
		$end      = self::event_moment($event_id, 'End', $timezone);
		$end      = $end ? $end : $start;

		$status = array('key' => 'upcoming', 'label' => '', 'days' => 0);

		if (!$start) {
			$status['label'] = esc_html__('Upcoming', 'eventful-for-elementor');
		} elseif ($end < $now) {
			$status['key']   = 'ended';
			$status['label'] = esc_html__('Ended', 'eventful-for-elementor');
		} elseif ($start <= $now) {
			$status['key']   = 'live';
			$status['label'] = esc_html__('Happening Now', 'eventful-for-elementor');
		} else {
			$days           = (int) $now->setTime(0, 0)->diff($start->setTime(0, 0))->format('%a');
			$status['days'] = $days;
			if (0 === $days) {
				$status['key']   = 'today';
				$status['label'] = esc_html__('Today', 'eventful-for-elementor');
			} elseif (1 === $days) {
				$status['key']   = 'tomorrow';
				$status['label'] = esc_html__('Tomorrow', 'eventful-for-elementor');
			} else {
				/* translators: %d: number of days until the event starts. */
				$status['label'] = sprintf(esc_html(_n('In %d day', 'In %d days', $days, 'eventful-for-elementor')), $days);
			}
		}

		return apply_filters('eventful_for_elementor_event_status', $status, $event_id);
	}

	/**
	 * An event's start and end as Unix timestamps, for countdowns.
	 *
	 * @param object|int $post The event post or its ID.
	 * @return array{start:int,end:int} 0 when a date is missing; end falls back to start.
	 */
	public static function event_timestamps($post)
	{
		$event_id = is_object($post) ? (int) $post->ID : (int) $post;
		$timezone = wp_timezone();
		$start    = self::event_moment($event_id, 'Start', $timezone);
		$end      = self::event_moment($event_id, 'End', $timezone);
		$start_ts = $start ? $start->getTimestamp() : 0;
		$end_ts   = $end ? $end->getTimestamp() : $start_ts;

		return array('start' => $start_ts, 'end' => max($start_ts, $end_ts));
	}

	/**
	 * An event's start or end as a date in the given timezone.
	 *
	 * The Events Calendar stores both a UTC and a local copy; UTC is preferred because it is
	 * unambiguous, the local copy covers events saved without it.
	 *
	 * @param int           $event_id The event ID.
	 * @param string        $which    'Start' or 'End'.
	 * @param \DateTimeZone $timezone The timezone to return the date in.
	 * @return \DateTimeImmutable|null
	 */
	protected static function event_moment($event_id, $which, $timezone)
	{
		try {
			$utc = get_post_meta($event_id, '_Event' . $which . 'DateUTC', true);
			if (!empty($utc)) {
				return (new \DateTimeImmutable($utc, new \DateTimeZone('UTC')))->setTimezone($timezone);
			}
			$local = get_post_meta($event_id, '_Event' . $which . 'Date', true);
			if (!empty($local)) {
				return new \DateTimeImmutable($local, $timezone);
			}
		} catch (\Exception $e) {
			return null;
		}

		return null;
	}

	/**
	 * Date line shared by the Ticket and Launch Countdown designs: a multi-day span, an
	 * all-day date, or the date with its start time (and end time when `$with_end`).
	 *
	 * @param object $post     The event post.
	 * @param bool   $with_end Whether a single-day event also shows its end time.
	 * @return string
	 */
	public static function when_line($post, $with_end = true)
	{
		$time_format = get_option('time_format', 'g:i a');

		if (EventSource::is_multiday($post->ID)) {
			return EventSource::start_date($post->ID, false, 'D, M j') . ' – ' . EventSource::end_date($post->ID, false, 'D, M j');
		}
		if (EventSource::is_all_day($post->ID)) {
			return EventSource::start_date($post->ID, false, 'D, M j') . ' · ' . esc_html__('All day', 'eventful-for-elementor');
		}

		$line = EventSource::start_date($post->ID, false, 'D, M j') . ' · ' . EventSource::start_date($post->ID, false, $time_format);

		return $with_end ? $line . ' – ' . EventSource::end_date($post->ID, false, $time_format) : $line;
	}

	/**
	 * Whether the event is virtual (The Events Calendar: Virtual Events).
	 *
	 * @param object $post The event post.
	 * @return bool
	 */
	public static function is_virtual($post)
	{
		return EventSource::is_truthy(EventSource::meta($post->ID, 'META_IS_VIRTUAL'));
	}
}
