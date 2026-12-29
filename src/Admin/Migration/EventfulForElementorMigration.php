<?php

namespace ThemeAtelier\EventfulForElementor\Admin\Migration;

if (!defined('ABSPATH')) {
    exit;
}

class EventfulForElementorMigration
{
    const DB_VERSION_OPTION = 'efe_migration_db_version';
    const TARGET_VERSION    = '1.3.0';

    const WIDGET_TYPES = [
        'eventful-event-grid-widget',
        'eventful-event-carousel-widget',
    ];

    const SIMPLE_RENAMES = [
        'efpe_post_limit'         => 'eventful_for_elementor_post_limit',
        'efpe_include_only_posts' => 'eventful_for_elementor_include_only_posts',
        'efpe_exclude_post_set'   => 'eventful_for_elementor_exclude_post_set',
        'efpe_exclude_too'        => 'eventful_for_elementor_exclude_too',
        'efpe_event_type'         => 'eventful_for_elementor_event_type',
        'efpe_set_post_keyword'   => 'eventful_for_elementor_set_post_keyword',
        'efpe_filter_by_keyword'  => 'eventful_for_elementor_filter_by_keyword',
        'efpe_page_link_type'     => 'eventful_for_elementor_page_link_type',
        'efpe_link_target'        => 'eventful_for_elementor_link_target',
        'efpe_link_rel'           => 'eventful_for_elementor_link_rel',
    ];

    // Maps old taxonomy_options `filter_taxonomy` values to new filter_options_group `filter_option` values.
    const TAXONOMY_OPTION_MAP = [
        'tribe_events_cat' => 'category',
        'post_tag'         => 'event_tag',
    ];

    /**
     * Run migration if needed. Hooked to plugins_loaded.
     */
    public static function run()
    {
        $current = get_option(self::DB_VERSION_OPTION, '0');
        if (version_compare($current, self::TARGET_VERSION, '<')) {
            self::migrate();
            update_option(self::DB_VERSION_OPTION, self::TARGET_VERSION);
        }
    }

    /**
     * Runtime backward compatibility. Call this on $view_options / $efpe_settings
     * before reading any setting keys so that old saved data works without a DB write.
     */
    public static function normalize_settings(array $settings): array
    {
        // Simple key renames.
        foreach (self::SIMPLE_RENAMES as $old => $new) {
            if (isset($settings[$old]) && !isset($settings[$new])) {
                $settings[$new] = $settings[$old];
            }
        }

        // Migrate advanced filter: old efpe_advanced_filter array + taxonomy_options → new structure.
        if (!isset($settings['eventful_for_elementor_advanced_filter_enable'])) {
            $old_filter = isset($settings['efpe_advanced_filter']) ? (array) $settings['efpe_advanced_filter'] : [];
            if (!empty($old_filter)) {
                $settings['eventful_for_elementor_advanced_filter_enable'] = 'yes';
            }
        }

        if (!isset($settings['filter_options_group']) || empty($settings['filter_options_group'])) {
            $taxonomy_options = isset($settings['taxonomy_options']) ? (array) $settings['taxonomy_options'] : [];
            if (!empty($taxonomy_options)) {
                $settings['filter_options_group'] = self::convert_taxonomy_options($taxonomy_options);
            }
        }

        return $settings;
    }

    /**
     * Walk all Elementor posts and migrate widget settings in the database.
     */
    private static function migrate()
    {
        global $wpdb;

        $post_ids = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- No core API returns this; the query is prepared and runs once.
            $wpdb->prepare(
                "SELECT DISTINCT post_id FROM {$wpdb->postmeta}
                 WHERE meta_key = '_elementor_data'
                   AND meta_value LIKE %s",
                '%eventful-event-%'
            )
        );

        if (empty($post_ids)) {
            return;
        }

