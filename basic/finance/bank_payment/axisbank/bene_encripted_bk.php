<?php

function encrypt($data, $key){
  $key = hex2bin($key);
  $method = 'AES-128-CBC';
  $iv_size = openssl_cipher_iv_length($method);
  $iv = openssl_random_pseudo_bytes($iv_size);
  $blocksize = 16;
  $pad = $blocksize - (strlen($data) % $blocksize);
  $data = $data.str_repeat(chr($pad),$pad);
  return base64_encode($iv.openssl_encrypt(pad_zero($data),$method,$key,OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING,$iv));
}

function pad_zero($data){
  $len = 16;
  if(strlen($data) % $len){
    $padLength = $len - strlen($data) % $len;
    $data .= str_repeat("\0" , $padLength);
  }
  return $data;
}

$key = '008F54958FC90AB02D0BE6EA146AF8D5';

$beneficiaryregistration = "SURYAMIPL9130200379751.08748598745985625624ERP879TRADEMARK INDIA REGISTRATION2221220940930430AUBL0002209AU Small Finance Bank";
$checksum = md5($beneficiaryregistration);

//$value = '{"channelId":"SURYAMIPL","corpCode":"SURYAM","userId":"913020037975","beneinsert":[{"apiVersion":"1.0","beneLEI": "98748598745985625624","beneCode":"ERP4567","beneName":"Surya International Pvt Ltd","beneAccNum":"923030040060898","beneIfscCode":"UTIB0001164","beneAcType":"","beneBankName":"Axis BANK","beneAddr1":"","beneAddr2":"","beneAddr3":"","beneCity":"","beneState":"","benePincode":"","beneEmailAddr1":"","beneMobileNo":""}],"checksum":"51c5092b553a4b7ee665df187471031f"}';
$value = '{"channelId":"SURYAMIPL","corpCode":"SURYAM","userId":"913020037975","beneinsert":[{"apiVersion":"1.0","beneLEI": "8748598745985625624","beneCode":"ERP879","beneName":"TRADEMARK INDIA REGISTRATION","beneAccNum":"2221220940930430","beneIfscCode":"AUBL0002209","beneAcType":"","beneBankName":"AU Small Finance Bank","beneAddr1":"","beneAddr2":"","beneAddr3":"","beneCity":"","beneState":"","benePincode":"","beneEmailAddr1":"","beneMobileNo":""}],"checksum":"'.$checksum.'"}';

echo $encryptValue = encrypt($value, $key);

