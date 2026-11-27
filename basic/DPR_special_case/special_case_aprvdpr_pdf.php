<?php
ob_start();
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
include_once("../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style= "font-weight: 600;">
        <h2 align="center">Special Case DPR Pending List</h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

$sessionid = $_SESSION['ERP_SESS_ID'];
// echo $sessionid;exit;
$action = $_REQUEST['action'];
if ($action == "special_case_aprv") {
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
                y.fullname LIKE '%$searchall%' OR             
                x.created_on LIKE '%$searchall%' OR   
                x.created_by LIKE '%$searchall%' OR           
                x.user_ip_address LIKE '%$searchall%' OR           
                x.ip_address LIKE '%$searchall%'
            )";
        }
    }

    // Tab-specific condition
    if ($tab_listdata == "recheck_tab") {

        $wherecon1 .= " AND x.`approve_status` ='3' AND x.`approved_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {

        $wherecon1 .= " AND x.`approve_status` ='4' AND x.`approved_by`='$sessionid' ";
    } else {
        $wherecon1 .= " AND x.`approve_status` IN ('0','2') ";
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    // Execute Query
    $query = "SELECT x.*,y.fullname  FROM `special_case_dpr` x JOIN mstr_emp y ON x.created_by=y.id WHERE x.id IN  ( SELECT MAX(id) FROM special_case_dpr GROUP BY pdate,created_by) $wherecon $wherecon1  ORDER BY x.id DESC";

    $result = mysqli_query($con, $query);
    if (!$result) {
        die('SQL Error: ' . mysqli_error($con));
    }
    // Generate PDF content
?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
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
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_object($result)) {
                                $main_id = $row->id;
                                $approve_status = $row->approve_status;
                                $apprv_stage = $row->stage_no;
                                $approved_by = $row->approved_by;
                                $created_by = $row->created_by;
                                $dpr_date = date("d-m-Y", strtotime($row->pdate));
                                $created_by_name = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='" . $row->created_by . "'"))->fullname;
                                $created_on = date('d-m-Y H:i:s A', strtotime($row->created_on));
                                $user_ip_address = $row->user_ip_address;
                                $ip_address_aprv = ($row->ip_address != '') ? $row->ip_address : (($row->status != 1) ? '<span style="color: red;">Not Approved Yet</span>' : '');

                                $main_id_name = 'id'; // Main table ID
                                $histrytable = "special_case_dpr_history"; // History table 
                                $history_fornid = "spcldpr_ref_id";
                                $histry_apvlid = "approve_by";
                                $histry_act_status = 'status';
                                $histry_remrk = "remark";
                                $stagenocol = "apvl_stage";
                                $deptid = getdeptid($con, $created_by);
                                $gid = "";

                                if ($approve_status == '0' || $approve_status == '2') {
                                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $gid, $gid, $deptid, $gid, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol);
                                } else {
                                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid);
                                }

                                if ($approve_status == '0') {
                                    $stat = 'Request Raised';
                                } else {
                                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                                }

                                $approver = checkbutton($con, $menuid, $apprv_stage, $approve_status, $gid, $gid, $deptid, $gid, $histrytable = '', $history_fornid = '', $main_id, $histry_apvlid = '', $histry_act_status = '', $created_by);
                                $approvers_array = explode(',', $approver);

                                if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                        ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $created_by_name; ?></td>
                                        <td><?php echo $dpr_date; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $user_ip_address; ?></td>
                                        <td><?php echo $ip_address_aprv; ?></td>
                                        <td><?php echo $stat; ?></td>
                                        <td><?php echo $data; ?></td>
                                    </tr>
                                    <?php

                                } else {
                                    if (in_array($sessionid, $approvers_array)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $created_by_name; ?></td>
                                            <td><?php echo $dpr_date; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                            <td><?php echo $user_ip_address; ?></td>
                                            <td><?php echo $ip_address_aprv; ?></td>
                                            <td><?php echo $stat; ?></td>
                                            <td><?php echo $data; ?></td>
                                        </tr>
                        <?php
                                    }
                                }
                            }
                        } else {
                            echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
<?php
    $content = ob_get_contents();
    ob_end_clean();
    $customCss = '
            table, th, td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            .table td, .table th {
                font-size: 11px;
            }
            .bordn {
                border-bottom: none;
            }
        ';

    $mpdf->WriteHTML($customCss, 1);
    $mpdf->WriteHTML($content, 2);

    $mpdf->Output('Create Special_Case_DPR_Aprv.pdf', 'D');
}
?>