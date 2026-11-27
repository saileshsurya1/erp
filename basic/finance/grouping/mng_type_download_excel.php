<?php
    require_once('../../config.php');
    require_once('../../approvalmatrixfunction.php');

    $filename = 'manage_type_excel.csv';
    $file = fopen($filename, 'w');

    $histrytable = "fin_grouping_type_hstry_dtls";
    $history_action_by = "created_by";
    $history_refclmn_name = "parent_id";
    $history_stage = "stage_no";
    $history_approve_status = "approve_status";

    $maxApprover = getmaxapprover(
        $con,
        $histrytable,
        $history_action_by,
        $history_refclmn_name,
        $history_approve_status,
        $history_stage
    );
    $column_headers = array("Sl.No.", "Head Name","Group Name","Sub Group Name","Type Name","Created On", "Created By","Approval Status","Approval Details");
    $approvalHeading = getApprovalCsvHeaders($maxApprover);

    $column_headers = array_merge(
        $column_headers,
        $approvalHeading
    );
    fputcsv($file, $column_headers);
    $tabid = $_GET['id'];
    $sessionid = $_GET['empid'];
    $url = "finance/grouping/mngtype.php";
    $menuid = getMenuById($con, $url);
    $statusMapping = array(
        '1' => 'Approve',
        '0' => 'Pending',
        '2' => 'Pending',
        '3' => 'Recheck',
        '6' => 'Reject',
        '4' => 'Hold'
    );
    if (($_GET['from_date'] != '' || $_GET['to_date'] != ''|| $_GET['headnm'] != '' || $_GET['gpname'] != '' || $_GET['subgpname'] != '' || $_GET['type_name'] != '' || $_GET['fullname'] != '' || $_GET['status'] != '' || $_GET['altbsurch'] != ''))
    {
        $headname = mysqli_real_escape_string($con, $_GET['headnm']);  
        $groupname = mysqli_real_escape_string($con, $_GET['gpname']);
        $subgroupname = mysqli_real_escape_string($con, $_GET['subgpname']);
        $type_name = mysqli_real_escape_string($con, $_GET['type_name']); 
        $fullname = mysqli_real_escape_string($con, $_GET['fullname']); 
        $status = mysqli_real_escape_string($con, $_GET['status']);    
        $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);
        $query .= " AND (
            x.`created_on` LIKE '%" . $altbsurch . "%' OR 
            x.`created_on` LIKE '%" . $altbsurch . "%' OR
            y.`headnm` LIKE '%" . $altbsurch . "%' OR
            g.`groupnm` LIKE '%" . $altbsurch . "%' OR
            s.`subgrpnm` LIKE '%" . $altbsurch . "%' OR
            x.`typenm` LIKE '%" . $altbsurch . "%' OR
            m.`fullname` LIKE '%" . $altbsurch . "%' OR     
            x.`status` LIKE '%" . $altbsurch . "%' OR 
            x.`created_by` LIKE '%" . $altbsurch .
            "%' )";
        if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != ''){
            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
            $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
        }else {
            $dates = "";
        } 
        if($tabid == '10'){
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` sfin_grouping_type_hstry_dtls WHERE x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND `headnm` LIKE '%$headname%' AND `groupnm` LIKE '%$groupname%' AND `subgrpnm` LIKE '%$subgroupname%'  AND `typenm` LIKE '%$type_name%'  AND `fullname` LIKE '%$fullname%' AND x.`status` LIKE '%$status%'  AND x.`created_by`=m.`id` AND x.id = h.parent_id ".$dates." $query ORDER BY x.`id` DESC");
        }else if($tabid == '6' || $tabid == '4'|| $tabid == '3'|| $tabid == '1'){
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` sfin_grouping_type_hstry_dtlsWHERE x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND `headnm` LIKE '%$headname%' AND `groupnm` LIKE '%$groupname%' AND `subgrpnm` LIKE '%$subgroupname%'  AND `typenm` LIKE '%$type_name%'  AND `fullname` LIKE '%$fullname%' AND x.`status` LIKE '%$status%' AND x.`status`='" . $tabid . "' AND x.`created_by`=m.`id` AND x.id = h.parent_id ".$dates."  $query ORDER BY x.`id` ASC");
        }else{
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` sfin_grouping_type_hstry_dtlsWHERE x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND `headnm` LIKE '%$headname%' AND `groupnm` LIKE '%$groupname%' AND `subgrpnm` LIKE '%$subgroupname%'  AND `typenm` LIKE '%$type_name%'  AND `fullname` LIKE '%$fullname%' AND x.`status` LIKE '%$status%' AND x.`created_by`=m.`id` AND x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.id = h.parent_id ".$dates."  $query ORDER BY x.`id` ASC");
        }
    }else{
        if($tabid == '10'){
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm  FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` s WHERE x.`created_by`=m.`id` AND x.`headid`=y.`id` AND x.`groupid` = g.`id`AND x.`subgrpid` = s.`id`  ORDER BY x.`id` DESC ");
        }else if($tabid == '4'){    
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,y.headnm,g.groupnm,s.subgrpnm,d.id AS detailsid,e.fullname AS fullname,emp.fullname AS fullname FROM fin_grouping_type AS x LEFT JOIN fin_grouping_type_hstry_dtls AS d ON x.id = d.parent_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = d.created_by INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id`  WHERE x.status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY id DESC");
        }else if($tabid == '0' ){
            // $stats = "(x.status = '2' OR x.status = '0')";
            // $totalapprovalstage =  getTotalapprovalstage($con, $menuid);
            // $sql = "SELECT s.id AS mainparentid,s.menu_id AS menuid,m.id AS detailstableid,m.stage_no AS stage_no,d.id AS employeetableid,d.emp_id AS employeeid FROM module_approval_matrix s RIGHT JOIN module_approval_matrix_details m on s.id = m.parent_id INNER JOIN module_approval_employee_details d ON d.parent_id = m.id WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
            // $res = mysqli_query($con, $sql);
            // $stage_details = mysqli_fetch_object($res);
            // $stage_no = $stage_details->stage_no;
            // if ($stage_no == 1){
            //     $stagevalue = 0;
            //     $result = mysqli_query($con,"SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE $stats AND  x.stage_no = '" . $stagevalue . "'");
            // }elseif ($stage_no == 0){
            //     $stagevalue = $totalapprovalstage - 1;
            //     $result = mysqli_query($con,"SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE $stats AND  (x.stage_no = '" . $stagevalue . "' or x.stage_no < '" . $stagevalue . "' AND x.status='2')");
            // }else{
            //     $stagevalue = $stage_no - 1;
            //     $result = mysqli_query($con,"SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE (x.status = '2' OR x.status = '0')");
            // }
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.status = '2' OR x.status = '0'");        
        }else if($tabid == '6' ){
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` INNER JOIN fin_grouping_type_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`='".$tabid."' AND h.approve_status = '6' ORDER BY x.`id` DESC");
        }else if($tabid == '3' ){
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` INNER JOIN fin_grouping_type_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`='".$tabid."' AND h.approve_status = '3' ORDER BY x.`id` DESC");
        }else if($tabid == '1' ){
            $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` INNER JOIN fin_grouping_type_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`='".$tabid."' AND h.approve_status = '1' ORDER BY x.`id` DESC");
        }else{
            $result = mysqli_query($con, "SELECT  x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` s WHERE x.`created_by`=m.`id` AND x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND  x.`status` !='10' ORDER BY x.`id` DESC ");
        }
    }
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)){
        
        $status = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown'; 
        $refid = $fetch->id;
        //echo "echo $tabid";exit;
        $url = "finance/grouping/mngtype.php";
        $menuid = getMenuById($con, $url);  
        $fetch->typenm;
        $stat = $fetch->status;  
        $stage_no = $fetch->stage_no; 
        $table = "fin_grouping_type_hstry_dtls";
        $fieldname = "parent_id";
        $refcolmn = "approve_status";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array=[];
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid); 
        $approver_array[] = $employeeid;
        if ($stat == 0) {
            $status = 'Request Raised';
            $color = 'color:orange';
        } else {
            $getfield = "remark";
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $color = 'color:green';
        }
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $color1 = 'color:Red';
        } else {
            $data = statuswithother($con, 'fin_grouping_type_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
            $color1 = 'color:Green';
        }
        // if ($tabid == '0'){
        //     $typid =  $fetch->id ;
        //     $approval_count = mysqli_query($con, "SELECT id  FROM fin_grouping_type_hstry_dtls WHERE parent_id = '$typid' AND created_by = '$sessionid' AND approve_status IN ('99','1','2')");
        //     if(mysqli_num_rows($approval_count) == 0){
        //         $approver_values = explode(',', $employeeid);
        //         if (in_array($sessionid, $approver_values)){
        //             $data = array($i, $fetch->headnm,$fetch->groupnm,$fetch->subgrpnm, $fetch->typenm, $fetch->created_on, $fetch->fullname,$status,$data);
        //             fputcsv($file, $data);
        //             $i++;
        //         }
        //     }
        // }else if($tabid==3 || $tabid==4 || $tabid==6 || $tabid==1 || $tabid==10){
        //     $data = array($i, $fetch->headnm,$fetch->groupnm,$fetch->subgrpnm, $fetch->typenm, $fetch->created_on, $fetch->fullname,$status,$data);
        //     fputcsv($file, $data);
        //     $i++;
        // }

        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values) && $tabid==0 ){
            $data = array($i, $fetch->headnm,$fetch->groupnm,$fetch->subgrpnm, $fetch->typenm, $fetch->created_on, $fetch->fullname,$status,$data);
            fputcsv($file, $data);
        }else if($tabid==3 || $tabid==4 || $tabid==6 || $tabid==1 || $tabid==5 || $tabid==10){
            $data = array($i, $fetch->headnm,$fetch->groupnm,$fetch->subgrpnm, $fetch->typenm, $fetch->created_on, $fetch->fullname,$status,$data);
                    $approver_array = getApprover_delay(
            $con,
            $histrytable,
            $history_refclmn_name,
            $history_approve_status,
            $history_stage,
            $history_action_by,
            'created_at',
            $fetch->id
        );

        $approvalData = getApprovalCsvData(
            $approver_array,
            $maxApprover
        );

        $final_row = array_merge(
            $data,
            $approvalData
        );

        fputcsv(
            $file,
            $final_row
        );
        }
        $i++;
        
    }
fclose($file);

while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
header('Content-Length: ' . filesize($filename));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

readfile($filename);

unlink($filename);
exit;