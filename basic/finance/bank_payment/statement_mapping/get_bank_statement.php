<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
include_once('functions.php');
include_once('Common_Pagination/pagination.php');

$session_id         = $_SESSION['ERP_SESS_ID'];
$limit              = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_bank_statement');

$response = array();
$query   = $_POST['query'];

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement    = mysqli_query($con, $query);
$total_data   = mysqli_num_rows($statement);

$statement         = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output            = "";

if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
        
        $accNo    = safe($fetch->acc_no);

        $txnDate  = date(getdateformat($con) . ' H:i:s', strtotime(safe($fetch->txn_date)));
        $pstdDate = date(getdateformat($con) . ' H:i:s', strtotime(safe($fetch->pstdDate)));
        $txnDesc  = safe($fetch->txn_desc);

        $txnId    = safe($fetch->txn_id);
        $chequeNo = safe($fetch->cheque_no);
        $txnType  = safe($fetch->txn_type_nm);

        $creditAmt  = safe($fetch->credit_amt);
        $debitAmt   = safe($fetch->debit_amt);
        $txnBalance = safe($fetch->txn_bal);

        $output .= '<tr class="text-center">
                    <td>' . $i . '</td>
                    <td>' . $accNo . '</td>
                    <td>' . $txnDate . '</td>
                    <td>' . $pstdDate . '</td>
                    <td>' . $txnDesc . '</td>
                    <td>' . $txnId . '</td>
                    <td>' . $chequeNo . '</td>
                    <td>' . $txnType . '</td>
                    <td>' . $debitAmt . '</td>
                    <td>' . $creditAmt . '</td>
                    <td>' . $txnBalance . '</td>';
        // if ($_SESSION['ERP_SESS_ID'] == 520) {
            if ((int)$fetch->is_map === 0) {

                $output .= '
        <td>
            <a href="add_crdt_statement_mapping.php?map_id=' . urlencode($fetch->id) .
                    '&txnId=' . urlencode($txnId) .
                    '&txnDate=' . urlencode($txnDate) .
                    '&pstdDate=' . urlencode($pstdDate) .
                    '&txnDesc=' . urlencode($txnDesc) .
                    '&chequeNo=' . urlencode($fetch->cheque_no) .
                    '&txnType=' . urlencode($txnType) .
                    '&creditAmt=' . urlencode($creditAmt) .
                    '&debitAmt=' . urlencode($debitAmt) .
                    '&txnBalance=' . urlencode($txnBalance) . '"
            class="btn btn-success rounded-pill btn-xs shadow-sm"
            target="_blank">

                <i class="fa-solid fa-eye"></i> Map

            </a>
        </td>';
            } else {

                $output .= '
        <td>
            <span class="badge bg-success">
                Mapped
            </span>
        </td>';
            }
        // }

        $output .= '</tr>';

        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="19" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
}
//Pagination
$output1 = "";
$output1 = endPartPagination($page, $limit, $total_data, $start);

$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == "") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
