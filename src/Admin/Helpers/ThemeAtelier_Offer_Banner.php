<?php
/**
 *  The admin offer banner.
 *
 * @since        2.1.11
 * @version      2.1.11
 *
 * @package    eventful-for-elementor
 * @subpackage eventful-for-elementor/src/Admin/Helpers
 * @author     ThemeAtelier<themeatelierbd@gmail.com>
 */


namespace ThemeAtelier\EventfulForElementor\Admin\Helpers;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * The class for all admin notices on the backend.
 */
class ThemeAtelier_Offer_Banner {

	/**
	 * The single instance of the class.
	 *
	 * @var self
	 * @since
	 */
	private static $instance = null;

	/**
	 * Class constructor.
	 */
	private function __construct() {
		add_action( 'admin_notices', array( $this, 'render_offer_banner' ) );
		add_action( 'wp_ajax_themeatelier_dismiss_offer_banner', array( $this, 'dismiss_offer_banner' ) );
	}

	/**
	 * Retrieves the singleton instance of the class.
	 *
	 * This method ensures that only one instance of the class is created (singleton pattern).
	 *
	 * @return self The singleton instance of the class.
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Retrieves the active offers.
	 *
	 * @return array The list of active offers.
	 */
	public function get_active_offers() {
		$now = time();

		// Define offer durations.
		$offers = array(
			'halloween_deal'     => array(
				'id'    => 'halloween_deal_2026',
				'start' => strtotime( '2026-10-19 00:00:00' ),
				'end'   => strtotime( '2026-11-05 23:59:59' ),
				'image' => EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/assets/img/halloween-sale.svg',
				'link'  => 'http://themeatelier.net/deals/?utm_source=eventful_for_elementor&utm_medium=offer_banner&utm_campaign=halloween_deal_2026',
			),

			'black_friday_deal'     => array(
				'id'    => 'black_friday_deal_2026',
				'start' => strtotime( '2026-11-06 00:00:00' ),
				'end'   => strtotime( '2026-12-15 23:59:59' ),
				'image' => EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/assets/img/black-friday-sale.svg',
				'link'  => 'http://themeatelier.net/deals/?utm_source=eventful_for_elementor&utm_medium=offer_banner&utm_campaign=black_friday_deal_2026',
			),

			'christmas_deal'     => array(
				'id'    => 'christmas_deal_2026',
				'start' => strtotime( '2026-12-20 00:00:00' ),
				'end'   => strtotime( '2027-01-15 23:59:59' ),
				'image' => EVENTFUL_ELEMENTOR_PLUGIN_URL . 'src/Admin/assets/img/christmas-sale.svg',
				'link'  => 'http://themeatelier.net/deals/?utm_source=eventful_for_elementor&utm_medium=offer_banner&utm_campaign=christmas_deal_2026',
			),

		);


		$active_offers = array();

		foreach ( $offers as $key => $offer ) {
			if ( $now >= $offer['start'] && $now <= $offer['end'] ) {
				$active_offers[ $key ] = $offer;
			}
		}

		return $active_offers;
	}

	/**
	 * Renders the offer banner on the page.
	 *
	 * @return void
	 */
	public function render_offer_banner() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$active_offers = $this->get_active_offers();

		if ( empty( $active_offers ) ) {
			return;
		}

		// Campaign windows are allowed to overlap (a newer sale supersedes an older
		// one part-way through its run). Rendering every active offer printed one
		// banner per window — two identical banners sharing a DOM id, of which the
		// dismiss button could only ever close the first. Show the newest one only.
		$offer = null;

		foreach ( $active_offers as $candidate ) {
			if ( get_option( 'themeatelier_offer_banner_dismissed_' . $candidate['id'] ) ) {
				continue;
			}

			if ( null === $offer || $candidate['start'] > $offer['start'] ) {
				$offer = $candidate;
			}
		}

		// Every active offer was already dismissed.
		if ( null === $offer ) {
			return;
		}

		// Dismissing closes every offer running right now, so an older overlapping
		// campaign cannot reappear as a second banner on the next page load.
		$dismiss_ids = wp_list_pluck( $active_offers, 'id' );
		$nonce       = wp_create_nonce( 'domain_for_sale_offer_dismiss' );
		?>
		<div id="themeatelier-offer-banner" class="notice notice-info is-dismissible">
			<a href="<?php echo esc_url( $offer['link'] ); ?>" target="_blank">
				<img src="<?php echo esc_url( $offer['image'] ); ?>" alt="ThemeAtelier Offer" style="width:100%;height:auto;">
			</a>

			<button type="button"
				class="notice-dismiss themeatelier-offer-banner-dismiss"
				data-offer-id="<?php echo esc_attr( implode( ',', $dismiss_ids ) ); ?>"
				data-nonce="<?php echo esc_attr( $nonce ); ?>">
			</button>
		</div>
		<script type="text/javascript">
			(function($){
				$(document).on('click', '#themeatelier-offer-banner .notice-dismiss', function(e){
					e.preventDefault();
					var $banner = $(this).closest('#themeatelier-offer-banner');
					$.post(ajaxurl, {
						action: 'themeatelier_dismiss_offer_banner',
						offer_id: $(this).data('offer-id'),
						nonce: $(this).data('nonce')
					});
					$banner.fadeOut(300);
				});
			})(jQuery);
		</script>
		<?php
	}

	/**
	 * Handles the AJAX request to dismiss the offer banner.
	 *
	 * @return void
	 */
	public function dismiss_offer_banner() {
		check_ajax_referer( 'domain_for_sale_offer_dismiss', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'forbidden', 403 );
		}

		$raw = isset( $_POST['offer_id'] ) ? sanitize_text_field( wp_unslash( $_POST['offer_id'] ) ) : '';

		if ( '' === $raw ) {
			wp_send_json_error( 'missing offer', 400 );
		}

		// The offer id becomes part of an option name, so only ids this class
		// actually defines may be written.
		$known = wp_list_pluck( $this->get_active_offers(), 'id' );

		foreach ( explode( ',', $raw ) as $offer_id ) {
			$offer_id = trim( $offer_id );

			if ( in_array( $offer_id, $known, true ) ) {
				update_option( 'themeatelier_offer_banner_dismissed_' . $offer_id, true );
			}
		}

		wp_send_json_success();
	}
}