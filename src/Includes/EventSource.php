<?php

/**
 * Where the widgets get their events from.
 *
 * Eventful For Elementor is an add-on. It shows events from either:
 *
 *  - The Events Calendar (as in every earlier version), or
 *  - Eventful 3.0+ (https://wordpress.org/plugins/eventful/), which can also
 *    run the calendar itself ("Standalone mode") with its own post types,
 *    taxonomy and meta keys (`eventful_events`, `eventful_events_cat`,
 *    `_eventful_start_date`, ...).
 *
 * When Eventful's shared core is loaded, every read goes through its public
 * event API (`ThemeAtelier\EventfulCore\Events`), which serves whichever
 * calendar is active. In The Events Calendar mode that API calls the same
 * `tribe_*` functions this plugin always called, so the output does not
 * change. Without Eventful, the `tribe_*` functions are called directly,
 * exactly as before.
 *
 * Query arguments are still built with The Events Calendar's names. In
 * Standalone mode `query()` renames them to Eventful's names and maps IDs
 * saved before a move to The Events Calendar's copies (Eventful keeps the
 * originals untouched), so widgets saved before the move keep their
 * categories, specific events, venues and organizers.
 *
 * @package eventful-for-elementor
 * @since   2.6.0
 */

namespace ThemeAtelier\EventfulForElementor\Includes;

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Event data for the widgets, from The Events Calendar or Eventful.
 *
 * @method static string start_date(mixed $event = null, bool $display_time = true, string $date_format = '', mixed $timezone = null)
 * @method static string end_date(mixed $event = null, bool $display_time = true, string $date_format = '', mixed $timezone = null)
 * @method static bool   is_all_day(mixed $event = null)
 * @method static bool   is_multiday(mixed $event = null)
 * @method static bool   is_past(mixed $event = null)
 * @method static string cost(mixed $event = null, bool $with_currency_symbol = false)
 * @method static string venue(mixed $event = null)
 * @method static int    venue_id(mixed $event = null)
 * @method static array  venue_details(mixed $event = null)
 * @method static string address(mixed $event = null)
 * @method static string city(mixed $event = null)
 * @method static string state_province(mixed $event = null)
 * @method static string region(mixed $event = null)
 * @method static string zip(mixed $event = null)
 * @method static string country(mixed $event = null)
 * @method static string phone(mixed $event = null)
 * @method static string full_address(mixed $event = null)
 * @method static string map_link(mixed $event = null)
 * @method static array  venues(mixed ...$args)
 * @method static string organizer(mixed $event = null)
 * @method static string organizer_website_url(mixed $event = null)
 * @method static array  organizers(mixed ...$args)
 * @method static array  organizer_ids(mixed $event = null)
 * @method static string gcal_link(mixed $event = null)
 * @method static string website_url(mixed $event = null)
 * @method static mixed  option(string $name, mixed $default = null)
 * @method static bool   is_truthy(mixed $value)
 */
final class EventSource
{
    /** Eventful's event API (in Eventful and Eventful Pro 3.0+). */
    const CORE_EVENTS = '\\ThemeAtelier\\EventfulCore\\Events';

    /** Eventful's identifier names (post types, taxonomy, meta keys). */
    const CORE_IDS = '\\ThemeAtelier\\EventfulCore\\Ids';

    /** Eventful's map from pre-move IDs to its copies (Standalone mode). */
    const CORE_VIEW_IDS = '\\ThemeAtelier\\EventfulCore\\Standalone\\Frontend\\View_Ids';

    /**
     * Method => The Events Calendar function it stands for (used without Eventful).
     *
     * @var array<string,string>
     */
    const TEC_FUNCTIONS = array(
        'query'                 => 'tribe_get_events',
        'start_date'            => 'tribe_get_start_date',
        'end_date'              => 'tribe_get_end_date',
        'is_all_day'            => 'tribe_event_is_all_day',
        'is_multiday'           => 'tribe_event_is_multiday',
        'is_past'               => 'tribe_is_past_event',
        'cost'                  => 'tribe_get_cost',
        'venue'                 => 'tribe_get_venue',
        'venue_id'              => 'tribe_get_venue_id',
        'venue_details'         => 'tribe_get_venue_details',
        'address'               => 'tribe_get_address',
        'city'                  => 'tribe_get_city',
        'state_province'        => 'tribe_get_stateprovince',
        'region'                => 'tribe_get_region',
        'zip'                   => 'tribe_get_zip',
        'country'               => 'tribe_get_country',
        'phone'                 => 'tribe_get_phone',
        'full_address'          => 'tribe_get_full_address',
        'map_link'              => 'tribe_get_map_link',
        'venues'                => 'tribe_get_venues',
        'organizer'             => 'tribe_get_organizer',
        'organizer_website_url' => 'tribe_get_organizer_website_url',
        'organizers'            => 'tribe_get_organizers',
        'organizer_ids'         => 'tribe_get_organizer_ids',
        'gcal_link'             => 'tribe_get_gcal_link',
        'website_url'           => 'tribe_get_event_website_url',
        'option'                => 'tribe_get_option',
        'is_truthy'             => 'tribe_is_truthy',
    );

