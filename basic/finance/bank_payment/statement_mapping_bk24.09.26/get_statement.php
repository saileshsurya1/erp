<?php
require_once('../../../config.php');
require_once('../../../auth.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// Load config.php first, then set the error log so all errors from this page are saved in mapping_error.log.
// require_once __DIR__ . '/Erro_Log/error_config.php';
// setErrorLog('mapping_error.log');

include_once('../../../approvalmatrixfunction.php');
include_once('functions.php');
include_once('Common_Pagination/pagination.php');

$session_id = $_SESSION['ERP_SESS_ID'];
$limit      = $_POST['limit'];
$pageName   = mysqli_real_escape_string($con, $_POST['pageName']);
$page       = ($pageName == 'My_Collection_Statement')
    ? ($_SESSION['pg_my_collection_statement'] ?? 1)
    : (($pageName == 'All_Collection_Statement')
        ? ($_SESSION['pg_all_collection_statement'] ?? 1)
        : 1);
list($page, $start) = limitOffsetPagination($limit, $page);

$response           = array();
$query              = $_POST['query'];
// echo $query; die();
$filter_query       = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement          = mysqli_query($con, $query);
$total_data         = mysqli_num_rows($statement);

$statement          = mysqli_query($con, $filter_query);
$output             = "";

$rows = [];
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        if ($pageName == "My_Collection_Statement" || $pageName == "All_Collection_Statements") {
            $row = getRowDataAllMy($con, $fetch);
        }
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $j = $start + 1;
    for ($i = $start; $i < min($start + $limit, count($rows)); $i++) {
        $fetch_data = $rows[$i];
        //== Benificiary name
        
            $subtype = $fetch_data['sub_type'];
            $beneficiary_nmid = $fetch_data['beneficiary_nm'];
            $sql = mysqli_query($con,"SELECT `subtypenm`,`lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
            $res = mysqli_fetch_object($sql);
            $lnkwith=$res->lnkwith;
            $col_nm=$res->col_nm;
            $subtypenm = $res->subtypenm;
            if ($lnkwith == 'Indivisual') {
                $col_nm = 'trnscto';
                $lnkwith = "fin_payment_entry";// replace with actual column name
            }
            $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
            $fthbnficiary = mysqli_fetch_object($gtbnficiary);
            $benificiary_name = $fthbnficiary->$col_nm;
        //======

        $output .= "<tr class='text-center'>
            <td>{$j}</td>
            <!-- Request No. -->
            <td>{$fetch_data['req_no']}</td>
            <!-- SubType -->
            <td>" . customWrap($subtypenm) . "</td>
            <!-- Beneficiary Name -->
            <td>" . customWrap($benificiary_name) . "</td>
            <!-- Account Number -->
            <td>{$fetch_data['account_num']}</td>
            <!-- Organisation -->
            <td>" . customWrap($fetch_data['org_nm']) . "</td>            
            <!-- Project -->
            <td>" . customWrap($fetch_data['prj_nm']) . "</td>            
            <!-- Sub-project -->
            <td>" . customWrap($fetch_data['subprj_nm']) . "</td>
            <!-- Transaction Date -->
            <td>" . customWrap($fetch_data['txn_date']) . "</td>
            <!-- Payment Date -->
            <td>" . customWrap($fetch_data['pstd_date']) . "</td>
            <!-- Narrative -->
            <td>" . customWrap($fetch_data['txn_desc']) . "</td>
            <!-- Customer Reference No. -->
            <td>" . customWrap($fetch_data['txn_id']) . "</td>
            <!-- Cheque No. -->
            <td>{$fetch_data['cheque_no']}</td>
            <!-- Transaction Type -->
            <td>{$fetch_data['txn_type']}</td>
            <!-- Debit Amount -->
            <td class='text-right'>{$fetch_data['debit_amt']}</td>
            <!-- Credit Amount -->
            <td class='text-right'>{$fetch_data['credit_amt']}</td>
            <!-- Running Balance -->
            <td class='text-right'>{$fetch_data['txn_balance']}</td>
            <!-- Created By -->
            <td>" . customWrap($fetch_data['created_by']) . "</td>
            <!-- Created On -->
            <td>" . customWrap($fetch_data['created_on']) . "</td>
            <!-- Status -->
            <td><span class='badgepending' style='{$fetch_data['style']}'>{$fetch_data['status']}</span></td>
            <!-- Status Details -->
            <td><span style='{$fetch_data['stage_clr']}'>" . customWrap($fetch_data['data']) . "</span></td>
            <!-- Stage Remark -->
            <td><span style='color:red;'>" . customWrap($fetch_data['remark']) . "</span></td>";

        $output .= "<td><a href='view_collection_statement.php?id={$fetch_data['id']}' class='btn btn-success btn-xs mb-1 mr-1'>
                <i class='fa-solid fa-eye'></i> View</a>";
        if ($pageName == 'My_Collection_Statement' && $fetch_data['empid'] == $session_id && ($fetch_data['stat'] == 3 || $fetch_data['stat'] == 0) && !in_array($fetch_data['hist_status'], ['99', '92', '91'])
        ) {
            // $output .= "<a href='add_crdt_statement_mapping.php?id={$fetch_data['id']}' class='btn btn-warning btn-xs mb-1'><i class='fa-solid fa-pen-to-square'></i> Edit</a>";
        }
        $output .= "</td></tr>";
        $j++;
    }
} else {
    $output .= "<tr><td class='text-center' colspan='23' style='color:red;'>No Records Found</td></tr>";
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
