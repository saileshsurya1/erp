<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">Create Case For Aprvl List </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "pending_Aprvllist_dtls") {
    //print_r($_REQUEST); exit();
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $output = "";
    $output1 = "";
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

?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th class="text-center">Sl No</th>
                            <th class="text-center">Case No</th>
                            <th class="text-center">Case Id </th>
                            <th class="text-center">Registration Date </th>
                            <th class="text-center">Case Year</th>
                            <th class="text-center">Case Type</th>
                            <th class="text-center">Section</th>
                            <th class="text-center">State </th>
                            <th class="text-center">Court</th>
                            <th class="text-center">Petitioner Id</th>
                            <th class="text-center">Petitioner Name</th>
                            <th class="text-center">Assign Lawyer</th>
                            <th class="text-center">1st Hearing Date</th>
                            <th class="text-center">Case Description</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Creation Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Status Details</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $test = "SELECT x.*, t.`case_type`, s.`court_name`, l.`lawyer_name`, p.`sname`, m.`fullname` FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_create_court` s ON x.`court_id` = s.`id`LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id` WHERE 1=1 $wherecon $wherecon1 ORDER BY x.`id` DESC ";

                        $result = mysqli_query($con, $test);
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }

                        $i = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($fetchp = mysqli_fetch_object($result)) {
                                $url = "master/legal/create_case/create_case_ForApproval.php";
                                $menuid = getMenuById($con, $url);
                                $main_id = $fetchp->id;
                                $case_no = $fetchp->case_no;
                                $case_id = $fetchp->case_id;
                                $regd_date = date('d-m-Y', strtotime($fetchp->regd_date));
                                $case_type = $fetchp->case_type;
                                $case_year = $fetchp->case_year;
                                $section_name = $fetchp->section_name;
                                $sname = $fetchp->sname;
                                $court_type = $fetchp->court_name;
                                $petner_id = $fetchp->petner_id;
                                $petner_name = $fetchp->petner_name;
                                $lawyer_type = $fetchp->lawyer_name;
                                $hearing_date = date('d-m-Y', strtotime($fetchp->hearing_date));
                                $case_desc = $fetchp->case_desc;
                                $created_by_name = getAllemployeedetails($con, $fetchp->created_by, true);
                                $created_by = $fetchp->created_by;
                                $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
                                $approve_status = $fetchp->approve_status;
                                $apprv_stage = $fetchp->apprv_stage;
                                $approved_by = $fetchp->approved_by;

                                $project_id = '';
                                $subproj_id = '';
                                $request_amount = '';

                                $main_id_name = 'id'; 
                                $histrytable = "leg_create_history_dtl"; 
                                $history_fornid = "create_ref_id";
                                $histry_apvlid = "approve_by"; 
                                $histry_act_status = 'status'; 
                                $histry_remrk = "remark"; 
                                $stagenocol = "apvl_stage"; 

                                $deptid = getdeptid($con, $created_by);
                                $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
                                $approver_values = explode(',', $employeeid);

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
                                ?>
                                <tr>
                                    <?php
                                        if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") { ?>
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
                                            <td><?php echo $created_by_name; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                            <td><?php echo $data; ?></td>
                                            <td><?php echo $stat; ?></td>
                                            <?php $i++;
                                        } else if (in_array($sessionid, $approver_values)) { ?>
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
                                            <td><?php echo $created_by_name; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                            <td><?php echo $data; ?></td>
                                            <td><?php echo $stat; ?></td>
                                            <?php $i++;
                                        } 
                                    ?>
                                </tr>
                                <?php
                            }   
                        }?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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

    $mpdf->Output('Create case' . date('dmYHis') . '.pdf', 'D');
}
?>