<?php
add_action('init', 'create_custom_post_type_sanpham', 0);
function create_custom_post_type_sanpham()
{
  register_post_type('san-pham', array(
    'labels'                  => array(
      'name'                  => __('Sản phẩm'),
      'singular_name'         => __('Sản phẩm'),
      'add_new'               => __('Thêm Sản phẩm mới'),
      'add_new_item'          => __('Thêm Sản phẩm mới'),
      'edit_item'             => __('Sửa Sản phẩm'),
      'new_item'              => __('Các Sản phẩm mới'),
      'view_item'             => __('Xem Sản phẩm'),
      'search_staff'          => __('Tìm Sản phẩm'),
      'not_found'             => __('Chưa có Sản phẩm nào'),
      'not_found_in_trash'    => __('Chưa có Sản phẩm nào trong thùng rác'),
      'parent_item_colon'     => ''

    ),
    'public'                  => true,
    'rewrite'                 => true,
    'show_ui'                 => true,
    'supports'                => array('title', 'editor', 'thumbnail', 'revisions'),
    'query_var'               => true,
    'menu_icon'               => 'dashicons-cart',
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
add_action('init', 'create_custom_tax_sanphamcat', 0);
function create_custom_tax_sanphamcat()
{
  register_taxonomy('sanphamcat', 'san-pham', array(
    'labels'                  => array(
      'name'                  => __('Danh mục sản phẩm'),
      'menu_name'             => __('Danh mục sản phẩm'),
      'edit_item'             => __('Sửa danh mục sản phẩm'),
      'all_items'             => __('Danh mục sản phẩm'),
      'parent_item'           => __('Danh mục cha'),
      'add_new_item'          => __('Thêm danh mục sản phẩm'),
      'search_items'          => __('Danh mục sản phẩm'),
      'singular_name'         => __('Danh mục sản phẩm'),
      'parent_item_colon'     => __('Danh mục cha:'),
    ),
    'show_ui'                 => true,
    'rewrite'                 => array('slug' => 'danh-muc-san-pham'),
    'query_var'               => true,
    'has_archive'             => true,
    'hierarchical'            => true,
    'show_admin_column'       => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}


add_action('init', 'create_custom_tax_model', 0);
function create_custom_tax_model()
{
  register_taxonomy('model', 'san-pham', array(
    'labels'                  => array(
      'name'                  => __('Danh mục model'),
      'menu_name'             => __('Danh mục model'),
      'edit_item'             => __('Sửa danh mục model'),
      'all_items'             => __('Danh mục model'),
      'parent_item'           => __('Danh mục cha'),
      'add_new_item'          => __('Thêm danh mục model'),
      'search_items'          => __('Danh mục model'),
      'singular_name'         => __('Danh mục model'),
      'parent_item_colon'     => __('Danh mục cha:'),
    ),
    'show_ui'                 => true,
    'rewrite'                 => array('slug' => 'danh-muc-model'),
    'query_var'               => true,
    'has_archive'             => true,
    'hierarchical'            => true,
    'show_admin_column'       => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}

add_action('init', 'create_custom_tax_hangxe', 0);
function create_custom_tax_hangxe()
{
  register_taxonomy('hangxe', 'san-pham', array(
    'labels'                  => array(
      'name'                  => __('Danh mục hãng xe'),
      'menu_name'             => __('Danh mục hãng xe'),
      'edit_item'             => __('Sửa danh mục hãng xe'),
      'all_items'             => __('Danh mục hãng xe'),
      'parent_item'           => __('Danh mục cha'),
      'add_new_item'          => __('Thêm danh mục hãng xe'),
      'search_items'          => __('Danh mục hãng xe'),
      'singular_name'         => __('Danh mục hãng xe'),
      'parent_item_colon'     => __('Danh mục cha:'),
    ),
    'show_ui'                 => true,
    'rewrite'                 => array('slug' => 'danh-muc-hang-xe'),
    'query_var'               => true,
    'has_archive'             => true,
    'hierarchical'            => true,
    'show_admin_column'       => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}
