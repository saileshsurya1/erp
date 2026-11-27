<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: text/csv');
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "CreateCase" . time() . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$maxStage = getmaxStage($con, "leg_create_history_dtl", "apvl_stage");

?>
<table border="1">
    <thead class="bg-dark">
        <tr>
            <td colspan='<?php echo 31 + (int) $maxStage; ?>'>
                <h2>
                    <b>
                        <center>Create Case All List </center>
                    </b>
                </h2>
            </td>
        </tr>
        <tr>
            <th class="text-center">Sl No</th>
            <th class="text-center">Case No</th>
            <th class="text-center">Case Id </th>
            <th class="text-center">Registration Date </th>
            <th class="text-center">Case Type</th>
            <th class="text-center">Case Year</th>
            <th class="text-center">Section</th>
            <th class="text-center">State </th>
            <th class="text-center">Court</th>
            <th class="text-center">Petitioner Id</th>
            <th class="text-center">Petitioner Name</th>
            <th class="text-center">Assign Lawyer</th>
            <th class="text-center">1st Hearing Date</th>
            <th class="text-center">Case Description</th>
            <th class="text-center">Party Name</th>
            <th class="text-center">Party Type</th>
            <th class="text-center">Responsible Person</th>
            <th class="text-center">Party Phone No</th>
            <th class="text-center">Party Email Id</th>
            <th class="text-center">Party Address</th>
            <th class="text-center">Dependent</th>
            <th class="text-center">Dependent Name</th>
            <th class="text-center">Dependent Phone No</th>
            <th class="text-center">Dependent Email Id</th>
            <th class="text-center">Dependent Address</th>
            <th class="text-center">Other Details</th>
            <th class="text-center">Other Description</th>
            <th class="text-center">Created By</th>
            <th class="text-center">Creation Date</th>
            <th class="text-center">Status</th>
            <th class="text-center">Status Details</th>
            <th class="text-center">Remark</th>
            <?php
            echo getApprover_delay_dynamic_th($con, "leg_create_history_dtl", "apvl_stage");
            ?>
        </tr>
    </thead>
    <tbody>

        <?php
        $action = $_REQUEST['action'];
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $wherecon = "";
        $wherecon1 = "";
        $all_data_arr = array();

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

        $test = "SELECT x.*, t.case_type, m.fullname, s.court_name, l.lawyer_name, p.sname, party.party_name, party.party_type, party.respn_prsn, party.crt_phone_no, party.crt_email_id, party.crt_addrss, dep.dependent, dep.depdant_name, dep.phone_no, dep.dpnd_mail, dep.dpnd_addrss, oth.dtls_name, oth.descript FROM leg_create_case_dtl x LEFT JOIN leg_case_type t ON x.case_typ_id = t.id LEFT JOIN leg_create_court s ON x.court_id = s.id LEFT JOIN leg_create_lawyer l ON x.assign_lawyer_id = l.id LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN prj_state p ON x.state_id = p.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(party_name SEPARATOR ', ') AS party_name, GROUP_CONCAT(party_type SEPARATOR ', ') AS party_type, GROUP_CONCAT(respn_prsn SEPARATOR ', ') AS respn_prsn, GROUP_CONCAT(crt_phone_no SEPARATOR ', ') AS crt_phone_no, GROUP_CONCAT(crt_email_id SEPARATOR ', ') AS crt_email_id, GROUP_CONCAT(crt_addrss SEPARATOR ', ') AS crt_addrss FROM leg_create_case_party GROUP BY create_ref_id) AS party ON party.create_ref_id = x.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(dependent SEPARATOR ', ') AS dependent, GROUP_CONCAT(depdant_name SEPARATOR ', ') AS depdant_name, GROUP_CONCAT(phone_no SEPARATOR ', ') AS phone_no, GROUP_CONCAT(crt_email_id SEPARATOR ', ') AS dpnd_mail, GROUP_CONCAT(crt_addrss SEPARATOR ', ') AS dpnd_addrss FROM leg_depend_dtl GROUP BY create_ref_id) AS dep ON dep.create_ref_id = x.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(dtls_name SEPARATOR ', ') AS dtls_name, GROUP_CONCAT(descript SEPARATOR ', ') AS descript FROM leg_dtls_desc GROUP BY create_ref_id) AS oth ON oth.create_ref_id = x.id WHERE 1=1 $wherecon $wherecon1 ORDER BY x.`id` DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }
        $i = 1;
        if (mysqli_num_rows($result) > 0) {

            while ($fetchp = mysqli_fetch_object($result)) {
                $main_id = $fetchp->id;
                $case_no = $fetchp->case_no;
                $case_id = $fetchp->case_id;
                $regd_date = date('d-m-Y ', strtotime($fetchp->regd_date));
                $case_type = $fetchp->case_type;
                $case_year = $fetchp->case_year;
                $section_name = $fetchp->section_name;
                $sname = $fetchp->sname;
                $court_type = $fetchp->court_name;
                $petner_id = $fetchp->petner_id;
                $petner_name = $fetchp->petner_name;
                $lawyer_type = $fetchp->lawyer_name;
                $hearing_date = date('d-m-Y ', strtotime($fetchp->hearing_date));
                $case_desc = $fetchp->case_desc;
                $party_name = $fetchp->party_name;
                $party_type = $fetchp->party_type;
                $respn_prsn = $fetchp->respn_prsn;
                $crt_phone_no = $fetchp->crt_phone_no;
                $crt_email_id = $fetchp->crt_email_id;
                $crt_addrss = $fetchp->crt_addrss;
                $dependent = $fetchp->dependent;
                $depdant_name = $fetchp->depdant_name;
                $phone_no = $fetchp->phone_no;
                $dpnd_mail = $fetchp->dpnd_mail;
                $dpnd_addrss = $fetchp->dpnd_addrss;
                $dtls_name = $fetchp->dtls_name;
                $descript = $fetchp->descript;
                $created_by_name = $fetchp->fullname;
                $created_by = $fetchp->created_by;
                $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
                $approve_status = $fetchp->approve_status;
                $apprv_stage = $fetchp->apprv_stage;
                $approved_by = $fetchp->approved_by;
                $remark = $fetchp->remark;
                // $status = $fetchp->status;
                // $ip_address = $fetchp->ip_address;

                $main_id_name = 'id'; // - main table id

                //- status with
                $histrytable = "leg_create_history_dtl"; //- history table 
                $history_fornid = "create_ref_id";
                //$maintbl_id = $main_id; // - main table id
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "apvl_stage"; //- history table stage no

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =   payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $gid, $gid, $deptid, $gid, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol);
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid);
                }

                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }

                $approver_array = getApprover_delay($con, $histrytable, $history_fornid, $histry_act_status, $stagenocol, $histry_apvlid, 'created_on', $main_id);

        ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $case_no; ?></td>
                    <td><?php echo $case_id; ?></td>
                    <td><?php echo $regd_date; ?></td>
                    <td><?php echo $case_year; ?></td>
                    <td><?php echo $case_type; ?></td>
                    <td><?php echo $section_name; ?></td>
                    <td><?php echo $sname; ?></td>
                    <td><?php echo $court_type; ?></td>
                    <td><?php echo $petner_id; ?></td>
                    <td><?php echo $petner_name; ?></td>
                    <td><?php echo $lawyer_type; ?></td>
                    <td><?php echo $hearing_date; ?></td>
                    <td><?php echo $case_desc; ?></td>
                    <td><?php echo $party_name; ?></td>
                    <td><?php echo $party_type; ?></td>
                    <td><?php echo $respn_prsn; ?></td>
                    <td><?php echo $crt_phone_no; ?></td>
                    <td><?php echo $crt_email_id; ?></td>
                    <td><?php echo $crt_addrss; ?></td>
                    <td><?php echo $dependent; ?></td>
                    <td><?php echo $depdant_name; ?></td>
                    <td><?php echo $phone_no; ?></td>
                    <td><?php echo $dpnd_mail; ?></td>
                    <td><?php echo $dpnd_addrss; ?></td>
                    <td><?php echo $dtls_name; ?></td>
                    <td><?php echo $descript; ?></td>
                    <td><?php echo getAllemployeedetails($con, $fetchp->created_by, true); ?></td>
                    <td><?php echo $created_on; ?></td>
                    <td><?php echo $stat; ?></td>
                    <td><?php echo $data; ?></td>
                    <td><?php echo $remark; ?></td>
                    <?php
                    echo getApprover_delay_dynamic_td($approver_array, $maxStage);
                    ?>
                </tr>
        <?php
                $i++;
            }
        } else {
            echo '<tr><td colspan="' . (32 + (int) $maxStage) . '"><center>No Record Found</center></td></tr>';
        }
        ?>
    </tbody>
</table>