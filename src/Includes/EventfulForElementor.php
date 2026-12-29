<?php

/**
 * The file of the EventfulForElementor class.
 *
 * @link       https://themeatelier.net
 * @since      1.0.0
 *
 * @package EventfulForElementor
 */

namespace ThemeAtelier\EventfulForElementor\Includes;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorAssets;
use ThemeAtelier\EventfulForElementor\Admin\Admin;
use ThemeAtelier\EventfulForElementor\Admin\Migration\EventfulForElementorMigration;
use ThemeAtelier\EventfulForElementor\Frontend\Frontend;

// don't call the file directly.
if (! defined('ABSPATH')) {
    exit;
}
/**
 * The main class of the plugin.
 *
 * Handle all the class and methods of the plugin.
 *
 * @author     ThemeAtelier <themeatelierbd@gmail.com>
 */
class EventfulForElementor
{
    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $plugin_name    The string used to uniquely identify this plugin.
     */
    protected $plugin_name = EVENTFUL_ELEMENTOR_BASENAME;

    /**
     * Plugin version
     *
     * @since    1.0.0
     * @access   protected
     * @var string
     */
    protected $version;

    /**
     * Plugin slug
     *
     * @since    1.0.0
     * @access   protected
     * @var string
     */
    protected $plugin_slug;

    /**
     * Main Loader.
     *
     * The loader that's responsible for maintaining and registering all hooks that empowers
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var object
     */
    protected $loader;

    protected $suffix;

    /**
     * Constructor for the ChatWhatsappPro class.
     *
     * Sets up all the appropriate hooks and actions within the plugin.
     */
    public function __construct()
    {
        $this->version     = EVENTFUL_ELEMENTOR_VERSION;
        $this->plugin_slug = 'eventful-for-elementor';
        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
        add_action('wp_enqueue_scripts', [$this, 'scripts_styles']);
        add_filter('print_styles_array', [$this, 'order_split_styles']);
        add_action('elementor/preview/enqueue_styles', [$this, 'enqueue_preview_styles']);
        add_action('elementor/preview/enqueue_scripts', [$this, 'enqueue_preview_scripts']);
        add_action('init', [$this, 'i18n']);
        add_action('plugins_loaded', [$this, 'init']);
        add_action('plugins_loaded', ['ThemeAtelier\EventfulForElementor\Admin\Migration\EventfulForElementorMigration', 'run'], 5);
        // Widgets saved under the pre-2025 names (eventful-post-*-widget), in batches.
        add_action('plugins_loaded', ['ThemeAtelier\EventfulForElementor\Admin\Migration\EventfulForElementorLegacyWidgets', 'init'], 20);
        add_action('init', [$this, 'clear_elementor_cache_after_update'], 20);
        add_action('activated_plugin', [$this, 'redirect_to']);

        $this->suffix = defined('SCRIPT_DEBUG') && SCRIPT_DEBUG || defined('WP_DEBUG') && WP_DEBUG ? '' : '.min';
    }

    private function load_dependencies()
    {
        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        $this->loader = new Loader();
    }

