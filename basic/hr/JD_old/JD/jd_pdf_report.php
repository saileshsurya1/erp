<?php
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

// Initialize mPDF
$mpdf = new mPDF(
    'c',        // mode - default ''
    'A4-L',     // format - A4, for example, default ''
    10,         // font size - default 0
    'Calibri',  // default font family
    10,         // margin_left
    10,         // margin right
    10,         // margin top
    10,         // margin bottom
    5,          // margin header
    5,          // margin footer
    'L'         // L - landscape, P - portrait
);

// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
?>
</style>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <h2 align="center">JD DETAILS LIST</h2>
            <?php 
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
            }
            if($page){?>
            <table border="1" style="border-collapse: collapse; font-family: Arial;" cellpadding="8">
                <thead>
                    <tr bgcolor="#bce8f1;">
                        <th>Sl No</th>
                        <th>JR No</th>
                        <th>JD No.</th>
                        <th>Job Title</th>
                        <th>Justification For The Requirement</tr>th>
                        <th>Interdepartmental promotion</tr>th>
                        <th>Reporting Person</tr>th>
                        <th>Highest Qualification</tr>th>
                        <th>Expertise</tr>th>
                        <th>Hierarchy Level</tr>th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Expected CTC</th>
                        <th>Experience</th>
                        <th>Request By</th>
                        <th>JD Raised By</th>
                        <th>Status</th>
                        <th>Raise Date & Time</th>
                        <th>First Approval Date & Time</th>
                        <th>Final Approval Date & Time</th>
                        <th>Stage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_GET['query']) && isset($_GET['tab'])) {
                        $query = $_GET['query'];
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

                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
                            $url = 'hr/JD/manage_jd.php';
                            $menuid = getMenuById($con, $url);
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $stage_no = $fetch->stage_approve;
                            $stat = $fetch->status_for_approve;
                            $jrno = $fetch->jrno;
                            $jdno = $fetch->jdno;
                            $manp_job_title = $fetch->job_title;

                            $justi_req = $fetch->justi_req;
                            $indept_prom = $fetch->indept_prom;
                            
                            $ftchrepnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->repo_person_id'");
                            $ftchrepnmres = mysqli_fetch_object($ftchrepnmqry);
                            $repo_person_id = $ftchrepnmres->fullname;
                            $high_qual = $fetch->high_qual;
                            $manp_expertise_qry = mysqli_query($con,"SELECT expertise FROM hr_manpower_requisition WHERE jrno= '".$jrno."'");
                            $manp_expertise_ftch = mysqli_fetch_object($manp_expertise_qry);
                            $expertise = $manp_expertise_ftch->expertise;

                            $hier_level = $fetch->hier_level;
                            $manp_dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
                            $manp_dept_ftch = mysqli_fetch_object($manp_dept_qry);
                            $manp_dept_name = $manp_dept_ftch->dept_name;

                            $manp_lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->location);
                            $manp_lctn_ftch = mysqli_fetch_object($manp_lctn_qry);
                            $manp_lctn_name = $manp_lctn_ftch->lname;

                            $expected_ctc = $fetch->expected_ctc;
                            $experience = $fetch->experience;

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
                            ?>

                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $jrno; ?></td>
                                    <td><?php echo $jdno; ?></td>
                                    <td><?php echo $manp_job_title; ?></td>
                                    <td><?php echo $justi_req; ?></td>
                                    <td><?php echo ($indept_prom == 'New') ? 'No' : 'Yes'; ?></td>
                                    <td><?php echo $repo_person_id; ?></td>
                                    <td><?php echo $high_qual; ?></td>
                                    <td><?php echo $expertise; ?></td>
                                    <td><?php echo $hier_level; ?></td>
                                    <td><?php echo $manp_dept_name; ?></td>
                                    <td><?php echo $manp_lctn_name; ?></td>
                                    <td><?php echo $expected_ctc; ?></td>
                                    <td><?php echo $experience; ?></td>
                                    <td><?php echo $empname; ?></td>
                                    <td><?php echo $jdby; ?></td>
                                    <td><?php echo $status; ?></td>
                                    <td><?php echo $jr_date; ?></td>
                                    <td><?php echo $manp_first_aprv_date; ?></td>
                                    <td><?php echo $manp_aprv_date; ?></td>
                                    <td><?php echo $data; ?></td>
                                </tr>
                            <?php
                            }
                    }
                    ?>
                </tbody>
            </table>
            <?php } else { ?>
                <table border="1" style="border-collapse: collapse; font-family: Arial;" cellpadding="8">
                <thead>
                    <tr bgcolor="#bce8f1;">
                        <th>Sl No.</th>
                        <th>JR No.</th>
                        <th>JD No.</th>
                        <th>JR Date</th>
                        <th>JR By</th>
                        <th>JD Raised By</th>
                        <th>Company Profile</th>
                        <th>Job Title</th>
                        <th>salary</th>
                        <th>Qualification</th>
                        <th>Reporting To</th>
                        <th>Hierarchy Level</th>
                        <th>Industry</th>
                        <th>Expertise</th>
                        <th>Travel Requirement</th>
                        <th>Training Period</th>
                        <th>Onsite Duty</th>
                        <th>Relocation</th>
                        <th>Prefered Sector/Companies</th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Shifting Time</th>
                        <th>Stage</th>
                        <th>Experience</th>
                        <th>Status</th>
                        <th>Raise Date & Time</th>
                        <th>First Approval Date & Time</th>
                        <th>Final Approval Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_GET['query']) && isset($_GET['tab']) && $_GET['tab'] == 'pending_tab') {
                        $query = $_GET['query'];
                        $newfrmDate = isset($_GET['fromDate']) ? mysqli_real_escape_string($con, $_GET['fromDate']) : '';
                        $newtoDate = isset($_GET['toDate']) ? mysqli_real_escape_string($con, $_GET['toDate']) : '';
                        $JR_creator = isset($_GET['JR_creator']) ? mysqli_real_escape_string($con, $_GET['JR_creator']) : '';
                        $JD_creator = isset($_GET['JD_creator']) ? mysqli_real_escape_string($con, $_GET['JD_creator']) : '';
                        $searchdept = isset($_GET['searchdept']) ? mysqli_real_escape_string($con, $_GET['searchdept']) : '';
                        $searchlctn = isset($_GET['searchlctn']) ? mysqli_real_escape_string($con, $_GET['searchlctn']) : '';
                        $searchexperience = isset($_GET['searchexperience']) ? mysqli_real_escape_string($con, $_GET['searchexperience']) : '';
                        $search_input_all = isset($_GET['search_input_all']) ? mysqli_real_escape_string($con, $_GET['search_input_all']) : '';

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
                        if ($search_input_all != '') {
                            $query .= " AND (DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`req_meb_id`='" . $search_input_all . "' OR x.`created_by`='" . $search_input_all . "' OR x.`department`='" . $search_input_all . "' OR x.`job_title` LIKE '" . '%' . $search_input_all . '%' . "' OR  x.`job_loc`='" . $search_input_all . "' OR  x.`experience`='" . $search_input_all . "')";
                        }
                        $sortby = " ORDER BY x.`created_on` DESC";
                        $query .= $sortby;
                        $result = mysqli_query($con, $query);

                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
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
                    ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $jrno; ?></td>
                                    <td><?php echo $jdno; ?></td>
                                    <td><?php echo $manp_date; ?></td>
                                    <td><?php echo $empname; ?></td>
                                    <td><?php echo $jdby; ?></td>
                                    <td><?php echo $comp_prfl; ?></td>
                                    <td><?php echo $job_title; ?></td>

                                    <td><?php echo $salary; ?></td>
                                    <td><?php echo $qualification; ?></td>
                                    <td><?php echo $rep_prsn; ?></td>
                                    <td><?php echo $hier_lev; ?></td>
                                    <td><?php echo $industry; ?></td>
                                    <td><?php echo $expertise; ?></td>
                                    <td><?php echo $travl_reqmt; ?></td>
                                    <td><?php echo $train_period; ?></td>
                                    <td><?php echo $onsite_duty; ?></td>
                                    <td><?php echo $relocation; ?></td>
                                    <td><?php echo $pref_compn; ?></td>

                                    <td><?php echo $dept_name; ?></td>
                                    <td><?php echo $location; ?></td>
                                    <td><?php echo $shift_time; ?></td>
                                    <td><?php echo $status; ?></td>
                                    <td><?php echo $experience; ?></td>
                                    <td><?php echo $data; ?></td>
                                    <td><?php echo $jd_date; ?></td>
                                    <td><?php echo $first_aprv_date; ?></td>
                                    <td><?php echo $aprv_date; ?></td>
                                </tr>
                            <?php
                            }
                        }
                    } elseif (isset($_GET['query']) && isset($_GET['tab']) && $_GET['tab'] != 'pending_tab') {
                        $query = $_GET['query'];
                        $newfrmDate = isset($_GET['fromDate']) ? mysqli_real_escape_string($con, $_GET['fromDate']) : '';
                        $newtoDate = isset($_GET['toDate']) ? mysqli_real_escape_string($con, $_GET['toDate']) : '';
                        $JR_creator = isset($_GET['JR_creator']) ? mysqli_real_escape_string($con, $_GET['JR_creator']) : '';
                        $JD_creator = isset($_GET['JD_creator']) ? mysqli_real_escape_string($con, $_GET['JD_creator']) : '';
                        $searchdept = isset($_GET['searchdept']) ? mysqli_real_escape_string($con, $_GET['searchdept']) : '';
                        $searchlctn = isset($_GET['searchlctn']) ? mysqli_real_escape_string($con, $_GET['searchlctn']) : '';
                        $searchexperience = isset($_GET['searchexperience']) ? mysqli_real_escape_string($con, $_GET['searchexperience']) : '';
                        $search_input_all = isset($_GET['search_input_all']) ? mysqli_real_escape_string($con, $_GET['search_input_all']) : '';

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
                        if ($search_input_all != '') {
                            $query .= " AND (DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`req_meb_id`='" . $search_input_all . "' OR x.`created_by`='" . $search_input_all . "' OR x.`department`='" . $search_input_all . "' OR x.`job_title` LIKE '" . '%' . $search_input_all . '%' . "' OR  x.`job_loc`='" . $search_input_all . "' OR  x.`experience`='" . $search_input_all . "')";
                        }
                        $sortby = " ORDER BY x.`created_on` DESC";
                        $query .= $sortby;
                        $result = mysqli_query($con, $query);

                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {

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

                            $table = "hr_jd_action_msg";
                            $fieldname = "jd_id";
                            $refid = $fetch->uniqno;
                            $refcolmn = "approval_status";
                            $getfield = "stage_remark";
                            $empid = $fetch->jd_req_by;
                            $deptid = getdeptid($con, $empid);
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
                            ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $jrno; ?></td>
                                <td><?php echo $jdno; ?></td>
                                <td><?php echo $manp_date; ?></td>
                                <td><?php echo $empname; ?></td>
                                <td><?php echo $jdby; ?></td>
                                <td><?php echo $comp_prfl; ?></td>
                                <td><?php echo $job_title; ?></td>

                                <td><?php echo $salary; ?></td>
                                <td><?php echo $qualification; ?></td>
                                <td><?php echo $rep_prsn; ?></td>
                                <td><?php echo $hier_lev; ?></td>
                                <td><?php echo $industry; ?></td>
                                <td><?php echo $expertise; ?></td>
                                <td><?php echo $travl_reqmt; ?></td>
                                <td><?php echo $train_period; ?></td>
                                <td><?php echo $onsite_duty; ?></td>
                                <td><?php echo $relocation; ?></td>
                                <td><?php echo $pref_compn; ?></td>

                                <td><?php echo $dept_name; ?></td>
                                <td><?php echo $location; ?></td>
                                <td><?php echo $shift_time; ?></td>
                                <td><?php echo $status; ?></td>
                                <td><?php echo $experience; ?></td>
                                <td><?php echo $data; ?></td>
                                <td><?php echo $jd_date; ?></td>
                                <td><?php echo $first_aprv_date; ?></td>
                                <td><?php echo $aprv_date; ?></td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
            <?php } ?>
        </div>
    </div>
</div>

<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;
        text-align: left;
    }
    th {
        background-color: #bce8f1;
    }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('jd_process_report.pdf', 'D');
exit;
?>