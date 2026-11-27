<?php
require_once('../../config.php');

$filename = 'all_fields_dd_download.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Organisation","DD Date", "DD EXP Date","DD Number","DD Amount","Beneficiary","Payable Branch", "Bank Account No", "Bank Name","Bank IFSC","CIF No/CRN No", 
 "Purpose","Status", "Status Details");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];
if (isset ($_GET['sesid'])){
    $sesid = $_GET['sesid'];
    $condition = "AND d.created_by = '$sesid'";
}else {
    $condition = "";
}

$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$dd_no = $_GET['dd_no'];
$accnt_no = $_GET['account_no'];
$emp_name =  $_GET['emp_name'];
$bank_nm = $_GET['bank_nm'];
$status =  $_GET['status'];
$organisation =  $_GET['organisation'];
$altbsurch = $_GET['altbsurch'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(d.`dd_date`) BETWEEN '$date1' AND '$date2' ";
                
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(d.`dd_date`) >= '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(d.`dd_date`) <= '$date2' ";
}else{
    $dates = "";
}


if ($status != '') {
  if ($status == '0') {
      $query = " AND (d.`status` LIKE '%0%' OR d.`status` LIKE '%2%')";
  } else {
      $query = " AND d.`status` LIKE '%$status%' ";
  }
}

$search .= " AND  d.`dd_no` LIKE '%$dd_no%'  AND d.`dd_accntno` LIKE '%$accnt_no%' AND d.`created_by` LIKE '%$emp_name%' AND d.`dd_banknm` LIKE '%$bank_nm%' AND d.`orgns_dd` LIKE '%$organisation%' $query ";

$search_2 .= " AND  (d.`dd_no` LIKE '%$altbsurch%'  OR d.`dd_accntno` LIKE '%$altbsurch%' OR d.`dd_banknm` LIKE '%$altbsurch%' OR d.`ddexpr_date` LIKE '%$altbsurch%' OR d.`dd_date` LIKE '%$altbsurch%' OR d.`dd_amt` LIKE '%$altbsurch%'  OR d.`benfry_dd` LIKE '%$altbsurch%' OR d.`pbranch_dd` LIKE '%$altbsurch%' OR p.`organisation` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";


if($tabid == '10'){
    $result = mysqli_query($con, "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`,m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id $dates $search $search_2 ORDER BY d.id DESC");   
}else if($tabid == '0'){
    $result = mysqli_query($con, "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`,m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN prj_organisation as p on d.orgns_dd = p.id INNER JOIN mstr_emp as m on d.created_by = m.id where (d.status = '0' OR d.status = '2') $dates $search $search_2");

}else if($tabid == '1'){
    $result = mysqli_query($con, "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no` , p.id as pid, p.organisation as pname,m.id as mid, m.fullname as mname FROM fin_ddtls as d INNER JOIN prj_organisation as p on d.orgns_dd = p.id INNER JOIN mstr_emp as m on d.created_by = m.id where d.status = '1' $dates $search $search_2");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no` , p.id as pid, p.organisation as pname,m.id as mid, m.fullname as mname FROM fin_ddtls as d INNER JOIN prj_organisation as p on d.orgns_dd = p.id INNER JOIN mstr_emp as m on d.created_by = m.id where d.status = '6'  $condition $dates $search $search_2");
}else if($tabid == '3'){
    $result = mysqli_query($con, "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no` , p.id as pid, p.organisation as pname,m.id as mid, m.fullname as mname FROM fin_ddtls as d INNER JOIN prj_organisation as p on d.orgns_dd = p.id INNER JOIN mstr_emp as m on d.created_by = m.id where d.status = '3'  $condition $dates $search $search_2");
}else if($tabid == '4'){
    $result = mysqli_query($con, "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no` , p.id as pid, p.organisation as pname, m.id as mid, m.fullname as mname FROM fin_ddtls as d INNER JOIN prj_organisation as p on d.orgns_dd = p.id INNER JOIN mstr_emp as m on d.created_by = m.id where d.status = '4' $dates $search $search_2");
}



$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $url = "finance/security/alldd.php";
    $menuid = getMenuById($con, $url);
    $stat = $fetch->status;
    $stage_no = $fetch->stage_no;
    $dt = $fetch->created_on;
    $datefomat = getdateformat($con); //D-M-Y
    $dts = date($datefomat, strtotime($dt));
    $table = "fin_dd_enquiry_msgs";
    $fieldname = "dd_id";
    $refid = $fetch->id;
    $refcolmn = "check_status";
    $empid = $fetch->created_by;
    $deptid = getdeptid($con, $empid);
    $project_id = '';
    $subproj_id = '';
    $request_amount = $fetch->dd_amt;
    $approver_array=[];
    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
    $approver_array[] = $employeeid;
    /* function to get status */
    $getfield = "remark";
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

    /* function to get next approver */
    if ($stat == 0 || $stat == 2){
        $status_details = payliststatuswith($con, $menuid, $stage_no, $stat,$project_id,$subproj_id, $deptid,$request_amount, $empid);

    }else {
        $status_details = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by');
    }

     $ddcif = "'".$fetch->dd_ciforcrno."'";
     $ddno = "'".$fetch->dd_no."'";

     $ddacn = "'".$fetch->dd_accntno."'";

     if ($tabid == '0') {
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sesid, $approver_values)) {
            $data = array($i,$fetch->pname, $fetch->dd_date,$fetch->ddexpr_date, $ddno, $fetch->dd_amt, $fetch->benfry_dd,
            $fetch->pbranch_dd,$ddacn, $fetch->dd_banknm, $fetch->dd_bnkifsc, $ddcif, $fetch->purpose_dd,$status,$status_details);
            fputcsv($file, $data);
            $i++;
        }
    }else{
        $data = array($i,$fetch->pname, $fetch->dd_date,$fetch->ddexpr_date, $ddno, $fetch->dd_amt, $fetch->benfry_dd,
       $fetch->pbranch_dd,$ddacn, $fetch->dd_banknm, $fetch->dd_bnkifsc, $ddcif, $fetch->purpose_dd,$status,$status_details);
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