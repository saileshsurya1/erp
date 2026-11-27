<?php require_once('../config.php'); ?>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: cronjob_attendance.php
            # About Page: This page is used for uplode employee data to the data base using cron job.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-10-19 

            # Modification By: Sradha Suman Behera
            # Modification Date: 2023-04-22

            # Linked Page(s): 
            # Database Tables: hr_attendance_mstr
        -->


<?php 
$data_ftch = mysqli_query($con,"SELECT id,mstr_ref_id FROM mstr_emp WHERE status='1'");
 while($data_ftch_rs = mysqli_fetch_object($data_ftch))
 {
     if($data_ftch_rs->mstr_ref_id == 0)
     {
         $data_ftch1 = mysqli_query($con,"SELECT x.id, y.id as srvc_id, y.location_id, y.reporting_person, y.department_id, z.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_location z WHERE y.emp_name=x.id AND y.location_id=z.id AND y.emp_name='$data_ftch_rs->id'");
        
     }
     else{
        $data_ftch1 = mysqli_query($con,"SELECT x.id, y.id as srvc_id, y.location_id,y.reporting_person, y.department_id, z.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_location z WHERE  y.location_id=z.id AND y.ref_id=x.mstr_ref_id  AND y.ref_id='$data_ftch_rs->mstr_ref_id'"); 
         
         
     }
     
     $data_ftch1_rs = mysqli_fetch_object($data_ftch1);
     $rowcount = mysqli_num_rows($data_ftch1);
     
     //$pdate = date('Y-m-d');
     $pdate = '2023-08-31';
     $chkexist=mysqli_query($con,"SELECT `id` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$data_ftch1_rs->id' AND `pdate`='$pdate'");
     $chkexistrw = mysqli_num_rows($chkexist);
         
        
     
     if($rowcount>0 && $chkexistrw<=0)
     {
     
     $mstr_emp_id = $data_ftch1_rs->id;
     //echo $data_ftch_rs->ref_id;
     $srvc_reg_id = $data_ftch1_rs->srvc_id;
     $emp_code = 0;
     
     $loc_id = $data_ftch1_rs->location_id;
     $loc_type = $data_ftch1_rs->loc_type;
     $rauthority = $data_ftch1_rs->reporting_person;
     $dept = $data_ftch1_rs->department_id;
    
     $f_in_time = '';
     $p_in_time = '';
     $m_in_time = '';
     $min_entry_time = '';
     $in_status = '0';
     $in_app_status = '0';
     $dept_appr_by_in = '';
     $dept_appr_time_in = '';
     $dept_appr_msgin = '';
     $hr_appr_by_in = '';
     $hr_appr_time_in = '';
     $hr_appr_msgin = '';
     $f_out_time = '';
     $p_out_time = '';
     $m_out_time = '';
     $mout_entry_time = '';
     $out_status = '0';
     $out_app_status = '0';
     $dept_appr_by_out = '';
     $dept_appr_time_out = '';
     $dept_appr_msgout = '';
     $hr_appr_by_out = '';
     $hr_appr_time_out = '';
     $hr_appr_msgout = '';
     $duration = '';
     $status = 1;
     $created_on = date('Y-m-d H:i:s');
         
        
             
             $ins_query = mysqli_query($con,"INSERT INTO `hr_attendance_mstr` (`mstr_emp_id`,`srvc_reg_id`, `emp_code`,`loc_id`, `loc_type`, `r_authority`, `dept`, `pdate`, `f_in_time`,`p_in_time`, `m_in_time`,`min_entry_time`, `in_status`,`in_app_status`, `dept_appr_by_in`, `dept_appr_time_in`, `dept_appr_msgin`, `hr_appr_by_in`, `hr_appr_time_in`, `hr_appr_msgin`, `f_out_time`,`p_out_time`, `m_out_time`, `mout_entry_time`, `out_status`, `out_app_status`, `dept_appr_by_out`, `dept_appr_time_out`, `dept_appr_msgout`, `hr_appr_by_out`, `hr_appr_time_out`, `hr_appr_msgout`,`duration`, `status`, `created_on`,`user_msgi`, `user_msgo`) 
              VALUES ('$mstr_emp_id','$srvc_reg_id', '$emp_code', '$loc_id', '$loc_type', '$rauthority', '$dept', '$pdate', '$f_in_time','$p_in_time', '$m_in_time', '$min_entry_time', '$in_status', '$in_app_status', '$dept_appr_by_in', '$dept_appr_time_in', '$dept_appr_msgin', '$hr_appr_by_in', '$hr_appr_time_in', '$hr_appr_msgin','$f_out_time','$p_out_time', '$m_out_time', '$mout_entry_time','$out_status', '$out_app_status', '$dept_appr_by_out', '$dept_appr_time_out', '$dept_appr_msgout', '$hr_appr_by_out', '$hr_appr_time_out', '$hr_appr_msgout','$duration', '$status', '$created_on', '', '')");
             // echo mysqli_error($con);
         
     }
     

 }

?>