<?php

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


?>