    /**
     * The Events Calendar's names, used when Eventful is not installed.
     * Same keys as Eventful's `Ids` (only the ones this plugin uses).
     *
     * @var array<string,string>
     */
    const TEC_IDS = array(
        'EVENT'             => 'tribe_events',
        'VENUE'             => 'tribe_venue',
        'ORGANIZER'         => 'tribe_organizer',
        'CATEGORY'          => 'tribe_events_cat',
        'TAG'               => 'post_tag',
        'META_START'        => '_EventStartDate',
        'META_END'          => '_EventEndDate',
        'META_VENUE_ID'     => '_EventVenueID',
        'META_ORGANIZER_ID' => '_EventOrganizerID',
        'META_COST'         => '_EventCost',
        'META_FEATURED'     => '_tribe_featured',
        'META_IS_VIRTUAL'   => '_tribe_events_is_virtual',
    );

    /**
     * Whether Eventful's event API is loaded.
     *
     * @return bool
     */
    public static function has_core()
    {
        return class_exists(self::CORE_EVENTS) && method_exists(self::CORE_EVENTS, 'source');
    }

    /**
     * Whether events can be read in this request (The Events Calendar is
     * active, or Eventful runs the calendar).
     *
     * @return bool
     */
    public static function is_ready()
    {
        if (self::has_core()) {
            return (bool) call_user_func(array(self::CORE_EVENTS, 'is_ready'));
        }
        return function_exists('tribe_get_events');
    }

    /**
     * Whether Eventful runs the calendar with its own data (Standalone mode).
     *
     * @return bool
     */
    public static function is_standalone()
    {
        return class_exists(self::CORE_IDS) && method_exists(self::CORE_IDS, 'active_set')
            && 'eventful' === call_user_func(array(self::CORE_IDS, 'active_set'));
    }

    /**
     * Whether an optional feature is available (`tickets`, `gcal_link`, ...).
     * Event Tickets works only with The Events Calendar's events.
     *
     * @param string $feature Feature key.
     * @return bool
     */
    public static function supports($feature)
    {
        if (self::has_core()) {
            return (bool) call_user_func(array(self::CORE_EVENTS, 'supports'), $feature);
        }
        if ('tickets' === $feature) {
            return class_exists('Tribe__Tickets__Tickets');
        }
        return isset(self::TEC_FUNCTIONS[$feature]) && function_exists(self::TEC_FUNCTIONS[$feature]);
    }

    /**
     * An identifier in the active calendar: `id('EVENT')` is `tribe_events`
     * with The Events Calendar and `eventful_events` in Standalone mode.
     *
     * @param string $name Key from TEC_IDS / Eventful's Ids.
     * @return string
     */
    public static function id($name)
    {
        if (self::is_standalone() && method_exists(self::CORE_IDS, 'get')) {
            try {
                return (string) call_user_func(array(self::CORE_IDS, 'get'), $name);
            } catch (\Exception $e) {
                // Unknown to this Eventful version: fall back to TEC's name.
            }
        }
        return isset(self::TEC_IDS[$name]) ? self::TEC_IDS[$name] : '';
    }

    /**
     * A saved identifier (a widget setting, a value posted by the filter bar)
     * in the active calendar's names. Anything that is not an identifier is
     * returned as it is.
     *
     * @param mixed $value Value.
     * @return mixed
     */
    public static function translate($value)
    {
        if (! is_string($value) || '' === $value || ! self::is_standalone() || ! method_exists(self::CORE_IDS, 'translate')) {
            return $value;
        }
        return call_user_func(array(self::CORE_IDS, 'translate'), $value);
    }

    /**
     * The name to save in a widget setting: always The Events Calendar's
     * (`tribe_events_cat`), so settings saved before and after a move to
     * Standalone match the same option, and keep working if the site goes
     * back. `translate()` turns it into the active name when it is used.
     *
     * @param mixed $value Identifier in either calendar's names.
     * @return mixed
     */
    public static function stored_name($value)
    {
        if (! is_string($value) || '' === $value || ! self::is_standalone() || ! method_exists(self::CORE_IDS, 'translate')) {
            return $value;
        }
        return call_user_func(array(self::CORE_IDS, 'translate'), $value, 'tec');
    }

