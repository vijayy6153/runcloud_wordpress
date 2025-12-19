<?php
/**
 * Plugin Name: Post Voting System
 * Description: Adds upvote/downvote system with REST API and caching.
 * Version: 1.0
 */
if (!defined('ABSPATH')) exit;

define('PV_PATH', plugin_dir_path(__FILE__));
require_once PV_PATH . 'includes/class-votes-api.php';
require_once PV_PATH . 'includes/class-votes-admin.php';
require_once PV_PATH . 'includes/class-votes-table.php';

add_action('save_post', function ($post_id) {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }

    if (get_post_meta($post_id, '_upvotes', true) === '') {
        update_post_meta($post_id, '_upvotes', 0);
    }

    if (get_post_meta($post_id, '_downvotes', true) === '') {
        update_post_meta($post_id, '_downvotes', 0);
    }
});
