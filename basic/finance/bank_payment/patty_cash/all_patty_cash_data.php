<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('get_head.php');
include_once('fetch_payee_name.php');

// require_once('../function.php');
global $con;
function breakWords($text, $limit = 2)
{
    $words = explode(' ', $text);
    return implode('<br>', array_map(function ($chunk) {
        return implode(' ', $chunk);
    }, array_chunk($words, $limit)));
}
function getHeadName($con, $head_id)
{
    if (empty($head_id)) {
        return '';
    }
    $query = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id='$head_id' LIMIT 1");
    if ($row = mysqli_fetch_assoc($query)) {
        return $row['subtypenm'];
    }
    return '';
}
function getpartynmFromotherhead($con, $othrhead, $particular)
{

    // Step 1: Fetch the lnkwith and col_nm
    $subtype_query = mysqli_query($con, "
        SELECT lnkwith, col_nm
        FROM fin_grouping_subtype
        WHERE id = '$othrhead'
    ");

    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Subtype not found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm = $subtype->col_nm;

    // Step 2: Special case: fin_gst_slab
    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "
            SELECT id, `$col_nm`
            FROM `$lnkwith`
            WHERE status = '1' AND id = '$particular'
        ");

        if ($row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm]);
        } else {
            return 'No record found in fin_gst_slab';
        }
    }

    // Step 3: Special case: mstr_emp
    if ($lnkwith === 'mstr_emp') {
        return getemployeedetails($con, $particular); // Assuming it returns a string
    }

    // Step 4: Find PAN, TAN, and TIN columns
    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $columns = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
    while ($col = mysqli_fetch_assoc($columns)) {
        $colname = strtolower($col['Field']);
        if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) {
            $pan_col = $col['Field'];
        }
        if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) {
            $tan_col = $col['Field'];
        }
        if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) {
            $tin_col = $col['Field'];
        }
    }

    if (!$pan_col || !$tan_col) {
        return 'PAN/TAN columns not found in the linked table';
    }

    // Optional filtering by group_subtype
    $where = "";
    $ids_query = mysqli_query($con, "
        SELECT id
        FROM fin_grouping_subtype
        WHERE col_nm LIKE '%$col_nm%'
    ");
    $ids = [];
    while ($id_row = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $id_row['id'];
    }
    if (!empty($ids) && in_array($othrhead, $ids)) {
        $where = "AND group_subtype = '$othrhead'";
    }

    // Step 5: Final query to fetch party data
    $query = mysqli_query($con, "
        SELECT id, `$col_nm` AS name, `$pan_col` AS pan, `$tan_col` AS tan,
               `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt
        FROM `$lnkwith`
        WHERE status = '1' AND id = '$particular' $where
    ");

    if ($row = mysqli_fetch_assoc($query)) {
        $state = '';
        $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
        $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
        if ($state_row = mysqli_fetch_object($state_query)) {
            $state = $state_row->sname;
        }
        return $row['name'] . " (" . $row['pan'] . ", " . $row['tin'] . ", " . $state . ", " . $row['bilphone'] . ", " . $row['dprtmnt'] . ")";
    } else {
        return 'Party not found';
    }
}
function getBeneficiaryAccWithDetails($con, $beneficiaryId, $subtype = '')
{
    $beneficiaryId = mysqli_real_escape_string($con, $beneficiaryId);

    $q = mysqli_query($con, "SELECT x.`account_no`, x.`accunt_type`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtype) AND `beneficiary_nm` = '" . $beneficiaryId . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");

    $benedeatils = mysqli_fetch_object($q);
    return $benedeatils;
}

if (session_id() === '') {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'] ?? '';
$limit     = isset($_POST['limit']) ? max(1, (int) $_POST['limit']) : 10;
$page      = 1;
$start     = 0;

if (isset($_POST['page']) && (int) $_POST['page'] > 0) {
    $page  = (int) $_POST['page'];
    $start = ($page - 1) * $limit;
} elseif (isset($_SESSION['pgNum'])) {
    if (isset($_POST['start']) && (int) $_POST['start'] === 0) {
        $start = 0;
    } else {
        $page  = max(1, (int) $_SESSION['pgNum']);
        $start = ($page - 1) * $limit;
    }
}

$response = array();
$query    = $_POST['query'];
$pageName = $_POST['pageName'];
$pg_type  = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

//error_log("Received pg_type: " . $pg_type);

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

// Build the petty-cash payment table.
if ($pageName == "all_bank") {
    $url = "finance/bank_payment/patty_cash/patty_cash_payment.php?lo_type=all";
    $menuid = getMenuById($con, $url);
    $dataArr = [];
    if ($total_data > 0) {
        $i = $start + 1;
        try {

            while ($fetch = mysqli_fetch_object($statement)) {

                $beneObj = getBeneficiaryAccWithDetails($con, $fetch->payment_creditor, $fetch->head);
                $dataArr[] = $fetch; // For debuging purpose

                $bankName = $beneObj->banknm ? $beneObj->banknm : 'Not Available';
                $bankBranch = $beneObj->branchnam ? $beneObj->branchnam : 'Not Available';
                $ifscCode = $beneObj->domtic_ifsc ? $beneObj->domtic_ifsc : 'Not Available';
                $accountType = $beneObj->accunt_type ? $beneObj->accunt_type : 'N/A';

                // $benedeatils = $beneObj ? ($beneObj->account_no . ' (' . $beneObj->banknm . ')') : 'Not Available';

                $payment_request_for = ($fetch->payment_request_for == '1') ? 'Petty_Cash' : 'NA'; // Petty_Cash will be used for production 
                $bank_branch         = $fetch->bank_branch ?: 'NA';
                $organisation        = $fetch->organisation  ?: 'NA';
                $pname               = $fetch->pname  ?: 'NA';
                $spname              = $fetch->spname  ?: 'NA';
                $head                = $fetch->head  ?: 'NA';
                $patty_acc_number    = $fetch->patty_acc_number  ?: 'NA';
                $patty_operator      = $fetch->patty_operator ?: 'NA';
                $patty_maxlimit      = $fetch->patty_maxlimit ?: 'NA';
                $req_amount          = $fetch->req_amount  ?: 'NA';
                $unique_id           = $fetch->unique_id  ?: 'NA';

                if ($fetch->payment_type == 1) {
                    $pay_type = 'Normal';
                } elseif ($fetch->payment_type == 2) {
                    $pay_type = 'Urgent';
                } else {
                    $pay_type = 'NA';
                }
                $createdby        = getAllemployeedetails($con, $fetch->created_by);
                $createdby        = !empty($createdby) ? $createdby : 'Not Available';
                $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
                $head             =  getHeadName($con, $fetch->head);

                ////////////////////////////////////////////////////////////////
                $sessionid       = $_SESSION['ERP_SESS_ID'];
                $stat            = $fetch->patty_pay_appr_status;
                $stage_no        = $fetch->patty_pay_stageno;
                $creationDate    = $fetch->created_on;
                $datefomat       = getdateformat($con); //D-M-Y
                $formattedDate   = date($datefomat, strtotime($creationDate));
                $table           = "fin_patty_cash_request_approval";
                $fieldname       = "patty_pay_id";
                $refid           = $fetch->patty_pay_id;
                $refcolmn        = "appr_status";
                $getfield        = "stage_remark";
                $empid           = $fetch->created_by;
                $deptid          = getdeptid($con, $empid);
                $stage_nm        = "stage_no";
                $statuscol       = "appr_status";
                $project_id      = $fetch->prj_id;
                $subproj_id      = $fetch->subprj_id;
                $request_amount  = $fetch->req_amount;
                $hstg_nm         = "stage_no";
                $dtlsapprovercol = "act_prsn";
                $organization_id = $fetch->org_id;
                $maintable       = 'fin_patty_cash_request';
                $maintbl_status  = 'patty_pay_appr_status';
                $maintbl_stage   = 'patty_pay_stageno';

                $group_id_nm = "group_id";
                $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";

                $group_id = getDbResult($con, $group_id_nm, $table, $where);
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);

                if ($stat == 1) {
                    $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_pay_approve_by'"));
                    $data = "Approved By $upfetch->fullname";
                } else {
                    $data = ($stat == 0 || $stat == 2)
                        ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                        : statuswithother($con, 'fin_patty_cash_request_approval', 'patty_pay_id', $fetch->patty_pay_id, $stat, 'act_prsn', 'appr_status');
                }

                $org_formatted    = breakWords($organisation, 2);
                $pname_formatted  = breakWords($pname, 3);
                $spname_formatted = breakWords($spname, 3);
                $head_formatted   = breakWords($head, 2);

                $output .= '<tr>
                            <td class="text-center">' . $i++ . '</td>
                            <td class="text-center">' . $formattedDate . '</td>
                            <td class="text-center"><b>' . $unique_id . '</b></td>
                            <td class="text-center">' . $payment_request_for . '</td>
                            <td class="text-center">' . $pay_type . '</td>
                            <td class="text-center">' . $org_formatted . '</td>
                            <td class="text-center">' . $pname_formatted . '</td>
                            <td class="text-center">' . $spname_formatted . '</td>
                            <td class="text-center">' . $head_formatted . '</td>
                            <td class="text-center">' . $fetch->Creditor_name . '</td>
                            <td class="text-center textblue">' . $patty_acc_number . '</td>
                            <td class="text-center textblue">' . $req_amount . '</td>
                            <td class="text-center textblue">' . $bankName . '</td>
                            <td class="text-center textblue">' . $bankBranch . '</td>
                            <td class="text-center textblue">' . $ifscCode . '<br> (' . $accountType . ')' . '</td>';

                $output .= '<td nowrap style="vertical-align: middle;">';
                $output .= '<a class="btn btn-primary mr-1" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction(\'' . $fetch->patty_pay_id . '\', \'' . $payment_request_for . '\', \'online\',\'\',\'' . htmlspecialchars($unique_id) . '\')" style="cursor:pointer; font-size:12px">Pay Now</a>';

                $output .= '</td></tr>';
            }
        } catch (\Throwable $th) {
            $output .= '<tr><td colspan="15" class="text-center">' . $th->getMessage() . '</td></tr>';
        }
    } else {
        $output .= '<tr><td colspan="15" class="text-center">No record found</td></tr>';
    }
}

// echo json_encode($dataArr);
// exit;
// End petty-cash payment table.

$end = min($start + $limit, $total_data);
$string = "Showing " . ($total_data > 0 ? ($start + 1) : 0) . " to $end of $total_data entries";

$output1 = '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . htmlspecialchars($string) . '</div>';
$output1 .= '<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">';
$output1 .= '<div class="pagination-container">';
$output1 .= '<nav>';
$output1 .= '<ul class="pagination">';

$total_links = ceil($total_data / $limit);
$page_array = [];
$page_link = $previous_link = $next_link = '';

if ($total_links > 4) {
    if ($page < 5) {
        for ($count = 1; $count <= 5; $count++)
            $page_array[] = $count;
        $page_array[] = '...';
        $page_array[] = $total_links;
    } elseif ($page > $total_links - 4) {
        $page_array[] = 1;
        $page_array[] = '...';
        for ($count = $total_links - 4; $count <= $total_links; $count++)
            $page_array[] = $count;
    } else {
        $page_array[] = 1;
        $page_array[] = '...';
        for ($count = $page - 1; $count <= $page + 1; $count++)
            $page_array[] = $count;
        $page_array[] = '...';
        $page_array[] = $total_links;
    }
} else {
    for ($count = 1; $count <= $total_links; $count++)
        $page_array[] = $count;
}

foreach ($page_array as $p) {
    if ($page == $p) {
        $page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $p . ' <span class="sr-only">(current)</span></a></li>';
        $prev_id = $p - 1;
        $next_id = $p + 1;
        $previous_link = ($prev_id > 0) ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $prev_id . ')">Previous</a></li>' : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
        $next_link = ($next_id > $total_links) ? '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>' : '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
    } elseif ($p === '...') {
        $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
    } else {
        $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
    }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '
            </ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);
exit;
