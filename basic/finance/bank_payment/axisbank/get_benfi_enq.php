<?php

function encrypt($data, $key)
{
  $key = hex2bin($key);
  $method = 'AES-128-CBC';
  $iv_size = openssl_cipher_iv_length($method);
  $iv = openssl_random_pseudo_bytes($iv_size);
  $blocksize = 16;
  $pad = $blocksize - (strlen($data) % $blocksize);
  $data = $data . str_repeat(chr($pad), $pad);
  return base64_encode($iv . openssl_encrypt(pad_zero($data), $method, $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv));
}

function pad_zero($data)
{
  $len = 16;
  if (strlen($data) % $len) {
    $padLength = $len - strlen($data) % $len;
    $data .= str_repeat("\0", $padLength);
  }
  return $data;
}

$key = '008F54958FC90AB02D0BE6EA146AF8D5';                                                   
$beneficiaryenquiry = "SURYAMIPLSURYAM2024-05-012024-05-20sahoogayatri0104@gmail.comAllERP4567";
$checksum = md5($beneficiaryenquiry);

$value = '{"channelId":"SURYAMIPL","corpCode":"SURYAM","fromDate":2024-05-01","toDate":"2024-05-20","emailId":"sahoogayatri0104@gmail.com","status":"All","beneCode":"ERP4567","checksum":"'.$checksum.'"}';

echo $encryptValue = encrypt($value, $key);


