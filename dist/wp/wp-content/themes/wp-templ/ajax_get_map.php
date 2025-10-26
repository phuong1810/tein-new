<?php
  include_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/app_config.php';
  include_once APP_PATH . 'wp/wp-load.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
// Lấy danh sách địa điểm
$params = array(
    'post_type'      => 'dai-ly',
    'post_status'    => 'publish',
    'p'              => $id,
);
$list_post = new WP_Query($params);
if ($list_post->have_posts()) {
    while ($list_post->have_posts()) : $list_post->the_post();
    $iframe_map = get_field('iframe_map');
    echo $iframe_map;
    endwhile;
}

exit;

?>