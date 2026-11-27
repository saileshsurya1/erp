<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
if (session_id() == "") session_start();

$sessionid = $_SESSION['ERP_SESS_ID'];
$limit     = (int) ($_POST['limit'] ?? 10);
$page      = 1;
$start     = 0;

if (!empty($_POST['page'])) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page  = (int) $_POST['page'];
    } else {
        $start = 0;
        $page  = 1;
    }
} else if (isset($_SESSION['pgNum'])) {
    if (($_POST['start'] ?? 0) == 0) {
        $start = 0;
        $page = 1;
    } else {
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = (int) $_SESSION['pgNum'];
    }
}

$response = [];
$query    = $_POST['query']   ?? '';
$pageName = $_POST['pageNam'] ?? $_POST['pageName'] ?? '';
$pg_type  = $_POST['pg_type'] ?? '';

$_SESSION['maxRow']  = $limit;
$_SESSION['pgNum']   = $page;
$_SESSION['pg_type'] = $pg_type;

$output     = "";
$output1    = "";
$mArray     = [];
$page_array = [];
$total_data = 0;


if ($pageName == "beneficiary_acuntlist" || $pageName == "my_beneficiary_accountlist" || $pageName == "pending_beneficiary_accountlist") {

    // ---- Approval matrix config ----
    $url    = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
    $menuid = getMenuById($con, $url);

    // ---- Main metadata ----
    $maintable      = "fin_beneficiary_accuntdtls";
    $histrytable    = "fin_beneficiary_accunt_apvl";
    $mainstatus     = "apvl_status";
    $mainstage      = "stage_no";
    $maincreated_by = "created_by";
    $main_tbl_id    = "id";
    $main_amount_col = "";
    $main_orgn_col  = "org_id";

    // ---- History metadata ----
    $details_table     = "fin_beneficiary_accunt_apvl";
    $refidcol          = "benficary_acunt_id";
    $approvercol       = "aprvl_id";
    $history_statuscol = "act_status";
    $stagenocol        = "aprvl_stage";
    $group_id_nm       = "group_id";

    $is_all_tab = ($pg_type === '' || $pg_type === 'all' || $pg_type === 'all_tab');

    /* 22 cols when delay shown (with 2 new cols), 20 otherwise */
    $show_delay  = ($pageName === "beneficiary_acuntlist")
        && !in_array($pg_type, ['approve_pending_list', 'pending', 'pending_list'], true);
    $baseColspan = $show_delay ? 22 : 20;

    // ---- Base query ----
    $statement  = mysqli_query($con, $query);
    $total_data = $statement ? mysqli_num_rows($statement) : 0;


    if ($pg_type == 'pending' || $pg_type == 'pending_list' || $pg_type == 'approve_pending_list') {

        if ($total_data > 0) {

            $account_count = [];
            $tmpq = mysqli_query($con, $query);
            while ($t = mysqli_fetch_object($tmpq)) {
                $a = trim($t->account_no);
                if ($a != '') $account_count[$a] = ($account_count[$a] ?? 0) + 1;
            }

            $statement = mysqli_query($con, $query);
            $mArray    = [];

            while ($fetch = mysqli_fetch_object($statement)) {

                $stat           = $fetch->apvl_status;
                $stage_no       = $fetch->stage_no;
                $refid          = $fetch->id;
                $empid          = $fetch->created_by;
                $deptid         = getdeptid($con, $empid);
                $project_id     = $fetch->prj_id    ?? '';
                $subproj_id     = $fetch->subprj_id ?? '';
                $orgn_id        = $fetch->org_id    ?? '';
                $request_amount = '';

                $where    = "$refidcol = '$refid' ORDER BY id DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $histrytable, $where);
                if (empty($group_id) || !is_numeric($group_id)) {
                    $group_id = 1;
                }

                $employeeid = getapprover(
                    $con,
                    $menuid,
                    $stage_no,
                    $stat,
                    $project_id,
                    $subproj_id,
                    $deptid,
                    $request_amount,
                    $empid,
                    $histrytable,
                    $refidcol,
                    $refid,
                    $history_statuscol,
                    $stagenocol,
                    $approvercol,
                    $orgn_id,
                    $group_id_nm,
                    $group_id
                );

                $approver_values = array_map('trim', explode(',', (string)$employeeid));
                if (!in_array((string)$sessionid, $approver_values, true)) continue;
                if ($stat != 0 && $stat != 2) continue;

                $mArray[] = buildBeneficiaryRow(
                    $con,
                    $fetch,
                    $account_count,
                    $menuid,
                    $sessionid,
                    $histrytable,
                    $refidcol,
                    $approvercol,
                    $history_statuscol,
                    $pageName,
                    $stagenocol
                );
            }

            $total_data = count($mArray);
            $l = $start + 1;

            for ($a = $start; $a < min($start + $limit, $total_data); $a++) {
                $s = $mArray[$a];
                $output .= '<tr>'
                    . '<td class="text-center">' . $l . '</td>'
                    . '<td class="text-center">' . $s['benificiary_name'] . '</td>'
                    . '<td class="text-center">' . $s['employee_code'] . '</td>'
                    . '<td class="text-center">' . $s['subtype_name'] . $s['vendor_type'] . '</td>'
                    . '<td class="text-center">' . $s['account_type'] . '</td>'
                    . '<td class="text-center" ' . $s['color_data'] . '>' . $s['account_no'] . '</td>'
                    . '<td class="text-center">' . $s['banknm'] . '</td>'
                    . '<td class="text-center">' . $s['code'] . '</td>'
                    . '<td class="text-center">' . $s['branchnam'] . '</td>'
                    . '<td class="text-center">' . $s['benecode'] . '</td>'
                    . '<td class="text-center"><span style="color:green;">' . $s['check_from'] . '</span></td>'
                    . '<td class="text-center">' . $s['apistatus'] . '</td>'
                    . '<td class="text-center">' . $s['import_type'] . '</td>'
                    . '<td class="text-center">' . $s['beneficiary_un_id'] . '</td>'
                    . '<td class="text-center">' . $s['import_id'] . '</td>'
                    . '<td class="text-center">' . $s['created_by_nm'] . '</td>'         // NEW
                    . '<td class="text-center">' . $s['created_on_fmt'] . '</td>'        // NEW
                    . '<td class="text-center"><span style="' . $s['color'] . '"><b>' . $s['stat'] . '</b></span></td>'
                    . '<td class="text-center"><span style="' . $s['color'] . '"><b>' . $s['data'] . '</b></span></td>'
                    . '<td class="text-center">' . $s['all_action'] . $s['rechhtml'] . '</td>'
                    . '</tr>';
                $l++;
            }
        } else {
            $output .= '<tr><td class="text-center" colspan="' . $baseColspan . '">No Records Found</td></tr>';
        }
    } else {

        if ($total_data > 0) {

            $maxStage = $show_delay ? getmaxStage($con, $histrytable, $stagenocol) : 0;

            $account_count = [];
            while ($t = mysqli_fetch_object($statement)) {
                $a = trim($t->account_no);
                if ($a != '') $account_count[$a] = ($account_count[$a] ?? 0) + 1;
            }
            mysqli_data_seek($statement, 0);

            $l = $start + 1;
            $row_index = 0;
            while ($fetch = mysqli_fetch_object($statement)) {
                if ($row_index < $start) {
                    $row_index++;
                    continue;
                }
                if ($row_index >= ($start + $limit)) break;

                $row = buildBeneficiaryRow(
                    $con,
                    $fetch,
                    $account_count,
                    $menuid,
                    $sessionid,
                    $histrytable,
                    $refidcol,
                    $approvercol,
                    $history_statuscol,
                    $pageName,
                    $stagenocol
                );

                $delay_td = '';
                if ($show_delay) {
                    $arr = getApprover_delay(
                        $con,
                        $histrytable,
                        $refidcol,
                        $history_statuscol,
                        $stagenocol,
                        $approvercol,
                        'created_at',
                        $fetch->id
                    );
                    $delay_td = getApprover_delay_dynamic_td($arr, $maxStage);
                }

                $output .= '<tr>'
                    . '<td class="text-center">' . $l . '</td>'
                    . '<td class="text-center">' . $row['benificiary_name'] . ' ' . $row['active_status'] . '</td>'
                    . '<td class="text-center">' . $row['employee_code'] . '</td>'
                    . '<td class="text-center">' . $row['subtype_name'] . $row['vendor_type'] . '</td>'
                    . '<td class="text-center">' . $row['account_type'] . '</td>'
                    . '<td class="text-center" ' . $row['color_data'] . '>' . $row['account_no'] . '</td>'
                    . '<td class="text-center">' . $row['banknm'] . '</td>'
                    . '<td class="text-center">' . $row['code'] . '</td>'
                    . '<td class="text-center">' . $row['branchnam'] . '</td>'
                    . '<td class="text-center">' . $row['benecode'] . '</td>'
                    . '<td class="text-center"><span style="color:green;">' . $row['check_from'] . '</span></td>'
                    . '<td class="text-center">' . $row['apistatus'] . '</td>'
                    . '<td class="text-center">' . $row['import_type'] . '</td>'
                    . '<td class="text-center">' . $row['beneficiary_un_id'] . '</td>'
                    . '<td class="text-center">' . $row['import_id'] . '</td>'
                    . '<td class="text-center">' . $row['created_by_nm'] . '</td>'         // NEW
                    . '<td class="text-center">' . $row['created_on_fmt'] . '</td>'        // NEW
                    . '<td class="text-center"><span style="' . $row['color'] . '"><b>' . $row['stat'] . '</b></span></td>'
                    . '<td class="text-center"><span style="' . $row['color'] . '"><b>' . $row['data'] . '</b></span></td>';

                if ($show_delay) $output .= $delay_td;

                $output .= '<td class="text-center">' . $row['all_action'] . $row['rechhtml'] . '</td>'
                    . '</tr>';
                $l++;
                $row_index++;
            }
        } else {
            $output .= '<tr><td class="text-center" colspan="' . $baseColspan . '">No Records Found</td></tr>';
        }
    }
}

