<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header("Cache-control: public");
ob_start();
include_once(dirname(__DIR__) . '/app_config.php');
$thisPageName = 'contact';
include(APP_PATH . 'libs/head.php');

?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/simplebar.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/form/validationEngine.jquery.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/form.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/contact.min.css?v=<?php echo APP_VER ?>">
<?php if (
    defined('GOOGLE_RECAPTCHA_KEY_API') && GOOGLE_RECAPTCHA_KEY_API != '' &&
    defined('GOOGLE_RECAPTCHA_KEY_SECRET') && GOOGLE_RECAPTCHA_KEY_SECRET != ''
  ) { ?>
  <script src="https://www.google.com/recaptcha/api.js?hl=en&render=explicit&onload=onRecaptchaLoadCallback" async defer>
  </script>
  <script>
  function onRecaptchaLoadCallback() {
    var clientId = grecaptcha.render('inline-badge', {
      'sitekey': '<?php echo GOOGLE_RECAPTCHA_KEY_API ;?>',
      'badge': 'inline',
      'size': 'invisible'
    });
  }
  </script>
  <style>
  .g-recaptcha {
    display: none;
  }

  .grecaptcha-badge {
    position: relative !important;
    right: 0 !important;
    left: 0 !important;
    bottom: 0 !important;
    margin: auto;
  }
  </style>
<?php } ?>
</head>

