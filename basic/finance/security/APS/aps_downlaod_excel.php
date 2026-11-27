<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
$filename = 'aps_tab.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","APS No", "Organization", "Tender No.", "State", "Department","APS Amount","APS Date", "Returnable Date", "Raised By", "Status", "Status Details");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
 $sesid = $_GET['sesid'];

if (isset ($_GET['sesid'])){
    $sesid = $_GET['sesid'];
     $condition = "AND m.id = '$sesid'";
}else {
    $condition = "";
}

$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$tabid = $_GET['id'];
$session_id = $_GET['sesid']; 
$tend = $_GET['tend']; 
$state = $_GET['state']; 
$dept = $_GET['dept']; 
$org = $_GET['organz']; 
$aps_amnt = $_GET['aps_amnt']; 
$return_dt = $_GET['return_dt']; 
$status = $_GET['status'];
$altbsurch = $_GET['altbsurch']; 
$emp_name = $_GET['raised']; 
 $aps_no = $_GET['aps_id']; 


if($date1 != '' && $date2 != ''){
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .="  AND CAST(x.`apsd_dt` AS DATE) >= '$date1' AND CAST(x.`return_dt` AS DATE) <= '$date2' ";

}else if($date1){
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $dates .="  AND DATE(x.`apsd_dt`) = '$date1' ";
}else if($date2){
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .="  AND DATE(x.`return_dt`) = '$date2' ";
}else{
  $dates = "";
}
if ($status != '') {
if ($status == '0') {
    $query = " AND (x.`status` LIKE '%0%' OR x.`status` LIKE '%2%') ";
} else {
    $query = " AND x.`status` LIKE '%$status%' ";
}
}
    
    $search .= "AND o.`id` LIKE '%$org%' AND d.`id` LIKE '%$dept%' AND x.`id` LIKE '%$aps_no%' AND t.`id` LIKE '%$tend%' AND x.`created_by` LIKE '%$emp_name%' AND x.`state_aps` LIKE '%$state%' AND x.`status` LIKE '%$status%' $query";

    $search_2 .= " AND (DATE_FORMAT(x.`apsd_dt`, '%d-%m-%Y') LIKE '%$altbsurch%' OR " .
    "DATE_FORMAT(x.`return_dt`, '%d-%m-%Y') LIKE '%$altbsurch%' OR " .
    "CONCAT('aps', x.`id`) LIKE '%$altbsurch%' OR " .
    "t.`id` LIKE '%$altbsurch%' OR " .
    "x.`created_by` LIKE '%$altbsurch%' OR " .
    "s.`sname` LIKE '%$altbsurch%' OR " .
    "x.`status` LIKE '%$altbsurch%' OR " .
    "o.`organisation` LIKE '%$altbsurch%' OR " .
    "m.`fullname` LIKE '%$altbsurch%')";


    


