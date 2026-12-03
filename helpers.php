<?php
/**
 * @package wp-content-aware-engine
 * @author Joachim Jensen <joachim@dev.institute>
 * @license GPLv3
 * @copyright 2023 by Joachim Jensen
 */

if (!function_exists('wpca_main_query')) {
    /**
     * @internal
     */
    function wpca_main_query(): WP_Query
    {
        global $wp_the_query;

        if(!($wp_the_query instanceof WP_Query)) {
            _doing_it_wrong(__FUNCTION__, '', '');
        }

        return $wp_the_query;
    }
}

if (!function_exists('wpca_main_post')) {
    /**
     * @internal
     */
    function wpca_main_post(): ?WP_Post
    {
        foreach(wpca_main_query()->posts ?? [] as $post) {
            return get_post($post);
        }
        return null;
    }
}
