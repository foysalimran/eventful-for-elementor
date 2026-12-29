<?php

/**
 * Script and style dependencies of each widget.
 *
 * Elementor asks every rendered widget for its dependencies, so they follow
 * the widget's settings: Swiper only for the Carousel and Slider, bxSlider
 * only for a Ticker-mode carousel.
 *
 * @package Eventful_For_Elementor
 * @since   2.2.0
 */

namespace ThemeAtelier\EventfulForElementor\Frontend\Helpers;

if (!defined('ABSPATH')) {
    exit;
}

class EventfulForElementorAssets
{
    /**
     * Stylesheets split from eventful.main.css (css/eventful.<part>.css): the pre-made
     * template styles, and the layout styles of the widgets that have their own.
     */
    const STYLE_PARTS = array('premade', 'minimal-list', 'timeline');

    /**
     * Widget kind => its own layout stylesheet.
     */
    const LAYOUT_STYLES = array(
        'minimal_list' => 'minimal-list',
        'timeline'     => 'timeline',
    );

    /**
     * @param \Elementor\Widget_Base $widget The widget.
     * @param string                 $kind   grid, minimal_list, carousel, slider or timeline.
     * @return string[]
     */
    public static function scripts($widget, $kind)
    {
        $needs = self::needs($widget, $kind);
        $scripts = array();
        if ($needs['swiper']) {
            $scripts[] = 'efe-swiper-bundle';
        }
        if ($needs['bxslider']) {
            $scripts[] = 'efe-bx-slider';
        }
        if (in_array($kind, array('carousel', 'slider'), true)) {
            $scripts[] = 'efe_carousel_scripts';
        } else {
            $scripts[] = 'efe_grid_scripts';
        }
        if ('timeline' === $kind) {
            $scripts[] = 'efe_timeline_scripts';
        }
        return $scripts;
    }

    /**
     * @param \Elementor\Widget_Base $widget The widget.
     * @param string                 $kind   Widget kind.
     * @return string[]
     */
    public static function styles($widget, $kind)
    {
        $needs  = self::needs($widget, $kind);
        $styles = array(EventfulForElementorIcons::needs_full_set($widget) ? 'efe-fontawesome-full' : 'efe-fontawesome');
        if ($needs['swiper']) {
            $styles[] = 'efe-swiper-bundle';
        }
        if ($needs['bxslider']) {
            $styles[] = 'efe-bx-slider';
        }
        $styles[] = 'efe-eventful-main';
        // Pre-made template styles only for widgets set to Pre-made (all of them while the
        // widget is only being registered, not rendered).
        if ('' === (string) $widget->get_id() || 'pre-made' === $widget->get_settings('template_style')) {
            $styles[] = 'efe-eventful-premade';
        }
        if (isset(self::LAYOUT_STYLES[$kind])) {
            $styles[] = 'efe-eventful-' . self::LAYOUT_STYLES[$kind];
        }
        return $styles;
    }

    /**
     * @param \Elementor\Widget_Base $widget The widget.
     * @param string                 $kind   Widget kind.
     * @return array{swiper: bool, bxslider: bool}
     */
    private static function needs($widget, $kind)
    {
        if (!in_array($kind, array('carousel', 'slider'), true)) {
            return array('swiper' => false, 'bxslider' => false);
        }
        // No element data: registered or listed, not rendered; declare both.
        if ('' === (string) $widget->get_id()) {
            return array('swiper' => true, 'bxslider' => true);
        }
        $ticker = 'ticker' === $widget->get_settings('carousel_mode');
        return array('swiper' => !$ticker, 'bxslider' => $ticker);
    }
}
