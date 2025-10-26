<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header("Cache-control: public");
ob_start();

$thisPageName = 'newsSingle';


$n_ttl       = get_the_title();
$id_sg       = $post->ID;
$n_term      = get_the_terms($post->ID, 'tintuccat');
$products    = get_field('related_products',$id_sg);
$title_sg    = esc_html(strip_tags(stripslashes(preg_replace('/\r\n|\n|\r/','', get_the_title()))));
$mainimg     = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
if(!empty($mainimg)) {
  $ogimg = $mainimg[0];
  $thumb = $mainimg[0];
} else {
  $ogimg = get_first_image($post->post_content);
  $thumb = get_first_image($post->post_content);
}
include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/form.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/single-news.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="single-news" class="single-news page-form">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="sec-breadcrumb">
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">Trang chủ</a>
          </li>
          <li class="item">
            <a href="<?php echo APP_URL ?>chinh-sach/" class="link">Chính sách</a>
          </li>
          <li class="item"><?php echo $title_sg; ?></li>
        </ul>
      </div>
    </div>

    <div class="sec-news">
      <div class="n-wcm01">

        <div class="news-wrapctn">
          <div class="news-colctn" style="width: 100%;">
            <div class="news-colctn--v2">
              <div class="news-infor">
                <h1 class="news-ttl"><?php echo $n_ttl; ?></h1>
                <p class="infor-date"><?php the_time('Y.m.d');?></p>
              </div>
              <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="cms-content">
                  <?php the_content(); ?>
                </div>
              <?php endwhile; endif; ?>
            </div>
          </div>
        </div>

      </div>
    </div>
    <?php wp_reset_postdata(); ?>

  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
  <?php include(APP_PATH . 'libs/form-scripts.php'); ?>
  <script src="<?php echo APP_ASSETS ?>js/page/single-news.min.js?v=<?php echo APP_VER ?>"></script>
</body>

</html>