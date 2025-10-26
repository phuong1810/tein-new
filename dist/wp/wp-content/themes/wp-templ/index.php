<?php
$thisPageName = 'top';
include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/swiper-bundle.min.css?v=<?php echo APP_VER ?>">

<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/top.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="top" class="top">
  <?php include(APP_PATH . 'libs/header.php'); ?>

  <main id="wrap">
    <?php
      $re_slider = get_field('gallery_slider', 'option');
      if(!empty($re_slider)){
    ?>
      <div class="slide pc">
        <div class="inner_1400">
          <div class="swiper mySwiper">
            <div class="swiper-wrapper">
            <?php foreach($re_slider as $v){
                $image        = $v['url'];
              ?>
              <div class="swiper-slide">
                <img rel="js-lazy" src="<?php echo createSVG(1400,480); ?>" data-src="<?php echo $image; ?>" alt="Slider" width="1400" height="480">
              </div>
            <?php } ?>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>

    <?php
      $re_slider_sp = get_field('gallery_slider_sp', 'option');
      if(!empty($re_slider_sp)){
    ?>
      <div class="slide sp">
        <div class="inner_1400">
          <div class="swiper mySwiper">
            <div class="swiper-wrapper">
            <?php foreach($re_slider_sp as $v){
                $image        = $v['url'];
              ?>
              <div class="swiper-slide">
                <img rel="js-lazy" src="<?php echo createSVG(1400,480); ?>" data-src="<?php echo $image; ?>" alt="Slider" width="1400" height="480">
              </div>
            <?php } ?>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>

    <?php
      $bv_slide = get_field('bv_slide', 'option');
      if(!empty($bv_slide)){
    ?>
    <div class="wrap-bvslide">
      <div class="inner_1196">
        <div class="box-bvslide">
          <?php foreach($bv_slide as $v){
            $hinh_anh      = $v['hinh_anh'];
            $ten_1         = $v['ten_1'];
            $ten_2         = $v['ten_2'];
          ?>
            <div class="item-bvslide">
              <div class="img">
                <img class="p-img" rel="js-lazy" src="<?php echo createSVG(220,110); ?>" data-src="<?php echo $hinh_anh['url']; ?>" alt="<?php echo $ten_1?>" width="220" height="110">
              </div>
              <div class="ttl-01"><?php echo $ten_1?></div>
              <div class="ttl-02"><?php echo $ten_2?></div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <?php } ?>

    <div class="wrap-sanpham">
      <div class="inner_1400">

        <div class="box-filter">
          <div class="row">
            <div class="col-6 col-md-4 col-lg-3">
              <div class="ttl-filter">BẠN ĐANG DÙNG <br>XE NÀO?</div>
            </div>
            <div class="col-6 col-md-8 col-lg-9">
              <form class="form-search" role="search" method="get" action="<?php echo APP_URL; ?>">
                <div class="row">
                  <div class="item-filter item-filter-select">
                    <label>Hãng xe</label>
                    <select class="form-select form-control js-select" name="hangxe" aria-label="Default select example">
                      <option selected></option>
                      <?php
                        $parent_hangxe = get_terms(array(
                          'taxonomy'    => 'hangxe',
                          'hide_empty'  => 0,
                          'child_of'  => 0,
                          'parent'  => 0,
                        ));
                        if(!empty($parent_hangxe)) {
                          foreach ($parent_hangxe as $value) {
                            $term_name = $value->name;
                            $term_id   = $value->term_id;
                      ?>
                        <option value="<?php echo $term_id;?>"><?php echo $term_name;?></option>
                      <?php } } ?>
                    </select>
                  </div>
                  <div class="item-filter item-filter-select">
                    <label>Model</label>
                    <select class="form-select form-control" id="category-model" name="model" aria-label="Default select example">
                      <option selected></option>
                    </select>
                  </div>
                  <div class="item-filter item-filter-search">
                    <div class="box-search">
                      <input type="text" class="form-control search-input" placeholder="Từ khóa" name="s">
                      <button type="submit" class="search-btn"></button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="ttl-global">
          <div class="line mb10"></div>
          <h2 class="ttl">SẢN PHẨM</h2>
        </div>
        <?php
          $parent_categories = get_terms(array(
            'taxonomy'    => 'sanphamcat',
            'hide_empty'  => 0,
            'child_of'  => 0,
            'parent'  => 0,
          ));
          if(!empty($parent_categories)) {
        ?>
          <!-- <div class="sp lst-category-sp">Danh mục sản phẩm</div> -->
        <!-- <div class="scroll-lst" data-simplebar> -->
          <ul class="lst-category">
            <?php foreach ($parent_categories as $parent_category) {
              $term_id = $parent_category->term_id;
              $nameshort = get_field('ten_rut_gon', 'term_' . $term_id);
              $product_count = new WP_Query(array(
                'post_type'      => 'san-pham',
                'post_status'    => 'publish',
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'sanphamcat',
                        'field'    => 'term_id',
                        'terms'    => $term_id,
                    ),
                ),
                'fields'         => 'ids',
              ));
              $count = $product_count->found_posts;
              wp_reset_postdata();
            ?>
              <li>
                <div class="js-category" data-id="<?php echo $term_id;?>">
                  <span><?php echo $nameshort; ?><em>(<?php echo $count; ?>)</em></span>
                </div>
              </li>
            <?php } ?>
          </ul>
        <!-- </div> -->
        <?php } ?>
        <?php wp_reset_postdata();?>
        <?php
          $wp_query = new WP_Query();
          $param = array(
            'post_type'=>'san-pham',
            'order' => 'DESC',
            'orderby' => 'date',
            'posts_per_page' => 15,
             'meta_query' => array(
                array(
                  'key' => 'check',
                  'value' => true,
                  'type' => 'BOOLEAN',
                  )
                )
          );
          $wp_query->query($param);
          if($wp_query->have_posts()){?>
          <div class="slide-products-common">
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
                <?php endwhile;?>
              </div>
            </div>
          </div>
          <?php } ?>
        <?php wp_reset_postdata();?>
        <div class="line"></div>
      </div>
    </div>

    <?php
      $name_about = get_field('name_about', 'option');
      $content_about = get_field('content_about', 'option');
      $img_about = get_field('img_about', 'option');

    ?>
    <div class="wrap-about">
      <div class="box-about">
        <div class="img pc">
          <img rel="js-lazy" src="<?php echo createSVG(472,494); ?>" data-src="<?php echo $img_about['url']?>" width="472" height="494" alt="<?php echo $name_about;?>">
        </div>
        <div class="info">
          <div class="ttl">
            <?php echo $name_about;?>
          </div>
          <div class="content">
            <?php echo $content_about;?>
          </div>
          <div class="btn-about">
            <a href="<?php echo APP_URL ?>gioi-thieu/">Xem thêm</a>
          </div>
        </div>
      </div>
      <?php
      $g_certifi = get_field('g_certifi', 'option');
      if( $g_certifi ) {
        $img_certifi = $g_certifi['img_certifi']['url'];
        $content_certifi = $g_certifi['content_certifi'];
        $name_chair = $g_certifi['name_chair'];
        $img_chair = $g_certifi['img_chair']['url'];
      ?>
        <div class="box-certifi">
          <div class="inner">
            <div class="box-certifi--v2">
              <div class="img-certifi">
                <img rel="js-lazy" src="<?php echo createSVG(159,175); ?>" data-src="<?php echo $img_certifi?>" width="159" height="175" alt="<?php echo $name_chair;?>">
              </div>
              <div class="conttent">
                <div class="ttl"><?php echo $content_certifi;?></div>
                <div class="ttl2"><?php echo $name_chair;?></div>
              </div>
              <div class="img-chair">
                <img rel="js-lazy" src="<?php echo createSVG(406,402); ?>" data-src="<?php echo $img_chair?>" width="406" height="402" alt="<?php echo $name_chair;?>">
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>

    <?php
      $re_ttnoibat = get_field('re_ttnoibat', 'option');
      if($re_ttnoibat){
    ?>
    <div class="wrap-thongtinnoibat">
      <div class="inner">
        <div class="ttl-global">
          <h2 class="ttl">THÔNG TIN NỔI BẬT</h2>
          <div class="line"></div>
        </div>
        <div class="box-thongtinnoibat">
          <?php foreach($re_ttnoibat as $v) {
              $img = $v['img_ttnoibat'];
              $name = $v['name_ttnoibat'];
              $desc = $v['desc_ttnoibat'];
              $link = $v['link_ttnoibat'];
          ?>
            <a class="item-thongtinnoibat" href="<?php echo $link;?>">
              <div class="item-thongtinnoibat-box">
                <div class="img">
                  <img rel="js-lazy" class="p-img" src="<?php echo createSVG(338,426); ?>" data-src="<?php echo $img['url']?>" width="338" height="426" alt="<?php echo $name_chair;?>">
                </div>
                <div class="info">
                  <div class="ttl">
                    <?php echo $name; ?>
                  </div>
                  <div class="desc">
                    <?php echo $desc; ?>
                  </div>
                </div>
              </div>
            </a>
          <?php } ?>
        </div>
      </div>
    </div>
    <?php } ?>


    <?php
    $posts_per_page = 6;
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $news_wp_query = new WP_Query();
    $news_param = array(
      'post_type'       => 'tin-tuc',
      'posts_per_page'  => $posts_per_page,
      'orderby'         => 'date',
      'order'           => 'DESC',
      'paged'           => $paged,
      'tax_query'       => array(
        array(
          'taxonomy' => 'tintuccat',
          'field'    => 'slug',
          'terms'    => 'tein-va-the-gioi-o-to',
        ),
      ),
     'meta_query' => array(
      array(
        'key' => 'check',
        'value' => true,
        'type' => 'BOOLEAN',
        )
      ),
    );

    $news_wp_query->query($news_param);
    if($news_wp_query->have_posts()) {
    ?>
    <div class="sec-news-category">
        <div class="inner">
        <div class="ttl-global">
          <h2 class="ttl">TEIN VÀ THẾ GIỚI Ô TÔ</h2>
          <div class="line"></div>
        </div>
          <div class="sec-news-category-box">
            <div class="sec-news-category-left">
              <?php
                $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
                $news_ID      = $post->ID;
                $title        = get_the_title();
                $link         = get_the_permalink();
                $thumbimage   = get_the_post_thumbnail_url();
                $news_cats    = get_the_terms($news_ID,'newscat');
                $desc = get_field('desc_news',$news_ID);
                if(!empty($thumbimage)) {
                  $thumb = $thumbimage;
                } else {
                  $thumb = get_first_image($post->post_content);
                }
                if($i < 3){
              ?>
                <div class="news-item02">
                  <a href="<?php echo $link; ?>" class="post-link">
                    <div class="post-thumb">
                      <img class="p-img" src="<?php echo createSVG(376,289); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="376" height="289" rel="js-lazy">
                    </div>
                    <div class="info">
                      <div class="content">
                        <p class="ttl"><?php echo $title; ?></p>
                        <p class="desc"><?php echo $desc; ?></p>
                      </div>
                      <p class="info-date"><?php the_time('d/m/Y');?></p>
                    </div>
                  </a>
                </div>
              <?php } endwhile;?>
            </div>
            <div class="sec-news-category-right">
              <?php
                $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
                $news_ID      = $post->ID;
                $title        = get_the_title();
                $link         = get_the_permalink();
                $thumbimage   = get_the_post_thumbnail_url();
                $news_cats    = get_the_terms($news_ID,'newscat');
                $desc = get_field('desc_news',$news_ID);
                if(!empty($thumbimage)) {
                  $thumb = $thumbimage;
                } else {
                  $thumb = get_first_image($post->post_content);
                }
                if($i > 2 && $i < 7){
              ?>
              <div class="news-item03">
                <a href="<?php echo $link; ?>" class="post-link">
                  <div class="post-thumb">
                    <img class="p-img" src="<?php echo createSVG(156,120); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="156" height="120" rel="js-lazy">
                  </div>
                  <div class="info">
                    <p class="ttl"><?php echo $title; ?></p>
                    <p class="desc"><?php echo $desc; ?></p>
                  </div>
                </a>
              </div>
              <?php } endwhile;?>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
      <?php wp_reset_postdata(); ?>

      <?php
       $banner_top = get_field('banner_top', 'option');
       if(!empty($banner_top)) {
      ?>
        <div class="banner-top">
          <div class="inner">
          <img rel="js-lazy" src="<?php echo createSVG(1400,213); ?>" data-src="<?php echo $banner_top['url']?>" alt="<?php echo $tencongty; ?>" width="1400" height="213">
          </div>
        </div>
      <?php } ?>
      <?php
      $posts_per_page = 4;
      $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
      $news_wp_query = new WP_Query();
      $news_param = array(
        'post_type'       => 'tin-tuc',
        'posts_per_page'  => $posts_per_page,
        'orderby'         => 'date',
        'order'           => 'DESC',
        'paged'           => $paged,
        'tax_query'       => array(
          array(
            'taxonomy' => 'tintuccat',
            'field'    => 'slug',
            'terms'    => 'theo-dong-su-kien',
          ),
        ),
        'meta_query' => array(
        array(
          'key' => 'check',
          'value' => true,
          'type' => 'BOOLEAN',
          )
        ),
      );

      $news_wp_query->query($news_param);
      if($news_wp_query->have_posts()) {
    ?>
    <div class="sec-news-category-02">
      <div class="inner">
        <div class="ttl-global">
          <h2 class="ttl">THEO DÒNG SỰ KIỆN</h2>
          <div class="line"></div>
        </div>
        <?php
          $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
          $news_ID      = $post->ID;
          $title        = get_the_title();
          $link         = get_the_permalink();
          $thumbimage   = get_the_post_thumbnail_url();
          $news_cats    = get_the_terms($news_ID,'newscat');
          $desc = get_field('desc_news',$news_ID);
          if(!empty($thumbimage)) {
            $thumb = $thumbimage;
          } else {
            $thumb = get_first_image($post->post_content);
          }
          if($i < 2){
        ?>
          <div class="news-item02 news-item04">
            <a href="<?php echo $link; ?>" class="post-link">
              <div class="post-thumb">
                <img class="p-img" src="<?php echo createSVG(780,323); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="780" height="323" rel="js-lazy">
              </div>
              <div class="info">
                <div class="content">
                  <p class="ttl"><?php echo $title; ?></p>
                  <p class="desc"><?php echo $desc; ?></p>
                </div>
                <p class="info-date"><?php the_time('d/m/Y');?></p>
              </div>
            </a>
          </div>
        <?php } endwhile;?>
        <?php wp_reset_postdata(); ?>
        <div class="box-category-lst02">
          <?php
            $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
            $news_ID      = $post->ID;
            $title        = get_the_title();
            $link         = get_the_permalink();
            $thumbimage   = get_the_post_thumbnail_url();
            $news_cats    = get_the_terms($news_ID,'newscat');
            $desc = get_field('desc_news',$news_ID);
            if(!empty($thumbimage)) {
              $thumb = $thumbimage;
            } else {
              $thumb = get_first_image($post->post_content);
            }
            if($i > 1 && $i < 5){
          ?>
            <div class="news-item02 news-item05">
              <a href="<?php echo $link; ?>" class="post-link">
                <div class="post-thumb">
                  <img class="p-img" src="<?php echo createSVG(144,144); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="144" height="144" rel="js-lazy">
                </div>
                <div class="info">
                  <div class="content">
                    <p class="ttl"><?php echo $title; ?></p>
                    <p class="desc"><?php echo $desc; ?></p>
                  </div>
                  <p class="info-date"><?php the_time('d/m/Y');?></p>
                </div>
              </a>
            </div>
          <?php } endwhile;?>
        </div>
        <?php } ?>
        <?php wp_reset_postdata(); ?>

  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
  <script>
    const app_ajax_hangxe = "<?php echo get_bloginfo('template_directory') ?>/ajax_get_danhmuc.php";
    const app_ajax_product = "<?php echo get_bloginfo('template_directory') ?>/ajax_get_product.php";
  </script>
  <script src="<?php echo APP_ASSETS ?>js/lib/swiper-bundle.min.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/page/top.min.js?v=<?php echo APP_VER ?>"></script>
</body>

</html>