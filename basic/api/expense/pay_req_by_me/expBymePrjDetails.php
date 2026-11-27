<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'code' => 405, 'message' => 'Method Not Allowed. Use POST.']);
    exit();
}

$configPath = '../../../config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'code' => 500, 'message' => 'Server configuration file missing.']);
    exit();
}
include_once $configPath;
include_once '../../../approvalmatrixfunction.php';
include_once '../../../finance/dbFunctions.php';

$db = new Dbfunctions($con);

$rawInput = file_get_contents("php://input");
$jsonData = json_decode($rawInput, true);
$input    = array_merge($_POST, is_array($jsonData) ? $jsonData : []);

function sendSuccess($data, string $message = 'OK'): void
{
    http_response_code(200);
    echo json_encode(['status' => 'success', 'code' => 200, 'message' => $message, 'data' => $data]);
    exit();
}
function sendBadRequest(string $message): void
{
    http_response_code(400);
    echo json_encode(['status' => 'error', 'code' => 400, 'message' => $message]);
    exit();
}
function sendNotFound(string $message = 'Resource not found.'): void
{
    http_response_code(404);
    echo json_encode(['status' => 'error', 'code' => 404, 'message' => $message]);
    exit();
}
function sendServerError(string $message = 'Internal server error.', string $debug = ''): void
{
    http_response_code(500);
    $body = ['status' => 'error', 'code' => 500, 'message' => $message];
    if ($debug !== '') $body['debug'] = $debug;
    echo json_encode($body);
    exit();
}

function dbScalar($con, string $col, string $table, string $where): string
{
    $q = mysqli_query($con, "SELECT `$col` FROM `$table` WHERE $where LIMIT 1");
    if ($q && $row = mysqli_fetch_row($q)) return (string)$row[0];
    return '';
}

function fmtINR(float $amount): string
{
    $formatted = number_format($amount, 2, '.', '');
    [$whole, $dec] = explode('.', $formatted);
    $last3     = substr($whole, -3);
    $remaining = substr($whole, 0, -3);
    if ($remaining !== '') {
        $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
        $whole     = $remaining . ',' . $last3;
    } else {
        $whole = $last3;
    }
    return '₹ ' . $whole . '.' . $dec;
}

