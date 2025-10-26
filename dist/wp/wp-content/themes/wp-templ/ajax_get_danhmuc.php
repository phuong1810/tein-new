<?php
  include_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/app_config.php';
  include_once APP_PATH . 'wp/wp-load.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$idhangxe = isset($_POST['idhangxe']) ? intval($_POST['idhangxe']) : 0;
// Lấy danh mục con
$child_categories = get_terms(array(
    'taxonomy'   => 'hangxe',
    'hide_empty' => 0,
    'parent'     => $idhangxe,
));
$child_categories_response = [];
foreach ($child_categories as $child_category) {
  $child_categories_response[] = array(
    'term_id' => $child_category->term_id,
    'name'    => $child_category->name,
  );
}



// Trả về JSON chứa cả danh mục con và danh sách địa điểm
$response = [
    'child_categories' => $child_categories_response,
];

header('Content-Type: application/json; charset=utf-8');
echo json_encode($response);
exit;

?>