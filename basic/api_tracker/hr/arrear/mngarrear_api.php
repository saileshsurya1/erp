<?php
require_once('index.php');
session_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
// ********************************************************

/*
// Employee
$employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b WHERE b.status IN ('0','1')");
while($result = mysqli_fetch_object($employee)) {
    $empId = $result->empId;
    $fullname = $result->fullname;
}

// Organization
$employee = mysqli_query($con, "SELECT b.id,b.organisation FROM prj_organisation b where b.status='1'");
while($result = mysqli_fetch_object($employee)) {
    $id = $result->id;
    $organisation = $result->organisation;
}

// Department
$employee = mysqli_query($con, "SELECT b.id,b.dept_name FROM hr_department b where b.status='1'");
while($result = mysqli_fetch_object($employee)) {
    $dept_id = $result->id;
    $dept_name = $result->dept_name;
}

// Year
foreach(range(2022, (int)date("Y")) as $year) {
    $year = $year;
}

// Month
for ($x = 1; $x <= 12; $x++){
    $label =  date('F', mktime(0, 0, 0, $x, 10));
    $x = $x;
    $label = $label;
}
*/

/*
Sl No
Request Date
Employee name
Organization
Department
Year
Month
Leave Balance Forwarded
Leave balance
No. of Leave Applied
Status
Pending With
Operation
*/

// Pending => status = '0' OR status= '2'
// Approved => status = '1'
// Rejected => status = '6'
if(isset($input_files->emp_id))
{
    $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE emp_id='$input_files->emp_id' ORDER BY `id` DESC");
    $result = [];
    while($fetch=mysqli_fetch_object($query)){
        $arrear_id = $fetch->id;
        $emp_id = $fetch->emp_id;
        $status_vls = $fetch->status;
        //---------------
        $new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on));
        //---------------
        /*$empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");
        $empdtls = mysqli_fetch_object($empdetails);*/
        $fullname = getAllemployeedetails($con, $fetch->emp_id);;
        //---------------
        $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
        $afmstrdata = mysqli_fetch_object($qry);
        $org = $afmstrdata->organisation;
        $lname = $afmstrdata->lname;
        //---------------
        $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id')");
        $afmstrdata = mysqli_fetch_object($qry);
        $dept = $afmstrdata->dept_name;
        $lname = $afmstrdata->lname;
        //---------------
        $year = $fetch->year;
        //---------------
        $month = date("F", mktime(null, null, null, $fetch->month));
        //---------------
        $date = date('Y-m-d', strtotime(date("$fetch->year-$fetch->month")." +1 month"));

        $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id')");
        $afmstrdata = mysqli_fetch_object($qry);
        $empid = $afmstrdata->empID;
        $lname = $afmstrdata->lname;
        $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
        $obj= mysqli_fetch_object($qry_leave_frwd);
        $monthly_cb = $obj->monthly_cb;

        //--just test
        /*
        $qry_leave_frwd = mysqli_query($con, "SELECT a.monthly_cb FROM hr_add_monthly_leave a WHERE a.per_month_1st_date < '$date' AND a.emp_id IN (SELECT x.id FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ((ref_id = 0 AND x.emp_name = y.id) OR (ref_id <> 0 AND y.mstr_ref_id = x.ref_id)) AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id') ORDER BY id DESC LIMIT 1");
        $obj= mysqli_fetch_object($qry_leave_frwd);
        $monthly_cb = $obj->monthly_cb;
        */
        //--just test
        
        //---------------
        $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
        $afmstrdata = mysqli_fetch_object($qry);
        $empid = $afmstrdata->empID;
        $lname = $afmstrdata->lname;
        $qry_ob = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' ORDER BY `id` DESC LIMIT 1");
        $ob_data = mysqli_fetch_object($qry_ob);
        $monthly_ob = $ob_data->monthly_ob;
        $f_date = date('Y-m-01');
        $l_date = date('Y-m-t');
        $qry_fullday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND ((x.from_date BETWEEN '$f_date' AND '$l_date') OR (x.to_date BETWEEN '$f_date' AND '$l_date')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND 
        (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
        $full_leave = mysqli_num_rows($qry_fullday_leave);

        $qry_halfday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND x.from_date BETWEEN '$f_date' AND '$l_date' AND x.unique_id=y.unique_id AND 
        y.dated BETWEEN '$f_date' AND '$l_date' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
        $half_leave = mysqli_num_rows($qry_halfday_leave); 
        $half_leave_data = $half_leave * 0.5;
        $total_leave_data = $half_leave_data + $full_leave;
        $lv_blnc = $monthly_ob - $total_leave_data;
        //---------------
        $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id= '$fetch->id'");
        $no_arrear = mysqli_num_rows($arrear_apply);
        //---------------
        $stage_no = $fetch->stage_no;
        $stat = $fetch->status;
        $url = 'hr/arrear/mngarrear.php';
        $menuid = getMenuById($con,$url);// provide menu id
        $table = "hr_arrear_message";// details table name
        $fieldname = "arrear_id";// parent id coulmn name in details table
        $refid = $fetch->id;// parent id of main table
        $refcolmn = "status";
        $getfield ="stage_remark";// to fetch approved by id from details table
        $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
        //---------------
        $stage_no = $fetch->stage_no;
        $stat = $fetch->status;
        $created_by = $fetch->created_by;
        if(($stat == '0') || ($stat == '2')){
            $url = 'hr/arrear/mngarrear.php';
            $menuid = getMenuById($con,$url);// provide menu id
            $deptid = getdeptid($con,$created_by);
            $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
        }
        else{
            $table = "hr_arrear_message";
            $fieldname = "arrear_id";
            $refid = $fetch->id;
            $getfield ="emp_id";
            $refcolmn = "status";
            $data = statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
        }
        $result[]=['arrear_id'=>$arrear_id,'emp_id'=>$emp_id,'status_vls'=>$status_vls,'created_on'=>$new_date_created_on,'fullname'=>$fullname,'org'=>$org,'dept'=>$dept,'year'=>$year,'month'=>$month,'monthly_cb'=>$monthly_cb,'lv_blnc'=>$lv_blnc,'no_arrear'=>$no_arrear,'status'=>$status,'data'=>$data,'location'=>$lname];
    }
    $api_status='200';
    $api_message='Credential Matched.';
}
else
{
    $api_status='100';
    $api_message='Credential Not Matched.';
}
    $result = ['status'=>$api_status,'message'=>$api_message,'data_details'=>$result];
    echo json_encode($result);
?>