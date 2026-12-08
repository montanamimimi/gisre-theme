<?php 

namespace GisreTheme;

use WP_Query;
use WP_REST_Server;
use WP_REST_Request;

class Search {
    public static function init() {
        add_action('rest_api_init', [ __CLASS__, 'registerSearch' ] );
    }

    public static function registerSearch(): void
    {
        register_rest_route('gisre/v1', '/search', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => [__CLASS__, 'searchResults'],
            'permission_callback' => '__return_true',
            'args' => [
                'term' => [
                    'required' => true,
                    'sanitize_callback' => 'sanitize_text_field',
                ],
            ],
        ));
    }

    public static function searchResults(WP_REST_Request $request): array 
    {

        $mainQuery = new WP_Query(array(  
            'posts_per_page' => -1,      
            'post_type' => array('post', 'page', 'book'),
            's' => $request->get_param('term'),
        ));

        $results = array(
            'generalInfo' => [],        
            'books' => []
        );

        while($mainQuery->have_posts()) {
            $mainQuery->the_post();

            $postType = get_post_type();

            if (in_array($postType, ['page', 'post'], true)) {
                $results['generalInfo'][] = [
                    'title' => get_the_title(),
                    'link'  => get_the_permalink(),
                    'id'    => get_the_ID(),
                ];
            }

            if ($postType === 'book') {
                $results['books'][] = [
                    'title' => get_the_title(),
                    'link'  => get_the_permalink(),
                ];
            }

        }

        wp_reset_postdata();
        return $results;
    }
}





