<?php
$thisPageName = 'gioi-thieu';
include_once(dirname(__DIR__) . '/app_config.php');
include(APP_PATH . 'libs/head.php');
?>

<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/gioi-thieu.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="gioi-thieu" class="gioi-thieu">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <?php
      $gr_about_tein = get_field('gr_about_tein', 'option');
      $noidung_bv = get_field('noidung_bv', 'option');
      $about_banner = get_field('banner', 'option');
      $about_banner_sp = get_field('banner_sp', 'option');
    ?>
    <div class="banner-top pc">
      <img src="<?php echo $about_banner['url']?>" alt="<?php echo $tencongty; ?>">
    </div>
    <div class="banner-top sp">
      <img src="<?php echo $about_banner_sp['url']?>" alt="<?php echo $tencongty; ?>">
    </div>
    <?php

    if( $gr_about_tein ) {
      $hinhanh = $gr_about_tein['hinhanh']['url'];
      $noidung = $gr_about_tein['noidung'];
      $name = $gr_about_tein['name'];
    ?>
    <div class="sec-01">
      <div class="inner_1196">
        <div class="sec-01-box">
          <div class="sec-01-left">
            <div class="sec-01-name"><?php echo $name; ?></div>
            <div class="sec-01-content"><?php echo $noidung; ?></div>
          </div>
          <div class="sec-01-right">
            <div class="sec-01-img">
              <img rel="js-lazy" src="<?php echo createSVG(333,377); ?>" data-src="<?php echo $hinhanh; ?>" alt="<?php echo $name?>" width="333" height="377">
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php } ?>
    <?php
    $gr_tein_nhat_ban = get_field('gr_tein_nhat_ban', 'option');
    if( $gr_tein_nhat_ban ) {
      $hinhanh = $gr_tein_nhat_ban['hinhanh']['url'];
      $noidung = $gr_tein_nhat_ban['noidung'];
      $name = $gr_tein_nhat_ban['name'];
      $sonam = $gr_tein_nhat_ban['sonam'];
    ?>
    <div class="sec-02">
      <div class="inner_1196">
        <div class="sec-02-box">
          <div class="sec-02-left">
            <div class="sec-ttl-name"><?php echo $name; ?></div>
            <div class="sec-02-content"><?php echo $noidung; ?></div>
            <div class="sec-02-sonam">
              <div class="sec-02-sonam-left"><?php echo $sonam;?></div>
              <div class="sec-02-sonam-right">
                <p>năm</p>
                <p>Hình thành và phát triển</p>
              </div>
            </div>
          </div>
          <div class="sec-02-right">
            <div class="sec-02-img">
              <img rel="js-lazy" src="<?php echo createSVG(573,323); ?>" data-src="<?php echo $hinhanh; ?>" alt="<?php echo $name?>" width="573" height="323">
            </div>
          </div>
        </div>
        <div class="line"></div>
      </div>
    </div>

    <?php } ?>

    <?php
    $gr_tein_viet_nam = get_field('gr_tein_viet_nam', 'option');
    if( $gr_tein_viet_nam ) {
      $name_sumenh = $gr_tein_viet_nam['name_sumenh'];
      $noidung_sumenh = $gr_tein_viet_nam['noidung_sumenh'];
      $hinhanh_sumenh = $gr_tein_viet_nam['hinhanh_sumenh']['url'];

    ?>
    <div class="sec-03">
      <div class="inner_1196">
        <div class="sec-03-box">
          <div class="sec-ttl-name">TEIN VIỆT NAM</div>
          <div class="sec-ttl-name2"><?php echo $name_sumenh; ?></div>
          <div class="sec-about-content"><?php echo $noidung_sumenh; ?></div>
          <div class="sec-03-img">
            <img rel="js-lazy" src="<?php echo createSVG(1440,363); ?>" data-src="<?php echo $hinhanh_sumenh; ?>" alt="<?php echo $name_sumenh?>" width="1440" height="363">
          </div>
        </div>
        <div class="line"></div>
      </div>
    </div>

    <?php
      $name_tamnhin = $gr_tein_viet_nam['name_tamnhin'];
      $noidung_tamnhin = $gr_tein_viet_nam['noidung_tamnhin'];
      $re_tamnhin = $gr_tein_viet_nam['re_tamnhin'];
    ?>
    <div class="sec-04">
      <div class="inner_1196">
        <div class="sec-04-box">
          <div class="sec-ttl-name2"><?php echo $name_tamnhin; ?></div>
          <div class="sec-about-content"><?php echo $noidung_tamnhin; ?></div>
          <div class="scroll-about">
            <div class="sec-04-lst">
              <?php foreach($re_tamnhin as $v) {
                $nam_tamnhin = $v['nam_tamnhin'];
                $noidung_tamnhin2 = $v['noidung_tamnhin2'];
              ?>
                <div class="sec-04-lst-item">
                  <div class="years">
                    <div class="years-name">
                      <?php echo $nam_tamnhin; ?>
                    </div>
                  </div>
                  <div class="years-content">
                    <div class="years-info">
                      <?php echo $noidung_tamnhin2; ?>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
      $name_giatri = $gr_tein_viet_nam['name_giatri'];
      $re_giatri = $gr_tein_viet_nam['re_giatri'];
    ?>
    <div class="sec-05">
      <div class="inner_1196">
        <div class="sec-05-box">
        <div class="sec-05-left">
        <div class="sec-ttl-name2"><?php echo $name_giatri; ?></div>
        </div>
        <div class="sec-05-right">
          <div calss="sec-05-lst">
            <?php foreach($re_giatri as $v) {
              $name_giatri = $v['name_giatri'];
              $noidung_giatri = $v['noidung_giatri'];
            ?>
              <div class="lst-05-item">
                <div class="name"><?php echo $name_giatri;?></div>
                <div class="content"><?php echo $noidung_giatri;?></div>
              </div>
            <?php } ?>
          </div>
        </div>
        </div>
        <div class="line"></div>
      </div>
    </div>
    <?php
      $img_chutich = $gr_tein_viet_nam['img_chutich']['url'];
      $noidung_chutich = $gr_tein_viet_nam['noidung_chutich'];
      $re_banlanhdao = $gr_tein_viet_nam['re_banlanhdao'];
    ?>
    <div class="sec-06">
      <div class="inner_1196">
        <div class="sec-ttl-name">BAN LÃNH ĐẠO</div>
        <div class="box-chutich">
          <div class="box-chutich-left">
            <img rel="js-lazy" src="<?php echo createSVG(358,357); ?>" data-src="<?php echo $img_chutich; ?>" alt="<?php echo $name?>" width="358" height="357">
          </div>
          <div class="box-chutich-right">
            <div class="tag">Chủ tịch</div>
            <div class="content">
              <?php echo $noidung_chutich; ?>
            </div>
          </div>
        </div>
        <div class="box-lanhdao">
          <?php foreach($re_banlanhdao as $v) {
            $name_banlanhdao = $v['name_banlanhdao'];
            $mota_banlanhdao = $v['mota_banlanhdao'];
            $img_banlanhdao = $v['img_banlanhdao']['url'];
          ?>
          <div class="lanhdao-item">
            <div class="lanhdao-item-box">
              <div class="lanhdao-img">
                <img rel="js-lazy" src="<?php echo createSVG(247,247); ?>" data-src="<?php echo $img_banlanhdao; ?>" alt="<?php echo $name?>" width="247" height="247">
              </div>
              <div class="lanhdao-mota"><?php echo $mota_banlanhdao; ?></div>
              <div class="lanhdao-name"><?php echo $name_banlanhdao; ?></div>

            </div>
          </div>
          <?php } ?>
        </div>
        <div class="line"></div>
      </div>
    </div>
    <?php
      $re_phongban = $gr_tein_viet_nam['re_phongban'];
    ?>
    <div class="sec-07">
      <div class="inner_1196">
        <div class="sec-ttl-name">​CÁC PHÒNG BAN</div>
        <div class="sec07-lst">
          <?php foreach($re_phongban as $v) {
          $name_phongban = $v['name_phongban'];
          $noidung_phongban = $v['noidung_phongban'];
          $img_phongban = $v['img_phongban']['url'];
          ?>
            <div class="phongban-lst-item">
              <div class="phongban-img">
                <img rel="js-lazy" src="<?php echo createSVG(550,400); ?>" data-src="<?php echo $img_phongban; ?>" alt="<?php echo $name?>" width="550" height="400">
              </div>
              <div class="phongban-info">
                <div class="phongban-name"><?php echo $name_phongban; ?></div>
                <div class="phongban-content"><?php echo $noidung_phongban; ?></div>
              </div>
            </div>
          <?php } ?>
        </div>
        <div class="slogan-about">Uy tín tạo niềm tin – đẳng cấp làm nên thương hiệu TEIN VIỆT NAM</div>
      </div>
    </div>
    <?php } ?>
    <div class="noidung_bv">
      <div class="inner_1196">
        <?php echo $noidung_bv;?>
      </div>
    </div>
  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>

</body>

</html>