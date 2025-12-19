<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_menu_page(
        'Post Votes',
        'Post Votes',
        'manage_options',
        'post-votes',
        'pv_admin_page',
        'dashicons-thumbs-up',
        25
    );
});

function pv_admin_page()
{
    echo '<div class="wrap">';
    echo '<h1>Post Votes</h1>';

    $table = new PV_Post_Votes_Table();
    $table->prepare_items();
    $table->display();

    echo '</div>';
}
