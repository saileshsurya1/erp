<?php
require_once('../auth.php');require_once('../config.php');include('../approvalmatrixfunction.php');

if(isset($_GET['action'])){
    $action = $_GET['action'];
}
    if($action == 'all'){

        $filename = "managemanpower_assignment_all_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "JD Status");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.* FROM `hr_manpower_requisition` x WHERE NOT EXISTS (SELECT y.`manpwr_req_id` FROM `manpower_recruiter_assignment` y WHERE x.`id` = y.`manpwr_req_id`) AND x.`apprv_status`='1' AND x.`is_job_des_added`<>'Completed'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $manp_date = $fetch->created_on; 
            $job_title = $fetch->job_title; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $is_job_des_added = $fetch->is_job_des_added;

            $lineData = array($slno, $jrno, $manp_date, $job_title, $dept_name, $location, $experience, $no_of_pos, $is_job_des_added);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($action == 'live_tab'){

        $filename = "manpower_recruitment_management_live_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, z.*,z.created_on AS dd,y.dept_name FROM hr_manpower_requisition x JOIN hr_department y ON x.dept_id = y.id JOIN manpower_recruiter_assignment z ON x.id = z.manpwr_req_id WHERE x.apprv_status = '1'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $date = $fetch->dd; 
            $job_title = $fetch->job_title;         
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $no_of_pos_filled = 0;  

            $stage_no = $fetch->stage_no;
            $stat = $fetch->cancel_aprval_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';

            if(($stat == '1') && ($stage_no == '0')){
                 $status = 'OPEN';
            }
            else if(($stat == '0') || ($stat == '2')){
                $url = 'hr/recruiter_assignment.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else{
                $status = statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
            }
            $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
            $empdtlsm = mysqli_fetch_object($rec); 
            $recruiter = $empdtlsm->name;

            $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($action == 'close'){

        $filename = "manpower_recruitment_management_close_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`stage_no`='1' AND z.`cancel_aprval_status` = '1'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $date = $fetch->created_on; 
            $job_title = $fetch->job_title;         
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $no_of_pos_filled = 0;  

            $stage_no = $fetch->stage_no;
            $stat = $fetch->cancel_aprval_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';

            if(($stat == '1') && ($stage_no == '0')){
                 $status = 'OPEN';
            }
            else if(($stat == '0') || ($stat == '2')){
                $url = 'hr/recruiter_assignment.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else{
                $status = statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
            }
            $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
            $empdtlsm = mysqli_fetch_object($rec); 
            $recruiter = $empdtlsm->name;

            $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($action == 'assigntome'){

        $filename = "manpower_recruitment_management_assign_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $date = $fetch->created_on; 
            $job_title = $fetch->job_title;         
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $no_of_pos_filled = 0;  

            $stage_no = $fetch->stage_no;
            $stat = $fetch->cancel_aprval_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';

            if(($stat == '1') && ($stage_no == '0')){
                 $status = 'OPEN';
            }
            else if(($stat == '0') || ($stat == '2')){
                $url = 'hr/recruiter_assignment.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else{
                $status = statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
            }
            $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
            $empdtlsm = mysqli_fetch_object($rec); 
            $recruiter = $empdtlsm->name;

            $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($action == 'rechecktome'){

        $filename = "manpower_recruiter_management_recheck_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status` = 3 AND z.`recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'";

        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $date = $fetch->req_date; 
            $job_title = $fetch->job_title;         
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $no_of_pos_filled = 0;  

            $stage_no = $fetch->stage_no;
            $stat = $fetch->cancel_aprval_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';

            if(($stat == '1') && ($stage_no == '0')){
                 $status = 'OPEN';
            }
            else if(($stat == '0') || ($stat == '2')){
                $url = 'hr/recruiter_assignment.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else{
                $status = statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
            }
            $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
            $empdtlsm = mysqli_fetch_object($rec); 
            $recruiter = $empdtlsm->name;

            $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($action == 'holdtome'){

        $filename = "manpower_recruiter_management_hold_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status` = 4 AND z.`recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'";

        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $date = $fetch->req_date; 
            $job_title = $fetch->job_title;         
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $no_of_pos_filled = 0;  

            $stage_no = $fetch->stage_no;
            $stat = $fetch->cancel_aprval_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';

            if(($stat == '1') && ($stage_no == '0')){
                 $status = 'OPEN';
            }
            else if(($stat == '0') || ($stat == '2')){
                $url = 'hr/recruiter_assignment.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else{
                $status = statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
            }
            $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
            $empdtlsm = mysqli_fetch_object($rec); 
            $recruiter = $empdtlsm->name;

            $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($action == 'pending_tab'){

        $filename = "manage_cancel_assignment_pending_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND (z.`cancel_aprval_status`='0' OR z.`cancel_aprval_status`='2')");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {

            $emp_id = $_SESSION['ERP_SESS_ID'];
            $stage_no = $fetch->stage_no;
            $stat = $fetch->cancel_aprval_status;
            $url = 'hr/recruiter_assignment.php';
            $menuid = getMenuById($con,$url);// provide menu id
            $dept_id = getdeptid($con,$fetch->req_meb_id);
            $prj_id = $subprj_id = $requestamt = '';
            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
            $getapproval=mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            $stage_number = mysqli_num_rows($approval_sqrydtls1);
            
            if($stage_number==0){
                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                $dtls_emp_type = $getapproval_final->emp_type;
            }else{
                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $getapproval_emp=mysqli_fetch_object($approval_emp);
                $dtls_emp_type = $getapproval_emp->emp_type;
            }

            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$fetch->req_meb_id);
            $appr_arr=explode(",",$approvar);
            if(in_array($emp_id,$appr_arr)){ 

                $slno = $i; 
                $jrno = $fetch->jrno; 
                $date = $fetch->created_on; 
                $job_title = $fetch->job_title;         
                 
                $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
                $dept_ftch = mysqli_fetch_object($dept_qry);
                $dept_name = $dept_ftch->dept_name; 

                $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
                if(mysqli_num_rows($lctn_qry) > 0){
                    $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                    $location = $ftchnmres1->lname; 
                  } else {
                    $location = $fetch->location; 
                  } 

                $experience = $fetch->experience;  
                $no_of_pos = $fetch->no_of_pos;  
                $no_of_pos_filled = 0;  

                $status = 'IN PROGRESS';
                
                $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
                $empdtlsm = mysqli_fetch_object($rec); 
                $recruiter = $empdtlsm->name;

                $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
                fputcsv($file, $lineData);
                $i++; 
            }
        }    
    } else if($action == 'rechecktome_tab'){

        $filename = "manage_cancel_assignment_recheck_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status`='3'AND `cancel_by`= '" .$_SESSION['ERP_SESS_ID']. "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $date = $fetch->created_on; 
            $job_title = $fetch->job_title;         
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $no_of_pos_filled = 0;  

            $status = 'IN PROGRESS';
            
            $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
            $empdtlsm = mysqli_fetch_object($rec); 
            $recruiter = $empdtlsm->name;

            $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($action == 'holdtome_tab'){

        $filename = "manage_cancel_assignment_hold_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Date & Time", "Job Title", "Department", "Job Location", "Experience", "No. Of Position Required", "No. Of Position Filled","Req Status","Recruiter");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status`='4' AND z.`approve_by`='" .$_SESSION['ERP_SESS_ID']. "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
            $date = $fetch->created_on; 
            $job_title = $fetch->job_title;         
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $lctn_qry = mysqli_query($con,"SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
            if(mysqli_num_rows($lctn_qry) > 0){
                $ftchnmres1 = mysqli_fetch_object($lctn_qry);   
                $location = $ftchnmres1->lname; 
              } else {
                $location = $fetch->location; 
              } 

            $experience = $fetch->experience;  
            $no_of_pos = $fetch->no_of_pos;  
            $no_of_pos_filled = 0;  
            
            $status = 'IN PROGRESS';
            
            $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
            $empdtlsm = mysqli_fetch_object($rec); 
            $recruiter = $empdtlsm->name;

            $lineData = array($slno, $jrno, $date, $job_title, $dept_name, $location, $experience, $no_of_pos, $no_of_pos_filled, $status, $recruiter);
            fputcsv($file, $lineData);
            $i++; 
        }    
    }

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

readfile($filename);

// Deleting file after download
unlink($filename);
exit();


?>