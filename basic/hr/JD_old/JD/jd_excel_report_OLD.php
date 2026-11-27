<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

// echo '<pre>';print_r($_GET);exit;
if(isset($_GET['action'])){
    $action = $_GET['action'];
}

if($action = 'mng_jd'){

        $filename = "manage_jd_all_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "JR By", "JD Raised By", "Job Title", "Department", "Category", "No. of Position", "Experience", "Status", "JD Status", "Raise Date & Time", "First Approval Date & Time", "Final Approval Date & Time");

        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, z.*,z.`created_on` AS manp_date FROM `manpower_recruiter_assignment` x, `hr_manpower_requisition` z WHERE x.`manpwr_req_id` = z.`id` AND x.`cancel_aprval_status` = 1 AND x.`stage_no` = 0");
        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $jrno = $fetch->jrno;
            $jdno = $fetch->jdno;

            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name;
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            // $jdqry = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->created_by'");
            // $jdqryres = mysqli_fetch_object($jdqry);
            // if($jdqryres->ref_id != 0){
            //     $jdby = $jdqryres->emp_name;
            // } else {
                $jdqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->recruiter_id'");
                $jdqryres = mysqli_fetch_object($jdqry);
                $jdby = $jdqryres->fullname;
            // }

            $job_title = $fetch->job_title;

            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name;

            $category = $fetch->indept_prom;
            $no_of_pos = $fetch->no_of_pos;
            $experience = $fetch->experience;
            $status = ($fetch->apprv_status == 1) ? 'Approved' : $fetch->apprv_status;
            $jd_status = ((trim($fetch->is_job_des_added) == '') || ($fetch->is_job_des_added == 'Pending')) ? 'Pending' : $fetch->is_job_des_added;

            $manp_date = date('d-m-Y g:i A', strtotime($fetch->manp_date));
            $manp_aprv_qry = mysqli_query($con,"SELECT created_on AS aprv_on FROM hr_manpowerreq_message WHERE approval_status='1'  AND manpwr_id=".$fetch->mnpwr_req_id);
            $manp_aprv_date_ftch = mysqli_fetch_object($manp_aprv_qry);
            $manp_aprv_date = !empty($manp_aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($manp_aprv_date_ftch->aprv_on)) : '';

            $manp_first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_manpowerreq_message WHERE approval_status='2' AND manpwr_id=" . $fetch->mnpwr_req_id . " ORDER BY created_on ASC LIMIT 1");
            $manp_first_aprv_date_ftch = mysqli_fetch_object($manp_first_aprv_qry);
            $manp_first_aprv_date = !empty($manp_first_aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($manp_first_aprv_date_ftch->first_aprv_on)) : '';

            $lineData = array($slno, $jrno, $empname, $jdby, $job_title, $dept_name, $category, $no_of_pos, $experience, $status, $jd_status, $manp_date,$manp_first_aprv_date,$manp_aprv_date);

            fputcsv($file, $lineData);
            $i++;
        }
}
if($action = 'pndng_jd'){
        $filename = "pending_jd_all_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "JR Date", "JR By", "JD Raised By", "Company Profile", "Job Title", "Department", "Location", "Shifting Time", "Experience", "Status", "Raise Date & Time", "First Approval Date & Time", "Final Approval Date & Time");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, z.*,x.`job_title` AS jd_title,x.`created_on` AS jd_date,x.`experience` AS jd_experience,x.`jrno` AS jd_jrno,x.`unique_id` AS uniqno,x.`created_by` AS jd_req_by FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id`");
        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $jrno = $fetch->jd_jrno;
            $jdno = $fetch->jdno;
            $manp_date = date('d-m-Y g:i A', strtotime($fetch->created_on));

            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
            if($ftchnmres1->ref_id != 0){
                $empname = $ftchnmres1->emp_name;
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            }

            // $jdqry = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->created_by'");
            // $jdqryres = mysqli_fetch_object($jdqry);
            // if($jdqryres->ref_id != 0){
            //     $jdby = $jdqryres->emp_name;
            // } else {
                $jdqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->jd_req_by'");
                $jdqryres = mysqli_fetch_object($jdqry);
                $jdby = $jdqryres->fullname;
            // }

            $comp_prfl = $fetch->comp_prfl;

            $job_title = $fetch->jd_title;

            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name;

            $lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->job_loc);
            $lctn_ftch = mysqli_fetch_object($lctn_qry);
            $location = $lctn_ftch->lname;

            $shift_time = $fetch->shift_time;
            $experience = $fetch->jd_experience;
            $stage_no = $fetch->stage_approve;
            $stat = $fetch->status_for_approve;
            $created_by = $fetch->jd_req_by;
            $project_id=$subproj_id=$request_amount='';
            if(($stat == '0') || ($stat == '2')){
            $url = 'hr/JD/manage_jd.php';
            $menuid = getMenuById($con,$url);// provide menu id
            $dept_id = getdeptid($con,$created_by);
            $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else{
               $status = statuswithother($con, 'hr_jd_action_msg','jd_id', $fetch->uniqno, $stat ,'message_by');
            }

            $jd_date = date('d-m-Y g:i A', strtotime($fetch->jd_date));
            $aprv_qry = mysqli_query($con,"SELECT created_on AS aprv_on FROM hr_jd_action_msg WHERE approval_status='1'  AND jd_id=".$fetch->uniqno);
            $aprv_date_ftch = mysqli_fetch_object($aprv_qry);
            $aprv_date = !empty($aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->aprv_on)) : '';

            $first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_jd_action_msg WHERE approval_status='2' AND jd_id=" . $fetch->uniqno . " ORDER BY created_on ASC LIMIT 1");
            $first_aprv_date_ftch = mysqli_fetch_object($first_aprv_qry);
            $first_aprv_date = !empty($aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->first_aprv_on)) : '';
            $lineData = array($slno, $jrno, $manp_date, $empname, $jdby, $comp_prfl, $job_title, $dept_name, $location, $shift_time, $experience, $status, $jd_date, $first_aprv_date, $aprv_date);

            fputcsv($file, $lineData);
            $i++;
        }
}
if($action = 'all_jd'){
        $filename = "jd_all_data.csv";

        $file = fopen($filename, "w");

        $lineData = array("Sl No.", "JR No.", "JR Date", "JR By", "JD Raised By", "Company Profile", "Job Title", "Department", "Location", "Shifting Time", "Experience", "Status", "Raise Date & Time", "First Approval Date & Time", "Final Approval Date & Time");
        fputcsv($file, $lineData);

        $result = mysqli_query($con, "SELECT x.*, z.*,x.`job_title` AS jd_title,x.`created_on` AS jd_date,x.`experience` AS jd_experience,x.`jrno` AS jd_jrno,x.`unique_id` AS uniqno,x.`created_by` AS jd_req_by FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id`");
        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $jrno = $fetch->jd_jrno;
            $jdno = $fetch->jdno;
            $manp_date = date('d-m-Y g:i A', strtotime($fetch->created_on));

            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
            // if($ftchnmres1->ref_id != 0){
            //     $empname = $ftchnmres1->emp_name;
            // } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              $empname = $ftchnmres->fullname;
            // }

            // $jdqry = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->jd_req_by'");
            // $jdqryres = mysqli_fetch_object($jdqry);
            // if($jdqryres->ref_id != 0){
            //     $jdby = $jdqryres->emp_name;
            // } else {
                $jdqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->jd_req_by'");
                $jdqryres = mysqli_fetch_object($jdqry);
                $jdby = $jdqryres->fullname;
            // }

            $comp_prfl = $fetch->comp_prfl;

            $job_title = $fetch->jd_title;

            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $dept_name = $dept_ftch->dept_name;

            $lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->job_loc);
            $lctn_ftch = mysqli_fetch_object($lctn_qry);
            $location = $lctn_ftch->lname;

            $shift_time = $fetch->shift_time;
            $experience = $fetch->jd_experience;
            $stage_no = $fetch->stage_approve;
            $stat = $fetch->status_for_approve;
            $created_by = $fetch->jd_req_by;
            $project_id=$subproj_id=$request_amount='';
            if(($stat == '0') || ($stat == '2')){
            $url = 'hr/JD/manage_jd.php';
            $menuid = getMenuById($con,$url);// provide menu id
            $dept_id = getdeptid($con,$created_by);
            $status =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
            }else{
               $status = statuswithother($con, 'hr_jd_action_msg','jd_id', $fetch->uniqno, $stat ,'message_by');
            }

            $jd_date = date('d-m-Y g:i A', strtotime($fetch->jd_date));
            $aprv_qry = mysqli_query($con,"SELECT created_on AS aprv_on FROM hr_jd_action_msg WHERE approval_status='1'  AND jd_id=".$fetch->uniqno);
            $aprv_date_ftch = mysqli_fetch_object($aprv_qry);
            $aprv_date = !empty($aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->aprv_on)) : '';

            $first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_jd_action_msg WHERE approval_status='2' AND jd_id=" . $fetch->uniqno . " ORDER BY created_on ASC LIMIT 1");
            $first_aprv_date_ftch = mysqli_fetch_object($first_aprv_qry);
            $first_aprv_date = !empty($aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->first_aprv_on)) : '';

            $lineData = array($slno, $jrno, $manp_date, $empname, $jdby, $comp_prfl, $job_title, $dept_name, $location, $shift_time, $experience, $status, $jd_date, $first_aprv_date, $aprv_date);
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