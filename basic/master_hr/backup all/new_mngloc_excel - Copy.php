<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="Location_Details_CSV' . time() . '.csv"');

require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');


if (isset($_GET['tabValue'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $tabId = $_GET["tabValue"];
    $fromDate = $_GET["fromDate"];
    $toDate = $_GET["toDate"];
    $lname = $_GET["lname"];
    $Processed_by = $_GET["Processed_by"];
    $loc_type = $_GET["loc_type"];
    $status = $_GET["status"];

    $wherecon = "";

    if ($fromDate != '' && $toDate != '') {
        $wherecon .= "  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' ";
    }

    if ($Processed_by != '') {
        $wherecon .= "  AND x.created_by ='$Processed_by' ";
    }

    if ($lname != '') {
        $wherecon .= "  AND x.lname ='$lname' ";
    }

    if ($loc_type != '') {
        $wherecon .= "  AND x.loc_type ='$loc_type' ";
    }
    if ($status != '') {
        $wherecon .= " AND x.`app_status` IN ($status) ";
    }

    if ($tabId == '1') {
        $result = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` " . $wherecon . " ORDER BY x.`id` DESC ");
    } elseif ($tabId == '2') {
        $result = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '1'" . $wherecon . " ORDER BY x.`id` DESC");
    } elseif ($tabId == '3') {
        $result = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6'" . $wherecon . " ORDER BY x.`id` DESC");
    } elseif ($tabId == '4') {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $url = 'master_hr/new_mngloc.php';
        $menuid = getMenuById($con, $url);
        $totl = gettotal_pendingcount($con, 'hr_location', 'app_status', 'stage', $menuid, '', 'created_by', 'hr_location_history');

        if ($totl[0] > 0) {
            $peding_stg = "x.`stage`= '$totl[1]' AND (x.`app_status`= '0' OR x.`app_status`= '2')";
            $result = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND " . $peding_stg . "" . $wherecon . " ORDER BY x.`id` DESC");
        }
    } elseif ($tabId == '5') {
        $result = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '3' AND x.`created_by` = '$sessionid' " . $wherecon . " ORDER BY x.`id` DESC");
    } elseif ($tabId == '6') {
        $result = mysqli_query($con, "SELECT x.*, z.`fullname`, y.`action_by` FROM `hr_location` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN (SELECT `lo_id`, MAX(`created_on`) AS max_created_on FROM `hr_location_history` GROUP BY `lo_id`) latest_y ON x.`id` = latest_y.`lo_id` JOIN `hr_location_history` y ON x.`id` = y.`lo_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`app_status` = '4' AND (x.`created_by` = '$sessionid' OR y.`action_by` = '$sessionid')" . $wherecon . "");
    }
    // Output CSV data
    $output = fopen('php://output','w');
    fputcsv($output, array('Slno', 'Processed By', 'Location Name', 'Location Type', 'Status', 'Created On', 'Stage'));

    // Output CSV rows

    $i=1;
    while ($fetch = mysqli_fetch_object($result)) {
        // Status logic
        $status = '';
        $stage_no = $fetch->stage;
        $stat = $fetch->app_status;
        $url = 'master_hr/new_mngloc.php';
        $menuid = getMenuById($con, $url);
        $table_name = "hr_location_history";
        $fieldname = "lo_id";
        $refid = $fetch->id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        if ($stat == '0') {
            $status = 'Request Raised';
        } else {
            $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
        }

        
        $empid = $fetch->created_by;
        $url = "master_hr/new_mngloc.php";
        $menuid = getMenuById($con, $url);
        $deptid = getdeptid($con, $empid);
        $stage_no = $fetch->stage;
        $stat = $fetch->app_status;
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $color = 'color:Red';
        } else {
            $data = statuswithother($con, 'hr_location_history', 'lo_id', $fetch->id, $stat, 'action_by');
            $color = 'color:Green';
        }

        // Output CSV row
        fputcsv($output, array(
            $i,
            $fetch->fullname,
            $fetch->lname,
            $fetch->loc_type,
            $status,
            $fetch->created_on,
            $data
        ));
        $i++;
    }

    fclose($output);

    // Don't output HTML in this case
    exit;
}
?>
