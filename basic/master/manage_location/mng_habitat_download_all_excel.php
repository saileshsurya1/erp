<?php
    require_once('../../config.php');
    $filename = 'manage_habitat_all_excel.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "State Name","District Name","Block Name","GramaPanchayat Name","Village Name","Habitat Name","Habitat Id","Created On", "Created By","Approval Status", "Approval Details");
    fputcsv($file, $column_headers);
    $tabid = $_GET['id'];
    $sessionid = $_GET['empid'];

    if (($_GET['from_date'] != '' || $_GET['to_date'] != ''||$_GET['habitat_name'] != ''||$_GET['vil_name'] != ''||$_GET['grmphy_nm'] != ''|| $_GET['block_name'] != '' || $_GET['dist_name'] != '' || $_GET['st_name'] != ''|| $_GET['fullname'] != '')){
        $habitat_name = mysqli_real_escape_string($con, $_GET['habitat_name']);
        $vilname = mysqli_real_escape_string($con, $_GET['vil_name']);
        $grmphynm = mysqli_real_escape_string($con, $_GET['grmphy_nm']);
        $blockname = mysqli_real_escape_string($con, $_GET['block_name']);
        $distname = mysqli_real_escape_string($con, $_GET['dist_name']);
        $sname = mysqli_real_escape_string($con, $_GET['st_name']);
        $fullname = mysqli_real_escape_string($con, $_GET['fullname']);
        if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '')
        {  
            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
            $dates .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
        }else {
            $dates = "";
        }
        if($tabid == '10'){
            $result = mysqli_query($con, "SELECT x.*,y.sname,z.distname,m.fullname,a.blockname,g.gpname,v.villagename FROM `prj_habitat` x,`prj_state` y,`prj_district`z,`mstr_emp` m,`prj_block` a,`prj_gpanchayat` g,`prj_village` v WHERE x.sid=y.id AND x.did=z.id AND x.bid=a.id AND x.gid=g.id AND x.vid=v.id  AND x.created_by=m.id AND habitatname LIKE '%$habitat_name%'  AND villagename LIKE '%$vilname%'  AND  gpname LIKE '%$grmphynm%' AND blockname LIKE '%$blockname%' AND distname LIKE '%$distname%' AND sname LIKE '%$sname%' AND fullname LIKE '%$fullname%' AND x.created_by=m.id ".$dates." ORDER BY x.habitatname ASC");
        }else if($tabid == '6' || $tabid == '4'|| $tabid == '3'|| $tabid == '1'){
            $result = mysqli_query($con, "SELECT x.*,y.sname,z.distname,m.fullname,a.blockname,g.gpname,v.villagename FROM `prj_habitat` x,`prj_state` y,`prj_district`z,`mstr_emp` m,`prj_block` a,`prj_gpanchayat` g,`prj_village` v WHERE x.sid=y.id AND x.did=z.id AND x.bid=a.id AND x.gid=g.id AND x.vid=v.id  AND x.created_by=m.id AND habitatname LIKE '%$habitat_name%'  AND villagename LIKE '%$vilname%'  AND  gpname LIKE '%$grmphynm%' AND blockname LIKE '%$blockname%' AND distname LIKE '%$distname%' AND sname LIKE '%$sname%' AND fullname LIKE '%$fullname%' AND x.created_by=m.id ".$dates." AND x.status='".$tabid."' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`habitatname` ASC");
        }else{
            $result = mysqli_query($con, "SELECT x.*,y.sname,z.distname,m.fullname,a.blockname,g.gpname,v.villagename FROM `prj_habitat` x,`prj_state` y,`prj_district`z,`mstr_emp` m,`prj_block` a,`prj_gpanchayat` g,`prj_village` v WHERE x.sid=y.id AND x.did=z.id AND x.bid=a.id AND x.gid=g.id AND x.vid=v.id  AND x.created_by=m.id AND habitatname LIKE '%$habitat_name%'  AND villagename LIKE '%$vilname%'  AND  gpname LIKE '%$grmphynm%' AND blockname LIKE '%$blockname%' AND distname LIKE '%$distname%' AND sname LIKE '%$sname%' AND fullname LIKE '%$fullname%' AND x.created_by=m.id ".$dates." AND x.status='".$tabid."' ORDER BY x.`habitatname` ASC");
        }
    }else{
        if ($tabid == '10') {
            $result = mysqli_query($con, "SELECT x.*,y.sname,z.distname,m.fullname,a.blockname,g.gpname,v.villagename FROM `prj_habitat` x,`prj_state` y,`prj_district`z,`mstr_emp` m,`prj_block` a,`prj_gpanchayat` g,`prj_village` v WHERE x.sid=y.id AND x.did=z.id AND x.bid=a.id AND x.gid=g.id AND x.vid=v.id  AND x.created_by=m.id  AND x.created_by=m.id  ORDER BY x.habitatname ASC");
        }else if($tabid == '4' ){
            $result = mysqli_query($con, "SELECT a.*,d.id as detailsid,s.sname,e.distname,b.blockname,g.gpname,v.villagename,m.fullname as fullname,emp.fullname as fullname FROM prj_habitat as a LEFT JOIN prj_habitat_history_details as d on a.id = d.parent_id LEFT JOIN prj_state as s on a.sid = s.id LEFT JOIN prj_district as e on a.did = e.id LEFT JOIN prj_block as b on a.bid = b.id LEFT JOIN prj_gpanchayat as g on a.gid = g.id LEFT JOIN prj_village as v on a.vid = v.id LEFT JOIN mstr_emp as m on m.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE  a.`status`='".$tabid."' AND d.created_by ='" . $sessionid . "'GROUP BY id ASC");
        }else if($tabid == '0'){
            $result = mysqli_query($con,"SELECT ph.*, ps.sname AS sname, pd.distname AS distname, pb.blockname AS blockname,pg.gpname AS gpname,pv.villagename AS villagename, m.fullname AS fullname FROM prj_habitat ph LEFT JOIN prj_state ps ON ph.sid = ps.id LEFT JOIN prj_district pd ON ph.did = pd.id LEFT JOIN prj_block pb ON ph.bid = pb.id LEFT JOIN prj_gpanchayat pg ON ph.gid = pg.id LEFT JOIN prj_village pv ON ph.vid = pv.id LEFT JOIN mstr_emp m ON pv.created_by = m.id WHERE ph.status = '2' OR ph.status = '0'");
        }else if($tabid == '6' ){
            $result = mysqli_query($con, "SELECT x.*, y.sname, z.distname,a.blockname, m.fullname,g.gpname,v.villagename FROM `prj_habitat` x INNER JOIN `prj_state` y ON x.`sid` = y.`id` INNER JOIN `prj_district` z ON x.`did` = z.`id` INNER JOIN `prj_block` a on x.`bid`=a.`id` INNER JOIN `prj_gpanchayat` g on x.`gid`=g.`id` INNER JOIN `prj_village` v on x.`vid`=v.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE  x.`status`='".$tabid."' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`habitatname` ASC");
        }else if($tabid == '3' ){
            $result = mysqli_query($con, "SELECT x.*, y.sname, z.distname,a.blockname, m.fullname,g.gpname,v.villagename FROM `prj_habitat` x INNER JOIN `prj_state` y ON x.`sid` = y.`id` INNER JOIN `prj_district` z ON x.`did` = z.`id` INNER JOIN `prj_block` a on x.`bid`=a.`id` INNER JOIN `prj_gpanchayat` g on x.`gid`=g.`id` INNER JOIN `prj_village` v on x.`vid`=v.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status`='".$tabid."' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`habitatname` ASC");
        }else if($tabid == '1' ){
            $result = mysqli_query($con, "SELECT x.*, y.sname, z.distname,a.blockname, m.fullname,g.gpname,v.villagename FROM `prj_habitat` x INNER JOIN `prj_state` y ON x.`sid` = y.`id` INNER JOIN `prj_district` z ON x.`did` = z.`id` INNER JOIN `prj_block` a on x.`bid`=a.`id` INNER JOIN `prj_gpanchayat` g on x.`gid`=g.`id` INNER JOIN `prj_village` v on x.`vid`=v.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status`='".$tabid."' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`habitatname` ASC");
        }else{
            $result = mysqli_query($con, "SELECT x.*,y.sname,z.distname,m.fullname,a.blockname,g.gpname,v.villagename FROM `prj_habitat` x,`prj_state` y,`prj_district`z,`mstr_emp` m,`prj_block` a,`prj_gpanchayat` g,`prj_village` v WHERE x.sid=y.id AND x.did=z.id AND x.bid=a.id AND x.gid=g.id AND x.vid=v.id  AND x.created_by=m.id  AND x.created_by=m.id  AND x.status='".$tabid."' ORDER BY x.`habitatname` ASC");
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
        $url = "master/manage_location/mnghabitat.php";
        $menuid = getMenuById($con, $url);
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $table = "prj_habitat_history_details";
        $fieldname = "parent_id";
        $refid = $fetch->id;
        $refcolmn = "approve_status";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);   
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $color1 = 'color:Red';
        } else {
            $data = statuswithother($con, 'prj_habitat_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
            $color1 = 'color:Green';
        } 
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values) && $tabid==0 ){
            $data = array($i, $fetch->sname,$fetch->distname,$fetch->blockname,$fetch->gpname, $fetch->villagename,$fetch->habitatname,$fetch->id, $fetch->created_on, $fetch->fullname,$approval_status,$data);
            fputcsv($file, $data);
        }else if($tabid==3 || $tabid==4 || $tabid==6 || $tabid==1 || $tabid==10){
            $data = array($i, $fetch->sname,$fetch->distname,$fetch->blockname,$fetch->gpname, $fetch->villagename,$fetch->habitatname,$fetch->id, $fetch->created_on, $fetch->fullname,$approval_status,$data);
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
    //function for value get menu id from url

function getMenuById($con,$menuurl){

  $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");

  $getmenid = mysqli_fetch_object($getmenuid);

  $menuid = $getmenid->id;

  return $menuid;

}

//get department id from employee id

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

}//For Emp id get for approval

function getEmpIdAprv($con,$emp_type,$project_id='',$subproj_id='',$dept_id='',$reqby_id='')

{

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

// to get emp name by id

function getEmpByName($con,$empdata)

{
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