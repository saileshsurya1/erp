<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('approval_report_helper.php');

if (session_id() == "") {
    session_start();
}

$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
if ($limit <= 0) {
    $limit = 10;
}

$page = 1;
if (!empty($_POST['page']) && (int)$_POST['page'] > 0) {
    $page = (int)$_POST['page'];
} elseif (isset($_SESSION['ewar_pgNum']) && (!isset($_POST['start']) || (int)$_POST['start'] !== 0)) {
    $page = (int)$_SESSION['ewar_pgNum'];
    if ($page < 1) {
        $page = 1;
    }
}

$_SESSION['ewar_maxRow'] = $limit;
$_SESSION['ewar_pgNum'] = $page;

$filters = array(
    'emp_id'        => isset($_POST['emp_id']) ? $_POST['emp_id'] : '',
    'dept_id'       => isset($_POST['dept_id']) ? $_POST['dept_id'] : '',
    'emp_status'    => isset($_POST['emp_status']) ? $_POST['emp_status'] : '1',
    'menu_id'       => isset($_POST['menu_id']) ? $_POST['menu_id'] : '',
    'position_type' => isset($_POST['position_type']) ? $_POST['position_type'] : '',
    'approval_type' => isset($_POST['approval_type']) ? $_POST['approval_type'] : '',
    'search'        => isset($_POST['search']) ? $_POST['search'] : '',
    'sort_col'      => isset($_POST['sort_col']) ? $_POST['sort_col'] : 'total_menus',
    'sort_dir'      => isset($_POST['sort_dir']) ? $_POST['sort_dir'] : 'DESC',
);

$context = ewar_loadApprovalContext($con);
$positions = $context['positions'];
$approvalTypes = $context['approval_types'];
$allRows = ewar_getEmployeeReportRows($con, $filters, $context);

$totalData = count($allRows);
$totalPages = ($limit > 0) ? (int)ceil($totalData / $limit) : 1;
if ($totalPages < 1) {
    $totalPages = 1;
}
if ($page > $totalPages) {
    $page = $totalPages;
    $_SESSION['ewar_pgNum'] = $page;
}
$start = ($page - 1) * $limit;
$pagedRows = array_slice($allRows, $start, $limit);

$colCount = 6 + count($positions);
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

        $totalMenusHtml = (string)(int)$row['total_menus'];
        $totalStagesHtml = (string)(int)$row['total_stages'];

        $output .= '<tr>';
        $output .= '<td class="text-center">' . $i . '</td>';
        $output .= '<td class="text-left"><b>' . htmlspecialchars($row['fullname']) . '</b> ' . $statusBadge . $empMeta . '</td>';
        $output .= '<td class="text-center">' . $totalMenusHtml . '</td>';
        $output .= '<td class="text-center">' . $totalStagesHtml . '</td>';

        foreach ($positions as $abbr => $posName) {
            $cnt = isset($row['pos_menu_counts'][$abbr]) ? (int)$row['pos_menu_counts'][$abbr] : 0;
            if ($cnt > 0) {
                $output .= '<td class="text-center" title="' . htmlspecialchars($posName) . '">' . $cnt . '</td>';
            } else {
                $output .= '<td class="text-center text-muted">0</td>';
            }
        }

        $typeItems = array();
        $shortTypeNames = array(
            'IND_NP'   => 'Ind(NP)',
            'PARALLEL' => 'Parallel',
            'POS_NP'   => 'Pos(NP)',
            'JP'       => 'JP',
            'SP'       => 'SP',
        );
        $seq = 1;
        foreach ($approvalTypes as $tCode => $tLabel) {
            $tCnt = isset($row['type_menu_counts'][$tCode]) ? (int)$row['type_menu_counts'][$tCode] : 0;
            if ($tCnt > 0) {
                $short = isset($shortTypeNames[$tCode]) ? $shortTypeNames[$tCode] : $tCode;
                $typeItems[] = '<div style="white-space:nowrap;" title="' . htmlspecialchars($tLabel) . '">' . $seq . '. ' . htmlspecialchars($short) . ': ' . $tCnt . '</div>';
                $seq++;
            }
        }
        $typeSummaryHtml = !empty($typeItems) ? implode('', $typeItems) : '<span class="text-muted">None</span>';

        $output .= '<td class="text-left" style="min-width:160px;">' . $typeSummaryHtml . '</td>';
        $output .= '<td class="text-center" style="white-space:nowrap;">
            <a href="employee_wise_approval_view.php?emp_id=' . $empId . '" class="btn btn-primary btn-xs mb-1" title="View Approval Menu Details"><i class="fa fa-eye"></i> View</a>
        </td>';
        $output .= '</tr>';
        $i++;
    }
} else {
    $output .= '<tr><td colspan="' . $colCount . '" class="text-center text-danger"><b>NO RECORDS FOUND...</b></td></tr>';
}

$pgHtml = ewar_buildPaginationHtml($totalData, $limit, $page, $start, 'navPage');

header('Content-Type: application/json; charset=utf-8');
echo json_encode(array(
    'tbl'        => $output,
    'pgHtml'     => $pgHtml,
    'total_rows' => $totalData,
));
exit();
