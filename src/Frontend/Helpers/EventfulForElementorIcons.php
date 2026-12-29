<?php

/**
 * Font Awesome: which stylesheet a widget needs.
 *
 * Widgets load a subset of Font Awesome (css/fontawesome-subset.css, built by
 * bin/build-fa-subset.php) holding the icons the plugin prints, with the same webfonts as the
 * full stylesheet, so those icons look exactly as before. A widget whose icon controls hold an
 * icon outside the subset loads the full stylesheet instead, so any icon picked in Elementor
 * keeps working.
 *
 * @package EventfulForElementor
 * @since   2.3.0
 */

namespace ThemeAtelier\EventfulForElementor\Frontend\Helpers;

if (!defined('ABSPATH')) {
    exit;
}

class EventfulForElementorIcons
{
    /**
     * ICONS controls of the widgets.
     */
    const ICON_SETTINGS = array(
        'categories_icon',
        'event_venue_icon',
        'venue_phone_icon',
        'event_organizer_icon',
        'event_price_icon',
        'event_date_icon',
        'series_archive_icon',
        'accordion_icon',
    );

    /**
     * Font Awesome classes that set a style, not an icon.
     */
    const STYLE_CLASSES = array('fa', 'fas', 'far', 'fab', 'fa-solid', 'fa-regular', 'fa-brands', 'fa-classic', 'fa-sharp', 'fa-fw');

    /**
     * @var string[]|null Icon names in the subset.
     */
    private static $subset = null;

    /**
     * @return string[]
     */
    private static function subset()
    {
        if (null === self::$subset) {
            $names        = include __DIR__ . '/fontawesome-subset-icons.php';
            self::$subset = is_array($names) ? $names : array();
        }
        return self::$subset;
    }

    /**
     * Whether an icon control value is covered by the subset. Values that are not Font Awesome
     * classes (an uploaded SVG, another icon library, nothing) need no Font Awesome at all.
     *
     * @param mixed $value The control's `value`.
     * @return bool
     */
    public static function in_subset($value)
    {
        if (!is_string($value) || '' === trim($value)) {
            return true;
        }
        foreach (preg_split('/\s+/', trim($value)) as $class) {
            if (in_array($class, self::STYLE_CLASSES, true)) {
                continue;
            }
            if (preg_match('/^fa-([a-z0-9-]+)$/', $class, $m) && !in_array($m[1], self::subset(), true)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Whether the widget needs the full Font Awesome stylesheet.
     *
     * @param \Elementor\Widget_Base $widget The widget.
     * @return bool
     */
    public static function needs_full_set($widget)
    {
        $full = false;
        if ('' !== (string) $widget->get_id()) {
            $settings = $widget->get_settings();
            foreach (self::ICON_SETTINGS as $key) {
                if (isset($settings[$key]['value']) && !self::in_subset($settings[$key]['value'])) {
                    $full = true;
                    break;
                }
            }
            if (!$full && !empty($settings['filter_options_group']) && is_array($settings['filter_options_group'])) {
                foreach ($settings['filter_options_group'] as $row) {
                    if (isset($row['ajax_filter_icon']['value']) && !self::in_subset($row['ajax_filter_icon']['value'])) {
                        $full = true;
                        break;
                    }
                }
            }
        }

        /**
         * Filters whether a widget loads the full Font Awesome stylesheet instead of the subset,
         * e.g. for a theme template override that prints other icons.
         *
         * @param bool                   $full   True when an icon control holds an icon outside the subset.
         * @param \Elementor\Widget_Base $widget The widget.
         */
        return (bool) apply_filters('eventful_for_elementor_fontawesome_full', $full, $widget);
    }
}
