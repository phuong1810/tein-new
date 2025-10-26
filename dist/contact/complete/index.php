<?php
include_once(dirname(__DIR__) . '/confirm/index.php');
require_once(APP_PATH . "libs/form/phpmailer/PHPMailer.php");
require_once(APP_PATH . "libs/form/phpmailer/SMTP.php");
require_once(APP_PATH . "libs/form/phpmailer/Exception.php");

if ($actionFlag == 'send') {
  $aMailto = $aMailtoContact;
  $aBccTo = isset($aBccToContact) && count($aBccToContact) > 0 ? $aBccToContact : array('');
  $from = $fromContact;
  $mailFromName = $fromName;
  $subject_admin = "ホームページからお問い合わせがありました";
  $subject_user = "お問い合わせありがとうございました";
  $email_head_ctm_admin = "ホームページからお問い合わせがありました。";
  $email_head_ctm_user = "この度は、弊社にお問い合わせいただき、ありがとうございます。

以下の内容を受付いたしました。
担当者が内容を確認し、改めてご連絡させていただきます。今しばらくお待ちください。

お問い合わせの詳細は以下の通りです。";
  $email_body_footer = "
vccc
";

  $entry_time = gmdate("Y/m/d H:i:s", time() + 9 * 3600);
  $entry_host = gethostbyaddr(getenv("REMOTE_ADDR"));
  $entry_ua = getenv("HTTP_USER_AGENT");

  $msgBody = "■お名前
$reg_name
";

  if (isset($reg_company) && $reg_company != '') $msgBody .= "
■会社名
$reg_company
";

if (isset($reg_company2) && $reg_company2 != '') $msgBody .= "
■部署名
$reg_company2
";

if (isset($reg_company3) && $reg_company3 != '') $msgBody .= "
■肩書き
$reg_company3
";

$msgBody .= "
■メールアドレス
$reg_email
";

if (isset($reg_tel) && $reg_tel != '') $msgBody .= "
■お電話番号
$reg_tel
";

if (isset($reg_checkAll01) && $reg_checkAll01 != '') $msgBody .= "
■お問い合わせ事業分類
$reg_checkAll01
";

  if (isset($reg_content) && $reg_content != '') $msgBody .= "
■お問い合わせ内容
$reg_content";



  //お問い合わせメッセージ送信
  $body_admin = "
登録日時：$entry_time
ホスト名：$entry_host
ブラウザ：$entry_ua

$email_head_ctm_admin

$msgBody

------------------------------------------------
" . $email_body_footer . "
------------------------------------------------";

  //お客様用メッセージ
  $body_user = "
$reg_name 様

$email_head_ctm_user

------------------------------------------------

$msgBody

------------------------------------------------

お問い合わせの内容によっては、ご回答できない場合もございますので、あらかじめご了承ください。
------------------------------------------------
" . $email_body_footer . "
------------------------------------------------";

  // ▼ ▼ ▼ START Detect SPAMMER ▼ ▼ ▼ //
  try {
    // echo '<pre style="background:#222;color:#31cfb3;padding:10px;position:relative;z-index:9999999;border:0;font-size:12px;margin:10px;overflow-x:scroll;white-space:pre-wrap;">'; print_r($body_user); echo '</pre>';die();
    $allow_send_email = 1;
    // Anti spam advanced version 3 start: Verify by google invisible reCaptcha
    if (defined('GOOGLE_RECAPTCHA_KEY_SECRET') && GOOGLE_RECAPTCHA_KEY_SECRET != '') {
      $response = $_POST['g-recaptcha-response'];
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, "secret=" . GOOGLE_RECAPTCHA_KEY_SECRET . "&response={$response}");
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      $returnJson = json_decode(curl_exec($ch));
      curl_close($ch);
      if (!empty($returnJson->success) && $returnJson->score > 0.4) {
      } else throw new Exception('Protect by Google Invisible Recaptcha');
    }


    // Anti spam advanced version 3 start: Verify by google invisible reCaptcha
    if (empty($_SESSION['ses_from_step2'])) throw new Exception('Step confirm must be display');

    // check spam mail by gtime
    $gtime_step2 = $_GET['g'];
    // submit form dosen't have g
    if (!$gtime_step2) {
      throw new Exception('Miss g request');
    } else {
      $cur_time = time();
      if (strlen($cur_time) != strlen($gtime_step2)) {
        throw new Exception('G request\'s not a time');
      } elseif ($_SESSION['ses_gtime_step2'] == $gtime_step2 && ($cur_time - $gtime_step2 < 1)) {
        throw new Exception('Checking confirm too fast');
      }
    }

    // Anti spam advanced version 2 start: Don't send blank emails
    if (empty($reg_name) || empty($reg_email)) {
      throw new Exception('Miss reg_name or reg_email');
    }

    // Anti spam advanced version 1 start: The preg_match() is there to make sure spammers can’t abuse your server by injecting extra fields (such as CC and BCC) into the header.
    if (preg_match("/[\r\n]/", $reg_email)) {
      throw new Exception('Email\'s not correct');
    }

    // Anti spam: the contact form start
    if ($reg_url != "") {
      throw new Exception('Url request must be empty');
    }

    // Anti spam: check session complete contact
    if (!isset($_SESSION['ses_step3'])) $_SESSION['ses_step3'] = false;
    if ($_SESSION['ses_step3']) {
      throw new Exception('Session step 3 must be destroy');
    }
  } catch (Exception $e) {
    $sendMsg= $e->getMessage();
    $urlForm= APP_URL.'contact/';
    include(APP_PATH."wp/wp-content/themes/wp-templ/send_err.php");
    $allow_send_email = 0;
    die();
  }
  // ▲ ▲ ▲ END Detect SPAMMER ▼ ▼ ▼ //


  if ($allow_send_email) {
    //////// お客様受け取りメール送信
    $email = new PHPMailer\PHPMailer\PHPmailer();

    //////// send mail via SMTP
    if (defined('SMTP_ENABLED') && SMTP_ENABLED) {
      $email->isSMTP();
      $email->Host = SMTP_HOST;
      $email->SMTPAuth = SMTP_AUTH;
      $email->SMTPDebug = SMTP_DEBUG;
      $email->SMTPSecure = SMTP_SECURE;
      $email->Username = SMTP_USERNAME;
      $email->Password = SMTP_PASSWORD;
      $email->Port = SMTP_PORT;
    }

    // メール送信 USER
    $email->CharSet = 'utf-8';
    $email->setFrom($from, $mailFromName);
    $email->addAddress($reg_email);
    $email->Sender = $from;
    $email->Subject = $subject_user;
    $email->Body = $body_user;

    if ($email->send()) {
      /*Do you want to debug something?*/
    }

    // メール送信 ADMIN
    $email->clearAddresses();
    foreach ($aMailto as $mailAddr) $email->addAddress($mailAddr);
    if ($aBccTo) foreach ($aBccTo as $mailAddr) $email->addBcc($mailAddr);
    if (!empty($reg_email) && !empty($reg_name)) $email->addReplyTo($reg_email, $reg_name);
    $email->Sender = $from;
    $email->Subject = $subject_admin;
    $email->Body = $body_admin;

    if ($email->send()) {
      /*Do you want to debug something?*/
    }

    $_SESSION['ses_step3'] = true;
  }

  $_SESSION['statusFlag'] = 1;
  header("Location: " . APP_URL . "contact-3/");
  exit;
}

