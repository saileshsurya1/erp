<?php require_once('../../../config.php'); ?>
<?php
session_start();
if(isset($_POST['rmv'])) // Delete query

{

    $id = $_POST['poid'];

$del = "UPDATE `pur_po_terms` SET `status` = '0' WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);

$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s'); 

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Canceled', '$createdby_id', '$id', '$created_on', '1')");
echo '<script>location.href="../view_po_terms.php?rmvmsg=1"</script>';
}

if(isset($_POST['rck'])) // Delete query

{
$id = $_POST['poid'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');



$del = "UPDATE `pur_po_terms` SET `recheck_flag` = '1', `stg1_approve`='0', `stg1_approved_by` ='0', `stg2_approve`='0', `stg2_approved_by` ='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Rechecked', '$createdby_id', '$id', '$created_on', '1')");

echo '<script>location.href="../view_po_terms.php?rckmsg=1"</script>';

}

if(isset($_POST['stg1_id'])) // Delete query

{
	$id = $_POST['poid'];

$up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');

$stg1_approve = $_SESSION['ERP_SESS_ID'];

$del = "UPDATE `pur_po_terms` SET `stg1_approve` = '1', `stg1_approved_by`='$stg1_approve' WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);


$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Stage 1 Approval', '$stg1_approve', '$id', '$created_on', '1')");




echo '<script>location.href="../view_po_terms.php?apvmsg=1"</script>';



}

if(isset($_POST['stg2_id'])) // Delete query

{
$id = $_POST['poid'];
$up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');

$stg2_approve = $_SESSION['ERP_SESS_ID'];

$del = "UPDATE `pur_po_terms` SET `stg2_approve` = '1', `stg2_approved_by`='$stg2_approve' WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Stage 2 Approval', '$stg2_approve', '$id', '$created_on', '1')");

include_once('../potrmsapprvlntfcn.php');


echo '<script>location.href="../view_po_terms.php?apvmsg=2"</script>';


}

if(isset($_POST['fnl_id'])) // Delete query

{
$id = $_POST['poid'];
$up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');

$fnl_approve = $_SESSION['ERP_SESS_ID'];

$del = "UPDATE `pur_po_terms` SET `final_approve` = '1', `final_approved_by`='$fnl_approve' WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Final Approval', '$fnl_approve', '$id', '$created_on', '1')");



if($delsql) { 

include_once('../pofnlapprvlnfcn.php'); 

   }
   echo '<script>location.href="../view_po_terms.php?apvmsg=3"</script>';

}



?>