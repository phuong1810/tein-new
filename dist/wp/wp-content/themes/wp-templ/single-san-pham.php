<?php
if(session_id() == '') {
  session_start();
}

$thisPageName = 'single-products';

$n_ttl             = get_the_title();
$id_sg             = $post->ID;
$n_term            = get_the_terms($post->ID, 'productscat');
$description       = get_field('description',$id_sg);
$re_tags           = get_field('re_tags',$id_sg);
$re_price          = get_field('re_price',$id_sg);
$album             = get_field('album',$id_sg);
$ttl_uudiem        = get_field('ttl_uudiem',$id_sg);
$pro_video         = get_field('pro_video',$id_sg);
$re_uu_diem        = get_field('re_uu_diem',$id_sg);
$pro_video         = get_field('pro_video',$id_sg);
$title_sg          = esc_html(strip_tags(stripslashes(preg_replace('/\r\n|\n|\r/','', get_the_title()))));
$mainimg           = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
if(!empty($mainimg)) {
  $thumb = $mainimg[0];
} else {
  $thumb = get_first_image($post->post_content);
}


if (!empty($album)) {
  $ogimg = $album[0]['url'];
} else {
  if(!empty($mainimg)) {
    $ogimg = $mainimg[0];
  }
}

include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/jquery.fancybox.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/jquery.fancybox.style.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/swiper-bundle.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/single-products.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/sanpham.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="single-products" class="single-products">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="sec-breadcrumb">
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">Trang chủ</a>
          </li>
          <li class="item">
            <a href="<?php echo APP_URL ?>san-pham/" class="link">Sản phẩm</a>
          </li>
          <li class="item"><?php echo $title_sg; ?></li>
        </ul>
      </div>
    </div>

    <div class="sec-products">
      <div class="p-wcm01">
        <div class="products-wrap">
          <div class="products-wrap__thumb">
            <div class="products-wrap__thumb-sticky">
              <div class="thumb-main js-thumb-main">
              <div class="swiper-button-next"></div>
              <div class="swiper-button-prev"></div>
                <ul class="swiper-wrapper">
                  <?php if(!empty($album)) { ?>
                    <?php foreach ($album as $k => $gall) { ?>
                      <li class="swiper-slide thumb-main__item thumb<?=$k+1?> <?php if($k==0){ echo 'is-active';}?>" data-fancybox="gallery" href="<?php echo $gall['url'] ?>">
                        <img src="<?php echo createSVG(550,550); ?>" data-src="<?php echo $gall['url'] ?>" class="p-img01" alt="<?php echo $n_ttl; ?>" width="550" height="550" rel="js-lazy">
                      </li>
                    <?php } ?>
                  <?php } ?>
                </ul>
              </div>
              <!-- Slider main container -->
              <div class="box-thumb-slidewrap">
                <div class="thumb-slidewrap">
                  <div class="thumb-slide js-productsslide">
                    <!-- Additional required wrapper -->
                    <ul class="swiper-wrapper">
                      <!-- Slides -->
                      <?php if(!empty($album)) { ?>
                      <?php foreach ($album as $k => $gall) { ?>
                        <li class="swiper-slide js-showthumb" data-thumb="thumb<?=$k+1?>" >
                          <img src="<?php echo createSVG(162,161); ?>" data-src="<?php echo $gall['url'] ?>" class="p-img01" alt="<?php echo $n_ttl; ?>" width="162" height="161" rel="js-lazy">
                        </li>
                      <?php } ?>
                      <?php } ?>
                    </ul>
                  </div>
                </div>
                <?php if(!empty($pro_video)) { ?>
                <a class="btn-video" data-fancybox href="<?php echo $pro_video; ?>"><span>Xem Video</span></a>
                <?php } ?>
              </div>
              <div class="hotline-hotro">
                <a href="tel:<?php echo $hotline; ?>">
                  <p>
                    <span>HỖ TRỢ 24/7</span><br>
                    <strong>09 1118 1119</strong>
                  </p>
                </a>
              </div>
            </div>
          </div>
          <div class="products-wrap__info">
            <div class="products-wrap__info--v2">
              <h1 class="products-ttl"><?php echo $n_ttl; ?></h1>

              <?php if (!empty($re_tags)) {  ?>
                <ul class="tags-table">
                  <?php foreach ($re_tags as $detail) {
                    $name_tags = $detail['name_tags'];
                  ?>
                  <li><?php echo $name_tags;?></li>
                  <?php }  ?>
                </ul>
              <?php } ?>

              <?php if (!empty($re_price)) {?>
                <div class="box-change-price">
                  <div class="txt-box-change-price">Giá:</div>
                  <div class="price-change"><?php echo $re_price[0]['val_price']?></div>
                  <div class="txt-box-change-price">(Đã bao gồm VAT)</div>
                </div>
                <ul class="products-table ">
                  <?php foreach ($re_price as $detail) {
                    $name_price = $detail['name_price'];
                    $val_price = $detail['val_price'];
                    if(!empty($val_price)){
                  ?>
                  <li class="products-table-item js-showprice">
                    <div class="txt " data-price = "<?php echo $val_price;?>"><?php echo $name_price;?></div>
                  </li>
                  <?php } } ?>
                </ul>
              <?php } ?>
              <?php if(!empty($description)) {?>
                <div class="products-desc">
                  <p class="txt"><?php echo $description;?></p>
                </div>
              <?php } ?>
              <div class="btn-lienhe"><a href="tel:<?php echo $hotline; ?>">Liên hệ ngay</a></div>
            </div>
            <?php if(!empty($re_uu_diem)) {?>
              <div class="faqs-content">
                <div class="h-faq-title"><?php echo $ttl_uudiem; ?></div>
                <ul class="h-faq-list">
                    <?php foreach ($re_uu_diem as $k=>$v) {?>
                        <li>
                          <div class="faq-q"><?=$k+1?>. <?php echo $v['name_uudiem']; ?></div>
                          <div class="faq-aw"><?php echo $v['desc_uudiem']; ?></div>
                        </li>
                    <?php } ?>
                </ul>
                </div>
            <?php } ?>
          </div>
        </div>

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <div class="content-main-pro">
            <div class="content-main-pro-ttl">GIỚI THIỆU SẢN PHẨM</div>
            <div class="content-main-pro-info cms-content">
              <?php the_content(); ?>
            </div>
          </div>
        <?php endwhile; endif; ?>
        <div class="line"></div>
        <?php $re_tieuchi = get_field('re_tieuchi', 'option'); ?>
        <?php if(!empty($re_tieuchi)) {?>
          <div class="box-tieuchi">
            <?php foreach($re_tieuchi as $v) {
              $img_detail_pro   = $v['img_detail_pro'];
              $name_detail_pro  = $v['name_detail_pro'];
              $desc_detail_pro  = $v['desc_detail_pro'];
            ?>
              <div class="item-tieuchi">
                <div class="item-tieuchi-img">
                  <img src="<?php echo createSVG(70,70); ?>" data-src="<?php echo $img_detail_pro['url'] ?>" class="p-img01" alt="<?php echo $name_detail_pro; ?>" width="70" height="70" rel="js-lazy">
                </div>
                <div class="item-tieuchi-ttl"><?php echo $name_detail_pro; ?></div>
                <div class="item-tieuchi-desc"><?php echo $desc_detail_pro; ?></div>
              </div>
            <?php } ?>
          </div>
        <?php } ?>

        <?php
          if($ua->set() != 'mobile'){
            $number_slide = 4;
          }else{
            $number_slide = 2;
          }

          $param_products = array(
            'post_type'       => 'san-pham',
            'posts_per_page'  => 15,
            'orderby'         => 'date',
            'order'           => 'DESC',
            'post__not_in'    => array( $id_sg )
          );

          $query_products = new WP_Query($param_products);
          if($query_products->have_posts()) {
            if (!empty($query_products) && count($query_products->posts) > $number_slide) {
              $class_slide = "js-relatedslide";
            } else {
              $class_slide = "";
            }
        ?>
        <div class="sec-related">
          <div class="p-wcm01">
            <div class="ttl-global">
              <h2 class="ttl">SẢN PHẨM LIÊN QUAN</h2>
              <div class="line"></div>
            </div>

            <div class="slide-ctn">
              <div class="related-swiper <?php echo $class_slide; ?>">
                <ul class="swiper-wrapper">
                  <?php
                    while($query_products->have_posts()) : $query_products->the_post();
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
                    <li class="swiper-slide">
                      <div class="item-product item-product--v3">
                        <div class="item-product--v2">
                          <a class="item-pro" href="<?php echo $s_link; ?>">
                            <div class="scale-img thumb">
                              <img rel="js-lazy" class="p-img" src="<?php echo createSVG(215,215); ?>" data-src="<?php echo $s_photo;?>" width="156" height="104" alt="<?php echo $s_ttl;?>">
                            </div>
                            <?php if(!empty($icon_logo)){?>
                              <div class="icon-logo">
                                <img rel="js-lazy" src="<?php echo createSVG(216,30); ?>" data-src="<?php echo $icon_logo['url'];?>" width="216" height="30" alt="<?php echo $s_ttl;?>">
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
                      </div>
                    </li>
                  <?php endwhile; ?>
                </ul>
              </div>
              <?php
                if ( count($query_products->posts) > $number_slide) {
              ?>
                <div class="c-box-arrow">
                  <div class="related-btnnext swiper-button-next"></div>
                  <div class="related-btnprev swiper-button-prev"></div>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>

  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
  <script src="https://sp.zalo.me/plugins/sdk.js"></script>
  <script src="<?php echo APP_ASSETS ?>js/lib/jquery.matchHeight.min.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/lib/jquery.fancybox.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/lib/swiper-bundle.min.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/page/single-products.min.js?v=<?php echo APP_VER ?>"></script>
</body>

</html>