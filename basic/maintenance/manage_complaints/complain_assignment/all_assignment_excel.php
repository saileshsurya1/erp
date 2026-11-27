<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: text/csv');
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "CMC_Complaint_Assignment_" . time() . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
<table border="1">
    <thead class="bg-dark">
        <tr>
            <td colspan='10'>
                <h2><b>
                        <center>CMC Complaint Assignment List</center>
                    </b></h2>
            </td>
        </tr>
        <tr>
            <th class="text-center">Sl.no</th>
            <th class="text-center">Assignment ID</th>
            <th class="text-center">Project Name</th>
            <th class="text-center">Sub Project Name</th>
            <th class="text-center">Assigned To</th>
            <th class="text-center">Created By</th>
            <th class="text-center">Created Date</th>
            <th class="text-center">Status</th>
            <th class="text-center">Status With</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $action = $_REQUEST['action'];
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $menuid = $_REQUEST['menuid'];
        $prj_id = $_REQUEST['p_id'];
        $subprj_id = $_REQUEST['sub_id'];
        $assign_id = $_REQUEST['assign_id'];
        $created_id = $_REQUEST['created_id'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata = $_REQUEST['tab_listdata'];

        $wherecon = "";
        $wherecon1 = "";

        // Project and Sub Project Filter
        if ($prj_id == "" || $prj_id == "null") {
            $wherecon .= "";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND m.subprj_id='$subprj_id' ";
            }
        } else {
            $wherecon .= "AND m.prj_id='$prj_id' ";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND m.subprj_id='$subprj_id' ";
            }
        }

        // Created By Filter
        if ($created_id != "") {
            $wherecon .= "AND m.created_by='$created_id' ";
        }

        // Assigned To Filter
        if ($assign_id != "") {
            $wherecon .= "AND m.assign_to='$assign_id' ";
        }

        // Status Filter
        if ($sts != '') {
            if ($sts == '0') {
                $wherecon .= " AND m.status IN ('0','2')";
            } else {
                $wherecon .= " AND m.status='" . $sts . "'";
            }
        }

        // Date Range Filter
        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND date(m.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
        }

        // Search Filter
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND date(m.created_on) = '" . $searchall1 . "'";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    p.pname LIKE '%$searchall%' OR 
                    sp.spname LIKE '%$searchall%' OR 
                    e.fullname LIKE '%$searchall%' OR
                    c.fullname LIKE '%$searchall%' OR
                    m.id LIKE '%$searchall%'
                )";
            }
        }

        // Tab-based Filter
        if ($tab_listdata == "approval_tab") {
            $wherecon1 .= " AND m.`status` ='1'";
        } else if ($tab_listdata == "pending_tab") {
            $wherecon1 .= " AND m.`status` IN ('0','2')";
        } else if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND m.`status` ='3'";
        } else if ($tab_listdata == "reject_tab") {
            $wherecon1 .= " AND m.`status` ='6'";
        } else if ($tab_listdata == "hold_tab") {
            $wherecon1 .= " AND m.`status` ='4'";
        } else {
            $wherecon1 .= "";
        }

        $test = "SELECT 
                    m.id,
                    m.prj_id,
                    m.subprj_id,
                    m.assign_to,
                    m.created_by,
                    m.created_on,
                    m.status,
                    m.apprv_stage,
                    p.pname,
                    sp.spname,
                    e.fullname as assigned_emp,
                    c.fullname as created_by_name
                 FROM main_comp_assignment m
                 LEFT JOIN prj_project p ON m.prj_id = p.id
                 LEFT JOIN prj_subproject sp ON m.subprj_id = sp.id
                 LEFT JOIN mstr_emp e ON m.assign_to = e.id
                 LEFT JOIN mstr_emp c ON m.created_by = c.id
                 WHERE m.created_by='$sessionid' $wherecon $wherecon1 
                 ORDER BY m.id DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetchp = mysqli_fetch_object($result)) {
                $main_id = $fetchp->id;
                $prj_id = $fetchp->prj_id;
                $subprj_id = $fetchp->subprj_id;
                $prj_nm = $fetchp->pname;
                $subprj_nm = $fetchp->spname;
                $assigned_emp = $fetchp->assigned_emp;
                $created_by = $fetchp->created_by;
                $created_by_name = $fetchp->created_by_name;
                $approve_status = $fetchp->status;
                $apprv_stage = $fetchp->apprv_stage;
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_on));

                // History table configuration
                $histrytable = "main_comp_assignment_history";
                $history_fornid = "assign_id";
                $histry_apvlid = "approve_by";
                $histry_act_status = 'status';
                $histry_remrk = "remark";
                $stagenocol = "apvl_stage";
                $main_id_name = 'id';
                $request_amount = '';
                $deptid = getdeptid($con, $created_by);
                $orgnid = '';

                // Get status with information
                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol, $orgnid);
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                }

                // Get status text
                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
        ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $main_id; ?></td>
                    <td><?php echo $prj_nm; ?></td>
                    <td><?php echo $subprj_nm; ?></td>
                    <td><?php echo $assigned_emp; ?></td>
                    <td><?php echo $created_by_name; ?></td>
                    <td><?php echo $created_on; ?></td>
                    <td><?php echo $stat; ?></td>
                    <td><?php echo $data; ?></td>
                </tr>
        <?php
                $i++;
            }
        } else {
            echo '<tr><td colspan="9"><center>No Record Found</center></td></tr>';
        }
        ?>
    </tbody>
</table>