if ($total_data > 0) {

    $from   = $start + 1;
    $to     = min($start + $limit, $total_data);
    $string = "Showing " . $from . " to " . $to . " of " . $total_data . " entries";

    $output1 .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container"><nav><ul class="pagination">';

    $total_links   = ceil($total_data / $limit);
    $sr_flink      = '';
    $sa_llink      = '';
    $previous_link = '';
    $next_link     = '';
    $page_link     = '';
    $range         = 2;

    if ($total_links > ($range * 2)) {
        if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) $page_array[] = $count;
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = max(1, $end_limit - ($range * 2)); $count <= $total_links; $count++) $page_array[] = $count;
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - $range; $count <= $page + $range; $count++) $page_array[] = $count;
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++) $page_array[] = $count;
    }

    for ($count = 0; $count < count((array)$page_array); $count++) {
        if ($page == $page_array[$count]) {
            $page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a></li>';
            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $sr_flink      = '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(1)">First</a></li>';
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $sr_flink      = '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
                $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                $sa_llink  = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                $sa_llink  = '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $total_links . ')">Last</a></li>';
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                $sa_llink  = '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
    $output1 .= '</ul></nav></div></div>';
}

echo json_encode([
    'tbl'    => $output,
    'pgHtml' => $output1,
    'total'  => $total_data,
    'debug'  => [
        'pageName'   => $pageName,
        'pg_type'    => $pg_type,
        'show_delay' => $show_delay,
        'cols'       => $show_delay ? '22' : '20'
    ]
]);
exit;


