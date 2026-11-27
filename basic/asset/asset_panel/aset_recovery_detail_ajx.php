<?php 
require_once('../../auth.php'); 
require_once('../../config.php');
require_once('../../workflownotif.php');
$aset_no = $_POST['aset_no'];
$recfrom = $_POST['recfrom'];
$deptstatus = $_POST['deptstatus'];
$created_by = $_SESSION['ERP_SESS_ID'];

$recovery_item_qry = mysqli_query($con,"SELECT x.description From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id AND x.auto_serial='$aset_no' AND y.recovered_from='$recfrom'  ORDER BY y.recovery_date DESC");
$recovery_item = mysqli_fetch_object($recovery_item_qry);

// $deptstatus == 3 for dept head
//  aset_stock_assaignment status=6 for approved from dept head
if ($deptstatus == 3) {
// if ($deptstatus == 2) {
    $update = mysqli_query($con,"UPDATE `aset_recovery` SET `status` = '2',`recovered_by`='$created_by' WHERE `asset_no` = '$aset_no' AND `recovered_from`='$recfrom' ");
    // $update = mysqli_query($con,"UPDATE `aset_recovery` SET `status` = '2',`recovered_by`='$created_by' WHERE `asset_no` = '$aset_no' AND `recovered_from`='$recfrom' ORDER BY id DESC LIMIT 1");
    $update2 = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `status` = '6' WHERE `asset_no` = '$aset_no' ORDER BY id DESC LIMIT 1");

    // Notification send code (Notification send to sibun sir 2nd stage approval)        
        $approver_qry = mysqli_query($con,"SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id  AND y.id='$recfrom' UNION (SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id  AND y.id='$recfrom');");
        $approver_id = mysqli_fetch_object($approver_qry);     
        $amount = "";
        $apprv_id = '55' ;
        // $apprv_id = $approver_id->dept_head ;
        $created_id = $created_by;
        $msg1 = "Asset ".$recovery_item->description." under asset recovery is waiting for recovery approval.";

        $page_url = "asset/asset_panel/recoverydata.php";
        sendWfnotification($con,$msg1,$last_id,"Asset Recovery",'NA','NA',$apprv_id,$page_url,$created_id);
    // Notification send code
    $notif_msg = array("success"=>"Approved successfully.");
    // $update = mysqli_query($con,"UPDATE `aset_recovery` SET `status` = '3',`recovered_by`='$created_by' WHERE `asset_no` = '$aset_no' AND `recovered_from`='$recfrom' ORDER BY id DESC LIMIT 1");
}else{
    $update = mysqli_query($con,"UPDATE `aset_recovery` SET `status` = '1',`recovered_by`='$created_by' WHERE `asset_no` = '$aset_no' AND `recovered_from`='$recfrom' ");
    // $update = mysqli_query($con,"UPDATE `aset_recovery` SET `status` = '1',`recovered_by`='$created_by' WHERE `asset_no` = '$aset_no' AND `recovered_from`='$recfrom' ORDER BY id DESC LIMIT 1");
    $update2 = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `status` = '0' WHERE `asset_no` = '$aset_no' ORDER BY id DESC LIMIT 1");

    // Notification send code (send to dept head after sibun sir approved final)
        $approver_qry = mysqli_query($con,"SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id  AND y.id='$recfrom' UNION (SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id  AND y.id='$recfrom');");
        $approver_id = mysqli_fetch_object($approver_qry);     
        $amount = "";
        $apprv_id = $approver_id->dept_head ;
        $created_id = $created_by;
        $msg1 = "Asset ".$recovery_item->description." under asset recovery is finally approved by ".$_SESSION['ERP_SESS_FULLNAME'];
        // $msg1 = "Asset ".$recovery_item->description." under asset recovery is waiting for recovery approval by dept head.";

        $page_url = "index.php";
        // $page_url = "asset/asset_panel/recoverydata.php";
        sendWfnotification($con,$msg1,$last_id,"Asset Recovery",'NA','NA',$apprv_id,$page_url,$created_id);
    // Notification send code
    $notif_msg = array("success"=>"Approved successfully.");
}




// if ($deptstatus == 2) {
// // if ($deptstatus == 2) {
//     // Notification send code ()
    
    
//     $approver_qry = mysqli_query($con,"SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id  AND y.id='$recfrom' UNION (SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id  AND y.id='$recfrom');");
//     $approver_id = mysqli_fetch_object($approver_qry);     
//     $amount = "";
//     $apprv_id = $approver_id->dept_head ;
//     $created_id = $created_by;
//     $msg1 = "Asset ".$recovery_item->description." under asset recovery is waiting for recovery approval by dept head.";

//     $page_url = "asset/asset_panel/recoverydata.php";
//     sendWfnotification($con,$msg1,$last_id,"Asset Recovery",'NA','NA',$apprv_id,$page_url,$created_id);
// // Notification send code

// $notif_msg = array("success"=>"Approved successfully.");
// }else{
    

//     $notif_msg = array("success"=>"Approved successfully.");
// }
echo json_encode($notif_msg);

?>