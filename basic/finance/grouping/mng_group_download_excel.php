<?php

require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');

/*
|--------------------------------------------------------------------------
| CSV FILE
|--------------------------------------------------------------------------
*/

$filename = 'manage_group.csv';

$file = fopen($filename, 'w');

if ($file === false) {
    die('Unable to create CSV file.');
}

/*
|--------------------------------------------------------------------------
| APPROVER MATRIX HEADER SETUP
|--------------------------------------------------------------------------
*/

$histrytable = "fin_grouping_group_hstry_dtls";
$history_action_by = "created_by";
$history_refclmn_name = "parent_id";
$history_stage = "stage_no";
$history_approve_status = "approve_status";

$maxApprover = getmaxapprover(
    $con,
    $histrytable,
    $history_action_by,
    $history_refclmn_name,
    $history_approve_status,
    $history_stage
);

$column_headers = array(
    "Sl.No.",
    "Head Name",
    "Group Name",
    "Created On",
    "Created By",
    "Approval Status",
    "Approval Details"
);

$approvalHeading = getApprovalCsvHeaders($maxApprover);

$column_headers = array_merge(
    $column_headers,
    $approvalHeading
);

/*
|--------------------------------------------------------------------------
| WRITE CSV HEADER
|--------------------------------------------------------------------------
*/

fputcsv($file, $column_headers);

/*
|--------------------------------------------------------------------------
| GET PARAMETERS
|--------------------------------------------------------------------------
*/

$tabid = isset($_GET['id']) ? $_GET['id'] : '';
$sessionid = isset($_GET['empid']) ? $_GET['empid'] : '';

$url = "finance/grouping/mnggroup.php";

$menuid = getMenuById($con, $url);

$statusMapping = array(
    '1' => 'Approve',
    '0' => 'Pending',
    '2' => 'Pending',
    '3' => 'Recheck',
    '6' => 'Reject',
    '4' => 'Hold'
);

/*
|--------------------------------------------------------------------------
| INITIALIZE VARIABLES
|--------------------------------------------------------------------------
*/

$query = "";
$dates = "";

$headname = "";
$groupname = "";
$fullname = "";
$statusFilter = "";
$altbsurch = "";

/*
|--------------------------------------------------------------------------
| SEARCH FILTER
|--------------------------------------------------------------------------
*/

if (
    isset($_GET['from_date']) ||
    isset($_GET['to_date']) ||
    isset($_GET['headnm']) ||
    isset($_GET['gpname']) ||
    isset($_GET['fullname']) ||
    isset($_GET['status']) ||
    isset($_GET['altbsurch'])
) {

    $headname = isset($_GET['headnm'])
        ? mysqli_real_escape_string($con, $_GET['headnm'])
        : '';

    $groupname = isset($_GET['gpname'])
        ? mysqli_real_escape_string($con, $_GET['gpname'])
        : '';

    $fullname = isset($_GET['fullname'])
        ? mysqli_real_escape_string($con, $_GET['fullname'])
        : '';

    $statusFilter = isset($_GET['status'])
        ? mysqli_real_escape_string($con, $_GET['status'])
        : '';

    $altbsurch = isset($_GET['altbsurch'])
        ? mysqli_real_escape_string($con, $_GET['altbsurch'])
        : '';

    /*
    |--------------------------------------------------------------------------
    | GLOBAL SEARCH
    |--------------------------------------------------------------------------
    */

    if ($altbsurch != '') {

        $query .= " AND (
            x.`created_on` LIKE '%" . $altbsurch . "%'
            OR y.`headnm` LIKE '%" . $altbsurch . "%'
            OR x.`groupnm` LIKE '%" . $altbsurch . "%'
            OR m.`fullname` LIKE '%" . $altbsurch . "%'
            OR x.`status` LIKE '%" . $altbsurch . "%'
            OR x.`created_by` LIKE '%" . $altbsurch . "%'
        )";
    }

    /*
    |--------------------------------------------------------------------------
    | DATE FILTER
    |--------------------------------------------------------------------------
    */

    if (
        isset($_GET['from_date']) &&
        isset($_GET['to_date']) &&
        $_GET['from_date'] != '' &&
        $_GET['to_date'] != ''
    ) {

        $date1 = date(
            "Y-m-d",
            strtotime($_GET['from_date'])
        );

        $date2 = date(
            "Y-m-d",
            strtotime($_GET['to_date'])
        );

        $dates = " AND CAST(x.`created_on` AS DATE) >= '$date1'
                   AND CAST(x.`created_on` AS DATE) <= '$date2'";
    }
}

