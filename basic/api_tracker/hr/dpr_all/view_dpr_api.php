<?php
require_once('index.php');
session_start();
//**********************************

$view_id = $input_files->view_id;
$unique_id = $input_files->unique;
if(isset($unique_id)){
    // $id = $view_id;
    $sql3 = mysqli_query($con, "SELECT * FROM hr_emp_dpr WHERE unique_id= '$unique_id'");
    $fetch_data = mysqli_fetch_object($sql3);
    
    $emp_id = $fetch_data->emp_id;
    $sql = mysqli_query($con,"SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`emp_id`='$emp_id' AND x.`app_status`='1'");
    $fetch = mysqli_fetch_object($sql);

    $sql2 = mysqli_query($con, "
    SELECT x.ref_id, x.employee_id, y.id, y.fullname as name 
    FROM hr_employee_service_register x 
    JOIN mstr_emp y ON x.emp_name = y.id 
    WHERE x.ref_id = 0 AND x.emp_name = '$emp_id'
    UNION
    SELECT x.ref_id, x.employee_id, y.id, x.emp_name as name 
    FROM hr_employee_service_register x 
    JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
    WHERE x.ref_id <> 0 AND y.id = '$emp_id'
    ");
    $fetch1 = mysqli_fetch_object($sql2);
    
    
    //Assigned By:
    $assigned_by = $fetch->c_by;
    
    //DPR date:
    $dpr_date = date('d-m-Y', strtotime($fetch_data->dpr_date));
    
    //EMP Name:
    $emp_name = $fetch->emp_name;
    
    //EMP Id:
    $employee_id = $fetch1->employee_id;
    
    //Unique ID:
    $unique_id = $fetch_data->unique_id;
    
    //Department:
    $dept_name = $fetch->dept_name;
    
    //Organization:
    $organisation = $fetch->organisation;
    
    //Project:
    $pname = $fetch->pname;
    
    //Sub Project:
    $spname = $fetch->spname;
    
    //Business Unit:
    if ($fetch->bu_name == 0) {
      $bu_unit ="N/A" ;
    } else {
      $bu_unit = $fetch->unit_name;
    }
    
    
    //Punch IN:
    $punch_in = $fetch_data->punch_in;
    
    //Punch OUT:
    $punch_out = $fetch_data->punch_out;
    
    //Created On:
    $created_on = date('d-m-Y H:i:s', strtotime($fetch_data->created_on));
    
    $basic_details = ['assigned_by'=>$assigned_by,'dpr_date'=>$dpr_date,'emp_name'=>$emp_name,'employee_id'=>$employee_id,'unique_id'=>$unique_id,'dept_name'=>$dept_name,'organisation'=>$organisation,'pname'=>$pname,'spname'=>$spname,'bu_unit'=>$bu_unit,'punch_in'=>$punch_in,'punch_out'=>$punch_out,'created_on'=>$created_on];
    
    //***************************Extra Work
    
    $sql_role_exwork = mysqli_query($con, "SELECT * FROM hr_emp_dpr_extra_work WHERE unique_id='$unique_id' ORDER BY id");
    $exwork=[];
    while($fetch_exwork = mysqli_fetch_object($sql_role_exwork)){
        $work = $fetch_exwork->work;
        $attch = $fetch_exwork->attch;
        //href="upload/dpr_attachment/<?php echo $fetch_exwork->attch;
        $exwork[]=['work'=>$work,'attch'=>$attch];
    }
    
    //***************************Roles And Responsibility

    $sql_role = mysqli_query($con,"SELECT * FROM hr_emp_dpr_details WHERE unique_id='$unique_id' ORDER BY id");
    $role_resp=[];
    while($fetch_role = mysqli_fetch_object($sql_role)){
        $work = $fetch_role->work;
        $qty = $fetch_role->qty;
        $act_qty = $fetch_role->act_qty;
        $percentage = $fetch_role->percentage;
        $act_percentage = $fetch_role->act_percentage;
        $role = $fetch_role->role;
        $work_details = $fetch_role->work_details;
        $role_resp[]=['work'=>$work,'qty'=>$qty,'act_qty'=>$act_qty,'percentage'=>$percentage,'act_percentage'=>$act_percentage,'role'=>$role,'work_details'=>$work_details];
    }
    
    //***************************Approver Action Message:
    
    $query_action = mysqli_query($con ,"SELECT * FROM  hr_emp_dpr_history WHERE unique_id='$unique_id' ORDER BY `id` DESC");
    $apr_action=[];
    while($fatch=mysqli_fetch_object($query_action)){
        $stage_remark = $fatch->stage_remark;
        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->action_by'");
        $empdtlsm = mysqli_fetch_object($empdetailsm);
        $fullname = $empdtlsm->fullname;
        $createdon = date('d-m-Y H:i:s', strtotime($fatch->created_on));
        $msg = $fatch->msg;
        $ip_add = $fatch->ip_add;
        $apr_action[]=['stage_remark'=>$stage_remark,'fullname'=>$fullname,'createdon'=>$createdon,'msg'=>$msg,'ip_add'=>$ip_add];
    }
    
    $result=["basic_details"=>$basic_details,"extra_work"=>$exwork,"role_resp"=>$role_resp,"apr_action"=>$apr_action];
    echo json_encode($result);
    
}
?>