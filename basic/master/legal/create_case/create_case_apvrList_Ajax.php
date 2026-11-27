<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
//echo mysqli_error($con);
$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "case_details_approve") {
    $limit = $_POST['limit'];
    $page = 1;
    if ($_POST['page']) {
        if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        } else {
            $start = 0;
        }
    } else if (isset($_SESSION['pgNum'])) {
        if ($_POST['start'] == 0) {
            $start = 0;
        } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    } else {
        $start = 0;
    }

    $response = array();

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $menuid = $_POST['menuid'];
    $srch_case_no_type = $_POST['srch_case_no_type'];
    $srch_case_id_type = $_POST['srch_case_id_type'];
    $srch_case_year_type = $_POST['srch_case_year_type'];
    $srch_case_type = $_POST['srch_case_type'];
    $srch_section_type = $_POST['srch_section_type'];
    $srch_state_type = $_POST['srch_state_type'];
    $srch_court_type = $_POST['srch_court_type'];
    $srch_Petitioner_id_type = $_POST['srch_Petitioner_id_type'];
    $srch_petitioner_type = $_POST['srch_petitioner_type'];
    $srch_lawyer_type = $_POST['srch_lawyer_type'];
    $creator = $_POST['creator'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $sts = $_POST['sts'];
    $searchall = trim($_POST['srch_input_all']);
    $tab_listdata =  $_POST['tab_listdata'];

    if ($srch_case_no_type != "") {
        $wherecon .= "AND x.`case_no`='$srch_case_no_type' ";
    } else if ($srch_case_id_type != "") {
        $wherecon .= "AND x.`case_id`='$srch_case_id_type' ";
    } else if ($srch_case_year_type != "") {
        $wherecon .= "AND x.`case_year`='$srch_case_year_type' ";
    } else if ($srch_case_type != "") {
        $wherecon .= "AND x.`case_typ_id` = '$srch_case_type'";
    } else if ($srch_section_type != "") {
        $wherecon .= "AND x.`section_name` = '$srch_section_type'";
    } else if ($srch_state_type != "") {
        $wherecon .= "AND x.`state_id`='$srch_state_type' ";
    } else if ($srch_court_type != "") {
        $wherecon .= "AND x.`court_id`='$srch_court_type' ";
    } else if ($srch_Petitioner_id_type != "") {
        $wherecon .= "AND x.`petner_id`='$srch_Petitioner_id_type' ";
    } else if ($srch_petitioner_type != "") {
        $wherecon .= "AND x.`petner_name`='$srch_petitioner_type' ";
    } else if ($srch_lawyer_type != "") {
        $wherecon .= "AND x.`assign_lawyer_id`='$srch_lawyer_type' ";
    } else if ($creator != "") {
        $wherecon .= "AND x.`created_by`='$creator' ";
    } else {
        $wherecon .= "";
    }

    //-status
    if ($sts != '') {
        if ($sts == '0') {
            $wherecon .= " AND x.approve_status IN ('0','2')";
        } else {
            $wherecon .= " AND x.approve_status='" . $sts . "'";
        }
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }
    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND (DATE(x.created_on) = '" . $searchall1 . "' 
                OR DATE(x.hearing_date) = '" . $searchall1 . "' 
                OR DATE(x.regd_date) = '" . $searchall1 . "')";

                $is_date = true;
                break;
            }
        }

        if (!$is_date) {

            $wherecon .= " AND (
                x.`case_no` LIKE '%$searchall%' OR 
                x.`case_id` LIKE '%$searchall%' OR 
                x.`regd_date` LIKE '%$searchall%' OR 
                x.`case_year` LIKE '%$searchall%' OR 
                t.`case_type` LIKE '%$searchall%' OR
                x.`section_name` LIKE '%$searchall%' OR
                p.`sname` LIKE '%$searchall%' OR
                s.`court_name` LIKE '%$searchall%' OR
                x.`petner_id` LIKE '%$searchall%' OR
                x.`petner_name` LIKE '%$searchall%' OR
                l.`lawyer_name` LIKE '%$searchall%' OR
                x.`hearing_date` LIKE '%$searchall%' OR
                x.`case_desc` LIKE '%$searchall%' OR
                m.`fullname` LIKE '%$searchall%' OR
                DATE_FORMAT(x.created_on, '%d-%m-%Y %h:%i %p') LIKE '%$searchall%' OR
                x.`approved_by` LIKE '%$searchall%' 
                )";
        }
    }
    if ($tab_listdata == "recheck_tab") {

        $wherecon1 .= " AND x.`approve_status` ='3' AND x.`approved_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {

        $wherecon1 .= " AND x.`approve_status` ='4' AND x.`approved_by`='$sessionid' ";
    } else {
        $wherecon1 .= " AND x.`approve_status` IN ('0','2') ";
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test = "SELECT x.*,t.case_type, s.court_name, l.lawyer_name, p.sname, m.fullname FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_create_court` s ON x.`court_id` = s.`id`LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id` WHERE 1=1 $wherecon $wherecon1 $order_by ";

    //  echo $test; exit();

    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetchp = mysqli_fetch_object($result1)) {
            $main_id = $fetchp->id;
            $case_no = $fetchp->case_no;
            $case_id = $fetchp->case_id;
            $regd_date = date('d-m-Y ', strtotime($fetchp->regd_date));
            $case_type = $fetchp->case_type;
            $case_year = $fetchp->case_year;
            $section_name = $fetchp->section_name;
            $sname = $fetchp->sname;
            $court_name = $fetchp->court_name;
            $petner_id = $fetchp->petner_id;
            $petner_name = $fetchp->petner_name;
            $lawyer_name = $fetchp->lawyer_name;
            $hearing_date = date('d-m-Y ', strtotime($fetchp->hearing_date));
            $case_desc = $fetchp->case_desc;
            $created_by_name = $fetchp->fullname;
            $created_by = $fetchp->created_by;
            $created_on = date('d-m-Y', strtotime($fetchp->created_on));
            $approve_status = $fetchp->approve_status;
            $apprv_stage = $fetchp->apprv_stage;
            $approved_by = $fetchp->approved_by;
            $status = $fetchp->status;
            $ip_address = $fetchp->ip_address;



            //- status with
            $histrytable = "leg_create_history_dtl"; //- history table 
            $history_fornid = "create_ref_id";
            $main_id_name = 'id'; // - main table id
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            $gid = '';
            $deptid = getdeptid($con, $created_by);

            if ($approve_status == '0' || $approve_status == '2') {
                $data =  payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $gid, $gid, $deptid, $gid, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol);
                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                if ($approve_status == '1') {
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if ($approve_status == '3') {
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if ($approve_status == '6') {
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }

            if ($approve_status == '0') {
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            } else {
                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                if ($approve_status == 1) {
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    $labelcolor = 'style="color:#419f0f"';
                }
                if ($approve_status == 2) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if ($approve_status == 3) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if ($approve_status == '6') {
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }
            $view_html = '<a href="view_crtcase_Aprover.php?id=' . $main_id . ' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            //-- get approver pending 
            $approver = checkbutton($con, $menuid, $apprv_stage, $approve_status, $gid, $gid, $deptid, $gid, $histrytable = '', $history_fornid = '', $main_id, $histry_apvlid = '', $histry_act_status = '', $created_by);
            $approvers_array = explode(',', $approver);

            //  print_r($approvers_array);
            if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                $all_data_arr[] = array(
                    "case_no" => $case_no,
                    "case_id" => $case_id,
                    "regd_date" => $regd_date,
                    "case_type" => $case_type,
                    "case_year" => $case_year,
                    "section_name" => $section_name,
                    "sname" => $sname,
                    "court_name" => $court_name,
                    "petner_id" => $petner_id,
                    "petner_name" => $petner_name,
                    "lawyer_name" => $lawyer_name,
                    "hearing_date" => $hearing_date,
                    "case_desc" => $case_desc,
                    "created_by" => getAllemployeedetails($con, $fetchp->created_by, true),
                    "created_on" => $created_on,
                    "approve_status" => $approve_status,
                    "apprv_stage" => $apprv_stage,
                    "approved_by" => $approved_by,
                    "status" => $status,
                    "ip_address" => $ip_address,
                    "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span>',
                    "data_all" => '<span ' . $labelcolor . '"><b>' . $data . '</b></span>',
                    "action_html_all" => $view_html,
                );
                $i++;
            } else {
                if (in_array($sessionid, $approvers_array)) {
                    $all_data_arr[] = array(
                        "case_no" => $case_no,
                        "case_id" => $case_id,
                        "regd_date" => $regd_date,
                        "case_type" => $case_type,
                        "case_year" => $case_year,
                        "section_name" => $section_name,
                        "sname" => $sname,
                        "court_name" => $court_name,
                        "petner_id" => $petner_id,
                        "petner_name" => $petner_name,
                        "lawyer_name" => $lawyer_name,
                        "hearing_date" => $hearing_date,
                        "case_desc" => $case_desc,
                        "created_by" => getAllemployeedetails($con, $fetchp->created_by, true),
                        "created_on" => $created_on,
                        "approve_status" => $approve_status,
                        "apprv_stage" => $apprv_stage,
                        "approved_by" => $approved_by,
                        "status" => $status,
                        "ip_address" => $ip_address,
                        "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span>',
                        "data_all" => '<span ' . $labelcolor . '"><b>' . $data . '</b></span>',
                        "action_html_all" => $view_html,
                    );
                    $i++;
                }
            }
        }
    }
    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($all_data_arr as $key => $value) {
            $sl++;
            if ($ke >= $start && $ke < $end) {
                $output .= '
            <tr>
                <td>' . $sl . '</td>
                <td>' . $value['case_no'] . '</td>
                <td>' . $value['case_id'] . '</td>
                <td>' . $value['regd_date'] . '</td>
                <td>' . $value['case_year'] . '</td>
                <td>' . $value['case_type'] . '</td>
                <td>' . $value['section_name'] . '</td>
                <td>' . $value['sname'] . '</td>
                <td>' . $value['court_name'] . '</td>
                <td>' . $value['petner_id'] . '</td>
                <td>' . $value['petner_name'] . '</td>
                <td>' . $value['lawyer_name'] . '</td>
                <td>' . $value['hearing_date'] . '</td>
                <td style="white-space: normal; word-wrap: break-word; max-width: 200px;">' . $value['case_desc'] . '</td>
                <td>' . $value['created_by'] . '</td>
                <td>' . date('d-m-Y h:i A', strtotime($value['created_on'])) . '</td>
                <td>' . $value['status_all'] . '</td>
                <td>' . $value['data_all'] . '</td>
                <td>' . $value['action_html_all'] . '</td>
            </tr>';
            }
            $ke++;
        }
        if ($sl == 0) {
            $output .= '<tr><td colspan="19" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
    } else {
        $output .= '<tr><td colspan="19" style="color:red;"><center>Record Not Found</center></td></tr>';
    }
    $output .= '
        <style>
            .case-desc {
                max-width: 200px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        </style>
    ';
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    //$end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $sl . " entries";

    $output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links = ceil($sl / $limit);
    $previous_link = '';
    $next_link = '';
    $page_link = '';

    //echo $total_links;

    if ($total_links > 4) {
        if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - 5;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit; $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - 1; $count <= $page + 1; $count++) {
                    $page_array[] = $count;
                }
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
        }
    }

    for ($count = 0; $count < count($page_array); $count++) {
        if ($page == $page_array[$count]) {
            $page_link .= '
                            <li class="page-item active">
                              <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                            </li>';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $previous_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Previous</a>
                                </li>
                              ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                $next_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Next</a>
                                </li>';
            } else {
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">...</a>
                            </li>';
            } else {
                $page_link .= '
                            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
                </ul>
            </nav>
        </div>
    </div>
</div>';

    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
