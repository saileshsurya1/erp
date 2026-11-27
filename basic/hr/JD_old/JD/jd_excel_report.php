<?php
$filename = "jd_all_data.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');


if (isset($_GET['query'])) {
    $query = $_GET['query'];
}
if (isset($_GET['tab'])) {
    $tab = $_GET['tab'];
}
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}


if($page){
    $file = fopen($filename, "w");
    $lineData = array("Sl No.", "JR No.", "JD No.", "Job Title","Justification For The Requirement", "Interdepartmental promotion", "Highest Qualification", "Expertise", "Hierarchy Level", "Department", "Location", "Expected CTC", "Experience", "Request By", "JD Raised By", "Status", "Raise Date & Time", "First Approval Date & Time", "Final Approval Date & Time", "Stage");
    fputcsv($file, $lineData);
    if ($query && isset($_GET['action'])) {
        
        $newfrmDate = isset($_GET['fromDate']) ? mysqli_real_escape_string($con, $_GET['fromDate']) : '';
        $newtoDate = isset($_GET['toDate']) ? mysqli_real_escape_string($con, $_GET['toDate']) : '';
        $JR_creator = isset($_GET['JR_creator']) ? mysqli_real_escape_string($con, $_GET['JR_creator']) : '';
        $JD_creator = isset($_GET['JD_creator']) ? mysqli_real_escape_string($con, $_GET['JD_creator']) : '';
        $searchjob = isset($_GET['searchjob']) ? mysqli_real_escape_string($con, $_GET['searchjob']) : '';
        $searchdept = isset($_GET['searchdept']) ? mysqli_real_escape_string($con, $_GET['searchdept']) : '';
        $searchlctn = isset($_GET['searchlctn']) ? mysqli_real_escape_string($con, $_GET['searchlctn']) : '';
        $searchexperience = isset($_GET['searchexperience']) ? mysqli_real_escape_string($con, $_GET['searchexperience']) : '';
        $search_input_all = isset($_GET['search_input_all']) ? mysqli_real_escape_string($con, $_GET['search_input_all']) : '';
    
        // Add date filters
        if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
            $query .= " AND z.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
        } elseif ($newfrmDate !== 'null') {
            $query .= " AND z.`created_on` LIKE '%$newfrmDate%'";
        } elseif ($newtoDate !== 'null') {
            $query .= " AND z.`created_on` LIKE '%$newtoDate%'";
        }
        if ($JR_creator != '') {
            $query .= " AND z.`req_meb_id`='" . $JR_creator . "'";
         }
         if ($JD_creator != '') {
            $query .= " AND y.`created_by`='" . $JD_creator . "'";
         }
         if ($searchjob != '') {
            $query .= " AND z.`job_title` LIKE '" . '%' . $searchjob . '%' . "'";
         }
         if ($searchdept != '') {
            $query .= " AND z.`dept_id`='" . $searchdept . "'";
         }
         if ($searchexperience != '') {
            $query .= " AND z.`experience` LIKE '" . '%' . $searchexperience . '%' . "'";
         }
         if ($searchlctn != '') {
            $query .= " AND z.`location`='" . $searchlctn . "'";
         }
         if ($search_input_all != '') {
            $query .= " AND (DATE_FORMAT(z.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`req_meb_id`='" . $search_input_all . "' OR y.`created_by`='" . $search_input_all . "' OR z.`dept_id`='" . $search_input_all . "' OR z.`job_title` LIKE '" . '%' . $search_input_all . '%' . "' OR  z.`location`='" . $search_input_all . "' OR  z.`experience`='" . $search_input_all . "')";
         }
        $sortby = " ORDER BY z.`created_on` DESC";
        $query .= $sortby;
        $result = mysqli_query($con, $query);
    } else {
        $newquery =  $query . " ORDER BY z.`created_on` DESC";
        $result = mysqli_query($con, $newquery);
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $slno = $i;
        $url = 'hr/JD/manage_jd.php';
        $menuid = getMenuById($con, $url);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stage_no = $fetch->stage_approve;
        $stat = $fetch->status_for_approve;
        $jrno = $fetch->jrno;
        $jdno = $fetch->jdno;
        $manp_job_title = $fetch->job_title;

        $manp_dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
        $manp_dept_ftch = mysqli_fetch_object($manp_dept_qry);
        $manp_dept_name = $manp_dept_ftch->dept_name;

        $manp_lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->location);
        $manp_lctn_ftch = mysqli_fetch_object($manp_lctn_qry);
        $manp_lctn_name = $manp_lctn_ftch->lname;

        $expected_ctc = $fetch->expected_ctc;
        $experience = $fetch->experience;

        $justi_req = $fetch->justi_req;
        $indept_prom = $fetch->indept_prom;
        if($indept_prom == 'New'){
            $indept_prom = "No";
        }else {
            $indept_prom = "Yes";
        }
        $ftchrepnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->repo_person_id'");
        $ftchrepnmres = mysqli_fetch_object($ftchrepnmqry);
        $repo_person_id = $ftchrepnmres->fullname;
        $high_qual = $fetch->high_qual;
        $manp_expertise_qry = mysqli_query($con,"SELECT expertise FROM hr_manpower_requisition WHERE status='1'  AND jrno=".$jrno);
        $manp_expertise_ftch = mysqli_fetch_object($manp_expertise_qry);
        $expertise = $manp_expertise_ftch->expertise;
        $hier_level = $fetch->hier_level;
    
        $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
        $ftchnmres = mysqli_fetch_object($ftchnmqry);
        $empname = $ftchnmres->fullname;
        
        $jdqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->jd_req_by'");
        $jdqryres = mysqli_fetch_object($jdqry);
        $jdby = $jdqryres->fullname;

        $jr_date = date('d-m-Y g:i A', strtotime($fetch->jr_date));

        $manp_aprv_qry = mysqli_query($con,"SELECT created_on AS aprv_on FROM hr_manpowerreq_message WHERE approval_status='1'  AND manpwr_id=".$fetch->mnpwr_req_id);
        $manp_aprv_date_ftch = mysqli_fetch_object($manp_aprv_qry);
        $manp_aprv_date = !empty($manp_aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($manp_aprv_date_ftch->aprv_on)) : '';

        $manp_first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_manpowerreq_message WHERE approval_status='2' AND manpwr_id=" . $fetch->mnpwr_req_id . " ORDER BY created_on ASC LIMIT 1");
        $manp_first_aprv_date_ftch = mysqli_fetch_object($manp_first_aprv_qry);
        $manp_first_aprv_date = !empty($manp_first_aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($manp_first_aprv_date_ftch->first_aprv_on)) : '';

        $table = "hr_jd_action_msg";
        $fieldname = "jd_id";
        $refid = $fetch->uniqno;
        $refcolmn = "approval_status";
        $getfield = "stage_remark";
        $empid = $fetch->jd_req_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = $subproj_id = $request_amount = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;

        //for status...
        if ($stat == '0') {
            $status = 'Raised';
        } else {
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        }
        //for stage...
        if ($stat == '0' || $stat == '2') {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        } else {
            $data = statuswithother($con, 'hr_jd_action_msg', 'jd_id', $refid, $stat, 'message_by');
        }

        $lineData = array($slno, $jrno, $jdno, $manp_job_title, $justi_req, $indept_prom, $high_qual, $expertise, $hier_level, $manp_dept_name, $manp_lctn_name, $expected_ctc, $experience, $empname, $jdby, $status, $jr_date, $manp_first_aprv_date, $manp_aprv_date, $data);
        fputcsv($file, $lineData);
        $i++;
    }
} else {
    $file = fopen($filename, "w");
    $lineData = array("Sl No.", "JR No.", "JD No.", "JR Date", "JR By", "JD Raised By", "Company Profile", "Job Title","salary","Qualification","Reporting To","Hierarchy Level","Industry","Expertise","Travel Requirement","Training Period","Onsite Duty","Relocation","Prefered Sector/Companies", "Department", "Location", "Shift Time", "Status", "Experience", "Status Details", "Raise Date & Time", "First Approval Date & Time", "Final Approval Date & Time");
    fputcsv($file, $lineData);
    if ($query && isset($_GET['action'])) {
        $newfrmDate = isset($_GET['fromDate']) ? mysqli_real_escape_string($con, $_GET['fromDate']) : '';
        $newtoDate = isset($_GET['toDate']) ? mysqli_real_escape_string($con, $_GET['toDate']) : '';
        $JR_creator = isset($_GET['JR_creator']) ? mysqli_real_escape_string($con, $_GET['JR_creator']) : '';
        $JD_creator = isset($_GET['JD_creator']) ? mysqli_real_escape_string($con, $_GET['JD_creator']) : '';
        $searchdept = isset($_GET['searchdept']) ? mysqli_real_escape_string($con, $_GET['searchdept']) : '';
        $searchlctn = isset($_GET['searchlctn']) ? mysqli_real_escape_string($con, $_GET['searchlctn']) : '';
        $searchexperience = isset($_GET['searchexperience']) ? mysqli_real_escape_string($con, $_GET['searchexperience']) : '';
        $search_input_all = isset($_GET['search_input_all']) ? mysqli_real_escape_string($con, $_GET['search_input_all']) : '';
    
        // Add date filters
        if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
            $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
        } elseif ($newfrmDate !== 'null') {
            $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
        } elseif ($newtoDate !== 'null') {
            $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
        }
    
        if ($JR_creator !== '') {
            $query .= " AND z.`req_meb_id`='$JR_creator'";
        }
        if ($JD_creator !== '') {
            $query .= " AND x.`created_by`='$JD_creator'";
        }
        if ($searchdept !== '') {
            $query .= " AND x.`department`='$searchdept'";
        }
        if ($searchlctn !== '') {
            $query .= " AND x.`job_loc`='$searchlctn'";
        }
        if ($searchexperience !== '') {
            $query .= " AND x.`experience` LIKE '%$searchexperience%'";
        }
        if($search_input_all!='') {
            $query .= " AND (DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`req_meb_id`='" . $search_input_all . "' OR x.`created_by`='" . $search_input_all . "' OR x.`department`='" . $search_input_all . "' OR x.`job_title` LIKE '" . '%' . $search_input_all . '%' . "' OR  x.`job_loc`='" . $search_input_all . "' OR  x.`experience`='" . $search_input_all . "')";
        }
        $sortby = " ORDER BY x.`created_on` DESC";
        $query .= $sortby;
        $result = mysqli_query($con, $query);
    } else {
        $newquery =  $query . " ORDER BY x.`created_on` DESC";
        $result = mysqli_query($con, $newquery);
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $slno = $i;
        $url = 'hr/JD/manage_jd.php';
        $menuid = getMenuById($con, $url);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stage_no = $fetch->stage_approve;
        $stat = $fetch->status_for_approve;
        $jrno = $fetch->jd_jrno;
        $jdno = $fetch->jdno;

        $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
        $ftchnmres = mysqli_fetch_object($ftchnmqry);
        $empname = $ftchnmres->fullname;

        $jdqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->jd_req_by'");
        $jdqryres = mysqli_fetch_object($jdqry);
        $jdby = $jdqryres->fullname;

        $manp_date = date('d-m-Y g:i A', strtotime($fetch->created_on));
        $comp_prfl = $fetch->comp_prfl;
        $job_title = $fetch->jd_title;
    
        $dept_qry = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1'  AND id=" . $fetch->department);
        $dept_ftch = mysqli_fetch_object($dept_qry);
        $dept_name = $dept_ftch->dept_name;
    
        $lctn_qry = mysqli_query($con, "SELECT * FROM hr_location WHERE status='1'  AND id=" . $fetch->job_loc);
        $lctn_ftch = mysqli_fetch_object($lctn_qry);
        $location = $lctn_ftch->lname;
    
        $shift_time = $fetch->shift_time;
        $experience = $fetch->jd_experience;
        $jd_date = date('d-m-Y g:i A', strtotime($fetch->jd_date));
        $aprv_qry = mysqli_query($con, "SELECT created_on AS aprv_on FROM hr_jd_action_msg WHERE approval_status='1'  AND jd_id=" . $fetch->uniqno);
        $aprv_date_ftch = mysqli_fetch_object($aprv_qry);
        $aprv_date = !empty($aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->aprv_on)) : '';
    
        $first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_jd_action_msg WHERE approval_status='2' AND jd_id=" . $fetch->uniqno . " ORDER BY created_on ASC LIMIT 1");
        $first_aprv_date_ftch = mysqli_fetch_object($first_aprv_qry);
        $first_aprv_date = !empty($aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->first_aprv_on)) : '';

        $salary = $fetch->salary;
        $qualification = $fetch->qualification;

        $ftchrepnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->rept_per'");
        $ftchrepnmres = mysqli_fetch_object($ftchrepnmqry);
        $rep_prsn = $ftchrepnmres->fullname;

        $hier_lev = $fetch->hier_lev;
        $industry = $fetch->industry;
        $expertise = $fetch->expertise;
        $travl_reqmt = $fetch->travl_reqmt;
        $train_period = $fetch->train_period;
        $onsite_duty = $fetch->onsite_duty;
        $relocation = $fetch->relocation;
        $pref_compn = $fetch->pref_compn;


        $table = "hr_jd_action_msg";
        $fieldname = "jd_id";
        $refid = $fetch->uniqno;
        $refcolmn = "approval_status";
        $getfield = "stage_remark";
        $empid = $fetch->jd_req_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = $subproj_id = $request_amount = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;
        if ($tab == 'pending_tab') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                //for status...
                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_jd_action_msg', 'jd_id', $refid, $stat, 'message_by');
                }
                $lineData = array($slno, $jrno, $jdno, $manp_date, $empname, $jdby, $comp_prfl, $job_title,$salary, $qualification, $rep_prsn, $hier_lev, $industry, $expertise,  $travl_reqmt, $train_period, $onsite_duty, $relocation, $pref_compn, $dept_name, $location, $shift_time, $status, $experience, $data, $jd_date, $first_aprv_date, $aprv_date);
                fputcsv($file, $lineData);
                $i++;
            }
        } else {
            //for status...
            if ($stat == '0') {
                $status = 'Raised';
            } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            }
            //for stage...
            if ($stat == '0' || $stat == '2') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } else {
                $data = statuswithother($con, 'hr_jd_action_msg', 'jd_id', $refid, $stat, 'message_by');
            }
            $lineData = array($slno, $jrno, $jdno, $manp_date, $empname, $jdby, $comp_prfl, $job_title,$salary, $qualification, $rep_prsn, $hier_lev, $industry, $expertise,  $travl_reqmt, $train_period, $onsite_duty, $relocation, $pref_compn, $dept_name, $location, $shift_time, $status, $experience, $data, $jd_date, $first_aprv_date, $aprv_date);
            fputcsv($file, $lineData);
            $i++;
        }
        
    }
}
fclose($file);
readfile($filename);
// deleting file
unlink($filename);
exit();
