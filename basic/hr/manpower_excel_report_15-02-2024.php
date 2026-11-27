<?php
require_once('../auth.php');require_once('../config.php');include('../approvalmatrixfunction.php');

if(isset($_GET['action'])){
    $action = $_GET['action'];
}

if($action = 'mnpwr_raise'){

    if($_GET['exctabid'] == 1){

        $filename = "managemanpower_approvallist_all_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience;  

            $stage_no = $fetch->aprove_stage;
            $stat = $fetch->apprv_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';
            if(($stat == '0') || ($stat == '2')){
                $url = 'hr/managemanpower_approvallist_new.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else {
                 $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            }                                        
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 2){
        $filename = "managemanpower_approvallist_approve_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='1' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 3){
        $filename = "managemanpower_approvallist_cancel_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='6' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 4){
        $filename = "managemanpower_approvallist_recheck_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='3' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 5){
        $filename = "managemanpower_approvallist_hold_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='4' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } 
}

if($action = 'mnpwr_all'){

    if($_GET['exctabid'] == 'all_tab'){

        $filename = "manpower_recruitment_all_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id`");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience;  

            $stage_no = $fetch->aprove_stage;
            $stat = $fetch->apprv_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';
            if(($stat == '0') || ($stat == '2')){
                $url = 'hr/managemanpower_approvallist_new.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else {
                 $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            }                                        
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 'aprv_tab'){
        $filename = "manpower_recruitment_approve_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='1'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 'cncl_tab'){
        $filename = "manpower_recruitment_cancel_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='6'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 'rchk_tab'){
        $filename = "manpower_recruitment_recheck_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='3'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 'hold_tab'){
        $filename = "manpower_recruitment_hold_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='4'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } 
}

if($action = 'mnpwr_aprval'){

    if($_GET['exctabid'] == 'pending_tab'){

        $filename = "manpower_approval_pending_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id`");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
          $url = 'hr/managemanpower_approvallist_new.php';
          $menuid = getMenuById($con,$url);
          $stage_no = $fetch->aprove_stage;
          $stat = $fetch->apprv_status;
          $createddate = $fetch->created_on;
          $created_by=$fetch->req_meb_id;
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
          $dept_id=getdeptid($con,$created_by);
          $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
          $appr_arr=explode(",",$approvar);
          $sessionid = $_SESSION['ERP_SESS_ID'];
          if(in_array($sessionid,$appr_arr))
          {  

            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience;  

            $stage_no = $fetch->aprove_stage;
            $stat = $fetch->apprv_status;
            $created_by = $fetch->req_meb_id;

            $project_id=$subproj_id=$request_amount='';
            if(($stat == '0') || ($stat == '2')){
                $url = 'hr/managemanpower_approvallist_new.php';
                $menuid = getMenuById($con,$url);// provide menu id
                $dept_id = getdeptid($con,$created_by);
                $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else {
                 $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            }                                        
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
           } 
        }   
    } else if($_GET['exctabid'] == 'rchk_tab'){
        $filename = "manpower_approval_recheck_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='3' AND x.`approve_by`= '" .$_SESSION['ERP_SESS_ID']. "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
    } else if($_GET['exctabid'] == 'hold_tab'){
        $filename = "manpower_recruitment_hold_data.csv";

        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "JR No.", "Job Title", "Department", "Category", "Expected CTC", "Experience", "Request By", "Status", "Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='4' AND x.`approve_by`= '" .$_SESSION['ERP_SESS_ID']. "'");
        $i=1;
        while ($fetch = mysqli_fetch_object($result)) 
        {
            $slno = $i; 
            $jrno = $fetch->jrno; 
             
            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);        

            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name; 
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            $job_title = $fetch->job_title; 
             
            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name; 

            $category = $fetch->indept_prom;  
            $expected_ctc = $fetch->expected_ctc; 
            $experience = $fetch->experience; 
            $stat = $fetch->apprv_status;
            
            $status = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
            $manp_date = $fetch->created_on; 

            $lineData = array($slno, $jrno, $job_title, $dept_name, $category, $expected_ctc, $experience, $empname, $status, $manp_date);
            fputcsv($file, $lineData);
            $i++; 
        }    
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