<?php
  include_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/app_config.php';
  include_once APP_PATH . 'wp/wp-load.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$idcat = isset($_POST['idcat']) ? intval($_POST['idcat']) : 0;

$params = array(
  'post_type'      => 'san-pham',
  'post_status'    => 'publish',
  'posts_per_page' => 15,
);
if(!empty($idcat)) {
  $params['tax_query'][] = array(
    'taxonomy' => 'sanphamcat',
    'field'    => 'term_id',
    'terms'    => $idcat,
    'operator' => 'IN',
  );
}
$wp_query = new WP_Query($params);
if ($wp_query->have_posts()) {?>
<div class="c-box-arrow">
  <div class="productsslide-btnnext c-arrow c-arrow-left"></div>
  <div class="productsslide-btnprev c-arrow c-arrow-right"></div>
</div>
<div class="product-slide js-c-product">
  <div class="swiper-wrapper">
    <?php
      while($wp_query->have_posts()) : $wp_query->the_post();
      $s_ID = $post->ID;
      $s_ttl = get_the_title($s_ID);
      $s_link = get_the_permalink($s_ID);
      $icon_logo = get_field('icon_logo',$s_ID);
      $desc_pro = get_field('desc_pro',$s_ID);
      $s_price = get_field('price_full',$s_ID);
      $n_thumbnail = get_the_post_thumbnail_url($s_ID);
      if (!empty($n_thumbnail)) {
        $s_photo = $n_thumbnail;
      } else {
        $s_photo = APP_NO_IMG;
      }
    ?>
    <div class="item-product swiper-slide">
      <a class="item-pro" href="<?php echo $s_link; ?>">
        <div class="scale-img thumb">
          <img rel="js-lazy" class="p-img" src="<?php echo $s_photo;?>" width="156" height="104" alt="<?php echo $s_ttl;?>">
        </div>
        <?php if(!empty($icon_logo)){?>
          <div class="icon-logo">
            <img rel="js-lazy" src="<?php echo $icon_logo['url'];?>" width="216" height="30" alt="<?php echo $s_ttl;?>">
          </div>
        <?php } ?>
        <div class="desc-pro"><?php echo $desc_pro;?></div>
        <div class="price-pro">Giá trọn bộ: <span><?php echo $s_price;?><i>đ</i></span></div>
      </a>
      <div class="link-pro">
        <a href="<?php echo $s_link; ?>">Chi tiết sản phẩm</a>
        <a href="">Tư vấn ngay</a>
      </div>
    </div>
    <?php endwhile;?>
  </div>
</div>


<?php } ?>