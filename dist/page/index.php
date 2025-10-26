<?php
$thisPageName = 'page';
include_once(dirname(__DIR__) . '/app_config.php');
include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/swiper-bundle.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/page.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="page" class="page">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box">
        <div class="box-bg">
          <img src="<?php echo createSVG(1440,296); ?>" data-src="<?php echo APP_ASSETS ?>img/story/mv.jpg" alt="" width="1440" height="296" rel="js-lazy" class="pc">
          <img src="<?php echo createSVG(375,220); ?>" data-src="<?php echo APP_ASSETS ?>img/story/mv-sp.jpg" alt="" width="375" height="220" rel="js-lazy" class="sp">
        </div>
        <h2 class="box-ttl">会社案内</h2>
        <div class="box-decor"></div>
      </div>
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">TOP</a>
          </li>
          <li class="item">会社案内</li>
        </ul>
      </div>
    </div>
    <div style="max-width: 1000px; margin: 0 auto;padding: 0 20px;">
      <h3 style="color: green;
      font-size: 23px;
      font-weight: bold;
      margin: 20px 0;">Font trên web</h3>
      <div>
        $zen: "Zen Kaku Gothic Antique", serif;<br>
        $space: "Space Grotesk", serif;<br>
        $noto: "Noto Sans JP", sans-serif;<br>

        @mixin ffSp {
          font-family: $space;
        }<br>

        @mixin ffZen {
          font-family: $zen;
        }<br>

        @mixin ffNoto {
          font-family: $noto;
        }
      </div>
      <p class="p-page">↑ c-arrow</p>
      <div class="c-box-arrow">
        <span class="c-arrow c-arrow-left"></span>
        <span class="c-arrow c-arrow-right"></span>
      </div>
      <p class="p-page">↑ c-arrow white</p>
      <div class="c-box-arrow" style="background: #000;max-width: 125px;padding: 10px;margin: 20px 0;">
        <span class="c-arrow arrow-white c-arrow-left"></span>
        <span class="c-arrow arrow-white c-arrow-right"></span>
      </div>
      <p class="p-page">↑ c-arrow02</p>
      <div class="c-arrow02"><i class="arr"></i></div>
      <p class="p-page">↑ c-btn01</p>

      <div class="c-btn01">
        <a><span>会社案内</span><i class="arr"></i></a>
      </div>
      <p class="p-page">↑ c-btn01 c-btn01--center</p>
      <div class="c-btn01 c-btn01--center">
        <a><span>会社案内</span><i class="arr"></i></a>
      </div>
      <p class="p-page">↑ c-btn01--red</p>
      <div class="c-btn01--red">
        <a><i class="arr"></i><span>Top</span></a>
      </div>
      <p class="p-page">↑ c-btn01--gray</p>
      <div class="c-btn01--gray">
        <a><i class="arr"></i><span>会社案内</span></a>
      </div>
      <p class="p-page">↑ c-ttl01</p>
      <div class="c-ttl01">
        <div class="ttl-en">OUR STORY</div>
        <div class="ttl-jp">Japan Qualityをベトナムから世界へ</div>
      </div>
      <p class="p-page">↑ c-ttl01--center</p>
      <div class="c-ttl01 c-ttl01--center">
        <div class="ttl-en">OUR STORY</div>
        <div class="ttl-jp">Japan Qualityをベトナムから世界へ</div>
      </div>
      <p class="p-page">↑ c-pagebtn</p>
      <div class="c-pagebtn">
        <?php /* wp_pagenavi(array('query' => $query_column)); */?>
        <div class="wp-pagenavi">
          <span class="pages">Page 3 of 22</span>
          <a class="first" href="">First</a>
          <!-- <a class="previouspostslink" rel="prev" href=""></a> -->
          <span aria-current="page" class="current">1</span>
          <a class="page larger" title="Page 2" href="">2</a>
          <a class="page larger" title="Page 3" href="">3</a>
          <!-- <a class="page larger" title="Page 4" href="">4</a>
          <a class="page larger" title="Page 5" href="">5</a>
          <span class="extend">…</span>
          <a class="page larger" title="Page 14" href="">14</a> -->
          <a class="nextpostslink" rel="next" href=""></a>
          <a class="last" href="">Last</a>
        </div>
      </div>
      <p class="p-page">↑ c-share</p>
      <div class="c-share">
        <p class="share-ttl">Share</p>
        <ul class="share-btn">
          <li class="share-item">
            <a href="" class="share-link">
              <img src="<?php echo createSVG(32,32); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/share01.png" alt="facebook" width="32" height="32" rel="js-lazy">
            </a>
          </li>
          <li class="share-item">
            <a href="" class="share-link">
              <img src="<?php echo createSVG(32,32); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/share02.png" alt="Instagram" width="32" height="32" rel="js-lazy">
            </a>
          </li>
          <li class="share-item">
            <a href="" class="share-link">
              <img src="<?php echo createSVG(32,32); ?>" data-src="<?php echo APP_ASSETS ?>img/single-products/share03.png" alt="Zalo" width="32" height="786" rel="js-lazy">
            </a>
          </li>
        </ul>
      </div>
      <p class="p-page">↑ c-cate</p>
      <ul class="c-cate">
        <li class="cate-item">
          <a href="<?php echo APP_URL ?>products/" class="cate-link active">
            <span class="txt">全て</span>
          </a>
        </li>
        <li class="cate-item">
          <a href="" class="cate-link">
            <span class="txt">自社製品</span>
          </a>
        </li>
        <li class="cate-item">
          <a href="" class="cate-link">
            <span class="txt">取扱品</span>
          </a>
        </li>
      </ul>

      <p class="p-page">↑ product-item</p>
      <div class="product-item swiper-slide" style="max-width: 270px;">
        <a href="" class="post-link post-link-sp">
          <div class="post-thumb">
            <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products02.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
          </div>
          <p class="post-ttl post-ttl-sp">餅巾着</p>
        </a>
      </div>
      <p class="p-page">↑ slide-products-common</p>
      <div class="slide-products-common">
        <div class="c-box-arrow">
          <div class="productsslide-btnnext c-arrow c-arrow-left"></div>
          <div class="productsslide-btnprev c-arrow c-arrow-right"></div>
        </div>
        <div class="product-slide js-c-product">
          <ul class="swiper-wrapper">
            <!-- Slides -->
            <li class="product-item swiper-slide">
              <a href="" class="post-link post-link-sp">
                <div class="post-thumb">
                  <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products01.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                </div>
                <p class="post-ttl post-ttl-sp">餅巾着</p>
              </a>
            </li>
            <li class="product-item swiper-slide">
              <a href="" class="post-link post-link-sp">
                <div class="post-thumb">
                  <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products02.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                </div>
                <p class="post-ttl post-ttl-sp">弁当箱</p>
              </a>
            </li>
            <li class="product-item swiper-slide">
              <a href="" class="post-link post-link-sp">
                <div class="post-thumb">
                  <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products03.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                </div>
                <p class="post-ttl post-ttl-sp">カニカマ</p>
              </a>
            </li>
            <li class="product-item swiper-slide">
              <a href="" class="post-link post-link-sp">
                <div class="post-thumb">
                  <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products06.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                </div>
                <p class="post-ttl post-ttl-sp">おしぼり</p>
              </a>
            </li>
            <li class="product-item swiper-slide">
              <a href="" class="post-link post-link-sp">
                <div class="post-thumb">
                  <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products05.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                </div>
                <p class="post-ttl post-ttl-sp">湯のみ</p>
              </a>
            </li>
            <li class="product-item swiper-slide">
              <a href="" class="post-link post-link-sp">
                <div class="post-thumb">
                  <img src="<?php echo createSVG(230,257); ?>" data-src="<?php echo APP_ASSETS ?>img/products/cms/products04.png" class="p-img01" alt="" width="230" height="257" rel="js-lazy">
                </div>
                <p class="post-ttl post-ttl-sp">おから</p>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <p class="p-page">↑ c-sec-recipes</p>
      <div class="c-sec-recipes">
        <div class="inner_1170">
          <div class="c-ttl01 c-ttl01--center">
            <div class="ttl-en">RECIPES</div>
            <div class="ttl-jp">アレンジレシピ</div>
          </div>
          <div class="box-recipes">
            <div class="item-recipes">
              <a href="" class="recipes-link">
                <div class="recipes-thumb">
                  <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/top/img-recipes01.jpg" class="p-img01" alt="" width="270" height="270" rel="js-lazy">
                </div>
                <p class="recipes-date">2024.00.00</p>
                <p class="recipes-ttl">(仮) 牛丸れんこん煮</p>
              </a>
            </div>
            <div class="item-recipes">
              <a href="" class="recipes-link">
                <div class="recipes-thumb">
                  <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/top/img-recipes02.jpg" class="p-img01" alt="" width="270" height="270" rel="js-lazy">
                </div>
                <p class="recipes-date">2024.00.00</p>
                <p class="recipes-ttl">(仮) 牛丸れんこん煮</p>
              </a>
            </div>
            <div class="item-recipes">
              <a href="" class="recipes-link">
                <div class="recipes-thumb">
                  <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/top/img-recipes03.jpg" class="p-img01" alt="" width="270" height="270" rel="js-lazy">
                </div>
                <p class="recipes-date">2024.00.00</p>
                <p class="recipes-ttl">(仮) 牛丸れんこん煮</p>
              </a>
            </div>
            <div class="item-recipes">
              <a href="" class="recipes-link">
                <div class="recipes-thumb">
                  <img src="<?php echo createSVG(270,270); ?>" data-src="<?php echo APP_ASSETS ?>img/top/img-recipes04.jpg" class="p-img01" alt="" width="270" height="270" rel="js-lazy">
                </div>
                <p class="recipes-date">2024.00.00</p>
                <p class="recipes-ttl">(仮) 牛丸れんこん煮</p>
              </a>
            </div>
          </div>
        </div>
      </div>
      <p class="p-page">↑ item-news</p>
      <div class="item-news">
        <a href="" class="news-link">
          <div class="news-thumb">
            <img src="<?php echo createSVG(270,150); ?>" data-src="<?php echo APP_ASSETS ?>img/top/img-news01.jpg" class="p-img01" alt="" width="270" height="150" rel="js-lazy">
          </div>
          <div class="news-info">
            <div class="box-tag"><p class="tag"><span>ダミー</span></p><p class="news-date">2024.00.00</p></div>
            <div class="news-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ</div><div class="c-arrow02"><i class="arr"></i></div>
          </div>

        </a>
      </div>

      <p class="p-page">↑ sec-related</p>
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
              <div class="related-btnnext c-arrow c-arrow-left"></div>
              <div class="related-btnprev c-arrow c-arrow-right"></div>
            </div>
          </div>
        </div>
      </div>

    </div>
    <p class="p-page" style="max-width: 1000px; margin: 0 auto;padding: 20px;">↑ c-top-business</p>
    <div class="c-top-business">
      <div class="inner_1170">
        <div class="d-flex">
          <div class="c-top-business-left">
            <h2 class="c-top-business-ttl">
              ベトナムから世界、<br>
              世界からベトナムへ
            </h2>
            <div class="c-top-business-txt">
            グローバルなビジネスネットワークを活かし、<br class="sp">ベトナムの食品・食品添加物を世界へ、世界の食品・食品添加物をベトナムへ届けます。
            </div>
          </div>
          <div class="c-top-business-right">
            <div class="img-thumb">
              <img src="<?php echo createSVG(600,420); ?>" data-src="<?php echo APP_ASSETS ?>img/business/trade/img-business01.jpg" alt="商社事業コンセプト" width="600" height="420" rel="js-lazy">
            </div>
          </div>
        </div>
      </div>
    </div>
    <div style="max-width: 1000px; margin: 0 auto;padding: 0 20px;">
      <p class="p-page">↑ c-strengths</p>
    </div>
    <div class="c-strengths">
      <div class="inner_1170">
        <h2 class="c-ttl-strengths">3つの強み</h2>
        <div class="lst-strengths">
          <div class="item-strengths">
            <div class="img-strengths">
              <img src="<?php echo createSVG(370,270); ?>" data-src="<?php echo APP_ASSETS ?>img/business/trade/img-business02.jpg" alt="世界に広がるビジネスネットワーク" width="370" height="270" rel="js-lazy">
            </div>
            <h3 class="ttl-strengths">世界に広がる<br>
            ビジネスネットワーク</h3>
            <div class="txt-strengths">
            ベトナムを拠点にASEANや欧米にも食品を供給します。現地の市場ニーズに対応しつつ、グローバルなサプライチェーンを活用して効率的な取引を実現しています​。
            </div>
          </div>
          <div class="item-strengths">
            <div class="img-strengths">
              <img src="<?php echo createSVG(370,270); ?>" data-src="<?php echo APP_ASSETS ?>img/business/trade/img-business03.jpg" alt="多様な商品ラインナップ" width="370" height="270" rel="js-lazy">
            </div>
            <h3 class="ttl-strengths">多様な商品ラインナップ</h3>
            <div class="txt-strengths">
            冷凍野菜や魚・水産加工食品、食用油・調味料、食品添加物など、多様な商品を展開。さまざまな業界のニーズに応えることが可能です。
            </div>
          </div>
          <div class="item-strengths">
            <div class="img-strengths">
              <img src="<?php echo createSVG(370,270); ?>" data-src="<?php echo APP_ASSETS ?>img/business/trade/img-business04.jpg" alt="きめ細かな顧客対応" width="370" height="270" rel="js-lazy">
            </div>
            <h3 class="ttl-strengths">きめ細かな顧客対応</h3>
            <div class="txt-strengths">
            長年の貿易経験とベトナム現地に駐在している日本人及びローカルスタッフで、お客様の細かなご要望に丁寧に対応致します。
            </div>
          </div>
        </div>
      </div>
    </div>

  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
  <script src="<?php echo APP_ASSETS ?>js/lib/jquery.matchHeight.min.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/lib/swiper-bundle.min.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/page/top.min.js?v=<?php echo APP_VER ?>"></script>
  <script>
    $('.item-strengths .ttl-strengths').matchHeight();
    function relatedSlide() {
      if ($(".js-relatedslide").length) {
        var swiper = new Swiper(".js-relatedslide", {
          draggable: true,
          breakpoints: {
            0: {
              slidesPerView: 2,
              spaceBetween: 17,
            },
            767: {
              slidesPerView: 2,
              spaceBetween: 17,
            },
            768: {
              slidesPerView: 4,
              spaceBetween: 30,
            },
          },
          navigation: {
            nextEl: ".related-btnprev",
            prevEl: ".related-btnnext",
          },
        });
      }
    }
    relatedSlide();
  </script>
  <style>
    #wrap {
      padding-bottom: 100px;
    }
    .p-page {
      color: red;
      font-size: 18px;
      margin: 20px 0;
    }
  </style>
</body>

</html>