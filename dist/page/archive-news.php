<?php
$thisPageName = 'news';
include_once(dirname(__DIR__) . '/app_config.php');
include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/news.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="news" class="news">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box">
        <div class="box-bg">
          <img src="<?php echo createSVG(1440,296); ?>" data-src="<?php echo APP_ASSETS ?>img/news/mv.jpg" alt="" width="1440" height="296" rel="js-lazy" class="pc">
          <img src="<?php echo createSVG(375,220); ?>" data-src="<?php echo APP_ASSETS ?>img/news/mv-sp.jpg" alt="" width="375" height="220" rel="js-lazy" class="sp">
        </div>
        <h2 class="box-ttl">お知らせ</h2>
        <div class="box-decor"></div>
      </div>
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">TOP</a>
          </li>
          <li class="item">お知らせ</li>
        </ul>
      </div>
    </div>

    <div class="sec-news">
      <div class="n-wcm01">
        <div class="news-decor pc">
          <img src="<?php echo createSVG(1451,786); ?>" data-src="<?php echo APP_ASSETS ?>img/news/news-decor.png" alt="" width="1451" height="786" rel="js-lazy">
        </div>
        <ul class="c-cate">
          <li class="cate-item">
            <a href="<?php echo APP_URL ?>news/" class="cate-link active">
              <span class="txt">全て</span>
            </a>
          </li>
          <li class="cate-item">
            <a href="" class="cate-link">
              <span class="txt">ニュース</span>
            </a>
          </li>
          <li class="cate-item">
            <a href="" class="cate-link">
              <span class="txt">イベント</span>
            </a>
          </li>
          <li class="cate-item">
            <a href="" class="cate-link">
              <span class="txt">レシピ</span>
            </a>
          </li>
        </ul>

        <ul class="news-post">
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news01.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news02.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news03.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news04.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news05.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news02.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news06.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news02.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news02.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news02.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news02.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>
          <li class="news-item">
            <a href="" class="post-link">
              <div class="post-thumb">
                <img src="<?php echo createSVG(370,240); ?>" data-src="<?php echo APP_ASSETS ?>img/news/cms/news02.jpg" class="n-img01" alt="" width="370" height="240" rel="js-lazy">
              </div>
              <div class="post-ctn">
                <div class="post-infor">
                  <p class="infor-cate">
                    <span class="item">ダミー</span>
                  </p>
                  <p class="infor-date">2024.00.00</p>
                </div>
                <p class="post-ttl">〇〇〇〇〇〇〇〇〇〇〇〇〇〇新発売のお知らせ </p>
              </div>
            </a>
          </li>

        </ul>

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

      </div>
    </div>

  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
</body>

</html>