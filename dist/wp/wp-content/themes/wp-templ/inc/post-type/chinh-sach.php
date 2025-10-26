<?php
add_action('init', 'create_custom_post_type_chinh_sach', 0);
function create_custom_post_type_chinh_sach()
{
  register_post_type('chinh-sach', array(
    'labels'                  => array(
      'name'                  => __('Chính sách'),
      'singular_name'         => __('Chính sách'),
      'add_new'               => __('Thêm bài viết mới'),
      'add_new_item'          => __('Thêm Chính sách mới'),
      'edit_item'             => __('Sửa Chính sách'),
      'new_item'              => __('Các bài viết Chính sách mới'),
      'view_item'             => __('Xem bài viết Chính sách'),
      'search_staff'          => __('Tìm bài viết Chính sách'),
      'not_found'             => __('Chưa có bài viết chính sách nào'),
      'not_found_in_trash'    => __('Chưa có bài viết chính sách nào trong thùng rác'),
      'parent_item_colon'     => ''
    ),
    'public'                  => true,
    'rewrite'                 => true,
    'show_ui'                 => true,
    'supports'                => array('title', 'editor', 'thumbnail', 'revisions'),
    'query_var'               => true,
    'menu_icon'               => 'dashicons-welcome-write-blog',
    'has_archive'             => false,
    'hierarchical'            => false,
    'menu_position'           => 5,
    'capability_type'         => 'post',
    // 'map_meta_cap'            => true, // For role permission
    'show_in_admin_bar'       => true,
    'publicly_queryable'      => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}
