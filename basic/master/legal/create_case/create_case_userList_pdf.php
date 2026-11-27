<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style= "font-weight: 600;">
        <h2 align="center">Create Case List</h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "all_list_dtls") {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuid = $_REQUEST['menuid'];
    $srch_case_no_type = $_REQUEST['search_case_no_type'];
    $srch_case_id_type = $_REQUEST['search_case_id_type'];
    $srch_case_year_type = $_REQUEST['search_case_year_type'];
    $srch_case_type = $_REQUEST['search_case_type'];
    $srch_section_type = $_REQUEST['search_section_type'];
    $srch_state_type = $_REQUEST['search_state_type'];
    $srch_court_type = $_REQUEST['search_court_type'];
    $srch_Petitioner_id_type = $_REQUEST['search_Petitioner_id_type'];
    $srch_petitioner_type = $_REQUEST['search_petitioner_type'];
    $srch_lawyer_type = $_REQUEST['search_lawyer_type'];
    $creator = $_REQUEST['creator'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $sts = $_REQUEST['sts'];
    $searchall = trim($_REQUEST['search_input_all']);
    $tab_listdata = $_REQUEST['tab_listdata'];


    // Construct WHERE clause
    $wherecon = "";
    $wherecon1 = "";

    if ($srch_case_no_type != "") {
        $wherecon .= "AND x.`case_no`='$srch_case_no_type' ";
    } else if ($srch_case_id_type != "") {
        $wherecon .= "AND x.`case_id`='$srch_case_id_type' ";
    } else if ($srch_case_year_type != "") {
        $wherecon .= "AND x.`case_year`='$srch_case_year_type' ";
    } else if ($srch_case_type != "") {
        $wherecon .= "AND x.`case_typ_id` = '$srch_case_type'";
    } else if ($srch_section_type != "") {
        $wherecon .= "AND x.`section_name` = '$srch_section_type'";
    } else if ($srch_state_type != "") {
        $wherecon .= "AND x.`state_id`='$srch_state_type' ";
    } else if ($srch_court_type != "") {
        $wherecon .= "AND x.`court_id`='$srch_court_type' ";
    } else if ($srch_Petitioner_id_type != "") {
        $wherecon .= "AND x.`petner_id`='$srch_Petitioner_id_type' ";
    } else if ($srch_petitioner_type != "") {
        $wherecon .= "AND x.`petner_name`='$srch_petitioner_type' ";
    } else if ($srch_lawyer_type != "") {
        $wherecon .= "AND x.`assign_lawyer_id`='$srch_lawyer_type' ";
    } else if ($creator != "") {
        $wherecon .= "AND x.`created_by`='$creator' ";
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
                OR DATE(x.hearing_date) = '" . $searchall1 . "' 
                OR DATE(x.regd_date) = '" . $searchall1 . "')";

                $is_date = true;
                break;
            }
        }
        if (!$is_date) {

            $wherecon .= " AND (
                x.`case_no` LIKE '%$searchall%' OR 
                x.`case_id` LIKE '%$searchall%' OR 
                x.`regd_date` LIKE '%$searchall%' OR 
                x.`case_year` LIKE '%$searchall%' OR 
                t.`case_type` LIKE '%$searchall%' OR
                x.`section_name` LIKE '%$searchall%' OR
                p.`sname` LIKE '%$searchall%' OR
                s.`court_name` LIKE '%$searchall%' OR
                x.`petner_id` LIKE '%$searchall%' OR
                x.`petner_name` LIKE '%$searchall%' OR
                l.`lawyer_name` LIKE '%$searchall%' OR
                x.`hearing_date` LIKE '%$searchall%' OR
                x.`case_desc` LIKE '%$searchall%' OR
                m.`fullname` LIKE '%$searchall%' OR
                DATE_FORMAT(x.created_on, '%d-%m-%Y %h:%i %p') LIKE '%$searchall%' OR
                x.`approved_by` LIKE '%$searchall%' 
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
    $query = "SELECT x.*, t.`case_type`, s.`court_name`, l.`lawyer_name`, p.`sname`, m.`fullname` FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_create_court` s ON x.`court_id` = s.`id`LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id` WHERE 1=1 $wherecon $wherecon1 ORDER BY x.`id` DESC ";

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
                <th>Case No</th>
                <th>Case Id</th>
                <th>Registration Date</th>
                <th>Case Type</th>
                <th>Case Year</th>
                <th>Section</th>
                <th>State</th>
                <th>Court</th>
                <th>Petitioner Id</th>
                <th>Petitioner Name</th>
                <th>Assign Lawyer</th>
                <th>1st Hearing Date</th>
                <th>Case Description</th>
                <th>Created By</th>
                <th>Creation Date</th>
                <th>Status</th>
                <th>Status with</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $approve_status = $row['approve_status'];
                $apprv_stage = $row['apprv_stage'];
                $approved_by = $row['approved_by'];
                $created_by = $row['created_by'];
                $status = $row['status'];
                $main_id = $row['id'];
                $histrytable = "leg_create_history_dtl"; //- history table 
                $history_fornid = "create_ref_id";
                $main_id_name = 'id'; // - main table id
                //$maintbl_id = $main_id; // - main table id
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "apvl_stage"; //- history table stage no
                $gid = '';
                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {

                    $data =  payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $gid, $gid, $deptid, $gid, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol);
                } else {

                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                }
                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
                echo "<tr>
                    <td>{$i}</td>
                    <td>{$row['case_no']}</td>
                    <td>{$row['case_id']}</td>
                    <td>" . date('d-m-Y', strtotime($row['regd_date'])) . "</td>  
                    <td>{$row['case_type']}</td>
                    <td>{$row['case_year']}</td>
                    <td>{$row['section_name']}</td>
                    <td>{$row['sname']}</td>
                    <td>{$row['court_name']}</td>
                    <td>{$row['petner_id']}</td>
                    <td>{$row['petner_name']}</td>
                    <td>{$row['lawyer_name']}</td>
                    <td>" . date('d-m-Y', strtotime($row['hearing_date'])) . "</td>  
                    <td>{$row['case_desc']}</td>
                    <td>" . getAllemployeedetails($con, $row['created_by'], true) . "</td>
                    <td>" . date('d-m-Y H:i:s A', strtotime($row['created_on'])) . "</td>   
                    <td>{$data}</td>
                    <td>{$stat}</td>
                </tr>";
                $i++;
            }
            ?>
        </tbody>
    </table>
<?php

    $content = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($content);
    $mpdf->Output('CreateCase' . date('dmYHis') . '.pdf', 'D');
}
?>