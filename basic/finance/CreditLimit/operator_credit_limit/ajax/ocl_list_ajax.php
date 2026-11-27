<?php
require_once('../../../../config.php');
require_once('../../../../auth.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../classes/OCLListFunction.php');
include_once('../classes/OCLPagination.php');

header('Content-Type: application/json; charset=utf-8');

$session_id = (int)$_SESSION['ERP_SESS_ID'];

$OCLListFunction = new OCLListFunction($con, $session_id);
$OCLPagination   = new OCLPagination();

$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$limit = max(1, min($limit, 100));

$pageName = $_POST['pageName'] ?? '';
$tab = $_POST['tab'] ?? '';

$pageSessions = [
    'My_Credit_Limit' => 'pg_my_ocl',
    'All_Credit_Limit' => 'pg_all_ocl',
    'Pending_Credit_Limit' => 'pg_pending_ocl'
];

$page = isset($pageSessions[$pageName]) ? ($_SESSION[$pageSessions[$pageName]] ?? 1) : 1;
list($page, $start) = $OCLPagination->limitOffsetPagination($limit, $page);

$response = ['status' => 'success', 'tbl' => [], 'pgHtml' => ''];

$query = $OCLListFunction->getOCLBaseQuery($pageName, $tab);

if (!$query) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid page name.']);
    exit;
}

$searchSql = trim($_POST['query'] ?? '');
$query .= ' ' . $searchSql;

$isPending = ($tab == 'pending');
$rows = [];
$total_data = 0;

$url = "finance/CreditLimit/operator_credit_limit/pending_credit_limit.php";
$menuid = getMenuById($con, $url);

if ($pageName == "My_Credit_Limit" || $pageName == "All_Credit_Limit") {
    $countResult = mysqli_query($con, $query);

    if (!$countResult) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Unable to count records.']);
        exit;
    }
    $total_data = mysqli_num_rows($countResult);
    mysqli_free_result($countResult);

    $filter_query = $query . " LIMIT $start, $limit";
    $statement = mysqli_query($con, $filter_query);
    if (!$statement) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Unable to fetch records.']);
        exit;
    }
    if ($total_data > 0) {
        if ($pageName == "All_Credit_Limit") {
            $maxStage = getmaxStage($con, "fin_optr_credit_limit_history", "stage");
        }
        while ($fetch = mysqli_fetch_object($statement)) {
            $row = $OCLListFunction->getRowDataAllMy($fetch, $menuid, $pageName);

            if (!empty($row)) {

                if ($pageName == "All_Credit_Limit") {
                    $delay_td = getApprover_delay_dynamic_td($row['delay_approver_array'], $maxStage);
                    $row['delay_td'] = $delay_td;
                }
                $rows[] = $row;
            }
        }
    }
    mysqli_free_result($statement);
} elseif ($pageName == "Pending_Credit_Limit") {
    $cacheKey = 'ocl_pending_' . md5($session_id . $pageName . $tab . $query);
    if (isset($_SESSION[$cacheKey])) {
        // For getting pending records from session cache
        $rows = $_SESSION[$cacheKey];
    } else {
        $statement = mysqli_query($con, $query);
        if (!$statement) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Unable to fetch records.']);
            exit;
        }
        while ($fetch = mysqli_fetch_object($statement)) {
            $row = $OCLListFunction->getRowDataPending($fetch, $menuid, $isPending);

            if (!empty($row)) {
                $rows[] = $row;
            }
        }
        mysqli_free_result($statement);
        $_SESSION[$cacheKey] = $rows;
    }

    $total_data = count($rows);
    $rows = array_slice($rows, $start, $limit);
}

$response['tbl'] = $rows;

if ($pageName != '') {
    $response['pgHtml'] = $OCLPagination->endPartPagination($page, $limit, $total_data, $start);
}

echo json_encode($response);
exit;
