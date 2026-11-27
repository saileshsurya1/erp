<?php
//require_once('../../../auth.php');
require_once('../config.php');
include('../approvalmatrixfunction.php');
include "dbFunctions.php";
session_start();

$db = new Dbfunctions($con);

$empid = $_SESSION['ERP_SESS_ID'];
$action = $_POST['action'];
$j_o_no = $_POST['j_o_no'];
$p_no = $_POST['p_no'];
$vnd_id = $_POST['vnd_id'];
if (isset($_POST['joborder_type'])) {
    $joborder_type = $_POST['joborder_type'];
} else {
    $joborder_type = '';
}
setlocale(LC_NUMERIC, 'en_IN');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


/**
 * DEBIT / PAID 
 */
function processAssignments($con, $p_id, $payent_id, $trnscto_name, $ledger_key, $join_table, $project_col, &$response)
{
    global $from_date, $to_date;

    $response['debug_ledger']['B_PendingAssignment_Details'][$ledger_key] = [];

    $sql = "SELECT 
                x.id AS entry_id, 
                x.preqnum, 
                x.pay_approval_stat, 
                z.transac_amt, 
                z.transac_dt,
                y.*
            FROM fin_payment_entry x 
            INNER JOIN $join_table y ON y.$payent_id = x.id 
            INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id 
            WHERE (x.trnsc_type = 'Debit' OR x.trnsc_type = 'Online' || x.trnsc_type = 'ONLINE') 
            AND x.trnscto = '$trnscto_name' 
            AND x.pay_approval_stat NOT IN ('3', '6', '4') 
            AND y.$project_col = '$p_id'
            AND DATE(z.transac_dt) BETWEEN '$from_date' AND '$to_date'
            GROUP BY x.id";

    $query = mysqli_query($con, $sql);

    if ($query) {
        while ($row = mysqli_fetch_array($query)) {
            $status = $row['pay_approval_stat'];
            $amount = (float)$row['transac_amt'];
            $preqnum = $row['preqnum'];

            // --- Pending assignments ---
            if ($status == '0' || $status == '1') {
                $response['totals']['D_PendingAssignment'] += $amount;
                $response['debug_ledger']['B_PendingAssignment_Details'][$ledger_key][] = [
                    'entry_id' => $row['entry_id'],
                    'preqnum'  => $preqnum,
                    'amount'   => $amount,
                    'date'     => $row['transac_dt'],
                    'status'   => 'Pending Assignment'
                ];
            }

            // --- Approved assignments ---
            if ($status == '2') {
                $response['totals']['A_ApprovedAssignment'] += $amount;
            }
        }
    }
}


/**
 * CREDIT / COLLECTION 
 */
function processCollection($con, $p_id, $payent_id, $trnscto_name, $ledger_key, $join_table, $project_col, &$response)
{
    global $from_date, $to_date;

    $response['debug_ledger']['C_PendingCollection_Details'][$ledger_key] = [];

    $trnsctoCond = '';
    if (!empty($trnscto_name)) {
        $trnsctoCond = "AND x.trnscto = '" . mysqli_real_escape_string($con, $trnscto_name) . "'";
    }

    $sql = "SELECT 
                x.id AS entry_id, 
                x.preqnum, 
                x.pay_approval_stat, 
                z.transac_amt, 
                z.transac_dt,
                y.*
            FROM fin_payment_entry x 
            INNER JOIN $join_table y ON y.$payent_id = x.id 
            INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id 
            WHERE x.trnsc_type = 'Credit' 
            $trnsctoCond
            AND x.pay_approval_stat NOT IN ('3', '6', '4') 
            AND y.$project_col = '$p_id'
            AND DATE(z.transac_dt) BETWEEN '$from_date' AND '$to_date'
            GROUP BY x.id";

    $query = mysqli_query($con, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $status   = $row['pay_approval_stat'];
            $amount   = (float)($row['transac_amt'] ?? 0);
            $entry_id = $row['entry_id'];
            $collection_approve = $row['collection_approve'];

            // --- Pending collections ---
            if ($status == '0' || $status == '1') {
                $response['totals']['C_PendingCollection'] += $amount;
                $response['debug_ledger']['C_PendingCollection_Details'][$ledger_key][] = [
                    'entry_id' => $entry_id,
                    'preqnum'  => $row['preqnum'],
                    'amount'   => $amount,
                    'date'     => $row['transac_dt'],
                    'status'   => 'Pending Collection'
                ];
            }

            // --- Approved collections ---
            if ($status == '2') {
                // collection_approve = 7 -> amount comes from coll_collection (cash_rcv + deduction)
                $response['totals']['A_ApprovedCollection'] += $amount;
                // if (isset($collection_approve) && $collection_approve == '7') {
                //     $subQ = mysqli_query($con, "SELECT x.cash_rcv, x.deduction 
                //         FROM coll_collection x 
                //         INNER JOIN fin_payment_entry y ON x.payment_id = y.id 
                //         WHERE y.id = '$entry_id' 
                //         AND y.pay_approval_stat = '2' 
                //         AND x.collection_approve = '7'");
                //     if ($subQ) {
                //         while ($sub = mysqli_fetch_assoc($subQ)) {
                //             $response['totals']['A_ApprovedCollection'] += ((float)$sub['cash_rcv'] + (float)$sub['deduction']);
                //         }
                //     }
                // } else {
                    
                // }
            }
        }
    }
}


