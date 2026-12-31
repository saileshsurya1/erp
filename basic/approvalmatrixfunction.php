<?php
include_once 'Main_Approval_Matrix_Function.php';

/*
    $histrytable            : History table name
    $history_refclmn_name   : History table reference column name (linked to the main table)
    $history_approve_status : History table approval status column name
    $history_stage          : History table approval stage column name
    $history_action_by      : History table action-by column name
    $history_action_date    : History table action date/time column name
    $maintable_id_value     : Main table column value (used to link the history table)

    $approver_array         : Return value of the getApprover_delay() function
    $maxStage               : Return value of the getmaxStage() function 
    $maxApprover            : Return value of the getmaxapprover() function
  */

// getApprover_delay() This function for get the all approver stage wise in a array
function getApprover_delay($con, $histrytable, $history_refclmn_name, $history_approve_status, $history_stage, $history_action_by, $history_action_date, $maintable_id_value)
{

    $qry = "
            SELECT
                h.id,
                h.`$history_refclmn_name` AS ref_id,
                h.`$history_approve_status` AS approval_status,
                h.`$history_stage` AS workflow_stage,
                h.`$history_action_by` AS action_by_col,
                h.`$history_action_date` AS action_date_col,
                r.`$history_action_by` AS raise_by,
                r.`$history_action_date` AS raise_date
            FROM `$histrytable` h
            LEFT JOIN `$histrytable` r
                ON r.id = (
                    SELECT MAX(r2.id)
                    FROM `$histrytable` r2
                    WHERE r2.`$history_refclmn_name` = h.`$history_refclmn_name`
                      AND r2.`$history_approve_status` IN('0','10')
                      AND r2.`$history_stage` IN('0','')
                )
            WHERE h.`$history_refclmn_name` = ?
              AND h.`$history_approve_status` NOT IN ('0','3','4','94','6')
              AND h.id >r.id
            ORDER BY h.id ASC
        ";

    $stmt = $con->prepare($qry);

    if (!$stmt) {
        die("SQL Prepare Error: " . $con->error);
    }

    $stmt->bind_param("s", $maintable_id_value);

    if (!$stmt->execute()) {
        die("SQL Execute Error: " . $stmt->error);
    }

    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $stmt->close();
        return array();
    }

    $approvalTrail = array();

    $displayStage = 1;
    $previousStatus = null;
    $previousActionTimestamp = null;

    while ($row = $result->fetch_assoc()) {
        $dbStage = (int)$row['workflow_stage'];
        $status  = (int)$row['approval_status'];

        if ($previousActionTimestamp === null) {
            if (!empty($row['raise_date'])) {
                $previousActionTimestamp =
                    strtotime($row['raise_date']);
            }
        }

        if ($previousStatus === null) {
            $displayStage = 1;
        } elseif ($previousStatus == 93 || $previousStatus == 97) {
            $displayStage++;
        }

        if ($status == 1 || $dbStage == 11) {
            $displayStage = 11;
        }

        $employeeId = $row['action_by_col'];
        $approverName = getAllemployeedetails($con, $employeeId, true);

        $approverName = str_replace(',', '', $approverName);
        if (empty($approverName)) {
            $approverName = 'N/A';
        }

        $approvalDate = '';
        $approvalTimestamp = false;

        if (!empty($row['action_date_col'])) {
            $approvalTimestamp = strtotime($row['action_date_col']);

            if ($approvalTimestamp !== false) {
                $approvalDate = date('d-m-Y H:i:s', $approvalTimestamp);
            }
        }

        $delay = '0m';
        $over_delay = 0;

        if ($previousActionTimestamp !== null && $approvalTimestamp !== false) {

            $difference = $approvalTimestamp - $previousActionTimestamp;

            if ($difference < 0) {
                $difference = 0;
            }

            $fiveDaysInSeconds = 5 * 24 * 60 * 60;
            if ($difference > $fiveDaysInSeconds) {
                $over_delay = 1;
            }

            $days = floor($difference / 86400);
            $hours = floor(
                ($difference % 86400) / 3600
            );

            $minutes = floor(
                ($difference % 3600) / 60
            );

            $delayParts = array();

            if ($days > 0) {
                $delayParts[] = $days . 'd';
            }

            if ($hours > 0) {
                $delayParts[] = $hours . 'h';
            }

            if ($minutes > 0) {
                $delayParts[] = $minutes . 'm';
            }


            $delay = !empty($delayParts)
                ? implode(' ', $delayParts)
                : '0m';
        }

        if ($displayStage >= 1 && $displayStage <= 11) {

            $approvalTrail[$displayStage][] = array(
                'id' => $row['id'],
                'name' => $approverName,
                'date' => $approvalDate,
                'delay' => $delay,
                'over_delay' => $over_delay,
                'stage' => $dbStage,
                'status' => $status
            );
        }

        if ($approvalTimestamp !== false) {
            $previousActionTimestamp =
                $approvalTimestamp;
        }

        $previousStatus = $status;
    }

    $stmt->close();
    return $approvalTrail;
}

