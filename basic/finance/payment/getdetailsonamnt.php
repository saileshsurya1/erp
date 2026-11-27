<?php
include("../../config.php");
include('../../approvalmatrixfunction.php');
include "../dbFunctions.php";
// include('../payfunction.php');
include_once("../mpdf/mpdf.php");
//======================================================================================
# Module Name: Finance Add payment Module
# Page Name: ALL paymnet request. By Sreedhar Panigrahi
# About Page: This page is used for add payment request Work vandor update related works
# Creation By: Sreedhar Panigrahi
# Creation Date: 08-11-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 08-11-2023 
# Database Tables: 
//======================================================================================
$db = new Dbfunctions($con);

$empid = $_SESSION['ERP_SESS_ID'];
$action = $_POST['action'];
$j_o_no = $_POST['j_o_no'];
$p_no = $_POST['p_no'];
$vnd_id = $_POST['vnd_id'];
setlocale(LC_NUMERIC, 'en_IN');
// error_reporting(E_ALL); 
// ini_set('display_errors', 1);
if ($action =='getProject&value') { 
	$vndrid = mysqli_real_escape_string($con, $_POST['vendornm']);
	$vndrqr = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE `vndr_id`='$vndrid' AND status ='1' AND `credit_type`= 'Overalllimt' ");
	if (mysqli_num_rows($vndrqr) > 0) {
		$currentDate = date('Y-m-d');
		$selectedRecord = null;
		while ($fthcrlim = mysqli_fetch_object($vndrqr)) {
			$fromDate = $fthcrlim->fromdt;
			$expiryDate = $fthcrlim->todt_Expdt;
			if ($currentDate < $fromDate) {
				$selectedRecord = $fthcrlim;
				break;
			} elseif ($currentDate >= $fromDate && $currentDate <= $expiryDate) {
				if ($selectedRecord === null || $fromDate > $selectedRecord->fromdt) {
					$selectedRecord = $fthcrlim;
				}
			}
		}
		if ($selectedRecord !== null) {
			$crlim = $selectedRecord->vendor_amount;
			$crlimid = $selectedRecord->id;
			// $crlim = formatIndianCurrency($crlim);
			$crlim = number_format($crlim, 2, ".", "");
		} else {
			$crlim ='0.0';
			$crlimid=0;
		}
	} else {
		$crlim= "0.00";
		$crlimid = 0;
	}// Sreedhar modified above new code as per the new requirements for work update ends hear 

	$prjqr = mysqli_query($con, "SELECT y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`vendor`='$vndrid' GROUP BY y.id");
	if (mysqli_num_rows($prjqr) > 0) {
		$prjlist = "<option value=''>--- Pick A Project ---</option>";
		while ($fthprj = mysqli_fetch_object($prjqr)) {
			$prjlist .= "<option value='" . $fthprj->pid . "'>" . $fthprj->pname . "</option>";
		}
	} else {
		$prjlist = "<option value=''>No Project Found</option>";
	}
    
	$final_data = ['crdtlmt' => $crlim, 'crdtlmtid' => $crlimid, 'prjnames' => $prjlist];
	echo json_encode($final_data);
} else if ($action  == "totalamtreqVendorBasis") {
    $vnd_id = $_POST['vnd_id'];

    $variablesVndFiltr = [
        'ReqApvAmountOth' => 0,
        'ReqPendingAmountOth' => 0,
        'ReqApvAmountV' => 0,
        'ReqPendingAmountV' => 0,

        'AssignApvAmountOth' => 0,
        'AssignPendingAmountOth' => 0,
        'AssignApvAmountVendor' => 0,
        'AssignPendingAmountVendor' => 0,

        'ReqApvAmountAdj'=> 0,  // Adjustment Approve
        'ReqPendingAmountAdj'=> 0, // Adjustment Pending

        'ReqApvAmountJrnlExp'=> 0,  // Journal Expense Approve
        'ReqPendingAmountJrnlExp'=> 0, // JOurnal Expense Pending

        'TotPendingPayReq' => 0,
        'TotApprovePayReq' => 0, 
        'TotApprovePayAssign' => 0,
        'TotPendingPayAssign' => 0,
        'TotPending4BankImport' => 0,  //Banking import Not Done(Pending)
        'TotInprocss4Vendor' => 0,  //Total Inprocess Amount Vendor Wise


        'debitCrdit' => 0,
        'debitCreditFrmted' => 0,
    ];

    // Payment Request Part  == Other && Vendor 
    $sqOthReq = mysqli_query($con, "SELECT SUM(CASE WHEN x.payreq_status = '1' THEN x.payreq_amt ELSE 0 END) AS ReqApvAmountOth,  SUM(CASE WHEN x.payreq_status NOT IN ('1', '6') THEN x.payreq_amt ELSE 0 END) AS ReqPendingAmountOth   FROM `fin_all_pay_request` x   INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id   WHERE x.payreq_dt > '2024-01-01' AND x.request_for LIKE 'Others' AND y.`othrhead` = 2 AND y.prtclr='$vnd_id' GROUP BY y.prtclr ");    // # Pending & Approved (Payment Request ) type == Other (Work Vendor)
    if ($sqOthReq) {
        $res = mysqli_fetch_object($sqOthReq);
        $variablesVndFiltr['ReqApvAmountOth'] = $res->ReqApvAmountOth ?: '0.0';
        $variablesVndFiltr['ReqPendingAmountOth'] = $res->ReqPendingAmountOth ?: '0.0';
    }

    $sqVendReq = mysqli_query($con, " SELECT SUM(CASE WHEN x.payreq_status = '1' THEN x.payreq_amt ELSE 0 END) AS ReqApvAmountVend, SUM(CASE WHEN x.payreq_status NOT IN ('1','6') THEN x.payreq_amt ELSE 0 END) AS ReqPendingAmountVend FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id WHERE x.payreq_dt > '2024-01-01' AND  x.request_for LIKE 'Vendor' AND y.vendornm = '$vnd_id' GROUP BY y.vendornm "); // # Pending & Approved (Payment Request ) type == Vendor 
    if ($sqVendReq) {
        $res = mysqli_fetch_object($sqVendReq);
        $variablesVndFiltr['ReqApvAmountV'] = $res->ReqApvAmountVend ?: '0.0';
        $variablesVndFiltr['ReqPendingAmountV'] = $res->ReqPendingAmountVend ?: '0.0';
    }

    // Payment Assignment Part  = Other && Vendor
    $sqOthAssignEnt = mysqli_query($con, " SELECT  x.id AS EntOthId,  x.othrhd AS WorkVend, x.particlr AS VendId,  x.paid_othr_amt AS PaidAmnt,  y.id AS finEntId,  y.trnscto, y.trnsc_type, y.pay_approval_stat,  y.preqnum AS PayRequestNum,  x.pay_rqst_id AS PayRequestId,  r.transac_dt AS BankTranscDate FROM fin_payment_entry_others x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN  fin_banking_imports r ON y.bnkimprt_id = r.id WHERE  x.othrhd = '2'  AND x.particlr = '$vnd_id' AND y.trnsc_type = 'Debit'  AND y.trnscto = 'Others'  AND y.pay_approval_stat NOT IN ('3', '6')  AND r.transac_dt > '2024-01-01' ");  // # Pending & Approved (Paymetn Assign) type == Other (Work Vendor)

    if ($sqOthAssignEnt) {
        while ($res = mysqli_fetch_object($sqOthAssignEnt)) {
            $PaidAmnt = $res->PaidAmnt;
            $PayRequestNum = $res->PayRequestNum;
            $PayRequestId = $res->PayRequestId;
            $AssignStatus = $res->pay_approval_stat;

            if (!empty($PayRequestNum) || !empty($PayRequestId)) {
                $sqlCheck = " SELECT payreq_dt FROM fin_all_pay_request  WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum' ";
                $sqlCheckResult = mysqli_query($con, $sqlCheck);

                if ($sqlCheckResult) {
                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                        $payreq_dt = $resCheck->payreq_dt;
                        if ($payreq_dt > '2024-01-01') {
                            if ($AssignStatus == '2') {
                                $variablesVndFiltr['AssignApvAmountOth'] += $PaidAmnt;
                            } else {
                                $variablesVndFiltr['AssignPendingAmountOth'] += $PaidAmnt;
                            }
                        }
                    }
                } 
            }
        }
    }

    $sqVendAssignEnt = mysqli_query($con, " SELECT x.id AS EntVnId, x.vndrnm AS VendId,x.jobodr_num AS JoId, x.paid_amnt AS PaidAmnt, y.id AS finEntId, y.trnscto,y.trnsc_type,y.pay_approval_stat,y.preqnum AS PayRequestNum, x.pay_rqst_id AS PayRequestId, r.transac_dt AS BankTranscDate FROM `fin_payment_entry_vendor`x INNER JOIN `fin_payment_entry` y ON (y.id = x.payent_id) INNER JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) WHERE x.vndrnm = '$vnd_id' AND y.trnsc_type='Debit' AND y.trnscto='Vendor' AND y.pay_approval_stat NOT IN ('3', '6') AND r.transac_dt > '2024-01-01'  ");  // # Pending & Approved (Payment Assign) type = Vendor

    if ($sqVendAssignEnt) {
        while ($res = mysqli_fetch_object($sqVendAssignEnt)) {
            $PaidAmnt = $res->PaidAmnt;
            $PayRequestNum = $res->PayRequestNum;
            $PayRequestId = $res->PayRequestId;
            $AssignStatus = $res->pay_approval_stat;

            if (!empty($PayRequestNum) || !empty($PayRequestId)) {
                $sqlCheck = " SELECT payreq_dt FROM fin_all_pay_request  WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum' ";
                $sqlCheckResult = mysqli_query($con, $sqlCheck);

                if ($sqlCheckResult) {
                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                        $payreq_dt = $resCheck->payreq_dt;
                        if ($payreq_dt > '2024-01-01') {
                            if ($AssignStatus == '2') {
                                $variablesVndFiltr['AssignApvAmountVendor'] += $PaidAmnt;
                            } else {
                                $variablesVndFiltr['AssignPendingAmountVendor'] += $PaidAmnt;
                            }
                        }
                    }
                } 
            }
        }
    }


    // Adjustment Entry Part = Wrok Vendor (Debits)
    $sqAdjustmentReq = mysqli_query($con, "SELECT  SUM(CASE WHEN b.status IN ('0', '3') THEN a.dbt ELSE 0 END) AS sum_for_status_0_3, SUM(CASE WHEN b.status = '1' THEN a.dbt ELSE 0 END) AS sum_for_status_1 FROM adjustment_entry_details a LEFT JOIN adjustment_entry b ON b.id = a.adj_id WHERE a.inv_typ = '2' AND a.dc_typ = '1' AND a.nm = '$vnd_id' AND b.entry_date > '2024-01-01' GROUP BY a.nm  ");    // # Pending & Approved (Adjustment Invoice ) type == Adjustment (Work Vendor)
    if ($sqAdjustmentReq) {
        $res = mysqli_fetch_object($sqAdjustmentReq);
        /*$variablesVndFiltr['ReqApvAmountAdj'] = $res->sum_for_status_0_3 ?: '0.0';
        $variablesVndFiltr['ReqPendingAmountAdj'] = $res->sum_for_status_1 ?: '0.0';*/
        $variablesVndFiltr['ReqPendingAmountAdj'] = $res->sum_for_status_0_3 ?: '0.0';
        $variablesVndFiltr['ReqApvAmountAdj'] = $res->sum_for_status_1 ?: '0.0';
    }

    // Journal Expense Request Part = Wrok Vendor 
    $sqJrnalExpReq = mysqli_query($con, "SELECT  SUM(CASE WHEN b.finl_aprvl IN ('0', '3') THEN a.amount ELSE 0 END) AS sum_for_aprvl_0_3, SUM(CASE WHEN b.finl_aprvl = '1' THEN a.amount ELSE 0 END) AS sum_for_aprvl_1 FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id WHERE a.expense_reasons = '2' AND a.expense_reasons_subgroup = '$vnd_id' AND a.exp_dt > '2024-01-01' GROUP BY  a.expense_reasons_subgroup  ");    // # Pending & Approved (Journal Expense Request ) type == Journal Expense (Work Vendor)
    if ($sqJrnalExpReq) {
        $res = mysqli_fetch_object($sqJrnalExpReq);
        $variablesVndFiltr['ReqApvAmountJrnlExp'] = $res->sum_for_aprvl_0_3 ?: '0.0';
        $variablesVndFiltr['ReqPendingAmountJrnlExp'] = $res->sum_for_aprvl_1 ?: '0.0';
    }

    $variablesVndFiltr['TotPendingPayReq'] = ($variablesVndFiltr['ReqPendingAmountOth'] + $variablesVndFiltr['ReqPendingAmountV']) ; //# Total Pending  Request ( !=6, !=1)
    $variablesVndFiltr['TotApprovePayReq'] = ($variablesVndFiltr['ReqApvAmountOth'] + $variablesVndFiltr['ReqApvAmountV']) ; //# Total Approve Payment Request  (=1)


    $variablesVndFiltr['TotPendingPayAssign'] = ($variablesVndFiltr['AssignPendingAmountOth'] + $variablesVndFiltr['AssignPendingAmountVendor']) ; //# Total Pending Payment Assign (=0,=1) 
    $variablesVndFiltr['TotApprovePayAssign'] = ($variablesVndFiltr['AssignApvAmountOth'] + $variablesVndFiltr['AssignApvAmountVendor']) ; //# Total Approve Payment Assign (=2) 
    
    $variablesVndFiltr['TotPending4BankImport'] = ($variablesVndFiltr['TotApprovePayReq'] - ($variablesVndFiltr['TotApprovePayAssign'] + $variablesVndFiltr['TotPendingPayAssign']) ) ; //# Total Pending Banking Import Not done 
    if($variablesVndFiltr['TotPending4BankImport'] < 0) $variablesVndFiltr['TotPending4BankImport'] = 0;    // As per Sushant if Banking Import is negetive then it will be Reassign Zero. 

    $variablesVndFiltr['TotInprocss4Vendor'] = ($variablesVndFiltr['TotPendingPayReq'] + $variablesVndFiltr['TotPendingPayAssign'] + $variablesVndFiltr['ReqPendingAmountAdj'] + $variablesVndFiltr['ReqPendingAmountJrnlExp'] + $variablesVndFiltr['TotPending4BankImport']) ; //# Total Pending Banking Import Not done 



    $vendorid = $_POST['vnd_id'];

    $result = mysqli_query($con, "SELECT *,sum(dr) as sumdr,sum(cr) as sumcr FROM ( (SELECT 1 AS type, a.id, a.invno AS invoice_no, SUM(b.totl) AS cr, NULL AS dr, a.userdt AS createddate, a.invtype, NULL AS particulars FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id WHERE a.status=1 AND a.vendornm=" . $vendorid . " GROUP BY a.id) UNION ALL (SELECT 2 AS type, b.id, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, b.dn_type AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.user_type=2 AND b.user_id=" . $vendorid . " AND b.status=1 GROUP BY c.debitnote_id) UNION ALL (SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.apprvl_stg='6' AND b.finl_aprvl='1' AND a.expense_reasons=2 AND a.expense_reasons_subgroup=" . $vendorid . ") UNION ALL (SELECT 4 AS type, a.id, a.invno AS invoice_no, NULL AS cr, a.trspamnt AS dr, a.userdt AS createddate, a.invtype, d.subtypenm AS particulars FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id LEFT JOIN fin_grouping_subtype d ON d.id=a.trs WHERE a.status=1 AND a.vendornm=" . $vendorid . " AND a.is_tds=1 GROUP BY a.id) UNION ALL (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=2 AND dc_typ=1 AND nm=" . $vendorid . ")) UNION ALL (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=2 AND dc_typ=2 AND nm=" . $vendorid . ")) UNION ALL (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.vndrnm=" . $vendorid . ") UNION ALL (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.vndrnm=" . $vendorid . ") UNION ALL (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=" . $vendorid . " AND b.othrhd=2) UNION ALL (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=" . $vendorid . " AND b.othrhd=2) UNION ALL (SELECT 7 AS type, id, 'Opening Balance' AS invoice_no, CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr, CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' AND opnbalfor=2 AND seltypname=" . $vendorid . " ) ) results ORDER BY createddate ASC");
    $tlvchr = mysqli_num_rows($result);
    if ($tlvchr > 0) {
        while ($fetchp = mysqli_fetch_object($result)) {

            $dr = $fetchp->sumdr;
            $cr = $fetchp->sumcr;
        }
        $variablesVndFiltr['debitCrdit'] = $debitCrdit = ($cr - $dr);
    } 
    $VendBalance = ($debitCrdit -  $variablesVndFiltr['TotInprocss4Vendor']) ;
    $variablesVndFiltr['VendBalance'] = $VendBalance ;
    
    $variablesVndFiltr['debitCrdit'] = $debitCrdit = number_format($debitCrdit, 2, '.', '');
    

    echo json_encode($variablesVndFiltr);

} else if ($action == 'inv_amnt') {
    $VndInvoiceSQl = mysqli_query($con, "SELECT a.id FROM fin_voucher a LEFT JOIN `prj_joborder_req` c ON (c.id = a.joborder)  WHERE a.status =1 AND a.`projnm` = '$p_no' AND a.vendornm='$vnd_id' AND c.`jon`='$j_o_no'");
    $sumtot = 0;
    while ($rslt = mysqli_fetch_object($VndInvoiceSQl)) {
        $id = $rslt->id;
        $VendInvDtls = mysqli_query($con, "SELECT SUM(totl) as totl FROM `fin_voucher_details` WHERE `voucher_id` =$id");
        $rslt2 = mysqli_fetch_object($VendInvDtls);
        $total = $rslt2->totl;
        $sumtot = ($total + $sumtot);
    }
    $sumtot = number_format($sumtot, 2, '.', '');
    if ($sumtot == "") {
        $sumtot = '0.00';
    }
     
    $vndrqr = mysqli_query($con, "SELECT x.*,y.vendor_name FROM prj_credit_lmt_vndr x , prj_vendor y WHERE x.vndr_id = y.id AND x.credit_type='Joborder' AND x.status ='1' AND x.vndr_id=$vnd_id AND jo_no = $j_o_no ");
    if (mysqli_num_rows($vndrqr) > 0) {
        $currentDate = date('Y-m-d');
        $selectedRecord = null;
        while ($fthcrlim = mysqli_fetch_object($vndrqr)) {
            $fromDate = $fthcrlim->fromdt;
            $expiryDate = $fthcrlim->todt_Expdt;
            if ($currentDate < $fromDate) {
                $selectedRecord = $fthcrlim;
                break;
            } elseif ($currentDate >= $fromDate && $currentDate <= $expiryDate) {
                if ($selectedRecord === null || $fromDate > $selectedRecord->fromdt) {
                    $selectedRecord = $fthcrlim;
                }
            }
        }
        if ($selectedRecord !== null) {
            $jocrlim = $selectedRecord->gst_amount;
            $jocrlimid = $selectedRecord->id;
            $jocrlim = number_format($jocrlim, 2, ".", "");
        } else {
            $jocrlim = '0.0';
            $jocrlimid = 0;
        }
    } else {
        $jocrlim = "0.00";
        $jocrlimid = 0;
    }  // this is modified for the credit limit expiry date calucation    Jo Credit limit

    $squery2 = mysqli_query($con, "SELECT x.jon, y.sub_proj_id FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`uniqval`=y.`uniqcode` AND x.`jon`='$j_o_no' LIMIT 0,1");
    if (mysqli_num_rows($squery2) > 0) {
        $fthchjo2 = mysqli_fetch_object($squery2);
        $subproj = $fthchjo2->sub_proj_id;
    }
    $srquery = mysqli_query($con, "SELECT jotype FROM `prj_joborder_req` WHERE `jon`=$j_o_no");
    if (mysqli_num_rows($srquery) > 0) {
        $fthchjo = mysqli_fetch_object($srquery);
        $jotype = $fthchjo->jotype;
    }
    $srptype = mysqli_query($con, "SELECT ptype FROM `prj_project` WHERE id=$p_no");
    if (mysqli_num_rows($srptype) > 0) {
        $fthchpty = mysqli_fetch_object($srptype);
        $ptype = $fthchpty->ptype;
    }
    $avwrkval = 0.00;
    if ($joborder_type==3 || $joborder_type==6 || ($joborder_type==1 && $ptype=="Corporate") || ($joborder_type==5 && $ptype=="Corporate")) { //Additional job order
        $wrkvalqry = mysqli_query($con, "SELECT SUM(work_value) as work_value FROM prj_adj_job_subwork WHERE sub_prj_id=$subproj  AND jo_no=$j_o_no AND status='1' AND activity LIKE '%Completed%' AND aprv_status='1'");
        $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
        $avwrkval = $wrkvalress['work_value'];
        $avwrkval = number_format((float)$avwrkval, 2, '.', '');
    } else {
        //$testing=1;
        $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a LEFT JOIN prj_dpr_approval b ON a.unique_id=b.unique_id WHERfin_payment_requestE a.sub_prj_id=$subproj  AND a.jo_no=$j_o_no AND a.status='1' AND a.activity LIKE '%Completed%' AND b.approve= '1'");
        //$testing=2;
        $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
        $avwrkval = $wrkvalress['work_value'];
        $avwrkval = number_format((float)$avwrkval, 2, '.', '');
    }


    $sqVenJOdReq = mysqli_query($con, "SELECT SUM(CASE WHEN x.payreq_status = '1' THEN x.payreq_amt ELSE 0 END) AS JObReqApvAmount, SUM(CASE WHEN x.payreq_status NOT IN ('1','6') THEN x.payreq_amt ELSE 0 END) AS JObReqPendingAmount FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id  WHERE x.payreq_dt > '2024-01-01' AND x.request_for LIKE 'Vendor' AND y.jobodrnum = '$j_o_no' AND y.vendornm = '$vnd_id' ");
    if ($sqVenJOdReq) {
        $res = mysqli_fetch_object($sqVenJOdReq);
        $JObReqApvAmountV = $res->JObReqApvAmount ?: '0.0';
        $JObReqPendingAmountV = $res->JObReqPendingAmount ?: '0.0';
    }


    $sqVendJOAssignEnt = mysqli_query($con, " SELECT x.id AS EntVnId, x.vndrnm AS VendId,x.jobodr_num AS JoId, x.paid_amnt AS PaidAmnt, y.id AS finEntId, y.trnscto,y.trnsc_type,y.pay_approval_stat,y.preqnum AS PayRequestNum, x.pay_rqst_id AS PayRequestId, r.transac_dt AS BankTranscDate FROM `fin_payment_entry_vendor`x INNER JOIN `fin_payment_entry` y ON (y.id = x.payent_id) INNER JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) WHERE x.vndrnm = '$vnd_id' AND x.jobodr_num='$j_o_no' AND y.trnsc_type='Debit' AND y.trnscto='Vendor' AND y.pay_approval_stat NOT IN ('3', '6') AND r.transac_dt > '2024-01-01'  ");  // # Pending & Approved (Payment Assign) type = Vendor

    if ($sqVendJOAssignEnt) {
        while ($res = mysqli_fetch_object($sqVendJOAssignEnt)) {
            $PaidAmnt = $res->PaidAmnt;
            $PayRequestNum = $res->PayRequestNum;
            $PayRequestId = $res->PayRequestId;
            $AssignStatus = $res->pay_approval_stat;

            if (!empty($PayRequestNum) || !empty($PayRequestId)) {
                $sqlCheck = " SELECT payreq_dt FROM fin_all_pay_request  WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum' ";
                $sqlCheckResult = mysqli_query($con, $sqlCheck);

                if ($sqlCheckResult) {
                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                        $payreq_dt = $resCheck->payreq_dt;
                        if ($payreq_dt > '2024-01-01') {
                            if ($AssignStatus == '2') {
                                $AssignApvAmountVenJob += $PaidAmnt;
                            } else {
                                $AssignPendingAmountVenJob += $PaidAmnt;
                            }
                        }
                    }
                } 
            }
        }
    }

    $TotPendingBnkImprt = $JObReqApvAmountV - ($AssignApvAmountVenJob + $AssignPendingAmountVenJob);
    if($TotPendingBnkImprt < 0) $TotPendingBnkImprt = 0; 
    $TotJoWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountVenJob + $JObReqPendingAmountV;
    $balanceamntJoBasis =($jocrlim + $sumtot) - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);

    echo json_encode(array('value1' => $sumtot,  'value3' => $jocrlim, 'value4' => $jocrlimid, 'value5' => $avwrkval, 'value6' => $TotJoWiseImpsAmnt, 'value7' => $AssignApvAmountVenJob, 'value8' => $balanceamntJoBasis, 'value90' => $TotPendingBnkImprt ,'AssignPendingAmountVenJob'  =>$AssignPendingAmountVenJob,'JObReqPendingAmountV' =>$JObReqPendingAmountV));

} else if ($action == 'vendinvoices') {
    $vnd_id = $_REQUEST['invid'];
    $j_o_no = $_POST['j_o_no'];
    $p_no = $_POST['p_no'];

    $sql3 = mysqli_query($con, "SELECT a.id,a.invno,a.userdt,a.vendornm,a.projnm,a.joborder, c.vendor_name,c.vendor_address,d.pname,e.jon FROM `fin_voucher`a LEFT JOIN prj_vendor c ON (c.id = a.vendornm)  LEFT JOIN prj_project d ON (d.id = a.projnm) LEFT JOIN prj_joborder_req e ON (e.id = a.joborder) WHERE a.status =1 AND a.`projnm` = '$p_no' AND a.vendornm='$vnd_id' AND e.`jon`='$j_o_no'");

    $res = mysqli_fetch_object($sql3);
    $vendor_name = $res->vendor_name;
    $vendor_address = $res->vendor_address;
    $jon = $res->jon;
    $pname = $res->pname;
    ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table ">
                        <tr>
                            <td width="50%">
                                <strong>Vendor Name:- <?php echo $vendor_name; ?></strong><br>
                                <p>Address:- <?php echo $vendor_address; ?></p>
                            </td>
                            <td>
                                <strong>JobOrder Number:- <span style="color:red; white-space: nowrap;"><?php echo $jon; ?></span></strong><br>
                                <strong>Project Name:-<?php echo $pname; ?></strong>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                <thead>

                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Invoice Number</th>
                        <th style="text-align: center;">Amount</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $sql = mysqli_query($con, "SELECT a.* FROM fin_voucher a LEFT JOIN `prj_joborder_req` c ON (c.id = a.joborder)  WHERE a.status =1 AND a.`projnm` = '$p_no' AND a.vendornm='$vnd_id' AND c.`jon`='$j_o_no'");
                    //$res = mysqli_fetch_object($sql);
                    $sl = 1;
                    $gtotal = 0;
                    while ($res = mysqli_fetch_object($sql)) {
                        $userdt = $res->userdt;
                        $invno = $res->invno;
                        $invid = $res->id;

                        $sri2 = mysqli_query($con, "SELECT SUM(totl) as totl FROM `fin_voucher_details` WHERE `voucher_id` =$invid");
                        $rslt2 = mysqli_fetch_object($sri2);
                        $totl = $rslt2->totl;
                        $gtotal = ($totl + $gtotal); ?>

                        <tr class="text-center">
                            <td><?php echo $sl; ?></td>
                            <td><?php echo $userdt; ?></td>
                            <td class="text-center"><?php echo $invno; ?></td>
                            <td style="text-align: right;"><?php echo $totl; ?></td>
                            <td>
                                <input type="hidden" class="inv_id" value="<?php echo $invid; ?>">
                                <input type="button" class="btn btn-warning" onclick="extractDetails2(this)" data-toggle="modal" data-target="#myModal69" value="View">
                            </td>
                        </tr>

                    <?php $sl++;
                    } ?>
                    <tr style="text-align: right;">
                        <td colspan="3"><b>Grand Total</b></td>
                        <td><b><?php echo number_format($gtotal, 2, '.', ''); ?></b></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php
} else if ($action == "vendInvDtls") {
    $dispatchid = $_REQUEST['invid'];
    $user_type_name = "Vendor";

    // if ($usrtype == 2) { //Vendor
    $disquery = $db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by,is_tds,trs,tprs,trspamnt", "fin_voucher", "id=$dispatchid", "", "");
    $disitmqry = $db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "a.voucher_id=$dispatchid", "a.id DESC", "");
    // }

    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            $user_id = $disrec['user_id'];
            $billstate = $disrec['billstate'];
            $org_id = $disrec['org'];
            $invoice_no = $disrec['invno'];
            $invoice_date = $disrec['inv_date'];
            $cdt = $disrec['entry_date'];
            $format_entry_date = date("d M Y", strtotime($cdt));
            $format_invoice_date = date("d M Y", strtotime($invoice_date));
            $status = $disrec['status']; //3:Final Approved
            $created_by = $disrec['created_by'];

            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else {
                $stname = "! Pending";
                $ststyle = "danger";
            }

            $compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'", "", "");
            $orgadd = array();
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $org_gst = $compdtlrec['gst_no'];
                $orgadd[] = $compdtlrec['addrs_1'];
                $orgadd[] = $compdtlrec['addrs_2'];
                $orgadd[] = $compdtlrec['addrs_3'];
            }
            $orgadd = array_filter($orgadd);
            $orgaddress = implode(',', $orgadd);

            // if ($usrtype == 2) {
            $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no", "prj_vendor", "id=$user_id", "", "");
            while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                $vendor_name = $compdtlrec2['vendor_name'];
                $vendor_address = $compdtlrec2['vendor_address'];
                $tin_no = $compdtlrec2['tin_no'];
            }

            $is_tds = $disrec['is_tds'];
            if ($is_tds == 1) {
                $trs = $disrec['trs'];
                $tprs = $disrec['tprs'];
                $trspamnt = $disrec['trspamnt'];
                $trspamnt = number_format((float)$trspamnt, 2, '.', '');
                $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$trs");
                $subtypenm = ucwords(strtolower($subtypenm));
            }
            // }
            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        }
    } ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">

            <div class="col-md-11 col-xs-10" align="right">
                <form method="POST" action="../pdfdownload2.php">
                    <input type="hidden" name="action" value="vend_inv_dtl">
                    <input type="hidden" name="usrtype" value="2">
                    <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>

            <div class="col-md-1 col-xs-2" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <style type="text/css">
            .addrs {
                width: 33%;
                word-wrap: break-word;
                vertical-align: top;
            }
        </style>
        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
        <div class="panel-body" style="padding:5px;">
            <div class="table-responsive">
                <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                    <tr>
                        <td colspan="3"><strong>Invoice Details</strong></td>
                    </tr>
                    <tr>
                        <td class="addrs">
                            <strong>Invoice No : </strong><?= $invoice_no ?><br>
                            <!-- <strong>PO No : </strong><?= $po_no ?><br> -->
                            <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                            <strong>Entered By : </strong><?= $fullname ?><br>
                            <strong>Entry Date : </strong><?= $format_entry_date ?><br>

                        </td>
                        <td class="addrs">
                            <strong>Organisation</strong><br>
                            <?= $organisation ?><br><?= $orgaddress ?><br>
                            <strong>GST No : </strong><?= $org_gst ?>
                        </td>
                        <td class="addrs">
                            <strong><?= $user_type_name ?></strong><br>
                            <?= $vendor_name ?><br><?= $vendor_address ?><br>
                            <strong>GST No : </strong><?= $tin_no ?>
                        </td>

                    </tr>
                </table>
                <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                    <thead>
                        <tr class="success">
                            <th width="5%" align="center">S/N</th>
                            <th align="center">Particulars</th>
                            <th align="center" width="8%">HSN</th>
                            <th class="text-right" width="8%">Qty</th>
                            <th width="10%" class="text-right">Rate per Quantity</th>
                            <th width="11%" class="text-right">Taxable Value</th>
                            <th width="11%" class="text-right">IGST</th>
                            <th width="9%" class="text-right">CGST</th>
                            <th width="9%" class="text-right">SGST</th>
                            <th width="11%" class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 0;
                        $tot_inv_val = 0;

                        if ($disitemcnt > 0) {
                            $tot_taxable = 0;
                            $tot_igst = 0;
                            $tot_cgst = 0;
                            $tot_sgst = 0;
                            $tot_gst = 0;
                            while ($disitemrec = $disitmqry->fetch_assoc()) {
                                //echo"<pre>";print_r($disitemrec);echo"</pre>";
                                $hsn = $disitemrec['hsn'];
                                $spname = $disitemrec['mat_name'];
                                $spname = ucwords(strtolower($spname));
                                $dispqnty = $disitemrec['qty'];
                                $rate_per_qty = $disitemrec['rt'];
                                $igst = $disitemrec['igst'];
                                $cgst = $disitemrec['cgst'];
                                $sgst = $disitemrec['sgst'];
                                $tot_taxable += $disp_qty_amt = $disitemrec['taxable_amt'];

                                $tot_igst += $igst_amnt = $disitemrec['igstamnt'];
                                $tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
                                $tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
                                $total = $disitemrec['tot_amt'];
                                $total = number_format((float)$total, 2, '.', '');
                                $tot_inv_val += $total;
                                $sl++;
                        ?>
                                <tr>
                                    <td style="text-align: center;"><?= $sl ?></td>
                                    <td style="text-align: center;"><?= $spname ?></td>
                                    <td><?= $hsn ?></td>
                                    <td class="text-right"><?= $dispqnty ?></td>
                                    <td class="text-right">&#8377;<?= $rate_per_qty ?></td>
                                    <td class="text-right">&#8377;<?= $disp_qty_amt ?></td>
                                    <td class="text-right">
                                        &#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . $igst . "%";
                                                else echo $igst; ?>
                                    </td>
                                    <td class="text-right">
                                        &#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . $cgst . "%";
                                                else echo $cgst; ?>
                                    </td>
                                    <td class="text-right">
                                        &#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . $sgst . "%";
                                                else echo $sgst; ?>
                                    </td>
                                    <td class="text-right">&#8377;<?= $total ?></td>
                                </tr>
                            <?php
                            }
                            $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                            $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                            $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                            $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                            $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                            $tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
                            $tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
                            $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="5" class="text-right"><strong>Total</strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_igst ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_cgst ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_sgst ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="9" class="text-right"><strong>Total Taxable</strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="9" class="text-right"><strong>Total GST</strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_gst ?></strong></td>
                            </tr>
                            <?php if ($is_tcs > 0) { ?>
                                <tr>
                                    <td colspan="9" class="text-right"><strong>TCS</strong></td>
                                    <td class="text-right"><strong>&#8377;<?= $billed_tcs ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td colspan="9" class="text-right"><strong>Total Amount</strong></td>
                                <td class="text-right"><strong>&#8377;<?= $tot_qnt_frmt2 ?></strong></td>
                            </tr>
                            <?php if ($is_tds == 1) { ?>
                                <tr>
                                    <td colspan="9" class="text-right"><strong><?= $subtypenm ?> @ <?= $tprs ?> %</strong></td>
                                    <td class="text-right"><strong>&#8377;<?= $trspamnt ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr style="text-align: right;">
                                <td colspan="10">
                                    <div class="alert alert-<?= $ststyle ?> noprint" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                        <strong><?= $stname ?></strong>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="10" class="p-0">
                                    <div class="panel panel-default p-0">
                                        <div class="panel-heading"><strong>Approval Trail</strong></div>
                                        <div class="panel-body p-0 m-1" style="padding: 5px;">
                                            <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">By</th>
                                                        <th class="text-center">Message/ Instruction</th>
                                                        <th class="text-center">Date</th>
                                                        <th class="text-center">Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $getbmsqr = mysqli_query($con, "Select b.remark, b.descp, b.created_by, b.created, a.fullname FROM fin_voucher_history b LEFT JOIN mstr_emp a ON a.id=b.created_by where b.voucher_id=$dispatchid");
                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                        $remark = $fthbms->remark;
                                                        $fullname = $fthbms->fullname;
                                                        $descp = $fthbms->descp;
                                                        $cret_date = date("d-m-Y", strtotime($fthbms->created));
                                                        $cret_time = date("H:i a", strtotime($fthbms->created));
                                                    ?>
                                                        <tr style="text-align: center;">
                                                            <td><?php echo $remark; ?></td>
                                                            <td><?php echo $fullname; ?></td>
                                                            <td><?php echo $descp; ?></td>
                                                            <td><?php echo $cret_date; ?></td>
                                                            <td><?php echo $cret_time; ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </td>
                            </tr>

                        <?php } else { ?>
                            <tr>
                                <td colspan="10" align="center">
                                    <strong style="color:red;">! No Record Found</strong>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
    <?php
} else if ($action == "crlDtlsSri") {
    $dispatchid = $_REQUEST['invid'];
    $sql_fetch = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE id = $dispatchid AND status='1' ");
    $fetch = mysqli_fetch_object($sql_fetch);
    $credit_type = $fetch->credit_type;
    $disitemcnt = $sql_fetch->num_rows;

    if ($disitemcnt > 0) { ?>
        <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
            <div class="panel-heading">
                <div class="row">
                    <?php
                    $sql_fetchss = mysqli_query($con, "SELECT x.*, y.vendor_name, y.vendor_address, y.tin_no FROM `prj_credit_lmt_vndr` x JOIN `prj_vendor` y ON x.vndr_id = y.id WHERE x.unique_id='$fetch->unique_id' AND x.status='1' ORDER BY x.id DESC");
                    while ($fetchss = mysqli_fetch_object($sql_fetchss)) {
                        $vendor_name = $fetchss->vendor_name;
                        $vendor_address = $fetchss->vendor_address;
                        $tin_no = $fetchss->tin_no;
                    }
                    ?>

                    <div class="col-md-9">
                        <strong><?= ucwords(strtolower($vendor_name)) ?> </strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" id="showledgerstmtdiv">
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr class="warning">
                            <td <?php if ($credit_type == 'Joborder') { ?> colspan="5" <?php } ?>>
                                <strong>Vendor Name : </strong><?= $vendor_name ?><br>
                                <strong>GST No. : </strong><?= $tin_no ?><br>
                                <strong>Vendor Address : </strong><?= $vendor_address ?>
                            </td>
                            <?php if ($credit_type != 'Joborder') { ?>
                                <td>
                                    <?php
                                    $sql_fetchwrk = mysqli_query($con, "SELECT x.*, y.vendor_name FROM `prj_credit_lmt_vndr` x JOIN `prj_vendor` y ON x.vndr_id = y.id WHERE x.unique_id='$fetch->unique_id' AND x.credit_type='Overalllimt' AND x.status='1' ORDER BY x.id DESC");

                                    $fetchwrk = mysqli_fetch_object($sql_fetchwrk);
                                    $vendor_amount = $fetchwrk->vendor_amount;
                                    ?>
                                    <strong>Credit Limit Amount: <b><i class='text-danger'><?php echo $vendor_amount; ?></i></b></strong>
                                </td>
                            <?php } ?>
                        </tr>
                        <?php if ($credit_type == 'Joborder') { ?>
                            <tr class="info">
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Job Order Number</th>
                                <th class="text-center">Job Order Value</th>
                                <th class="text-center">Credit (%)</th>
                                <th class="text-center">Credit Amount</th>
                            </tr>
                        <?php  } ?>
                    </thead>
                    <?php if ($credit_type == 'Joborder') { ?>
                        <tbody>
                            <?php
                            $sql_fetchwrk = mysqli_query($con, "SELECT x.*, y.vendor_name FROM `prj_credit_lmt_vndr` x JOIN `prj_vendor` y ON x.vndr_id = y.id WHERE x.unique_id='$fetch->unique_id' AND x.credit_type='Joborder' AND x.status='1' ORDER BY x.id DESC");

                            $i = 1;
                            while ($fetchwrk = mysqli_fetch_object($sql_fetchwrk)) { ?>
                                <tr>
                                    <td class="text-center"><?= $i; ?></td>
                                    <td class="text-center"><?= $fetchwrk->jo_no; ?></td>
                                    <td><?= $fetchwrk->job_value; ?></td>
                                    <td class="text-center"><?= $fetchwrk->vendor_credit_prcnt; ?> %</td>
                                    <td><b><?= $fetchwrk->gst_amount; ?></b></td>
                                </tr>
                            <?php
                                $i++;
                            }
                            ?>
                        </tbody>
                    <?php  } ?>
                </table>
                <!-- <div class="panel-heading"><strong>Approval Trail</strong></div> -->
                <table class="table table-bordered mb-0" style="width:100%">
                    <thead>
                        <tr style="background: powderblue;">
                            <th class="text-center">Sl. No</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Approved By</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Message/ Instruction</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $resultapp = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr_approve` WHERE prjm_id='$dispatchid'");
                        $a = 1;
                        while ($ftchappv = mysqli_fetch_object($resultapp)) { ?>
                            <tr class="text-center">
                                <td><?= $a; ?></td>
                                <td>
                                    <?php
                                    switch ($ftchappv->status) {
                                        case '0':
                                            echo "<b class='text-info'>Raised</b>";
                                            break;
                                        case '1':
                                            echo "<b class='text-primary'>Passed</b>";
                                            break;
                                        case '2':
                                            echo "<b class='text-success'>Approved</b>";
                                            break;
                                        case '3':
                                            echo "<b class='text-warning'>Recheck</b>";
                                            break;
                                        case '4':
                                            echo "<b class='text-danger'>Rejected</b>";
                                            break;
                                    }
                                    ?>
                                </td>
                                <?php
                                $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='{$ftchappv->approve_by}' ");
                                $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                ?>
                                <td><?= $fetch_dpr_by->fullname; ?></td>
                                <td><?= $ftchappv->approve_date; ?></td>
                                <td><?= $ftchappv->dtlmsg; ?></td>
                            </tr>
                        <?php
                            $a++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>     
    <?php } else { ?>
        <table class="w-100 mt-3">
            <tr>
                <td class="text-center text-danger">
                    <strong>! No Record Found</strong>
                </td>
            </tr>
        </table>
    <?php } 
} else if ($action == "dtlsprsamnt") { // Sub Details view of Jo basis it will need forether
    $joboderidnumber = $_REQUEST['usrtype'];
    $invid = $_REQUEST['invid'];
    $sql3 = mysqli_query($con, "SELECT x.party_name,x.order_num, y.vendor_name,y.vendor_address,z.*, k.pname FROM `fin_all_pay_request`x LEFT JOIN prj_vendor y ON (x.party_name = y.id) LEFT JOIN fin_payment_request z ON (z.id =x.pay_request_id) LEFT JOIN fin_payment_request_vendor i ON (i.payreq_id = x.pay_request_id) LEFT JOIN prj_project k ON (k.id =i.prjnm) WHERE request_for='vendor' AND party_name=$invid AND order_num ='$joboderidnumber' AND payreq_status !='6' AND z.payreqdt > '2024-01-01'  ORDER BY x.id");
    while ($res = mysqli_fetch_object($sql3)) {
        $vendor_name = $res->vendor_name;
        $vendor_address = $res->vendor_address;
        $pname = $res->pname;
    }
    ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table ">
                            <tr style="color:black">
                                <td width="50%">
                                    <strong>Vendor Name:- <?php echo $vendor_name; ?></strong><br>
                                    <p>Address:- <?php echo $vendor_address; ?></p>
                                </td>
                                <td>
                                    <strong>JobOrder Number:- <span style="color:red; white-space: nowrap;"><?php echo $joboderidnumber; ?></span></strong><br>
                                    <strong>Project Name:-<?php echo $pname; ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="panel-body" id="showledgerstmtdiv">

                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>

                        <tr class="info">
                            <th style="text-align: center;">S/N</th>
                            <th style="text-align: center;">Req. Number</th>
                            <th style="text-align: center;">Organisation</th>
                            <th style="text-align: center;">Req. Date</th>
                            <th style="text-align: center;">Req. By</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Status Details</th>
                            <th style="text-align: center;">Req. Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = mysqli_query($con, "SELECT x.id as reqid,x.reqby,x.payreqfor, y.fullname, z.id,z.pay_request_id,z.pr_num,z.payreq_dt,z.payreq_amt,z.payreq_status,s.organisation,z.party_name FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_joborder_req f ON(f.jon=z.order_num) LEFT JOIN prj_organisation s ON (s.id = f.orgn) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.party_name=$invid AND z.order_num ='$joboderidnumber' AND z.payreq_status !='6' AND x.payreqdt > '2024-01-01' ORDER BY x.id");

                        $url = 'finance/payapproval_vendor.php';
                        $menuid = getMenuById($con, $url);
                        $sl = 1;
                        $gtotal = 0;

                        while ($res = mysqli_fetch_object($sql)) {
                            $reqid = $res->reqid;
                            $reqby = $res->reqby;
                            $pr_num = $res->pr_num;
                            $party_name = $res->party_name;

                            $sql23 = mysqli_query($con, "SELECT a.id, a.preqnum, a.payee_nm, a.pay_approval_stat, b.id AS vendor_id, b.pay_rqst_id, b.vndrnm FROM fin_payment_entry a LEFT JOIN fin_payment_entry_vendor b ON a.id = b.payent_id WHERE b.pay_rqst_id = '$reqid' AND a.preqnum = '$pr_num' AND a.pay_approval_stat = '2'");

                            $row3 = mysqli_num_rows($sql23);

                            if ($row3 == 0) {
                                $payreq_dt = $res->payreq_dt;
                                $organisation = $res->organisation;
                                $reqby = $res->reqby;
                                $payreq_amt = $res->payreq_amt;
                                $stat = $res->payreq_status;
                                $current_aprvl_stage = $res->current_aprvl_stage;

                                $sql3 = mysqli_query($con, "SELECT id FROM mstr_emp WHERE fullname LIKE '$reqby'");
                                while ($res3 = mysqli_fetch_object($sql3)) {
                                    $reqbyid = $res3->id;
                                }

                                $gtotal += $payreq_amt;
                        ?>
                                <tr class="text-center">
                                    <td><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $pr_num; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-center"><?php echo $reqby; ?></td>
                                    <?php
                                    switch ($stat) {
                                        case '0':
                                            $status = 'Request Raised';
                                            $color = 'color: Orange';
                                            break;
                                        case '1':
                                            $status = 'Request Approved';
                                            $color = 'color: blue';
                                            break;
                                        case '4':
                                            $status = 'Request Hold';
                                            $color = 'color: darkyellow';
                                            break;
                                        case '2':
                                            $status = 'Request Pending';
                                            $color = 'color: green';
                                            break;
                                    }
                                    ?>
                                    <td style="<?php echo $color; ?>"><?php echo $status; ?></td>
                                    <?php
                                    $deptid = getdeptid($con, $reqbyid);
                                    if ($stat == '0' || $stat == '2') {
                                        $data = payliststatuswith($con, $menuid, $current_aprvl_stage, $stat, '', '', $deptid, '', $reqbyid);
                                        $color = 'color:green';
                                    } else {
                                        $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $reqid, $stat, 'stat_msg_by');
                                        $color = 'color:blue';
                                    }
                                    ?>
                                    <td style="<?php echo $color; ?>"> <?php echo $data; ?></td>
                                    <td class="text-right"><?php echo $payreq_amt; ?></td>
                                </tr>
                        <?php
                                $sl++;
                            }
                        }
                        ?>
                        <tr style="text-align: right;">
                            <td colspan="7"><b>Grand Total</b></td>
                            <td><b><?php echo number_format($gtotal, 2, '.', ''); ?></b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
        </div>
    <?php
} else if ($action == "jobodervalue") {
    $j_o_no = $_POST['j_o_no'];
    $vendorid = $_POST['invid'];
    $squery34 = mysqli_query($con, "SELECT id FROM `prj_joborder_req` WHERE jon = $j_o_no AND vendor = $vendorid ");
    $result = mysqli_fetch_object($squery34);
    $id = $result->id;
    include('jobOderView.php');
} else if ($action == 'vendorWiseDetails') {
    $vendroid = $_POST['vnd_id'];
    $j_o_no = $_POST['j_o_no'];
    $resButNotApprv = $_POST['resButNotApprv'];
    $penToAssign = $_POST['penToAssign'];
    $totPenJrnlExpEnty = $_POST['variable2'];
    $totPenAdjEntry = $_POST['variable1'];
    $penToBankingImport = $_POST['penToBankingImport'];
    $totInprocessAmount = $_POST['totInprocessAmount'];

    $qu = mysqli_query($con, "SELECT vendor_name,vendor_address FROM prj_vendor WHERE id = '$vendroid'");
    $re = mysqli_fetch_object($qu);
    $name = $re->vendor_name;
    $vendor_address = $re->vendor_address;
    ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr style="color:black">
                                <td>
                                    <strong>Vendor Name:- <?php echo $name; ?></strong><br>
                                    <p>Address:- <?php echo $vendor_address; ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">

                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>

                        <tr class="">
                            <th> Pending Payment Request </th>
                            <th style="text-align: right;"><?php echo $resButNotApprv ?></th>
                        </tr>
                        <tr class="">
                            <th> Pending Journal Expense Payment Request </th>
                            <th style="text-align: right;"><?php echo $totPenJrnlExpEnty ?></th>
                        </tr>
                        <tr class="">
                            <th> Pending Adjustment Invoice (Dr) Request </th>
                            <th style="text-align: right;"><?php echo $totPenAdjEntry ?></th>
                        </tr>
                        <tr class="">
                            <th style="">Total Approved Amount Pending for Final Assign</th>
                            <th style="text-align: right;"><?php echo $penToAssign ?></th>
                        </tr>
                        <tr>
                            <th style="">Total Inprocess Amount pending for Banking Import</th>
                            <th style="text-align: right;"><?php echo $penToBankingImport ?></th>
                        </tr>

                        <tr class="">
                            <th style="">Total Amount Requested for the Vendor</th>
                            <th style="text-align: right;"><?php echo $totInprocessAmount ?></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    <?php
} else if ($action == 'JoWiseDetailsView') {
    $vendroid = $_POST['vnd_id'];
    $j_o_no = $_POST['j_o_no'];
    $resButNotApprv = $_POST['resButNotApprv'];
    $penToAssign = $_POST['penToAssign'];
    $penToBankingImport = $_POST['penToBankingImport'];
    $totInprocessAmount = $_POST['totInprocessAmount'];

    $qu = mysqli_query($con, "SELECT vendor_name,vendor_address FROM prj_vendor WHERE id = '$vendroid'");
    $re = mysqli_fetch_object($qu);
    $name = $re->vendor_name;
    $vendor_address = $re->vendor_address;
    ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr style="color:black">
                                <td>
                                    <strong>Vendor Name:- <?php echo $name; ?></strong><br>
                                    <strong>Job Order No:- <?php echo $j_o_no; ?></strong><br>
                                    <p>Address:- <?php echo $vendor_address; ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">

                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>

                        <tr class="">
                            <th> Pending Payment Request </th>
                            <th style="text-align: right;"><?php echo $resButNotApprv ?></th>
                        </tr>

                        <tr class="">
                            <th style="">Total Approved Amount Pending for Final Assign</th>
                            <th style="text-align: right;"><?php echo $penToAssign ?></th>
                        </tr>
                        <tr>
                            <th style="">Total Inprocess Amount pending for Banking Import</th>
                            <th style="text-align: right;"><?php echo $penToBankingImport ?></th>
                        </tr>

                        <tr class="">
                            <th style="">Total Amount Requested for the Vendor</th>
                            <th style="text-align: right;"><?php echo $totInprocessAmount ?></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    <?php
} else if ($action == "showvendorledgerstmt") {
    $orgns = 1000;
    $cust_id = $_POST['cust_id'];
    $todate =  date("d-m-Y");
    //==============use function=========
    $en_ledgdtls = $db->getVendorLedgerstatement('01-01-2000', $todate, $orgns, $cust_id); // getVendorLedgerstatement2 this funcation for without date range category 
    $ledgdtls = json_decode($en_ledgdtls, true);
    //echo"<pre>";print_r($ledgdtls);echo"</pre>";

    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    } ?>
    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">

                <div class="col-md-9">
                    <strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td colspan="4">
                            <strong>Vendor Name : </strong><?= $companynm ?><br>
                            <strong>Organisation : </strong><?= $organisation ?>
                        </td>
                        <td colspan="4">
                            <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                        </td>
                    </tr>
                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Type</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Reference</th>
                        <th style="text-align: center;">Particulars</th>
                        <th style="text-align: right;">Dr.</th>
                        <th style="text-align: right;">Cr.</th>
                        <th style="text-align: right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    if (count($filter_ledg_array) > 0) {
                        $sl = 0;
                        $all_dr = 0;
                        $all_cr = 0;
                        $all_bal = 0;
                        //echo'<pre>';print_r($filter_ledg_array);
                        
                        foreach ($filter_ledg_array as $key => $custrec) {

                            $type = $custrec['type'];
                            $id = $custrec['id'];
                            $invoice_no = $custrec['invoice_no'];


                            if ($type == 1) {
                                $ttypename = "Bill";
                                $particular_name = $invoice_no;
                                $reference = '';
                            } else if ($type == 2) {

                                $reference = $custrec['particular_name'];
                                $dn_type = $custrec['invtype'];
                                if ($dn_type == 1) $dbtpe = "Quantity Return";
                                else if ($dn_type == 2) $dbtpe = "Rate difference";
                                else if ($dn_type == 3) $dbtpe = "Cash Discount";
                                $ttypename = "Debit Note (" . $dbtpe . ")";
                                $particular_name = $invoice_no;
                            } else if ($type == 4) {
                                $ttypename = "Bill Tds";
                                $particular_name = $custrec['particulars'];
                                $reference = $invoice_no;
                            } else if ($type == 6) {
                                $ttypename = "Payment";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 5) {
                                $ttypename = "Adj. Entry";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 3) {
                                $ttypename = "Expense";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else {
                                $particular_name = $invoice_no;
                                $reference = '';
                            }

                            $all_dr += $dr = $custrec['dr'];
                            if ($dr == "") $dr = '0.00';
                            $all_cr += $cr = $custrec['cr'];
                            if ($cr == "") $cr = '0.00';
                            $all_bal += $bal = $custrec['bal'];
                            $dr = number_format((float)$dr, 2, '.', '');
                            $cr = number_format((float)$cr, 2, '.', '');
                            $bal = number_format((float)$bal, 2, '.', '');
                            $createddate = $custrec['createddate'];
                            $createddate = date("d-m-Y", strtotime($createddate));
                            $sl++;
                            if ($type == 7) { ?>
                                <tr>
                                <?php } else { ?>
                                <tr style="cursor: pointer;">
                                <?php } ?>
                                <td align="center"><?= $sl ?></td>
                                <td align="center"><?= $ttypename ?></td>
                                <td align="center"><?= $createddate ?></td>
                                <td align="center"><?= $reference ?></td>
                                <td align="center"><?= $particular_name ?></td>
                                <td align="right">&#8377;<?= $dr ?></td>
                                <td align="right">&#8377;<?= $cr ?></td>
                                <td align="right">&#8377;<?= $bal ?></td>
                                </tr>
                            <?php

                        }
                        $all_dr = number_format((float)$all_dr, 2, '.', '');
                        $all_cr = number_format((float)$all_cr, 2, '.', '');
                        $all_bal = number_format((float)$all_bal, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="5" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
                                <td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
                                <!-- <td align="right">&#8377;<strong><?= $all_bal ?></strong></td> -->
                                <td align="right">&#8377;<strong><?= $bal ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="5" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?= $ob ?></td>
                            </tr>
                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

        <?php
} else if ($action == "projectCrLimit") {
    $projectId = $_POST['projectId'];

    $sql = mysqli_query($con, "SELECT credit_amount FROM project_cr_limit WHERE project_id = $projectId AND status = 1 AND CURDATE() BETWEEN form_date AND exp_date ORDER BY exp_date DESC LIMIT 1");
    $stmt = mysqli_fetch_object($sql);
    $credit_amount = $stmt->credit_amount;
    if ($credit_amount) {
        $credit_amount = $credit_amount;
    } else {
        $credit_amount = 0;
    }

    $sql2 = mysqli_query($con, "SELECT SUM(b.payreq_amt) as totalAmount FROM fin_payment_request_vendor a LEFT JOIN fin_all_pay_request b ON a.payreq_id = b.pay_request_id LEFT JOIN fin_payment_request c ON a.payreq_id = c.id WHERE b.status NOT IN ('1','6') AND c.`created_on` > '2024-01-01 00:00:00' AND a.prjnm ='$projectId'");
    $stmt2 = mysqli_fetch_object($sql2);
    $improcessAmountProjBasis = $stmt2->totalAmount;
    if ($improcessAmountProjBasis == '') $improcessAmountProjBasis = 0.00;

    echo json_encode(array('prjImporicessAmnt' => $improcessAmountProjBasis,  'PrjCrLimit' => $credit_amount));
} else if ($action == "Get_Subprojects") {
    $p_id = mysqli_real_escape_string($con, $_POST['prjnm']);

    $squery = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$p_id' ORDER BY spname ASC");
    $row = mysqli_num_rows($squery);

    $options = "<option value=''> --- Select Sub-Project --- </option>"; // Default option
    if ($row > 0) {
        while ($res = mysqli_fetch_object($squery)) {
            $id = $res->id;
            $spname = $res->spname;
            $options .= "<option value='$id'>$spname</option>";
        }
    } else {
        $options .= "<option value=''>No sub-projects available</option>";
    }

    $ptyquery= mysqli_query($con, "SELECT ptype,ptype_org FROM `prj_project` WHERE id='$p_id'");
    $row2= mysqli_num_rows($ptyquery);
    if($row2 > 0 ){
        while($res2 = mysqli_fetch_object($ptyquery)){
            $ptype = $res2->ptype;
            $ptype_orgId = $res2->ptype_org;
        }
    }
    $output = array(
        'options' => $options,
        'ptype' => $ptype,
        'OrgId' => $ptype_orgId
    );

    echo json_encode($output); // Echo JSON encoded output
} else if ($action == "get_Jo_list") {
    $Sp_id = mysqli_real_escape_string($con, $_POST['Sp_id']);
    $p_id = mysqli_real_escape_string($con, $_POST['p_id']);
    $v_id = mysqli_real_escape_string($con, $_POST['v_id']);

    $joquery = mysqli_query($con, "SELECT a.jon FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$v_id' AND a.proj_id='$p_id' AND b.sub_proj_id='$Sp_id'  AND a.jon !=''  GROUP BY a.jon ");

    $row = mysqli_num_rows($joquery);
    $options = "<option value=''> --- Select Job Order --- </option>"; // Default option
    if ($row > 0) {
        while ($res = mysqli_fetch_object($joquery)) {
            $jon = $res->jon;
            $options .= "<option value='$jon'> JO- $jon </option>";
        }
    } else {
        $options .= "<option value=''> --- No Job-Order available --- </option>";
    }

    echo $options; // Echo all options at once
} else if ($action == "getSprj-Val_Crl") {
    // Start session
    session_start();

    // Get POST parameters
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'];

    // Initialize variables
    $variables = [
        'project_value' => 0,
        'CrLimitID' => 0,
        'credit_amount' => 0,
        'sprjReqApvAmountV' => 0,
        'sprjReqPendingAmountV' => 0,
        'ReqApvAndEntApv' => 0,
        'sprjReqApvAmountOth' => 0,
        'sprjReqPendingAmountOth' => 0,
        'sprjReqApvButNotAsignAmount' => 0,
        'FromVendApvButNotAssign' => 0,
        'FromOtherApvButNotAssign' => 0,
        'sprjReqPendingAmount' => 0,
        'OverallImpsBalanceSubPrjBasis' => 0,
        'OverallPaidBalanceSubPrjBasis' => 0,
        'FromVendImpsBalance' => 0,
        'FromOtherImpsBalance' => 0,
        'sprjReqApvAmountT' => 0,
        'sprjReqPendingAmountT' => 0,
        'ReqApvAndEntApvT' => 0,
        'FromTransportApvButNotAssign' => 0,
        'FromTransportImpsBalance' => 0,
        'sprjreqApvAmountSupp' => 0,
        'sprjReqPendingAmountSupp' => 0,
        'ReqApvAndEntApvSupp' => 0,
        'FromSuppApvButNotAssign' => 0,
        'FromSuppImpsBalance' => 0,
        'sprjreqApvAmountRent' => 0,
        'sprjReqPendingAmountRent' => 0,
        'ReqApvAndEntApvRent' => 0,
        'FromRentApvButNotAssign' => 0,
        'FromRentImpsBalance' => 0,
        'sprjreqApvAmountExpByMe' => 0,
        'sprjReqPendingAmountExpByMe' => 0,
        'ReqApvAndEntApvExpByMe' => 0,
        'FromExpByMeApvButNotAssign' => 0,
        'FromExpByMeImpsBalance' => 0,
        'sprjreqApvAmountCheq' => 0,
        'sprjReqPendingAmountCheq' => 0,
        'ReqApvAndEntApvCheq' => 0,
        'FromCheqApvButNotAssign' => 0,
        'FromCheqImpsBalance' => 0,
        'sprjreqApvAmountLC' => 0,
        'sprjReqPendingAmountLC' => 0,
        'ReqApvAndEntApvLC' => 0,
        'FromLCApvButNotAssign' => 0,
        'totalCollAmt' => 0,
        'sprjWiseDRCRBalance' => 0,
        'GrandTotSuprjBalance' => 0,

    ];

    // Query for project valuation
    $squery = mysqli_query($con, "SELECT subprj_id, project_id, project_value FROM `prj_valuation` WHERE `project_id` = '$p_id' AND `subprj_id` = '$Sp_id' AND `second_stage_aprrove` = '1' ORDER BY `project_id` DESC");
    if ($squery && mysqli_num_rows($squery) > 0) {
        $res = mysqli_fetch_object($squery);
        $variables['project_value'] = $res->project_value;
    } else {
        $variables['project_value'] = '0.00';
    }

    // Query for credit amount
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE() AND `sprjid` = '$Sp_id' AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
    if ($squery2 && mysqli_num_rows($squery2) > 0) {
        $res = mysqli_fetch_object($squery2);
        $variables['credit_amount'] = $res->credit_amount;
        $variables['CrLimitID'] = $res->id;
    } else {
        $variables['credit_amount'] = '0.00';
    }

    // Vendor queries
    $sqVendReq = mysqli_query($con, "SELECT SUM(CASE WHEN x.payreq_status = '1' THEN x.payreq_amt ELSE 0 END) AS sprjReqApvAmount, SUM(CASE WHEN x.payreq_status NOT IN ('1','6') THEN x.payreq_amt ELSE 0 END) AS sprjReqPendingAmount FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id INNER JOIN `fin_payment_request_vendor_subprj` z ON z.vndr_req_id = y.id AND z.payreqid = x.pay_request_id WHERE x.request_for LIKE 'Vendor' AND x.sub_prj = '$Sp_id' AND y.prjnm = '$p_id'");
    if ($sqVendReq) {
        $res = mysqli_fetch_object($sqVendReq);
        $variables['sprjReqApvAmountV'] = $res->sprjReqApvAmount ?: '0.0';
        $variables['sprjReqPendingAmountV'] = $res->sprjReqPendingAmount ?: '0.0';
    }
    $sqVendEnt = mysqli_query($con, "SELECT SUM(z.payreq_amt) AS ReqApvAmountVnd, SUM(subquery.payAssignmentAmnt) AS ReqApvAndEntApv  FROM `fin_payment_request_vendor_subprj` y  INNER JOIN `fin_payment_request_vendor` x ON x.id = y.vndr_req_id  INNER JOIN `fin_all_pay_request` z ON x.payreq_id = z.pay_request_id  RIGHT JOIN (SELECT u.id AS payentid, u.preqnum AS prnument, v.pay_rqst_id AS prqid, u.pay_approval_stat AS paymentEntstatus, v.paid_amnt AS payAssignmentAmnt FROM `fin_payment_entry` u  INNER JOIN `fin_payment_entry_vendor` v ON u.id = v.payent_id) subquery ON (subquery.prnument = y.vreqnum OR subquery.prqid = y.payreqid) WHERE y.subprjid = '$Sp_id' AND x.prjnm = '$p_id' AND z.payreq_status = '1' AND subquery.paymentEntstatus = '2'");
    if ($sqVendEnt) {
        $result2 = mysqli_fetch_object($sqVendEnt);
        $variables['ReqApvAndEntApv'] = $result2->ReqApvAndEntApv ?: '0.00';
    }
    $variables['FromVendApvButNotAssign'] = $variables['sprjReqApvAmountV'] - $variables['ReqApvAndEntApv'];
    $variables['FromVendImpsBalance'] = $variables['FromVendApvButNotAssign'] + $variables['sprjReqPendingAmountV'];

    // Other queries
    $sqOthReq = mysqli_query($con, "SELECT   SUM(CASE WHEN x.payreq_status = '1' THEN x.payreq_amt ELSE 0 END) AS sprjReqApvAmount,  SUM(CASE WHEN x.payreq_status NOT IN ('1', '6') THEN x.payreq_amt ELSE 0 END) AS sprjReqPendingAmount   FROM `fin_all_pay_request` x   INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id   WHERE x.request_for LIKE 'Others'   AND y.subprj_id = '$Sp_id'   AND y.prjid = '$p_id'");
    if ($sqOthReq) {
        $res = mysqli_fetch_object($sqOthReq);
        $variables['sprjReqApvAmountOth'] = $res->sprjReqApvAmount ?: '0.0';
        $variables['sprjReqPendingAmountOth'] = $res->sprjReqPendingAmount ?: '0.0';
    }
    $sqOthEnt = mysqli_query($con, "SELECT SUM(x.payreq_amt) AS ReqApvAmountOth, SUM(subquery.payAssignAmnt) AS ReqApvAndEntApvOth  FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id INNER JOIN (SELECT u.id AS payentid, u.preqnum AS prnument, v.pay_rqst_id AS prqid, u.pay_approval_stat AS paymentEntstatus, v.paid_othr_amt AS payAssignAmnt   FROM `fin_payment_entry` u   INNER JOIN `fin_payment_entry_others` v ON u.id = v.payent_id) subquery  ON (subquery.prnument = y.oreqnum OR subquery.prqid = y.payreq_id)   WHERE x.request_for LIKE 'Others'   AND y.subprj_id = '$Sp_id' AND y.prjid = '$p_id'   AND x.payreq_status = '1' AND subquery.paymentEntstatus = '2'");
    if ($sqOthEnt) {
        $result3 = mysqli_fetch_object($sqOthEnt);
        $variables['ReqApvAndEntApvOth'] = $result3->ReqApvAndEntApvOth ?: '0.00';
    }
    $variables['FromOtherApvButNotAssign'] = $variables['sprjReqApvAmountOth'] - $variables['ReqApvAndEntApvOth'];
    $variables['FromOtherImpsBalance'] = $variables['FromOtherApvButNotAssign'] + $variables['sprjReqPendingAmountOth'];

    // Transport queries
    $sqTransportReq = mysqli_query($con, "SELECT  SUM(CASE WHEN x.payreq_status = '1' THEN x.payreq_amt ELSE 0 END) AS sprjReqApvAmountT, SUM(CASE WHEN x.payreq_status NOT IN ('1', '6') THEN x.payreq_amt ELSE 0 END) AS sprjReqPendingAmountT   FROM `fin_all_pay_request` x  INNER JOIN `fin_payment_request_transporter` y ON y.payreq_id = x.pay_request_id   WHERE x.request_for LIKE 'Transport'   AND y.subprj_id = '$Sp_id' AND y.prjid = '$p_id'");
    if ($sqTransportReq) {
        $res = mysqli_fetch_object($sqTransportReq);
        $variables['sprjReqApvAmountT'] = $res->sprjReqApvAmountT ?: '0.0';
        $variables['sprjReqPendingAmountT'] = $res->sprjReqPendingAmountT ?: '0.0';
    }
    $sqTransportEnt = mysqli_query($con, "SELECT SUM(a.payreq_amt) AS ReqApvAmountT, SUM(d.payAssignAmnt) AS ReqApvAndEntApvT FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id INNER JOIN ( SELECT x.preqnum, y.payent_id, y.pay_rqst_id, y.paidamnt AS payAssignAmnt,y.prjctnm,y.subprjnm, x.pay_approval_stat FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_transporter y ON (x.id = y.payent_id) WHERE x.`trnscto` = 'Transporter' AND pay_approval_stat = '2' ) d ON d.pay_rqst_id = a.pay_request_id OR d.preqnum = a.pr_num WHERE a.payreq_status = '1' AND b.prjid = '$p_id' AND b.subprj_id = '$Sp_id' ");
    if ($sqTransportEnt) {
        $result4 = mysqli_fetch_object($sqTransportEnt);
        $variables['ReqApvAndEntApvT'] = $result4->ReqApvAndEntApvT ?: '0.00';
    }
    $variables['FromTransportApvButNotAssign'] = $variables['sprjReqApvAmountT'] - $variables['ReqApvAndEntApvT'];
    $variables['FromTransportImpsBalance'] = $variables['FromTransportApvButNotAssign'] + $variables['sprjReqPendingAmountT'];

    // Supplier queries
    $sqSuppReq = mysqli_query($con, "SELECT   SUM(CASE WHEN a.payreq_status = '1' THEN y.reqamt ELSE 0 END) AS sprjReqApvAmount,   SUM(CASE WHEN a.payreq_status NOT IN ('1', '6') THEN y.reqamt ELSE 0 END) AS sprjReqPendingAmount   FROM `fin_all_pay_request` a   INNER JOIN `fin_payment_request_supplier` x ON a.pay_request_id = x.payreq_id   INNER JOIN `fin_payment_request_supplier_pr` y ON x.id = y.splr_req_id AND x.payreq_id = y.payreq_id   WHERE x.`prjctnm` = '$p_id'   AND y.subprjid = '$Sp_id'");
    if ($sqSuppReq) {
        $res = mysqli_fetch_object($sqSuppReq);
        $variables['sprjreqApvAmountSupp'] = $res->sprjReqApvAmount ?: '0.0';
        $variables['sprjReqPendingAmountSupp'] = $res->sprjReqPendingAmount ?: '0.0';
    } else {
        $variables['sprjreqApvAmountSupp'] = '0.0';
        $variables['sprjReqPendingAmountSupp'] = '0.0';
    }
    $sqSupEnt = mysqli_query($con, "SELECT  SUM(a.reqamt) as subprjWiseReqAmnt, SUM(d.pr_paid_amnt) AS reqApvAmountSup  FROM `fin_payment_request_supplier_pr` a  INNER JOIN `fin_all_pay_request` c ON a.payreq_id = c.pay_request_id   INNER JOIN `fin_payment_request_supplier` b ON a.splr_req_id = b.id   INNER JOIN ( SELECT x.id, y.pay_rqst_id, x.preqnum, x.pay_approval_stat, y.pr_paid_amnt FROM `fin_payment_entry` x  INNER JOIN `fin_payment_entry_supplier` y ON x.id = y.payent_id  WHERE x.trnscto = 'Supplier' AND x.pay_approval_stat = '2' ) d ON d.pay_rqst_id = c.pay_request_id OR d.preqnum = c.pr_num   WHERE c.payreq_status = '1'  AND b.prjctnm = '$p_id'  AND a.subprjid = '$Sp_id'");
    if ($sqSupEnt) {
        $result3 = mysqli_fetch_object($sqSupEnt);
        $variables['ReqApvAndEntApvSupp'] = $result3->subprjWiseReqAmnt ?: '0.00';
    } else {
        $variables['ReqApvAndEntApvSupp'] = '0.00';
    }
    $variables['FromSuppApvButNotAssign'] = $variables['sprjreqApvAmountSupp'] - $variables['ReqApvAndEntApvSupp'];
    $variables['FromSuppImpsBalance'] = $variables['FromSuppApvButNotAssign'] + $variables['sprjReqPendingAmountSupp'];

    // Rent Payment request queries. 
    $sqRenReq = mysqli_query($con, "SELECT b.payreq_id,b.last_rnt_req_id, b.p_id, b.sp_id, SUM(CASE WHEN c.payreq_status NOT IN ('1', '6') THEN b.rate ELSE 0 END) AS sprjReqPendingAmount, SUM(CASE WHEN c.payreq_status IN ('1') THEN b.rate ELSE 0 END) AS sprjReqApvAmount FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id WHERE b.p_id = '$p_id' AND b.sp_id ='$Sp_id' GROUP BY b.last_rnt_req_id, b.p_id, b.sp_id ");
    if ($sqRenReq) {
        $res = mysqli_fetch_object($sqRenReq);
        if($res){
            $variables['sprjreqApvAmountRent'] = $res->sprjReqApvAmount ?: '0.0';  //sum_rate_in_1
            $variables['sprjReqPendingAmountRent'] = $res->sprjReqPendingAmount ?: '0.0';  //sum_rate_not_in_1_and_6
        }
    } else {
        $variables['sprjreqApvAmountRent'] = '0.0';
        $variables['sprjReqPendingAmountRent'] = '0.0';
    }
    $sqRentEnt = mysqli_query($con, "SELECT SUM(b.rate) as subprjWiseReqAmnt, SUM(d.paid_rent_amt) as totPaidEntAmt FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id INNER JOIN (SELECT x.payent_id, y.preqnum, x.pay_rqst_id, x.paid_rent_amt, y.pay_approval_stat FROM fin_payment_entry_rent x INNER JOIN fin_payment_entry y ON x.payent_id = y.id WHERE y.pay_approval_stat = '2' ) d ON d.pay_rqst_id = b.payreq_id OR c.pr_num = d.preqnum WHERE c.payreq_status = '1' AND b.p_id='$p_id' AND b.sp_id= '$Sp_id'");    // below on is commented becuase of there is an issue in Rent payemtn entry 
    if ($sqRentEnt) {
        $result3 = mysqli_fetch_object($sqRentEnt);
        $variables['ReqApvAndEntApvRent'] = $result3->subprjWiseReqAmnt ?: '0.00';
    } else {
        $variables['ReqApvAndEntApvRent'] = '0.00';
    }
    $variables['FromRentApvButNotAssign'] = $variables['sprjreqApvAmountRent'] - $variables['ReqApvAndEntApvRent'];
    $variables['FromRentImpsBalance'] = $variables['FromRentApvButNotAssign'] + $variables['sprjReqPendingAmountRent'];


    // Expense Payment request By me queries. 
    $sqExpBymeReq = mysqli_query($con, "SELECT  SUM(CASE WHEN a.is_approve_show NOT IN ('3', '6') THEN a.total_amount ELSE 0 END) AS sprjReqPendingAmount, SUM(CASE WHEN a.is_approve_show = '3' THEN a.total_amount ELSE 0 END) AS sprjReqApvAmount FROM exp_payment_request a WHERE a.project_id='$p_id' AND a.sub_project_id='$Sp_id' GROUP BY a.project_id, a.sub_project_id ");

    if ($sqExpBymeReq) {
        $res = mysqli_fetch_object($sqExpBymeReq);
        $variables['sprjreqApvAmountExpByMe'] = $res->sprjReqApvAmount ?: '0.0';  //sum_rate_in_1
        $variables['sprjReqPendingAmountExpByMe'] = $res->sprjReqPendingAmount ?: '0.0';  //sum_rate_not_in_1_and_6
    } else {
        $variables['sprjreqApvAmountExpByMe'] = '0.0';
        $variables['sprjReqPendingAmountExpByMe'] = '0.0';
    }
    $sqExpByMeEnt = mysqli_query($con, "SELECT  SUM(a.total_amount) AS totReqApvAmountExp, SUM(d.paid_exp_amt) AS totPaidEntAmt FROM exp_payment_request a INNER JOIN (SELECT x.payent_id, y.preqnum, x.pay_rqst_id, x.prjct, x.sub_prjct, x.paid_exp_amt, y.pay_approval_stat FROM fin_payment_entry_expense x INNER JOIN fin_payment_entry y ON x.payent_id = y.id WHERE y.pay_approval_stat = '2' ) d ON (a.id = d.pay_rqst_id OR a.req_no = d.preqnum) WHERE a.is_approve_show = '3' AND a.project_id='$p_id' AND a.sub_project_id= '$Sp_id'");    // below on is 
    if ($sqExpByMeEnt) {
        $result3 = mysqli_fetch_object($sqExpByMeEnt);
        $variables['ReqApvAndEntApvExpByMe'] = $result3->totPaidEntAmt ?: '0.00';
    } else {
        $variables['ReqApvAndEntApvExpByMe'] = '0.00';
    }
    $variables['FromExpByMeApvButNotAssign'] = $variables['sprjreqApvAmountExpByMe'] - $variables['ReqApvAndEntApvExpByMe'];
    $variables['FromExpByMeImpsBalance'] = $variables['FromExpByMeApvButNotAssign'] + $variables['sprjReqPendingAmountExpByMe'];
    
    
    // Cheque processing Payment request
    $sqCheqReq = mysqli_query($con, "SELECT a.chq_rqentryid, a.pono, a.project, SUM(CASE WHEN b.aprvl_status NOT IN ('3', '4') THEN b.amount ELSE 0 END) AS sprjReqPendingAmount, SUM(CASE WHEN b.aprvl_status = '3' THEN b.amount ELSE 0 END) AS sprjReqApvAmount, c.po_no, c.sp_id FROM chq_rqentry_apnd a INNER JOIN chq_rqentry b ON a.chq_rqentryid = b.id INNER JOIN prj_po_order c ON a.pono = c.po_no WHERE a.project = '$p_id' AND c.sp_id = '$Sp_id'  GROUP BY a.chq_rqentryid, a.pono, a.project, c.po_no, c.sp_id");

    if ($sqCheqReq) {
        $res = mysqli_fetch_object($sqCheqReq);
        $variables['sprjreqApvAmountCheq'] = $res->sprjReqApvAmount ?: '0.0';  //sum_rate_in_1
        $variables['sprjReqPendingAmountCheq'] = $res->sprjReqPendingAmount ?: '0.0';  //sum_rate_not_in_1_and_6
    } else {
        $variables['sprjreqApvAmountCheq'] = '0.0';
        $variables['sprjReqPendingAmountCheq'] = '0.0';
    }
    $sqCheqEnt = mysqli_query($con, "SELECT SUM( b.amount)  AS totReqApvAmountChq,SUM(d.paid_amnt) AS totPaidEntAmt FROM chq_rqentry_apnd a INNER JOIN chq_rqentry b ON a.chq_rqentryid = b.id INNER JOIN prj_po_order c ON a.pono = c.po_no INNER JOIN (SELECT x.payent_id,x.pay_rqst_id,x.req_no, x.chqno,x.paid_amnt,y.preqnum,y.pay_approval_stat FROM `fin_payment_entry_chq` x INNER JOIN fin_payment_entry y ON (x.payent_id = y.id) WHERE y.pay_approval_stat='2') d ON (d.pay_rqst_id = a.chq_rqentryid OR d.chqno = b.chquniqnm) WHERE b.aprvl_status='3' AND a.project = '$p_id' AND c.sp_id = '$Sp_id'");    // below on is 
    if ($sqCheqEnt) {
        $result3 = mysqli_fetch_object($sqCheqEnt);
        $variables['ReqApvAndEntApvCheq'] = $result3->totPaidEntAmt ?: '0.00';
    } else {
        $variables['ReqApvAndEntApvCheq'] = '0.00';
    }
    $variables['FromCheqApvButNotAssign'] = $variables['sprjreqApvAmountCheq'] - $variables['ReqApvAndEntApvCheq'];
    $variables['FromCheqImpsBalance'] = $variables['FromCheqApvButNotAssign'] + $variables['sprjReqPendingAmountCheq'];
    
    // LC processing Pyament REquest 
    $sqLCReq = mysqli_query($con, "SELECT SUM(CASE WHEN a.aprv_status NOT IN ('3', '10','11','12') THEN b.amnt ELSE 0 END) AS sprjReqPendingAmount, SUM(CASE WHEN a.aprv_status = '3' THEN b.amnt ELSE 0 END) AS sprjReqApvAmount FROM `fin_lcr` a INNER JOIN `fin_lcr_po_dtls` b ON (a.id = b.lcr_id) INNER JOIN `prj_po_order` c ON (b.po_no = c.id AND a.pr_id = c.prj_id) WHERE a.pr_id = '$p_id' AND c.sp_id = '$Sp_id' GROUP BY a.pr_id, c.sp_id ");

    if ($sqLCReq) {
        $res = mysqli_fetch_object($sqLCReq);
        $variables['sprjreqApvAmountLC'] = $res->sprjReqApvAmount ?: '0.0';  //sum_rate_in_1
        $variables['sprjReqPendingAmountLC'] = $res->sprjReqPendingAmount ?: '0.0';  //sum_rate_not_in_1_and_6
    } else {
        $variables['sprjreqApvAmountLC'] = '0.0';
        $variables['sprjReqPendingAmountLC'] = '0.0';
    }
    $sqLCEnt = mysqli_query($con, "SELECT SUM(b.amnt) AS totReqApvAmountLCE ,SUM(d.total_amt) AS totPaidEntAmt FROM `fin_lcr` a INNER JOIN `fin_lcr_po_dtls` b ON (a.id = b.lcr_id) INNER JOIN `prj_po_order` c ON (b.po_no = c.id AND a.pr_id = c.prj_id) INNER JOIN (SELECT y.payent_id,y.lc_id,y.transc_amt,y.total_amt, x.preqnum,x.pay_approval_stat FROM `fin_payment_entry_lc` y INNER JOIN `fin_payment_entry` x ON (x.id = y.payent_id) WHERE x.pay_approval_stat='2') d ON (d.lc_id = a.id OR d.preqnum = a.lcrno) WHERE a.aprv_status='3' AND a.pr_id = '$p_id' AND c.sp_id = '$Sp_id'");    // below on is 
    if ($sqLCEnt) {
        $result3 = mysqli_fetch_object($sqLCEnt);
        $variables['ReqApvAndEntApvLC'] = $result3->totPaidEntAmt ?: '0.00';
    } else {
        $variables['ReqApvAndEntApvLC'] = '0.00';
    }
    $variables['FromLCApvButNotAssign'] = $variables['sprjreqApvAmountLC'] - $variables['ReqApvAndEntApvLC'];
    $variables['FromLCImpsBalance'] = $variables['FromLCApvButNotAssign'] + $variables['sprjReqPendingAmountLC'];


    // Calculate overall balances
    $variables['sprjReqApvButNotAsignAmount'] = $variables['FromVendApvButNotAssign'] + $variables['FromOtherApvButNotAssign'] + $variables['FromTransportApvButNotAssign'] + $variables['FromSuppApvButNotAssign'] + $variables['FromRentApvButNotAssign'] +  $variables['FromExpByMeApvButNotAssign'] + $variables['FromCheqApvButNotAssign'] + $variables['FromLCApvButNotAssign'];

    $variables['sprjReqPendingAmount'] = $variables['sprjReqPendingAmountV'] + $variables['sprjReqPendingAmountOth'] + $variables['sprjReqPendingAmountSupp'] + $variables['sprjReqPendingAmountT'] + $variables['sprjReqPendingAmountRent'] + $variables['sprjReqPendingAmountExpByMe'] + $variables['sprjReqPendingAmountCheq'] + $variables['sprjReqPendingAmountLC'];

    $variables['OverallPaidBalanceSubPrjBasis'] = $variables['ReqApvAndEntApv'] + $variables['ReqApvAndEntApvOth'] + $variables['ReqApvAndEntApvT'] + $variables['ReqApvAndEntApvSupp'] + $variables['ReqApvAndEntApvRent'] + $variables['ReqApvAndEntApvExpByMe'] + $variables['ReqApvAndEntApvCheq'] + $variables['ReqApvAndEntApvLC'];

    $variables['OverallImpsBalanceSubPrjBasis'] = $variables['FromVendImpsBalance'] + $variables['FromOtherImpsBalance'] + $variables['FromTransportImpsBalance'] + $variables['FromSuppImpsBalance'] + $variables['FromRentImpsBalance'] + $variables['FromExpByMeImpsBalance'] + $variables['FromCheqImpsBalance'] + $variables['FromLCImpsBalance'];

    $sprjCrBalanceQ = mysqli_query($con, "SELECT sum(b.coll_amount) as collection_amount FROM `prj_billprint_ei` a INNER JOIN coll_collection b ON (a.EI_inv_no = b.EI_invoice_no) WHERE a.EI_inv_no != '' AND b.collection_approve = '7' AND a.sp_id = '$Sp_id' AND a.project_id = '$p_id' GROUP BY a.sp_id");

    if($sprjCrBalanceQ) {
        $result = mysqli_fetch_object($sprjCrBalanceQ);  // Fetch the result directly as an object
        if ($result) {
            $variables['totalCollAmt'] = $result->collection_amount;  // Assign the collection amount to the variable
        } else {
            $variables['totalCollAmt'] = 0;  // In case no rows are returned, set to 0
        }
    }
    
    $sprjWiseDRCRBalance = ($variables['totalCollAmt'] - $variables['OverallPaidBalanceSubPrjBasis']);
    $variables['sprjWiseDRCRBalance'] = $sprjWiseDRCRBalance . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ' Cr');
    
    $OverAllBalance = ($sprjWiseDRCRBalance - $variables['OverallImpsBalanceSubPrjBasis']) + $variables['credit_amount'];
    $variables['GrandTotSuprjBalance'] = $OverAllBalance . ($OverAllBalance < 0 ? ' Dr' : ' Cr');
    
 
    // Return response
    echo json_encode($variables);
} else if ($action == "SubPrjCrlView") {
    $cr_limit_id = $_POST['invid'];
    $subPrjId = $_POST['p_no'];
    $prjnmId = $_POST['j_o_no'];

    // Fetch project credit limit details
    $qry = mysqli_query($con, "SELECT * FROM `project_cr_limit` WHERE `id` = '$cr_limit_id'");
    $data = mysqli_fetch_object($qry);
    $rows = mysqli_num_rows($qry);
    if ($rows <= 0) {
        echo "<h3 class='text-center'>No data found</h3>";
    } else {
        $stageNo = $data->stageNo;
        $statusLi = $data->status;
        $created_by23 = $data->created_by;

        // Fetch project name
        $subprjname = $db->shownamefromidAlt('spname', 'prj_subproject', "id=$data->sprjid");
        $project_name = $db->shownamefromidAlt('pname', 'prj_project', "id=$data->project_id");

        // Fetch history
        $qry_history = mysqli_query($con, "SELECT * FROM `project_cr_limit_history` WHERE `ref_id` = '$cr_limit_id'"); ?>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body" style="padding:16px 0px 0px 0px !important">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Project Name</label>
                            <input type="text" id="project_name" name="project_name" class="form-control" value="<?php echo $project_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Sub-Project Name</label>
                            <input type="text" id="Suproject_name" name="Suproject_name" class="form-control" value="<?php echo $subprjname; ?>" readonly>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prj_val">Sub-Project Value</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="prj_val" name="prj_val" class="form-control" value="<?php echo $data->Orginal_value; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_prcnt">Credit Percentage</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                <input type="text" id="credit_prcnt" name="credit_prcnt" class="form-control" value="<?php echo $data->credit_prcnt; ?>%" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_amount">Credit Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="credit_amount" name="credit_amount" class="form-control" value="<?php echo $data->credit_amount; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="stdate">From Date</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="stdate" name="stdate" class="form-control" value="<?php echo $data->form_date; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="endate">To Date (Expiry Date)</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="endate" name="endate" class="form-control" value="<?php echo $data->exp_date; ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head  clearfix  bg-dark">
                <h5 class=" fw-bolder ml-1">Action History</h5>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 187px; overflow-y: auto;">
                    <table id="approvalHistoryTable" class="table table-bordered">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Remark</th>
                                <th class="text-center">Approved By</th>
                                <th class="text-center">Approved Date</th>
                                <th class="text-center">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            while ($history = mysqli_fetch_object($qry_history)) {

                                $approve_by = $history->approve_by;
                                $fullanme = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$approve_by");
                                $status = $history->status;
                                if ($status == 1) {
                                    $messg = "Finally Approved";
                                    $color = "Green";
                                } else if ($status == 0) {
                                    $messg =  "Pending";
                                    $color = "#ffb019";
                                } else if ($status == 6) {
                                    $messg = "Rejected";
                                    $color = "darkred";
                                } else if ($status == 4) {
                                    $messg = "Hold";
                                    $color = "#fb506e";
                                } else {
                                    $messg = "passed";
                                    $color = "darkblue";
                                }
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    <td class="text-center"><?php echo $history->msg; ?></td>
                                    <td class="text-center"><?php echo $history->remark; ?></td>
                                    <td class="text-center"><?php echo $fullanme; ?></td>
                                    <td class="text-center"><?php echo $history->approve_date; ?></td>
                                    <td class="text-center"><?php echo $history->appv_ip; ?></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> 
        <?php
    }
} else if ($action == "jo_details"){
    $j_no = $_POST['j_no'];
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'];
    $v_id = $_POST['v_id'];

    $jobalanceQ = mysqli_query($con, "SELECT a.id, a.proj_id, a.vendor, a.uniqval, a.jon,a.joborder_type, a.second_stage_approve, b.id, b.sub_proj_id, b.work_descp, SUM(b.total) AS Joval FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$v_id' AND a.proj_id='$p_id' AND b.sub_proj_id='$Sp_id' AND a.jon='$j_no' GROUP BY a.jon");

    $result = mysqli_fetch_object($jobalanceQ);
    if ($result) {  
        $jobOrderValue = $result->Joval ?: '0.00';
        $uniCode = $result->uniqval;
        $joborder_type = $result->joborder_type;
    } else {
        $jobOrderValue = '0.00';
        $uniCode = 0;
        $joborder_type = 0;
    }
    echo json_encode(array('uniCode' => $uniCode, 'joborder_type' => $joborder_type,'jobOrderValue' => $jobOrderValue ));
} else if ($action == 'sprjDtlsview') {
    $BalanceAmountSubprj = $_POST['invid'];
    $sprjReqApvAmount = $_POST['extraSend'];

    $sprjReqPendingAmount = $_POST['j_o_no'];

    $prjnm = $_POST['p_no'];
    $subPrj = $_POST['usrtype'];

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $spname = $re2->spname;
    ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr style="color:black">
                                <td>
                                    <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                    <strong>Sub-Project Name:- <?php echo $spname; ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">

                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                     
                        <tr class="">
                            <th style="">Total Inprocess Amount pending for approve</th>
                            <th style="text-align: right;color:chocolate"><?php echo '₹' . number_format($sprjReqPendingAmount, 2); ?></th>
                        </tr>
                        <tr class="">
                            <th style="">Total Approved Amount Pending for Final Assign</th>
                            <th style="text-align: right;color:brown"><?php echo '₹' . number_format($sprjReqApvAmount, 2); ?></th>
                        </tr>
                        <tr class="">
                            <th style="">Total Blocked Amount for this Sub-Project</th>
                            <th style="text-align: right;color:red"><?php echo '₹' . number_format($BalanceAmountSubprj, 2); ?></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    <?php
} else if ($action == 'sprjDRCRDtlsview') {
    $sprjDRCRbalance = $_POST['invid'];
    $sprjOveralCollection = $_POST['extraSend'];
    $sprjOveralPaidAmount = $_POST['j_o_no'];
    $prjnm = $_POST['p_no'];
    $subPrj = $_POST['usrtype'];

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $spname = $re2->spname;
    ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr style="color:black">
                                <td>
                                    <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                    <strong>Sub-Project Name:- <?php echo $spname; ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Types</th>
                            <th class="text-center">Dr/Cr</th>
                            <th class="text-center">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td>Total Payment Paid Amount (Dr)</td>
                            <td style="text-align: right; color: chocolate;">
                                <?php echo '₹' . number_format($sprjOveralPaidAmount, 2); ?>
                            </td>
                            <td>
                                <input type="button" class="form-control btn btn-linkedin" value="Details" 
                                        onclick="extractDetails('sprjOveralPaidAmount', 'getSubdetails')"
                                        data-toggle="modal" 
                                        data-target="#myModal69" />
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td>Total Income Balance from Collection (Cr)</td>
                            <td style="text-align: right; color: cornflowerblue;">
                                <?php echo '₹' . number_format($sprjOveralCollection, 2); ?>
                            </td>
                            <td>
                                <input type="button" class="form-control btn btn-linkedin" value="Details" 
                                        onclick="extractDetails('sprjOveralCollection', 'getSubdetails')"
                                        data-toggle="modal" 
                                        data-target="#myModal69" />
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td>Overall Debit/Credit Balance</td>
                            <td  style="text-align: right; font-weight: bold; color: <?php echo $sprjDRCRbalance >= 0 ? 'green' : 'red'; ?>">
                                <?php echo '₹' . number_format($sprjDRCRbalance, 2); ?>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php
} else if ($action == 'getSubdetails') {
    error_reporting(E_ALL); 
    ini_set('display_errors', 1);
    $prjnm = $_POST['p_no'];
    $subPrj = $_POST['invid'];
    $subdtlstype = $_POST['usrtype'];
    
    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'"); 
    $spname = $re2->spname; ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <strong>Sub-Project Name:- <?php echo $spname; ?></strong>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <style>
            /* Ensure table has a defined height for scrolling */
            #table-container {
                max-height: 400px; 
                overflow-y: auto;
            }

            #example2 thead th {
                position: sticky;
                top: 0;
                background-color: #f8f9fa; 
                color: #000; 
                z-index: 1; 
                border-bottom: 2px solid #ddd; 
                padding: 8px; 
            }
        </style>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <?php if ($subdtlstype == 'sprjOveralPaidAmount') {
                // Execute queries                
                $sql34Vendor = mysqli_query($con, "SELECT x.payreq_id,z.request_for,y.vreqnum, x.prjnm,y.subprjid, z.payreq_dt, z.payreq_amt, z.payreq_status,subquery.payentid,subquery.prqid,subquery.sec_apprv_date,subquery.ReqApvAndEntApv,z.payreq_by_id FROM `fin_payment_request_vendor_subprj` y INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id INNER JOIN (SELECT u.id as payentid, u.preqnum AS prnument, v.pay_rqst_id AS prqid, u.pay_approval_stat as paymentEntstatus,v.paid_amnt as ReqApvAndEntApv,u.sec_apprv_date FROM fin_payment_entry u INNER JOIN fin_payment_entry_vendor v ON u.id = v.payent_id ) subquery ON (subquery.prnument = y.vreqnum OR subquery.prqid = y.payreqid) WHERE y.subprjid='$subPrj' AND x.prjnm = '$prjnm' AND z.payreq_status ='1' AND subquery.paymentEntstatus = '2'"); //maping done from request


                $sql34Other = mysqli_query($con, "SELECT y.payreq_id, x.request_for, y.oreqnum, y.prjid, y.subprj_id, y.prtclr, x.payreq_dt, x.payreq_amt, x.payreq_status, subquery.payentid, subquery.prqid, subquery.sec_apprv_date, subquery.ReqApvAndEntApv, x.payreq_by_id FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id INNER JOIN ( SELECT u.id as payentid, u.preqnum AS prnument, v.pay_rqst_id AS prqid, u.pay_approval_stat as paymentEntstatus, u.sec_apprv_date, v.paid_othr_amt as ReqApvAndEntApv FROM fin_payment_entry u INNER JOIN fin_payment_entry_others v ON u.id = v.payent_id ) subquery ON (subquery.prnument = y.oreqnum OR subquery.prqid = y.payreq_id) WHERE x.request_for LIKE 'Others' AND y.subprj_id = '$subPrj' AND y.prjid='$prjnm' AND x.payreq_status='1' AND subquery.paymentEntstatus='2'");  // mapping done from request

                $sql34Trans = mysqli_query($con, "SELECT a.pay_request_id,a.request_for,a.pr_num, b.prjid, b.subprj_id,a.payreq_dt,a.payreq_amt,a.payreq_status, d.payent_id,d.pay_rqst_id,d.sec_apprv_date, d.ReqApvAndEntApv,a.payreq_by_id FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id INNER JOIN ( SELECT x.preqnum, y.payent_id, y.pay_rqst_id, y.paidamnt as ReqApvAndEntApv,y.prjctnm,y.subprjnm, x.pay_approval_stat,x.sec_apprv_date FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_transporter y ON (x.id = y.payent_id) WHERE x.`trnscto` = 'Transporter' AND pay_approval_stat = '2' ) d ON d.pay_rqst_id = a.pay_request_id OR d.preqnum = a.pr_num WHERE a.payreq_status = '1' AND b.prjid = '$prjnm' AND b.subprj_id = '$subPrj'");  // mapping done from request

                $sql34Suplr = mysqli_query($con, "SELECT a.payreq_id, c.request_for,c.pr_num,b.prjctnm, a.subprj, a.subprjid,c.payreq_dt, a.reqamt as subprjWiseReqAmnt, c.payreq_amt as totReqAmnt, c.payreq_status , d.id as payent_id, d.pay_rqst_id, d.sec_apprv_date,d.ReqApvAndEntApv,c.payreq_by_id FROM fin_payment_request_supplier_pr a INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id INNER JOIN fin_payment_request_supplier b ON a.splr_req_id = b.id INNER JOIN ( SELECT x.id, y.pay_rqst_id, x.preqnum, x.pay_approval_stat, y.pr_paid_amnt as ReqApvAndEntApv, x.sec_apprv_date FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id WHERE x.trnscto = 'Supplier' AND x.pay_approval_stat = '2' ) d ON d.pay_rqst_id = c.pay_request_id OR d.preqnum = c.pr_num WHERE c.payreq_status = '1' AND b.prjctnm = '$prjnm'  AND a.subprjid = '$subPrj'"); // mapping with sub-request payment table done
                
                $sql34Rent = mysqli_query($con, "SELECT b.payreq_id, c.request_for,c.pr_num,b.p_id, b.sp_id,c.payreq_dt,b.rate AS payreq_amt,c.payreq_status,d.payent_id,d.pay_rqst_id, d.sec_apprv_date,d.paid_rent_amt AS ReqApvAndEntApvTot,b.rate AS ReqApvAndEntApv,c.payreq_by_id FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id INNER JOIN (SELECT x.payent_id, y.preqnum, x.pay_rqst_id, x.paid_rent_amt, y.sec_apprv_date, y.pay_approval_stat FROM fin_payment_entry_rent x INNER JOIN fin_payment_entry y ON x.payent_id = y.id WHERE y.pay_approval_stat = '2' ) d ON d.pay_rqst_id = b.payreq_id OR c.pr_num = d.preqnum WHERE c.payreq_status = '1' AND b.p_id='$prjnm' AND b.sp_id= '$subPrj'"); /// Hear in this in rent request there is not possible to fetch the amount of payment assignment subproject wise becuase there is a total rentpayment reqeust amount present in table so i have taken payment request table amount sub.prj wise
                
                $sql34Expe = mysqli_query($con, "SELECT a.id, a.req_no AS pr_num, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS payreq_amt,a.req_by AS payreq_by_id,a.created_on AS payreq_dt, d.payent_id, d.preqnum, d.pay_rqst_id,  d.paid_exp_amt AS ReqApvAndEntApv, d.pay_approval_stat,d.sec_apprv_date,d.trnscto AS request_for FROM exp_payment_request a  INNER JOIN (SELECT x.payent_id, y.preqnum, x.pay_rqst_id, x.prjct, x.sub_prjct, x.paid_exp_amt, y.pay_approval_stat,y.sec_apprv_date,y.trnscto  FROM fin_payment_entry_expense x INNER JOIN fin_payment_entry y ON x.payent_id = y.id WHERE y.pay_approval_stat = '2' ) d ON  (a.id = d.pay_rqst_id OR a.req_no = d.preqnum) WHERE a.is_approve_show = '3' AND a.project_id='$prjnm' AND a.sub_project_id= '$subPrj'"); /// mapping done .
                
                $sql34Cheq = mysqli_query($con, "SELECT a.chq_rqentryid, a.pono, a.project,b.aprvl_status,b.chquniqnm AS pr_num, b.amount AS payreq_amt,b.enteredby AS payreq_by_id,b.entrydate as payreq_dt, c.po_no, c.sp_id,d.payent_id,d.pay_rqst_id,d.paid_amnt AS ReqApvAndEntApv,d.preqnum,d.chqno,d.pay_approval_stat,d.trnscto AS request_for,d.sec_apprv_date FROM chq_rqentry_apnd a INNER JOIN chq_rqentry b ON a.chq_rqentryid = b.id INNER JOIN prj_po_order c ON a.pono = c.po_no INNER JOIN (SELECT x.payent_id,x.pay_rqst_id,x.req_no, x.chqno,x.paid_amnt,y.preqnum,y.pay_approval_stat,y.trnscto,y.sec_apprv_date FROM `fin_payment_entry_chq` x INNER JOIN fin_payment_entry y ON (x.payent_id = y.id) WHERE y.pay_approval_stat='2') d ON (d.pay_rqst_id = a.chq_rqentryid OR d.chqno = b.chquniqnm) WHERE b.aprvl_status='3' AND a.project = '$prjnm' AND c.sp_id = '$subPrj' "); /// mapping done but there is an issue which is payment assignment not done in erp or payment entry table do not have any signle data.
                
                $sql34LCR = mysqli_query($con, "SELECT a.id,a.pr_id,a.lcrno AS pr_num,a.enter_by AS payreq_by_id,a.dt AS payreq_dt,c.sp_id,a.aprv_status, b.amnt AS payreq_amt,d.payent_id,d.lc_id, d.preqnum,d.transc_amt,d.total_amt AS ReqApvAndEntApv,d.pay_approval_stat,d.trnscto as request_for,d.sec_apprv_date FROM `fin_lcr` a INNER JOIN `fin_lcr_po_dtls` b ON (a.id = b.lcr_id) INNER JOIN `prj_po_order` c ON (b.po_no = c.id AND a.pr_id = c.prj_id) INNER JOIN (SELECT y.payent_id,y.lc_id,y.transc_amt,y.total_amt, x.preqnum,x.pay_approval_stat,x.sec_apprv_date,x.trnscto FROM `fin_payment_entry_lc` y INNER JOIN `fin_payment_entry` x ON (x.id = y.payent_id) WHERE x.pay_approval_stat='2') d ON (d.lc_id = a.id OR d.preqnum = a.lcrno) WHERE a.aprv_status='3' AND a.pr_id = '$prjnm' AND c.sp_id = '$subPrj'  "); /// mapping done .
                

                if (!$sql34Vendor || !$sql34Other || !$sql34Trans || !$sql34Suplr || !$sql34Rent || !$sql34Expe || !$sql34Cheq || !$sql34LCR) {
                    die("Query failed: " . mysqli_error($con));
                }
                ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="background-color:darkkhaki;">Sl. No.</th>
                            <th class="text-center" style="background-color:darkkhaki;">Request For</th>
                            <th class="text-center" style="background-color:darkkhaki;">Request Number</th>
                            <th class="text-center" style="background-color:darkkhaki;">Request Date</th>
                            <th class="text-center" style="background-color:darkkhaki;">Request Amount</th>
                            <th class="text-center" style="background-color:darkkhaki;">Pay Assign Date</th>
                            <th class="text-center" style="background-color:darkkhaki;">Pay Assign Amount</th>
                            <th class="text-center" style="background-color:darkkhaki;">Request By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 0;
                        $grandTotalAssign = 0;

                        function generateRows($queryResult, $dateFormat, &$totalPayReqGroup, &$totalAssignGroup, &$grandTotalPayReq, &$grandTotalAssign) {
                            global $db;
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->vreqnum) ? $row->vreqnum : (isset($row->oreqnum) ? $row->oreqnum : $row->pr_num);
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
                                $sec_apprv_date = date($dateFormat, strtotime($row->sec_apprv_date));
                                $ReqApvAndEntApv = $row->ReqApvAndEntApv;
                                $payreq_by_id = $row->payreq_by_id;
                                $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$payreq_by_id");

                                // Increment totals
                                $totalPayReqGroup += $payreq_amt;
                                $totalAssignGroup += $ReqApvAndEntApv;

                                // Add to grand totals
                                $grandTotalPayReq += $payreq_amt;
                                $grandTotalAssign += $ReqApvAndEntApv;
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo $payreqnum; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-right"><?php echo number_format($payreq_amt, 2); ?></td>
                                    <td class="text-center"><?php echo $sec_apprv_date; ?></td>
                                    <td class="text-right"><?php echo number_format($ReqApvAndEntApv, 2); ?></td>
                                    <td class="text-left"><?php echo $fullname; ?></td>
                                </tr>
                                <?php
                            }
                            if (mysqli_num_rows($queryResult) > 0) {
                                ?>
                                <tr>
                                    <td colspan="4" class="text-right"> Total From <?php echo $request_for; ?></td>
                                    <td class="text-right" style="font-weight:bold;"><?php echo number_format($totalPayReqGroup, 2); ?></td>
                                    <td></td>
                                    <td class="text-right" style="font-weight:bold;"><?php echo number_format($totalAssignGroup, 2); ?></td>
                                    <td></td>
                                </tr>
                                <?php
                            }
                        }
                        generateRows($sql34Vendor, $dateFormat, $totl34Vendor, $totl34Vendor2, $grandTotalPayReq, $grandTotalAssign);
                        generateRows($sql34Other, $dateFormat, $totl34Other, $totl34Other2, $grandTotalPayReq, $grandTotalAssign);
                        generateRows($sql34Trans, $dateFormat, $totl34Trans, $totl34Trans2, $grandTotalPayReq, $grandTotalAssign);
                        generateRows($sql34Suplr, $dateFormat, $totl34Suplr, $totl34Suplr2, $grandTotalPayReq, $grandTotalAssign);
                        generateRows($sql34Rent, $dateFormat, $totl34Rent, $totl34Rent2, $grandTotalPayReq, $grandTotalAssign);
                        generateRows($sql34Expe, $dateFormat, $totl34Expe, $totl34Expe2, $grandTotalPayReq, $grandTotalAssign);
                        generateRows($sql34Cheq, $dateFormat, $totl34Cheq, $totl34Cheq2, $grandTotalPayReq, $grandTotalAssign);
                        generateRows($sql34LCR, $dateFormat, $totl34LCR, $totl34LCR2, $grandTotalPayReq, $grandTotalAssign);
                        ?>
                        <tr>
                            <td colspan="4" class="text-right" style="font-weight:bold;">Grand Total</td>
                            <td class="text-right" style="font-weight:bold;"><?php echo number_format($grandTotalPayReq, 2); ?></td>
                            <td></td>
                            <td class="text-right" style="font-weight:bold;"><?php echo number_format($grandTotalAssign, 2); ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            <?php 
            } else if($subdtlstype == 'sprjOveralCollection') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="background-color:darkkhaki;">Sl. No.</th>
                            <th class="text-center" style="background-color:darkkhaki;">Organisation </th>
                            <th class="text-center" style="background-color:darkkhaki;">EI Invoice No. </th>
                            <th class="text-center" style="background-color:darkkhaki;">EI Invoice Date</th>
                            <th class="text-center" style="background-color:darkkhaki;">Collection Date</th>
                            <th class="text-center" style="background-color:darkkhaki;">Collection Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalCollection = 0;
                        $sl=0;
                        $sqlcolldf = mysqli_query($con, "SELECT a.id,a.project_id,a.sp_id,a.client_id,a.org_id,a.billing_from,a.EI_inv_no,a.EI_invoice_date,b.id,b.pay_collec_id,b.EI_invoice_no,b.coll_date,b.coll_amount FROM `prj_billprint_ei` a INNER JOIN coll_collection b ON (a.EI_inv_no = b.EI_invoice_no) WHERE a.EI_inv_no != '' AND b.collection_approve = '7' AND a.sp_id = '$subPrj' AND a.project_id = '$prjnm'");
                        if (mysqli_num_rows($sqlcolldf) > 0) {
                            while ($result24 = mysqli_fetch_assoc($sqlcolldf)) {
                                $sl++;
                                $org_id = $result24['org_id'];
                                $orgname = $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$org_id");	
                                $EI_inv_no = $result24['EI_inv_no'];	
                                $EI_invoice_date = $result24['EI_invoice_date'];	
                                $coll_date = $result24['coll_date'];
                                $coll_date = date($dateFormat, strtotime($coll_date));
                                $coll_amount = $result24['coll_amount']; 
                                $grandTotalCollection += $coll_amount; ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $orgname; ?></td>
                                    <td class="text-center"><?php echo $EI_inv_no; ?></td>
                                    <td class="text-center"><?php echo $EI_invoice_date; ?></td>
                                    <td class="text-center"><?php echo $coll_date; ?></td>
                                    <td class="text-right"><?php echo $coll_amount; ?></td>
                                </tr>
                                <?php
                            }
                        } ?>
                        <tr>
                            <td colspan="5" class="text-right" style="font-weight:bold;">Grand Total</td>
                            <td class="text-right" style="font-weight:bold;"><?php echo number_format($grandTotalCollection, 2); ?></td>
                        </tr>
                    </tbody>
                </table>
            <?php    
            }?>
        </div>
    </div>
    <?php
}