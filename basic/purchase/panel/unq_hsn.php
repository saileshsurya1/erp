<?php include("../../config.php"); ?>
<?php 

if(isset($_POST['mid'])){

$mtid = $_POST['mid'];

  $suply_qry = mysqli_query($con, "SELECT `hsn_code` FROM `prj_material` WHERE `id`=$mtid  ");
    if(mysqli_num_rows($suply_qry) > 0) {
  
    $supl_ft = mysqli_fetch_object($suply_qry);
      
      echo $supl_ft->hsn_code;
    
  }
}


?>