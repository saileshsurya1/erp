<?php
    require_once('../../config.php');
    $filename = 'payment_approval.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "Request No.", "Request By", "Request for.", "Total amount", "Project", "Department", "Purpose", "Request Date", "Status", "Status Details");
    fputcsv($file, $column_headers);
    $sessionid = $_GET['empid'];    
    $atrg =  $_GET['rngid'];
    $stat = $_GET['statid'];
    if(isset($_GET['statid']) && isset($_GET['rngid'])) 
    {
        $stat = mysqli_real_escape_string($con, $_GET['statid']);
        $atrg = mysqli_real_escape_string($con, $_GET['rngid']);
        if ($stat == "pending")
        {
        $paystat = "(x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6')";
        }
        else 
        {
        $paystat = "(x.`is_approve_show`='4' OR x.`is_approve_show`='5')";
        }
    
        if ($atrg == 0) {
        $paystat .= '';
        }
        else 
        {
        $amntrngqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `id`='$atrg'");
        $amnt = mysqli_fetch_object($amntrngqr);
        $pyrq_minamt = $amnt->pyrq_minamt;
        $pyrq_maxamt = $amnt->pyrq_maxamt;
        if ($pyrq_maxamt == '')
        {
            $paystat .= ' AND x.`total_amount` > '.$pyrq_minamt;
        }
        else
        {
            $paystat .= ' AND (x.`total_amount` BETWEEN '.$pyrq_minamt.' AND '.$pyrq_maxamt.')';
        }
        }				
        $result1 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE $paystat AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='$sessionid'";       
    }    
    if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '')
    {        
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'"; 
    }else {       
        $dates = "";
    }     
    if (isset($_GET['rqst_fr']) && $_GET['rqst_fr'] != '') {        
        $rqst_fr = mysqli_real_escape_string($con, $_GET['rqst_fr']);
        $rqst_fr_condition = " AND x.`req_for` = '$rqst_fr'";
    } else {                             
        $rqst_fr_condition = "";
    }
    if (isset($_GET['rqst_by']) && $_GET['rqst_by'] != '') {
        $rqst_by = mysqli_real_escape_string($con, $_GET['rqst_by']);        
        $rqst_by_condition = " AND x.`req_by` = '$rqst_by'";
    } else {
        $rqst_by_condition = "";
    }
   
    if (isset($_GET['req_no']) && $_GET['req_no'] != '') {               
        $req_no = mysqli_real_escape_string($con, $_GET['req_no']);        
        $rqst_no_condition = " AND x.`req_no` = '$req_no'";
    } else {
        $rqst_no_condition = "";
    } 
    if (isset($_GET['pname']) && $_GET['pname'] != '') {               
        $pname = mysqli_real_escape_string($con, $_GET['pname']);  
        $pname_condition = " AND y.`pname` = '$pname'";       
    } else {
        $pname_condition = "";
    } 
    if (isset($_GET['purpose']) && $_GET['purpose'] != '') {               
        $purpose = mysqli_real_escape_string($con, $_GET['purpose']);        
        $purpose_condition = " AND x.`purpose` = '$purpose'";
    } else {
        $purpose_condition = "";
    } 
    if (isset($_GET['searchTamnt']) && $_GET['searchTamnt'] != '') {               
        $total_amount = mysqli_real_escape_string($con, $_GET['searchTamnt']);        
        $total_amount_condition = " AND x.`total_amount` = '$total_amount'";
    } else {
        $total_amount_condition = "";
    } 
    if (isset($_GET['dept_name']) && $_GET['dept_name'] != '') {               
        $dept_name = mysqli_real_escape_string($con, $_GET['dept_name']);        
        $dept_name_condition = " AND d.`dept_name` = '$dept_name'";
    } else {
        $dept_name_condition = "";
    } 
    if (isset($_GET['altbsurch']) && $_GET['altbsurch'] != '') {               
        $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);  
    } else {
        $altbsurch = "";
    }     
    $query .= " AND (
        x.created_on LIKE '%" . $altbsurch . "%' OR
        x.created_on LIKE '%" . $altbsurch . "%' OR
        x.req_for LIKE '%" . $altbsurch . "%' OR
        x.total_amount LIKE '%" . $altbsurch . "%' OR
        y.pname LIKE '%" . $altbsurch . "%' OR
        x.purpose LIKE '%" . $altbsurch . "%' OR
        d.dept_name LIKE '%" . $altbsurch . "%' OR
        x.req_no LIKE '%" . $altbsurch . "%' OR
        x.req_by LIKE '%" . $altbsurch . "%'
    )";    
    if ($stat == "pending")
        {       
        $paystat = "(x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6')";       
        }
        else 
        {        
        $paystat = "(x.`is_approve_show`='4' OR x.`is_approve_show`='5')";             
        }
        if ($atrg == 0) {      
        $paystat .= '';
        }
        else 
        {            
            $amntrngqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `id`='$atrg'");
            $amnt = mysqli_fetch_object($amntrngqr);
            $pyrq_minamt = $amnt->pyrq_minamt;
            $pyrq_maxamt = $amnt->pyrq_maxamt;
            if ($pyrq_maxamt == '')
            {             
                $paystat .= ' AND x.`total_amount` > '.$pyrq_minamt;
            }
            else
            {               
                $paystat .= ' AND (x.`total_amount` BETWEEN '.$pyrq_minamt.' AND '.$pyrq_maxamt.')';
            }
        }	
    $query1 = "SELECT x.*, a.`fullname`, y.`pname`, d.`dept_name` FROM `exp_payment_request` x
    JOIN `mstr_emp` a ON x.`req_for` = a.`id`
    JOIN `exp_pyrq_payaprv_emp` z ON z.`pyrq_amtid` = x.`amt_range_id`
    JOIN `prj_project` y ON y.`id` = x.`project_id`
    JOIN `hr_department` d ON d.`id`=x.`dept_id`
    WHERE $paystat $dates  $rqst_fr_condition $rqst_by_condition  $rqst_no_condition  $pname_condition $purpose_condition $total_amount_condition $dept_name_condition  AND x.`nxt_aprvl_stage` = z.`pyrq_stage` AND z.`pyrq_empnm` = '$sessionid' $query";  
    $result = mysqli_query($con, $query1);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
        $sqlqwerty=mysqli_query($con,"SELECT z.`fullname`, x.`req_by`, z.`id` FROM `exp_payment_request` x,`mstr_emp` z WHERE x.`req_by`=z.`id` AND x.`req_by`='$fetch->req_by' AND  x.`status`='1' ");        
        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        $stat = $fetch->is_approve_show;
        $status = '';
        if ($stat == 1) {
            $status .= "Request Raised";
        } else if ($stat == 2) {
            $status .= "Awaiting Approval";
        } else if ($stat == 3) {
            $status .= "Approved";
        } else if ($stat == 4) {
            $status .= "Hold";
        } else if ($stat == 5) {
            $status .= "Object";
        } else {
            $status .= "Reject";
        }
        $statusDetails = '';
        $expenditure = mysqli_query($con, "SELECT x.*, y.fullname FROM exp_pyrq_aprvl_rcrd x, mstr_emp y WHERE exp_pyrq_id='$fetch->id' AND x.aprvr_id=y.id ORDER BY x.id DESC LIMIT 1");
        $apprvrcd = mysqli_fetch_object($expenditure);
        if ($fetch->is_approve_show == 1 || $fetch->is_approve_show == 2) {
            $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(x.fullname) AS frstemp, y.* FROM mstr_emp x, exp_pyrq_payaprv_emp y WHERE x.id IN(y.pyrq_empnm) AND pyrq_amtid='$fetch->amt_range_id' AND pyrq_stage='$fetch->nxt_aprvl_stage'");
            $apprvdata = mysqli_fetch_object($apprvchk);
            $statusDetails .= "Pending With " . $apprvdata->frstemp . "";
        } elseif ($fetch->is_approve_show == 3) {
            $statusDetails .= "Approved by " . $apprvrcd->fullname . "";
        } elseif ($fetch->is_approve_show == 4) {
            $statusDetails .= "Hold by " . $apprvrcd->fullname . "";
        } elseif ($fetch->is_approve_show == 5) {
            $statusDetails .= "Object by " . $apprvrcd->fullname . "";
        } elseif ($fetch->is_approve_show == 6) {
            $statusDetails .= "Reject by " . $apprvrcd->fullname . "";
        }
        $sqlprojnm=mysqli_query($con,"SELECT pname,id from `prj_project` where id=$fetch->project_id");
        $prjnm = mysqli_fetch_object($sqlprojnm);
        if ($row->dept_id!="0") {
            $sqldept=mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");
            $deptnm = mysqli_fetch_object($sqldept);
           $department = $deptnm->dept_name; 
            }else{
            $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");
            $fetchdept = mysqli_fetch_object($deptquery);
            $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
            $fetchdptnm = mysqli_fetch_object($dptnmquery);
           $department = $fetchdptnm->dept_name;
            }         
        $data = array(
            $i,
            $fetch->req_no,
            $fetchqwerty->fullname,
            $fetch->fullname,
            $fetch->total_amount,
            $prjnm->pname,
            $department,
            $fetch->purpose,
            $fetch->created_on,  
            $status, $statusDetails
        );
        fputcsv($file, $data);  
        $i++;
    }
}
    fclose($file);
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");
    readfile($filename);
    unlink($filename);
    exit();
?>
