<?php

namespace ThemeAtelier\EventfulForElementor\Admin\HelpPage;

use ThemeAtelier\EventfulForElementor\Admin\Helpers\SetupSignup;
use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorSettingsAPI;

if (! defined('ABSPATH')) {
    exit;
}  // if direct access.

/**
 * The help class for the Eventful for Elementor Free
 */
class Help
{

    /**
     * Single instance of the class
     *
     * @var null
     */
    protected static $_instance = null;

    /**
     * Plugins Path variable.
     *
     * @var array
     */
    protected static $plugins = array(
        'greet-bubble'              => 'greet-bubble.php',
        'domain-for-sale'           => 'domain-for-sale.php',
        'ask-faq'                   => 'ask-faq.php',
        'attentive-security'        => 'attentive-security.php',
        'better-chat-support'       => 'messenger-chat-support.php',
        'bizreview'                 => 'bizreview.php',
        'booklet-booking-system'    => 'booklet.php',
        'skype-chat'                => 'skype-chat.php',
        'chat-help'                 => 'chat-whatsapp.php',
        'chat-telegram'             => 'telegram-chat.php',
        'chat-viber'                => 'chat-viber-lite.php',
        'click-to-dial'             => 'click-to-dial.php',
        'click-to-mail'             => 'click-to-mail.php',
        'darkify'                   => 'darkify.php',
        'eventful-for-elementor'    => 'eventful-for-elementor.php',
        'postify'                   => 'postify.php',
    );


    /**
     * Welcome pages
     *
     * @var array
     */
    public $pages = array(
        'eventful-for-elemenetor',
    );