if($tabid == '10'){    
  

    $result = mysqli_query($con, "SELECT x.`id`, x.`orgnstion`, x.`aps_amnt`, x.`aps_tender_no`, x.`apsd_dt`, t.`order_entry_id`, x.`state_aps`, x.`dept_aps`, x.`aps_amnt`, x.`created_on`, x.`return_dt`, x.`created_by`, x.`status`, x.`stage_no`,m.fullname, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps $dates $search $search_2 ORDER BY x.id DESC");
}
else if($tabid == '0'){
    $result = mysqli_query($con, "SELECT x.`id`, x.`orgnstion`, x.`aps_amnt`, x.`aps_tender_no`, x.`apsd_dt`, t.`order_entry_id`, x.`state_aps`, x.`dept_aps`, x.`aps_amnt`, x.`created_on`, x.`return_dt`, x.`created_by`, x.`status`, x.`stage_no`,m.fullname, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where (x.status = '0' OR x.status = '2') $dates $search ");
}else if($tabid == '1'){
    $result = mysqli_query($con, "SELECT x.`id`, x.`orgnstion`, x.`aps_amnt`, x.`aps_tender_no`, x.`apsd_dt`, t.`order_entry_id`, x.`state_aps`, x.`dept_aps`, x.`aps_amnt`, x.`created_on`, x.`return_dt`, x.`created_by`, x.`status`, x.`stage_no`,m.fullname, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where x.stage_no = '1' $condition $dates $search $search_2");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT x.`id`, x.`orgnstion`, x.`aps_amnt`, x.`aps_tender_no`, x.`apsd_dt`, t.`order_entry_id`, x.`state_aps`, x.`dept_aps`, x.`aps_amnt`, x.`created_on`, x.`return_dt`, x.`created_by`, x.`status`, x.`stage_no`,m.fullname, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where x.status = '6' $condition $dates $search $search_2");
}else if($tabid == '3'){
    $result = mysqli_query($con, "SELECT x.`id`, x.`orgnstion`, x.`aps_amnt`, x.`aps_tender_no`, x.`apsd_dt`, t.`order_entry_id`, x.`state_aps`, x.`dept_aps`, x.`aps_amnt`, x.`created_on`, x.`return_dt`, x.`created_by`, x.`status`, x.`stage_no`,m.fullname, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where x.status = '3'  $condition $dates $search $search_2");
}else if($tabid == '4'){
    $result = mysqli_query($con, "SELECT x.`id`, x.`orgnstion`, x.`aps_amnt`, x.`aps_tender_no`, x.`apsd_dt`, t.`order_entry_id`, x.`state_aps`, x.`dept_aps`, x.`created_on`, x.`return_dt`,x.`created_by`, x.`status`, x.`stage_no`, m.`fullname`, o.`organisation`, d.`department`, s.`sname`,h.`aps_id`, h.`check_status`, h.`created_by` AS `hc_by` FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps INNER JOIN fin_aps_enquiry_msgs AS h ON x.id = h.aps_id where x.status = '4' AND h.check_status = '4' AND h.created_by ='" . $sesid . "' $dates $search $search_2");
}

 $total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $url = "finance/security/APS/allaps.php";
    $menuid = getMenuById($con, $url);
    $stat = $fetch->status;
    $stage_no = $fetch->stage_no;
    $dt = $fetch->created_on;
    $datefomat = getdateformat($con); //D-M-Y
    $dts = date($datefomat, strtotime($dt));
    $table = "fin_aps_enquiry_msgs";
    $fieldname = "aps_id";
    $refid = $fetch->id;
    $refcolmn = "check_status";
    $empid = $fetch->created_by;
    $deptid = getdeptid($con, $empid);
    $approver_array=[];	
    $project_id = '';
    $subproj_id = '';
    $request_amount = $fetch->aps_amnt;
    $employeeid = getapprover($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount,$empid);
    $approver_array[] = $employeeid;
    /* function to get status */
    $getfield = "remark";
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
    /* function to get next approver */
    if ($stat == 0 || $stat == 2){
        $status_details = payliststatuswith($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount, $empid);
    }else {
        $status_details = statuswithother($con, 'fin_aps_enquiry_msgs', 'aps_id', $fetch->id, $stat, 'created_by');
    }
                                         
   


    $aps_id="aps".$fetch->id;
    $organisation=$fetch->organisation;
    $tender=$fetch->order_entry_id;
    $state=$fetch->sname;
    $department=$fetch->department;
    $aps_amnt=$fetch->aps_amnt;
    $return_dt=$fetch->return_dt;
    $fullname=$fetch->fullname;



    if ($tabid == '0') {
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sesid, $approver_values)) {
          $data = array($i,"aps".$fetch->id,$fetch->organisation,$fetch->order_entry_id,$fetch->sname,$fetch->department,$fetch->aps_amnt,$fetch->apsd_dt,$fetch->return_dt,$fetch->fullname,$status,$status_details);
          fputcsv($file, $data);
          $i++;
        }
    }else{
      $data = array($i,"aps".$fetch->id,$fetch->organisation,$fetch->order_entry_id,$fetch->sname,$fetch->department,$fetch->aps_amnt,$fetch->apsd_dt,$fetch->return_dt,$fetch->fullname,$status,$status_details);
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