/**
 * Shared per-row builder
 */
function buildBeneficiaryRow(
    $con,
    $fetch,
    $account_count,
    $menuid,
    $sessionid,
    $histrytable,
    $refidcol,
    $approvercol,
    $history_statuscol,
    $pageName,
    $stagenocol
) {
    $id                = $fetch->id;
    $subtype           = $fetch->subtype;
    $beneficiary_nmid  = $fetch->beneficiary_nm;
    $import_type       = ($fetch->import_type == '1') ? 'Yes' : 'No';
    $beneficiary_un_id = $fetch->bulk_beneficiary_nm_un ?: "Not Available";
    $subtype_name      = $fetch->subtypenm;
    $account_type      = $fetch->accunt_type;
    $account_no        = $fetch->account_no;
    $banknm            = $fetch->banknm;
    $branchnam         = $fetch->branchnam;
    $apvl_status       = $fetch->apvl_status;
    $stage_no          = $fetch->stage_no;
    $created_by        = $fetch->created_by;
    $deptid            = getdeptid($con, $created_by);

    // ---- NEW: Created By name + Created On ----
    $created_by_nm = $fetch->creator_fullname ?? 'Not Available';
    if (empty($created_by_nm) || $created_by_nm === 'Not Available') {
        $created_by_nm = getAllemployeedetails($con, $created_by) ?: 'Not Available';
    }
    $created_on_fmt = !empty($fetch->creation_on) && $fetch->creation_on != '0000-00-00 00:00:00'
        ? date('d-m-Y H:i:s', strtotime($fetch->creation_on))
        : 'NA';
    // -----------------------------------------

    $maintable   = "fin_beneficiary_accuntdtls";
    $mainstatus  = "apvl_status";
    $mainstage   = "stage_no";
    $group_id_nm = "group_id";

    $where    = "$refidcol = '$id' ORDER BY id DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $histrytable, $where);
    if (empty($group_id) || !is_numeric($group_id)) {
        $group_id = 1;
    }

    $color_data = (isset($account_count[$account_no]) && $account_count[$account_no] > 1)
        ? "style='color:red;font-weight:bold;cursor:pointer;' title='Duplicate Account No'" : "";

    $apistatus = $fetch->api_message ?: 'Not Available';

    $fw = $fetch->from_where;
    if ($fw == '1')      $check_from = 'Operator';
    else if ($fw == '2') $check_from = 'Supplier';
    else if ($fw == '4') $check_from = 'Vendor';
    else if ($fw == '5') $check_from = 'Transporter';
    else if ($fw == '6') $check_from = 'Hr';
    else if ($fw == '7') $check_from = 'Customer';
    else if ($fw == '8') $check_from = 'Others';
    else                 $check_from = 'Direct Request';

    $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
    $res = mysqli_fetch_object($sql);
    $lnkwith = $res->lnkwith ?? '';
    $col_nm  = $res->col_nm ?? '';
    if ($lnkwith == 'Indivisual') {
        $col_nm = 'trnscto';
        $lnkwith = "fin_payment_entry";
    }

    $vendor_type = '';
    if ($lnkwith == 'prj_vendor') {
        $cc = mysqli_query($con, "SHOW COLUMNS FROM `prj_vendor` LIKE 'vendor_type'");
        if ($cc && mysqli_num_rows($cc) > 0) {
            $vt = mysqli_query($con, "SELECT vendor_type FROM `prj_vendor` WHERE `id`='$beneficiary_nmid'");
            if ($vt && $v = mysqli_fetch_object($vt)) {
                if ($v->vendor_type == 'Chnl_prtnr') $vendor_type = "<br><span style='color:red;'>(Channel Partner)</span>";
            }
        }
    }

    if ($lnkwith == 'mstr_emp') {
        $sqlEmp = "SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.id = '$beneficiary_nmid' UNION SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.id = '$beneficiary_nmid'";
        $empRes = mysqli_query($con, $sqlEmp);
        $employee_code = ($e = mysqli_fetch_object($empRes)) && !empty($e->employee_id) ? $e->employee_id : 'NA';
    } else if ($lnkwith == 'prj_supplier')  $employee_code = 'ErpSup_' . $beneficiary_nmid;
    else if ($lnkwith == 'prj_vendor')      $employee_code = 'ErpVen_' . $beneficiary_nmid;
    else if ($lnkwith == 'prj_transport')   $employee_code = 'ErpTra_' . $beneficiary_nmid;
    else if ($lnkwith == 'fin_customers')   $employee_code = 'ERPCUS_' . $beneficiary_nmid;
    else if ($lnkwith == 'prj_creditor')    $employee_code = 'ErpOth_' . $beneficiary_nmid;
    else                                    $employee_code = "Not Available";

    $gt = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
    $ft = mysqli_fetch_object($gt);
    $benificiary_name = $ft->$col_nm ?? 'Not Available';

    $code = '';
    if ($fetch->accunt_type == 'Domestic')      $code = $fetch->domtic_ifsc ?? '';
    if ($fetch->accunt_type == 'International') $code = $fetch->swift_code ?? '';

    $benecode_BatchIndsnd = '';
    $tc = mysqli_query($con, "SHOW TABLES LIKE 'fin_beneficiary_bencode_details'");
    if ($tc && mysqli_num_rows($tc) > 0) {
        $bg = mysqli_query($con, "SELECT `id`,`bene_req_id` FROM `fin_beneficiary_bencode_details` WHERE `bene_req_id`='$id'");
        if ($bg && mysqli_num_rows($bg) == 0 && $apvl_status == '1') {
            $benecode_BatchIndsnd = '<a class="btn btn-info mr-1" onclick="generateBene_batchindusind(\'' . $beneficiary_nmid . '\', \'' . $account_no . '\', \'' . $code . '\', \'' . $banknm . '\', \'' . $subtype . '\', \'' . $id . '\')" style="cursor:pointer; font-size:12px">Generate (IndusInd Batch)</a>';
        }
    }
    if (empty($fetch->benecode)) {
        if ($sessionid == '520') {
            $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\'' . $account_no . '\', \'' . $code . '\', \'' . $banknm . '\', \'' . $beneficiary_nmid . '\', \'' . $subtype . '\')" style="cursor:pointer; font-size:12px">Generate</a>' . $benecode_BatchIndsnd;
        } else $benecode = "Not Available";
    } else {
        $benecode = $fetch->benecode;
        if ($sessionid == '520') $benecode .= ' ' . $benecode_BatchIndsnd;
    }

    if ($apvl_status == 0 || $apvl_status == 2) {
        $data = payliststatuswith(
            $con,
            $menuid,
            $stage_no,
            $apvl_status,
            $fetch->prj_id ?? '',
            $fetch->subprj_id ?? '',
            $deptid,
            '',
            $created_by,
            $histrytable,
            $refidcol,
            $approvercol,
            $history_statuscol,
            'id',
            $id,
            $stagenocol,
            $fetch->org_id ?? '',
            $group_id_nm,
            $group_id,
            $maintable,
            $mainstatus,
            $mainstage
        );
        $color = 'color:Orange';
    } else {
        $data = statuswithother($con, $histrytable, $refidcol, $id, $apvl_status, $approvercol);
        if ($apvl_status == 1) $color = 'color:Green';
        if ($apvl_status == 3) $color = 'color:blue';
        if ($apvl_status == 4) $color = 'color:#a74402';
        if ($apvl_status == 5) $color = 'color:#0f5132';
        if ($apvl_status == 6) $color = 'color:red';
    }

    if ($apvl_status == '0') {
        $stat = 'Request Raised';
        $color = 'color:Orange';
    } else {
        $stat = getstatus($con, $histrytable, $refidcol, $id, 'remarks', $history_statuscol);
        if ($apvl_status == 1) $color = 'color:Green';
        if ($apvl_status == 2) $color = 'color:Orange';
        if ($apvl_status == 3) $color = 'color:blue';
        if ($apvl_status == 4) $color = 'color:#a74402';
        if ($apvl_status == 5) $color = 'color:#0f5132';
        if ($apvl_status == 6) $color = 'color:red';
    }

$rechhtml = '';
$edithtml = '';

if (
    ($apvl_status == '3' && $created_by == $sessionid)
    ||
    (
        $pageName === 'my_beneficiary_accountlist'
        && ($apvl_status == '0' || $apvl_status == '3')
        && ($created_by == $sessionid || in_array($sessionid, ['520', '20', '87']))
    )
) {
    $edithtml = '<a href="addbeneficiary_accunt.php?id=' . $id . '&menuid=' . $menuid . '" class="text-decoration-none">
        <button type="button" class="btn btn-warning btn-xs mb-1 mr-1">
            <i class="fa fa-edit"></i> Edit
        </button>
    </a>';
}

    $action_html = '<a href="view_beneficiary_accunt.php?id=' . $id . '&menu_id=' . $menuid . '" class="text-decoration-none" target="_blank">
    <button type="button" class="btn btn-primary btn-xs mb-1 mr-1">
        <i class="fa fa-eye"></i> View
    </button>
</a>';

    $all_action = $action_html . $edithtml;

    $active_status = '';
    if ($lnkwith == 'mstr_emp') {
        $g1 = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$beneficiary_nmid' AND status='0'");
        $g2 = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$beneficiary_nmid'");
        $rr = mysqli_fetch_object($g2);
        $empIds = $rr->id ?? 0;
        $sqlEmp1 = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name, d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '$empIds' UNION SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '$empIds'";
        $eR = mysqli_query($con, $sqlEmp1);
        $eD = mysqli_fetch_object($eR);
        if (mysqli_num_rows($eR)) {
            $mstr_emp = "(" . (!empty($eD->dept_name) ? $eD->dept_name : 'NA') . ", " . (!empty($eD->desig) ? $eD->desig : 'NA') . ", " . (!empty($eD->employee_id) ? $eD->employee_id : 'NA') . ")";
        } else $mstr_emp = "(Not Available)";
        $active_status = (mysqli_num_rows($g1) > 0) ? $mstr_emp . '(Resigned)' : $mstr_emp . '(Active)';
    }

    return [
        'benificiary_name'  => $benificiary_name,
        'employee_code'     => $employee_code,
        'subtype_name'      => $subtype_name,
        'vendor_type'       => $vendor_type,
        'account_type'      => $account_type,
        'account_no'        => $account_no,
        'banknm'            => $banknm,
        'code'              => $code,
        'branchnam'         => $branchnam,
        'benecode'          => $benecode,
        'check_from'        => $check_from,
        'apistatus'         => $apistatus,
        'import_type'       => $import_type,
        'beneficiary_un_id' => $beneficiary_un_id,
        'import_id'         => $fetch->import_id,
        'created_by_nm'     => $created_by_nm,       // NEW
        'created_on_fmt'    => $created_on_fmt,      // NEW
        'stat'              => $stat,
        'data'              => $data,
        'color'             => $color,
        'all_action'        => $all_action,
        'rechhtml'          => $rechhtml,
        'active_status'     => $active_status,
        'color_data'        => $color_data,
    ];
}
