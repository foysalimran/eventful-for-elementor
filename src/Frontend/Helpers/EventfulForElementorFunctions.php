<?php

namespace ThemeAtelier\EventfulForElementor\Frontend\Helpers;

use ThemeAtelier\EventfulForElementor\Includes\EventSource;

/**
 * The file functions.
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/public/helper
 *
 * @since 2.0.0
 */

/**
 * Event views helper method.
 *
 * @since 2.0.0
 */
class EventfulForElementorFunctions
{
	/**
	 * WP Version compare
	 *
	 * @param  mixed $version_to_compare version compare.
	 * @param  mixed $operator operator.
	 * @return statement
	 */
	public static function wp_version_compare($version_to_compare, $operator = '>=')
	{
		if (empty($version_to_compare)) {
			return true;
		}
		global $wp_version;

		// Check if using WordPress version 3.7 or higher.
		return version_compare($wp_version, $version_to_compare, $operator);
	}

	/**
	 * Event title character limit.
	 *
	 * @param string  $efpe_title The post title.
	 * @param integer $limit_length The length for the title.
	 * @param string  $efpe_after_string The string after title.
	 * @return statement
	 */
	public static function limit_post_title($efpe_title, $limit_length, $efpe_after_string = '...')
	{
		return mb_strimwidth($efpe_title, 0, $limit_length, apply_filters('eventful_for_elementor_post_title_ellipsis', $efpe_after_string));
	}

	/**
	 * Tag name to full tag conversion.
	 *
	 * @param array $meta_tag Tag option.
	 * @return string
	 */
	public static function short_tag_to_html($meta_tag)
	{
		$exclude_tag_string = '';
		foreach ($meta_tag as $key => $value) {
			$exclude_tag_string .= '<' . $value . '>,';
		}
		return $exclude_tag_string;
	}

	/**
	 * Limit the the text.
	 *
	 * @param mixed  $text The text you want to limit.
	 * @param int    $limit The number of words to display.
	 * @param string $ellipsis The ellipsis at the end of the text.
	 * @return statement
	 */
	public static function eventful_for_elementor_limit_text($text, $limit, $ellipsis = '...')
	{
		$limit = (int) $limit;
		if ($limit <= 0) {
			return $text;
		}
		// Words are counted in text only, so the cut never lands inside a tag.
		return self::eventful_for_elementor_truncate_html_words($text, $limit, $ellipsis);
	}

	/**
	 * Characters Limit of the text.
	 *
	 * @param mixed  $text The text you want to limit.
	 * @param int    $limit The number of words to display.
	 * @param string $ellipsis The ellipsis at the end of the text.
	 * @return statement
	 */
	public static function limit_content_chr($text, $limit, $ellipsis = '...')
	{
		$limit = (int) $limit;
		if ($limit <= 0) {
			return $text;
		}

		// Plain text (no HTML): simple multibyte, word-aware truncation.
		if (false === strpos($text, '<')) {
			if (function_exists('mb_strlen') ? mb_strlen($text) <= $limit : strlen($text) <= $limit) {
				return $text; // don't cut if it already fits.
			}
			return self::eventful_for_elementor_safe_cut($text, $limit) . $ellipsis;
		}

		// HTML is present: count only the visible characters and keep tags intact.
		return self::eventful_for_elementor_truncate_html($text, $limit, $ellipsis);
	}

	/**
	 * Remove Gutenberg block markup from raw content before it is trimmed.
	 *
	 * A block delimiter is an HTML comment — `<!-- wp:tribe/event-links /-->` — which a
	 * browser hides, right up until the content is cut to a word or character limit. The
	 * cut can land inside the comment, and the half that survives is no longer a comment
	 * at all, so `strip_tags()` can no longer remove it: it shows up in the excerpt and
	 * swallows the markup that follows it. Eventful removes block markup for the same
	 * reason, in `EventfulFunctions::eventful_clean_text()`.
	 *
	 * Only the block markup is removed here. The tags themselves are left to the Strip
	 * Tags setting further down, so "Allow Some" still keeps the tags it is set to keep.
	 *
	 * @param string $text Raw post content.
	 * @return string The content with block markup removed.
	 */
	public static function eventful_for_elementor_strip_block_markup($text)
	{
		if (!is_string($text) || '' === $text) {
			return '';
		}

		if (function_exists('excerpt_remove_footnotes')) {
			$text = excerpt_remove_footnotes($text);
		}
		if (function_exists('excerpt_remove_blocks')) {
			$text = excerpt_remove_blocks($text);
		}

		// Anything the parser left behind — and everything, on WordPress before 5.0.
		return preg_replace('/<!--\s*\/?wp:.*?-->/s', '', $text);
	}

	/**
	 * The single source of truth for what the free version is allowed to do.
	 *
	 * Every entry maps a widget/AJAX setting key to the values the free version
	 * supports. Anything else in the saved widget or an incoming AJAX payload is
	 * a Pro value and gets normalised away by
	 * eventful_for_elementor_restrict_free_settings().
	 *
	 * @return array {
	 *     @type array $single   Single-choice controls: key => [allowed values, fallback].
	 *     @type array $multiple Multi-choice controls: key => allowed values.
	 *     @type array $disabled Switcher controls that are Pro-only (always forced off).
	 *     @type array $repeater Repeater rows: repeater key => [row key, allowed values].
	 * }
	 */
	public static function eventful_for_elementor_free_allowed_settings()
	{
		return array(
			'single'   => array(
				// Type of Event: Past / All (Upcoming + Past) are Pro.
				'eventful_for_elementor_event_type' => array('future'),
				// Pagination Type: only the Ajax "Load More" button is free.
				'post_pagination_type'              => array('ajax_load_more'),
				'post_pagination_type_mobile'       => array('ajax_load_more'),
				'filter_pagination_type'            => array('ajax_load_more'),
				// Carousel Transition Effect: Fade / Coverflow / Cube / Flip are Pro.
				'transition_effect'                 => array('slide'),
				// Content Orientation: the Overlay layout is Pro.
				'content_orientation'               => array('default'),
				// Zoom Effect: only "none" is available in the free version.
				'thumb_zoom'                        => array('none'),
				// Image Mode: only "none" (Normal) is available in the free version.
				'thumb_gray_scale'                  => array('none'),
				// Minimal List orientation: Right Image is Pro, Left Image is the free one.
				'post_list_orientation'             => array('left-thumb'),
				// Timeline: the horizontal timeline is Pro, as are Styles 02-05.
				'timeline_style'                    => array('vertical'),
				'vertical_timeline_style'           => array('style_01'),
			),
			'multiple' => array(
				// Replace With: Video / Audio are Pro; keep the Image option only.
				'thumb_src_replace'    => array('image'),
				// Social Share: only these networks ship with the free version.
				'social_sharing_media' => array('facebook', 'twitter', 'linkedIn', 'email', 'whatsapp'),
			),
			// Same Height is a Pro-only switcher.
			'disabled' => array('item_same_height'),
			'repeater' => array(
				// Advanced Filtering rows: only Categories and Tags are free; rows
				// pointing at a Pro filter type (venue, organizer, timeframe, …) are dropped.
				'filter_options_group' => array(
					'key'     => 'filter_option',
					'allowed' => array('category', 'event_tag'),
				),
			),
		);
	}

