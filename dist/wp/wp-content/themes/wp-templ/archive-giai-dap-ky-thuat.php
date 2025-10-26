<?php
if(session_id() == '') {
  session_start();
}
if (!empty($_SESSION['cate_refer'])) {
  unset($_SESSION['cate_refer']);
}
$current_term = get_term_by('slug', get_query_var('term'), get_query_var('taxonomy'));
include_once(dirname(__DIR__) . '/../../../app_config.php');
$thisPageName = 'giai-dap-ky-thuat';
if (!empty($current_term)) {
  $_SESSION['cate_refer'] = $current_term;
  $curr_term_id = $current_term->term_id;
  $curr_term_cat = $current_term->name;
  $curr_term_slug = $current_term->slug;
  $ttl_term = $current_term->name;
}
if(!empty($current_term)){
  $title_sg =  $current_term->name;
  $titlepage = $title_sg;
}
include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/giai-dap-ky-thuat.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="giai-dap-ky-thuat" class="giai-dap-ky-thuat">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box">
        <div class="box-bg">
          <img src="<?php echo createSVG(1440,198); ?>" data-src="<?php echo APP_ASSETS ?>img/common/mv.jpg" alt="Giải đáp kỹ thuật" width="1440" height="198" rel="js-lazy" >
        </div>
        <h1 class="box-ttl">Giải đáp kỹ thuật</h1>
      </div>
    </div>

    <div class="sec-news">
      <div class="inner_1055">
        <?php
          $posts_per_page = 12;
          $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
          $news_wp_query = new WP_Query();
          $news_param = array(
            'post_type'       => 'giai-dap-ky-thuat',
            'posts_per_page'  => $posts_per_page,
            'orderby'         => 'date',
            'order'           => 'DESC',
            'paged'           => $paged,
            );
            if(!empty($current_term)) $news_param['tax_query'] = array(array('taxonomy' => 'newscat','field' => 'slug','terms' => $current_term));
            $news_wp_query->query($news_param);
            if($news_wp_query->have_posts()) {
        ?>
        <ul class="news-post">
          <?php
            while($news_wp_query->have_posts()) : $news_wp_query->the_post();
            $news_ID      = $post->ID;
            $title        = get_the_title();
            $link         = get_the_permalink();
            $thumbimage   = get_the_post_thumbnail_url();
            $news_cats    = get_the_terms($news_ID,'newscat');
            if(!empty($thumbimage)) {
              $thumb = $thumbimage;
            } else {
              $thumb = get_first_image($post->post_content);
            }
          ?>
            <li class="news-item">
              <a href="<?php echo $link; ?>" class="post-link">
                <div class="post-thumb">
                  <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" class="n-img01" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
                </div>
                <div class="post-ctn">
                  <p class="post-ttl"><?php echo $title; ?></p>
                  <p class="infor-date"><?php the_time('d/m/Y');?></p>
                </div>
              </a>
            </li>
          <?php endwhile; ?>
        </ul>
        <?php if(function_exists('wp_pagenavi')) { ?>
          <div class="c-pagebtn">
            <?php wp_pagenavi(array('query' => $news_wp_query)); ?>
          </div>
        <?php } ?>
        <?php } else { ?>
          <p class="comming">Nội dung đang cập nhật</p>
        <?php } ?>
        <?php wp_reset_postdata(); ?>
      </div>
    </div>

  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
</body>

</html>