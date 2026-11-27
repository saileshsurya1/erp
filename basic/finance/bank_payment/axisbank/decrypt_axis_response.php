<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['encryptedData'])) {
    $encryptedData = $_POST['encryptedData'];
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
    $decryptedData = decrypt($encryptedData, $key);
    echo $decryptedData; // should be JSON, which your JS parses
} else {
    echo json_encode(["error" => "Invalid request"]);
}



?>

