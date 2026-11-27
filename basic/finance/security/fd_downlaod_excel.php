<?php
require_once('../../config.php');
require_once('../../auth.php');
// include_once('../../approvalmatrixfunction.php');



$filename = 'fd_tab.csv';
$file = fopen($filename, 'w');
//rani start 22-09-2026 delay function 
$histrytable            = "fin_fd_enquiry_msgs";
$history_action_by      = "created_by";
$history_refclmn_name   = "fd_id";
$history_stage          = "stage_no";
$history_approve_status = "check_status";

//rani end  22-09-2026 end 

$column_headers = array("Sl.No.","Oraganisation", "FD Date", "FD Number", "FD Amount", "Available Principal", "Bank Account","Bank Name", "EXP Date", "Linen", "Raised By", "Status", "Status Details");

// rani 24-09-2026 start
$maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
$approvalHeading=getApprovalCsvHeaders($maxApprover);
$column_headers = array_merge($column_headers,$approvalHeading);
//rani 24-09-2026 end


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
$fd_no = $_GET['fd_no'];
$accnt_no = $_GET['account_no'];
$emp_name =  $_GET['emp_name'];
$bank_nm = $_GET['bank_nm'];
$status =  $_GET['status'];
$altbsurch = $_GET['altbsurch'];
$org =  $_GET['org'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND CAST(f.`fd_date` AS DATE) >= '$date1' AND CAST(f.`fdexpr_date` AS DATE) <= '$date2' ";

}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(f.`fd_date`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(f.`fdexpr_date`) = '$date2' ";
}else{
    $dates = "";
}
if ($status != '') {
  if ($status == '0') {
      $query = " AND (f.`status` LIKE '%0%' OR f.`status` LIKE '%2%') ";
  } else {
      $query = " AND f.`status` LIKE '%$status%' ";
  }
}
    $search .= " AND  p.`id` LIKE '%$org%' AND  f.`fd_no` LIKE '%$fd_no%'  AND f.`accntno` LIKE '%$accnt_no%' AND f.`created_by` LIKE '%$emp_name%' AND f.`fd_banknm` LIKE '%$bank_nm%' $query ";

    $search_2 .= " AND  (f.`fd_no` LIKE '%$altbsurch%'  OR f.`accntno` LIKE '%$altbsurch%' OR f.`fd_banknm` LIKE '%$altbsurch%' OR f.`fdexpr_date` LIKE '%$altbsurch%' OR f.`fd_date` LIKE '%$altbsurch%' OR f.`fd_amt` LIKE '%$altbsurch%'  OR f.`fd_lien` LIKE '%$altbsurch%' OR p.`organisation` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";

