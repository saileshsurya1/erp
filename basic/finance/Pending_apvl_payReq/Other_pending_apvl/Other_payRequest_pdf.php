<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
if (isset($_GET['tabValue'])) {
    $mpdf = new mPDF(
        'c',    // mode - default ''
        'A4-L',    // format - A4, for example, default ''
        11,     // font size - default 0
        'Calibri',    // default font family
        10,    // margin_left
        10,    // margin right
        10,    // margin top
        10,    // margin bottom
        5,     // margin header
        5,     // margin footer
        'L'
    );  // L - landscape, P - portrait

    $mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="7" align="center">Others Payment Request</h4>
</div>');
    $mpdf->setFooter('{PAGENO}');
    ob_start();
?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                    <tr bgcolor="#bce8f1;">
                        <th id="Sl">Sl. No.</th>
                        <th id="RequestNo">Request No</th>
                        <th id="Organisation">Organisation</th>
                        <th id="RequestBy">Request By</th>
                        <th id="RequestDt">Request Date</th>
                        <th id="RequestAmnt">Request Amount</th>
                        <th id="debtor">Head</th>
                        <th id="">Party Name</th>
                        <th id="ProjectNm">Project Name</th>
                        <th id="SProjectNm">Sub-Project Name</th>
                        <th id="Status">Status</th>
                        <th id="Statusdetl">Status Details</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 1;
                        $tabId = $_GET["tabValue"];
                        $query = $_GET['query'];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " ORDER BY a.`id` DESC";
                        $wherecon = "";
                        if ($_GET["req_no"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND a.pr_num = '" . $_GET["req_no"] . "' ";
                        }
                        if ($_GET["organisation"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND a.organisation_id = '" . $_GET["organisation"] . "' ";
                        }
                        if ($_GET["reqby"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND a.payreq_by_id = '" . $_GET["reqby"] . "' ";
                        }

                        if ($_GET["project"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND a.project_id = '" . $_GET["project"] . "' ";
                        }
                        if ($_GET["subproj"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND a.sub_prj = '" . $_GET["subproj"] . "' ";
                        }
                        if ($_GET["debtor"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND y.id = '" . $_GET["debtor"] . "' ";
                        }
                        if ($_GET["reqamnt"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND a.payreq_amt = '" . $_GET["reqamnt"] . "' ";
                        }

                        // Sreedhar newly added on 21-08-2026
                        if ($_GET["prtculrsNM"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND x.prtclr = '" . $_GET["prtculrsNM"] . "' ";
                        }

                        if ($_GET["fromDate"] && $_GET["toDate"]) {
                            $fdate = str_replace('/', '-', $_GET["fromDate"]);
                            $tdate = str_replace('/', '-', $_GET["toDate"]);
                            $date1 = date("Y-m-d", strtotime($fdate));
                            $date2 = date("Y-m-d", strtotime($tdate));
                            $wherecon .= " AND DATE(a.payreq_dt) BETWEEN '" . $fdate . "' AND '" . $tdate . "'";
                        }
                        if (!empty($search_input_all)) {
                            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
                            $is_date = false;

                            foreach ($possible_formats as $format) {
                                $date = DateTime::createFromFormat($format, $search_input_all);
                                if ($date !== false && !array_sum($date::getLastErrors())) {
                                    $search_input_all1 = $date->format('Y-m-d');
                                    $query .= " AND (DATE(a.payreq_dt) = '" . $search_input_all1 . "')";

                                    $is_date = true;
                                    break; // Exit loop once a valid date is found
                                }
                            }

                            if (!$is_date) {
                                $query .= " AND (e.organisation LIKE '%" . $search_input_all . "%' 
                        OR d.fullname LIKE '%" . $search_input_all . "%' 
                        OR a.payreq_amt LIKE '%" . $search_input_all . "%' 
                        OR b.pname LIKE '%" . $search_input_all . "%' 
                        OR c.spname LIKE '%" . $search_input_all . "%' 
                        OR a.order_num LIKE '%" . $search_input_all . "%' 
                        OR a.pr_num LIKE '%" . $search_input_all . "%' 
                        OR y.subtypenm LIKE '%" . $search_input_all . "%')";
                            }
                        }

                        $query .= $wherecon;
                        $query .= $sortby;
                        //echo $query;exit;
                        $result = mysqli_query($con, $query);

                        while ($fetch = mysqli_fetch_object($result)) {
                            $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
                            $sessionid = $_SESSION['ERP_SESS_ID'];

                            $slno = $i;
                            $pay_request_id = $fetch->pay_request_id;
                            $id = $fetch->id;
                            $orgnm = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id);
                            // $prj = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                            // $sub_prj = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_prj);
                            $date_format = getDateFormat($con);
                            $payreq_dt = date($date_format, strtotime($fetch->payreq_dt));
                            $debtqry = mysqli_query($con, "SELECT x.id as groupingHeadId,x.subtypenm,z.pname,a.spname, y.prtclr FROM fin_grouping_subtype x,fin_payment_request_others y,prj_project z,prj_subproject a WHERE y.othrhead = x.id AND y.prjid=z.id AND y.subprj_id=a.id AND y.payreq_id=$pay_request_id");
                            $debtfetch = mysqli_fetch_object($debtqry);

                            $prj = !empty($debtfetch->pname) ? $debtfetch->pname : "Not Available";
                            $sub_prj = !empty($debtfetch->spname) ? $debtfetch->spname : "Not Available";
                            $fullname = getemployeedetails($con, $fetch->payreq_by_id);
                            // Sreedhar Newly Added 21-08-2026
                            $prclrid = $debtfetch->prtclr;
                            $groupingHeadId = $debtfetch->groupingHeadId;

                            $pymmentTo = getGroupingSubtypeName($con, $groupingHeadId, $prclrid);
                            // $pymmentTo = $db->getGroupingSubtypeName($groupingHeadId,$prclrid);
                            // Ended Sreedhar Newly added for the party Name

                            if ($tabId == '10') {
                                $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                                $menuid = getMenuById($con, $url);
                                $stage_no = $fetch->current_aprvl_stage;
                                $stat = $fetch->payreq_status;
                                $created_by = $fetch->payreq_by_id;
                                $requestamt = $fetch->payreq_amt;
                                $prj_id = $fetch->project_id;
                                $subprj_id = $fetch->sub_prj;
                                $table = 'fin_payreq_aprvl_msg';
                                $fieldname = 'payreqid';
                                $refid = $fetch->pay_request_id;
                                $refcolmn = 'payreq_status';
                                $stage_nm = 'reqaprvstg';
                                $getfield_id = "stat_msg_by";
                                $dept_id = getdeptid($con, $created_by);
                                $approver_array = [];
                                $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);

                                $approver_array[] = $approvar;
                                $approver_values = explode(',', $approver_array[0]);

                                if (in_array($sessionid, $approver_values)) {
                                    $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');

                                    $tblid = "id";
                                    $stageColumnHistory = "reqaprvstg";
                                    $dtlstable = "fin_payreq_aprvl_msg";
                                    $dtlsrefidcol = "payreqid";
                                    $refid = $fetch->pay_request_id;
                                    $dtlsstatuscol = "payreq_status";
                                    $getfield_id = "stat_msg_by";
                                    $project_id = $fetch->project_id;
                                    $subproj_id = $fetch->sub_prj;
                                    $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $requestamt, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                        ?>
                                    <tr>
                                        <td><?php echo $sl++; ?></td>
                                        <td><?php echo $fetch->pr_num; ?></td>
                                        <td><?php echo $orgnm; ?></td>
                                        <td><?php echo $fullname; ?></td>
                                        <td><?php echo $payreq_dt; ?></td>
                                        <td><?php echo $fetch->payreq_amt; ?></td>
                                        <td><?php echo $debtfetch->subtypenm; ?></td>
                                        <td><?php echo $pymmentTo; ?></td>
                                        <td><?php echo $prj; ?></td>
                                        <td><?php echo $sub_prj; ?></td>
                                        <td><?php echo $status; ?></td>
                                        <td><?php echo $statusdetail; ?></td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                            } else if ($tabId == '9') {
                                $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                                $menuid = getMenuById($con, $url);
                                $stage_no = $fetch->current_aprvl_stage;
                                $stat = $fetch->payreq_status;
                                $created_by = $fetch->payreq_by_id;
                                $requestamt = $fetch->payreq_amt;
                                $prj_id = $fetch->project_id;
                                $subprj_id = $fetch->sub_prj;
                                $table = 'fin_payreq_aprvl_msg';
                                $fieldname = 'payreqid';
                                $refid = $fetch->pay_request_id;
                                $refcolmn = 'payreq_status';
                                $stage_nm = 'reqaprvstg';
                                $getfield_id = "stat_msg_by";
                                $dept_id = getdeptid($con, $created_by);
                                $approver_array = [];
                                $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);

                                $approver_array[] = $approvar;
                                $approver_values = explode(',', $approver_array[0]);

                                if (in_array($sessionid, $approver_values)) {
                                    $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');

                                    $tblid = "id";
                                    $stageColumnHistory = "reqaprvstg";
                                    $dtlstable = "fin_payreq_aprvl_msg";
                                    $dtlsrefidcol = "payreqid";
                                    $refid = $fetch->pay_request_id;
                                    $dtlsstatuscol = "payreq_status";
                                    $getfield_id = "stat_msg_by";
                                    $project_id = $fetch->project_id;
                                    $subproj_id = $fetch->sub_prj;
                                    $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $requestamt, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                                ?>
                                    <tr>
                                        <td><?php echo $sl++; ?></td>
                                        <td><?php echo $fetch->pr_num; ?></td>
                                        <td><?php echo $orgnm; ?></td>
                                        <td><?php echo $fullname; ?></td>
                                        <td><?php echo $payreq_dt; ?></td>
                                        <td><?php echo $fetch->payreq_amt; ?></td>
                                        <td><?php echo $debtfetch->subtypenm; ?></td>
                                        <td><?php echo $pymmentTo; ?></td>
                                        <td><?php echo $prj; ?></td>
                                        <td><?php echo $sub_prj; ?></td>
                                        <td><?php echo $status; ?></td>
                                        <td><?php echo $statusdetail; ?></td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                            } else {
                                $slno = $i;
                                $table = "fin_payreq_aprvl_msg";
                                $fieldname = "allpayreqid";
                                $refid = $fetch->id;
                                $stage_no = $fetch->current_aprvl_stage;
                                $stat = $fetch->payreq_status;
                                $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                                $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');
                                ?>
                                <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $fetch->pr_num; ?></td>
                                    <td><?php echo $orgnm; ?></td>
                                    <td><?php echo $fullname; ?></td>
                                    <td><?php echo $payreq_dt; ?></td>
                                    <td><?php echo $fetch->payreq_amt; ?></td>
                                    <td><?php echo $debtfetch->subtypenm; ?></td>
                                    <td><?php echo $pymmentTo; ?></td>
                                    <td><?php echo $prj; ?></td>
                                    <td><?php echo $sub_prj; ?></td>
                                    <td><?php echo $status; ?></td>
                                    <td><?php echo $statusdetail; ?></td>
                                </tr>
                        <?php
                                $i++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
<?php
}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}</style>';
$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Others Payrequest.pdf', 'D');
exit;
?>
<?php
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}


function getGroupingSubtypeName($con, $ityp, $nameId)
{
    $ityp   = (int)$ityp;
    $nameId = (int)$nameId;

    if ($ityp <= 0 || $nameId <= 0) {
        return '';
    }

    // Get linked table and name column
    $subtypeQuery = mysqli_query($con, "SELECT lnkwith, col_nm   FROM fin_grouping_subtype   WHERE id = '$ityp'  LIMIT 1");

    if (!$subtypeQuery || mysqli_num_rows($subtypeQuery) == 0) {
        return 'Not Found1';
    }

    $subtype = mysqli_fetch_assoc($subtypeQuery);

    $lnkwith = $subtype['lnkwith'] ?? '';
    $col_nm  = $subtype['col_nm'] ?? '';

    if ($lnkwith == '' || $col_nm == '') {
        return 'NA';
    }

    /*
     * GST Slab
     */
    if ($lnkwith === 'fin_gst_slab') {

        $query = mysqli_query($con, "SELECT `$col_nm`   FROM `$lnkwith`   WHERE id = '$nameId'   AND status = '1'  LIMIT 1");

        if ($query && $row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm] ?? '');
        }

        return 'Not Found';
    }


    if ($lnkwith === 'mstr_emp') {

        $empQuery = "
            SELECT 
                x.position,
                x.employee_id,
                y.id,
                y.fullname AS name,
                d.dept_name 
            FROM hr_employee_service_register x 
            JOIN mstr_emp y ON x.emp_name = y.id 
            JOIN hr_department d ON x.department_id = d.id 
            WHERE x.ref_id = 0 
                AND y.status = '1' 
                AND y.id = '$nameId'
                AND NOT EXISTS (
                    SELECT emp, acc_clearance_status
                    FROM fin_fnf f
                    WHERE f.emp = y.id
                        AND f.acc_clearance_status IS NOT NULL
                        AND f.acc_clearance_status <> ''
                )

            UNION 

            SELECT 
                x.position,
                x.employee_id,
                y.id,
                y.fullname AS name,
                d.dept_name 
            FROM hr_employee_service_register x 
            JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
            JOIN hr_department d ON x.department_id = d.id 
            WHERE x.ref_id <> 0 
                AND y.status = '1'
                AND y.id = '$nameId'
                AND NOT EXISTS (
                    SELECT emp, acc_clearance_status
                    FROM fin_fnf f
                    WHERE f.emp = y.id
                        AND f.acc_clearance_status IS NOT NULL
                        AND f.acc_clearance_status <> ''
                )
            LIMIT 1
        ";

        $query = mysqli_query($con, $empQuery);

        if ($query && $row = mysqli_fetch_assoc($query)) {

            $fullname    = htmlspecialchars($row['name'] ?? '');
            $position    = htmlspecialchars($row['position'] ?? '');
            $employee_id = htmlspecialchars($row['employee_id'] ?? '');
            $dept_name   = htmlspecialchars($row['dept_name'] ?? '');

            if ($fullname != '') {
                return "$fullname - $position, ($employee_id), ($dept_name)";
            }
        }

        return 'NA';
    }


    // Find PAN / TAN / TIN columns
    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");

    if ($result) {
        while ($col = mysqli_fetch_assoc($result)) {

            $colname = strtolower($col['Field']);

            if (
                in_array($colname, ['pan', 'supplier_pan', 'vendor_pan'])
                && !$pan_col
            ) {
                $pan_col = $col['Field'];
            }

            if (
                in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan'])
                && !$tan_col
            ) {
                $tan_col = $col['Field'];
            }

            if (
                in_array($colname, ['gstin', 'sup_tin_no', 'tin_no'])
                && !$tin_col
            ) {
                $tin_col = $col['Field'];
            }
        }
    }

    /*
     * If the table doesn't have PAN/TAN,
     * we can still return the main name column.
     */
    if (!$pan_col || !$tan_col || !$tin_col) {

        $query = mysqli_query(
            $con,
            "SELECT `$col_nm`
             FROM `$lnkwith`
             WHERE id = '$nameId'
             LIMIT 1"
        );

        if ($query && $row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm] ?? '');
        }

        return 'Not Found';
    }

    /*
     * Get status column according to table
     */
    $statusCondition = '';

    if ($lnkwith === 'prj_vendor') {
        $statusCondition = "AND vendor_status = '1'";
    } elseif ($lnkwith === 'prj_supplier') {
        $statusCondition = "AND sup_status = '1'";
    } elseif ($lnkwith === 'prj_transport') {
        $statusCondition = "AND tport_status = '1'";
    } elseif ($lnkwith === 'fin_customers') {
        $statusCondition = "AND cust_status = '1'";
    } elseif ($lnkwith === 'prj_creditor') {
        $statusCondition = "AND cred_status = '1'";
    }

    /*
     * Get individual record
     */
    $query = mysqli_query(
        $con,
        "SELECT 
            `$col_nm`,
            `$pan_col` AS pan,
            `$tan_col` AS tan,
            `$tin_col` AS tin,
            pan_or_tan_prefer,
            supplyplace,
            bilphone,
            dprtmnt
         FROM `$lnkwith`
         WHERE id = '$nameId'
            AND status = '1'
            $statusCondition
         LIMIT 1"
    );

    if (!$query || mysqli_num_rows($query) == 0) {
        return '';
    }

    $row = mysqli_fetch_assoc($query);

    $partyName = htmlspecialchars($row[$col_nm] ?? '');

    $panTan = '';

    if (($row['pan_or_tan_prefer'] ?? 0) == 0) {
        $panTan = $row['pan'] ?? '';
    } else {
        $panTan = $row['tan'] ?? '';
    }

    $panTan = htmlspecialchars($panTan);
    $tin     = htmlspecialchars($row['tin'] ?? '');
    $phone   = htmlspecialchars($row['bilphone'] ?? '');
    $dept    = htmlspecialchars($row['dprtmnt'] ?? '');

    /*
     * Get State Name
     */
    $state = '';

    $state_id = (int)($row['supplyplace'] ?? 0);

    if ($state_id > 0) {

        $stateQuery = mysqli_query(
            $con,
            "SELECT sname
             FROM prj_state
             WHERE id = '$state_id'
             LIMIT 1"
        );

        if ($stateQuery && $stateRow = mysqli_fetch_assoc($stateQuery)) {
            $state = htmlspecialchars($stateRow['sname'] ?? '');
        }
    }

    return "$partyName (PAN: $panTan / TIN: $tin / State: $state / Phone: $phone / Dept: $dept)";
}
?>