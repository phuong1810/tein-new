<?php
add_action('init', 'create_custom_post_type_tin_tuc', 0);
function create_custom_post_type_tin_tuc()
{
  register_post_type('tin-tuc', array(
    'labels'                  => array(
      'name'                  => __('Tin tức'),
      'singular_name'         => __('Tin tức'),
      'add_new'               => __('Thêm bài viết mới'),
      'add_new_item'          => __('Thêm Tin tức mới'),
      'edit_item'             => __('Sửa Tin tức'),
      'new_item'              => __('Các bài viết Tin tức mới'),
      'view_item'             => __('Xem bài viết Tin tức'),
      'search_staff'          => __('Tìm bài viết Tin tức'),
      'not_found'             => __('Chưa có bài viết Tin tức nào'),
      'not_found_in_trash'    => __('Chưa có bài viết Tin tức nào trong thùng rác'),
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

// Taxonomy as Category
add_action('init', 'create_custom_tax_tintuccat', 0);
function create_custom_tax_tintuccat()
{
  register_taxonomy('tintuccat', 'tin-tuc', array(
    'labels'                  => array(
      'name'                  => __('Danh mục tin tức'),
      'menu_name'             => __('Danh mục tin tức'),
      'edit_item'             => __('Sửa danh mục tin tức'),
      'all_items'             => __('Danh mục tin tức'),
      'parent_item'           => __('Danh mục cha'),
      'add_new_item'          => __('Thêm danh mục tin tức'),
      'search_items'          => __('Danh mục tin tức'),
      'singular_name'         => __('Danh mục tin tức'),
      'parent_item_colon'     => __('Danh mục cha:'),
    ),
    'show_ui'                 => true,
    'rewrite'                 => array('slug' => 'danh-muc-tin-tuc'),
    'query_var'               => true,
    'has_archive'             => true,
    'hierarchical'            => true,
    'show_admin_column'       => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}
