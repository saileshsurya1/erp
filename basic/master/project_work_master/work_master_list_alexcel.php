<?php
require_once('../../auth.php');
require_once('../../config.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function wmExportEsc($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function wmExportDateSearch($value) {
    $value = trim((string)$value);
    if ($value === '') return null;
    $formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
    foreach ($formats as $format) {
        $date = DateTime::createFromFormat('!' . $format, $value);
        if ($date && $date->format($format) === $value) return $date->format('Y-m-d');
    }
    return null;
}

function wmExportFetch($con, $ignoreFilters = false) {
    $where = [];
    $types = '';
    $params = [];

    if (!$ignoreFilters) {
        $orgId = trim((string)($_GET['org_id'] ?? ''));
        $project = trim((string)($_GET['project'] ?? ''));
        $from = trim((string)($_GET['from_dt'] ?? ''));
        $to = trim((string)($_GET['to_dt'] ?? ''));
        $createdBy = trim((string)($_GET['createby'] ?? ''));
        $search = trim((string)($_GET['searchall'] ?? ''));

        if ($orgId !== '' && ctype_digit($orgId) && (int)$orgId > 0) {
            $where[] = 'w.org_id = ?';
            $types .= 'i';
            $params[] = (int)$orgId;
        }
        if ($project !== '') {
            $where[] = 'p.pname = ?';
            $types .= 's';
            $params[] = $project;
        }
        if ($createdBy !== '' && ctype_digit($createdBy) && (int)$createdBy > 0) {
            $where[] = 'w.created_by = ?';
            $types .= 'i';
            $params[] = (int)$createdBy;
        }
        if ($from !== '' && $to !== '') {
            $fromDate = wmExportDateSearch($from);
            $toDate = wmExportDateSearch($to);
            if ($fromDate && $toDate) {
                $where[] = 'DATE(w.created_on) BETWEEN ? AND ?';
                $types .= 'ss';
                $params[] = $fromDate;
                $params[] = $toDate;
            }
        } elseif ($from !== '') {
            $fromDate = wmExportDateSearch($from);
            if ($fromDate) {
                $where[] = 'DATE(w.created_on) >= ?';
                $types .= 's';
                $params[] = $fromDate;
            }
        } elseif ($to !== '') {
            $toDate = wmExportDateSearch($to);
            if ($toDate) {
                $where[] = 'DATE(w.created_on) <= ?';
                $types .= 's';
                $params[] = $toDate;
            }
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $searchDate = wmExportDateSearch($search);
            $searchParts = [
                'w.unique_id LIKE ?',
                'p.pname LIKE ?',
                'o.organisation LIKE ?',
                'e.fullname LIKE ?',
                'w.remark LIKE ?',
                'CAST(w.id AS CHAR) LIKE ?',
                'CAST(w.project_id AS CHAR) LIKE ?'
            ];
            $where[] = '(' . implode(' OR ', $searchParts) .
                ($searchDate ? ' OR DATE(w.created_on) = ?' : '') . ')';
            $types .= str_repeat('s', count($searchParts));
            for ($i = 0; $i < count($searchParts); $i++) $params[] = $like;
            if ($searchDate) {
                $types .= 's';
                $params[] = $searchDate;
            }
        }
    }

    $sql = "
        SELECT
            w.id,
            w.unique_id,
            w.project_id,
            w.org_id,
            w.created_by,
            w.created_on,
            w.remark,
            p.pname AS project_name,
            o.organisation AS organisation_name,
            e.fullname AS creator_name
        FROM prj_work_master w
        LEFT JOIN prj_project p ON p.id = w.project_id
        LEFT JOIN prj_organisation o ON o.id = w.org_id
        LEFT JOIN mstr_emp e ON e.id = w.created_by
    ";
    if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
    $sql .= ' ORDER BY w.created_on DESC, w.id DESC';

    $stmt = $con->prepare($sql);
    if ($types !== '') {
        $bind = [$types];
        foreach ($params as $key => $value) $bind[] = &$params[$key];
        call_user_func_array([$stmt, 'bind_param'], $bind);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $records = [];
    $ids = [];
    while ($row = $result->fetch_assoc()) {
        $row['materials'] = [];
        $records[(int)$row['id']] = $row;
        $ids[] = (int)$row['id'];
    }
    $stmt->close();

    if ($ids) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $materialSql = "
            SELECT wm.work_master_id, wm.material_id, wm.alias, wm.hsn_code, wm.uom,
                   pm.material_name
            FROM prj_work_material wm
            LEFT JOIN prj_material pm ON pm.id = wm.material_id
            WHERE wm.work_master_id IN ($placeholders)
            ORDER BY wm.work_master_id, wm.id
        ";
        $materialStmt = $con->prepare($materialSql);
        $idTypes = str_repeat('i', count($ids));
        $idParams = $ids;
        $bind = [$idTypes];
        foreach ($idParams as $key => $value) $bind[] = &$idParams[$key];
        call_user_func_array([$materialStmt, 'bind_param'], $bind);
        $materialStmt->execute();
        $materialResult = $materialStmt->get_result();
        while ($material = $materialResult->fetch_assoc()) {
            $parentId = (int)$material['work_master_id'];
            if (isset($records[$parentId])) $records[$parentId]['materials'][] = $material;
        }
        $materialStmt->close();
    }
    return array_values($records);
}