    /**
     * Define constant if not already set
     *
     * @since 2.2.0
     *
     * @param string      $name Define constant.
     * @param string|bool $value Define constant.
     */
    public function define($name, $value)
    {
        if (!defined($name)) {
            define($name, $value); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.VariableConstantNameFound -- Only ever called with the plugin-prefixed constant names.
        }
    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks()
    {
        new Admin(EVENTFUL_ELEMENTOR_BASENAME, EVENTFUL_ELEMENTOR_VERSION);
    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks()
    {
        new Frontend(EVENTFUL_ELEMENTOR_BASENAME, EVENTFUL_ELEMENTOR_VERSION);
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     */
    public function run()
    {
        $this->loader->run();
    }

    /**
     * Register all scripts and styles without enqueuing.
     */
    private function register_assets()
    {
        // Only real dependencies here: the Carousel and Slider add Swiper (or
        // bxSlider for Ticker mode) when they need it (EventfulForElementorAssets).
        wp_register_script('efe-swiper-bundle', EVENTFUL_ELEMENTOR_URL_ASSETS . 'js/swiper-bundle' . $this->suffix . '.js', array('jquery'), EVENTFUL_ELEMENTOR_VERSION, true);
        wp_register_script('efe-bx-slider', EVENTFUL_ELEMENTOR_URL_ASSETS . 'js/jquery.bxslider' . $this->suffix . '.js', array('jquery'), EVENTFUL_ELEMENTOR_VERSION, true);
        wp_register_script('efe-lazyload', EVENTFUL_ELEMENTOR_URL_ASSETS . 'js/efpe-lazyload' . $this->suffix . '.js', array('jquery'), EVENTFUL_ELEMENTOR_VERSION, true);
        wp_register_script('efe-common', EVENTFUL_ELEMENTOR_URL_ASSETS . 'js/efpe-common' . $this->suffix . '.js', array('jquery'), EVENTFUL_ELEMENTOR_VERSION, true);
        wp_register_script('efe_grid_scripts', EVENTFUL_ELEMENTOR_URL_ASSETS . 'js/grid-scripts' . $this->suffix . '.js', array('jquery', 'efe-common'), EVENTFUL_ELEMENTOR_VERSION, true);
        wp_register_script('efe_carousel_scripts', EVENTFUL_ELEMENTOR_URL_ASSETS . 'js/carousel-scripts' . $this->suffix . '.js', array('jquery', 'efe-common'), EVENTFUL_ELEMENTOR_VERSION, true);
        // Registered but not enqueued globally: the Timeline widget pulls it in through its
        // own script dependencies, so pages without a timeline do not load it.
        wp_register_script('efe_timeline_scripts', EVENTFUL_ELEMENTOR_URL_ASSETS . 'js/timeline-scripts' . $this->suffix . '.js', array('jquery'), EVENTFUL_ELEMENTOR_VERSION, true);

        // Font Awesome: the subset of icons the plugin prints (same webfonts); a widget whose icon
        // controls hold another icon loads the full stylesheet (see EventfulForElementorIcons).
        wp_register_style('efe-fontawesome', EVENTFUL_ELEMENTOR_URL_ASSETS . 'css/fontawesome-subset' . $this->suffix . '.css', array(), EVENTFUL_ELEMENTOR_VERSION);
        wp_register_style('efe-fontawesome-full', EVENTFUL_ELEMENTOR_URL_ASSETS . 'css/fontawesome' . $this->suffix . '.css', array(), EVENTFUL_ELEMENTOR_VERSION);
        wp_register_style('efe-bx-slider', EVENTFUL_ELEMENTOR_URL_ASSETS . 'css/jquery.bxslider' . $this->suffix . '.css', array(), EVENTFUL_ELEMENTOR_VERSION);
        wp_register_style('efe-swiper-bundle', EVENTFUL_ELEMENTOR_URL_ASSETS . 'css/swiper-bundle' . $this->suffix . '.css', array(), EVENTFUL_ELEMENTOR_VERSION);

        $main_css = is_rtl()
            ? EVENTFUL_ELEMENTOR_URL_ASSETS . 'css/eventful.main-rtl' . $this->suffix . '.css'
            : EVENTFUL_ELEMENTOR_URL_ASSETS . 'css/eventful.main' . $this->suffix . '.css';
        wp_register_style('efe-eventful-main', $main_css, array('efe-fontawesome'), EVENTFUL_ELEMENTOR_VERSION, 'all');
        // Split from eventful.main.css in 2.3.0: the pre-made template styles and each widget's
        // own layout styles, loaded only by the widgets that use them (EventfulForElementorAssets).
        foreach (EventfulForElementorAssets::STYLE_PARTS as $part) {
            $part_css = EVENTFUL_ELEMENTOR_URL_ASSETS . 'css/eventful.' . $part . (is_rtl() ? '-rtl' : '') . $this->suffix . '.css';
            wp_register_style('efe-eventful-' . $part, $part_css, array('efe-eventful-main'), EVENTFUL_ELEMENTOR_VERSION, 'all');
        }
    }

    /**
     * Prints the stylesheets split from eventful.main.css in their source order (main, pre-made,
     * then the layouts), whatever order the widgets on the page asked for them in: some layout
     * rules override pre-made ones, as they did when they were one file.
     *
     * @param string[] $todo Style handles about to be printed.
     * @return string[]
     */
    public function order_split_styles($todo)
    {
        $order = array('efe-eventful-main');
        foreach (EventfulForElementorAssets::STYLE_PARTS as $part) {
            $order[] = 'efe-eventful-' . $part;
        }
        $sorted = array_values(array_intersect($order, (array) $todo));
        if (count($sorted) < 2) {
            return $todo;
        }
        $i = 0;
        foreach ($todo as $key => $handle) {
            if (in_array($handle, $order, true)) {
                $todo[$key] = $sorted[$i++];
            }
        }
        return $todo;
    }

    /**
     * Localize AJAX data onto already-registered script handles.
     */
    private function localize_scripts()
    {
        $data = array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('ta_eventful_for_elementor_nonce'),
        );
        wp_localize_script('efe_grid_scripts', 'ta_eventful_for_elementor', $data);
        wp_localize_script('efe_carousel_scripts', 'ta_eventful_for_elementor', $data);
    }

    /**
     * Register assets for the frontend (wp_enqueue_scripts hook).
     * Widgets declare their dependencies via get_style_depends() / get_script_depends().
     * @since 1.0.0
     */
    public function scripts_styles()
    {
        $this->register_assets();
        $this->localize_scripts();
    }

    /**
     * Explicitly enqueue all plugin styles inside the Elementor preview iframe.
     */
    public function enqueue_preview_styles()
    {
        $this->register_assets();
        // Any icon can be picked in the editor, so the preview has the full set.
        wp_enqueue_style('efe-fontawesome-full');
        wp_enqueue_style('efe-swiper-bundle');
        wp_enqueue_style('efe-bx-slider');
        wp_enqueue_style('efe-eventful-main');
        // Template Type and layout can be switched in the editor, so the preview has every part.
        foreach (EventfulForElementorAssets::STYLE_PARTS as $part) {
            wp_enqueue_style('efe-eventful-' . $part);
        }
    }

    /**
     * Explicitly enqueue all plugin scripts inside the Elementor preview iframe.
     */
    public function enqueue_preview_scripts()
    {
        $this->register_assets();
        wp_enqueue_script('efe-swiper-bundle');
        wp_enqueue_script('efe-bx-slider');
        wp_enqueue_script('efe_grid_scripts');
        wp_enqueue_script('efe_carousel_scripts');
        $this->localize_scripts();
    }

    /**
     * Load Text Domain
     * @since 1.0.0
     */
    public function i18n()
    {
        // Translations are loaded by WordPress itself for plugins hosted on WordPress.org.
    }

    /**
     * Initialize the plugin
     * @since 1.0.0
     */
    public function init()
    {
        // Check if the ELementor installed and activated
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_main_plugin']);
            return;
        }

        if (!version_compare(ELEMENTOR_VERSION, MINIMUM_ELEMENTOR_VERSION, '>=')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
            return;
        }

        if (!version_compare(PHP_VERSION, MINIMUM_PHP_VERSION, '>=')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);
            return;
        }

        // Events come from The Events Calendar, or from Eventful 3.0+ (which can
        // also run the calendar without The Events Calendar).
        if (!EventSource::is_ready()) {
            add_action('admin_notices', [$this, 'tribe_event_main_fail_load']);

            return;
        }
    }

