<?php

if (!defined('ABSPATH')) exit;

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class PV_Post_Votes_Table extends WP_List_Table
{
    public function get_columns()
    {
        return [
            'post_title' => 'Post Title',
            'upvotes'    => 'Upvotes',
            'downvotes'  => 'Downvotes',
        ];
    }

    public function get_sortable_columns()
    {
        return [
            'post_title' => ['post_title', true],
            'upvotes'    => ['upvotes', false],
            'downvotes'  => ['downvotes', false],
        ];
    }

    public function prepare_items()
    {
        $columns  = $this->get_columns();
        $hidden   = [];
        $sortable = $this->get_sortable_columns();

        $this->_column_headers = [$columns, $hidden, $sortable];

        $posts = get_posts([
            'post_type'   => 'post',
            'post_status' => 'publish',
            'numberposts' => -1,
        ]);

        $data = [];

        foreach ($posts as $post) {
            $data[] = [
                'post_title' => $post->post_title,
                'upvotes'    => (int) get_post_meta($post->ID, '_upvotes', true),
                'downvotes'  => (int) get_post_meta($post->ID, '_downvotes', true),
            ];
        }

        // Sorting logic
        usort($data, function ($a, $b) {
            $orderby = $_GET['orderby'] ?? 'post_title';
            $order   = $_GET['order'] ?? 'asc';

            $result = $a[$orderby] <=> $b[$orderby];
            return ($order === 'asc') ? $result : -$result;
        });

        $this->items = $data;
    }

    public function column_default($item, $column_name)
    {
        return $item[$column_name];
    }
}
