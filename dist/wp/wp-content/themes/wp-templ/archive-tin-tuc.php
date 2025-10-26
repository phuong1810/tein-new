<?php
if(session_id() == '') {
  session_start();
}
if (!empty($_SESSION['cate_refer'])) {
  unset($_SESSION['cate_refer']);
}
$current_term = get_term_by('slug', get_query_var('term'), get_query_var('taxonomy'));

include_once(dirname(__DIR__) . '/../../../app_config.php');
$thisPageName = 'tin-tuc';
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
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/tin-tuc.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="tin-tuc" class="tin-tuc">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box">
        <div class="box-bg">
          <img src="<?php echo createSVG(1440,198); ?>" data-src="<?php echo APP_ASSETS ?>img/common/mv.jpg" alt="Tin tức" width="1440" height="198" rel="js-lazy" >
        </div>
        <?php if(!empty($current_term)) { ?>
          <h1 class="box-ttl"><?php echo urldecode($current_term->name) ?></h1>
        <?php } else { ?>
          <h1 class="box-ttl">Tin tức</h1>
        <?php } ?>

      </div>
    </div>
    <?php if(empty($current_term)){
      $posts_per_page = 12;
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
        );

      $news_wp_query->query($news_param);
      if($news_wp_query->have_posts()) {
    ?>
      <div class="sec-news-category pc">
        <div class="inner">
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
      <div class="line pc"></div>
      <div class="sec-news02 pc">
        <div class="inner_1055">
          <ul class="news-post">
            <?php
              $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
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
              if($i > 6){
            ?>
              <li class="news-item">
                <a href="<?php echo $link; ?>" class="post-link">
                  <div class="post-thumb">
                    <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
                  </div>
                  <div class="post-ctn">
                    <p class="post-ttl"><?php echo $title; ?></p>
                    <p class="infor-date"><?php the_time('d/m/Y');?></p>
                  </div>
                </a>
              </li>
              <?php } ?>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>
      <div class="btn-dmnews pc"><a href="<?php echo APP_URL ?>danh-muc-tin-tuc/tein-va-the-gioi-o-to/">Xem thêm</a></div>
      <div class="line pc"></div>

    <?php } ?>
    <?php wp_reset_postdata(); ?>
    <?php
      $posts_per_page = 10;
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
      );

      $news_wp_query->query($news_param);
      if($news_wp_query->have_posts()) {
    ?>
    <div class="sec-news-category-02 pc">
      <div class="inner">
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
        <div class="box-category-lst02 pc">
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
        <div class="line"></div>
        <div class="sec-news02 pc">
          <div class="inner_1055">
            <ul class="news-post">
              <?php
                $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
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
                if($i > 4){
              ?>
                <li class="news-item">
                  <a href="<?php echo $link; ?>" class="post-link">
                    <div class="post-thumb">
                      <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
                    </div>
                    <div class="post-ctn">
                      <p class="post-ttl"><?php echo $title; ?></p>
                      <p class="infor-date"><?php the_time('d/m/Y');?></p>
                    </div>
                  </a>
                </li>
                <?php } ?>
              <?php endwhile; ?>
            </ul>
          </div>
        </div>
        <div class="btn-dmnews"><a href="<?php echo APP_URL ?>danh-muc-tin-tuc/theo-dong-su-kien/">Xem thêm</a></div>
      </div>
    </div>
    <?php } ?>
    <?php wp_reset_postdata(); ?>

                  <!-- SP -->

      <?php
        $posts_per_page = 12;
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $news_wp_query2 = new WP_Query();
        $news_param = array(
          'post_type'       => 'tin-tuc',
          'posts_per_page'  => $posts_per_page,
          'orderby'         => 'date',
          'order'           => 'DESC',
          'paged'           => $paged,
        );
        $news_wp_query2->query($news_param);
        if($news_wp_query2->have_posts()) {
      ?>
      <div class="sec-news02 sp">
        <div class="inner_1055">
          <ul class="news-post">
            <?php
              while($news_wp_query2->have_posts()) : $news_wp_query2->the_post();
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
                    <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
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
            <?php wp_pagenavi(array('query' => $news_wp_query2)); ?>
          </div>
        <?php } ?>
        </div>
      </div>
      <?php } ?>
      <?php wp_reset_postdata(); ?>

    <?php } else { ?>
    <?php if($curr_term_slug=='tein-va-the-gioi-o-to') {
      $posts_per_page = 12;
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
            'terms'    => $curr_term_slug,
          ),
        ),
      );

      $news_wp_query->query($news_param);
      if($news_wp_query->have_posts()) {
    ?>
      <div class="sec-news-category pc">
        <div class="inner">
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
      <div class="line pc"></div>
      <div class="sec-news02 pc">
        <div class="inner_1055">
          <ul class="news-post">
            <?php
              $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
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
              if($i > 6){
            ?>
              <li class="news-item">
                <a href="<?php echo $link; ?>" class="post-link">
                  <div class="post-thumb">
                    <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
                  </div>
                  <div class="post-ctn">
                    <p class="post-ttl"><?php echo $title; ?></p>
                    <p class="infor-date"><?php the_time('d/m/Y');?></p>
                  </div>
                </a>
              </li>
              <?php } ?>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>
      <?php if(function_exists('wp_pagenavi')) { ?>
          <div class="c-pagebtn pc">
            <?php wp_pagenavi(array('query' => $news_wp_query)); ?>
          </div>
        <?php } ?>
        <?php } else { ?>
          <p class="comming">Nội dung đang cập nhật</p>
        <?php } ?>
        <?php wp_reset_postdata(); ?>
        <?php
        $posts_per_page = 12;
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $news_wp_query2 = new WP_Query();
        $news_param = array(
          'post_type'       => 'tin-tuc',
          'posts_per_page'  => $posts_per_page,
          'orderby'         => 'date',
          'order'           => 'DESC',
          'paged'           => $paged,
        );
        if(!empty($current_term)) $news_param['tax_query'] = array(array('taxonomy' => 'tintuccat','field' => 'slug','terms' => $current_term));
        $news_wp_query2->query($news_param);
        if($news_wp_query2->have_posts()) {
      ?>
      <div class="sec-news02 sp">
        <div class="inner_1055">
          <ul class="news-post">
            <?php
              while($news_wp_query2->have_posts()) : $news_wp_query2->the_post();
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
                    <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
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
            <?php wp_pagenavi(array('query' => $news_wp_query2)); ?>
          </div>
        <?php } ?>
        </div>
      </div>
      <?php } ?>
      <?php wp_reset_postdata(); ?>
    <?php } else if($curr_term_slug=='theo-dong-su-kien') { ?>
      <?php
      $posts_per_page = 10;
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
            'terms'    => $curr_term_slug,
          ),
        ),
      );

      $news_wp_query->query($news_param);
      if($news_wp_query->have_posts()) {
    ?>
    <div class="sec-news-category-02 pc">
      <div class="inner">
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
        <div class="line"></div>
        <div class="sec-news02">
          <div class="inner_1055">
            <ul class="news-post">
              <?php
                $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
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
                if($i > 4){
              ?>
                <li class="news-item">
                  <a href="<?php echo $link; ?>" class="post-link">
                    <div class="post-thumb">
                      <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
                    </div>
                    <div class="post-ctn">
                      <p class="post-ttl"><?php echo $title; ?></p>
                      <p class="infor-date"><?php the_time('d/m/Y');?></p>
                    </div>
                  </a>
                </li>
                <?php } ?>
              <?php endwhile; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <?php if(function_exists('wp_pagenavi')) { ?>
          <div class="c-pagebtn pc">
        <?php wp_pagenavi(array('query' => $news_wp_query)); ?>
      </div>
    <?php } ?>
    <?php } else { ?>
      <p class="comming">Nội dung đang cập nhật</p>
    <?php } ?>
    <?php wp_reset_postdata(); ?>
    <?php
        $posts_per_page = 12;
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $news_wp_query2 = new WP_Query();
        $news_param = array(
          'post_type'       => 'tin-tuc',
          'posts_per_page'  => $posts_per_page,
          'orderby'         => 'date',
          'order'           => 'DESC',
          'paged'           => $paged,
        );
        if(!empty($current_term)) $news_param['tax_query'] = array(array('taxonomy' => 'tintuccat','field' => 'slug','terms' => $current_term));
        $news_wp_query2->query($news_param);
        if($news_wp_query2->have_posts()) {
      ?>
      <div class="sec-news02 sp">
        <div class="inner_1055">
          <ul class="news-post">
            <?php
              while($news_wp_query2->have_posts()) : $news_wp_query2->the_post();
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
                    <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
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
            <?php wp_pagenavi(array('query' => $news_wp_query2)); ?>
          </div>
        <?php } ?>
        </div>
      </div>
      <?php } ?>
      <?php wp_reset_postdata(); ?>
    <?php } else { ?>
    <div class="sec-news">
      <div class="inner_1055">
        <?php
          $posts_per_page = 12;
          $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
          $news_wp_query = new WP_Query();
          $news_param = array(
            'post_type'       => 'tin-tuc',
            'posts_per_page'  => $posts_per_page,
            'orderby'         => 'date',
            'order'           => 'DESC',
            'paged'           => $paged,
            );
            if(!empty($current_term)) $news_param['tax_query'] = array(array('taxonomy' => 'tintuccat','field' => 'slug','terms' => $current_term));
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
                  <img class="p-img" src="<?php echo createSVG(325,206); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="325" height="206" rel="js-lazy">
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
    <?php } } ?>
  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
</body>

</html>