    /**
     * Admin Notice
     * Warning when the site doesn't have Elementor installed or activated
     * @since 1.0.0
     */
    public function admin_notice_missing_main_plugin()
    {
        $message = sprintf(
            /* translators: 1: Plugin name, 2: Required plugin name */
            esc_html__('"%1$s" requires "%2$s" to be installed and activated', 'eventful-for-elementor'),
            '<strong>' . esc_html__('Eventful For Elementor', 'eventful-for-elementor') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'eventful-for-elementor') . '</strong>'
        );

        printf('<div class="notice notice-warning is-dimissible"><p>%1$s</p></div>', wp_kses_post($message));
    }

    /**
     * Admin Notice
     * Warning when the site doesn't have a minimum required Elementor version.
     * @since 1.0.0
     */
    public function admin_notice_minimum_elementor_version()
    {
        $message = sprintf(
            /* translators: 1: Plugin name, 2: Required plugin name, 3: Required version number */
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater', 'eventful-for-elementor'),
            '<strong>' . esc_html__('Eventful For Elementor', 'eventful-for-elementor') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'eventful-for-elementor') . '</strong>',
            MINIMUM_ELEMENTOR_VERSION
        );
        printf('<div class="notice notice-warning is-dimissible"><p>%1$s</p></div>', wp_kses_post($message));
    }

    /**
     * Admin Notice
     * Warning when the site doesn't have a minimum required PHP version.
     * @since 1.0.0
     */
    public function admin_notice_minimum_php_version()
    {
        $message = sprintf(
            /* translators: 1: Plugin name, 2: Required software name (PHP), 3: Required version number */
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater', 'eventful-for-elementor'),
            '<strong>' . esc_html__('Eventful For Elementor', 'eventful-for-elementor') . '</strong>',
            '<strong>' . esc_html__('PHP', 'eventful-for-elementor') . '</strong>',
            MINIMUM_PHP_VERSION
        );
        printf('<div class="notice notice-warning is-dimissible"><p>%1$s</p></div>', wp_kses_post($message));
    }

    public function print_error($message)
    {
        if (!$message) {
            return;
        }
        // PHPCS - $message should not be escaped
        echo '<div class="error">' . wp_kses_post($message) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    public function tribe_event_main_fail_load()
    {
        $screen = get_current_screen();
        if (isset($screen->parent_file) && 'plugins.php' === $screen->parent_file && 'update' === $screen->id) {
            return;
        }

        $plugin          = 'the-events-calendar/the-events-calendar.php';
        $eventful_plugin = 'eventful/eventful.php';
        $installed       = get_plugins();
        $buttons         = array();

        if (EventSource::has_core()) {
            // Eventful is active but set to use The Events Calendar, which is not active.
            if (!current_user_can('activate_plugins')) {
                return;
            }
            $message  = '<h3>' . esc_html__('Eventful For Elementor has no events to show', 'eventful-for-elementor') . '</h3>';
            $message .= '<p>' . esc_html__('Eventful is set to use The Events Calendar, which is not active. Activate The Events Calendar, or move your events into Eventful (Eventful > Migration).', 'eventful-for-elementor') . '</p>';
            if (isset($installed[$plugin])) {
                $buttons[] = sprintf('<a href="%s" class="button-primary">%s</a>', esc_url(wp_nonce_url('plugins.php?action=activate&plugin=' . $plugin . '&plugin_status=all&paged=1&s', 'activate-plugin_' . $plugin)), esc_html__('Activate The Events Calendar', 'eventful-for-elementor'));
            }
        } elseif (efpe_is_the_events_calendar_installed() || isset($installed[$eventful_plugin])) {
            if (!current_user_can('activate_plugins')) {
                return;
            }
            $message  = '<h3>' . esc_html__('Eventful For Elementor needs The Events Calendar or Eventful', 'eventful-for-elementor') . '</h3>';
            $message .= '<p>' . esc_html__('Activate The Events Calendar or Eventful to start using all of Eventful For Elementor plugin’s features.', 'eventful-for-elementor') . '</p>';
            if (efpe_is_the_events_calendar_installed()) {
                $buttons[] = sprintf('<a href="%s" class="button-primary">%s</a>', esc_url(wp_nonce_url('plugins.php?action=activate&plugin=' . $plugin . '&plugin_status=all&paged=1&s', 'activate-plugin_' . $plugin)), esc_html__('Activate The Events Calendar', 'eventful-for-elementor'));
            }
            if (isset($installed[$eventful_plugin])) {
                $buttons[] = sprintf('<a href="%s" class="button">%s</a>', esc_url(wp_nonce_url('plugins.php?action=activate&plugin=' . $eventful_plugin . '&plugin_status=all&paged=1&s', 'activate-plugin_' . $eventful_plugin)), esc_html__('Activate Eventful', 'eventful-for-elementor'));
            }
        } else {
            if (!current_user_can('install_plugins')) {
                return;
            }
            $message  = '<h3>' . esc_html__('Eventful For Elementor plugin requires installing The Events Calendar or Eventful', 'eventful-for-elementor') . '</h3>';
            $message .= '<p>' . esc_html__('Install and activate The Events Calendar, or Eventful (which can also run your calendar on its own), to start using all of Eventful For Elementor plugin’s features.', 'eventful-for-elementor') . '</p>';
            $buttons[] = sprintf('<a href="%s" class="button-primary">%s</a>', esc_url(wp_nonce_url(self_admin_url('update.php?action=install-plugin&plugin=the-events-calendar'), 'install-plugin_the-events-calendar')), esc_html__('Install The Events Calendar', 'eventful-for-elementor'));
            $buttons[] = sprintf('<a href="%s" class="button">%s</a>', esc_url(wp_nonce_url(self_admin_url('update.php?action=install-plugin&plugin=eventful'), 'install-plugin_eventful')), esc_html__('Install Eventful', 'eventful-for-elementor'));
        }

        if ($buttons) {
            $message .= '<p>' . implode(' ', $buttons) . '</p>';
        }

        $this->print_error($message);
    }

    /**
     * Send the user to the welcome screen the first time the plugin is activated.
     *
     * Only ever redirects for a genuine single-plugin activation made through the
     * plugins screen. Every other activation route — WP-CLI, cron, AJAX, REST, the
     * bulk "Activate" action and network activation — must be left alone: exiting
     * there aborts the caller mid-run, which is what made the plugin look like it
     * had failed to activate on automated compatibility tests.
     *
     * @param string $plugin Basename of the plugin that was just activated.
     */
    public function redirect_to($plugin)
    {
        if (EVENTFUL_ELEMENTOR_BASENAME !== $plugin) {
            return;
        }

        // Never interrupt a non-interactive activation.
        if (
            (defined('WP_CLI') && WP_CLI)
            || wp_doing_ajax()
            || wp_doing_cron()
            || (defined('REST_REQUEST') && REST_REQUEST)
            || (function_exists('wp_is_json_request') && wp_is_json_request())
            || is_network_admin()
        ) {
            return;
        }

        // Bulk activation activates several plugins in one request; redirecting
        // after the first one would silently skip the rest.
        if (isset($_GET['activate-multi'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            return;
        }

        // Only a real, single "Activate" click from the plugins screen.
        $action = isset($_REQUEST['action']) ? sanitize_key(wp_unslash($_REQUEST['action'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ('activate' !== $action) {
            return;
        }

        if (! current_user_can('activate_plugins')) {
            return;
        }

        wp_safe_redirect(admin_url('admin.php?page=eventful-for-elementor'));
        exit;
    }

    /**
     * After an update, clear Elementor's generated CSS and cached page assets once.
     *
     * Elementor stores each page's widget dependencies (_elementor_page_assets);
     * without this, pages keep loading the assets the previous version declared.
     */
    public function clear_elementor_cache_after_update()
    {
        if (get_option('efe_assets_version') === EVENTFUL_ELEMENTOR_VERSION || !did_action('elementor/loaded')) {
            return;
        }
        \Elementor\Plugin::$instance->files_manager->clear_cache();
        update_option('efe_assets_version', EVENTFUL_ELEMENTOR_VERSION);
    }
}
