<?php

/**
 * Widgets saved under the names used before the March 2025 rename.
 *
 * Eventful for Elementor 1.0.0 - 1.1.0 (and Eventful Pro up to 1.2.9) registered
 * `eventful-post-{grid,carousel,list}-widget`. Later versions only register
 * `eventful-event-*`, so sections built with the old names rendered nothing.
 *
 * - On update, run() renames them in the stored Elementor data, in batches,
 *   keeping a copy of each post's original data.
 * - Until then, and for content added later (imported templates, restored
 *   old revisions), `_elementor_data` holding old names is converted the same
 *   way as Elementor reads it (see filter_meta()), so the frontend, the
 *   generated CSS and the editor all see the current widgets.
 *
 * @package EventfulForElementor
 * @since   2.2.0
 */

namespace ThemeAtelier\EventfulForElementor\Admin\Migration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EventfulForElementorLegacyWidgets {

	/** Old widget name => current widget name. */
	const NAMES = array(
		'eventful-post-grid-widget'     => 'eventful-event-grid-widget',
		'eventful-post-carousel-widget' => 'eventful-event-carousel-widget',
		// The free plugin dropped its List widget in 1.1.0; the Pro name keeps the
		// content intact for sites that add Pro later.
		'eventful-post-list-widget'     => 'eventful-event-list-widget',
	);

	/** Set once every stored widget has been renamed. */
	const DONE_OPTION = 'efe_legacy_widgets_done';

	/** Highest post ID processed so far. */
	const CURSOR_OPTION = 'efe_legacy_widgets_cursor';

	/** Copy of a post's `_elementor_data` from before the rename (same key as Eventful Pro). */
	const BACKUP_META = '_efpe_elementor_data_pre_2_2_0';

	/** Posts handled per request. */
	const BATCH = 25;

	/** True while the migration reads the stored (unconverted) data. */
	private static $raw = false;