/*
|--------------------------------------------------------------------------
| BUILD QUERY
|--------------------------------------------------------------------------
*/

if ($tabid == '10') {

    $sql = "
        SELECT
            x.id,
            x.groupnm,
            x.status,
            x.created_on,
            x.stage_no,
            x.created_by,
            x.headid,
            m.fullname,
            y.headnm,
            h.created_by AS history_created_by,
            h.approve_status

        FROM fin_grouping_group x

        INNER JOIN mstr_emp m
            ON x.created_by = m.id

        INNER JOIN fin_grouping_head y
            ON x.headid = y.id

        INNER JOIN fin_grouping_group_hstry_dtls h
            ON x.id = h.parent_id

        WHERE y.headnm LIKE '%$headname%'
        AND x.groupnm LIKE '%$groupname%'
        AND m.fullname LIKE '%$fullname%'
        AND x.status LIKE '%$statusFilter%'

        $dates

        $query

        GROUP BY x.id

        ORDER BY x.id DESC
    ";

} elseif (
    $tabid == '6' ||
    $tabid == '4' ||
    $tabid == '3' ||
    $tabid == '1'
) {

    $sql = "
        SELECT
            x.id,
            x.groupnm,
            x.status,
            x.created_on,
            x.stage_no,
            x.created_by,
            x.headid,
            m.fullname,
            y.headnm,
            h.created_by AS history_created_by,
            h.approve_status

        FROM fin_grouping_group x

        INNER JOIN mstr_emp m
            ON x.created_by = m.id

        INNER JOIN fin_grouping_head y
            ON x.headid = y.id

        INNER JOIN fin_grouping_group_hstry_dtls h
            ON x.id = h.parent_id

        WHERE y.headnm LIKE '%$headname%'
        AND m.fullname LIKE '%$fullname%'
        AND x.status LIKE '%$statusFilter%'
        AND x.status = '$tabid'

        $dates

        $query

        ORDER BY x.id DESC
    ";

} else {

    $sql = "
        SELECT
            x.id,
            x.groupnm,
            x.status,
            x.created_on,
            x.stage_no,
            x.created_by,
            x.headid,
            m.fullname,
            y.headnm

        FROM fin_grouping_group x

        INNER JOIN mstr_emp m
            ON x.created_by = m.id

        INNER JOIN fin_grouping_head y
            ON x.headid = y.id

        WHERE y.headnm LIKE '%$headname%'
        AND x.groupnm LIKE '%$groupname%'
        AND m.fullname LIKE '%$fullname%'
        AND x.status LIKE '%$statusFilter%'

        $dates

        $query

        ORDER BY x.id DESC
    ";
}