if ($action == "getProjectReportValueNew") {

    $p_id      = mysqli_real_escape_string($con, $_POST['p_id']);
    $from_date = mysqli_real_escape_string($con, $_POST['from_dt']);
    $to_date   = mysqli_real_escape_string($con, $_POST['to_dt']);

    // Master output array (the debug ledger)
    $response = [
        'totals' => [
            'A_ApprovedAssignment' => 0,
            'D_PendingAssignment'  => 0,
            'A_ApprovedCollection' => 0,
            'C_PendingCollection'  => 0,
        ],
        'debug_ledger' => [
            'A_PendingBankingImport_Details' => [],
            'B_PendingAssignment_Details'    => [],
            'C_PendingCollection_Details'    => [],
        ],
        'ProjectDtls' => [
            'totalCollAmt' => 0,
        ],
    ];

     // ------------------------------------------------------------
    // [ trnscto, ledger_key, table, project_col, link_col (optional, default 'payent_id') ]
    // One list -> used for both Debit (processAssignments) and Credit (processCollection)
    // ------------------------------------------------------------
    $entryTypes = [
        // ['Asset Finance',     'Asset Finance',     'fin_payment_entry_asset_fin',     'prj_id'],
        ['Bank Transfer',     'Bank Transfer',     'fin_payment_entry_bank_trans',    'project'],
        ['Bill_Discounting',  'Bill_Discounting',  'fin_payment_entry_rxil',          'prj_id'],
        ['Bonus',             'Bonus',             'fin_payment_entry_bonus',         'prjId'],
        // ['Charges',           'Charges',           'fin_payment_entry_charges',       'prjId'],
        ['Cheque',            'Cheque',            'fin_payment_entry_chq',           'prj_id'],
        ['Collection',        'Collection',        'fin_payment_entry_collection',    'prj_id'],
        ['DD',                'DD',                'fin_payment_entry_dd',            'prj_id'],
        ['Direct_Customer',   'Direct_Customer',   'fin_payment_entry_dir_cstmr',     'prjct'],
        ['Expense',           'Expense',           'fin_payment_entry_expense',       'prjct'],
        ['FD',                'FD',                'fin_payment_entry_fd',            'prj_name'],
        ['FNF',               'FNF',               'fin_payment_entry_fnf',           'prj_id',     'parent_id'],
        ['HR',                'HR',                'fin_payment_entry_sal_pro',       'project_id'],
        ['LC_Processing',     'LC_Discounting',    'fin_payment_entry_lc',            'prj_id'],
        ['Loan Assignment',   'Loan Assignment',   'fin_payment_entry_term_loan_oth', 'prj_id'],
        ['Operator',          'Operator',          'fin_payment_entry_operator',      'project_id', 'fin_pay_entry_id'],
        ['Others',            'Others',            'fin_payment_entry_others',        'prj_name'],
        ['Patty_Cash',        'Patty_Cash',        'fin_payment_entry_patty_cash',    'prj_id',     'parent_id'],
        ['Rent',              'Rent',              'fin_payment_entry_rent',          'prjct'],
        ['Salary Processing', 'Salary Processing', 'fin_payment_entry_sal_pro',       'project_id'],
        ['Supplier',          'Supplier',          'fin_payment_entry_supplier',      'prj_name'],
        ['Transporter',       'Transporter',       'fin_payment_entry_transporter',   'prjctnm'],
        ['Vendor',            'Vendor',            'fin_payment_entry_vendor',        'prjct_name']        
    ];

    foreach ($entryTypes as $t) {
        $link = $t[4] ?? 'payent_id';
        processAssignments($con, $p_id, $link, $t[0], $t[1], $t[2], $t[3], $response); // Debit / Paid
        processCollection($con, $p_id, $link, $t[0], $t[1], $t[2], $t[3], $response);  // Credit / Collection
    }


    // ------------------------------------------------------------
    // Totals & Dr/Cr balance
    // ------------------------------------------------------------
    $totalCollAmt         = (float)$response['totals']['A_ApprovedCollection'];
    $A_ApprovedAssignment = (float)$response['totals']['A_ApprovedAssignment'];

    $response['ProjectDtls']['totalCollAmt'] = $totalCollAmt;

    $sprjWiseDRCRBalance = $totalCollAmt - $A_ApprovedAssignment;
    $response['totals']['sprjWiseDRCRBalance']    = $sprjWiseDRCRBalance;
    $response['totals']['sprjWiseDRCRBalance_sw'] = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    // Output the final JSON payload
    echo json_encode($response);
}
?>