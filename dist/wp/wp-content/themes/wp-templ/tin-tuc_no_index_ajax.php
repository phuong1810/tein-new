<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
include_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/app_config.php';
include(dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php');

$rA = array();
$rA['html'] = '';
$rA['status'] = 0;
if(!empty($_POST['pID'])) {
$pID = htmlspecialchars($_POST['pID']);
$on = htmlspecialchars($_POST['from']);

if(!$on) update_post_meta($pID,'check', true);
else update_post_meta($pID, 'check', false);

$rA['status'] = 1;
die(json_encode($rA));
}