function wmExportDate($value) {
    return !empty($value) && strtotime($value) ? date('d-m-Y H:i:s', strtotime($value)) : '';
}
?>

<?php
try {
    // Follow the reference export: apply the selected filters, but export every matching record without pagination.
    $records = wmExportFetch($con, false);
    $filename = 'Work_Master_All_Details_' . date('Ymd_His') . '.xls';
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    echo "\xEF\xBB\xBF";
} catch (Throwable $e) {
    error_log('Work Master All Excel Export Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to export all Work Master details. Check the server error log.');
}
?>
<html><head><meta charset="UTF-8"><style>
body{font-family:Arial,sans-serif;font-size:11px}
table{width:100%;border-collapse:collapse;margin-bottom:12px}
th,td{border:1px solid #333;padding:6px;vertical-align:top}
th{background:#d9ead3;font-weight:bold}
.title{background:#cfe2f3;font-size:15px;text-align:center}
.sub{background:#eee}
</style></head><body>
<table>
<tr><th colspan="12" class="title">Project-Wise Work Master – All Records and Material Details</th></tr>
<tr>
<th>Sl. No.</th><th>Unique ID</th><th>Project Name</th><th>Organisation</th>
<th>Created By</th><th>Created On</th><th>Remark</th><th>Material Name</th>
<th>Alias</th><th>HSN Code</th><th>UOM</th><th>Material Count</th>
</tr>
<?php
$sl = 1;
if ($records):
    foreach ($records as $r):
        if ($r['materials']):
            foreach ($r['materials'] as $m):
?>
<tr>
<td><?= $sl++ ?></td>
<td><?= wmExportEsc($r['unique_id']) ?></td>
<td><?= wmExportEsc($r['project_name']) ?></td>
<td><?= wmExportEsc($r['organisation_name']) ?></td>
<td><?= wmExportEsc($r['creator_name']) ?></td>
<td><?= wmExportEsc(wmExportDate($r['created_on'])) ?></td>
<td><?= wmExportEsc($r['remark']) ?></td>
<td><?= wmExportEsc($m['material_name'] ?: $m['alias']) ?></td>
<td><?= wmExportEsc($m['alias']) ?></td>
<td><?= wmExportEsc($m['hsn_code']) ?></td>
<td><?= wmExportEsc($m['uom']) ?></td>
<td><?= count($r['materials']) ?></td>
</tr>
<?php
            endforeach;
        else:
?>
<tr>
<td><?= $sl++ ?></td>
<td><?= wmExportEsc($r['unique_id']) ?></td>
<td><?= wmExportEsc($r['project_name']) ?></td>
<td><?= wmExportEsc($r['organisation_name']) ?></td>
<td><?= wmExportEsc($r['creator_name']) ?></td>
<td><?= wmExportEsc(wmExportDate($r['created_on'])) ?></td>
<td><?= wmExportEsc($r['remark']) ?></td>
<td colspan="4">No material details found</td>
<td>0</td>
</tr>
<?php
        endif;
    endforeach;
else:
?>
<tr><td colspan="12">No Work Master records found.</td></tr>
<?php endif; ?>
</table></body></html>
