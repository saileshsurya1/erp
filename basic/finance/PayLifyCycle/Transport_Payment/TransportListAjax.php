<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$action = $_REQUEST['action'] ?? '';

if ($action == "list_dtls") {

    $limit = (int)($_POST['limit'] ?? 10);
    $page  = 1;
    $start = 0;

    if (!empty($_POST['page']) && (int)$_POST['page'] > 1) {
        $page  = (int)$_POST['page'];
        $start = ($page - 1) * $limit;
    } elseif (isset($_SESSION['pgNum'])) {
        if ((int)($_POST['start'] ?? 0) == 0) {
            $start = 0;
        } else {
            $page  = (int)$_SESSION['pgNum'];
            $start = ($page - 1) * $limit;
        }
    }

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum']  = $page;

    $response  = [];
    $output    = "";
    $output1   = "";
    $wherecon  = "";
    $havingArr = [];

    // --- Sanitise inputs -----------------------------------------------
    $trnsprtId    = mysqli_real_escape_string($con, trim($_POST['trnsprtId']    ?? ''));
    $from_dt   = mysqli_real_escape_string($con, trim($_POST['from_dt']   ?? ''));
    $to_dt     = mysqli_real_escape_string($con, trim($_POST['to_dt']     ?? ''));
    $searchall = mysqli_real_escape_string($con, trim($_POST['searchall'] ?? ''));
    $col       = $_POST['col'] ?? '';
    $ord       = strtoupper($_POST['ord'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

    // Whitelist sortable columns to prevent injection
    $allowed_cols = ['s.transport_name', 'trnspCredit', 's.created_on'];
    if (!in_array($col, $allowed_cols)) {
        $col = '';
    }

    // --- Transport filter -----------------------------------------------
    if ($trnsprtId != "") {
        $wherecon .= " AND s.`id` = '$trnsprtId' ";
    }

    // --- Date filter ---------------------------------------------------
    // FIX: was using `p.created_on` but table alias is `s`
    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
        $tdt = date('Y-m-d', strtotime($to_dt))   . " 23:59:59";
        $wherecon .= " AND s.`created_on` BETWEEN '$fdt' AND '$tdt' ";
    } elseif ($from_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
        $wherecon .= " AND s.`created_on` >= '$fdt' ";
    } elseif ($to_dt != '') {
        $tdt = date('Y-m-d', strtotime($to_dt)) . " 23:59:59";
        $wherecon .= " AND s.`created_on` <= '$tdt' ";
    }

    // --- Search filter -------------------------------------------------
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                $searchall1 = $date->format('Y-m-d');
                $wherecon  .= " AND DATE(s.`created_on`) = '" . $searchall1 . "' ";
                $is_date    = true;
                break;
            }
        }
        if (!$is_date) {
            $clean_search = str_replace(',', '', $searchall);
            if (is_numeric($clean_search)) {
                $havingArr[] = "(COALESCE(scrl.trnsprt_crdt_lmt_amnt, 0) = '$clean_search')";
            } else {
                $wherecon .= " AND s.`transport_name` LIKE '%$searchall%' ";
            }
        }
    }

    // --- HAVING --------------------------------------------------------
    $havingcon = !empty($havingArr) ? " HAVING " . implode(" AND ", $havingArr) : "";

    // --- ORDER BY ------------------------------------------------------
    if ($col == '') {
        $order_by = "ORDER BY s.`id` DESC";
    } else {
        $order_by = "ORDER BY " . $col . " " . $ord;
    }

    // --- Base query ----------------------------------------------------
    $base_sql = "
        SELECT
            s.`id`           AS trns_id,
            s.`transport_name`,
            s.`created_on`,
            COALESCE(scrl.trnsprt_crdt_lmt_amnt, 0) AS transport_credit_amount
        FROM `prj_transport` s
        LEFT JOIN `fin_transport_credit_lmt` scrl
            ON scrl.id = (
                SELECT sc2.id
                FROM   fin_transport_credit_lmt sc2
                WHERE  sc2.transport_id      = s.id
                  AND  sc2.approve_status = 1
                  AND  CURDATE() BETWEEN sc2.fromdt AND sc2.exp_dt
                ORDER BY sc2.id DESC
                LIMIT 1
            )
        WHERE s.`status` = '1'
        $wherecon
        GROUP BY s.id
        $havingcon
        $order_by
    ";

    $result1    = mysqli_query($con, $base_sql);
    $total_data = mysqli_num_rows($result1);

    $filter_sql = $base_sql . " LIMIT $start, $limit";
    $result     = mysqli_query($con, $filter_sql);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $trns_id             = (int)$fetch->trns_id;
            $transport_name = htmlspecialchars($fetch->transport_name) . ' (' . $trns_id . ')';
            $transport_credit_amount  = number_format((float)$fetch->transport_credit_amount, 2);

            // Spinner placeholder for async-loaded columns
            $spinner = '<i class="fa fa-spinner fa-spin text-muted"></i>';

            $output .= '
            <tr class="export-transport-row" data-transport-id="' . $trns_id . '" data-credit-limit="' . $fetch->transport_credit_amount . '">
                <td><b>' . $i . '</b></td>
                <td class="text-left"><b>' . $transport_name . '</b></td>
                <td class="text-right crlim_'                  . $trns_id . '" id="crlim_'                  . $trns_id . '"><b>' . $transport_credit_amount . '</b></td>
                <td class="text-right TotPendingPayReq_'       . $trns_id . '" id="TotPendingPayReq_'       . $trns_id . '">' . $spinner . '</td>
                <td class="text-right ReqPendingAmountJrnlExp_' . $trns_id . '" id="ReqPendingAmountJrnlExp_' . $trns_id . '">' . $spinner . '</td>
                <td class="text-right ReqPendingAmountAdj_'    . $trns_id . '" id="ReqPendingAmountAdj_'    . $trns_id . '">' . $spinner . '</td>
                <td class="text-right TotPending4BankImport_'  . $trns_id . '" id="TotPending4BankImport_'  . $trns_id . '">' . $spinner . '</td>
                <td class="text-right TotPendingPayAssign_'    . $trns_id . '" id="TotPendingPayAssign_'    . $trns_id . '">' . $spinner . '</td>
                <td class="text-right DirectDebitPendingPay_'  . $trns_id . '" id="DirectDebitPendingPay_'  . $trns_id . '">' . $spinner . '</td>
                <td class="text-right Grandtotal_'             . $trns_id . '" id="Grandtotal_'             . $trns_id . '">' . $spinner . '</td>
                <td class="text-right DR_CR_Balance_'          . $trns_id . '" id="DR_CR_Balance_'          . $trns_id . '">' . $spinner . '</td>
                <td class="text-right transportBalance_'        . $trns_id . '" id="transportBalance_'        . $trns_id . '">' . $spinner . '</td>
                <td class="text-center">
                    <!-- FIX: added pendingApproval_ id so fetch_transportBalances() can find each row -->
                    <span id="pendingApproval_' . $trns_id . '" style="display:none;"></span>
                    <a href="TransporterAnomalyDetails.php?trns_id=' . $trns_id . '"
                       class="btn btn-success btn-xs ml-0 mr-1">
                        <i class="fa-solid fa-eye"></i> View
                    </a>
                </td>
            </tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="13" style="color:red;text-align:center;">Record Not Found</td></tr>';
    }

    // --- Pagination ----------------------------------------------------
    $end    = $limit * $page;
    $string = "Showing " . ($start + 1) . " to " . min($end, $total_data) . " of " . $total_data . " entries";

    $output1 = '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav><ul class="pagination">';

    $total_links = (int)ceil($total_data / $limit);
    $page_array  = [];

    if ($total_links > 4) {
        if ($page < 5) {
            for ($c = 1; $c <= 5 && $c <= $total_links; $c++) $page_array[] = $c;
            if ($total_links > 5) {
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        } else {
            $end_limit = $total_links - 5;
            $page_array[] = 1;
            $page_array[] = '...';
            if ($page > $end_limit) {
                for ($c = $end_limit; $c <= $total_links; $c++) $page_array[] = $c;
            } else {
                for ($c = $page - 1; $c <= $page + 1; $c++) $page_array[] = $c;
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($c = 1; $c <= $total_links; $c++) $page_array[] = $c;
    }

    $previous_link = ($page > 1)
        ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . ($page - 1) . '" onclick="navPage(' . ($page - 1) . ')">Previous</a></li>'
        : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';

    $next_link = ($page < $total_links)
        ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . ($page + 1) . '" onclick="navPage(' . ($page + 1) . ')">Next</a></li>'
        : '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';

    $page_link = '';
    foreach ($page_array as $p) {
        if ($p === '...') {
            $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
        } elseif ($p == $page) {
            $page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $p . ' <span class="sr-only">(current)</span></a></li>';
        } else {
            $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $p . '" onclick="navPage(' . $p . ')">' . $p . '</a></li>';
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '</ul></nav></div></div>';

    $response["tbl"]    = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
