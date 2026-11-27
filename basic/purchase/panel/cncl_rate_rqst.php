<?php include("../../config.php"); 
session_start();?>

<?php 
$id = $_POST['nw_id'];
$cncl_by_id = $_SESSION['ERP_SESS_ID'];
$cncl = $_POST['cancel_rsn'];
$created_on = date('Y-m-d H:i:s');
$ipaddress = $_SERVER['REMOTE_ADDR'];
$up_qry= mysqli_query($con, "UPDATE `pur_rate_request` SET `cncl_reason`= '$cncl',`cncl_flag`='1',`cncl_by_id`='$cncl_by_id' WHERE `id`=".$id);

if ($up_qry) {
	$up_qry= mysqli_query($con,"INSERT INTO `pur_rate_request_apprvl`(`rate_req_id`, `stage_name`, `dtls_msg`, `approved_by`, `created_on`,`ip_address`, `status`) VALUES ('$id', 'Canceled', '$cncl','$cncl_by_id', '$created_on','$ipaddress', '1')");
include_once('tlgrm_rr_cncl_ntfcn.php'); 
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