<?php include("../config.php"); ?>
<?php
	if(isset($_POST['apv_id']) && isset($_POST['mn_id']))  {

$apvid = mysqli_real_escape_string($con,$_POST['apv_id']); 
$b_id = mysqli_real_escape_string($con, $_POST['mn_id']);


    $upf= mysqli_query($con, "UPDATE `tend_sview_bulk_apv` SET `enqry_status`='1' WHERE `id` =$apvid");
     // For second Approval in tend_sview_bulk_apv table enqry_status status is 1
     if($upf){
         $chsel= mysqli_query($con, "SELECT * FROM `tend_sview_bulk_apv` WHERE `enqry_status`='0' AND `bulk_id`='$b_id'");
       $cntrowsc = mysqli_num_rows($chsel);
      
       if($cntrowsc == 0){
           $upmn= mysqli_query($con, "UPDATE `tend_bulk_files` SET `approval_list`='3' WHERE `id`='$b_id'");
           // After all approve or reject the approval_list is 3 in tend_bulk_files table

        }
       
      echo "Approved";
                                                

     } else{

       $msg = "<p style='color:#c40e0e;'><strong>Bulk file can't Approve</strong></p>";

     }
    

	}
?>
|<?php 
if(isset($_POST['rjct_id']) && isset($_POST['rmn_id'])){
	
	$r_id =mysqli_real_escape_string($con, $_POST['rjct_id']);
	$rb_id= mysqli_real_escape_string($con, $_POST['rmn_id']);

	    $upr= mysqli_query($con, "UPDATE `tend_sview_bulk_apv` SET `enqry_status`='2' WHERE `id` =$r_id");
     // For second Reject in tend_sview_bulk_apv table enqry_status status is 2
     if($upr){
         $chsel= mysqli_query($con, "SELECT * FROM `tend_sview_bulk_apv` WHERE `enqry_status`='0' AND `bulk_id`='$rb_id'");
       $cntrowsc = mysqli_num_rows($chsel);
  
       if($cntrowsc == 0){
           $upmn= mysqli_query($con, "UPDATE `tend_bulk_files` SET `approval_list`='3' WHERE `id`='$rb_id'");
        }
      echo "Rejected";
     } else{

       $msg = "<p style='color: #e8304af5; font-weight: bold;'>Bulk File Can not Be Rejected</p>";
     }
}

?>