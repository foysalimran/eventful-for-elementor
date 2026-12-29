<?php

namespace ThemeAtelier\EventfulForElementor\Admin\HelpPage;

if (! defined('ABSPATH')) {
    exit;
}  // if direct access.

/**
 * Inline SVG icons for the help page.
 *
 * Replaces the IcoFont icon font, so no webfont/CSS library has to be loaded
 * for the handful of icons this plugin actually uses.
 */
class Icons
{

    /**
     * The icon path data, keyed by icon name.
     *
     * Every icon uses a 24x24 viewBox and `currentColor`, so it inherits the
     * font-size and color of the element it is placed in.
     *
     * @var array
     */
    protected static $icons = array(
        'layout'      => '<path d="M3 3h8v8H3V3zm10 0h8v5h-8V3zM3 13h8v8H3v-8zm10-3h8v11h-8V10z"/>',
        'play'        => '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/><path d="M9.75 7.5l7 4.5-7 4.5z"/>',
        'thumbs-up'   => '<path d="M2 10h4v11H2V10zm19.5 1.2v2.2c0 .21-.04.41-.12.6l-2.37 5.55c-.24.58-.82.99-1.48.99h-7.13c-.88 0-1.6-.72-1.6-1.6v-8.5c0-.44.18-.85.47-1.14l5.6-5.6.92.93c.34.34.5.82.4 1.32l-.8 3.75h5.11c.88 0 1.6.72 1.6 1.5z"/>',
        'badge'       => '<path d="M12 1a7 7 0 100 14 7 7 0 000-14zm0 2.2l1.55 3.15 3.45.5-2.5 2.44.59 3.46L12 11.11l-3.09 1.64.59-3.46-2.5-2.44 3.45-.5L12 3.2z"/><path d="M7.3 15.2L5 23l7-3 7 3-2.3-7.8A8.92 8.92 0 0112 16.6a8.92 8.92 0 01-4.7-1.4z"/>',
        'info'        => '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/><path d="M11 10.5h2V17h-2zM11 6.5h2v2.2h-2z"/>',
        'youtube'     => '<path fill-rule="evenodd" d="M22.6 7.2a2.77 2.77 0 00-1.95-1.96C18.92 4.77 12 4.77 12 4.77s-6.92 0-8.65.47c-.94.25-1.7 1.01-1.95 1.96C.93 8.93.93 12 .93 12s0 3.07.47 4.8c.25.95 1.01 1.71 1.95 1.96 1.73.47 8.65.47 8.65.47s6.92 0 8.65-.47a2.77 2.77 0 001.95-1.96c.47-1.73.47-4.8.47-4.8s0-3.07-.47-4.8zM9.77 15.32V8.68L15.52 12l-5.75 3.32z"/>',
        'document'    => '<path fill-rule="evenodd" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm4 18H6V4h7v5h5v11z"/><path d="M8 12h8v1.8H8zM8 15.6h6v1.8H8z"/>',
        'support'     => '<path d="M12 3a8 8 0 00-8 8v1h2v-1a6 6 0 1112 0v1h2v-1a8 8 0 00-8-8z"/><path d="M3 13.5A1.5 1.5 0 014.5 12h2.1v7H4.5A1.5 1.5 0 013 17.5v-4zM17.4 12h2.1a1.5 1.5 0 011.5 1.5v4a1.5 1.5 0 01-1.5 1.5h-2.1v-7z"/><path d="M19.5 19.4a2.6 2.6 0 01-2.6 2.6H14v-1.8h2.9c.44 0 .8-.36.8-.8h1.8z"/>',
        'users'       => '<path d="M16 11a3 3 0 100-6 3 3 0 000 6zm-8 0a3 3 0 100-6 3 3 0 000 6zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>',
        'arrow-right' => '<path d="M4 11h13.17l-4.58-4.59L14 5l7 7-7 7-1.41-1.41L17.17 13H4v-2z"/>',
        'heart'       => '<path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.53L12 21.35z"/>',
        'facebook'    => '<path d="M14 9V6.9c0-.94.21-1.4 1.62-1.4H17V2.1c-.3-.04-1.3-.1-2.42-.1C12.24 2 10.5 3.5 10.5 6.3V9H7.5v3.5h3V22H14v-9.5h3l.4-3.5H14z"/>',
        'x-twitter'   => '<path fill-rule="evenodd" d="M17.53 3h3.2l-6.99 7.99L22 21h-6.44l-5.04-6.6L4.75 21H1.54l7.48-8.55L1.2 3h6.6l4.56 6.03L17.53 3zm-1.13 16.08h1.78L7.7 4.83H5.79L16.4 19.08z"/>',
        'wordpress'   => '<path fill-rule="evenodd" d="M12 2C6.49 2 2 6.49 2 12s4.49 10 10 10 10-4.49 10-10S17.51 2 12 2zM3.3 12c0-1.26.27-2.46.75-3.54l4.14 11.34A8.71 8.71 0 013.3 12zm8.7 8.7c-.85 0-1.68-.13-2.46-.36l2.61-7.59 2.68 7.34c.02.04.04.08.06.12-.9.32-1.87.49-2.89.49zm1.2-12.79c.52-.03.99-.08.99-.08.47-.06.42-.75-.05-.72 0 0-1.41.11-2.32.11-.85 0-2.29-.11-2.29-.11-.47-.03-.52.69-.05.72 0 0 .44.05.91.08l1.36 3.72-1.91 5.72-3.18-9.44c.52-.03.99-.08.99-.08.47-.06.42-.75-.05-.72 0 0-1.41.11-2.32.11-.16 0-.35-.01-.56-.01A8.7 8.7 0 0112 3.3c2.28 0 4.35.87 5.91 2.29-.04 0-.07-.01-.11-.01-.85 0-1.46.75-1.46 1.55 0 .72.41 1.33.85 2.05.33.58.72 1.33.72 2.41 0 .75-.28 1.61-.66 2.82l-.87 2.9-3.18-9.4zm3.4 11.42l2.66-7.7c.5-1.24.66-2.24.66-3.12 0-.32-.02-.62-.06-.9a8.66 8.66 0 011.14 4.29 8.7 8.7 0 01-4.4 7.43z"/>',
    );

    /**
     * Get an inline SVG icon markup.
     *
     * @param string $name  Icon name.
     * @param string $class Extra class for the icon wrapper.
     * @return string
     */
    public static function get($name, $class = '')
    {
        if (! isset(self::$icons[$name])) {
            return '';
        }

        $classes = 'efe-icon efe-icon-' . $name . ('' !== $class ? ' ' . $class : '');

        return sprintf(
            '<i class="%1$s" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" focusable="false">%2$s</svg></i>',
            esc_attr($classes),
            self::$icons[$name]
        );
    }

    /**
     * Echo an inline SVG icon.
     *
     * @param string $name  Icon name.
     * @param string $class Extra class for the icon wrapper.
     * @return void
     */
    public static function render($name, $class = '')
    {
        echo wp_kses(self::get($name, $class), self::allowed_html());
    }

    /**
     * Allowed HTML tags for the inline SVG markup.
     *
     * @return array
     */
    public static function allowed_html()
    {
        return array(
            'i'    => array(
                'class'       => true,
                'aria-hidden' => true,
            ),
            'svg'  => array(
                'xmlns'       => true,
                'viewbox'     => true,
                'fill'        => true,
                'focusable'   => true,
                'width'       => true,
                'height'      => true,
                'class'       => true,
                'aria-hidden' => true,
            ),
            'path' => array(
                'd'         => true,
                'fill'      => true,
                'fill-rule' => true,
            ),
        );
    }
}