if($tabid == 'my'){    
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , m.id as mid, m.fullname as mname , p.id as pid, p.organisation FROM fin_fddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id INNER JOIN prj_organisation as p on f.orgnist = p.id WHERE f.created_by = '$sesid' $dates $search $search_2
        ORDER BY f.id DESC ");
}
else if($tabid == '11'){    
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , m.id as mid, m.fullname as mname , p.id as pid, p.organisation FROM fin_fddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id INNER JOIN prj_organisation as p on f.orgnist = p.id WHERE 1=1 $dates $search $search_2
        ORDER BY f.id DESC ");
}
else if($tabid == '0'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , m.id as mid, m.fullname as mname , p.id as pid, p.organisation FROM fin_fddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id INNER JOIN prj_organisation as p on f.orgnist = p.id where (f.status = '0' OR f.status = '2') $dates $search $search_2");
}else if($tabid == '1'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , m.id as mid, m.fullname as mname , p.id as pid, p.organisation FROM fin_fddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id INNER JOIN prj_organisation as p on f.orgnist = p.id where f.status = '1' $condition $dates $search $search_2");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , m.id as mid, m.fullname as mname , p.id as pid, p.organisation FROM fin_fddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id INNER JOIN prj_organisation as p on f.orgnist = p.id where f.status = '6' $condition $dates $search $search_2");
}else if($tabid == '3'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , m.id as mid, m.fullname as mname , p.id as pid, p.organisation FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id where f.status = '3'  $condition $dates $search $search_2");
}else if($tabid == '4'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , m.id as mid, m.fullname as mname, h.fd_id, h.check_status, h.created_by as hc_by , p.id as pid, p.organisation FROM fin_fddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id INNER JOIN fin_fd_enquiry_msgs as h ON f.id = h.fd_id INNER JOIN mstr_emp as emp on emp.id = h.created_by INNER JOIN prj_organisation as p on f.orgnist = p.id where f.status = '4' AND h.check_status = '4' AND h.created_by ='" . $sesid . "' $dates $search $search_2");
}

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $url = "finance/security/allfd.php";
    $menuid = getMenuById($con, $url);
    $stat = $fetch->status;
    $stage_no = $fetch->stage_no;
    $dt = $fetch->created_on;
    $datefomat = getdateformat($con); //D-M-Y
    $dts = date($datefomat, strtotime($dt));
    $table = "fin_fd_enquiry_msgs";
    $fieldname = "fd_id";
    $refid = $fetch->id;
    $refcolmn = "check_status";
    $empid = $fetch->created_by;
    $deptid = getdeptid($con, $empid);
    $approver_array=[];	
    $project_id = '';
    $subproj_id = '';
    $request_amount = $fetch->fd_amt;
    $employeeid = getapprover($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount,$empid);
    $approver_array[] = $employeeid;
    /* function to get status */
    $getfield = "remark";
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
    /* function to get next approver */
    if ($stat == 0 || $stat == 2){
        $status_details = payliststatuswith($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount, $empid);
    }else {
        $status_details = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
    }

    $slno =  $i;
    $fddate = $fetch->fd_date;
    $fdno = "'".$fetch->fd_no."'";
    $fdamt = $fetch->fd_amt;
    $fdacn = "'".$fetch->accntno."'";
    $fdbaknm = $fetch->fd_banknm;
    $fdexpdt = $fetch->fdexpr_date;
    $fdln = $fetch->fd_lien;
    $fdby =  $fetch->mname;



    $avail_amt = (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null) ? $fetch->remaingfd_amt : $fetch->fd_amt;

    if ($tabid == '0') {
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sesid, $approver_values)) {
          $data = array($i,$fetch->organisation,$fddate,$fdno,$fdamt,$avail_amt,$fdacn,$fdbaknm,$fdexpdt,$fdln, $fdby, $status,$status_details);
          fputcsv($file, $data);
          $i++;
        }
    }else{
        $data = array($i,$fetch->organisation,$fddate,$fdno,$fdamt,$avail_amt,$fdacn,$fdbaknm,$fdexpdt,$fdln, $fdby, $status,$status_details);
        // rani 24-09-2026
        $approver_array = getApprover_delay($con, $table, $fieldname, $refcolmn, $history_stage, $history_action_by, 'created_on', $refid);
        $approvalData   = getApprovalCsvData($approver_array, $maxApprover);
        $data           = array_merge($data, $approvalData);
        // rani 24-09-2026 end
        fputcsv($file, $data);
        $i++;
    }

}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();

//}
function getMenuById($con,$menuurl){

    $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
  
    $getmenid = mysqli_fetch_object($getmenuid);
  
    $menuid = $getmenid->id;
  
    return $menuid;
  
}

function getdateformat($con){ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");
  
    $getdate = mysqli_fetch_assoc($getdateformatdetails);
  
    return $getdate['value'];
  
}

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

// get status

function getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn){
  // AND ".$refcolmn." != '12' is used for parallel section.
  $resultdetails = mysqli_query($con,"SELECT ".$getfield." as remark,".$refcolmn." as status FROM ".$table."  WHERE ".$fieldname."= ".$refid." AND ".$refcolmn." != '12'  ORDER BY id DESC LIMIT 1");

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

        $custatus = "Pending";

      }else if($getstatusdata->status == '1'){

        $custatus = "Approved";

      }else if($getstatusdata->status == '5'){

        $custatus = "Encashed";

      }else if($getstatusdata->status == '9'){

        $custatus = "Cancel";

      }else{

        $custatus = "Request Raised";

      }

    }

}else{

    $custatus = "Not Available";

}

return $custatus;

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

//status with for cancel,recheck from details table

function statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield){

  $resultdetails = mysqli_query($con,"SELECT x.".$getfield.",y.fullname FROM ".$table." x, `mstr_emp` y WHERE x.".$fieldname."= ".$refid." AND  x.".$getfield." = y.`id` ORDER BY x.id DESC LIMIT 1");

  $getstatusdtls = mysqli_fetch_object($resultdetails);

  if($stat == 1){
    if($getstatusdtls->fullname != ''){
        $actionmsg = "Approved By ".$getstatusdtls->fullname;
    }else{
        $actionmsg = "Approved";
    }
    

  }

  if($stat == 4){

  $actionmsg = "Hold By ".$getstatusdtls->fullname;

  }

  if($stat == 3){

    $actionmsg = "Recheck By ".$getstatusdtls->fullname;

  }

  if($stat == 6){

    $actionmsg = "Reject By ".$getstatusdtls->fullname;

  }
  if($stat == 5){

    $actionmsg = "Encashed By ".$getstatusdtls->fullname;

  }

  if($stat == 9){

    $actionmsg = "Cancel By ".$getstatusdtls->fullname;

  }

  return $actionmsg;

}


function getEmpIdAprv($con, $emp_type, $project_id = '', $subproj_id = '', $dept_id = '', $reqby_id = '')
{
  if ($emp_type == 'BH') {
    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE
          x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`bsnsunit_id`=y.`position` and y.`abbreviation`='$emp_type'
        ");
    $emplid = array();
    foreach ($splrsql as $key => $value) {
      $emplid[] = $value['head_name'];
    }
    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'ZH') {
    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE
          x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`zone_id`=y.`position` and y.`abbreviation`='$emp_type'
        ");
    $emplid = array();
    foreach ($splrsql as $key => $value) {
      $emplid[] = $value['head_name'];
    }
    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'DH') {
    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id' ");
    $emplid = array();
    foreach ($splrsql as $key => $value) {
      $emplid[] = $value['head_name'];
    }
    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'VH') {
    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id'");
    $emplid = array();
    foreach ($splrsql as $key => $value) {
      $emplid[] = $value['head_name'];
    }
    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'PM') {
    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
    $emplid = array();
    foreach ($splrsql as $key => $value) {
      $emplid[] = $value['head_name'];
    }
    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'PI') {
    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
    $emplid = array();
    foreach ($splrsql as $key => $value) {
      $emplid[] = $value['head_name'];
    }
    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'RA') {
    $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$reqby_id' AND y.`auth_dept`='$dept_id'");
    $emplid = array();
    foreach ($splrsql as $key => $value) {
      $emplid[] = $value['auth_emp_id'];
    }
    return $employeeid = implode(",", $emplid);
  }
}

// to get emp name by id
function getEmpByName($con, $empdata)
{
  $emparr = array();
  foreach ($empdata as $key => $value) {
    $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$value'  ");
    $fthst = mysqli_fetch_object($splyqr);
    $emparr[] = $fthst->fullname;
  }
  if (count($emparr) > 0) {
    $emparray = $emparr;
  } else {
    $emparray = "Not available";
  }
  return $emparray;
}



///------------------------------ rani 

