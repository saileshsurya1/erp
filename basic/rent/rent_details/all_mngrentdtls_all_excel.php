<?php
require_once('../../config.php');
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

function getMenuById($con,$menuurl){
    $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
    return $menuid;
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
function getdateformat($con){ // get currency form dynamic table

  $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

  $getdate = mysqli_fetch_assoc($getdateformatdetails);

  return $getdate['value'];

}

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
function getEmpIdAprv($con,$emp_type,$project_id='',$subproj_id='',$dept_id='',$reqby_id=''){
    if($emp_type == 'BH')
      {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE
          x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`bsnsunit_id`=y.`position` and y.`abbreviation`='$emp_type'
         ");
          $emplid = array();
         foreach($splrsql as $key => $value){
          $emplid[] = $value['head_name'];
         }
         return $employeeid = implode(",", $emplid);
      }
      else if($emp_type == 'ZH')
      {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE
  
          x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`zone_id`=y.`position` and y.`abbreviation`='$emp_type'
         ");
        $emplid = array();
         foreach($splrsql as $key => $value){
          $emplid[] = $value['head_name'];
         }
         return $employeeid = implode(",", $emplid);
      }
      else if($emp_type == 'DH')
      {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id' ");
          $emplid = array();
         foreach($splrsql as $key => $value){
          $emplid[] = $value['head_name'];
         }
         return $employeeid = implode(",", $emplid);
      }
      else if($emp_type == 'VH')
      {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id'");
        $emplid = array();
         foreach($splrsql as $key => $value){
          $emplid[] = $value['head_name'];
         }
         return $employeeid = implode(",", $emplid);
      }
      else if($emp_type == 'PM')
      {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
          $emplid = array();
         foreach($splrsql as $key => $value){
          $emplid[] = $value['head_name'];
         }
         return $employeeid = implode(",", $emplid);
      }
      else if($emp_type == 'PI')
      {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
          $emplid = array();
         foreach($splrsql as $key => $value){
          $emplid[] = $value['head_name'];
         }
         return $employeeid = implode(",", $emplid);
      }  
      else if($emp_type == 'RA')
      {
        $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$reqby_id' AND y.`auth_dept`='$dept_id'");
          $emplid = array();
         foreach($splrsql as $key => $value){
          $emplid[] = $value['auth_emp_id'];
         }
         return $employeeid = implode(",", $emplid);
      }
}
function getEmpByName($con,$empdata){
    $emparr=array();
    foreach ($empdata as $key => $value) {
      $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$value'  ");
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
$filename = 'Manage_rent.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Rent Code","Req No","Rent Rate","Organisation","Project","Sub Project","Rent Start Date","Rent End Date","Requirement","Purpose","Payment Mode","Machine Type","House Type","House Position","Locality","shape","Sd Amount","Owner","Owner Contact","Owner Alternative Contact No","Owner Email","Owner Address","Created By","Created On","Payment Start From Date","Due Date","Place","Increment","Rent Agreement No","Agreement Date","Pan No","Adhar No","Status","Approval Status Details");
fputcsv($file, $column_headers);
if(isset($_GET['query'])){
  $query = $_GET['query'];
}else{
  $query = $_POST['query'];
}
$statement = mysqli_query($con, $query);
$total_results = mysqli_num_rows($statement);
if ($total_results == 0) 
{
    $Error_message = "NO RECORDS FOUND.";
}
$sl = 1;
while ($fetch = mysqli_fetch_object($statement)) {
$refid = $fetch->id;
      $empid = $fetch->created_by;
      $url = "rent/rent_details/all_mng_rent_dtls.php";
      $stat = $fetch->ent_status;
      $stage_no = $fetch->stage_no;
      $dt = $fetch->created_at;
      $menuid = getmenubyid($con, $url);
      $stageno = $fetch->stage_no;
     $table = "rent_details_approval_history";
      $fieldname = "parent_id";
    
      $datefomat = getdateformat($con); //D-M-Y
      $dts = date($datefomat, strtotime($dt));
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $refid = $fetch->id;
      $refcolmn = "approve_status";
      $deptid = getdeptid($con, $empid);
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
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $fetch->id, $stat, 'created_by');
        $color1 = 'color:Green';
      }
      $created_on= date('Y-m-d'); 
      $startdt = 60;
      $expdtt = date("Y-m-d", strtotime($fetch->rent_end_dt));
      $cdate = new DateTime($expdtt);
      $cdate->modify("-". ($startdt ) . " day");
      $bdate = $cdate->format('Y-m-d');
      $dbDate = $fetch->rent_end_dt;
      
      $sqlqwerty=mysqli_query($con,"SELECT companynm from `prj_creditor` where id='$fetch->owner_id'");
      $fetchqwerty=mysqli_fetch_object($sqlqwerty);
      $sqlorg=mysqli_query($con,"SELECT organisation from `prj_organisation` where id='$fetch->org_id'");
      $fetchorg=mysqli_fetch_object($sqlorg);
      $sqlprj=mysqli_query($con,"SELECT pname from `prj_project` where id='$fetch->prj_id'");
      $fetchprj=mysqli_fetch_object($sqlprj);
      $sqlsubprj=mysqli_query($con,"SELECT spname from `prj_subproject` where id='$fetch->sp_id'");
      $fetchsubprj=mysqli_fetch_object($sqlsubprj);
      $sqlemp=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$fetch->created_by'");
      $fetchemp=mysqli_fetch_object($sqlemp);

      $a = $fetch->rent_code;
      $a2 = $fetch->req_no;
      $b = $fetch->rent_rate;
      $c = $fetchqwerty->companynm;
      $d = $fetchorg->organisation;
      $e = $fetchprj->pname;
      $f = $fetchsubprj->spname;
      $g = $fetch->rent_start_dt;
      $h = $fetch->rent_end_dt;
      $i = $fetch->requirement;
      $j = $fetch->purpose;
      $k = $fetch->pay_mode;
      $l = $fetch->machine_type;
      $htype = $fetch->house_type;
      $hpos = $fetch->house_position;
      $local = $fetch->locality;
      $m = $fetch->shape;
      $sd_amt = $fetch->sd_amount;
      $cno = $fetch->owner_cntct_no;
      $acno = $fetch->owner_alt_no;
      $cemail = $fetch->owner_email;
      $cadd= $fetch->owner_addrs;
      $n = $fetchemp->fullname;
      $o = $fetch->created_on;
      $p = $status;
      $q = $data;
      $r = $fetch->pymnt_dt;
      $s = $fetch->due_dt;
      $t = $fetch->rent_place;
      $u = $fetch->increment;
      $v = $fetch->agrmnt_no;
      $w = $fetch->agrmnt_dt;
      $x = $fetch->pan_no;
      $y = $fetch->aadhar_attach;

    $data = array($sl,$a,$a2,$b,$d,$e,$f,$g,$h,$i,$j,$k,$l,$htype,$hpos,$local,$m,$sd_amt,$c,$cno,$acno,$cemail,$cadd,$n,$o,$r,$s,$t,$u,$v,$w,$x,$y,$p,$q);
    fputcsv($file, $data);
    $sl++;
}
fclose($file);

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: text/csv; charset=UTF-8");

readfile($filename);
unlink($filename);
exit();


?>