// getmaxStage() This function for Max stages have on history table
function getmaxStage($con, $histrytable, $history_stage)
{
    $qry = "
            SELECT MAX(`$history_stage`) AS max_stage
            FROM `$histrytable`
            WHERE `$history_stage` <> 11
        ";

    $result = mysqli_query($con, $qry);

    if (!$result) {
        return 1;
    }

    $row = mysqli_fetch_assoc($result);

    $max_stage = (int)($row['max_stage'] ?? 0);

    return $max_stage + 1;
}

// getApprover_delay_dynamic_th() This function for Dynamic Table Heading
function getApprover_delay_dynamic_th($con, $histrytable, $history_stage)
{
    $maxStage = getmaxStage($con, $histrytable, $history_stage);
    $html = '';
    for ($stage = 1; $stage <= $maxStage; $stage++) {
        $is_final = ($stage == $maxStage);
        $stage_name = $is_final
            ? 'Final Stage'
            : 'Stage ' . $stage;

        $stage_id = $is_final
            ? 'stage_11'
            : 'stage_' . $stage;

        $html .= '
                <th id="' . $stage_id . '" class="text-center">
                    ' . $stage_name . '
                </th>
            ';
    }

    return $html;
}


// getApprover_delay_dynamic_td() This function for Dynamic Table Data
function getApprover_delay_dynamic_td($approver_array, $maxStage)
{
    $html = '';

    for ($td = 1; $td <= $maxStage; $td++) {

        $html .= '<td class="approval-stage">';

        $approvers = [];

        if ($td == $maxStage) {

            $approvers = $approver_array[11] ?? [];
        } else {
            $approvers = $approver_array[$td] ?? [];
        }

        if (!empty($approvers)) {

            foreach ($approvers as $approver) {

                $name = htmlspecialchars(
                    $approver['name'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                );

                $date = htmlspecialchars(
                    $approver['date'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                );

                $delay = htmlspecialchars(
                    $approver['delay'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                );

                $stage = (int)($approver['stage'] ?? 0);
                $delayClass = (($approver['over_delay'] ?? 0) == 1)
                    ? 'bg-danger'
                    : 'bg-secondary';

                $html .= '
                        <div class="mb-1">
                
                            ' . str_replace('(', '<br>(', htmlspecialchars($approver['name'])) . '
                            <small>
                                ' . htmlspecialchars($approver['date']) . '
                            </small>
                
                            <span
                                class="badge ' . $delayClass . ' ms-1 "
                                title="Delay: ' . htmlspecialchars($approver['delay']) . '"
                            >
                                ' . htmlspecialchars($approver['delay']) . '
                            </span>
                
                        </div>
                    ';
            }
        } else {

            $html .= '
                    <span class="text-muted">
                        N/A
                    </span>
                ';
        }

        $html .= '</td>';
    }

    return $html;
}

/*
    Call the functions like this

    This one is for the table heading
    ---------------------------------
    <?php 
        $histrytable = "prj_project_aprrove";
        $history_stage = "stage_no";
        echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
    ?>


    This one is for the table data
    ------------------------------

    $maxStage=getmaxStage($con,$histrytable,$history_stage);  (place this before loop)

    $approver_array = getApprover_delay($con,$histrytable,$history_refclmn_name,$history_approve_status,$history_stage,$history_action_by,$history_action_date,$maintable_id_value);

    <td></td>
    ' . getApprover_delay_dynamic_td($approver_array, $maxStage) . '
    <td></td>

    
  */


//Function for CSV download
// getmaxapprover() This function for get max approver
function getmaxapprover($con, $histrytable, $history_action_by, $history_refclmn_name, $history_approve_status, $history_stage)
{

    $qry = "
            SELECT MAX(approver_count) AS max_approver
            FROM (
                SELECT
                    h.`$history_refclmn_name` AS ref_id,
                    COUNT(h.`$history_action_by`) AS approver_count
                FROM `$histrytable` h
    
                LEFT JOIN `$histrytable` r
                    ON r.id = (
                        SELECT MAX(r2.id)
                        FROM `$histrytable` r2
                        WHERE r2.`$history_refclmn_name` =
                              h.`$history_refclmn_name`
                          AND r2.`$history_approve_status` IN('0','10')
                          AND r2.`$history_stage` IN('0','')
                    )
    
                WHERE h.`$history_action_by` IS NOT NULL
                  AND h.`$history_action_by` <> ''
    
                  AND h.`$history_approve_status`
                      NOT IN ('0','3','4','94','6')
    
                  AND h.id > r.id
    
                GROUP BY h.`$history_refclmn_name`
            ) AS approval_counts
        ";

    $result = mysqli_query($con, $qry);

    if (!$result) {
        return 0;
    }

    $row = mysqli_fetch_assoc($result);

    return (int)($row['max_approver'] ?? 0);
}

// getApprovalCsvHeaders() This function for CSV Header
function getApprovalCsvHeaders($maxApprover)
{
    $headers = [];

    for ($person = 1; $person <= $maxApprover; $person++) {
        $headers[] = "P-$person" . "_action_by";
        $headers[] = "P-$person" . "_action_date";
        $headers[] = "P-$person" . "_delay";
    }

    return $headers;
}

// getApprovalCsvData() This function for CSV data 
function getApprovalCsvData($approver_array, $maxApprover)
{
    $data = [];

    $allApprovers = !empty($approver_array)
        ? array_merge(...array_values($approver_array))
        : [];

    for ($person = 0; $person < $maxApprover; $person++) {

        $approver = $allApprovers[$person] ?? [];

        $data[] = $approver['name'] ?? '';
        $data[] = $approver['date'] ?? '';
        $data[] = $approver['delay'] ?? '';
    }

    return $data;
}


/*
    Call the functions like this

    This one is for the CSV heading
    ---------------------------------
    <?php 
        $approvalHeading=getApprovalCsvHeaders($maxApprover);
        $lineData = array_merge($lineData,$approvalHeading);
    ?>


    This one is for the CSV data
    ------------------------------
    $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'approve_date', $refid);
    $approvalData = getApprovalCsvData($approver_array, $maxApprover);
    $lineData = array_merge($lineData, $approvalData);

    
  */

function convertAmountToWords($amount, $currency = 'INR')
{
    // [main name, small unit name, number system]
    $currencies = [
        'INR'  => ['Rupees',  'Paise',  'indian'],
        'USD'  => ['Dollars', 'Cents',  'intl'],
        'EURO' => ['Euros',   'Cents',  'intl'],
        'GBP'  => ['Pounds',  'Pence',  'intl'],
        'CNY'  => ['Yuan',    'Fen',    'intl'],
        'RUB'  => ['Rubles',  'Kopeks', 'intl'],
    ];

    $key = strtoupper(trim((string) $currency));
    if ($key === '') {
        $key = 'INR';                      // blank currency means INR
    }
    [$major, $minor, $system] = $currencies[$key] ?? [$key, '', 'intl'];

    // Truncate to 2 decimals like the old code, without float errors
    $cents = (int) floor(round(abs((float) $amount) * 100, 4));
    $no    = intdiv($cents, 100);   // whole part
    $point = $cents % 100;          // paise / cents

    $digits_1 = strlen((string) $no);
    $i        = 0;
    $str      = array();
    $words    = array(
        0  => '',
        1  => 'One',
        2  => 'Two',
        3  => 'Three',
        4  => 'Four',
        5  => 'Five',
        6  => 'Six',
        7  => 'Seven',
        8  => 'Eight',
        9  => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );

    // Names by position (counter)
    if ($system === 'indian') {
        $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    } else {
        $digits = array('', 'Hundred', 'Thousand', 'Hundred', 'Million', 'Hundred', 'Billion');
    }

    while ($i < $digits_1) {
        // Indian: 2 digits, 1 digit, then 2 digits each time
        // International: 2 digits, 1 digit, repeated (groups of 3)
        if ($system === 'indian') {
            $divider = ($i == 2) ? 10 : 100;
        } else {
            $divider = ($i % 3 == 2) ? 10 : 100;
        }

        $number = $no % $divider;
        $no     = intdiv($no, $divider);
        $i     += ($divider == 10) ? 1 : 2;

        if ($number) {
            $counter = count($str);
            $scale   = $digits[$counter];

            // International: hundreds digit of a thousand/million group
            // when the two digits before it are 00 (example 100,000)
            if ($system !== 'indian' && $counter > 1 && $counter % 2 == 1 && empty($str[$counter - 1])) {
                $scale .= ' ' . $digits[$counter + 1];
            }

            if ($number < 21) {
                $text = $words[$number];
            } else {
                $text = $words[intdiv($number, 10) * 10] . ' ' . $words[$number % 10];
            }

            $entry = trim($text . ' ' . $scale);

            // "and" after Hundred when the last two digits are not zero
            if ($counter == 1 && $str[0]) {
                $entry .= ' and';
            }

            $str[] = $entry;
        } else {
            $str[] = null;
        }
    }

    $whole_words = trim(implode(' ', array_reverse(array_filter($str))));
    if ($whole_words === '') {
        $whole_words = 'Zero';
    }

    $result = $whole_words . ' ' . $major;

    // Paise / cents
    if ($point > 0 && $minor !== '') {
        if ($point < 21) {
            $point_words = $words[$point];
        } else {
            $point_words = $words[intdiv($point, 10) * 10] . ' ' . $words[$point % 10];
        }
        $result .= ' and ' . trim($point_words) . ' ' . $minor;
    }

    return trim($result);
}

//

function getLatestChildOrganisation($con, $org_id, $created_date)
{

    $org_id       = $org_id;
    $created_date = mysqli_real_escape_string($con, $created_date);
    $max          = 200;
    $counter      = 0;

    $chain   = [];
    $queue   = [$org_id];
    $visited = [];

    while (!empty($queue) && $counter < $max) {
        $current_id = array_shift($queue);
        if (isset($visited[$current_id])) continue;

        $visited[$current_id] = true;
        $query = "SELECT `id`, `organisation`, `org_type`, `parent_org_id`, `effective_from`
                              FROM `prj_organisation`
                              WHERE (`id` = '$current_id' OR `parent_org_id` = '$current_id')
                              AND `status` IN ('1','25')";
        $result = mysqli_query($con, $query);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $chain[$row['id']] = $row;
                // queue up children for further traversal, unless it's the same node
                if ($row['id'] != $current_id && !isset($visited[$row['id']])) {
                    $queue[] = $row['id'];
                }
            }
        }
        $counter++;
    }

    if (empty($chain)) {
        return null;
    }

    $candidates = array_filter($chain, function ($row) use ($created_date) {
        return $row['effective_from'] === null || $row['effective_from'] <= $created_date;
    });

    if (empty($candidates)) {
        return null;
    }

    $best = null;
    foreach ($candidates as $row) {
        if ($best === null) {
            $best = $row;
            continue;
        }
        $bestDate = $best['effective_from'];
        $rowDate  = $row['effective_from'];

        if ($rowDate !== null && ($bestDate === null || $rowDate > $bestDate)) {
            $best = $row;
        }
    }

    return $best;
}

function createOrgView($id, $con)
{

    $query = mysqli_query($con, "SELECT * FROM prj_organisation WHERE id=" . $id);
    $sql = mysqli_fetch_object($query);
    if ($sql->parent_org_id == NULL) {
        $org_id = $sql->id;
    }
    if (!$sql->parent_org_id == NULL) {
        $org_id = createOrgView($sql->parent_org_id, $con);
    }
    return $org_id;
}

?>

