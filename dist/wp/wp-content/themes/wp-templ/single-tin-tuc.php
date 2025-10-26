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
            <a href="<?php echo APP_URL ?>tin-tuc/" class="link">Tin tức</a>
          </li>
          <li class="item"><?php echo $title_sg; ?></li>
        </ul>
      </div>
    </div>

    <div class="sec-news">
      <div class="n-wcm01">

        <div class="news-wrapctn">
          <div class="news-colctn">
            <div class="news-colctn--v2">
              <div class="news-infor">
                <h1 class="news-ttl"><?php echo $n_ttl; ?></h1>
                <p class="infor-date"><?php the_time('Y.m.d');?></p>
              </div>
              <div class="colctn-thumb">
                <img src="<?php echo createSVG(770,560); ?>" data-src="<?php echo $thumb;?>" class="n-img01" alt="<?php echo $n_ttl; ?>" width="770" height="560" rel="js-lazy">
              </div>
              <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="cms-content">
                  <?php the_content(); ?>
                </div>
              <?php endwhile; endif; ?>
            </div>
            <?php echo do_shortcode('[contact-form-7 id="e70279a" title="Form ý kiến"]'); ?>

            <?php
            $param_other = array(
              'post_type'       => 'tin-tuc',
              'posts_per_page'  => 3,
              'orderby'         => 'date',
              'order'           => 'DESC',
              'post__not_in'    => array( $post->ID ),
            );

            $query_other = new WP_Query($param_other);
            if($query_other->have_posts()) {
          ?>
          <div class="news-relative">
            <h4 class="relative-ttl"><span>BÀI VIẾT LIÊN QUAN</span></h4>
            <ul class="relative-lst">
              <?php
                while($query_other->have_posts()) : $query_other->the_post();
                  $other_ID           = $post->ID;
                  $title              = get_the_title();
                  $link               = get_the_permalink();
                  $thumbimage_other   = get_the_post_thumbnail_url();
                  $news_cats_other    = get_the_terms($other_ID,'newscat');
                  if(!empty($thumbimage_other)) {
                    $thumb_other = $thumbimage_other;
                  } else {
                    $thumb_other = get_first_image($post->post_content);
                  }

              ?>
              <li class="relative-item">
                <a href="<?php echo $link; ?>" class="relative-link">
                  <div class="relative-thumb">
                    <img src="<?php echo createSVG(128,100); ?>" data-src="<?php echo $thumb_other; ?>" class="n-img01" alt="" width="128" height="100" rel="js-lazy">
                  </div>
                  <div class="relative-ctn">
                    <p class="post-ttl"><?php echo $title; ?></p>
                  </div>
                </a>
              </li>
              <?php endwhile; ?>
            </ul>
          </div>
          <?php } ?>
          <?php wp_reset_postdata(); ?>


          </div>
          <?php
            $param_other = array(
              'post_type'       => 'tin-tuc',
              'posts_per_page'  => 5,
              'orderby'         => 'date',
              'order'           => 'DESC'
            );

            $query_other = new WP_Query($param_other);
            if($query_other->have_posts()) {
          ?>
          <div class="news-colpost pc">
            <div class="div-sticky">
              <h4 class="colpost-ttl"><span>BÀI VIẾT MỚI NHẤT</span></h4>
              <ul class="colpost-lst">
                <?php
                  while($query_other->have_posts()) : $query_other->the_post();
                    $other_ID           = $post->ID;
                    $title              = get_the_title();
                    $link               = get_the_permalink();
                    $thumbimage_other   = get_the_post_thumbnail_url();
                    $news_cats_other    = get_the_terms($other_ID,'newscat');
                    if(!empty($thumbimage_other)) {
                      $thumb_other = $thumbimage_other;
                    } else {
                      $thumb_other = get_first_image($post->post_content);
                    }

                ?>
                <li class="colpost-item">
                  <a href="<?php echo $link; ?>" class="colpost-link">
                    <div class="colpost-thumb">
                      <img src="<?php echo createSVG(128,100); ?>" data-src="<?php echo $thumb_other; ?>" class="n-img01" alt="" width="128" height="100" rel="js-lazy">
                    </div>
                    <div class="colpost-ctn">
                      <p class="post-ttl"><?php echo $title; ?></p>
                    </div>
                  </a>
                </li>
                <?php endwhile; ?>
              </ul>
            </div>
          </div>
          <?php } ?>
          <?php wp_reset_postdata(); ?>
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