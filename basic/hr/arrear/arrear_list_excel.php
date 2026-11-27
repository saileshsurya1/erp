<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>

<?php
// $flow_by = $_POST['user_id'];
$tab = $_POST['tab_id'];
$filename = "Arrear_report.csv";
if($tab == '1'){
$file = fopen($filename,"w");
$lineData = array("Sl_No","Request_Date","Employee_name","Organization","Department","Year","Month","Leave_Balance_Forwarded","Leave_balance","No_of_Leave_Applied","Status","Pending With");
   
fputcsv($file,$lineData);  
   
    $query = mysqli_query($con,"SELECT * FROM hr_arrear_enrty ORDER BY `id` DESC");
    ?>
    <?php
    $i=0; 
    while($fetch=mysqli_fetch_object($query))

  {
  $i = $i+1;  

$new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on));

$empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");

$empdtls = mysqli_fetch_object($empdetails);

$name = $empdtls->fullname;

 $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
$org = $afmstrdata->organisation;

$dept = $afmstrdata->dept_name;

$year = $fetch->year;

$month = date("F", mktime(null, null, null, $fetch->month));

$empid = $afmstrdata->empID;
                                                $date = $fetch->year.'.'.$fetch->month.'.'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
$cb = $obj->monthly_cb;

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
 
 $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id= '$fetch->id'");
$no_arrear = mysqli_num_rows($arrear_apply);

 $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $refcolmn = "status";
                                                    if($stat == '0'){
                                                      $status = 'Request Raised';
                                                      $color = 'color:orange';
                                                    }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    }else{
                                                        $getfield = "status";
                                                        $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                        $status = $array[0];
                                                        $color = $array[1];
                                                    }
                                                    
                                                     $created_by = $fetch->created_by;
                                                    if(($stat == '0') || ($stat == '2')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else{
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $getfield ="emp_id";
                                                    $refcolmn = "status";
                                                      $data = statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
                                                      echo $data;
                                                    }
 
    $lineData = array($i,$new_date_created_on,$name,$org,$dept,$year,$month,$cb,$lv_blnc,$no_arrear,$status,$data);
    fputcsv($file,$lineData); 
  }
}else if($tab == '3'){
      
    $file = fopen($filename,"w");
$lineData = array("Sl_No","Request_Date","Employee_name","Organization","Department","Year","Month","Leave_Balance_Forwarded","Leave_balance","No_of_Leave_Applied","Status","Pending With");
   
fputcsv($file,$lineData);  
   
    $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE status= 1 ORDER BY `id` DESC");
    ?>
    <?php
    $i=0; 
    while($fetch=mysqli_fetch_object($query))

  {
  $i = $i+1;  

$new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on));

$empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");

$empdtls = mysqli_fetch_object($empdetails);

$name = $empdtls->fullname;

 $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
$org = $afmstrdata->organisation;

$dept = $afmstrdata->dept_name;

$year = $fetch->year;

$month = date("F", mktime(null, null, null, $fetch->month));

$empid = $afmstrdata->empID;
                                                $date = $fetch->year.'.'.$fetch->month.'.'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
$cb = $obj->monthly_cb;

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
 
 $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id= '$fetch->id'");
$no_arrear = mysqli_num_rows($arrear_apply);

 $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $refcolmn = "status";
                                                    if($stat == '0'){
                                                      $status = 'Request Raised';
                                                      $color = 'color:orange';
                                                    }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    }else{
                                                        $getfield = "status";
                                                        $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                        $status = $array[0];
                                                        $color = $array[1];
                                                    }
                                                    
                                                     $created_by = $fetch->created_by;
                                                    if(($stat == '0') || ($stat == '2')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else{
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $getfield ="emp_id";
                                                    $refcolmn = "status";
                                                      $data = statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
                                                      echo $data;
                                                    }
 
    $lineData = array($i,$new_date_created_on,$name,$org,$dept,$year,$month,$cb,$lv_blnc,$no_arrear,$status,$data);
    fputcsv($file,$lineData); 
  }  
      
  }else if($tab == '4'){
      
    $file = fopen($filename,"w");
$lineData = array("Sl_No","Request_Date","Employee_name","Organization","Department","Year","Month","Leave_Balance_Forwarded","Leave_balance","No_of_Leave_Applied","Status","Pending With");
   
fputcsv($file,$lineData);  
   
    $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE status= 6 ORDER BY `id` DESC");
    ?>
    <?php
    $i=0; 
    while($fetch=mysqli_fetch_object($query))

  {
  $i = $i+1;  

$new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on));

$empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");

$empdtls = mysqli_fetch_object($empdetails);

$name = $empdtls->fullname;

 $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
$org = $afmstrdata->organisation;

$dept = $afmstrdata->dept_name;

$year = $fetch->year;

$month = date("F", mktime(null, null, null, $fetch->month));

$empid = $afmstrdata->empID;
                                                $date = $fetch->year.'.'.$fetch->month.'.'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
$cb = $obj->monthly_cb;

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
 
 $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id= '$fetch->id'");
$no_arrear = mysqli_num_rows($arrear_apply);

 $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $refcolmn = "status";
                                                    if($stat == '0'){
                                                      $status = 'Request Raised';
                                                      $color = 'color:orange';
                                                    }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    }else{
                                                        $getfield = "status";
                                                        $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                        $status = $array[0];
                                                        $color = $array[1];
                                                    }
                                                    
                                                     $created_by = $fetch->created_by;
                                                    if(($stat == '0') || ($stat == '2')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else{
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $getfield ="emp_id";
                                                    $refcolmn = "status";
                                                      $data = statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
                                                      echo $data;
                                                    }
 
    $lineData = array($i,$new_date_created_on,$name,$org,$dept,$year,$month,$cb,$lv_blnc,$no_arrear,$status,$data);
    fputcsv($file,$lineData); 
  }  
  } 
  else if($tab == '2'){
      
    $file = fopen($filename,"w");
$lineData = array("Sl_No","Request_Date","Employee_name","Organization","Department","Year","Month","Leave_Balance_Forwarded","Leave_balance","No_of_Leave_Applied","Status","Pending With");
   
fputcsv($file,$lineData);  
   
    $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE (status= 2 || status = 0) ORDER BY `id` DESC");
    ?>
    <?php
    $i=0; 
    while($fetch=mysqli_fetch_object($query))

  {
       $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $created_by = $fetch->created_by;
                                                    $deptid = getdeptid($con,$created_by);
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $action_button_show = checkbutton($con,$menuid,$stage_no,$stat,'','',$deptid,'','','','','','',$created_by);
                                                    $empdtls = explode(',',$action_button_show);
                                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                                    if(in_array($sessionid, $empdtls)){
  $i = $i+1;  

$new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on));

$empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");

$empdtls = mysqli_fetch_object($empdetails);

$name = $empdtls->fullname;

 $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
$org = $afmstrdata->organisation;

$dept = $afmstrdata->dept_name;

$year = $fetch->year;

$month = date("F", mktime(null, null, null, $fetch->month));

$empid = $afmstrdata->empID;
                                                $date = $fetch->year.'.'.$fetch->month.'.'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
$cb = $obj->monthly_cb;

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
 
 $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id= '$fetch->id'");
$no_arrear = mysqli_num_rows($arrear_apply);

 $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $refcolmn = "status";
                                                    if($stat == '0'){
                                                      $status = 'Request Raised';
                                                      $color = 'color:orange';
                                                    }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    }else{
                                                        $getfield = "status";
                                                        $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                        $status = $array[0];
                                                        $color = $array[1];
                                                    }
                                                    
                                                     $created_by = $fetch->created_by;
                                                    if(($stat == '0') || ($stat == '2')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else{
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $getfield ="emp_id";
                                                    $refcolmn = "status";
                                                      $data = statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
                                                      echo $data;
                                                    }
 
    $lineData = array($i,$new_date_created_on,$name,$org,$dept,$year,$month,$cb,$lv_blnc,$no_arrear,$status,$data);
    fputcsv($file,$lineData); 
  }  
  }
  } 
fclose($file); 

	


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
?>
<!-- 
            ::Page Nomenclature::

            # Module Name: arrear
            # Page Name: arrear_list_excel.php
            # About Page: Arrear list report download query ajax.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-08-24 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: 
        -->