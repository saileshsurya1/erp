<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../workflownotif.php');
    require_once('../../approvalmatrixfunction.php');
    require_once '../../new_header.php';
?>
<?php
 $ddcn_id = $_GET['ddoc_type'];
 $ip_address = $_SERVER['REMOTE_ADDR'];

if (isset($_POST['apprddoction'])) {
	if(!empty($_POST['update'])){
        $org = mysqli_real_escape_string($con, $_POST['org_id']);
        $loc = mysqli_real_escape_string($con, $_POST['loc_id']);
        $month = mysqli_real_escape_string($con, $_POST['month']);
        $ddoc = mysqli_real_escape_string($con, $_POST['ded_id']);
        $unique_id1 = $ddoc.'-'.$month.'-'.$org.'-'.$loc;
        $unique_id = str_replace(' ', '', $unique_id1);
        $created_on = date('Y-m-d H:i:s');
        $appr_prsn = $_SESSION['ERP_SESS_ID'];
        $appr_msg = mysqli_real_escape_string($con, $_POST['message']);
        $empl_srvc_id = $_POST['empl_srvc_id'];
        $stageno=$_POST['stage'];
        $url = 'hr/deduction_new/mng_deduction_statement.php';
        $menuid = getMenuById($con,$url);
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $financial_status = $getapproval->financial_status;
        $cash_range = $getapproval->cash_range_req;
        if($financial_status == '0'){
           $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
           $stage_count = mysqli_num_rows($approval_sqrydtls);
           $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
        }
        else if($financial_status == '1' && $cash_range == '1')
        {
            $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");
            $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);
            $request_amount = $amount_data->payreq_amt;
            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
            $stage_count = mysqli_num_rows($approval_sqrydtls);
            $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
        }
        $newstage = $getapproval_emp->stage_no;//stage number
        $remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'");
        $stageremarks=mysqli_fetch_object($remarksdetails);
        $stage_remarks = $stageremarks->remarks;
        $amount = '';
        if ($stage_count == 0) {
            $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET created_on= '$created_on',approval_status='1' , approval_stage='1',approve_by='$appr_prsn' WHERE loc_id='$loc' AND month='$month' AND deduction_id='$ddoc' AND org_id='$org' AND uniqueid='$unique_id'");
            $uid = mysqli_fetch_object(mysqli_query($con,"SELECT uniqueid FROM `hr_monthly_deduction_test` ORDER BY created_on DESC LIMIT 1"));
            foreach($_REQUEST["update"] as $apprkey=>$value){
                $amount = $_REQUEST['appra'][$apprkey];
                $eid =$_REQUEST["update"][$apprkey];
                $res = mysqli_query($con,"UPDATE `hr_monthly_deduction_list_test` SET amount= '$amount' WHERE uniqueid='$uid->uniqueid' AND emp_srvc_reg_id='$eid'");
            }
            if($updatefsttbl){
                $ddctnapvdtlhstry = mysqli_query($con, "INSERT INTO `hr_deduction_history` (`dedctn_id`, `raise_prsn`,`approval_status`,`approval_stage`, `stage_remark`, `message`, `created_on`, `status`, `ip_address`) VALUES('$unique_id','$appr_prsn','1','1','$stage_remarks','$appr_msg','$created_on','1','$ip_address')");
            }
        }else{
            $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET created_on= '$created_on',approval_status='2' , approval_stage='$newstage',approve_by='$appr_prsn' WHERE loc_id='$loc' AND month='$month' AND deduction_id='$ddoc' AND org_id='$org' AND uniqueid='$unique_id'");
            $uid = mysqli_fetch_object(mysqli_query($con,"SELECT uniqueid FROM `hr_monthly_deduction_test` ORDER BY created_on DESC LIMIT 1"));
            foreach($_REQUEST["update"] as $apprkey=>$value){
                    $amount = $_REQUEST['appra'][$apprkey] ;
                    $eid =$_REQUEST["update"][$apprkey];
                    $res = mysqli_query($con,"UPDATE `hr_monthly_deduction_list_test` SET amount= '$amount' WHERE uniqueid='$uid->uniqueid' AND emp_srvc_reg_id='$eid'");
            }
            if($updatefsttbl){
                $ddctnapvdtlhstry = mysqli_query($con, "INSERT INTO `hr_deduction_history` (`dedctn_id`, `raise_prsn`,`approval_status`,`approval_stage`, `stage_remark`, `message`, `created_on`, `status`, `ip_address`) VALUES('$unique_id','$appr_prsn','2','$newstage','$stage_remarks','$appr_msg','$created_on','1','$ip_address')");
            }
        }

        if($updatefsttbl){
             $vendordetails = mysqli_query($con, "SELECT * FROM `hr_monthly_deduction_test` WHERE `uniqueid` = '".$unique_id."'");

                $final_req = mysqli_fetch_object($vendordetails);
                if($final_req->approval_status == 1){

                    /*********** *//////////////

                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $approval_date = date("Y-m-d H:i:s");
                  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
                  $efqcr = mysqli_query($con, $eqcr);
                  $egqcr = mysqli_fetch_object($efqcr);
                  $created_by = $egqcr->fullname;
                  $employeeid = $final_req->raise_prsn;
                  $url = 'hr/deduction_new/mng_deduction_statement.php';
                     $menuid = getMenuById($con, $url);
                  $last_id = $final_req->id;

                  $notificationmsg = "Deduction Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

                  saveNotice($con, $last_id,"Other Deduction", '', "hr/deduction_new/manage_deduction.php", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

                    /*******************/////////////
                }elseif($final_req->approval_status == 2){
                  $last_ins_id = $final_req->id;
                     $created_on = date('Y-m-d H:i:s');
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    $url = 'hr/deduction_new/mng_deduction_statement.php';
                    $menuid = getMenuById($con, $url);
                    $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
                    $fetch = mysqli_fetch_object($qry);
                    $created_by = $fetch->fullname;
                    $deptid = getdeptid($con, $sessionid);
                    $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT `raise_prsn` FROM `hr_monthly_deduction_test` WHERE `id` = '$last_ins_id'"));
                    $reciever = getapprover($con, $menuid, $final_req->approval_stage, $final_req->approval_status, '', '', $deptid, '',$sessionid);
                    $notificationmsg = "Deduction is Approved  by :  " . $created_by . " and is pending for Next stage approval from your side";
                    //notification msg
                    saveNotice($con, $last_ins_id,"Other Deduction", '', "hr/deduction_new/manage_deduction.php", '', $notificationmsg, $reciever, $sessionid, $created_on);

                }
            }
         if($_POST['flw_id'] == 'papp')
            {echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
            }
            else{
              echo "<script>window.location.href='manage_deduction.php';</script>";
            }
         }
         else{
           $echomsg='Please select atleast one row.';
        }
}
?>

