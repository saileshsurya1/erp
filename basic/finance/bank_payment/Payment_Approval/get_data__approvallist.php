<?php
require_once('../../../auth.php');
require_once('../../../config.php');

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);   // warning JS ke andar print na ho
error_reporting(E_ALL);

function esc($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function getDtls($con, $field, $table, $id) {
    $allowed = ['prj_organisation' => 'organisation', 'mstr_emp' => 'fullname'];
    if (!isset($allowed[$table])) return '';
    $id = mysqli_real_escape_string($con, (string)$id);
    $field = $allowed[$table];
    $result = mysqli_query($con, "SELECT `$field` FROM `$table` WHERE id='$id' LIMIT 1");
    if ($result && $row = mysqli_fetch_assoc($result)) return $row[$field] ?? '';
    return '';
}

function getdateformat($con) {
    $result = mysqli_query($con, "SELECT `value` FROM site_setting_tbl WHERE `code`='df' LIMIT 1");
    if ($result && $row = mysqli_fetch_assoc($result)) return $row['value'] ?: 'd-m-Y';
    return 'd-m-Y';
}

$query = trim($_POST['query'] ?? '');
$start = max(0, (int)($_POST['start'] ?? 0));
$limit = max(1, min(100, (int)($_POST['limit'] ?? 10)));

if ($query === '') {
    echo json_encode(['rows' => '<tr><td colspan="18" class="text-center">No query received</td></tr>', 'pagination' => '']);
    exit;
}

$countQuery = preg_replace('/\s+ORDER\s+BY\s+[\s\S]*$/i', '', $query);
$countResult = mysqli_query($con, "SELECT COUNT(*) AS total FROM ($countQuery) AS count_data");

if (!$countResult) {
    error_log(mysqli_error($con));
    echo json_encode(['rows' => '<tr><td colspan="18" class="text-center">Unable to fetch records</td></tr>', 'pagination' => '']);
    exit;
}

$totalRecords = (int)(mysqli_fetch_assoc($countResult)['total'] ?? 0);
$totalPages = (int)ceil($totalRecords / $limit);

$result = mysqli_query($con, rtrim($query) . " LIMIT $start, $limit");

if (!$result) {
    error_log(mysqli_error($con));
    echo json_encode(['rows' => '<tr><td colspan="18" class="text-center">Unable to fetch records</td></tr>', 'pagination' => '']);
    exit;
}

$dateFormat = getdateformat($con);
$output = '';
$i = $start + 1;

while ($r = mysqli_fetch_object($result)) {
    $org = !empty($r->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', $r->organisation_id) : 'Not Available';
    $requestBy = !empty($r->request_by) ? getDtls($con, 'fullname', 'mstr_emp', $r->request_by) : 'Not Available';
    $paymentBy = !empty($r->payment_by) ? getDtls($con, 'fullname', 'mstr_emp', $r->payment_by) : 'Not Available';

    // $requestDate = !empty($r->request_date) ? date($dateFormat, strtotime($r->request_date)) : '';
    $requestDate = (!empty($r->request_date) && strtotime($r->request_date) && strtotime($r->request_date) > 0) ? date($dateFormat, strtotime($r->request_date)) : 'Not Available';
    $transactionDate = !empty($r->transaction_date) ? date($dateFormat, strtotime($r->transaction_date)) : '';
    $ibl = $r->IBLRefNo ?? '';
    $batch = !empty($r->batch_num) ? '<br><span style="color:maroon;font-weight:600;">(' . esc($r->batch_num) . ')</span>' : '';

    $output .= '<tr>';
    $output .= '<td class="text-center">' . $i++ . '</td>';
    $output .= '<td>' . esc($org) . '</td>';
    $output .= '<td class="text-center">' . esc($r->request_number ?? '') . '</td>';
    $output .= '<td class="text-center">' . esc($r->request_for ?? 'Not Available') . '</td>';
    $output .= '<td class="text-center">' . esc($requestBy) . '</td>';
    $output .= '<td class="text-center">' . esc($requestDate) . '</td>';
    $output .= '<td class="text-center" style="color:blue;font-weight:800;">' . esc($r->request_amount ?? '') . '</td>';
    $output .= '<td class="text-center">' . esc($r->bene_ficiary_name ?? '') . '</td>';
    $output .= '<td class="text-center">' . esc($r->bene_ficiary_account_number ?? '') . '</td>';
    $output .= '<td class="text-center" style="color:blue;font-weight:800;">' . esc($r->debit_account ?? '') . '</td>';
    $output .= '<td class="text-center" style="color:#006400;font-weight:800;">' . esc($r->customer_refnum ?? '') . '</td>';
    $output .= '<td class="text-center">' . esc($transactionDate) . '</td>';
    $output .= '<td class="text-center" style="color:#006400;font-weight:800;">' . esc($ibl) . $batch . '</td>';
    $output .= '<td class="text-center">' . esc($r->status_code ?? '') . '</td>';
    $output .= '<td class="text-center">' . esc($r->status_description ?? '') . '</td>';
    $output .= '<td class="text-center">' . esc($r->payment_mode ?? '') . '</td>';
    $output .= '<td class="text-center">' . esc($paymentBy) . '</td>';

    $account = $r->debit_account ?? '';
    $id = (int)($r->id ?? 0);
    $customerRef = $r->customer_refnum ?? '';
    $customerId = $r->customer_id ?? '';

    if ($account === '920030057733759') {
    $output .= '<td class="text-center"><a class="btn btn-warning mr-1" onclick="checkaxisstatusfunction(' . htmlspecialchars(json_encode((string)$customerRef), ENT_QUOTES, 'UTF-8') . ',' . htmlspecialchars(json_encode((string)$id), ENT_QUOTES, 'UTF-8') . ')" style="cursor:pointer;font-size:12px">Check Payment Status</a></td>';

} elseif ($account === '61500500000028' || $account === '61500200000013') {
    $output .= '<td class="text-center"><a class="btn btn-warning mr-1" onclick="checkBobstatusfunction(' . htmlspecialchars(json_encode((string)$customerRef), ENT_QUOTES, 'UTF-8') . ',' . htmlspecialchars(json_encode((string)$transactionDate), ENT_QUOTES, 'UTF-8') . ',' . htmlspecialchars(json_encode((string)$id), ENT_QUOTES, 'UTF-8') . ')" style="cursor:pointer;font-size:12px">Check Payment Status</a></td>';

} else {
    $output .= '<td class="text-center"><a class="btn btn-warning mr-1" onclick="checkstatusfunction(' . htmlspecialchars(json_encode((string)$ibl), ENT_QUOTES, 'UTF-8') . ',' . htmlspecialchars(json_encode((string)$customerId), ENT_QUOTES, 'UTF-8') . ')" style="cursor:pointer;font-size:12px">Check Payment Status</a></td>';
}

    $output .= '</tr>';
}

if ($totalRecords === 0) {
    $output = '<tr><td colspan="18" class="text-center">No Records Found</td></tr>';
}

$pagination = '';

if ($totalPages > 1) {
    $page = floor($start / $limit) + 1;
    $prev = max(0, $start - $limit);
    $next = $start + $limit;

    $pagination .= '<button class="btn btn-default btn-sm" onclick="load_data(null,' . $prev . ',null)" ' . ($start == 0 ? 'disabled' : '') . '>Previous</button>';
    $pagination .= '<span style="margin:0 12px;">Page ' . $page . ' of ' . $totalPages . ' (Total: ' . $totalRecords . ')</span>';
    $pagination .= '<button class="btn btn-default btn-sm" onclick="load_data(null,' . $next . ',null)" ' . ($next >= $totalRecords ? 'disabled' : '') . '>Next</button>';
}

echo json_encode(['rows' => $output, 'pagination' => $pagination, 'total_records' => $totalRecords]);
exit;
?>
