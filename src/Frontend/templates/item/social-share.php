<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template files are included from inside a method, so these variables are local, not globals. Their names are part of the theme-override contract.
if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * Social share
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/item/social-share.php
 *
 * @package    Eventful_for_elementor
 * @subpackage Eventful_for_elementor/public
 */

?>
<?php
// Icon shape (Circle is the stylesheet default, so it adds no class).
$social_icon_shape_class = \ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorPremade::setting('social_icon_shape', $options, $efpe_settings, '');
$social_icon_shape_class = in_array($social_icon_shape_class, array('eventful_for_elementor_rounded', 'eventful_for_elementor_square', 'icon_only'), true) ? $social_icon_shape_class : '';
?>
<div class="eventful__item__socail-share">
	<?php
	do_action('eventful_for_elementor_add_first_socials');
	foreach ($social_sharing_media as $style_key => $style_value) {
		switch ($style_value) {
			case 'facebook':
	?>
				<a title="<?php echo esc_attr('Facebook', 'eventful-for-elementor') ?>" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url(get_the_permalink($post)); ?>" class="efpe-social-icon <?php echo esc_attr($social_icon_shape_class); ?> efpe-facebook" onClick="window.open('https://www.facebook.com/sharer.php?u=<?php echo esc_url(get_the_permalink($post)); ?>','Facebook','width=450,height=300,left='+(screen.availWidth/2-300)+',top='+(screen.availHeight/2-150)+''); return false;"><i class="elementor-icons-manager__tab__item__icon fab fa-facebook-f"></i></a>
			<?php
				break;
			case 'twitter':
			?>
				<a title="<?php echo esc_attr('Twitter', 'eventful-for-elementor') ?>" onClick="window.open('https://twitter.com/share?url=<?php echo esc_url(get_the_permalink($post)); ?>&amp;text=<?php echo esc_attr(get_the_title($post)); ?>','Twitter share','width=450,height=300,left='+(screen.availWidth/2-300)+',top='+(screen.availHeight/2-150)+''); return false;" href="https://twitter.com/share?url=<?php echo esc_url(get_the_permalink($post)); ?>&amp;text=<?php echo esc_attr(get_the_title($post)); ?>" class="efpe-social-icon <?php echo esc_attr($social_icon_shape_class); ?> efpe-twitter"> <i class="elementor-icons-manager__tab__item__icon fab fa-twitter"></i></a>
			<?php
				break;
			case 'linkedIn':
			?>
				<a href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo esc_url(get_the_permalink($post)); ?>" title="<?php echo esc_attr('linkedIn', 'eventful-for-elementor') ?>" class="efpe-social-icon <?php echo esc_attr($social_icon_shape_class); ?> efpe-linkedin" onClick="window.open('https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo esc_url(get_the_permalink($post)); ?>','Linkedin','width=450,height=300,left='+(screen.availWidth/2-431)+',top='+(screen.availHeight/2-250)+''); return false;" href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo esc_url(get_the_permalink($post)); ?>"> <i class="elementor-icons-manager__tab__item__icon fab fa-linkedin-in"></i></a>
			<?php
				break;
			case 'email':
			?>
				<a href="mailto:?Subject=<?php echo esc_attr(get_the_title($post)); ?>&amp;Body=<?php echo esc_url(get_the_permalink($post)); ?>" title="<?php echo esc_attr('Email', 'eventful-for-elementor') ?>" class="efpe-social-icon <?php echo esc_attr($social_icon_shape_class); ?> efpe-envelope"> <i class="elementor-icons-manager__tab__item__icon far fa-envelope"></i></a>
			<?php
				break;
			case 'whatsapp':
			?>
				<a href="https://api.whatsapp.com/send?text=<?php echo esc_attr(get_the_title($post)); ?>%20<?php echo esc_url(get_the_permalink($post)); ?>" onClick="window.open('https://api.whatsapp.com/send?text=<?php echo esc_attr(get_the_title($post)); ?>%20<?php echo esc_url(get_the_permalink($post)); ?>','whatsapp','width=450,height=300,left='+(screen.availWidth/2-431)+',top='+(screen.availHeight/2-250)+''); return false;" title="<?php echo esc_attr('WhatsApp', 'eventful-for-elementor') ?>" class="efpe-social-icon <?php echo esc_attr($social_icon_shape_class); ?> efpe-whatsapp"> <i class="elementor-icons-manager__tab__item__icon fab fa-whatsapp"></i></a>
			<?php
				break;
		}
	}
	do_action('eventful_for_elementor_add_last_socials');
	?>
</div>
<?php
