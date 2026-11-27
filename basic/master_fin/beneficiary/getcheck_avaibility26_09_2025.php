<?php 
require_once('../../config.php'); 
?>

<?php
  $action = $_REQUEST['action'];

  if($action=="check_accuntno") {

    $account_numbr = $_POST['account_numbr'];
    //echo "SELECT `account_no` FROM `fin_beneficiary_accuntdtls` WHERE `account_no`='$account_numbr'";
    $sql = mysqli_query($con,"SELECT `account_no` FROM `fin_beneficiary_accuntdtls` WHERE `account_no`='$account_numbr'");

    if(mysqli_num_rows($sql) > 0){
      echo "1";
    }
    else{
      echo "0";
    }
  }
?>
   
