<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once ('../../../workflownotif.php');
    include_once('../../../approvalmatrixfunction.php');

if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];

    $ERP_SESS_ID = $_SESSION['ERP_SESS_ID'];
    $sessionid = $ERP_SESS_ID;
    $crntDateTime = date('Y-m-d h:i:s');
    $crntDate = date('Y-m-d');
    $crntMY = date('m-Y');
    $crntM = date('m');
    $crntY = date('Y');

}


if ($action=='sessionArrayCheck') {
    print_r($_SESSION);
}
if ($action=='valuesCheck') {
    print_r($_REQUEST);
}

if($action=='dprEmployeeFormDataSubmit'){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    // $from_date = date('Y-m-d', strtotime(str_replace('/','-',$_REQUEST['from_date'])));
    // $to_date = date('Y-m-d', strtotime(str_replace('/','-',$_REQUEST['to_date'])));

    $from_date = $_REQUEST['from_date'];
    $to_date = $_REQUEST['to_date'];

    // `request_no`, 
    $insertQry = "INSERT INTO `hr_dpr_emp_main`(`from_date`, `last_relaxation_date`, `created_by`) VALUES ('$from_date','$to_date','$sessionid')";
    $insertQryRes = mysqli_query($con, $insertQry);
    if($insertQryRes){
        $insertId = mysqli_insert_id($con);
        $slVls_a = str_pad($insertId,'5',"0", STR_PAD_LEFT);
        $request_no = "DPR/AEMP/".$slVls_a; //"DPR/AEMP/00005" "DPR/CEMP/00005"
        $checkQry = "UPDATE hr_dpr_emp_main SET request_no='$request_no' WHERE id='$insertId'";
        $checkQry_a = mysqli_query($con, $checkQry);
        $remarks = 'Request Raised';
        $insertQry = "INSERT INTO `hr_dpr_emp_main_history`(`main_dpr_id`, `request_no`, `from_date`, `last_relaxation_date`, `created_by`, `action_by`, `remarks`) VALUES ('$insertId','$request_no','$from_date','$to_date','$sessionid','$sessionid','$remarks')";
        $insertQryRes = mysqli_query($con, $insertQry);
    
        for($i='0'; $i < count($_REQUEST['emp_name_list']); $i++){
            $empIds = $_REQUEST['emp_name_list'][$i];
            $positionVls = $_REQUEST['positionVls'][$i];
            $deptVls = $_REQUEST['deptVls'][$i];
            $orgVls = $_REQUEST['orgVls'][$i];
            $locVls = $_REQUEST['locVls'][$i];
            $reasonVls = $_REQUEST['reasonVls'][$i];
            $insertQry = "INSERT INTO `hr_dpr_emp_list`(`emp_id`, `main_request_no`, `position`, `dept_id`, `org_id`, `loc_id`, `emp_reason`) VALUES ('$empIds','$request_no','$positionVls','$deptVls','$orgVls','$locVls','$reasonVls')";
            $insertQryRes = mysqli_query($con, $insertQry);
        }

        //--------Notification
        $created_on = date('Y-m-d H:i:s');
        $url = 'master_hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $stage_no = $status = 0;
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $emp_id);
        $notificationmsg = "DPR Relax request no : ".$request_no." is pending for approve on your site.";
        saveNotice($con, $insertId, "DPR Relax Request", "0", "master_hr/dpr_relax/dpr_emp_approval_list.php", "0", $notificationmsg, $reciever, $emp_id, $created_on);
        //--------/Notification
        $res = '1';
    }else{
        $res = '0';
    }
    echo $res;
}


if($action=='dprEmployeeFormDataUpdate'){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $getIds = $_REQUEST['getIds'];
    $from_date = $_REQUEST['from_date'];
    $to_date = $_REQUEST['to_date'];
    $appr_sec_menu_id = $_REQUEST['appr_sec_menu_id'];
    $appr_sec_stage_no = $_REQUEST['appr_sec_stage_no'];

    $selectQry = mysqli_query($con, "SELECT * FROM hr_dpr_emp_main WHERE id='$getIds'");
    $rows = mysqli_fetch_object($selectQry);
    $request_no = $rows->request_no;

    $deleteQry = "DELETE FROM hr_dpr_emp_list WHERE main_request_no='".$request_no."'";
    $deleteQryRes = mysqli_query($con, $deleteQry);
    if($deleteQryRes){
        $checkQry = "UPDATE hr_dpr_emp_main SET from_date='$from_date',last_relaxation_date='$to_date',status='0',stage='0' WHERE id='$getIds'";
        $checkQry_a = mysqli_query($con, $checkQry);

        //***************** */
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$appr_sec_menu_id'");
        $getrecid = mysqli_fetch_object($recordetails);
        $parent_id = $getrecid->id;
        if ($cashstatus == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $appr_sec_stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
            $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
        }
        //***************** */
        $remarks = 'Request Raised';
        $insertQry = "INSERT INTO `hr_dpr_emp_main_history`(`main_dpr_id`, `request_no`, `from_date`, `last_relaxation_date`, `created_by`, `action_by`, `remarks`) VALUES ('$getIds','$request_no','$from_date','$to_date','$sessionid','$sessionid','$remarks')";
        $insertQryRes = mysqli_query($con, $insertQry);

        for($i='0'; $i < count($_REQUEST['emp_name_list']); $i++){
            $empIds = $_REQUEST['emp_name_list'][$i];
            $positionVls = $_REQUEST['positionVls'][$i];
            $deptVls = $_REQUEST['deptVls'][$i];
            $orgVls = $_REQUEST['orgVls'][$i];
            $locVls = $_REQUEST['locVls'][$i];
            $reasonVls = $_REQUEST['reasonVls'][$i];
            $insertQry = "INSERT INTO `hr_dpr_emp_list`(`emp_id`, `main_request_no`, `position`, `dept_id`, `org_id`, `loc_id`, `emp_reason`) VALUES ('$empIds','$request_no','$positionVls','$deptVls','$orgVls','$locVls','$reasonVls')";
            $insertQryRes = mysqli_query($con, $insertQry);
        }
        //--------Notification
        $created_on = date('Y-m-d H:i:s');
        $url = 'master_hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $stage_no = $status = 0;
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $emp_id);
        $notificationmsg = "DPR Relax request no : ".$request_no." is pending for approve on your site.";
        saveNotice($con, $getIds, "DPR Relax Request", "0", "master_hr/dpr_relax/dpr_emp_approval_list.php", "0", $notificationmsg, $reciever, $emp_id, $created_on);
        //--------/Notification
        $res = '1';
    }else{
        $res = '0';
    }
    echo $res;
}