	/**
	 * Convert on read; keep migrating in admin requests and cron until done; add the WP-CLI command.
	 */
	public static function init() {
		add_filter( 'get_post_metadata', array( __CLASS__, 'filter_meta' ), 10, 4 );
		if ( is_admin() || wp_doing_cron() ) {
			add_action( 'init', array( __CLASS__, 'run' ) );
		}
		if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( '\WP_CLI' ) ) {
			\WP_CLI::add_command( 'eventful migrate-legacy', array( __CLASS__, 'cli' ) );
		}
	}

	/**
	 * Renames old-name Eventful widgets in every post now, instead of in the background.
	 *
	 * ## EXAMPLES
	 *
	 *     wp eventful migrate-legacy
	 */
	public static function cli() {
		delete_transient( 'efe_legacy_widgets_lock' );
		while ( ! get_option( self::DONE_OPTION ) ) {
			self::run();
			delete_transient( 'efe_legacy_widgets_lock' );
		}
		\WP_CLI::success( 'Old Eventful widget names are migrated.' );
	}

	/**
	 * Serve `_elementor_data` that holds old widget names already converted.
	 *
	 * @param mixed  $value    Short-circuit value (null to read normally).
	 * @param int    $post_id  Post ID.
	 * @param string $meta_key Meta key.
	 * @param bool   $single   Whether a single value was requested.
	 * @return mixed
	 */
	public static function filter_meta( $value, $post_id, $meta_key, $single ) {
		if ( null !== $value || '_elementor_data' !== $meta_key || self::$raw ) {
			return $value;
		}

		self::$raw = true;
		$raw       = get_post_meta( $post_id, '_elementor_data', true );
		self::$raw = false;

		if ( ! is_string( $raw ) || false === strpos( $raw, '"eventful-post-' ) ) {
			return $value; // Nothing to convert: let WordPress read it as usual.
		}
		$data = json_decode( $raw, true );
		if ( ! is_array( $data ) ) {
			return $value;
		}

		$changed = false;
		$data    = self::rename_elements( $data, $changed );
		if ( ! $changed ) {
			return $value;
		}

		$json = wp_json_encode( $data );
		return array( $json ); // WordPress returns [0] for a single value.
	}

	/**
	 * Convert settings saved by a pre-rename version to the current keys.
	 *
	 * The free plugin used `efpe_*` keys (and Pro 1.0.0 `pope_*`); they became
	 * `eventful_for_elementor_*`. The 1.3.0 filter changes are then applied.
	 * Existing current keys always win, so converting twice changes nothing.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	public static function convert_settings( array $settings ) {
		// The 1.3.0 conversion first: it reads efpe_advanced_filter / taxonomy_options
		// and renames the efpe_* keys it knows.
		$settings = EventfulForElementorMigration::convert_settings( $settings );

		foreach ( array_keys( $settings ) as $key ) {
			if ( 'ppfe_accessibility' === $key ) {
				$new = 'eventful_for_elementoraccessibility';
			} elseif ( 0 === strpos( $key, 'pope_' ) || 0 === strpos( $key, 'efpe_' ) ) {
				$new = 'eventful_for_elementor_' . substr( $key, 5 );
			} else {
				continue;
			}
			if ( ! array_key_exists( $new, $settings ) ) {
				$settings[ $new ] = $settings[ $key ];
			}
			unset( $settings[ $key ] );
		}

		return $settings;
	}

	/**
	 * Rename old widgets (and convert their settings) in an element tree.
	 *
	 * @param array $elements Elementor elements.
	 * @param bool  $changed  Set to true when anything changed.
	 * @return array
	 */
	public static function rename_elements( array $elements, &$changed ) {
		foreach ( $elements as &$element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}
			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				$element['elements'] = self::rename_elements( $element['elements'], $changed );
			}
			if ( isset( $element['elType'], $element['widgetType'] ) && 'widget' === $element['elType'] && isset( self::NAMES[ $element['widgetType'] ] ) ) {
				$element['widgetType'] = self::NAMES[ $element['widgetType'] ];
				$element['settings']   = self::convert_settings( isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array() );
				$changed               = true;
			}
		}
		unset( $element );

		return $elements;
	}

	/**
	 * Process the next batch of posts that still hold old widget names.
	 *
	 * Runs from admin requests, cron and WP-CLI until every post is done; a
	 * short lock keeps two requests from working at the same time. Revisions are
	 * left as they are, so the history still shows what was saved.
	 */
	public static function run() {
		if ( get_option( self::DONE_OPTION ) || get_transient( 'efe_legacy_widgets_lock' ) ) {
			return;
		}
		set_transient( 'efe_legacy_widgets_lock', 1, MINUTE_IN_SECONDS );

		global $wpdb;
		$cursor = (int) get_option( self::CURSOR_OPTION, 0 );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-off migration query; no core API covers it.
		$post_ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT DISTINCT m.post_id FROM {$wpdb->postmeta} m
				JOIN {$wpdb->posts} p ON p.ID = m.post_id
				WHERE m.meta_key = '_elementor_data' AND m.meta_value LIKE %s
				AND p.post_type <> 'revision' AND m.post_id > %d
				ORDER BY m.post_id ASC LIMIT %d",
				'%' . $wpdb->esc_like( 'eventful-post-' ) . '%',
				$cursor,
				self::BATCH
			)
		);

		foreach ( $post_ids as $post_id ) {
			$post_id = (int) $post_id;
			self::migrate_post( $post_id );
			update_option( self::CURSOR_OPTION, $post_id, false );
		}

		if ( count( $post_ids ) < self::BATCH ) {
			update_option( self::DONE_OPTION, EVENTFUL_ELEMENTOR_VERSION, false );
			delete_option( self::CURSOR_OPTION );
		}
		delete_transient( 'efe_legacy_widgets_lock' );
	}

	/**
	 * Rename the old widgets in one post.
	 *
	 * @param int $post_id Post ID.
	 * @return bool Whether the post was changed.
	 */
	public static function migrate_post( $post_id ) {
		self::$raw = true;
		$raw       = get_post_meta( $post_id, '_elementor_data', true );
		self::$raw = false;
		$data = is_string( $raw ) ? json_decode( $raw, true ) : null;
		if ( ! is_array( $data ) ) {
			return false; // Unreadable data is left alone.
		}

		$changed = false;
		$data    = self::rename_elements( $data, $changed );
		if ( ! $changed ) {
			return false;
		}

		// Keep the original once, so a site can roll back by hand if needed.
		add_post_meta( $post_id, self::BACKUP_META, wp_slash( $raw ), true );
		// update_post_meta() compares with the current value through the read filter,
		// which already returns the converted data; bypass it so the write happens.
		self::$raw = true;
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		self::$raw = false;
		delete_post_meta( $post_id, '_elementor_css' );
		delete_post_meta( $post_id, '_elementor_element_cache' );

		return true;
	}
}
