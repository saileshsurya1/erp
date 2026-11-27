<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$pageName = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';
$headType = isset($_GET['headType']) ? mysqli_real_escape_string($con, $_GET['headType']) : 'Payment Assignment Wise Report';

if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
$SiteDateFrmt = getdateformat($con);

$stme12 = mysqli_query($con, $query);
if (!$stme12) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($stme12);

// Initialize mPDF
$mpdf = new mPDF('c', 'A3-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">' . $headType . '</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("../DirectPayment/123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
?>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 10px;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
    }

    th {
        background-color: #dcecf2;
        font-weight: bold;
    }

    h2 {
        color: #4b4b4b;
        text-align: center;
        margin-bottom: 20px;
    }

    .nodata {
        text-align: center;
        padding: 15px;
        font-weight: bold;
        color: red;
    }
</style>

<table>
    <thead>
        <tr>
            <th> Sl. No</th>
            <th> UTR Number</th>
            <th> PMT Number</th>
            <th>Account Number</th>
            <th> Payment Referance</th>
            <th>Payment Mode</th>
            <th> Payment For</th>
            <th> Assign Request Numebr</th>
            <th> Organiation Name</th>
            <th>Assign Credit To</th>
            <th> Assign Project</th>
            <th> Assign Sub-Project</th>
            <th>Assign Order Number</th>
            <th>Assign Amount</th>
            <th>Transction Type</th>
            <th>Transction Date</th>
            <th>Statement Import Date</th>
            <th>Imported By</th>
            <th>Statement Approval Last Date</th>
            <th>Payment Assign By</th>
            <th>Confiramation status</th>
            <th>Confiramation Status Details</th>
            <th>Final Approval Date</th>
            <th>Payment Reqeust By</th>
            <th>Request Date</th>
            <th>Request Amount</th>
            <th>Request For</th>
            <th>Request Order Number</th>
            <th>Request Project</th>
            <th>Request Sub-project</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($total_data > 0) {
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset result pointer

            while ($result = mysqli_fetch_object($stme12)) {
                // Basic local vars from result
                $trnscto = isset($result->trnscto) ? $result->trnscto : '';
                $clean_preqnum = preg_replace('/_.+$/', '', $result->preqnum ?? '');
                $stat = $result->confirmation_status ?? null;

                // Status logic (preserve original semantics)
                if ($stat === '0' || $stat === 0) {
                    if (isset($result->pay_approval_stat) && $result->pay_approval_stat == '2') {
                        $status = 'Approved';
                        $color = 'color: green';
                    } else {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                    }
                } elseif ($stat != '1') {
                    $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $result->id, 'stage_remark', 'status');
                    $color = 'color: Red';
                } else { // $stat == '1'
                    $status = 'Approved';
                    $color = 'color: green';
                }

                // Common bits used later
                $emplid = $result->frst_apprv ?? null;
                $url = "finance/bankassign/confirmation_approval.php";
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $emplid);
                $stage_no = $result->confirmation_stage ?? null;

                // Defaults (keep html placeholders you used earlier)
                $prjid = '';
                $sprjid = '';
                $request_amount = '';
                $dtlstable = "payment_assign_cnfm_htry";
                $dtlsrefidcol = "parent_id";
                $getfield_id = "stat_msg_by";
                $dtlsstatuscol = "status";
                $tblid = "id";
                $refid = $result->id ?? '';
                $transac_amt = $result->transac_amt ?? '';
                $account_num = $result->account_num ?? '';
                $transac_type = $result->transac_type ?? '';
                $stageColumnHistory = "aprvstg";
                $org_id = '';

                // Details: reuse original logic and functions
                if ($stat == 0 && isset($result->pay_approval_stat) && $result->pay_approval_stat == '2') {
                    $details = 'History has not recorded';
                } else {
                    if ($stat == 0 || $stat == 2) {
                        $details = payliststatuswith(
                            $con,
                            $menuid,
                            $stage_no,
                            $stat,
                            $prjid,
                            $sprjid,
                            $deptid,
                            $request_amount,
                            $emplid,
                            $dtlstable,
                            $dtlsrefidcol,
                            $getfield_id,
                            $dtlsstatuscol,
                            $tblid,
                            $refid,
                            $stageColumnHistory,
                            $org_id
                        );
                    } else {
                        $details = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $result->id, $stat, 'stat_msg_by');
                    }
                }

                // default display placeholders
                $paid_amount = 'Not Available';
                $assignPonm = 'Not Available';
                $AssignProject = 'Not Available';
                $AssignSproject = 'Not Available';
                $assignCreto = 'Not Available';
                $payment_to = 'Not Available';
                $ReqstPrjnm = 'Not Available';
                $ReqstSPrjnm = 'Not Available';

                // If Debit - use request tables
                if (isset($result->trnsc_type) && $result->trnsc_type == 'Debit') {

                    // fetch common all_request details once for certain types
                    if (in_array($trnscto, ['Supplier', 'Vendor', 'Transporter', 'GST', 'Withdraw', 'Collection', 'Others'])) {
                        $q = "SELECT fall.payreq_amt, fall.pay_request_id, fall.order_num, fall.project_id, fall.sub_prj, fall.organisation_id, fall.payreq_by_id, fall.payreq_dt 
                  FROM fin_all_pay_request fall 
                  WHERE fall.pr_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'";
                        $allreq = mysqli_fetch_object(mysqli_query($con, $q));
                        $prjname = (!empty($allreq->project_id)) ? getDtls($con, 'pname', 'prj_project', 'id', $allreq->project_id) : 'Not Available';
                        $sbprname = (!is_numeric($allreq->sub_prj) || empty($allreq->sub_prj) || $allreq->sub_prj === 'NA' || $allreq->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $allreq->sub_prj);
                        $request_date_c = !empty($allreq->payreq_dt) ? date("d-m-Y", strtotime($allreq->payreq_dt)) : 'Not Available';
                        $req_amount = $allreq->payreq_amt ?? '';
                        $req_by_user = getDtls($con, 'fullname', 'mstr_emp', 'id', $allreq->payreq_by_id ?? 0);
                        $req_id = $allreq->pay_request_id ?? '';
                        $req_table_bnk = 'fin_all_payment_finapprv';
                        $req_app_tbl = 'fin_payreq_aprvl_msg';
                        $foreign_key_req = 'payreqid';
                    }

                    // set some safe defaults used across cases
                    $cre_to = $bussinessname = $ordernumber = 'Not Available';
                    $url = '#';

                    switch ($trnscto) {
                        case "Supplier":
                            $splrqr = mysqli_query($con, "SELECT x.*, fall.project_id, fall.sub_prj, fall.organisation_id, y.supplier_name, z.pname as ReqstPrjnm, zz.spname as ReqstSPrjnm, fall.order_num 
                    FROM fin_payment_request_supplier x 
                    INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.payreq_id 
                    LEFT JOIN prj_supplier y ON x.splrnm = y.id 
                    LEFT JOIN prj_project z ON (x.prjctnm = z.id) 
                    LEFT JOIN prj_subproject zz ON (x.sprjctnm = zz.id) 
                    WHERE fall.pr_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                            $fthsplr = mysqli_fetch_object($splrqr);

                            // paid / assignment details
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_amount, x.ponum as assignPonm, y.pname as AssignProject, z.spname AssignSproject, s.supplier_name as assignCreto 
                    FROM fin_payment_entry_supplier x 
                    LEFT JOIN prj_project y ON (x.prj_name = y.id) 
                    LEFT JOIN prj_subproject z ON (x.subprjid = z.id) 
                    LEFT JOIN prj_supplier s ON (x.suplrnm = s.id) 
                    WHERE x.payent_id = '{$result->id}'"));

                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paid_amount ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $request_for = 'Supplier';
                            $request_date = $request_date_c;
                            $payment_to = $fthsplr->supplier_name ?? $payment_to;
                            $organisation_id = (isset($fthsplr->organisation_id) && $fthsplr->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthsplr->po_num) : ($fthsplr->organisation_id ?? $allreq->organisation_id ?? '');
                            $ReqstPrjnm = $fthsplr->ReqstPrjnm ?? $prjname;
                            $ReqstSPrjnm = $fthsplr->ReqstSPrjnm ?? $sbprname;
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;

                            $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm ?? 0)) ?: 'Not Available';
                            $ordernumber = isset($fthsplr->po_num) ? "PO Num : {$fthsplr->po_num}<br>PR Num : {$fthsplr->order_num}" : 'Not Available';
                            $view_app = '1';
                            break;

                        case "Vendor":
                            // fix: get jobdtls and bmstable logic same as original
                            $jobdtls = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM prj_joborder_req WHERE jon = '$allreq->order_num'"));
                            $bmstable = (!empty($jobdtls->joborder_type) && in_array($jobdtls->joborder_type, [1, 4, 5, 7])) ? 'prj_sub_bms' : 'prj_sub_bms_rate';

                            $vnqr = mysqli_query($con, "SELECT x.*, y.*, z.vendor_name, a.pname, b.spname, c.sub_bms 
                    FROM fin_payment_request_vendor x 
                    LEFT JOIN fin_payment_request_vendor_subprj y ON x.id = y.vndr_req_id 
                    LEFT JOIN prj_vendor z ON x.vendornm = z.id 
                    LEFT JOIN prj_project a ON x.prjnm = a.id 
                    LEFT JOIN prj_subproject b ON y.subprjid = b.id 
                    LEFT JOIN $bmstable c ON y.bmsid = c.id 
                    WHERE x.payreq_id = '$allreq->pay_request_id'");

                            $fthvndrs = mysqli_fetch_object($vnqr);

                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_amnt, x.jobodr_num as assignPonm, y.pname as AssignProject, z.spname AssignSproject, s.vendor_name as assignCreto 
                    FROM fin_payment_entry_vendor x 
                    LEFT JOIN prj_project y ON (x.prjct_name = y.id) 
                    LEFT JOIN prj_subproject z ON (x.subprjct_nm = z.id) 
                    LEFT JOIN prj_vendor s ON (x.vndrnm = s.id) 
                    WHERE x.payent_id = '{$result->id}'"));

                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paid_amnt ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $ReqstPrjnm = $fthvndrs->pname ?? $prjname;
                            $ReqstSPrjnm = $fthvndrs->spname ?? $sbprname;
                            $request_for = 'Vendor';
                            $request_date = $request_date_c;
                            $payment_to = $fthvndrs->vendor_name ?? $payment_to;
                            $organisation_id = $allreq->organisation_id ?? '';
                            $prj_name = $prjname;
                            $sub_prj_name = $sbprname;
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;
                            $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm ?? 0)) ?: 'Not Available';
                            $ordernumber = isset($allreq->order_num) ? "JO Num : {$allreq->order_num}" : 'Not Available';
                            $view_app = '1';
                            break;

                        case "Transporter":
                            $fthtrns = mysqli_fetch_object(mysqli_query($con, "SELECT z.*, y.project_id, y.sub_prj, y.organisation_id, p.pname as ReqstPrjnm, sp.spname as ReqstSPrjnm 
                    FROM fin_payment_request_transporter z 
                    LEFT JOIN fin_all_pay_request y ON (z.payreq_id = y.pay_request_id) 
                    LEFT JOIN prj_project p ON (p.id = y.project_id) 
                    LEFT JOIN prj_subproject sp ON (sp.id = y.sub_prj) 
                    WHERE y.pr_num = '{$clean_preqnum}' AND y.request_for = '$trnscto'"));

                            $request_for = 'Transporter';
                            $payment_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm ?? 0) ?: $payment_to;
                            $organisation_id = (isset($allreq->organisation_id) && $allreq->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthtrns->po_no ?? 0) : ($allreq->organisation_id ?? '');
                            $request_date = $request_date_c;
                            $prj_name = $prjname;
                            $sub_prj_name = $sbprname;
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;

                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paidamnt, x.ponum as assignPonm, y.pname as AssignProject, z.spname AssignSproject, s.transport_name as assignCreto 
                    FROM fin_payment_entry_transporter x 
                    LEFT JOIN prj_project y ON (x.prjctnm = y.id) 
                    LEFT JOIN prj_subproject z ON (x.subprjnm = z.id) 
                    LEFT JOIN prj_transport s ON (x.trnsprtrnm = s.id) 
                    WHERE x.payent_id = '{$result->id}'"));

                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paidamnt ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $ReqstPrjnm = $fthtrns->ReqstPrjnm ?? $prjname;
                            $ReqstSPrjnm = $fthtrns->ReqstSPrjnm ?? $sbprname;
                            $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid ?? 0)) ?: 'Not Available';
                            $ordernumber = !empty($fthtrns->order_num) ? "PO Num : {$fthtrns->order_num}" : 'Not Available';
                            $view_app = '1';
                            break;

                        case "Rent":
                            $rentqr = mysqli_query($con, "SELECT x.*, fall.project_id, fall.sub_prj, fall.organisation_id, y.companynm, z.pname, sp.spname 
                    FROM fin_payment_request_rent_details x 
                    INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.payreq_id 
                    LEFT JOIN prj_creditor y ON x.client = y.id 
                    LEFT JOIN prj_project z ON x.p_id = z.id 
                    LEFT JOIN prj_subproject sp ON (sp.id = fall.sub_prj) 
                    WHERE x.rnt_rqst_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                            $fthrnt = mysqli_fetch_object($rentqr);

                            $request_for = 'Rent';
                            $payment_to = $fthrnt->companynm ?? $payment_to;
                            $request_date = $request_date_c;
                            $prj_name = $fthrnt->pname ?? $prjname;
                            $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthrnt->sp_id ?? 0);
                            $organisation_id = $allreq->organisation_id ?? '';
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;

                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_rent_amt, x.rnt_code as assignPonm, y.pname as AssignProject, z.spname AssignSproject, s.companynm as assignCreto 
                    FROM fin_payment_entry_rent x 
                    LEFT JOIN prj_project y ON (x.prjct = y.id) 
                    LEFT JOIN prj_subproject z ON (x.sub_prj = z.id) 
                    LEFT JOIN prj_creditor s ON (x.client = s.id) 
                    WHERE x.payent_id = '{$result->id}'"));

                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paid_rent_amt ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $ReqstPrjnm = $fthrnt->pname ?? $prjname;
                            $ReqstSPrjnm = $fthrnt->spname ?? $sbprname;

                            $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthrnt->p_id ?? 0);
                            $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                            $bussinessname = (!empty($bussinesdet)) ? $bussinesdet : 'Not Available';
                            $ordernumber = 'Not Available';
                            $view_app = '1';
                            break;

                        case "Operator":
                            // fixed SQL parentheses error and query
                            $oprqr = mysqli_query($con, "SELECT x.*, y.operatorname, fall.order_num, p.pname, sp.spname 
                    FROM prj_optr_payrqst x 
                    INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.pay_request_id 
                    LEFT JOIN prj_optr_master y ON x.operatorid = y.operatorid 
                    LEFT JOIN prj_project p ON (p.id = x.projectid) 
                    LEFT JOIN prj_subproject sp ON (sp.id = x.subprojectid) 
                    WHERE x.rqstno = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                            $fthoprqr = mysqli_fetch_object($oprqr);

                            $request_for = 'Operator';
                            $payment_to = $fthoprqr->operatorname ?? $payment_to;
                            $request_date = $request_date_c;
                            $prj_name = (!empty($fthoprqr->projectid)) ? getDtls($con, 'pname', 'prj_project', 'id', $fthoprqr->projectid) : $prjname;
                            $sub_prj_name = (!empty($fthoprqr->subprojectid) && $fthoprqr->subprojectid != 'NA' && $fthoprqr->subprojectid != '0') ? getDtls($con, 'spname', 'prj_subproject', 'id', $fthoprqr->subprojectid) : $sbprname;
                            $organisation_id = $allreq->organisation_id ?? '';
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;

                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.amountpaid, NULL as assignPonm, NULL as AssignProject, NULL AssignSproject, s.operatorname as assignCreto 
                    FROM fin_payment_entry_operator x  
                    LEFT JOIN prj_optr_master s ON (x.operatorid = s.id) 
                    WHERE x.payent_id = '{$result->id}'"));

                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->amountpaid ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $ReqstPrjnm = $fthoprqr->pname ?? $prjname;
                            $ReqstSPrjnm = $fthoprqr->spname ?? $sbprname;

                            $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthoprqr->projectid ?? 0);
                            $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                            $bussinessname = (!empty($bussinesdet)) ? $bussinesdet : 'Not Available';
                            $ordernumber = 'Not Available';
                            $view_app = '1';
                            break;

                        case "GST":
                            $gstqr = mysqli_query($con, "SELECT x.*, p.pname, sp.spname FROM fin_payment_request_gst x INNER JOIN fin_all_pay_request y ON y.pay_request_id = x.payreq_id LEFT JOIN prj_project p ON (p.id = y.project_id ) LEFT JOIN prj_subproject sp ON (sp.id = y.sub_prj) WHERE y.pr_num = '{$clean_preqnum}' AND y.request_for = '$trnscto'");
                            $fthgst = mysqli_fetch_object($gstqr);

                            $request_for = 'GST';
                            $payment_to = 'Not Available';
                            $request_date = $request_date_c;
                            $prj_name = $prjname;
                            $sub_prj_name = $sbprname;
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;
                            $organisation_id = $fthgst->orgnstn ?? $allreq->organisation_id ?? '';

                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_gst_amt, x.gstnum as assignPonm, NULL as AssignProject, NULL AssignSproject, s.organisation as assignCreto FROM fin_payment_entry_gst x LEFT JOIN prj_organisation s ON (x.organisation = s.id) WHERE x.payent_id = '{$result->id}'"));

                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paid_gst_amt ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $ReqstPrjnm = $fthgst->pname ?? $prjname;
                            $ReqstSPrjnm = $fthgst->spname ?? $sbprname;
                            $ordernumber = 'Not Available';
                            $view_app = '1';
                            break;

                        case "Withdraw":
                            $WithdrawQuery = mysqli_query($con, "SELECT x.*, p.pname, sp.spname FROM fin_payment_request_withdraw x INNER JOIN fin_all_pay_request y ON y.pay_request_id = x.payreq_id LEFT JOIN prj_project p ON (p.id = y.project_id ) LEFT JOIN prj_subproject sp ON (sp.id = y.sub_prj) WHERE y.pr_num = '{$clean_preqnum}' AND y.request_for = '$trnscto'");
                            $fthwithDrw = mysqli_fetch_object($WithdrawQuery);

                            $request_for = 'Withdraw';
                            $prj_name = $prjname;
                            $request_date = $request_date_c;
                            $sub_prj_name = $sbprname;
                            $organisation_id = $allreq->organisation_id ?? '';
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;

                            $with_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_wd_amt, NULL as assignPonm, NULL as AssignProject, NULL AssignSproject, x.wdrawer_nm as assignCreto FROM fin_payment_entry_owner_withdraw x WHERE x.payent_id = '{$result->id}'"));

                            if ($with_paid_amount) {
                                $paid_amount = $with_paid_amount->paid_wd_amt ?? $paid_amount;
                                $assignPonm = $with_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $with_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $with_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $with_paid_amount->assignCreto ?? $assignCreto;
                            }

                            // fixed: used $fthwithDrw not $fthgst
                            $ReqstPrjnm = $fthwithDrw->pname ?? $prjname;
                            $ReqstSPrjnm = $fthwithDrw->spname ?? $sbprname;
                            $payment_to = $fthwithDrw->drwrnm ?? $payment_to;
                            $ordernumber = 'Not Available';
                            $view_app = '1';
                            break;

                        case "Collection":
                            $fthcln = mysqli_fetch_object(mysqli_query($con, "SELECT y.companynm, p.pname, sp.spname FROM fin_payment_request_collection x LEFT JOIN fin_all_pay_request z ON (z.pay_request_id = x.payreq_id) LEFT JOIN fin_customers y ON x.client_nm = y.id LEFT JOIN prj_project p ON (p.id = z.project_id) LEFT JOIN prj_subproject sp ON (sp.id = z.sub_prj) WHERE x.payreq_id = '$allreq->pay_request_id'"));
                            $request_for = 'Collection';
                            $request_date = $request_date_c;
                            $prj_name = $prjname;
                            $sub_prj_name = $sbprname;
                            $organisation_id = $allreq->organisation_id ?? '';
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;

                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_col_amt FROM fin_payment_entry_collection WHERE payent_id = '{$result->id}'"));
                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paid_col_amt ?? $paid_amount;
                            }

                            // second collection fetch to get assignment info (if any)
                            $Col_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_col_amt, NULL as assignPonm, NULL as AssignProject, NULL AssignSproject, y.companynm as assignCreto FROM fin_payment_entry_collection x LEFT JOIN fin_customers y ON x.clientnm = y.id LEFT JOIN prj_project p ON (p.id = x.prj_id) LEFT JOIN prj_subproject sp ON (sp.id = x.subprj_id) WHERE x.payent_id = '{$result->id}'"));
                            if ($Col_paid_amount) {
                                // fixed: property name should be paid_col_amt (not paid_wd_amt)
                                $paid_amount = $Col_paid_amount->paid_col_amt ?? $paid_amount;
                                $assignPonm = $Col_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $Col_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $Col_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $Col_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $ReqstPrjnm = $fthcln->pname ?? $prjname;
                            $ReqstSPrjnm = $fthcln->spname ?? $sbprname;
                            $cre_by = 'Debtor';
                            $payment_to = $fthcln->companynm ?? $payment_to;
                            $ordernumber = 'Not Available';
                            $view_app = '1';
                            break;

                        case "Others":
                            $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, z.pname, sp.spname, y.subtypenm FROM fin_payment_request_others x LEFT JOIN fin_grouping_subtype y ON x.othrhead = y.id LEFT JOIN prj_project z ON x.prjid = z.id LEFT JOIN prj_subproject sp ON (sp.id = x.subprj_id) WHERE x.payreq_id = '$allreq->pay_request_id'"));
                            $request_for = 'Others';
                            if (!empty($fthothr) && !empty($fthothr->prtclr) && $fthothr->prtclr != 0) {
                                $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '{$fthothr->othrhead}'"));
                                if ($res) {
                                    $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthothr->prtclr}'"));
                                    if ($gtprtclr) {
                                        $payment_to = $gtprtclr->{$res->col_nm} ?? $payment_to;
                                    }
                                }
                            }

                            $request_date = $request_date_c;
                            $prj_name = $prjname;
                            $sub_prj_name = $sbprname;
                            $organisation_id = $allreq->organisation_id ?? '';
                            $req_by = $req_by_user;
                            $request_amount = $req_amount;

                            $with_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_othr_amt, NULL as assignPonm, p.pname as AssignProject, sp.spname AssignSproject, x.othrhd, x.particlr FROM fin_payment_entry_others x LEFT JOIN prj_project p ON (p.id= x.prj_name) LEFT JOIN prj_subproject sp ON (sp.id = x.sprj_name)  WHERE x.payent_id = '{$result->id}'"));

                            if ($with_paid_amount) {
                                $paid_amount = $with_paid_amount->paid_othr_amt ?? $paid_amount;
                                $assignPonm = $with_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $with_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $with_paid_amount->AssignSproject ?? $AssignSproject;

                                if (!empty($with_paid_amount->particlr) && $with_paid_amount->particlr != 0) {
                                    $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '{$with_paid_amount->othrhd}'"));
                                    if ($res) {
                                        $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$with_paid_amount->particlr}'"));
                                        if ($gtprtclr) {
                                            $assignCreto = $gtprtclr->{$res->col_nm} ?? $assignCreto;
                                        }
                                    }
                                }
                            }

                            $ReqstPrjnm = $fthothr->pname ?? $prjname;
                            $ReqstSPrjnm = $fthothr->spname ?? $sbprname;
                            $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid ?? 0)) ?: 'Not Available';
                            $ordernumber = 'Not Available';
                            $view_app = '1';
                            break;

                        case "Expense":
                            $fthexp = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, p.pname, sp.spname, m.fullname FROM `exp_payment_request` x LEFT JOIN prj_project p ON (x.project_id = p.id) LEFT JOIN prj_subproject sp ON (x.sub_project_id = sp.id) LEFT JOIN mstr_emp m ON (m.id = x.req_by) WHERE req_no = '$clean_preqnum'"));
                            $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->req_by ?? 0);
                            $request_date = !empty($fthexp->req_time) ? date("d-m-Y", strtotime($fthexp->req_time)) : 'Not Available';
                            $request_for = 'Expense';
                            $request_amount = $fthexp->total_amount ?? $request_amount;
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->req_for ?? 0);
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_exp_amt, NULL as assignPonm, p.pname as AssignProject, sp.spname AssignSproject, m.fullname as assignCreto FROM fin_payment_entry_expense x LEFT JOIN prj_project p ON (p.id= x.prjct) LEFT JOIN prj_subproject sp ON (sp.id = x.sub_prjct) LEFT JOIN mstr_emp m ON (x.expns_for = m.id) WHERE payent_id = '{$result->id}'"));
                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paid_exp_amt ?? $paid_amount;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }
                            $ReqstPrjnm = $fthexp->pname ?? $prjname;
                            $ReqstSPrjnm = $fthexp->spname ?? $sbprname;
                            $organisation_id = $fthexp->prj_org_id ?? '';
                            $prj_name = $fthexp->pname ?? $prjname;
                            $sub_prj_name = $fthexp->spname ?? $sbprname;
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            $req_id = $fthexp->id ?? $req_id;
                            $req_table_bnk = 'fin_all_payment_finapprv';
                            $req_app_tbl = 'exp_pyrq_aprvl_rcrd';
                            $foreign_key_req = 'exp_pyrq_id';
                            $view_app = '1';
                            break;

                        case "Salary Processing":
                            $fthsalpro = mysqli_fetch_object(mysqli_query($con, "SELECT hsr.*,hsp.* FROM hr_employee_salary_report hsr RIGHT JOIN hr_employee_salary_processing hsp ON hsp.id = hsr.unique_id WHERE hsr.req_id = '$clean_preqnum'"));
                            $req_by = 'Not Available';
                            $request_date = !empty($fthsalpro->created_on) ? date("d-m-Y", strtotime($fthsalpro->created_on)) : 'Not Available';
                            $request_for = 'Salary Processing';
                            $request_amount = $fthsalpro->net_pay ?? $request_amount;
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT sp_amount FROM fin_payment_entry_sal_pro WHERE payent_id = '{$result->id}'"));
                            if ($get_paid_amount) $paid_amount = $get_paid_amount->sp_amount ?? $paid_amount;
                            $assignCreto = $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthsalpro->emp_id ?? 0) ?: $payment_to;
                            $organisation_id = $fthsalpro->org_nm ?? '';
                            $AssignProject = $ReqstPrjnm = $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthsalpro->prj_name ?? 0);
                            $AssignSproject = $ReqstSPrjnm = $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthsalpro->sprj_name ?? 0);
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            $req_id = $fthsalpro->unique_id ?? $req_id;
                            $req_table_bnk = '';
                            $req_app_tbl = 'hr_approv_updates';
                            $foreign_key_req = 'updt_by_id';
                            $view_app = '1';
                            break;

                        // ... remaining Debit cases done above; others follow similar pattern ...

                        default:
                            // keep defaults if unknown type
                            break;
                    } // end switch debit
                    // set org name from id (safe)
                    $org_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id ?? 0);
                } else if (isset($result->trnsc_type) && $result->trnsc_type == 'Credit') {
                    // Credit transactions — preserve original behavior with safe guards
                    $orgnstn_id = getDtls($con, 'organisation', 'prj_organisation', 'id', $result->orgnstn_id ?? 0);

                    switch ($trnscto) {
                        case "Supplier":
                            $splrqr = mysqli_query($con, "SELECT x.suplrnm,x.ponum,x.paid_amount,y.supplier_name, z.pname FROM fin_payment_entry_supplier x LEFT JOIN prj_supplier y ON x.suplrnm = y.id LEFT JOIN prj_project z ON x.prj_name = z.id WHERE x.payent_id = '{$result->id}'");
                            $fthsplr = mysqli_fetch_object($splrqr);
                            $request_for = 'Supplier';
                            $request_date = 'Not Available';
                            $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthsplr->po_num ?? 0);
                            $prj_name = $fthsplr->pname ?? 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $paid_amount = $fthsplr->paid_amount ?? $paid_amount;
                            $org_name = $orgnstn_id;
                            $req_by = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = isset($fthsplr->ponum) ? "PO Num : {$fthsplr->ponum}" : 'Not Available';
                            $payment_to = $fthsplr->supplier_name ?? $payment_to;
                            break;

                        case "Vendor":
                            $vnqr = mysqli_query($con, "SELECT x.jobodr_num,x.paid_amount, z.vendor_name, a.pname, b.spname, c.sub_bms FROM fin_payment_entry_vendor x LEFT JOIN prj_vendor z ON x.vndrnm = z.id LEFT JOIN prj_project a ON x.prjct_name = a.id LEFT JOIN prj_subproject b ON x.subprjct_nm = b.id WHERE x.payent_id = '$result->id'");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $jobdtls = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM prj_joborder_req WHERE jon = '" . ($fthvndrs->jobodr_num ?? '') . "'"));
                            $request_for = 'Vendor';
                            $request_date = 'Not Available';
                            $prj_name = $fthvndrs->pname ?? 'Not Available';
                            $sub_prj_name = $fthvndrs->spname ?? 'Not Available';
                            $paid_amount = $fthvndrs->paid_amount ?? $paid_amount;
                            $org_name = $orgnstn_id;
                            $req_by = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = isset($fthvndrs->jobodr_num) ? "JO Num : {$fthvndrs->jobodr_num}" : 'Not Available';
                            $payment_to = $fthvndrs->vendor_name ?? $payment_to;
                            break;

                        case "Transporter":
                            $fthtrns = mysqli_fetch_object(mysqli_query($con, "SELECT x.* FROM fin_payment_entry_transporter x WHERE x.payent_id = '{$result->id}'"));
                            $request_for = 'Transporter';
                            $request_date = 'Not Available';
                            $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthtrns->prjctnm ?? 0);
                            $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthtrns->subprjnm ?? 0);
                            $org_name = $orgnstn_id;
                            $paid_amount = $fthtrns->paidamnt ?? $paid_amount;
                            $req_by = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = !empty($fthtrns->ponum) ? "PO Num : {$fthtrns->ponum}" : 'Not Available';
                            $payment_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtrnm ?? 0);
                            break;

                        case "GST":
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_gst_amt FROM fin_payment_entry_gst WHERE payent_id = '{$result->id}'"));
                            $paid_amount = $get_paid_amount->paid_gst_amt ?? $paid_amount;
                            $request_for = 'GST';
                            $request_date = 'Not Available';
                            $prj_name = 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $org_name = 'Not Available';
                            $req_by = 'Not Available';
                            $ordernumber = 'Not Available';
                            $bussinessname = 'Not Available';
                            break;

                        case "Withdraw":
                            $fthwith = mysqli_fetch_object(mysqli_query($con, "SELECT x.* FROM fin_payment_entry_owner_withdraw x WHERE x.payent_id = '{$result->id}'"));
                            $request_for = 'Withdraw';
                            $request_date = 'Not Available';
                            $prj_name = $prjname;
                            $sub_prj_name = $sbprname;
                            $org_name = $orgnstn_id;
                            $req_by = 'Not Available';
                            $ordernumber = 'Not Available';
                            $paid_amount = $fthwith->paid_wd_amt ?? $paid_amount;
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthwith->wdrawer_nm ?? 0);
                            $bussinessname = 'Not Available';
                            break;

                        case "Collection":
                            $fthcln_q = mysqli_query($con, "SELECT y.companynm, x.prj_id, x.subprj_id, x.paid_col_amt FROM fin_payment_entry_collection x LEFT JOIN fin_customers y ON x.clientnm = y.id WHERE x.payent_id = '$result->id'");
                            $rltcln = mysqli_fetch_object($fthcln_q);
                            $request_for = 'Collection';
                            $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $rltcln->prj_id ?? 0);
                            $subprojects = [];
                            // build subproject list (if multiple rows)
                            mysqli_data_seek($fthcln_q, 0); // reset pointer (safe-guard)
                            while ($fcln = mysqli_fetch_object($fthcln_q)) {
                                $subprojects[] = getDtls($con, 'spname', 'prj_subproject', 'id', $fcln->subprj_id ?? 0);
                            }
                            $sub_prj_name = !empty($subprojects) ? implode(', ', $subprojects) : 'Not Available';
                            $org_name = $orgnstn_id;
                            $paid_amount = $result->transac_amt ?? $paid_amount;
                            $request_date = 'Not Available';
                            $req_by = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            $payment_to = $rltcln->companynm ?? $payment_to;
                            break;

                        case "Others":
                            $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, z.pname, y.subtypenm FROM fin_payment_entry_others x LEFT JOIN fin_grouping_subtype y ON x.othrhd = y.id LEFT JOIN prj_project z ON x.prj_name = z.id WHERE x.payent_id = '$result->id'"));
                            if (!empty($fthothr->particlr) && $fthothr->particlr != 0) {
                                $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '{$fthothr->othrhead}'"));
                                if ($res) {
                                    $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthothr->prtclr}'"));
                                    if ($gtprtclr) $payment_to = $gtprtclr->{$res->col_nm} ?? $payment_to;
                                }
                            }
                            $request_for = 'Others';
                            $prj_name = $fthothr->pname ?? 'Not Available';
                            $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthothr->sprj_name ?? 0);
                            $org_name = $orgnstn_id;
                            $paid_amount = $fthothr->paid_othr_amt ?? $paid_amount;
                            $req_by = 'Not Available';
                            $request_date = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Expense":
                            $fthexp = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_expense WHERE payent_id = '$result->id'"));
                            $req_by = 'Not Available';
                            $request_date = 'Not Available';
                            $request_for = 'Expense';
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->expns_for ?? 0);
                            $org_name = $orgnstn_id;
                            $paid_amount = $fthexp->paid_exp_amt ?? $paid_amount;
                            $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthexp->prjct ?? 0);
                            $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthexp->sub_prjct ?? 0);
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Rent":
                            $fthrnt = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_rent WHERE payent_id = '$result->id'"));
                            $req_by = 'Not Available';
                            $request_date = 'Not Available';
                            $request_for = 'Rent';
                            $payment_to = getDtls($con, 'companynm', 'prj_creditor', 'id', $fthrnt->client ?? 0);
                            $org_name = $orgnstn_id;
                            $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthrnt->prjct ?? 0);
                            $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthrnt->sub_prj ?? 0);
                            $paid_amount = $fthrnt->paid_rent_amt ?? $paid_amount;
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Operator":
                            $fthopr = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_operator WHERE fin_pay_entry_id = '$result->id'"));
                            $operatdtl = mysqli_fetch_object(mysqli_query($con, "SELECT prjid,subprjid FROM prj_optr_prjdetails WHERE optrid = '" . ($fthopr->operatorid ?? 0) . "'"));
                            $req_by = 'Not Available';
                            $request_date = 'Not Available';
                            $request_for = 'Operator';
                            $payment_to = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $fthopr->operatorid ?? 0);
                            $org_name = $orgnstn_id;
                            $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $operatdtl->prjid ?? 0);
                            $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $operatdtl->subprjid ?? 0);
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            $paid_amount = $fthopr->amountpaid ?? $paid_amount;
                            break;

                        case "Salary Processing":
                            $fthsalpro = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_sal_pro WHERE payent_id = '$result->id'"));
                            $req_by = 'Not Available';
                            $request_date = 'Not Available';
                            $request_for = 'Salary Processing';
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthsalpro->benif_acc ?? 0);
                            $org_name = $orgnstn_id;
                            $paid_amount = $fthsalpro->sp_amount ?? $paid_amount;
                            $prj_name = 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "FD":
                            $fthfd = mysqli_fetch_object(mysqli_query($con, "SELECT fd.*, fnfd.* FROM fin_fddtls fd LEFT JOIN fin_payment_entry_fd fnfd ON fd.id = fnfd.fdno WHERE fnfd.payent_id = '$result->id'"));
                            $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthfd->created_by ?? 0);
                            $request_date = !empty($fthfd->created_on) ? date("d-m-Y", strtotime($fthfd->created_on)) : 'Not Available';
                            $request_for = 'FD';
                            $payment_to = isset($fthfd->fd_banknm) ? ($fthfd->fd_banknm . '(' . ($fthfd->accntno ?? '') . ')') : 'Not Available';
                            $org_name = $orgnstn_id;
                            $paid_amount = $fthfd->paid_amnt ?? $paid_amount;
                            $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthfd->prj_name ?? 0);
                            $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthfd->sprj_name ?? 0);
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Bank Transfer":
                            $fthbnktr = mysqli_fetch_object(mysqli_query($con, "SELECT bnk.*, fnbnktr.* FROM fin_bankaccount bnk LEFT JOIN fin_payment_entry_bank_trans fnbnktr ON bnk.id = fnbnktr.bnkaccnt WHERE fnbnktr.payent_id = '$result->id'"));
                            $req_by = 'Not Available';
                            $request_date = 'Not Available';
                            $request_for = 'Bank Transfer';
                            $request_amount = 'Not Available';
                            $paid_amount = $fthbnktr->paid_amnt ?? $paid_amount;
                            $payment_to = isset($fthbnktr->accnm) ? ($fthbnktr->accnm . '(' . ($fthbnktr->accntnum ?? '') . ')') : $payment_to;
                            $organisation_id = $fthbnktr->org_nm ?? '';
                            $prj_name = 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Cheque":
                            $fthchq = mysqli_fetch_object(mysqli_query($con, "SELECT enchq.id, x.id as rqid, x.prjct, x.subprjct, p.pname, sp.spname, x.created_on, x.created_by, x.organisation, y.amount, y.prps_typ, y.party_other_nm, y.party_rl_nm, y.issuedate, enchq.req_no, enchq.paid_amnt 
                        FROM chq_rqentry x 
                        LEFT JOIN chqissueentry y ON x.id = y.reqno 
                        LEFT JOIN fin_payment_entry_chq enchq ON enchq.chqno = y.id 
                        LEFT JOIN prj_project p ON (p.id = x.prjct) 
                        LEFT JOIN prj_subproject sp ON (sp.id = x.subprjct) 
                        WHERE x.chquniqnm= '{$clean_preqnum}' AND enchq.payent_id = '$result->id'"));
                            if (!empty($fthchq)) {
                                if (($fthchq->prps_typ ?? '') == '0') {
                                    $suplrnm = $fthchq->party_other_nm ?? '';
                                } else {
                                    $res = mysqli_query($con, "SELECT id, `supplier_name` FROM prj_supplier WHERE `status`='1' and `id`='" . ($fthchq->party_rl_nm ?? 0) . "'");
                                    $fthsplr = mysqli_fetch_object($res);
                                    $suplrnm = $fthsplr->supplier_name ?? '';
                                }
                                $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthchq->created_by ?? 0);
                                $request_date = !empty($fthchq->created_on) ? date("d-m-Y", strtotime($fthchq->created_on)) : 'Not Available';
                                $request_for = 'Cheque';
                                $request_amount = $fthchq->amount ?? 'Not Available';
                                $paid_amount = $fthchq->paid_amnt ?? $paid_amount;
                                $assignCreto = $payment_to = $suplrnm ?: $payment_to;
                                $organisation_id = $fthchq->organisation ?? '';
                                $prj_name = $ReqstPrjnm = $fthchq->pname ?? $prjname;
                                $sub_prj_name = $ReqstSPrjnm = $fthchq->spname ?? $sbprname;
                            }
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Asset Finance":
                            $fthassfin = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM hr_assetfinance_request WHERE (astfinl_id = '$clean_preqnum' OR af_req_id = '$clean_preqnum')"));
                            $req_by = 'Not Available';
                            $request_date = !empty($fthassfin->created_on) ? date("d-m-Y", strtotime($fthassfin->created_on)) : 'Not Available';
                            $request_for = 'Asset Finance';
                            $request_amount = $fthassfin->afl_amount ?? $request_amount;
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.afl_amount, NULL as assignPonm, y.pname as AssignProject, z.spname AssignSproject, s.fullname as assignCreto FROM fin_payment_entry_asset_fin x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.sprj_id = z.id) LEFT JOIN mstr_emp s ON (x.name_id = s.id) WHERE x.payent_id = '{$result->id}'"));
                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->afl_amount ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthassfin->name_id ?? 0) ?: $payment_to;
                            $organisation_id = $fthassfin->org_id ?? '';
                            $prj_name = 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "DD":
                            $fthdd = mysqli_fetch_object(mysqli_query($con, "SELECT dd.*, fndd.* FROM fin_ddtls dd LEFT JOIN fin_payment_entry_dd fndd ON dd.id = fndd.ddno WHERE fndd.payent_id = '$result->id'"));
                            $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthdd->created_by ?? 0);
                            $request_date = !empty($fthdd->created_on) ? date("d-m-Y", strtotime($fthdd->created_on)) : 'Not Available';
                            $request_for = 'DD';
                            $payment_to = $fthdd->benfry_dd ?? $payment_to;
                            $request_amount = $fthdd->dd_amt ?? $request_amount;
                            $organisation_id = $fthdd->orgns_dd ?? '';
                            $paid_amount = $fthdd->paid_amnt ?? $paid_amount;

                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_amnt, NULL as assignPonm, y.pname as AssignProject, z.spname AssignSproject, x.ddno as assignCreto FROM fin_payment_entry_dd x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.sprj_id = z.id) WHERE x.payent_id = '{$result->id}'"));

                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->paid_amnt ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }

                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Loan Assignment":
                            $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, z.pname, y.subtypenm FROM fin_loan_master x LEFT JOIN fin_loan_emi_details y ON x.reffno = y.flmreffno WHERE x.reffno = '$clean_preqnum'"));
                            $req_by = 'Not Available';
                            $request_date = !empty($fthothr->createdon) ? date("d-m-Y", strtotime($fthothr->createdon)) : 'Not Available';
                            $request_for = 'Loan Assignment';
                            $payment_to = $fthothr->benfry_dd ?? 'Not Available';
                            $request_amount = $fthothr->some_amount_field ?? ''; // original didn't set clear field; keep blank
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT tot_amt FROM fin_payment_entry_term_loan_oth WHERE payent_id = '{$result->id}'"));
                            $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                            $organisation_id = $fthothr->orgid ?? '';
                            $prj_name = 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Loan Advance":
                            $fthloadv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM hr_advanceloan_request WHERE req_id = '$clean_preqnum'"));
                            $req_by = 'Not Available';
                            $request_date = !empty($fthloadv->created_on) ? date("d-m-Y", strtotime($fthloadv->created_on)) : 'Not Available';
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthloadv->fullname_id ?? 0);
                            $request_for = 'Loan Advance';
                            $request_amount = $fthloadv->l_amount ?? $request_amount;
                            $organisation_id = $fthloadv->org_id ?? '';
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(l_amount + other_charge_amt) AS tot_amt FROM fin_payment_entry_loan_adv WHERE payent_id = '{$result->id}'"));
                            $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                            $prj_name = 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Salary Advance":
                            $fthsaladv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_sal_adv WHERE payent_id = '$result->id'"));
                            $req_by = 'Not Available';
                            $request_date = 'Not Available';
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthsaladv->fullname_id ?? 0);
                            $request_for = 'Salary Advance';
                            $request_amount = $fthsaladv->loan_amount ?? $request_amount;
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(amount_paid + other_charge_amt) AS tot_amt FROM fin_payment_entry_sal_adv WHERE payent_id = '{$result->id}'"));
                            $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                            $organisation_id = $fthsaladv->org_id ?? '';
                            $prj_name = 'Not Available';
                            $sub_prj_name = 'Not Available';
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        case "Bill_Discounting":
                            $fthbldis = mysqli_fetch_object(mysqli_query($con, "SELECT frd.*, frd.id AS parent_id, bnk.* FROM fin_rxil_discounting frd LEFT JOIN fin_rxil_bankerupdate bnk ON frd.id = bnk.request_no WHERE frd.discount_req_no = '$clean_preqnum'"));
                            if ($fthbldis) {
                                $qry = mysqli_query($con, "SELECT SUM(total_amount) AS amount FROM fin_rxil_discounting_details WHERE discounting_id = {$fthbldis->parent_id}");
                                $amtres = mysqli_fetch_object($qry);
                                $request_amount = $amtres->amount ?? $request_amount;
                            }
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.total_amount, NULL as assignPonm, y.pname as AssignProject, z.spname AssignSproject, s.companynm as assignCreto FROM fin_payment_entry_rxil x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.subprj_id = z.id) LEFT JOIN prj_creditor s ON (x.financer_id = s.id) WHERE x.payent_id = '{$result->id}'"));
                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->total_amount ?? $paid_amount;
                                $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                                $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                                $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }
                            $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthbldis->created_by ?? 0);
                            $request_date = !empty($fthbldis->created_on) ? date("d-m-Y", strtotime($fthbldis->created_on)) : 'Not Available';
                            $payment_to = getDtls($con, 'companynm', 'prj_creditor', 'id', $fthbldis->finacer_id ?? 0);
                            $request_for = 'Bill Discounting';
                            $organisation_id = $fthbldis->organ_id ?? '';
                            $ReqstPrjnm = $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthbldis->prj_id ?? 0);
                            $ReqstSPrjnm = $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthbldis->subprj_id ?? 0);
                            $ordernumber = 'Not Available';
                            break;

                        case "Arrear_Assignment":
                            $ftharrear = mysqli_fetch_object(mysqli_query($con, "SELECT har.*, hap.* FROM hr_employee_salary_arrear_report har RIGHT JOIN hr_employee_salary_arrear_processing hap ON hap.id = har.unique_id WHERE har.req_id = '$clean_preqnum'"));
                            $req_by = 'Not Available';
                            $request_date = !empty($ftharrear->created_on) ? date("d-m-Y", strtotime($ftharrear->created_on)) : 'Not Available';
                            $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $ftharrear->emp_id ?? 0);
                            $request_for = 'Arrear Assignment';
                            $request_amount = $ftharrear->net_pay ?? $request_amount;
                            $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.net_arr_pay, NULL as assignPonm, NULL as AssignProject, NULL AssignSproject, s.fullname as assignCreto FROM fin_payment_entry_arrear x LEFT JOIN mstr_emp s ON (x.emp_id = s.id) WHERE x.payent_id = '{$result->id}'"));
                            if ($get_paid_amount) {
                                $paid_amount = $get_paid_amount->net_arr_pay ?? $paid_amount;
                                $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                            }
                            $organisation_id = $ftharrear->org_nm ?? '';
                            $ReqstPrjnm = $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $ftharrear->prj_name ?? 0);
                            $ReqstSPrjnm = $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $ftharrear->sprj_name ?? 0);
                            $bussinessname = 'Not Available';
                            $ordernumber = 'Not Available';
                            break;

                        default:
                            // keep defaults
                            break;
                    } // end switch credit

                    $request_amount = $request_amount ?? 'Not Available';
                    $ReqestFor = $ReqestFor ?? 'Not Available';
                    $ReqstPrjnm = $ReqstPrjnm ?? 'Not Available';
                    $ReqstSPrjnm = $ReqstSPrjnm ?? 'Not Available';
                    $req_id = $req_id ?? '';
                    $req_table_bnk = $req_table_bnk ?? '';
                    $req_app_tbl = $req_app_tbl ?? '';
                    $view_app = $view_app ?? '0';
                } // end trnsc_type handling

                // last approval date
                $statement_lastdate_app = mysqli_query($con, "SELECT created_on FROM bnkimp_req_aprvl_msg WHERE request_id = '" . ($result->statement_id ?? '') . "' AND req_status = '1'");
                $fth_statement_lastdate_app = mysqli_fetch_object($statement_lastdate_app);
                if ($fth_statement_lastdate_app && mysqli_num_rows($statement_lastdate_app) > 0) {
                    $last_stapp_date = date($SiteDateFrmt, strtotime($fth_statement_lastdate_app->created_on));
                } else {
                    $last_stapp_date = 'History Not Recorded';
                }

                $imported_by = $result->Uupload_byName ?? '';
                $assigned_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $result->frst_apprv ?? 0);
                if (isset($result->pay_approval_stat) && $result->pay_approval_stat == '2') {
                    $f_app_date = !empty($result->sec_apprv_date) ? date($SiteDateFrmt, strtotime($result->sec_apprv_date)) : 'Not Available';
                } else {
                    $f_app_date = 'Not Approved Yet';
                }

                if (isset($view_app) && $view_app == '1') {
                    $view_btn = '<button type="button" class="btn btn-sm btn-outline-primary view-req-approval" data-id="' . htmlspecialchars($req_id) . '" data-reqfor="' . htmlspecialchars($trnscto) . '"><i class="fa-solid fa-eye"></i> View </button>';
                } else {
                    $view_btn = 'Not Available/Implemented';
                }

                // Keep IBL fetch exactly as your original logic (no changes)
                $sqlIBL = mysqli_query($con, "SELECT IBLRefNo FROM fin_online_payment_details WHERE customer_refnum = '" . ($result->pmt_no ?? '') . "'");
                $fetcherkj = mysqli_fetch_object($sqlIBL);
                if ($fetcherkj && mysqli_num_rows($sqlIBL) > 0) {
                    $IBLRefNo = $fetcherkj->IBLRefNo;
                } else {
                    $IBLRefNo = 'Not Available';
                }


                echo '<tr style="vertical-align: middle;">';

                // Sl. No
                echo '<td style="text-align: center; vertical-align: middle;">' . $i . '</td>';

                // UTR Number (text-danger)
                echo '<td style="color: #dc333b; text-align: center; vertical-align: middle;">' . $IBLRefNo . '</td>';

                // PMT Number
                echo '<td style="text-align: center; vertical-align: middle;">' . $result->pmt_no . '</td>';

                // Account Number (text-danger fw-bolder)
                echo '<td style="color: #dc333b; font-weight: bolder; text-align: center; vertical-align: middle;">' . $account_num . '</td>';

                // Payment Referance
                echo '<td style="text-align: center; vertical-align: middle;">' . $result->reference . '</td>';

                // Payment Mode
                echo '<td style="text-align: center; vertical-align: middle;">' . $result->payment_mode . '</td>';

                // Payment For
                echo '<td style="text-align: center; vertical-align: middle;">' . $request_for . '</td>';

                // Assign Request Numebr (Original inline style preserved, plus class styles converted)
                echo '<td style="text-align: center; vertical-align: middle; word-break: break-word;">' . (!empty($result->ReqAssignNum) ? $result->ReqAssignNum : '<p style="color: #dc333b;">Not Available</p>')  . '</td>';

                // Organiation Name
                echo '<td style="text-align: center; vertical-align: middle;">' . $org_name . '</td>';

                // Assign Credit To
                echo '<td style="text-align: center; vertical-align: middle;">' . $assignCreto . '</td>';

                // Assign Project
                echo '<td style="text-align: center; vertical-align: middle;">' . $AssignProject . '</td>';

                // Assign Sub-Project
                echo '<td style="text-align: center; vertical-align: middle;">' . $AssignSproject . '</td>';

                // Assign Order Number
                echo '<td style="text-align: center; vertical-align: middle;">' . $assignPonm . '</td>';

                // Assign Amount (text-danger fw-bolder)
                echo '<td style="color: #dc333b; font-weight: bolder; text-align: center; vertical-align: middle;">' . $transac_amt . '</td>';

                // Transction Type
                echo '<td style="text-align: center; vertical-align: middle;">' . $transac_type . '</td>';

                // Transction Date
                echo '<td style="text-align: center; vertical-align: middle;">' . (!empty($result->transac_dt) ? date($SiteDateFrmt, strtotime($result->transac_dt)) : 'Not Available') . '</td>';

                // Statement Import Date
                echo '<td style="text-align: center; vertical-align: middle;">' . (!empty($result->upload_dt) ? date($SiteDateFrmt, strtotime($result->upload_dt)) : 'Not Available') . '</td>';

                // Imported By
                echo '<td style="text-align: center; vertical-align: middle;">' . $result->Uupload_byName . '</td>';

                // Statement Approval Last Date
                echo '<td style="text-align: center; vertical-align: middle;">' . $last_stapp_date . '</td>';

                // Payment Assign By
                echo '<td style="text-align: center; vertical-align: middle;">' . $assigned_by . '</td>';

                // Confiramation status
                echo '<td style="text-align: center; vertical-align: middle;">' . $status . '</td>';

                // Confiramation Status Details
                echo '<td style="text-align: center; vertical-align: middle;">' . $details . '</td>';

                // Final Approval Date
                echo '<td style="text-align: center; vertical-align: middle;">' . $f_app_date . '</td>';

                // Payment Reqeust By
                echo '<td style="text-align: center; vertical-align: middle;">' . $req_by . '</td>';

                // Request Dt.
                echo '<td style="text-align: center; vertical-align: middle;">' . $request_date . '</td>';

                // Request Amount (text-danger fw-bolder)
                echo '<td style="color: #dc333b; font-weight: bolder; text-align: center; vertical-align: middle;">' . (!empty($request_amount) ? $request_amount : 'Not Available') . '</td>';

                // Request For
                echo '<td style="text-align: center; vertical-align: middle;">' . $payment_to . '</td>';

                // Request Order No.
                echo '<td style="text-align: center; vertical-align: middle;">' . $ordernumber . '</td>';

                // Request Project.
                echo '<td style="text-align: center; vertical-align: middle;">' . $ReqstPrjnm . '</td>';

                // Request Sub-project.
                echo '<td style="text-align: center; vertical-align: middle;">' . $ReqstSPrjnm . '</td>';

                echo '</tr>';

                $i++;
            } // end while

            if ($i === $start + 1) {
                echo "<tr><td colspan='30' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='30' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
        }

        ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Payment Assignment Wise Report' . '.pdf', 'D');
exit();
?>