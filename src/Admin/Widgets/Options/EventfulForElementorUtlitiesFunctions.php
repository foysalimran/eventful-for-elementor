<?php
namespace ThemeAtelier\EventfulForElementor\Admin\Widgets\Options;

use ThemeAtelier\EventfulForElementor\Includes\EventSource;

class EventfulForElementorUtlitiesFunctions
{
    public static function include_only_post()
    {
        $args = array(
            'post_type' => EventSource::id('EVENT'),
            'posts_per_page' => -1,
        );
        $posts = get_posts($args);
        $options = array();
        foreach ($posts as $post) {
            $options[$post->ID] = $post->post_title;
        }
        return $options;
    }

    public static function get_post_type_taxonomies($post_type)
    {
        $taxonomies = get_object_taxonomies($post_type, 'objects');
        $taxonomy_names = array();
        foreach ($taxonomies as $taxonomy) {
            // Saved as The Events Calendar's name, so the choice survives a move to Eventful's Standalone mode.
            $taxonomy_names[EventSource::stored_name($taxonomy->name)] = $taxonomy->name;
        }
        return $taxonomy_names;
    }

    public static function eventful_for_elementorget_all_post_categories($post_type)
    {
        $options = array();
        $taxonomy = 'category';
        if (!empty($taxonomy)) {
            // Get categories for post type.
            $terms = get_terms(
                array(
                    'taxonomy'   => $taxonomy,
                    'hide_empty' => false,
                )
            );
            if (!empty($terms)) {
                foreach ($terms as $term) {
                    if (isset($term)) {
                        if (isset($term->slug) && isset($term->name)) {
                            $options[$term->slug] = $term->name;
                        }
                    }
                }
            }
        }
        return $options;
    }

    public static function get_post_type_author()
    {
        $authors = get_users();
        $author_names = [];
        foreach ($authors as $author) {
            $author_names[$author->ID] = $author->display_name;
        }
        return $author_names;
    }
    public static function get_post_statuses()
    {
        $statuses = get_post_stati(null, 'objects');
        $options = array();
        foreach ($statuses as $status => $object) {
            $options[$status] = ucfirst($object->label);
        }
        return $options;
    }

    /**
     * Eventful Categories (tribe_events_cat).
     */
    public static function get_eventful_categories()
    {
        $options = array();
        $terms = get_terms(array(
            'taxonomy'   => EventSource::id('CATEGORY'),
            'hide_empty' => false,
        ));
        if (!is_wp_error($terms)) {
            foreach ($terms as $term) {
                $options[$term->term_id] = $term->name;
            }
        }
        return $options;
    }

    /**
     * Event Tags (post_tag).
     */
    public static function get_eventful_tags()
    {
        $options = array();
        $terms = get_terms(array(
            'taxonomy'   => 'post_tag',
            'hide_empty' => false,
        ));
        if (!is_wp_error($terms)) {
            foreach ($terms as $term) {
                $options[$term->term_id] = $term->name;
            }
        }
        return $options;
    }

    /**
     * Every taxonomy registered on events (Event Categories, Tags, and custom ones such as
     * resource_state), as name => "Label (name)".
     *
     * @since 2.5.2
     */
    public static function get_eventful_taxonomies()
    {
        $options = array();
        foreach (get_object_taxonomies(EventSource::id('EVENT'), 'objects') as $taxonomy) {
            if (empty($taxonomy->show_ui) && empty($taxonomy->public)) {
                continue;
            }
            $label = isset($taxonomy->labels->singular_name) && $taxonomy->labels->singular_name ? $taxonomy->labels->singular_name : $taxonomy->label;
            $options[EventSource::stored_name($taxonomy->name)] = sprintf('%s (%s)', $label, $taxonomy->name);
        }
        return $options;
    }

    /*
     * Venue, Organizer, Timeframe, Month and time-based Event Type option sources
     * lived here to feed the Pro-only Advanced Filtering choices. Those controls are
     * not registered in the free version, so the helpers were removed with them.
     */
}
