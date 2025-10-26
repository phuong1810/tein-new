<?php
add_action('init', 'create_custom_post_type_giaidapkythuat', 0);
function create_custom_post_type_giaidapkythuat()
{
  register_post_type('giai-dap-ky-thuat', array(
    'labels'                  => array(
      'name'                  => __('Giải đáp kỹ thuật'),
      'singular_name'         => __('Giải đáp kỹ thuật'),
      'add_new'               => __('Thêm bài viết mới'),
      'add_new_item'          => __('Thêm giải đáp kỹ thuật mới'),
      'edit_item'             => __('Sửa giải đáp kỹ thuật'),
      'new_item'              => __('Các bài viết giải đáp kỹ thuật mới'),
      'view_item'             => __('Xem bài viết giải đáp kỹ thuật'),
      'search_staff'          => __('Tìm bài viết giải đáp kỹ thuật'),
      'not_found'             => __('Chưa có bài viết giải đáp kỹ thuật nào'),
      'not_found_in_trash'    => __('Chưa có bài viết giải đáp kỹ thuật nào trong thùng rác'),
      'parent_item_colon'     => ''
    ),
    'public'                  => true,
    'rewrite'                 => true,
    'show_ui'                 => true,
    'supports'                => array('title', 'editor', 'thumbnail', 'revisions'),
    'query_var'               => true,
    'menu_icon'               => 'dashicons-welcome-write-blog',
    'has_archive'             => true,
    'hierarchical'            => true,
    'menu_position'           => 5,
    'capability_type'         => 'post',
    // 'map_meta_cap'            => true, // For role permission
    'show_in_admin_bar'       => true,
    'publicly_queryable'      => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}
