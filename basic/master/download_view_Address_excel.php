<?php
require_once('../config.php');
require_once('../approvalmatrixfunction.php');

$id = $_GET['id'];

// Fetch main address data
$sql_fetch = mysqli_query($con, "SELECT x.*, y.`sname`, z.`distname`, a.`organisation`
    FROM `pur_address` x
    JOIN `prj_state` y ON x.`sid` = y.`id`
    JOIN `prj_district` z ON x.`did` = z.`id`
    JOIN `prj_organisation` a ON x.`org_id` = a.`id`
    WHERE x.`id` = " . $id);

$fetch = mysqli_fetch_object($sql_fetch);

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Manage_Address-" . $id . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Start table with width 100%
echo '<table border="1" width="100%" style="border-collapse: collapse; font-family:Calibri;">';

// Header
echo '<tr><th colspan="4" style="font-size:20px; color:darkred; text-align:center;">Manage Address Details</th></tr>';

// Main info (key-value pairs)
$main_info = [
    'Organisation' => $fetch->organisation,
    'Address Type' => $fetch->addrss_type,
    'State Name' => $fetch->sname,
    'District Name' => $fetch->distname,
    'GST No' => strtoupper($fetch->gst_no),
    'Address Line 1' => $fetch->addrs_1,
    'Address Line 2' => $fetch->addrs_2,
    'Address Line 3' => $fetch->addrs_3,
    'PIN Code' => $fetch->pin_code,
    'Created On' => $fetch->created_on
];

// Display two columns per row
$keys = array_keys($main_info);
$values = array_values($main_info);

for ($i = 0; $i < count($keys); $i += 2) {
    echo '<tr>';
    
    // First column (left label and value)
    echo '<td width="15%" style="font-weight:bold; text-align:left;">' . $keys[$i] . '</td>';
    echo '<td width="35%" style="text-align:left;">' . $values[$i] . '</td>';
    
    // Second column (right label and value)
    if (isset($keys[$i + 1])) {
        $isDateField = strtolower($keys[$i + 1]) === 'created on' ? 'text-align:right;' : 'text-align:left;';
        echo '<td width="15%" style="font-weight:bold; text-align:left;">' . $keys[$i + 1] . '</td>';
        echo '<td width="35%" style="' . $isDateField . '">' . $values[$i + 1] . '</td>';
    } else {
        echo '<td></td><td></td>';
    }

    echo '</tr>';
}

// Fetch approval history
$resultapp = mysqli_query($con, "SELECT DISTINCT a.*, m.fullname AS empflnm 
    FROM `pur_address_approval_history` a 
    LEFT JOIN `mstr_emp` m ON a.`approve_by` = m.`id` 
    WHERE a.`rel_id` = $id 
    ORDER BY a.id DESC");

if ($resultapp->num_rows > 0) {
    echo '<tr><th colspan="6" style="background-color:#D0E9C6; text-align:center;">Approval History</th></tr>';
    echo '<tr>
        <th width="5%">Sl. No</th>
        <th width="15%">Status</th>
        <th width="20%">Action By</th>
        <th width="20%">Message</th>
        <th width="20%">IP Address</th>
        <th width="20%">Action Date</th>
    </tr>';

    $a = 0;
    while ($ftchappv = $resultapp->fetch_object()) {
        $a++;
        $emp_name = $ftchappv->empflnm;
        $stats = $ftchappv->status;
        $remark = $ftchappv->remark;
        $ip_address = $ftchappv->ip_address;
        $message_all = $ftchappv->dtlmsg;

        if ($remark != '') {
            $remark_stat = $remark;
        } else {
            switch ($stats) {
                case '0': $remark_stat = "Raised"; break;
                case '2': $remark_stat = "Approved"; break;
                case '3':
                case '4': $remark_stat = "Rejected"; break;
                case '1': $remark_stat = "Passed"; break;
                default: $remark_stat = "-";
            }
        }

        echo '<tr>';
        $employeeDetails = getAllemployeedetails($con, $ftchappv->approve_by);
        echo '<td style="text-align:center;">' . $a . '</td>';
        echo '<td>' . $remark_stat . '</td>';
        echo '<td>' . ($employeeDetails != 'Others' ? $employeeDetails : '') . '</td>';
        echo '<td>' . $message_all . '</td>';
        echo '<td>' . $ip_address . '</td>';
        echo '<td style="text-align:right;">' . (!empty($ftchappv->approve_dt) ? date('d-m-Y H:i:s A', strtotime($ftchappv->approve_dt)) : '') . '</td>';
        echo '</tr>';
    }
}

echo '</table>';
exit;
?>
