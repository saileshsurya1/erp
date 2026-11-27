<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['message']) || isset($_POST['reject_id'])){
	$reject_id = $_POST['reject_id'];
	//echo $reject_id;
	$message  = $_POST['message'];
    $act_time = date('Y-m-d H:i:s');
    $act_prsn = $_SESSION['ERP_SESS_ID'];

	/*if($_SESSION['ERP_SESS_ID'] == '216') {
*/
    $sql_update = mysqli_query($con,"UPDATE hr_fin_fnf_appr SET appr_status ='2',act_prsn='$act_prsn', act_time='$act_time',reject_msg='$message' WHERE fin_fnf_id='$reject_id'");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
    if($sql_update)
    {
        
        $sql_update = mysqli_query($con,"UPDATE fin_fnf SET closing_status ='5' WHERE id='$reject_id'");
    }
//}
}
?>
