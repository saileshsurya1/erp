<?php include("config.php"); ?>
<?php 
if (session_id() == ""){
      session_start(); 
    }
if(isset($_POST['mnu_class'])){
$_SESSION['menu_class'] = $_POST['mnu_class'];
$mnu_cls = $_POST['mnu_class'];
$res = mysqli_query($con, "UPDATE `mstr_emp` SET `mnu_class` = '$mnu_cls' WHERE `id` = ".$_SESSION['ERP_SESS_ID']);
}
?>