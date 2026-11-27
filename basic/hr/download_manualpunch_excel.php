<?php
// Start output buffering to prevent any output before headers are sent
ob_start();

// Required headers for Excel file download
header("Cache-Control: no-cache, must-revalidate");
header("Content-Disposition: attachment; filename=manualpunch_report_" . time() . ".xls");
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");

// Required files and configurations
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');

// SQL Query to fetch the data
$result = mysqli_query($con, "SELECT x.*, y.`fullname`, z.`dept_name`, a.`dept_head` FROM `hr_attendance_mstr` x 
    JOIN `mstr_emp` y ON x.`mstr_emp_id` = y.`id`
    JOIN `hr_department` z ON x.`dept` = z.`id`
    JOIN `hr_employee_service_register` a ON x.`srvc_reg_id` = a.`id`
    WHERE (x.`in_status` = '2' OR x.`out_status` = '2') 
    ORDER BY x.`created_on` DESC");

// Start the table
echo '<table border="1">
    <thead class="bg-dark">
        <tr><td colspan="10" align="center"><strong>MANUAL PUNCHER\'S EXCEL REPORT</strong></td></tr>
        <tr>
            <th>S/N</th>
            <th>REQUEST DATE</th>
            <th>NAME</th>
            <th>DEPARTMENT</th>
            <th>DEPARTMENT HEAD</th>
            <th>APPLIED FOR DATE</th>
            <th>TYPE</th>
            <th>IN/OUT TIME</th>
            <th>AGING</th>
            <th>STATUS</th>
        </tr>
    </thead>
    <tbody>';

$k = 1;
while ($sitedetails = mysqli_fetch_object($result)) {
    // Fetch department head name
    $dh_name = $sitedetails->dept_head;
    $ftchname = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id` = '$dh_name'");
    $ftchnamers = mysqli_fetch_object($ftchname);

    // Fetch reporting authority name
    $raftch = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id` = '$sitedetails->r_authority'");
    $raftchrs = mysqli_fetch_object($raftch);

    // Processing for "IN" status
    if ($sitedetails->in_status == '2') {
        $requestdt = ($sitedetails->min_entry_time != '0000-00-00 00:00:00') ? date('d-m-Y', strtotime($sitedetails->min_entry_time)) : '0000-00-00 00:00:00';
        $b = "IN";
        $typ = "in";
        $outtime = ($sitedetails->min_entry_time != '0000-00-00 00:00:00') ? $sitedetails->m_in_time : '00:00:00';
        
        $fnlapprdt = $sitedetails->hr_appr_time_in;
        $requestdt = $sitedetails->min_entry_time;
        $cdate = date('Y-m-d h:i:s');
        if ((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt != '0000-00-00 00:00:00')) {
            $origin = new DateTime($fnlapprdt);
            $target = new DateTime($requestdt);
            $interval = $origin->diff($target);
            $diff1 = $interval->format('%R%a days');
        } else {
            $origin = new DateTime($cdate);
            $target = new DateTime($requestdt);
            $interval = $origin->diff($target);
            $diff1 = $interval->format('%R%a days');
        }

        // Determine pending status
        $pendWith = '';
        $dh_name1 = $sitedetails->dept_appr_by_in;
        $dh_name2 = $sitedetails->hr_appr_by_in;
        $ftchname1 = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name1'");
        $ftchnamers1 = mysqli_fetch_object($ftchname1);
        $ftchname2 = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name2'");
        $ftchnamers2 = mysqli_fetch_object($ftchname2);

        if ($sitedetails->in_app_status == '0') {
            $pendWith = 'Pending at ' . $raftchrs->fullname;
        } elseif ($sitedetails->in_app_status == '2') {
            $pendWith = 'Pending at Babita Singh';
        } elseif ($sitedetails->in_app_status == '3') {
            $pendWith = 'Approved';
        } elseif ($sitedetails->in_app_status == '4') {
            $pendWith = 'Rejected by ' . $ftchnamers1->fullname;
        } elseif ($sitedetails->in_app_status == '5') {
            $pendWith = 'Rejected by ' . $ftchnamers2->fullname;
        }

        // Output row for "IN" status
        echo "<tr>
            <td>{$k}</td>
            <td>{$requestdt}</td>
            <td>{$sitedetails->fullname}</td>
            <td>{$sitedetails->dept_name}</td>
            <td>{$ftchnamers->fullname}</td>
            <td>" . date('d-m-Y', strtotime($sitedetails->pdate)) . "</td>
            <td>{$b}</td>
            <td>{$outtime}</td>
            <td>{$diff1}</td>
            <td>{$pendWith}</td>
        </tr>";
    }

    // Processing for "OUT" status
    if ($sitedetails->out_status == '2') {
        $requestdt = ($sitedetails->mout_entry_time != '0000-00-00 00:00:00') ? date('d-m-Y', strtotime($sitedetails->mout_entry_time)) : '0000-00-00 00:00:00';
        $b = "OUT";
        $typ = "out";
        $outtime = ($sitedetails->mout_entry_time != '0000-00-00 00:00:00') ? date('H:i:s', strtotime($sitedetails->m_out_time)) : '00:00:00';

        $fnlapprdt = $sitedetails->hr_appr_time_out;
        $requestdt = $sitedetails->mout_entry_time;
        $cdate = date('Y-m-d h:i:s');
        if ((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt != '0000-00-00 00:00:00')) {
            $origin = new DateTime($fnlapprdt);
            $target = new DateTime($requestdt);
            $interval = $origin->diff($target);
            $diff1 = $interval->format('%R%a days');
        } else {
            $diff1 = '0 days';
        }

        // Determine pending status
        $pendWith = '';
        $dh_name1 = $sitedetails->dept_appr_by_out;
        $dh_name2 = $sitedetails->hr_appr_by_out;
        $ftchname1 = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name1'");
        $ftchnamers1 = mysqli_fetch_object($ftchname1);
        $ftchname2 = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name2'");
        $ftchnamers2 = mysqli_fetch_object($ftchname2);

        if ($sitedetails->out_app_status == '0') {
            $pendWith = 'Pending at ' . $raftchrs->fullname;
        } elseif ($sitedetails->out_app_status == '2') {
            $pendWith = 'Pending at Babita Singh';
        } elseif ($sitedetails->out_app_status == '3') {
            $pendWith = 'Approved';
        } elseif ($sitedetails->out_app_status == '4') {
            $pendWith = 'Rejected by ' . $ftchnamers1->fullname;
        } elseif ($sitedetails->out_app_status == '5') {
            $pendWith = 'Rejected by ' . $ftchnamers2->fullname;
        }

        // Output row for "OUT" status
        echo "<tr>
            <td>{$k}</td>
            <td>{$requestdt}</td>
            <td>{$sitedetails->fullname}</td>
            <td>{$sitedetails->dept_name}</td>
            <td>{$ftchnamers->fullname}</td>
            <td>" . date('d-m-Y', strtotime($sitedetails->pdate)) . "</td>
            <td>{$b}</td>
            <td>{$outtime}</td>
            <td>{$diff1}</td>
            <td>{$pendWith}</td>
        </tr>";
    }

    $k++;
}

// Close the table
echo '</tbody></table>';

// Flush output buffer and stop output buffering
ob_end_flush();
?>
