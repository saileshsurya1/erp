<?php
  if(isset($_POST['action']) && $_POST['action'] == 'send_otp'){
    $mobile = '91'.$_POST['mobile_number'];
    $beneficiaryname = $_POST['beneficiaryname'];
    $name = substr($beneficiaryname,0,15);
    $amount = $_POST['amount'];
    $otp = rand(1000, 9999);
    $_SESSION['session_otp'] = $otp;
    $smsmessage = $otp.' is your OTP for fund transfer for amount '.$amount.' To '.$name.'. OTP is valid for 8 mins. - Surya Group';
    $apiKey = urlencode('NjE1MjUwNTA0Yzc4NDMzNjU5NmE2MjUzMzQzNjc4MzM=');
    $numbers = array($mobile);
    $sender = urlencode('SIEPLD');
    $message = rawurlencode($smsmessage);
    $numbers = implode(',', $numbers);
    $data = array('apikey' => $apiKey, 'numbers' => $numbers, "sender" => $sender, "message" => $message);
    $ch = curl_init('https://api.textlocal.in/send/');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    echo $response;
  }
?>