//===================add by rani 24-09-2024

  /*
    $histrytable            : History table name
    $history_refclmn_name   : History table reference column name (linked to the main table)
    $history_approve_status : History table approval status column name
    $history_stage          : History table approval stage column name
    $history_action_by      : History table action-by column name
    $history_action_date    : History table action date/time column name
    $maintable_id_value     : Main table column value (used to link the history table)

    $approver_array         : Return value of the getApprover_delay() function
    $maxStage               : Return value of the getmaxStage() function 
    $maxApprover            : Return value of the getmaxapprover() function
  */ 

  // getApprover_delay() This function for get the all approver stage wise in a array
    function getApprover_delay($con,$histrytable,$history_refclmn_name,$history_approve_status,$history_stage,$history_action_by,$history_action_date,$maintable_id_value) {
    
        $qry = "
            SELECT
                h.id,
                h.`$history_refclmn_name` AS ref_id,
                h.`$history_approve_status` AS approval_status,
                h.`$history_stage` AS workflow_stage,
                h.`$history_action_by` AS action_by_col,
                h.`$history_action_date` AS action_date_col,
                r.`$history_action_by` AS raise_by,
                r.`$history_action_date` AS raise_date
            FROM `$histrytable` h
            LEFT JOIN `$histrytable` r
                ON r.id = (
                    SELECT MAX(r2.id)
                    FROM `$histrytable` r2
                    WHERE r2.`$history_refclmn_name` = h.`$history_refclmn_name`
                      AND r2.`$history_approve_status` IN('0','10')
                      AND r2.`$history_stage` IN('0','')
                )
            WHERE h.`$history_refclmn_name` = ?
              AND h.`$history_approve_status` NOT IN ('0','3','4','94','6')
              AND h.id >r.id
            ORDER BY h.id ASC
        ";
    
        $stmt = $con->prepare($qry);
    
        if (!$stmt) {
            die("SQL Prepare Error: " . $con->error);
        }
    
        $stmt->bind_param("s", $maintable_id_value);
    
        if (!$stmt->execute()) {
            die("SQL Execute Error: " . $stmt->error);
        }
    
        $result = $stmt->get_result();
    
        if ($result->num_rows == 0) {
            $stmt->close();
            return array();
        }
    
        $approvalTrail = array();
    
        $displayStage = 1;
        $previousStatus = null;
        $previousActionTimestamp = null;
    
        while ($row = $result->fetch_assoc()) {
            $dbStage = (int)$row['workflow_stage'];
            $status  = (int)$row['approval_status'];
    
            if ($previousActionTimestamp === null) {
                if (!empty($row['raise_date'])) {
                    $previousActionTimestamp =
                        strtotime($row['raise_date']);
                }
            }
    
            if ($previousStatus === null) {
                $displayStage = 1;
            } elseif ($previousStatus == 93) {
                $displayStage++;
            }
    
            if ($status == 1 || $dbStage == 11) {
                $displayStage = 11;
            }
    
            $employeeId = $row['action_by_col'];
            $approverName = getAllemployeedetails($con,$employeeId,true);
    
            $approverName = str_replace(',', '', $approverName);
            if (empty($approverName)) {
                $approverName = 'N/A';
            }
    
            $approvalDate = '';
            $approvalTimestamp = false;
    
            if (!empty($row['action_date_col'])) {
                $approvalTimestamp = strtotime($row['action_date_col']);
    
                if ($approvalTimestamp !== false) {
                    $approvalDate = date('d-m-Y H:i:s',$approvalTimestamp);
                }
            } 
    
            $delay = '0m';
            $over_delay = 0;
    
            if ($previousActionTimestamp !== null && $approvalTimestamp !== false) {
    
                $difference = $approvalTimestamp - $previousActionTimestamp;
    
                if ($difference < 0) {
                    $difference = 0;
                }
                
                $fiveDaysInSeconds = 5 * 24 * 60 * 60;
                if ($difference > $fiveDaysInSeconds) {
                    $over_delay = 1;
                }
                
                $days = floor($difference / 86400);
                $hours = floor(
                    ($difference % 86400) / 3600
                );
    
                $minutes = floor(
                    ($difference % 3600) / 60
                );
    
                $delayParts = array();
    
                if ($days > 0) {
                    $delayParts[] = $days . 'd';
                }
    
                if ($hours > 0) {
                    $delayParts[] = $hours . 'h';
                }
    
                if ($minutes > 0) {
                    $delayParts[] = $minutes . 'm';
                }
    
    
                $delay = !empty($delayParts)
                    ? implode(' ', $delayParts)
                    : '0m';
            }
    
            if ($displayStage >= 1 && $displayStage <= 11) {
    
                $approvalTrail[$displayStage][] = array(
                    'id' => $row['id'],
                    'name' => $approverName,
                    'date' => $approvalDate,
                    'delay' => $delay,
                    'over_delay' => $over_delay,
                    'stage' => $dbStage,
                    'status' => $status
                );
            }
    
            if ($approvalTimestamp !== false) {
                $previousActionTimestamp =
                    $approvalTimestamp;
            }
    
            $previousStatus = $status;
        }
    
        $stmt->close();
        return $approvalTrail;
    }

  // getmaxStage() This function for Max stages have on history table
    function getmaxStage($con,$histrytable,$history_stage) {
        $qry = "
            SELECT MAX(`$history_stage`) AS max_stage
            FROM `$histrytable`
            WHERE `$history_stage` <> 11
        ";
    
        $result = mysqli_query($con, $qry);
    
        if (!$result) {
            return 1;
        }
    
        $row = mysqli_fetch_assoc($result);
    
        $max_stage = (int)($row['max_stage'] ?? 0);
    
        return $max_stage + 1;
    }

  // getApprover_delay_dynamic_th() This function for Dynamic Table Heading
    function getApprover_delay_dynamic_th($con, $histrytable, $history_stage){
        $maxStage = getmaxStage($con,$histrytable,$history_stage);
        $html = '';
        for ($stage = 1; $stage <= $maxStage; $stage++) {
            $is_final = ($stage == $maxStage);
            $stage_name = $is_final
                ? 'Final Stage'
                : 'Stage ' . $stage;
    
            $stage_id = $is_final
                ? 'stage_11'
                : 'stage_' . $stage;
    
            $html .= '
                <th id="' . $stage_id . '" class="text-center">
                    ' . $stage_name . '
                </th>
            ';
        }
    
        return $html;
    }


  // getApprover_delay_dynamic_td() This function for Dynamic Table Data
    function getApprover_delay_dynamic_td($approver_array, $maxStage){
        $html = '';
    
        for ($td = 1; $td <= $maxStage; $td++) {
    
            $html .= '<td class="approval-stage">';
    
            $approvers = [];
    
            if ($td == $maxStage) {
                
                $approvers = $approver_array[11] ?? [];
    
            } else {
                $approvers = $approver_array[$td] ?? [];
            }
    
            if (!empty($approvers)) {
    
                foreach ($approvers as $approver) {
    
                    $name = htmlspecialchars(
                        $approver['name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $date = htmlspecialchars(
                        $approver['date'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $delay = htmlspecialchars(
                        $approver['delay'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $stage = (int)($approver['stage'] ?? 0);
                    $delayClass = (($approver['over_delay'] ?? 0) == 1)
                        ? 'bg-danger'
                        : 'bg-secondary';
                
                    $html .= '
                        <div class="mb-1">
                
                            ' . str_replace('(', '<br>(', htmlspecialchars($approver['name'])) . '
                            <small>
                                ' . htmlspecialchars($approver['date']) . '
                            </small>
                
                            <span
                                class="badge ' . $delayClass . ' ms-1 "
                                title="Delay: ' . htmlspecialchars($approver['delay']) . '"
                            >
                                ' . htmlspecialchars($approver['delay']) . '
                            </span>
                
                        </div>
                    ';
                }
    
            } else {
    
                $html .= '
                    <span class="text-muted">
                        N/A
                    </span>
                ';
            }

            $html .= '</td>';
        }
    
        return $html;
    }



  //Function for CSV download
    // getmaxapprover() This function for get max approver
    function getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage) {

        $qry = "
            SELECT MAX(approver_count) AS max_approver
            FROM (
                SELECT
                    h.`$history_refclmn_name` AS ref_id,
                    COUNT(h.`$history_action_by`) AS approver_count
                FROM `$histrytable` h
    
                LEFT JOIN `$histrytable` r
                    ON r.id = (
                        SELECT MAX(r2.id)
                        FROM `$histrytable` r2
                        WHERE r2.`$history_refclmn_name` =
                              h.`$history_refclmn_name`
                          AND r2.`$history_approve_status` IN('0','10')
                          AND r2.`$history_stage` IN('0','')
                    )
    
                WHERE h.`$history_action_by` IS NOT NULL
                  AND h.`$history_action_by` <> ''
    
                  AND h.`$history_approve_status`
                      NOT IN ('0','3','4','94','6')
    
                  AND h.id > r.id
    
                GROUP BY h.`$history_refclmn_name`
            ) AS approval_counts
        ";
    
        $result = mysqli_query($con, $qry);
    
        if (!$result) {
            return 0;
        }
    
        $row = mysqli_fetch_assoc($result);
    
        return (int)($row['max_approver'] ?? 0);
    }

    // getApprovalCsvHeaders() This function for CSV Header
    function getApprovalCsvHeaders($maxApprover){
        $headers = [];
    
        for ($person = 1; $person <= $maxApprover; $person++) {
            $headers[] = "P-$person" . "_action_by";
            $headers[] = "P-$person" . "_action_date";
            $headers[] = "P-$person" . "_delay";
        }
    
        return $headers;
    }
     
    // getApprovalCsvData() This function for CSV data 
    function getApprovalCsvData($approver_array, $maxApprover){
        $data = [];
        
        $allApprovers = !empty($approver_array)
            ? array_merge(...array_values($approver_array))
            : [];
    
        for ($person = 0; $person < $maxApprover; $person++) {
    
            $approver = $allApprovers[$person] ?? [];
    
            $data[] = $approver['name'] ?? '';
            $data[] = $approver['date'] ?? '';
            $data[] = $approver['delay'] ?? '';
        }
    
        return $data;
    }


///--------------------------- ===add by rani 24-09-2024
  // getApprover_delay() This function for get the all approver stage wise in a array
    function getApprover_delay($con,$histrytable,$history_refclmn_name,$history_approve_status,$history_stage,$history_action_by,$history_action_date,$maintable_id_value) {
    
        $qry = "
            SELECT
                h.id,
                h.`$history_refclmn_name` AS ref_id,
                h.`$history_approve_status` AS approval_status,
                h.`$history_stage` AS workflow_stage,
                h.`$history_action_by` AS action_by_col,
                h.`$history_action_date` AS action_date_col,
                r.`$history_action_by` AS raise_by,
                r.`$history_action_date` AS raise_date
            FROM `$histrytable` h
            LEFT JOIN `$histrytable` r
                ON r.id = (
                    SELECT MAX(r2.id)
                    FROM `$histrytable` r2
                    WHERE r2.`$history_refclmn_name` = h.`$history_refclmn_name`
                      AND r2.`$history_approve_status` IN('0','10')
                      AND r2.`$history_stage` IN('0','')
                )
            WHERE h.`$history_refclmn_name` = ?
              AND h.`$history_approve_status` NOT IN ('0','3','4','94','6')
              AND h.id >r.id
            ORDER BY h.id ASC
        ";
    
        $stmt = $con->prepare($qry);
    
        if (!$stmt) {
            die("SQL Prepare Error: " . $con->error);
        }
    
        $stmt->bind_param("s", $maintable_id_value);
    
        if (!$stmt->execute()) {
            die("SQL Execute Error: " . $stmt->error);
        }
    
        $result = $stmt->get_result();
    
        if ($result->num_rows == 0) {
            $stmt->close();
            return array();
        }
    
        $approvalTrail = array();
    
        $displayStage = 1;
        $previousStatus = null;
        $previousActionTimestamp = null;
    
        while ($row = $result->fetch_assoc()) {
            $dbStage = (int)$row['workflow_stage'];
            $status  = (int)$row['approval_status'];
    
            if ($previousActionTimestamp === null) {
                if (!empty($row['raise_date'])) {
                    $previousActionTimestamp =
                        strtotime($row['raise_date']);
                }
            }
    
            if ($previousStatus === null) {
                $displayStage = 1;
            } elseif ($previousStatus == 93) {
                $displayStage++;
            }
    
            if ($status == 1 || $dbStage == 11) {
                $displayStage = 11;
            }
    
            $employeeId = $row['action_by_col'];
            $approverName = getAllemployeedetails($con,$employeeId,true);
    
            $approverName = str_replace(',', '', $approverName);
            if (empty($approverName)) {
                $approverName = 'N/A';
            }
    
            $approvalDate = '';
            $approvalTimestamp = false;
    
            if (!empty($row['action_date_col'])) {
                $approvalTimestamp = strtotime($row['action_date_col']);
    
                if ($approvalTimestamp !== false) {
                    $approvalDate = date('d-m-Y H:i:s',$approvalTimestamp);
                }
            } 
    
            $delay = '0m';
            $over_delay = 0;
    
            if ($previousActionTimestamp !== null && $approvalTimestamp !== false) {
    
                $difference = $approvalTimestamp - $previousActionTimestamp;
    
                if ($difference < 0) {
                    $difference = 0;
                }
                
                $fiveDaysInSeconds = 5 * 24 * 60 * 60;
                if ($difference > $fiveDaysInSeconds) {
                    $over_delay = 1;
                }
                
                $days = floor($difference / 86400);
                $hours = floor(
                    ($difference % 86400) / 3600
                );
    
                $minutes = floor(
                    ($difference % 3600) / 60
                );
    
                $delayParts = array();
    
                if ($days > 0) {
                    $delayParts[] = $days . 'd';
                }
    
                if ($hours > 0) {
                    $delayParts[] = $hours . 'h';
                }
    
                if ($minutes > 0) {
                    $delayParts[] = $minutes . 'm';
                }
    
    
                $delay = !empty($delayParts)
                    ? implode(' ', $delayParts)
                    : '0m';
            }
    
            if ($displayStage >= 1 && $displayStage <= 11) {
    
                $approvalTrail[$displayStage][] = array(
                    'id' => $row['id'],
                    'name' => $approverName,
                    'date' => $approvalDate,
                    'delay' => $delay,
                    'over_delay' => $over_delay,
                    'stage' => $dbStage,
                    'status' => $status
                );
            }
    
            if ($approvalTimestamp !== false) {
                $previousActionTimestamp =
                    $approvalTimestamp;
            }
    
            $previousStatus = $status;
        }
    
        $stmt->close();
        return $approvalTrail;
    }

  // getmaxStage() This function for Max stages have on history table
    function getmaxStage($con,$histrytable,$history_stage) {
        $qry = "
            SELECT MAX(`$history_stage`) AS max_stage
            FROM `$histrytable`
            WHERE `$history_stage` <> 11
        ";
    
        $result = mysqli_query($con, $qry);
    
        if (!$result) {
            return 1;
        }
    
        $row = mysqli_fetch_assoc($result);
    
        $max_stage = (int)($row['max_stage'] ?? 0);
    
        return $max_stage + 1;
    }

  // getApprover_delay_dynamic_th() This function for Dynamic Table Heading
    function getApprover_delay_dynamic_th($con, $histrytable, $history_stage){
        $maxStage = getmaxStage($con,$histrytable,$history_stage);
        $html = '';
        for ($stage = 1; $stage <= $maxStage; $stage++) {
            $is_final = ($stage == $maxStage);
            $stage_name = $is_final
                ? 'Final Stage'
                : 'Stage ' . $stage;
    
            $stage_id = $is_final
                ? 'stage_11'
                : 'stage_' . $stage;
    
            $html .= '
                <th id="' . $stage_id . '" class="text-center">
                    ' . $stage_name . '
                </th>
            ';
        }
    
        return $html;
    }


  // getApprover_delay_dynamic_td() This function for Dynamic Table Data
    function getApprover_delay_dynamic_td($approver_array, $maxStage){
        $html = '';
    
        for ($td = 1; $td <= $maxStage; $td++) {
    
            $html .= '<td class="approval-stage">';
    
            $approvers = [];
    
            if ($td == $maxStage) {
                
                $approvers = $approver_array[11] ?? [];
    
            } else {
                $approvers = $approver_array[$td] ?? [];
            }
    
            if (!empty($approvers)) {
    
                foreach ($approvers as $approver) {
    
                    $name = htmlspecialchars(
                        $approver['name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $date = htmlspecialchars(
                        $approver['date'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $delay = htmlspecialchars(
                        $approver['delay'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $stage = (int)($approver['stage'] ?? 0);
                    $delayClass = (($approver['over_delay'] ?? 0) == 1)
                        ? 'bg-danger'
                        : 'bg-secondary';
                
                    $html .= '
                        <div class="mb-1">
                
                            ' . str_replace('(', '<br>(', htmlspecialchars($approver['name'])) . '
                            <small>
                                ' . htmlspecialchars($approver['date']) . '
                            </small>
                
                            <span
                                class="badge ' . $delayClass . ' ms-1 "
                                title="Delay: ' . htmlspecialchars($approver['delay']) . '"
                            >
                                ' . htmlspecialchars($approver['delay']) . '
                            </span>
                
                        </div>
                    ';
                }
    
            } else {
    
                $html .= '
                    <span class="text-muted">
                        N/A
                    </span>
                ';
            }

            $html .= '</td>';
        }
    
        return $html;
    }



  //Function for CSV download
    // getmaxapprover() This function for get max approver
    function getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage) {

        $qry = "
            SELECT MAX(approver_count) AS max_approver
            FROM (
                SELECT
                    h.`$history_refclmn_name` AS ref_id,
                    COUNT(h.`$history_action_by`) AS approver_count
                FROM `$histrytable` h
    
                LEFT JOIN `$histrytable` r
                    ON r.id = (
                        SELECT MAX(r2.id)
                        FROM `$histrytable` r2
                        WHERE r2.`$history_refclmn_name` =
                              h.`$history_refclmn_name`
                          AND r2.`$history_approve_status` IN('0','10')
                          AND r2.`$history_stage` IN('0','')
                    )
    
                WHERE h.`$history_action_by` IS NOT NULL
                  AND h.`$history_action_by` <> ''
    
                  AND h.`$history_approve_status`
                      NOT IN ('0','3','4','94','6')
    
                  AND h.id > r.id
    
                GROUP BY h.`$history_refclmn_name`
            ) AS approval_counts
        ";
    
        $result = mysqli_query($con, $qry);
    
        if (!$result) {
            return 0;
        }
    
        $row = mysqli_fetch_assoc($result);
    
        return (int)($row['max_approver'] ?? 0);
    }

    // getApprovalCsvHeaders() This function for CSV Header
    function getApprovalCsvHeaders($maxApprover){
        $headers = [];
    
        for ($person = 1; $person <= $maxApprover; $person++) {
            $headers[] = "P-$person" . "_action_by";
            $headers[] = "P-$person" . "_action_date";
            $headers[] = "P-$person" . "_delay";
        }
    
        return $headers;
    }
     
    // getApprovalCsvData() This function for CSV data 
    function getApprovalCsvData($approver_array, $maxApprover){
        $data = [];
        
        $allApprovers = !empty($approver_array)
            ? array_merge(...array_values($approver_array))
            : [];
    
        for ($person = 0; $person < $maxApprover; $person++) {
    
            $approver = $allApprovers[$person] ?? [];
    
            $data[] = $approver['name'] ?? '';
            $data[] = $approver['date'] ?? '';
            $data[] = $approver['delay'] ?? '';
        }
    
        return $data;
    }

//get All employee deatils from id 
function getAllemployeedetails($con, $employeeid, $isExcelExport = false)
{
    $empalldetails = mysqli_query($con, "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $employeeid . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $employeeid . "'");
    if (!$empalldetails) {
        return "Error In getAllemployeedetails function: " . mysqli_error($con);
    }
    if (mysqli_num_rows($empalldetails) > 0) {
        $fetchqwerty = mysqli_fetch_object($empalldetails);

        if ($fetchqwerty) {
            if ($employeeid == '0') {
                return 'Other';
            } else {

                // Default
                $statusDisplay = '';

                if ($fetchqwerty->status == '0') {
                    $statusDisplay = $isExcelExport
                        ? ' (Resigned Employee)'
                        : ' <span style="color:red;font-weight:bold;">(Resigned Employee)</span>';
                } elseif ($fetchqwerty->status == '1') {
                    $statusDisplay = $isExcelExport
                        ? ' (Active Employee)'
                        : ' <span style="color:green;font-weight:bold;">(Active Employee)</span>';
                } elseif ($fetchqwerty->status == '2') {
                    $statusDisplay = $isExcelExport
                        ? ' (Blocked Employee)'
                        : ' <span style="color:orange;font-weight:bold;">(Blocked Employee)</span>';
                }

                return $fetchqwerty->name .
                    ' (' . $fetchqwerty->desig . ', ' .
                    $fetchqwerty->dept_name . ', ' .
                    $fetchqwerty->employee_id . ')' .
                    $statusDisplay;
            }
        }
    }


    return null;
}

/// ============= end 
