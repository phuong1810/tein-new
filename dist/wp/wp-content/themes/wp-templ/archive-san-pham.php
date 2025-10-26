<?php
if(session_id() == '') {
  session_start();
}
if (!empty($_SESSION['cate_refer'])) {
  unset($_SESSION['cate_refer']);
}
$current_term = get_term_by('slug', get_query_var('term'), get_query_var('taxonomy'));

if (!empty($current_term)) {
  $_SESSION['cate_refer'] = $current_term;
  $curr_term_id = $current_term->term_id;
  $curr_term_cat = $current_term->name;
  $curr_term_slug = $current_term->slug;
  $ttl_term = $current_term->name;
} else {
  $thisPageName = 'san-pham';
}
if(!empty($current_term)){
  $title_sg =  $current_term->name;
  $titlepage = $title_sg;
}

include(APP_PATH . 'libs/head.php');

?>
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
      <?php if(!empty($current_term)) { ?>
        <h1 class="box-ttl"><?php echo $title_sg; ?></h1>
        <?php } else {?>
          <h1 class="box-ttl">Sản Phẩm</h1>
        <?php } ?>

      </div>

    </div>
    <div class="sec-products">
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
                    <select class="form-select form-control" name="hangxe" aria-label="Default select example">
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
                    <select class="form-select form-control js-select"  name="model" aria-label="Default select example">
                    <option selected></option>
                      <?php
                        $parent_model = get_terms(array(
                          'taxonomy'    => 'model',
                          'hide_empty'  => 0,
                          'child_of'  => 0,
                          'parent'  => 0,
                        ));
                        if(!empty($parent_model)) {
                          foreach ($parent_model as $value) {
                            $term_name = $value->name;
                            $term_id   = $value->term_id;
                      ?>
                        <option value="<?php echo $term_id;?>"><?php echo $term_name;?></option>
                      <?php } } ?>
                    </select>
                  </div>
                  <div class="item-filter item-filter-search">
                    <div class="box-search">
                      <input type="text" class="form-control search-input" placeholder="Từ khóa" name="s">
                      <input type="hidden" value="san-pham" name="post_type" id="post_type">
                      <button type="submit" class="search-btn"></button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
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
              <a class="<?php if(!empty($curr_term_id) && $curr_term_id == $term_id) echo 'is-active'; ?>" href="<?php echo get_term_link($parent_category->slug,'sanphamcat');?>"><span><?php echo $nameshort; ?><em>(<?php echo $count; ?>)</em></span></a>
            </li>
          <?php } ?>
        </ul>
        <?php } ?>
        <?php wp_reset_postdata();?>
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
            );
            if(!empty($current_term)) $products_param['tax_query'] = array(array('taxonomy' => 'sanphamcat','field' => 'slug','terms' => $current_term));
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
          <p class="comming">Nội dung đang cập nhật</p>
        <?php } ?>
        <?php wp_reset_postdata(); ?>


      </div>
    </div>
  </main>
  <script>
    const app_ajax_hangxe = "<?php echo get_bloginfo('template_directory') ?>/ajax_get_danhmuc.php";
    $(".js-select").change(function(){
    var idhangxe = $(this).val();
    $.ajax({
      url: app_ajax_hangxe,
      type: 'post',
      dataType: 'json',
      data: {
        'idhangxe': idhangxe
      },
      success:function(data){
        var child_categories = data['child_categories'];
        var childSelect = $("#category-model"); // Đảm bảo bạn đã có phần tử này trong HTML
        childSelect.empty(); // Xóa các option cũ

        // Thêm option mặc định
        childSelect.append('<option selected>Chọn Model</option>');

        // Duyệt qua danh sách child_categories và thêm vào select
        child_categories.forEach(function (category) {
            childSelect.append('<option value="' + category.term_id + '">' + category.name + '</option>');
        });
      }
    })

  })
  </script>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
</body>

</html>