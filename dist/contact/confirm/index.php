<?php
if (session_status() === PHP_SESSION_NONE) session_start();
ob_start();
include_once(dirname(__DIR__) . '/../app_config.php');
include(APP_PATH.'libs/FormUtility.php');


if (empty($_POST['actionFlag']) && empty($_SESSION['statusFlag']) && (!isset($_POST['_csrf']) || !verify_csrf_token(sanitize_form_value($_POST['_csrf'])))) header('location: ' . APP_URL);

if (!empty($_POST['check1'])) sanitize_form_value($_POST['check1']);

$gtime = sanitize_form_value(time());

//always keep this
$actionFlag       = (!empty($_POST['actionFlag'])) ? sanitize_form_value($_POST['actionFlag']) : '';
$reg_url          = (!empty($_POST['url'])) ? sanitize_form_value($_POST['url']) : '';
//end always keep this

//お問い合わせフォーム内容
$reg_sl01         = (!empty($_POST['sl01'])) ? encode_htmlspecialchars($_POST['sl01']) : '';
$reg_name         = (!empty($_POST['nameuser'])) ? encode_htmlspecialchars($_POST['nameuser']) : '';
$reg_company      = (!empty($_POST['company'])) ? encode_htmlspecialchars($_POST['company']) : '';
$reg_company2     = (!empty($_POST['company2'])) ? encode_htmlspecialchars($_POST['company2']) : '';
$reg_company3     = (!empty($_POST['company3'])) ? encode_htmlspecialchars($_POST['company3']) : '';
$reg_check01      = (!empty($_POST['check01'])) ? encode_htmlspecialchars($_POST['check01']) : array();
$reg_checkAll01   = (!empty($_POST['checkAll01'])) ? encode_htmlspecialchars($_POST['checkAll01']) : '';
$reg_tel          = (!empty($_POST['tel'])) ? encode_htmlspecialchars($_POST['tel']) : '';
$reg_email        = (!empty($_POST['email'])) ? encode_htmlspecialchars($_POST['email']) : '';
$reg_content      = (!empty($_POST['content'])) ? encode_htmlspecialchars($_POST['content']) : '';
$br_reg_content   = nl2br($reg_content);

