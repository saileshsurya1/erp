<?php
ob_start();

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../mpdf/mpdf/vendor/autoload.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function wmExportEsc($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function wmExportDateSearch($value)
{
    $value = trim((string)$value);

    if ($value === '') {
        return null;
    }

    $formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];

    foreach ($formats as $format) {
        $date = DateTime::createFromFormat('!' . $format, $value);

        if ($date && $date->format($format) === $value) {
            return $date->format('Y-m-d');
        }
    }

    return null;
}

function wmExportFetch($con, $ignoreFilters = false)
{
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

            $where[] = '(' .
                implode(' OR ', $searchParts) .
                ($searchDate ? ' OR DATE(w.created_on) = ?' : '') .
                ')';

            $types .= str_repeat('s', count($searchParts));

            for ($i = 0; $i < count($searchParts); $i++) {
                $params[] = $like;
            }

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

    if (!empty($where)) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    $sql .= ' ORDER BY w.created_on DESC, w.id DESC';

    $stmt = $con->prepare($sql);

    if ($types !== '') {
        $bind = [$types];

        foreach ($params as $key => $value) {
            $bind[] = &$params[$key];
        }

        call_user_func_array([$stmt, 'bind_param'], $bind);
    }

    $stmt->execute();

    $result = $stmt->get_result();
    $records = [];

    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }

    $stmt->close();

    return $records;
}

function wmExportDate($value)
{
    return (
        !empty($value) &&
        strtotime($value)
    )
        ? date('d-m-Y H:i:s', strtotime($value))
        : '';
}

try {
    $records = wmExportFetch($con, false);

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c',
        'format' => 'A4-L',
        'default_font' => 'Arial',
        'default_font_size' => 9,
        'margin_left' => 8,
        'margin_right' => 8,
        'margin_top' => 18,
        'margin_bottom' => 15
    ]);

    $mpdf->SetHTMLHeader('
        <div style="text-align:center;font-size:15px;font-weight:bold;">
            Work Master List
        </div>
    ');

    $mpdf->SetFooter('{PAGENO}');

    $html = '
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background-color: #d9ead3;
            font-weight: bold;
            text-align: center;
        }

        td {
            text-align: left;
        }
    </style>';

    $html .= '
    <table>
        <thead>
            <tr>
                <th style="width:6%">Sl. No.</th>
                <th style="width:18%">Project</th>
                <th style="width:18%">Organisation</th>
                <th style="width:16%">Created By</th>
                <th style="width:17%">Creation On</th>
                <th style="width:25%">Remark</th>
            </tr>
        </thead>
        <tbody>';

    if (empty($records)) {
        $html .= '
            <tr>
                <td colspan="6" style="text-align:center;">
                    No Work Master records found for the selected filters.
                </td>
            </tr>';
    } else {
        foreach ($records as $index => $record) {
            $html .= '
                <tr>
                    <td style="text-align:center;">' . ($index + 1) . '</td>
                    <td>' . wmExportEsc($record['project_name']) . '</td>
                    <td>' . wmExportEsc($record['organisation_name']) . '</td>
                    <td>' . wmExportEsc($record['creator_name']) . '</td>
                    <td>' . wmExportEsc(wmExportDate($record['created_on'])) . '</td>
                    <td>' . nl2br(wmExportEsc($record['remark'])) . '</td>
                </tr>';
        }
    }

    $html .= '
        </tbody>
    </table>';

    $mpdf->WriteHTML($html);

    if (ob_get_level() > 0) {
        ob_end_clean();
    }

    $mpdf->Output(
        'Work_Master_List_' . date('Ymd_His') . '.pdf',
        'D'
    );

    exit;

} catch (Throwable $e) {
    if (ob_get_level() > 0) {
        ob_end_clean();
    }

    error_log(
        'Work Master PDF Export Error: ' .
        $e->getMessage() .
        ' | File: ' . $e->getFile() .
        ' | Line: ' . $e->getLine()
    );

    http_response_code(500);

    exit('Unable to generate Work Master PDF. Check the server error log and mPDF installation.');
}