    /**
     * IDs saved in a widget (categories, specific events, venues, organizers)
     * for the active calendar. After a move to Eventful's Standalone mode,
     * The Events Calendar's IDs are replaced by Eventful's copies; otherwise
     * the IDs are returned unchanged.
     *
     * @param mixed  $ids  One ID or a list of IDs.
     * @param string $kind category|event|venue|organizer.
     * @return mixed Same shape as given.
     */
    public static function saved_ids($ids, $kind)
    {
        if (! self::is_standalone() || ! class_exists(self::CORE_VIEW_IDS)) {
            return $ids;
        }
        if ('category' === $kind) {
            $callback = array(self::CORE_VIEW_IDS, 'category_id');
        } elseif ('event' === $kind) {
            $callback = array(self::CORE_VIEW_IDS, 'event_id');
        } else {
            $callback = function ($id) use ($kind) {
                return call_user_func(array(self::CORE_VIEW_IDS, 'linked_id'), $kind, $id);
            };
        }
        if (is_array($callback) && ! method_exists($callback[0], $callback[1])) {
            return $ids;
        }
        if (! is_array($callback) && ! method_exists(self::CORE_VIEW_IDS, 'linked_id')) {
            return $ids;
        }
        return is_array($ids) ? array_map($callback, $ids) : call_user_func($callback, $ids);
    }

    /**
     * Event post meta by identifier key (`META_FEATURED`, ...).
     *
     * @param int    $post_id Event.
     * @param string $name    Key.
     * @return mixed
     */
    public static function meta($post_id, $name)
    {
        $key = self::id($name);
        return '' === $key ? '' : get_post_meta($post_id, $key, true);
    }

    /**
     * Events for WP_Query-style arguments (built with The Events Calendar's
     * names, as `tribe_get_events()` takes them).
     *
     * @param array $args Arguments.
     * @return array WP_Post[] (or IDs with fields=ids).
     */
    public static function query($args = array())
    {
        $args = is_array($args) ? $args : array();
        if (self::has_core()) {
            $result = call_user_func(array(self::CORE_EVENTS, 'query'), self::query_args($args));
            return is_array($result) ? $result : array();
        }
        if (function_exists('tribe_get_events')) {
            $result = tribe_get_events($args);
            return is_array($result) ? $result : array();
        }
        return array();
    }

    /**
     * Arguments for the active calendar. With The Events Calendar they are
     * returned unchanged.
     *
     * @param array $args Arguments with The Events Calendar's names.
     * @return array
     */
    public static function query_args(array $args)
    {
        if (! self::is_standalone()) {
            return $args;
        }
        $args = self::translate_deep($args);
        if (class_exists(self::CORE_VIEW_IDS) && method_exists(self::CORE_VIEW_IDS, 'translate')) {
            $args = call_user_func(array(self::CORE_VIEW_IDS, 'translate'), $args);
        }
        return $args;
    }

    /**
     * Rename identifiers in query arguments: string values and array keys
     * (`orderby => array( '_EventStartDate' => 'ASC' )`).
     *
     * @param mixed $value Arguments.
     * @return mixed
     */
    private static function translate_deep($value)
    {
        if (is_string($value)) {
            return self::translate($value);
        }
        if (! is_array($value)) {
            return $value;
        }
        $out = array();
        foreach ($value as $key => $item) {
            $out[is_string($key) ? self::translate($key) : $key] = self::translate_deep($item);
        }
        return $out;
    }

    /**
     * Event data: `EventSource::start_date( $id, false, 'M j' )` etc. Same
     * arguments and return values as the matching `tribe_*` function.
     *
     * @param string $name Method.
     * @param array  $args Arguments.
     * @return mixed
     */
    public static function __callStatic($name, $args)
    {
        if (! isset(self::TEC_FUNCTIONS[$name])) {
            throw new \BadMethodCallException(esc_html('Unknown event method: ' . $name));
        }
        if (self::has_core() && method_exists(self::CORE_EVENTS, $name)) {
            return call_user_func_array(array(self::CORE_EVENTS, $name), $args);
        }
        $function = self::TEC_FUNCTIONS[$name];
        if (function_exists($function)) {
            return call_user_func_array($function, $args);
        }
        return 'is_truthy' === $name ? self::truthy(isset($args[0]) ? $args[0] : null) : null;
    }

    /**
     * `tribe_is_truthy()` without The Events Calendar.
     *
     * @param mixed $value Value.
     * @return bool
     */
    private static function truthy($value)
    {
        if (is_bool($value)) {
            return $value;
        }
        return in_array(strtolower(trim((string) $value)), array('1', 'yes', 'true', 'on', 'y'), true);
    }
}
