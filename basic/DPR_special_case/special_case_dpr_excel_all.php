<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: text/csv');
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "Special_Case_DPR_All.xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
  ?>
  <tr>
  <td>
    <h2 style="text-align: center;"><b>Special Case DPR List</b></h2>
  </td>
</tr>
  <?php

$action = $_REQUEST['action'];

if ($action == "special_case_all") {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuid = $_REQUEST['menuid'];
    $emp_name = $_REQUEST['emp_name'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $sts = $_REQUEST['sts'];
    $searchall = trim($_REQUEST['search_input_all']);
    $tab_listdata = $_REQUEST['tab_listdata'];

    $wherecon = "";
    $wherecon1 = "";

    if ($emp_name != "") {
        $wherecon .= "AND x.created_by = '$emp_name'";
    } else {
        $wherecon .= "";
    }
    // status
    if ($sts != '') {
        if ($sts == '0') {
            $wherecon .= " AND x.approve_status IN ('0','2')";
        } else {
            $wherecon .= " AND x.approve_status='" . $sts . "'";
        }
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`created_on`) BETWEEN '$fdt' AND '$tdt'";
    }

    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND (DATE(x.created_on) = '" . $searchall1 . "' 
                OR DATE(x.pdate) = '" . $searchall1 . "')";

                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $wherecon .= " AND (
                   
                y.fullname LIKE '%$searchall%' OR             
                x.created_on LIKE '%$searchall%' OR   
                x.created_by LIKE '%$searchall%' OR           
                x.ip_address LIKE '%$searchall%' OR           
                x.user_ip_address LIKE '%$searchall%' 
            )";
        }
    }

    if ($tab_listdata == "approval_tab") {

        $wherecon1 .= " AND x.`approve_status` ='1' ";
    } else if ($tab_listdata == "pending_tab") {

        $wherecon1 .= " AND x.`approve_status` IN ('0','2') ";
    } else if ($tab_listdata == "recheck_tab") {

        $wherecon1 .= " AND x.`approve_status` ='3' ";
    } else if ($tab_listdata == "reject_tab") {

        $wherecon1 .= "AND x.`approve_status` ='6' ";
    } else if ($tab_listdata == "hold_tab") {

        $wherecon1 .= " AND x.`approve_status` ='4' ";
    } else {
        $wherecon1 .= " ";
    }

    $query = "SELECT x.*,y.fullname  FROM `special_case_dpr` x JOIN mstr_emp y ON x.created_by=y.id WHERE  x.id IN  ( SELECT MAX(id) FROM special_case_dpr GROUP BY pdate,created_by) $wherecon $wherecon1  ORDER BY x.id DESC";

    $result = mysqli_query($con, $query);
    if (!$result) {
        die('SQL Error: ' . mysqli_error($con));
    }
    
    echo "<table border='1'>
        <thead>
            <tr>
                <th>Sl No</th>
                <th>DPR By</th>
                <th>DPR Date</th>
                <th>DPR Submitted On</th>
                <th>User IP</th>
                <th>Approver IP</th>
                <th>Work Details</th>
                <th>Status</th>
                <th>Stage</th>
            </tr>
        </thead>
        <tbody>";
    $i = 1;
    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_object($result)) {
            $main_id = $row->id;
            $approve_status = $row->approve_status;
            $apprv_stage = $row->stage_no;
            $approved_by = $row->approved_by;
            $created_by = $row->created_by;
            // $status = $row->status;
            // $ip_address = $row->ip_address;
            $main_id_name = 'id'; // - main table id
            //- status with
            $histrytable = "special_case_dpr_history"; //- history table 
            $history_fornid = "spcldpr_ref_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            $deptid = getdeptid($con, $created_by);
            

            if ($approve_status == '0' || $approve_status == '2') {
                $data =   payliststatuswith($con, $menuid, $apprv_stage, $approve_status,$gid,$gid,$deptid,$gid, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol);
                // echo $menuid .'--'.$apprv_stage .'--'.$approve_status.'--'.$gid.'--'.$gid.'--'.$deptid.'--'.$gid .'--'.$created_by .'--'.$histrytable .'--'.$history_fornid .'--'.$histry_apvlid .'--'.$histry_act_status .'--'.$main_id_name .'--'.$main_id .'--'.$stagenocol;exit;
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid);
            }

            if ($approve_status == '0') {
                $stat = 'Request Raised';
            } else {
                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
            }

            echo '<tr>
                <td>' . $i . '</td>               
                <td>' . $row->fullname . '</td>
                <td>' . date('d-m-Y', strtotime($row->pdate)) . '</td> 
                <td>' . date('d-m-Y h:i:s A', strtotime($row->created_on)) . '</td>     
                <td>' . $row->user_ip_address . '</td>
                <td>' . $row->ip_address . '</td>
                <td>' . $row->workdtls . '</td>
                <td>' . $stat . '</td>
                <td>' . $data . '</td>
             
                 
        </tr>';
            $i++;
        }
    }
    echo "</tbody></table>";
}
