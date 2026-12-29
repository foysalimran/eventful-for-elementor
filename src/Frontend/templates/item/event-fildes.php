<?php

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
/**
 * Meta
 *
 * This template can be overridden by copying it to yourtheme/eventful-for-elementor/item/event-fildes.php
 *
 * @package    Eventful
 * @subpackage Eventful/public
 */

use ThemeAtelier\EventfulForElementor\Frontend\Helpers\EventfulForElementorFunctions;

echo '<div class="eventful__item--meta event_meta">';

EventfulForElementorFunctions::eventful_for_elementor_get_event_fildes($post, $options, $efpe_settings, $scode_id, $is_table);

echo '</div>';
