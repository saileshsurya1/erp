<?php
require_once('index.php');
session_start();

$data = array();

if(!empty($input_files->emp_id)){

    $emp_id = mysqli_real_escape_string($con, $input_files->emp_id);

    $query = mysqli_query($con,"SELECT o.id,o.organisation,p.id as pid,p.pname,sp.id as spid,sp.spname FROM hr_employee_service_register x, mstr_emp y,prj_organisation o,prj_project p,prj_subproject sp WHERE x.ref_id = 0 AND x.emp_name = y.id AND x.org_nm=o.id AND x.prj_id=p.id AND x.subprj_id=sp.id AND y.id='$emp_id' 
UNION (SELECT o.id,o.organisation,p.id as pis,p.pname,sp.id as spid,sp.spname FROM hr_employee_service_register x, mstr_emp y,prj_organisation o,prj_project p,prj_subproject sp WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.org_nm=o.id AND x.prj_id=p.id AND x.subprj_id=sp.id AND y.id='$emp_id')");
  if($query && mysqli_num_rows($query) > 0){

        $row = mysqli_fetch_object($query);

        $data['status'] = "Success";
        $data['org_id'] = $row->id;
         $data['org_name'] = $row->organisation;
         $data['prj_id'] = $row->pid;
         $data['prj_name'] = $row->pname;
         $data['subprj_id'] = $row->spid;
         $data['subprj_name'] = $row->spname;
        
    }else{
        $data['status'] = "No Record Found";
    }

}else{
    $data['status'] = "Invalid Employee ID";
}

echo json_encode($data);
?>