if ($actionFlag == "confirm") {
  $thisPageName = 'contact';
  include(APP_PATH . 'libs/head.php');
  $_SESSION['ses_from_step2'] = true;
  if (!isset($_SESSION['ses_gtime_step2'])) $_SESSION['ses_gtime_step2'] = $gtime;

?>
  <link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/form.min.css?v=<?php echo APP_VER ?>">
  <link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/contact.min.css?v=<?php echo APP_VER ?>">
  <!-- Anti spam part1: the contact form start -->

  <?php if (
    defined('GOOGLE_RECAPTCHA_KEY_API') && GOOGLE_RECAPTCHA_KEY_API != '' &&
    defined('GOOGLE_RECAPTCHA_KEY_SECRET') && GOOGLE_RECAPTCHA_KEY_SECRET != ''
  ) { ?>
    <script src="https://www.google.com/recaptcha/api.js?hl=ja" async defer></script>
    <script>
    function onSubmit(token) {
      document.getElementById("confirmform").submit();
    }
    </script>
    <style>
    .grecaptcha-badge {
      display: none
    }
    </style>
  <?php } ?>

  </head>

  <body id="contact" class="contact page-form form-confirm">
    <?php include(APP_PATH . 'libs/header.php'); ?>

    <main id="wrap">
      <div class="c-submv">
        <div class="c-submv__box"></div>
        <div class="c-breadcrumb">
          <ul class="c-breadcrumb__inner">
            <li class="item">
              <a href="<?php echo APP_URL ?>" class="link">TOP</a>
            </li>
            <li class="item">
              <a href="<?php echo APP_URL ?>contact/" class="link">お問い合わせ</a>
            </li>
            <li class="item">内容確認</li>
          </ul>
        </div>
      </div>
      <form method="post" class="confirmform" action="/contact-3/?g=<?php echo $gtime ?>" name="confirmform" id="confirmform">
        <div class="bg-form-block" rel="js-lazy" data-bg="<?php echo APP_ASSETS ?>img/contact/bg-contact2.png"></div>
        <div class="inner-contact form-block">
          <h2 class="box-step-img">
            <img class="step-img pc" src="<?php echo createSVG(370, 86) ?>" data-src="<?php echo APP_ASSETS; ?>img/contact/img_step02.svg" rel="js-lazy" width="370" height="86" alt="内容確認">
            <img class="step-img sp" src="<?php echo createSVG(248, 40) ?>" data-src="<?php echo APP_ASSETS; ?>img/contact/img_step02SP.svg" rel="js-lazy" width="248" height="40" alt="内容確認">
          </h2>
          <div class="txtContact02">
            ご入力いただいた内容をご確認ください。<br>
            こちらの内容で宜しければ、送信ボタンを押してください。
          </div>
          <div>
            <p class="hid_url">Leave this empty: <input type="text" name="url" value="<?php echo $reg_url ?>"></p><!-- Anti spam part1: the contact form -->
            <table class="tableContact" cellspacing="0">
              <tr>
                <th>お名前</th>
                <td><?php echo $reg_name; ?></td>
              </tr>

              <?php if (!empty($reg_company)) { ?>
                <tr class="pd-check">
                  <th>会社名</th>
                  <td><?php echo $reg_company ?></td>
                </tr>
              <?php } ?>
              <?php if (!empty($reg_company2)) { ?>
                <tr class="pd-check2">
                  <th>部署名</th>
                  <td><?php echo $reg_company2 ?></td>
                </tr>
              <?php } ?>
              <?php if (!empty($reg_company3)) { ?>
                <tr class="pd-check3">
                  <th>肩書き</th>
                  <td><?php echo $reg_company3 ?></td>
                </tr>
              <?php } ?>
              <tr class="pd-check4">
                <th>メールアドレス</th>
                <td><?php echo $reg_email ?></td>
              </tr>
              <tr class="pd-check5">
                <th>メールアドレス<br class="sp">（確認用）</th>
                <td><?php echo $reg_email ?></td>
              </tr>
              <?php if (!empty($reg_tel)) { ?>
                <tr class="pd-check6">
                  <th>お電話番号</th>
                  <td><?php echo $reg_tel ?></td>
                </tr>
              <?php } ?>
              <tr class="pd-check7">
                <th>お問い合わせ事業<br class="sp">分類</th>
                <td>
                  <?php
                  $strCheckbox = implode('、', $reg_check01);
                  echo $strCheckbox;
                  ?>
                </td>
              </tr>
              <tr class="vertical-align-top2">
                <th class="vertical-align-top">お問い合わせ内容</th>
                <td><?php echo $br_reg_content ?></td>
              </tr>
            </table>
          </div>
          <input type="hidden" name="nameuser" value="<?php echo $reg_name ?>">
          <input type="hidden" name="checkAll01" value="<?php echo $strCheckbox ?>">
          <input type="hidden" name="company" value="<?php echo $reg_company ?>">
          <input type="hidden" name="company2" value="<?php echo $reg_company2 ?>">
          <input type="hidden" name="company3" value="<?php echo $reg_company3 ?>">
          <input type="hidden" name="tel" value="<?php echo $reg_tel ?>">
          <input type="hidden" name="email" value="<?php echo $reg_email ?>">
          <input type="hidden" name="content" value="<?php echo $reg_content ?>">
          <!-- always keep this -->
          <input type="hidden" name="url" value="<?php echo $reg_url ?>">
          <!-- end always keep this -->


          <div class="taC t20b20">
            <div class="btn-confirm" rel="js-back"><div class="c-btn01--gray"><p><i class="arr"></i><span>入力内容を変更する</span></p></div></div>


            <?php if (defined('GOOGLE_RECAPTCHA_KEY_API') && GOOGLE_RECAPTCHA_KEY_API != '') { ?>
                <button id="btnSend" class="c-btn01 btnConfirm btn-confirm g-recaptcha" data-size="invisible" data-sitekey="<?php echo GOOGLE_RECAPTCHA_KEY_API ?>"
                data-callback="onSubmit"><strong class="p-box"><span>この内容で送信する</span><i class="arr"></i></strong></button>
              <?php } else { ?>
                <button id="btnSend" class="c-btn01 btnConfirm btn-confirm"><strong class="p-box"><span>この内容で送信する</span><i class="arr"></i></strong></button>
              <?php } ?>

            <input type="hidden" name="_csrf" value="<?php echo generate_csrf_token() ?>">
            <input type="hidden" name="actionFlag" value="<?php echo sanitize_form_value('send') ?>">
          </div>

        </div>
      </form>
    </main>

    <?php include(APP_PATH . 'libs/footer.php'); ?>
    <script src="<?php echo APP_ASSETS ?>js/page/form-confirm.min.js?v=<?php echo APP_VER ?>"></script>
  </body>

  </html>
<?php } ?>