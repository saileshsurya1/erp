<?php
require_once('index.php');
session_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
// ********************************************************
if(isset($input_files->emp_id))
{
    $emp_id = mysqli_real_escape_string($con, $input_files->emp_id);
    $mstr_qry = "SELECT x.id as empID, y.fullname,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type,p.id as org_id,z.id as dep_id FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k, prj_organisation p WHERE ((ref_id = 0 AND x.emp_name = y.id) OR (ref_id <> 0 AND y.mstr_ref_id = x.ref_id)) AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$emp_id'";
    $qry = mysqli_query($con, $mstr_qry);
    $afmstrdata = mysqli_fetch_object($qry);
    $dept = $afmstrdata->dept_name;
    $dep_id = $afmstrdata->dep_id;
    $org_id = $afmstrdata->org_id;
    $location = $afmstrdata->lname;
    $org = $afmstrdata->organisation;
    $empid = $afmstrdata->empID;
    $loc_id = $afmstrdata->loc_id;
    $loc_type = $afmstrdata->loc_type;
    $qry_ob = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' ORDER BY `id` DESC LIMIT 1");
    $ob_data = mysqli_fetch_object($qry_ob);
    $monthly_ob = $ob_data->monthly_ob;
    $f_date = date('Y-m-01');
    $l_date = date('Y-m-t');
    $qry_fullday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND ((x.from_date BETWEEN '$f_date' AND '$l_date') OR (x.to_date BETWEEN '$f_date' AND '$l_date')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
    $full_leave = mysqli_num_rows($qry_fullday_leave);

    $qry_halfday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND x.from_date BETWEEN '$f_date' AND '$l_date' AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
    $half_leave = mysqli_num_rows($qry_halfday_leave);
    $half_leave_data = $half_leave * 0.5;
    $total_leave_data = $half_leave_data + $full_leave;
    $lv_blnc = $monthly_ob - $total_leave_data;

    // Request By
    $fullname = $afmstrdata->fullname;

    // Department
    $dept;
    $dep_id; // hidden pass

    // Organization
    $org;
    $org_id; // hidden pass

    // Year
    $chkattmnth = mysqli_query($con,"SELECT a.`pyear`,a.`pmonth` FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`='$emp_id' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
    $chkattmnthrw = mysqli_num_rows($chkattmnth);
    $chkattmnthrs = mysqli_fetch_object($chkattmnth);
    if($chkattmnthrw >0){
        $newyr = $chkattmnthrs->pyear;
        $newmnth = $chkattmnthrs->pmonth;
        $newmnth_nm = date("F", mktime(null, null, null, $newmnth));
    }
    
    // Leave Forwarded
    $month = $newmnth;
    $year = $newyr;
    $f_date = date('Y-m-d', strtotime(date("$year-$month")." +1 month"));
    $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$f_date'  ORDER BY `id` DESC LIMIT 1");
    $fetct= mysqli_fetch_object($qry_leave_frwd);
    $monthly_cb = $fetct->monthly_cb;
    
    
        $result[] = ['fullname'=>$fullname,'dept_nm'=>$dept,'dep_id'=>$dep_id,'org_nm'=>$org,'org_id'=>$org_id,'pyear'=>$newyr,'pmonth'=>$newmnth,'pmonth_nm'=>$newmnth_nm,'monthly_cb'=>$monthly_cb,'lv_blnc'=>$lv_blnc];
        $api_status='200';
        $api_message='Credential Matched.';
}else{
    $api_status='100';
    $api_message='Credential Not Matched.';
}
    $results = ['status'=>$api_status,'message'=>$api_message,'data_details'=>$result];
    echo json_encode($results);


?>