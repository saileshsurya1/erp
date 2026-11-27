<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', 'A4-L', '7', 'Arial', 10, 10, 10, 10, 5, 5, 'L');
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 align="center">Site Report List</h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

// FIX: Use $_REQUEST throughout — PDF download is a GET request (window.location.href).
$sessionid    = $_SESSION['ERP_SESS_ID'];
$menuid       = isset($_REQUEST['menuid'])       ? $_REQUEST['menuid']       : '';
$org_id       = isset($_REQUEST['orgid'])        ? $_REQUEST['orgid']        : '';
$prj_id       = isset($_REQUEST['p_id'])         ? $_REQUEST['p_id']         : '';
$subprj_id    = isset($_REQUEST['sub_id'])       ? $_REQUEST['sub_id']       : '';
$ticket_num   = isset($_REQUEST['ticket_num'])   ? $_REQUEST['ticket_num']   : '';
$report_id    = isset($_REQUEST['report_id'])    ? $_REQUEST['report_id']    : '';   // NEW
$reported_by  = isset($_REQUEST['reported_by'])  ? $_REQUEST['reported_by']  : '';   // NEW
$comp_status  = isset($_REQUEST['comp_status'])  ? $_REQUEST['comp_status']  : '';
$from_dt      = isset($_REQUEST['from_dt'])      ? $_REQUEST['from_dt']      : '';
$to_dt        = isset($_REQUEST['to_dt'])        ? $_REQUEST['to_dt']        : '';
$sts          = isset($_REQUEST['sts'])          ? $_REQUEST['sts']          : '';
$searchall    = isset($_REQUEST['searchall'])    ? trim($_REQUEST['searchall']) : '';
$tab_listdata = isset($_REQUEST['tab_listdata']) ? $_REQUEST['tab_listdata'] : '';
?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" cellpadding="5" cellspacing="0"
                   style="border-collapse:collapse; font-family:Arial; width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">Sl.No</th>
                        <th class="text-center">Report ID</th>
                        <th class="text-center">Ticket Number</th>
                        <th class="text-center">Organisation Name</th>
                        <th class="text-center">Project Name</th>
                        <th class="text-center">Sub Project Name</th>
                        <th class="text-center">Reported By</th>
                        <th class="text-center">Report Date &amp; Time</th>
                        <th class="text-center">Complaint Status</th>
                        <th class="text-center">Approval Status</th>
                        <th class="text-center">Status With</th>
                        <th class="text-center">Stage Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $wherecon  = "";
                    $wherecon2 = "";

                    // History table config
                    $histrytable       = "main_sitereports_history";
                    $history_fornid    = "sitereport_id";
                    $histry_apvlid     = "approve_by";
                    $histry_act_status = "status";
                    $histry_remrk      = "remark";
                    $stagenocol        = "apvl_stage";
                    $main_id_name      = "id";
                    $request_amount    = '';
                    $group_id_nm       = "group_id";

                    // ── Filters (must match AJAX and Excel exactly) ───────────
                    if ($org_id != "" && $org_id != "null") {
                        $wherecon .= " AND x.orgid = '$org_id'";
                    }
                    if ($prj_id != "" && $prj_id != "null") {
                        $wherecon .= " AND x.costcent = '$prj_id'";
                    }
                    if ($subprj_id != "" && $subprj_id != "null") {
                        $wherecon .= " AND x.sub_proj = '$subprj_id'";
                    }
                    if ($ticket_num != "" && $ticket_num != "null") {
                        $wherecon .= " AND x.ticket_number = '$ticket_num'";
                    }
                    // NEW: Report ID filter
                    if ($report_id != "" && $report_id != "null") {
                        $wherecon .= " AND x.unique_id = '" . mysqli_real_escape_string($con, $report_id) . "'";
                    }
                    // NEW: Reported By filter
                    if ($reported_by != "" && $reported_by != "null") {
                        $wherecon .= " AND x.empid = '" . mysqli_real_escape_string($con, $reported_by) . "'";
                    }
                    if ($comp_status != "" && $comp_status != "null") {
                        $wherecon .= " AND x.complaint_status = '$comp_status'";
                    }

                    // Approval status filter
                    if ($sts != '') {
                        if ($sts == '0') {
                            $wherecon .= " AND x.apprv_status IN ('0','2')";
                        } else {
                            $wherecon .= " AND x.apprv_status = '$sts'";
                        }
                    }

                    // Date range filter
                    if ($from_dt != '' && $to_dt != '') {
                        $fdt = date('Y-m-d', strtotime($from_dt));
                        $tdt = date('Y-m-d', strtotime($to_dt));
                        $wherecon .= " AND DATE(x.created_on) BETWEEN '$fdt' AND '$tdt'";
                    }

                    // Search filter
                    if ($searchall != '') {
                        $possible_formats = array('d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d');
                        $is_date = false;
                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $searchall);
                            if ($date !== false) {
                                $searchall1 = $date->format('Y-m-d');
                                $wherecon  .= " AND DATE(x.created_on) = '$searchall1'";
                                $is_date    = true;
                                break;
                            }
                        }
                        if (!$is_date) {
                            $searchall_esc = mysqli_real_escape_string($con, $searchall);
                            $wherecon .= " AND (
                                a.organisation   LIKE '%$searchall_esc%' OR
                                x.unique_id      LIKE '%$searchall_esc%' OR
                                x.ticket_number  LIKE '%$searchall_esc%' OR
                                x.empfname       LIKE '%$searchall_esc%' OR
                                y.pname          LIKE '%$searchall_esc%' OR
                                z.spname         LIKE '%$searchall_esc%' OR
                                s.sname          LIKE '%$searchall_esc%' OR
                                x.wrkdtls        LIKE '%$searchall_esc%'
                            )";
                        }
                    }

                    // Tab-based filter
                    if ($tab_listdata == "approval_tab") {
                        $wherecon2 = " AND x.apprv_status = '1' AND x.empid = '$sessionid'";
                    } else if ($tab_listdata == "pending_tab") {
                        $wherecon2 = " AND x.apprv_status IN ('0','2') AND x.empid = '$sessionid'";
                    } else if ($tab_listdata == "recheck_tab") {
                        $wherecon2 = " AND x.apprv_status = '3' AND x.empid = '$sessionid'";
                    } else if ($tab_listdata == "reject_tab") {
                        $wherecon2 = " AND x.apprv_status = '6' AND x.empid = '$sessionid'";
                    } else if ($tab_listdata == "hold_tab") {
                        $wherecon2 = " AND x.apprv_status = '4' AND x.empid = '$sessionid'";
                    } else {
                        $wherecon2 = "AND x.empid = '$sessionid'";
                    }

                    // ── Main Query — FIX: complaint_status='5' matches list ───
                    $test = "SELECT
                                x.*,
                                y.pname,
                                z.spname,
                                s.sname AS complaint_status_name,
                                a.organisation
                             FROM main_sitereports x
                             LEFT JOIN prj_project     y ON x.costcent         = y.id
                             LEFT JOIN prj_subproject  z ON x.sub_proj         = z.id
                             LEFT JOIN mstr_status     s ON x.complaint_status = s.id
                             LEFT JOIN prj_organisation a ON x.orgid           = a.id
                             WHERE x.status = '1' AND x.complaint_status = '5'
                             $wherecon
                             $wherecon2
                             ORDER BY x.id DESC";

                    $result = mysqli_query($con, $test);
                    if (!$result) {
                        die('SQL Error: ' . mysqli_error($con));
                    }

                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($fetchp = mysqli_fetch_object($result)) {
                            $main_id        = $fetchp->id;
                            $unique_id      = $fetchp->unique_id;
                            $ticket_number  = $fetchp->ticket_number;
                            $prj_nm         = $fetchp->pname    ? $fetchp->pname    : 'N/A';
                            $subprj_nm      = $fetchp->spname   ? $fetchp->spname   : 'N/A';
                            $comp_stat_nm   = $fetchp->complaint_status_name ? $fetchp->complaint_status_name : 'N/A';
                            $empfname       = $fetchp->empfname;
                            $created_by     = $fetchp->empid;
                            $approve_status = $fetchp->apprv_status;
                            $apprv_stage    = $fetchp->apprv_stage;
                            $created_on     = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
                            $deptid         = getdeptid($con, $created_by);
                            $orgn_id        = 0;

                            $where    = "$history_fornid = '$main_id' ORDER BY id DESC LIMIT 1";
                            $group_id = getDbResult($con, $group_id_nm, $histrytable, $where);

                            if ($approve_status == '0' || $approve_status == '2') {
                                $data = payliststatuswith(
                                    $con, $menuid, $apprv_stage, $approve_status,
                                    $fetchp->costcent, $fetchp->sub_proj,
                                    $deptid, $request_amount, $created_by,
                                    $histrytable, $history_fornid, $histry_apvlid,
                                    $histry_act_status, $main_id_name, $main_id,
                                    $stagenocol, $orgn_id, $group_id_nm, $group_id,
                                    'main_sitereports', 'apprv_status', 'apprv_stage'
                                );
                            } else {
                                $data = statuswithother(
                                    $con, $histrytable, $history_fornid, $main_id,
                                    $approve_status, $histry_apvlid, $histry_act_status
                                );
                            }

                            if ($approve_status == '0') {
                                $stat = 'Request Raised';
                            } else {
                                $stat = getstatus(
                                    $con, $histrytable, $history_fornid, $main_id,
                                    $histry_remrk, $histry_act_status
                                );
                            }

                            $parallel_stageremark = getapprovalremark(
                                $con, $menuid, $histrytable, $main_id,
                                $apprv_stage, $history_fornid, $stagenocol,
                                $histry_act_status, $request_amount
                            );

                            $data_clean   = strip_tags($data);
                            $remark_clean = strip_tags($parallel_stageremark);
                            $stat_clean   = strip_tags($stat);
                    ?>
                            <tr>
                                <td style="text-align:center;"><?php echo $i; ?></td>
                                <td style="text-align:center;"><?php echo $unique_id; ?></td>
                                <td style="text-align:center;"><?php echo $ticket_number; ?></td>
                                <td><?php echo $fetchp->organisation; ?></td>
                                <td><?php echo $prj_nm; ?></td>
                                <td><?php echo $subprj_nm; ?></td>
                                <td><?php echo htmlspecialchars($empfname); ?></td>
                                <td style="text-align:center;"><?php echo $created_on; ?></td>
                                <td><?php echo $comp_stat_nm; ?></td>
                                <td><?php echo $stat_clean; ?></td>
                                <td><?php echo $data_clean; ?></td>
                                <td><?php echo $remark_clean; ?></td>
                            </tr>
                    <?php
                            $i++;
                        }
                    } else {
                        echo '<tr><td colspan="12" style="text-align:center;">No Record Found</td></tr>';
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
    table { border-collapse: collapse; width: 100%; font-size: 8px; }
    th, td { border: 1px solid black; padding: 4px; text-align: left; }
    th { background-color: #bce8f1; font-weight: bold; text-align: center; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('Site_Report_List_' . date('Y-m-d_H-i-s') . '.pdf', 'D');
?>