<?php

/**
 * Email sign-up card on the plugin's own admin page.
 *
 * One optional card offers setup tips by email. Nothing is sent unless the
 * administrator types an address and clicks the button. Then this server sends
 * that address, and nothing else, to wpeventful.com. No site URL, name, version
 * or usage data: WordPress's default user agent contains the site URL, so it is
 * replaced.
 *
 * The answer (signed up or dismissed) is kept in one option, so the card is
 * never shown again on this site. Sites with Pro never get here: this plugin
 * does not run while Eventful Pro for Elementor is active.
 *
 * @package    eventful-for-elementor
 * @subpackage eventful-for-elementor/src/Admin/Helpers
 * @author     ThemeAtelier<themeatelierbd@gmail.com>
 */

namespace ThemeAtelier\EventfulForElementor\Admin\Helpers;

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class SetupSignup
{
    /** Where a sign-up is sent (eventful-util on wpeventful.com). */
    const ENDPOINT = 'https://wpeventful.com/wp-json/eventful-util/v1/setup-signup-elementor';

    /** 'subscribed' or 'dismissed' once answered; not set before that. */
    const OPTION = 'eventful_for_elementor_email_signup';

    /** Both the nonce action and the prefix of the two AJAX actions. */
    const ACTION = 'eventful_for_elementor_signup';

    public function __construct()
    {
        add_action('wp_ajax_' . self::ACTION, [$this, 'subscribe']);
        add_action('wp_ajax_' . self::ACTION . '_dismiss', [$this, 'dismiss']);
    }

    /**
     * Print the card, unless it was answered before.
     *
     * @return void
     */
    public static function render()
    {
        if (! current_user_can('manage_options') || get_option(self::OPTION)) {
            return;
        }
        ?>
        <div class="themeatelier-container">
            <section class="efe-signup" aria-labelledby="efe-signup-title"
                data-action="<?php echo esc_attr(self::ACTION); ?>"
                data-nonce="<?php echo esc_attr(wp_create_nonce(self::ACTION)); ?>"
                data-sending="<?php esc_attr_e('Sending…', 'eventful-for-elementor'); ?>"
                data-done="<?php esc_attr_e('You are on the list. The first email is on its way.', 'eventful-for-elementor'); ?>"
                data-error="<?php esc_attr_e('We could not sign you up just now. Please try again later.', 'eventful-for-elementor'); ?>"
                data-close="<?php esc_attr_e('Close', 'eventful-for-elementor'); ?>">
                <div class="efe-signup__text">
                    <h2 id="efe-signup-title"><?php esc_html_e('Get Eventful setup tips by email', 'eventful-for-elementor'); ?></h2>
                    <p><?php esc_html_e('A few short emails over two weeks with the settings that matter most, then Eventful news and offers now and then. Unsubscribe any time.', 'eventful-for-elementor'); ?></p>
                </div>
                <form class="efe-signup__form">
                    <div class="efe-signup__row">
                        <label for="efe-signup-email" class="screen-reader-text"><?php esc_html_e('Email address', 'eventful-for-elementor'); ?></label>
                        <input type="email" id="efe-signup-email" name="email" required autocomplete="email"
                            aria-describedby="efe-signup-error efe-signup-note"
                            value="<?php echo esc_attr(wp_get_current_user()->user_email); ?>">
                        <button type="submit" class="eventful_btn_primary"><?php esc_html_e('Send me the tips', 'eventful-for-elementor'); ?></button>
                    </div>
                    <p id="efe-signup-error" class="efe-signup__error" role="alert"></p>
                    <p id="efe-signup-note" class="efe-signup__note">
                        <?php esc_html_e('Only this email address is sent, to wpeventful.com.', 'eventful-for-elementor'); ?>
                        <a href="https://themeatelier.net/privacy-policy/" target="_blank" rel="noopener"><?php esc_html_e('Privacy policy', 'eventful-for-elementor'); ?><span class="screen-reader-text"> <?php esc_html_e('(opens in a new tab)', 'eventful-for-elementor'); ?></span></a>
                    </p>
                </form>
                <p class="efe-signup__done" role="status"></p>
                <button type="button" class="efe-signup__close" aria-label="<?php esc_attr_e("No thanks, don't show this again", 'eventful-for-elementor'); ?>">
                    <span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
                </button>
            </section>
        </div>
        <?php
    }

    /**
     * AJAX: send the address the administrator typed, once they clicked the button.
     *
     * @return void
     */
    public function subscribe()
    {
        $this->check_request();

        $email = isset($_POST['email']) && is_string($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked in check_request().
        if (! is_email($email)) {
            wp_send_json_error(['message' => __('Please enter a valid email address.', 'eventful-for-elementor')], 400);
        }

        $response = wp_remote_post(self::ENDPOINT, [
            'timeout'    => 15,
            'user-agent' => 'Eventful for Elementor',
            'headers'    => ['Content-Type' => 'application/json; charset=utf-8'],
            'body'       => wp_json_encode(['email' => $email, 'consent' => true]),
        ]);

        if (is_wp_error($response) || 200 !== (int) wp_remote_retrieve_response_code($response)) {
            wp_send_json_error(['message' => __('We could not sign you up just now. Please try again later.', 'eventful-for-elementor')], 502);
        }

        update_option(self::OPTION, 'subscribed', false);
        wp_send_json_success();
    }

    /**
     * AJAX: the card was closed without signing up.
     *
     * @return void
     */
    public function dismiss()
    {
        $this->check_request();
        update_option(self::OPTION, 'dismissed', false);
        wp_send_json_success();
    }

    /** Administrators only, with a valid nonce. Ends the request otherwise. */
    private function check_request()
    {
        check_ajax_referer(self::ACTION, 'nonce');
        if (! current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You are not allowed to do this.', 'eventful-for-elementor')], 403);
        }
    }
}
