<?php
  $logo = get_field('img_logo', 'option');
  $logofooter = get_field('footer_logo', 'option');
  $tencongty = get_field('ten_cong_ty', 'option');
  $hotline = get_field('hotline', 'option');
  $zalo = get_field('zalo', 'option');
  $facebook = get_field('facebook', 'option');
  $tiktok = get_field('tiktok', 'option');
  $email = get_field('email', 'option');
  $website = get_field('website', 'option');
  $logo_bct = get_field('logo_bct', 'option');
  $link_bct = get_field('link_bct', 'option');
  $thong_tin_footer = get_field('thong_tin_footer', 'option');
  $copyright = get_field('copyright', 'option');
  $ho_tro_247 = get_field('ho_tro_247', 'option');
?>
<header id="header" class="header">
  <div class="top-header pc">
    <ul>
      <li><a href="">LIÊN HỆ HỢP TÁC</a></li>
      <li><a href="">CHÍNH SÁCH BẢO HÀNH</a></li>
    </ul>
  </div>
  <div class="inHeader">
    <p id="logo">
      <a href="<?php echo APP_URL ?>">
        <img src="<?php echo $logo['url']?>" alt="<?php echo $tencongty; ?>" width="304" height="79">
      </a>
    </p>
    <div class="hamberger"><p class="btn-ham"><span class="ham"> </span><span class="ber"> </span><span class="ger"> </span></p></div>
    <div class="layerMenu">
      <div class="inLayer">
        <ul class="gNavi">
          <li><a href="<?php echo APP_URL ?>">TRANG CHỦ</a></li>
          <li><a href="<?php echo APP_URL ?>gioi-thieu/">GIỚI THIỆU</a></li>
          <li class="hasSub">
            <a href="<?php echo APP_URL ?>san-pham/" >SẢN PHẨM</a><em class="plus"> </em>
            <?php
              $parent_categories = get_terms(array(
                'taxonomy'    => 'sanphamcat',
                'hide_empty'  => 0,
                'child_of'  => 0,
                'parent'  => 0,
              ));
              if(!empty($parent_categories)) {
            ?>
            <ul class="lst-header-sub navSub">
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
                  <a href="<?php echo get_term_link($parent_category->slug,'sanphamcat');?>"><?php echo $nameshort; ?><span>(<?php echo $count; ?>)</span></a>
                </li>
              <?php } ?>
            </ul>
            <?php } ?>
            <?php wp_reset_postdata();?>

          </li>

          <li class="hasSub">
            <a href="<?php echo APP_URL ?>tin-tuc/">TIN TỨC</a><em class="plus"> </em>
            <?php
              $parent_categories = get_terms(array(
                'taxonomy'    => 'tintuccat',
                'hide_empty'  => 0,
                'child_of'  => 0,
                'parent'  => 0,
              ));
              if(!empty($parent_categories)) {
            ?>
            <ul class="lst-header-sub navSub">
              <?php foreach ($parent_categories as $parent_category) {
                $term_id = $parent_category->term_id;
                $nameshort = $parent_category->name;
              ?>
                <li>
                  <a href="<?php echo get_term_link($parent_category->slug,'tintuccat');?>"><?php echo $nameshort; ?></a>
                </li>
              <?php } ?>
            </ul>
            <?php } ?>
            <?php wp_reset_postdata();?>
          </li>
          <li><a href="<?php echo APP_URL ?>giai-dap-ky-thuat/">GIẢI ĐÁP<br class="pc"> KỸ THUẬT</a></li>
          <li><a href="<?php echo APP_URL ?>dai-ly/">ĐẠI LÝ<br class="pc"> GẦN NHẤT</a></li>
          <div class="mobile_menu_section mm-listitem sp">
            <p class="mobile_menu_section-title">Bạn cần hỗ trợ?</p><br>
            <p class="mobile_menu_help">
                <svg class="icon icon--bi-phone" viewBox="0 0 24 24">
                    <g stroke-width="2" fill="none" fill-rule="evenodd" stroke-linecap="square">
                        <path d="M17 15l-3 3-8-8 3-3-5-5-3 3c0 9.941 8.059 18 18 18l3-3-5-5z" stroke="#333333"></path>
                        <path d="M14 1c4.971 0 9 4.029 9 9m-9-5c2.761 0 5 2.239 5 5" stroke="#333333"></path>
                    </g>
                </svg>
                <a href="tel:<?php echo $hotline;?> " rel="nofollow"><?php echo $hotline;?>  (Hotline/Zalo)</a>
            </p>
            <p class="mobile_menu_help">
                <svg class="icon icon--bi-email" viewBox="0 0 22 22">
                    <g fill="none" fill-rule="evenodd">
                        <path stroke="#333333" d="M.916667 10.08333367l3.66666667-2.65833334v4.65849997zm20.1666667 0L17.416667 7.42500033v4.65849997z"></path>
                        <path stroke="#333333" stroke-width="2" d="M4.58333367 7.42500033L.916667 10.08333367V21.0833337h20.1666667V10.08333367L17.416667 7.42500033"></path>
                        <path stroke="#333333" stroke-width="2" d="M4.58333367 12.1000003V.916667H17.416667v11.1833333m-16.5-2.01666663L21.0833337 21.0833337m0-11.00000003L11.0000003 15.5833337"></path>
                        <path d="M8.25000033 5.50000033h5.49999997M8.25000033 9.166667h5.49999997" stroke="#333333" stroke-width="2" stroke-linecap="square"></path>
                    </g>
                </svg>
                <a href="mailto:<?php echo $email;?> " rel="nofollow"><?php echo $email;?> </a>
            </p>
        </div>
        </ul>


        <div class="btn-header">
          <a href="tel:<?php echo $ho_tro_247; ?>">
            <p>HỖ TRỢ 24/7</p>
            <span><?php echo $ho_tro_247; ?></span>
          </a>
        </div>
      </div>
    </div>
  </div>
</header>
