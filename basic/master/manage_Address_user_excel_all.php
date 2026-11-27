<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: text/csv');
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "Address_Management_Excel_" . date('Y-m-d_H-i-s') . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");

require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');

$action = $_REQUEST['action'];

if ($action == "manage_address_user" || $action == "manage_address_all") {
    $page_name = $_REQUEST['page_name'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuid = $_REQUEST['menuid'];
    $from_dt = $_REQUEST['from_dt'] ?? '';
    $to_dt = $_REQUEST['to_dt'] ?? '';
    $sts = $_REQUEST['sts'] ?? '';
    $searchall = trim($_REQUEST['searchall'] ?? '');
    $tab_listdata = $_REQUEST['tab_listdata'] ?? '';

    // Get additional parameters
    $gst = $_REQUEST['gst'] ?? '';
    $did = $_REQUEST['did'] ?? '';
    $sid = $_REQUEST['sid'] ?? '';
    $addrss_type = $_REQUEST['addrss_type'] ?? '';
    $org_id = $_REQUEST['org_id'] ?? '';
    $created_by = $_REQUEST['created_by'] ?? '';

    // Define col and ord safely
    $col = $_REQUEST['col'];
    $ord = $_REQUEST['ord'] ?? 'DESC';
    $col = "x.id";

    // Construct WHERE clause
    $order_by = "ORDER BY $col $ord";
    $wherecon = "";

    if ($page_name == "manage_address_user") {
        $wherecon = "WHERE x.created_by = '$sessionid' ";
    } else {
        $wherecon = "WHERE 1=1 ";
    }


    if ($created_by !== "") {
        $wherecon .= "AND x.created_by = '$created_by'";
    }
    
    if ($gst !== "") {
        $wherecon .= " AND x.gst_no = '" . mysqli_real_escape_string($con, $gst) . "'";
    }

    if ($sid !== "") {
        $wherecon .= " AND x.sid = '" . mysqli_real_escape_string($con, $sid) . "'";
    }

    if ($did !== "") {
        $wherecon .= " AND x.did = '" . mysqli_real_escape_string($con, $did) . "'";
    }

    if ($org_id !== "") {
        $wherecon .= " AND x.org_id = '" . mysqli_real_escape_string($con, $org_id) . "'";
    }

    if ($addrss_type !== "") {
        $wherecon .= " AND x.addrss_type = '" . mysqli_real_escape_string($con, $addrss_type) . "'";
    }

    if ($sts !== "") {
        if ($sts == "0") {
            $wherecon .= " AND x.final_approval IN ('0','2') ";
        } else if ($sts == "1") {
            $wherecon .= " AND x.final_approval = '1' ";
        } else if ($sts == "3") {
            $wherecon .= " AND x.final_approval = '3' ";
        } else if ($sts == "4") {
            $wherecon .= " AND x.final_approval = '4' ";
        } else if ($sts == "6") {
            $wherecon .= " AND x.final_approval = '6' ";
        }
    }

    if (!empty($from_dt)) {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = !empty($to_dt) ? date('Y-m-d', strtotime($to_dt)) : date('Y-m-d');
        $wherecon .= " AND DATE(x.created_on) BETWEEN '$fdt' AND '$tdt'";
    }

    $wherecon1 = "";
    if ($tab_listdata == "approval_tab") {
        $wherecon1 .= " AND x.final_approval = '1' ";
    } else if ($tab_listdata == "pending_tab") {
        $wherecon1 .= " AND x.final_approval IN ('0','2') ";
    } else if ($tab_listdata == "recheck_tab") {
        $wherecon1 .= " AND x.final_approval = '3' ";
    } else if ($tab_listdata == "reject_tab") {
        $wherecon1 .= " AND x.final_approval = '6' ";
    } else if ($tab_listdata == "hold_tab") {
        $wherecon1 .= " AND x.final_approval = '4' ";
    }
    $wherecon .= $wherecon1;

    if (!empty($searchall)) {
        $searchall = trim($searchall);
        $is_date = false;

        $formats = [
            'd-m-Y H:i',
            'd-m-Y',
            'd/m/Y',
            'Y-m-d',
            'Y/m/d',
            'd/m/Y H:i',
            'Y-m-d H:i',
            'Y/m/d H:i:s'
        ];

        foreach ($formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date && $date->format($format) === $searchall) {
                $likeDate = $date->format('Y-m-d');
                $wherecon .= " AND (x.created_on LIKE '%$likeDate%')";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $safeSearch = mysqli_real_escape_string($con, $searchall);
            $wherecon .= " AND (
                x.created_on LIKE '%$safeSearch%' OR
                x.addrss_type LIKE '%$safeSearch%' OR
                x.gst_no LIKE '%$safeSearch%' OR
                y.sname LIKE '%$safeSearch%' OR
                z.distname LIKE '%$safeSearch%' OR
                b.fullname LIKE '%$safeSearch%' OR
                a.organisation LIKE '%$safeSearch%'
            )";
        }
    }
}
?>

