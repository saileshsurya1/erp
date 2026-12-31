<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('approval_report_helper.php');

if (session_id() == "") {
    session_start();
}

$empId = isset($_POST['emp_id']) ? (int)$_POST['emp_id'] : 0;
$section = isset($_POST['section']) ? trim((string)$_POST['section']) : 'menus';
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 25;
if ($limit <= 0) {
    $limit = 25;
}

$page = 1;
if (!empty($_POST['page']) && (int)$_POST['page'] > 0) {
    $page = (int)$_POST['page'];
}

$context = ewar_loadApprovalContext($con);
$summary = ewar_computeEmployeeApprovals($empId, $context);

$output = '';
$pgHtml = '';
$totalData = 0;

if ($section == 'positions') {
    $posFilters = array(
        'pos_filter' => isset($_POST['pos_filter']) ? $_POST['pos_filter'] : '',
        'pos_search' => isset($_POST['pos_search']) ? $_POST['pos_search'] : '',
    );
    $filteredPos = ewar_filterEmployeeHeldPositions($summary['held_position_rows'], $posFilters);
    $totalData = count($filteredPos);
    $totalPages = ($limit > 0) ? (int)ceil($totalData / $limit) : 1;
    if ($totalPages < 1) {
        $totalPages = 1;
    }
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $start = ($page - 1) * $limit;
    $pagedPos = array_slice($filteredPos, $start, $limit);

    if ($totalData > 0) {
        $i = $start + 1;
        foreach ($pagedPos as $row) {
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center"><span class="label label-info">' . htmlspecialchars($row['abbr']) . '</span></td>';
            $output .= '<td><b>' . htmlspecialchars($row['position_name']) . '</b></td>';
            $output .= '<td>' . htmlspecialchars($row['scope_label']) . '</td>';
            $output .= '<td>' . htmlspecialchars($row['extra_details']) . '</td>';
            $output .= '<td>' . htmlspecialchars($row['assigned_by']) . '</td>';
            $output .= '<td class="text-center">' . htmlspecialchars($row['assigned_on']) . '</td>';
            $output .= '<td class="text-center"><a href="' . htmlspecialchars($row['view_url']) . '" target="_blank" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a></td>';
            $output .= '</tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="8" class="text-center text-danger"><b>NO ASSIGNED POSITIONS / AUTHORITIES FOUND...</b></td></tr>';
    }

    $pgHtml = ewar_buildPaginationHtml($totalData, $limit, $page, $start, 'navPosPage');
} else {
    $filters = array(
        'main_menu_id'  => isset($_POST['main_menu_id']) ? $_POST['main_menu_id'] : '',
        'approval_type' => isset($_POST['approval_type']) ? $_POST['approval_type'] : '',
        'position_type' => isset($_POST['position_type']) ? $_POST['position_type'] : '',
        'search'        => isset($_POST['search']) ? $_POST['search'] : '',
    );

    $filtered = ewar_filterEmployeeAssignments($summary['assignments'], $filters);
    $totalData = count($filtered);
    $totalPages = ($limit > 0) ? (int)ceil($totalData / $limit) : 1;
    if ($totalPages < 1) {
        $totalPages = 1;
    }
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $start = ($page - 1) * $limit;
    $pagedRows = array_slice($filtered, $start, $limit);

    $typeBadgeColors = array(
        'IND_NP'   => '#5cb85c',
        'PARALLEL' => '#0275d8',
        'POS_NP'   => '#5bc0de',
        'JP'       => '#f0ad4e',
        'SP'       => '#6f42c1',
    );

    if ($totalData > 0) {
        $i = $start + 1;
        foreach ($pagedRows as $row) {
            $badgeColor = isset($typeBadgeColors[$row['approval_type_code']]) ? $typeBadgeColors[$row['approval_type_code']] : '#777';
            $roleText = htmlspecialchars($row['role_abbr']) . ' - ' . htmlspecialchars($row['role_name']);
            if ($row['group_id'] != '') {
                $roleText .= ' <span class="label label-default">Group ' . htmlspecialchars($row['group_id']) . '</span>';
            }
            $menuLinkHtml = ($row['menu_link'] != '') ? '<br><small class="text-muted">' . htmlspecialchars($row['menu_link']) . '</small>' : '';

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td>' . htmlspecialchars($row['module_name']) . '</td>';
            $output .= '<td>' . htmlspecialchars($row['sub_module_name']) . '</td>';
            $output .= '<td><b><a href="../approval_view.php?id=' . (int)$row['matrix_id'] . '" target="_blank" title="Open Approval Matrix Details">' . htmlspecialchars($row['menu_name']) . '</a></b>' . $menuLinkHtml . '</td>';
            $output .= '<td class="text-center">' . htmlspecialchars($row['cash_range']) . '</td>';
            $output .= '<td class="text-center"><span class="label label-primary">' . htmlspecialchars($row['stage_no_label']) . '</span></td>';
            $output .= '<td>' . htmlspecialchars($row['stage_name']) . '</td>';
            $output .= '<td class="text-center"><span class="label" style="background-color:' . $badgeColor . ';">' . htmlspecialchars($row['approval_type_label']) . '</span></td>';
            $output .= '<td>' . $roleText . '</td>';
            $output .= '<td>' . htmlspecialchars($row['scope_details']) . '</td>';
            $output .= '<td class="text-center">' . htmlspecialchars($row['tat']) . '</td>';
            $output .= '<td>' . htmlspecialchars($row['remarks']) . '</td>';
            $output .= '</tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="12" class="text-center text-danger"><b>NO APPROVAL MENU ASSIGNMENTS FOUND...</b></td></tr>';
    }

    $pgHtml = ewar_buildPaginationHtml($totalData, $limit, $page, $start, 'navPage');
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(array(
    'tbl'    => $output,
    'pgHtml' => $pgHtml,
    'total'  => $totalData,
));
exit();
