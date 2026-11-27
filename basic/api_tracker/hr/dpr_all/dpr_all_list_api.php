<?php
require_once('index.php');
session_start();

//$sessionid = $_SESSION['ERP_SESS_ID']; //will remove
$sessionid = $input_files->createdby_id;
$pageName = $input_files->pageName;

if ($pageName == "dpr") { 
    if($sessionid==''){
        $query= "SELECT x.*, x.id as x_id, x.app_status, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE 1";
        $approve_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='1'";
        $pending_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status IN ('0','2')";
        $recheck_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='3'";
        $hold_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='4'";
        $reject_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='6'";
    }else{
        $query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`created_by` = '$sessionid'";
        $approve_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`created_by` = '$sessionid' AND x.app_status='1'";
        $pending_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`created_by` = '$sessionid' AND x.app_status IN ('0','2')";
        $recheck_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`created_by` = '$sessionid' AND x.app_status='3'";
        $hold_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`created_by` = '$sessionid' AND x.app_status='4'";
        $reject_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`created_by` = '$sessionid' AND x.app_status='6'";
    }
    
    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);
    
    $approve_statement = mysqli_query($con, $approve_query);
    $approve_data = mysqli_num_rows($approve_statement);
    
    $pending_statement = mysqli_query($con, $pending_query);
    $pending_data = mysqli_num_rows($pending_statement);
    
    $recheck_statement = mysqli_query($con, $recheck_query);
    $recheck_data = mysqli_num_rows($recheck_statement);
    
    $hold_statement = mysqli_query($con, $hold_query);
    $hold_data = mysqli_num_rows($hold_statement);

    
    $reject_statement = mysqli_query($con, $reject_query);
    $reject_data = mysqli_num_rows($reject_statement);
    
        $url = "hr/dpr_all/approval_dpr.php?lo_type=pending";
        $menuid = getMenuById($con, $url);
        if ($total_data > 0) {
            $res = [];
            while ($fetch = mysqli_fetch_object($statement)) {
                $stat = $fetch->app_status;
                $stage_no = $fetch->stage;
                $dt = $fetch->created_on;
                $datefomat = getdateformat($con); //D-M-Y
                $dts = date($datefomat, strtotime($dt));
                $table = "hr_emp_dpr_history";
                $fieldname = "dpr_id";
                $refid = $fetch->x_id;
                $refcolmn = "app_status";
                $getfield = "stage_remark";
                $empid = $fetch->created_by;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = '';
                $subproj_id = '';
                $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...                            
                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                }
                //for stage...
                if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                }elseif ($stat == 1) {
                    $fetchchk = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->action_by'");
                    $upfetch = mysqli_fetch_object($fetchchk);
                    $data = "Approved By $upfetch->fullname";
                } else {
                    $data = statuswithother($con,'hr_emp_dpr_history','dpr_id',$fetch->x_id, $stat, 'action_by');
                }
                //---------New Added for name showing
                if (in_array(1, $approver_array)) {
                    $fl_nm = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id` IN (42,895,12)");
                    while($fl_nm_row = mysqli_fetch_object($fl_nm)){
                        $data .= ', '.$fl_nm_row->fullname;   
                    }
                }
                //---------New Added for name showing
                $emp_name = $fetch->emp_name;
                $unique = $fetch->unique_id;
                $dep = $fetch->dept_name ;
                $org = $fetch->organisation ;
                $prj = $fetch->pname ;
                $sub_prj =$fetch->spname ;

                if ($fetch->bu_name == 0) {
                  $bu_unit ="N/A" ;
                } else {
                  $bu_unit = $fetch->unit_name;
                }
                // $bu_unit = $fetch->unit_name;
                $createdby =$fetch->c_by;
                $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                $d_date = date('d-m-Y', strtotime($fetch->dpr_date));
                $emp_id =$fetch->employee_id;
               
                $st_style = '';
                $stg_cl = '';
                switch ($stat) {
                    case '0':
                        $stg_cl .= 'color:#cf8e09';
                        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                        break;
                    case '6':
                        $stg_cl .= 'color:#ed063ed6';
                        $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                        break;
                    case '3':
                        $stg_cl .= 'color:#a74402';
                        $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                        break;
                    case '1':
                        $stg_cl .= 'color:#419f0f';
                        $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                        break;
                    default:
                        $stg_cl .= 'color:#696cff';
                        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                }
               
                //for stage color...
                $bg_clr = '';
                if ($fetch->app_type == 2) {
                    $bg_clr = 'bg-danger';
                } else {
                    $bg_clr = '';
                }
               
               
                if (($stat == '0' || $stat == '3') && $empid == $sessionid) {
                    $edit_btn = '1';
                }else{
                    $edit_btn = '0';
                }
               
                $res[] = ['ids'=>$refid,'d_date'=>$d_date, 'emp_name'=>$emp_name, 'emp_id'=>$emp_id, 'unique'=>$unique, 'dep'=>$dep, 'org'=>$org, 'prj'=>$prj, 'sub_prj'=>$sub_prj, 'bu_unit'=>$bu_unit, 'createdby'=>$createdby, 'status_nm'=>$stat, 'status'=>$status, 'created_on'=>$created_on, 'data'=>$data, 'edit_btn'=>$edit_btn,'st_style'=>$st_style,'stg_cl'=>$stg_cl];
               
           }
                $count_data[] = ['all_data'=>$total_data,'approve_data'=>$approve_data,'pending_data'=>$pending_data,'recheck_data'=>$recheck_data,'hold_data'=>$hold_data,'reject_data'=>$reject_data];
        }else{
            $res = [];
            $count_data = [];
        }
        $results = ['dpr_all_data'=>$res,'all_data'=>$count_data];
        echo json_encode($results);
  }
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   


?>