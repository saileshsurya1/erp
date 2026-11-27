<?php
require_once('index.php');
session_start();
//**********************************
?>

<?php
    // $emp_id = $_SESSION['ERP_SESS_ID']; //will remove
    $emp_id = $input_files->emp_id;
    
    $sql = mysqli_query($con,"SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`emp_id`='$emp_id' AND x.`app_status`='1'");
    $fetch = mysqli_fetch_object($sql);

    $sql2 = mysqli_query($con, "
        SELECT x.ref_id, x.employee_id, x.date_of_joining, y.id, y.fullname as name 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON x.emp_name = y.id 
        WHERE x.ref_id = 0 AND x.emp_name = '$emp_id'
        UNION
        SELECT x.ref_id, x.employee_id, x.date_of_joining, y.id, x.emp_name as name 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
        WHERE x.ref_id <> 0 AND y.id = '$emp_id'
    ");
    $fetch1 = mysqli_fetch_object($sql2);
    
    $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='$emp_id' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
    $chkattmnthrs = mysqli_fetch_object($chkattmnth);
    
    $minDate = $chkattmnthrs->dater ?: $fetch1->date_of_joining;
    $fetchchk = mysqli_query($con, "SELECT dpr_date FROM `hr_emp_dpr` WHERE `emp_id` = '$emp_id' AND app_status != 6 AND dpr_date >= '$minDate'"); 
    $dates = [];
    while($fetch_date = mysqli_fetch_object($fetchchk)){
        // $dates[] = $fetch_date->dpr_date;
        $dpr_date = $fetch_date->dpr_date;
        $crnt_dts_a = date('m', strtotime($dpr_date));
        $crnt_dates_a = date('Y-m');
        $crnt_dates_b = explode('-',$crnt_dates_a);
        $crnt_dates = $crnt_dates_b[1];
        $dpr_dates_a = date('Y-m', strtotime('-1 months'));
        $dpr_dates_b = explode('-',$dpr_dates_a);
        $dpr_dates = $dpr_dates_b[1];
        if($crnt_dts_a==$crnt_dates || $crnt_dts_a==$dpr_dates){
            $dates[] = $dpr_date;
        }
    }
    

    //EMP Name
    $empIds = $fetch->emp_id;
    $empName = $fetch->emp_name;
    //EMP ID
    $emp_erp_id = $fetch1->employee_id;
    //Department
    $depIds = $fetch->dep_id;
    $deptName = $fetch->dept_name;
    //Project
    $prjIds = $fetch->prj_id;
    $pname = $fetch->pname;
    //Sub project
    $subPrj = $fetch->sub_prj;
    $spname = $fetch->spname;
    //Organization
    $orgIds = $fetch->org_id;
    $organisation = $fetch->organisation;
    //Business Unit
    $bunit_id = $fetch->bu_name;
    
    if ($fetch->bu_name == 0) {
        $bu_unit ="N/A" ;
    } else {
        $bu_unit = $fetch->unit_name;
    }
    $buName = $bu_unit;

    $sql_role = mysqli_query($con,"SELECT * FROM hr_emp_role_details WHERE unique_id='$fetch->unique_id' AND edit_id='$fetch->edit_id' AND app_status=1 ORDER BY id");
    $roles_dtls=[];
    while($fetch_role = mysqli_fetch_object($sql_role)){
        $work = $fetch_role->work;
        $qty = $fetch_role->qty;
        $percentage = $fetch_role->percentage;
        $role = $fetch_role->role;
        $roles_dtls[]=['work'=>$work,'qty'=>$qty,'percentage'=>$percentage,'role'=>$role];
    }
    
    // $id_restriction = ['000'];
    $id_restriction = ['74','810'];
    // ,'id_check'=>$id_restriction
    
    // $emp_id
    if(in_array($emp_id,$id_restriction) || in_array('000',$id_restriction)){
        $dpr_sts_check = '0'; //No Resctiction
    }else{
        $dpr_sts_check = '1'; //With Resctiction
    }
    
    $att_process_dt = $chkattmnthrs->dater;
    
    $result=['empid'=>$empIds,'dpr_sts_check'=>$dpr_sts_check,'att_process_dt'=>$att_process_dt,'emp_name'=>$empName,'emp_erp_id'=>$emp_erp_id,'depid'=>$depIds,'dept_name'=>$deptName,'prj_id'=>$prjIds,'pname'=>$pname,'sub_prj'=>$subPrj,'spname'=>$spname,'org_id'=>$orgIds,'organisation'=>$organisation,'bunit_id'=>$bunit_id,'bu_name'=>$buName,'roles_dtls'=>$roles_dtls,'dpr_dts'=>$dates];
    
    echo json_encode($result);

?>


