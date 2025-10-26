<?php
# multibyte trimmer
function multibyte_trim($str) {
  if (!function_exists("mb_trim") || !extension_loaded("mbstring"))
    return preg_replace("/(^\s+)|(\s+$)/u", "", $str);
  return mb_trim($str);
}

# postデータをエスケープする
function encode_htmlspecialchars($data){
  if (is_array($data)) return array_map('encode_htmlspecialchars',$data);
  return multibyte_trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
}