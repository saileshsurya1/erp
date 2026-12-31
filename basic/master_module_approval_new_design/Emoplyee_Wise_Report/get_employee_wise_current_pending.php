<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('current_pending_helper.php');

if (session_id() == "") {
    session_start();
}

try {
    $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
    if ($limit <= 0) {
        $limit = 10;
    }

    $page = 1;
    if (!empty($_POST['page']) && (int)$_POST['page'] > 0) {
        $page = (int)$_POST['page'];
    } elseif (isset($_SESSION['ecpr_pgNum']) && (!isset($_POST['start']) || (int)$_POST['start'] !== 0)) {
        $page = (int)$_SESSION['ecpr_pgNum'];
        if ($page < 1) {
            $page = 1;
        }
    }

    $_SESSION['ecpr_maxRow'] = $limit;
    $_SESSION['ecpr_pgNum'] = $page;

    $filters = array(
        'emp_id'         => isset($_POST['emp_id']) ? $_POST['emp_id'] : '',
        'dept_id'        => isset($_POST['dept_id']) ? $_POST['dept_id'] : '',
        'module_name'    => isset($_POST['module_name']) ? $_POST['module_name'] : '',
        'menu_key'       => isset($_POST['menu_key']) ? $_POST['menu_key'] : '',
        'pending_filter' => isset($_POST['pending_filter']) ? $_POST['pending_filter'] : 'all',
        'emp_status'     => isset($_POST['emp_status']) ? $_POST['emp_status'] : '1',
        'search'         => isset($_POST['search']) ? $_POST['search'] : '',
        'sort_col'       => isset($_POST['sort_col']) ? $_POST['sort_col'] : 'total_pending',
        'sort_dir'       => isset($_POST['sort_dir']) ? $_POST['sort_dir'] : 'DESC',
    );

    $forceRefresh = !empty($_POST['refresh']);
    $pendingData = ecpr_computeCurrentPendingData($con, $filters['module_name'], $filters['menu_key'], $forceRefresh);
    $menusByKey = $pendingData['menus_by_key'];
    $allRows = ecpr_getEmployeePendingRows($con, $filters, $pendingData);

    $withPendingRows = 0;
    $grandPending = 0;
    foreach ($allRows as $r) {
        if ((int)$r['total_pending'] > 0) {
            $withPendingRows++;
            $grandPending += (int)$r['total_pending'];
        }
    }

    $totalData = count($allRows);
    $totalPages = ($limit > 0) ? (int)ceil($totalData / $limit) : 1;
    if ($totalPages < 1) {
        $totalPages = 1;
    }
    if ($page > $totalPages) {
        $page = $totalPages;
        $_SESSION['ecpr_pgNum'] = $page;
    }
    $start = ($page - 1) * $limit;
    $pagedRows = array_slice($allRows, $start, $limit);

    $colCount = 6;
    $output = '';

    if ($totalData > 0) {
        $i = $start + 1;
        foreach ($pagedRows as $row) {
            $empId = (int)$row['id'];
            $statusLabel = ewar_formatEmpStatusLabel($row['status']);
            if ($row['status'] == '1') {
                $statusBadge = '<span class="label label-success">' . htmlspecialchars($statusLabel) . '</span>';
            } elseif ($row['status'] == '2') {
                $statusBadge = '<span class="label label-warning">' . htmlspecialchars($statusLabel) . '</span>';
            } else {
                $statusBadge = '<span class="label label-danger">' . htmlspecialchars($statusLabel) . '</span>';
            }

            $empMetaParts = array();
            if ($row['employee_code'] != '') {
                $empMetaParts[] = htmlspecialchars($row['employee_code']);
            }
            if ($row['designation'] != '') {
                $empMetaParts[] = htmlspecialchars($row['designation']);
            }
            if ($row['dept_name'] != '') {
                $empMetaParts[] = htmlspecialchars($row['dept_name']);
            }
            $empMeta = !empty($empMetaParts) ? '<br><small class="text-muted">' . implode(' | ', $empMetaParts) . '</small>' : '';

            if ($row['pending_menus'] > 0) {
                $pendingMenusBadge = '<span class="badge" style="background-color:#337ab7;font-size:12px;">' . (int)$row['pending_menus'] . '</span>';
            } else {
                $pendingMenusBadge = '<span class="badge" style="background-color:#bbb;">0</span>';
            }

            if ($row['total_pending'] > 0) {
                $totalPendingBadge = '<span class="badge" style="background-color:#d9534f;font-size:12px;">' . (int)$row['total_pending'] . '</span>';
            } else {
                $totalPendingBadge = '<span class="badge" style="background-color:#999;">0</span>';
            }

            $breakdownHtml = ecpr_formatMenuBreakdownHtml($row['menu_counts'], $menusByKey, $empId, 8);

            $viewUrl = 'employee_wise_current_pending_view.php?emp_id=' . $empId;
            if ($filters['module_name'] != '') {
                $viewUrl .= '&module_name=' . urlencode($filters['module_name']);
            }

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-left"><b>' . htmlspecialchars($row['fullname']) . '</b> ' . $statusBadge . $empMeta . '</td>';
            $output .= '<td class="text-center">' . $pendingMenusBadge . '</td>';
            $output .= '<td class="text-center">' . $totalPendingBadge . '</td>';
            $output .= '<td class="text-left" style="min-width:280px;">' . $breakdownHtml . '</td>';
            $output .= '<td class="text-center" style="white-space:nowrap;">
                <a href="' . htmlspecialchars($viewUrl) . '" class="btn btn-primary btn-xs mb-1" title="View Menu Wise Current Pending Details"><i class="fa fa-eye"></i> View</a>
            </td>';
            $output .= '</tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="' . $colCount . '" class="text-center text-danger"><b>NO RECORDS FOUND...</b></td></tr>';
    }

    $pgHtml = ewar_buildPaginationHtml($totalData, $limit, $page, $start, 'navPage');

    if (ob_get_length() !== false) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'tbl'               => $output,
        'pgHtml'            => $pgHtml,
        'total_rows'        => $totalData,
        'with_pending_rows' => $withPendingRows,
        'grand_pending'     => $grandPending,
        'refreshed_at'      => isset($pendingData['refreshed_label']) ? $pendingData['refreshed_label'] : date('d-m-Y h:i:s A'),
    ));
} catch (Throwable $e) {
    if (ob_get_length() !== false) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'tbl'        => '<tr><td colspan="6" class="text-center text-danger"><b>Error loading data:</b> ' . htmlspecialchars($e->getMessage()) . '</td></tr>',
        'pgHtml'     => '',
        'total_rows' => 0,
        'error_msg'  => $e->getMessage(),
    ));
}
exit();
