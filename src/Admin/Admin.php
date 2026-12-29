<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://themeatelier.net
 * @since      1.0.0
 *
 * @package    eventful-for-elementor
 * @subpackage eventful-for-elementor/src/Admin
 */

namespace ThemeAtelier\EventfulForElementor\Admin;

use ThemeAtelier\EventfulForElementor\Admin\Helpers\ReviewNotice;
use ThemeAtelier\EventfulForElementor\Admin\Helpers\SetupSignup;
use ThemeAtelier\EventfulForElementor\Admin\Helpers\ThemeAtelier_Offer_Banner;
use ThemeAtelier\EventfulForElementor\Admin\HelpPage\Help;

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
class Admin
{

    protected $suffix;
    private $plugin_name;
    private $version;

    private $help_page;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version)
    {
        $this->suffix      = defined('SCRIPT_DEBUG') && SCRIPT_DEBUG || defined('WP_DEBUG') && WP_DEBUG ? '' : '.min';
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        add_action('elementor/init', [$this, 'init_category']);
        // `elementor/widgets/register` replaced `elementor/widgets/widgets_registered`
        // in Elementor 3.5; the old hook still fires but emits a deprecation notice.
        if (version_compare(defined('ELEMENTOR_VERSION') ? ELEMENTOR_VERSION : '3.5.0', '3.5.0', '>=')) {
            add_action('elementor/widgets/register', [$this, 'init_widgets']);
        } else {
            add_action('elementor/widgets/widgets_registered', [$this, 'init_widgets']);
        }
        add_action('elementor/editor/before_enqueue_scripts', [$this, 'enqueue_editor_assets']);
        add_filter('elementor/editor/localize_settings', [$this, 'add_pro_layout_promotions']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_notice_styles']);
        add_action('admin_menu', array($this, 'eventful_for_elementor_support_submenu'));

        // Help is a singleton: instantiating it a second time registers every one
        // of its hooks twice (settings, notices, asset enqueues).
        $this->help_page = Help::instance();

        if (! defined('THEMEATELIER_OFFER_BANNER_LOADED')) {
            define('THEMEATELIER_OFFER_BANNER_LOADED', true);
            ThemeAtelier_Offer_Banner::instance();
        }

        new ReviewNotice();

        // The one-time "setup tips by email" card on the plugin's own page.
        new SetupSignup();

        // get_option() can return a non-array (false on a fresh multisite install),
        // which is a fatal `foreach` on PHP 8.
        $active_plugins = (array) get_option('active_plugins', array());
        foreach ($active_plugins as $active_plugin) {
            if (! is_string($active_plugin)) {
                continue;
            }
            if (false !== strpos($active_plugin, 'eventful-for-elementor.php')) {
                add_filter('plugin_action_links_' . $active_plugin, array($this, 'eventful_for_elementor_action_links'));
                add_filter('plugin_row_meta', array($this, 'after_eventful_for_elementor_row_meta'), 10, 4);
            }
        }
    }

    /**
     * Init Category Section
     * @since 1.0.0
     */
    public function init_category()
    {
        \Elementor\Plugin::instance()->elements_manager->add_category(
            'eventful-for-elementor',
            [
                'title' => esc_html__('Eventful', 'eventful-for-elementor'),
            ],
            1
        );
    }

    /**
     * Init Widgets
     * @since 1.0.0
     */
    public function init_widgets()
    {
        $options = get_option('efe_ea_addons');
        $options_grid = isset($options['efe_ea_grid_layout']) ? $options['efe_ea_grid_layout'] : 'on';
        $options_carousel = isset($options['efe_ea_carousel_layout']) ? $options['efe_ea_carousel_layout'] : 'on';
        $options_slider = isset($options['efe_ea_slider_layout']) ? $options['efe_ea_slider_layout'] : 'on';
        $options_minimal_list = isset($options['efe_ea_minimal_list_layout']) ? $options['efe_ea_minimal_list_layout'] : 'on';
        $options_timeline = isset($options['efe_ea_timeline_layout']) ? $options['efe_ea_timeline_layout'] : 'on';
        if ('on' == $options_grid) {
            require_once EVENTFUL_ELEMENTOR_PLUGIN_PATH . 'src/Admin/Widgets/eventful-event-grid.php';
        }
        if ('on' == $options_carousel) {
            require_once EVENTFUL_ELEMENTOR_PLUGIN_PATH . 'src/Admin/Widgets/eventful-event-carousel.php';
        }
        if ('on' == $options_slider) {
            require_once EVENTFUL_ELEMENTOR_PLUGIN_PATH . 'src/Admin/Widgets/eventful-event-slider.php';
        }
        if ('on' == $options_minimal_list) {
            require_once EVENTFUL_ELEMENTOR_PLUGIN_PATH . 'src/Admin/Widgets/eventful-event-minimal-list.php';
        }
        if ('on' == $options_timeline) {
            require_once EVENTFUL_ELEMENTOR_PLUGIN_PATH . 'src/Admin/Widgets/eventful-event-timeline.php';
        }

        // List widgets saved by 1.0.0 (the List widget is Pro-only since 1.1.0).
        require_once EVENTFUL_ELEMENTOR_PLUGIN_PATH . 'src/Admin/Widgets/eventful-event-list-placeholder.php';
    }

    public function eventful_for_elementor_support_submenu()
    {
        add_menu_page(
            __('Eventful For Elementor', 'eventful-for-elementor'),
            'Eventful For Elementor',
            'manage_options',
            'eventful-for-elementor',
            [$this->help_page, 'help_page_callback'],
            'dashicons-calendar',
            6
        );
        do_action('eventful_for_elementor_before_upgrade_pro_menu');
        add_submenu_page(
            'eventful-for-elementor',
            __(
                'Upgrade To Pro!',
                'eventful-for-elementor'
            ),
            sprintf('<span style="color: #35b747;font-weight:bold;" class="eventful-for-elementor-get-pro-text">%s</span>', __('Upgrade To Pro! 👑', 'eventful-for-elementor')),
            'manage_options',
            'https://wpeventful.com/elementor/pricing/?utm_source=eventful_for_elementor_plugin&utm_medium=submenu_page&utm_campaign=regular'
        );
        do_action('eventful_for_elementor_after_upgrade_pro_menu');
    }

    public function eventful_for_elementor_action_links(array $links)
    {
        $url = get_admin_url() . "admin.php?page=eventful-for-elementor";
        $new_links = array(
            sprintf('<a href="' . esc_url($url) . '">' . esc_html__('Settings', 'eventful-for-elementor') . '</a>'),
            sprintf('<a target="_blank" href="https://wordpress.org/support/plugin/eventful-for-elementor/">' . esc_html__('Support', 'eventful-for-elementor') . '</a>'),
            // sprintf('<a style="font-weight: bold;color:rgb(53, 183, 71)" target="_blank" href="https://themeatelier.net/downloads/eventful-for-elementor/?ref=1">' . esc_html__('Go Pro', 'eventful-for-elementor') . '</a>'),
        );
        $links[] = sprintf('<a style="font-weight: bold;color:#35b747" target="_blank" href="https://wpeventful.com/elementor/pricing/?utm_source=eventful_for_elementor_plugin&utm_medium=action_link&utm_campaign=regular">%s</a>', esc_html__('Go Pro!', 'eventful-for-elementor'));
        return array_merge($new_links, $links);
    }

        /**
     * Add plugin row meta link.
     *
     * @since 2.0
     *
     * @param array  $plugin_meta .
     * @param string $file .
     *
     * @return array
     */
    public function after_eventful_for_elementor_row_meta($plugin_meta, $file)
    {

        if (EVENTFUL_ELEMENTOR_BASENAME === $file) {
            $plugin_meta[] = '<a href="' . esc_url(EVENTFUL_ELEMENTOR_DEMO_URL) . '" target="_blank">' . __('Live Demo', 'eventful-for-elementor') . '</a>';
        }

        return $plugin_meta;
    }

    /**
     * Styles for the admin notices this plugin renders.
     *
     * The review request and the offer banner are printed on every admin screen,
     * so their styles cannot live in help-page.css, which is scoped to this
     * plugin's own screen. This stylesheet holds only those notice rules.
     */
    public function enqueue_notice_styles()
    {
        wp_enqueue_style(
            'efpe-admin-notices',
            plugin_dir_url(__FILE__) . 'assets/css/admin-notices' . $this->suffix . '.css',
            array(),
            EVENTFUL_ELEMENTOR_VERSION
        );
    }

    /**
     * Enqueue editor-only script and style that lock Pro-only controls in the widget panel.
     */
    public function enqueue_editor_assets()
    {
        $assets_url = plugin_dir_url(__FILE__) . 'assets/';
        wp_enqueue_style(
            'efpe-editor',
            $assets_url . 'css/efpe-editor.css',
            array(),
            EVENTFUL_ELEMENTOR_VERSION
        );
        wp_enqueue_script(
            'efpe-editor',
            $assets_url . 'js/efpe-editor.js',
            array('jquery'),
            EVENTFUL_ELEMENTOR_VERSION,
            true
        );

        if (self::has_pro()) {
            return;
        }

        $promo_copy = [];
        foreach (self::pro_layout_promotions() as $efpe_name => $efpe_promo) {
            $promo_copy[$efpe_name] = [
                'title'   => $efpe_promo['title'],
                'content' => sprintf(
                    /* translators: %s: layout name, for example "Eventful Masonry". */
                    esc_html__('%s is a Pro layout. Upgrade to Eventful Pro for Elementor to use it, along with the rest of the Pro layouts.', 'eventful-for-elementor'),
                    $efpe_promo['title']
                ),
            ];
        }

        wp_localize_script('efpe-editor', 'efpeProPromotions', [
            'widgets' => $promo_copy,
            'ctaText' => esc_html__('Go Pro', 'eventful-for-elementor'),
            'ctaUrl'  => 'https://wpeventful.com/elementor/pricing/?utm_source=eventful_for_elementor_plugin&utm_medium=widget_panel&utm_campaign=regular',
        ]);
    }

    /**
     * The layouts that belong to Eventful Pro for Elementor, with the icon and title each
     * one uses there, so a locked panel entry looks like the real widget it stands for.
     *
     * @return array
     */
    private static function pro_layout_promotions()
    {
        return [
            'eventful-event-masonry-widget' => [
                'title' => esc_html__('Eventful Masonry', 'eventful-for-elementor'),
                'icon'  => 'eicon-gallery-masonry',
            ],
            'eventful-event-list-widget' => [
                'title' => esc_html__('Eventful List', 'eventful-for-elementor'),
                'icon'  => 'eicon-post-list',
            ],
            'eventful-event-table-widget' => [
                'title' => esc_html__('Eventful Table', 'eventful-for-elementor'),
                'icon'  => 'eicon-table',
            ],
            'eventful-event-accordion-widget' => [
                'title' => esc_html__('Eventful Accordion', 'eventful-for-elementor'),
                'icon'  => 'eicon-accordion',
            ],
            'eventful-event-calendar-widget' => [
                'title' => esc_html__('Eventful Calendar', 'eventful-for-elementor'),
                'icon'  => 'eicon-calendar',
            ],
        ];
    }

    /**
     * Whether Eventful Pro for Elementor is running.
     *
     * @return bool
     */
    private static function has_pro()
    {
        return defined('EVENTFUL_PRO_ELEMENTOR_VERSION');
    }

    /**
     * List the Pro-only layouts in the Elementor widget panel as locked widgets.
     *
     * Elementor draws a padlock on any panel entry whose `editable` is false, which is how
     * its own Pro widgets appear to someone without Elementor Pro. The editor adds every
     * entry in `promotionWidgets` that way, so the Eventful Pro layouts are listed
     * here and appear in the Eventful category beside the free ones.
     *
     * These are panel entries only — no widget is registered, so nothing can be dropped
     * onto a page. When Eventful Pro for Elementor is active it registers the real widgets
     * under these same names, so the entries are skipped to avoid listing each one twice.
     *
     * `categories` is a JSON string because the editor runs `JSON.parse()` on it.
     *
     * @param array $client_env Editor settings passed to the client.
     * @return array
     */
    public function add_pro_layout_promotions($client_env)
    {
        if (self::has_pro()) {
            return $client_env;
        }

        $promotions = [];
        foreach (self::pro_layout_promotions() as $efpe_name => $efpe_promo) {
            $promotions[] = [
                'name'       => $efpe_name,
                'title'      => $efpe_promo['title'],
                'icon'       => $efpe_promo['icon'],
                'categories' => wp_json_encode(['eventful-for-elementor']),
            ];
        }

        $existing = isset($client_env['promotionWidgets']) && is_array($client_env['promotionWidgets'])
            ? $client_env['promotionWidgets']
            : [];

        $client_env['promotionWidgets'] = array_merge($existing, $promotions);

        return $client_env;
    }
}
