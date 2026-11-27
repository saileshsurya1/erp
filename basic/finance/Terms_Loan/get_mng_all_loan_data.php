<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
// error_reporting(E_ALL);
// ini_set('display_errors',1);
$session_id = $_SESSION['ERP_SESS_ID'];
$limit      = (int) $_POST['limit'];
if ($limit <= 0) {
    $limit = 10;
}
$page = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = (int) $_POST['page'];
    } else {
        $start = 0;
    }
} else {
    $start = 0;
}
$response = array();
$query    = $_POST['query'];
$pageName = $_POST['pageName'];

// basic safety check (only the loan list query is allowed)
if (stripos($query, 'SELECT flm.id, flm.reffno') !== 0 || strpos($query, ';') !== false || strpos($query, '--') !== false) {
    $response["tbl"] = '<tr><td class="text-center" colspan="15" style="color: #ff0000;">Invalid query.</td></tr>';
    $response["pgHtml"] = '';
    echo json_encode($response);
    exit;
}

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

$maxStage = getmaxStage($con, 'fin_loan_history', 'stage_no');
$colspan  = 15 + (int) $maxStage;

if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
        $id          = (int) $fetch->id;
        $reffno      = htmlspecialchars($fetch->reffno ?? '', ENT_QUOTES, 'UTF-8');
        $orgname     = htmlspecialchars($fetch->orgname ?? '', ENT_QUOTES, 'UTF-8');
        $prj_id      = $fetch->prj_id ?? '';
        $subprj_id   = $fetch->subprj_id ?? '';
        $org_id      = $fetch->orgid ?? '';

        // Project name
        $prj_name = '';
        $prj_res = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '" . mysqli_real_escape_string($con, $prj_id) . "'");
        if ($prj_res && $prj_row = mysqli_fetch_object($prj_res)) {
            $prj_name = htmlspecialchars($prj_row->pname, ENT_QUOTES, 'UTF-8');
        }

        // Sub Project name
        $subprj_name = '';
        $sprj_res = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '" . mysqli_real_escape_string($con, $subprj_id) . "'");
        if ($sprj_res && $sprj_row = mysqli_fetch_object($sprj_res)) {
            $subprj_name = htmlspecialchars($sprj_row->spname, ENT_QUOTES, 'UTF-8');
        }

        $category    = htmlspecialchars($fetch->loan_category ?? '', ENT_QUOTES, 'UTF-8');
        $loan_type   = htmlspecialchars($fetch->loan_type ?? '', ENT_QUOTES, 'UTF-8');

        // Institution Name
        $inst_type   = strtoupper(trim($fetch->inst_type ?? ''));
        $institution = ($inst_type == 'BANK') ? ($fetch->bank_name ?? '') : ($fetch->nbfc_name ?? '');
        $institution = htmlspecialchars($institution, ENT_QUOTES, 'UTF-8');

        $account_no  = htmlspecialchars($fetch->loan_accntno ?? '', ENT_QUOTES, 'UTF-8');

        $received_amt = !empty($fetch->rcvamnt) ? number_format((float) $fetch->rcvamnt, 2) : '0.00';

        $sanction_date = (!empty($fetch->sancdate) && $fetch->sancdate != '0000-00-00')
            ? date('d-m-Y', strtotime($fetch->sancdate))
            : 'Not Available';

        // Master Status
        $stat     = (string) ($fetch->approvalstatus ?? '');
        $stage_no = $fetch->stage_no ?? '';
        $empid    = $fetch->userid ?? '';

        $status_list = [
            '0' => 'Pending',
            '1' => 'Approved',
            '2' => 'Pending',
            '3' => 'Recheck',
            '4' => 'Hold',
            '6' => 'Reject'
        ];
        $status_text = $status_list[$stat] ?? 'Not Available';

        // Loan history details
        $table     = 'fin_loan_history';
        $fieldname = 'parent_id';
        $refid     = $id;
        $getfield  = 'sts_remark';
        $statuscol = 'status';
        $history_status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        // Approval matrix details
        $url            = "finance/Terms_Loan/pending_term_loan.php";
        $menuid         = getMenuById($con, $url);
        $deptid         = getdeptid($con, $empid);
        $request_amount = '';
        $getfield_id    = 'approved_by';
        $tblid          = 'id';
        $stage_nm       = 'stage_no';
        $group_id_name  = 'group_id';
        $where          = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $groupid        = getDbResult($con, $group_id_name, $table, $where);
        $maintable      = 'fin_loan_master';
        $maintbl_status = $statuscol;
        $maintbl_stage  = $stage_nm;

        if ($stat == '0' || $stat == '2') {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
        $approver_array = getApprover_delay($con, $table, $fieldname, $statuscol, $stage_nm, $getfield_id, 'approve_date', $id);

        // Status and Stage color
        $ColorOptions = [
            '0' => [
                'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                'stage' => 'color:#cf8e09'
            ],
            '2' => [
                'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                'stage' => 'color:#cf8e09'
            ],
            '6' => [
                'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                'stage' => 'color:#ed063ed6'
            ],
            '3' => [
                'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
                'stage' => 'color:#a74402'
            ],
            '1' => [
                'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
                'stage' => 'color:#419f0f'
            ],
            '4' => [
                'style' => '--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;--width100',
                'stage' => 'color:#696cff'
            ]
        ];

        // Default values
        $default = [
            'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
            'stage' => 'color:#696cff'
        ];

        $colors   = (isset($ColorOptions[$stat])) ? $ColorOptions[$stat] : $default;
        $st_style = $colors['style'];
        $stg_cl   = $colors['stage'];

        $status_details = is_array($data) ? implode(' ', $data) : ($data ?? $status_text);
        $status_remark  = is_array($stageremark) ? implode(' ', $stageremark) : ($stageremark ?? '-');

        $output .= '<tr class="text-center">
                        <td>' . $i . '</td>
                        <td>' . $reffno . '</td>
                        <td>' . $orgname . '</td>
                        <td>' . $prj_name . '</td>
                        <td>' . $subprj_name . '</td>
                        <td>' . $category . '</td>
                        <td>' . $loan_type . '</td>
                        <td>' . $institution . '</td>
                        <td>' . $account_no . '</td>
                        <td>' . $received_amt . '</td>
                        <td>' . $sanction_date . '</td>
                        <td><span class="badgepending" style="' . $st_style . '">' . $status_text . '</span></td>
                        <td><span style="' . $stg_cl . '">' . $status_details . '</span></td>
                        <td><span style="color:red;">' . $status_remark . '</span></td>'
                        . getApprover_delay_dynamic_td($approver_array, $maxStage) .
                        '<td><a href="viewloandetails.php?id=' . $id . '" target="_blank" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a></td>
                    </tr>';
        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="' . $colspan . '" style="color: #ff0000;">' . $noRes . '</td>
                </tr>';
}

//Pagination
$show_start = ($total_data > 0) ? $start + 1 : 0;
$end = min($start + $limit, $total_data);
$string = "Showing " . $show_start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 pt-1">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';
$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
$page_array = [];
if ($total_links > 4) {
    if ($page < 5) {
        for ($count = 1; $count <= 5; $count++) {
            $page_array[] = $count;
        }
    } else {
        $end_limit = $total_links - 5;
        if ($page > $end_limit) {
            if ($end_limit > 1) {
                $page_array[] = 1;
                $page_array[] = '...';
            }
            for ($count = max(1, $end_limit); $count <= $total_links; $count++) {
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
            </li>
            ';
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
        if ($next_id > $total_links) {
            $next_link = '
                <li class="page-item disabled">
                    <a class="page-link" href="#">Next</a>
                </li>
                    ';
        } else {
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '
                <li class="page-item disabled">
                    <a class="page-link" href="#">...</a>
                </li>
                ';
        } else {
            $page_link .= '
                <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
                ';
        }
    }
}
$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
            </nav>
        </div>
    </div>';

$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);