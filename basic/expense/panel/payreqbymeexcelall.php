<?php
    require_once('../../config.php');
    $filename = 'payment_request_allexcel.csv';
    $file = fopen($filename, 'w');    
    $column_headers = array("Sl.No.", "Request By.", "Request No", "Request for.","Debit Credit Balance","Bill Milestone", "Total amount", "Request by Employee code", "Request For Employee Code", "Credit Limit", "Project Name","Sub Project Name","Department Name", "Purpose", "Request Date","Organisation Name" , "Status", "Status Details");
    fputcsv($file, $column_headers);
    $tabid = $_GET['id'];
    $sessionid = $_GET['empid'];
    $url = "expense/panel/payreqbyme.php";
    $menuid = getMenuById($con, $url);
    $statusMapping = array(
        '1' => 'Approve',
        '0' => 'Pending',
        '2' => 'Pending',
        '3' => 'Recheck',
        '6' => 'Reject',
        '4' => 'Hold',
        '5' => 'Object'
    ); 
    //echo $tabid;exit; 
    if (($_GET['from_date'] != '' || $_GET['to_date'] != '' || $_GET['rqst_fr'] != '' || $_GET['rqst_by'] != '' || $_GET['req_no'] != '' || $_GET['searchTamnt'] != '' || $_GET['orgname'] != '' || $_GET['status'] != '' ||$_GET['purpose'] != '' || $_GET['altbsurch'] != '')) {
        $rqst_fr = mysqli_real_escape_string($con, $_GET['rqst_fr']);   
        $rqst_by = mysqli_real_escape_string($con, $_GET['rqst_by']);     
        $rqst_no = mysqli_real_escape_string($con, $_GET['req_no']);    
        $total_amount = mysqli_real_escape_string($con, $_GET['searchTamnt']);
        $org_name = mysqli_real_escape_string($con, $_GET['orgname']);
        $purpose = mysqli_real_escape_string($con, $_GET['purpose']);
        $status = mysqli_real_escape_string($con, $_GET['status']);
        $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);

        $query .= " AND (
            x.created_on LIKE '%" . $altbsurch . "%' OR
            x.created_on LIKE '%" . $altbsurch . "%' OR
            x.req_for LIKE '%" . $altbsurch . "%' OR
            x.total_amount LIKE '%" . $altbsurch . "%' OR    
            o.organisation LIKE '%" . $altbsurch . "%' OR  
            x.is_approve_show LIKE '%" . $altbsurch . "%' OR    
            x.purpose LIKE '%" . $altbsurch . "%' OR
            x.req_no LIKE '%" . $altbsurch . "%' OR
            x.req_by LIKE '%" . $altbsurch . "%'
        )";
        if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != ''){
            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
            $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
        }else {
            $dates = "";
        }  
        if($tabid == '10'){   
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone,x.dept_id,x.sub_project_id,y.fullname,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x, `mstr_emp` y,prj_organisation o,hr_department dep,prj_subproject sp  WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%' AND `req_no` LIKE '%$rqst_no%' AND `purpose` LIKE '%$purpose%' AND `total_amount` LIKE '%$total_amount%' AND x.`is_approve_show` LIKE '%$status%' AND o.`organisation` LIKE '%$org_name%'  AND x.`req_for`=y.`id` AND x.`prj_org_id`=o.`id` AND x.`dept_id` = dep.`id` AND x.`sub_project_id` = sp.`id`  ".$dates."  AND x.`is_approve_show` !='10' AND x.`req_by`= '" . $sessionid . "' $query ORDER BY x.`id` DESC"); 
        }else if($tabid == '6' || $tabid == '4'|| $tabid == '3'|| $tabid == '1' ){
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id,y.fullname,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x, `mstr_emp` y,prj_organisation o ,hr_department dep,prj_subproject sp    WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%' AND `req_no` LIKE '%$rqst_no%' AND `purpose` LIKE '%$purpose%' AND `total_amount` LIKE '%$total_amount%' AND x.`is_approve_show` LIKE '%$status%' AND o.`organisation` LIKE '%$org_name%'  AND x.`req_for`=y.`id` AND x.`prj_org_id`=o.`id` AND x.`dept_id` = dep.`id` AND x.`sub_project_id` = sp.`id` ".$dates." AND x.`is_approve_show`='".$tabid."'  AND x.`req_by`= '" . $sessionid . "'  $query ORDER BY x.`id` DESC");
        }else{
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id,y.fullname,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x, `mstr_emp` y,prj_organisation o,hr_department dep,prj_subproject sp    WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%' AND `req_no` LIKE '%$rqst_no%' AND `purpose` LIKE '%$purpose%' AND `total_amount` LIKE '%$total_amount%' AND x.`is_approve_show` LIKE '%$status%' AND o.`organisation` LIKE '%$org_name%'  AND x.`req_for`=y.`id` AND x.`prj_org_id`=o.`id` AND x.`dept_id` = dep.`id` AND x.`sub_project_id` = sp.`id` AND x.`req_by`= '" . $sessionid . "' ".$dates."  $query ORDER BY x.`id` DESC");
        }
    }
    else{
        if($tabid == '10'){
            
            //echo "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,prj_organisation o WHERE x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id` AND x.`req_by`='$sessionid'  ";exit;
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,prj_organisation o,hr_department dep,prj_subproject sp  WHERE x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id`AND x.`dept_id` = dep.`id` AND x.`sub_project_id` = sp.`id` AND x.`req_by`= '" . $sessionid . "' ORDER BY  x.id DESC ");
        }else if($tabid == '4'){  
           
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id,o.`organisation`,dep.dept_name,sp.spname,d.id AS detailsid,e.fullname AS fullname,emp.fullname AS fullname FROM exp_payment_request AS x LEFT JOIN exp_pyrq_aprvl_rcrd AS d ON x.id = d.exp_pyrq_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = d.aprvr_id  INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id`  WHERE x.is_approve_show = '4' AND d.aprvr_id  ='" . $sessionid . "' AND x.`req_by`= '" . $sessionid . "' GROUP BY x.id DESC");
        }else if($tabid == '0' ){
            
            // $stats = "(x.`is_approve_show` = '0' OR x.`is_approve_show` = '2')";
            // $totalapprovalstage =  getTotalapprovalstage($con, $menuid);
            // $sql = "SELECT s.id AS mainparentid,s.menu_id AS menuid,m.id AS detailstableid,m.stage_no AS stage_no,d.id AS employeetableid,d.emp_id AS employeeid FROM module_approval_matrix s RIGHT JOIN module_approval_matrix_details m on s.id = m.parent_id INNER JOIN module_approval_employee_details d ON d.parent_id = m.id WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
            // $res = mysqli_query($con, $sql);
            // $stage_details = mysqli_fetch_object($res);
            // $stage_no = $stage_details->stage_no;

            // if ($stage_no == 1){
            //     $stagevalue = 0;
            //     //echo "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE $stats AND  x.stg_count_progrs = '" . $stagevalue . "'";exit;
            //     $result =  mysqli_query($con,"SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE $stats AND  x.stg_count_progrs = '" . $stagevalue . "'");
            // }elseif ($stage_no == 0){
            //     $stagevalue = $totalapprovalstage - 1;
            //     //echo "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE $stats AND  (x.stg_count_progrs = '" . $stagevalue . "' or x.stg_count_progrs < '" . $stagevalue . "' AND x.is_approve_show='2')";exit;
            //     $result =  mysqli_query($con,"SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE $stats AND  (x.stg_count_progrs = '" . $stagevalue . "' or x.stg_count_progrs < '" . $stagevalue . "' AND x.is_approve_show='2')");
            // }else{
                
            //     $stagevalue = $stage_no - 1;
            //     // echo "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE (x.is_approve_show = '2' OR x.is_approve_show = '0')";exit;
            //     $result =  mysqli_query($con,"SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE (x.is_approve_show = '2' OR x.is_approve_show = '0')");
            // }

            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname,x.`created_by` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE (x.is_approve_show = '2' OR x.is_approve_show = '0')");        
        }else if($tabid == '6' ){
            
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE x.`is_approve_show` = '6' AND x.`created_by`= '" . $sessionid . "' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
        }else if($tabid == '3' ){
            
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE x.`is_approve_show` = '3' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
        }else if($tabid == '1' ){
            
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `hr_department` dep ON x.`dept_id` = dep.`id` WHERE x.`is_approve_show` = '1' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
        }else{
           
            $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.req_for_emp_code,x.dr_cr_balnc,x.credit_limit,x.bill_milestone ,x.dept_id,x.sub_project_id, a.`fullname`, b.`pname`,o.`organisation`,dep.dept_name,sp.spname,x.`created_by` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,prj_organisation o,hr_department dep,prj_subproject sp  WHERE x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id`AND x.`dept_id` = dep.`id` AND x.`sub_project_id` = sp.`id` AND  x.`is_approve_show` !='10' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC ");
        }
    }
    $total_results = mysqli_num_rows($result);

    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    //echo $result;exit;
    while ($fetch = mysqli_fetch_object($result)) {
        //echo 'hi';exit;
        $req_by = $fetch->req_by;
        $status = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
        $sqlqwerty = mysqli_query($con, "SELECT x.`req_by`, a.`fullname` FROM `exp_payment_request` x, `mstr_emp` a WHERE x.req_by = a.id AND x.req_by ='$req_by'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty); 
    
        if ($fetchqwerty) {
            $requesterFullname = $fetchqwerty->fullname;
        } 
        $billmilestoneid=$fetch->bill_milestone;
        if($billmilestoneid==0)
        { 
            $billmilestone = '0'; 
        }else{  
            $sqlbill=mysqli_query($con,"SELECT sub_bms from prj_sub_bms WHERE id=$billmilestoneid");
            $fetchbillmilestone=mysqli_fetch_object($sqlbill); 
            $billmilestone =  $fetchbillmilestone->sub_bms; 
        }
        $url = "expense/panel/payreqbyme.php";
        $menuid = getMenuById($con, $url);  
        $stat = $fetch->is_approve_show;  
        $stage_no = $fetch->stg_count_progrs; 
        $projectid= $fetch->project_id;
        $subprjectid= $fetch->sub_project_id;
        $requestamt = $fetch->total_amount;
        $table = "exp_pyrq_aprvl_rcrd ";
        $fieldname = "exp_pyrq_id";
        $refcolmn = "approve_status";
        $empid = $fetch->created_by;
        $refid = $fetch->id;
        $deptid = getdeptid($con, $empid);
        $approver_array=[];
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        $approver_array[] = $employeeid;
        //$payid =  $fetch->id ;
        // echo "SELECT id  FROM exp_pyrq_aprvl_rcrd WHERE exp_pyrq_id = '$payid' AND aprvr_id = '$sessionid' AND approve_status IN ('99','1','2') ";
        // print_r($refid);
        // echo "<br>";exit;
        if ($stat == 0) {
            $status = 'Request Raised';
            $color = 'color:orange';
        } else {
            $getfield = "action";
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $color = 'color:green';
        }
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
            $color1 = 'color:Red';
        } else {
            $data = statuswithother($con, 'exp_pyrq_aprvl_rcrd ', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
            $color1 = 'color:Green';
        }
        // $payid =  $fetch->id ;
        // $approval_count = mysqli_query($con, "SELECT id  FROM exp_pyrq_aprvl_rcrd WHERE exp_pyrq_id = '$payid' AND aprvr_id = '$sessionid' AND approve_status IN ('99','1','2')");
        // if(mysqli_num_rows($approval_count) == 0){
        //     $approver_values = explode(',', $employeeid);
           
        // }
        // if ($tabid == '0') {
        //     // echo $tabid;
        //     $payid =  $fetch->id ;
        //     //echo"SELECT id  FROM exp_pyrq_aprvl_rcrd WHERE exp_pyrq_id = '$payid' AND aprvr_id = '$sessionid' AND approve_status IN ('99','1','2')";exit;
        //     $approval_count = mysqli_query($con, "SELECT id  FROM exp_pyrq_aprvl_rcrd WHERE exp_pyrq_id = '$payid' AND aprvr_id = '$sessionid' AND approve_status IN ('99','1','2')");
        //     if(mysqli_num_rows($approval_count) == 0){
        //         $approver_values = explode(',', $employeeid);
    
        //     if (in_array($sessionid, $approver_values)) {
        //         $data = array($i,$requesterFullname, $fetch->req_no, $fetch->fullname,$fetch->dr_cr_balnc,$billmilestone,$fetch->total_amount,$fetch->req_by_emp_code,$fetch->req_for_emp_code, $fetch->credit_limit, $fetch->pname, $fetch->spname,$fetch->dept_name,$fetch->purpose,$fetch->created_on,$fetch->organisation,$status,$data);
        //         fputcsv($file, $data);
        //       //$i++;
        //     }}
        // }else if($tabid==3 || $tabid==4 || $tabid==6 || $tabid==1 || $tabid==10){
           
        //     $data = array($i,$requesterFullname, $fetch->req_no, $fetch->fullname,$fetch->dr_cr_balnc,$billmilestone,$fetch->total_amount,$fetch->req_by_emp_code,$fetch->req_for_emp_code, $fetch->credit_limit, $fetch->pname, $fetch->spname,$fetch->dept_name,$fetch->purpose,$fetch->created_on,$fetch->organisation,$status,$data);
        //     fputcsv($file, $data);
        //       //$i++;
        // }
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values) && $tabid==0 ){
            $data = array($i,$requesterFullname, $fetch->req_no, $fetch->fullname,$fetch->dr_cr_balnc,$billmilestone,$fetch->total_amount,$fetch->req_by_emp_code,$fetch->req_for_emp_code, $fetch->credit_limit, $fetch->pname, $fetch->spname,$fetch->dept_name,$fetch->purpose,$fetch->created_on,$fetch->organisation,$status,$data);
            fputcsv($file, $data);
        }else if($tabid==3 || $tabid==4 || $tabid==6 || $tabid==1 || $tabid==10){
            $data = array($i,$requesterFullname, $fetch->req_no, $fetch->fullname,$fetch->dr_cr_balnc,$billmilestone,$fetch->total_amount,$fetch->req_by_emp_code,$fetch->req_for_emp_code, $fetch->credit_limit, $fetch->pname, $fetch->spname,$fetch->dept_name,$fetch->purpose,$fetch->created_on,$fetch->organisation,$status,$data);
            fputcsv($file, $data);
        }
        $i++;
    }

    fclose($file);
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");
    readfile($filename);
    unlink($filename);
    exit();


    //get menu id from url
    function getMenuById($con,$menuurl){
        $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
        $getmenid = mysqli_fetch_object($getmenuid);
        $menuid = $getmenid->id;
        return $menuid;
    }
    //get department id from employee id
    function getdeptid($con,$employeeid){
        $deptdetails = mysqli_query($con, "SELECT x.department_id as department_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='".$employeeid. "' UNION (SELECT x.department_id as department_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='".$employeeid. "')");
        $deptcount = mysqli_num_rows($deptdetails);
        if($deptcount > 0){
            $deptcountdetails = mysqli_fetch_object($deptdetails);
            $departmentid = $deptcountdetails->department_id;
        }else{
            $departmentid = 0;
        }
        return $departmentid;
    }
    // function is used to check whether that menu have cash range related approval or non cash approval
    function Checkcashstatus($con,$menuid){
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $financial_status = $getapproval->financial_status;
        $cash_range = $getapproval->cash_range_req;
        if($financial_status == '1' && $cash_range == '1'){
          return 1;
        }else{
          return 0;
        }
    }
    function getdateformat($con){ // get currency form dynamic table
        $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");
        $getdate = mysqli_fetch_assoc($getdateformatdetails);
        return $getdate['value'];
    }
    //function is used to check total approval stage 
    function getTotalapprovalstage($con,$menuid,$min_amt='',$max_amt=''){
        $approvalmatrix = mysqli_query($con, "SELECT `id` FROM `module_approval_matrix` WHERE  `menu_id` = '".$menuid."'");
        $se = mysqli_num_rows($approvalmatrix);
        if($se > 0){
            $approvaldetails = mysqli_fetch_object($approvalmatrix);
            $parentid = $approvaldetails->id;
            $result = Checkcashstatus($con,$menuid);
          if($result == '0'){
            $search_stage = mysqli_query($con, "SELECT `id` FROM module_approval_matrix_details WHERE parent_id = '$parentid'");
            $totalstage = mysqli_num_rows($search_stage);
            return $totalstage;
          }else if($result == '1'){
            $search_stage = mysqli_query($con, "SELECT `id` FROM module_approval_matrix_details WHERE (min_amt = '$min_amt' OR min_amt < '$min_amt') AND (max_amt = '$max_amt' OR max_amt > '$max_amt') AND parent_id = '$parentid'");
            $totalstage = mysqli_num_rows($search_stage);
          }
        }else{
            $totalstage = 0;
        }
        return $totalstage;
    }
    // To Get emp name 
    function getEmpByName($con,$empdata)
    {
        $emparr=array();
        foreach ($empdata as $key => $value) {
            $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='".$value."'");
            $fthst = mysqli_fetch_object($splyqr);
            $emparr[]=$fthst->fullname;
        }
        if(count($emparr)>0){
            $emparray=$emparr;
        }else{
            $emparray="Not available";
        }
        return $emparray;
    }
    //Function to get approver name having postion type like DH, VH ,RA etc
    function getEmpIdAprv($con,$emp_type,$project_id='',$subproj_id='',$dept_id='',$reqby_id='')
    {
      if($emp_type == 'BH')
        {
           $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`bsnsunit_id`=y.`position` and y.`abbreviation`='$emp_type'
           ");
            $emplid = array();
            foreach($splrsql as $key => $value){
                $emplid[] = $value['head_name'];
            }
           return $employeeid = implode(",", $emplid);
        }else if($emp_type == 'ZH')
        {
           $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`zone_id`=y.`position` and y.`abbreviation`='$emp_type'
           ");
            $emplid = array();
            foreach($splrsql as $key => $value){
                $emplid[] = $value['head_name'];
            }
            return $employeeid = implode(",", $emplid);
        }else if($emp_type == 'DH')
        {
          $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id' ");
            $emplid = array();
            foreach($splrsql as $key => $value){
                $emplid[] = $value['head_name'];
            }
            return $employeeid = implode(",", $emplid);
        }else if($emp_type == 'VH')
        {
          $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id'");
            $emplid = array();
            foreach($splrsql as $key => $value){
                $emplid[] = $value['head_name'];
            }
            return $employeeid = implode(",", $emplid);
        }else if($emp_type == 'PM')
        {
          $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
            $emplid = array();
           foreach($splrsql as $key => $value){
             $emplid[] = $value['head_name'];
           }
           return $employeeid = implode(",", $emplid);
        }else if($emp_type == 'PI')
        {
            $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
            $emplid = array();
            foreach($splrsql as $key => $value){
                $emplid[] = $value['head_name'];
            }
           return $employeeid = implode(",", $emplid);
        }else if($emp_type == 'RA')
        {
            $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$reqby_id' AND y.`auth_dept`='$dept_id'");
            $emplid = array();
            foreach($splrsql as $key => $value){
                $emplid[] = $value['auth_emp_id'];
            }
           return $employeeid = implode(",", $emplid);
        }
    }
    function checkbutton($con, $menuid,$stage_no,$status,$project_id='',$subproj_id='',$dept_id='',$request_amount='',$gettable = '',$colfield1 = '',$refdata1 = '',$colfield2 = '',$colfield3 = '',$creat_by=''){ //   Button Open for Approve
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $financial_status = $getapproval->financial_status;
        $cash_range = $getapproval->cash_range_req;
        if($financial_status == '0'){
            if($status != '1' && $status != '6'){
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $stage_number = mysqli_num_rows($approval_sqrydtls);
                if($stage_number == 0){
                    $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0'");
                    $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                    $dtlsparentid = $getapproval_final->id;
                    if($getapproval_final->emp_type == 'IN'){
                        $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                        $emparray = array();
                        while($getempdtls = mysqli_fetch_object($approval_empdtls)){
                            $approval_count = mysqli_query($con,"SELECT *  FROM ".$gettable."  WHERE ".$colfield1."= ".$refdata1." AND ".$colfield2."= ".$sessionid." AND ".$colfield3." IN ('99','1','2') ");
                            $apcount = mysqli_num_rows($approval_count);
                            if( $apcount == 0){
                                $emparray[] = $getempdtls->emp_id;
                            }
                        }   
                        return $emparray = implode(", ", $emparray);
                    }else{
                        return  getEmpIdAprv($con,$getapproval_final->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                    }
                }else{
                    $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapproval_emp=mysqli_fetch_object($approval_emp);
                    $dtlsparentid_emp = $getapproval_emp->id;
                    if($getapproval_emp->emp_type == 'IN'){
                        $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid_emp'");
                        $emparray = array();
                        while($getempdtls = mysqli_fetch_object($approval_empdtls)){
                            $approval_count = mysqli_query($con,"SELECT *  FROM ".$gettable."  WHERE ".$colfield1."= ".$refdata1." AND ".$colfield2."= ".$sessionid." AND ".$colfield3." IN ('99','1','2') ");
                            $apcount = mysqli_num_rows($approval_count);
                            if( $apcount == 0){
                                $emparray[] = $getempdtls->emp_id;
                            }
                        }
                        return $emparray = implode(", ", $emparray);
        
                    }else{
                        return  getEmpIdAprv($con,$getapproval_emp->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                    }
                }
            }else{
                return 0;
            }
    
        }else if($financial_status == '1' && $cash_range == '1'){
            if($status != '1' && $status != '5'){
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $stage_number = mysqli_num_rows($approval_sqrydtls);
                if($stage_number == 0){
                    $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0'");
                    $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                    $dtlsparentid = $getapproval_final->id;
                    if($getapproval_final->emp_type == 'IN'){
                        $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                        $emparray = array();
                        while($getempdtls = mysqli_fetch_object($approval_empdtls)){       
                            $approval_count = mysqli_query($con,"SELECT *  FROM ".$gettable."  WHERE ".$colfield1."= ".$refdata1." AND ".$colfield2."= ".$sessionid." AND ".$colfield3." IN ('99','1','2') ");
                            $apcount = mysqli_num_rows($approval_count);
                            if( $apcount == 0){
                                $emparray[] = $getempdtls->emp_id;
                            }
                        }
                        return $emparray = implode(", ", $emparray);
                    }else{
                        return  getEmpIdAprv($con,$getapproval_final->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                    }
                }else{
                    $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapproval_emp=mysqli_fetch_object($approval_emp);
                    $dtlsparentid_emp = $getapproval_emp->id;
                    if($getapproval_emp->emp_type == 'IN'){
                        $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid_emp'");
                        $emparray = array();
                        while($getempdtls = mysqli_fetch_object($approval_empdtls)){
                            $approval_count = mysqli_query($con,"SELECT *  FROM ".$gettable."  WHERE ".$colfield1."= ".$refdata1." AND ".$colfield2."= ".$sessionid." AND ".$colfield3." IN ('99','1','2') ");
                            $apcount = mysqli_num_rows($approval_count);
                            if( $apcount == 0){
                                $emparray[] = $getempdtls->emp_id;
                            }
                        }
                        return $emparray = implode(", ", $emparray);
                    }else{
                        return  getEmpIdAprv($con,$getapproval_emp->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                    }
                }
            }else{
                return 0;
            }
        }
    }
    //List Status With
    function payliststatuswith($con,$menuid,$stage_no,$status,$project_id='',$subproj_id='',$dept_id='',$request_amount='',$creat_by=''){// For showing pending with
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $existCount = mysqli_num_rows($approval_sqry);
        if ($existCount == 1){
            $getapproval=mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $financial_status = $getapproval->financial_status;
            $cash_range = $getapproval->cash_range_req;
            if($parent_id != ''){
                if($financial_status != '1' || $financial_status == '1' && $cash_range != '1'){
                    if($status == '0' || $status == '2'){
                        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        $stage_count = mysqli_num_rows($approval_sqrydtls);
                        if($stage_count == 0){
                            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                            $emparray = array();
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $dtlsparentid = $getapprovaldtls->id;
                            if($getapprovaldtls->emp_type == 'IN'){
                                $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                while($getempdtls = mysqli_fetch_object($approval_empdtls)){
                                    $empappid = $getempdtls->emp_id;
                                    $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid."'");
                                    $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                    $emparray[] = $fetchempdtls->fullname;
                                }
                            }else{
                                $empdata = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                                $empdata=explode(',', $empdata);
                                $emparray=getEmpByName($con,$empdata);
                            }
                            return "Pending With ".$approver = implode(", ", $emparray);
                        }else{
                            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $emparray = array();
                            $dtlsparentid = $getapprovaldtls->id;
                            if($getapprovaldtls->emp_type == 'IN'){
                                $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                while($getempdtls = mysqli_fetch_object($approval_empdtls)){
                                    $empappid = $getempdtls->emp_id;               
                                    $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid."'");              
                                    $fetchempdtls = mysqli_fetch_object($empdtlsqry);            
                                    $emparray[] = $fetchempdtls->fullname;
                                }
                            }else{
                                $empdata = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                                $empdata=explode(',', $empdata);
                                $emparray=getEmpByName($con,$empdata);
                            }
                            return "Pending With ".$approver = implode(", ", $emparray);
                        }
                    }
                }else if($financial_status == '1' && $cash_range == '1'){
                    if($status == '0' || $status == '2'){
                        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        $stage_count = mysqli_num_rows($approval_sqrydtls);
                        if($stage_count == 0){
                            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND Stage_no = 0");
                            $emparray = array();
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $dtlsparentid = $getapprovaldtls->id;
                            if($getapprovaldtls->emp_type == 'IN'){
                                $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                while($getempdtls = mysqli_fetch_object($approval_empdtls)){
                                    $empappid = $getempdtls->emp_id;
                                    $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid."'");
                                    $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                    $emparray[] = $fetchempdtls->fullname;
                                }
                            }else{
                                $empdata = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                                $empdata=explode(',', $empdata);
                                $emparray=getEmpByName($con,$empdata);
                            }
                            return "Pending With ".$approver = implode(", ", $emparray);
                        }else{
                            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $emparray = array();
                            $dtlsparentid = $getapprovaldtls->id;
                            if($getapprovaldtls->emp_type == 'IN'){
                                $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                while($getempdtls = mysqli_fetch_object($approval_empdtls)){
                                    $empappid = $getempdtls->emp_id;
                                    $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid."'");
                                    $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                    $emparray[] = $fetchempdtls->fullname;
                                }
                            }else{
                                $empdata = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                                $empdata=explode(',', $empdata);
                                $emparray=getEmpByName($con,$empdata);
                            }
                            return "Pending With ".$approver = implode(", ", $emparray);
                        }
    
                    }
                }
            }else{
                $approver = "No One Assign To This";
                return $approver;
            }
        }else{
            $approver = "No One Assign To This";
            return $approver;
        }
    
    }
    //  Approver
    function getapprover($con,$menuid,$stage_no,$status,$project_id='',$subproj_id='',$dept_id='',$request_amount='',$creat_by=''){
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $financial_status = $getapproval->financial_status;
        $cash_range = $getapproval->cash_range_req;
        if($parent_id != ''){
            if($financial_status == '0' || ($financial_status == '1' && $cash_range == '0')){
                if($status == '0' || $status == '2'){
                    $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $stage_count = mysqli_num_rows($approval_sqrydtls);
                    if($stage_count == 0){
                        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                        $dtlsparentid = $getapprovaldtls->id;
                        if($getapprovaldtls->emp_type == 'IN'){
                            $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            $emplid = array();
                            foreach ($approval_empdtls as $key => $value) {
                                $emplid[] = $value['emp_id'];
                            }
                            return $employeeid = implode(",", $emplid);
                        }else{
                            return getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                        }
                    }else{
                        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                        $dtlsparentid = $getapprovaldtls->id;
                        if($getapprovaldtls->emp_type == 'IN'){
                            $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            $emplid = array();
                            foreach ($approval_empdtls as $key => $value) {
                                $emplid[] = $value['emp_id'];
                            }
                            return $employeeid = implode(",", $emplid);
                        }else{
                            return getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                        }
                    }
                }
            }else if($financial_status == '1' && $cash_range == '1'){
                if($status == '0' || $status == '2'){
                    $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $stage_count = mysqli_num_rows($approval_sqrydtls);
                    if($stage_count == 0){
                        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND Stage_no = 0");
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                        $dtlsparentid = $getapprovaldtls->id;
                        if($getapprovaldtls->emp_type == 'IN'){
                            $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            $emplid = array();
                            foreach ($approval_empdtls as $key => $value) {
                                $emplid[] = $value['emp_id'];
                            }
                            return $employeeid = implode(",", $emplid);
                        }else{
                            return getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                        }
    
                    }else{
                        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                        $dtlsparentid = $getapprovaldtls->id;
                        if($getapprovaldtls->emp_type == 'IN'){
                            $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            $emplid = array();
                            foreach ($approval_empdtls as $key => $value) {
                                $emplid[] = $value['emp_id'];
                            }
                            return $employeeid = implode(",", $emplid);
                        }else{
                            return getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id,$subproj_id,$dept_id,$creat_by);
                        }
                    }
                }
            }
    
        }else{
            return 0;
        }
    
    }
    function gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar='',$crt_empid='',$historytable='', $typefield = "",$typevalue="",$dtlstable="",$dtlsrefidcol="",$dtlsapprovercol="",$dtlsstatuscol="",$tblid="")
    {
        $emp_id = $_SESSION['ERP_SESS_ID'];
        /*$approval_sqrydtls = mysqli_query($con,"SELECT * FROM ".$table." WHERE ( ".$field ."= '2' OR ".$field ."= '0')");*/
        if($typefield != "" && $typevalue != ""){
            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM ".$table." WHERE ( ".$field ."= '2' OR ".$field ."= '0') AND ".$typefield." = '".$typevalue."'");
        }else{
            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM ".$table." WHERE ( ".$field ."= '2' OR ".$field ."= '0')");
        }
        $numchk=mysqli_num_rows($approval_sqrydtls);
        if($numchk>0){
            $k=0;
            $subprj_id_arr = array();
            $c_stsge=0;
            while($getapprovaldtls = mysqli_fetch_object($approval_sqrydtls)){
                if($sub_prjvar!=""){
                    $subprj_id=$getapprovaldtls->$sub_prjvar;
                    $prj_sql=mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$subprj_id' LIMIT 1");
                    $prj_res=mysqli_fetch_object($prj_sql);
                    $prj_id=$prj_res->pid;
                }else{
                    $prj_id="";
                    $subprj_id="";
                }
                $stage_no=$getapprovaldtls->$field2;
                $apval_status=$getapprovaldtls->$field;
                $refid=$getapprovaldtls->$tblid;
                //echo "SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'";
                $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                $getapproval=mysqli_fetch_object($approval_sqry);
                $parent_id = $getapproval->id;
                $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $stage_number = mysqli_num_rows($approval_sqrydtls1);
                if($stage_number==0){
                    $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                    $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                    $dtls_emp_type = $getapproval_final->emp_type;
                }else{
                    $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapproval_emp=mysqli_fetch_object($approval_emp);
                    $dtls_emp_type = $getapproval_emp->emp_type;
                }
                if($dtls_emp_type=="VH" || $dtls_emp_type=="DH" || $dtls_emp_type=="RA" ){
                    if($crt_empid!=""){
                        $creat_by=$getapprovaldtls->$crt_empid;
                        $dept_id=getdeptid($con,$creat_by);
                        $approvar=getapprover($con,$menuid,$stage_no,$apval_status,$prj_id,$subprj_id,$dept_id,"",$creat_by);
                    }else{
                        $dept_id="";
                        $creat_by="";
                        $approvar=getapprover($con,$menuid,$stage_no,$apval_status,$prj_id,$subprj_id,$dept_id,"",$creat_by);
                    }
                }else{
                    $dept_id="";
                    $creat_by="";
                    $approvar=getapprover($con,$menuid,$stage_no,$apval_status,$prj_id,$subprj_id,$dept_id,"",$creat_by);
                }
                $appr_arr=explode(",",$approvar);
                if(in_array($emp_id,$appr_arr)){
                    $totalstage= getTotalapprovalstage($con,$menuid);
                    $cond_stage=$totalstage-1;
                    if($stage_no==$cond_stage)
                    {
                        $c_stsge=$totalstage-1;
                    } else{
                        $c_stsge=$stage_no;
                    }
                    $subprj_id_arr[]=$subprj_id;
                    $k++;
                    $approval_count = mysqli_query($con, "SELECT id  FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('99','1','2')");
                    if(mysqli_num_rows($approval_count) > 0){
                        $k--;
                    }
                }
                $totpen_count=$k;
                $curstge=$c_stsge;
                //print_r($subprj_id_arr);
            }
        }else{
            $totpen_count=0;
            $curstge="";
            $subcond="";
        }
        $sub_project_string=implode(",",$subprj_id_arr);
        $subcond="and ".$sub_prjvar." IN (".$sub_project_string.")";
        return array($totpen_count,$curstge,$subcond);
    }
    // status with for cancel,recheck from details table
    function statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield){
        $resultdetails = mysqli_query($con,"SELECT x.".$getfield.",y.fullname FROM ".$table." x, `mstr_emp` y WHERE x.".$fieldname."= ".$refid." AND  x.".$getfield." = y.`id` ORDER BY x.id DESC LIMIT 1");
        $getstatusdtls = mysqli_fetch_object($resultdetails);
        if($stat == 1){
            $actionmsg = "Approved By ".$getstatusdtls->fullname;
        }
        else if($stat == 4){
            $actionmsg = "Hold By ".$getstatusdtls->fullname;
        }
        else if($stat == 3){
            $actionmsg = "Recheck By ".$getstatusdtls->fullname;
        }
        else if($stat == 6){
            $actionmsg = "Reject By ".$getstatusdtls->fullname;
        }else{
            $actionmsg="Pending with others";
        }
        return $actionmsg;
    }
    // get status
    function getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn){
        $resultdetails = mysqli_query($con,"SELECT ".$getfield." as remark,".$refcolmn." as status FROM ".$table."  WHERE ".$fieldname."= ".$refid." AND ".$refcolmn." != '10'  ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($resultdetails) > 0){
            $getstatusdata = mysqli_fetch_object($resultdetails);
            if(!empty($getstatusdata->remark)){
            $custatus = $getstatusdata->remark;
            }else{
                if($getstatusdata->status == '3'){
                $custatus = 'Recheck';
                }else if($getstatusdata->status == '6'){
                $custatus = 'Reject';
                }else if($getstatusdata->status == '4'){
                $custatus = 'Hold';
                }else if($getstatusdata->status == '2'){
                $custatus = "Pending Stage";
                }else{
                $custatus = "Request Raised";
                }
            }
        }else{
            $custatus = "Not Available";
        }
      return $custatus;
    }
    //get remarks by using current stage number and menu id
    function getdynamicRemarks($con,$parent_id,$stageno){
        $remarksdetails = mysqli_query($con,"SELECT `remarks` FROM module_approval_matrix_details WHERE parent_id = '".$parent_id."' AND stage_no = '".$stageno."'");
        $stageremarks=mysqli_fetch_object($remarksdetails);
        $stage_remarks = $stageremarks->remarks;
        return $stage_remarks;
    }
    //updated by Jyotsna
    // get approval count
    function getapcount($con, $gettable,$colfield1,$colfield2,$colfield3, $refdata1 ,$refdata2  ,$getcol){
        $approval_count = mysqli_query($con,"SELECT ".$getcol."  FROM ".$gettable."  WHERE ".$colfield1."= ".$refdata1." AND ".$colfield2."= ".$refdata2." AND ".$colfield3." IN (1,0) ");
        $apcount = mysqli_num_rows($approval_count);
        return $apcount;
    }
    // check is_parallel
    function checkisparallel($con,$mainparent_id,$emp_id){
        $getparentid = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE main_parent_id = '$mainparent_id' AND emp_id = '$emp_id'");
        $fetchparentid = mysqli_fetch_object($getparentid);
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE id = '" . $fetchparentid->parent_id . "'");
        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
        $dtlsparentid = $getapprovaldtls->id;
        if ($getapprovaldtls->emp_type == 'IN') {
            $is_parallel = $getapprovaldtls->is_parallel;
        }
        return array($dtlsparentid,$is_parallel);
    }
    // get Remark
    function getremark($con,$menuid,$apprvstageno,$status,$request_amount=''){
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $financial_status = $getapproval->financial_status;
        $cash_range = $getapproval->cash_range_req;
        if($apprvstageno == 0){
            if($financial_status != '1' || $financial_status == '1' && $cash_range != '1'){
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = 0");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $status = $getapprovaldtls->remarks;
            }else if($financial_status == '1' && $cash_range == '1'){
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = 0");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $status = $getapprovaldtls->remarks;
            }
        }else{
            if($financial_status != '1' || $financial_status == '1' && $cash_range != '1'){
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '$apprvstageno'");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $status = $getapprovaldtls->remarks;
            }else if($financial_status == '1' && $cash_range == '1'){
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '$apprvstageno'");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $status = $getapprovaldtls->remarks;
            }
        }
        return $status;
    }
    function getapprovalremark($con,$menuid,$table,$refid,$stage_no,$fieldname,$stagenocol,$statuscol){
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
        $stage_count = mysqli_num_rows($approval_sqrydtls);
        if ($stage_count == 0) {
            $aprvstageno = 0;
        } else {
            $aprvstageno = $stage_no + 1;
        }
        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$aprvstageno."'");
        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
        if ($getapprovaldtls->emp_type == 'IN') {
            $is_parallel = $getapprovaldtls->is_parallel;
            if($is_parallel == 1){
                $approvcount = mysqli_query($con, "SELECT *  FROM $table WHERE $fieldname = '$refid' AND $stagenocol = '$aprvstageno' AND $statuscol = '1'");
                if (mysqli_num_rows($approvcount) > 0) {
                    $approval_remark =  "Approved by all approver";
                }else{
                    $approval_remark =  "It is under parallel approval and it is not approved by all approver of this stage.";
                }
            }else{
                $approval_remark ="This stage is Not for Parallel approval";
            }
        }else{
            $approval_remark ='NA';
        }
        return  $approval_remark;
    }
    function getapprovaldetails($con, $menuid, $stage_no, $request_amount, $mainid, $status,$table,$refidcol,$approvercol,$statuscol)
    {
        $approval_sqry = mysqli_query($con,"SELECT id FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $financialstatu = Checkcashstatus($con, $menuid); // function is used to check financial status of specific menu id
        if ($parent_id != '') {
            if($financialstatu == 0){
                $approvalqry = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE parent_id = '".$parent_id."' AND stage_no > '".$stage_no."' ORDER BY stage_no ASC LIMIT 1" );
                $stage_count = mysqli_num_rows($approvalqry); // to check it is final stage or not
                if($stage_count > 0 ){
                    $approval_sqrydtls = mysqli_query($con,"SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                }else{
                    $approval_sqrydtls = mysqli_query($con,"SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE parent_id = '".$parent_id."' AND stage_no = '0'");
                }
            }else if($financialstatu == 1){
                $approvalqry = "SELECT count(id) FROM module_approval_matrix_details WHERE '".$request_amount."' BETWEEN min_amt AND max_amt AND parent_id = '".$parent_id."' AND stage_no > '".$stage_no."' ORDER BY stage_no ASC LIMIT 1";
                $stage_count = mysqli_num_rows($approvalqry);// to check it is final stage or not
                if($stage_count > 0 ){
                    $approval_sqrydtls = mysqli_query($con,"SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '".$parent_id."' AND stage_no > '".$stage_no."' ORDER BY stage_no ASC LIMIT 1");
                }else{
                    $approval_sqrydtls = mysqli_query($con,"SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '".$parent_id."' AND stage_no = '0' ORDER BY stage_no ASC LIMIT 1");// to get stage number
                }
            }
            $getapproval_dtls = mysqli_fetch_object($approval_sqrydtls);
            $checkisparallel = $getapproval_dtls->is_parallel;// check if satge is parallel or not
            $dtlstableid = $getapproval_dtls->id;// check details table id
            // $dtlstableid = $getapproval_dtls->id;// check details table id
            $remark =  $getapproval_dtls->remarks;
            if ($checkisparallel == 1) {
                $resultstarray = getstageno($con, $mainid, $dtlstableid, $stage_no,$table,$refidcol,$approvercol,$statuscol);
                if(($resultstarray[0]) == ''){
                    $nstatus = $status;
                }else{
                    $nstatus = $resultstarray[0];
                }
                $custage = $resultstarray[1];
                $apprvstageno = $resultstarray[1];
                $apstatus = $resultstarray[2];
            } else {
                if ($stage_count == 0) {
                    $custage =  $apprvstageno = 11;
                    $nstatus = $apstatus = 1;
                } else {
                    $custage = $apprvstageno = $stage_no + 1;
                    $nstatus = $apstatus = 2;
                }
            }
            // $remark =  getremark($con, $menuid, $apprvstageno, $status, $request_amount);
            return array($nstatus, $custage, $apstatus, $remark,$apprvstageno);
        }
    }
    function getstageno($con,$refid,$parentid,$stage_no,$table,$refidcol,$approvercol,$statuscol){
        $approval_dtls = mysqli_query($con,"SELECT stage_no FROM module_approval_matrix_details WHERE id = '".$parentid."'");
        $getstgdtls = mysqli_fetch_object($approval_dtls);
        $aprvstageno = $getstgdtls->stage_no;
        $nemparray = array();
        $approval_empdtls = mysqli_query($con, "SELECT id,emp_id FROM module_approval_employee_details WHERE parent_id = '" . $parentid . "' ");
        $aprvcount = mysqli_num_rows($approval_empdtls);
        while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
            $nemparray[] = $getempdtls->emp_id;
        }
            $apcount = 0;
        foreach($nemparray as $empid){
            $approval_count = mysqli_query($con, "SELECT id  FROM $table WHERE $refidcol = '".$refid."' AND $approvercol = '".$empid."' AND $statuscol IN ('99','1','2')");
            if(mysqli_num_rows($approval_count) > 0){
                $apcount++;
            }
        }
        // if (($apcount < $aprvcount) &&  ($apcount !=  ($aprvcount - 1))) {
        if (($aprvcount - $apcount) == 1 ) {
            if ($aprvstageno == 0)  {
                $custage = 11;
                $apstatus = '1';
                $nstatus = '1';
            } else {
                $custage = $stage_no + 1;
                $apstatus = '2';
                $nstatus = '2';
            }
        } else {
            $custage = $stage_no ;
            $apstatus = 99;
            $nstatus = '';
        }
        return array($nstatus,$custage,$apstatus);
        //$nstatus = status for main table .$custage = updated stageno .$apstatus = status for history table 
    }
    function getmaster_typedetails($con,$master_type){
        $mstr_type_sql=mysqli_query($con,"SELECT x.*,y.mstr_type FROM master_type_dtls x,master_type y WHERE x.parent_id = y.id AND y.mstr_type='$master_type'");
        if(mysqli_num_rows($mstr_type_sql)>0){
            return $mstr_type_sql;
        }
    }
    function getStsandStsdtlsStyle($status)
    {
        if ($status == 0) {
            $ststyle = 'penstyles';
            $stsbatch = 'badgepending';
            $detststyle = 'pensdatasts';
        } else if ($status == 2) {
            $ststyle = 'initialstyle';
            $stsbatch = 'badgereview';
            $detststyle = 'initialdatasts';
        } else if ($status == 6) {
            $ststyle = 'canstyle';
            $detststyle = 'candatasts';
            $stsbatch = 'badgecancelled';
        } else if ($status == 1) {
            $ststyle = 'appstyle';
            $detststyle = 'appdatasts';
            $stsbatch = 'badgeapproved';
        } else if ($status == 3) {
            $ststyle = 'rchkstyles';
            $detststyle = 'rchksdatasts';
            $stsbatch = 'badgepending';
        } else if ($status == 4) {
            $ststyle = 'hldstyles';
            $detststyle = 'hldsdatasts';
            $stsbatch = 'badgereview';
        } else if ($status == 101){ //form not submited sts (for specific need)
            $ststyle = 'notststyles';
            $stsbatch = 'badgepending';
            $detststyle = 'notsdatasts';
        }
        return array(
            "ststyle" => $ststyle,
            "stsbatch" => $stsbatch,
            "detststyle" => $detststyle,
        );
    }
?>