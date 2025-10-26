<?php
  include_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/app_config.php';
  include_once APP_PATH . 'wp/wp-load.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$idcat = isset($_POST['idcat']) ? intval($_POST['idcat']) : 0;
$idcat2 = isset($_POST['idcat2']) ? intval($_POST['idcat2']) : 0;
// Lấy danh mục con
$child_categories = get_terms(array(
    'taxonomy'   => 'dailycat',
    'hide_empty' => 0,
    'parent'     => $idcat,
));
$child_categories_response = [];
foreach ($child_categories as $child_category) {
  $child_categories_response[] = array(
    'term_id' => $child_category->term_id,
    'name'    => $child_category->name,
  );
}
// Lấy danh sách địa điểm
$params = array(
    'post_type'      => 'dai-ly',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
);
if(!empty($idcat)) {
  $params['tax_query'][] = array(
    'taxonomy' => 'dailycat',
    'field'    => 'term_id',
    'terms'    => $idcat,
    'operator' => 'IN',
  );
}
if(!empty($idcat2)) {
  $params['tax_query'][] = array(
    'taxonomy' => 'dailycat',
    'field'    => 'term_id',
    'terms'    => $idcat2,
    'operator' => 'IN',
  );
}
$locations = [];
$list_post = new WP_Query($params);
if ($list_post->have_posts()) {
    while ($list_post->have_posts()) : $list_post->the_post();
        $n_ID = $post->ID;
        $long_x               = get_field('long_x');
        $long_y               = get_field('long_y');
        $google_map           = get_field('google_map');
        $dien_thoai           = get_field('dien_thoai');
        $dia_chi              = get_field('dia_chi');
        $gio_lam_viec         = get_field('gio_lam_viec');
        $iframe_map           = get_field('iframe_map');
        $link_google_maps     = get_field('link_google_maps');

        if (!empty($google_map)) {
            $itemLat = $google_map['lat'];
            $itemLong = $google_map['lng'];
        } else {
            $itemLat = $long_x;
            $itemLong = $long_y;
        }

        $locations[] = [

            get_the_title(),   // Tên địa điểm
            (float)$itemLat,   // Vĩ độ
            (float)$itemLong,  // Kinh độ
            $dien_thoai,       // Điện thoại
            $gio_lam_viec,     // Giờ làm việc
            $dia_chi,           // Địa chỉ
            $iframe_map,           // Địa chỉ
            $n_ID,   // Tên địa điểm
            $link_google_maps   // Tên địa điểm

        ];
    endwhile;
}

// Trả về JSON chứa cả danh mục con và danh sách địa điểm
$response = [
    'child_categories' => $child_categories_response,
    'locations'        => $locations
];

header('Content-Type: application/json; charset=utf-8');
echo json_encode($response);
exit;

?>