// ══════════════════════════════════════════════════════════════════════════
// computeProjectReportValue
// Shared core used by both 'getProjectReportValueNew' and 'sprjDRCRDtlsview'
// so the DR/CR figures are always derived live from the DB rather than from
// values the frontend posts back.
// ══════════════════════════════════════════════════════════════════════════
function computeProjectReportValue($con, string $p_id, string $pageType, array $input): array
{
    $cutoff = '2024-01-01';

    // Build per-type edit-mode exclusions
    $excV = $excS = $excO = $excT = $excE = $excChq = $excBD = '';
    if ($pageType !== '') {
        $eid = mysqli_real_escape_string($con, $pageType);
        $rt  = $input['requestType'] ?? '';
        if ($rt === 'Vendor')          $excV   = " AND x.pay_request_id != '$eid' ";
        if ($rt === 'Supplier')        $excS   = " AND x.pay_request_id != '$eid' ";
        if ($rt === 'Others')          $excO   = " AND x.pay_request_id != '$eid' ";
        if ($rt === 'Transporter')     $excT   = " AND x.pay_request_id != '$eid' ";
        if ($rt === 'Expense')         $excE   = " AND id != '$eid' ";
        if ($rt === 'Cheque')          $excChq = " AND id != '$eid' ";
        if ($rt === 'Bill_Discounting') $excBD  = " AND x.id != '$eid' ";
    }

    // ── Project Valuation ─────────────────────────────────────────
    $qv = mysqli_query(
        $con,
        "SELECT SUM(project_value) AS totProjectValue
         FROM `prj_valuation`
         WHERE `project_id` = '$p_id' AND `approve_status` = 1"
    );
    $project_value = ($rv = mysqli_fetch_object($qv)) ? (float)$rv->totProjectValue : 0.0;

    // ── Credit Limit ──────────────────────────────────────────────
    $qcr = mysqli_query(
        $con,
        "SELECT `id`, `credit_amount`, `credit_type`
         FROM `project_cr_limit`
         WHERE `status` = 1
           AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE()
           AND `project_id` = '$p_id'
         ORDER BY `created_dt` DESC LIMIT 1"
    );
    $credit_amount = 0.0;
    $credit_type = '';
    $CrLimitID = 0;
    if ($qcr && $rc = mysqli_fetch_object($qcr)) {
        $credit_amount = (float)$rc->credit_amount;
        $credit_type   = $rc->credit_type;
        $CrLimitID     = (int)$rc->id;
    }
    if ($project_value > 0 && $credit_type === '3') $credit_amount = 0.0;
    
    // ── Project Name ──────────────────────────────────────────────
    $project_name = dbScalar($con, 'pname', 'prj_project', "id='$p_id'");

    // ── Collection Amount ─────────────────────────────────────────
    $totalCollAmt = 0.0;
    $qcoll = mysqli_query(
        $con,
        "SELECT x.id AS payEntryId, y.collection_approve, z.transac_amt
         FROM fin_payment_entry x
         INNER JOIN fin_payment_entry_collection y ON x.id = y.payent_id
         INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id
         WHERE x.pay_approval_stat = '2' AND y.prj_id = '$p_id'"
    );
    if ($qcoll) {
        while ($rc = mysqli_fetch_assoc($qcoll)) {
            if ($rc['collection_approve'] != '7') {
                $totalCollAmt += (float)$rc['transac_amt'];
            } else {
                $qsub = mysqli_query(
                    $con,
                    "SELECT x.cash_rcv, x.deduction
                     FROM coll_collection x
                     INNER JOIN fin_payment_entry y ON x.payment_id = y.id
                     WHERE y.id = '{$rc['payEntryId']}'
                       AND y.pay_approval_stat = '2'
                       AND x.collection_approve = '7'"
                );
                if ($qsub) {
                    while ($rs = mysqli_fetch_assoc($qsub)) {
                        $totalCollAmt += (float)$rs['cash_rcv'] + (float)$rs['deduction'];
                    }
                }
            }
        }
    }

    // ── Response structure ────────────────────────────────────────
    $response = [
        'totals' => [
            'A_GrandTotalPending'            => 0.0,
            'B_PendingRequests'              => 0.0,
            'C_PendingBankingImport'         => 0.0,
            'D_PendingAssignment'            => 0.0,
            'G_ApprovedAssignment'           => 0.0,
            'H_PendingChequeEntry'           => 0.0,
            'I_ApprovedChequeEntryNotIssued' => 0.0,
            'J_ProjectName'                  => $project_name,
        ],
        'debug_ledger' => [
            'B_PendingRequests_Details'      => [],
            'C_PendingBankingImport_Details' => [],
            'D_PendingAssignment_Details'    => [],
            'E_PendingChequeEntry_Details'   => [],
        ],
        'ProjectDtls' => [
            'project_value' => $project_value,
            'credit_amount' => $credit_amount,
            'CrLimitID'     => $CrLimitID,
            'credit_type'   => $credit_type,
            'totalCollAmt'  => $totalCollAmt,
        ],
    ];

    // ── Standard request types ────────────────────────────────────
    $standardTypes = [
        ['Vendor',      'fin_payment_request_vendor',      'y.prjnm',    'x.payreq_amt', $excV],
        ['Others',      'fin_payment_request_others',      'y.prjid',    'x.payreq_amt', $excO],
        ['Transporter', 'fin_payment_request_transporter', 'y.prjid',    'x.payreq_amt', $excT],
        ['Supplier',    'fin_payment_request_supplier',    'y.prjctnm',  'x.payreq_amt', $excS],
        ['Rent',        'fin_payment_request_rent_details', 'y.p_id',     'y.rate',        ''],
    ];
    foreach ($standardTypes as [$sname, $jtable, $pcol, $acol, $exc]) {
        $response['debug_ledger']['B_PendingRequests_Details'][$sname]      = [];
        $response['debug_ledger']['C_PendingBankingImport_Details'][$sname] = [];

        $sql = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status,
                       $acol AS request_amount
                FROM fin_all_pay_request x
                INNER JOIN $jtable y ON y.payreq_id = x.pay_request_id
                WHERE x.request_for = '$sname'
                  AND x.payreq_status != '6'
                  $exc
                  AND $pcol = '$p_id'";
        $qr = mysqli_query($con, $sql);
        if ($qr) {
            while ($row = mysqli_fetch_object($qr)) {
                $amt  = (float)$row->request_amount;
                $stat = $row->payreq_status;
                $log  = [
                    'pay_request_id' => $row->pay_request_id,
                    'pr_num'         => $row->pr_num,
                    'amount'         => $amt,
                    'date'           => $row->payreq_dt,
                    'status_code'    => $stat,
                ];
                if ($stat != '1') {
                    $response['totals']['B_PendingRequests'] += $amt;
                    $response['debug_ledger']['B_PendingRequests_Details'][$sname][] = $log;
                } elseif ($row->payreq_dt > $cutoff) {
                    $response['debug_ledger']['C_PendingBankingImport_Details'][$sname][] = $log;
                }
            }
        }
    }

    // ── Expense ───────────────────────────────────────────────────
    $response['debug_ledger']['B_PendingRequests_Details']['Expense']      = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'] = [];
    $qe = mysqli_query(
        $con,
        "SELECT id, req_no, created_on, is_approve_show, total_amount
         FROM exp_payment_request
         WHERE project_id = '$p_id' AND is_approve_show != '6' $excE"
    );
    if ($qe) {
        while ($row = mysqli_fetch_object($qe)) {
            $amt  = (float)$row->total_amount;
            $stat = $row->is_approve_show;
            $log  = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->req_no,
                'amount' => $amt,
                'date' => $row->created_on,
                'status_code' => $stat
            ];
            if ($stat != '1') {
                $response['totals']['B_PendingRequests'] += $amt;
                $response['debug_ledger']['B_PendingRequests_Details']['Expense'][] = $log;
            } elseif ($row->created_on > $cutoff) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'][] = $log;
            }
        }
    }

    // ── LC Discounting ────────────────────────────────────────────
    $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting']      = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'] = [];
    $qlc = mysqli_query(
        $con,
        "SELECT id, lcd_uniqueId, created_dt, aproval_status, totl_amt_discunt
         FROM fin_lc_discunt
         WHERE prj_id = '$p_id' AND aproval_status != '6'"
    );
    if ($qlc) {
        while ($row = mysqli_fetch_object($qlc)) {
            $amt  = (float)$row->totl_amt_discunt;
            $stat = $row->aproval_status;
            $log  = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->lcd_uniqueId,
                'amount' => $amt,
                'date' => $row->created_dt,
                'status_code' => $stat
            ];
            if ($stat != '1') {
                $response['totals']['B_PendingRequests'] += $amt;
                $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting'][] = $log;
            } elseif ($stat == '1' && $row->lcd_uniqueId != '' && $row->created_dt > $cutoff) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'][] = $log;
            }
        }
    }

    // ── Cheque Issue Entries ──────────────────────────────────────
    $response['debug_ledger']['B_PendingRequests_Details']['Cheque']      = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'] = [];
    $qchq = mysqli_query(
        $con,
        "SELECT x.id, x.chqno, x.reqno, x.chq_request_number, x.created_on, x.approvestatus, x.amount
         FROM chqissueentry x
         INNER JOIN chq_rqentry z ON x.reqno = z.id
         WHERE x.prj_id = '$p_id'
           AND x.approvestatus != '6'
           AND COALESCE(x.chq_cncl_rtrn_typeReq,'0') != '1'"
    );
    if ($qchq) {
        while ($row = mysqli_fetch_object($qchq)) {
            $amt  = (float)$row->amount;
            $stat = $row->approvestatus;
            $log  = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->chq_request_number,
                'amount' => $amt,
                'date' => $row->created_on,
                'status_code' => $stat
            ];
            if ($stat != '1') {
                $response['totals']['B_PendingRequests'] += $amt;
                $response['debug_ledger']['B_PendingRequests_Details']['Cheque'][] = $log;
            } elseif ($stat == '1' && $row->id != '' && $row->created_on > $cutoff) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'][] = $log;
            }
        }
    }

    // ── Cheque Request Entries (Pending approval) ─────────────────
    $response['debug_ledger']['E_PendingChequeEntry_Details']['ChequeEntry'] = [];
    $qcrq = mysqli_query(
        $con,
        "SELECT `id` AS chqReqId, `amount` AS chqReqAmount, `chquniqnm`, `aprvl_status`, `created_on`
         FROM `chq_rqentry`
         WHERE `prjct` = '$p_id' AND `aprvl_status` NOT IN ('6','1') $excChq"
    );
    if (mysqli_num_rows($qcrq) > 0) {
        while ($row = mysqli_fetch_object($qcrq)) {
            $amt = (float)$row->chqReqAmount;
            if ($row->aprvl_status != '1') {
                $response['totals']['H_PendingChequeEntry'] += $amt;
                $response['debug_ledger']['E_PendingChequeEntry_Details']['ChequeEntry'][] = [
                    'pay_request_id' => $row->chqReqId,
                    'pr_num'         => $row->chquniqnm,
                    'amount'         => $amt,
                    'date'           => $row->created_on,
                    'status_code'    => $row->aprvl_status,
                ];
            }
        }
    }

    // ── Approved cheque requests not yet fully issued ──────────────
    $qcrq1 = mysqli_query(
        $con,
        "SELECT r.id, r.amount,
                SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq,'0') != '1' THEN 1 ELSE 0 END) AS cntNot6,
                SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6,
                COALESCE(SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq,'0') != '1' THEN c.amount ELSE 0 END),0) AS issuedAmount
         FROM chq_rqentry r
         LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$p_id'
         WHERE r.prjct = '$p_id' AND r.aprvl_status = '1'
         GROUP BY r.id"
    );
    $requestPending = 0.0;
    while ($row = mysqli_fetch_object($qcrq1)) {
        if ($row->cntNot6 == 0 && $row->cnt6 == 0) {
            $requestPending += $row->amount;
            continue;
        }
        if ($row->cntNot6 > 0) {
            $rem = $row->amount - $row->issuedAmount;
            if ($rem > 0) $requestPending += $rem;
            continue;
        }
        $requestPending += $row->amount;
    }
    $response['totals']['I_ApprovedChequeEntryNotIssued'] = $requestPending;

    // ── Bill Discounting ──────────────────────────────────────────
    $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting']      = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'] = [];
    $qbd = mysqli_query(
        $con,
        "SELECT x.id, x.discount_req_no, x.finacer_id, x.prj_id, x.request_amount, x.status, x.created_on
         FROM fin_rxil_discounting x
         WHERE x.prj_id = '$p_id' AND x.status != '6' $excBD"
    );
    if ($qbd) {
        while ($row = mysqli_fetch_object($qbd)) {
            $amt  = (float)$row->request_amount;
            $stat = $row->status;
            $log  = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->discount_req_no,
                'amount' => $amt,
                'date' => $row->created_on,
                'status_code' => $stat
            ];
            if ($stat != '1') {
                $response['totals']['B_PendingRequests'] += $amt;
                $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting'][] = $log;
            } elseif ($stat == '1' && $row->discount_req_no != '' && $row->created_on > $cutoff) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'][] = $log;
            }
        }
    }

    // ── Assignments ───────────────────────────────────────────────
    $assignTypes = [
        ['Vendor',          'Vendor',          'fin_payment_entry_vendor',      'prjct_name'],
        ['Others',          'Others',          'fin_payment_entry_others',       'prj_name'],
        ['Transporter',     'Transporter',     'fin_payment_entry_transporter',  'prjctnm'],
        ['Supplier',        'Supplier',        'fin_payment_entry_supplier',     'prj_name'],
        ['Rent',            'Rent',            'fin_payment_entry_rent',         'prjct'],
        ['Expense',         'Expense',         'fin_payment_entry_expense',      'prjct'],
        ['LC_Processing',   'LC_Discounting',  'fin_payment_entry_lc',           'prj_id'],
        ['Cheque',          'Cheque',          'fin_payment_entry_chq',          'prj_id'],
        ['Bill_Discounting', 'Bill_Discounting', 'fin_payment_entry_rxil',        'prj_id'],
    ];
    foreach ($assignTypes as [$trnscto, $ledgerKey, $jtable, $pcol]) {
        $response['debug_ledger']['D_PendingAssignment_Details'][$ledgerKey] = [];

        $chqSelect = ($trnscto === 'Cheque') ? 'y.chqno AS chq_ref_id,' : '';
        $sql = "SELECT x.id AS entry_id, x.preqnum,
                       $chqSelect
                       x.pay_approval_stat, z.transac_amt, z.transac_dt,
                       y.pay_rqst_id
                FROM fin_payment_entry x
                INNER JOIN $jtable y ON y.payent_id = x.id
                INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id
                WHERE x.trnsc_type = 'Debit'
                  AND x.trnscto = '$trnscto'
                  AND x.pay_approval_stat NOT IN ('3','6','4')
                  AND y.$pcol = '$p_id'";
        $qa = mysqli_query($con, $sql);
        if ($qa) {
            while ($row = mysqli_fetch_array($qa)) {
                $stat     = $row['pay_approval_stat'];
                $amt      = (float)$row['transac_amt'];
                $preqnum  = $row['preqnum'];
                $payReqId = isset($row['pay_rqst_id']) ? $row['pay_rqst_id'] : '';
                $chqRef   = isset($row['chq_ref_id'])  ? $row['chq_ref_id']  : '';

                if ($stat == '0' || $stat == '1') {
                    $response['totals']['D_PendingAssignment'] += $amt;
                    $response['debug_ledger']['D_PendingAssignment_Details'][$ledgerKey][] = [
                        'entry_id' => $row['entry_id'],
                        'preqnum'  => $preqnum,
                        'amount'   => $amt,
                        'date'     => $row['transac_dt'],
                        'status'   => 'Pending Assignment',
                    ];
                }
                if ($stat == '2') $response['totals']['G_ApprovedAssignment'] += $amt;

                // Cross-reference C ledger
                if (isset($response['debug_ledger']['C_PendingBankingImport_Details'][$ledgerKey])) {
                    foreach ($response['debug_ledger']['C_PendingBankingImport_Details'][$ledgerKey] as $k => $pr) {
                        $match = false;
                        if ($trnscto === 'Cheque') {
                            $match = !empty($chqRef) && $pr['pay_request_id'] == $chqRef;
                        } else {
                            $match = (!empty($preqnum)  && $pr['pr_num']         == $preqnum)
                                || (!empty($payReqId) && $pr['pay_request_id'] == $payReqId);
                        }
                        if ($match) unset($response['debug_ledger']['C_PendingBankingImport_Details'][$ledgerKey][$k]);
                    }
                    $response['debug_ledger']['C_PendingBankingImport_Details'][$ledgerKey] =
                        array_values($response['debug_ledger']['C_PendingBankingImport_Details'][$ledgerKey]);
                }
            }
        }
    }

    // ── Final totals ──────────────────────────────────────────────
    foreach ($response['debug_ledger']['C_PendingBankingImport_Details'] as $rows) {
        foreach ($rows as $r) $response['totals']['C_PendingBankingImport'] += $r['amount'];
    }
    $response['totals']['A_GrandTotalPending'] =
        $response['totals']['B_PendingRequests'] +
        $response['totals']['H_PendingChequeEntry'] +
        $response['totals']['I_ApprovedChequeEntryNotIssued'] +
        $response['totals']['C_PendingBankingImport'] +
        $response['totals']['D_PendingAssignment'];

    $G           = (float)$response['totals']['G_ApprovedAssignment'];
    $A           = (float)$response['totals']['A_GrandTotalPending'];
    $drcr        = $totalCollAmt - $G;
    $overAll     = ($drcr - $A) + $credit_amount;

    if ($overAll > 0) {
        $maxLimit = 0.0;
        if ($project_value > 0)               $maxLimit = $project_value;
        elseif ($project_value == 0 && $credit_type === '3') $maxLimit = $credit_amount;
        if ($maxLimit > 0 && $overAll > $maxLimit) $overAll = $maxLimit;
    }

    $response['totals']['sprjWiseDRCRBalance']    = $drcr;
    $response['totals']['sprjWiseDRCRBalance_sw'] = abs($drcr) . ($drcr < 0 ? ' Dr' : ($drcr > 0 ? ' Cr' : ''));
    $response['totals']['GrandTotSuprjBalance']   = $overAll;
    $response['totals']['GrandTotSuprjBalance_SW'] = abs($overAll) . ($overAll < 0 ? ' Dr' : ($overAll > 0 ? ' Cr' : ''));

    return $response;
}