if (!empty($_SESSION['statusFlag'])) unset($_SESSION['statusFlag']);
else header('location: ' . APP_URL);

$thisPageName = 'contact';
include(APP_PATH . "libs/head.php");

unset($_SESSION['ses_gtime_step2']);
unset($_SESSION['ses_from_step2']);
unset($_SESSION['ses_step3']);
?>
<meta http-equiv="refresh" content="15; url=<?php echo APP_URL ?>">
<script type="text/javascript">
  history.pushState({
    page: 1
  }, "title 1", "#noback");
  window.onhashchange = function(event) {
    window.location.hash = "#noback";
  };
</script>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/form.min.css?v=<?php echo APP_VER ?>">
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/contact.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="contact" class="contact page-form form-thanks">
  <?php include(APP_PATH . "libs/header.php") ?>
  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box"></div>
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">TOP</a>
          </li>
          <li class="item">
            <a href="" class="link_nohv link pc">お問い合わせ</a>
            <a href="" class="link_nohv link sp">...</a>
          </li>
          <li class="item">
            <a href="" class="link_nohv link">内容確認</a>
          </li>
          <li class="item">完了</li>
        </ul>
      </div>
    </div>
    <div class="inner thanks-main">
      <h2 class="box-step-img">
        <img class="step-img pc" src="<?php echo createSVG(370, 86) ?>" data-src="<?php echo APP_ASSETS; ?>img/contact/img_step03.png" rel="js-lazy" width="370" height="86" alt="送信完了">
        <img class="step-img sp" src="<?php echo createSVG(248, 40) ?>" data-src="<?php echo APP_ASSETS; ?>img/contact/img_step03SP.png" rel="js-lazy" width="248" height="40" alt="送信完了">
      </h2>
      <div class="img-complete">
        <img src="<?php echo createSVG(170, 167) ?>" data-src="<?php echo APP_ASSETS; ?>img/contact/img-complete.svg" rel="js-lazy" width="170" height="167" alt="Thank you">
      </div>
      <h2 class="thanks-main__ttl"><strong>お問い合わせありがとう<br class="sp">ございました</strong></h2>
      <p class="thanks-main__txt">自動返信メールを送信いたしましたので、<br class="sp">ご確認ください。<br>
      担当者より改めてご連絡いたします。</p>
      <p class="thanks-main__back c-btn01--red"><a href="<?php echo APP_URL; ?>"><i class="arr"></i><span>Top</span></a></p>
    </div>
  </main>
  <?php include(APP_PATH . 'libs/footer.php') ?>
</body>

</html>