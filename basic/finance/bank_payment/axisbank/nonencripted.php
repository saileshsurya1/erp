<?php

function decrypt($data, $key){
  $key = hex2bin($key);
  $method = 'AES-128-CBC';
  $iv_size = openssl_cipher_iv_length($method);

  // Extract the IV from the encrypted data
  $iv = substr(base64_decode($data), 0, $iv_size);

  // Remove the IV from the data
  $encryptedData = substr(base64_decode($data), $iv_size);

  // Decrypt the data
  $decryptedData = openssl_decrypt($encryptedData, $method, $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);

  // Remove the padding
  $decryptedData = remove_padding($decryptedData);

  return $decryptedData;
}

function remove_padding($data){
  $len = strlen($data);
  $pad = ord($data[$len-1]);
  return substr($data, 0, $len - $pad);
}

$key = '008F54958FC90AB02D0BE6EA146AF8D5';

//$trantestfinal ="GQba7ZFGSnhRidx9tssHtjzjCYXXLvEY9SQA1KRdVd3PRY4CGii8NJ3X5cJqjswsMBm3KZY1rni+CJmHmsgt9WCDZfJ3i0huGlBLiA9GhLeFEvzuhrbYAngOIdDu85KEJyA20WvigEaCBMAOpqXc6SXn3bFXOzrUtoHSTk9VWrOEUfN56c34shJCVVEsN7moOSJP++93mzZc8waMF5Zy1sZm8EyETqDrnZ3QhR+8wxv71iIfersxMARn/dK8g3na3E5iunzP8aI6aHOEXLXAvYFM1DhB8MPnjREc0ivCbZqq355FPVO7TNniIDp+g+YDRDLT6VaRIVScvaHrSmPc0AJn7seTY/m/WUzqOBBPkGwHtgTD3xd+CN1WUE2mt1DcnMWhQGOHSXuEwii57f+GPZt7JNn6YYTQjd170AcytC2AlNjhqv351NEmjNSKXRCUFQFT0kIY76wVoeZCbrgNTylt5uWAkDJSR0eF7GeDELA=";
$trantestfinal ="lp1g7TY2enfAuG+2nX9eS2/muMBrkiaYjRQmnTk7aCcb3mQ61f0ybPup6rEr4AO679IaP5ncGmABJTFDG32gHK/Sf46LptxEjiM2igS9X9EX60scB9yTBb/z0mxZGi0zasEa464oLbGAXvBUBMLNIfb0wlrntIewFhf5xwPh6VDGftthCkhBtM3UqHk1FZ0APQEsu8+B3B7rGIEaXiEPYqJ6LDtW3yGr9BJmo4n6HDxajomZ4Ny70yd1BhSOLa6qn2kG/DAmkZkuG4huhghe0i+wPjriWmydynQTv0kPERMlDUXHK1WDOAtiG8NYHT6O/MJrTBEIb04ukjQcNqFdPQGv+WzsfDAVmuotHG2THXxbu2iLl2XlfLBzmQXMuvnwki+1a2Hgsdsn/VC3YyXflWPA/RJmI50cNgiTsciMvyrjyIyD2tvfitpiepLEqjJh";


$decryptedData = decrypt($trantestfinal, $key);

echo "Decrypted Data: " . $decryptedData;


?>


