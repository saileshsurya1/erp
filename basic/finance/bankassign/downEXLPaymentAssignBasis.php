<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Direct Debit  excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Direct debit payment request data download in EXCEL
# Creation By: Sreedhar Panigrahi
# Creation Date: 18-06-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 18-06-2025
# Database Tables: fin_directPayment, fin_directpayments_his
//======================================================================================
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=Direct_Debit_Payments.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

if (session_id() == "") {
    session_start();
}
$query = $_POST['query'];
$caltype = $_POST['caltype'];
$pageName = $_POST['pageNam'];

$stme12 = mysqli_query($con, $query);
$total_data = mysqli_num_rows($stme12);


function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}

$SiteDateFrmt = getdateformat($con);

$start = 0;
if ($caltype == '99') {
    fputcsv($output, array('Sl. No', 'UTR Number', 'PMT Number', 'Account Number', 'Payment Mode', 'Payment For / Head', 'Assign Request Numebr', 'Organiation Name', 'Assign Credit To / Person', 'Assign Project', 'Assign Sub-Project', 'Assign Order Number (PO/JO)/ Instrument No', 'Assign Amount', 'Transction Type', 'Transction Date', 'Payment Reqeust By', 'Request Date', 'Final Approval Date', 'Request Amount', 'Request For', 'Request Order Number', 'Request Project.', 'Request Sub-project'));
    if ($total_data > 0) {
        $i = $start + 1;
        mysqli_data_seek($stme12, 0); // Reset result pointer

        while ($result = mysqli_fetch_object($stme12)) {
            // Basic local vars from result
            $trnscto = isset($result->trnscto) ? $result->trnscto : '';
            $clean_preqnum = preg_replace('/_.+$/', '', $result->preqnum ?? '');
            $stat = $result->confirmation_status ?? null;




            $refid = $result->id ?? '';
            $transac_amt = $result->transac_amt ?? '';
            $bankacc_id = $result->bankacc_id ?? '';
            $account_num = getDtls($con, 'accntnum', 'fin_bankaccount', 'id', $bankacc_id) ?: 'Not Available';
            // $account_num = $result->account_num ?? '';
            $transac_type = $result->trnsc_type ?? '';
            $org_id = '';

            $organisation_id = $result->orgnsn_name ?? '';



            // default display placeholders
            $paid_amount = 'Not Available';
            $assignPonm = 'Not Available';
            $AssignProject = 'Not Available';
            $AssignSproject = 'Not Available';
            $assignCreto = 'Not Available';
            $payment_to = 'Not Available';
            $ReqstPrjnm = 'Not Available';
            $ReqstSPrjnm = 'Not Available';

            if (in_array($trnscto, ['Supplier', 'Vendor', 'Transporter', 'GST', 'Withdraw', 'Collection', 'Others', 'Rent'])) {
                $q = "SELECT 
                        fall.payreq_amt, 
                        fall.pay_request_id, 
                        fall.order_num, 
                        fall.project_id, 
                        fall.sub_prj, 
                        fall.organisation_id, 
                        fall.payreq_by_id, 
                        fall.payreq_dt 
                    FROM fin_all_pay_request fall 
                    WHERE fall.pr_num = '{$clean_preqnum}' 
                    AND fall.request_for = '$trnscto'";

                $allreq = mysqli_fetch_object(mysqli_query($con, $q));
                $prjname = (!empty($allreq->project_id)) ? getDtls($con, 'pname', 'prj_project', 'id', $allreq->project_id) : 'Not Available';
                $sbprname = (!is_numeric($allreq->sub_prj) || empty($allreq->sub_prj) || $allreq->sub_prj === 'NA' || $allreq->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $allreq->sub_prj);
                $request_date_c = !empty($allreq->payreq_dt) ? date("d-m-Y", strtotime($allreq->payreq_dt)) : 'Not Available';
                $req_amount = $allreq->payreq_amt ?? '';
                $req_by_user = getDtls($con, 'fullname', 'mstr_emp', 'id', $allreq->payreq_by_id ?? 0);
                $req_id = $allreq->pay_request_id ?? '';
            }

            switch ($trnscto) {
                case "Arrear_Assignment":
                    $ftharrear = mysqli_fetch_object(mysqli_query($con, "SELECT har.emp_id, har.net_pay, har.org_nm, hap.created_on, hap.created_by, hap.prj_name, hap.sprj_name FROM hr_employee_salary_arrear_report har RIGHT JOIN hr_employee_salary_arrear_processing hap ON hap.id = har.unique_id WHERE har.req_id = '$clean_preqnum'"));

                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $ftharrear->created_by ?? 0);
                    $request_date = !empty($ftharrear->created_on) ? date("d-m-Y", strtotime($ftharrear->created_on)) : 'Not Available';
                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $ftharrear->emp_id ?? 0);
                    $request_amount = $ftharrear->net_pay ?? $request_amount;

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.net_arr_pay, x.emp_code as assignPonm, NULL as AssignProject, NULL AssignSproject, s.fullname as assignCreto FROM fin_payment_entry_arrear x LEFT JOIN mstr_emp s ON (x.emp_id = s.id) WHERE x.payent_id = '{$result->id}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->net_arr_pay ?? $paid_amount;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                    }
                    // $organisation_id = $ftharrear->org_nm ?? '';
                    $ReqstPrjnm = $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $ftharrear->prj_name ?? 0);
                    $ReqstSPrjnm = $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $ftharrear->sprj_name ?? 0);
                    $ordernumber = 'Not Available';
                    break;

                case "Asset Finance":
                    $fthassfin = mysqli_fetch_object(mysqli_query($con, "SELECT created_on,afl_amount,name_id,org_id FROM hr_assetfinance_request WHERE (astfinl_id = '$clean_preqnum' OR af_req_id = '$clean_preqnum')"));
                    $req_by = 'Not Available';
                    $request_date = !empty($fthassfin->created_on) ? date("d-m-Y", strtotime($fthassfin->created_on)) : 'Not Available';
                    $request_amount = $fthassfin->afl_amount ?? $request_amount;

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.afl_amount, y.pname as AssignProject, z.spname AssignSproject, s.fullname as assignCreto FROM fin_payment_entry_asset_fin x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.sprj_id = z.id) LEFT JOIN mstr_emp s ON (x.name_id = s.id) WHERE x.payent_id = '{$result->id}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->afl_amount ?? $paid_amount;
                        $assignPonm = getemployeeid($con, $get_paid_amount->assignCreto ?? 0);
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }
                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthassfin->name_id ?? 0) ?: $payment_to;
                    // $organisation_id = $fthassfin->org_id ?? '';
                    $ordernumber = 'Not Available';
                    $ReqstPrjnm = $prj_name = 'Not Available';
                    $ReqstSPrjnm = $sub_prj_name = 'Not Available';
                    break;

                case "Bank Transfer":
                    $fthbnktr = mysqli_fetch_object(mysqli_query($con, "SELECT bnk.*, fnbnktr.* FROM fin_bankaccount bnk LEFT JOIN fin_payment_entry_bank_trans fnbnktr ON bnk.id = fnbnktr.bnkaccnt WHERE fnbnktr.payent_id = '$result->id'"));
                    $req_by = 'Not Available';
                    $request_date = 'Not Available';
                    $request_amount = 'Not Available';
                    $paid_amount = $fthbnktr->paid_amnt ?? $paid_amount;
                    $payment_to = isset($fthbnktr->accnm) ? ($fthbnktr->accnm . '(' . ($fthbnktr->accntnum ?? '') . ')') : $payment_to;
                    // $organisation_id = $fthbnktr->org_nm ?? '';
                    $ReqstPrjnm = $prj_name = 'Not Available';
                    $ReqstSPrjnm = $sub_prj_name = 'Not Available';
                    $assignCreto = $payment_to;
                    $assignPonm = 'Not Available';
                    $AssignProject = 'Not Available';
                    $AssignSproject = 'Not Available';
                    $ordernumber = 'Not Available';
                    
                    break;
                
                case "Bill_Discounting":
                    $fthbldis = mysqli_fetch_object(mysqli_query($con, "SELECT frd.*, frd.id AS parent_id, bnk.* FROM fin_rxil_discounting frd LEFT JOIN fin_rxil_bankerupdate bnk ON frd.id = bnk.request_no WHERE frd.discount_req_no = '$clean_preqnum'"));
                    if ($fthbldis) {
                        $qry = mysqli_query($con, "SELECT SUM(total_amount) AS amount FROM fin_rxil_discounting_details WHERE discounting_id = {$fthbldis->parent_id}");
                        $amtres = mysqli_fetch_object($qry);
                        $request_amount = $amtres->amount ?? $request_amount;
                    }
                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.total_amount, d.inv_type as Invtype, d.inv_no as assignPonm, y.pname as AssignProject, z.spname AssignSproject, m.fullname as assignCreto FROM fin_payment_entry_rxil x LEFT JOIN fin_payment_entry_rxil_dtls d ON (d.payEntRxil_id=x.id) LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.subprj_id = z.id) LEFT JOIN mstr_emp m  ON (x.financer_id = m.id) WHERE x.payent_id = '{$result->id}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->total_amount ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        if($get_paid_amount->Invtype == 1) $assignPonm .= "<br>(Material Supplier)";
                        elseif($get_paid_amount->Invtype == 2) $assignPonm .= "<br>(Work Vendor)";
                        elseif($get_paid_amount->Invtype == 3) $assignPonm .= "<br>(Transporter)";
                        else $assignPonm .= "";
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }
                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthbldis->created_by ?? 0);
                    $request_date = !empty($fthbldis->created_on) ? date("d-m-Y", strtotime($fthbldis->created_on)) : 'Not Available';
                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthbldis->finacer_id ?? 0) ?: $payment_to;
                    // $organisation_id = $fthbldis->organ_id ?? '';
                    $ReqstPrjnm = $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthbldis->prj_id ?? 0);
                    $ReqstSPrjnm = $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthbldis->subprj_id ?? 0);
                    $ordernumber = 'Not Available';
                    
                    break;

                case "Bonus":
                    $fthbonus = mysqli_fetch_object(mysqli_query($con, "SELECT b_id, bonus_amount, org_id, created_by, created_on FROM hr_bonus_request WHERE req_no = '$clean_preqnum'"));
                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthbonus->created_by ?? 0);
                    $request_date = !empty($fthbonus->created_on) ? date("d-m-Y", strtotime($fthbonus->created_on)) : 'Not Available';
                    $request_amount = $fthbonus->bonus_amount ?? 'Not Available';
                    // $organisation_id = $fthbonus->org_id ?? 'Not Available';
                    $ReqstPrjnm = $prj_name = 'Not Available';
                    $ReqstSPrjnm = $sub_prj_name = 'Not Available';
                    $ordernumber = 'Not Available';
                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthbonus->b_id ?? 0);

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.totl_bonus_paid_amount, x.benif_acc as assignPonm, y.pname as AssignProject, z.spname AssignSproject, me.fullname as assignCreto FROM fin_payment_entry_bonus x LEFT JOIN prj_project y ON (x.prjId = y.id) LEFT JOIN prj_subproject z ON (x.subprjId = z.id) LEFT JOIN mstr_emp me ON (x.benif_acc = me.id) WHERE x.payent_id = '{$result->id}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->totl_bonus_paid_amount ?? $paid_amount;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                        $assignPonm = getemployeeid($con, $get_paid_amount->assignPonm ?? 0);
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                    }

                    break;
                
                case "Cheque":
                    $fthchq = mysqli_fetch_object(mysqli_query($con, "SELECT x.id as rqid, x.prjct, x.subprjct, p.pname, sp.spname, x.created_on, x.created_by, x.organisation, y.amount, y.prps_typ, y.party_other_nm, y.party_rl_nm, y.issuedate
                    FROM chq_rqentry x 
                    LEFT JOIN chqissueentry y ON x.id = y.reqno 
                    LEFT JOIN prj_project p ON (p.id = x.prjct) 
                    LEFT JOIN prj_subproject sp ON (sp.id = x.subprjct) 
                    WHERE x.chquniqnm= '{$clean_preqnum}'"));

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
                        $request_amount = $fthchq->amount ?? 'Not Available';
                        $assignCreto = $payment_to = $suplrnm ?? $payment_to;
                        // $organisation_id = $fthchq->organisation ?? 'Not Available';
                        $ReqstPrjnm = $fthchq->pname ?? "Not Available";
                        $ReqstSPrjnm = $fthchq->spname ?? "Not Available";
                    }

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_amnt, x.chqno as assignPonm, y.pname as AssignProject, z.spname AssignSproject FROM fin_payment_entry_chq x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.subprj_id = z.id)  WHERE x.payent_id = '$result->id'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_amnt ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        // $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }
                    
                    $ordernumber = 'Not Available';
                    break;

                case "Collection":
                    $fthcln = mysqli_fetch_object(mysqli_query($con, "SELECT y.companynm, p.pname, sp.spname 
                    FROM fin_payment_request_collection x 
                    LEFT JOIN fin_all_pay_request z ON (z.pay_request_id = x.payreq_id) 
                    LEFT JOIN fin_customers y ON x.client_nm = y.id 
                    LEFT JOIN prj_project p ON (p.id = z.project_id) 
                    LEFT JOIN prj_subproject sp ON (sp.id = z.sub_prj) 
                    
                    WHERE z.pr_num = '{$clean_preqnum}' AND z.request_for = '$trnscto'"));
                    // -- WHERE x.payreq_id = '$allreq->pay_request_id'"));

                    $request_date = $request_date_c;
                    // $organisation_id = $allreq->organisation_id ?? '';
                    $req_by = $req_by_user;
                    $request_amount = $req_amount;


                    // second collection fetch to get assignment info (if any)
                    $Col_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_col_amt, NULL as assignPonm, p.pname as AssignProject, sp.spname AssignSproject, y.prmcontnm as assignCreto FROM fin_payment_entry_collection x LEFT JOIN fin_customers y ON x.clientnm = y.id LEFT JOIN prj_project p ON (p.id = x.prj_id) LEFT JOIN prj_subproject sp ON (sp.id = x.subprj_id) WHERE x.payent_id = '{$result->id}'"));
                    if ($Col_paid_amount) {
                        // fixed: property name should be paid_col_amt (not paid_wd_amt)
                        $paid_amount = $Col_paid_amount->paid_col_amt ?? $paid_amount;
                        $assignPonm = $Col_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $Col_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $Col_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $Col_paid_amount->assignCreto ?? $assignCreto;
                    }

                    $ReqstPrjnm = $fthcln->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthcln->spname ?? $ReqstSPrjnm;
                    $payment_to = $fthcln->companynm ?? $payment_to;
                    $ordernumber = 'Not Available';
                    break;

                case "DD":
                    $fthdd = mysqli_fetch_object(mysqli_query($con, "SELECT dd.dd_no, dd.created_by, dd.created_on, dd.benfry_dd, dd.dd_amt, dd.orgns_dd,  fndd.* FROM fin_ddtls dd LEFT JOIN fin_payment_entry_dd fndd ON dd.id = fndd.ddno WHERE fndd.payent_id = '$result->id'"));

                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthdd->created_by ?? 0);
                    $request_date = !empty($fthdd->created_on) ? date("d-m-Y", strtotime($fthdd->created_on)) : 'Not Available';
                    $payment_to = $fthdd->benfry_dd ?? $payment_to;
                    $request_amount = $fthdd->dd_amt ?? $request_amount;
                    // $organisation_id = $fthdd->orgns_dd ?? '';
                    $ReqstPrjnm = $prj_name = 'Not Available';
                    $ReqstSPrjnm = $sub_prj_name = 'Not Available';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_amnt, y.pname as AssignProject, z.spname AssignSproject, NULL as assignCreto FROM fin_payment_entry_dd x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.sprj_id = z.id) WHERE x.payent_id = '{$result->id}'"));

                    $assignPonm = $fthdd->dd_no ?? $assignPonm;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_amnt ?? $paid_amount;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }

                    $ordernumber = 'Not Available';
                    break;

                case "Expense":
                    $fthexp = mysqli_fetch_object(mysqli_query($con, "SELECT x.req_by, x.req_time, x.total_amount, x.req_for, x.prj_org_id, x.id,  p.pname, sp.spname, m.fullname 
                    FROM `exp_payment_request` x 
                    LEFT JOIN prj_project p ON (x.project_id = p.id) 
                    LEFT JOIN prj_subproject sp ON (x.sub_project_id = sp.id) 
                    LEFT JOIN mstr_emp m ON (m.id = x.req_by) 
                    WHERE req_no = '$clean_preqnum'"));

                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->req_by ?? 0);
                    $request_date = !empty($fthexp->req_time) ? date("d-m-Y", strtotime($fthexp->req_time)) : 'Not Available';
                    $request_for = 'Expense';
                    $request_amount = $fthexp->total_amount ?? $request_amount;
                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthexp->req_for ?? 0);

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_exp_amt, x.exp_for_empcode as assignPonm, p.pname as AssignProject, sp.spname AssignSproject, m.fullname as assignCreto FROM fin_payment_entry_expense x LEFT JOIN prj_project p ON (p.id= x.prjct) LEFT JOIN prj_subproject sp ON (sp.id = x.sub_prjct) LEFT JOIN mstr_emp m ON (x.expns_for = m.id) WHERE payent_id = '{$result->id}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_exp_amt ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }
                    $ReqstPrjnm = $fthexp->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthexp->spname ?? $ReqstSPrjnm;
                    // $organisation_id = $fthexp->prj_org_id ?? '';

                    $ordernumber = 'Not Available';
                    $req_id = $fthexp->id ?? $req_id;
                    break;

                case "FD":
                    $fthfd = mysqli_fetch_object(mysqli_query($con, "SELECT fd.fd_no, fd.created_by, fd.fd_amt, fd.created_on, fd.fd_banknm, fd.accntno, fnfd.paid_amnt, fnfd.prj_name, fnfd.sprj_name, fnfd.fdno, fnfd.req_no FROM fin_fddtls fd LEFT JOIN fin_payment_entry_fd fnfd ON fd.id = fnfd.fdno WHERE fnfd.payent_id = '$result->id'"));

                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthfd->created_by ?? 0);
                    $request_date = !empty($fthfd->created_on) ? date("d-m-Y", strtotime($fthfd->created_on)) : 'Not Available';
                    $request_amount = $fthfd->fd_amt ?? $request_amount;
                    $payment_to = isset($fthfd->fd_banknm) ? ($fthfd->fd_banknm . '(' . ($fthfd->accntno ?? '') . ')') : 'Not Available';
                    // $organisation_id = $fthfd->orgnist ?? '';
                    $ReqstPrjnm = $prj_name = 'Not Available';
                    $ReqstSPrjnm = $sub_prj_name = 'Not Available';


                    $paid_amount = $fthfd->paid_amnt ?? $paid_amount;
                    $AssignProject =  getDtls($con, 'pname', 'prj_project', 'id', $fthfd->prj_name ?? 0);
                    $AssignSproject =  getDtls($con, 'spname', 'prj_subproject', 'id', $fthfd->sprj_name ?? 0);
                    $assignCreto = $payment_to ?? $assignCreto;
                    $assignPonm = $fthfd->fd_no ?? $assignPonm;
                    
                    $ordernumber = 'Not Available';
                    break;

                case "GST":
                    $gstqr = mysqli_query($con, "SELECT x.id, p.pname, sp.spname 
                    FROM fin_payment_request_gst x 
                    INNER JOIN fin_all_pay_request y ON y.pay_request_id = x.payreq_id 
                    LEFT JOIN prj_project p ON (p.id = y.project_id ) 
                    LEFT JOIN prj_subproject sp ON (sp.id = y.sub_prj) 
                    WHERE y.pr_num = '{$clean_preqnum}' AND y.request_for = '$trnscto'");
                    $fthgst = mysqli_fetch_object($gstqr);

                    $payment_to = 'Not Available';
                    $request_date = $request_date_c;
                    $req_by = $req_by_user;
                    $request_amount = $req_amount;
                    // $organisation_id = $fthgst->orgnstn ?? $allreq->organisation_id ?? '';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_gst_amt, x.gstnum as assignPonm, NULL as AssignProject, NULL AssignSproject, s.organisation as assignCreto FROM fin_payment_entry_gst x LEFT JOIN prj_organisation s ON (x.organisation = s.id) WHERE x.payent_id = '{$result->id}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_gst_amt ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                    }

                    $ReqstPrjnm = $fthgst->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthgst->spname ?? $ReqstSPrjnm;
                    $ordernumber = isset($allreq->order_num) ? $allreq->order_num : 'Not Available';
                    break;

                case "LC_Processing":
                    $fthlcprocess = mysqli_fetch_object(mysqli_query($con, "SELECT lcp.lc_no_id, lcp.lc_dt, lcp.lc_amnt, lcp.org_id, lcp.created_by, p.pname, sp.spname, su.supplier_name 
                    FROM fin_lc_discunt lcp
                    LEFT JOIN prj_project p ON (lcp.prj_id = p.id) 
                    LEFT JOIN prj_subproject sp ON (lcp.subprj_id = sp.id) 
                    LEFT JOIN prj_supplier su ON lcp.suplr_id = su.id 
                    WHERE lcp.lcd_uniqueId = '$clean_preqnum'"));

                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthlcprocess->created_by ?? 0);
                    $request_date = !empty($fthlcprocess->lc_dt) ? date("d-m-Y", strtotime($fthlcprocess->lc_dt)) : 'Not Available';
                    $payment_to = $fthlcprocess->supplier_name ?? $payment_to;
                    $request_amount = $fthlcprocess->lc_amnt ?? $request_amount;
                    // $organisation_id = $fthlcprocess->org_id ?? '';
                    $ReqstPrjnm = $fthlcprocess->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthlcprocess->spname ?? $ReqstSPrjnm;


                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.transc_amt, fnlc.lcnum as assignPonm, fnlc.id as assignPonmId, y.pname as AssignProject, z.spname AssignSproject FROM fin_payment_entry_lc x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.subprj_id = z.id) LEFT JOIN fin_lce fnlc ON x.lc_id = fnlc.id WHERE x.payent_id = '{$result->id}'"));

                    // $getbankdetails = mysqli_fetch_object(mysqli_query($con, "SELECT "));
                   
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->transc_amt ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;

                        $bankaccRes = mysqli_fetch_object(mysqli_query($con, "SELECT bnk.bnkname as assignCreto FROM fin_lcasgn x LEFT JOIN fin_bank bnk ON x.bnkid = bnk.id WHERE x.lcnumid = '{$get_paid_amount->assignPonmId}'"));
                        $assignCreto = $bankaccRes->assignCreto ?? $assignCreto;
                        
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Loan Advance":
                    $fthloadv = mysqli_fetch_object(mysqli_query($con, "SELECT la.created_on, la.l_amount, la.org_id, la.fullname_id, p.pname, sp.spname 
                    FROM hr_advanceloan_request la
                    LEFT JOIN prj_project p ON (la.prj_id = p.id) 
                    LEFT JOIN prj_subproject sp ON (la.subprj_id = sp.id) 
                    WHERE la.req_id = '$clean_preqnum'"));

                    $req_by = 'Not Available';
                    $request_date = !empty($fthloadv->created_on) ? date("d-m-Y", strtotime($fthloadv->created_on)) : 'Not Available';
                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthloadv->fullname_id ?? 0);
                    $request_amount = $fthloadv->l_amount ?? $request_amount;
                    // $organisation_id = $fthloadv->org_id ?? '';
                    $ReqstPrjnm = $fthloadv->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthloadv->spname ?? $ReqstSPrjnm;


                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(l_amount + other_charge_amt) AS tot_amt, fullname_id FROM fin_payment_entry_loan_adv WHERE payent_id = '{$result->id}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                        $assignPonm = getemployeeid($con, $get_paid_amount->fullname_id ?? 0);
                        $AssignProject = 'Not Available';
                        $AssignSproject = 'Not Available';
                        $assignCreto = getDtls($con, 'fullname', 'mstr_emp', 'id', $get_paid_amount->fullname_id) ?? $assignCreto;
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Loan Assignment":
                    $fthloanassn = mysqli_fetch_object(mysqli_query($con, "SELECT x.loanamnt, x.createdon, x.orgid, x.loan_accntno FROM fin_loan_master x WHERE x.reffno = '$clean_preqnum'"));

                    $req_by = 'Not Available';
                    $request_date = !empty($fthloanassn->createdon) ? date("d-m-Y", strtotime($fthloanassn->createdon)) : 'Not Available';
                    $payment_to = $fthloanassn->loan_accntno ?? 'Not Available';
                    // $organisation_id = $fthloanassn->orgid ?? '';
                    $request_amount = $fthloanassn->loanamnt ?? ''; // original didn't set clear field; keep blank
                    $ReqstPrjnm = $prj_name = 'Not Available';
                    $ReqstSPrjnm = $sub_prj_name = 'Not Available';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT tot_amt, acc_no FROM fin_payment_entry_term_loan_oth WHERE payent_id = '{$result->id}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                        $assignPonm = 'Not Available';
                        $AssignProject = 'Not Available';
                        $AssignSproject = 'Not Available';
                        $assignCreto = 'Not Available';
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Operator":
                    // fixed SQL parentheses error and query
                    $oprqr = mysqli_query($con, "SELECT x.rqst_date, x.rqst_by, x.rqst_amount, y.operatorname, y.orgid, p.pname, sp.spname 
                    FROM prj_optr_payrqst x  
                    LEFT JOIN prj_optr_master y ON x.operatorid = y.operatorid 
                    LEFT JOIN prj_project p ON (p.id = x.projectid) 
                    LEFT JOIN prj_subproject sp ON (sp.id = x.subprojectid) 
                    WHERE x.rqstno = '{$clean_preqnum}'");
                    $fthoprqr = mysqli_fetch_object($oprqr);

                    $payment_to = $fthoprqr->operatorname ?? $payment_to;
                    $request_date = !empty($fthoprqr->rqst_date) ? date("d-m-Y", strtotime($fthoprqr->rqst_date)) : 'Not Available';
                    // $organisation_id = $fthoprqr->orgid ?? '';
                    $req_by = $fthoprqr->rqst_by ?? 'Not Available';
                    $request_amount = $fthoprqr->rqst_amount ?? '';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.amountpaid, CONCAT('OPTR', x.operatorid) AS assignPonm, y.pname as AssignProject, z.spname AssignSproject, s.operatorname as assignCreto 
                    FROM fin_payment_entry_operator x  
                    LEFT JOIN prj_optr_master s ON (x.operatorid = s.id) 
                    LEFT JOIN prj_project y ON (x.project_id = y.id) 
                    LEFT JOIN prj_subproject z ON (x.sub_project_id = z.id) 
                    WHERE x.fin_pay_entry_id = '{$result->id}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->amountpaid ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }

                    $ReqstPrjnm = $fthoprqr->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthoprqr->spname ?? $ReqstPrjnm;

                    $ordernumber = isset($fthoprqr->order_num) ? $fthoprqr->order_num : 'Not Available';
                    break;

                case "Others":
                    $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.*, z.pname, sp.spname, y.subtypenm 
                    FROM fin_payment_request_others x 
                    LEFT JOIN fin_grouping_subtype y ON x.othrhead = y.id 
                    LEFT JOIN prj_project z ON x.prjid = z.id 
                    LEFT JOIN prj_subproject sp ON (sp.id = x.subprj_id) 
                    WHERE x.oreqnum = '$clean_preqnum'"));
                    $subtypenm_res = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id = '{$fthothr->othrhead}'"));
                    $trnscto = $subtypenm_res->subtypenm ?? $trnscto;
                    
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
                    // $organisation_id = $allreq->organisation_id ?? '';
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

                    $ReqstPrjnm = $fthothr->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthothr->spname ?? $ReqstSPrjnm;
                    $ordernumber = 'Not Available';
                    break;

                case "Patty_Cash":
                    $fthpattyCash = mysqli_fetch_object(mysqli_query($con, "SELECT x.employee_code, x.org_id, x.req_amount, x.created_by, x.created_on, p.pname, sp.spname
                    FROM `fin_patty_cash_request` x 
                    LEFT JOIN prj_project p ON (x.prj_id = p.id) 
                    LEFT JOIN prj_subproject sp ON (x.subprj_id = sp.id) 
                    WHERE x.unique_id = '$clean_preqnum'"));

                    $req_by = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthpattyCash->created_by ?? 0);
                    $request_date = !empty($fthpattyCash->created_on) ? date("d-m-Y", strtotime($fthpattyCash->created_on)) : 'Not Available';
                    $request_amount = $fthpattyCash->req_amount ?? $request_amount;
                    $payment_to = 'Not Available';
                    // $organisation_id = $fthpattyCash->org_id ?? '';
                    $ReqstPrjnm = $fthpattyCash->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthpattyCash->spname ?? $ReqstSPrjnm;

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.total_requested_amount, x.payment_creditor as assignPonm, y.pname as AssignProject, z.spname AssignSproject, me.fullname as assignCreto FROM fin_payment_entry_patty_cash x LEFT JOIN prj_project y ON (x.prj_id = y.id) LEFT JOIN prj_subproject z ON (x.subprj_id = z.id) LEFT JOIN mstr_emp me ON (x.payment_creditor = me.id) WHERE x.parent_id = '{$result->id}'"));

                    
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->total_requested_amount ?? $paid_amount;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                        $assignPonm = getemployeeid($con, $get_paid_amount->assignPonm ?? 0);
                    }
                    $ordernumber = 'Not Available';
                    break;
                    
                case "Rent":
                    $rentqr = mysqli_query($con, "SELECT fall.project_id, fall.sub_prj, fall.organisation_id, y.companynm, z.pname, sp.spname 
                    FROM fin_payment_request_rent_details x 
                    INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.payreq_id 
                    LEFT JOIN prj_creditor y ON x.client = y.id 
                    LEFT JOIN prj_project z ON x.p_id = z.id 
                    LEFT JOIN prj_subproject sp ON (sp.id = fall.sub_prj) 
                    WHERE x.rnt_rqst_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                    $fthrnt = mysqli_fetch_object($rentqr);

                    $payment_to = $fthrnt->companynm ?? $payment_to;
                    $request_date = $request_date_c;
                    // $organisation_id = $fthrnt->organisation_id ?? '';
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

                    $ReqstPrjnm = $fthrnt->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthrnt->spname ?? $ReqstSPrjnm;
                    $ordernumber = 'Not Available';
                    break;
                
                case "Direct_Customer":
                    $fthdir_cust = mysqli_fetch_object(mysqli_query($con, "SELECT x.crd_amnt , z.pname as AssignProject, sp.spname AssignSproject, dc.pri_cnt_name as assignCreto FROM fin_payment_entry_dir_cstmr x LEFT JOIN prj_project z ON x.prjct = z.id LEFT JOIN prj_subproject sp ON (sp.id = x.sub_prjct) LEFT JOIN tbl_dc_customer dc ON (dc.id = x.expns_for) WHERE x.payent_id = '$result->id'"));
                    
                    $req_by = 'Not Available';
                    $request_date = 'Not Available';
                    $payment_to = 'Not Available';
                    $request_amount = 'Not Available';
                    
                    $paid_amount = !empty($fthdir_cust->crd_amnt) ? $fthdir_cust->crd_amnt : 'Not Available';
                    $assignCreto = !empty($fthdir_cust->assignCreto) ? $fthdir_cust->assignCreto : 'Not Available';
                    $AssignProject = !empty($fthdir_cust->AssignProject) ? $fthdir_cust->AssignProject : 'Not Available';
                    $AssignSproject = !empty($fthdir_cust->AssignSproject) ? $fthdir_cust->AssignSproject : 'Not Available';
                    $assignPonm = 'Not Available';
                    $ordernumber = 'Not Available';
                    break;

                case "Salary Advance":
                    $fthsaladv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_sal_adv WHERE payent_id = '$result->id'"));
                    $req_by = 'Not Available';
                    $request_date = 'Not Available';
                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthsaladv->fullname_id ?? 0);
                    $request_for = 'Salary Advance';
                    $request_amount = $fthsaladv->loan_amount ?? $request_amount;
                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(x.amount_paid + x.other_charge_amt) AS tot_amt, m.fullname AS assignCreto FROM fin_payment_entry_sal_adv x LEFT JOIN mstr_emp m ON (x.fullname_id = m.id) WHERE payent_id = '{$result->id}'"));
                    $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                    // $organisation_id = $fthsaladv->org_id ?? '';
                    $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    $ordernumber = 'Not Available';
                    $assignPonm = getemployeeid($con, $get_paid_amount->assignCreto ?? 0);
                    break;

                case "Salary Processing":
                case "HR":
                    $fthsalpro = mysqli_fetch_object(mysqli_query($con, "SELECT hsr.net_pay, hsr.prj_id, hsr.subprj_id, hsr.org_nm, hsr.emp_id, hsp.created_on  FROM hr_employee_salary_report hsr RIGHT JOIN hr_employee_salary_processing hsp ON hsp.id = hsr.unique_id WHERE hsr.req_id = '$clean_preqnum'"));

                    $req_by = 'Not Available';
                    if ($fthsalpro) {
                        $request_date = !empty($fthsalpro->created_on) ? date("d-m-Y", strtotime($fthsalpro->created_on)) : 'Not Available';

                        $request_amount = $fthsalpro->net_pay ?? $request_amount;
                        $ReqstPrjnm = $prj_name = getDtls($con, 'pname', 'prj_project', 'id', $fthsalpro->prj_id ?? '') ?? 'Not Available';
                        $ReqstSPrjnm = $sub_prj_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthsalpro->subprj_id ?? '') ?? 'Not Available';
                        $payment_to = getDtls($con, 'fullname', 'mstr_emp', 'id', $fthsalpro->emp_id ?? 0) ?: $payment_to;
                    }
                    else {

                        // No record found
                        $request_date = 'Not Available';
                        $request_amount = $request_amount;
                        $ReqstPrjnm = 'Not Available';
                        $ReqstSPrjnm = 'Not Available';
                    }
                    // $organisation_id = $fthsalpro->org_nm ?? '';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.sp_amount, x.month AS assignPonm, me.fullname AS assignCreto, y.pname AS AssignProject, z.spname AS AssignSproject FROM fin_payment_entry_sal_pro x LEFT JOIN mstr_emp me ON x.benif_acc = me.id LEFT JOIN prj_project y ON (x.project_id = y.id) LEFT JOIN prj_subproject z ON (x.sub_projectid = z.id)  WHERE x.payent_id = '{$result->id}'"));
                    if ($get_paid_amount) $paid_amount = $get_paid_amount->sp_amount ?? $paid_amount;
                    $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    $AssignProject = $get_paid_amount->AssignProject ?? $ReqstPrjnm;
                    $AssignSproject = $get_paid_amount->AssignSproject ?? $ReqstSPrjnm;
                    $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                    $ordernumber = 'Not Available';
                    
                    break;

                case "Supplier":
                    //Request Details Query
                    $splrqr = mysqli_query($con, "SELECT x.id, x.po_num, fall.organisation_id, y.supplier_name, z.pname as ReqstPrjnm, zz.spname as ReqstSPrjnm, fall.order_num 
                    FROM fin_payment_request_supplier x 
                    INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.payreq_id 
                    LEFT JOIN prj_supplier y ON x.splrnm = y.id 
                    LEFT JOIN prj_project z ON (x.prjctnm = z.id) 
                    LEFT JOIN prj_subproject zz ON (x.sprjctnm = zz.id) 
                    WHERE fall.pr_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");
                    $fthsplr = mysqli_fetch_object($splrqr);

                    // Assignment Details Query
                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_amount, x.subprj_nm, x.subprjid, x.ponum as assignPonm, y.pname as AssignProject, z.spname AS AssignSproject, s.supplier_name as assignCreto 
                    FROM fin_payment_entry_supplier x 
                    LEFT JOIN prj_project y ON (x.prj_name = y.id) 
                    LEFT JOIN prj_subproject z ON (x.subprjid = z.id) 
                    LEFT JOIN prj_supplier s ON (x.suplrnm = s.id) 
                    WHERE x.payent_id = '{$result->id}'"));

                    if ($get_paid_amount) {
                        $paid_amount   = $get_paid_amount->paid_amount ?? $paid_amount;
                        $assignPonm    = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $assignCreto   = $get_paid_amount->assignCreto ?? $assignCreto;

                        $AssignSproject = !empty($get_paid_amount->subprjid)
                            ? ($get_paid_amount->AssignSproject ?? '')
                            : ($get_paid_amount->subprj_nm ?? '');
                        $AssignSproject = $AssignSproject ?: 'Not available';
                    }

                    $request_date = $request_date_c;
                    $payment_to = $fthsplr->supplier_name ?? $payment_to;
                    // $organisation_id = (isset($fthsplr->organisation_id) && $fthsplr->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthsplr->po_num) : ($fthsplr->organisation_id ?? $allreq->organisation_id ?? '');
                    $ReqstPrjnm = $fthsplr->ReqstPrjnm ?? $prjname;
                    $ReqstSPrjnm = $fthsplr->ReqstSPrjnm ?? $sbprname;
                    $req_by = $req_by_user;
                    $request_amount = $req_amount;

                    $ordernumber = isset($fthsplr->po_num) ? "PO Num : {$fthsplr->po_num}<br>PR Num : {$fthsplr->order_num}" : 'Not Available';
                    break;

                case "Transporter":
                    $fthtrns = mysqli_fetch_object(mysqli_query($con, "SELECT z.trnsprtnm, z.po_no, y.order_num,  p.pname as ReqstPrjnm, sp.spname as ReqstSPrjnm 
                    FROM fin_payment_request_transporter z 
                    LEFT JOIN fin_all_pay_request y ON (z.payreq_id = y.pay_request_id) 
                    LEFT JOIN prj_project p ON (p.id = y.project_id) 
                    LEFT JOIN prj_subproject sp ON (sp.id = y.sub_prj) 
                    WHERE y.pr_num = '{$clean_preqnum}' AND y.request_for = '$trnscto'"));


                    $payment_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm ?? 0) ?: $payment_to;
                    // $organisation_id = (isset($allreq->organisation_id) && $allreq->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthtrns->po_no ?? 0) : ($allreq->organisation_id ?? '');
                    $request_date = $request_date_c;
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

                    $ReqstPrjnm = $fthtrns->ReqstPrjnm ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthtrns->ReqstSPrjnm ?? $ReqstSPrjnm;
                    $ordernumber = !empty($fthtrns->order_num) ? "PO Num : {$fthtrns->order_num}" : 'Not Available';
                    break;

                case "Vendor":
                    //Request Details Query
                    $vnqr = mysqli_query($con, "SELECT x.id, fall.organisation_id, z.vendor_name, a.pname, b.spname 
                    FROM fin_payment_request_vendor x 
                    INNER JOIN fin_all_pay_request fall ON fall.pay_request_id = x.payreq_id
                    LEFT JOIN prj_vendor z ON x.vendornm = z.id 
                    LEFT JOIN prj_project a ON x.prjnm = a.id
                    LEFT JOIN prj_subproject b ON fall.sub_prj = b.id 
                    WHERE fall.pr_num = '{$clean_preqnum}' AND fall.request_for = '$trnscto'");

                    $fthvndrs = mysqli_fetch_object($vnqr);

                    // Assignment Details Query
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

                    $ReqstPrjnm = $fthvndrs->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthvndrs->spname ?? $ReqstSPrjnm;
                    $request_date = $request_date_c;
                    $payment_to = $fthvndrs->vendor_name ?? $payment_to;
                    // $organisation_id = $allreq->organisation_id ?? '';
                    $req_by = $req_by_user;
                    $request_amount = $req_amount;
                    $ordernumber = isset($allreq->order_num) ? "JO Num : {$allreq->order_num}" : 'Not Available';
                    break;

                case "Withdraw":
                    $WithdrawQuery = mysqli_query($con, "SELECT x.drwrnm, p.pname, sp.spname 
                    FROM fin_payment_request_withdraw x 
                    INNER JOIN fin_all_pay_request y ON y.pay_request_id = x.payreq_id 
                    LEFT JOIN prj_project p ON (p.id = y.project_id ) 
                    LEFT JOIN prj_subproject sp ON (sp.id = y.sub_prj) 
                    WHERE y.pr_num = '{$clean_preqnum}' 
                    AND y.request_for = '$trnscto'");
                    $fthwithDrw = mysqli_fetch_object($WithdrawQuery);

                    $request_date = $request_date_c;
                    // $organisation_id = $allreq->organisation_id ?? '';
                    $req_by = $req_by_user;
                    $request_amount = $req_amount;

                    $with_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_wd_amt, NULL as assignPonm, NULL as AssignProject, NULL AssignSproject, x.wdrawer_nm as assignCreto FROM fin_payment_entry_owner_withdraw x LEFT JOIN fin_customers y ON x.wdrawer_nm = y.id WHERE x.payent_id = '{$result->id}'"));

                    if ($with_paid_amount) {
                        $paid_amount = $with_paid_amount->paid_wd_amt ?? $paid_amount;
                        $assignPonm = $with_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $with_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $with_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $with_paid_amount->assignCreto ?? $assignCreto;
                    }

                    $ReqstPrjnm = $fthwithDrw->pname ?? $ReqstPrjnm;
                    $ReqstSPrjnm = $fthwithDrw->spname ?? $ReqstSPrjnm;
                    $payment_to = $fthwithDrw->drwrnm ?? $payment_to;
                    $ordernumber = isset($allreq->order_num) ? $allreq->order_num : 'Not Available';
                    break;
                case "Charges":
                    $fthsaladv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_payment_entry_charges WHERE payent_id = '$result->id'"));
                    $req_by = 'Not Available';
                    $request_date = 'Not Available';
                    $payment_to = 'Not Available';
                    $subtype_id = $fthsaladv->subtype_id ?? '';
                    $subtypenm_res = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id = '{$subtype_id}'"));
                    $trnscto = $subtypenm_res->subtypenm ?? $trnscto;

                    // $request_amount = $fthsaladv->loan_amount ?? $request_amount;

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT  x.orderno as assignPonm, y.pname as AssignProject, z.spname AssignSproject, CONCAT(x.bank_name, ' - ' ,x.bankacc_no)  as assignCreto 
                    FROM fin_payment_entry_charges x 
                    LEFT JOIN prj_project y ON (x.prjId = y.id) 
                    LEFT JOIN prj_subproject z ON (x.subprjId = z.id) 
                    WHERE x.payent_id = '{$result->id}'"));

                    if ($get_paid_amount) {
                        // $paid_amount = $get_paid_amount->paid_amnt ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }
                    // $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                    $ordernumber = 'Not Available';
                    break;
                case "FNF":
                    $fnfrequest = mysqli_fetch_object(mysqli_query($con, "SELECT
                            fnf.fnf_unique_id AS request_no,
                            fnf.created_on AS request_date,
                            'FNF' AS request_for,
                            fnf.project_id AS prj_id,
                            fnf.subproject_id AS subprj_id,
                            fnf.organization_id AS org_id,
                            fnf.id AS pay_request_id,
                            me.fullname AS payreqby_id,
                            fnf.final_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_fnf_settlements fnf 
                        LEFT JOIN mstr_emp me
                                            ON me.id = fnf.emp_id
                        WHERE settlement_unique_id = '$clean_preqnum'"));
                    
                    $req_by = $fnfrequest->payreqby_id ?? 'Not Available';
                    $request_date = $fnfrequest->request_date ? date("d-m-Y", strtotime($fnfrequest->request_date)) : 'Not Available';
                    $payment_to = 'Not Available';

                    $request_amount = $fnfrequest->req_amount ?? $request_amount;
                    $ReqstPrjnm = $fnfrequest->prj_id ? getDtls($con, 'pname', 'prj_project', 'id', $fnfrequest->prj_id) : $ReqstPrjnm;
                    $ReqstSPrjnm = $fnfrequest->subprj_id ? getDtls($con, 'spname', 'prj_subproject', 'id', $fnfrequest->subprj_id) : $ReqstSPrjnm;

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT
                                    me.fullname as assignCreto,
                                    NULL AS assignPonm,
                                    y.pname as AssignProject, 
                                    z.spname as AssignSproject
                                FROM fin_payment_entry_fnf fnf
                                LEFT JOIN mstr_emp me
                                            ON me.id = fnf.emp_id
                                LEFT JOIN prj_project y ON (fnf.prj_id = y.id) 
                                LEFT JOIN prj_subproject z ON (fnf.subprj_id = z.id) 
                                WHERE fnf.parent_id = '{$result->id}'
                                LIMIT 1"));

                    if ($get_paid_amount) {
                        // $paid_amount = $get_paid_amount->paid_amnt ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $AssignProject = $get_paid_amount->AssignProject ?? $AssignProject;
                        $AssignSproject = $get_paid_amount->AssignSproject ?? $AssignSproject;
                        $assignCreto = $get_paid_amount->assignCreto ?? $assignCreto;
                    }
                    // $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                    $ordernumber = 'Not Available';
                    break;

                
                default:
                    // keep defaults if unknown type
                    break;
            }
            $org_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id ?? 0);




            if (isset($result->pay_approval_stat) && $result->pay_approval_stat == '2') {
                $f_app_date = (!empty($result->sec_apprv_date) &&  ($result->sec_apprv_date != '0000-00-00 00:00:00')) ? date($SiteDateFrmt, strtotime($result->sec_apprv_date)) : 'Not Available';
            } else {
                $f_app_date = 'Not Approved Yet';
            }

            $pmt_no = isset($result->pmt_no) ? $result->pmt_no : '';
            $payment_mode = isset($result->payment_mode) ? $result->payment_mode : '';
            if (strtoupper($payment_mode) == 'OFFLINE') {
                $IBLRefNo = isset($result->reference) ? $result->reference : 'Not Available';
                if ($result->dscrptn) {
                    $IBLRefNo .= " / (" . $result->dscrptn . ")";
                }
            } elseif (strtoupper($payment_mode) == 'ONLINE') {
                $IBLRefNo = getDtls($con, 'IBLRefNo', 'fin_online_payment_details', 'customer_refnum', $pmt_no) ?: 'Not Available';
            }

            fputcsv($output, array(
                $i,                          // Sl. No
                $IBLRefNo,                   // UTR Number
                $result->pmt_no,             // PMT Number
                $account_num,                // Account Number
                // $result->reference,          // Payment Referance
                $result->payment_mode,       // Payment Mode
                $trnscto,                // Payment For
                $result->ReqAssignNum,       // Assign Request Numebr (The raw variable, ignoring the HTML fallback)
                $org_name,                   // Organiation Name
                $assignCreto,                // Assign Credit To
                $AssignProject,              // Assign Project
                $AssignSproject,             // Assign Sub-Project
                $assignPonm,                 // Assign Order Number
                $transac_amt,                // Assign Amount
                $transac_type,               // Transction Type
                $result->transac_dt,         // Transction Date (The raw date variable)
                $req_by,                     // Payment Reqeust By
                $request_date,               // Request Dt.
                $f_app_date,                 // Final Approval Date
                $request_amount,             // Request Amount
                $payment_to,                 // Request For
                $ordernumber,                // Request Order No.
                $ReqstPrjnm,                 // Request Project.
                $ReqstSPrjnm
            ));


            $i++;
        }
    }
}


fclose($output);