<table border="1" cellpadding="7" cellspacing="0" style="border-collapse: collapse; font-family: Arial;">
    <thead class="bg-dark">
        <tr>
            <th>SL. NO</th>
            <th>CREATED ON</th>
            <th>CREATED BY</th>
            <th>ORGANISATION</th>
            <th>ADDRESS TYPE</th>
            <th>STATE NAME</th>
            <th>DIST NAME</th>
            <th>PIN CODE</th>
            <th>ADDRESS 1</th>
            <th>ADDRESS 2</th>
            <th>ADDRESS 3</th>
            <th>GST NO.</th>
            <th>STATUS</th>
            <th>PENDING WITH</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $test = "
            SELECT 
                x.*, 
                y.sname, 
                z.distname, 
                a.organisation,
                b.fullname AS fullname
            FROM pur_address x
            LEFT JOIN prj_state y ON x.sid = y.id
            LEFT JOIN mstr_emp b ON x.created_by = b.id
            LEFT JOIN prj_district z ON x.did = z.id
            LEFT JOIN prj_organisation a ON x.org_id = a.id
            $wherecon $order_by";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetchp = mysqli_fetch_assoc($result)) {
                $main_id = $fetchp['id'];
                $approve_status = $fetchp['final_approval'];
                $stage_no = $fetchp['approval_stage'];
                $created_on = $fetchp['created_on'];
                $created_by = $fetchp['created_by'];

                $stat = '';
                $data = '';

                $histrytable = "pur_address_approval_history";
                $history_fornid = "rel_id";
                $histry_apvlid = "approve_by";
                $histry_act_status = 'status';
                $histry_remrk = "remark";
                $stagenocol = "apvl_stage";
                $request_amount = "";
                $main_id_name = 'id';
                $org = $fetchp['org_id'] ?? '';
                $prj_id = "";
                $subprj_id = "";

                $deptid = getdeptid($con, $created_by);
                $table = "pur_address";//details table name
  
  $statuscol ="final_approval";// approved by column name in approval details table
  $stagecol = "approval_stage";
        $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                
                $group_id = getDbResult($con,'group_id' , $histrytable, $where);

                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith(
                        $con,
                        $menuid,
                        $stage_no,
                        $approve_status,
                        $prj_id,
                        $subprj_id,
                        $deptid,
                        $request_amount,
                        $created_by,
                        $histrytable,
                        $history_fornid,
                        $histry_apvlid,
                        $histry_act_status,
                        $main_id_name,
                        $main_id,
                        $stagenocol,
                        $org,'group_id', $group_id ,$table,$statuscol,$stagecol
                    );
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                }

                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }

                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td>' . date('d-m-Y h:i A', strtotime($fetchp['created_on'])) . '</td>';

                // if ($page_name !== "manage_address_user") {
                echo '<td>' . htmlspecialchars($fetchp['fullname'] ?? '') . '</td>';
                // }
        
                echo '<td>' . htmlspecialchars($fetchp['organisation'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($fetchp['addrss_type'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($fetchp['sname'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($fetchp['distname'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($fetchp['pin_code'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($fetchp['addrs_1'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($fetchp['addrs_2'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($fetchp['addrs_3'] ?? '') . '</td>';
                echo '<td>' . strtoupper($fetchp['gst_no'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($stat) . '</td>';
                echo '<td>' . htmlspecialchars($data) . '</td>';
                echo '</tr>';
            }
        } else {
            $colspan = ($page_name !== "manage_address_user") ? "10" : "9";
            echo '<tr><td colspan="' . $colspan . '" style="text-align: center;">No Record Found</td></tr>';
        }
        ?>
    </tbody>
</table>