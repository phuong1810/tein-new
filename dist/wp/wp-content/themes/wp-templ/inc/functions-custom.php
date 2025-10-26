<?php
// COMMON FUNCTIONS
function get_first_image($cnt, $noimg = true)
{
  $first_img = '';
  $output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/Ui', $cnt, $matches);
  if (!empty($matches) && !empty($matches[1])) {
    for ($i = 0; $i <= 10; $i++) {
      $first_img = $matches[1][$i];
      $ext = substr($first_img, strrpos($first_img, '.') + 1);
      if (($ext == 'jpg' || $ext == 'png' || $ext == 'jpeg' || $ext == 'bmp' || $ext == 'webp' || $ext == 'gif' || $ext == 'svg') && strpos($first_img, 'file://') === false) return $first_img;
    }
  }
  if ((empty($first_img) || $first_img == "") && $noimg) $first_img = APP_URL . "wp/wp-content/themes/wp-templ/assets/img/common/img_nophoto.jpg";
  elseif (empty($noimg)) return false;
  return $first_img;
}
function get_post_image($postObj = null, $size = 'medium')
{
  global $post;
  if (!empty($postObj)) $post = $postObj;
  $image = wp_get_attachment_image_src(get_post_thumbnail_id(), $size);
  $image_content = get_first_image($post->post_content);
  $img_url = !empty($image) ? $image[0] : $image_content;
  return $img_url;
}

function cutString($str, $len, $moreStr = "...")
{
  $mystr = "";
  $str = strip_tags($str);
  $str = preg_replace('/\r\n|\n|\r|[[\/\!]*?[^\[\]]*?]|si/', '', $str);
  if (mb_strlen($str) > $len) {
    $newstr = mb_substr($str, 0, $len);
    $mystr = $newstr . $moreStr;
  } else $mystr = $str;
  return $mystr;
}

function curPageURL()
{
  $pageURL = 'http';
  if (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") $pageURL .= "s";
  $pageURL .= "://" . $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
  return $pageURL;
}
$current_url = curPageURL();

function get_curl($url)
{
  if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    $output = curl_exec($ch);
    echo curl_error($ch);
    curl_close($ch);
    return $output;
  } else return file_get_contents($url);
}

// FIX MISSED SCHEDULE
add_action('wp_head', 'wpc_publish_scheduled_posts');
function wpc_publish_scheduled_posts()
{
  if (is_front_page() || is_single()) {
    global $wpdb;
    $now = gmdate('Y-m-d H:i:00');
    $postTypeList = get_post_types(array(
      'public'                => true,
      'exclude_from_search'   => false,
      '_builtin'              => false
    ), 'names', 'and');
    $postTypeSQLStr = implode('\',\'', $postTypeList);

    if ($postTypeSQLStr) $sqlStr = "SELECT ID FROM $wpdb->posts WHERE post_type IN ('post','page','$postTypeSQLStr') AND post_status='future' AND post_date_gmt<'$now'";
    else $sqlStr = "SELECT ID FROM $wpdb->posts WHERE post_type IN ('post','page') AND post_status='future' AND post_date_gmt<'$now'";

    $reqsultList = $wpdb->get_results($sqlStr);
    if ($reqsultList) foreach ($reqsultList as $postItem) wp_publish_post($postItem->ID);
  }
}
// END COMMON FUNCTIONS