<body id="contact" class="contact page-form contact-captcha">
  <?php include(APP_PATH . 'libs/header.php'); ?>

  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box">
        <div class="box-bg">
          <img src="<?php echo createSVG(1440,296); ?>" data-src="<?php echo APP_ASSETS ?>img/contact/mv.jpg" alt="お問い合わせ" width="1440" height="296" rel="js-lazy" class="pc">
          <img src="<?php echo createSVG(375,220); ?>" data-src="<?php echo APP_ASSETS ?>img/contact/mv-sp.jpg" alt="お問い合わせ" width="375" height="220" rel="js-lazy" class="sp">
        </div>
        <h1 class="box-ttl">お問い合わせ</h1>
        <div class="box-decor"></div>
      </div>
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">TOP</a>
          </li>
          <li class="item">お問い合わせ</li>
        </ul>
      </div>
    </div>
    <form method="post" class="contactform" id="contactform" action="/contact-2/?g=<?php echo time() ?>" name="contactform" onSubmit="return check()">
      <div class="bg-form-block" rel="js-lazy" data-bg="<?php echo APP_ASSETS ?>img/contact/bg-contact.png"></div>
      <div class="inner-contact form-block">
        <h2 class="box-step-img">
          <img class="step-img pc" src="<?php echo createSVG(370, 86) ?>" data-src="<?php echo APP_ASSETS; ?>img/contact/img_step01.svg" rel="js-lazy" width="370" height="86" alt="内容入力">
          <img class="step-img sp" src="<?php echo createSVG(248, 40) ?>" data-src="<?php echo APP_ASSETS; ?>img/contact/img_step01SP.svg" rel="js-lazy" width="248" height="40" alt="内容入力">
        </h2>

        <p class="hid_url">Leave this empty: <input type="text" name="url"></p><!-- Anti spam part1: the contact form -->

        <table class="tableContact">
          <tr>
            <th><em>必須</em>お名前</th>
            <td><input type="text" name="nameuser" id="nameuser" class="validate[required]" placeholder="例：興和太郎"></td>
          </tr>
          <tr>
            <th><em>必須</em>会社名</th>
            <td><input type="text" name="company" id="company" class="validate[required]" placeholder="例：Kowa General Foods"></td>
          </tr>
          <tr>
            <th><span class="w-i"></span>部署名</th>
            <td><input type="text" name="company2" id="company2" placeholder="例：食品製造部"></td>
          </tr>
          <tr>
            <th><span class="w-i"></span>肩書き</th>
            <td><input type="text" name="company3" id="company3" placeholder="例：部長"></td>
          </tr>
          <tr>
            <th><em>必須</em>メールアドレス</th>
            <td><input placeholder="例：kgf.ne.jp" type="email" name="email" id="email" class="validate[required,custom[email]]"></td>
          </tr>
          <tr>
            <th><em>必須</em>メールアドレス（確認用）</th>
            <td><input placeholder="例：kgf.ne.jp" type="email" name="cemail" id="cemail" class="validate[equals[email]]"></td>
          </tr>
          <tr>
            <th><span class="w-i"></span>お電話番号</th>
            <td><input placeholder="例：0123456789" type="tel" name="tel" id="tel" class="validate[custom[phone]]"></td>
          </tr>
          <tr>
            <th class="pd-check"><em>必須</em><p class="note sp">※複数選択可</p>お問い合わせ事業分類<p class="note pc">※複数選択可</p></th>
            <td class="pd-check2">
              <span class="pcheckbox" id="checkbox01">
                <label for="check01">
                  <input type="checkbox" name="check01[]" id="check01" value="<?php echo sanitize_form_value('食品製造') ?>" class="validate[required]">
                  <i class="ct-input"></i><span>食品製造</span>
                </label>
                <label for="check02">
                  <input type="checkbox" name="check01[]" id="check02" value="<?php echo sanitize_form_value('倉庫物流') ?>" class="validate[required]">
                  <i class="ct-input"></i><span>倉庫物流</span>
                </label>
                <label for="check03">
                  <input type="checkbox" name="check01[]" id="check03" value="<?php echo sanitize_form_value('商社') ?>" class="validate[required]">
                  <i class="ct-input"></i><span>商社</span>
                </label>
                <label for="check04">
                  <input type="checkbox" name="check01[]" id="check04" value="<?php echo sanitize_form_value('その他') ?>" class="validate[required]">
                  <i class="ct-input"></i><span>その他</span>
                </label>
              </span>
            </td>
          </tr>
          <tr>
            <th class="pd-check4"><em>必須</em>お問い合わせ内容</th>
            <td class="pd-check3"><div class="textarea-wrapper"><textarea name="content" id="content" class="validate[required]" placeholder="お問い合わせ内容を入力してください"></textarea></div></td>
          </tr>
        </table>

        <div class="txtContact01">
          <p class="t0b10">お問い合わせの前に下記内容をご確認いただき、同意の上、送信してください。</p>
          <div class="t0b20" >
            <div data-simplebar>
              <div class="item">お預かりしました情報はご意見・ご要望にお答えするなどの目的以外で利用したり第三者に公開することはありません。</div>
              <div class="item">お問い合せの内容によっては当社グループ会社から回答を差し上げる場合があり、 その際には、必要に応じてお問い合わせ内容および頂いた個人情報を当該グループ会社に限り提供する場合がございますので、あらかじめご了承ください。</div>
              <div class="item">その他の個人情報の取り扱いについては、<a href="<?php echo APP_URL ?>privacy-policy/" target="_blank">プライバシーポリシー </a>をご覧ください。</div>
              <div class="item">土・日・祝日、夏期・年末年始等の当社休業日は、営業時間外となりますので、回答が遅れる場合がございます。また、内容によってはご回答できない場合がございますので、あらかじめご了承ください。</div>
            </div>
          </div>
        </div>
        <div class="taC">
          <p class="pcheckbox pcheckboxaccept" >
            <label for="accept">
              <input id="accept" type="checkbox" name="check1" value="<?php echo sanitize_form_value('agree') ?>">
              <i class="ct-input"></i><span>上記の内容に同意する</span>
            </label>
          </p>
          <?php if (defined('GOOGLE_RECAPTCHA_KEY_API') && GOOGLE_RECAPTCHA_KEY_API != '') { ?>
            <div id="inline-badge"></div>
            <button class="g-recaptcha" data-sitekey="<?php echo GOOGLE_RECAPTCHA_KEY_API ;?>"></button>
          <?php } ?>
          <p class="t30b20">
            <button id="btnConfirm" class="c-btn01 btnConfirm"><strong class="p-box"><span>入力内容を確認する</span><i class="arr"></i></strong></button>
            <input type="hidden" name="_csrf" value="<?php echo generate_csrf_token() ?>">
            <input type="hidden" name="actionFlag" value="<?php echo sanitize_form_value('confirm') ?>">
          </p>
        </div>
      </div>
    </form>
  </main>

  <?php include(APP_PATH . 'libs/footer.php'); ?>
  <script src="<?php echo APP_ASSETS ?>js/lib/simplebar.min.js?v=<?php echo APP_VER ?>"></script>
  <?php include(APP_PATH . 'libs/form-scripts.php'); ?>

</body>

</html>