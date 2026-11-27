<?php include("../config.php"); ?>

<?php 

session_start();



if(!isset($_SESSION['ERP_SESS_ID']) || (trim($_SESSION['ERP_SESS_ID']) == '')) {

       echo SITE_URL."/index.php?msg=3";

    }

    

 



if(isset($_POST['module']))

{

  $module = mysqli_real_escape_string($con, $_POST['module']);

  $_SESSION['module']=$module;

  $_SESSION['types']=mysqli_real_escape_string($con, $_POST['aprvtyp']);

  $_SESSION['ltypes']='';

}

else{

       $laprvtyp = mysqli_real_escape_string($con, $_POST['aprvtyp']);

       $_SESSION['ltypes']=$laprvtyp;

}



 ?>