// POST TYPE ARCHIVE
function wp_post_type_archive($options)
{
  global $wpdb;

  $postType     = (!empty($options['post_type']))         ? $options['post_type']         : 'post';
  $homeUrl      = (!empty($options['home_url']))          ? $options['home_url']          : '';
  $isByYear     = (!empty($options['is_year_archive']))   ? $options['is_year_archive']   : false;
  $hasCount     = (!empty($options['have_count']))        ? $options['have_count']        : false;
  $monthPadding = (!empty($options['add_zero_in_month'])) ? $options['add_zero_in_month'] : false;
  $countPadding = (!empty($options['add_zero_in_count'])) ? $options['add_zero_in_count'] : false;

  if ($homeUrl == "") $homeUrl  = home_url("/");
  $html = '';
  $txtCount = "";
  $posttype = get_post_type_object($postType);
  $slug = $posttype->rewrite['slug'];
  $years = $wpdb->get_col("SELECT DISTINCT YEAR(post_date)
    FROM $wpdb->posts WHERE post_status = 'publish'
    AND post_type = '{$postType}' ORDER BY post_date DESC");

  foreach ($years as $year) :
    if ($hasCount) {
      $count = $wpdb->get_col("SELECT COUNT(*) countpost
        FROM $wpdb->posts WHERE post_status = 'publish'
        AND post_type = '{$postType}' and YEAR(post_date) = '" . $year . "'");
      $txtCount = (!empty($countPadding)) ? '(' . sprintf("%02d", $count[0]) . ')' : '(' . $count[0] . ')';
    }

    if ($isByYear) {
      $html .= '<li id="year' . $year . '"><a href="' . $homeUrl . $slug . "/" . $year . '/' . '">' . $year . '年 ' . $txtCount . '</a></li>';
    } else {
      $html .= '<li id="year' . $year . '"><p class="dropdown">' . $year . '年 ' . $txtCount . '</p><ul class="sub">';
      $months = $wpdb->get_col("SELECT DISTINCT MONTH(post_date)
        FROM $wpdb->posts WHERE post_status = 'publish' AND post_type = '{$postType}'
        AND YEAR(post_date) = '" . $year . "' ORDER BY post_date DESC");
      foreach ($months as $month) :
        if ($hasCount) {
          $count = $wpdb->get_col("SELECT COUNT(*) countpost
            FROM $wpdb->posts WHERE post_status = 'publish'
            AND post_type = '{$postType}' and YEAR(post_date) = '" . $year . "' and MONTH(post_date) = '" . $month . "'");
          $txtCount = (!empty($countPadding)) ? '(' . sprintf("%02d", $count[0]) . ')' : '(' . $count[0] . ')';
        }
        $txtMonth = (!empty($monthPadding)) ? sprintf("%02d", $month) : $month;
        $html .= '<li><a href="' . $homeUrl . $slug . "/" . $year . '/' . $month . '/">' . $txtMonth . '月 ' . $txtCount . '</a></li>';
      endforeach;
      $html .= '</ul></li>';
    }
  endforeach;
  return $html;
}

// INSERT ITEM TO EXISTED ARRAY AT SPECIFIC POSITION
// $position:
// positive value = index number from the start of the array
// negative value = index number from the end of the array
function wpc_insert_item_to_array($array, $key, $value, $position)
{
  $result = array();
  $index = 0;
  if ($position >= 0) {
    foreach ($array as $existingKey => $existingValue) {
      if ($index === $position)  $result[$key] = $value;
      $result[$existingKey] = $existingValue;
      $index++;
    }
    if ($position >= count($array))  $result[$key] = $value;
  } else {
    $position = abs($position);
    $arrayCount = count($array);
    foreach ($array as $existingKey => $existingValue) {
      if ($index === $arrayCount - $position) $result[$key] = $value;
      $result[$existingKey] = $existingValue;
      $index++;
    }
    if ($position > $arrayCount) $result[$key] = $value;
  }
  return $result;
}


function set_default_value_for_field($value, $post_id, $field) {
  if (empty($value)) {
      $value = '
Thương hiệu: TEIN
Xuất xứ: Nhật  Bản
Được cung cấp bởi Công ty TNHH X.E.X Group - TEIN Việt Nam

Cam kết  –   Êm ái hơn zin.
Sản phẩm chính hãng, đúng nguồn gốc xuất xứ.
Được kiểm tra hàng trước khi thanh toán.
      ';
  }
  return $value;
}
add_filter('acf/load_value/key=field_67866fe1a0a40', 'set_default_value_for_field', 10, 3);



// Add default 3 rows in repeater ACF (Products)
add_filter('acf/load_value/key=field_67866f94a0a3d', 'detail', 10, 3);
function detail($value1, $post_id, $field) {
  if ($value1 === false) {
    $value1 = array();
    $value1[] = array(
      'field_67866fa8a0a3e' => 'Cặp trước',
      'field_67866fc3a0a3f' => ''
    );
    $value1[] = array(
      'field_67866fa8a0a3e' => 'Cặp sau',
      'field_67866fc3a0a3f' => ''
    );
    $value1[] = array(
      'field_67866fa8a0a3e' => 'Trọn bộ',
      'field_67866fc3a0a3f' => ''
    );
  }
  return $value1;
}

add_filter('acf/load_value/key=field_67866f58a0a3b', 'detail2', 10, 3);
function detail2($value1, $post_id, $field) {
  if ($value1 === false) {
    $value1 = array();
    $value1[] = array(
      'field_67866f73a0a3c' => 'TEIN BASIC'
    );
    $value1[] = array(
      'field_67866f73a0a3c' => 'MERCEDES'
    );
  }
  return $value1;
}



if( function_exists('acf_add_options_page') ) {
  acf_add_options_page(array(
    'page_title'  => 'Trang chủ',
    'menu_title'  => 'Trang chủ',
    'menu_slug'   => 'top-setting',
    'redirect'    => false
  ));
  acf_add_options_page(array(
    'page_title'  => 'Thông tin công ty',
    'menu_title'  => 'Thông tin công ty',
    'menu_slug'   => 'setting-company',
    'redirect'    => false
  ));

  acf_add_options_page(array(
    'page_title'  => 'Trang giới thiệu',
    'menu_title'  => 'Trang giới thiệu',
    'menu_slug'   => 'setting-about',
    'redirect'    => false
  ));

  acf_add_options_page(array(
    'page_title'  => 'Trang sản phẩm',
    'menu_title'  => 'Trang sản phẩm',
    'menu_slug'   => 'setting-product',
    'redirect'    => false
  ));
}

function change_multiple_taxonomies_to_radio() {
  ?>
  <script type="text/javascript">
      jQuery(document).ready(function ($) {
          const taxonomies = ['newscat', 'productscat'];
          taxonomies.forEach(function (taxonomySlug) {
              $('#taxonomy-' + taxonomySlug + ' input[type="checkbox"]').each(function () {
                  $(this).attr('type', 'radio');
              });
          });
      });
  </script>
  <?php
}
add_action('admin_footer', 'change_multiple_taxonomies_to_radio');


//cutom
function my_acf_google_map_api($api)
{
  $api['key'] = 'AIzaSyDMOtDES7H2PMYSNWUH_z4_T16804vMOMQ';
  return $api;
}
add_filter('acf/fields/google_map/api', 'my_acf_google_map_api');

// add_action('transition_post_status', function ($new_status, $old_status, $post) {
//   if ((($new_status == 'publish' && $old_status != 'publish') && ($post->post_type == 'news' || $post->post_type == 'products'))) {
//     $newpost = array();
//     $newpost['post_name'] = "p" . $post->ID;
//     $newpost['ID'] = $post->ID;
//     wp_update_post($newpost);
//   }
// }, 10, 3);

/* định nghĩa CSS cho Toggle Button */
function custom_css()
{
  echo '<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">';
  echo '<style type="text/css">';
  echo '
  .fixed .column-no-index {width: 150px; text-align: center;}
  .fixed .column-post-category {width: 20%;}
  .wp-list-table a.toggle {border: 1px solid #ddd; border-radius: 100px; width: 50px; display: inline-block; line-height: 30px; height: 30px; background: #eee; transition: 0.3s ease all;}
  a.toggle:focus {outline: none; box-shadow: none;}
  a.toggle em {width: 28px; height: 28px; border-radius: 100px; border: 1px solid #aaa; display: block; color: #ccc; position: relative; transition: 0.3s ease all; left: 0; background: #fff; box-shadow: 1px 1px 5px rgba(0,0,0,0.3);}
  a.toggle em .fa {width: 28px; height: 28px; line-height: 28px; text-align: center; display: block;}
  a.toggle[data-on="1"] {background: #191919; border-color: #191919;}
  a.toggle[data-on="1"] em {left: 20px; color: #191919; border-color: #191919;}
  ';
  echo '</style>';
}
add_action('admin_print_styles', 'custom_css');

/* add column mới và sắp xếp lại list */
add_filter('manage_edit-san-pham_columns', 'my_edit_post_columns');
function my_edit_post_columns($columns)
{
  $columns2['cb'] = $columns['cb'];
  $columns2['title'] = $columns['title'];
  $columns2['taxonomy-sanphamcat'] = $columns['taxonomy-sanphamcat'];
  $columns2['no-index'] = __('Index Top');
  $columns2['date'] = $columns['date'];
  return $columns2;
}

/* hiện nút Toggle Button trên list */
add_action('manage_san-pham_posts_custom_column', 'my_manage_post_columns', 10, 2);
function my_manage_post_columns($column, $post_id)
{
  global $post;
  switch ($column) {
    case 'no-index':
      $no_index = get_field('check', $post_id);
      if (!empty($no_index)) echo '<a href="#" class="toggle changeNoIndex" data-on="1" data-id="' . $post_id . '"><em><span class="fa fa-check"></em></span></a>';
      else echo '<a href="#" class="toggle changeNoIndex" data-on="0" data-id="' . $post_id . '"><em><span class=""></span></em></a>';
      break;
    default:
      break;
  }
}

/* add column mới và sắp xếp lại list */
add_filter('manage_edit-tin-tuc_columns', 'my_edit_post_columns2');
function my_edit_post_columns2($columns)
{
  $columns2['cb'] = $columns['cb'];
  $columns2['title'] = $columns['title'];
  $columns2['taxonomy-tintuccat'] = $columns['taxonomy-tintuccat'];
  $columns2['no-index'] = __('Nổi bật');
  $columns2['date'] = $columns['date'];
  return $columns2;
}

/* hiện nút Toggle Button trên list */
add_action('manage_tin-tuc_posts_custom_column', 'my_manage_post_columns2', 10, 2);
function my_manage_post_columns2($column, $post_id)
{
  global $post;
  switch ($column) {
    case 'no-index':
      $no_index = get_field('check', $post_id);
      if (!empty($no_index)) echo '<a href="#" class="toggle changeNoIndex2" data-on="1" data-id="' . $post_id . '"><em><span class="fa fa-check"></em></span></a>';
      else echo '<a href="#" class="toggle changeNoIndex2" data-on="0" data-id="' . $post_id . '"><em><span class=""></span></em></a>';
      break;
    default:
      break;
  }
}


/* xử lý JS cho Toggle Button */
add_action('admin_print_footer_scripts', 'script_footer');
function script_footer()
{ ?>
  <script type="text/javascript">
    var $ = jQuery;
    $("body").on("click", ".changeNoIndex", function() {
      var isthis = $(this);
      var pID = $(this).attr('data-id');
      var on = $(this).attr('data-on');
      $.ajax({
        data: {
          pID: pID,
          from: on,
        },
        type: 'post',
        dataType: 'json',
        url: '<?php echo get_bloginfo('template_directory') ?>/san-pham_no_index_ajax.php',
        beforeSend: function() {
          isthis.find('span').attr('class', 'fa fa-spinner fa-spin');
        },
        success: function() {
          if (on == 1) isthis.attr('data-on', 0).find('span').attr('class', '');
          else isthis.attr('data-on', 1).find('span').attr('class', 'fa fa-check');
        },
      })
      return false;
    })

    $("body").on("click", ".changeNoIndex2", function() {
      var isthis = $(this);
      var pID = $(this).attr('data-id');
      var on = $(this).attr('data-on');
      $.ajax({
        data: {
          pID: pID,
          from: on,
        },
        type: 'post',
        dataType: 'json',
        url: '<?php echo get_bloginfo('template_directory') ?>/tin-tuc_no_index_ajax.php',
        beforeSend: function() {
          isthis.find('span').attr('class', 'fa fa-spinner fa-spin');
        },
        success: function() {
          if (on == 1) isthis.attr('data-on', 0).find('span').attr('class', '');
          else isthis.attr('data-on', 1).find('span').attr('class', 'fa fa-check');
        },
      })
      return false;
    })
  </script>

<?php } ?>