<?php
if (isset($_POST['rejectddoction'])) {
	if(!empty($_POST['update']))
    {
        $rchk_month = mysqli_real_escape_string($con, $_POST['month']);
        $rchk_org = mysqli_real_escape_string($con, $_POST['org_id']);
        $rchk_loc = mysqli_real_escape_string($con, $_POST['loc_id']);
        $rchk_ddoc_id = mysqli_real_escape_string($con, $_POST['ded_id']);
        $rchk_loc_type = mysqli_real_escape_string($con, $_POST['loc_type']);
        $rchk_msg = mysqli_real_escape_string($con, $_POST['message']);
        $unique_id1 = $rchk_ddoc_id.'-'.$rchk_month.'-'.$rchk_org.'-'.$rchk_loc;
        $unique_id = str_replace(' ', '', $unique_id1);
        $raise_msg = mysqli_real_escape_string($con, $_POST['message']);
        $rchk_prsn = $_SESSION['ERP_SESS_ID'];
        $stageno=$_POST['stage'];
        $created_on = date('Y-m-d H:i:s');
        $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET created_on= '$created_on',approval_status='6',approve_by='$rchk_prsn' WHERE loc_id='$rchk_loc' AND month='$rchk_month' AND deduction_id='$rchk_ddoc_id' AND org_id='$rchk_org' AND uniqueid='$unique_id'");
            if($updatefsttbl){
                $ddctnapvdtlhstry = mysqli_query($con, "INSERT INTO `hr_deduction_history` (`dedctn_id`, `raise_prsn`,`approval_status`,`approval_stage`, `stage_remark`, `message`, `created_on`, `status`, `ip_address`) VALUES('$unique_id','$rchk_prsn','6','$stageno','Reject',',$raise_msg','$created_on','1','$ip_address')");
            }
        foreach($_REQUEST["update"] as $rchkkey=>$value){
          $srvc_reg_id = $_REQUEST['update'][$rchkkey];
          $rchk_amount = $_REQUEST['rchka'][$rchkkey];
          $rchk_dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);

          $chkid = mysqli_query($con, "SELECT  y.`id`,y.`emp_srvc_reg_id` from `hr_monthly_deduction_test` x,`hr_monthly_deduction_list_test` y WHERE x.`uniqueid`=y.`uniqueid` AND y.`emp_srvc_reg_id` = '$srvc_reg_id' AND x.`month` = '$rchk_month' AND x.`org_id` = '$rchk_org' AND x.`loc_id` = '$rchk_loc' AND x.`deduction_id` = '$rchk_ddoc_id'");
          $chkidrs = mysqli_fetch_object($chkid);
            if(mysqli_num_rows($chkid) > 0) {
               $rchk_req_time = date('Y-m-d H:i:s');
               $rchk_req_prsn = $_SESSION['ERP_SESS_ID'];

               $update_row = mysqli_query($con, "UPDATE `hr_monthly_deduction_list_test` SET `rchk_amount`='$rchk_amount', `rchk_req_time` = '$created_on1', `rchk_req_prsn` = '$rchk_prsn', `update_on`='$created_on1',`update_prsn`='$rchk_prsn' WHERE `emp_srvc_reg_id` = '$srvc_reg_id' AND `id`='$chkidrs->id'");

            }
            else {
               $ftchdeptidrs = mysqli_fetch_object($ftchdeptid);
               $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list_test` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`update_on`,`update_prsn`,`status`) VALUES('$unique_id','$srvc_reg_id','$rchk_dept_id','0', '$rchk_amount', '0','$rchk_req_time', '','','1')");
            }
        }

           $sessionid = $_SESSION['ERP_SESS_ID'];
           $date = date('Y-m-d H:i:s');
           $url = 'hr/deduction_new/mng_deduction_statement.php';
           $menuid = getMenuById($con, $url);
           $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_monthly_deduction_test` WHERE `uniqueid` = '".$unique_id."'");
           $final_req = mysqli_fetch_object($supplierdetails);
           $last_id = $final_req->id;
           $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
           $empdtls = mysqli_fetch_object($empdetails);
           $created_by = $empdtls->fullname;
           $requestbyid = $final_req->raise_prsn;//created by this person
           $notificationmsg = "Deduction is Rejected by ".$created_by;

            saveNotice($con, $last_id,"Other Deduction", '', "hr/deduction_new/mng_deduction_statement.php", '', $notificationmsg, $requestbyid, $sessionid, $date);

        if($_POST['flw_id'] == 'papp')
            { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
        }
        else{
            echo "<script>window.location.href='manage_deduction.php';</script>";
        }
    }
    else{
    	$echomsg='Please select atleast one row.';
    }
}
?>
<?php
if (isset($_POST['rechkddoction'])) {
    if(!empty($_POST['update']))
    {
        $rchk_month = mysqli_real_escape_string($con, $_POST['month']);
        $rchk_org = mysqli_real_escape_string($con, $_POST['org_id']);
        $rchk_loc = mysqli_real_escape_string($con, $_POST['loc_id']);
        $rchk_ddoc_id = mysqli_real_escape_string($con, $_POST['ded_id']);
        $rchk_loc_type = mysqli_real_escape_string($con, $_POST['loc_type']);
        $rchk_msg = mysqli_real_escape_string($con, $_POST['message']);
        $unique_id1 = $rchk_ddoc_id.'-'.$rchk_month.'-'.$rchk_org.'-'.$rchk_loc;
        $unique_id = str_replace(' ', '', $unique_id1);
        $raise_msg = mysqli_real_escape_string($con, $_POST['message']);
        $rchk_prsn = $_SESSION['ERP_SESS_ID'];
        $stageno = $_POST['stage'];
        $created_on = date('Y-m-d H:i:s');
        $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET created_on= '$created_on',approval_status='3',approve_by='$rchk_prsn' WHERE loc_id='$rchk_loc' AND month='$rchk_month' AND deduction_id='$rchk_ddoc_id' AND org_id='$rchk_org' AND uniqueid='$unique_id'");
            if($updatefsttbl){
                $ddctnapvdtlhstry = mysqli_query($con, "INSERT INTO `hr_deduction_history` (`dedctn_id`, `raise_prsn`,`approval_status`,`approval_stage`, `stage_remark`, `message`, `created_on`, `status`, `ip_address`) VALUES('$unique_id','$rchk_prsn','3','$stageno','Recheck','$raise_msg','$created_on','1','$ip_address')");
            }

            foreach($_REQUEST["update"] as $rchkkey=>$value)
            {
              $srvc_reg_id = $_REQUEST['update'][$rchkkey];
              $rchk_amount = $_REQUEST['rchka'][$value];
              $rchk_dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);

              // if(trim($rchk_amount) == ''){
              //   $echomsg='Please select atleast one row.';
              // } else {
                $chkid = mysqli_query($con, "SELECT  y.`id`,y.`emp_srvc_reg_id` from `hr_monthly_deduction_test` x,`hr_monthly_deduction_list_test` y WHERE x.`uniqueid`=y.`uniqueid` AND y.`emp_srvc_reg_id` = '$srvc_reg_id' AND x.`month` = '$rchk_month' AND x.`org_id` = '$rchk_org' AND x.`loc_id` = '$rchk_loc'");
                $chkidrs = mysqli_fetch_object($chkid);
                if(mysqli_num_rows($chkid) > 0) {
                   $rchk_req_time = date('Y-m-d H:i:s');
                   $rchk_req_prsn = $_SESSION['ERP_SESS_ID'];

                  $update_row = mysqli_query($con, "UPDATE `hr_monthly_deduction_list_test` SET `rchk_amount`='$rchk_amount', `rchk_req_time` = '$created_on', `rchk_req_prsn` = '$rchk_prsn', `update_on`='$created_on',`update_prsn`='$rchk_prsn' WHERE `emp_srvc_reg_id` = '$srvc_reg_id' AND `id`='$chkidrs->id'");

                }
                else {
                  $ftchdeptidrs = mysqli_fetch_object($ftchdeptid);
                  $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list_test` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`update_on`,`update_prsn`,`status`) VALUES('$unique_id','$srvc_reg_id','$rchk_dept_id','0', '$rchk_amount', '0','$rchk_req_time', '','','1')");

                }
              // }


            }
            // notification part
           $sessionid = $_SESSION['ERP_SESS_ID'];
           $date = date('Y-m-d H:i:s');
           $url = 'hr/deduction_new/mng_deduction_statement.php';
           $menuid = getMenuById($con, $url);
           $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_monthly_deduction_test` WHERE `uniqueid` = '".$unique_id."'");
           $final_req = mysqli_fetch_object($supplierdetails);
           $last_id = $final_req->id;
           $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
           $empdtls = mysqli_fetch_object($empdetails);
           $created_by = $empdtls->fullname;
           $requestbyid = $final_req->raise_prsn;//created by this person
           $notificationmsg = "Deduction is Rechecked by ".$created_by;

            saveNotice($con, $last_id,"Other Deduction", '', "hr/deduction_new/mng_deduction_statement.php", '', $notificationmsg, $requestbyid, $sessionid, $date);

            if($_POST['flw_id'] == 'papp')
                { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
            }
            else{
                echo "<script>window.location.href='manage_deduction.php';</script>";
            }
    }
    else{
        $echomsg='Please select atleast one row.';
    }


}
?>

<?php
if (isset($_POST['holddoction'])) {
    if(!empty($_POST['update']))
    {
        $rchk_month = mysqli_real_escape_string($con, $_POST['month']);
        $rchk_org = mysqli_real_escape_string($con, $_POST['org_id']);
        $rchk_loc = mysqli_real_escape_string($con, $_POST['loc_id']);
        $rchk_ddoc_id = mysqli_real_escape_string($con, $_POST['ded_id']);
        $rchk_loc_type = mysqli_real_escape_string($con, $_POST['loc_type']);
        $rchk_msg = mysqli_real_escape_string($con, $_POST['message']);
        $unique_id1 = $rchk_ddoc_id.'-'.$rchk_month.'-'.$rchk_org.'-'.$rchk_loc;
        $unique_id = str_replace(' ', '', $unique_id1);
        $raise_msg = mysqli_real_escape_string($con, $_POST['message']);
        $rchk_prsn = $_SESSION['ERP_SESS_ID'];
        $stageno = $_POST['stage'];
        $created_on = date('Y-m-d H:i:s');
        $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET created_on= '$created_on',approval_status='4',approve_by='$rchk_prsn' WHERE loc_id='$rchk_loc' AND month='$rchk_month' AND deduction_id='$rchk_ddoc_id' AND org_id='$rchk_org' AND uniqueid='$unique_id'");
            if($updatefsttbl){
                $ddctnapvdtlhstry = mysqli_query($con, "INSERT INTO `hr_deduction_history` (`dedctn_id`, `raise_prsn`,`approval_status`,`approval_stage`, `stage_remark`,  `message`, `created_on`, `status`, `ip_address`) VALUES('$unique_id','$rchk_prsn','4','$stageno','Hold','$raise_msg','$created_on','1','$ip_address')");
            }
        foreach($_REQUEST["update"] as $rchkkey=>$value){
          $srvc_reg_id = $_REQUEST['update'][$rchkkey];
          $rchk_amount = $_REQUEST['rchka'][$rchkkey];
          $rchk_dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);

          $chkid = mysqli_query($con, "SELECT  y.`id`,y.`emp_srvc_reg_id` from `hr_monthly_deduction_test` x,`hr_monthly_deduction_list_test` y WHERE x.`uniqueid`=y.`uniqueid` AND y.`emp_srvc_reg_id` = '$srvc_reg_id' AND x.`month` = '$rchk_month' AND x.`org_id` = '$rchk_org' AND x.`loc_id` = '$rchk_loc'");
          $chkidrs = mysqli_fetch_object($chkid);
            if(mysqli_num_rows($chkid) > 0) {
               $rchk_req_time = date('Y-m-d H:i:s');
               $rchk_req_prsn = $_SESSION['ERP_SESS_ID'];
               $update_row = mysqli_query($con, "UPDATE `hr_monthly_deduction_list_test` SET `rchk_amount`='$rchk_amount', `rchk_req_time` = '$created_on1', `rchk_req_prsn` = '$rchk_prsn', `update_on`='$created_on1',`update_prsn`='$rchk_prsn' WHERE `emp_srvc_reg_id` = '$srvc_reg_id' AND `id`='$chkidrs->id'");
            }
            else {
               $ftchdeptidrs = mysqli_fetch_object($ftchdeptid);
               $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list_test` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`update_on`,`update_prsn`,`status`) VALUES('$unique_id','$srvc_reg_id','$rchk_dept_id','0', '$rchk_amount', '0','$rchk_req_time', '','','1')");
            }
        }
        // notification part
           $sessionid = $_SESSION['ERP_SESS_ID'];
           $date = date('Y-m-d H:i:s');
           $url = 'hr/deduction_new/mng_deduction_statement.php';
           $menuid = getMenuById($con, $url);
           $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_monthly_deduction_test` WHERE `uniqueid` = '".$unique_id."'");
           $final_req = mysqli_fetch_object($supplierdetails);
           $last_id = $final_req->id;
           $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
           $empdtls = mysqli_fetch_object($empdetails);
           $created_by = $empdtls->fullname;
           $requestbyid = $final_req->raise_prsn;//created by this person
           $notificationmsg = "Deduction is Hold by ".$created_by;

           saveNotice($con, $last_id,"Other Deduction", '', "hr/deduction_new/mng_deduction_statement.php", '', $notificationmsg, $requestbyid, $sessionid, $date);

        if($_POST['flw_id'] == 'papp')
            { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
        }
        else{
            echo "<script>window.location.href='manage_deduction.php';</script>";
        }

    }
    else{
        $echomsg='Please select atleast one row.';
    }


}
?>

<?php //----------------------- Code for verify deduction.
if (isset($_POST['verifyddoction'])) {//------check the function.
    //--------Loop Starts here.

	if(!empty($_POST['update'])){

      $vorg = $_POST['org_id'];

      $vloc = $_POST['loc_id'];

      $vmonth = $_POST['month'];

      $vddoc_id = $_POST['deduction_id'];

      $rchked_time = date('Y-m-d H:i:s');
      $unique_id1 = $vddoc_id.'-'.$vmonth.'-'.$vorg.'-'.$vloc;
      $unique_id = str_replace(' ', '', $unique_id1);

      $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET created_on= '$rchked_time',`approval_status`='2' WHERE `org_id`='$vorg' AND `loc_id`='$vloc' AND `month`='$vmonth' AND `deduction_id`='$vddoc_id' AND `uniqueid`='$unique_id'");

 foreach($_REQUEST["update"] as $verifykey=>$value){//------loop for checked data
  $v_id=$_REQUEST['update'][$verifykey];
     //echo $v_id;

  $vamount = $_REQUEST['amount'][$verifykey];

  $rchked_time = date('Y-m-d H:i:s');

  $appr_status = 4;

  $rchked_prsn = $_SESSION['ERP_SESS_ID'];
  $unique_id = $vddoc_id.'-'.$vmonth.'-'.$vorg.'-'.$vloc;

  $vrfy_ddoc=mysqli_query($con,"UPDATE `hr_monthly_deduction_list_test` SET `verified_amount`='$vamount' WHERE `uniqueid`='$unique_id' AND y.emp_srvc_reg_id= '$v_id'");
	 //echo mysqli_error($con);
}
 //------------------------------------------Loop Ends Here

$uncheck=$_REQUEST['update'];


	//---------------Fetching ids.
$query="SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction_test` x, `hr_monthly_deduction_list_test` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$vorg' AND x.`month` = '$vmonth' AND x.`loc_id` = '$vloc' AND x.`deduction_id` = '$vddoc_id' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")";

$result=mysqli_query($con,$query);
while($ro=mysqli_fetch_array($result)){
  $id3=$ro['id'];
  echo $id3;
  $delete_row = mysqli_query ($con, "Delete FROM hr_monthly_deduction_list_test WHERE id = '$id3'   ");

}
   // notification part
    $uid = mysqli_fetch_object(mysqli_query($con,"SELECT id FROM `hr_monthly_deduction_test` ORDER BY created_on DESC LIMIT 1"));
    $notificationmsg = "Deduction Verified By ".$_SESSION['ERP_SESS_FULLNAME'];

    sendWfnotification($con,$notificationmsg,$uid->id,"Deduction Process",'','',$rchked_prsn,"hr/deduction_new/mng_deduction_statement.php",'');

if($_POST['flw_id'] == 'papp')
    { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
}
else{
    echo "<script>window.location.href='mng_deduction_statement.php';</script>";
}
}
else{
	$echomsg='Please select atleast one row.';
}


}
?>




<?php //----------------------- Code for verify and approve deduction.
if (isset($_POST['vrfyapprddoc'])) {//------check the function.
    //--------Loop Starts here.

if(!empty($_POST['update'])){

 foreach($_REQUEST["update"] as $fapprkey=>$value){//------loop for checked data
  $id=$_REQUEST['update'][$fapprkey];

  $org = mysqli_real_escape_string($con, $_POST['org_id']);

  $loc = mysqli_real_escape_string($con, $_POST['loc_id']);

  $month = mysqli_real_escape_string($con, $_POST['month']);

  $ddoc = mysqli_real_escape_string($con, $_POST['deduction_id']);

  $verify_amount = $_REQUEST['vrfya'][$fapprkey];

  $appr_time = date('Y-m-d H:i:s');


  $appr_prsn = $_SESSION['ERP_SESS_ID'];

  $appr_msg = mysqli_real_escape_string($con, $_POST['message']);


  $vrfyappr_deduction = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET created_on= '$appr_time',`appr_status`='2', `appr_amount`='$verify_amount',`appr_time` = '$appr_time', `appr_prsn` = '$appr_prsn',`appr_msg` = '$appr_msg'  WHERE org_id='$org' AND loc_id='$loc' AND month='$month' AND deduction_id='$ddoc' AND id = '$id'");
  if($vrfyappr_deduction){
   //header("Location:mng_deduction_statement.php");

    // notification part
    $uid = mysqli_fetch_object(mysqli_query($con,"SELECT id FROM `hr_monthly_deduction_test` ORDER BY created_on DESC LIMIT 1"));
    $notificationmsg = "Deduction Verified By ".$_SESSION['ERP_SESS_FULLNAME'];

    sendWfnotification($con,$notificationmsg,$uid->id,"Deduction Process",'','',$appr_prsn,"hr/deduction_new/mng_deduction_statement.php",'');
    if($_POST['flw_id'] == 'papp'){ echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";}
    else{ echo "<script>window.location.href='mng_deduction_statement.php';</script>";}

  }
}

}

else{
	$echomsg='Please select atleast one row.';
}


}
?>


    <script>
        $(document).ready(function() {
            $('#select-all').click(function() {
                var checked = this.checked;
                $('input[type="checkbox"]').each(function() {
                    this.checked = checked;
                });
            })
        });
    </script>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"> Approval of Deduction
                   <span class="float-right list_icon mt-1">
                      <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                   </span>
                </h4>
            </div>
        </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
     <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;><b>".$echomsg."</b></i>"; } ?>
    </div>

 <!-- /.row -->
 <div class="row" style="margin-top:10px; ">
    <!-- Body Starts Here -->
                <?php
                    $f_month = $_GET['month']; // f for finance
                    $f_org = $_GET['org'];
                    $f_loc = $_GET['loc'];
                    $fddoc_type = $_GET['ddoc_type'];
                    $ftch_status = mysqli_query($con,"SELECT x.id,x.approval_status,x.approval_stage FROM `hr_monthly_deduction_test` x WHERE x.deduction_id = '$fddoc_type' AND x.loc_id = '$f_loc' AND x.org_id = '$f_org' AND x.month = '$f_month'  GROUP BY x.loc_id, x.org_id, x.month");
                    $ftchstatus_rs = mysqli_fetch_object($ftch_status);
                    if($ftchstatus_rs->approval_status == '0' || $ftchstatus_rs->approval_status == '2'  || $ftchstatus_rs->approval_status == '4') {
                ?>
                        <!--  Direct Approval and Recheck-->
                         <!--action="approve_deduction.php"-->
                        <form method="post">
                            <input type="hidden" name="ded_id" value="<?=$fddoc_type;?>">
                            <input type="hidden" name="stage" value="<?=$_GET['stage'];?>">
                            <input type="hidden" name="ddcn_id" value="<?=$_GET['ddoc_type'];?>">

                            <div class="panel panel-default ">
                                <input type="hidden" id="getCount">
                                <input type="hidden" id="idsVls_dd">
                                <table class="table table-striped table responsive">

                                    <tr>
                                        <th><input type="checkbox" class="ddAll" id="select-all" value=""> &nbsp;All</th>
                                        <th>Sl. No.</th>

                                        <th>Employee</th>

                                        <th>Department</th>

                                        <th>Deduction Type</th>

                                        <th>Amount</th>

                                        <th>Check Amount</th>

                                    </tr>
                                    <?php

                    					$f_month = $_GET['month'];
                                        $f_org = $_GET['org'];
                                        $f_loc = $_GET['loc'];
                                        $fddoc_type = $_GET['ddoc_type'];
                                        $salary_ids = array();
                                        $check_data = (mysqli_query($con, "SELECT m.id,m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_salary_processing m ,hr_employee_salary_report n WHERE m.month = '$f_month' AND m.org_nm = '$f_org' AND m.loc_id = '$f_loc' AND m.status<>'1' AND m.id = n.unique_id"));

                                        while($row = mysqli_fetch_assoc($check_data)){
                                            $salary_ids[] = $row['emp_id'];
                                        }
    					                // fETCHING DATA FROM SRVC REGISTER ON ORG AND LOC
                                        $all_recf = mysqli_query($con,"SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc')");
                                        $i='1';
                                        $dataIds = '';
                                        // echo '<pre>';print_r(mysqli_fetch_object($all_recf));exit();

                                        while($allrec_fetchf = mysqli_fetch_object($all_recf)) {

                                        $emp_srvc_id = $allrec_fetchf->id;
                                          $dataIds .= $emp_srvc_id.',';
                                        $mddct_recf = mysqli_query($con,"SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, z.`rchk_amount`,z.`verified_amount`,z.`appr_amount`, x.`deduction_id`, y.`deduction_type` FROM `hr_monthly_deduction_test` x, `hr_monthly_deduction_list_test` z, `hr_mstr_deductions` y WHERE x.`uniqueid`=z.`uniqueid` AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$f_org ' AND x.`loc_id` = '$f_loc' AND x.`deduction_id` = '$fddoc_type' AND x.`month` = '$f_month'");

                                        $mddctrec_fetchf = mysqli_fetch_object($mddct_recf);

                                        if (mysqli_num_rows($mddct_recf) > 0) {
                                    ?>

                                        <tr>
                                            <td>
                                                <input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
                                                <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
                                                <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                               <?php
                                               $emp_data = '';
                                               $ftchnmqry1 = mysqli_query($con, "SELECT id,ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddctrec_fetchf->emp_srvc_reg_id'");
                                                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                                                    if($ftchnmres1->ref_id != 0){
                                                        $emp_data = $ftchnmres1->id;
                                                    } else{
                                                      $ftchnmqry = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                                      $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                                        $emp_data = $ftchnmres->id;
                                                    }
                                               ?>
                                                <input type="checkbox" name="update[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" class="form-check-input ddCheck" id="listId_<?=$i?>" value="<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>" checked >

                                            </td>

                                            <td><?php echo $i;?></td>
                                            <td>
                                                <?php
                                                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddctrec_fetchf->emp_srvc_reg_id'");
                                                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                                                    if($ftchnmres1->ref_id != 0){
                                                        echo $ftchnmres1->emp_name;
                                                    } else {
                                                      $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                                      $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                                      echo $ftchnmres->fullname;
                                                    }
                                                ?>
                                            </td>

                                            <td><?php echo $allrec_fetchf->dept_name;  ?></td>
                                            <td><?php echo $mddctrec_fetchf->deduction_type;  ?></td>

                                            <td>
                                                <input type="text"  name="appra[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php
                                                if(in_array($emp_data, $salary_ids)){
                                                    echo '0.00';
                                                }else{
                                                    if(($ftchstatus_rs->approval_status == '2' || $ftchstatus_rs->approval_status == '4') && $mddctrec_fetchf->verified_amount !='0.00')
                                                    { echo $mddctrec_fetchf->verified_amount; }
                                                    else{ echo $mddctrec_fetchf->amount; }
                                                }
                                                ?>" style="width:150px;" readonly>
                                            </td>
                                            <td>
                                                <?php if(in_array($emp_data, $salary_ids)){ ?>
                                                    <input type="text" name="rchka[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" class="form-check-input" value="0.00" style="width:150px;" readonly>
                                                <?php } else { ?>
                                                    <input type="text" name="rchka[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="" style="width:150px;" >
                                                <?php } ?>
                                            </td>

                                        </tr>

                                    <?php } else { ?>

                                        <tr>
                                            <td>
                                                <input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
                                                <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
                                                <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                                <input type="hidden" name="stage" class="form-check-input" value="<?php echo $ftchstatus_rs->approval_stage; ?>">
                                                <input type="hidden" name="loc_type" class="form-check-input" value="<?php echo $allrec_fetchf->loc_type;  ?>">
                                                <input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetchf->department_id;  ?>">
                                                <input type="checkbox" name="update[<?php echo $allrec_fetchf->id; ?>]" class="form-check-input " value="<?php echo $allrec_fetchf->id; ?>" >
                                            </td>
                                            <td><?php echo $i;?></td>
                                            <td>
                                                <?php
                                                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$allrec_fetchf->id'");
                                                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                                                    if($ftchnmres1->ref_id != 0){
                                                        echo $ftchnmres1->emp_name;
                                                    } else{
                                                      $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                                      $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                                      echo $ftchnmres->fullname;
                                                    }
                                                ?>

                                            </td>
                                            <td><?php echo $allrec_fetchf->dept_name;  ?></td>
                                            <td>
                                                <?php
                                                  $ddoctyp_name = mysqli_query($con,"SELECT y.`deduction_type` FROM `hr_monthly_deduction_test` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$fddoc_type'  ");
                                                  $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
                                                  echo $ddoctypname_fetch->deduction_type;
                                                ?>

                                            </td>

                                            <td><?php echo 'N/A' ?></td>
                                            <td>
                                                <input type="text" name="rchka[<?php echo $allrec_fetchf->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only" class="form-check-input " style="width:150px;">
                                            </td>
                                        </tr>

                                    <?php } $i++; } ?>
                                    <input type="hidden" id="saveAllIdsVls_dd" value="<?=$dataIds?>">
                                </table>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-8 col-md-8 col-sm-6 col-xs-6">
                                  <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                                  <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control " name="message" placeholder="Add any message here." style="margin-bottom:15px;" required></textarea>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                    <?php if($ftchstatus_rs->approval_status != '4') { ?>
                                        <input type="submit" name="holddoction" value="Hold" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >
                                    <?php } ?>
                                        <input type="submit" name="rejectddoction" value="Reject" class="btn btn-danger btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >
                                        <input type="submit" name="rechkddoction" value="Recheck" class="btn btn-info btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >
                                        <input type="submit" name="apprddoction" value="Approve" class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:90px;" >
                                </div>
                            </div>
                        </form>
                    <?php } if($ftchstatus_rs->approval_status == '1') { ?>
                            <!--  Direct Approval and Recheck-->
                             <!--action="approve_deduction.php"-->
                            <form method="post" >
                              <div class="panel panel-default ">


                                  <table class="table table-striped table responsive">

                                     <tr>
                                        <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
                                        <th>Sl. No.</th>

                                        <th>Employee</th>

                                        <th>Department</th>

                                        <th>Deduction Type</th>

                                        <th>Amount</th>

                                        <th>Check Amount</th>

                                    </tr>

                                    <?php
                    					$f_month = $_GET['month']; // f for finance
                                        $f_org = $_GET['org'];
                                        $f_loc = $_GET['loc'];
                                        $fddoc_type = $_GET['ddoc_type'];


					               // fETCHING DATA FROM SRVC REGISTER ON ORG AND LOC
                                    $all_recf = mysqli_query($con,"SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status='1' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status='1' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc')");


                                        $i='1';
  while($allrec_fetchf = mysqli_fetch_object($all_recf))//CHECKING ID IN LOOP
  {

      $emp_srvc_id = $allrec_fetchf->id;

      $mddct_recf = mysqli_query($con,"SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, z.`rchk_amount`,z.`verified_amount`, x.`deduction_id`,x.`approval_status`, y.`deduction_type` FROM `hr_monthly_deduction_test` x, `hr_monthly_deduction_list_test` z, `hr_mstr_deductions` y WHERE x.`uniqueid`=z.`uniqueid` AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$f_org ' AND x.`loc_id` = '$f_loc' AND x.`deduction_id` = '$fddoc_type' AND x.`month` = '$f_month'");
      $mddctrec_fetchf = mysqli_fetch_object($mddct_recf);
                       if (mysqli_num_rows($mddct_recf) > 0) {//CHECKING ID EXIST OR NOT
                           ?>

                           <tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
                                <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
                                <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                <input type="checkbox" name="update[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" class="form-check-input" value="<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>" checked style="pointer-events: none;">

                            </td>

                            <td><?php echo $i;?></td>
                            <td><?php

                            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddctrec_fetchf->emp_srvc_reg_id'");
                            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                            if($ftchnmres1->ref_id != 0){
                                echo $ftchnmres1->emp_name;
                            } else{
                              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                              $ftchnmres = mysqli_fetch_object($ftchnmqry);
                              echo $ftchnmres->fullname;
                          }

                      ?></td>

                      <td><?php echo $allrec_fetchf->dept_name;  ?></td>
                      <td><?php echo $mddctrec_fetchf->deduction_type;  ?></td>

                      <td><input type="text"  name="appra[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php if($mddctrec_fetchf->approval_status == '1' && $mddctrec_fetchf->verified_amount != '0.00'){ echo $mddctrec_fetchf->verified_amount; }else{echo $mddctrec_fetchf->amount;}?>" style="width:150px;" readonly></td>



                      <td><input type="text" name="rchka[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php echo $mddctrec_fetchf->rchk_amount; ?>" style="width:150px;"></td>

                  </tr>



              <?php }
              else{?>

                  <tr>
                    <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
                        <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                        <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
                        <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                        <input type="hidden" name="loc_type" class="form-check-input" value="<?php echo $allrec_fetchf->loc_type;  ?>">
                        <input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetchf->department_id;  ?>">
                        <input type="checkbox" name="update[<?php echo $allrec_fetchf->id; ?>]" class="form-check-input " value="<?php echo $allrec_fetchf->id; ?>" >

                    </td>
                    <td><?php echo $i;?></td>
                    <td><?php

                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$allrec_fetchf->id'");
                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                    if($ftchnmres1->ref_id != 0){
                        echo $ftchnmres1->emp_name;
                    } else{
                       $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                       $ftchnmres = mysqli_fetch_object($ftchnmqry);
                       echo $ftchnmres->fullname;
                   }

               ?></td>
               <td><?php echo $allrec_fetchf->dept_name;  ?></td>
               <td><?php

               $ddoctyp_name = mysqli_query($con,"Select y.`deduction_type` FROM `hr_monthly_deduction_test` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$fddoc_type'  ");
               $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
               echo $ddoctypname_fetch->deduction_type; ?></td>


               <td><?php echo 'N/A' ?></td>
               <td><input type="text" name="rchka[<?php echo $allrec_fetchf->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"   class="form-check-input " style="width:150px;"></td></tr>



           <?php }
           $i++;} ?>

       </table>



   </div>
   <div class="col-lg-12">
      <div class="col-lg-4">
          <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
          <lable for="message"><b>Message:</b> </lable>
          <textarea col="70" row="70" class="form-control " name="message" placeholder="Add any message here." style="margin-bottom:15px;" required></textarea>
      </div>
          <div class="col-lg-8">
            <input type="submit" name="rechkddoction" value="Recheck" class="btn btn-primary btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >
            <input type="submit" name="apprddoction" value="APPROVED"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:90px;" >

            </div>
        </div>
    </form>
        <?php } ?>
        <?php
        $month = $_GET['month'];
        $org = $_GET['org'];
        $loc = $_GET['loc'];
        $ddoc_type = $_GET['ddoc_type'];

        $unique_id1 = $ddoc_type.'-'.$month.'-'.$org.'-'.$loc;
        $unique_id = str_replace(' ', '', $unique_id1);

      $ttl = mysqli_query($con , "SELECT * FROM hr_deduction_history WHERE dedctn_id = '$unique_id' ORDER BY `id` DESC");
      if (mysqli_num_rows($ttl) > 0){
    ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
              <div class="panel-heading bg-dark">
                  <h5 class="fw-bolder m-0">Approver Action Message:</h5>
              </div>
              <div class="panel-body">
                  <div class="panel-group" id="accordion">
                      <div class="panel panel-default">
                          <div class="panel-heading">
                              <h4 class="panel-title">
                                  <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                              </h4>
                          </div>
                          <div id="collapseOne" class="panel-collapse collapse in">
                               <div class="panel-body">
                                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       <div class="table-responsive">
                                           <table class="table table-striped table-bordered table-hover">
                                              <thead>
                                                 <tr class="bg-success">
                                                    <th style="width: 73px;">Sl.NO</th>
                                                    <th>Status</th>
                                                    <th>Action By</th>
                                                    <th>Date</th>
                                                    <th>Message</th>
                                                    <th>IP Address</th>
                                                 </tr>
                                              </thead>
                                              <tbody>
                                                <?php
                                                  $query_action = mysqli_query($con , "SELECT * FROM hr_deduction_history WHERE dedctn_id = '$unique_id' ORDER BY `id` DESC");
                                                    $i=1;
                                                    while($fatch=mysqli_fetch_object($query_action)){
                                                ?>
                                                    <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td class="text-warning2 fw-bolder">
                                                        <?php
                                                            if($fatch->stage_remark == NULL){
                                                              if($fatch->approval_status == 4){ echo "Hold";
                                                              }else if($fatch->approval_status == 0){ echo "Initial";
                                                              }else if($fatch->approval_status == 6){ echo "Reject";
                                                              }else if($fatch->approval_status == 3){ echo "Recheck Request";
                                                              }else if($fatch->approval_status == 2){echo "Approve";
                                                              }else if($fatch->approval_status == 1){echo "Final Approval";
                                                              }else { echo $fatch->massages; }
                                                           } else {
                                                              echo $fatch->stage_remark;
                                                           }
                                                        ?>
                                                    </td>
                                                    <td><?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->raise_prsn'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                    <td><?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on; ?></td>
                                                    <td><?php echo $fatch->message;?></td>
                                                    <td><?php echo $fatch->ip_address;?></td>
                                                 </tr>
                                                <?php $i++; } ?>
                                              </tbody>
                                           </table>
                                        </div>
                                     </div>
                                </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
        </div>
    <?php } ?>
                                    <!-- //Body Ends Here -->
                                </div><!--Table body-->


                                <!-- /.row -->
                            </div>
                            <!-- /#page-wrapper -->
                            <?php require_once('../../new_footer.php'); ?>
