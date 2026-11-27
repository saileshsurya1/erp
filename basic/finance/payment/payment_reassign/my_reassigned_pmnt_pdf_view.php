<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Arial',    // default font family
    15,    // margin_left
    15,    // margin right
    15,    // margin top
    15,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="16" align="center">My Reassign Payment Requests</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();

?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" style="border-collapse: collapse; font-family: Arial; ">
                <thead>
                    <tr>
                        <th class="text-center">Sl No.</th>
                        <th class="text-center">Request Number</th>
                        <th class="text-center">Employee Code</th>
                        <th class="text-center">Payment Request For</th>
                        <th class="text-center">Party Name</th>
                        <th class="text-center">Project Name</th>
                        <th class="text-center">Sub Project Name</th>
                        <th class="text-center">Organisation</th>
                        <th class="text-center">Order No</th>
                        <th class="text-center">Request By</th>
                        <th class="text-center">Request Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $tabid = $_GET['tabid'];
                    $tabid_q = $_GET['id'];
                    $empId = $_SESSION['ERP_SESS_ID'];
                    $sessionid = $_GET['empid'];
                    $statusMapping = array(
                        '1' => 'Approve',
                        '0' => 'Pending',
                        '2' => 'Pending',
                        '3' => 'Recheck',
                        '6' => 'Reject',
                        '4' => 'Hold'
                    );
                    // CONDITION
                    $request_no = isset($_GET['request_no']) ? mysqli_real_escape_string($con, $_GET['request_no']) : '';
                    $emp_code = isset($_GET['emp_code']) ? mysqli_real_escape_string($con, $_GET['emp_code']) : '';
                    $request_for = isset($_GET['request_for']) ? mysqli_real_escape_string($con, $_GET['request_for']) : '';
                    $party_name = isset($_GET['party_name']) ? mysqli_real_escape_string($con, $_GET['party_name']) : '';
                    $org_id = isset($_GET['org_id']) ? mysqli_real_escape_string($con, $_GET['org_id']) : '';
                    $prjct_id = isset($_GET['prjct_id']) ? mysqli_real_escape_string($con, $_GET['prjct_id']) : '';
                    $sbprjct_id = isset($_GET['sbprjct_id']) ? mysqli_real_escape_string($con, $_GET['sbprjct_id']) : '';
                    $order_no = isset($_GET['order_no']) ? mysqli_real_escape_string($con, $_GET['order_no']) : '';
                    $fullname = isset($_GET['fullname']) ? mysqli_real_escape_string($con, $_GET['fullname']) : '';
                    $approval_status = isset($_GET['status']) ? mysqli_real_escape_string($con, $_GET['status']) : '';
                    $altbsurch = isset($_GET['altbsurch']) ? mysqli_real_escape_string($con, $_GET['altbsurch']) : '';

                    $query = "";
                    $query1 = "";

                    if (!empty($request_no)) {
                        $query .= " AND x.`request_no` LIKE '%$request_no%'";
                    }
                    if (!empty($emp_code)) {
                        $query .= " AND x.`emp_code` LIKE '%$emp_code%'";
                    }
                    if (!empty($request_for)) {
                        $query .= " AND x.`request_for` LIKE '%$request_for%'";
                    }
                    if (!empty($party_name)) {
                        $query .= " AND (";
                        $query .= "s.`supplier_name` = '$party_name' ";
                        $query .= "OR v.`vendor_name` = '$party_name' ";
                        $query .= "OR t.`transport_name` = '$party_name' ";
                        $query .= "OR cr.`companynm` = '$party_name' ";
                        $query .= ")";
                    }
                    if (!empty($org_id)) {
                        $query .= " AND x.`org_id` = '$org_id'";
                    }
                    if (!empty($prjct_id)) {
                        $query .= " AND x.`prjct_id` = '$prjct_id'";
                    }
                    if (!empty($sbprjct_id)) {
                        $query .= " AND x.`sbprjct_id` = '$sbprjct_id'";
                    }
                    if (!empty($order_no)) {
                        $query .= " AND x.`order_no` LIKE '%$order_no%'";
                    }
                    if (!empty($fullname)) {
                        $query .= " AND x.`request_by` = '$fullname'"; 
                    }

                    if (!empty($approval_status)) {
                        if ($approval_status == 2) {
                            $query .= " AND (x.approve_status = '0' OR x.approve_status = '2')";
                        } else {
                            $query .= " AND x.approve_status = '" . $approval_status . "'";
                        }
                    }
                    if (!empty($altbsurch)) {
                        $query1 .= " AND (";
                        $query1 .= "TRIM(x.`request_no`) LIKE '%$altbsurch%' OR ";
                        $query1 .= "DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%' OR ";
                        $query1 .= "TRIM(x.`emp_code`) LIKE '%$altbsurch%' OR ";
                        $query1 .= "x.`request_for` LIKE '%$altbsurch%' OR ";
                        $query1 .= "h.`pname` LIKE '%$altbsurch%' OR ";
                        $query1 .= "i.`spname` LIKE '%$altbsurch%' OR ";
                        $query1 .= "o.`organisation` LIKE '%$altbsurch%' OR ";
                        $query1 .= "c.`fullname` LIKE '%$altbsurch%' OR ";
                        $query1 .= "s.`supplier_name` LIKE '%$altbsurch%' OR ";
                        $query1 .= "v.`vendor_name` LIKE '%$altbsurch%' OR ";
                        $query1 .= "t.`transport_name` LIKE '%$altbsurch%' OR ";
                        $query1 .= "cr.`companynm` LIKE '%$altbsurch%' OR ";
                        $query1 .= "TRIM(a.`order_num`) LIKE '%$altbsurch%' ";

                        if (is_numeric($altbsurch)) {
                            $query1 .= "OR x.`approve_status` = '$altbsurch' ";
                            $query1 .= "OR a.`payreq_amt` = '$altbsurch' ";
                        }

                        $query1 .= ")";
                    }

                    // Date filter
                    $date1 = date("Y-m-d", strtotime($_GET['fdt']));
                    $date2 = date("Y-m-d", strtotime($_GET['tdt']));

                    if (!empty($_GET['fdt']) && !empty($_GET['tdt'])) {
                        $dates = " AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2'";
                    } elseif (!empty($_GET['fdt'])) {
                        $dates = " AND DATE(x.`created_on`) = '$date1'";
                    } elseif (!empty($_GET['tdt'])) {
                        $dates = " AND DATE(x.`created_on`) = '$date2'";
                    } else {
                        $dates = "";
                    }
                    if ($tabid == '10') {
                        $result = mysqli_query($con, "SELECT x.id, x.created_on, x.emp_code, x.request_for, x.request_no, x.reqst_amnt, x.assgn_dt, x.assgn_amnt, x.message, x.prjct_id, x.sbprjct_id, x.org_id, x.stage_no, x.approve_status, x.request_by, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`request_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '4') {
                        $result = mysqli_query($con, "SELECT x.id, x.created_on, x.emp_code, x.request_for, x.request_no, x.reqst_amnt, x.assgn_dt, x.assgn_amnt, x.message, x.prjct_id, x.sbprjct_id, x.org_id, x.stage_no, x.approve_status, x.request_by, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` LEFT JOIN `fin_payment_reassgn_hstry_dtls` as g on x.`id` = g.`payment_id` WHERE x.`approve_status` = '" . $tabid . "' AND g.`check_status` = '" . $tabid . "' AND x.`request_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '6') {
                        $result = mysqli_query($con, "SELECT x.id, x.created_on, x.emp_code, x.request_for, x.request_no, x.reqst_amnt, x.assgn_dt, x.assgn_amnt, x.message, x.prjct_id, x.sbprjct_id, x.org_id, x.stage_no, x.approve_status, x.request_by, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`request_by`= '" . $empId . "' AND x.`approve_status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '3') {
                        $result = mysqli_query($con, "SELECT x.id, x.created_on, x.emp_code, x.request_for, x.request_no, x.reqst_amnt, x.assgn_dt, x.assgn_amnt, x.message, x.prjct_id, x.sbprjct_id, x.org_id, x.stage_no, x.approve_status, x.request_by, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`request_by`= '" . $empId . "' AND x.`approve_status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '1') {
                        $result = mysqli_query($con, "SELECT x.id, x.created_on, x.emp_code, x.request_for, x.request_no, x.reqst_amnt, x.assgn_dt, x.assgn_amnt, x.message, x.prjct_id, x.sbprjct_id, x.org_id, x.stage_no, x.approve_status, x.request_by, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`request_by`= '" . $empId . "' AND x.`approve_status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '0') {
                        $result = mysqli_query($con, "SELECT x.id, x.created_on, x.emp_code, x.request_for, x.request_no, x.reqst_amnt, x.assgn_dt, x.assgn_amnt, x.message, x.prjct_id, x.sbprjct_id, x.org_id, x.stage_no, x.approve_status, x.request_by, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` WHERE (x.`approve_status` = '2' OR x.`approve_status` = '0') $query $query1 $dates ORDER BY x.`id` DESC");
                    }
                    $total_results = mysqli_num_rows($result);

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }

                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";
                        $menuid = getMenuById($con, $url);
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $stat = $fetch->approve_status;
                        $stage_no = $fetch->stage_no;
                        $dt = $fetch->created_on;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        $dtntm = explode(" ", $dt);
                        $table = "fin_payment_reassgn_hstry_dtls";
                        $fieldname = "payment_id";
                        $refid = $fetch->id;
                        $hstg_nm = "stage_no";
                        $empid = $fetch->request_by;
                        $deptid = getdeptid($con, $empid);
                        $refcolmn = "check_status";
                        $getfield = "remarks";
                        $project_id = $fetch->prjct_id;
                        $subproj_id = $fetch->sbprjct_id;
                        $request_amount = $fetch->reqst_amnt;
                        $dtlsapprovercol = "approve_by";
                        $tblid = "id";
                        $stageColNmHistory = 'stage_no';
                        $orgn_id = '';
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);
                        //echo $employeeid;exit;
                        if ($stat == 0) {
                            $status = 'Request Raised';
                        } else {
                            $getfield = "remarks";
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        }
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColNmHistory, $orgn_id);
                        } else {
                            $data = statuswithother($con, 'fin_payment_reassgn_hstry_dtls', 'payment_id', $refid, $stat, 'approve_by', 'check_status');
                        }
                    ?>
                        <tr>
                            <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($empid, $approver_values) && $tabid == 0) { { ?>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->request_no) ? $fetch->request_no : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->emp_code) ? $fetch->emp_code : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->request_for) ? $fetch->request_for : 'Not Available'); ?></td>
                                    <?php
                                    if ($fetch->request_for == 'Supplier') { ?>
                                        <td class="text-center"><?php echo (!empty($fetch->supplier_name) ? $fetch->supplier_name : 'Not Available'); ?></td>
                                    <?php } elseif ($fetch->request_for == 'Vendor') { ?>
                                        <td class="text-center"><?php echo (!empty($fetch->vendor_name) ? $fetch->vendor_name : 'Not Available'); ?></td>
                                    <?php } elseif ($fetch->request_for == 'Transporter') { ?>
                                        <td class="text-center"><?php echo (!empty($fetch->transport_name) ? $fetch->transport_name : 'Not Available'); ?></td>
                                    <?php } else { ?>
                                        <td class="text-center"><?php echo (!empty($fetch->companynm) ? $fetch->companynm : 'Not Available'); ?></td>
                                    <?php } ?>
                                    <td class="text-center"><?php echo (!empty($fetch->pname) ? $fetch->pname : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->spname) ? $fetch->spname : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->order_num) ? $fetch->order_num : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo $status; ?></td>
                                    <td class="text-center"><?php echo $data; ?></td>
                                <?php $i++;
                                }
                            } else if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10) { ?>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->request_no) ? $fetch->request_no : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->emp_code) ? $fetch->emp_code : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->request_for) ? $fetch->request_for : 'Not Available'); ?></td>
                                <?php
                                if ($fetch->request_for == 'Supplier') { ?>
                                    <td class="text-center"><?php echo (!empty($fetch->supplier_name) ? $fetch->supplier_name : 'Not Available'); ?></td>
                                <?php } elseif ($fetch->request_for == 'Vendor') { ?>
                                    <td class="text-center"><?php echo (!empty($fetch->vendor_name) ? $fetch->vendor_name : 'Not Available'); ?></td>
                                <?php } elseif ($fetch->request_for == 'Transporter') { ?>
                                    <td class="text-center"><?php echo (!empty($fetch->transport_name) ? $fetch->transport_name : 'Not Available'); ?></td>
                                <?php } else { ?>
                                    <td class="text-center"><?php echo (!empty($fetch->companynm) ? $fetch->companynm : 'Not Available'); ?></td>
                                <?php } ?>
                                <td class="text-center"><?php echo (!empty($fetch->pname) ? $fetch->pname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->spname) ? $fetch->spname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->order_num) ? $fetch->order_num : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo $status; ?></td>
                                <td class="text-center"><?php echo $data; ?></td>
                            <?php $i++;
                            }
                            ?>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;
    }
    th {
        background-color: #f9f9f9
    }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('my_reassign_paymnet_requests.pdf', 'D');
exit;

?>