        foreach ($post_ids as $post_id) {
            $raw = get_post_meta((int) $post_id, '_elementor_data', true);
            if (empty($raw) || !is_string($raw)) {
                continue;
            }

            $data = json_decode($raw, true);
            if (!is_array($data)) {
                continue;
            }

            $updated = self::walk_elements($data);
            $encoded = wp_json_encode($updated);

            if ($encoded !== $raw) {
                update_post_meta((int) $post_id, '_elementor_data', wp_slash($encoded));
                // Clear Elementor's CSS/data cache for this post.
                delete_post_meta((int) $post_id, '_elementor_css');
                // `\Elementor\Plugin` is a class, so function_exists() was always
                // false here and this branch never ran.
                if (class_exists('\Elementor\Plugin') && isset(\Elementor\Plugin::$instance->data_manager)) {
                    \Elementor\Plugin::$instance->data_manager->save_editor_data([
                        'status'  => 'autosave',
                        'post_id' => (int) $post_id,
                    ]);
                }
            }
        }
    }

    /**
     * Recursively walk Elementor element tree and migrate widget settings.
     */
    private static function walk_elements(array $elements): array
    {
        foreach ($elements as &$element) {
            if (!empty($element['elements']) && is_array($element['elements'])) {
                $element['elements'] = self::walk_elements($element['elements']);
            }

            if (
                isset($element['widgetType']) &&
                in_array($element['widgetType'], self::WIDGET_TYPES, true) &&
                isset($element['settings']) &&
                is_array($element['settings'])
            ) {
                $element['settings'] = self::migrate_settings($element['settings']);
            }
        }
        unset($element);

        return $elements;
    }

    /**
     * Apply all migrations to a single widget's settings array.
     */
    private static function migrate_settings(array $settings): array
    {
        // Simple key renames.
        foreach (self::SIMPLE_RENAMES as $old => $new) {
            if (isset($settings[$old]) && !isset($settings[$new])) {
                $settings[$new] = $settings[$old];
                unset($settings[$old]);
            }
        }

        // Migrate advanced filter structure.
        $old_filter = isset($settings['efpe_advanced_filter']) ? (array) $settings['efpe_advanced_filter'] : [];
        $taxonomy_options = isset($settings['taxonomy_options']) ? (array) $settings['taxonomy_options'] : [];

        if (!isset($settings['eventful_for_elementor_advanced_filter_enable'])) {
            $settings['eventful_for_elementor_advanced_filter_enable'] = !empty($old_filter) ? 'yes' : '';
        }

        if ((!isset($settings['filter_options_group']) || empty($settings['filter_options_group'])) && !empty($taxonomy_options)) {
            $settings['filter_options_group'] = self::convert_taxonomy_options($taxonomy_options);
        }

        // Remove old keys once migrated.
        unset($settings['efpe_advanced_filter'], $settings['taxonomy_options']);

        return $settings;
    }

    /**
     * The 1.3.0 settings conversion for a single widget, for callers outside this
     * class (old-name widgets, see EventfulForElementorLegacyWidgets).
     */
    public static function convert_settings(array $settings): array
    {
        return self::migrate_settings($settings);
    }

    /**
     * Convert old taxonomy_options repeater rows to new filter_options_group rows.
     */
    private static function convert_taxonomy_options(array $taxonomy_options): array
    {
        $new_items = [];

        foreach ($taxonomy_options as $item) {
            $old_taxonomy = isset($item['filter_taxonomy']) ? $item['filter_taxonomy'] : '';
            $new_option   = isset(self::TAXONOMY_OPTION_MAP[$old_taxonomy])
                ? self::TAXONOMY_OPTION_MAP[$old_taxonomy]
                : '';

            // Skip Pro-only filter types that Free doesn't support.
            if (empty($new_option)) {
                continue;
            }

            $new_items[] = [
                'filter_option'             => $new_option,
                'add_filter_option_event'   => isset($item['add_filter_option_event']) ? $item['add_filter_option_event'] : 'yes',
                'ajax_filter_style'         => 'button',
                'eventful_live_filter_align'=> isset($item['eventful_live_filter_align']) ? $item['eventful_live_filter_align'] : 'left',
                'filter_show_all_text'      => isset($item['filter_show_all_text']) ? $item['filter_show_all_text'] : __('All', 'eventful-for-elementor'),
                '_id'                       => isset($item['_id']) ? $item['_id'] : wp_generate_uuid4(),
            ];
        }

        return $new_items;
    }
}
