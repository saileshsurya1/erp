<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php include('../../workflownotif.php');
include_once('../../approvalmatrixfunction_parallel.php');

// echo '<pre>';print_r($_POST);exit();
$sessionid = $_SESSION['ERP_SESS_ID'];
$total_rate = 0;
$created_date =  $_POST['created_date'];

$url = 'finance/foodingrates/mngfoodexpense.php';
$menuid = getMenuById($con,$url);// provide menu id

$created_by =  $_POST['created_by'];
$total_record = count($_POST['allchkbtn']);
$tot_current_rate = count($_POST['current_rate']);
$location  =  $_POST['location'];
$organization  =  $_POST['organization'];

$query = mysqli_query($con,"SELECT * FROM module_approval_matrix  WHERE menu_id ='$menuid'");
$fetch = mysqli_fetch_object($query);
$parentmatrixid = $fetch->id;


$expn_sql=  "INSERT INTO `fin_food_expense_details` (`location`, `organization`, `total_rate`,`no_of_person`,`currentapprovalstage`,`created_date`,`created_by`) VALUES ('$location', '$organization', '$total_rate','$total_record','0','$created_date','$created_by')";
$sql6 = mysqli_query($con, $expn_sql);
$last_id = $con->insert_id;

$query = "INSERT INTO `fin_food_expense_approval_details`(`food_rate_id`, `message`, `approval_date`, `approved_by`, `update_date`,`remark`,`apprvstage_no`,`approved_status`) VALUES ('$last_id','Raised','$created_date','$created_by','$created_date','Raised','0','0')";
$sqlh = mysqli_query($con, $query);

for($i = 0; $i < $total_record; $i++) {
    $emp_id  = $_POST['emp_id'][$i];
    $emp_update_id = $_POST['allchkbtn'][$i];
    $rate =  $_POST['current_rate'][$i];
    $applicable_date =  $_POST['applicable_date'][$i];
    $total_rate += $rate;

    $expn_sqll=  "UPDATE `fin_food_expense_details` SET `total_rate`='$total_rate' WHERE `id` = '".$last_id."' ";
    $sqll6 = mysqli_query($con, $expn_sqll);

    $search_query_prev1 = mysqli_query($con,"SELECT * FROM `fin_food_expense_details_prev` WHERE  `emp_id`='$emp_update_id' AND status = '1' ORDER BY id DESC limit 1");
    if(mysqli_num_rows($search_query_prev1) > 0 ){
    $search_query_prev_data1 = mysqli_fetch_object($search_query_prev1);
    $new_prev_rate = $search_query_prev_data1->current_rate;
    }else{
    $new_prev_rate = 0;
    }

    $expn_sql_prev=  "INSERT INTO `fin_food_expense_details_prev` (`food_rate_id`,`emp_id`,`prev_rate`, `current_rate`,`applicable_date`,`status`) VALUES ('$last_id','$emp_update_id','$new_prev_rate', '$rate','$applicable_date','0')";
    $sql7 = mysqli_query($con, $expn_sql_prev);
}
if ($sql7) {

    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $creatornm = $egqcr->fullname;

    $stage_no = 0;
    $status = 0;
    $deptid = getdeptid($con,$sessionid);
    $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');

    $notificationmsg = "Food rate is Created  by :  " . $creatornm . " and pending for Approval in your side. "; //notification msg
    sendWfnotification($con, $notificationmsg, $last_id, "FINANCE", '', '',  $reciever, "finance/foodingrates/food_expense_view.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
    echo 1;
  }
?>
