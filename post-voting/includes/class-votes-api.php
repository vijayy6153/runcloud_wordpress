<?php
add_action('rest_api_init', function () {
    register_rest_route('pv/v1', '/vote', [
        'methods' => 'POST',
        'callback' => 'pv_handle_vote',
        'permission_callback' => '__return_true'
    ]);
});

add_filter('rest_prepare_post', function ($response, $post) {
    $cache_key = 'post_votes_' . $post->ID;
    $votes = wp_cache_get($cache_key, 'pv');
    if (!$votes) {
        $votes = [
            'upvotes' => (int) get_post_meta($post->ID, '_upvotes', true),
            'downvotes' => (int) get_post_meta($post->ID, '_downvotes', true),
        ];
        wp_cache_set($cache_key, $votes, 'pv', 300);
    }
    $response->data['votes'] = $votes;
    return $response;
}, 10, 2);

function pv_handle_vote($request) {
    $post_id = absint($request['post_id']);
    $type = sanitize_text_field($request['type']);
    $action = sanitize_text_field($request['action']);

    $meta = $type === 'up' ? '_upvotes' : '_downvotes';
    $count = (int) get_post_meta($post_id, $meta, true);

    $count = $action === 'add' ? $count + 1 : max(0, $count - 1);
    update_post_meta($post_id, $meta, $count);
    wp_cache_delete('post_votes_' . $post_id, 'pv');

    return ['success' => true, 'count' => $count];
}