//----------------------------------------------Cancel
if($action=='cancel_dpr_req_no_check'){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $dprEmp_req_no = $_REQUEST['dprEmp_req_no'];
    $dpr_emp_list = $_REQUEST['dpr_emp_list'];
    $empId = explode(',',$dpr_emp_list);

    $insertQry = "INSERT INTO `hr_dpr_emp_cancel`(`request_no`, `created_by`) VALUES ('$dprEmp_req_no','$sessionid')";
    $insertQryRes = mysqli_query($con, $insertQry);
    if($insertQryRes){
        $insertId = mysqli_insert_id($con);
        $slVls_a = str_pad($insertId,'5',"0", STR_PAD_LEFT);
        $request_no = "DPR/CEMP/".$slVls_a;
        $checkQry = "UPDATE hr_dpr_emp_cancel SET cancel_request_no='$request_no' WHERE id='$insertId'";
        $checkQry_a = mysqli_query($con, $checkQry);
        $remarks = 'Request Raised';
        $insertQry_a = "INSERT INTO `hr_dpr_emp_cancel_history`(`cancel_dpr_id`, `request_no`, `created_by`, `remarks`, `ip_addr`) VALUES ('$insertId','$request_no','$sessionid','$remarks','$ip_addr')";
        mysqli_query($con, $insertQry_a);
        for($i='0'; $i<count($empId); $i++){
            $insertQry_b = "UPDATE `hr_dpr_emp_list` SET `cancel_request_no`='$request_no',`cancel_created_on`='$crntDateTime' WHERE `main_request_no`='$dprEmp_req_no' AND `emp_id`='".$empId[$i]."'";
            mysqli_query($con, $insertQry_b);
        }
        //--------Notification
        $created_on = date('Y-m-d H:i:s');
        $url = 'master_hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $stage_no = $status = 0;
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $emp_id);
        $notificationmsg = "DPR Relax cancel request no : ".$request_no." is pending for approve on your site.";
        saveNotice($con, $insertId, "DPR Cancel Request", "0", "master_hr/dpr_relax/dpr_cancel_approval_list.php", "0", $notificationmsg, $reciever, $emp_id, $created_on);
        //--------/Notification
        $res = '1';
    }else{
        $res = '0';
    }
    echo $res;
}

if($action=='cancel_dpr_details_Update'){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $dprEmp_req_no = $_REQUEST['dprEmp_req_no'];
    $dpr_emp_list = $_REQUEST['dpr_emp_list'];
    $empId = explode(',',$dpr_emp_list);

    $selectQry = mysqli_query($con, "SELECT * FROM hr_dpr_emp_cancel WHERE cancel_request_no='$dprEmp_req_no'");
    $rows = mysqli_fetch_object($selectQry);
    $cnclIds = $rows->id;
    $main_request_no = $rows->request_no;

    $updateQry = "UPDATE hr_dpr_emp_list SET cancel_request_no=NULL WHERE cancel_request_no='".$dprEmp_req_no."'";
    $updateQryRes = mysqli_query($con, $updateQry);
    if($updateQryRes){
        $remarks = 'Request Updated';
        $insertQry_a = "INSERT INTO `hr_dpr_emp_cancel_history`(`cancel_dpr_id`, `request_no`, `created_by`, `action_by`, `remarks`, `ip_addr`) VALUES ('$cnclIds','$dprEmp_req_no','$sessionid','$sessionid','$remarks','$ip_addr')";
        mysqli_query($con, $insertQry_a);
        for($i='0'; $i<count($empId); $i++){
            $insertQry_b = "UPDATE `hr_dpr_emp_list` SET `cancel_request_no`='$dprEmp_req_no',`cancel_created_on`='$crntDateTime' WHERE `main_request_no`='$main_request_no' AND `emp_id`='".$empId[$i]."'";
            mysqli_query($con, $insertQry_b);
        }
        //--------Notification
        $created_on = date('Y-m-d H:i:s');
        $url = 'master_hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $stage_no = $status = 0;
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $emp_id);
        $notificationmsg = "DPR Relax cancel request no : ".$dprEmp_req_no." is pending for approve on your site.";
        saveNotice($con, $cnclIds, "DPR Cancel Request", "0", "master_hr/dpr_relax/dpr_cancel_approval_list.php", "0", $notificationmsg, $reciever, $emp_id, $created_on);
        //--------/Notification
        $res = '1';
    }else{
        $res = '0';
    }
    echo $res;
}



?>