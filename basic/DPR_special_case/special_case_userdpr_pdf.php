<?php
ob_start();
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
include_once("../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style= "font-weight: 600;">
        <h2 align="center">Special Case DPR User List</h2>
    </div>');
$mpdf->setFooter('{PAGENO}');
$sessionid = $_SESSION['ERP_SESS_ID'];
$action = $_REQUEST['action'];
if ($action == "special_case_user") {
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
    }  
     else {
        $wherecon .= "";
    }

    //-status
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
        $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }
    //- for all search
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
                y.id LIKE '%$searchall%' OR     
                y.fullname LIKE '%$searchall%' OR             
                x.created_on LIKE '%$searchall%' OR   
                x.created_by LIKE '%$searchall%' OR           
                x.user_ip_address LIKE '%$searchall%' OR           
                x.ip_address LIKE '%$searchall%' 
            )";
            
        }
    }

    // Tab-specific condition
    if ($tab_listdata == "approval_tab") {

        $wherecon1 .= " AND x.`approve_status` ='1' AND x.`created_by`='$sessionid' ";
    } else if ($tab_listdata == "pending_tab") {

        $wherecon1 .= " AND x.`approve_status` IN ('0','2') AND x.`created_by`='$sessionid' ";
    } else if ($tab_listdata == "recheck_tab") {

        $wherecon1 .= " AND x.`approve_status` ='3' AND x.`created_by`='$sessionid' ";
    } else if ($tab_listdata == "reject_tab") {

        $wherecon1 .= "AND x.`approve_status` ='6' AND x.`created_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {

        $wherecon1 .= " AND x.`approve_status` ='4' AND x.`created_by`='$sessionid' ";
    } else {
        $wherecon1 .= " AND x.`created_by`='$sessionid' ";
    }

    // Execute Query
    $query = "SELECT x.*,y.fullname  FROM `special_case_dpr` x JOIN mstr_emp y ON x.created_by=y.id WHERE x.`created_by`=".$_SESSION['ERP_SESS_ID']." AND  x.id IN  ( SELECT MAX(id) FROM special_case_dpr GROUP BY pdate,created_by) $wherecon $wherecon1  ORDER BY x.id DESC"; 

    $result = mysqli_query($con, $query);
    if (!$result) {
        die('SQL Error: ' . mysqli_error($con));
    }

    // Generate PDF content
    ?>
    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse; font-family: Arial; font-size: 11px;">
        <thead>
            <tr>
                <th>Sl No</th>
                <th>DPR By</th>
                <th>DPR Date</th>
                <th>DPR Submitted On</th>
                <th>User IP</th>
                <th>Approver IP</th>
                <th>Status</th>
                <th>Stage</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($row = mysqli_fetch_object($result)) {
               // echo '<pre>';print_r($row);exit;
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
                $gid="";
                
    
                if ($approve_status == '0' || $approve_status == '2') {
                    // echo  $menuid .'**'. $apprv_stage .'**'. $approve_status .'**'. $gid .'**'.$gid .'**'. $deptid .'**'. $gid .'**'.$created_by .'**'. $histrytable .'**'. $history_fornid .'**'. $histry_apvlid .'**'. $histry_act_status .'**'. $main_id .'**'. $main_id_name .'**'. $stagenocol;exit;

                    $data =   payliststatuswith($con, $menuid, $apprv_stage, $approve_status,$gid,$gid, $deptid,$gid,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$main_id, $main_id_name,$stagenocol);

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
                    <td>' . $stat . '</td>
                    <td>' . $data . '</td>
                 
                     
            </tr>';
                $i++;
            }
            ?>
        </tbody>
    </table>
    <?php

    $content = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($content);
    $mpdf->Output('Special_Case_DPR_User.pdf', 'D');
}
?>
