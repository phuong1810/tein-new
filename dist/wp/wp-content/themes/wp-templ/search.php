<?php
$thisPageName = 'search';
preg_match_all('/page\/([0-9]+)/', $_SERVER['REQUEST_URI'], $matches);
$hangxe = !empty($_GET['hangxe']) ? sanitize_text_field($_GET['hangxe']) : '';
$model = !empty($_GET['model']) ? sanitize_text_field($_GET['model']) : '';
include(APP_PATH . 'libs/head.php'); ?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/search.min.css?v=<?php echo date("His"); ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/products.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/news.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/sanpham.min.css?v=<?php echo APP_VER ?>">

</head>
<body id="sanpham" class="sanpham">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box">
        <div class="box-bg">
          <img src="<?php echo createSVG(1440,296); ?>" data-src="<?php echo APP_ASSETS ?>img/common/mv.jpg" alt="製品紹介" width="1440" height="296" rel="js-lazy">
        </div>
        <h1 class="box-ttl">Kết quả tìm kiếm</h1>
      </div>

    </div>
    <div class="sec-products">
      <div class="inner_1400">
        <?php
          $posts_per_page = 24;
          $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
          $products_wp_query = new WP_Query();
          $products_param = array(
            'post_type'       => 'san-pham',
            'posts_per_page'  => $posts_per_page,
            'orderby'         => 'menu_order',
            'order'           => 'ASC',
            'paged'           => $paged,
            's' => !empty($_GET['s']) ? sanitize_text_field($_GET['s']) : '',
            );
            // Xử lý tax_query
            $tax_query = array();

            if (!empty($hangxe)) {
                $hangxe_query = array(
                    'taxonomy' => 'hangxe',
                    'field'    => 'term_id', // Hoặc 'slug' nếu bạn dùng slug
                    'terms'    => $hangxe,
                );
                $tax_query[] = $hangxe_query;
            }

            if (!empty($model)) {
                // Kiểm tra xem model có phải là con của hangxe
                $child_term = get_term_by('id', $model, 'hangxe'); // Hoặc 'slug' nếu bạn dùng slug
                if ($child_term && $child_term->parent == $hangxe) {
                    $model_query = array(
                        'taxonomy' => 'hangxe',
                        'field'    => 'term_id', // Hoặc 'slug'
                        'terms'    => $model,
                    );
                    $tax_query[] = $model_query;
                }
            }

            if (!empty($tax_query)) {
                $products_param['tax_query'] = $tax_query;
            }
            $products_wp_query->query($products_param);
            if($products_wp_query->have_posts()) {
        ?>
        <div class="products-post">
          <?php
            while($products_wp_query->have_posts()) : $products_wp_query->the_post();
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
          <div class="item-product">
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
          <?php endwhile; ?>
        </div>
        <?php if(function_exists('wp_pagenavi')) { ?>
          <div class="c-pagebtn">
            <?php wp_pagenavi(array('query' => $products_wp_query)); ?>
          </div>
        <?php } ?>
        <?php } else { ?>
          <p class="comming">Không có sản phẩm nào</p>
        <?php } ?>
        <?php wp_reset_postdata(); ?>


      </div>
    </div>
  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
</body>

</html>