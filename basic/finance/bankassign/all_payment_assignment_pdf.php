<?php
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include('../../approvalmatrixfunction.php');
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
// Start mPDF
$mpdf = new mPDF('c', '', 9, 'Calibri', 15, 15, 16, 16, 9, 9, 'P');
ob_start();

// Fetch filters from POST or GET
$query = isset($_POST['query']) ? $_POST['query'] : '';

// Execute query
$sql = mysqli_query($con, $query);

?>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid #000;
        padding: 5px;
        font-size: 10px;
        text-align: center;
    }
    th {
        background-color: #f2f2f2;
    }
</style>
<h3 style="text-align:center">All Payment Assigned Report</h3>
<table>
    <thead>
        <tr>
            <th>SN</th>
            <th>Organization</th>
            <th>Transaction For</th>
            <th>Request Date</th>
            <th>Request No.</th>
            <th>Request By</th>
            <th>Payment To</th>
            <th>Request Amount</th>
            <th>Transaction Type</th>
            <th>Project</th>
            <th>Sub Project</th>
            <th>Business Unit</th>
            <th>Order Number</th>
            <th>Payment Mode</th>
            <th>Statement Import Date</th>
            <th>Imported By</th>
            <th>Statement Approval Last Date</th>
            <th>Transaction Amount</th>
            <th>Paid Amount</th>
            <th>Payment Assigned By</th>
            <th>Confirmation Status</th>
            <th>Confirmation Status Details</th>
            <th>Final Approval Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($result = mysqli_fetch_object($sql)) {
            $trnscto = $result->trnscto;
            $clean_preqnum = preg_replace('/_.+$/', '', $result->preqnum);
            $stat = $result->confirmation_status;
            if ($stat == '0') {
                if($result->pay_approval_stat == '2'){
                   $status = 'Approved';
                   $color = 'color: green';
                }else{
                   $status = 'Request Raised';
                   $color = 'color: Orange';
                } 
            } elseif ($stat != '1') {
                $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $result->id, 'stage_remark', 'status');
                $color = 'color: Red';
            } elseif ($stat == '1') {
                $status = 'Approved';
                $color = 'color: green';
            }
            $emplid = $result->frst_apprv;
            $url = "finance/bankassign/confirmation_approval.php";
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $emplid);
            $stage_no = $result->confirmation_stage;
            $prjid = '';
            $sprjid = '';
            $request_amount = '';
            $dtlstable = "payment_assign_cnfm_htry"; // history table name
            $dtlsrefidcol = "parent_id"; // history table foreign key
            $getfield_id = "stat_msg_by"; // history table approval id store feild
            $dtlsstatuscol = "status"; // history table approval status
            $tblid = "id"; // primary key of main table
            $refid = $result->id;
            $stageColumnHistory = "aprvstg";
            $org_id = '';
            if($stat == 0 && $result->pay_approval_stat == '2'){
                $details = 'History has not recorded';
            }else{
                if ($stat == 0 || $stat == 2) {
                    $details =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                } else {
                    $details = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $result->id, $stat, 'stat_msg_by');
                }
            }
            if ($result->trnsc_type == 'Debit') {
                // Fetch common all_request details once
                if ($trnscto == 'Supplier' || $trnscto == 'Vendor' || $trnscto == 'Transporter' || $trnscto == 'GST' || $trnscto == 'Withdraw' || $trnscto == 'Collection' || $trnscto == 'Others') {
                    $allreq = mysqli_fetch_object(mysqli_query($con, "SELECT fall.payreq_amt,fall.pay_request_id, fall.order_num, fall.project_id, fall.sub_prj, fall.organisation_id, fall.payreq_by_id,fall.payreq_dt FROM fin_all_pay_request fall WHERE fall.pr_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'"));
                    // Common project / subproject
                    $prjname = !empty($allreq->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $allreq->project_id) : 'Not Available';

                    $sbprname = (!is_numeric($allreq->sub_prj) || empty($allreq->sub_prj) || $allreq->sub_prj === 'NA' || $allreq->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $allreq->sub_prj);
                    $request_date_c = date("d-m-Y", strtotime($allreq->payreq_dt));
                    $req_amount = $allreq->payreq_amt;
                    // $organisation_id = $allreq->organisation_id;
                    // $o_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id);
                    $req_by_user = getDtls($con, 'fullname', 'mstr_emp', 'id', $allreq->payreq_by_id);
                }
                $cre_to = $bussinessname = $ordernumber = 'Not Available';
                $url = '#';
                switch ($trnscto) {
                    case "Supplier":
                        $splrqr = mysqli_query($con, "SELECT x.*, fall.project_id, fall.sub_prj, fall.organisation_id,y.supplier_name, z.pname, fall.order_num FROM fin_payment_request_supplier x INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.payreq_id LEFT JOIN prj_supplier y ON x.splrnm = y.id LEFT JOIN prj_project z ON x.prjctnm = z.id WHERE fall.pr_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_amount FROM fin_payment_entry_supplier WHERE payent_id = '{$result->id}'"));
                        $request_for = 'Supplier';
                        $request_date = $request_date_c;
                        $payment_to = $fthsplr->supplier_name;
                        $organisation_id = ($fthsplr->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthsplr->po_num) : $fthsplr->organisation_id;
                        $prj_name = $prjname;
                        $sub_prj_name = $sbprname;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $paid_amount = $get_paid_amount->paid_amount;
                        $url = 'finance/payapproval_supplier.php';
                        $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm)) ?: 'Not Available';
                        $ordernumber = "PO Num : {$fthsplr->po_num}<br>PR Num : {$fthsplr->order_num}";
                        break;
                    case "Vendor":
                        $jobdtls = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM prj_joborder_req WHERE jon = '$allreq->order_num'"));
                        $bmstable = in_array($jobdtls->joborder_type, [1, 4, 5, 7]) ? 'prj_sub_bms' : 'prj_sub_bms_rate';
                        $vnqr = mysqli_query($con, "SELECT x.*, y.*, z.vendor_name, a.pname, b.spname, c.sub_bms FROM fin_payment_request_vendor x LEFT JOIN fin_payment_request_vendor_subprj y ON x.id = y.vndr_req_id LEFT JOIN prj_vendor z ON x.vendornm = z.id LEFT JOIN prj_project a ON x.prjnm = a.id LEFT JOIN prj_subproject b ON y.subprjid = b.id LEFT JOIN $bmstable c ON y.bmsid = c.id WHERE x.payreq_id = '$allreq->pay_request_id'");
                        $fthvndrs = mysqli_fetch_object($vnqr);
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_amnt FROM fin_payment_entry_vendor WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_amount;
                        $request_for = 'Vendor';
                        $request_date = $request_date_c;
                        $payment_to = $fthvndrs->vendor_name;
                        $url = 'finance/payapproval_vendor.php';
                        $organisation_id = $allreq->organisation_id;
                        $prj_name = $prjname;
                        $sub_prj_name = $sbprname;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm)) ?: 'Not Available';
                        $ordernumber = "JO Num : {$allreq->order_num}";
                        break;
                    case "Transporter":
                        $fthtrns = mysqli_fetch_object(mysqli_query($con, "SELECT z.*, y.project_id, y.sub_prj, y.organisation_id FROM fin_payment_request_transporter z LEFT JOIN fin_all_pay_request y ON z.payreq_id = y.pay_request_id WHERE y.pr_num = '{$clean_preqnum}' AND y.request_for = '$trnscto'"));
                        $request_for = 'Transporter';
                        $payment_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm);
                        $organisation_id = ($allreq->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthtrns->po_no) : $allreq->organisation_id;
                        $url = 'finance/payapproval_transporter.php';
                        $request_date = $request_date_c;
                        $prj_name = $prjname;
                        $sub_prj_name = $sbprname;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paidamnt FROM fin_payment_entry_transporter WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paidamnt;
                        $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid)) ?: 'Not Available';
                        $ordernumber = !empty($fthtrns->order_num) ? "PO Num : {$fthtrns->order_num}" : 'Not Available';
                        break;
                    case "Rent":
                        $rentqr = mysqli_query($con, "SELECT x.*, fall.project_id, fall.sub_prj, fall.organisation_id,y.companynm, z.pname FROM fin_payment_request_rent_details x INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.payreq_id LEFT JOIN prj_creditor y ON x.client = y.id LEFT JOIN prj_project z ON x.p_id = z.id WHERE x.rnt_rqst_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                        $fthrnt = mysqli_fetch_object($rentqr);
                        $request_for = 'Rent';
                        $payment_to = $fthrnt->companynm;
                        $request_date = $request_date_c;
                        $prj_name = $fthrnt->pname;
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthrnt->sp_id);
                        $organisation_id = $allreq->organisation_id;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_rent_amt FROM fin_payment_entry_rent WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_rent_amt;
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthrnt->p_id);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                            $bussinessname = $bussinesdet;   
                        }else{
                            $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        break;
                    case "Operator":
                        $oprqr = mysqli_query($con, "SELECT x.*,y.operatorname, fall.order_num FROM prj_optr_payrqst x INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.pay_request_id LEFT JOIN prj_optr_master y ON x.operatorid = y.operatorid WHERE x.rqstno = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                        $fthoprqr = mysqli_fetch_object($oprqr);
                        $request_for = 'Operator';
                        $payment_to = $fthoprqr->operatorname;
                        $request_date = $request_date_c;
                        $prj_name = !empty($fthoprqr->projectid) ? getDtls($con, 'pname', 'prj_project', 'id', $fthoprqr->projectid) : 'Not Available';
                        if($fthoprqr->subprojectid == '' || $fthoprqr->subprojectid == 'NA' || $fthoprqr->subprojectid == '0'){
                                $sub_prj_name = 'Not Available';
                        }else{
                                $sub_prj_name = !empty($fthoprqr->subprojectid) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fthoprqr->subprojectid) : 'Not Available';
                        }
                        $prj_name = $prjname;
                        $sub_prj_name = $sbprname;
                        $organisation_id = $allreq->organisation_id;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT amountpaid FROM fin_payment_entry_operator WHERE fin_pay_entry_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->amountpaid;
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id',$fthoprqr->projectid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                            $bussinessname = $bussinesdet;   
                        }else{
                                $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        break;
                    case "GST":
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $allreq->pay_request_id);
                        $request_for = 'GST';
                        $payment_to = 'Not Available';
                        $request_date = $request_date_c;
                        $url = 'finance/payapproval_gst.php';
                        $prj_name = $prjname;
                        $sub_prj_name = $sbprname;
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $allreq->pay_request_id);
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_gst_amt FROM fin_payment_entry_gst WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_gst_amt;
                        $ordernumber = 'Not Available';
                        break;
                    case "Withdraw":
                        $url = 'finance/payapproval_withdraw.php';
                        $request_for = 'Withdraw';
                        $prj_name = $prjname;
                        $request_date = $request_date_c;
                        $sub_prj_name = $sbprname;
                        $organisation_id = $allreq->organisation_id;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_wd_amt FROM fin_payment_entry_owner_withdraw WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_wd_amt;
                        $payment_to = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Collection":
                        $fthcln = mysqli_fetch_object(mysqli_query($con, "SELECT y.companynm FROM fin_payment_request_collection x LEFT JOIN fin_customers y ON x.client_nm = y.id WHERE x.payreq_id = '$allreq->pay_request_id'"));
                        $request_for = 'Collection';
                        $payment_to = $fthcln->companynm;
                        $url = 'finance/payapproval_collection.php';
                        $request_date = $request_date_c;
                        $prj_name = $prjname;
                        $sub_prj_name = $sbprname;
                        $organisation_id = $allreq->organisation_id;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_col_amt FROM fin_payment_entry_collection WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_col_amt;
                        $cre_by = 'Debtor';
                        $ordernumber = 'Not Available';
                        break;
                    case "Others":
                        $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, z.pname, y.subtypenm FROM fin_payment_request_others x LEFT JOIN fin_grouping_subtype y ON x.othrhead = y.id LEFT JOIN prj_project z ON x.prjid = z.id WHERE x.payreq_id = '$allreq->pay_request_id'"));
                        $request_for = 'Others';
                        if ($fthothr->prtclr != 0) {
                            $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$fthothr->othrhead'"));
                            $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthothr->prtclr}'"));
                            $payment_to = $gtprtclr->{$res->col_nm};
                        }

                        $url = 'finance/payapproval_others.php';
                        $prj_name = $prjname;
                        $sub_prj_name = $sbprname;
                        $request_date = $request_date_c;
                        $organisation_id = $allreq->organisation_id;
                        $req_by = $req_by_user;
                        $request_amount = $req_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_othr_amt FROM fin_payment_entry_others WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_othr_amt;
                        $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid)) ?: 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Expense":
                        $fthexp = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_payment_request WHERE req_no = '$clean_preqnum'"));
                        $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->req_by);
                        $request_date = date("d-m-Y", strtotime($fthexp->req_time));
                        $request_for = 'Expense';
                        $request_amount = $fthexp->total_amount;
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->req_for);
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_exp_amt FROM fin_payment_entry_expense WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_exp_amt;
                        $organisation_id = $fthexp->prj_org_id;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthexp->project_id);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthexp->sub_project_id);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Salary Processing":
                        $fthsalpro = mysqli_fetch_object(mysqli_query($con, "SELECT hsr.*,hsp.* FROM hr_employee_salary_report hsr RIGHT JOIN hr_employee_salary_processing hsp ON hsp.id = hsr.unique_id WHERE hsr.req_id = '$clean_preqnum'"));
                        $req_by = 'Not Available';
                        $request_date = date("d-m-Y", strtotime($fthsalpro->created_on));
                        $request_for = 'Salary Processing';
                        $request_amount = $fthsalpro->net_pay;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT sp_amount FROM fin_payment_entry_sal_pro WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->sp_amount;
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthsalpro->emp_id);
                        $organisation_id = $fthsalpro->org_nm;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthsalpro->prj_name);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthsalpro->sprj_name);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "FD":
                        $fthfd = mysqli_fetch_object(mysqli_query($con, "SELECT fd.*,fnfd.* FROM fin_fddtls fd LEFT JOIN fin_payment_entry_fd fnfd ON fd.id = fnfd.fdno WHERE fnfd.payent_id = '$result->id'"));
                        $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthfd->created_by);
                        $request_date = date("d-m-Y", strtotime($fthfd->created_on));
                        $request_for = 'FD';
                        $request_amount = $fthfd->fd_amt;
                        $paid_amount = $fthfd->paid_amnt;
                        $payment_to = $fthfd->fd_banknm . '(' . $fthfd->accntno . ')';
                        $organisation_id = $fthfd->orgnist;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthfd->prj_name);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthfd->sprj_name);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Bank Transfer":
                        $fthbnktr = mysqli_fetch_object(mysqli_query($con, "SELECT bnk.*,fnbnktr.* FROM fin_bankaccount bnk LEFT JOIN fin_payment_entry_bank_trans fnbnktr ON bnk.id = fnbnktr.bnkaccnt WHERE fnbnktr.payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Bank Transfer';
                        $request_amount = 'Not Available';
                        $paid_amount = $fthbnktr->paid_amnt;
                        $payment_to = $fthbnktr->accnm . '(' . $fthbnktr->accntnum . ')';
                        $organisation_id = $fthbnktr->org_nm;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Cheque":
                        $fthchq = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_chq WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Cheque';
                        $request_amount = 'Not Available';
                        $paid_amount = $fthchq->paid_amnt;
                        $payment_to = 'Not Available';
                        $organisation_id = '';
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Asset Finance":
                        $fthassfin = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM hr_assetfinance_request WHERE (astfinl_id = '$clean_preqnum' OR af_req_id = '$clean_preqnum')"));
                        $req_by = 'Not Available';
                        $request_date = date("d-m-Y", strtotime($fthfd->created_on));
                        $request_for = 'Asset Finance';
                        $request_amount = $fthassfin->afl_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT afl_amount FROM fin_payment_entry_asset_fin WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->afl_amount;
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthfd->name_id);
                        $organisation_id = $fthfd->org_id;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "DD":
                        $fthdd = mysqli_fetch_object(mysqli_query($con, "SELECT dd.*,fndd.* FROM fin_ddtls dd LEFT JOIN fin_payment_entry_dd fndd ON dd.id = fndd.ddno WHERE fndd.payent_id = '$result->id'"));
                        $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthdd->created_by);
                        $request_date = date("d-m-Y", strtotime($fthdd->created_on));
                        $request_for = 'DD';
                        $payment_to = $fthdd->benfry_dd;
                        $request_amount = $fthdd->dd_amt;
                        $organisation_id = $fthdd->orgns_dd;
                        $paid_amount = $fthdd->paid_amnt;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthdd->prj_id);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthdd->sprj_id);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Loan Assignment":
                        $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, z.pname, y.subtypenm FROM fin_loan_master x LEFT JOIN fin_loan_emi_details y ON x.reffno = y.flmreffno WHERE x.reffno = '$clean_preqnum'"));
                        $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthdd->created_by);
                        $request_date = date("d-m-Y", strtotime($fthdd->createdon));
                        $payment_to = $fthdd->benfry_dd;
                        $request_amount = '';
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT tot_amt FROM fin_payment_entry_term_loan_oth WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->tot_amt;
                        $request_for = 'Loan Assignment';
                        $$organisation_id = $fthdd->orgid;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Loan Advance":
                        $fthloadv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM hr_advanceloan_request WHERE req_id = '$clean_preqnum'"));
                        $req_by = 'Not Available';
                        $request_date = date("d-m-Y", strtotime($fthloadv->created_on));
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthloadv->fullname_id);
                        $request_for = 'Loan Advance';
                        $request_amount = $fthloadv->l_amount;
                        $organisation_id = $fthloadv->org_id;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(l_amount + other_charge_amt) AS tot_amt FROM fin_payment_entry_loan_adv WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->tot_amt;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Salary Advance":
                        $fthsaladv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM hr_earlysalary_request WHERE early_sal_req_id = '$clean_preqnum'"));
                        $req_by = 'Not Available';
                        $request_date = date("d-m-Y", strtotime($fthloadv->created_on));
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthloadv->fullname_id);
                        $request_for = 'Salary Advance';
                        $request_amount = $fthsaladv->loan_amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(amount_paid + other_charge_amt) AS tot_amt FROM fin_payment_entry_sal_adv WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->tot_amt;
                        $organisation_id = $fthloadv->org_id;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Bill_Discounting":
                        $fthbldis = mysqli_fetch_object(mysqli_query($con, "SELECT frd.*,frd.id AS parent_id,bnk.* FROM fin_rxil_discounting frd LEFT JOIN fin_rxil_bankerupdate bnk ON frd.id = bnk.request_no WHERE frd.discount_req_no = '$clean_preqnum'"));
                        $qry = mysqli_query($con, "SELECT SUM(total_amount) AS amount FROM fin_rxil_discounting_details WHERE discounting_id=$fthbldis->parent_id");
                        $amtres = mysqli_fetch_object($qry);
                        $request_amount = $amtres->amount;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT total_amount FROM fin_payment_entry_rxil WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->total_amount;
                        $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthbldis->created_by);
                        $request_date = date("d-m-Y", strtotime($fthbldis->created_on));
                        $payment_to = getDtls($con, 'companynm', 'prj_creditor', 'id', $fthbldis->finacer_id);
                        $request_for = 'Bill Discounting';
                        $organisation_id = $fthbldis->organ_id;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthbldis->prj_id);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthbldis->subprj_id);
                        $ordernumber = 'Not Available';
                        break;
                    case "Arrear_Assignment":
                        $ftharrear = mysqli_fetch_object(mysqli_query($con, "SELECT har.*,hap.* FROM hr_employee_salary_arrear_report har RIGHT JOIN hr_employee_salary_arrear_processing hap ON hap.id = har.unique_id WHERE har.req_id = '$clean_preqnum'"));
                        $req_by = 'Not Available';
                        $request_date = date("d-m-Y", strtotime($ftharrear->created_on));
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $ftharrear->emp_id);
                        $request_for = 'Arrear Assignment';
                        $request_amount = $ftharrear->net_pay;
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT net_arr_pay FROM fin_payment_entry_arrear WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->net_arr_pay;
                        $organisation_id = $ftharrear->org_nm;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $ftharrear->prj_name);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $ftharrear->sprj_name);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                }
                $org_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id);
            } else if ($result->trnsc_type == 'Credit') {
                // Credit transactions — set default static values
                $orgnstn_id = getDtls($con, 'organisation', 'prj_organisation', 'id', $result->orgnstn_id);
                switch ($trnscto) {
                    case "Supplier":
                        $splrqr = mysqli_query($con, "SELECT x.suplrnm,x.ponum,x.paid_amount,y.supplier_name, z.pname FROM fin_payment_entry_supplier x LEFT JOIN prj_supplier y ON x.suplrnm = y.id LEFT JOIN prj_project z ON x.prj_name = z.id WHERE x.payent_id = '{$result->id}'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $request_for = 'Supplier';
                        $request_date = 'Not Available';
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthsplr->po_num);
                        $prj_name = $fthsplr->pname;
                        $sub_prj_name = 'Not Available';
                        $paid_amount = $get_paid_amount->paid_amount;
                        $org_name = $orgnstn_id;
                        $req_by = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = "PO Num : {$fthsplr->ponum}";
                        $payment_to = $fthsplr->supplier_name;
                        break;
                    case "Vendor":
                        $vnqr = mysqli_query($con, "SELECT x.jobodr_num,x.paid_amount, z.vendor_name, a.pname, b.spname, c.sub_bms FROM fin_payment_entry_vendor x LEFT JOIN prj_vendor z ON x.vndrnm = z.id LEFT JOIN prj_project a ON x.prjct_name = a.id LEFT JOIN prj_subproject b ON x.subprjct_nm = b.id WHERE x.payent_id = '$result->id'");
                        $fthvndrs = mysqli_fetch_object($vnqr);
                        $jobdtls = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM prj_joborder_req WHERE jon = '$fthvndrs->jobodr_num'"));
                        $request_for = 'Vendor';
                        $request_date = 'Not Available';
                        $prj_name = $fthvndrs->pname;
                        $sub_prj_name = $fthvndrs->spname;
                        $paid_amount = $fthvndrs->paid_amount;
                        $org_name = $orgnstn_id;
                        $req_by = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = "JO Num : {$fthvndrs->jobodr_num}";
                        $payment_to = $fthvndrs->vendor_name;
                        break;
                    case "Transporter":
                        $fthtrns = mysqli_fetch_object(mysqli_query($con, "SELECT x.* FROM fin_payment_entry_transporter x WHERE x.payent_id = '{$result->id}'"));
                        $request_for = 'Transporter';
                        $request_date = 'Not Available';
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthtrns->prjctnm);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthtrns->subprjnm);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthtrns->paidamnt;
                        $req_by = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = !empty($fthtrns->ponum) ? "PO Num : {$fthtrns->ponum}" : 'Not Available';
                        $payment_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtrnm);
                        break;
                    case "GST":
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_gst_amt FROM fin_payment_entry_gst WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->paid_gst_amt;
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
                        $paid_amount = $fthwith->paid_wd_amt;
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthwith->wdrawer_nm);
                        $bussinessname = 'Not Available';
                        break;
                    case "Collection":
                        $fthcln = mysqli_query($con, "SELECT y.companynm,x.prj_id,x.subprj_id,x.paid_col_amt FROM fin_payment_entry_collection x LEFT JOIN fin_customers y ON x.clientnm = y.id WHERE x.payent_id = '$result->id'");
                        $rltcln = mysqli_fetch_object($fthcln);
                        $request_for = 'Collection';
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $rltcln->prj_id);
                        $subprojects = [];
                        while($fcln = mysqli_fetch_object($fthcln)){
                          $subprojects[] = getDtls($con, 'spname', 'prj_subproject', 'id', $fcln->subprj_id);
                        }
                        $sub_prj_name = !empty($subprojects) ? implode(', ', $subprojects) : 'Not Available';
                        $org_name = $orgnstn_id;
                        $paid_amount = $result->transac_amt;
                        $request_date = 'Not Available';
                        $req_by = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        $payment_to = $rltcln->companynm;
                        break;
                    case "Others":
                        $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, z.pname, y.subtypenm FROM fin_payment_entry_others x LEFT JOIN fin_grouping_subtype y ON x.othrhd = y.id LEFT JOIN prj_project z ON x.prj_name = z.id WHERE x.payent_id = '$result->id'"));
                        if ($fthothr->particlr != 0) {
                            $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$fthothr->othrhead'"));
                            $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthothr->prtclr}'"));
                            $payment_to = $gtprtclr->{$res->col_nm};
                        }
                        $request_for = 'Others';
                        $prj_name = $fthothr->pname;
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthothr->sprj_name);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthothr->paid_othr_amt;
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
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->expns_for);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthexp->paid_exp_amt;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthexp->prjct);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthexp->sub_prjct);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Rent":
                        $fthrnt = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_rent WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Rent';
                        $payment_to = getDtls($con, 'companynm', 'prj_creditor', 'id', $fthrnt->client);
                        $org_name = $orgnstn_id;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthrnt->prjct);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthrnt->sub_prj);
                        $paid_amount = $fthrnt->paid_rent_amt;
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Operator":
                        $fthopr = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_operator WHERE fin_pay_entry_id = '$result->id'"));
                        $operatdtl = mysqli_fetch_object(mysqli_query($con, "SELECT prjid,subprjid FROM prj_optr_prjdetails WHERE optrid = '$fthopr->operatorid'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Operator'; 
                        $payment_to = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $fthexp->operatorid);
                        $org_name = $orgnstn_id;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $operatdtl->prjct);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $operatdtl->subprjid);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        $paid_amount = $fthopr->amountpaid;
                        break;
                    case "Salary Processing":
                        $fthsalpro = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_sal_pro WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Salary Processing';
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthsalpro->benif_acc);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthsalpro->sp_amount;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "FD":
                        $fthfd = mysqli_fetch_object(mysqli_query($con, "SELECT fd.*,fnfd.* FROM fin_fddtls fd LEFT JOIN fin_payment_entry_fd fnfd ON fd.id = fnfd.fdno WHERE fnfd.payent_id = '$result->id'"));
                        $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthfd->created_by);
                        $request_date = date("d-m-Y", strtotime($fthfd->created_on));
                        $request_for = 'FD';
                        $payment_to = $fthfd->fd_banknm . '(' . $fthfd->accntno . ')';
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthfd->paid_amnt;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthfd->prj_name);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthfd->sprj_name);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Bank Transfer":
                        $fthbnktr = mysqli_fetch_object(mysqli_query($con, "SELECT bnk.*,fnbnktr.* FROM fin_bankaccount bnk LEFT JOIN fin_payment_entry_bank_trans fnbnktr ON bnk.id = fnbnktr.bnkaccnt WHERE fnbnktr.payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Bank Transfer';
                        $payment_to = $fthbnktr->accnm . '(' . $fthbnktr->accntnum . ')';
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthbnktr->paid_amnt;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Cheque":
                        $fthchq = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_chq WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Cheque';
                        $request_amount = 'Not Available';
                        $paid_amount = $fthchq->paid_amnt;
                        $payment_to = 'Not Available';
                        $org_name = $orgnstn_id;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Asset Finance":
                        $fthassfin = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_asset_fin WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Asset Finance';
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthassfin->name_id);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthassfin->afl_amount;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthassfin->prj_id);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthassfin->sprj_id);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "DD":
                        $fthdd = mysqli_fetch_object(mysqli_query($con, "SELECT dd.*,fndd.* FROM fin_ddtls dd LEFT JOIN fin_payment_entry_dd fndd ON dd.id = fndd.ddno WHERE fndd.payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = date("d-m-Y", strtotime($fthdd->created_on));
                        $request_for = 'DD';
                        $payment_to = $fthdd->benfry_dd;
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthdd->paid_amnt;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthdd->prj_id);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthdd->sprj_id);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Loan Assignment":
                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT tot_amt FROM fin_payment_entry_term_loan_oth WHERE payent_id = '{$result->id}'"));
                        $paid_amount = $get_paid_amount->tot_amt;
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Loan Assignment';
                        $payment_to = 'Not Available';
                        $org_name = $orgnstn_id;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Loan Advance":
                        $fthloadv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_loan_adv WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Loan Advance';
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthloadv->fullname_id);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthloadv->l_amount + $fthloadv->other_charge_amt;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Salary Advance":
                        $fthsaladv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_sal_adv WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Salary Advance';
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthloadv->fullname_id);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthsaladv->amount_paid + $fthsaladv->other_charge_amt;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Bill_Discounting":
                        $fthbldis = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_rxil frd WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Bill Discounting';
                        $payment_to = getDtls($con, 'companynm', 'prj_creditor', 'id', $fthbldis->financer_id);
                        $org_name = $orgnstn_id;
                        $paid_amount = $fthbldis->total_amount;
                        $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthbldis->prj_id);
                        $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthbldis->subprj_id);
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                    case "Arrear_Assignment":
                        $ftharrear = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_arrear WHERE payent_id = '$result->id'"));
                        $req_by = 'Not Available';
                        $request_date = 'Not Available';
                        $request_for = 'Arrear Assignment';
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $ftharrear->emp_id);
                        $org_name = $orgnstn_id;
                        $paid_amount = $ftharrear->net_arr_pay;
                        $prj_name = 'Not Available';
                        $sub_prj_name = 'Not Available';
                        $bussinessname = 'Not Available';
                        $ordernumber = 'Not Available';
                        break;
                        
                }
                $request_amount = 'Not Available';
            }
            $statement_lastdate_app = mysqli_query($con,"SELECT created_on FROM bnkimp_req_aprvl_msg WHERE request_id = '$result->statement_id' AND req_status = '1'");
            $fth_statement_lastdate_app = mysqli_fetch_object($statement_lastdate_app);
            if(mysqli_num_rows($statement_lastdate_app)>0){
               $last_stapp_date = date("d-m-Y", strtotime($fth_statement_lastdate_app->created_on));
            }else{
               $last_stapp_date = 'History Not Recorded';
            }
            $imported_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $result->upload_by);
            $assigned_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $result->frst_apprv);
            if ($result->pay_approval_stat == '2') {
                $f_app_date = date("d-m-Y", strtotime($result->sec_apprv_date));
            }else{
               $f_app_date = 'Not Approved Yet';
            }
            echo "<tr>";
            echo "<td>{$i}</td>";
            echo "<td>{$org_name}</td>";
            echo "<td>{$request_for}</td>";
            echo "<td>{$request_date}</td>";
            echo "<td style='word-break: break-word;'>{$result->preqnum}</td>";
            echo "<td>{$req_by}</td>";
            echo "<td>{$payment_to}</td>";
            echo "<td>{$request_amount}</td>";
            echo "<td>{$result->trnsc_type}</td>";
            echo "<td>{$prj_name}</td>";
            echo "<td>{$sub_prj_name}</td>";
            echo "<td>{$bussinessname}</td>";
            echo "<td>{$ordernumber}</td>";
            echo "<td>{$result->payment_mode}</td>";
            echo "<td>" . date("d-m-Y", strtotime($result->upload_dt)) . "</td>";
            echo "<td>{$imported_by}</td>";
            echo "<td>{$last_stapp_date}</td>";
            echo "<td>{$result->transac_amt}</td>";
            echo "<td>{$paid_amount}</td>";
            echo "<td>{$assigned_by}</td>";
            echo "<td>{$status}</td>";
            echo "<td>{$details}</td>";
            echo "<td>{$f_app_date}</td>";
            echo "</tr>";

            $i++;
        }
        ?>
    </tbody>
</table>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$mpdf->WriteHTML($html);
$mpdf->Output('InternalFundTransfer.pdf', 'I');
exit;
?>