/*
|--------------------------------------------------------------------------
| NO FILTER QUERY
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET['from_date']) &&
    !isset($_GET['to_date']) &&
    !isset($_GET['headnm']) &&
    !isset($_GET['gpname']) &&
    !isset($_GET['fullname']) &&
    !isset($_GET['status']) &&
    !isset($_GET['altbsurch'])
) {

    if ($tabid == '10') {

        $sql = "
            SELECT
                x.id,
                x.groupnm,
                x.status,
                x.created_on,
                x.stage_no,
                x.created_by,
                x.headid,
                m.fullname,
                y.headnm

            FROM fin_grouping_group x

            INNER JOIN mstr_emp m
                ON x.created_by = m.id

            INNER JOIN fin_grouping_head y
                ON x.headid = y.id

            ORDER BY x.id DESC
        ";

    } elseif ($tabid == '4') {

        $sql = "
            SELECT
                x.id,
                x.groupnm,
                x.status,
                x.created_on,
                x.stage_no,
                x.created_by,
                x.headid,
                y.headnm,
                d.id AS detailsid,
                e.fullname AS fullname,
                emp.fullname AS history_fullname

            FROM fin_grouping_group x

            LEFT JOIN fin_grouping_group_hstry_dtls d
                ON x.id = d.parent_id

            LEFT JOIN mstr_emp e
                ON e.id = x.created_by

            LEFT JOIN mstr_emp emp
                ON emp.id = d.created_by

            INNER JOIN fin_grouping_head y
                ON x.headid = y.id

            WHERE x.status = '4'
            AND d.created_by = '$sessionid'

            GROUP BY x.id

            ORDER BY x.id DESC
        ";

    } elseif ($tabid == '0') {

        $sql = "
            SELECT
                x.id,
                x.groupnm,
                x.status,
                x.created_on,
                x.stage_no,
                x.created_by,
                x.headid,
                y.headnm,
                m.fullname,
                m.id AS creator_id

            FROM fin_grouping_group x

            LEFT JOIN mstr_emp m
                ON x.created_by = m.id

            INNER JOIN fin_grouping_head y
                ON x.headid = y.id

            WHERE x.status = '2'
            OR x.status = '0'

            ORDER BY x.id DESC
        ";

    } elseif ($tabid == '6') {

        $sql = "
            SELECT
                x.id,
                x.groupnm,
                x.status,
                x.created_on,
                x.stage_no,
                x.created_by,
                x.headid,
                m.fullname,
                y.headnm,
                h.created_by AS history_created_by,
                h.approve_status

            FROM fin_grouping_group x

            INNER JOIN mstr_emp m
                ON x.created_by = m.id

            INNER JOIN fin_grouping_head y
                ON x.headid = y.id

            INNER JOIN fin_grouping_group_hstry_dtls h
                ON x.id = h.parent_id

            WHERE x.status = '$tabid'
            AND h.approve_status = '6'

            ORDER BY x.id DESC
        ";

    } elseif ($tabid == '3') {

        $sql = "
            SELECT
                x.id,
                x.groupnm,
                x.status,
                x.created_on,
                x.stage_no,
                x.created_by,
                x.headid,
                m.fullname,
                y.headnm,
                h.created_by AS history_created_by,
                h.approve_status

            FROM fin_grouping_group x

            INNER JOIN mstr_emp m
                ON x.created_by = m.id

            INNER JOIN fin_grouping_head y
                ON x.headid = y.id

            INNER JOIN fin_grouping_group_hstry_dtls h
                ON x.id = h.parent_id

            WHERE x.status = '$tabid'
            AND h.approve_status = '3'

            ORDER BY x.id DESC
        ";

    } elseif ($tabid == '1') {

        $sql = "
            SELECT
                x.id,
                x.groupnm,
                x.status,
                x.created_on,
                x.stage_no,
                x.created_by,
                x.headid,
                m.fullname,
                y.headnm,
                h.created_by AS history_created_by,
                h.approve_status

            FROM fin_grouping_group x

            INNER JOIN mstr_emp m
                ON x.created_by = m.id

            INNER JOIN fin_grouping_head y
                ON x.headid = y.id

            INNER JOIN fin_grouping_group_hstry_dtls h
                ON x.id = h.parent_id

            WHERE x.status = '$tabid'
            AND h.approve_status = '1'

            ORDER BY x.id DESC
        ";

    } else {

        $sql = "
            SELECT
                x.id,
                x.groupnm,
                x.status,
                x.created_on,
                x.stage_no,
                x.created_by,
                x.headid,
                m.fullname,
                y.headnm

            FROM fin_grouping_group x

            INNER JOIN mstr_emp m
                ON x.created_by = m.id

            INNER JOIN fin_grouping_head y
                ON x.headid = y.id

            WHERE x.status != '10'

            ORDER BY x.id DESC
        ";
    }
}


$result = mysqli_query($con, $sql);

if ($result === false) {

    fclose($file);

    die(
        "Database Query Error: " .
        mysqli_error($con)
    );
}

$total_results = mysqli_num_rows($result);


if ($total_results == 0) {

    // Keep CSV valid even when there are no records.
    fputcsv(
        $file,
        array(
            '',
            '',
            '',
            '',
            '',
            'NO RECORDS FOUND.',
            ''
        )
    );
}


$i = 1;

while ($fetch = mysqli_fetch_object($result)) {

    $displayStatus = isset(
        $statusMapping[$fetch->status]
    )
        ? $statusMapping[$fetch->status]
        : 'Unknown';

    $refid = $fetch->id;

    $stat = $fetch->status;

    $stage_no = $fetch->stage_no;

    $table = "fin_grouping_group_hstry_dtls";

    $fieldname = "parent_id";

    $refcolmn = "approve_status";

    $empid = $fetch->created_by;


    $deptid = getdeptid(
        $con,
        $empid
    );


    $employeeid = getapprover(
        $con,
        $menuid,
        $stage_no,
        $stat,
        '',
        '',
        $deptid,
        '',
        $empid
    );

    /*
    |--------------------------------------------------------------------------
    | APPROVAL STATUS
    |--------------------------------------------------------------------------
    */

    if ($stat == 0) {

        $displayStatus = 'Request Raised';

    } else {

        $getfield = "remark";

        $displayStatus = getstatus(
            $con,
            $table,
            $fieldname,
            $refid,
            $getfield,
            $refcolmn
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVAL DETAILS
    |--------------------------------------------------------------------------
    */

    if ($stat == 0 || $stat == 2) {

        $approvalDetails = 'payliststatuswith(
            $con,
            $menuid,
            $stage_no,
            $stat,
            '',
            '',
            $deptid,
            '',
            $empid
        );'

    } else {

        $approvalDetails = statuswithother(
            $con,
            'fin_grouping_group_hstry_dtls',
            'parent_id',
            $fetch->id,
            $stat,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK APPROVER FOR PENDING TAB
    |--------------------------------------------------------------------------
    */

    $approver_values = explode(
        ',',
        $employeeid
    );

    /*
    |--------------------------------------------------------------------------
    | BASIC CSV DATA
    |--------------------------------------------------------------------------
    */

    $row_data = array(
        $i,
        $fetch->headnm,
        $fetch->groupnm,
        $fetch->created_on,
        $fetch->fullname,
        $displayStatus,
        $approvalDetails
    );

    /*
    |--------------------------------------------------------------------------
    | TAB 0
    |--------------------------------------------------------------------------
    */

    if (
        $tabid == '0' &&
        in_array(
            $sessionid,
            $approver_values
        )
    ) {

        $approver_array = getApprover_delay(
            $con,
            $histrytable,
            $history_refclmn_name,
            $history_approve_status,
            $history_stage,
            $history_action_by,
            'created_at',
            $fetch->id
        );

        $approvalData = getApprovalCsvData(
            $approver_array,
            $maxApprover
        );

        $final_row = array_merge(
            $row_data,
            $approvalData
        );

        fputcsv(
            $file,
            $final_row
        );

        $i++;

    /*
    |--------------------------------------------------------------------------
    | OTHER TABS
    |--------------------------------------------------------------------------
    */

    } elseif (
        $tabid == '3' ||
        $tabid == '4' ||
        $tabid == '6' ||
        $tabid == '1' ||
        $tabid == '5' ||
        $tabid == '10'
    ) {

        $approver_array = getApprover_delay(
            $con,
            $histrytable,
            $history_refclmn_name,
            $history_approve_status,
            $history_stage,
            $history_action_by,
            'created_at',
            $fetch->id
        );

        $approvalData = getApprovalCsvData(
            $approver_array,
            $maxApprover
        );

        $final_row = array_merge(
            $row_data,
            $approvalData
        );

        fputcsv(
            $file,
            $final_row
        );

        $i++;
    }
}

/*
|--------------------------------------------------------------------------
| CLOSE CSV FILE
|--------------------------------------------------------------------------
*/

fclose($file);

/*
|--------------------------------------------------------------------------
| CLEAR OUTPUT BUFFER
|--------------------------------------------------------------------------
|
| Prevent PHP warnings/notices/HTML from corrupting CSV.
|
*/

while (ob_get_level()) {
    ob_end_clean();
}

/*
|--------------------------------------------------------------------------
| DOWNLOAD CSV
|--------------------------------------------------------------------------
*/

if (file_exists($filename)) {

    header(
        'Content-Description: File Transfer'
    );

    header(
        'Content-Type: text/csv; charset=UTF-8'
    );

    header(
        'Content-Disposition: attachment; filename="' .
        basename($filename) .
        '"'
    );

    header(
        'Content-Length: ' .
        filesize($filename)
    );

    header(
        'Cache-Control: no-cache, no-store, must-revalidate'
    );

    header(
        'Pragma: no-cache'
    );

    header(
        'Expires: 0'
    );

    readfile($filename);

    unlink($filename);

    exit;
}

die('CSV file was not created.');
?>