<?php include("../../config.php"); ?>
<?php 

if(isset($_POST['po_id'])){

$po = $_POST['po_id'];

  $suply_qry = mysqli_query($con, "SELECT `unique_id` FROM `prj_po_order` WHERE `po_no`='$po'  ");
    if(mysqli_num_rows($suply_qry) > 0) {
  
    $supl_ft = mysqli_fetch_object($suply_qry);
      
      echo $supl_ft->unique_id;
    
  }
}


?>