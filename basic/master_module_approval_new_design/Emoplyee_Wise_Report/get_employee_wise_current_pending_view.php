<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('current_pending_helper.php');

if (session_id() == "") {
    session_start();
}

try {
    $empId = isset($_POST['emp_id']) ? (int)$_POST['emp_id'] : 0;
    $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 25;
    if ($limit <= 0) {
        $limit = 25;
    }

    $page = 1;
    if (!empty($_POST['page']) && (int)$_POST['page'] > 0) {
        $page = (int)$_POST['page'];
    }

    $filters = array(
        'module_name'    => isset($_POST['module_name']) ? $_POST['module_name'] : '',
        'pending_filter' => isset($_POST['pending_filter']) ? $_POST['pending_filter'] : 'has_pending',
        'search'         => isset($_POST['search']) ? $_POST['search'] : '',
        'sort_col'       => isset($_POST['sort_col']) ? $_POST['sort_col'] : 'pending_count',
        'sort_dir'       => isset($_POST['sort_dir']) ? $_POST['sort_dir'] : 'DESC',
    );

    $forceRefresh = !empty($_POST['refresh']);
    $pendingData = ecpr_computeCurrentPendingData($con, '', '', $forceRefresh);
    $filteredRows = ecpr_getEmployeeMenuWiseRows($empId, $filters, $pendingData);

    $totalData = count($filteredRows);
    $totalPages = ($limit > 0) ? (int)ceil($totalData / $limit) : 1;
    if ($totalPages < 1) {
        $totalPages = 1;
    }
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $start = ($page - 1) * $limit;
    $pagedRows = array_slice($filteredRows, $start, $limit);

    $output = '';
    if ($totalData > 0) {
        $i = $start + 1;
        foreach ($pagedRows as $row) {
            $cnt = (int)$row['pending_count'];
            $cntBadge = ($cnt > 0)
                ? '<span class="badge" style="background-color:#d9534f;font-size:12px;">' . $cnt . '</span>'
                : '<span class="badge" style="background-color:#999;">0</span>';

            $menuLinkHtml = ($row['url'] != '')
                ? '<a href="' . htmlspecialchars(SITE_URL . '/basic/' . $row['url']) . '" target="_blank" class="btn btn-info btn-xs"><i class="fa fa-external-link"></i> Open Menu</a>'
                : '<span class="text-muted">-</span>';

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td><span class="label label-primary">' . htmlspecialchars($row['module']) . '</span></td>';
            $output .= '<td><b>' . htmlspecialchars($row['label']) . '</b></td>';
            // $output .= '<td><small class="text-muted">' . htmlspecialchars($row['url']) . '</small></td>';
            $output .= '<td class="text-center">' . $cntBadge . '</td>';
            // $output .= '<td class="text-center">' . $menuLinkHtml . '</td>';
            $output .= '</tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="6" class="text-center text-danger"><b>NO PENDING MENUS FOUND FOR SELECTED FILTERS...</b></td></tr>';
    }

    $pgHtml = ewar_buildPaginationHtml($totalData, $limit, $page, $start, 'navPage');

    if (ob_get_length() !== false) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'tbl'          => $output,
        'pgHtml'       => $pgHtml,
        'total_rows'   => $totalData,
        'refreshed_at' => isset($pendingData['refreshed_label']) ? $pendingData['refreshed_label'] : date('d-m-Y h:i:s A'),
    ));
} catch (Throwable $e) {
    if (ob_get_length() !== false) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'tbl'        => '<tr><td colspan="6" class="text-center text-danger"><b>Error loading details:</b> ' . htmlspecialchars($e->getMessage()) . '</td></tr>',
        'pgHtml'     => '',
        'total_rows' => 0,
        'error_msg'  => $e->getMessage(),
    ));
}
exit();
