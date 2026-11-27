<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: pdfdownload.php
# About Page: This page is used for PDF download for Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2021-12-17
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, crmwtp_dispatch_details, etc
//======================================================================================

error_reporting(0);
require_once('html2pdf/html2pdf.class.php');
//require_once 'PHPMailer-master/class.phpmailer.php';
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

function getSubtypeIds($lnkwith)
{
	$subtypeIds = [];
	$recordSet = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE '%$lnkwith%'");

	if ($recordSet) {
		while ($row = $recordSet->fetch_assoc()) {
			$subtypeIds[] = $row['id'];
		}
	} else {
		return "Query Error";
	}
	return implode(',', $subtypeIds);
}


$lnkwith = 'mstr_emp';
$Empsubtypes = getSubtypeIds($lnkwith);
$array = explode(',', $Empsubtypes);
$array[] = 38;
$Empsubtypes2 = implode(',', $array);

if (isset($_POST['action']) && $_POST['action'] == "allList4ledgr") {
	//echo'<pre>';print_r($_POST);echo"</pre>";exit();
	include_once("../mpdf/mpdf/mpdf.php");
	$orgns = $_REQUEST['organisation_id'];
	$fmdate = $_REQUEST['frm_date'];
	$fdts = date("Y-m-d", strtotime($fmdate));
	$todate = $_REQUEST['t_date'];
	$tdts = date("Y-m-d", strtotime($todate));

	if ($orgns == 1000) {
		$orgnname="All";
		$orgstmt="";
		$orgstmt1  ="";
		$orgstmt2  ="";
		$orgstmt3  ="";
		$orgstmt4  ="";
		$orgstmt5  ="";
		$orgstmt6  ="";
		$orgstmt7  ="";
		$orgstmt8  ="";
		$orgstmt9  ="";
		$orgstmt66 = "";
		$orgstmt99 = "";
		$orgstmt88 = "";
		$orgstmt55 = "";
		$orgstmt77 = "";
		$orgstmt87 = "";
		$orgstmt30 = "";
	} else {
		$orgstmt	=" AND a.org=$orgns";
		$orgstmt1	=" AND a.org_id=$orgns";
		$orgstmt2	=" AND b.organisation=$orgns";
		$orgstmt3	=" AND b.org_id=$orgns";
		$orgstmt4	=" AND a.orgnsn=$orgns";
		$orgstmt5	=" AND a.orgnsn_name=$orgns";
		$orgstmt6	=" AND a.organisation=$orgns";
		$orgstmt7	=" AND c.organisation=$orgns";
		$orgstmt8	=" AND b.to_org_id=$orgns";
		$orgstmt9	=" AND a.orgn=$orgns";
		$orgstmt30	=" AND a.orgn=$orgns";

		$orgstmt66	=" AND b.org_id='$orgns'";
		$orgstmt99	=" AND a.org_id='$orgns'";
		$orgstmt88	=" AND b.organ_id='$orgns'";
		$orgstmt55	=" AND a.orgId='$orgns'";
		$orgstmt77	=" AND a.organization_name='$orgns'";
		$orgstmt87	=" AND a.organization_name='$orgns'";
        $orgstmt75  =" AND a.organization_name='$orgns'";
        $orgstmt99V =" AND x.orgId= '$orgns'";
        $orgstmt77T =" AND b.organ_id= '$orgns'";   
		$orgstmt1E  =" AND orgn=$orgns";
		$orgstmt6E="AND d.organisation=$orgns";
		$orgstmt2E="AND c.organisation=$orgns";
		$orgstmt3E="AND orgnsn=$orgns";
		$orgstmt5E="AND f.orgnsn_name=$orgns";


		$orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
	}

	//==========details===============
	$ledgrres = mysqli_query($con, "SELECT *
		FROM (
			SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.challan_no AS invoice_no, b.actl_tot AS cr, NULL AS dr, DATE_FORMAT(a.challan_dt, '%Y-%m-%d') AS createddate 
			FROM fin_inv_proc_supplier a 
			RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
			RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id 
			LEFT JOIN prj_supplier d ON d.id=a.suplr_id 
			WHERE a.apv_status='1' AND a.challan_no!='' AND d.sup_status='1' $orgstmt1 GROUP BY a.id
			
			UNION ALL
			SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.invNo AS invoice_no, a.totinvoiceAmnt AS cr, NULL AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate 
			FROM fin_inv_proc_supplier_SHMRN a 
			LEFT JOIN prj_supplier d ON (a.suplr_id = d.id) 
			WHERE a.status ='1' $orgstmt1

			UNION ALL
			SELECT 1 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.supplier_name AS username, d.sup_tin_no, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, DATE_FORMAT(b.return_date, '%Y-%m-%d') AS createddate 
			FROM debit_notes b 
			RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id 
			LEFT JOIN prj_supplier d ON d.id=b.user_id 
			WHERE b.user_type=1 AND d.sup_status='1' $orgstmt3 AND b.status=1 GROUP BY c.debitnote_id

			UNION ALL
			SELECT 1 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.supplier_name AS username, c.sup_tin_no, b.ref_no AS invoice_no,  NULL AS cr, a.amount AS dr, DATE_FORMAT(a.exp_dt, '%Y-%m-%d') AS createddate 
			FROM exp_journal_expenditure a 
			LEFT JOIN exp_journal_entry b ON a.journal_id=b.id 
			LEFT JOIN prj_supplier c ON c.id=a.expense_reasons_subgroup 
			WHERE b.finl_aprvl='1' AND a.expense_reasons=1 AND c.sup_status='1' $orgstmt2

			UNION ALL
			SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no,  NULL AS cr, c.dbt AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
			LEFT JOIN prj_supplier d ON c.nm=d.id  
			WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 AND c.inv_typ=1

			UNION ALL
			SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
			FROM adjustment_entry a 
			LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
			LEFT JOIN prj_supplier d ON c.nm=d.id  
			WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 AND c.inv_typ=1
				
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Credit'
				
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Debit'
				
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.particlr 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1
		
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.particlr 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1

			UNION ALL
			(SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_supplier d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5 AND a.trnsc_type = 'Credit' AND b.debtor_typ='1' )

			UNION ALL
			(SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_supplier d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5  AND a.trnsc_type = 'Debit' AND b.debtor_typ='1' )

			UNION ALL	
    		(SELECT 1 AS usertype, 90 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_supplier` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='1' $orgstmt99)

			UNION ALL
			SELECT 1 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') $orgstmt5

			UNION ALL
			SELECT 1 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') $orgstmt5

            UNION ALL
            (SELECT 1 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' $orgstmt5)

            UNION ALL
            (SELECT 1 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' $orgstmt5)


			UNION ALL 
			SELECT 1 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.supplier_name AS username, d.sup_tin_no,  b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM fin_rxil_bankerupdate a  INNER JOIN fin_rxil_discounting b ON a.request_no = b.id  INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id  INNER JOIN prj_supplier d ON d.id = c.invoice_name  WHERE a.status = '1' AND c.invoice_type='1' $orgstmt88
		
			UNION ALL
			SELECT 1 AS usertype, 50 AS type, a.id,a.paymentLedgerTo_no AS userid, d.supplier_name AS username, d.sup_tin_no,a.reqNo AS invoice_no, NULL AS cr, a.reqAmount AS dr, DATE_FORMAT(a.createdDt, '%Y-%m-%d') AS createddate FROM fin_direct_payments a INNER JOIN prj_supplier d ON (a.paymentLedgerTo_no = d.id) WHERE a.paymentLdrHdId='1' AND  a.paymentType_code IN ('2','5') AND a.status='1' $orgstmt55
			
			UNION ALL
			SELECT 1 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS `username`, d.`sup_tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_supplier d ON (a.penalty_hldr_name = d.id) WHERE a.status='1' AND a.party_name='1' $orgstmt77
			
			UNION ALL
			SELECT  1 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS username, d.`sup_tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '1' INNER JOIN prj_supplier d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87

			
			UNION ALL
			SELECT 1 AS usertype, 7 AS type, a.id, a.seltypname AS userid, c.supplier_name AS username, c.sup_tin_no, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, DATE_FORMAT(a.opnbal_date, '%Y-%m-%d') AS createddate 
			FROM fin_opening_balance a 
			LEFT JOIN prj_supplier c ON c.id=a.seltypname 
			WHERE a.status='1' AND c.sup_status='1' $orgstmt4 AND a.opnbalfor=1 AND a.opnbal_date>='$fdts'
			-- Supplier End Hear from top

			UNION ALL
			SELECT 2 AS usertype,  1 AS type,  a.id,  a.vendornm AS userid,  c.vendor_name AS username,  c.tin_no AS gstin,  a.invno AS invoice_no,  SUM(b.totl) AS cr,  NULL AS dr,  a.userdt AS createddate
			FROM fin_voucher a
			RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
			LEFT JOIN prj_vendor c ON c.id = a.vendornm
			WHERE a.status = '1' AND c.vendor_status = '1' $orgstmt GROUP BY a.id 

			UNION ALL
			SELECT 2 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.vendor_name AS username, d.tin_no, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate
			FROM debit_notes b
			RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
			LEFT JOIN prj_vendor d ON d.id = b.user_id
			WHERE b.user_type = 2 AND d.vendor_status = '1' $orgstmt3  AND b.status = 1 GROUP BY c.debitnote_id
			
			UNION ALL
			SELECT 2 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.vendor_name AS username, c.tin_no, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate
			FROM exp_journal_expenditure a
			LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
			LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup
			WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' AND c.vendor_status = '1' $orgstmt2

			UNION ALL
			SELECT 2 AS usertype, 4 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no, a.invno AS invoice_no, NULL AS cr, a.trspamnt AS dr, a.userdt AS createddate
			FROM fin_voucher a
			RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
			LEFT JOIN fin_grouping_subtype d ON d.id = a.trs
			LEFT JOIN prj_vendor c ON c.id = a.vendornm
			WHERE a.status = '1' AND c.vendor_status = '1' $orgstmt AND a.is_tds = '1' GROUP BY a.id

			UNION ALL
			SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_vendor d ON c.nm = d.id
			WHERE a.status = '1' $orgstmt1 AND c.dc_typ = '1' AND c.inv_typ = '2'
			
			UNION ALL
			SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_vendor d ON c.nm = d.id
			WHERE a.status = '1' $orgstmt1 AND c.dc_typ = '2' AND c.inv_typ = '2'
			
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.vndrnm
			WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Credit' AND d.vendor_status = '1'
			
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.vndrnm
			WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Debit' AND d.vendor_status = '1'

			UNION ALL
			(SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid,  d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5 AND a.trnsc_type = 'Credit' AND b.debtor_typ='2' )
    
            UNION ALL
            (SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_vendor d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5  AND a.trnsc_type = 'Debit' AND b.debtor_typ='2' )
			
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND d.vendor_status = '1'
				
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' $orgstmt5  AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND d.vendor_status = '1'

			UNION ALL (SELECT 2 AS usertype, 40 AS type, a.id, a.suplr_id AS userid, d.vendor_name AS username, d.tin_no AS tin_no, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_vendor` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='2' $orgstmt99)

			UNION ALL
			SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') $orgstmt5

			UNION ALL
			SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') $orgstmt5

			UNION ALL
			SELECT 2 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.vendor_name AS username, d.tin_no, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='2' $orgstmt88

			UNION ALL
			SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.vendor_name AS username,d.tin_no,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_vendor d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') $orgstmt99V
				
			UNION ALL
			SELECT 2 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_vendor d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='2' AND a.status='1' $orgstmt75

			UNION ALL
			SELECT 2 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' INNER JOIN prj_vendor d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87

			UNION ALL
			SELECT 2 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.vendor_name AS username, d.tin_no, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL  END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate
			FROM fin_opening_balance a
			LEFT JOIN prj_vendor d ON d.id = a.seltypname
			WHERE a.status = '1' $orgstmt4 AND a.opnbalfor = 2 AND a.opnbal_date >= '$fdts' AND d.vendor_status = '1'
			--   Vendor Rerort End Hear

			UNION ALL
			SELECT 3 AS usertype, 1 AS type, a.id, a.transporter AS userid, c.transport_name AS username, c.gstin, a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate
			FROM transport_entry a
			RIGHT JOIN transport_details b ON a.id = b.trans_inv_id
			LEFT JOIN prj_transport c ON c.id = a.transporter
			WHERE a.status = '1' AND c.tport_status = '1' $orgstmt
			GROUP BY a.id

			UNION ALL
			SELECT 3 AS usertype, 2 AS type, b.id, b.user_id, d.transport_name AS username, d.gstin, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate
			FROM debit_notes b
			RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
			LEFT JOIN prj_transport d ON d.id = b.user_id
			WHERE b.user_type = 3 AND d.tport_status = '1' $orgstmt3 AND b.status = '1' GROUP BY b.user_id

			UNION ALL
			SELECT 3 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.transport_name AS username, d.gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate
			FROM exp_journal_expenditure a
			LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
			LEFT JOIN prj_transport d ON d.id = a.expense_reasons_subgroup
			WHERE d.tport_status = '1' AND b.finl_aprvl = '1' AND a.expense_reasons = '3' $orgstmt2

			UNION ALL
			SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_transport d ON c.nm = d.id
			WHERE a.status = 1 $orgstmt1 AND c.dc_typ = '1' AND c.inv_typ = '3'

			UNION ALL
			SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_transport d ON c.nm = d.id
			WHERE a.status = '1' $orgstmt1 AND c.dc_typ = '2' AND c.inv_typ = '3'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnsc_type = 'Credit'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnsc_type = 'Debit'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = '3'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = '3'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.payment_creditor
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3')

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.payment_creditor
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3')

			UNION ALL
			SELECT 3 AS usertype, 70 AS type, a.id, c.invoice_name AS userid, d.transport_name AS username, d.gstin, b.discount_req_no AS invoice_no, NULL AS cr, c.amount AS dr, a.created_on AS createddate
			FROM fin_rxil_bankerupdate a
			INNER JOIN fin_rxil_discounting b ON a.request_no = b.id
			INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id
			INNER JOIN prj_transport d ON d.id = c.invoice_name
			WHERE a.status = '1' AND c.invoice_type = '3' $orgstmt77T

			UNION ALL
			SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.transport_name AS username, d.gstin, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_transport d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='3' AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V

			UNION ALL
			SELECT 3 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_transport d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='3' AND a.status='1' $orgstmt75

			UNION ALL
			SELECT 3 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' INNER JOIN prj_transport d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87

			UNION ALL
			SELECT 3 AS usertype, 7 AS type, a.id, a.seltypname, d.transport_name AS username, d.gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_transport d ON d.id = a.seltypname WHERE a.status = '1' AND d.tport_status = '1' $orgstmt4 AND a.opnbalfor = 3 AND a.opnbal_date >= '$fdts'
			-- Transport Report End hear 

			UNION ALL
			SELECT 4 AS usertype, 1 AS type, a.id, a.employee_name AS userid, d.fullname AS username, NULL AS gstin, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate  FROM exp_journal_entry a  RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id LEFT JOIN mstr_emp d ON d.id=a.employee_name  WHERE a.finl_aprvl='1' $orgstmt6
			
			UNION ALL
			SELECT 4 AS usertype, 2 AS type, b.id, a.expense_reasons_subgroup, d.fullname AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN mstr_emp d ON d.id=a.expense_reasons_subgroup WHERE  b.finl_aprvl='1' AND FIND_IN_SET(a.expense_reasons , '$Empsubtypes') $orgstmt2

			UNION ALL 
			SELECT 4 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.fullname AS username,NULL AS gstin,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN mstr_emp d ON (x.paymentLedgerTo_no= d.id) WHERE FIND_IN_SET(x.paymentLdrHdId , '$Empsubtypes') AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V
			
			UNION ALL 
			SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status='1' $orgstmt1 AND c.dc_typ='1' AND FIND_IN_SET(c.inv_typ , '$Empsubtypes')

			-- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=2  AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1) ) )

			UNION ALL
			SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status='1' $orgstmt1 AND c.dc_typ='2' AND FIND_IN_SET(c.inv_typ , '$Empsubtypes')

			-- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=1  AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1 ))
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit'
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit'
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt5  AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2')

			UNION ALL
			SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='FNF' AND a.trnsc_type='Credit'
			
			UNION ALL
			SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt5  AND a.trnscto='FNF' AND a.trnsc_type='Debit'

			UNION ALL
			(SELECT 4 AS usertype, 75 AS type, a.id, a.penalty_hldr_name, d.fullname AS username,  NULL AS gstin, a.id AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr,  DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM prj_penalty_dtls a  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE a.status='1' $orgstmt75  AND a.penalty_for='employee')

			UNION ALL
			(SELECT 4 AS usertype, 87 AS type, f.id, a.penalty_hldr_name, d.fullname AS username,  NULL AS gstin, f.id AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr,  DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate  FROM prj_waveoff f  INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE f.status='1' $orgstmt87  AND a.penalty_for='employee')


			UNION ALL
			SELECT 4 AS usertype, 7 AS type, a.id, a.seltypname, d.fullname AS username, NULL AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN mstr_emp d ON d.id=a.seltypname WHERE a.status='1' $orgstmt4 AND FIND_IN_SET(a.opnbalfor, '$Empsubtypes') AND a.opnbal_date>='$fdts'
			-- End of Employee Ledger 

			UNION ALL
			SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM dd_crmwtp_dispatch_details a RIGHT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN fin_customers d ON d.id=a.customer WHERE a.invoice_no!='' AND d.cust_status='1' AND a.dispatch_status='1' $orgstmt7

            
			UNION ALL
			SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM factorycrm_dd_crmwtp_dispatch_details a RIGHT JOIN factorycrm_dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN fin_customers d ON d.id=a.customer WHERE a.invoice_no!='' AND d.cust_status='1' AND a.dispatch_status='1' $orgstmt7
				
			UNION ALL
			SELECT 11 AS usertype, 2 AS type, b.id, b.cust_id, d.companynm AS username, d.gstin AS gstin, b.creditnote_no AS invoice_no, b.total_amt AS cr, NULL AS dr, b.return_date AS createddate FROM credit_notes b LEFT JOIN fin_customers d ON d.id=b.cust_id WHERE b.status='1' AND d.cust_status='1' $orgstmt8
						
			UNION ALL
			SELECT 11 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.companynm AS username, d.gstin AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN fin_customers d ON d.id=a.expense_reasons_subgroup WHERE b.apprvl_stg='6' AND d.cust_status='1' AND b.finl_aprvl='1' AND a.expense_reasons=11 $orgstmt2
				
			UNION ALL
			SELECT 11 AS usertype, 90 AS type, x.id, NULL AS userid, d.companynm AS username,d.gstin AS gstin, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN fin_customers d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='11' AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V
				
			UNION ALL
			SELECT 11 AS usertype, 5 AS type, a.id, c.nm, d.companynm, d.gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN fin_customers d ON c.nm=d.id   WHERE a.status='1' $orgstmt1 AND c.dc_typ='1' AND c.inv_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 5 AS type, a.id, c.nm, d.companynm, d.gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN fin_customers d ON c.nm=d.id   WHERE a.status='1' $orgstmt1 AND c.dc_typ='2' AND c.inv_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnsc_type='Credit' AND b.debtor_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnsc_type='Debit' AND b.debtor_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5  AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd='11'

			UNION ALL
			SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id='11'
				
			UNION ALL
			SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id='11'
				
			UNION ALL
			SELECT 11 AS usertype, 35 AS type, a.id, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, a.request_no AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status='1' AND d.cust_status='1' $orgstmt77 AND a.party_name='11'

			UNION ALL
			SELECT 11 AS usertype, 45 AS type, f.`id`, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, f.pnlty_rqst_no AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '11' LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status='1' AND d.cust_status='1' $orgstmt87

			UNION ALL
			SELECT 11 AS usertype, 7 AS type, a.id, a.seltypname, d.companynm AS username, d.gstin AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id=a.seltypname WHERE a.status='1' AND d.cust_status='1' $orgstmt4 AND a.opnbalfor=11 AND a.opnbal_date>='$fdts'
			-- End of Manufacture Debtors Report

			UNION ALL
			SELECT 12 AS usertype, 1 AS type, a.id, a.client_id AS userid, a.client_name AS username, d.gstin AS gstin, a.inv_no AS invoice_no, NULL AS cr, SUM(c.amount) AS dr, a.ins_date AS createddate FROM prj_billprint a LEFT JOIN fin_customers d ON d.id = a.client_id RIGHT JOIN prj_amt_details c ON a.unique_id = c.unique_id	WHERE a.approve_status = '7' $orgstmt9

			UNION ALL
			SELECT 12 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.companynm AS username, d.gstin AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id LEFT JOIN fin_customers d ON d.id = a.expense_reasons_subgroup WHERE b.finl_aprvl = '1' AND a.expense_reasons = 12 $orgstmt2

			UNION ALL 
			SELECT 12 AS usertype, 3 AS type,x.id, x.paymentLedgerTo_no, d.companynm AS username, d.gstin AS gstin, x.reqNo AS invoice_no, NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x LEFT JOIN fin_customers d ON (d.id = x.paymentLedgerTo_no)  WHERE x.paymentLdrHdId='12' AND  x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V

			UNION ALL
			SELECT 12 AS usertype, 5 AS type, a.id, b.nm, d.companynm AS username, d.gstin AS gstin, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id LEFT JOIN fin_customers d ON d.id = b.nm WHERE a.status = '1' $orgstmt1 AND b.dc_typ = '2' AND a.id IN( SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = '12' AND dc_typ = '1')

			UNION ALL
			SELECT 12 AS usertype, 5 AS type, a.id, b.nm, d.companynm AS username, d.gstin AS gstin, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id LEFT JOIN fin_customers d ON d.id = b.nm WHERE a.status = '1' $orgstmt1 AND b.dc_typ = '1' AND a.id IN( SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = '12' AND dc_typ = '2' )
				
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Credit' AND b.debtor_typ = '12'
				
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Debit' AND b.debtor_typ = '12'
			
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = '12'
			
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5  AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = '12'

			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id = '12'
			
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' $orgstmt5  AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id = '12'

			UNION ALL
			SELECT 12 AS usertype, 35 AS type, a.id, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, a.request_no AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status='1' AND d.cust_status='1' $orgstmt77 AND a.party_name='12'

			UNION ALL
			SELECT 12 AS usertype, 45 AS type, f.`id`, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, f.pnlty_rqst_no AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '12' LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status='1' AND d.cust_status='1' $orgstmt87

				
			UNION ALL
			SELECT 12 AS usertype, 7 AS type, a.id, a.seltypname, d.companynm AS username, d.gstin AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id = a.seltypname WHERE a.status = '1' $orgstmt4 AND a.opnbalfor = '12' AND a.opnbal_date >= '$fdts'
		) results ORDER BY createddate ASC");

	$credcnt = mysqli_num_rows($ledgrres);
	$finreport = array();
	while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
		$usertype = $ledgrrec['usertype'];
		// $username = ucwords(strtolower(trim($ledgrrec['username'])));
		$username = ucwords(strtolower(trim($ledgrrec['userid'])));
		if ($username != "") $finreport[$username][$usertype][] = $ledgrrec;
	}
	//echo"<br><pre>";print_r($finreport);echo"</pre>";
	ksort($finreport);
	//==========details===============

	//===========mpdf start=================
	$mpdf = $mpdf = new mPDF(
		'c',    // mode - default ''
		'',    // format - A4, for example, default ''
		0,     // font size - default 0
		'Arial',    // default font family
		5,    // margin_left
		5,    // margin right
		8,    // margin top
		8,    // margin bottom
		5,     // margin header
		5,     // margin footer
		'L'
	);  // L - landscape, P - portrait

	// Define the Header/Footer before writing anything so they appear on the first page

	$mpdf->setFooter('{PAGENO}');

	ob_start(); ?>
	<style type="text/css">
		table {
			border-collapse: collapse;
			font-size: 8px;
		}

		table,
		td,
		th {
			border: 1px solid lightgrey;
		}

		table>tbody>tr>td {
			padding-top: 15px !important;
			padding-bottom: 15px !important;
		}
	</style>

	<div id="page_print">
		<div id="print_header"></div>
		<div id="print_body">

			<div class="full_page">
				<table width="100%">
					<thead>
						<tr>
							<td colspan="11" align="center"><strong>All Head Finance Report</strong></td>
						</tr>
						<tr>
							<td colspan="11" align="center"><strong>Organisation : </strong><?= $orgnname ?></td>
						</tr>
						<tr class="info">
							<th>S/N</th>
							<th>Name</th>
							<th>Status</th>
							<th>Head</th>
							<th>GSTIN</th>
							<th>PAN</th>
							<th>Bill State/Other</th>
							<th style="text-align: right;">Opening Balance</th>
							<th style="text-align: right;">Total Debit</th>
							<th style="text-align: right;">Total Credit</th>
							<th style="text-align: right;">Closing Balance</th>
						</tr>
					</thead>
					<tbody>
						<?php
						//=========common report==========
						$sl = 0;
						$all_obamnt = 0;
						$all_dramnt = 0;
						$all_cramnt = 0;
						$all_cbamnt = 0;

						foreach ($finreport as $usrnm => $usrnmdtl) {

							foreach ($usrnmdtl as $usrtyp => $usrdtl) {
								$usrid = $usrdtl[0]['userid'];
								
                                $display_text = 'Not Found';
                                $status_text  = '';
                                $state_name   = '';
                                $panNumber    = 'Not Available';
                                
                                if ($usrtyp == 1) {
                                
                                    $utype = $usrtyp;
                                    $hdname = "Supplier";
                                
                                    $custqry = mysqli_query($con, "SELECT x.supplier_name, x.supplier_pan, IFNULL(y.sname,'NA') AS state_name, x.sup_status FROM prj_supplier x LEFT JOIN prj_state y ON x.bilstate=y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                                
                                    if ($custrec = mysqli_fetch_assoc($custqry)) {
                                
                                        $display_text = trim(ucwords(strtolower($custrec['supplier_name'])));
                                        $panNumber    = !empty($custrec['supplier_pan']) ? strtoupper(trim($custrec['supplier_pan'])) : 'Not Available';
                                        $state_name   = ucwords(strtolower($custrec['state_name']));
                                        $status_text  = ($custrec['sup_status'] == 1) ? "" : "Inactive / Not Verified";
                                    }
                                
                                } elseif ($usrtyp == 2) {
                                
                                    $utype = $usrtyp;
                                    $hdname = "Vendor";
                                
                                    $custqry = mysqli_query($con, "SELECT x.vendor_name, x.vendor_pan, IFNULL(y.sname,'NA') AS state_name, x.vendor_status FROM prj_vendor x LEFT JOIN prj_state y ON x.bilstate=y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                                
                                    if ($custrec = mysqli_fetch_assoc($custqry)) {
                                
                                        $display_text = trim(ucwords(strtolower($custrec['vendor_name'])));
                                        $panNumber    = !empty($custrec['vendor_pan']) ? strtoupper(trim($custrec['vendor_pan'])) : 'Not Available';
                                        $state_name   = ucwords(strtolower($custrec['state_name']));
                                        $status_text  = ($custrec['vendor_status'] == 1) ? "" : "Inactive / Not Verified";
                                    }
                                
                                } elseif ($usrtyp == 3) {
                                
                                    $utype = $usrtyp;
                                    $hdname = "Transporter";
                                
                                    $custqry = mysqli_query($con, "SELECT x.transport_name, x.pan, IFNULL(y.sname,'NA') AS state_name, x.tport_status FROM prj_transport x LEFT JOIN prj_state y ON x.bilstate=y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                                
                                    if ($custrec = mysqli_fetch_assoc($custqry)) {
                                
                                        $display_text = trim(ucwords(strtolower($custrec['transport_name'])));
                                        $panNumber    = !empty($custrec['pan']) ? strtoupper(trim($custrec['pan'])) : 'Not Available';
                                        $state_name   = ucwords(strtolower($custrec['state_name']));
                                        $status_text  = ($custrec['tport_status'] == 1) ? "" : "Inactive / Not Verified";
                                    }
                                
                                } elseif ($usrtyp == 4) {
                                
                                    $utype = 78;
                                    $hdname = "Employee";
                                
                                    $data = $db->getAllemployeedetailsRspDown($usrid);
                                
                                    if (!empty($data)) {
                                        $display_text = !empty(trim($data['name'])) ? trim($data['name']) : 'Not Found';
                                        $status_text  = $data['status'];
                                        $state_name   = $data['details'];
                                    }
                                
                                    $panNumber = '';
                                
                                } elseif ($usrtyp == 11) {
                                
                                    $utype = $usrtyp;
                                    $hdname = "Manufacture Debtor";
                                
                                    $custqry2 = mysqli_query($con, "SELECT x.companynm, x.pan, x.tan, x.pan_or_tan_prefer, IFNULL(y.sname,'NA') AS state_name, x.status FROM fin_customers x LEFT JOIN prj_state y ON x.bilstate=y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                                
                                    if ($row2 = mysqli_fetch_assoc($custqry2)) {
                                
                                        $display_text = trim(ucwords(strtolower($row2['companynm'])));
                                        $state_name   = ucwords(strtolower($row2['state_name']));
                                        $status_text  = ($row2['status'] == 1) ? "" : "Inactive / Not Verified";
                                
                                        $panNumber = ($row2['pan_or_tan_prefer'] == '0') ? trim($row2['pan']) : trim($row2['tan']);
                                
                                        if (empty($panNumber)) {
                                            $panNumber = 'Not Available';
                                        }
                                    }
                                
                                } elseif ($usrtyp == 12) {
                                
                                    $utype = $usrtyp;
                                    $hdname = "EPC Debtor";
                                
                                    $custqry2 = mysqli_query($con, "SELECT x.companynm, x.pan, x.tan, x.pan_or_tan_prefer, IFNULL(y.sname,'NA') AS state_name, x.status FROM fin_customers x LEFT JOIN prj_state y ON x.bilstate=y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                                
                                    if ($row2 = mysqli_fetch_assoc($custqry2)) {
                                
                                        $display_text = trim(ucwords(strtolower($row2['companynm'])));
                                        $state_name   = ucwords(strtolower($row2['state_name']));
                                        $status_text  = ($row2['status'] == 1) ? "" : "Inactive / Not Verified";
                                
                                        $panNumber = ($row2['pan_or_tan_prefer'] == '0')
                                            ? trim($row2['pan'])
                                            : trim($row2['tan']);
                                
                                        if (empty($panNumber)) {
                                            $panNumber = 'Not Available';
                                        }
                                    }
                                }
                                
                                /* Final Safety Check */
                                if (empty(trim($display_text))) {
                                    $display_text = 'Not Found';
                                }
                                
                                if ($panNumber !== '' && empty(trim($panNumber))) {
                                    $panNumber = 'Not Available';
                                }

								$sl++;
								$tot_cr = 0;
								$tot_db = 0;

								// Retained strict mathematical queries
								if ($orgns == 1000) {
									$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
								} else {
									$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
								}
								if ($opnbalamt == "") $opnbalamt = 0;
								$opening_balamnt = $opnbalamt;

								// Optimized loop syntax to extract directly
								foreach ($usrdtl as $ledg) {
									$adjid = $ledg['id'];
									$gstin = $ledg['gstin'];

									// Retained strict mathematical queries
									if ($ledg['type'] == 5) {
										if ($ledg['dr'] != NULL) {
											$dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
											if ($dbcnt > 1) {
												$ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
											}
										} else if ($ledg['cr'] != NULL) {
											$cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
											if ($cdcnt > 1) {
												$ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
											}
										}
									}

									$dr = $ledg['dr'];
									$cr = $ledg['cr'];

									//=============from to date specific============
									if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
										$tot_db += $dr;
										$tot_cr += $cr;
									} else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
										$ledg['bal'] = $opening_balamnt + $cr - $dr;
										$opening_balamnt = $ledg['bal'];
									}
									//=============from to date specific============
								}

								$closing_balance = $opening_balamnt + $tot_cr - $tot_db;

								$finsummary[$usrtyp][$usrid]['username'] = $usrnm;
								$finsummary[$usrtyp][$usrid]['gstin'] = $gstin;
								$all_obamnt += $finsummary[$usrtyp][$usrid]['ob'] = $opening_balamnt;
								$all_dramnt += $finsummary[$usrtyp][$usrid]['dr'] = $tot_db;
								$all_cramnt += $finsummary[$usrtyp][$usrid]['cr'] = $tot_cr;
								$all_cbamnt += $finsummary[$usrtyp][$usrid]['cb'] = $closing_balance;

								$opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
								$tot_db = number_format((float)$tot_db, 2, '.', '');
								$tot_cr = number_format((float)$tot_cr, 2, '.', '');
								$closing_balance = number_format((float)$closing_balance, 2, '.', ''); ?>
								<tr>
									<td><?php echo $sl; ?></td>
									<td><?php echo $display_text; ?></td>
									<td><?php echo $status_text; ?></td>
									<td><?php echo $hdname; ?></td>
									<td><?php echo $gstin; ?></td>
									<td><?php echo $panNumber; ?></td>
									<td><?php echo $state_name; ?></td>
									<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><?php echo $opening_balamnt; ?></td>
									<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><?php echo $tot_db; ?></td>
									<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><?php echo $tot_cr; ?></td>
									<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><?php echo $closing_balance; ?></td>
								</tr>
							<?php
							}
						}

						if ($credcnt > 0) {
							$all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
							$all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
							$all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
							$all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
							?>
							<tr>
								<td colspan="7" align="right"><strong>TOTAL</strong></td>
								<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><strong><?php echo $all_obamnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><strong><?php echo $all_dramnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><strong><?php echo $all_cramnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='5' class='rpimg'><strong><?php echo $all_cbamnt; ?></strong></td>
							</tr>
						<?php
						}
						//=========common report==========
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
<?php
	$html = ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html);
	// D is for download, I is for browser output, F is for local save, S is to return as string.
	//$mpdf->Output('all_head_ldgr_'.time().'.pdf','D'); 
	$mpdf->Output('all_head_ldgr_' . time() . '.pdf', 'I');
	exit();
} else if (isset($_POST['action']) && $_POST['action'] == "custledgstmt") {
	//$credid = $_POST['credid'];    
	$orgns = $_REQUEST['organisation_id'];
	$from_date = $_REQUEST['frm_date'];
	$to_date = $_REQUEST['t_date'];
	$cust_id = $_REQUEST['c_id'];
	//==============use function=========
	$en_ledgdtls = $db->getLedgerstatement($from_date, $to_date, $orgns, $cust_id);
	$ledgdtls = json_decode($en_ledgdtls, true);
	$fromdate = $ledgdtls['fromdate'];
	$todate = $ledgdtls['todate'];
	$organisation = $ledgdtls['organisation'];
	$companynm = $ledgdtls['companynm'];
	$companynm = ucwords(strtolower($companynm));
	$ob = $ledgdtls['ob'];
	if (isset($ledgdtls['filter_ledg_array'])) {
		$filter_ledg_array = $ledgdtls['filter_ledg_array'];
	}
	//==============use function=========
	$sl = 0;
	$msgg = '';
	$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 240px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
	$msgg .= "
                <table align='center' style='background-color:#EFEFEF;width:650px;'>
                    <thead>
                        <tr><td colspan='6' align='center'><strong>Manufacture Debtor's Ledger</strong></td></tr>
                        <tr>
                            <td colspan='3' class='addrs3'>
                                <strong>Customer Name : </strong>$companynm<br>
                                <strong>Organisation : </strong>$organisation
                            </td>
                            <td colspan='3' class='addrs4'>
                                <strong>Period : </strong>$fromdate to $todate<br>";
	if (isset($ob)) {
		$msgg .= "<strong>Opening Balance : </strong><img src='images/rupee.png' height='7' class='rpimg'>$ob";
	}
	$msgg .= "
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th align='center'>Date</th>
                            <th class='addrs'>Particulars</th>
                            <th class='alright addrs2'>Dr.</th>
                            <th class='alright addrs2'>Cr.</th>
                            <th class='alright addrs2'>Balance</th>
                        </tr>
                    </thead>
                    <tbody>";
	$all_dr = 0;
	$all_cr = 0;
	$all_bal = 0;
	if (count($filter_ledg_array) > 0) {
		foreach ($filter_ledg_array as $key => $custrec) {
			$type = $custrec['type'];
			$id = $custrec['id'];
			$invoice_no = $custrec['invoice_no'];
			$all_dr += $dr = $custrec['dr'];
			if ($dr == "") $dr = '0.00';
			$all_cr += $cr = $custrec['cr'];
			if ($cr == "") $cr = '0.00';
			$all_bal += $bal = $custrec['bal'];
			$bal = number_format((float)$bal, 2, '.', '');
			$createddate = $custrec['createddate'];
			$createddate = date("d-m-Y", strtotime($createddate));
			$sl++;
			$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td align='center'>$createddate</td>
                                    <td class='addrs'>$invoice_no</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$dr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$cr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                                </tr>";
		}
		$all_dr = number_format((float)$all_dr, 2, '.', '');
		$all_cr = number_format((float)$all_cr, 2, '.', '');
		$all_bal = number_format((float)$all_bal, 2, '.', '');
		$msgg .= "
                                <tr>
                                    <td class='alright' colspan='3'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_dr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_cr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                                </tr>";
	} else {
		$msgg .= "
                                <tr>
                                    <td align='center' colspan='3'><strong style='color:red;'>! No Transactions</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ob</td>
                                </tr>";
	}
	$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
	//echo $msgg;exit();
	$pdfname = "cust_ledger_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "epcledgstmt") {
	//$credid = $_POST['credid'];    
	$orgns = $_REQUEST['organisation_id'];
	$from_date = $_REQUEST['frm_date'];
	$to_date = $_REQUEST['t_date'];
	$cust_id = $_REQUEST['c_id'];
	//==============use function=========
	$en_ledgdtls = $db->getEPCstatement($from_date, $to_date, $orgns, $cust_id);
	$ledgdtls = json_decode($en_ledgdtls, true);
	$fromdate = $ledgdtls['fromdate'];
	$todate = $ledgdtls['todate'];
	$organisation = $ledgdtls['organisation'];
	$companynm = $ledgdtls['companynm'];
	$companynm = ucwords(strtolower($companynm));
	$ob = $ledgdtls['ob'];
	if (isset($ledgdtls['filter_ledg_array'])) {
		$filter_ledg_array = $ledgdtls['filter_ledg_array'];
	}
	//==============use function=========
	$sl = 0;
	$msgg = '';
	$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 240px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
	$msgg .= "
                <table align='center' style='background-color:#EFEFEF;width:650px;'>
                    <thead>
                        <tr><td colspan='6' align='center'><strong>EPC Debtor's Ledger</strong></td></tr>
                        <tr>
                            <td colspan='3' class='addrs3'>
                                <strong>Customer Name : </strong>$companynm<br>
                                <strong>Organisation : </strong>$organisation
                            </td>
                            <td colspan='3' class='addrs4'>
                                <strong>Period : </strong>$fromdate to $todate<br>";
	if (isset($ob)) {
		$msgg .= "<strong>Opening Balance : </strong><img src='images/rupee.png' height='7' class='rpimg'>$ob";
	}
	$msgg .= "
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th align='center'>Date</th>
                            <th class='addrs'>Particulars</th>
                            <th class='alright addrs2'>Dr.</th>
                            <th class='alright addrs2'>Cr.</th>
                            <th class='alright addrs2'>Balance</th>
                        </tr>
                    </thead>
                    <tbody>";
	$all_dr = 0;
	$all_cr = 0;
	$all_bal = 0;
	if (count($filter_ledg_array) > 0) {
		foreach ($filter_ledg_array as $key => $custrec) {
			$type = $custrec['type'];
			$id = $custrec['id'];
			$invoice_no = $custrec['invoice_no'];
			$all_dr += $dr = $custrec['dr'];
			if ($dr == "") $dr = '0.00';
			$all_cr += $cr = $custrec['cr'];
			if ($cr == "") $cr = '0.00';
			$all_bal += $bal = $custrec['bal'];
			$bal = number_format((float)$bal, 2, '.', '');
			$createddate = $custrec['createddate'];
			$createddate = date("d-m-Y", strtotime($createddate));
			$sl++;
			$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td align='center'>$createddate</td>
                                    <td class='addrs'>$invoice_no</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$dr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$cr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                                </tr>";
		}
		$all_dr = number_format((float)$all_dr, 2, '.', '');
		$all_cr = number_format((float)$all_cr, 2, '.', '');
		$all_bal = number_format((float)$all_bal, 2, '.', '');
		$msgg .= "
                                <tr>
                                    <td class='alright' colspan='3'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_dr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_cr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                                </tr>";
	} else {
		$msgg .= "
                                <tr>
                                    <td align='center' colspan='3'><strong style='color:red;'>! No Transactions</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ob</td>
                                </tr>";
	}
	$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
	//echo $msgg;exit();
	$pdfname = "epc_ledger_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "suppledgstmt") {
	//$credid = $_POST['credid'];    
	$orgns = $_REQUEST['organisation_id'];
	$from_date = $_REQUEST['frm_date'];
	$to_date = $_REQUEST['t_date'];
	$cust_id = $_REQUEST['c_id'];
	//==============use function=========
	$en_ledgdtls = $db->getSupplierLedgerstatement($from_date, $to_date, $orgns, $cust_id);
	$ledgdtls = json_decode($en_ledgdtls, true);
	$fromdate = $ledgdtls['fromdate'];
	$todate = $ledgdtls['todate'];
	$organisation = $ledgdtls['organisation'];
	$companynm = $ledgdtls['companynm'];
	$companynm = ucwords(strtolower($companynm));
	$ob = $ledgdtls['ob'];
	if (isset($ledgdtls['filter_ledg_array'])) {
		$filter_ledg_array = $ledgdtls['filter_ledg_array'];
	}
	//==============use function=========

	$supplier_address = $db->shownamefromidAlt("supplier_address", "prj_supplier", "id=$cust_id");

	$sl = 0;
	$msgg = '';
	$msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 140px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
	$msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='7' align='center'><strong>Supplier's Ledger</strong></td></tr>
                    <tr>
                        <td colspan='4' class='addrs3'>
                            <strong>Supplier Details : </strong><br>$companynm<br>$supplier_address
                        </td>
                        <td colspan='3' class='addrs4'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate<br>";
	if (isset($ob)) {
		$msgg .= "<strong>Opening Balance : </strong><img src='images/rupee.png' height='7' class='rpimg'>$ob";
	}
	$msgg .= "
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th align='center'>Date</th>
                        <th class='addrs1'>Reference</th>
                        <th class='addrs'>Particulars</th>
                        <th class='alright addrs2'>Dr.</th>
                        <th class='alright addrs2'>Cr.</th>
                        <th class='alright addrs2'>Balance</th>
                    </tr>
                </thead>
                <tbody>";
	$all_dr = 0;
	$all_cr = 0;
	$all_bal = 0;
	if (count($filter_ledg_array) > 0) {
		foreach ($filter_ledg_array as $key => $custrec) {
			$type = $custrec['type'];
			$id = $custrec['id'];
			$invoice_no = $custrec['invoice_no'];
			if ($type == 1) {
				$reference = $invoice_no;
				$particular_name = "Purchase";
			} else if ($type == 2) {
				$reference = $custrec['particular_name'];
				$particular_name = $invoice_no;
			} else if ($type == 6) {
				$particular_name = "Bank Payment";
				$reference = $invoice_no;
			} else if ($type == 5 || $type == 3) {
				$particular_name = $custrec['particular_name'];
				$reference = $invoice_no;
			} else {
				$particular_name = $invoice_no;
				$reference = $invoice_no;
			}
			$all_dr += $dr = $custrec['dr'];
			if ($dr == "") $dr = '0.00';
			$all_cr += $cr = $custrec['cr'];
			if ($cr == "") $cr = '0.00';
			$all_bal += $bal = $custrec['bal'];
			$bal = number_format((float)$bal, 2, '.', '');
			$createddate = $custrec['createddate'];
			$createddate = date("d-m-Y", strtotime($createddate));
			$dr = number_format((float)$dr, 2, '.', '');
			$cr = number_format((float)$cr, 2, '.', '');
			$bal = number_format((float)$bal, 2, '.', '');
			$sl++;
			$msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td align='center'>$createddate</td>
                                <td class='addrs1'>$reference</td>
                                <td class='addrs'>$particular_name</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
		}
		$all_dr = number_format((float)$all_dr, 2, '.', '');
		$all_cr = number_format((float)$all_cr, 2, '.', '');
		$all_bal = number_format((float)$all_bal, 2, '.', '');
		$msgg .= "
                            <tr>
                                <td class='alright' colspan='4'><strong>TOTAL</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
	} else {
		$msgg .= "
                            <tr>
                                <td align='center' colspan='4'><strong style='color:red;'>! No Transactions</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ob</td>
                            </tr>";
	}
	$msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
	//echo $msgg;exit();
	$pdfname = "supp_ledger_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "vendledgstmt") {
	//$credid = $_POST['credid'];    
	$orgns = $_REQUEST['organisation_id'];
	$from_date = $_REQUEST['frm_date'];
	$to_date = $_REQUEST['t_date'];
	$cust_id = $_REQUEST['c_id'];
	//==============use function=========
	$en_ledgdtls = $db->getVendorLedgerstatement($from_date, $to_date, $orgns, $cust_id);
	$ledgdtls = json_decode($en_ledgdtls, true);
	$fromdate = $ledgdtls['fromdate'];
	$todate = $ledgdtls['todate'];
	$organisation = $ledgdtls['organisation'];
	$companynm = $ledgdtls['companynm'];
	$companynm = ucwords(strtolower($companynm));
	$ob = $ledgdtls['ob'];
	if (isset($ledgdtls['filter_ledg_array'])) {
		$filter_ledg_array = $ledgdtls['filter_ledg_array'];
	}
	//==============use function=========

	$supplier_address = $db->shownamefromidAlt("vendor_address", "prj_vendor", "id=$cust_id");

	$sl = 0;
	$msgg = '';
	$msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 140px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
	$msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='7' align='center'><strong>Vendor Ledger</strong></td></tr>
                    <tr>
                        <td colspan='4' class='addrs3'>
                            <strong>Vendor Details : </strong><br>$companynm<br>$supplier_address
                        </td>
                        <td colspan='3' class='addrs4'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate<br>";
	if (isset($ob)) {
		$msgg .= "<strong>Opening Balance : </strong><img src='images/rupee.png' height='7' class='rpimg'>$ob";
	}
	$msgg .= "
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th align='center'>Date</th>
                        <th class='addrs1'>Reference</th>
                        <th class='addrs'>Particulars</th>
                        <th class='alright addrs2'>Dr.</th>
                        <th class='alright addrs2'>Cr.</th>
                        <th class='alright addrs2'>Balance</th>
                    </tr>
                </thead>
                <tbody>";
	$all_dr = 0;
	$all_cr = 0;
	$all_bal = 0;
	if (count($filter_ledg_array) > 0) {
		foreach ($filter_ledg_array as $key => $custrec) {
			$type = $custrec['type'];
			$id = $custrec['id'];
			$invoice_no = $custrec['invoice_no'];
			if ($type == 2) {
				$reference = $custrec['particular_name'];
				$particular_name = $invoice_no;
			} else if ($type == 4) {
				$particular_name = $custrec['particulars'];
				$reference = $invoice_no;
			} else if ($type == 6 || $type == 5 || $type == 3) {
				$particular_name = $custrec['particular_name'];
				$reference = $invoice_no;
			} else {
				$particular_name = $invoice_no;
				$reference = $invoice_no;
			}
			$all_dr += $dr = $custrec['dr'];
			if ($dr == "") $dr = '0.00';
			$all_cr += $cr = $custrec['cr'];
			if ($cr == "") $cr = '0.00';
			$all_bal += $bal = $custrec['bal'];
			$bal = number_format((float)$bal, 2, '.', '');
			$createddate = $custrec['createddate'];
			$createddate = date("d-m-Y", strtotime($createddate));
			$dr = number_format((float)$dr, 2, '.', '');
			$cr = number_format((float)$cr, 2, '.', '');
			$bal = number_format((float)$bal, 2, '.', '');
			$sl++;
			$msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td align='center'>$createddate</td>
                                <td class='addrs1'>$reference</td>
                                <td class='addrs'>$particular_name</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
		}
		$all_dr = number_format((float)$all_dr, 2, '.', '');
		$all_cr = number_format((float)$all_cr, 2, '.', '');
		$all_bal = number_format((float)$all_bal, 2, '.', '');
		$msgg .= "
                            <tr>
                                <td class='alright' colspan='4'><strong>TOTAL</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
	} else {
		$msgg .= "
                            <tr>
                                <td align='center' colspan='4'><strong style='color:red;'>! No Transactions</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ob</td>
                            </tr>";
	}
	$msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
	//echo $msgg;exit();
	$pdfname = "vendor_ledger_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "custlist4ledgr") {
	include_once("../mpdf/mpdf/mpdf.php");
	$mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'L');
	$mpdf->setFooter('{PAGENO}');
	ob_start();

	$orgns = $_REQUEST['organisation_id'];
	$fmdate = $_REQUEST['frm_date'];
	$fdts = date("Y-m-d", strtotime($fmdate));
	$todate = $_REQUEST['t_date'];
	$tdts = date("Y-m-d", strtotime($todate));
	$custid = $_REQUEST['c_id'];

	if (isset($custid) && $custid != "") {
		$idstmt = "AND a.customer=$custid";
		$idstmt2 = "AND b.cust_id=$custid";
		$idstmt3 = "AND a.expense_reasons_subgroup=$custid";
		$idstmt4 = "AND c.nm=$custid";
		$idstmt5 = "AND b.clientnm=$custid";
		$idstmt6 = "AND b.particlr=$custid";
		$idstmt7 = "AND a.seltypname=$custid";
		$idstmt77 = " AND a.penalty_hldr_name = '$custid' ";
		$idstmt66 = " AND b.payment_creditor = '$custid' ";
		$idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
		$idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
	} else {
		$idstmt = "";
		$idstmt2 = "";
		$idstmt3 = "";
		$idstmt4 = "";
		$idstmt5 = "";
		$idstmt6 = "";
		$idstmt7 = "";
		$idstmt77 = "";
		$idstmt66 = "";
		$idstmt87 = "";
		$idstmt99 = "";
	}

	if ($orgns == 1000) {
		$orgnname = "All";
		$orgstmt = "";
		$orgstmt1 = "";
		$orgstmt2 = "";
		$orgstmt3 = "";
		$orgstmt4 = "";
		$orgstmt5 = "";
		$orgstmt6 = "";
		$orgstmt7 = "";
		$orgstmt8 = "";
		$orgstmt9 = "";
		$orgstmt77 = "";
		$orgstmt66 = "";
		$orgstmt87 = "";
		$orgstmt99 = "";
	} else {
		$orgstmt = "AND a.org=$orgns";
		$orgstmt1 = "AND a.org_id=$orgns";
		$orgstmt2 = "AND b.organisation=$orgns";
		$orgstmt3 = "AND b.org_id=$orgns";
		$orgstmt4 = "AND a.orgnsn=$orgns";
		$orgstmt5 = "AND a.orgnsn_name=$orgns";
		$orgstmt6 = "AND a.organisation=$orgns";
		$orgstmt7 = "AND c.organisation=$orgns";
		$orgstmt8 = "AND b.to_org_id=$orgns";
		$orgstmt9 = "AND a.orgn=$orgns";
		$orgstmt8 = "AND b.to_org_id=$orgns";
		$orgstmt99 = " AND x.orgId= '$orgns'";
		$orgstmt9 = "AND a.orgn=$orgns";
		$orgstmt66 = "AND b.org_id= '$orgns'";
		$orgstmt77 = "AND a.organization_name= '$orgns'";
		$orgstmt87 = "AND a.organization_name= '$orgns'";
		$orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
	}

	$ledgrres = mysqli_query($con, "SELECT * FROM (
	    	(SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM dd_crmwtp_dispatch_details a RIGHT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN fin_customers d ON d.id=a.customer WHERE a.invoice_no!='' AND d.cust_status='1' AND a.dispatch_status='1' $orgstmt7 $idstmt )

            UNION ALL
	    	(SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM factorycrm_dd_crmwtp_dispatch_details a RIGHT JOIN factorycrm_dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN fin_customers d ON d.id=a.customer WHERE a.invoice_no!='' AND d.cust_status='1' AND a.dispatch_status='1' $orgstmt7 $idstmt )
		    
		    UNION ALL
		    (SELECT 11 AS usertype, 2 AS type, b.id, b.cust_id, d.companynm AS username, d.gstin AS gstin, b.creditnote_no AS invoice_no, b.total_amt AS cr, NULL AS dr, b.return_date AS createddate FROM credit_notes b LEFT JOIN fin_customers d ON d.id=b.cust_id WHERE b.status='1' AND d.cust_status='1' $orgstmt8 $idstmt2)
		    
		             
		    UNION ALL
	    	(SELECT 11 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.companynm AS username, d.gstin AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN fin_customers d ON d.id=a.expense_reasons_subgroup WHERE b.apprvl_stg='6' AND d.cust_status='1' AND b.finl_aprvl='1' AND a.expense_reasons=11 $orgstmt2 $idstmt3)
	    	
			UNION ALL
		    (SELECT 11 AS usertype, 90 AS type, x.id, NULL AS userid, d.companynm AS username,d.gstin AS gstin, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN fin_customers d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='11' AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99 $idstmt99 )
			
	    	UNION ALL
	    	(SELECT 11 AS usertype, 5 AS type, a.id, c.nm, d.companynm, d.gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN fin_customers d ON c.nm=d.id   WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 AND c.inv_typ=11 $idstmt4)
	    	
	    	UNION ALL
	    	(SELECT 11 AS usertype, 5 AS type, a.id, c.nm, d.companynm, d.gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN fin_customers d ON c.nm=d.id   WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 AND c.inv_typ=11 $idstmt4)
		    
		    UNION ALL
		    (SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 $idstmt5 AND a.trnsc_type='Credit' AND b.debtor_typ='11')
		    
		    UNION ALL
		    (SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 $idstmt5 AND a.trnsc_type='Debit' AND b.debtor_typ='11')
    	    
    	    UNION ALL
    	    (SELECT 11 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 $idstmt6 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=11)
        	
        	UNION ALL
    	    (SELECT 11 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 $idstmt6 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=11)

			UNION ALL
    	    (SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt66 $idstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id=11)
        	
        	UNION ALL
    	    (SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt66 $idstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id=11)
    	    
    	    UNION ALL
    	    (SELECT 11 AS usertype, 35 AS type, a.id, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, a.request_no AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status='1' AND d.cust_status='1' $idstmt77 $orgstmt77 AND a.party_name=11)

		    UNION ALL
		    (SELECT 11 AS usertype, 45 AS type, f.`id`, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, f.pnlty_rqst_no AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = 11 LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status='1' AND d.cust_status='1' $idstmt87 $orgstmt87)
	    	
	    	UNION ALL
	    	(SELECT 11 AS usertype, 7 AS type, a.id, a.seltypname, d.companynm AS username, d.gstin AS gstin, 'Opening Balance' AS invoice_no,
	    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
	    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
	    		a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id=a.seltypname WHERE a.status='1' AND d.cust_status='1' $orgstmt4 $idstmt7 AND a.opnbalfor=11 AND a.opnbal_date>='$fdts')
		) results
		ORDER BY createddate ASC");
	$credcnt = mysqli_num_rows($ledgrres);
	$finreport = array();
	while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
		$usertype = $ledgrrec['usertype'];
		$username = ucwords(strtolower(trim($ledgrrec['username'])));
		if ($username != "") $finreport[$username][] = $ledgrrec;
	}
	//echo"<br><pre>";print_r($finreport);echo"</pre>";
	ksort($finreport); ?>

	<style type="text/css">
		table {
			border-collapse: collapse;
			font-size: 12px;
		}

		table,
		td,
		th {
			border: 1px solid lightgrey;
		}

		table>tbody>tr>td {
			padding-top: 15px !important;
			padding-bottom: 15px !important;
		}
	</style>

	<div id="page_print">
		<div id="print_header"></div>
		<div id="print_body">
			<div class="full_page">
				<table width="100%">
					<thead>
						<tr>
							<td colspan="10" align="center"><strong>Manufacture Debtor Finance Report</strong></td>
						</tr>
						<tr>
							<td colspan="6" align="center"><strong>Period : </strong><?php echo $fmdate; ?> to <?php echo $todate; ?> </td>
							<td colspan="4" align="center"><strong>Organisation : </strong><?php echo $orgnname; ?></td>
						</tr>
						<tr class="info">
							<th>S/N</th>
							<th>Name</th>
							<th>Status</th>
							<th>GSTIN</th>
							<th>PAN</th>
							<th>Billing State</th>
							<th style="text-align: right;">Opening Balance</th>
							<th style="text-align: right;">Total Debit</th>
							<th style="text-align: right;">Total Credit</th>
							<th style="text-align: right;">Closing Balance</th>
						</tr>
					</thead>
					<tbody>
						<?php
						//=========manufacture debtor report==========
						$sl = 0;
						$all_obamnt = 0;
						$all_dramnt = 0;
						$all_cramnt = 0;
						$all_cbamnt = 0;
						//$hdname="Manufacture Debtor";
						foreach ($finreport as $usrnm => $usrdtl) {
							$usrid = $usrdtl[0]['userid'];
							$sl++;
							$tot_cr = 0;
							$tot_db = 0;
							if ($orgns == 1000) {
								$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'");
							} else {
								$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
							}
							if ($opnbalamt == "") $opnbalamt = 0;
							$opening_balamnt = $opnbalamt;
							foreach ($usrdtl as $usrrec) {
								//==========conditions============
								$ledg = $usrrec;
								$adjid = $ledg['id'];
								$gstin = $ledg['gstin'];
								//========for Adjustment entry========
								if ($ledg['type'] == 5) {
									if ($ledg['dr'] != NULL) {
										$dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
										if ($dbcnt > 1) {
											$ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
										}
									} else if ($ledg['cr'] != NULL) {
										$cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
										if ($cdcnt > 1) {
											$ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
										}
									}
								}
								$dr = $ledg['dr'];
								$cr = $ledg['cr'];
								//=============from to date specific============
								if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
									$tot_db += $dr;
									$tot_cr += $cr;
								} else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
									$ledg['bal'] = $opening_balamnt + $cr - $dr;
									$opening_balamnt = $ledg['bal'];
								}
								//=============from to date specific============
								unset($ledg);
								//==========conditions============
							}

							$closing_balance = $opening_balamnt + $tot_cr - $tot_db;
							$all_obamnt += $opening_balamnt;
							$all_dramnt += $tot_db;
							$all_cramnt += $tot_cr;
							$all_cbamnt += $closing_balance;
							$opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
							$tot_db = number_format((float)$tot_db, 2, '.', '');
							$tot_cr = number_format((float)$tot_cr, 2, '.', '');
							$closing_balance = number_format((float)$closing_balance, 2, '.', '');

							$custqry2 = mysqli_query($con, "SELECT x.pan, x.tan, x.pan_or_tan_prefer, IFNULL(y.sname,'NA') AS state_name, x.status FROM `fin_customers` x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
							if ($row2 = mysqli_fetch_assoc($custqry2)) {
								$panNumber = ($row2['pan_or_tan_prefer'] == '0') ? $row2['pan'] : $row2['tan'];
								if (empty($panNumber)) $panNumber = 'Not Available';
								$state_name = ucwords(strtolower($row2['state_name']));
								$status_text = ($row2['status'] == 1) ? "" : "Inactive / Not Verified";
							}
						?>
							<tr>
								<td><?php echo $sl; ?></td>
								<td><?php echo $usrnm; ?></td>
								<td><?php echo $status_text; ?></td>
								<td><?php echo $gstin; ?></td>
								<td><?php echo $PanNumber; ?></td>
								<td><?php echo $state_name; ?></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><?php echo $opening_balamnt; ?></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><?php echo $tot_db; ?></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><?php echo $tot_cr; ?></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><?php echo $closing_balance; ?></td>
							</tr>
						<?php
						}
						if ($credcnt > 0) {
							$all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
							$all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
							$all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
							$all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
						?>
							<tr>
								<td colspan="6" align="right"><strong>TOTAL</strong></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><strong><?= $all_obamnt ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><strong><?= $all_dramnt ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><strong><?= $all_cramnt ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='7' class='rpimg'><strong><?= $all_cbamnt ?></strong></td>
							</tr>
						<?php
						}
						//exit();
						//=========manufacture debtor report==========
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
<?php
	$html = ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html);
	$mpdf->Output('mdeb_fin_rep_' . time() . '.pdf', 'I');
	exit();
} else if (isset($_POST['action']) && $_POST['action'] == "epclist4ledgr") {
	//$credid = $_POST['credid'];    
	$orgns = $_REQUEST['organisation_id'];
	$fmdate = $_REQUEST['frm_date'];
	$fdts = date("Y-m-d", strtotime($fmdate));
	$todate = $_REQUEST['t_date'];
	$tdts = date("Y-m-d", strtotime($todate));
	
	
	if($orgns==1000){
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt3="";
		$orgstmt6="";
		$orgstmt4="";
		$orgstmt5="";
		$orgstmt99="";
		$orgstmt77="";
		$orgnname="All";
	}else{
		$orgstmt1="AND org_id=$orgns";
		$orgstmt6="AND d.organisation=$orgns";
		$orgstmt2="AND c.organisation=$orgns";
		$orgstmt3="AND orgnsn=$orgns";
		$orgstmt4="AND b.org_id=$orgns";
		$orgstmt5="AND f.orgnsn_name=$orgns";
		$orgstmt99 = " AND x.orgId= '$orgns'";
        $orgstmt77 = "AND a.organization_name= $orgns";
        $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
	}
	
	if(isset($custid) && $custid!=""){
		$idstmt="AND seltypname=$custid";
		$idstmt2="AND c.expense_reasons_subgroup=$custid";
		$idstmt3="AND a.nm=$custid";
		$idstmt4="AND e.clientnm=$custid";
		$idstmt5="AND e.particlr=$custid";
		$idstmt6="AND client_id='$custid'";
		$idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
		$idstmt66 = " AND b.payment_creditor = '$custid' ";
		$idstmt77 = " AND a.penalty_hldr_name = '$custid' ";
        $companynm= shownamefromidAlt($con,"companynm","fin_customers","id=$custid");
	}else{
		$idstmt="";
		$idstmt2="";
		$idstmt3="";
		$idstmt4="";
		$idstmt5="";
		$idstmt6="";
		$idstmt99="";
		$idstmt66="";
		$idstmt77="";
	}

    $custqry = mysqli_query($con ,"SELECT id, companynm, cstmrtype, gstin, workph  FROM fin_customers  WHERE group_type = 5  AND group_subtype = 12  AND ( id IN ( 
                SELECT seltypname  FROM fin_opening_balance  WHERE opnbalfor = 12 $orgstmt3 $idstmt 
                
                UNION ALL
                SELECT c.expense_reasons_subgroup  FROM exp_journal_expenditure c  INNER JOIN exp_journal_entry d ON c.journal_id = d.id  WHERE d.finl_aprvl = '1' $orgstmt6  AND c.expense_reasons = 12 $idstmt2

                UNION ALL
                SELECT a.nm  FROM adjustment_entry_details a  INNER JOIN adjustment_entry b ON a.adj_id = b.id  WHERE a.status = '1'  AND a.inv_typ = 12 $orgstmt4 $idstmt3

                UNION ALL 
                SELECT x.paymentLedgerTo_no  FROM fin_direct_payments x   WHERE x.paymentLdrHdId='12'  AND x.status='1'  AND x.paymentType_code IN ('5')   $orgstmt99 $idstmt99

                UNION ALL
                SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f ON e.payent_id = f.id WHERE f.trnscto = 'Collection' $orgstmt5 AND f.pay_approval_stat = '2'  AND e.debtor_typ = 12 $idstmt4

                UNION ALL
                SELECT e.particlr  FROM fin_payment_entry_others e  INNER JOIN fin_payment_entry f ON e.payent_id = f.id  WHERE f.trnscto = 'Others'  $orgstmt5  AND f.pay_approval_stat = '2'  AND e.othrhd = 12 $idstmt5 

                UNION ALL
                SELECT b.payment_creditor FROM fin_payment_entry_patty_cash b INNER JOIN fin_payment_entry a ON b.parent_id = a.id WHERE a.trnscto = 'Patty_Cash' $orgstmt4 AND a.pay_approval_stat = '2' AND b.head_id = 12 $idstmt66

                UNION ALL
                SELECT a.penalty_hldr_name  FROM prj_penalty_dtls a  WHERE a.status='1'  $orgstmt77  AND a.party_name=12 $idstmt77 

                UNION ALL
                SELECT a.penalty_hldr_name  FROM prj_waveoff f  INNER JOIN prj_penalty_dtls a  ON f.pnlty_id = a.id  WHERE f.status='1'  AND a.party_name = 12  $orgstmt87 $idstmt77
                ) OR companynm IN ( SELECT client_id  FROM prj_billprint_ei  WHERE approve_status = '7'  AND client_id != ''  $orgstmt1 $idstmt6 )
            ) ORDER BY companynm ASC");
	$credcnt = $custqry->num_rows;

	if ($credcnt > 0) {
		$sl = 0;
		$msgg = '';
		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='11' align='center'><strong>EPC Debtor's Finance Report</strong></td></tr>
                        <tr>
                            <td colspan='6' align='center'>
                                <strong>Period : </strong>$fmdate to $todate
                            </td>
                            <td colspan='5' align='center'>
                                <strong>Organisation : </strong>$orgnname
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs'>Customer/ Company Name</th>
                            <th class='addrs'>Status</th>
                            <th>Type</th>
                            <th align='center'>GSTIN</th>
                            <th align='center'>PAN</th>
                            <th align='center'>Billing State</th>
                            <th class='alright'>Opening Balance</th>
                            <th class='alright'>Total Debit</th>
                            <th class='alright'>Total Credit</th>
                            <th class='alright'>Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>";
		$all_obamnt = 0;
		$all_dramnt = 0;
		$all_cramnt = 0;
		$all_cbamnt = 0;
		while ($custrec = $custqry->fetch_assoc()) {
			$id = $custrec['id'];
			$en_ledgdtls = $db->getEPCstatement($fdts, $tdts, $orgns, $id);
			$ledgdtls = json_decode($en_ledgdtls, true);
			$all_obamnt += $opnbalamt = $ledgdtls['ob'];
			//echo"<br>opnbalamt=".$opnbalamt;exit();

			$totdebamnt = 0;
			$totcredamnt = 0;
			if (isset($ledgdtls['filter_ledg_array'])) {
				$filter_ledg_array = $ledgdtls['filter_ledg_array'];
				foreach ($filter_ledg_array as $fla) {
					$totdebamnt += $fla['dr'];
					$totcredamnt += $fla['cr'];
				}
			}

			$all_dramnt += $totdebamnt;
			$all_cramnt += $totcredamnt;

			$companynm = $custrec['companynm'];
			$companynm = ucwords(strtolower($companynm));
			$cstmrtype = $custrec['cstmrtype'];
			$workph = $custrec['workph'];
			$gstin = $custrec['gstin'];
			$all_cbamnt += $balance = $opnbalamt + $totcredamnt - $totdebamnt;
			$totdebamnt = number_format((float)$totdebamnt, 2, '.', '');
			$totcredamnt = number_format((float)$totcredamnt, 2, '.', '');
			$balance = number_format((float)$balance, 2, '.', '');
			
			$custqry2 = mysqli_query($con, "SELECT x.pan, x.tan, x.pan_or_tan_prefer, IFNULL(y.sname,'NA') AS state_name, x.status FROM `fin_customers` x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
			if ($row2 = mysqli_fetch_assoc($custqry2)) {
				$panNumber = ($row2['pan_or_tan_prefer'] == '0') ? $row2['pan'] : $row2['tan'];
				if (empty($panNumber)) $panNumber = 'Not Available';
				$state_name = ucwords(strtolower($row2['state_name']));
				$status_text = ($row2['status'] == 1) ? "" : "Inactive / Not Verified";
			}


			$sl++;
			$msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td class='addrs'>$companynm</td>
                                <td class='addrs'>$status_text</td>
                                <td>$cstmrtype</td>
                                <td align='center'>$gstin</td>
                                <td align='center'>$PanNumber</td>
                                <td align='center'>$state_name</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$opnbalamt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totdebamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totcredamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$balance</td>
                            </tr>";
		}
		$all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
		$all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
		$all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
		$all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
		$msgg .= "
                        <tr>
                            <td colspan='7' align='right'><strong>TOTAL</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_obamnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_dramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cbamnt</strong></td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();
		$pdfname = "epc_list" . time();
	}
} else if (isset($_POST['action']) && $_POST['action'] == "supplist4ledgr") {
	include_once("../mpdf/mpdf/mpdf.php");
	$mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
	$mpdf->setFooter('{PAGENO}');
	ob_start();

	$orgns = $_REQUEST['organisation_id'];
	$fmdate = $_REQUEST['frm_date'];
	$fdts = date("Y-m-d", strtotime($fmdate));
	$todate = $_REQUEST['t_date'];
	$tdts = date("Y-m-d", strtotime($todate));
	$custid = $_REQUEST['c_id'];

	if (isset($custid) && $custid != "") {
		$idstmt="AND a.suplr_id=$custid";
		$idstmt2="AND b.user_id=$custid";
		$idstmt3="AND a.expense_reasons_subgroup=$custid";
		$idstmt4="AND c.nm=$custid";
		$idstmt5="AND b.suplrnm=$custid";
		$idstmt6="AND b.particlr=$custid";
		$idstmt7="AND a.seltypname=$custid";
		$idstmt66 = " AND b.payment_creditor = '$custid' ";
		$idstmt99 = " AND a.suplr_id = '$custid' ";
		$idstmt88 = " AND c.invoice_name = '$custid' "; 
		$idstmt55 = " AND a.paymentLedgerTo_no = '$custid' "; 
		$idstmt77 = " AND a.penalty_hldr_name = '$custid' "; 
		$idstmt87 = " AND a.penalty_hldr_name = '$custid' "; 
		$idstmt33 = " AND b.chqclient = '$custid' "; 
		$idstmt15 = " AND b.clientnm = '$custid' "; 
	} else {
		$idstmt="";
		$idstmt2="";
		$idstmt3="";
		$idstmt4="";
		$idstmt5="";
		$idstmt6="";
		$idstmt7="";
		$idstmt66 = "";
		$idstmt99 = "";
		$idstmt88 = "";
		$idstmt55 = "";
		$idstmt77 = "";
		$idstmt87 = "";
		$idstmt33 = "";
		$idstmt15 = "";
	}
	if ($orgns == 1000) {
		$orgnname="All";
		$orgstmt="";
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt3="";
		$orgstmt4="";
		$orgstmt5="";
		
		$orgstmt66 = "";
		$orgstmt99 = "";
		$orgstmt88 = "";
		$orgstmt55 = "";
		$orgstmt77 = "";
		$orgstmt87 = "";
	} else {
		$orgstmt="AND a.org=$orgns";
		$orgstmt1="AND a.org_id=$orgns";
		$orgstmt2="AND b.organisation=$orgns";
		$orgstmt3="AND b.org_id=$orgns";
		$orgstmt4="AND a.orgnsn=$orgns";
		$orgstmt5="AND a.orgnsn_name=$orgns";
	
		$orgstmt66 = " AND b.org_id= '$orgns'";
		$orgstmt99 = " AND a.org_id= '$orgns'";
		$orgstmt88 = " AND b.organ_id= '$orgns'";
		$orgstmt55 = " AND a.orgId= '$orgns'";
		$orgstmt77 = "AND a.organization_name= '$orgns'";
		$orgstmt87 = "AND a.organization_name= '$orgns'";

		$orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
	}

	// This query is commented becuase of Sushant told to chagne supplier invoice billed value to Actual value  (02-01-2025 ) #sreedhar ------------------------

	$ledgrres = mysqli_query($con, "SELECT * FROM (
    	(SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.challan_no AS invoice_no, 	
            b.actl_tot AS cr, NULL AS dr, DATE_FORMAT(a.challan_dt, '%Y-%m-%d') AS createddate 
         FROM fin_inv_proc_supplier a 
         RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
         RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id 
         LEFT JOIN prj_supplier d ON d.id=a.suplr_id 
         WHERE a.apv_status='1' AND a.challan_no!='' AND d.sup_status='1' $orgstmt1 $idstmt GROUP BY a.id)
    	
        UNION ALL
    	
    	(SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.invNo AS invoice_no, 
            a.totinvoiceAmnt AS cr, NULL AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate 
         FROM fin_inv_proc_supplier_SHMRN a 
         LEFT JOIN prj_supplier d ON (a.suplr_id = d.id) 
         WHERE a.status ='1' $orgstmt1 $idstmt)

		UNION ALL	
    	(SELECT 99 AS usertype, 90 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_supplier` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='1' $idstmt99 $orgstmt99)
    	
        UNION ALL
    	(SELECT 1 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.supplier_name AS username, d.sup_tin_no, b.debit_note_no AS invoice_no, 
            NULL AS cr, b.total_amt AS dr, DATE_FORMAT(b.return_date, '%Y-%m-%d') AS createddate 
         FROM debit_notes b 
         RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id 
         LEFT JOIN prj_supplier d ON d.id=b.user_id 
         WHERE b.user_type=1 AND d.sup_status='1' $orgstmt3 $idstmt2 AND b.status=1 GROUP BY c.debitnote_id)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.supplier_name AS username, c.sup_tin_no, b.ref_no AS invoice_no, 
            NULL AS cr, a.amount AS dr, DATE_FORMAT(a.exp_dt, '%Y-%m-%d') AS createddate 
         FROM exp_journal_expenditure a 
         LEFT JOIN exp_journal_entry b ON a.journal_id=b.id 
         LEFT JOIN prj_supplier c ON c.id=a.expense_reasons_subgroup 
         WHERE b.finl_aprvl='1' AND a.expense_reasons=1 AND c.sup_status='1' $orgstmt2 $idstmt3)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, 
            NULL AS cr, c.dbt AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
         FROM adjustment_entry a
         LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
         LEFT JOIN prj_supplier d ON c.nm=d.id  
         WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 AND c.inv_typ=1 $idstmt4)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, 
            c.crdt AS cr, NULL AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
         FROM adjustment_entry a 
         LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
         LEFT JOIN prj_supplier d ON c.nm=d.id  
         WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 AND c.inv_typ=1 $idstmt4)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Credit' $idstmt5 GROUP BY b.payent_id)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Debit' $idstmt5 GROUP BY b.payent_id)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.particlr 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 $idstmt6)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.particlr 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 $idstmt6)
         
        UNION ALL

        (SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_supplier d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Credit' AND b.debtor_typ='1' )

        UNION ALL

        (SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_supplier d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Debit' AND b.debtor_typ='1' )

		-- Newlyadded belows all
		UNION ALL
		(SELECT 66 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') $orgstmt66 $idstmt66)

    	UNION ALL
    	(SELECT 66 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') $orgstmt66 $idstmt66)
		
        UNION ALL
		(SELECT 33 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' $orgstmt5 $idstmt33)

    	UNION ALL
    	(SELECT 33 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' $orgstmt5 $idstmt33)


        UNION ALL 
        (SELECT 88 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.supplier_name AS username, d.sup_tin_no,  b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM fin_rxil_bankerupdate a  INNER JOIN fin_rxil_discounting b ON a.request_no = b.id  INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id  INNER JOIN prj_supplier d ON d.id = c.invoice_name  WHERE a.status = '1' AND c.invoice_type='1' $idstmt88 $orgstmt88)
    
    	UNION ALL
    	(SELECT 55 AS usertype, 50 AS type, a.id,a.paymentLedgerTo_no AS userid, d.supplier_name AS username, d.sup_tin_no,a.reqNo AS invoice_no, NULL AS cr, a.reqAmount AS dr, DATE_FORMAT(a.createdDt, '%Y-%m-%d') AS createddate FROM fin_direct_payments a INNER JOIN prj_supplier d ON (a.paymentLedgerTo_no = d.id) WHERE a.paymentLdrHdId='1' AND  a.paymentType_code IN ('2','5') AND a.status='1' $idstmt55 $orgstmt55)
    	
    	UNION ALL
    	(SELECT 75 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS `username`, d.`sup_tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_supplier d ON (a.penalty_hldr_name = d.id) WHERE a.status='1' AND a.party_name='1' $idstmt77 $orgstmt77)
    	
    	UNION ALL
    	(SELECT 87 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS username, d.`sup_tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '1' INNER JOIN prj_supplier d ON a.penalty_hldr_name = d.id WHERE f.status='1' $idstmt87 $orgstmt87)
    	
    	UNION ALL
    
    	(SELECT 1 AS usertype, 7 AS type, a.id, a.seltypname AS userid, c.supplier_name AS username, c.sup_tin_no, 'Opening Balance' AS invoice_no,
    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
    		DATE_FORMAT(a.opnbal_date, '%Y-%m-%d') AS createddate 
         FROM fin_opening_balance a 
         LEFT JOIN prj_supplier c ON c.id=a.seltypname 
         WHERE a.status='1' AND c.sup_status='1' $orgstmt4 AND a.opnbalfor=1 AND a.opnbal_date>='$fdts' $idstmt7)
    ) results
    ORDER BY createddate ASC");


	$credcnt = mysqli_num_rows($ledgrres);
	$finreport = array();
	while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
		$usertype = $ledgrrec['usertype'];
		$username = ucwords(strtolower(trim($ledgrrec['username'])));
		if ($username != "") $finreport[$username][] = $ledgrrec;
	}
	//echo"<br><pre>";print_r($finreport);echo"</pre>";
	ksort($finreport); ?>
	<style type="text/css">
		table {
			border-collapse: collapse;
			font-size: 12px;
		}

		table,
		td,
		th {
			border: 1px solid lightgrey;
		}

		table>tbody>tr>td {
			padding-top: 15px !important;
			padding-bottom: 15px !important;
		}
	</style>

	<div id="page_print">
		<div id="print_header"></div>
		<div id="print_body">
			<div class="full_page">
				<table width="100%">
					<thead>
						<tr>
							<td colspan="11" align="center"><strong>Supplier Finance Report</strong></td>
						</tr>
						<tr>
							<td colspan="6" align="center"><strong>Period : </strong><?php echo $fmdate; ?> to <?php echo $todate; ?> </td>
							<td colspan="5" align="center"><strong>Organisation : </strong><?php echo $orgnname; ?></td>
						</tr>
						<tr class="info">
							<th>S/N</th>
							<th>Name</th>
							<th>Status</th>
							<th>Head</th>
							<th>GSTIN</th>
							<th>PAN</th>
							<th>Billing State</th>
							<th style="text-align: right;">Opening Balance</th>
							<th style="text-align: right;">Total Debit</th>
							<th style="text-align: right;">Total Credit</th>
							<th style="text-align: right;">Closing Balance</th>
						</tr>
					</thead>
					<tbody>
						<?php
						//=========supplier report==========
						$sl = 0;
						$all_obamnt = 0;
						$all_dramnt = 0;
						$all_cramnt = 0;
						$all_cbamnt = 0;
						$usrtyp = 1;
						foreach ($finreport as $usrnm => $usrdtl) {

							$usrid = $usrdtl[0]['userid'];
							$utype = $usrtyp;
							$hdname = "Supplier";

							$sl++;
							$tot_cr = 0;
							$tot_db = 0;
							if ($orgns == 1000) {
								$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
							} else {
								$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
							}
							if ($opnbalamt == "") $opnbalamt = 0;
							$opening_balamnt = $opnbalamt;
							foreach ($usrdtl as $usrrec) {
								//echo"<br>usrdtl=".$usrrec['id'];

								//==========conditions============
								$ledg = $usrrec;
								$adjid = $ledg['id'];
								//$usrnm=$ledg['username'];
								$gstin = $ledg['gstin'];
								//$createddate=$ledg['createddate'];
								//echo"adjid=".$adjid;
								//$aeinvtyp=$ledg['invtype'];
								//$aesupid=$ledg['particulars'];
								//========for Adjustment entry========
								if ($ledg['type'] == 5) {
									if ($ledg['dr'] != NULL) {
										$dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
										if ($dbcnt > 1) {
											$ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
										}
									} else if ($ledg['cr'] != NULL) {
										$cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
										if ($cdcnt > 1) {
											$ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
										}
									}
								}

								$dr = $ledg['dr'];
								$cr = $ledg['cr'];

								//=============from to date specific============
								if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
									$tot_db += $dr;
									$tot_cr += $cr;
								} else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
									$ledg['bal'] = $opening_balamnt + $cr - $dr;
									$opening_balamnt = $ledg['bal'];
								}
								//=============from to date specific============
								unset($ledg);
								//==========conditions============
							}

							$closing_balance = $opening_balamnt + $tot_cr - $tot_db;

							$all_obamnt += $opening_balamnt;
							$all_dramnt += $tot_db;
							$all_cramnt += $tot_cr;
							$all_cbamnt += $closing_balance;

							$opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
							$tot_db = number_format((float)$tot_db, 2, '.', '');
							$tot_cr = number_format((float)$tot_cr, 2, '.', '');
							$closing_balance = number_format((float)$closing_balance, 2, '.', '');

							$custqry = mysqli_query($con, "SELECT x.supplier_name, x.supplier_pan, IFNULL(y.sname, 'NA') AS state_name, x.sup_status FROM prj_supplier x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
							if ($custrec = mysqli_fetch_assoc($custqry)) {
								$display_text = ucwords(strtolower($custrec['supplier_name']));
								$panNumber = !empty($custrec['supplier_pan']) ? strtoupper($custrec['supplier_pan']) : 'Not Available';
								$state_name = ucwords(strtolower($custrec['state_name']));
								$status_text = ($custrec['sup_status'] == 1) ? "" : "Inactive / Not Verified";
							}

						?>
							<tr>
								<td><?php echo $sl; ?></td>
								<td><?php echo $display_text; ?></a></td>
								<td><?php echo $status_text; ?></td>
								<td><?php echo $hdname; ?></td>
								<td><?php echo $gstin; ?></td>
								<td><?php echo $panNumber; ?></td>
								<td><?php echo $state_name; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $opening_balamnt; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_db; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_cr; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $closing_balance; ?></td>
							</tr>
						<?php
							//}
						}
						if ($credcnt > 0) {
							$all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
							$all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
							$all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
							$all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
						?>
							<tr>
								<td colspan="7" align="right"><strong>TOTAL</strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_obamnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_dramnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_cramnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_cbamnt; ?></strong></td>
							</tr>
						<?php
						}
						//exit();
						//=========supplier report==========
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
<?php
	$html = ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html);
	$mpdf->Output('sup_fin_rep_' . time() . '.pdf', 'I');
	exit();
} else if (isset($_POST['action']) && $_POST['action'] == "vendlist4ledgr") {
	include_once("../mpdf/mpdf/mpdf.php");
	$mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
	$mpdf->setFooter('{PAGENO}');
	ob_start();
	//$credid = $_POST['credid'];    
	$orgns = $_REQUEST['organisation_id'];
	$fmdate = $_REQUEST['frm_date'];
	$fdts = date("Y-m-d", strtotime($fmdate));
	$todate = $_REQUEST['t_date'];
	$tdts = date("Y-m-d", strtotime($todate));
	$custid = $_REQUEST['c_id'];

	if (isset($custid) && $custid != "") {
		$idstmt = "AND a.vendornm=$custid";
        $idstmt2 = "AND b.user_id=$custid";
        $idstmt3 = "AND a.expense_reasons_subgroup=$custid";
        $idstmt4 = "AND c.nm=$custid";
        $idstmt5 = "AND b.vndrnm=$custid";
        $idstmt6 = "AND b.particlr=$custid";
        $idstmt7 = "AND a.seltypname=$custid";
        $idstmt88 = " AND c.invoice_name = '$custid' ";
        $idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
        $idstmt44 = " AND a.suplr_id = '$custid' ";
        $idstmt75 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt66 = " AND b.payment_creditor = '$custid' ";
        $idstmt15 = " AND b.clientnm = '$custid' "; 
	} else {
        $idstmt = "";
        $idstmt2 = "";
        $idstmt3 = "";
        $idstmt4 = "";
        $idstmt5 = "";
        $idstmt6 = "";
        $idstmt7 = "";
        $idstmt88 = "";
        $idstmt99 = "";
        $idstmt44 = "";
        $idstmt75 = "";
        $idstmt87 = "";
        $idstmt66 = "";
        $idstmt15 = "";
	}

	if ($orgns == 1000) {
        $orgnname = "All";
        $orgstmt = "";
        $orgstmt1 = "";
        $orgstmt2 = "";
        $orgstmt3 = "";
        $orgstmt4 = "";
        $orgstmt5 = "";
        $orgstmt6 = "";
        $orgstmt7 = "";
        $orgstmt8 = "";
        $orgstmt9 = "";
        $orgstmt88 = "";
        $orgstmt99 = "";
        $orgstmt75 = "";
        $orgstmt87 = "";
        $orgstmt66 = "";
        $orgstmt44 = "";
	} else {
        $orgstmt = "AND a.org=$orgns";
        $orgstmt1 = "AND a.org_id=$orgns";
        $orgstmt2 = "AND b.organisation=$orgns";
        $orgstmt3 = "AND b.org_id=$orgns";
        $orgstmt4 = "AND a.orgnsn=$orgns";
        $orgstmt5 = "AND a.orgnsn_name=$orgns";
        $orgstmt6 = "AND a.organisation=$orgns";
        $orgstmt7 = "AND c.organisation=$orgns";
        $orgstmt8 = "AND b.to_org_id=$orgns";
        $orgstmt9 = "AND a.orgn=$orgns";
        $orgstmt88 = " AND b.organ_id= '$orgns'";
        $orgstmt99 = " AND x.orgId= '$orgns'";
        $orgstmt75 = " AND a.organization_name= '$orgns'";
        $orgstmt87 = " AND a.organization_name= '$orgns'";
        $orgstmt66 = " AND b.org_id= '$orgns'";
        $orgstmt44 = " AND a.org_id= '$orgns'";
		$orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
	}

	//==========details===============
	$ledgrres = mysqli_query($con, "SELECT * FROM (
            (SELECT 2 AS usertype, 1 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no AS gstin, a.invno AS invoice_no, SUM(b.totl) AS cr, NULL AS dr, a.userdt AS createddate FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id LEFT JOIN prj_vendor c ON c.id = a.vendornm WHERE a.status = '1' $orgstmt $idstmt GROUP BY a.id )
              
			UNION ALL
            (SELECT 2 AS usertype,  2 AS type,  b.id,  b.user_id AS userid,  d.vendor_name AS username,  d.tin_no,  b.debit_note_no AS invoice_no,  NULL AS cr,  b.total_amt AS dr,  b.return_date AS createddate   FROM debit_notes b  RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id  LEFT JOIN prj_vendor d ON d.id = b.user_id  WHERE b.user_type = 2  $orgstmt3 $idstmt2 AND b.status = 1  GROUP BY c.debitnote_id )
              
			UNION ALL
            (SELECT 2 AS usertype,  3 AS type,  b.id,  a.expense_reasons_subgroup AS userid,  c.vendor_name AS username,  c.tin_no,  b.ref_no AS invoice_no,  NULL AS cr,  a.amount AS dr,  a.exp_dt AS createddate  FROM exp_journal_expenditure a  LEFT JOIN exp_journal_entry b ON a.journal_id = b.id  LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup  WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' $orgstmt2 $idstmt3 )
              
			UNION ALL
            ( SELECT 2 AS usertype, 4 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no, a.invno AS invoice_no, NULL AS cr, a.trspamnt AS dr, a.userdt AS createddate FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id LEFT JOIN fin_grouping_subtype d ON d.id = a.trs LEFT JOIN prj_vendor c ON c.id = a.vendornm WHERE a.status = '1' $orgstmt $idstmt AND a.is_tds = 1 GROUP BY a.id )
              
			UNION ALL
            (SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN prj_vendor d ON c.nm = d.id WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 1 AND d.vendor_status = '1' AND c.inv_typ = 2 $idstmt4 )
              
			UNION ALL
            (SELECT 2 AS usertype,  5 AS type,  a.id,  c.nm,  d.vendor_name,  d.tin_no,  a.adj_no AS invoice_no,  c.crdt AS cr,  NULL AS dr,  a.entry_date AS createddate  FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN prj_vendor d ON c.nm = d.id WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 2 AND d.vendor_status = '1' AND c.inv_typ = 2 $idstmt4 )
              
			UNION ALL
            ( SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.vndrnm WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Credit' AND d.vendor_status = '1' )
              
            UNION ALL
            ( SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.vndrnm WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Debit' AND d.vendor_status = '1' )

			UNION ALL
            (SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid,  d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Credit' AND b.debtor_typ='2' )
    
            UNION ALL
            (SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_vendor d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Debit' AND b.debtor_typ='2' )


            UNION ALL
            ( SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND d.vendor_status = '1' )
              
			UNION ALL
			( SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND d.vendor_status = '1' )

            UNION ALL (SELECT 2 AS usertype, 40 AS type, a.id, a.suplr_id AS userid, d.vendor_name AS username, d.tin_no AS tin_no, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_vendor` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='2' $idstmt44 $orgstmt44)

            UNION ALL (SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') $orgstmt66 $idstmt66)

            UNION ALL (SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') $orgstmt66 $idstmt66)

        
            UNION ALL (SELECT 2 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.vendor_name AS username, d.tin_no, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='2' $orgstmt88 $idstmt88 )

            UNION ALL (SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.vendor_name AS username,d.tin_no,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_vendor d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') $orgstmt99 $idstmt99 )
              
            UNION ALL
    	    (SELECT 2 AS usertype, 75 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_vendor d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='2' AND a.status='1' $orgstmt75 $idstmt75 )

		    UNION ALL
		    (SELECT 2 AS usertype, 87 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' INNER JOIN prj_vendor d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87 $idstmt87 )

            UNION ALL
            (SELECT 2 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.vendor_name AS username, d.tin_no, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_vendor d ON d.id = a.seltypname WHERE a.status = '1' $orgstmt4 $idstmt7 AND a.opnbalfor = 2 AND a.opnbal_date >= '$fdts' AND d.vendor_status = '1' )
           ) results
        ORDER BY createddate ASC");

	$credcnt = mysqli_num_rows($ledgrres);
	$finreport = array();
	while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
		$usertype = $ledgrrec['usertype'];
		$username = ucwords(strtolower(trim($ledgrrec['username'])));
		if ($username != "") $finreport[$username][] = $ledgrrec;
	}
	//echo"<br><pre>";print_r($finreport);echo"</pre>";
	ksort($finreport); ?>
	<style type="text/css">
		table {
			border-collapse: collapse;
			font-size: 12px;
		}

		table,
		td,
		th {
			border: 1px solid lightgrey;
		}

		table>tbody>tr>td {
			padding-top: 15px !important;
			padding-bottom: 15px !important;
		}
	</style>

	<div id="page_print">
		<div id="print_header"></div>
		<div id="print_body">
			<div class="full_page">
				<table width="100%">
					<thead>
						<tr>
							<td colspan="11" align="center"><strong>Vendor Finance Report</strong></td>
						</tr>
						<tr>
							<td colspan="6" align="center"><strong>Period : </strong><?= $fmdate ?> to <?= $todate ?> </td>
							<td colspan="5" align="center"><strong>Organisation : </strong><?= $orgnname ?></td>
						</tr>
						<tr class="info">
							<th>S/N</th>
							<th>Name</th>
							<th>Status</th>
							<th>Head</th>
							<th>GSTIN</th>
							<th>PAN</th>
							<th>Billing State</th>
							<th style="text-align: right;">Opening Balance</th>
							<th style="text-align: right;">Total Debit</th>
							<th style="text-align: right;">Total Credit</th>
							<th style="text-align: right;">Closing Balance</th>
						</tr>
					</thead>
					<tbody>
						<?php
						//=========vendor report==========
						$sl = 0;
						$all_obamnt = 0;
						$all_dramnt = 0;
						$all_cramnt = 0;
						$all_cbamnt = 0;
						$usrtyp = 2;
						foreach ($finreport as $usrnm => $usrdtl) {
							$usrid = $usrdtl[0]['userid'];
							$utype = $usrtyp;
							$hdname = "Vendor";
							$sl++;
							$tot_cr = 0;
							$tot_db = 0;
							if ($orgns == 1000) {
								$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
							} else {
								$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
							}
							if ($opnbalamt == "") $opnbalamt = 0;
							$opening_balamnt = $opnbalamt;
							foreach ($usrdtl as $usrrec) {

								//==========conditions============
								$ledg = $usrrec;
								$adjid = $ledg['id'];
								$gstin = $ledg['gstin'];
								//========for Adjustment entry========
								if ($ledg['type'] == 5) {
									if ($ledg['dr'] != NULL) {
										$dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
										if ($dbcnt > 1) {
											$ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
										}
									} else if ($ledg['cr'] != NULL) {
										$cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
										if ($cdcnt > 1) {
											$ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
										}
									}
								}

								$dr = $ledg['dr'];
								$cr = $ledg['cr'];

								//=============from to date specific============
								if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
									$tot_db += $dr;
									$tot_cr += $cr;
								} else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
									$ledg['bal'] = $opening_balamnt + $cr - $dr;
									$opening_balamnt = $ledg['bal'];
								}
								//=============from to date specific============
								unset($ledg);
								//==========conditions============
							}

							$closing_balance = $opening_balamnt + $tot_cr - $tot_db;

							$finsummary[$usrtyp][$usrid]['username'] = $usrnm;
							$finsummary[$usrtyp][$usrid]['gstin'] = $gstin;
							$all_obamnt += $finsummary[$usrtyp][$usrid]['ob'] = $opening_balamnt;
							$all_dramnt += $finsummary[$usrtyp][$usrid]['dr'] = $tot_db;
							$all_cramnt += $finsummary[$usrtyp][$usrid]['cr'] = $tot_cr;
							$all_cbamnt += $finsummary[$usrtyp][$usrid]['cb'] = $closing_balance;
							//$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
							$opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
							$tot_db = number_format((float)$tot_db, 2, '.', '');
							$tot_cr = number_format((float)$tot_cr, 2, '.', '');
							$closing_balance = number_format((float)$closing_balance, 2, '.', '');
							$custqry = mysqli_query($con, "SELECT x.vendor_name, x.vendor_pan, IFNULL(y.sname, 'NA') AS state_name, x.vendor_status FROM prj_vendor x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
							if ($custrec = mysqli_fetch_assoc($custqry)) {
								$display_text = ucwords(strtolower($custrec['vendor_name']));
								$panNumber = !empty($custrec['vendor_pan']) ? strtoupper($custrec['vendor_pan']) : 'Not Available';
								$state_name = ucwords(strtolower($custrec['state_name']));
								$status_text = ($custrec['vendor_status'] == 1) ? "" : "Inactive / Not Verified";
							}
						?>
							<tr>
								<td><?php echo $sl; ?></td>
								<td><?php echo $display_text; ?></td>
								<td><?php echo $status_text; ?></td>
								<td><?php echo $hdname; ?></td>
								<td><?php echo $gstin; ?></td>
								<td><?php echo $panNumber; ?></td>
								<td><?php echo $state_name; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $opening_balamnt; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_db; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_cr; ?></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $closing_balance; ?></td>
							</tr>
						<?php
						}
						if ($credcnt > 0) {
							$all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
							$all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
							$all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
							$all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
						?>
							<tr>
								<td colspan="7" align="right"><strong>TOTAL</strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_obamnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_dramnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_cramnt; ?></strong></td>
								<td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_cbamnt; ?></strong></td>
							</tr>
						<?php
						}
						//exit();
						//=========vendor report==========
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
<?php
	$html = ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html);
	// D is for download, I is for browser output, F is for local save, S is to return as string.
	//$mpdf->Output('all_head_ldgr_'.time().'.pdf','D'); 
	$mpdf->Output('vend_ldgr_' . time() . '.pdf', 'I');
	exit();
} else if (isset($_POST['action']) && $_POST['action'] == "inv_detail") {
	//$credid = $_POST['credid'];
	$dispatchid = $_POST['dispatchid'];
	$disquery = $db->getRecordsfromDatabase("*", "crmwtp_dispatch_details", "id=$dispatchid", "", "");
	$disitmqry = $db->getRecordsfromDatabase("material_id,dispatch_qty", "crmwtp_dispatch_items", "dispatch_id=$dispatchid", "id DESC", "");
	$disitemcnt = $disitmqry->num_rows;
	if ($disitemcnt > 0) {
		$msgg = '';
		while ($disrec = $disquery->fetch_assoc()) {
			$cust_id = $disrec['customer'];
			$do_id = $disrec['do_id'];
			$so_no = $disrec['so_no'];
			$invoice_no = $disrec['invoice_no'];
			$invoice_date = $disrec['invoice_date'];
			$format_invoice_date = date("d M Y", strtotime($invoice_date));
			$challan_no = $disrec['challan_no'];
			$challan_date = $disrec['challan_date'];
			$format_challan_date = date("d M Y", strtotime($challan_date));
			$total_amt = $disrec['challan_amount'];
			$total_amt_frmt = number_format((float)$total_amt, 2, '.', '');

			$transporter = $disrec['transporter'];
			$lr_no = $disrec['lr_no'];
			$vehicle_no = $disrec['vehicle_no'];
			$mode = $disrec['mode'];
			$driver_name = $disrec['driver_name'];
			$driver_contno = $disrec['driver_contno'];

			$status = $disrec['dispatch_status']; //3:Factory Approval
			$created_by = $disrec['created_by'];
			$approved_by_id = $disrec['approved_by_id'];
			if ($status == 3) {
				$stname = "Both Finance & Factory Approved";
				$ststyle = "success";
			} else if ($status == 2) {
				$stname = "! Cancelled";
				$ststyle = "danger";
			} else {
				$stname = "Only Finance Approved";
				$ststyle = "warning";
			}

			$po_id = $db->shownamefromidAlt("po_id", "crmwtp_solist", "id=$do_id");
			$company_address = $db->shownamefromidAlt("company_address", "dd_crmwtp_po_details", "id=$po_id");
			$head_id = $db->shownamefromidAlt("subtype", "dd_crmwtp_po_details", "id=$po_id");
			$subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$head_id");
			$to_org_id = $db->shownamefromidAlt("organisation", "dd_crmwtp_po_details", "id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$sid = $compdtlrec['sid'];
				$addrs_1 = $compdtlrec['addrs_1'];
				$addrs_2 = $compdtlrec['addrs_2'];
				$addrs_3 = $compdtlrec['addrs_3'];
				$gst_no = $compdtlrec['gst_no'];
			}
			$orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "id=$cust_id", "", "");
			while ($custdtlrec = $custdtlqry->fetch_assoc()) {
				$companynm = $custdtlrec['companynm'];
				$bilstate = $custdtlrec['bilstate'];
				$gstin = $custdtlrec['gstin'];
				$biladd = $custdtlrec['biladd'];
				$bilcity = $custdtlrec['bilcity'];
				$bilzip = $custdtlrec['bilzip'];
				$bilcntry = $custdtlrec['bilcntry'];
			}
			$custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:700px;background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='11' align='center'><strong>DISPATCH DETAILS</strong></td></tr>
                        <tr>
                            <td colspan='5' class='addrs'>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Challan No : </strong>$challan_no<br>
                                <strong>SO No : </strong>$so_no
                            </td>
                            <td colspan='6' class='addrs'>
                                <strong>Invoice Date : </strong>$format_invoice_date<br>
                                <strong>Challan Date : </strong>$format_challan_date<br>
                                <strong>Entered By : </strong>$fullname
                            </td>                            
                        </tr>
                        <tr>
                            <td colspan='5' class='addrs'>
                                <strong>Transporter : </strong>$transporter<br>
                                <strong>LR No : </strong>$lr_no<br>
                                <strong>Vehicle No : </strong>$vehicle_no
                            </td>
                            <td colspan='6' class='addrs'>
                                <strong>Mode : </strong>$mode<br>
                                <strong>Driver Name : </strong>$driver_name<br>
                                <strong>Driver No : </strong>$driver_contno
                            </td>                            
                        </tr>
                        <tr>
                            <td colspan='5' class='addrs'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$addrs_1<br>
                                $addrs_2, $addrs_3, $orgstatename<br>
                                <strong>GST No : </strong>$gst_no
                            </td>
                            <td colspan='6' class='addrs'>
                                <strong>Customer/Company</strong><br>
                                $companynm<br>$biladd<br>
                                $bilcity-$bilzip, $custstname, $bilcntry<br>
                                <strong>GST No : </strong>$gstin
                            </td>
                            
                        </tr>
                        <tr><td colspan='11' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th style='width:100px;'>Particulars</th>
                            <th>HSN</th>
                            <th class='alright'>Quantity<br>Returned</th>
                            <th align='center'>UOM</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_qnt = 0;

		if ($disitemcnt > 0) {
			$tot_taxable = 0;
			$tot_igst = 0;
			$tot_cgst = 0;
			$tot_sgst = 0;
			while ($disitemrec = $disitmqry->fetch_assoc()) {
				//$id=$disitemrec['id'];
				//$creditnote_id=$disitemrec['creditnote_id'];
				$mat_id = $disitemrec['material_id'];
				$model_name = $db->shownamefromidAlt("model_name", "crmwtp_product_details", "id=$mat_id");
				$dispqnty = $disitemrec['dispatch_qty'];

				$itmdtlqry = $db->getRecordsfromDatabase("uom,hsn,rate,igst,cgst,sgst", "crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id", "", "");
				while ($itmdtlrec = $itmdtlqry->fetch_assoc()) {
					$uom = $itmdtlrec['uom'];
					$hsn = $itmdtlrec['hsn'];
					$rate_per_qty = $itmdtlrec['rate'];
					$igst = $itmdtlrec['igst'];
					$cgst = $itmdtlrec['cgst'];
					$sgst = $itmdtlrec['sgst'];
				}

				$tot_taxable += $disp_qty_amt = $rate_per_qty * $dispqnty;

				//$igst=$disitemrec['igst'];
				if ($igst > 0) {
					$igst_amnt = ($igst / 100) * $disp_qty_amt;
					$tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
				} else $igst_amnt = '0.00';
				//$cgst=$disitemrec['cgst'];
				if ($cgst > 0) {
					$cgst_amnt = ($cgst / 100) * $disp_qty_amt;
					$tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
				} else $cgst_amnt = '0.00';
				//$sgst=$disitemrec['sgst'];
				if ($sgst > 0) {
					$sgst_amnt = ($sgst / 100) * $disp_qty_amt;
					$tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
				} else $sgst_amnt = '0.00';
				$tottax = $igst_amnt + $cgst_amnt + $sgst_amnt;
				$total = $disp_qty_amt + $tottax;
				$total = number_format((float)$total, 2, '.', '');
				$tot_qnt += $total;
				$sl++;
				$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td style='width:100px;'>$model_name</td>
                                    <td>$hsn</td>
                                    <td class='alright'>$dispqnty</td>
                                    <td align='center'>$uom</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$disp_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
				else $msgg .= $igst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
				else $msgg .= $cgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
				else $msgg .= $sgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
			}
			$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
			$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
			$tot_igst = number_format((float)$tot_igst, 2, '.', '');
			$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
			$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
			$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
			$tot_gst = number_format((float)$tot_gst, 2, '.', '');
			$msgg .= "
                            <tr>
                                <td colspan='6' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='11' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='11' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

		//echo $msgg;exit();

		if ($invoice_no == "") $pdfname = "INV" . time();
		else $pdfname = $invoice_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "epcinvdetail") {
	//$credid = $_POST['credid'];
	$dispatchid = $_POST['dispatchid'];
	//$dispatchid = $_REQUEST['invid'];
	$unique_id = $db->shownamefromidAlt("unique_id", "prj_billprint", "id=$dispatchid");

	$disquery = $db->getRecordsfromDatabase("*", "prj_billprint", "id=$dispatchid", "", "");
	$disitmqry = $db->getRecordsfromDatabase("bms_desc,total_unit,rate,igst,cgst,sgst,gst_val,amount", "prj_amt_details", "unique_id=$unique_id", "id ASC", "");
	$disitemcnt = $disitmqry->num_rows;
	if ($disitemcnt > 0) {
		$msgg = "";
		while ($disrec = $disquery->fetch_assoc()) {
			$client_name = $disrec['client_name'];
			$orgn = $disrec['orgn'];
			$billing_from = $disrec['billing_from'];
			$invoice_no = $disrec['inv_no'];
			$invoice_date = $disrec['ins_date'];
			$format_invoice_date = date("d M Y", strtotime($invoice_date));
			$status = $disrec['second_approve_status'];
			$created_by = $disrec['prprd_by_id'];
			if ($status == 1) {
				$stname = "Final Approved";
				$ststyle = "success";
			} else {
				$stname = "Pending";
				$ststyle = "warning";
			}
			$subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=12");
			$compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "org_id=$orgn AND addrss_type='Billing Address' AND sid=$billing_from", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$addrs_1 = $compdtlrec['addrs_1'];
				$addrs_2 = $compdtlrec['addrs_2'];
				$addrs_3 = $compdtlrec['addrs_3'];
				$gst_no = $compdtlrec['gst_no'];
			}

			$orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$billing_from");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "companynm='$client_name'", "", "");
			while ($custdtlrec = $custdtlqry->fetch_assoc()) {
				$companynm = $custdtlrec['companynm'];
				$bilstate = $custdtlrec['bilstate'];
				$gstin = $custdtlrec['gstin'];
				$biladd = $custdtlrec['biladd'];
				$bilcity = $custdtlrec['bilcity'];
				$bilzip = $custdtlrec['bilzip'];
				$bilcntry = $custdtlrec['bilcntry'];
			}
			$custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgn");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 215px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='9' align='center'><strong>INVOICE DETAILS</strong></td></tr>
                        <tr>
                            <td colspan='3'>
                                <strong>Head : </strong>" . $subtypenm . "<br>
                                <strong>Invoice No : </strong>" . $invoice_no . "<br>
                                <strong>Invoice Date : </strong>" . $format_invoice_date . "<br>
                                <strong>Entered By : </strong>" . $fullname . "
                            </td>
                            <td colspan='3' class='addrs'>
                                <strong>Organisation</strong><br>
                                " . $organisation . "<br>" . $addrs_1 . "<br>
                                " . $addrs_2 . "<br>" . $addrs_3 . ", " . $orgstatename . "<br>
                                <strong>GST No : </strong>" . $gst_no . "
                            </td>
                            <td colspan='3' class='addrs'>
                                <strong>Customer/Company</strong><br>
                                " . $companynm . "<br>" . $biladd . "<br>
                                " . $bilcity . "-" . $bilzip . "<br>
                                " . $custstname . ", " . $bilcntry . "<br>
                                <strong>GST No : </strong>" . $gstin . "
                            </td>                            
                        </tr>
                        <tr><td colspan='9' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th style='width:70px;'>Particulars</th>
                            <th class='alright'>Quantity</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_qnt = 0;
		if ($disitemcnt > 0) {
			$tot_taxable = 0;
			$tot_igst = 0;
			$tot_cgst = 0;
			$tot_sgst = 0;
			while ($disitemrec = $disitmqry->fetch_assoc()) {
				$model_name = $disitemrec['bms_desc'];
				$model_name = ucwords(strtolower($model_name));
				$dispqnty = $disitemrec['total_unit'];
				$uom = $disitemrec['uom'];
				$hsn = $disitemrec['hsn'];
				$rate_per_qty = $disitemrec['rate'];
				$igst = $disitemrec['igst'];
				$cgst = $disitemrec['cgst'];
				$sgst = $disitemrec['sgst'];
				$tottax = $disitemrec['gst_val'];
				$total = $disitemrec['amount'];
				$tot_taxable += $disp_qty_amt = $rate_per_qty * $dispqnty;
				if ($igst > 0) {
					$igst_amnt = ($igst / 100) * $disp_qty_amt;
					$tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
				} else $igst_amnt = '0.00';
				if ($cgst > 0) {
					$cgst_amnt = ($cgst / 100) * $disp_qty_amt;
					$tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
				} else $cgst_amnt = '0.00';
				if ($sgst > 0) {
					$sgst_amnt = ($sgst / 100) * $disp_qty_amt;
					$tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
				} else $sgst_amnt = '0.00';
				$total = number_format((float)$total, 2, '.', '');
				$tot_qnt += $total;
				$sl++;
				$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td style='width:100px;'>$model_name</td>
                                    <td class='alright'>$dispqnty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$disp_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
				else $msgg .= $igst_amnt;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
				else $msgg .= $cgst_amnt;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
				else $msgg .= $sgst_amnt;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
			}
			$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
			$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
			$tot_igst = number_format((float)$tot_igst, 2, '.', '');
			$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
			$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
			$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
			$tot_gst = number_format((float)$tot_gst, 2, '.', '');
			$msgg .= "
                            <tr>
                                <td colspan='4' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='9' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='9' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

		//echo $msgg;exit();

		if ($invoice_no == "") $pdfname = "INVEPC" . time();
		else $pdfname = $invoice_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "supp_inv_dtl") {
	//$credid = $_POST['credid'];
	$dispatchid = $_POST['dispatchid'];
	$is_tcs = $db->shownamefromidAlt("is_tcs", "fin_inv_proc_supplier", "id=$dispatchid");
	if ($is_tcs == 1) $billed_tcs = $db->shownamefromidAlt("billed_tcs", "fin_inv_proc_supplier_tcs", "sup_id=$dispatchid");
	else $billed_tcs = '0.00';
	// echo"<br>is_tcs=".$is_tcs;
	// echo"<br>billed_tcs=".$billed_tcs;
	$disquery = $db->getRecordsfromDatabase("*", "fin_inv_proc_supplier", "id=$dispatchid", "", "");
	$disitmqry = $db->getRecordsfromDatabase("*", "fin_inv_proc_meterial", "inv_supplier_id=$dispatchid", "id DESC", "");
	$disitemcnt = $disitmqry->num_rows;
	if ($disitemcnt > 0) {
		while ($disrec = $disquery->fetch_assoc()) {
			$suplr_id = $disrec['suplr_id'];
			//$do_id=$disrec['do_id'];
			$po_no = $disrec['po_no'];
			$org_id = $disrec['org_id'];
			$invoice_no = $disrec['challan_no'];
			$invoice_date = $disrec['challan_dt'];
			$format_invoice_date = date("d M Y", strtotime($invoice_date));
			$status = $disrec['status']; //3:Final Approved
			$created_by = $disrec['created_by'];
			//$approved_by_id=$disrec['approved_by_id'];
			if ($status == 3) {
				$stname = "Final Approved";
				$ststyle = "success";
			} else if ($status == 2) {
				$stname = "! Cancelled";
				$ststyle = "danger";
			} else {
				$stname = "Only Finance Approved";
				$ststyle = "warning";
			}

			//$po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$dispatchid");
			//$company_address=$db->shownamefromidAlt("company_address","dd_crmwtp_po_details","id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3", "prj_po_order x, pur_address y", "x.bill_addrss_id = y.id AND x.po_no = '$po_no'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$supl_gst = $compdtlrec['supl_gst'];
				$supl_address = $compdtlrec['supl_address'];
				$org_gst = $compdtlrec['gst_no'];
				$org_addrs_1 = $compdtlrec['addrs_1'];
				//$org_addrs_2=$compdtlrec['addrs_2'];
				//$org_addrs_3=$compdtlrec['addrs_3'];
			}

			//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$suppname = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$suplr_id");
			//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
		}
		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='11' align='center'><strong>DISPATCH DETAILS</strong></td></tr>
                        <tr>
                            <td colspan='4' class='addrs2'>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>PO No : </strong>$po_no<br>
                                <strong>Invoice Date : </strong>$format_invoice_date<br>
                                <strong>Entered By : </strong>$fullname
                            </td>
                            <td colspan='3' class='addrs3'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$org_addrs_1<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='4' class='addrs2'>
                                <strong>Supplier</strong><br>
                                $suppname<br>$supl_address<br>
                                <strong>GST No : </strong>$supl_gst
                            </td>                           
                        </tr>
                        <tr><td colspan='11' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs4'>Particulars</th>
                            <th>HSN</th>
                            <th class='alright'>Quantity</th>
                            <th align='center'>UOM</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_inv_val = 0;

		if ($disitemcnt > 0) {
			$tot_taxable = 0;
			$tot_igst = 0;
			$tot_cgst = 0;
			$tot_sgst = 0;
			$tot_gst = 0;
			while ($disitemrec = $disitmqry->fetch_assoc()) {
				//$id=$disitemrec['id'];
				//$creditnote_id=$disitemrec['creditnote_id'];
				//$mat_id=$disitemrec['material_id'];
				$model_name = $disitemrec['descp'];
				//$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
				$dispqnty = $disitemrec['qty_billed'];
				$uom = $disitemrec['uom'];
				$hsn = $disitemrec['hsn'];
				$rate_per_qty = $disitemrec['rate'];
				$igst = $disitemrec['igst'];
				$cgst = $disitemrec['cgst'];
				$sgst = $disitemrec['sgst'];
				$tot_taxable += $disp_qty_amt = $disitemrec['total'];

				$tot_igst += $igst_amnt = $disitemrec['igstamnt'];
				$tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
				$tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
				$tot_gst += $disitemrec['gstamnt'];
				$total = $disitemrec['totl'];

				//$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
				//$total=$disp_qty_amt+$tottax;
				$total = number_format((float)$total, 2, '.', '');
				$tot_inv_val += $total;
				$sl++;
				$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td class='addrs4'>$model_name</td>
                                    <td>$hsn</td>
                                    <td class='alright'>$dispqnty</td>
                                    <td align='center'>$uom</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$disp_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
				else $msgg .= $igst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
				else $msgg .= $cgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
				else $msgg .= $sgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
			}
			$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
			$tot_igst = number_format((float)$tot_igst, 2, '.', '');
			$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
			$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');

			$billed_tcs = number_format((float)$billed_tcs, 2, '.', '');
			$tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
			$tot_inv_val += $billed_tcs;
			$tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
			$tot_gst = number_format((float)$tot_gst, 2, '.', '');
			$msgg .= "
                            <tr>
                                <td colspan='6' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>";
			if ($is_tcs > 0) {
				$msgg .= "<tr>
                                    <td colspan='10' class='alright'><strong>TCS</strong></td>
                                    <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$billed_tcs</strong></td>
                                </tr>";
			}
			$msgg .= "
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt2</strong></td>
                            </tr>
                            <tr>
                                <td colspan='11' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='11' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

		//echo $msgg;exit();

		if ($invoice_no == "") $pdfname = "supp_inv_" . time();
		else $pdfname = $invoice_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "vend_inv_dtl") {
	$dispatchid = $_REQUEST['dispatchid'];
	//$is_tcs=$db->shownamefromidAlt("is_tcs","fin_inv_proc_supplier","id=$dispatchid");
	//if($is_tcs==1)$billed_tcs=$db->shownamefromidAlt("billed_tcs","fin_inv_proc_supplier_tcs","sup_id=$dispatchid");
	//else $billed_tcs='0.00';
	// echo"<br>is_tcs=".$is_tcs;
	// echo"<br>billed_tcs=".$billed_tcs;
	$disquery = $db->getRecordsfromDatabase("*", "fin_voucher", "id=$dispatchid", "", "");
	$disitmqry = $db->getRecordsfromDatabase("a.*,b.spname", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "voucher_id=$dispatchid", "id DESC", "");
	$disitemcnt = $disitmqry->num_rows;
	if ($disitemcnt > 0) {
		while ($disrec = $disquery->fetch_assoc()) {
			$suplr_id = $disrec['suplr_id'];
			//$joborder=$disrec['joborder'];
			//$projnm=$disrec['projnm'];
			$vendornm = $disrec['vendornm'];
			$billstate = $disrec['billstate'];
			$org_id = $disrec['org'];
			$invoice_no = $disrec['invno'];
			$invoice_date = $disrec['userdt'];
			$cdt = $disrec['cdt'];
			$format_entry_date = date("d M Y", strtotime($cdt));
			$format_invoice_date = date("d M Y", strtotime($invoice_date));
			$status = $disrec['status']; //3:Final Approved
			$created_by = $disrec['empcode'];
			//$approved_by_id=$disrec['approved_by_id'];
			if ($status == 3) {
				$stname = "Final Approved";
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

			$compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no", "prj_vendor", "id=$vendornm", "", "");
			while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
				$vendor_name = $compdtlrec2['vendor_name'];
				$vendor_address = $compdtlrec2['vendor_address'];
				$tin_no = $compdtlrec2['tin_no'];
			}

			//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
		}
		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 190px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 210px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 50px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:570px;background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='9' align='center'><strong>DISPATCH DETAILS</strong></td></tr>
                        <tr>
                            <td colspan='3' class='addrs2'>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Invoice Date : </strong>$format_invoice_date<br>
                                <strong>Entered By : </strong>$fullname<br>
                                <strong>Entry Date : </strong>$format_entry_date
                            </td>
                            <td colspan='3' class='addrs2'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$orgaddress<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='3' class='addrs3'>
                                <strong>Vendor</strong><br>
                                $vendor_name<br>$vendor_address<br>
                                <strong>GST No : </strong>$tin_no
                            </td>                           
                        </tr>
                        <tr><td colspan='9' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs4'>Particulars</th>
                            <th class='alright'>Quantity</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_inv_val = 0;

		if ($disitemcnt > 0) {
			$tot_taxable = 0;
			$tot_igst = 0;
			$tot_cgst = 0;
			$tot_sgst = 0;
			$tot_gst = 0;
			while ($disitemrec = $disitmqry->fetch_assoc()) {
				$spname = $disitemrec['spname'];
				$spname = ucwords(strtolower($spname));
				$dispqnty = $disitemrec['qty'];
				//$uom=$disitemrec['uom'];
				//$hsn=$disitemrec['hsn'];
				$rate_per_qty = $disitemrec['rt'];
				$igst = $disitemrec['igst'];
				$cgst = $disitemrec['cgst'];
				$sgst = $disitemrec['sgst'];
				$tot_taxable += $disp_qty_amt = $disitemrec['amnt'];

				$tot_igst += $igst_amnt = $disitemrec['igstamnt'];
				$tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
				$tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
				//$tot_gst+=$disitemrec['gstamnt'];
				$total = $disitemrec['totl'];

				//$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
				//$total=$disp_qty_amt+$tottax;
				$total = number_format((float)$total, 2, '.', '');
				$tot_inv_val += $total;
				$sl++;
				$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td class='addrs4'>$spname</td>
                                    <td class='alright'>$dispqnty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$disp_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
				else $msgg .= $igst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
				else $msgg .= $cgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
				else $msgg .= $sgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
			}
			$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
			$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
			$tot_igst = number_format((float)$tot_igst, 2, '.', '');
			$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
			$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
			//$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
			$tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
			//$tot_inv_val+=$billed_tcs;
			$tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
			$tot_gst = number_format((float)$tot_gst, 2, '.', '');
			$msgg .= "
                            <tr>
                                <td colspan='4' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>";
			if ($is_tcs > 0) {
				$msgg .= "<tr>
                                    <td colspan='8' class='alright'><strong>TCS</strong></td>
                                    <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$billed_tcs</strong></td>
                                </tr>";
			}
			$msgg .= "
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt2</strong></td>
                            </tr>
                            <tr>
                                <td colspan='9' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='9' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

		//echo $msgg;exit();

		if ($invoice_no == "") $pdfname = "vendor_inv_" . time();
		else $pdfname = $invoice_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "venddbndtl") {
	$debid = $_REQUEST['debid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "debitnote_supplier_list", "debitnote_id=$debid", "id DESC", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "debitnote_supplier", "id=$debid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$dispatchid = $crenoterec['invno'];
			$cust_id = $crenoterec['nm'];
			$creditnote_no = $crenoterec['did'];
			if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $creditnote_no;
			$narration = $crenoterec['descpp'];
			$return_date = $crenoterec['ddt'];
			$to_org_id = $crenoterec['org'];
			$subtypenm = $crenoterec['hed'];
			$status = $crenoterec['status'];
			$created_by = $crenoterec['empcode'];
			$format_return_date = date("d M Y", strtotime($return_date));
			if ($status == 2) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 1) {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			//$do_id=$db->shownamefromidAlt("do_id","crmwtp_dispatch_details","id=$dispatchid");
			$po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$dispatchid");
			//$company_address=$db->shownamefromidAlt("company_address","dd_crmwtp_po_details","id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3", "prj_po_order x, pur_address y", "x.bill_addrss_id = y.id AND x.po_no = '$po_no'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$supl_gst = $compdtlrec['supl_gst'];
				$supl_address = $compdtlrec['supl_address'];
				$org_gst = $compdtlrec['gst_no'];
				$org_addrs_1 = $compdtlrec['addrs_1'];
				//$org_addrs_2=$compdtlrec['addrs_2'];
				//$org_addrs_3=$compdtlrec['addrs_3'];
			}
			//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$dispatchid");
			$companynm = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$cust_id");
			//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			//$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='11' align='center'><strong>DEBIT NOTE</strong></td></tr>
                        <tr>
                            <td colspan='4' class='addrs2'>
                                <strong>Debit Note No : </strong>$cnno<br>
                                <strong>Head : </strong>$subtypenm<br>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Return Date : </strong>$format_return_date<br>
                                <strong>Entered By : </strong>$fullname<br>
                            </td>
                            <td colspan='3' class='addrs3'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$org_addrs_1<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='4' class='addrs2'>
                                <strong>Supplier</strong><br>
                                $companynm<br>$supl_address<br>
                                <strong>GST No : </strong>$supl_gst
                            </td>                            
                        </tr>
                        <tr><td colspan='11' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs4'>Particulars</th>
                            <th>HSN</th>
                            <th class='alright'>Quantity<br>Returned</th>
                            <th align='center'>UOM</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_qnt = 0;

		if ($credcnt > 0) {
			$tot_taxable = 0;
			$tot_igst = 0;
			$tot_cgst = 0;
			$tot_sgst = 0;
			$tot_gst = 0;
			while ($creditrec = $creditqry->fetch_assoc()) {
				$id = $creditrec['id'];
				$model_name = $creditrec['Particullars'];
				$uom = $creditrec['uom'];
				$hsn = $creditrec['hsn'];
				$ret_qty = $creditrec['returns'];
				$rate_per_qty = $creditrec['rt'];
				$tot_taxable += $ret_qty_amt = $creditrec['amnt'];
				$igst = $creditrec['igst'];
				$cgst = $creditrec['cgst'];
				$sgst = $creditrec['sgst'];
				$tot_igst += $igst_amnt = $creditrec['igstamnt'];
				$tot_cgst += $cgst_amnt = $creditrec['cgstamnt'];
				$tot_sgst += $sgst_amnt = $creditrec['sgstamnt'];
				$tot_gst += $creditrec['gstamnt'];
				$total = $creditrec['totalamnt'];
				$tot_qnt += $total;
				$sl++;
				$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td class='addrs4'>$model_name</td>
                                    <td>$hsn</td>
                                    <td class='alright'>$ret_qty</td>
                                    <td align='center'>$uom</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ret_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
				else $msgg .= $igst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
				else $msgg .= $cgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
				else $msgg .= $sgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
			}
			$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
			$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
			$tot_igst = number_format((float)$tot_igst, 2, '.', '');
			$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
			$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
			$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
			$tot_gst = number_format((float)$tot_gst, 2, '.', '');
			$msgg .= "
                            <tr>
                                <td colspan='6' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='11' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='11' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

		//echo $msgg;exit();

		if ($creditnote_no == "") $pdfname = "supp_dbn_" . $dispatchid . $cust_id;
		else $pdfname = $creditnote_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "vendexpdtl") {
	$expid = $_REQUEST['expid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "exp_journal_expenditure", "journal_id=$expid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$expid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$exp_no = $crenoterec['ref_no'];
			if ($exp_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $exp_no;
			$exp_shtno = $crenoterec['shtno'];
			$exp_for_id = $crenoterec['employee_name'];
			$narration = $crenoterec['msg'];
			$return_date = $crenoterec['dt'];
			$to_org_id = $crenoterec['organisation'];
			$projectid = $crenoterec['project'];
			//$subproject=$crenoterec['subproject'];
			$status = $crenoterec['finl_aprvl'];
			$created_by = $crenoterec['entered_by'];
			$format_return_date = date("d M Y", strtotime($return_date));
			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$exp_for_empname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$exp_for_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			$pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='3' align='center'><strong>Expense Details</strong></td></tr>
                        <tr>
                            <td colspan='3' style='width:650px;'>
                                <table>
                                    <tr>
                                        <td style='width:325px;'>
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Exp Sheet No : </strong>$exp_shtno<br>
                                            <strong>Expense Date : </strong>$format_return_date<br>
                                            <strong>Entered By : </strong>$fullname<br>
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation<br>
                                            <strong>Project : </strong>$pname<br>
                                            <strong>Expense For : </strong>$exp_for_empname
                                        </td>
                                    </tr>
                                </table>
                            </td>                     
                        </tr>
                        <tr><td colspan='3' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <td style='width:30px;'>S/N</td>
                            <td style='width:520px;'>Vendor</td>
                            <td class='alright' style='width:100px;'>Amount</td>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_qnt = 0;

		if ($credcnt > 0) {
			$tot_amnt = 0;
			while ($creditrec = $creditqry->fetch_assoc()) {
				$id = $creditrec['id'];
				$expense_reasons = $creditrec['expense_reasons'];
				$suppid = $creditrec['expense_reasons_subgroup'];
				$supplier_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$suppid");
				$tot_amnt += $amount = $creditrec['amount'];
				$amount = number_format((float)$amount, 2, '.', '');
				$sl++;
				$msgg .= "<tr>
                                            <td style='width:30px;'>$sl</td>
                                            <td style='width:520px;'>$supplier_name</td>
                                            <td class='alright' style='width:100px;'><img src='images/rupee.png' height='7' class='rpimg'>$amount</td>
                                        </tr>";
			}
			//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
			$tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
			$msgg .= "<tr>
                                        <td colspan='2' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_amnt</strong></td>
                                    </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='3' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();

		if ($exp_no == "") $pdfname = "supp_exp_" . $expid;
		else $pdfname = $exp_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "vendadjdtl") {
	$adjid = $_REQUEST['adjid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "adjustment_entry_details", "adj_id=$adjid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "adjustment_entry", "id=$adjid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$adj_no = $crenoterec['adj_no'];
			if ($adj_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $adj_no;
			$enterby = $crenoterec['enterby'];
			$org_id = $crenoterec['org_id'];
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
			$descp = $crenoterec['descp'];
			$status = $crenoterec['status'];
			$entry_date = $crenoterec['entry_date'];
			$format_entry_date = date("d M Y", strtotime($entry_date));

			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='5' align='center'><strong>Adjustment Entry Details</strong></td></tr>
                        <tr>
                            <td colspan='5' style='width:650px;'>
                                <table style='width:650px;'>
                                    <tr>
                                        <td style='width:325px;'>
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Entry Date : </strong>$format_entry_date<br>
                                            <strong>Entered By : </strong>$enterby
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation
                                        </td>
                                    </tr>
                                </table>
                            </td>                     
                        </tr>
                        <tr><td colspan='5' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <td style='width:20px;'>S/N</td>
                            <td style='width:330px;'>Name</td>
                            <td style='width:140px;' >Head</td>
                            <td style='width:80px;' class='alright'>Debit</td>
                            <td style='width:80px;' class='alright'>Credit</td>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_dbt = 0;
		$tot_cdt = 0;

		if ($credcnt > 0) {
			//$tot_amnt=0;
			while ($creditrec = $creditqry->fetch_assoc()) {
				//$id=$creditrec['id'];
				$inv_typ = $creditrec['inv_typ'];
				$nm = $creditrec['nm'];
				$tot_dbt += $dbt = $creditrec['dbt'];
				$tot_cdt += $crdt = $creditrec['crdt'];
				//echo"<br>inv_typ=".$inv_typ;
				$subtypeqry = $db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$inv_typ", "", "");
				while ($subtyperec = $subtypeqry->fetch_assoc()) {
					$subtypenm = $subtyperec['subtypenm'];
					$subtypenm = ucwords(strtolower($subtypenm));
					$lnkwith = $subtyperec['lnkwith'];
					$col_nm = $subtyperec['col_nm'];
				}

				if ($col_nm != '' && $lnkwith != '') {
					$supplier_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
					$supplier_name = ucwords(strtolower($supplier_name));
				} else {
					$supplier_name = '';
				}


				//$tot_amnt+=$amount=$creditrec['amount'];
				$dbt = number_format((float)$dbt, 2, '.', '');
				$crdt = number_format((float)$crdt, 2, '.', '');
				$sl++;
				$msgg .= "<tr>
                                            <td style='width:20px;'>$sl</td>
                                            <td style='width:330px;'>$supplier_name</td>
                                            <td style='width:140px;'>$subtypenm</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$dbt</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$crdt</td>
                                        </tr>";
			}
			$tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
			$tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
			$msgg .= "<tr>
                                        <td colspan='3' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_dbt</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cdt</strong></td>
                                    </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='5' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();

		if ($cnno == "") $pdfname = "vend_adj_" . $adjid;
		else $pdfname = $cnno;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "vendpmtdtl") {
	$pmtid = $_REQUEST['pmtid'];
	$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt = $pdtlqry->num_rows;
	if ($pdtcnt > 0) {
		while ($pdtlrec = $pdtlqry->fetch_assoc()) {
			//echo"<pre>";print_r($pdtlrec);echo"</pre>";
			$orgnsn_name = $pdtlrec['orgnsn_name'];
			$bankacc_id = $pdtlrec['bankacc_id'];
			$suplrnm = $pdtlrec['vndrnm'];
			$preqnum = $pdtlrec['preqnum'];
			$upload_by = $pdtlrec['upload_by'];
			$upload_dt = $pdtlrec['upload_dt'];
			$pr_num = $pdtlrec['pr_num'];
			$account_num = $pdtlrec['account_num'];
			$transac_type = $pdtlrec['transac_type'];
			$transac_amt = $pdtlrec['transac_amt'];
			$transac_dt = $pdtlrec['transac_dt'];
			$payee_name = $pdtlrec['payee_name'];
			$reference = $pdtlrec['pmt_no'];
			$dscrptn = $pdtlrec['dscrptn'];
			$transac_dt = date("d-m-Y", strtotime($transac_dt));
			$upload_dt = date("d-m-Y", strtotime($upload_dt));

			$accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
			$supplier_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$suplrnm");
			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:680px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='2' align='center'><strong>Payment Details</strong></td></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class='addrs'>
                                <strong>Reference No : </strong>$reference<br>
                                <strong>PR No : </strong>$preqnum<br>
                                <strong>Transaction Type : </strong>$transac_type<br>
                                <strong>Transaction Amount : </strong>$transac_amt<br>
                                <strong>Transaction Date : </strong>$transac_dt<br>
                                <strong>Description : </strong>$dscrptn<br>                        
                            </td>
                            <td class='addrs'>
                                <strong>Organisation : </strong>$organisation<br>
                                <strong>Vendor Name : </strong>$supplier_name<br>
                                <strong>Payee Name : </strong>$payee_name<br>
                                <strong>Bank Name : </strong>$accnm<br>
                                <strong>Statement Uploaded On : </strong>$upload_dt<br>
                                <strong>Statement Uploaded By : </strong>$fullname<br>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();

		$pdfname = "vend_pmt_" . $pmtid;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "cn_detail") {
	$cn_type = $_POST['cn_type'];
	$colsppn = 11;
	if ($cn_type == 1) $cntpe = "Quantity Return";
	else if ($cn_type == 2) $cntpe = "Rate difference";
	else if ($cn_type == 3) {
		$cntpe = "Cash Discount";
		$colsppn -= 4;
	}
	$credid = $_POST['credid'];
	$dispatchid = $_POST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "credit_notes_items", "creditnote_id=$credid", "id DESC", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "credit_notes", "id=$credid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		$msgg = '';
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$cust_id = $crenoterec['cust_id'];
			$creditnote_no = $crenoterec['creditnote_no'];
			if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $creditnote_no;
			$total_amt = $crenoterec['total_amt'];
			$total_amt_frmt = number_format((float)$total_amt, 2, '.', '');
			$narration = $crenoterec['narration'];
			$return_date = $crenoterec['return_date'];
			$to_org_id = $crenoterec['to_org_id'];
			$head_id = $crenoterec['head_id'];
			$status = $crenoterec['status'];
			$created_by = $crenoterec['created_by'];
			$format_return_date = date("d M Y", strtotime($return_date));
			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 2) {
				$stname = "! Rejected";
				$ststyle = "danger";
			} else {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			$do_id = $db->shownamefromidAlt("do_id", "crmwtp_dispatch_details", "id=$dispatchid");
			$po_id = $db->shownamefromidAlt("po_id", "crmwtp_solist", "id=$do_id");
			$company_address = $db->shownamefromidAlt("company_address", "dd_crmwtp_po_details", "id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$sid = $compdtlrec['sid'];
				$addrs_1 = $compdtlrec['addrs_1'];
				$addrs_2 = $compdtlrec['addrs_2'];
				$addrs_3 = $compdtlrec['addrs_3'];
				$gst_no = $compdtlrec['gst_no'];
				if ($addrs_1 != "") {
					$addrs_1 = strip_tags($addrs_1);
					$addrs_1 = str_ireplace(",", ", ", $addrs_1);
					$addrs_1 = preg_replace('/,/', '<br>', $addrs_1, 1);
				}
				if ($addrs_2 != "") {
					$addrs_2 = strip_tags($addrs_2);
					$addrs_2 = str_ireplace(",", ", ", $addrs_2);
				}
				if ($addrs_3 != "") {
					$addrs_3 = strip_tags($addrs_3);
					$addrs_3 = str_ireplace(",", ", ", $addrs_3);
				}
			}
			$orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$invoice_no = $db->shownamefromidAlt("invoice_no", "crmwtp_dispatch_details", "id=$dispatchid");
			$challan_no = $db->shownamefromidAlt("challan_no", "crmwtp_dispatch_details", "id=$dispatchid");
			$custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "id=$cust_id", "", "");
			while ($custdtlrec = $custdtlqry->fetch_assoc()) {
				$companynm = $custdtlrec['companynm'];
				$companynm = ucwords(strtolower($companynm));
				$bilstate = $custdtlrec['bilstate'];
				$bilstate = ucwords(strtolower($bilstate));
				$gstin = $custdtlrec['gstin'];
				$biladd = $custdtlrec['biladd'];
				$biladd = ucwords(strtolower($biladd));
				$biladd = preg_replace('/,/', '<br>', $biladd, 1);
				$bilcity = $custdtlrec['bilcity'];
				$bilcity = ucwords(strtolower($bilcity));
				$bilzip = $custdtlrec['bilzip'];
				$bilcntry = $custdtlrec['bilcntry'];
			}
			$custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			$subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$head_id");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 300px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 200px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:700px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='" . $colsppn . "' align='center'><strong>CREDIT NOTE (" . $cntpe . ")</strong></td></tr>
                        <tr>
                            <td colspan='" . (($colsppn + 1) / 2) . "' class='addrs'>
                                <strong>Credit Note No : </strong>$cnno<br>
                                <strong>Invoice No : </strong>$invoice_no
                            </td>
                            <td colspan='" . (($colsppn - 1) / 2) . "' class='addrs2'>
                                <strong>Return Date : </strong>$format_return_date<br>
                                <strong>Entered By : </strong>$fullname
                            </td>                            
                        </tr>
                        <tr>
                            <td colspan='" . (($colsppn - 1) / 2) . "' class='addrs2'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$addrs_1<br>
                                $addrs_2, $addrs_3, $orgstatename<br>
                                <strong>GST No : </strong>$gst_no
                            </td>
                            <td colspan='" . (($colsppn + 1) / 2) . "' class='addrs'>
                                <strong>Customer/Company</strong><br>
                                $companynm<br>$biladd<br>
                                $bilcity-$bilzip, $custstname, $bilcntry<br>
                                <strong>GST No : </strong>$gstin
                            </td>
                            
                        </tr>
                        <tr><td colspan='" . $colsppn . "' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>";
		if ($cn_type == 3) {
			$msgg .= "<th style='width:100px;'>Particulars</th>
                                        <th>HSN</th>";
		} else {
			$msgg .= "<th align='center'>S/N</th>
                                <th style='width:100px;'>Particulars</th>
                                <th>HSN</th>";

			if ($cn_type == 1) {
				$msgg .= "<th class='alright'>Qty<br>Return</th>
                                            <th>UOM</th>
                                            <th class='alright'>Rate<br>per Qty</th>";
			} else if ($cn_type == 2) {
				$msgg .= "<th class='alright'>Qty</th>
                                            <th>UOM</th>
                                            <th class='alright'>Rate<br>Diff</th>";
			}
		}

		$msgg .= "<th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_qnt = 0;

		if ($credcnt > 0) {
			$tot_taxable = 0;
			$tot_igst = 0;
			$tot_cgst = 0;
			$tot_sgst = 0;
			while ($creditrec = $creditqry->fetch_assoc()) {
				$id = $creditrec['id'];
				$creditnote_id = $creditrec['creditnote_id'];
				$mat_id = $creditrec['mat_id'];
				if ($cn_type == 3) {
					//$colsppn-=4;
					$model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
					$hsn = $creditrec['hsn'];
				} else {
					$model_name = $db->shownamefromidAlt("model_name", "crmwtp_product_details", "id=$mat_id");
					$uom = $db->shownamefromidAlt("uom", "crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id");
					$hsn = $db->shownamefromidAlt("hsn", "crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id");
					if ($cn_type == 1) {
						$ret_qty = $creditrec['ret_qty'];
						$rate_per_qty = $creditrec['rate_per_qty'];
					} else if ($cn_type == 2) {
						$qty = $creditrec['qty'];
						$rt_diff = $creditrec['rt_diff'];
					}
				}

				//$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
				$model_name = ucwords(strtolower($model_name));

				//$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				//$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				//$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");
				//$ret_qty=$creditrec['ret_qty'];
				//$rate_per_qty=$creditrec['rate_per_qty'];
				$tot_taxable += $ret_qty_amt = $creditrec['ret_qty_amt'];
				$igst = $creditrec['igst'];
				if ($igst > 0) {
					$igst_amnt = ($igst / 100) * $ret_qty_amt;
					$tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
				} else $igst_amnt = '0.00';
				$cgst = $creditrec['cgst'];
				if ($cgst > 0) {
					$cgst_amnt = ($cgst / 100) * $ret_qty_amt;
					$tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
				} else $cgst_amnt = '0.00';
				$sgst = $creditrec['sgst'];
				if ($sgst > 0) {
					$sgst_amnt = ($sgst / 100) * $ret_qty_amt;
					$tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
				} else $sgst_amnt = '0.00';
				$total = $creditrec['total'];
				$tot_qnt += $total;
				$sl++;
				$msgg .= "
                                <tr>";
				if ($cn_type == 3) {
					$msgg .= "<td style='width:100px;'>$model_name</td>
                                            <td>$hsn</td>";
				} else {
					$msgg .= "<td align='center'>$sl</td>
                                        <td style='width:100px;'>$model_name</td>
                                        <td>$hsn</td>";
					if ($cn_type == 1) {
						$msgg .= "<td class='alright'>$ret_qty</td>
                                            <td align='center'>$uom</td>
                                            <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>";
					} else if ($cn_type == 2) {
						$msgg .= "<td class='alright'>$qty</td>
                                            <td align='center'>$uom</td>
                                            <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rt_diff</td>";
					}
				}
				$msgg .= "<td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ret_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
				else $msgg .= $igst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
				else $msgg .= $cgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
				else $msgg .= $sgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
			}
			$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
			$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
			$tot_igst = number_format((float)$tot_igst, 2, '.', '');
			$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
			$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
			$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
			$tot_gst = number_format((float)$tot_gst, 2, '.', '');
			$msgg .= "
                            <tr>
                                <td colspan='" . ($colsppn - 5) . "' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='" . ($colsppn - 1) . "' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='" . ($colsppn - 1) . "' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>
                            <tr>
                                <td colspan='" . ($colsppn - 1) . "' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='" . $colsppn . "' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='" . $colsppn . "' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

		//echo $msgg;exit();

		if ($creditnote_no == "") $pdfname = "CWCNP" . $dispatchid . $credid;
		else $pdfname = $creditnote_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "dbn_detail") {
	$debid = $_REQUEST['debid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "debitnote_supplier_list", "debitnote_id=$debid", "id DESC", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "debitnote_supplier", "id=$debid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$dispatchid = $crenoterec['invno'];
			$cust_id = $crenoterec['nm'];
			$creditnote_no = $crenoterec['did'];
			if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $creditnote_no;
			$narration = $crenoterec['descpp'];
			$return_date = $crenoterec['ddt'];
			$to_org_id = $crenoterec['org'];
			$subtypenm = $crenoterec['hed'];
			$status = $crenoterec['status'];
			$created_by = $crenoterec['empcode'];
			$format_return_date = date("d M Y", strtotime($return_date));
			if ($status == 2) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 1) {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			//$do_id=$db->shownamefromidAlt("do_id","crmwtp_dispatch_details","id=$dispatchid");
			$po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$dispatchid");
			//$company_address=$db->shownamefromidAlt("company_address","dd_crmwtp_po_details","id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3", "prj_po_order x, pur_address y", "x.bill_addrss_id = y.id AND x.po_no = '$po_no'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$supl_gst = $compdtlrec['supl_gst'];
				$supl_address = $compdtlrec['supl_address'];
				$org_gst = $compdtlrec['gst_no'];
				$org_addrs_1 = $compdtlrec['addrs_1'];
				//$org_addrs_2=$compdtlrec['addrs_2'];
				//$org_addrs_3=$compdtlrec['addrs_3'];
			}
			//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$dispatchid");
			$companynm = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$cust_id");
			//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			//$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='11' align='center'><strong>DEBIT NOTE</strong></td></tr>
                        <tr>
                            <td colspan='4' class='addrs2'>
                                <strong>Debit Note No : </strong>$cnno<br>
                                <strong>Head : </strong>$subtypenm<br>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Return Date : </strong>$format_return_date<br>
                                <strong>Entered By : </strong>$fullname<br>
                            </td>
                            <td colspan='3' class='addrs3'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$org_addrs_1<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='4' class='addrs2'>
                                <strong>Supplier</strong><br>
                                $companynm<br>$supl_address<br>
                                <strong>GST No : </strong>$supl_gst
                            </td>                            
                        </tr>
                        <tr><td colspan='11' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs4'>Particulars</th>
                            <th>HSN</th>
                            <th class='alright'>Quantity<br>Returned</th>
                            <th align='center'>UOM</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_qnt = 0;

		if ($credcnt > 0) {
			$tot_taxable = 0;
			$tot_igst = 0;
			$tot_cgst = 0;
			$tot_sgst = 0;
			$tot_gst = 0;
			while ($creditrec = $creditqry->fetch_assoc()) {
				$id = $creditrec['id'];
				$model_name = $creditrec['Particullars'];
				$uom = $creditrec['uom'];
				$hsn = $creditrec['hsn'];
				$ret_qty = $creditrec['returns'];
				$rate_per_qty = $creditrec['rt'];
				$tot_taxable += $ret_qty_amt = $creditrec['amnt'];
				$igst = $creditrec['igst'];
				$cgst = $creditrec['cgst'];
				$sgst = $creditrec['sgst'];
				$tot_igst += $igst_amnt = $creditrec['igstamnt'];
				$tot_cgst += $cgst_amnt = $creditrec['cgstamnt'];
				$tot_sgst += $sgst_amnt = $creditrec['sgstamnt'];
				$tot_gst += $creditrec['gstamnt'];
				$total = $creditrec['totalamnt'];
				$tot_qnt += $total;
				$sl++;
				$msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td class='addrs4'>$model_name</td>
                                    <td>$hsn</td>
                                    <td class='alright'>$ret_qty</td>
                                    <td align='center'>$uom</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ret_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
				else $msgg .= $igst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
				else $msgg .= $cgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
				if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
				else $msgg .= $sgst;
				$msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
			}
			$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
			$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
			$tot_igst = number_format((float)$tot_igst, 2, '.', '');
			$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
			$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
			$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
			$tot_gst = number_format((float)$tot_gst, 2, '.', '');
			$msgg .= "
                            <tr>
                                <td colspan='6' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='11' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='11' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

		//echo $msgg;exit();

		if ($creditnote_no == "") $pdfname = "supp_dbn_" . $dispatchid . $cust_id;
		else $pdfname = $creditnote_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "suppexpdtl") {
	$expid = $_REQUEST['expid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "exp_journal_expenditure", "journal_id=$expid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$expid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$exp_no = $crenoterec['ref_no'];
			if ($exp_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $exp_no;
			$exp_shtno = $crenoterec['shtno'];
			$exp_for_id = $crenoterec['employee_name'];
			$narration = $crenoterec['msg'];
			$return_date = $crenoterec['dt'];
			$to_org_id = $crenoterec['organisation'];
			$projectid = $crenoterec['project'];
			//$subproject=$crenoterec['subproject'];
			$status = $crenoterec['finl_aprvl'];
			$created_by = $crenoterec['entered_by'];
			$format_return_date = date("d M Y", strtotime($return_date));
			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$exp_for_empname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$exp_for_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			$pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='3' align='center'><strong>Expense Details</strong></td></tr>
                        <tr>
                            <td colspan='3' style='width:650px;'>
                                <table>
                                    <tr>
                                        <td style='width:325px;'>
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Exp Sheet No : </strong>$exp_shtno<br>
                                            <strong>Expense Date : </strong>$format_return_date<br>
                                            <strong>Entered By : </strong>$fullname<br>
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation<br>
                                            <strong>Project : </strong>$pname<br>
                                            <strong>Expense For : </strong>$exp_for_empname
                                        </td>
                                    </tr>
                                </table>
                            </td>                     
                        </tr>
                        <tr><td colspan='3' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <td style='width:30px;'>S/N</td>
                            <td style='width:520px;'>Supplier</td>
                            <td class='alright' style='width:100px;'>Amount</td>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_qnt = 0;

		if ($credcnt > 0) {
			$tot_amnt = 0;
			while ($creditrec = $creditqry->fetch_assoc()) {
				$id = $creditrec['id'];
				$expense_reasons = $creditrec['expense_reasons'];
				$suppid = $creditrec['expense_reasons_subgroup'];
				$supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$suppid");
				$tot_amnt += $amount = $creditrec['amount'];
				$amount = number_format((float)$amount, 2, '.', '');
				$sl++;
				$msgg .= "<tr>
                                            <td style='width:30px;'>$sl</td>
                                            <td style='width:520px;'>$supplier_name</td>
                                            <td class='alright' style='width:100px;'><img src='images/rupee.png' height='7' class='rpimg'>$amount</td>
                                        </tr>";
			}
			//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
			$tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
			$msgg .= "<tr>
                                        <td colspan='2' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_amnt</strong></td>
                                    </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='3' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();

		if ($exp_no == "") $pdfname = "supp_exp_" . $expid;
		else $pdfname = $exp_no;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "suppadjdtl") {
	$adjid = $_REQUEST['adjid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "adjustment_entry_details", "adj_id=$adjid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "adjustment_entry", "id=$adjid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$adj_no = $crenoterec['adj_no'];
			if ($adj_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $adj_no;
			$enterby = $crenoterec['enterby'];
			$org_id = $crenoterec['org_id'];
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
			$descp = $crenoterec['descp'];
			$status = $crenoterec['status'];
			$entry_date = $crenoterec['entry_date'];
			$format_entry_date = date("d M Y", strtotime($entry_date));

			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='5' align='center'><strong>Adjustment Entry Details</strong></td></tr>
                        <tr>
                            <td colspan='5' style='width:650px;'>
                                <table style='width:650px;'>
                                    <tr>
                                        <td style='width:325px;'>
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Entry Date : </strong>$format_entry_date<br>
                                            <strong>Entered By : </strong>$enterby
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation
                                        </td>
                                    </tr>
                                </table>
                            </td>                     
                        </tr>
                        <tr><td colspan='5' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <td style='width:20px;'>S/N</td>
                            <td style='width:330px;'>Name</td>
                            <td style='width:140px;' >Head</td>
                            <td style='width:80px;' class='alright'>Debit</td>
                            <td style='width:80px;' class='alright'>Credit</td>
                        </tr>
                    </thead>
                    <tbody>";
		$sl = 0;
		$tot_dbt = 0;
		$tot_cdt = 0;

		if ($credcnt > 0) {
			//$tot_amnt=0;
			while ($creditrec = $creditqry->fetch_assoc()) {
				//$id=$creditrec['id'];
				$inv_typ = $creditrec['inv_typ'];
				$nm = $creditrec['nm'];
				$tot_dbt += $dbt = $creditrec['dbt'];
				$tot_cdt += $crdt = $creditrec['crdt'];
				//echo"<br>inv_typ=".$inv_typ;
				$subtypeqry = $db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$inv_typ", "", "");
				while ($subtyperec = $subtypeqry->fetch_assoc()) {
					$subtypenm = $subtyperec['subtypenm'];
					$subtypenm = ucwords(strtolower($subtypenm));
					$lnkwith = $subtyperec['lnkwith'];
					$col_nm = $subtyperec['col_nm'];
				}

				if ($col_nm != '' && $lnkwith != '') {
					$supplier_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
					$supplier_name = ucwords(strtolower($supplier_name));
				} else {
					$supplier_name = '';
				}


				//$tot_amnt+=$amount=$creditrec['amount'];
				$dbt = number_format((float)$dbt, 2, '.', '');
				$crdt = number_format((float)$crdt, 2, '.', '');
				$sl++;
				$msgg .= "<tr>
                                            <td style='width:20px;'>$sl</td>
                                            <td style='width:330px;'>$supplier_name</td>
                                            <td style='width:140px;'>$subtypenm</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$dbt</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$crdt</td>
                                        </tr>";
			}
			$tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
			$tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
			$msgg .= "<tr>
                                        <td colspan='3' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_dbt</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cdt</strong></td>
                                    </tr>";
		} else {
			$msgg .= "
                            <tr>
                                <td colspan='5' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
		}
		$msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();

		if ($cnno == "") $pdfname = "supp_adj_" . $adjid;
		else $pdfname = $cnno;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "supppmtdtl") {
	$pmtid = $_REQUEST['pmtid'];
	$trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
	
	$lnkwith = 'prj_supplier';
	$matSupLierHead = $db->getSubtypeIds($lnkwith);

	if ($trnscto === 'Supplier') {
		$pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id, b.suplrnm as SuplrNmId,b.prj_name as PrjNmid,b.subprj_nm as SprjNmid,b.ponum,b.pr_numbr, d.upload_by as upByid,d.upload_dt, c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid");
	} else if ($trnscto == 'Others') {
		$pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id,b.particlr as SuplrNmId,b.prj_name as PrjNmid,b.sprj_name as SprjNmid,a.preqnum AS ponum,d.upload_by as upByid,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=1", "", "");
	} else if ($trnscto == 'Collection') {
		$pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id,b.clientnm as SuplrNmId,b.prj_id as PrjNmid,b.subprj_id as SprjNmid,a.preqnum AS ponum,d.upload_by as upByid,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.debtor_typ IN ($matSupLierHead)", "", "");
	} else {
		echo "In Valid reqeust...";
		exit;
	}


	$DatabaseNotPresetMsgIssue = "<b class='text-danger'>Not Found</b>";
	$DataNotPesentMsg = "Not Available";

	if (!empty($pdtlqry)) {
		while ($pdtlrec = $pdtlqry->fetch_assoc()) {

			// Extract fields
			$payment_mode   = $pdtlrec['payment_mode'] ?? '';
			$pay_rqst_id    = $pdtlrec['pay_rqst_id'] ?? '';
			$OrgNmid           = $pdtlrec['OrgNmid'] ?? '';
			$SuplrNmId         = $pdtlrec['SuplrNmId'] ?? '';
			$PrjNmid           = $pdtlrec['PrjNmid'] ?? '';
			$SprjNmid          = $pdtlrec['SprjNmid'] ?? '';
			$upByid            = $pdtlrec['upByid'] ?? '';
			$ponum             = $pdtlrec['ponum'] ?? '';
			$pr_numbr          = $pdtlrec['pr_numbr'] ?? '';
			$pmt_no            = $pdtlrec['pmt_no'] ?? '';
			$upload_dt         = !empty($pdtlrec['upload_dt']) ? date('d-m-Y', strtotime($pdtlrec['upload_dt'])) : $DatabaseNotPresetMsgIssue;
			$upByidfullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upByid") ?? $DataNotPesentMsg;
			$bankacc_id        = $pdtlrec['bankacc_id'] ?? '';
			$accnm             = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id") ?? $DatabaseNotPresetMsgIssue;
			$reference         = $pdtlrec['reference'] ?? '';
			$transac_type      = $pdtlrec['transac_type'] ?? '';
			$transac_dt        = !empty($pdtlrec['transac_dt']) ? date('d-m-Y', strtotime($pdtlrec['transac_dt'])) : $DatabaseNotPresetMsgIssue;
			$transac_amt       = $pdtlrec['transac_amt'] ?? '';
			$paymentRqNo    = $pdtlrec['pr_num'] ?? '';
			$payee_name        = $pdtlrec['payee_name'] ?? '';
			$dscrptn           = $pdtlrec['dscrptn'] ?? '';

			// Names from IDs
			$organisation  = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$OrgNmid") ?? $DataNotPesentMsg;
			$supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$SuplrNmId") ?? $DataNotPesentMsg;

			// Project and subproject names
			$projectName   = (!empty($PrjNmid) && $PrjNmid !== '0')
				? ($db->shownamefromidAlt("pname", "prj_project", "id=$PrjNmid") ?: $DataNotPesentMsg)
				: $DatabaseNotPresetMsgIssue;

			$SubprojectName = (!empty($SprjNmid) && $SprjNmid !== '0')
				? ($db->shownamefromidAlt("spname", "prj_subproject", "id=$SprjNmid") ?: $DataNotPesentMsg)
				: $DatabaseNotPresetMsgIssue;

			// Replace empty PO/PR numbers
			$ponum   = (!empty($ponum) && $ponum !== '0') ? $ponum : $DatabaseNotPresetMsgIssue;
			$pr_numbr = (!empty($pr_numbr) && $pr_numbr !== '0') ? $pr_numbr : $DatabaseNotPresetMsgIssue;
			if ($payment_mode == 'Online' || $payment_mode == 'online') {
				$sqlOn = mysqli_query($con, "SELECT `id`, `makerid`, `checkid`, `payment_by` FROM `fin_online_payment_details` WHERE request_number = '$preqnum' ORDER BY `fin_online_payment_details`.`id` DESC");
				$rowC = mysqli_num_rows($sqlOn);
				if ($rowC > 0) {
					while ($fetchOn = mysqli_fetch_object($sqlOn)) {

						$id = $fetchOn->id ? $fetchOn->id : '';  // Default to empty string if NULL
						$makerid = $fetchOn->makerid ? $fetchOn->makerid : '<font color="red">Not Available</font>';
						$checkid = $fetchOn->checkid ? $fetchOn->checkid : '<font color="red">Not Available</font>';
						$payment_by = $fetchOn->payment_by ? $fetchOn->payment_by : '';
						$payment_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$payment_by");
					}
				} else {
					$id = '';
					$makerid = '<font color="darkred">Request Number & data Not available</font>';
					$checkid = '<font color="darkred">Request Number & data Not available</font>';
					$payment_by = '<font color="darkred">Reqeust Number & data Not available</font>';
				}
				$paymentMode  = 'Online';
			} else {
				$paymentMode  = 'Manually/Offline';
			}
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                    <table align='center' style='width:680px; border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif; margin-bottom:2px;'>
                        <thead>
                            <tr>
                                <td colspan='2' align='center'><strong>Payment Assignment Details</strong></td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class='addrs'>
                                    <strong>Payment Ref : </strong>$pmt_no<br>";

		if ($payment_mode == 'Online' || $payment_mode == 'online') {
			$msgg .= "
                                    <strong>Maker ID : </strong>$makerid<br>
                                    <strong>Checker ID : </strong>$checkid<br>
                                    <strong>Payment By : </strong>$payment_by<br>";
		} else {
			$msgg .= "
                                    <strong>Statement Uploaded On : </strong>$upload_dt<br>
                                    <strong>Statement Uploaded By : </strong>$upByidfullname<br>";
		}

		$msgg .= "
                                    <strong>Bank Name : </strong>$accnm<br>
                                    <strong>Reference : </strong>$reference<br>
                                    <strong>Transaction Type : </strong>$transac_type<br>
                                    <strong>Transaction Date : </strong>$transac_dt<br>
                                    <strong>Transaction Amount : </strong>$transac_amt<br>
                                </td>
                                <td class='addrs'>
                                    <strong>Payment Request No : </strong>$paymentRqNo<br>
                                    <strong>Organisation : </strong>$organisation<br>
                                    <strong>Supplier Name : </strong>$supplier_name<br>
                                    <strong>Project : </strong>$projectName<br>
                                    <strong>Sub Project : </strong>$SubprojectName<br>";

		if ($trnscto == 'Supplier') {
			$msgg .= "
                                        <strong>PO Number : </strong>$ponum<br>
                                        <strong>PR Number : </strong>$pr_numbr<br>";
		}

		$msgg .= "
                                    <strong>Payee Name : </strong>$payee_name<br>
                                    <strong>Description : </strong>$dscrptn<br>
                                </td>
                            </tr>
                        </tbody>
                    </table>";
                     if ($trnscto === 'Others' || $trnscto === 'Supplier') {
		$msgg .= "
                            <table align='center' align='center' style='width:680px; border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif; margin-bottom:2px;'>
                                <thead>
                                    <tr>
                                        <td colspan='2' align='center'><strong>Payment Request Details</strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                            ";

		if ($trnscto === 'Others') {
			if (!empty($paymentRqNo) || !empty($pay_rqst_id)) {
				$query = "SELECT a.payreq_id, a.oreqnum, a.othrhead, a.prjid, a.subprj_id, a.prtclr, a.reqst_amt, b.organisation_id, b.payreq_dt, b.payreq_status 
                                            FROM fin_payment_request_others a 
                                            INNER JOIN fin_all_pay_request b ON a.payreq_id = b.pay_request_id 
                                            WHERE (a.oreqnum = '$paymentRqNo' OR a.payreq_id = '$pay_rqst_id') 
                                            AND b.payreq_status = '1'";
				$sqlgetr = mysqli_query($con, $query);

				if ($sqlgetr && mysqli_num_rows($sqlgetr) > 0) {
					while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
						$pay_request_id = $fetchData['payreq_id'];
						$organisation_id = $fetchData['organisation_id'];
						$pr_num1 = $fetchData['oreqnum'];
						$payreq_dt1 = !empty($fetchData['payreq_dt']) ? date('d-m-Y', strtotime($fetchData['payreq_dt'])) : '<font color="red">Not Available</font>';
						$payreq_status = $fetchData['payreq_status'];
						$payreq_amt = $fetchData['reqst_amt'];
						$prjnm = $fetchData['prjid'];
						$subprjid = $fetchData['subprj_id'];
						$othrhead = $fetchData['othrhead'];
						$prtclr = $fetchData['prtclr'];

						$orgName = (!empty($organisation_id) && $organisation_id != '0') ? $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$organisation_id") : '<font color="red">Not Available</font>';
						$prjNm = (!empty($prjnm) && $prjnm != '0') ? $db->shownamefromidAlt('pname', 'prj_project', "id=$prjnm") : '<font color="red">Not Available</font>';
						$spjName = (!empty($subprjid) && $subprjid != '0') ? $db->shownamefromidAlt('spname', 'prj_subproject', "id=$subprjid") : '<font color="red">Not Available</font>';

						if (!empty($prtclr) && $prtclr != '0' && !empty($othrhead) && $othrhead != '0') {
							$HeadGropup = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "lnkwith !='Indivisual' AND lnkwith !='' AND id='$othrhead'");

							$sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");
							if ($sql && mysqli_num_rows($sql) > 0) {
								$res = mysqli_fetch_object($sql);
								$lnkwith = $res->lnkwith;
								$col_nm = $res->col_nm;

								if (!empty($col_nm) && ($lnkwith != 'Individual' || $lnkwith != '')) {
									$allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
									$where = in_array($othrhead, $allowedHeads) ? "" : " AND group_subtype='$othrhead' ";
									$qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE id ='$prtclr' $where");
									$HeadName = ($qury && mysqli_num_rows($qury) > 0) ? mysqli_fetch_object($qury)->$col_nm : '<font color="red">Not Available</font>';
								} else {
									$HeadName = '<font color="red">Not Available</font>';
								}
							} else {
								$HeadName = 'Invalid Other Head';
							}
						} else {
							$HeadGropup = '<font color="red">Not Available</font>';
							$HeadName = '<font color="red">Not Available</font>';
						}

						$statusLabels = [
							'1' => 'Approved',
							'0' => 'Pending',
							'2' => 'Pending',
							'3' => 'Rechecked',
							'4' => 'Hold',
							'6' => 'Rejected'
						];

						$msgg .= "
                                            <tr>
                                                <td>
                                                    <strong>Request Number:</strong> $pr_num1<br>
                                                    <strong>Request Date:</strong> $payreq_dt1<br>
                                                    <strong>Organisation:</strong> $orgName<br>
                                                    <strong>Project:</strong> $prjNm<br>
                                                    <strong>Sub-project:</strong> $spjName<br>
                                                </td>
                                                <td>
                                                    <strong>Head Group Name:</strong> $HeadGropup<br>
                                                    <strong>Category Name:</strong> $HeadName<br>
                                                    <strong>Request Amount:</strong> $payreq_amt<br>
                                                    <strong class='text-primary'>Request Status:</strong> " . ($statusLabels[$payreq_status] ?? 'Unknown') . "<br>
                                                </td>
                                            </tr>
                                            ";
					}
				} else {
					$msgg .= "<tr ><td colspan='2' align='center'>Request Details Not Available</td></tr>";
				}
			} else {
				$msgg .= "<tr ><td colspan='2' align='center'><font color='red'>This Payment Assignment did without a Request Number Or Request Number Not Available</font></td></tr>";
			}
		} elseif ($trnscto === 'Supplier') {
			if (!empty($paymentRqNo) || !empty($pay_rqst_id)) {
				$query = "SELECT s.supplier_name,a.id as allpayid,a.pay_request_id, a.organisation_id, a.pr_num,a.payreq_dt, a.payreq_amt, b.splrnm, b.po_num, c.prnum, b.prjctnm, b.sprjctnm, x.pname, y.spname,z.organisation, f.fullname, a.payreq_status 
                                            FROM fin_all_pay_request a 
                                            INNER JOIN fin_payment_request_supplier b ON (a.pay_request_id = b.payreq_id) 
                                            INNER JOIN fin_payment_request_supplier_pr c ON (a.pay_request_id = c.payreq_id) 
                                            LEFT JOIN prj_project x ON (b.prjctnm = x.id) 
                                            LEFT JOIN prj_subproject y ON (b.sprjctnm = y.id) 
                                            LEFT JOIN prj_organisation z ON (a.organisation_id = z.id) 
                                            LEFT JOIN prj_supplier s ON (b.splrnm = s.id) 
                                            LEFT JOIN mstr_emp f ON (a.payreq_by_id = f.id) 
                                            WHERE (a.pr_num = '$paymentRqNo' OR a.pay_request_id = '$pay_rqst_id') 
                                            AND a.payreq_status = '1' GROUP BY a.pay_request_id";
				$sqlgetr = mysqli_query($con, $query);

				if ($sqlgetr && mysqli_num_rows($sqlgetr) > 0) {
					while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
						$supplier_name = $fetchData['supplier_name'];
						$pr_num = $fetchData['pr_num'];
						$payreq_dt = date('d-m-Y', strtotime($fetchData['payreq_dt']));
						$payreq_amt = $fetchData['payreq_amt'];
						$po_num = $fetchData['po_num'];
						$prnum = $fetchData['prnum'];
						$pname = $fetchData['pname'];
						$spname = $fetchData['spname'];
						$reqeustBynm = $fetchData['fullname'];
						$payreq_status = $fetchData['payreq_status'];
						$organisation = $fetchData['organisation'];

						$statusLabels = [
							'1' => 'Approved',
							'0' => 'Pending',
							'2' => 'Pending',
							'3' => 'Rechecked',
							'4' => 'Hold',
							'6' => 'Rejected'
						];

						$msgg .= "
                                            <tr >
                                                <td>
                                                    <strong>Request Number:</strong> $pr_num<br>
                                                    <strong>Request Date:</strong> $payreq_dt<br>
                                                    <strong>Request By:</strong> $reqeustBynm<br>
                                                    <strong>Supplier Name:</strong> $supplier_name<br>
                                                    <strong>Organisation:</strong> $organisation<br>
                                                    <strong>Project:</strong> $pname<br>
                                                    <strong>Sub-project:</strong> $spname<br>
                                                </td>
                                                <td>
                                                    <strong>PO Number:</strong> $po_num<br>
                                                    <strong>PR Number:</strong> $prnum<br>
                                                    <strong>Total Request Amount:</strong> $payreq_amt<br>
                                                    <strong class='text-primary'>Request Status:</strong> " . ($statusLabels[$payreq_status] ?? 'In-valid') . "<br>
                                                </td>
                                            </tr>
                                            ";
					}
				} else {
					$msgg .= "<tr ><td colspan='2' align='center'>Request Details Not Available</td></tr>";
				}
			} else {
				$msgg .= "<tr ><td colspan='2' align='center'><font color='red'>This Payment Assignment did without a Request Number Or Request Number Not Available</font></td></tr>";
			}
		} else {
			$msgg .= "<tr ><td colspan='2' align='center'><font color='red'>Invalid request</font></td></tr>";
		}

		$msgg .= "
                                </tbody>
                            </table>
                            ";
                     }


		$msgg .= "</body>
        </html>";

		$pdfname = "supp_pmt_" . $pmtid;
	}
} else if (isset($_POST['action']) && $_POST['action'] == "epfesipmtdtl") {
	$pmtid = $_REQUEST['pmtid'];
	$type = $_REQUEST['type'];
	$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=$type", "", "");

	$pdtcnt = $pdtlqry->num_rows;
	if ($pdtcnt > 0) {
		while ($pdtlrec = $pdtlqry->fetch_assoc()) {
			//echo"<pre>";print_r($pdtlrec);echo"</pre>";
			$orgnsn_name = $pdtlrec['orgnsn_name'];
			$bankacc_id = $pdtlrec['bankacc_id'];
			//$suplrnm=$pdtlrec['suplrnm'];
			$ponum = $pdtlrec['ponum'];
			$upload_by = $pdtlrec['upload_by'];
			$upload_dt = $pdtlrec['upload_dt'];
			$pr_num = $pdtlrec['pr_num'];
			$account_num = $pdtlrec['account_num'];
			$transac_type = $pdtlrec['transac_type'];
			$transac_amt = $pdtlrec['transac_amt'];
			$transac_dt = $pdtlrec['transac_dt'];
			$payee_name = $pdtlrec['payee_name'];
			$reference = $pdtlrec['pmt_no'];
			$dscrptn = $pdtlrec['dscrptn'];
			$transac_dt = date("d-m-Y", strtotime($transac_dt));
			$upload_dt = date("d-m-Y", strtotime($upload_dt));

			$accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
			$subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$type");
			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:680px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='2' align='center'><strong>Payment Details</strong></td></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class='addrs'>
                                <strong>Reference No : </strong>$reference<br>
                                <strong>Head : </strong>$subtypenm<br>
                                <strong>Transaction Type : </strong>$transac_type<br>
                                <strong>Transaction Amount : </strong>$transac_amt<br>
                                <strong>Transaction Date : </strong>$transac_dt<br>
                                <strong>Description : </strong>$dscrptn<br>                        
                            </td>
                            <td class='addrs'>
                                <strong>Organisation : </strong>$organisation<br>
                                <strong>Payee Name : </strong>$payee_name<br>
                                <strong>Bank Name : </strong>$accnm<br>                        
                                <strong>Account No : </strong>$account_num<br>
                                <strong>Statement Uploaded On : </strong>$upload_dt<br>
                                <strong>Statement Uploaded By : </strong>$fullname<br>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();

		$pdfname = "epfesi_pmt_" . time();
	}
} else if (isset($_POST['action']) && $_POST['action'] == "pmtdtl") {
	$pmtid = $_REQUEST['pmtid'];
	$trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
	if ($trnscto == 'Others') {
		$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS suplrnm,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=11", "", "");
	} else if ($trnscto == 'Collection') {
		$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.clientnm AS suplrnm,a.preqnum AS ponum, d.upload_by, d.upload_dt, c.pr_num, c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.debtor_typ=11", "", "");
	}
	//$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt = $pdtlqry->num_rows;
	if ($pdtcnt > 0) {
		while ($pdtlrec = $pdtlqry->fetch_assoc()) {
			//echo"<pre>";print_r($pdtlrec);echo"</pre>";
			$orgnsn_name = $pdtlrec['orgnsn_name'];
			$bankacc_id = $pdtlrec['bankacc_id'];
			$suplrnm = $pdtlrec['suplrnm'];
			$ponum = $pdtlrec['ponum'];
			$upload_by = $pdtlrec['upload_by'];
			$upload_dt = $pdtlrec['upload_dt'];
			$pr_num = $pdtlrec['pr_num'];
			$account_num = $pdtlrec['account_num'];
			$transac_type = $pdtlrec['transac_type'];
			$transac_amt = $pdtlrec['transac_amt'];
			$transac_dt = $pdtlrec['transac_dt'];
			$payee_name = $pdtlrec['payee_name'];
			$reference = $pdtlrec['pmt_no'];
			$dscrptn = $pdtlrec['dscrptn'];
			$transac_dt = date("d-m-Y", strtotime($transac_dt));
			$upload_dt = date("d-m-Y", strtotime($upload_dt));

			$accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
			$supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$suplrnm");
			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
		}

		$msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
		$msgg .= "
                <table align='center' style='width:680px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='2' align='center'><strong>Payment Details</strong></td></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class='addrs'>
                                <strong>Reference No : </strong>$reference<br>
                                <strong>PO No : </strong>$ponum<br>
                                <strong>PR No : </strong>$pr_num<br>
                                <strong>Transaction Type : </strong>$transac_type<br>
                                <strong>Transaction Amount : </strong>$transac_amt<br>
                                <strong>Transaction Date : </strong>$transac_dt<br>
                                <strong>Description : </strong>$dscrptn<br>                        
                            </td>
                            <td class='addrs'>
                                <strong>Organisation : </strong>$organisation<br>
                                <strong>Supplier Name : </strong>$supplier_name<br>
                                <strong>Payee Name : </strong>$payee_name<br>
                                <strong>Bank Name : </strong>$accnm<br>                        
                                <strong>Account No : </strong>$account_num<br>
                                <strong>Statement Uploaded On : </strong>$upload_dt<br>
                                <strong>Statement Uploaded By : </strong>$fullname<br>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
		//echo $msgg;exit();

		$pdfname = "debtr_pmt_" . $pmtid;
	}
}

//echo $msgg;exit();

if (isset($msgg) && isset($pdfname)) {
	try {

	$html2pdf = new HTML2PDF('L', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));

    $html2pdf->setDefaultFont("dejavuserif");
    $html2pdf->setTestTdInOnePage(false);
    $html2pdf->pdf->SetDisplayMode('real', 'continuous');
    
    $html2pdf->writeHTML($msgg);
    
    $pdffilename = "$pdfname.pdf";
    
    ob_end_clean();
    
    $html2pdf->Output($pdffilename, 'I');

	} catch (HTML2PDF_exception $e) {
		echo $e;
		exit;
	}
}

?>