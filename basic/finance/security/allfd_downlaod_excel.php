<?php
require_once('../../config.php');

$filename = 'allfd.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Organisation","CIF No/CRN No","FD Number","FD Amount", "Available Principal", "Bank Account No", "Bank Name","IFSC", 
"FD Date", "EXP Date", "Auto Renew", "Days", "Anual Interest","Interest Credit Frequency","Maturity Amount", "Linen","Status", "Status Details");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];
if (isset ($_GET['sesid'])){
    $sesid = $_GET['sesid'];
    $condition = "AND f.created_by = '$sesid'";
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
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , p.id as pid, p.organisation as pname,m.id as mid, m.fullname as mname FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id INNER JOIN mstr_emp as m on f.created_by = m.id WHERE f.created_by = '$sesid' $dates $search $search_2
    ORDER BY f.id DESC");   
}
else if($tabid == '11'){    
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , p.id as pid, p.organisation as pname,m.id as mid, m.fullname as mname FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id INNER JOIN mstr_emp as m on f.created_by = m.id WHERE 1=1 $dates $search $search_2
    ORDER BY f.id DESC");   
}
else if($tabid == '0'){
        $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , p.id as pid, p.organisation as pname FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id INNER JOIN mstr_emp as m on f.created_by = m.id where (f.status = '0' OR f.status = '2')  $dates $search $search_2");
}else if($tabid == '1'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` ,m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id INNER JOIN mstr_emp as m on f.created_by = m.id where f.status = '1' $condition $dates $search $search_2");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no`,m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id INNER JOIN mstr_emp as m on f.created_by = m.id where f.status = '6' $condition $dates $search $search_2");
}else if($tabid == '3'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no`,m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id INNER JOIN mstr_emp as m on f.created_by = m.id where f.status = '3' $condition $dates $search $search_2");
}else if($tabid == '4'){
    $result = mysqli_query($con, "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no` , p.id as pid, p.organisation as pname ,m.fullname as mname, h.fd_id, h.check_status, h.created_by as hc_by FROM fin_fddtls as f INNER JOIN prj_organisation as p on f.orgnist = p.id INNER JOIN mstr_emp as m on f.created_by = m.id INNER JOIN fin_fd_enquiry_msgs as h ON f.id = h.fd_id INNER JOIN mstr_emp as emp on emp.id = h.created_by where f.status = '4' AND h.check_status = '4' AND h.created_by ='" . $sesid . "'  $dates $search $search_2");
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
    $employeeid = getapprover($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount, $empid);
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


     $fdcif = "'".$fetch->ciforcrn_no."'";
     $fdno = "'".$fetch->fd_no."'";
     $ifsc = "'".$fetch->bank_ifsc."'";
     $fdacn = "'".$fetch->accntno."'";

// sailesh start 25-09-2026
     $tot_approved_deductions = 0;
     $tot_interest_to_bal = 0;
     $calc_qry = mysqli_query($con, "SELECT 
         SUM(requested_principal) as tot_approved, 
         SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
         FROM fin_fd_transactions WHERE parent_fd_id = '$fetch->id' AND status = 1");
     if ($calc_row = mysqli_fetch_object($calc_qry)) {
         $tot_approved_deductions = floatval($calc_row->tot_approved);
         $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
     }
     $avail_amt = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
     if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
         $avail_amt = floatval($fetch->remaingfd_amt);
     }
// 25-09-2026 end

     if ($tabid == '0') {
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sesid, $approver_values)) {
            $data = array($i,$fetch->pname, $fdcif ,$fdno , $fetch->fd_amt, $avail_amt, $fdacn , $fetch->fd_banknm,
            $ifsc,$fetch->fd_date, $fetch->fdexpr_date,$fetch->autornw_fd,$fetch->fd_days, $fetch->fb_rateint,$fetch->instcrdfq,$fetch->matr_amt,$fetch->fd_lien,$status,$status_details);
            fputcsv($file, $data);
            $i++;
        }
    }else{
        $data = array($i,$fetch->pname, $fdcif ,$fdno , $fetch->fd_amt, $avail_amt, $fdacn , $fetch->fd_banknm,
        $ifsc,$fetch->fd_date, $fetch->fdexpr_date,$fetch->autornw_fd,$fetch->fd_days, $fetch->fb_rateint,$fetch->instcrdfq,$fetch->matr_amt,$fetch->fd_lien,$status,$status_details);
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

      }else if($getstatusdata->status == '5'){

        $custatus = "Encashed";

      }else if($getstatusdata->status == '9'){

        $custatus = "Cancel";

      }else if($getstatusdata->status == '1'){

        $custatus = "Approved";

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

// status with for cancel,recheck from details table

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