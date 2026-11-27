<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php include_once('../../approvalmatrixfunction_parallel.php'); ?>
<?php include('../../workflownotif.php');

// echo '<pre>';print_r($_POST);exit();
$total_rate = 0;
$created_date =  date('Y-m-d h:i:s');
$sessionid =  $_SESSION['ERP_SESS_ID'];
$total_record = count($_POST['emp_id']);
$tot_current_rate = count($_POST['current_rate']);
$location  =  $_POST['location'];
$organization  =  $_POST['organization'];
$foodid  =  $_POST['hidden_id'];



$expn_sql=  "UPDATE `fin_food_expense_details` SET `location`='$location',`organization`='$organization',`total_rate`='$total_rate',`status` = '0',`currentapprovalstage` = '0' WHERE id = '".$foodid."'";
$sql6 = mysqli_query($con, $expn_sql);

$expnmsg_sql=  "UPDATE fin_food_expense_approval_details SET approved_status='98'  WHERE food_rate_id = '".$foodid."' AND (status = 2 || status = 99)";;
$sqlmsg = mysqli_query($con, $expnmsg_sql);

$dlt_sql=  "DELETE FROM `fin_food_expense_details_prev` WHERE food_rate_id = '".$foodid."'";
$sqldlt = mysqli_query($con, $dlt_sql);


for($i = 0; $i < $total_record; $i++) {
    $emp_id  = $_POST['emp_id'][$i];
    $rate =  $_POST['current_rate'][$i];
    $applicable_date =  $_POST['applicable_date'][$i];
    $total_rate += $rate;

    $expn_sqll=  "UPDATE `fin_food_expense_details` SET `total_rate`='$total_rate' WHERE `id` = '".$foodid."' ";
    $sqll6 = mysqli_query($con, $expn_sqll);

    $search_query_prev1 = mysqli_query($con,"SELECT * FROM `fin_food_expense_details_prev` WHERE  `emp_id`='$emp_id' ORDER BY id DESC limit 1");
    if(mysqli_num_rows($search_query_prev1) > 0 ){
    $search_query_prev_data1 = mysqli_fetch_object($search_query_prev1);
    $new_prev_rate = $search_query_prev_data1->current_rate;
    }else{
    $new_prev_rate = 0;
    }

    $expn_sql_prev=  "INSERT INTO `fin_food_expense_details_prev` (`food_rate_id`,`emp_id`,`prev_rate`, `current_rate`,`applicable_date`,`status`) VALUES ('$foodid','$emp_id','$new_prev_rate', '$rate','$applicable_date','0')";
    $sql7 = mysqli_query($con, $expn_sql_prev);
}
    $url = 'finance/foodingrates/mngfoodexpense.php';
    $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ."";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $creatornm = $egqcr->fullname;
    // $reciever = getfirstapprover($con,$menuid);
    $result = mysqli_query($con, "SELECT * FROM `fin_food_expense_details` WHERE `id`='" . $foodid . "'");
    $all_fetch = mysqli_fetch_object($result);
    $stat = $all_fetch->status;
    $stage_no = $all_fetch->currentapprovalstage;
    $deptid = getdeptid($con, $sessionid);
    $reciever = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '');

    $last_id = $foodid;
    $notificationmsg = "Food rate is Updated  by :  " . $creatornm . " and pending for Approval in your side. "; //notification msg
    sendWfnotification($con, $notificationmsg, $last_id, "FINANCE", '', '',  $reciever, "finance/foodingrates/food_expense_view.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
    echo 1;
?>
