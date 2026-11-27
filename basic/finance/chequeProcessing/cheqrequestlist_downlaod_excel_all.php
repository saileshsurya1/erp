<?php
require_once('../../config.php');
  function getMenuById($con,$menuurl){
      $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
      $getmenid = mysqli_fetch_object($getmenuid);
      $menuid = $getmenid->id;
      return $menuid;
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
  
  // Check Cash Range Status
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
$filename = 'Cheque_requst_List_All.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Date", "Cheque Request Number","Purpose", "Project", "Party Name","Cheque Type", "Amount", "Created On", "Created By", "Organisation", "Department", "Other Propose", "Cheque Description", "Status", "Approval Status Details");

fputcsv($file, $column_headers);

$tabid = $_GET['id'];
$sessionid = $_GET['empid'];

$statusMapping = array(
    '1' => 'Approve',
    '0' => 'Pending',
    '2' => 'Pending',
    '3' => 'Recheck',
    '6' => 'Reject',
    '4' => 'Hold'
);
if (($_GET['from_date'] != '' || $_GET['to_date'] != ''|| $_GET['chquniqnm'] != '' || $_GET['propstyp'] != '' || $_GET['pname'] != '' || $_GET['chqtyp'] != '' || $_GET['amount'] != '' || $_GET['fullname'] != '' || $_GET['status'] != '' || $_GET['altbsurch'] != ''))  
{    

    $chquniqnm = mysqli_real_escape_string($con, $_GET['chquniqnm']);    
    $propstyp = mysqli_real_escape_string($con, $_GET['propstyp']); 
    $pname = mysqli_real_escape_string($con, $_GET['pname']);    
    $chqtyp = mysqli_real_escape_string($con, $_GET['chqtyp']);    
    $amount = mysqli_real_escape_string($con, $_GET['amount']); 
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);      
    $status = mysqli_real_escape_string($con, $_GET['status']);    
    $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);    

      $query .= " AND (x.`created_on` LIKE '%" . $altbsurch . "%' OR x.`chquniqnm` LIKE '%" . $altbsurch . "%' OR x.`prjct` LIKE '%" . $altbsurch . "%' OR x.`prtyother` LIKE '%" . $altbsurch . "%' OR x.`amount` LIKE '%" . $altbsurch . "%' OR x.`chqtyp` LIKE '%" . $altbsurch . "%' OR x.`aprvl_status` LIKE '%" . $altbsurch . "%' OR x.`enteredby` LIKE '%" . $altbsurch . "%')";


    if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '')
    {  
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
    }else {
        $dates = "";
    }  
    if($tabid == '10'){   
            $result = mysqli_query($con, "SELECT x.*,m.fullname FROM `chq_rqentry` x, `mstr_emp` m  
            WHERE `chquniqnm` LIKE '%$chquniqnm%'  AND `propstyp` LIKE '%$propstyp%' AND `prjct` LIKE '%$pname%' AND `chqtyp` LIKE '%$chqtyp%'  AND `amount` LIKE '%$amount%'  AND `enteredby` LIKE '%$fullname%' AND `prpsnm` LIKE '%$propstyp%'
            AND x.`aprvl_status` LIKE '%$status%' 
            AND x.`aprvl_status` != '10' AND x.`enteredby`=m.`id` " . $dates . $query . " ORDER BY x.`chquniqnm` ASC");

    } else if($tabid == '6' || $tabid == '3'|| $tabid == '1' || $tabid == '4'){     
            $result = mysqli_query($con, "SELECT x.*,m.fullname FROM `chq_rqentry` x, `mstr_emp` m  
            WHERE `chquniqnm` LIKE '%$chquniqnm%'  AND `propstyp` LIKE '%$propstyp%' AND `prjct` LIKE '%$pname%' AND `chqtyp` LIKE '%$chqtyp%'  AND `amount` LIKE '%$amount%' AND `enteredby` LIKE '%$fullname%' AND `prpsnm` LIKE '%$propstyp%' AND x.`aprvl_status` LIKE '%$status%' 
            AND x.`enteredby`=m.`id` " . $dates . " AND x.`enteredby`='" . $tabid . "' 
            AND x.`enteredby`= '" . $sessionid . "' " . $query . " ORDER BY x.`chquniqnm` ASC");
    } else {         

            $result = mysqli_query($con, "SELECT x.*,m.fullname FROM `chq_rqentry` x, `mstr_emp` m 
            WHERE `chquniqnm` LIKE '%$chquniqnm%'  AND `propstyp` LIKE '%$propstyp%' AND `prjct` LIKE '%$pname%' AND `chqtyp` LIKE '%$chqtyp%'  AND `amount` LIKE '%$amount%' AND `enteredby` LIKE '%$fullname%' AND `prpsnm` LIKE '%$propstyp%' AND x.`aprvl_status` LIKE '%$status%' 
            AND x.`enteredby`=m.`id` " . $dates . $query . " ORDER BY x.`chquniqnm` ASC");
    }
}else
{     
    if($tabid == '10'){   
       
        $result = mysqli_query($con, "SELECT x.*,m.fullname FROM `chq_rqentry` x, `mstr_emp` m WHERE x.`enteredby`=m.`id` AND  x.`aprvl_status` !='10'  ORDER BY x.`chquniqnm` ASC ");
    }else if($tabid == '4'){ 

        $result = mysqli_query($con, "SELECT a.*,d.id as detailsid,e.fullname as fullname,emp.fullname as fullname FROM chq_rqentry as a LEFT JOIN chq_rqentry_aprvl as d on a.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = a.enteredby LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.aprvl_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY id DESC");
    }else if($tabid == '0'){

      $result = mysqli_query($con, "SELECT chq_rqentry.*, mstr_emp.fullname, mstr_emp.id as creator_id FROM chq_rqentry LEFT JOIN mstr_emp ON chq_rqentry.enteredby = mstr_emp.id WHERE chq_rqentry.aprvl_status = '2' OR chq_rqentry.aprvl_status = '0'");    
           
    }else if($tabid == '6' ){
       
        $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `chq_rqentry` x INNER JOIN `mstr_emp` m ON x.`enteredby` = m.`id` WHERE x.`aprvl_status`='".$tabid."' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`chquniqnm` ASC");
    }else if($tabid == '3' ){

        $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `chq_rqentry` x INNER JOIN `mstr_emp` m ON x.`enteredby` = m.`id` WHERE x.`aprvl_status`='".$tabid."' AND x.`enteredby`= '" . $sessionid . "' ORDER BY x.`chquniqnm` ASC");
    }else if($tabid == '1' ){

        $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `chq_rqentry` x INNER JOIN `mstr_emp` m ON x.`enteredby` = m.`id` WHERE x.`aprvl_status`='".$tabid."' AND x.`enteredby`= '" . $sessionid . "' ORDER BY x.`chquniqnm` ASC");
    }else{
       
        $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `chq_rqentry` x INNER JOIN `mstr_emp` m ON x.`enteredby` = m.`id` WHERE x.`aprvl_status`='".$tabid."' AND x.`enteredby`= '" . $sessionid . "'");
    }
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) 
{
    $Error_message = "NO RECORDS FOUND.";
}
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
      $status = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
      $refid = $fetch->id;
      $url = "finance/chequeProcessing/cheqrequestlist.php";
      $menuid = getMenuById($con, $url);
      $fetch->chquniqnm;
      $stat = $fetch->aprvl_status;
      $stage_no = $fetch->stage_no;
      $table = "chq_rqentry_aprvl";
      $fieldname = "parent_id";
      $refcolmn = "approve_status";
      $empid = $fetch->created_by;
      $deptid = getdeptid($con, $empid);
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);        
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
        $data = statuswithother($con, 'chq_rqentry_aprvl', 'parent_id', $fetch->id, $stat, 'created_by');
        $color1 = 'color:Green';
      }

    $sqlbill=mysqli_query($con,"SELECT z.`pname`,z.`id` FROM `chq_rqentry` x,`prj_project` z WHERE x.`prjct`=z.`id`  ");
    $fetchbillmilestone=mysqli_fetch_object($sqlbill); 
    $projectname =  $fetchbillmilestone->pname;

    $Organisation=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and `id`='$fetch->organisation'");
    $orgname=mysqli_fetch_object($Organisation); 
    $Organisationname =  $orgname->organisation; 

    $dprtmnt=$fetch->dprtmnt;
    $splrqr = mysqli_query($con, "SELECT * FROM `hr_department`  where status='1' AND `id`='$dprtmnt'");
    $fthsplr = mysqli_fetch_object($splrqr);
    $fthsplr->dept_name;

    $approver_values = explode(',', $employeeid);
  if (in_array($sessionid, $approver_values) && $tabid==0 ){    
    $data = array($i, 
    $fetch->entrydate,
    $fetch->chquniqnm, 
    ($fetch->propstyp == '1') ? "SUPPLY" : (
        ($fetch->prpsnm == 0) ? "OTHERS(SPECIFY DETAILS)" : (
            ($fetch->prpsnm == 2) ? "Insurance" : (
                ($fetch->prpsnm == 3) ? "Finance" : (
                    ($fetch->prpsnm == 4) ? "New account Opening" : (
                        ($fetch->prpsnm == 5) ? "For Unsecured Loan" : (
                            ($fetch->prpsnm == 6) ? "DD" : (
                                ($fetch->prpsnm == 7) ? "FD" : (
                                    ($fetch->prpsnm == 8) ? "Vendor" : (
                                        ($fetch->prpsnm == 9) ? "Transporter" : (
                                            ($fetch->prpsnm == 10) ? "Employee" : ""
                                        )
                                    )
                                )
                            )
                        )
                    )
                )
            )
        )
                                        ),
    $fetchbillmilestone->pname,
    $fetch->prtyother, 
    $fetch->chqtyp,
    $fetch->amount,
    $fetch->created_on,
    $fetch->fullname,
    $orgname->organisation,
    $fthsplr->dept_name,
    $fetch->prpsother,
    $fetch->descrip,
    $status,
    $data);
        fputcsv($file, $data);
    }else if($tabid==3 || $tabid==4 || $tabid==6 || $tabid==1 || $tabid==10){      

        $data = array($i, 
        $fetch->entrydate,
        $fetch->chquniqnm, 
        ($fetch->propstyp == '1') ? "SUPPLY" : (
            ($fetch->prpsnm == 0) ? "OTHERS(SPECIFY DETAILS)" : (
                ($fetch->prpsnm == 2) ? "Insurance" : (
                    ($fetch->prpsnm == 3) ? "Finance" : (
                        ($fetch->prpsnm == 4) ? "New account Opening" : (
                            ($fetch->prpsnm == 5) ? "For Unsecured Loan" : (
                                ($fetch->prpsnm == 6) ? "DD" : (
                                    ($fetch->prpsnm == 7) ? "FD" : (
                                        ($fetch->prpsnm == 8) ? "Vendor" : (
                                            ($fetch->prpsnm == 9) ? "Transporter" : (
                                                ($fetch->prpsnm == 10) ? "Employee" : ""
                                            )
                                        )
                                    )
                                )
                            )
                        )
                    )
                )
            )
                                            ),
        $fetchbillmilestone->pname,
        $fetch->prtyother, 
        $fetch->chqtyp,
        $fetch->amount,
        $fetch->created_on,
        $fetch->fullname,
        $orgname->organisation,
        $fthsplr->dept_name,
        $fetch->prpsother,
        $fetch->descrip,
        $status,
        $data);
        fputcsv($file, $data);
    }
    //fputcsv($file, $data);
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