$action    = trim($input['action']    ?? '');
$pageType  = trim($input['pageType']  ?? '');

if (empty($action)) sendBadRequest('action is required.');

try {

    switch ($action) {

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: projectCrLimit
        // Returns project-level credit limit + in-process amount
        // ══════════════════════════════════════════════════════════════════════
        case 'projectCrLimit':
            $projectId  = mysqli_real_escape_string($con, $input['projectId'] ?? '');
            $editPageId = mysqli_real_escape_string($con, $pageType);
            if (empty($projectId)) sendBadRequest('Project Id is required.');

            $extraCondition = $editPageId !== ''
                ? " AND b.pay_request_id != '$editPageId' "
                : '';

            // Project Credit Limit Details
            $sql    = mysqli_query(
                $con,
                "SELECT id, Orginal_value, credit_prcnt, form_date, exp_date, stageNo, status, created_by, credit_amount FROM project_cr_limit
                 WHERE project_id = '$projectId' AND status = 1
                   AND CURDATE() BETWEEN form_date AND exp_date
                 ORDER BY exp_date DESC LIMIT 1"
            );

            if (!$sql) {
                sendBadRequest(mysqli_error($con));
            }

            $row = mysqli_fetch_object($sql);

            $pname  = dbScalar($con, 'pname', 'prj_project', "id='$projectId'");

            $creditLimit = $row ? (float)$row->credit_amount : 0;

            //==============================
            // Action History
            //==============================
            $action_history = [];

            if ($row) {

                $qry_history = mysqli_query($con, "SELECT h.status, h.msg, h.remark, h.approve_date, h.appv_ip, e.fullname FROM project_cr_limit_history h LEFT JOIN mstr_emp e ON e.id = h.approve_by WHERE h.ref_id='$row->id'");

                if (!$qry_history) {
                    sendBadRequest(mysqli_error($con));
                }

                while ($history = mysqli_fetch_object($qry_history)) {

                    $action_history[] = [
                        'stts_cd'  => $history->status,
                        'msg'      => !empty($history->msg) ? $history->msg : 'Not Available',
                        'remark'   => !empty($history->remark) ? $history->remark : 'Not Available',
                        'apv_by'   => !empty($history->fullname) ? $history->fullname : 'Not Available',
                        'apv_dt'   => !empty($history->approve_date) ? date(getdateformat($con), strtotime($history->approve_date)) : 'Not Available',
                        'ip_addrs' => !empty($history->appv_ip) ? $history->appv_ip : 'Not Available',
                    ];
                }
            }

            //==============================
            // Response
            //==============================

            sendSuccess([
                'project_name'   => $pname,
                'project_value'  => $row ? (float)$row->Orginal_value : 0,
                'credit_prcnt'   => $row ? (float)$row->credit_prcnt : 0,
                'credit_amount'  => $creditLimit,
                'from_date'      => $row ? date(getdateformat($con), strtotime($row->form_date)) : 'Not Available',
                'to_date'        => $row ? date(getdateformat($con), strtotime($row->exp_date)) : 'Not Available',
                'PrjCrLimit'     => $creditLimit,
                'action_history' => $action_history,
            ]);

            break;

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: Get_Subprojects
        // Returns sub-projects for a given project + project type
        // ══════════════════════════════════════════════════════════════════════
        case 'Get_Subprojects':
            $p_id = mysqli_real_escape_string($con, $input['prjnm'] ?? '');
            if (empty($p_id)) sendBadRequest('prjnm is required.');

            $squery = mysqli_query(
                $con,
                "SELECT id, spname FROM `prj_subproject`
                 WHERE pid = '$p_id' ORDER BY spname ASC"
            );
            $subprojects = [];
            while ($res = mysqli_fetch_object($squery)) {
                $subprojects[] = ['id' => $res->id, 'name' => $res->spname];
            }

            $ptyquery = mysqli_query(
                $con,
                "SELECT ptype FROM `prj_project` WHERE id = '$p_id'"
            );
            $ptype = ($res2 = mysqli_fetch_object($ptyquery)) ? $res2->ptype : '';

            sendSuccess(['subprojects' => $subprojects, 'ptype' => $ptype]);
            break;

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: getProjectReportValueNew
        // Full in-process balance calculation for a project
        // ══════════════════════════════════════════════════════════════════════
        case 'getProjectReportValueNew':
            $p_id = mysqli_real_escape_string($con, $input['p_id'] ?? '');
            if (empty($p_id)) sendBadRequest('p_id is required.');

            $response = computeProjectReportValue($con, $p_id, $pageType, $input);

            sendSuccess($response);
            break;

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: SubPrjCrlView
        // Returns credit limit record + approval history
        // ══════════════════════════════════════════════════════════════════════
        case 'SubPrjCrlView':
            $crLimitId = mysqli_real_escape_string($con, $input['variable1'] ?? '');
            $prjnmId   = mysqli_real_escape_string($con, $input['variable2'] ?? '');
            if (empty($crLimitId)) sendBadRequest('variable1 (CrLimitId) is required.');

            $qcr = mysqli_query($con, "SELECT * FROM `project_cr_limit` WHERE `id` = '$crLimitId'");
            if (!$qcr || mysqli_num_rows($qcr) == 0) sendNotFound('Credit limit record not found.');
            $data = mysqli_fetch_assoc($qcr);
            $data['project_name'] = dbScalar($con, 'pname', 'prj_project', "id={$data['project_id']}");

            $history = [];
            $qh = mysqli_query(
                $con,
                "SELECT * FROM `project_cr_limit_history` WHERE `ref_id` = '$crLimitId'"
            );
            while ($row = mysqli_fetch_assoc($qh)) {
                $row['approved_by_name'] = dbScalar($con, 'fullname', 'mstr_emp', "id={$row['approve_by']}");
                $history[] = $row;
            }

            sendSuccess(['creditLimit' => $data, 'history' => $history]);
            break;

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: sprjDtlsview
        // Returns summary of project-level blocked amounts
        // ══════════════════════════════════════════════════════════════════════
        case 'sprjDtlsview':
            $prjnm = mysqli_real_escape_string($con, $input['variable1'] ?? '');
            if (empty($prjnm)) sendBadRequest('variable1 (project id) is required.');

            $pname = dbScalar($con, 'pname', 'prj_project', "id='$prjnm'");
            sendSuccess([
                'project_name'                   => $pname,
                'H_PendingChequeEntry'           => (float)($input['variable2'] ?? 0),
                'totInprcesAmnt'                 => (float)($input['variable3'] ?? 0),
                'totPenPayreq'                   => (float)($input['variable4'] ?? 0),
                'totPenPayAsign'                 => (float)($input['variable5'] ?? 0),
                'totPenBankImp'                  => (float)($input['variable6'] ?? 0),
                'I_ApprovedChequeEntryNotIssued' => (float)($input['variable7'] ?? 0),
            ]);
            break;

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: sprjDRCRDtlsview
        // Returns DR/CR balance summary for a project
        // ══════════════════════════════════════════════════════════════════════
        case 'sprjDRCRDtlsview':
            $prjnm = mysqli_real_escape_string($con, $input['variable1'] ?? '');
            if (empty($prjnm)) sendBadRequest('variable1 (project id) is required.');

            $pname      = dbScalar($con, 'pname', 'prj_project', "id='$prjnm'");
            $reportData = computeProjectReportValue($con, $prjnm, $pageType, $input);

            // Total Payment Paid Amount (Dr)
            $G = (float)$reportData['totals']['G_ApprovedAssignment'];
            // Overall Balance (Dr)
            $drcr = (float)$reportData['totals']['sprjWiseDRCRBalance'];
            // Total Income Balance from Collection (Cr) = Overall Balance (Dr) + Total Payment Paid Amount (Dr)
            $totalIncomeCr = $drcr + $G;

            sendSuccess([
                'project_name'         => $pname,
                'sprjOveralCollection' => $totalIncomeCr,
                'sprjDRCRbalance'      => $drcr,
                'sprjOveralPaidAmount' => $G,
            ]);
            break;

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: getSubdetails
        // Returns transaction-level breakdown for paid amount OR collection
        // ══════════════════════════════════════════════════════════════════════
        case 'getSubdetails':
            $prjnm      = mysqli_real_escape_string($con, $input['variable1'] ?? '');
            $subdtlstype = trim($input['variable3'] ?? '');
            if (empty($prjnm))      sendBadRequest('variable1 (project id) is required.');
            if (empty($subdtlstype)) sendBadRequest('variable3 (type) is required.');
            $pname = dbScalar($con, 'pname', 'prj_project', "id='$prjnm'");
            
            if ($subdtlstype === 'sprjOveralPaidAmount') {
                $records = [];
                // Paid assignment details across all payment types
                $categories = [
                    ['fin_payment_entry_vendor',      'Vendor',          'x.prjct_name AS PrjId', 'paid_amnt'],
                    ['fin_payment_entry_others',       'Others',          'x.prj_name AS PrjId',   'paid_othr_amt'],
                    ['fin_payment_entry_transporter',  'Transporter',     'x.prjctnm AS PrjId',    'paidamnt'],
                    ['fin_payment_entry_supplier',     'Supplier',        'x.prj_name AS PrjId',   'paid_amount'],
                    ['fin_payment_entry_rent',         'Rent',            'x.prjct AS PrjId',      'paid_rent_amt'],
                    ['fin_payment_entry_expense',      'Expense',         'x.prjct AS PrjId',      'paid_exp_amt'],
                    ['fin_payment_entry_lc',           'LC_Processing',   'x.prj_id AS PrjId',     'total_amt'],
                    ['fin_payment_entry_chq',          'Cheque',          'x.prj_id AS PrjId',     'paid_amnt'],
                    ['fin_payment_entry_rxil',         'Bill_Discounting', 'x.prj_id AS PrjId',     'total_amount'],
                ];
                foreach ($categories as [$tbl, $reqFor, $prjCol,$subprjCol, $amtCol]) {

                    // Note: PrjId alias used in WHERE — rewrite to concrete column
                    $pcol = explode(' AS ', $prjCol)[0]; // e.g. x.prjct_name
                    $sql  = "SELECT x.id AS EntId, $prjCol, $subprjCol, r.transac_amt AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, r.transac_dt AS BankTranscDate, y.payee_nm , y.confirmation_stage, y.confirmation_status, y.frst_apprv, y.orgnsn_name
                             FROM $tbl x
                             INNER JOIN fin_payment_entry y ON y.id = x.payent_id
                             INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id
                             WHERE y.trnscto = '$reqFor' AND y.trnsc_type = 'Debit'
                               AND y.pay_approval_stat IN ('2')
                               AND $pcol = '$prjnm'";
                    $qa = mysqli_query($con, $sql);
                    if ($qa) {
                        while ($row = mysqli_fetch_assoc($qa)) {
                            
                             // Menu details
                            $url = "finance/bankassign/confirmation_approval.php";
                            $menuid = getMenuById($con, $url);

                            // Stage & Status details
                            $stage_no = $row['confirmation_stage'];
                            $stat     = $row['confirmation_status'];

                            // Project & Sub-project details
                            $prjid  = $row['PrjId'];
                            $sprjid = $row['SprjId'];

                            // Approver details
                            $emplid = $row['frst_apprv'];
                            $deptid = getdeptid($con, $emplid);

                            // Request amount
                            $request_amount = (float)$row['PaidAmnt'];

                            // Approval history configuration
                            $dtlstable          = "payment_assign_cnfm_htry"; 
                            $dtlsrefidcol       = "parent_id";
                            $getfield_id        = "stat_msg_by";
                            $dtlsstatuscol      = "status";
                            $tblid              = "id";
                            $stageColumnHistory = "aprvstg";

                            // Reference ID & Organization
                            $refid  = $row['EntId'];
                            $org_id = $row['orgnsn_name'];

                            if ($stat == '0') {
                                $status = 'Request Raised';
                            } elseif ($stat != '1') {
                                $status = getstatus($con, $dtlstable, $dtlsrefidcol, $refid, 'stage_remark', $dtlsstatuscol);
                            } else {
                                $status = 'Approved';
                            }

                            if ($stat == 0 || $stat == 2) {
                                
                                $sts_Dtls = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                            } else {
                                $sts_Dtls = statuswithother($con, $dtlstable, $dtlsrefidcol, $refid, $stat, $getfield_id, $stageColumnHistory);
                                //$sts_Dtls = "Hi";
                            }
                            


                            $records[] = [
                                'request_type'    => $reqFor,
                                'pay_request_num' => $row['PayRequestNum'] ?: 'Not Available',
                                'payee_name'      => $row['payee_nm'],
                                'bank_date'       => date(getdateformat($con), strtotime($row['BankTranscDate'])),
                                'amount'          => (float)$row['PaidAmnt'],
                                'amount_fmt'      => fmtINR((float)$row['PaidAmnt']),
                                'status'          => $status,
                                'sts_Dtls'        => $sts_Dtls,
                            ];
                        }
                    }
                }
                sendSuccess(['project_name' => $pname, 'type' => $subdtlstype, 'records' => $records]);
            } elseif ($subdtlstype === 'sprjOveralCollection') {
        
                $financeCollectionRecords  = [];
                $approvedCollectionRecords = [];
        
                $totalFinanceCollectionAmount  = 0;
                $totalApprovedCollectionAmount = 0;
        
                /* ==========================
                Finance Collection Entries
                ========================== */
                $query1 = mysqli_query($con, "SELECT  x.id AS payEntryId, x.pmt_no, x.trnsc_type, x.trnscto, o.organisation, z.transac_dt, z.transac_amt, f.companynm AS payee_name FROM fin_payment_entry x INNER JOIN fin_payment_entry_collection y  ON x.id = y.payent_id INNER JOIN fin_banking_imports z  ON x.bnkimprt_id = z.id LEFT JOIN prj_organisation o  ON o.id = x.orgnsn_name LEFT JOIN fin_customers f  ON f.id = y.clientnm  AND f.group_subtype = y.debtor_typ WHERE x.pay_approval_stat = '2'  AND y.collection_approve != '7' AND y.prj_id = '$prjnm'");
        
                if ($query1 && mysqli_num_rows($query1) > 0) {
        
                    while ($row = mysqli_fetch_assoc($query1)) {
        
                        $amount = (float)$row['transac_amt'];
        
                        $financeCollectionRecords[] = [
                            'payment_number'   => $row['pmt_no'],
                            'transaction_to'   => $row['trnscto'],
                            'transaction_type' => $row['trnsc_type'],
                            'bank_date'        => date(getdateformat($con), strtotime($row['transac_dt'])),
                            'organisation'     => $row['organisation'],
                            'payee_name'       => $row['payee_name'],
                            'amount'           => fmtINR($amount),
                        ];
        
                        $totalFinanceCollectionAmount += $amount;
                    }
                }
        
                /* ==========================
                Approved Collection Entries
                ========================== */
                $query2 = mysqli_query($con, "SELECT  x.pmt_no, o.organisation, z.transac_dt, f.companynm AS payee_name, c.cash_rcv, c.deduction FROM fin_payment_entry x INNER JOIN fin_payment_entry_collection y  ON x.id = y.payent_id INNER JOIN fin_banking_imports z  ON x.bnkimprt_id = z.id INNER JOIN coll_collection c  ON x.id = c.payment_id LEFT JOIN prj_organisation o  ON o.id = x.orgnsn_name LEFT JOIN fin_customers f  ON f.id = y.clientnm  AND f.group_subtype = y.debtor_typ WHERE x.pay_approval_stat = '2' AND y.collection_approve = '7' AND c.collection_approve='7' AND y.prj_id = '$prjnm' ");
        
                if ($query2 && mysqli_num_rows($query2) > 0) {
        
                    while ($row = mysqli_fetch_assoc($query2)) {
        
                        $cash      = (float)$row['cash_rcv'];
                        $deduction = (float)$row['deduction'];
                        $amount    = $cash + $deduction;
        
                        $approvedCollectionRecords[] = [
                            'payment_number' => $row['pmt_no'],
                            'bank_date'      => date(getdateformat($con), strtotime($row['transac_dt'])),
                            'organisation'   => $row['organisation'],
                            'payee_name'     => $row['payee_name'],
                            'cash_rcv'       => fmtINR($cash),
                            'deduction'      => fmtINR($deduction),
                            'amount'         => fmtINR($amount),
                        ];
        
                        $totalApprovedCollectionAmount += $amount;
                    }
                }
        
                /* ==========================
                Final Response
                ========================== */
        
                $grandTotalCollectionAmount = $totalFinanceCollectionAmount + $totalApprovedCollectionAmount;
        
                sendSuccess([
                    'project_name'                  => $pname,
                    'type'                          => $subdtlstype,
        
                    'finance_collection_total' => ($totalFinanceCollectionAmount > 0) ? fmtINR($totalFinanceCollectionAmount) : '₹ 0.00',
                    'approved_collection_total' => ($totalApprovedCollectionAmount > 0) ? fmtINR($totalApprovedCollectionAmount) : '₹ 0.00',
                    'grand_total_collection_amount' => ($grandTotalCollectionAmount > 0) ? fmtINR($grandTotalCollectionAmount) : '₹ 0.00',
        
                    'finance_collection_records'    => $financeCollectionRecords,
                    'approved_collection_records'   => $approvedCollectionRecords,
                ]);
            } else {
                sendBadRequest("Unknown variable3 type: $subdtlstype");
            }

            
            break;

        // ══════════════════════════════════════════════════════════════════════
        // ACTION: DetailsViewofThis
        // Returns drill-down data for any sub-panel (PR, Assignment, Banking Import)
        // ══════════════════════════════════════════════════════════════════════
        case 'DetailsViewofThis':
            $subAction = trim($input['subAction'] ?? '');
            $prjnm     = mysqli_real_escape_string($con, $input['p_no']    ?? '');
            $subPrj    = mysqli_real_escape_string($con, $input['sp_no']   ?? '');

            if (empty($subAction)) sendBadRequest('subAction is required.');

            // Edit-mode exclusion
            $extraCondition     = '';
            $extraConditionRevmap = '';
            $extraConditionChq  = '';
            if ($pageType !== '') {
                $eid = mysqli_real_escape_string($con, $pageType);
                $extraCondition     = " AND z.pay_request_id != '$eid' ";
                $extraConditionChq  = '';
                if (($input['requestType'] ?? '') === 'Cheque') {
                    $extraConditionChq = " AND x.id != '$eid' ";
                }
            }
            if (!empty($input['revmapEditId'])) {
                $reid = mysqli_real_escape_string($con, $input['revmapEditId']);
                $extraConditionRevmap = " AND x.id != '$reid' ";
            }

            $records   = [];
            $grandTotal = 0.0;
            $dateFormat = 'Y-m-d';

            switch ($subAction) {

                // ── PR0243-SP : Pending Payment Requests – Sub-Project level ─
                case 'PR0243-SP':
                    $excV2 = $excS2 = $excO2 = $excT2 = $excE2 = $excBD2 = '';
                    if ($pageType !== '') {
                        $eid2 = mysqli_real_escape_string($con, $pageType);
                        $rt2  = $input['requestType'] ?? '';
                        if ($rt2 === 'Vendor')           $excV2  = " AND a.pay_request_id != '$eid2' ";
                        if ($rt2 === 'Supplier')         $excS2  = " AND a.pay_request_id != '$eid2' ";
                        if ($rt2 === 'Others')           $excO2  = " AND a.pay_request_id != '$eid2' ";
                        if ($rt2 === 'Transporter')      $excT2  = " AND a.pay_request_id != '$eid2' ";
                        if ($rt2 === 'Expense')          $excE2  = " AND a.id != '$eid2' ";
                        if ($rt2 === 'Bill_Discounting') $excBD2 = " AND x.id != '$eid2' ";
                    }

                    $queries = [
                        "Vendor" => "SELECT b.payreq_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber,
                                            a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_by_id, m.fullname,
                                            p.vendor_name AS pymmentTo
                                     FROM fin_payment_request_vendor b
                                     INNER JOIN fin_all_pay_request a ON b.payreq_id = a.pay_request_id
                                     LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id
                                     LEFT JOIN prj_vendor p ON p.id = b.vendornm
                                     WHERE b.prjnm = '$prjnm' AND a.payreq_status NOT IN ('1','6') $excV2",

                        "Others" => "SELECT b.payreq_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber,
                                            b.prtclr, b.othrhead,
                                            a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_by_id, m.fullname
                                     FROM fin_all_pay_request a
                                     INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id
                                     LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id
                                     WHERE a.request_for = 'Others' AND b.prjid = '$prjnm'
                                       $excO2 AND a.payreq_status NOT IN ('1','6')",

                        "Transporter" => "SELECT a.pay_request_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber,
                                                 a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_by_id, m.fullname,
                                                 p.transport_name AS pymmentTo
                                          FROM fin_all_pay_request a
                                          INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id
                                          LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id
                                          LEFT JOIN prj_transport p ON p.id = b.trnsprtnm
                                          WHERE a.payreq_status NOT IN ('1','6') AND b.prjid = '$prjnm' $excT2",

                        "Supplier" => "SELECT b.payreq_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber,
                                              a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_by_id, m.fullname,
                                              p.supplier_name AS pymmentTo
                                       FROM fin_all_pay_request a
                                       INNER JOIN fin_payment_request_supplier b ON b.payreq_id = a.pay_request_id
                                       LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id
                                       LEFT JOIN prj_supplier p ON p.id = b.splrnm
                                       WHERE a.payreq_status NOT IN ('1','6') AND b.prjctnm = '$prjnm' $excS2",

                        "Rent" => "SELECT b.payreq_id AS pmtRqId, b.client, a.request_for, a.pr_num AS ReqNumber,
                                          a.payreq_dt AS EntryDate, b.rate AS ReqAmount, a.payreq_by_id, m.fullname
                                   FROM fin_payment_request_rent r
                                   INNER JOIN fin_payment_request_rent_details b ON r.id = b.last_rnt_req_id AND r.payreq_id = b.payreq_id
                                   INNER JOIN fin_all_pay_request a ON r.payreq_id = a.pay_request_id
                                   LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id
                                   WHERE a.payreq_status NOT IN ('1','6') AND b.p_id = '$prjnm'",

                        "Expense" => "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS ReqNumber,
                                             a.req_for AS pymmentTo, a.is_approve_show, a.total_amount AS ReqAmount,
                                             a.req_by AS payreq_by_id, a.created_on AS EntryDate, m.fullname
                                      FROM exp_payment_request a
                                      LEFT JOIN mstr_emp m ON m.id = a.req_by
                                      WHERE a.is_approve_show NOT IN ('1','6') $excE2 AND a.project_id = '$prjnm'",

                        "Cheque" => "SELECT 'Cheque' AS request_for, x.id AS pmtRqId, y.no_ofchq AS ReqNumber,
                                            x.amount AS ReqAmount, x.created_by AS payreq_by_id,
                                            x.created_on AS EntryDate, m.fullname,
                                            x.prps_typ, x.prps_other_nm, x.party_rl_nm
                                     FROM chqissueentry x
                                     INNER JOIN chq_bkno_list y ON x.chqno = y.id
                                     INNER JOIN chq_rqentry z ON x.reqno = z.id
                                     LEFT JOIN mstr_emp m ON x.created_by = m.id
                                     WHERE x.approvestatus NOT IN ('1','6') AND x.prj_id = '$prjnm'",

                        "LC_Discounting" => "SELECT 'LC_Discounting' AS request_for, x.id AS pmtRqId,
                                                    x.lcd_uniqueId AS ReqNumber, y.supplier_name AS pymmentTo,
                                                    x.totl_amt_discunt AS ReqAmount, x.created_by AS payreq_by_id,
                                                    x.created_dt AS EntryDate, m.fullname
                                             FROM fin_lc_discunt x
                                             INNER JOIN prj_supplier y ON x.suplr_id = y.id
                                             LEFT JOIN mstr_emp m ON x.created_by = m.id
                                             WHERE x.aproval_status NOT IN ('1','6') AND x.prj_id = '$prjnm'",

                        "Bill_Discounting" => "SELECT 'Bill_Discounting' AS request_for, x.id AS pmtRqId,
                                                      x.discount_req_no AS ReqNumber, y.companynm AS pymmentTo,
                                                      x.request_amount AS ReqAmount, x.created_by AS payreq_by_id,
                                                      x.created_on AS EntryDate, m.fullname
                                               FROM fin_rxil_discounting x
                                               INNER JOIN prj_creditor y ON x.finacer_id = y.id
                                               LEFT JOIN mstr_emp m ON x.created_by = m.id
                                               WHERE x.status NOT IN ('1','6') AND x.prj_id = '$prjnm' $excBD2",
                    ];

                    foreach ($queries as $typeName => $qsql) {
                        $qr = mysqli_query($con, $qsql);
                        if (!$qr) continue;
                        while ($row = mysqli_fetch_assoc($qr)) {
                            $amt = (float)$row['ReqAmount'];
                            $grandTotal += $amt;

                            // Resolve "payment to" for types that need a lookup
                            $pymTo = $row['pymmentTo'] ?? '';
                            if ($typeName === 'Expense') {
                                $pymTo = dbScalar($con, 'fullname', 'mstr_emp', "id='{$row['pymmentTo']}'");
                            } elseif ($typeName === 'Rent') {
                                $pymTo = dbScalar($con, 'companynm', 'prj_creditor', "id='{$row['client']}'");
                            } elseif ($typeName === 'Others') {
                                $prclrid = $row['prtclr'] ?? 0;
                                if ($prclrid) {
                                    $qgt = mysqli_query(
                                        $con,
                                        "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='{$row['othrhead']}'"
                                    );
                                    if ($rgt = mysqli_fetch_object($qgt)) {
                                        $pymTo = dbScalar($con, $rgt->col_nm, $rgt->lnkwith, "id='$prclrid'");
                                    }
                                }
                            } elseif ($typeName === 'Cheque') {
                                $pymTo = ($row['prps_typ'] == '1')
                                    ? dbScalar($con, 'supplier_name', 'prj_supplier', "id='{$row['party_rl_nm']}'")
                                    : ($row['prps_other_nm'] ?? '');
                            }

                            $records[] = [
                                'request_type'   => $typeName,
                                'request_number' => $row['ReqNumber'],
                                'payment_to'     => $pymTo,
                                'request_date'   => $row['EntryDate'],
                                'request_by'     => $row['fullname'] ?? 'Unknown',
                                'amount'         => $amt,
                                'amount_fmt'     => fmtINR($amt),
                            ];
                        }
                    }
                    break;

                // ── PA01-SP : Pending Assignments – Sub-Project level ────────
                case 'PA01-SP':
                    $asgCategories = [
                        ['fin_payment_entry_vendor',     'Vendor',          'x.prjct_name', 'paid_amnt',      " AND x.prjct_name='$prjnm'"],
                        ['fin_payment_entry_others',      'Others',          'x.prj_name',   'paid_othr_amt',  " AND x.prj_name='$prjnm'"],
                        ['fin_payment_entry_transporter', 'Transporter',     'x.prjctnm',    'paidamnt',       " AND x.prjctnm='$prjnm'"],
                        ['fin_payment_entry_supplier',    'Supplier',        'x.prj_name',   'paid_amount',    " AND x.prj_name='$prjnm'"],
                        ['fin_payment_entry_rent',        'Rent',            'x.prjct',      'paid_rent_amt',  " AND x.prjct='$prjnm'"],
                        ['fin_payment_entry_expense',     'Expense',         'x.prjct',      'paid_exp_amt',   " AND x.prjct='$prjnm'"],
                        ['fin_payment_entry_lc',          'LC_Processing',   'x.prj_id',     'total_amt',      " AND x.prj_id='$prjnm'"],
                        ['fin_payment_entry_chq',         'Cheque',          'x.prj_id',     'paid_amnt',      " AND x.prj_id='$prjnm'"],
                        ['fin_payment_entry_rxil',        'Bill_Discounting', 'x.prj_id',     'total_amount',   " AND x.prj_id='$prjnm'"],
                    ];
                    foreach ($asgCategories as [$tbl, $rf, $pcol, $amtCol, $cond]) {
                        $sql = "SELECT x.id AS EntId, r.transac_amt AS PaidAmnt,
                                       y.preqnum AS PayRequestNum, y.pay_approval_stat,
                                       r.transac_dt AS BankTranscDate, y.payee_nm,
                                       y.confirmation_status
                                FROM $tbl x
                                INNER JOIN fin_payment_entry y ON y.id = x.payent_id
                                INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id
                                WHERE y.trnscto = '$rf' AND y.trnsc_type = 'Debit'
                                  $cond AND y.pay_approval_stat IN ('0','1')";
                        $qa = mysqli_query($con, $sql);
                        if ($qa) {
                            while ($row = mysqli_fetch_assoc($qa)) {
                                $amt = (float)$row['PaidAmnt'];
                                $grandTotal += $amt;
                                $stat = $row['confirmation_status'];
                                $records[] = [
                                    'request_type'   => $rf,
                                    'request_number' => $row['PayRequestNum'] ?: 'Not Available',
                                    'payee_name'     => $row['payee_nm'],
                                    'assign_date'    => $row['BankTranscDate'],
                                    'status'         => $stat == '0' ? 'Request Raised' : ($stat == '1' ? 'Approved' : 'In Progress'),
                                    'amount'         => $amt,
                                    'amount_fmt'     => fmtINR($amt),
                                ];
                            }
                        }
                    }
                    break;



                // ── PBNK-SP : Pending Banking Import – Sub-Project level ─────
                case 'PBNK-SP':
                    $bspQueries = [
                        "Supplier" => "SELECT b.request_for, b.pay_request_id, b.pr_num, b.payreq_amt,
                                              z.supplier_name AS pmtFor, b.payreq_dt, m.fullname
                                       FROM fin_payment_request_supplier c
                                       INNER JOIN fin_all_pay_request b ON c.payreq_id = b.pay_request_id
                                       LEFT JOIN prj_supplier z ON z.id = b.party_name
                                       LEFT JOIN mstr_emp m ON m.id = b.payreq_by_id
                                       WHERE b.payreq_status = '1' AND c.prjctnm = '$prjnm'
                                         AND b.payreq_dt > '2024-01-01'
                                         AND NOT EXISTS (
                                           SELECT 1 FROM fin_payment_entry u
                                           INNER JOIN fin_payment_entry_supplier y ON u.id = y.payent_id
                                           WHERE u.pay_approval_stat NOT IN ('3','6','4')
                                           AND u.trnscto='Supplier' AND u.trnsc_type='Debit' AND y.prj_name='$prjnm'
                                           AND (b.pr_num = u.preqnum OR y.pay_rqst_id = b.pay_request_id)
                                         )",

                        "Vendor" => "SELECT f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt,
                                            f.request_for, v.vendor_name AS pmtFor, m.fullname
                                     FROM fin_all_pay_request f
                                     INNER JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id
                                     LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id
                                     LEFT JOIN prj_vendor v ON v.id = x.vendornm
                                     WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1'
                                       AND f.payreq_dt > '2024-01-01' AND x.prjnm = '$prjnm'
                                       AND NOT EXISTS (
                                         SELECT 1 FROM fin_payment_entry u
                                         INNER JOIN fin_payment_entry_vendor b ON u.id = b.payent_id
                                         WHERE u.pay_approval_stat NOT IN ('3','6','4')
                                         AND u.trnscto='Vendor' AND u.trnsc_type='Debit' AND b.prjct_name='$prjnm'
                                         AND (u.preqnum = f.pr_num OR b.pay_rqst_id = f.pay_request_id)
                                       )",

                        "Others" => "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for,
                                            a.payreq_amt, b.othrhead, b.prtclr, m.fullname
                                     FROM fin_all_pay_request a
                                     INNER JOIN fin_payment_request_others b ON a.pay_request_id = b.payreq_id
                                     LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id
                                     WHERE a.request_for LIKE 'Others' AND a.payreq_status = '1'
                                       AND b.prjid = '$prjnm' AND a.payreq_dt > '2024-01-01'
                                       AND NOT EXISTS (
                                         SELECT 1 FROM fin_payment_entry u
                                         INNER JOIN fin_payment_entry_others y ON u.id = y.payent_id
                                         WHERE u.pay_approval_stat NOT IN ('3','6','4')
                                         AND u.trnscto='Others' AND u.trnsc_type='Debit' AND y.prj_name='$prjnm'
                                         AND (u.preqnum = a.pr_num OR y.pay_rqst_id = a.pay_request_id)
                                       )",

                        "Transporter" => "SELECT a.pay_request_id AS pmtRqId, a.request_for, a.pr_num,
                                                 a.payreq_dt, a.payreq_amt, m.fullname,
                                                 tj.transport_name AS pmtFor
                                          FROM fin_all_pay_request a
                                          INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id
                                          LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id
                                          LEFT JOIN prj_transport tj ON tj.id = b.trnsprtnm
                                          WHERE a.payreq_status='1' AND b.prjid = '$prjnm'
                                            AND a.payreq_dt > '2024-01-01'
                                            AND NOT EXISTS (
                                              SELECT 1 FROM fin_payment_entry u
                                              INNER JOIN fin_payment_entry_transporter y ON u.id = y.payent_id
                                              WHERE u.pay_approval_stat NOT IN ('3','6','4')
                                              AND u.trnscto='Transporter' AND u.trnsc_type='Debit' AND y.prjctnm='$prjnm'
                                              AND (u.preqnum = a.pr_num OR y.pay_rqst_id = a.pay_request_id)
                                            )",

                        "Rent" => "SELECT b.payreq_id AS pmtRqId, b.client, c.request_for, c.pr_num,
                                          c.payreq_dt, b.rate AS payreq_amt, m.fullname
                                   FROM fin_payment_request_rent a
                                   INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id
                                   INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id
                                   LEFT JOIN mstr_emp m ON m.id = c.payreq_by_id
                                   WHERE c.payreq_status='1' AND b.p_id='$prjnm' AND c.payreq_dt > '2024-01-01'
                                   AND NOT EXISTS (
                                     SELECT 1 FROM fin_payment_entry u
                                     INNER JOIN fin_payment_entry_rent y ON u.id = y.payent_id
                                     WHERE u.pay_approval_stat NOT IN ('3','6','4')
                                     AND u.trnscto='Rent' AND u.trnsc_type='Debit' AND y.prjct='$prjnm'
                                     AND (u.preqnum = c.pr_num OR y.pay_rqst_id = c.pay_request_id)
                                   )",

                        "Expense" => "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS pr_num,
                                             a.req_for AS pmtFor, a.total_amount AS payreq_amt, a.created_on AS payreq_dt, m.fullname
                                      FROM exp_payment_request a
                                      LEFT JOIN mstr_emp m ON m.id = a.req_by
                                      WHERE a.is_approve_show='1' AND a.project_id='$prjnm'
                                        AND a.created_on > '2024-01-01'
                                        AND NOT EXISTS (
                                          SELECT 1 FROM fin_payment_entry u
                                          INNER JOIN fin_payment_entry_expense y ON u.id = y.payent_id
                                          WHERE u.pay_approval_stat NOT IN ('3','6','4')
                                          AND u.trnscto='Expense' AND u.trnsc_type='Debit' AND y.prjct='$prjnm'
                                          AND (u.preqnum = a.req_no OR y.pay_rqst_id = a.id)
                                        )",

                        "LC_Discounting" => "SELECT 'LC_Discounting' AS request_for, x.id AS pmtRqId,
                                                    x.lcd_uniqueId AS pr_num, y.supplier_name AS pmtFor,
                                                    x.totl_amt_discunt AS payreq_amt, x.created_dt AS payreq_dt, m.fullname
                                             FROM fin_lc_discunt x
                                             INNER JOIN prj_supplier y ON x.suplr_id = y.id
                                             LEFT JOIN mstr_emp m ON x.created_by = m.id
                                             WHERE x.aproval_status='1' AND x.prj_id='$prjnm'
                                               AND x.created_dt > '2024-01-01'
                                               AND NOT EXISTS (
                                                 SELECT 1 FROM fin_payment_entry v
                                                 INNER JOIN fin_payment_entry_lc y ON v.id = y.payent_id
                                                 WHERE v.pay_approval_stat NOT IN ('3','6','4')
                                                 AND v.trnscto='LC_Processing' AND v.trnsc_type='Debit' AND y.prj_id='$prjnm'
                                                 AND (v.preqnum = x.lcd_uniqueId OR y.pay_rqst_id = x.id)
                                               )",

                        "Cheque" => "SELECT 'Cheque' AS request_for, x.id AS pmtRqId,
                                            z.chquniqnm AS pr_num, x.amount AS payreq_amt,
                                            x.created_on AS payreq_dt, m.fullname,
                                            x.prps_typ, x.prps_other_nm, x.party_rl_nm
                                     FROM chqissueentry x
                                     INNER JOIN chq_bkno_list y ON x.chqno = y.id
                                     INNER JOIN chq_rqentry z ON x.reqno = z.id
                                     LEFT JOIN mstr_emp m ON x.created_by = m.id
                                     WHERE x.approvestatus='1' AND x.prj_id='$prjnm'
                                       AND x.created_on > '2024-01-01'
                                       AND NOT EXISTS (
                                         SELECT 1 FROM fin_payment_entry v
                                         INNER JOIN fin_payment_entry_chq t ON v.id = t.payent_id
                                         WHERE v.pay_approval_stat NOT IN ('3','6','4')
                                         AND v.trnscto='Cheque' AND v.trnsc_type='Debit' AND t.prj_id='$prjnm'
                                         AND (v.preqnum = z.chquniqnm OR t.chqno = x.id)
                                       )",

                        "Bill_Discounting" => "SELECT 'Bill Discount' AS request_for, x.id AS pmtRqId,
                                                      x.discount_req_no AS pr_num, x.finacer_id AS pmtFor,
                                                      x.request_amount AS payreq_amt, x.created_on AS payreq_dt, m.fullname
                                               FROM fin_rxil_discounting x
                                               LEFT JOIN mstr_emp m ON x.created_by = m.id
                                               WHERE x.status='1' AND x.prj_id='$prjnm'
                                                 AND x.created_on > '2024-01-01'
                                                 AND NOT EXISTS (
                                                   SELECT 1 FROM fin_payment_entry v
                                                   INNER JOIN fin_payment_entry_rxil t ON v.id = t.payent_id
                                                   WHERE v.pay_approval_stat NOT IN ('3','6','4')
                                                   AND v.trnscto='Bill_Discounting' AND v.trnsc_type='Debit' AND t.prj_id='$prjnm'
                                                   AND (v.preqnum = x.discount_req_no OR t.pay_rqst_id = x.id)
                                                 )",
                    ];

                    foreach ($bspQueries as $typeName => $qsql) {
                        $qr = mysqli_query($con, $qsql);
                        if (!$qr) continue;
                        while ($row = mysqli_fetch_assoc($qr)) {
                            $amt   = (float)$row['payreq_amt'];
                            $grandTotal += $amt;
                            $pmtFor = $row['pmtFor'] ?? '';
                            // Extra lookups
                            if ($typeName === 'Expense') {
                                $pmtFor = dbScalar($con, 'fullname', 'mstr_emp', "id='{$pmtFor}'");
                            } elseif ($typeName === 'Bill_Discounting') {
                                $pmtFor = dbScalar($con, 'companynm', 'prj_creditor', "id='{$pmtFor}'");
                            } elseif ($typeName === 'Others') {
                                $prclrid = $row['prtclr'] ?? 0;
                                if ($prclrid) {
                                    $qgt = mysqli_query(
                                        $con,
                                        "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='{$row['othrhead']}'"
                                    );
                                    if ($rgt = mysqli_fetch_object($qgt)) {
                                        $pmtFor = dbScalar($con, $rgt->col_nm, $rgt->lnkwith, "id='$prclrid'");
                                    }
                                }
                            } elseif ($typeName === 'Rent') {
                                $pmtFor = dbScalar($con, 'companynm', 'prj_creditor', "id='{$row['client']}'");
                            } elseif ($typeName === 'Cheque') {
                                $pmtFor = ($row['prps_typ'] == '1')
                                    ? dbScalar($con, 'supplier_name', 'prj_supplier', "id='{$row['party_rl_nm']}'")
                                    : ($row['prps_other_nm'] ?? '');
                            }

                            $records[] = [
                                'request_type'   => $typeName,
                                'request_number' => $row['pr_num'] ?? 'NA',
                                'payment_to'     => $pmtFor,
                                'request_date'   => $row['payreq_dt'],
                                'request_by'     => $row['fullname'] ?? 'Not Available',
                                'amount'         => $amt,
                                'amount_fmt'     => fmtINR($amt),
                            ];
                        }
                    }
                    break;

                // ── CR0999-SP : Pending Cheque Requests – Sub-Project level ──
                case 'CR0999-SP':
                    $qcr = mysqli_query(
                        $con,
                        "SELECT x.*, x.organisation AS orgId,
                                CASE WHEN x.propstyp != '1' THEN x.prtyother ELSE s.supplier_name END AS party_name,
                                m.fullname AS createdNam, p.pname, sp.spname, o.organisation AS orgName
                         FROM chq_rqentry x
                         LEFT JOIN prj_supplier s ON x.prtynm = s.id AND s.status = '1'
                         LEFT JOIN mstr_emp m ON x.created_by = m.id
                         LEFT JOIN prj_organisation o ON x.organisation = o.id
                         LEFT JOIN prj_project p ON x.prjct = p.id
                         LEFT JOIN prj_subproject sp ON x.subprjct = sp.id
                         WHERE x.status = '1' AND x.aprvl_status NOT IN ('1','6')
                           AND x.prjct = '$prjnm' $extraConditionChq
                         ORDER BY x.id DESC"
                    );
                    $grandTotal = 0.0;
                    while ($row = mysqli_fetch_assoc($qcr)) {
                        $grandTotal += (float)$row['amount'];
                        $prpsnm = (int)($row['prpsnm'] ?? 0);
                        $purposeMap = [
                            0 => 'OTHERS',
                            2 => 'Insurance',
                            3 => 'Finance',
                            4 => 'New Account Opening',
                            5 => 'Unsecured Loan',
                            6 => 'DD',
                            7 => 'FD',
                            8 => 'Vendor',
                            9 => 'Transporter',
                            10 => 'Employee'
                        ];
                        $purpose = ($row['propstyp'] == '1') ? 'SUPPLY' : ($purposeMap[$prpsnm] ?? 'OTHERS');
                        $records[] = [
                            'req_no'       => $row['chquniqnm'],
                            'organisation' => $row['orgName'],
                            'purpose'      => $purpose,
                            'party_name'   => $row['party_name'],
                            'project'      => $row['pname'],
                            'sub_project'  => $row['spname'],
                            'amount'       => (float)$row['amount'],
                            'amount_fmt'   => fmtINR((float)$row['amount']),
                            'created_by'   => $row['createdNam'],
                            'created_on'   => $row['created_on'],
                        ];
                    }
                    break;

                // ── CR01-SP : Cheque Approved but Not Issued – Sub-Project ───
                case 'CR01-SP':
                    $qci = mysqli_query(
                        $con,
                        "SELECT r.*,
                                CASE WHEN r.propstyp != '1' THEN r.prtyother ELSE s.supplier_name END AS party_name,
                                m.fullname AS createdNam, p.pname, sp.spname, o.organisation AS orgName,
                                SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq,'0') != '1' THEN 1 ELSE 0 END) AS cntNot6,
                                SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6,
                                COALESCE(SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq,'0') != '1' THEN c.amount ELSE 0 END),0) AS issuedAmount
                         FROM chq_rqentry r
                         LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$prjnm'
                         LEFT JOIN prj_supplier s ON r.prtynm = s.id AND s.status = '1'
                         LEFT JOIN mstr_emp m ON r.created_by = m.id
                         LEFT JOIN prj_organisation o ON r.organisation = o.id
                         LEFT JOIN prj_project p ON r.prjct = p.id
                         LEFT JOIN prj_subproject sp ON r.subprjct = sp.id
                         WHERE r.prjct = '$prjnm' AND r.aprvl_status = '1'
                         GROUP BY r.id"
                    );
                    $grandTotal = 0.0;
                    while ($row = mysqli_fetch_assoc($qci)) {
                        $remaining = 0.0;
                        if ($row['cntNot6'] == 0 && $row['cnt6'] == 0) {
                            $remaining = (float)$row['amount'];
                        } elseif ($row['cntNot6'] > 0) {
                            $rem = (float)$row['amount'] - (float)$row['issuedAmount'];
                            if ($rem <= 0) continue;
                            $remaining = $rem;
                        } else {
                            $remaining = (float)$row['amount'];
                        }
                        $grandTotal += $remaining;
                        $prpsnm     = (int)($row['prpsnm'] ?? 0);
                        $purposeMap = [
                            0 => 'OTHERS',
                            2 => 'Insurance',
                            3 => 'Finance',
                            4 => 'New Account Opening',
                            5 => 'Unsecured Loan',
                            6 => 'DD',
                            7 => 'FD',
                            8 => 'Vendor',
                            9 => 'Transporter',
                            10 => 'Employee'
                        ];
                        $purpose    = ($row['propstyp'] == '1') ? 'SUPPLY' : ($purposeMap[$prpsnm] ?? 'OTHERS');
                        $records[]  = [
                            'req_no'          => $row['chquniqnm'],
                            'organisation'    => $row['orgName'],
                            'purpose'         => $purpose,
                            'party_name'      => $row['party_name'],
                            'project'         => $row['pname'],
                            'sub_project'     => $row['spname'],
                            'total_amount'    => (float)$row['amount'],
                            'issued_amount'   => (float)$row['issuedAmount'],
                            'remaining_amount' => $remaining,
                            'remaining_fmt'   => fmtINR($remaining),
                            'created_by'      => $row['createdNam'],
                            'created_on'      => $row['created_on'],
                        ];
                    }
                    break;




                default:
                    sendNotFound("subAction '$subAction' is not implemented.");
            }

            sendSuccess([
                'sub_action'  => $subAction,
                'grand_total' => $grandTotal,
                'grand_total_fmt' => fmtINR($grandTotal),
                'records'     => $records,
            ]);
            break;
        // ══════════════════════════════════════════════════════════════════════
        // End of 'DetailsViewofThis' action
        // ══════════════════════════════════════════════════════════════════════
        default:
            sendNotFound("Action '$action' does not exist.");
            break;
    }
} catch (mysqli_sql_exception $e) {
    sendServerError('Database error occurred.', $e->getMessage());
} catch (Throwable $e) {
    sendServerError('An unexpected server error occurred.', $e->getMessage());
}