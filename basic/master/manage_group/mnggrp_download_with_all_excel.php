<?php
    require_once('../../config.php');
    include_once('download_excel_common_function.php');
    $filename = 'manage_group_with_all_excel.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "Group Name", "Under","Code","Created_On","Created By","Approval Status","Approval Details");
    fputcsv($file, $column_headers);
    $tabid = $_GET['id'];
    $sessionid = $_GET['empid'];

    if (($_GET['from_date'] != '' || $_GET['to_date'] != ''|| $_GET['group_nm'] != '' || $_GET['under'] != '' || $_GET['code'] != '' || $_GET['fullname'] != '')){
        $group_nm = mysqli_real_escape_string($con, $_GET['group_nm']);
        $under = mysqli_real_escape_string($con, $_GET['under']);
        $code = mysqli_real_escape_string($con, $_GET['code']);
        $fullname = mysqli_real_escape_string($con, $_GET['fullname']); 
        if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '')
        {  
            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
            $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
        }else {
            $dates = "";
        }
        if($tabid == 'all'){
            $result = mysqli_query($con, "SELECT x.*,m.`fullname`,s.`name` AS sub_name FROM `prj_group` x,`prj_subcategory` s,`mstr_emp` m WHERE x.subcategory_id=s.id AND x.created_by=m.id AND  x.name LIKE '%$group_nm%' AND subcategory_id LIKE '%$under%' AND x.`code` LIKE '%$code%' AND  fullname LIKE '%$fullname%' AND x.created_by=m.id ".$dates." AND x.`status` !='10' ORDER BY x.name ASC");  
        }else if($tabid == 'reject' || $tabid == 'hold'|| $tabid == 'recheck'|| $tabid == 'approve'){
            $result = mysqli_query($con, "SELECT x.*,m.`fullname`,s.`name` AS sub_name FROM `prj_group` x,`prj_subcategory` s,`mstr_emp` m WHERE x.subcategory_id=s.id AND x.created_by=m.id AND  x.name LIKE '%$group_nm%' AND subcategory_id LIKE '%$under%' AND x.`code` LIKE '%$code%' AND  fullname LIKE '%$fullname%' AND x.created_by=m.id ".$dates." AND x.`status` IN (1,3,4,6) AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`name` ASC");
        }else{
            $result = mysqli_query($con, "SELECT x.*,m.`fullname`,s.`name` AS sub_name FROM `prj_group` x,`prj_subcategory` s,`mstr_emp` m WHERE x.subcategory_id=s.id AND x.created_by=m.id AND  x.name LIKE '%$group_nm%' AND subcategory_id LIKE '%$under%' AND x.`code` LIKE '%$code%' AND  fullname LIKE '%$fullname%' AND x.created_by=m.id ".$dates." AND x.`status` !='10' ORDER BY x.`name` ASC");
        }

    }else
    {
        if($tabid == 'all'){
            $result = mysqli_query($con, "SELECT x.*,m.`fullname`,s.name AS sub_name FROM `prj_group` x,`mstr_emp` m,`prj_subcategory` s WHERE x.`created_by`=m.`id` AND x.`subcategory_id`= s.`id` AND  x.`status` !='10' ORDER BY x.`name` ASC");
        }else if($tabid == 'hold' ){
            $result = mysqli_query($con,"SELECT a.*,d.id as detailsid,s.name AS sub_name,e.fullname as fullname,d.message_by as mesg_emp FROM prj_group as a LEFT JOIN prj_group_message_history as d on a.id = d.parent_id LEFT JOIN prj_subcategory as s on s.id = a.subcategory_id LEFT JOIN mstr_emp as e on e.id = a.created_by WHERE a.status = '4' AND d.approve_status = '4' AND d.message_by ='" . $sessionid . "' GROUP BY id ASC");
        }else if($tabid == 'pending'){
            $result = mysqli_query($con,"SELECT x.*, m.fullname,s.name AS sub_name FROM `prj_group` x INNER JOIN `prj_subcategory` s ON x.`subcategory_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.status = '2' OR x.status = '0'");
        }else if($tabid == 'reject'){
            $result = mysqli_query($con,"SELECT x.*,m.fullname,s.name AS sub_name FROM `prj_group` x INNER JOIN `prj_subcategory` s ON x.`subcategory_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status`='6' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`name` ASC");
        }else if($tabid == 'recheck'){
            $result = mysqli_query($con,"SELECT x.*,m.fullname,s.name AS sub_name FROM `prj_group` x INNER JOIN `prj_subcategory` s ON x.`subcategory_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status`='3' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`name` ASC");
        }else if($tabid == 'approve'){
            $result = mysqli_query($con,"SELECT x.*,m.fullname,s.name AS sub_name FROM `prj_group` x INNER JOIN `prj_subcategory` s ON x.`subcategory_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status`='1' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`name` ASC");
        }else{
            $result = mysqli_query($con, "SELECT x.*,m.`fullname`,s.name AS sub_name FROM `prj_group` x,`mstr_emp` m,`prj_subcategory` s WHERE  x.`created_by`=m.`id` AND x.`subcategory_id`=s.`id`  AND  x.`status` !='10' ORDER BY x.`name` ASC");
        }
    } 
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $approval_status = ($fetch->status == '1' ? 'Approved' : ($fetch->status == '0' || $fetch->status == '2' ? 'Pending' : ($fetch->status == '3' ? 'Recheck' : ($fetch->status == '4' ? 'Hold' : ($fetch->status == '6' ? 'Reject' : 'Not Available')))));
        $url = "master/manage_group/mnggroupcreate.php";
        $menuid = getMenuById($con, $url);
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $table = "prj_group_message_history";
        $fieldname = "parent_id";
        $refid = $fetch->id;
        $refcolmn = "approve_status";
        $empid = $fetch->message_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);   
        if ($stat == 0 || $stat == 2) {
            $emp_data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $color1 = 'color:Red';
        } else {
            $emp_data = statuswithother($con, 'prj_group_message_history', 'parent_id', $fetch->id, $stat, 'message_by');
            $color1 = 'color:Green';
        } 
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values) && $tabid=='pending' ){
            $data = array($i, $fetch->name,$fetch->sub_name,$fetch->code,$fetch->created_on, $fetch->fullname,$approval_status,$emp_data);
            fputcsv($file, $data);
        }else if($tabid=='recheck' || $tabid=='hold' || $tabid=='reject' || $tabid=='approve' || $tabid=='all'){
            $data = array($i, $fetch->name,$fetch->sub_name,$fetch->code,$fetch->created_on, $fetch->fullname,$approval_status,$emp_data);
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

    
?>