	/**
	 * Force Pro-only settings back to their free (no-op) values.
	 *
	 * These options are teased in the editor but are Pro features only. Whatever
	 * value ends up in a saved widget or an AJAX payload, the free version must
	 * never act on the Pro variants — so we normalise them here, at the single
	 * point every render and AJAX request passes through. Free defaults keep
	 * working unchanged; only the Pro variants are neutralised.
	 *
	 * @param array $settings A widget/AJAX settings array.
	 * @return array The same array with Pro-only values reset to free defaults.
	 */
	public static function eventful_for_elementor_restrict_free_settings($settings)
	{
		if (!is_array($settings)) {
			return $settings;
		}

		$allowed = self::eventful_for_elementor_free_allowed_settings();

		// Single-choice controls: anything outside the free list falls back to the free default.
		foreach ($allowed['single'] as $key => $free_values) {
			if (!isset($settings[$key]) || '' === $settings[$key]) {
				continue;
			}
			if (!in_array($settings[$key], $free_values, true)) {
				$settings[$key] = reset($free_values);
			}
		}

		// Multi-choice controls: keep only the free entries.
		foreach ($allowed['multiple'] as $key => $free_values) {
			if (!isset($settings[$key])) {
				continue;
			}
			$value = $settings[$key];
			if (is_array($value)) {
				$settings[$key] = array_values(array_intersect($value, $free_values));
			} elseif (is_string($value)) {
				$settings[$key] = in_array($value, $free_values, true) ? $value : '';
			}
		}

		// Pro-only switchers are always off.
		foreach ($allowed['disabled'] as $key) {
			if (isset($settings[$key])) {
				$settings[$key] = '';
			}
		}

		// Repeater rows that select a Pro-only option are dropped entirely.
		foreach ($allowed['repeater'] as $key => $rule) {
			if (empty($settings[$key]) || !is_array($settings[$key])) {
				continue;
			}
			$rows = array();
			foreach ($settings[$key] as $row) {
				if (!is_array($row) || !isset($row[$rule['key']])) {
					continue;
				}
				if (in_array($row[$rule['key']], $rule['allowed'], true)) {
					$rows[] = $row;
				}
			}
			$settings[$key] = $rows;
		}

		return $settings;
	}

	/**
	 * Cut a plain-text string to a character limit on a word boundary (multibyte safe).
	 *
	 * @param string $text  The text to cut.
	 * @param int    $limit Maximum number of visible characters.
	 * @return string
	 */
	protected static function eventful_for_elementor_safe_cut($text, $limit)
	{
		$has_mb  = function_exists('mb_substr');
		$visible = $has_mb ? mb_substr($text, 0, $limit) : substr($text, 0, $limit);
		$space   = $has_mb ? mb_strrpos($visible, ' ') : strrpos($visible, ' ');
		if (false !== $space && $space > 0) {
			$visible = $has_mb ? mb_substr($visible, 0, $space) : substr($visible, 0, $space);
		}
		return rtrim($visible);
	}

