<?php
$thisPageName = 'single-products';
include_once(dirname(__DIR__) . '/app_config.php');
include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/swiper-bundle.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/single-products.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="single-products" class="single-products">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="sec-breadcrumb">
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">TOP</a>
          </li>
          <li class="item">
            <a href="<?php echo APP_URL ?>products/" class="link">製品紹介</a>
          </li>
          <li class="item">餅巾着</li>
        </ul>
      </div>
    </div>

    <div class="sec-products">
      <div class="p-wcm01">
        <div class="products-wrap">
          <div class="products-wrap__thumb">
            <ul class="thumb-main">
              <li class="thumb-main__item thumb1 is-active">
                <img src="<?php echo createSVG(600,428); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb01.jpg" class="p-img01" alt="" width="600" height="428" rel="js-lazy">
              </li>
              <li class="thumb-main__item thumb2">
                <img src="<?php echo createSVG(600,428); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb02.jpg" class="p-img01" alt="" width="600" height="428" rel="js-lazy">
              </li>
              <li class="thumb-main__item thumb3">
                <img src="<?php echo createSVG(600,428); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb03.jpg" class="p-img01" alt="" width="600" height="428" rel="js-lazy">
              </li>
              <li class="thumb-main__item thumb4">
                <img src="<?php echo createSVG(600,428); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb04.jpg" class="p-img01" alt="" width="600" height="428" rel="js-lazy">
              </li>
              <li class="thumb-main__item thumb5">
                <img src="<?php echo createSVG(600,428); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb04.jpg" class="p-img01" alt="" width="600" height="428" rel="js-lazy">
              </li>
            </ul>
            <!-- Slider main container -->
            <div class="thumb-slidewrap">
              <div class="thumb-slide js-productsslide">
                <!-- Additional required wrapper -->
                <ul class="swiper-wrapper">
                  <!-- Slides -->
                  <li class="swiper-slide js-showthumb" data-thumb="thumb1">
                    <img src="<?php echo createSVG(162,161); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb01.jpg" class="p-img01" alt="" width="162" height="161" rel="js-lazy">
                  </li>
                  <li class="swiper-slide js-showthumb" data-thumb="thumb2">
                    <img src="<?php echo createSVG(162,161); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb02.jpg" class="p-img01" alt="" width="162" height="161" rel="js-lazy">
                  </li>
                  <li class="swiper-slide js-showthumb" data-thumb="thumb3">
                    <img src="<?php echo createSVG(162,161); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb03.jpg" class="p-img01" alt="" width="162" height="161" rel="js-lazy">
                  </li>
                  <li class="swiper-slide js-showthumb" data-thumb="thumb4">
                    <img src="<?php echo createSVG(162,161); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb04.jpg" class="p-img01" alt="" width="162" height="161" rel="js-lazy">
                  </li>
                  <li class="swiper-slide js-showthumb" data-thumb="thumb5">
                    <img src="<?php echo createSVG(162,161); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/thumb04.jpg" class="p-img01" alt="" width="162" height="161" rel="js-lazy">
                  </li>
                </ul>
              </div>
              <div class="products-btnprev c-arrow c-arrow-left"></div>
              <div class="products-btnnext c-arrow c-arrow-right"></div>

              <div class="products-scrollbar"></div>
            </div>
          </div>
          <div class="products-wrap__info">
            <h2 class="products-ttl">餅巾着</h2>
            <div class="products-desc">
              <p class="txt">テキストが入りますテキストが入りますテキストが入りますテキストが入りますテキストが入りますテキストが入りますテキストが入りますテキストが入りますテキストが入ります</p>
            </div>
            <ul class="products-table">
              <li class="row">
                <div class="row-head">
                  <p class="txt">内容量</p>
                </div>
                <div class="row-ctn">
                  <p class="txt">20g品（40個入×8袋/ケース）<br>25g品（25個入×10袋/ケース）</p>
                </div>
              </li>
              <li class="row">
                <div class="row-head">
                  <p class="txt">産地</p>
                </div>
                <div class="row-ctn">
                  <p class="txt">ベトナム</p>
                </div>
              </li>
              <li class="row">
                <div class="row-head">
                  <p class="txt">使用方法</p>
                </div>
                <div class="row-ctn">
                  <p class="txt">お鍋などに入れて加熱処理してください。</p>
                </div>
              </li>
            </ul>
            <div class="c-share">
              <p class="share-ttl">Share</p>
              <ul class="share-btn">
                <li class="share-item">
                  <a href="" class="share-link">
                    <img src="<?php echo createSVG(32,32); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/share01.png" alt="" width="32" height="32" rel="js-lazy">
                  </a>
                </li>
                <!-- <li class="share-item">
                  <a href="" class="share-link">
                    <img src="<?php echo createSVG(32,32); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/share02.png" alt="" width="32" height="32" rel="js-lazy">
                  </a>
                </li> -->
                <li class="share-item">
                  <a href="" class="share-link">
                    <img src="<?php echo createSVG(32,32); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/share03.png" alt="" width="32" height="32" rel="js-lazy">
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sec-recipe">
      <div class="recipe-decor">
        <img src="<?php echo createSVG(1440,848); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/recipe-decor.png" class="pc" alt="" width="1440" height="848" rel="js-lazy">
        <img src="<?php echo createSVG(848,670); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/recipe-decor-sp.png" class="sp" alt="" width="848" height="670" rel="js-lazy">
      </div>
      <div class="p-wcm01">
        <h2 class="recipe-ttl">アレンジレシピ</h2>
        <ul class="recipe-post">
          <li class="recipe-item">
            <a href="" class="recipe-link">
              <div class="recipe-thumb">
                <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/recipe01.jpg" alt="" width="270" height="270" rel="js-lazy">
              </div>
              <div class="recipe-ctn">
                <p class="ctn-date">2024.00.00</p>
                <p class="ctn-ttl">(仮) 牛丸れんこん煮</p>
              </div>
            </a>
          </li>
          <li class="recipe-item">
            <a href="" class="recipe-link">
              <div class="recipe-thumb">
                <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/recipe02.jpg" alt="" width="270" height="270" rel="js-lazy">
              </div>
              <div class="recipe-ctn">
                <p class="ctn-date">2024.00.00</p>
                <p class="ctn-ttl">(仮) 牛丸れんこん煮</p>
              </div>
            </a>
          </li>
          <li class="recipe-item">
            <a href="" class="recipe-link">
              <div class="recipe-thumb">
                <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/recipe03.jpg" alt="" width="270" height="270" rel="js-lazy">
              </div>
              <div class="recipe-ctn">
                <p class="ctn-date">2024.00.00</p>
                <p class="ctn-ttl">(仮) 牛丸れんこん煮</p>
              </div>
            </a>
          </li>
          <li class="recipe-item">
            <a href="" class="recipe-link">
              <div class="recipe-thumb">
                <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/cms/recipe04.jpg" alt="" width="270" height="270" rel="js-lazy">
              </div>
              <div class="recipe-ctn">
                <p class="ctn-date">2024.00.00</p>
                <p class="ctn-ttl">(仮) 牛丸れんこん煮</p>
              </div>
            </a>
          </li>
        </ul>
        <div class="recipe-btn c-btn01 c-btn01--center">
          <a href=""><span>レシピ一覧</span><i class="arr"></i></a>
        </div>
      </div>
    </div>

    <div class="sec-related">
      <div class="p-wcm01">
        <h2 class="related-secttl">関連製品</h2>

        <div class="slide-ctn">
          <div class="related-swiper js-relatedslide">
            <ul class="swiper-wrapper">
              <li class="swiper-slide">
                <a href="" class="related-link">
                  <div class="related-thumb">
                    <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products03.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                  </div>
                  <p class="related-ttl">餅巾着</p>
                </a>
              </li>
              <li class="swiper-slide">
                <a href="" class="related-link">
                  <div class="related-thumb">
                    <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products04.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                  </div>
                  <p class="related-ttl">餅巾着</p>
                </a>
              </li>
              <li class="swiper-slide">
                <a href="" class="related-link">
                  <div class="related-thumb">
                    <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products05.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                  </div>
                  <p class="related-ttl">餅巾着</p>
                </a>
              </li>
              <li class="swiper-slide">
                <a href="" class="related-link">
                  <div class="related-thumb">
                    <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products06.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                  </div>
                  <p class="related-ttl">餅巾着</p>
                </a>
              </li>
              <li class="swiper-slide">
                <a href="" class="related-link">
                  <div class="related-thumb">
                    <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products01.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                  </div>
                  <p class="related-ttl">餅巾着</p>
                </a>
              </li>
            </ul>
          </div>
          <div class="wrap-btn">
            <div class="related-btnprev c-arrow c-arrow-left"></div>
            <div class="related-btnnext c-arrow c-arrow-right"></div>
          </div>
        </div>
      </div>
    </div>
  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
  <script src="<?php echo APP_ASSETS ?>js/lib/swiper-bundle.min.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/page/single-products.min.js?v=<?php echo APP_VER ?>"></script>
</body>

</html>