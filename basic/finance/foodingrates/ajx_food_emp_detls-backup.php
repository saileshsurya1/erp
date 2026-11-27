<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php include('../../workflownotif.php'); 

$org_id = $_POST['org'];
$location = $_POST['location'];
$dte  = date('Y-m-d'); 

$emp_list = mysqli_query($con,"SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, y.fullname as name FROM hr_employee_service_register x, `mstr_emp` y,`hr_location` z,`prj_organisation` org WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id = '$location' AND  x.org_nm = '$org_id' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` UNION (SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,`hr_location` z,`prj_organisation` org WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` AND x.location_id = '$location' AND x.org_nm= '$org_id')");
// $emp_list = mysqli_query($con,"SELECT w.*, x.lname, org.organisation FROM `hr_employee_service_register` w, `hr_location` x,`prj_organisation` org WHERE x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.org_nm = '$org_id' AND org.id= '$org_id' AND w.location_id = '$location' AND (w.addnl_lst_wrking_dt>'$dte' OR w.addnl_lst_wrking_dt = '0000-00-00' OR w.addnl_lst_wrking_dt!='$dte') ORDER BY w.id DESC");
// emp_name, lname,position
$output = array();
                while ($emp_data = mysqli_fetch_object($emp_list)) {
                        // if($emp_data->ref_id==0) {
                        //     $emp_id = $emp_data->emp_name; 
                        //     $cstqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`= '$emp_id' ORDER BY `fullname` ASC");
                        // } else {
                        //     $cstqr = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$emp_data->ref_id'");
                        // } 
                        // $getcst = mysqli_fetch_object($cstqr);
                    // $output[] = array(
                    //     'name' => $emp_data->fullname,
                    //     'emp_id' => $emp_data->empID,
                    //     'designation'  => $emp_data->position,
                    //     'organization_id'  => $org_id,
                    //     'organization'  => $emp_data->organisation,
                    //     'location_id'  => $location,
                    //     'location'  => $emp_data->lname,
                    //     'prev_rate'  => 'NA'
                    //    );
                    $output[] = array(
                        'name' => $emp_data->name,
                        'emp_id' => $emp_data->empID,
                        'designation'  => $emp_data->position,
                        'organization_id'  => $org_id,
                        'organization'  => $emp_data->organisation,
                        'location_id'  => $location,
                        'location'  => $emp_data->lname,
                        'prev_rate'  => 'NA'
                       );
                }
                echo json_encode($output);
               ?>
         