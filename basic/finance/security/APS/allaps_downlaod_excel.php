<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
$filename = 'allaps_tab.csv';
$file = fopen($filename, 'w');

$column_headers = array(
    "Sl.No.", "APS No", "Organization", "Tender No.", "State", "Department",
    "APS Amount","APS Date", "Returnable Date", "Raised By", "Status", "Status Details", "Security Type", "Amount", "Amount Used", "Total Amount Used");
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
$tabid = $_GET['id']; // corresponds to 'tabid' in JS
$session_id = $_GET['sesid']; // corresponds to 'session_id' in JS
$tend = $_GET['tend']; // corresponds to 'tend' in JS
$state = $_GET['state']; //die;
$dept = $_GET['dept']; // corresponds to 'dept' in JS
$org = $_GET['organz']; 
$aps_amnt = $_GET['aps_amnt']; // corresponds to 'aps_amnt' in JS
$return_dt = $_GET['return_dt']; // corresponds to 'return_dt' in JS
$status = $_GET['status']; 
$altbsurch = $_GET['altbsurch']; //die;// corresponds to 'altbsurch' in JS
$emp_name = $_GET['raised']; ;
$aps_no = $_GET['aps_id']; 
$pg_type = $_POST['pg_type'];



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
     "t.`order_entry_id` LIKE '%$altbsurch%' OR " .  // Added tender column search
     "x.`created_by` LIKE '%$altbsurch%' OR " .
     "s.`sname` LIKE '%$altbsurch%' OR " .
     "x.`status` LIKE '%$altbsurch%' OR " .
     "o.`organisation` LIKE '%$altbsurch%' OR " .
     "m.`fullname` LIKE '%$altbsurch%')";


if($tabid == '10'){    

    $result = mysqli_query($con, "SELECT x.*,x.id as main_id,y.*,m.fullname,t.`order_entry_id`, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps WHERE x.status != '10' $dates $search $search_2 GROUP BY x.id DESC");
}
else if($tabid == '0'){
   
    $result = mysqli_query($con, "SELECT x.*,y.*,m.fullname,y.*, o.organisation,t.`order_entry_id`, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where (x.status = '0' OR x.status = '2') $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '1'){
    $result = mysqli_query($con, "SELECT x.*,x.id as main_id,y.*,m.fullname,t.`order_entry_id`,y.*, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where x.stage_no = '1' $condition $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT SELECT x.*,x.id as main_id,y.*,t.`order_entry_id`,m.fullname,y.*, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where x.status = '6' $condition $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '3'){
 
    $result = mysqli_query($con, "SELECT y.*,x.*,x.id as main_id,m.fullname,t.`order_entry_id`, o.organisation, d.department, s.sname FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps INNER JOIN fin_apsapndtls y ON x.id = y.aps_id where x.status = '3'  $condition $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '4'){

 
    $result = mysqli_query($con, "SELECT y.*,x.*,x.id as main_id,m.fullname , o.organisation,d.department,t.`order_entry_id`,s.sname, h.aps_id , h.check_status, h.created_by as hc_by FROM fin_apsdtls as x INNER JOIN fin_aps_enquiry_msgs as h ON x.id = h.aps_id INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN prj_state s ON s.id = x.state_aps INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps INNER JOIN fin_apsapndtls y ON x.id = y.aps_id where x.status = '4' AND h.check_status = '4' AND h.created_by ='" . $sesid . "' $dates $search $search_2 GROUP BY x.id DESC");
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
    $refid = $fetch->aps_id;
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
                                         
   

    $id=$fetch->id;
    $aps_id="aps".$fetch->id;
    $organisation=$fetch->organisation;
    $tender=$fetch->order_entry_id;
    $state=$fetch->sname;
    $department=$fetch->department;
    $aps_amnt=$fetch->aps_amnt;
   // $return_dt=$fetch->return_dt;
    $fullname=$fetch->fullname;
    $security_type=$fetch->secrytpe;
    $return_dt = $fetch->return_dt;
    $return_dtfomat = getdateformat($con); //D-M-Y
    $return_dt = date($return_dtfomat, strtotime($return_dt));
    $apsd_dt = $fetch->apsd_dt;
    $apsd_dt_dtfomat = getdateformat($con); //D-M-Y
    $apsd_dt = date($apsd_dt_dtfomat, strtotime($apsd_dt));
//echo "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->main_id'";die;
    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->main_id'");
    
    $count_emda = mysqli_num_rows($slctapnd);
                            if ($count_emda > 0) {
                                while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                  if ($fetchbgap->secrytpe == 'FD') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->fd_no;
                                } elseif ($fetchbgap->secrytpe == 'BG') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->bgdoc_no;
                                } elseif ($fetchbgap->secrytpe == 'DD') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->dd_no;
                                } elseif ($fetchbgap->secrytpe == 'TD' || $fetchbgap->secrytpe == 'TC' || $fetchbgap->secrytpe == 'RTGS' || $fetchbgap->secrytpe == 'Others') {
                                    $accno = $fetchbgap->docno_emd;
                                }
                                $ammount = $fetchbgap->amtfd_emd;
                                if ($fetchbgap->secrytpe == 'FD') {
                                    $usedammount = $fetchbgap->fdamt_usdg;
                                } else {
                                    $usedammount = $ammount;
                                }
                                if ($fetchbgap->secrytpe == 'FD') {
                                    $amount_remain = $fetchbgap->ramtfd_emd;
                                } else {
                                    $amount_remain = 0.00;
                                }
                                if ($pg_type == 'pending') {
                                  $approver_values = explode(',', $approver_array[0]);

                                  if (in_array($sessionid, $approver_values)) {
                                    $data = array(
                                      $i,  "aps no".$fetchbgap->aps_id, $organisation, $tender, $state, $department,
                                      $aps_amnt, $apsd_dt,$return_dt, $fetch->fullname, $status, $status_details, $fetchbgap->secrytpe,
                                      $ammount,  $usedammount, $fetch->totl_amnt
                                  );
                                  fputcsv($file, $data);
                                  $i++;
                                }
                              } else {
                                
                                $data = array(
                                  $i, "aps no".$fetchbgap->aps_id, $organisation, $tender, $state, $department,
                                  $aps_amnt, $apsd_dt,$return_dt, $fetch->fullname, $status, $status_details, $fetchbgap->secrytpe,$ammount,  $usedammount, $fetch->totl_amnt
                              );
                                fputcsv($file, $data);
                                $i++;
                              }
                            }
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
