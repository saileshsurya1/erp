<?php include("../../config.php"); 

session_start();?>



<?php 

$id = $_POST['nww_id'];

$revise_by_id = $_SESSION['ERP_SESS_ID'];

$revise = $_POST['revise_rsn'];

$created_on = date('Y-m-d H:i:s');
$ipaddress = $_SERVER['REMOTE_ADDR'];

//$up_qry= mysqli_query($con,"INSERT INTO `pur_rate_request_revise`(`rate_req_id`, `revise_by_id`, `revise_reason`, `created_on`, `status`) VALUES ('$id', '$revise_by_id', '$revise', '$created_on', '1')" );

$up_qry= mysqli_query($con,"INSERT INTO `pur_rate_request_apprvl`(`rate_req_id`, `stage_name`, `dtls_msg`, `approved_by`, `created_on`,`ip_address`, `status`) VALUES ('$id', 'Rechecked', '$revise','$revise_by_id', '$created_on','$ipaddress', '1')");

if($up_qry){



	$sql = mysqli_query($con,"UPDATE `pur_rate_request`  SET `current_no_of_stages`='0',`current_stage`='Rechecked',`next_stage`='',`apprval_flag` ='0'  WHERE `id`=".$id);



	//$del_sql = mysqli_query($con,"DELETE FROM `pur_rate_request_apprvl` WHERE `rate_req_id`='$id'");

}
if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

    

     echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
        
     
       
       
      
     } else{?>
    <script type="text/javascript">
     window.setTimeout(function () {
        window.location = 'pending_rate_rqst.php';
    }, 1000); 
     </script>

   <?php }
?>
