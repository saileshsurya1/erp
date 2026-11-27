<?php
  if(isset($_POST['sendotp'])){
    $mobile = '91'.$_POST['number'];
    $smsmessage = '23456 is your OTP for fund transfer for amount 4555 To rrrr. OTP is valid for 8 mins. - Surya Group';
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
<div class="container">
<form action="" method="POST">
  <div class="form-group">
    <label for="email">Mobile number</label>
    <input type="number" class="form-control" id="number" name="number">
  </div>
  <button type="submit" class="btn btn-default" name="sendotp">Submit</button>
</form>
</div>