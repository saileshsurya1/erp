<?php
require_once('../../config.php');

$filename = 'loansanction_tab_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","ORGANISATION","Sanction ID","LETTER NO","FINANCIAL INST NAME","BRANCH","FIN INST TYPE","SANC AMT","DT OF SANC","DT OF EXP","Created BY","Created On","Status","Approval Status Details");
fputcsv($file, $column_headers);

$query = $_GET['query'];
$pg_type = $_GET['pg_type'];
$sesid = $_GET['sesid'];
$result = mysqli_query($con,$query );
$sl = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $url = "finance/loan_sanction/loansanction.php";
    $menuid = getMenuById($con, $url);
    $stat = $fetch->finaldd_status;
    $stage_no = $fetch->stage_no;

    $table = "fin_loan_sanction_history_details";
    $fieldname = "loan_sanc_id";
    $refid = $fetch->id;
    $refcolmn = "check_status";
    $empid = $fetch->created_by;
    $deptid = getdeptid($con, $empid);
    $approver_array=[];	
    $project_id = '';
    $subproj_id = '';
    $request_amount = '';
    $employeeid = getapprover($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount, $empid);
    $approver_array[] = $employeeid;
    /* function to get status */
    $getfield = "remark";
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
    /* function to get next approver */
    if ($stat == 0 || $stat == 2){
        $status_details = payliststatuswith($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount, $empid);
    }else {
        $status_details = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
    }

    $sqlorg=mysqli_query($con,"SELECT organisation from `prj_organisation` where id='$fetch->org_id'");
    $fetchorg=mysqli_fetch_object($sqlorg);
    if ($fetch->fin_inst_type == 'Bank') {
        $bnkid = $fetch->bank_nbfc_id;
        if($bnkid){
        $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid'");
        $fthbnk = mysqli_fetch_object($bnkqr);
        $inst_nm = $fthbnk->bankname;
        }else{
        $inst_nm = "Not Available";
        }
    } else {
            $nbfcid = $fetch->bank_nbfc_id;
            if($nbfcid){
            $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
            $fthnbfc = mysqli_fetch_object($nbfcqr);
            $inst_nm = $fthnbfc->nbfcname;
            }else{
            $inst_nm = "Not Available";
            }
    }
    $dt = $fetch->do_sanc;
    $datefomat = getdateformat($con); //D-M-Y
    $dts = date($datefomat, strtotime($dt));
    $e_dt = $fetch->do_exp;
    $datefomats = getdateformat($con); //D-M-Y
    $dtts = date($datefomats, strtotime($e_dt));

    $cron_time_sql = mysqli_query($con, "SELECT created_on FROM `fin_loan_sanction_history_details` WHERE `loan_sanc_id` = $fetch->id AND `check_status` = 0 AND `stage_num` = 0 ORDER BY id ASC LIMIT 1");
    $fetch_time = mysqli_fetch_object($cron_time_sql);
    if ($fetch_time) {
        $con_dtts = $fetch_time->created_on;
        $dateformat = getdateformat($con); 
        $con_dates = date($dateformat, strtotime($con_dtts));
        $your_array = explode(" ", $con_dtts);
    }

     if ($pg_type == 'pending') {
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sesid, $approver_values)) {
            $a = $fetchorg->organisation;
            $b = $fetch->sanc_id;
            $c = $fetch->letter_no;
            $d = $inst_nm;
            $e = $fetch->branch_name;
            $f = $fetch->fin_inst_type;
            $g = $fetch->sanc_amt;
            $h = $dts;
            $i = $dtts;
            $j = $fetch->fullname;
            $time_part = isset($your_array[1]) ? $your_array[1] : '00:00:00';
            $m = $con_dates . ' ' . $time_part;
            $k = $status;
            $l = $status_details;
            $data = array($sl,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$m,$k,$l);
            fputcsv($file, $data);
            $sl++;
        }
    }else{
        $a = $fetchorg->organisation;
        $b = $fetch->sanc_id;
        $c = $fetch->letter_no;
        $d = $inst_nm;
        $e = $fetch->branch_name;
        $f = $fetch->fin_inst_type;
        $g = $fetch->sanc_amt;
        $h = $dts;
        $i = $dtts;
        $j = $fetch->fullname;
        $time_part = isset($your_array[1]) ? $your_array[1] : '00:00:00';
        $m = $con_dates . ' ' . $time_part;
        $k = $status;
        $l = $status_details;
        $data = array($sl,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$m,$k,$l);
        fputcsv($file, $data);
        $sl++;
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

        $custatus = "Pending Stage";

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