    /**
     * Not show this plugin list.
     *
     * @var array
     */
    protected static $not_show_plugin_list = array('eventful-for-elementor', 'chat-viber', 'chat-telegram', 'click-to-dial', 'chat-skype', 'click-to-mail', 'ask-faq,', 'attentive-security', 'booklet-booking-system', 'postify', 'ask-faq');
    private $settings_api;
    /**
     * Help page construct function.
     */
    public function __construct()
    {
        add_action('eventful_recommended_page_menu', array($this, 'help_admin_menu'), 80);
        add_action('admin_enqueue_scripts', array($this, 'help_page_enqueue_scripts'));
        // Add this line to register the option
        register_setting('efe_ea_addons', 'efe_ea_addons', array('sanitize_callback' => array(__CLASS__, 'sanitize_option_values')));
        $page   = isset($_GET['page']) ? sanitize_text_field(wp_unslash($_GET['page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only compares the current admin page slug.
        if ('eventful-for-elementor' !== $page) {
            return;
        }
        add_action('admin_print_scripts', array($this, 'disable_admin_notices'));
        // Elementor adds its own review request to every screen whose ID contains
        // "elementor", which includes this page. Run later and ask for ours instead.
        add_filter('admin_footer_text', array($this, 'admin_footer_text'), 20);
        $this->settings_api = new EventfulForElementorSettingsAPI;
        add_action('admin_init', array($this, 'admin_init'));
    }

    /**
     * Footer text on the plugin's admin page.
     *
     * @return string
     */
    public function admin_footer_text()
    {
        return sprintf(
            /* translators: 1: Plugin name, 2: Link to the plugin's review page */
            __('Enjoying %1$s? Please leave us a %2$s rating. It really helps!', 'eventful-for-elementor'),
            '<strong>' . esc_html__('Eventful for Elementor', 'eventful-for-elementor') . '</strong>',
            '<a href="https://wordpress.org/support/plugin/eventful-for-elementor/reviews/#new-post" target="_blank" rel="noopener">&#9733;&#9733;&#9733;&#9733;&#9733;</a>'
        );
    }

    /**
     * Sanitize a stored settings array (on/off toggles and text values).
     *
     * @param mixed $value The submitted value.
     * @return mixed
     */
    public static function sanitize_option_values($value)
    {
        if (is_array($value)) {
            return map_deep($value, 'sanitize_text_field');
        }
        return is_scalar($value) ? sanitize_text_field((string) $value) : $value;
    }

    /**
     * Admin Init.
     */
    public function admin_init()
    {
        // set the settings.
        $this->settings_api->set_sections($this->get_settings_sections());
        $this->settings_api->set_fields($this->get_settings_fields());

        // initialize settings.
        $this->settings_api->admin_init();
    }
    /**
     * Settings Sections.
     */
    public function get_settings_sections()
    {
        $sections = apply_filters(
            'efe_ea_settings_sections', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
            array(
                array(
                    'id'     => 'efe_ea_addons',
                    'title'  => esc_html__('Turn each Eventful widget on or off. Widgets you turn off are hidden from the Elementor panel.', 'eventful-for-elementor'),
                    'addons' => true,
                    'icon'   => 'dashicons dashicons-admin-tools',
                ),

            )
        );

        return $sections;
    }

    /**
     * Returns all the settings fields
     *
     * @return array settings fields
     */
    public function get_settings_fields()
    {

        // Each widget's live demo page, linked from the corner of its card.
        $demo_base = 'https://elementor.wpeventful.com/';

        $settings_fields = apply_filters(
            'efe_ea_settings_fields', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
            array(
                'efe_ea_addons' => apply_filters(
                    'efe_ea_required_addons', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Invokes a core / third-party hook, or a public hook kept unchanged for backward compatibility.
                    array(
                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'grid_layout',
                            'label'   => esc_html__('Grid', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Responsive multi-column event grid with live filters, search and ready-made designs.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-gallery-grid',
                            'demo_url' => $demo_base . 'events-grid/',
                            'type'    => 'toggle',
                            'default' => 'on',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'carousel_layout',
                            'label'   => esc_html__('Carousel', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Touch-friendly event carousel with autoplay, arrows, dots and per-device columns.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-carousel',
                            'demo_url' => $demo_base . 'events-carousel/',
                            'type'    => 'toggle',
                            'default' => 'on',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'slider_layout',
                            'label'   => esc_html__('Slider', 'eventful-for-elementor'),
                            'desc'    => esc_html__('One event per slide with a full-width image. Great for hero sections and featured events.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-slider-push',
                            'demo_url' => $demo_base . 'events-slider/',
                            'type'    => 'toggle',
                            'default' => 'on',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'minimal_list_layout',
                            'label'   => esc_html__('Minimal List', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Compact event rows with the image beside the details, plus four ready-made designs.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-bullet-list',
                            'demo_url' => $demo_base . 'events-minimal-list/',
                            'type'    => 'toggle',
                            'default' => 'on',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'timeline_layout',
                            'label'   => esc_html__('Timeline', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Events alternate along a centre line that fills as visitors scroll, with month labels.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-time-line',
                            'demo_url' => $demo_base . 'events-timeline/',
                            'type'    => 'toggle',
                            'default' => 'on',
                        ),

                        // Layouts Eventful reserves for Pro: shown here with a PRO badge and
                        // a locked toggle, the same way the Layout Preset picker shows them.
                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'masonry_layout',
                            'label'   => esc_html__('Masonry', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Staggered masonry layout for event cards of different heights.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-gallery-masonry',
                            'demo_url' => $demo_base . 'events-masonry/',
                            'type'    => 'toggle',
                            'default' => 'off',
                            'class'     => 'efe-pro-feature',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'list_layout',
                            'label'   => esc_html__('List', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Full-width event list with the image on the left or right of the details.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-editor-list-ul',
                            'demo_url' => $demo_base . 'events-list/',
                            'type'    => 'toggle',
                            'default' => 'off',
                            'class'     => 'efe-pro-feature',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'table_layout',
                            'label'   => esc_html__('Table', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Events in a clean table, ideal for schedules and agendas.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-table',
                            'demo_url' => $demo_base . 'events-table/',
                            'type'    => 'toggle',
                            'default' => 'off',
                            'class'     => 'efe-pro-feature',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'accordion_layout',
                            'label'   => esc_html__('Accordion', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Expandable event rows that reveal the details on click.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-accordion',
                            'demo_url' => $demo_base . 'events-accordion/',
                            'type'    => 'toggle',
                            'default' => 'off',
                            'class'     => 'efe-pro-feature',
                        ),

                        array(
                            'name'    => EVENTFUL_ELEMENTOR_EA_PREFIX . 'calendar_layout',
                            'label'   => esc_html__('Calendar', 'eventful-for-elementor'),
                            'desc'    => esc_html__('Month, week and agenda calendar views for your events.', 'eventful-for-elementor'),
                            'icon'    => 'eicon-calendar',
                            'demo_url' => $demo_base . 'events-calendar/',
                            'type'    => 'toggle',
                            'default' => 'off',
                            'class'     => 'efe-pro-feature',
                        ),



                    )
                ),



            )
        );

        return $settings_fields;
    }

    /**
     * Add admin menu.
     *
     * @return void
     */
    public function help_admin_menu()
    {
        add_submenu_page(
            'admin.php?page=custompage',
            __('Recommended', 'eventful-for-elementor'),
            __('Recommended', 'eventful-for-elementor'),
            'manage_options',
            'admin.php?page=eventful-for-elementor#recommended',
        );
        add_submenu_page(
            'admin.php?page=custompage',
            __('Lite vs Pro', 'eventful-for-elementor'),
            __('Lite vs Pro', 'eventful-for-elementor'),
            'manage_options',
            'admin.php?page=eventful-for-elementor#lite-to-pro'
        );

        add_submenu_page(
            'admin.php?page=custompage',
            __('Get Help', 'eventful-for-elementor'),
            __('Get Help', 'eventful-for-elementor'),
            'manage_options',
            'eventful',
            array(
                $this,
                'help_page_callback',
            )
        );
    }


    /**
     * Main Help page Instance
     *
     * @static
     * @return self Main instance
     */
    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }

        return self::$_instance;
    }

    /**
     * Help_page_enqueue_scripts function.
     *
     * @return void
     */
    /**
     * Cache-busting version for a file in this directory.
     *
     * The plugin version alone cannot change while a stylesheet is being edited, so the
     * browser keeps the old copy. Appending the file's modified time means an edit is
     * always picked up, while the plugin version stays readable in the URL.
     *
     * @param string $relative_path Path relative to this file's directory.
     * @return string
     */
    private static function asset_version($relative_path)
    {
        $path = plugin_dir_path(__FILE__) . $relative_path;

        return file_exists($path)
            ? EVENTFUL_ELEMENTOR_VERSION . '.' . filemtime($path)
            : EVENTFUL_ELEMENTOR_VERSION;
    }

    public function help_page_enqueue_scripts($hook = '')
    {
        // Scope to this plugin's own screen. Loading the help page stylesheet and
        // script on every admin screen leaked its styles into unrelated pages and
        // ran its handlers where none of its markup exists.
        if ('toplevel_page_eventful-for-elementor' !== $hook) {
            return;
        }

        wp_enqueue_style('eventful-for-elementor-help-style', plugins_url('assets/css/help-page.css', __FILE__), array(), self::asset_version('assets/css/help-page.css'));
        wp_enqueue_script('eventful-for-elementor-help-script', plugins_url('assets/js/help-page.js', __FILE__), array('jquery'), self::asset_version('assets/js/help-page.js'), true);
    }



    /**
     * Sprtf_plugins_info_api_help_page function.
     *
     * @return void
     */
    public function themeatelier_plugins_info_api_help_page()
    {
        $plugins_arr = get_transient('efe_themeatelier_plugins');
        if (false === $plugins_arr) {
            // WordPress's own client: HTTPS and JSON (the old call used plain HTTP and
            // unserialize()d the response).
            if (!function_exists('plugins_api')) {
                require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
            }
            $plugins = plugins_api('query_plugins', array(
                'author'   => 'themeatelier',
                'per_page' => 120,
                'page'     => 1,
                'fields'   => array(
                    'short_description' => true,
                    'icons'             => true,
                    'active_installs'   => true,
                    'downloaded'        => true,
                    'last_updated'      => true,
                    'rating'            => true,
                    'num_ratings'       => true,
                ),
            ));

            if (! is_wp_error($plugins)) {

                $plugins_arr = array();

                if (isset($plugins->plugins) && (count($plugins->plugins) > 0)) {
                    foreach ($plugins->plugins as $pl) {
                        $pl = (object) $pl; // The API returns each plugin as an array.
                        if (! in_array($pl->slug, self::$not_show_plugin_list, true)) {
                            $plugins_arr[] = array(
                                'slug'              => $pl->slug,
                                'name'              => $pl->name,
                                'version'           => $pl->version,
                                'downloaded'        => $pl->downloaded,
                                'active_installs'   => $pl->active_installs,
                                'last_updated'      => strtotime($pl->last_updated),
                                'rating'            => $pl->rating,
                                'num_ratings'       => $pl->num_ratings,
                                'short_description' => $pl->short_description,
                                'icons'             => isset($pl->icons) ? (array) $pl->icons : array(),
                            );
                        }
                    }
                }

                set_transient('efe_themeatelier_plugins', $plugins_arr, 24 * HOUR_IN_SECONDS);
            }
        }

        if (is_array($plugins_arr) && (count($plugins_arr) > 0)) {
            array_multisort(array_column($plugins_arr, 'active_installs'), SORT_DESC, $plugins_arr);


            foreach ($plugins_arr as $plugin) {
                $plugin_slug = $plugin['slug'];
                if (isset(self::$plugins[$plugin_slug])) {
                    $plugin_file = self::$plugins[$plugin_slug];
                } else {
                    $plugin_file = $plugin_slug . '.php';
                }

                $plugin_icons = isset($plugin['icons']) ? (array) $plugin['icons'] : array();
                $plugin_icon  = '';
                foreach (array('2x', '1x', 'svg', 'default') as $icon_size) {
                    if (! empty($plugin_icons[$icon_size])) {
                        $plugin_icon = $plugin_icons[$icon_size];
                        break;
                    }
                }

                $details_link = network_admin_url('plugin-install.php?tab=plugin-information&amp;plugin=' . $plugin['slug'] . '&amp;TB_iframe=true&amp;width=600&amp;height=550');
?>
                <div class="plugin-card <?php echo esc_attr($plugin_slug); ?>" id="<?php echo esc_attr($plugin_slug); ?>">
                    <div class="plugin-card-top">
                        <div class="name column-name">
                            <h3>
                                <a class="thickbox" title="<?php echo esc_attr($plugin['name']); ?>"
                                    href="<?php echo esc_url($details_link); ?>">
                                    <?php echo esc_html($plugin['name']); ?>
                                    <?php if ('' !== $plugin_icon) : ?>
                                        <img src="<?php echo esc_url($plugin_icon); ?>"
                                            class="plugin-icon" />
                                    <?php endif; ?>
                                </a>
                            </h3>
                        </div>
                        <div class="action-links">
                            <ul class="plugin-action-buttons">
                                <li>
                                    <?php
                                    if ($this->is_plugin_installed($plugin_slug, $plugin_file)) {
                                        if ($this->is_plugin_active($plugin_slug, $plugin_file)) {
                                    ?>
                                            <button type="button" class="button button-disabled" disabled="disabled">Active</button>
                                        <?php
                                        } else {
                                        ?>
                                            <a href="<?php echo esc_url($this->activate_plugin_link($plugin_slug, $plugin_file)); ?>"
                                                class="button button-primary activate-now">
                                                <?php esc_html_e('Activate', 'eventful-for-elementor'); ?>
                                            </a>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <a href="<?php echo esc_url($this->install_plugin_link($plugin_slug)); ?>"
                                            class="button install-now">
                                            <?php esc_html_e('Install Now', 'eventful-for-elementor'); ?>
                                        </a>
                                    <?php } ?>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url($details_link); ?>" class="thickbox open-plugin-details-modal"
                                        aria-label="<?php echo esc_html('More information about ' . $plugin['name']); ?>"
                                        title="<?php echo esc_attr($plugin['name']); ?>">
                                        <?php esc_html_e('More Details', 'eventful-for-elementor'); ?>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="desc column-description">
                            <p><?php echo esc_html(isset($plugin['short_description']) ? $plugin['short_description'] : ''); ?></p>
                            <p class="authors"> <cite>By <a href="https://themeatelier.com/">Themeatelier</a></cite></p>
                        </div>
                    </div>
                    <?php
                    echo '<div class="plugin-card-bottom">';

                    if (isset($plugin['rating'], $plugin['num_ratings'])) {
                    ?>
                        <div class="vers column-rating">
                            <?php
                            wp_star_rating(
                                array(
                                    'rating' => $plugin['rating'],
                                    'type'   => 'percent',
                                    'number' => $plugin['num_ratings'],
                                )
                            );
                            ?>
                            <span class="num-ratings">(<?php echo esc_html(number_format_i18n($plugin['num_ratings'])); ?>)</span>
                        </div>
                    <?php
                    }
                    if (isset($plugin['version'])) {
                    ?>
                        <div class="column-updated">
                            <strong><?php esc_html_e('Version:', 'eventful-for-elementor'); ?></strong>
                            <span><?php echo esc_html($plugin['version']); ?></span>
                        </div>
                    <?php
                    }

                    if (isset($plugin['active_installs'])) {
                    ?>
                        <div class="column-downloaded">
                            <?php echo esc_html(number_format_i18n($plugin['active_installs'])) . esc_html__('+ Active Installations', 'eventful-for-elementor'); ?>
                        </div>
                    <?php
                    }

                    if (isset($plugin['last_updated'])) {
                    ?>
                        <div class="column-compatibility">
                            <strong><?php esc_html_e('Last Updated:', 'eventful-for-elementor'); ?></strong>
                            <span><?php echo esc_html(human_time_diff($plugin['last_updated'])) . ' ' . esc_html__('ago', 'eventful-for-elementor'); ?></span>
                        </div>
                    <?php
                    }

                    echo '</div>';
                    ?>
                </div>
        <?php
            }
        }
    }

    /**
     * Check plugins installed function.
     *
     * @param string $plugin_slug Plugin slug.
     * @param string $plugin_file Plugin file.
     * @return boolean
     */
    public function is_plugin_installed($plugin_slug, $plugin_file)
    {
        return file_exists(WP_PLUGIN_DIR . '/' . $plugin_slug . '/' . $plugin_file);
    }

    /**
     * Check active plugin function
     *
     * @param string $plugin_slug Plugin slug.
     * @param string $plugin_file Plugin file.
     * @return boolean
     */
    public function is_plugin_active($plugin_slug, $plugin_file)
    {
        return is_plugin_active($plugin_slug . '/' . $plugin_file);
    }

    /**
     * Install plugin link.
     *
     * @param string $plugin_slug Plugin slug.
     * @return string
     */
    public function install_plugin_link($plugin_slug)
    {
        return wp_nonce_url(self_admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug), 'install-plugin_' . $plugin_slug);
    }

    /**
     * Active Plugin Link function
     *
     * @param string $plugin_slug Plugin slug.
     * @param string $plugin_file Plugin file.
     * @return string
     */
    public function activate_plugin_link($plugin_slug, $plugin_file)
    {
        return wp_nonce_url(admin_url('admin.php?page=eventful-for-elementor&action=activate&plugin=' . $plugin_slug . '/' . $plugin_file . '#recommended'), 'activate-plugin_' . $plugin_slug . '/' . $plugin_file);
    }


    /**
     * Making page as clean as possible
     */
    public function disable_admin_notices()
    {

        global $wp_filter;

        $page   = isset($_GET['page']) ? sanitize_text_field(wp_unslash($_GET['page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only compares the current admin page slug.
        if ('eventful-for-elementor' == $page) {
            if (isset($wp_filter['user_admin_notices'])) {
                unset($wp_filter['user_admin_notices']);
            }
            if (isset($wp_filter['admin_notices'])) {
                unset($wp_filter['admin_notices']);
            }
            if (isset($wp_filter['all_admin_notices'])) {
                unset($wp_filter['all_admin_notices']);
            }
        }
    }
    /**
     * The Eventful Help Callback.
     *
     * @return void
     */
    public function help_page_callback()
    {

        add_thickbox();

        $action   = isset($_GET['action']) ? sanitize_text_field(wp_unslash($_GET['action'])) : '';
        $plugin   = isset($_GET['plugin']) ? sanitize_text_field(wp_unslash($_GET['plugin'])) : '';
        $_wpnonce = isset($_GET['_wpnonce']) ? sanitize_text_field(wp_unslash($_GET['_wpnonce'])) : '';

        if (isset($action, $plugin) && ('activate' === $action) && wp_verify_nonce($_wpnonce, 'activate-plugin_' . $plugin)) {
            activate_plugin($plugin, '', false, true);
        }

        if (isset($action, $plugin) && ('deactivate' === $action) && wp_verify_nonce($_wpnonce, 'deactivate-plugin_' . $plugin)) {
            deactivate_plugins($plugin, '', false, true);
        }

        ?>
        <div class="eventful">
            <!-- Header section start -->
            <section class="themeatelier__help header">
                <div class="themeatelier-container">
                    <div class="header_nav">
                        <div class="header_nav_left">
                            <div class="header_nav_logo">
                                <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/eventful-logo.svg') ?>"
                                    alt="logo">
                            </div>
                            <div class="header_nav_menu">
                                <ul>

                                    <li>
                                        <a href="<?php echo esc_url(get_admin_url('') . 'admin.php?page=eventful-for-elementor#widgets'); ?>" data-id="widgets" class="active">
                                            <?php Icons::render('layout'); ?>
                                            <?php echo esc_html__('Widgets', 'eventful-for-elementor') ?>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="<?php echo esc_url(get_admin_url('') . 'admin.php?page=eventful-for-elementor#get-start'); ?>" data-id="get-start-tab">
                                            <?php Icons::render('play'); ?>
                                            <?php echo esc_html__('Get Started', 'eventful-for-elementor') ?>
                                        </a>
                                    </li>
                                    <li>

                                        <a href="<?php echo esc_url(get_admin_url('') . 'admin.php?page=eventful-for-elementor#recommended'); ?>" data-id="recommended-tab">
                                            <?php Icons::render('thumbs-up'); ?>
                                            <?php echo esc_html__('Recommended', 'eventful-for-elementor') ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo esc_url(get_admin_url('') . 'admin.php?page=eventful-for-elementor#lite-to-pro'); ?>" data-id="lite-to-pro-tab">
                                            <?php Icons::render('badge'); ?>
                                            <?php echo esc_html__('Lite vs Pro', 'eventful-for-elementor') ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo esc_url(get_admin_url('') . 'admin.php?page=eventful-for-elementor#pro-plugins'); ?>" data-id="pro-plugins-tab">
                                            <?php Icons::render('info'); ?>
                                            <?php echo esc_html__('Pro Plugins', 'eventful-for-elementor') ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="header_nav_right">
                            <div class="header_nav_right_menu">
                                <a target="_blank" href="https://wpeventful.com/elementor/pricing/"><?php echo esc_html__('🚀 Upgrade to Pro', 'eventful-for-elementor') ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--header section end -->

            <?php SetupSignup::render(); ?>

            <!-- Start Page -->
            <section class="start_page tab-content" id="get-start-tab">
                <div class="themeatelier-container">
                    <div class="start_page_wrapper">
                        <div class="start_page_nav">
                            <div class="nav_left">
                                <h2 class="section_title"><?php echo esc_html__('Welcome to Eventful for Elementor!', 'eventful-for-elementor') ?><span class="version__badge"><?php echo esc_html(EVENTFUL_ELEMENTOR_VERSION) ?></span></h2>
                                <span class="section_subtitle">
                                    <?php echo esc_html__('Thank you for installing Eventful for Elementor! Watch this video to get started with the plugin.', 'eventful-for-elementor') ?>
                                </span>
                            </div>
                            <div class="nev_right">
                                <?php Icons::render('youtube'); ?>
                                <a target="_blank" href="https://www.youtube.com/@themeatelier"><?php echo esc_html__('YouTube Channel', 'eventful-for-elementor'); ?></a>
                            </div>
                        </div>
                        <div class="section_video">
                            <div class="video">
                                <iframe width="724" height="405" src="https://www.youtube.com/embed/C6ml71oWHps"
                                    title="Eventful for Elementor: Event Widgets for The Events Calendar" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                            <div class="section_video_play_list">
                                <div class="play_list_item active" data-video_id="C6ml71oWHps">
                                    <div class="play_list_item_img">
                                        <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/eventful-intro.jpg') ?>" alt="">
                                    </div>
                                    <div class="play_list_item_content">
                                        <div class="title">Eventful for Elementor: Event Widgets for The Events Calendar</div>
                                        <span>1:57</span>
                                    </div>
                                </div>
                                <div class="play_list_item" data-video_id="qjaYKsAh9k4">
                                    <div class="play_list_item_img">
                                        <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/eventful.jpg') ?>" alt="">
                                    </div>
                                    <div class="play_list_item_content">
                                        <div class="title">Events Showcase For Elementor And The Events Calendar WordPress Plugin</div>
                                        <span>5:41</span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <ul class="section_buttons">

                            <li>
                                <a target="_blank" class="eventful_btn_primary"
                                    href="https://wpeventful.com/elementor/"><?php echo esc_html__('Live Demo', 'eventful-for-elementor') ?></a>
                            </li>
                            <li>
                                <a target="_blank" class="eventful_btn_secondary arrow-btn"
                                    href="https://wpeventful.com/elementor/pricing/"><?php echo esc_html__('Upgrade To Pro', 'eventful-for-elementor') ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="section_quick_help">
                        <div class="quick_help_wrapper">
                            <a target="_blank" href="https://wpeventful.com/elementor/docs/overview/" class="quick_help_item">
                                <div class="quick_help_item_icon"><?php Icons::render('document'); ?></div>
                                <div class="quick_help_item_content">
                                    <h4 class="quick_help_item_title">
                                        <?php echo esc_html__('Documentation', 'eventful-for-elementor') ?>
                                    </h4>
                                    <div class="content"><?php echo esc_html__('Explore everything Eventful for Elementor can do in our detailed documentation.', 'eventful-for-elementor') ?></div>
                                </div>
                            </a>
                            <a target="_blank" href="https://wordpress.org/support/plugin/eventful-for-elementor/" class="quick_help_item">
                                <div class="quick_help_item_icon"><?php Icons::render('support'); ?></div>
                                <div class="quick_help_item_content">
                                    <h4 class="quick_help_item_title">
                                        <?php echo esc_html__('Technical Support', 'eventful-for-elementor') ?>
                                    </h4>
                                    <div class="content"><?php echo esc_html__('For personalized assistance, reach out to our skilled support team for prompt help.', 'eventful-for-elementor') ?></div>
                                </div>
                            </a>
                            <a target="_blank" href="https://www.themeatelier.net/contact/" class="quick_help_item">
                                <div class="quick_help_item_icon"><?php Icons::render('users'); ?></div>
                                <div class="quick_help_item_content">
                                    <h4 class="quick_help_item_title">
                                        <?php echo esc_html__('Hire Us!', 'eventful-for-elementor') ?>
                                    </h4>
                                    <div class="content"><?php echo esc_html__('We are available for freelance work for any WordPress, React, NextJS projects. Click to contact us.', 'eventful-for-elementor') ?></div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Widgets Page -->
            <section id="widgets" class="widgets_page tab-content active">
                <div class="themeatelier-container">

                    <?php

                    $count = count($this->get_settings_sections());
                    if ($count <= 1) {
                        $class = 'efe-ea-settings-sections-no';
                    } else {
                        $class = 'efe-ea-settings-sections-yes';
                    }

                    echo '<div class="wrap efe-wrap about-wrap efe-ea-settings-wrap ' . esc_attr($class) . '">';
                    settings_errors();
                    $this->settings_api->show_navigation();
                    $this->settings_api->show_forms();
                    echo '</div>';
                    ?>
                </div>
            </section>

            <!-- Recommended Page -->
            <section id="recommended-tab" class="recommended_page tab-content">
                <div class="themeatelier-container">
                    <h2 class="help_page_title">Enhance your Website with our Free Robust Plugins</h2>
                    <div class="themeatelier-wp-list-table plugin-install-php">
                        <div class="recommended_plugins" id="the-list">
                            <?php
                            $this->themeatelier_plugins_info_api_help_page();
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Lite To Pro Page -->
            <section class="themeatelier__help lite_vs_pro_page tab-content" id="lite-to-pro-tab">
                <div class="themeatelier-container">
                    <h2 class="help_page_title">Lite Vs Pro Comparison</h2>
                    <div class="lite_vs_pro_page_wrap">
                        <div class="themeatelier-features">
                            <ul>
                                <li class="themeatelier-header">
                                    <span class="themeatelier-title"><?php echo esc_html__('FEATURES', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free"><?php echo esc_html__('Lite', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-pro">🚀<?php echo esc_html__('PRO', 'eventful-for-elementor'); ?></span>
                                </li>

                                <!-- ======== LAYOUTS ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('All Free Version Features', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Event Layout Widgets (Grid, Carousel, Slider, Minimal List, Timeline, Masonry, List, Table, Accordion, Calendar)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free"><b>5</b></span>
                                    <span class="themeatelier-pro"><b>10</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Timeline Layout Styles (Vertical Style 01-05, Horizontal Timeline)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free"><b>1</b></span>
                                    <span class="themeatelier-pro"><b>5</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Timeline Customization (Date Badge Color, Line Thickness & Color, Event Dot Color, Month/Year Separator)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Pre-made Templates for Quick Setup', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== FILTERING ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Filter By Event Types (Latest, Featured)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Events View By (Upcoming, Past, All)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free"><?php echo esc_html__('Upcoming Only', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-pro"><?php echo esc_html__('All options', 'eventful-for-elementor'); ?></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Filter Order By (ID, Title, Event Start Date, Slug, Random, ASC, DESC)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Hide Free Events', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Hide Events Without Featured Images', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Advanced Live Search & Sort By Keyword', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Advanced Live Filter By Category & Tags', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Advanced Live Filter By Venue, Organizer & Event Type (Time Based)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Filter By Timeframe & Month', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Ajax Live Filter Type (Button, Dropdown, Radio, Checkbox)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free"><b>1</b></span>
                                    <span class="themeatelier-pro"><b>4</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Filter by Event Date & Time Range', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Show / Hide Filter Button & Reset Button', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== DISPLAY & STYLING ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Section Title (Text, HTML Tag, Color, Alignment, Margin)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Item Same Height', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Item Border, Radius, Box Shadow, Background, Inner Padding, etc.', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Content Position (Default, Right, Left, Overlay)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free"><b>1</b></span>
                                    <span class="themeatelier-pro"><b>4</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('List Layout Image Position (Left, Right)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Image Custom Dimensions and Retina Ready Supported', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Enable Event Image Lazy Load', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Replace Default/Featured Event Image with First Resource (Image, Video, Audio)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Zoom In, Zoom Out, and Grayscale Modes for Event Images', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== EVENT CONTENT FIELDS ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Sortable Event Elements (Drag & Drop Ordering)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-new"><?php echo esc_html__('New', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Title (HTML Tag, Character Limit, Alignment, Margin)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Meta (Venue, Price, Event Time, Organizer, Taxonomy, Series Archive)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free"><b>5</b></span>
                                    <span class="themeatelier-pro"><b>6</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Meta Icons', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Meta Styles (Separator, Alignment, Margin)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Content (Display Type, Limit, Strip Tags, Ellipsis)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Event Read More Button (Type, Label, Color, Border, Padding)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== SOCIAL SHARE ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title">
                                        <?php echo esc_html__('Social Share (Facebook, Twitter, LinkedIn, Email, WhatsApp, Pinterest, Instagram, etc.)', 'eventful-for-elementor'); ?>
                                        <i class="themeatelier-hot"><?php echo esc_html__('Hot', 'eventful-for-elementor'); ?></i>
                                    </span>
                                    <span class="themeatelier-free"><b>5</b></span>
                                    <span class="themeatelier-pro"><b>13</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Social Share (Icon Shape, Alignment)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Social Share Custom Colors, Border & Margin', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== PAGINATION ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Pagination Type (Load More, Ajax Number, Infinite Scroll, No Ajax)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free"><b>1</b></span>
                                    <span class="themeatelier-pro"><b>4</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Separate Mobile Pagination Type', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Pagination Settings (Color, Alignment, Items Per Page, etc.)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== CAROUSEL ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Carousel Mode (Standard, Center, Ticker, Multi Row)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free"><b>1</b></span>
                                    <span class="themeatelier-pro"><b>4</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Powerful Carousel Settings (AutoPlay, AutoPlay Speed, Carousel Speed, Pause on Hover, Infinite Loop, Direction, etc.)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Carousel Transition Effect (Slide, Fade, Coverflow, Cube, Flip)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free"><b>1</b></span>
                                    <span class="themeatelier-pro"><b>5</b></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Navigation Arrows Positions', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Navigation Arrows Icon Variants', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Navigation & Pagination Styling (Color, Border, Radius, Icon Size, Preloader)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Adaptive Carousel Height, Tab & Key Navigation, Touch Swipe, Mouse Drag, Mouse Wheel', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== DETAIL PAGE ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Detail Page Link Type, Target & Nofollow', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== TYPOGRAPHY & COLORS ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Advanced Typography for All Elements (800+ Google Fonts)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Elementor Global Colors & Fonts', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                                <!-- ======== INTEGRATIONS & OTHER ======== -->
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Drag & Drop Elementor Widgets', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Events Schema SEO Support', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-close-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('Multilingual Ready (Polylang)', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>
                                <li class="themeatelier-body">
                                    <span class="themeatelier-title"><?php echo esc_html__('RTL Language Support', 'eventful-for-elementor'); ?></span>
                                    <span class="themeatelier-free themeatelier-check-icon"></span>
                                    <span class="themeatelier-pro themeatelier-check-icon"></span>
                                </li>

                            </ul>
                        </div>

                        <div class="themeatelier-upgrade-to-pro">
                            <h2 class="themeatelier-section-title"><?php echo esc_html__('Upgrade To PRO & Enjoy Advanced Features!', 'eventful-for-elementor'); ?></h2>
                            <span class="themeatelier-section-subtitle">
                                <?php echo esc_html__('Site owners are already using Eventful for Elementor to build beautiful event showcases with The Events Calendar, why won’t you!', 'eventful-for-elementor'); ?>
                            </span>
                            <div class="themeatelier-upgrade-to-pro-btn">
                                <div class="themeatelier-action-btn">
                                    <a target="_blank" href="https://wpeventful.com/elementor/pricing/" class="eventful_btn_primary">
                                        <?php echo esc_html__('Upgrade to Pro Now!', 'eventful-for-elementor'); ?>
                                    </a>
                                    <span class="themeatelier-small-paragraph">
                                        <?php
                                        /* translators: %s: Refund policy link */
                                        echo sprintf(esc_html__('14-Day No-Questions-Asked %s', 'eventful-for-elementor'), '<a target="_blank" href="https://themeatelier.net/refund-policy/">' . esc_html__('Refund Policy', 'eventful-for-elementor') . '</a>'); ?>
                                    </span>
                                </div>
                                <a target="_blank" class="eventful_btn_secondary" href="https://wpeventful.com/elementor/features/"><?php echo esc_html__('See All Features', 'eventful-for-elementor'); ?></a>
                                <a target="_blank" class="eventful_btn_secondary" href="https://wpeventful.com/elementor/"><?php echo esc_html__('Pro Live Demo', 'eventful-for-elementor'); ?></a>
                            </div>
                        </div>
                    </div>

                    <div class="eventful">
                        <div class="eventful_title_section">
                            <span class="eventful-subtitle"><?php echo esc_html__('NO NEED TO TAKE OUR WORD FOR IT', 'eventful-for-elementor'); ?></span>
                            <h2 class="themeatelier-section-title"><?php echo esc_html__('Our Users Love Eventful for Elementor!', 'eventful-for-elementor'); ?></h2>
                        </div>
                        <div class="eventful_wrap">

                            <div class="eventful_area">
                                <div class="eventful_content">
                                    <p><?php echo esc_html__('This plugin was exactly what my client needed. We found a bug initially, and it was addressed in less than a week. Very happy with this plugin and the developers!', 'eventful-for-elementor'); ?></p>
                                </div>
                                <div class="eventful-info">
                                    <div class="themeatelier-img">
                                        <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/user_image.jpg'); ?>"
                                            alt="<?php echo esc_attr__('ccarmical', 'eventful-for-elementor'); ?>">
                                    </div>
                                    <div class="themeatelier-info">
                                        <h3><?php echo esc_html__('ccarmical', 'eventful-for-elementor'); ?></h3>
                                        <div class="themeatelier-star">
                                            <i>★★★★★</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="eventful_area">
                                <div class="eventful_content">
                                    <p><?php echo esc_html__('Love this product. Simple, Easy to use, and packed with functionality!', 'eventful-for-elementor'); ?></p>
                                </div>
                                <div class="eventful-info">
                                    <div class="themeatelier-img">
                                        <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/user_image.jpg'); ?>"
                                            alt="<?php echo esc_attr__('constitutional294', 'eventful-for-elementor'); ?>">
                                    </div>
                                    <div class="themeatelier-info">
                                        <h3><?php echo esc_html__('constitutional294', 'eventful-for-elementor'); ?></h3>
                                        <div class="themeatelier-star">
                                            <i>★★★★★</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="eventful_area">
                                <div class="eventful_content">
                                    <p><?php echo esc_html__('Great plugin at a killer price. It does the basic job easily and customization features go deep. Really fast customer support also noteworthy.Thanks!', 'eventful-for-elementor'); ?></p>
                                </div>
                                <div class="eventful-info">
                                    <div class="themeatelier-img">
                                        <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/user_image.jpg'); ?>"
                                            alt="<?php echo esc_attr__('Albertmargeli', 'eventful-for-elementor'); ?>">
                                    </div>
                                    <div class="themeatelier-info">
                                        <h3><?php echo esc_html__('Albertmargeli', 'eventful-for-elementor'); ?></h3>
                                        <div class="themeatelier-star">
                                            <i>★★★★★</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- About Page -->
            <section id="pro-plugins-tab" class="themeatelier__help about-page tab-content">
                <div class="themeatelier-container">
                    <h2 class="help_page_title">Upgrade your Website with our High-quality Plugins!</h2>
                    <div class="themeatelier-our-plugin-list">
                        <div class="themeatelier-our-plugin-list-wrap">
                            <a target="_blank" class="themeatelier-our-plugin-list-box" href="https://darkifywp.com/">
                                <div class="box_btn">
                                    View Details
                                    <?php Icons::render('arrow-right'); ?>
                                </div>
                                <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/plugins/darkify.png'); ?>" alt="Darkify">
                                <h4>Darkify - WordPress Dark Mode Plugin</h4>
                                <p>Darkify is an advanced dark mode plugin for any WordPress website. The plugin has the option to enable a dark mode switcher for the front end and also WordPress admin.</p>
                            </a>
                            <a target="_blank" class="themeatelier-our-plugin-list-box" href="https://wpeventful.com/">
                                <div class="box_btn">
                                    View Details
                                    <?php Icons::render('arrow-right'); ?>
                                </div>
                                <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/plugins/eventful.png'); ?>" alt="Eventful">
                                <h4>Eventful – Events Showcase for The Events Calendar (Shortcode Version)</h4>
                                <p>With "Eventful," you can effortlessly create intelligent layouts for "The Events Calendar" plugin, effectively addressing and resolving compatibility issues that may arise.</p>
                            </a>
                            <a target="_blank" class="themeatelier-our-plugin-list-box" href="https://wpdomainforsale.com/">
                                <div class="box_btn">
                                    View Details
                                    <?php Icons::render('arrow-right'); ?>
                                </div>
                                <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/plugins/domain-for-sale.png'); ?>" alt="Domain For Sale">
                                <h4>WordPress Domain For Sale Plugin</h4>
                                <p>The ultimate WordPress plugin for domain sales, appraisals, auctions, and marketplace management.</p>
                            </a>
                            <a target="_blank" class="themeatelier-our-plugin-list-box" href="https://wpchathelp.com/">
                                <div class="box_btn">
                                    View Details
                                    <?php Icons::render('arrow-right'); ?>
                                </div>
                                <!-- chat-help ships a .gif icon on wordpress.org; the .png path 404s. -->
                                <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/plugins/chat-help.png'); ?>" alt="WhatsApp Chat Help">
                                <h4>WhatsApp Chat Help - Chat Support Plugin For WordPress</h4>
                                <p>WhatsApp Chat Help is a WordPress plugin that allows website owners to easily add a WhatsApp chat button to their website.</p>
                            </a>
                            <a target="_blank" class="themeatelier-our-plugin-list-box" href="https://greetplayer.com/pricing/">
                                <div class="box_btn">
                                    View Details
                                    <?php Icons::render('arrow-right'); ?>
                                </div>
                                <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/plugins/greet-bubble.png'); ?>" alt="GreetPlayer">
                                <h4>GreetPlayer – Video Player, Video Bubble, Audio Player & Lead Capture</h4>
                                <p>Video and audio player, floating video bubble and playlists with call-to-action buttons and built-in analytics.</p>
                            </a>
                            <a target="_blank" class="themeatelier-our-plugin-list-box" href="https://wpeventful.com/elementor/pricing/?utm_source=eventful_for_elementor_plugin&utm_medium=pro_plugins_tab&utm_campaign=regular">
                                <div class="box_btn">
                                    View Details
                                    <?php Icons::render('arrow-right'); ?>
                                </div>
                                <img src="<?php echo esc_url(EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/HelpPage/assets/images/eventful-for-elementor.png') ?>" alt="logo">
                                <h4>Eventful for Elementor Pro – Events Showcase for The Events Calendar</h4>
                                <p>Unlock 10 Elementor event widgets, including Masonry, List, Table, Accordion and Calendar, plus advanced AJAX filters and carousel modes.</p>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer Section -->
            <section class="themeatelier_footer">
                <div class="themeatelier_footer_top">
                    <p>
                        <span>Made With <?php Icons::render('heart'); ?></span>
                        By the Team <a target="_blank" href="https://themeatelier.net/">ThemeAtelier</a>
                    </p>
                    <p>Get connected with</p>
                    <ul>
                        <li>
                            <a target="_blank" href="https://www.facebook.com/ThemeAtelier/"><?php Icons::render('facebook'); ?></a>
                        </li>
                        <li>
                            <a target="_blank" href="https://x.com/intent/follow?screen_name=themeatelier"><?php Icons::render('x-twitter'); ?></a>
                        </li>
                        <li>
                            <a target="_blank" href="https://profiles.wordpress.org/themeatelier/#content-plugins"><?php Icons::render('wordpress'); ?></a>
                        </li>
                        <li>
                            <a target="_blank" href="https://www.youtube.com/@themeatelier"><?php Icons::render('youtube'); ?></a>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
<?php
    }
}
