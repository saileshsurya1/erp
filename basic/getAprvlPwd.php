<?php //require_once('auth.php'); 
  require_once('config.php');
  session_start();
 if(isset($_POST['pwd'])){
    $pwd1=md5($_POST['pwd']);
     $selqry1 = mysqli_query($con,"SELECT `id` from `mstr_emp` WHERE `aprvlPass` = '$pwd1' AND `id`=".$_SESSION['ERP_SESS_ID']);
$count1 = mysqli_num_rows($selqry1); 
    
    if($count1==0) {
      echo 0;
    } else {
        $_SESSION['scndPasswdAt'] = date('Y-m-d H:i');
      echo 1;
    }
}

?>