	/**
	 * Truncate an HTML string to a number of visible characters without breaking tags.
	 *
	 * Tags are emitted intact and never counted toward the limit; any tags left open
	 * when the limit is reached are closed so the markup stays valid.
	 *
	 * @param string $html     The HTML to truncate.
	 * @param int    $limit    Maximum number of visible characters.
	 * @param string $ellipsis Appended when the content is actually truncated.
	 * @return string
	 */
	protected static function eventful_for_elementor_truncate_html($html, $limit, $ellipsis = '...')
	{
		$has_mb       = function_exists('mb_strlen');
		$self_closing = array('area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr');

		$tokens    = preg_split('/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
		$open_tags = array();
		$result    = '';
		$printed   = 0;
		$truncated = false;

		foreach ($tokens as $token) {
			if ('' === $token) {
				continue;
			}

			// HTML tag: emit as-is and track open/close state.
			if ('<' === $token[0]) {
				$result .= $token;
				if (preg_match('#^<\s*/\s*([a-zA-Z0-9]+)#', $token, $m)) {
					$idx = array_search(strtolower($m[1]), $open_tags, true);
					if (false !== $idx) {
						unset($open_tags[$idx]);
					}
				} elseif (preg_match('#^<\s*([a-zA-Z0-9]+)#', $token, $m)) {
					$tag = strtolower($m[1]);
					if (!in_array($tag, $self_closing, true) && '/>' !== substr(rtrim($token), -2)) {
						$open_tags[] = $tag;
					}
				}
				continue;
			}

			// Text node: count the decoded (visible) characters.
			$decoded   = html_entity_decode($token, ENT_QUOTES, 'UTF-8');
			$len       = $has_mb ? mb_strlen($decoded) : strlen($decoded);
			$remaining = $limit - $printed;

			if ($len <= $remaining) {
				$result  .= $token;
				$printed += $len;
				continue;
			}

			$piece = self::eventful_for_elementor_safe_cut($decoded, $remaining);
			$result .= htmlspecialchars($piece, ENT_QUOTES, 'UTF-8');
			$truncated = true;
			break;
		}

		if ($truncated) {
			$result .= $ellipsis;
		}

		// Close any tags still open, in reverse order, so markup stays valid.
		while (!empty($open_tags)) {
			$result .= '</' . array_pop($open_tags) . '>';
		}

		return $result;
	}

	/**
	 * Truncate an HTML string to a number of words without breaking tags.
	 *
	 * Only text between tags is counted. The cut is made right after the last
	 * allowed word, tags before it are kept intact, and any left open are
	 * closed so the markup stays valid.
	 *
	 * @param string $html     The HTML (or plain text) to truncate.
	 * @param int    $limit    Maximum number of words.
	 * @param string $ellipsis Appended when the content is actually truncated.
	 * @return string
	 */
	protected static function eventful_for_elementor_truncate_html_words($html, $limit, $ellipsis = '...')
	{
		$tokens  = preg_split('/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
		$counted = 0;
		$cut     = null; // [token index, byte length kept].
		$more    = false;

		foreach ($tokens as $i => $token) {
			if ('<' === $token[0] && '>' === substr($token, -1)) {
				continue;
			}
			if (false === preg_match_all('/\S+/u', $token, $words, PREG_OFFSET_CAPTURE)) {
				preg_match_all('/\S+/', $token, $words, PREG_OFFSET_CAPTURE); // Invalid UTF-8.
			}
			foreach ($words[0] as $word) {
				if (null !== $cut) {
					$more = true; // A word follows the cut: the content really is longer.
					break 2;
				}
				if (++$counted === $limit) {
					$cut = array($i, $word[1] + strlen($word[0]));
				}
			}
		}

		// Fewer words than the limit, or nothing after the last allowed word.
		if (!$more) {
			return $html;
		}

		$self_closing = array('area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr');
		$open_tags    = array();
		$result       = '';
		for ($i = 0; $i < $cut[0]; $i++) {
			$token   = $tokens[$i];
			$result .= $token;
			if ('<' !== $token[0]) {
				continue;
			}
			if (preg_match('#^<\s*/\s*([a-zA-Z0-9]+)#', $token, $m)) {
				$idx = array_search(strtolower($m[1]), $open_tags, true);
				if (false !== $idx) {
					unset($open_tags[$idx]);
				}
			} elseif (preg_match('#^<\s*([a-zA-Z0-9]+)#', $token, $m)) {
				$tag = strtolower($m[1]);
				if (!in_array($tag, $self_closing, true) && '/>' !== substr(rtrim($token), -2)) {
					$open_tags[] = $tag;
				}
			}
		}
		$result .= substr($tokens[$cut[0]], 0, $cut[1]) . $ellipsis;

		while (!empty($open_tags)) {
			$result .= '</' . array_pop($open_tags) . '>';
		}

		return $result;
	}

	/**
	 * Put a space after block-level closing tags and line breaks.
	 *
	 * Without it, stripping tags joins the end of one paragraph to the start of
	 * the next ("partners.Walk the floor").
	 *
	 * @param string $html Content HTML.
	 * @return string
	 */
	protected static function eventful_for_elementor_block_breaks($html)
	{
		return preg_replace('#(</(?:p|div|li|h[1-6]|blockquote|pre|tr|td|th|dt|dd|figcaption)\s*>|<br\s*/?>)(?!\s)#i', '$1 ', $html);
	}

	/**
	 * Allowed tags function of the Plugin.
	 *
	 * @since 2.0.0
	 * @return array allowed tags
	 */
	public static function allowed_tags()
	{
		$allowed_tags           = wp_kses_allowed_html('tribe_events');
		$allowed_tags['iframe'] = array(
			'src'             => array(),
			'height'          => array(),
			'width'           => array(),
			'frameborder'     => array(),
			'allowfullscreen' => array(),
			'title'           => array(),
			'alt'             => array(),
		);

		$allowed_tags['style'] = array();

		return $allowed_tags;
	}

	/**
	 * Content function.
	 *
	 * @param array  $efpe_settings Read more eventful_for_elementor_settings.
	 * @param  mixed  $post post.
	 * @return content
	 */
	public static function eventful_for_elementor_content($options, $post, $efpe_settings)
	{
		$efpe_content_length_type      = isset($efpe_settings['content_length_type']) ? $efpe_settings['content_length_type'] : $options['content_length_type'];
		$post_content_length          = isset($efpe_settings['content_limit']) ? $efpe_settings['content_limit'] : $options['content_limit'];
		$efpe_content_characters_limit = isset($efpe_settings['content_characters_limit']) ? $efpe_settings['content_characters_limit'] : $options['content_characters_limit'];
		$post_content_ellipsis        = isset($efpe_settings['content_ellipsis']) ? $efpe_settings['content_ellipsis'] : $options['content_ellipsis'];
		$efpe_strip_tags               = isset($efpe_settings['strip_tags']) ? $efpe_settings['strip_tags'] : $options['strip_tags'];
		$efpe_allow_tag_name           = isset($efpe_settings['allow_tag_name']) ? $efpe_settings['allow_tag_name'] : $options['allow_tag_name'];
		$content_type     		  = isset($efpe_settings['content_type']) ? $efpe_settings['content_type'] : $options['content_type'];
		$allowed_tags                 = isset($efpe_settings['allow_tag_name']) ?  explode(',', $efpe_allow_tag_name) : array();
		$is_page_content = false;
		$is_page_content = apply_filters('eventful_for_elementor_strip_shortcode_in_page_content', $is_page_content);
		global $wp_embed;
		if ('excerpt' === $content_type) {
			$efpe_post_content = '<p>' . get_the_excerpt($post) . '</p>';
		} elseif ('full_content' === $content_type) {
			if ($is_page_content) {
				$post_content = apply_filters('ta_eventful_for_elementor_the_content', strip_shortcodes($post->post_content)); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
			} else {
				$post_content = apply_filters('ta_eventful_for_elementor_the_content', $post->post_content); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
			}
			if ('allow_some' === $efpe_strip_tags) {
				$efpe_post_content = strip_tags($post_content, self::short_tag_to_html($allowed_tags));
			} elseif ('strip_all' === $efpe_strip_tags) {
				$efpe_post_content = wp_strip_all_tags($post_content);
			} else {
				$efpe_post_content = $post_content;
			}
		} else {
			if ($is_page_content) {
				$post_content = apply_filters('ta_eventful_for_elementor_the_content', strip_shortcodes($post->post_content)); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
			} else {
				$post_content = apply_filters('ta_eventful_for_elementor_the_content', $post->post_content); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
			}
			// Block markup goes before the cut, never after it.
			$post_content = self::eventful_for_elementor_strip_block_markup($post_content);
			$post_content = self::eventful_for_elementor_block_breaks($post_content);

			if ('characters' === $efpe_content_length_type) {
				$_trimmed_content = ('strip_all' === $efpe_strip_tags) ? wp_html_excerpt($post_content, $efpe_content_characters_limit, $post_content_ellipsis) : self::limit_content_chr($post_content, $efpe_content_characters_limit, $post_content_ellipsis);
			} else {
				$_trimmed_content = self::eventful_for_elementor_limit_text($post_content, $post_content_length, $post_content_ellipsis);
			}
			if ('allow_some' === $efpe_strip_tags) {
				$efpe_post_content = strip_tags($_trimmed_content, self::short_tag_to_html($allowed_tags));
			} elseif ('strip_all' === $efpe_strip_tags) {
				$efpe_post_content = wp_strip_all_tags($_trimmed_content);
			} else {
				$efpe_post_content = $_trimmed_content;
			}
			$efpe_post_content = force_balance_tags($efpe_post_content);
		}
		$efpe_post_content = do_shortcode($wp_embed->autoembed($efpe_post_content));
		return $efpe_post_content;
	}

	/**
	 * Get the ID by the Image URL.
	 *
	 * @param mixed $url The image url.
	 * @param int   $post_id The image url.
	 * @return statement
	 */
	public static function eventful_for_elementor_image_id_by_url($url, $post_id = null)
	{
		global $wpdb;

		// If the URL is auto-generated thumbnail, remove the sizes and get the URL of the original image.
		$url       = preg_replace('/-\d+x\d+(?=\.(png|jp(e|g|eg)|gif|bmp|ico|webp|svg)$)/i', '', $url);
		$cache_key = 'eventful_for_elementor_content_img_url_to_id' . $post_id;
		$img_cache = wp_cache_get($cache_key);
		if (false === $img_cache) {
			$image = $wpdb->get_col($wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE guid=%s;", $url)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- No core API returns this; the query is prepared and runs once.
			wp_cache_set($cache_key, $img_cache);
		}
		if (!empty($image)) {
			return $image[0];
		}
		return false;
	}
	/**
	 * Thumb alter text
	 *
	 * @param integer $slide_id The slide/post ID.
	 *
	 * @return string
	 */
	public static function eventful_for_elementor_thumb_alter_text($slide_id)
	{
		$image_id = get_post_thumbnail_id($slide_id);
		$alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
		return $alt_text;
	}

	/**
	 * Modify query params
	 *
	 * @param  array  $query_args query_args.
	 * @param  string $keyword keyword.
	 * @param  int    $author_id author id.
	 * @param  array  $custom_fields_array custom fields array.
	 * @param  string $orderby orderby.
	 * @param  string $order order.
	 * @param  array  $selected_term_list term_list.
	 * @param  string $relation relation operator.
	 * @param  array  $post_in post in.
	 * @param  string $lang current lang.
	 * @return array
	 */
	public static function modify_query_params($query_args, $keyword, $author_id, $custom_fields_array, $orderby, $order, $selected_term_list, $relation, $post_in = array(), $lang = '')
	{
		if (!empty($keyword)) {
			$query_args['s'] = $keyword;
		}
		if ('all' !== $author_id & !empty($author_id)) {
			$query_args['author__in'] = $author_id;
		}
		if (!empty($lang)) {
			$query_args['lang'] = $lang;
		}
		// $post_in holds the events the widget's own query found. None found has to stay none:
		// an empty post__in would lift the restriction and list every event instead.
		$query_args['post__in'] = !empty($post_in) ? $post_in : array(0);
		if (!empty($custom_fields_array)) {
			$efpe_meta_query = array();
			foreach ($custom_fields_array as $_custom_field) {
				$c_field_key   = $_custom_field['custom_field_key'];
				$c_field_value = $_custom_field['custom_field_value'];
				if (strpos($c_field_value, ' ') !== false) {
					$c_field_value    = explode(' ', $c_field_value);
					$efpe_meta_query[] = array(
						'key'     => $c_field_key,
						'value'   => $c_field_value,
						'compare' => 'BETWEEN',
						'type'    => 'numeric',
					);
				} else {
					if (strpos($c_field_value, ',') !== false) {
						$c_field_value = explode(',', $c_field_value);
					}
					$efpe_meta_query[] = array(
						'key'     => $c_field_key,
						'compare' => 'IN',
						'value'   => $c_field_value,
					);
				}
			}
			if (count($efpe_meta_query) > 1) {
				$efpe_meta_query['relation'] = 'AND';
			}
			$query_args['meta_query'] = $efpe_meta_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
		}

		if (!empty($orderby)) {
			$query_args['orderby'] = ('rand' === $orderby) ? 'rand(' . get_transient('eventful_for_elementor_rand') . ')' : $orderby;
		}
		if (!empty($order)) {
			$query_args['order'] = $order;
		}
		if (!empty($selected_term_list) && is_array($selected_term_list)) {
			$tax_settings  = array();
			$meta_settings = isset($query_args['meta_query']) && is_array($query_args['meta_query']) ? $query_args['meta_query'] : array();

			$now           = new \DateTime('now');
			$today         = $now->format('Y-m-d');
			$this_month_n  = $now->format('m');
			$this_year_n   = $now->format('Y');

			foreach ($selected_term_list as $tax_type) {
				$facet = isset($tax_type['taxonomy']) ? EventSource::translate($tax_type['taxonomy']) : '';
				$terms = isset($tax_type['term_id']) ? $tax_type['term_id'] : '';
				if (is_string($terms) && false !== strpos($terms, ',')) {
					$terms = explode(',', $terms);
				}
				if (!$facet || (is_array($terms) ? empty($terms) : '' === $terms)) {
					continue;
				}

				// Real WordPress taxonomies (category, tag, custom tribe taxonomies).
				if (taxonomy_exists($facet)) {
					$tax_settings[] = array(
						'taxonomy'         => $facet,
						'field'            => 'term_id',
						'terms'            => $terms,
						'operator'         => 'IN',
						'include_children' => false,
					);
					continue;
				}

				// Venue / Organizer — Tribe meta-key facets.
				if (EventSource::id('META_VENUE_ID') === $facet || EventSource::id('META_ORGANIZER_ID') === $facet) {
					$meta_settings[] = array(
						'key'     => $facet,
						'value'   => (array) $terms,
						'compare' => 'IN',
					);
					continue;
				}

				// Virtual date facets: event_type_time / event_timeframe / event_month.
				if (in_array($facet, array('event_type_time', 'event_timeframe', 'event_month'), true)) {
					$values = is_array($terms) ? $terms : array($terms);
					$or_group = array('relation' => 'OR');
					foreach ($values as $single_term) {
						$condition = null;
						switch ($single_term) {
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
								$s = (clone $now)->modify('monday this week');
								$e = (clone $now)->modify('sunday this week');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s->format('Y-m-d'), $e->format('Y-m-d')));
								break;
							case 'next_week':
								$s = (clone $now)->modify('monday next week');
								$e = (clone $now)->modify('sunday next week');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s->format('Y-m-d'), $e->format('Y-m-d')));
								break;
							case 'upcoming_weekend':
								$s = (clone $now)->modify('saturday this week');
								$e = (clone $now)->modify('sunday this week');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s->format('Y-m-d'), $e->format('Y-m-d')));
								break;
							case 'this_month':
								$s = $this_year_n . '-' . $this_month_n . '-01';
								$e = (new \DateTime($s))->modify('last day of this month')->format('Y-m-d');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $e));
								break;
							case 'next_month':
								$s = (new \DateTime('first day of next month'))->format('Y-m-d');
								$e = (new \DateTime('last day of next month'))->format('Y-m-d');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s, $e));
								break;
							case 'this_year':
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($this_year_n . '-01-01', $this_year_n . '-12-31'));
								break;
							case 'week_ago':
								$s = (clone $now)->modify('-1 week');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s->format('Y-m-d'), $now->format('Y-m-d')));
								break;
							case 'month_ago':
								$s = (clone $now)->modify('-1 month');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s->format('Y-m-d'), $now->format('Y-m-d')));
								break;
							case 'year_ago':
								$s = (clone $now)->modify('-1 year');
								$condition = array('key' => '_EventStartDate', 'compare' => 'BETWEEN', 'type' => 'DATE', 'value' => array($s->format('Y-m-d'), $now->format('Y-m-d')));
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
								$mn = gmdate('m', strtotime('1 ' . $single_term . ' 1000'));
								$condition = array('key' => '_EventStartDate', 'value' => '-' . $mn . '-', 'compare' => 'LIKE');
								break;
						}
						if ($condition) {
							$or_group[] = $condition;
						}
					}
					if (count($or_group) > 1) {
						$meta_settings[] = $or_group;
					}
				}
			}

			if (count($tax_settings) > 1) {
				$tax_settings['relation'] = $relation;
			}
			if (!empty($tax_settings)) {
				$query_args['tax_query'] = $tax_settings; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
			}
			if (!empty($meta_settings)) {
				$meta_settings['relation'] = isset($meta_settings['relation']) ? $meta_settings['relation'] : 'AND';
				$query_args['meta_query']  = $meta_settings; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering events by taxonomy / event meta is the core feature; the query is paginated.
			}
		}

		return $query_args;
	}

	/**
	 * Thumb Sized function
	 *
	 * @param array   $options Thumbnails options array.
	 * @param integer $slide_id The slide/post ID.
	 * @param  bool    $is_attachment type attachment.
	 *
	 * @return string
	 */
	public static function eventful_for_elementor_sized_thumb($options, $slide_id, $efpe_settings)
	{
		$thumb_id                  = '';
		$image                     = '';
		// Media replace (Video/Audio) is Pro-only; keep the free Image behaviour.
		$options       = self::eventful_for_elementor_restrict_free_settings($options);
		$efpe_settings = self::eventful_for_elementor_restrict_free_settings($efpe_settings);
		$efpe_thumb_src_replace     = isset($efpe_settings['thumb_src_replace']) ? $efpe_settings['thumb_src_replace'] : $options['thumb_src_replace'];
		$post_featured_thumb_found = isset($options['featured_thumb_found']) ? $options['featured_thumb_found'] : 'no_featured_img_found';
		$show_2x_image             = isset($efpe_settings['load_2x_image']) ? $efpe_settings['load_2x_image'] : false;
		$image_resize_2x_url       = '';
		if ('even_featured_img_found' === $post_featured_thumb_found && is_array($efpe_thumb_src_replace)) {
			$replace_thumb = self::eventful_for_elementor_thumb_replace($options, $slide_id, $efpe_settings);
			$thumb_id      = $replace_thumb['id'];
		} elseif (!has_post_thumbnail($slide_id) && 'no_featured_img_found' === $post_featured_thumb_found) {
			$replace_thumb = self::eventful_for_elementor_thumb_replace($options, $slide_id, $efpe_settings);
			$thumb_id      = $replace_thumb['id'];
		} else {
			if (has_post_thumbnail($slide_id)) {
				$thumb_id = get_post_thumbnail_id($slide_id);
			}
		}

		// Events with no featured image render no <img> at all by default. The bundled
		// placeholder is 600x450 (4:3) and is never resized to the configured crop, so it
		// rendered several times taller than real thumbnails. In a carousel the
		// .swiper-wrapper flex row is sized by its tallest slide, so one placeholder
		// inflated every slide and left a large empty area under the normal cards.
		// Return a URL from this filter to restore a placeholder.
		$placeholder_img = '';
		if (apply_filters('eventful_for_elementor_show_no_thumb_placeholder', false)) {
			$placeholder_img = EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Frontend/assets/img/placeholder.png';
		}
		$placeholder_img = apply_filters('eventful_for_elementor_no_thumb_placeholder', $placeholder_img);
		if (empty($thumb_id) && !empty($placeholder_img)) {
			$thumb_id = attachment_url_to_postid($placeholder_img);
		}

		if (!empty($thumb_id)) {
			$image_sizes  = isset($efpe_settings['post_thumbnail_size']) ? $efpe_settings['post_thumbnail_size'] : $options['post_thumbnail_size'];
			$image_dimension  = isset($efpe_settings['post_thumbnail_custom_dimension']) ? $efpe_settings['post_thumbnail_custom_dimension'] : $options['post_thumbnail_custom_dimension'];
			$post_image_width  = isset($image_dimension['width']) ? $image_dimension['width'] : '';
			$post_image_height = isset($image_dimension['height']) ? $image_dimension['height'] : '';

			$thumb_full_src    = wp_get_attachment_image_src($thumb_id, 'full');
			$thumb_full_src    = is_array($thumb_full_src) ? $thumb_full_src : array('', '', '');
			$image_src         = wp_get_attachment_image_src($thumb_id, $image_sizes);
			$image_src         = is_array($image_src) ? $image_src : array('', '', '');
			if (('custom' === $image_sizes) && (!empty($post_image_width) && $thumb_full_src[1] >= $post_image_width) && (!empty($post_image_height) && $thumb_full_src[2] >= $post_image_height)) {
				$hard_crop = true;
				// The resizer only works on files it finds under wp-content/uploads. Hosts that
				// rewrite attachment URLs to a CDN on the frontend (WordPress.com, Jetpack Site
				// Accelerator / Photon) can fail that check, and its false return printed as
				// src="". Fall back to the original image so the thumbnail always renders.
				$image = EventfulForElementorImageResizer::getInstance()->process($thumb_full_src[0], $post_image_width, $post_image_height, $hard_crop);
				if (false === $image) {
					$image = $thumb_full_src[0];
				}
				if ($show_2x_image && ($thumb_full_src[1] >= ($post_image_width * 2)) && $thumb_full_src[2] >= ($post_image_height * 2)) {
					$image_resize_2x_url = EventfulForElementorImageResizer::getInstance()->process($thumb_full_src[0], $post_image_width * 2, $post_image_height * 2, $hard_crop);
					if (false === $image_resize_2x_url) {
						$image_resize_2x_url = $thumb_full_src[0];
					}
				} elseif ($show_2x_image && (($post_image_width * 2) === $thumb_full_src[1]) && ($post_image_height * 2) === $thumb_full_src[2]) {
					$image_resize_2x_url = $thumb_full_src[0];
				}
				$image_width  = $post_image_width;
				$image_height = $post_image_height;
			} else {
				$image        = !empty($image_src[0]) ? $image_src[0] : $placeholder_img;
				$image_width  = !empty($image_src[1]) ? $image_src[1] : 600;
				$image_height = !empty($image_src[2]) ? $image_src[2] : 400;
			}
		} else {
			$image        = $placeholder_img;
			$image_width  = 600;
			$image_height = 400;
		}

		$efpe_image_attr = array(
			'src'        => $image,
			'2x_src'     => $image_resize_2x_url,
			'width'      => $image_width,
			'height'     => $image_height,
			'video'      => !empty($replace_thumb['video']) ? $replace_thumb['video'] : '',
			'audio'      => !empty($replace_thumb['audio']) ? $replace_thumb['audio'] : '',
			// The image link goes to the event, so it is named after the event.
			'aria_label' => !empty($replace_thumb['aria_label']) ? $replace_thumb['aria_label'] : wp_strip_all_tags(get_the_title($slide_id)),
		);

		return $efpe_image_attr;
	}

	/**
	 * Thumb Sized function
	 *
	 * @param array   $options Thumbnails options array.
	 * @param integer $slide_id The slide/post ID.
	 *
	 * @return string
	 */
	public static function eventful_for_elementor_thumb_replace($options, $slide_id, $efpe_settings)
	{
		$thumb_src_replace = isset($efpe_settings['thumb_src_replace']) ? $efpe_settings['thumb_src_replace'] : $options['thumb_src_replace'];

		if (is_array($thumb_src_replace)) {
			$image_src    = in_array('image', $thumb_src_replace, true) ? true : false;
			$video_src    = in_array('video', $thumb_src_replace, true) ? true : false;
			$audio_src    = in_array('audio', $thumb_src_replace, true) ? true : false;
			$content_post = get_post($slide_id);
			$content      = $content_post->post_content;

			$test          = preg_match_all(
				'((https?|ftp|gopher|telnet|file|notes|ms-help):' .
					'((//)|(\\\\))+[\w\d:#@%/;$()~_?\+-=\\\.&]*)',
				$content,
				$matches,
				PREG_PATTERN_ORDER
			);
			$first_content = 'image';

			if (!empty($matches[0][0])) {
				if (strpos($matches[0][0], '.jpg') || strpos($matches[0][0], '.jpeg') || strpos($matches[0][0], '.gif') || strpos($matches[0][0], '.png') || strpos($matches[0][0], '.eps')) {
					$first_content = 'image';
				}
				if (strpos($matches[0][0], 'video') || strpos($matches[0][0], 'youtube') || strpos($matches[0][0], 'vimeo') || strpos($matches[0][0], '.mp4')) {
					$first_content = 'video';
				}
				if (strpos($matches[0][0], 'audio') || strpos($matches[0][0], 'soundcloud')) {
					$first_content = 'audio';
				}
			}
			$image_id = 'image' === $first_content ? self::eventful_for_elementor_get_img_from_post($options, $slide_id) : '';
			$is_video = 'video' === $first_content ? self::eventful_for_elementor_get_video_from_post($slide_id) : '';
			$is_audio = 'audio' === $first_content ? self::eventful_for_elementor_get_audios_from_post($slide_id) : '';

			if ($image_src && $video_src && $audio_src) {
				$thumb_id    = $image_id;
				$video_thumb = $is_video;
				$audio_thumb = $is_audio;
			}
			if ($image_src && $video_src) {
				$thumb_id    = $image_id;
				$video_thumb = $is_video;
			}
			if ($image_src && $audio_src) {
				$thumb_id    = $image_id;
				$audio_thumb = $is_audio;
			}
			if ($audio_src && $video_src) {
				$video_thumb = $is_video;
				$audio_thumb = $is_audio;
			}
			if ($image_src) {
				$thumb_id = self::eventful_for_elementor_get_img_from_post($options, $slide_id);
			}
			if ($video_src && (empty($matches[1][0]) || !$image_src)) {
				$video_thumb = self::eventful_for_elementor_get_video_from_post($slide_id);
			}
			if ($audio_src && empty($video_thumb) && (empty($matches[1][0]) || !$image_src)) {
				$audio_thumb = self::eventful_for_elementor_get_audios_from_post($slide_id);
			}
		}
		$efpe_thumbs_replace_src = array(
			'id'         => !empty($thumb_id) ? $thumb_id : '',
			'video'      => !empty($video_thumb) ? $video_thumb : '',
			'audio'      => !empty($audio_thumb) ? $audio_thumb : '',
			'aria_label' => !empty($first_content) ? $first_content : '',
		);
		return $efpe_thumbs_replace_src;
	}

	/**
	 * Get first image from post content
	 *
	 * @since 1.0
	 * @param array  $options Thumbnails options array.
	 * @param  number $slide_id Event id.
	 * @return mixed
	 */
	public static function eventful_for_elementor_get_img_from_post($options, $slide_id)
	{
		$efpe_thumb_src = isset($options['eventful_for_elementor_thumb_src']) ? $options['eventful_for_elementor_thumb_src'] : 'featured_image';
		$content_post  = get_post($slide_id);
		$content       = $content_post->post_content;
		$images        = preg_match_all('/<img[^>]* src=\"([^\"]*)\"[^>]*>/i', $content, $matches);
		if ($images) {
			$img_url  = 'last_img_content' === $efpe_thumb_src ? array_values(array_slice($matches[1], -1)) : $matches[1][0];
			$thumb_id = self::eventful_for_elementor_image_id_by_url($img_url, $slide_id);
		}
		if (!empty($thumb_id)) {
			return $thumb_id;
		}
	}

	/**
	 * Get first video from post content
	 *
	 * @since 1.0
	 * @param  number $slide_id Event id.
	 * @return mixed
	 */
	public static function eventful_for_elementor_get_video_from_post($slide_id)
	{

		$post    = get_post($slide_id);
		$content = do_shortcode(apply_filters('the_content', $post->post_content)); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
		$embeds  = apply_filters('eventful_for_elementor_get_post_video', get_media_embedded_in_content($content));

		if (empty($embeds)) {
			return '';
		}

		// check what is the first embed containg video tag, youtube or vimeo.
		foreach ($embeds as $embed) {
			if (strpos($embed, 'video') || strpos($embed, 'youtube') || strpos($embed, 'vimeo') || strpos($embed, '.mp4')) {
				return $embed;
			}
		}
	}

	/**
	 * Get audio files from post content
	 *
	 * @param  number $slide_id Event id.
	 * @return mixed          Iframe.
	 */
	public static function eventful_for_elementor_get_audios_from_post($slide_id)
	{
		// For audio post type - grab.
		$post    = get_post($slide_id);
		$content = do_shortcode(apply_filters('ta_eventful_for_elementor_the_content', $post->post_content)); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
		$embeds  = apply_filters('eventful_for_elementor_get_post_audio', get_media_embedded_in_content($content));
		if (empty($embeds)) {
			return '';
		}

		// check what is the first embed containg video tag, youtube or vimeo.
		foreach ($embeds as $embed) {
			if (strpos($embed, 'audio') || strpos($embed, 'soundcloud')) {
				return $embed;
			}
		}
	}

	/**
	 * Print the "Separator Between" rule for one widget, once per page load.
	 *
	 * The rule is printed next to the widget because widgets render after
	 * wp_head(), when wp_add_inline_style() no longer reaches the page. The
	 * separator is user text placed inside a CSS string, so every character
	 * outside a safe set is written as a CSS escape; it can't close the
	 * string or the style element.
	 *
	 * @param string $scode_id  Widget ID.
	 * @param string $separator Separator text.
	 * @return void
	 */
	public static function eventful_for_elementor_print_meta_separator_css($scode_id, $separator)
	{
		static $printed = array();
		$separator = is_string($separator) ? $separator : '';
		$scode_id  = sanitize_html_class($scode_id);
		if ('' === $separator || '' === $scode_id || isset($printed[$scode_id])) {
			return;
		}
		$printed[$scode_id] = true;

		// Only ASCII can end a CSS string or a style element; other characters pass through.
		$escaped = preg_replace_callback(
			'/[\x00-\x7F](?<![A-Za-z0-9 ,.:;!?|\/~_+=*#%-])/u',
			function ($match) {
				return '\\' . dechex(ord($match[0])) . ' ';
			},
			$separator
		);
		if (null === $escaped) {
			return; // Invalid UTF-8.
		}

		$css = '#eventful_for_elementor_wrapper-' . $scode_id . ' .efpe-item .eventful__item--meta.event_meta ul li:not(:last-child):after{margin-left:8px;content:"' . $escaped . '";}';

		echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- ID sanitized above, separator CSS-escaped.
	}

	/**
	 * Process all the event fildes.
	 *
	 * @param object $event The selected event.
	 * @param array  $event_fildes_fields The selected event fildes to show.
	 * @param int    $visitor_count Number of visitor saw the event.
	 * @param string $fildes_separator The event fildes separator.
	 * @param string $is_table the table layout check.
	 * @return void
	 */
	public static function eventful_for_elementor_get_event_fildes($post, $options, $efpe_settings, $scode_id, $is_table)
	{
		$event_meta_separator        = isset($efpe_settings['event_meta_separator']) ? $efpe_settings['event_meta_separator'] : $options['event_meta_separator'];
		$meta_wrapper_start_tag = !$is_table ? apply_filters('eventful_for_elementor_event_fildes_wrapper_start', '<ul>') : '';
		$meta_wrapper_end_tag   = !$is_table ? apply_filters('eventful_for_elementor_event_fildes_wrapper_end', '</ul>') : '';
		echo wp_kses_post($meta_wrapper_start_tag);


		$meta_categories     = EventSource::translate(isset($efpe_settings['meta_categories']) ? $efpe_settings['meta_categories'] : $options['meta_categories']);
		$categories_icon   = isset($efpe_settings['categories_icon']) ? $efpe_settings['categories_icon'] : $options['categories_icon'];
		$categories_icon_value = isset($categories_icon['value']) ? $categories_icon['value'] : $options['value'];
		$categories_meta_icon      = '<i class="elementor-icons-manager__tab__item__icon ' . $categories_icon_value . '"></i>';

		$venue_phone_icon = isset($options['venue_phone_icon']) ? $options['venue_phone_icon'] : [];
		$event_price_icon = isset($options['event_price_icon']) ? $options['event_price_icon'] : [];
		$event_venue_icon = isset($options['event_venue_icon']) ? $options['event_venue_icon'] : [];

		$event_meta_data        = isset($efpe_settings['event_meta_data']) ? $efpe_settings['event_meta_data'] : $options['event_meta_data'];
		$venue_settings        = isset($efpe_settings['venue_settings']) ? $efpe_settings['venue_settings'] : $options['venue_settings'];

		$event_venue_icon        = isset($efpe_settings['event_venue_icon']) ? $efpe_settings['event_venue_icon'] : $event_venue_icon;
		$event_venue_icon_value        = isset($event_venue_icon['value']) ? $event_venue_icon['value'] : '';
		$venue_icon_value      = '<i class="elementor-icons-manager__tab__item__icon ' . $event_venue_icon_value . '"></i>';

		$event_organizer_icon        = isset($efpe_settings['event_organizer_icon']) ? $efpe_settings['event_organizer_icon'] : $options['event_organizer_icon'];
		$event_organizer_icon_value        = isset($event_organizer_icon['value']) ? $event_organizer_icon['value'] : '';
		$organizer_icon      = '<i class="elementor-icons-manager__tab__item__icon ' . $event_organizer_icon_value . '"></i>';

		$event_price_icon        = isset($efpe_settings['event_price_icon']) ? $efpe_settings['event_price_icon'] : $event_price_icon;
		$event_price_icon_value        = isset($event_price_icon['value']) ? $event_price_icon['value'] : '';
		$price_icon      = '<i class="elementor-icons-manager__tab__item__icon ' . $event_price_icon_value . '"></i>';

		$event_date_icon        = isset($efpe_settings['event_date_icon']) ? $efpe_settings['event_date_icon'] : $options['event_date_icon'];
		$event_date_icon_value        = isset($event_date_icon['value']) ? $event_date_icon['value'] : '';
		$date_icon      = '<i class="elementor-icons-manager__tab__item__icon ' . $event_date_icon_value . '"></i>';
		$venue_phone_icon        = isset($efpe_settings['venue_phone_icon']) ? $efpe_settings['venue_phone_icon'] : $venue_phone_icon;
		$venue_map_link        = isset($efpe_settings['venue_map_link']) ? $efpe_settings['venue_map_link'] : $options['venue_map_link'];
		$event_fildes_date_format     = isset($efpe_settings['event_fildes_date_format']) ? $efpe_settings['event_fildes_date_format'] : $options['event_fildes_date_format'];
		$event_fildes_date_type   = isset($efpe_settings['event_fildes_date_type']) ? $efpe_settings['event_fildes_date_type'] : $options['event_fildes_date_type'];
		$efpe_custom_event_date_format   = isset($efpe_settings['eventful_for_elementor_custom_event_date_format']) ? $efpe_settings['eventful_for_elementor_custom_event_date_format'] : $options['eventful_for_elementor_custom_event_date_format'];

		$start_tag      = '<li class="event_meta_settings">';
		$end_tag        = '</li>';
		$meta_tag_start = apply_filters('eventful_for_elementor_event_fildes_html_tag_start', $start_tag);
		$meta_tag_end   = apply_filters('eventful_for_elementor_event_fildes_html_tag_end', $end_tag);
		$allowed_html   = array(
			'a'    => array(
				'href'  => array(),
				'title' => array(),
			),
			'i'    => array(
				'class' => array(),
				'id'    => array(),
			),
			'span' => array(
				'class' => array(),
				'id'    => array(),
			),
			'div'  => array(
				'class' => array(),
				'id'    => array(),
			),
		);
		$i = 0;
		foreach ($event_meta_data as $meta_data) {
			switch ($meta_data) {
				case 'taxonomy':
					$term = self::eventful_for_elementor_taxonomy_terms($meta_categories, $post->ID, $categories_meta_icon);
					if (!empty($term)) {
						echo wp_kses_post($meta_tag_start);
						echo wp_kses_post($term);
						echo wp_kses_post($meta_tag_end);
					}
					break;
				case 'venue':
					if (EventSource::venue($post->ID, true)) {
						// Collect the selected parts first so commas go only between them.
						$venue_parts = array();
						$show_venue_icon = false;
						foreach ($venue_settings as $venue_setting) {
							switch ($venue_setting) {
								case 'address':
									$show_venue_icon = true;
									if ($venue_map_link && EventSource::map_link($post->ID, true)) {
										$venue_parts[] = array('<a href="' . esc_url(EventSource::map_link($post->ID, true)) . '">', esc_html(EventSource::venue($post->ID, true)), '</a>');
									} else {
										$venue_parts[] = array('<span>', esc_html(EventSource::venue($post->ID, true)), '</span>');
									}
									break;
								case 'city':
									$venue_part = EventSource::city($post->ID, true);
									break;
								case 'country':
									$venue_part = EventSource::country($post->ID, true);
									break;
								case 'state':
									$venue_part = EventSource::state_province($post->ID, true);
									break;
								case 'postal_code':
									$venue_part = EventSource::zip($post->ID, true);
									break;
								case 'phone':
									$venue_part = EventSource::phone($post->ID, true);
									break;
							}
							if ('address' !== $venue_setting && !empty($venue_part)) {
								$venue_parts[] = array('<span>', esc_html(wp_strip_all_tags($venue_part)), '</span>');
							}
							$venue_part = '';
						}

						if (!empty($venue_parts)) {
							echo wp_kses_post($meta_tag_start);
							if ($show_venue_icon) {
								if ('svg' === $event_venue_icon['library']) {
									$event_meta_venue_icon     =  '<img src="' . esc_url($event_venue_icon_value["url"]) . '" width="16" height="16" alt="">';
								} else {
									$event_meta_venue_icon     = !empty($venue_icon_value) ? $venue_icon_value : '<i class="elementor-icons-manager__tab__item__icon far fa-user"></i>';
								}
								echo wp_kses($event_meta_venue_icon, $allowed_html);
							}
							$last_venue_part = count($venue_parts) - 1;
							foreach ($venue_parts as $venue_index => $venue_part) {
								// Each part is built from esc_url()/esc_html() output above.
								echo $venue_part[0] . $venue_part[1] . ($venue_index < $last_venue_part ? ',' : '') . $venue_part[2]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							echo wp_kses_post($meta_tag_end);
						}
					}
					break;
				case 'organizer':
					if ('svg' === $event_organizer_icon['library']) {
						$date_meta_icon     =  '<img src="' . esc_url($event_organizer_icon_value["url"]) . '" width="16" height="16" alt="">';
					} else {
						$date_meta_icon     = !empty($organizer_icon) ? $organizer_icon : '<i class="elementor-icons-manager__tab__item__icon far fa-user"></i>';
					}

					if (EventSource::organizer($post->ID, true)) {
						echo wp_kses_post($meta_tag_start);
						echo wp_kses($date_meta_icon, $allowed_html);
						if ($venue_map_link) {
							?>
							<a href="<?php echo esc_url(EventSource::organizer_website_url($post->ID)); ?>"><?php echo wp_kses_post(EventSource::organizer($post->ID, true));  ?></a>
						<?php
						} else {
						?>
							<span><?php echo wp_kses_post(EventSource::organizer($post->ID, true)); ?></span>
						<?php
						}
						echo wp_kses_post($meta_tag_end);
					}
					break;
				case 'price':
					if ('svg' === $event_price_icon['library']) {
						$date_meta_icon     =  '<img src="' . esc_url($event_price_icon_value["url"]) . '" width="16" height="16" alt="">';
					} else {
						$date_meta_icon     = !empty($price_icon) ? $price_icon : '<i class="elementor-icons-manager__tab__item__icon far fa-user"></i>';
					}

					// With the currency symbol, as the pre-made templates show it; a cost of 0 reads "Free".
					$event_cost = EventSource::cost($post->ID, true);
					if ('' !== (string) $event_cost) {
						echo wp_kses_post($meta_tag_start);
						echo wp_kses($date_meta_icon, $allowed_html);
						?>
						<span><?php echo esc_html($event_cost) ?></span>
						<?php
						echo wp_kses_post($meta_tag_end);
					}
					break;
				case 'event_time':
					if ('svg' === $event_date_icon['library']) {
						$date_meta_icon     =  '<img src="' . esc_url($event_date_icon_value["url"]) . '" width="16" height="16" alt="">';
					} else {
						$date_meta_icon     = !empty($date_icon) ? $date_icon : '<i class="elementor-icons-manager__tab__item__icon far fa-user"></i>';
					}

					echo wp_kses_post($meta_tag_start);
					if ('start_date' === $event_fildes_date_type) {
						if ('custom' === $event_fildes_date_format) {
							$post_date = EventSource::start_date($post->ID, false, $efpe_custom_event_date_format);
						} else {
							$post_date = EventSource::start_date($post->ID, false, $event_fildes_date_format);
						}
					} elseif ('end_date' === $event_fildes_date_type) {
						if ('custom' === $event_fildes_date_format) {
							$post_date = EventSource::end_date($post->ID, false, $efpe_custom_event_date_format);
						} else {
							$post_date = EventSource::end_date($post->ID, false, $event_fildes_date_format);
						}
					} else {
						if ('custom' === $event_fildes_date_format) {
							$post_date = EventSource::start_date($post->ID, true, $efpe_custom_event_date_format) . ' - ' . EventSource::end_date($post->ID, true, $efpe_custom_event_date_format);
						} else {
							$post_date = EventSource::start_date($post->ID, true, $event_fildes_date_format) . ' - ' . EventSource::end_date($post->ID, true, $event_fildes_date_format);
						}
					}
					echo wp_kses($date_meta_icon, $allowed_html); ?>
					<time class="entry-date published updated">
						<?php echo wp_kses_post($post_date); ?></time>
<?php
					echo wp_kses_post($meta_tag_end);

					break;
			}
			++$i;
		}
		echo wp_kses_post($meta_wrapper_end_tag);
	}

	/**
	 * Process the taxonomy terms.
	 *
	 * @param array $taxonomy The taxonomy name to show terms from.
	 * @param mixed $id ids.
	 * @param mixed $meta_icon The meta icon html.
	 * @return statement
	 */
	public static function eventful_for_elementor_taxonomy_terms($taxonomy, $id, $meta_icon = null)
	{
		$terms = get_the_term_list($id, $taxonomy, '');
		if (!empty($terms) && !is_wp_error($terms)) {
			return $meta_icon . $terms;
		}
	}

	/**
	 * Show post thumb category.
	 *
	 * @param integer $post_id The post ID.
	 * @return statement.
	 */
	public static function eventful_for_elementor_post_thumb_taxonomy($taxonomy, $id, $meta_icon = null)
	{
		$terms = get_the_terms($id, $taxonomy);

		if (!empty($terms) && !is_wp_error($terms)) {
			$first_term = reset($terms); // Get the first term

			if ($first_term) {
				return '<a href="' . esc_url(get_tag_link($first_term->term_id)) . '">' . esc_html($first_term->name) . '</a>';
			}
		}
	}

	/**
	 * Maximum pages.
	 *
	 * @param int $total_post Number of total posts.
	 * @param int $event_per_page Events per page.
	 *
	 * @return void
	 */
	public static function eventful_for_elementor_max_pages($total_post, $event_per_page)
	{
		// Ensure both $total_post and $event_per_page are numeric values
		if (!is_numeric($total_post) || !is_numeric($event_per_page)) {
			return 0; // Return 0 or handle the error appropriately
		}

		// Convert to integers to ensure numeric division
		$total_post = (int) $total_post;
		$event_per_page = (int) $event_per_page;

		// Avoid division by zero
		if ($event_per_page === 0) {
			return 0; // Return 0 or handle the error appropriately
		}

		// Calculate and return the maximum number of pages
		return (int) ceil($total_post / $event_per_page);
	}


	/**
	 * Event per page.
	 *
	 * @param int $limit Event Limit.
	 * @param int $event_per_page post per page.
	 * @param int $page paged number.
	 *
	 * @return int
	 */
	public static function eventful_for_elementor_post_per_page($limit, $event_per_page, $page)
	{
		$limit               = (empty($limit) || '-1' === $limit) ? 10000000 : $limit;
		$offset              = (int) $event_per_page * ($page - 1);

		$final_post_per_page = !empty($event_per_page) ? $event_per_page : $limit;
		if (intval($event_per_page) > $limit - $offset) {
			$final_post_per_page = $limit - $offset;
		}

		return $final_post_per_page;
	}

	/**
	 * Pagination last page post
	 *
	 * @param [type] $limit total post limit.
	 * @param [type] $event_per_page post per page.
	 * @param [type] $total_page last post page.
	 *
	 * @return int.
	 */
	public static function eventful_for_elementor_last_page_post($limit, $event_per_page, $total_page)
	{
		// Ensure all parameters are numeric values
		if (!is_numeric($limit) || !is_numeric($event_per_page) || !is_numeric($total_page)) {
			return 0; // Return 0 or handle the error appropriately
		}

		// Convert to integers to ensure numeric calculations
		$limit = (int) $limit;
		$event_per_page = (int) $event_per_page;
		$total_page = (int) $total_page;

		// Avoid division by zero or negative values
		if ($event_per_page <= 0 || $total_page <= 0) {
			return 0; // Return 0 or handle the error appropriately
		}

		// Calculate the offset
		$offset = $event_per_page * ($total_page - 1);

		// Ensure the limit is greater than or equal to the offset
		$efpe_last_page_post = max(0, $limit - $offset);

		return $efpe_last_page_post;
	}


	/**
	 * Get view option from view ID
	 *
	 * @param string $efpe_gl_id ID of custom field.
	 *
	 * @return array
	 */
	public static function view_options($efpe_gl_id)
	{
		if (!$efpe_gl_id) {
			return;
		}
		$view_options = get_post_meta($efpe_gl_id, 'ta_eventful_for_elementor_view_options', true);
		return $view_options;
	}

	/**
	 * Get value of a setting from global settings array
	 *
	 * @param string     $field        The full name of setting to get value.
	 * @param array      $array_to_get Array to get values of wanted setting.
	 * @param mixed|null $assign       The value to assign if setting is not found.
	 */
	public static function eventful_for_elementor_metabox_value($field, $array_to_get = null, $assign = null)
	{
		global $efpe_gl_id;
		if (empty($array_to_get)) {
			$array_to_get = self::view_options($efpe_gl_id);
		}
		return isset($array_to_get[$field]) ? $array_to_get[$field] : $assign;
	}

	/**
	 * Markup for an Elementor icon control value.
	 *
	 * @param  array  $icon     Icon control value ({ value, library }).
	 * @param  string $fallback Icon class used when none is chosen.
	 * @return string Empty when there is nothing to render.
	 */
	public static function eventful_for_elementor_icon_html($icon, $fallback = '')
	{
		$icon = is_array($icon) ? $icon : array();
		if (isset($icon['library']) && 'svg' === $icon['library'] && !empty($icon['value']['url'])) {
			return '<img src="' . esc_url($icon['value']['url']) . '" width="16" height="16" alt="">';
		}
		$class = !empty($icon['value']) && is_string($icon['value']) ? $icon['value'] : $fallback;
		if ('' === $class) {
			return '';
		}
		return '<i class="elementor-icons-manager__tab__item__icon ' . esc_attr($class) . '"></i>';
	}

	/**
	 * Custom Template locator .
	 *
	 * @param  mixed $template_name template name .
	 * @param  mixed $template_path template path .
	 * @param  mixed $default_path default path .
	 * @return string
	 */
	public static function eventful_for_elementor_locate_template($template_name, $template_path = '', $default_path = '')
	{
		if (!$template_path) {
			$template_path = 'eventful-for-elementor';
		}

		if (!$default_path) {
			$default_path = EVENTFUL_ELEMENTOR_PLUGIN_PATH . '/src/Frontend/templates/';
		}
		$template = locate_template(trailingslashit($template_path) . $template_name);
		// Get default template.
		if (!$template) {
			$template = $default_path . $template_name;
		}
		// Return what we found.
		return $template;
	}

	/**
	 * Read-more text with the event title for screen readers: "Read More" on screen, "Read More
	 * about Global Trade Expo" to assistive tech (WCAG 2.4.4/2.4.9). As in Eventful.
	 *
	 * @param string           $label The button label.
	 * @param WP_Post|int|null $event The event.
	 * @return string Escaped HTML.
	 */
	public static function read_more_text($label, $event = null)
	{
		$html  = esc_html($label);
		$title = $event ? wp_strip_all_tags(get_the_title($event)) : '';
		if ('' !== $title) {
			/* translators: %s: event title. */
			$html .= '<span class="efpe-sr-only"> ' . esc_html(sprintf(__('about %s', 'eventful-for-elementor'), $title)) . '</span>';
		}
		return $html;
	}
}
