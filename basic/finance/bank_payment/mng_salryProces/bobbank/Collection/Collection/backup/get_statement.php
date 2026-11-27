<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
include_once('functions.php');
include_once('Common_Pagination/pagination.php');

$session_id         = $_SESSION['ERP_SESS_ID'];
$limit              = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_my_virtual_account_addition');

$response           = array();
// $pgNum              = $_POST['pg_bank_statement'];
$query              = $_POST['query'];

$filter_query       = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement          = mysqli_query($con, $query);
$total_data         = mysqli_num_rows($statement);

$statement          = mysqli_query($con, $filter_query);
$total_filter_data  = mysqli_num_rows($statement);
$output             = "";
if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

    $txnDate    = date(getdateformat($con) . ' H:i:s', strtotime(safe($fetch->txn_datetime)));
    $pstdDate   = safe($fetch->pstd_date);
    $txnDesc    = safe($fetch->txn_desc);

    $txnId      = safe($fetch->txn_id);
    $chequeNo   = safe($fetch->cheque_no);

    // Already coming from SQL
    $txnType    = safe($fetch->txn_type_nm);

    // Default values
    $txnAmtD = '0.00';
    $txnAmtC = '0.00';

    if ($txnType == 'Credit') {
        $txnAmtC = safe($fetch->txn_amt);
    } elseif ($txnType == 'Debit') {
        $txnAmtD = safe($fetch->txn_amt);
    }

    $txnBalance = safe($fetch->txn_bal);

    $output .= '<tr class="text-center">
                    <td>' . $i . '</td>
                    <td>' . $txnDate . '</td>
                    <td>' . $pstdDate . '</td>
                    <td>' . $txnDesc . '</td>
                    <td>' . $txnId . '</td>
                    <td>' . $chequeNo . '</td>
                    <td>' . $txnType . '</td>
                    <td>' . $txnAmtD . '</td>
                    <td>' . $txnAmtC . '</td>
                    <td>' . $txnBalance . '</td>
                    <td>
                        <a href="add_statement_mapping.php?map_id=' . $fetch->payentid .
                        '&bene=' . urlencode($payee_name) .
                        '&accuntnum=' . urlencode($account_num) .
                        '&amount=' . urlencode($transac_amt) .
                        '&trans_type=' . urlencode($transac_type) . '" 
                        class="btn btn-success rounded-pill btn-xs shadow-sm">
                            <i class="fa-solid fa-eye"></i> Map
                        </a>
                    </td>
                </tr>';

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
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
