<?php
require_once('../../../../config.php');
require_once('../../../../auth.php');

// Load config.php first, then set the error log so all errors from this page are saved in api_stmt_error.log.
require_once __DIR__ . '/Erro_Log/error_config.php';
setErrorLog('api_stmt_error.log');

include_once('../../../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
include_once('functions.php');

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

        $bankData = getBankData($con, $fetch);

        $output .= '<tr class="text-center">
                    <td>' . $i . '</td>
                    <td>' . $bankData['acc_no'] . '</td>
                    <td>' . $bankData['txnDate'] . '</td>
                    <td>' . $bankData['pstdDate'] . '</td>
                    <td>' . $bankData['txnDesc'] . '</td>
                    <td>' . $bankData['txnId'] . '</td>
                    <td>' . $bankData['chequeNo'] . '</td>
                    <td>' . $bankData['txnType'] . '</td>
                    <td>' . $bankData['debitAmt'] . '</td>
                    <td>' . $bankData['creditAmt'] . '</td>
                    <td>' . $bankData['txnBalance'] . '</td>';
        //--- 19.08.26 By Puja ---
        //---- Get Only For this SIELZ prefixed -----
        $txnDesc = $bankData['txnDesc'];
        preg_match('/SIELZ[^\/\s]*/', $txnDesc, $matches);
        $sielzCode = $matches[0] ?? '';
        //---For show map button dynamicaly -----
        $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'virtual assignment' AND type = '0'");
        $resultqry = mysqli_fetch_object($qry);
        $initial_approver = $resultqry->employees;
        $str = str_replace(' ', '', $initial_approver);
        $array = explode(',', $str);
        $inAppID = array_map('trim', $array);            

        //if ($_SESSION['ERP_SESS_ID'] == 520) {
        if (in_array($session_id, $inAppID) && $fetch->txnType == 'C' && !empty($sielzCode)) {
            if ((int)$fetch->is_map === 0) {

                $mapUrl = 'add_statement_mapping.php?map_id=' . urlencode($fetch->id) .
                    '&txnId=' . urlencode($bankData['txnId']) .
                    '&txnDate=' . urlencode($bankData['txnDate']) .
                    '&pstdDate=' . urlencode($bankData['pstdDate']) .
                    '&txnDesc=' . urlencode($bankData['txnDesc']) .
                    '&chequeNo=' . urlencode($bankData['chequeNo']) .
                    '&txnType=' . urlencode($bankData['txnType']) .
                    '&creditAmt=' . urlencode($bankData['creditAmt']) .
                    '&debitAmt=' . urlencode($bankData['debitAmt']) .
                    '&sielzCode=' . urlencode($sielzCode) .
                    '&txntypeCode=' . urlencode($fetch->txnType) .
                    '&dmt_acunt=' . urlencode($bankData['acc_no']) .
                    '&txnBalance=' . urlencode($bankData['txnBalance']);

                $output .= '<td><a href="' . $mapUrl . '"
                        class="btn btn-success rounded-pill btn-xs shadow-sm check-map"
                        data-map-id="' . $fetch->id . '"
                        target="_blank">
                        <i class="fa-solid fa-eye"></i> Map
                    </a>
                </td>';
            } else {
                $output .= '<td>
                    <span class="badge bg-success">Mapped</span>
                </td>';
            }
        }
        $output .= '</tr>';
        $i++;
    }
} else {
    $output .= '<tr><td class="text-center" colspan="19" style="color:#ff0000;">No Records Found</td></tr>';
}

//Pagination
$output1 = "";
$output1 = endPartPagination($page, $limit, $total_data, $start);

$response["tbl"] = $output;

//If any page you don't want to show pagination

$response["pgHtml"] = $output1;

echo json_encode($response);
