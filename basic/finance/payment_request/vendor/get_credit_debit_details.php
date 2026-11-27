<?php
require_once('../../../auth.php');
require_once('../../../config.php');

if (isset($_POST['requestid']) && isset($_POST['parameter']) && $_POST['parameter'] == 'Transporter') {
	$transportid = $_POST['requestid'];
	$transportdetails = mysqli_query($con, "SELECT transport_name from prj_transport where id =" . $transportid);
	$fthsrn = mysqli_fetch_object($transportdetails);
	$transportname = $fthsrn->transport_name;
	$result1 = mysqli_query($con, "(SELECT 1 AS type, a.id, a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate, NULL AS invtype, NULL AS particulars FROM transport_entry a RIGHT JOIN transport_details b ON a.id=b.trans_inv_id WHERE a.status=3 AND a.transporter=" . $transportid . " GROUP BY a.id) UNION ALL (SELECT 2 AS type, b.id, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, NULL AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.user_type=3 AND b.user_id=" . $transportid . " AND b.status=1 GROUP BY c.debitnote_id) UNION ALL (SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.apprvl_stg='6' AND b.finl_aprvl='1' AND a.expense_reasons=3 AND a.expense_reasons_subgroup=" . $transportid . ") UNION ALL (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=3 AND dc_typ=1 AND nm=" . $transportid . ")) UNION ALL (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=3 AND dc_typ=2 AND nm=" . $transportid . "))UNION ALL (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.trnsprtrnm=" . $transportid . ") UNION ALL(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.trnsprtrnm=" . $transportid . ")UNION ALL(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=" . $transportid . " AND b.othrhd=3)UNION ALL(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=" . $transportid . " AND b.othrhd=3)UNION ALL(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' AND opnbalfor=3 AND seltypname=" . $transportid . ")");
	$tlvchr = mysqli_num_rows($result1);
	if ($tlvchr > 0) {
		$sl = 1;
		while ($fetchp = mysqli_fetch_object($result1)) {
			setlocale(LC_MONETARY, 'en_IN');
			$debit = money_format('%i', $fetchp->dr);
			$credit = money_format('%i', $fetchp->cr);
			$dr = $dr + $fetchp->dr;
			$cr = $cr + $fetchp->cr;
			$data = '<tr><td align="left">' . $sl . '</td><td align="left">' . $fetchp->createddate . '</td><td align="left">' . $fetchp->invoice_no . '</td><td align="left">' . $fetchp->org . '</td><td align="left">' . $debit . '</td><td align="left">' . $credit . '</td></tr>';
			$sl++;
		}
		$opening_balance = $cr - $dr;
	} else {
		$opening_balance = "0.00";
	}
	$result = [];
	$result['requester_name'] = $transportname;
	$result['opening_balance'] = $opening_balance;
	$result['data'] = $data;
	echo json_encode($result);
} elseif (isset($_POST['requestid']) && isset($_POST['parameter']) && $_POST['parameter'] == 'Supplier') {
	$supplier = $_POST['requestid'];
	$supplierdetails = mysqli_query($con, "SELECT supplier_name from prj_supplier where id =" . $supplier);
	$fthsrn = mysqli_fetch_object($supplierdetails);
	$suppliername = $fthsrn->supplier_name;
	$result1 = mysqli_query($con, "(SELECT 1 AS type, a.id, a.challan_no AS invoice_no,CASE WHEN a.is_tcs=1 THEN b.billed_tot ELSE SUM(c.totl)END AS cr, NULL AS dr, a.challan_dt AS createddate, NULL AS invtype, NULL AS particulars FROM fin_inv_proc_supplier a RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id WHERE a.status=3 AND a.challan_no!='' AND a.suplr_id=" . $supplier . " GROUP BY a.id)UNION ALL(SELECT 2 AS type, b.id, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, NULL AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.user_type=1 AND b.user_id=" . $supplier . " AND  b.status=1 GROUP BY c.debitnote_id)UNION ALL(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.apprvl_stg='6' AND b.finl_aprvl='1' AND a.expense_reasons=1 AND a.expense_reasons_subgroup=" . $supplier . ")UNION ALL(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE  a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=1 AND dc_typ=1 AND nm=" . $supplier . "))UNION ALL(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=1 AND dc_typ=2 AND nm=" . $supplier . "))UNION ALL(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.suplrnm=" . $supplier . ")UNION ALL(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.suplrnm=" . $supplier . ")UNION ALL(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=" . $supplier . " AND b.othrhd=1)UNION ALL(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=" . $supplier . " AND b.othrhd=1)UNION ALL(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' AND opnbalfor=1 AND seltypname=" . $supplier . ")");
	$tlvchr = mysqli_num_rows($result1);
	if ($tlvchr > 0) {
		$sl = 1;
		while ($fetchp = mysqli_fetch_object($result1)) {
			setlocale(LC_MONETARY, 'en_IN');
			$debit = money_format('%i', $fetchp->dr);
			$credit = money_format('%i', $fetchp->cr);
			$dr = $dr + $fetchp->dr;
			$cr = $cr + $fetchp->cr;
			$data = '<tr><td align="left">' . $sl . '</td><td align="left">' . $fetchp->createddate . '</td><td align="left">' . $fetchp->invoice_no . '</td><td align="left">' . $fetchp->org . '</td><td align="left">' . $debit . '</td><td align="left">' . $credit . '</td></tr>';
			$sl++;
		}
		$opening_balance = $cr - $dr;
	} else {
		$opening_balance = "0.00";
	}
	$result = [];
	$result['requester_name'] = $suppliername;
	$result['opening_balance'] = $opening_balance;
	$result['data'] = $data;
	echo json_encode($result);
} elseif (isset($_POST['requestid']) && isset($_POST['parameter']) && $_POST['parameter'] == 'Vendor') {
	$vendorid = $_POST['requestid'];
	$vendordetails = mysqli_query($con, "SELECT vendor_name from prj_vendor where id =" . $vendorid);
	$fthsrn = mysqli_fetch_object($vendordetails);
	$vendorname = $fthsrn->vendor_name;
	$result = [];
	$result1 = mysqli_query($con, "(SELECT 1 AS type, a.id,a.org AS organisation, a.invno AS invoice_no, SUM(b.totl) AS cr, NULL AS dr, a.userdt AS createddate, a.invtype, NULL AS particulars FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id WHERE a.status=3 AND a.vendornm=" . $vendorid . " GROUP BY a.id)UNION ALL(SELECT 2 AS type, b.id,b.org_id As organisation, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, NULL AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.user_type=2 AND b.user_id=" . $vendorid . " AND b.status=1 GROUP BY c.debitnote_id)UNION ALL(SELECT 3 AS type, b.id,b.organisation As organisation, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.apprvl_stg='6' AND b.finl_aprvl='1' AND a.expense_reasons=2 AND a.expense_reasons_subgroup=" . $vendorid . ")UNION ALL(SELECT 4 AS type, a.id,a.org AS organisation, a.invno AS invoice_no, NULL AS cr, a.trspamnt AS dr, a.userdt AS createddate, a.invtype, d.subtypenm AS particulars FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id LEFT JOIN fin_grouping_subtype d ON d.id=a.trs WHERE a.status=3 AND a.vendornm=" . $vendorid . " AND a.is_tds=1 GROUP BY a.id)UNION ALL(SELECT 5 AS type, a.id,a.org_id As organisation, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=2 AND dc_typ=1 AND nm=" . $vendorid . "))UNION ALL(SELECT 5 AS type, a.id,a.org_id As organisation, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=2 AND dc_typ=2 AND nm=" . $vendorid . "))UNION ALL(SELECT 6 AS type, a.id,a.orgnsn_name AS organisation, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.vndrnm=" . $vendorid . ")UNION ALL(SELECT 6 AS type, a.id,a.orgnsn_name AS organisation, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.vndrnm=" . $vendorid . ")UNION ALL(SELECT 6 AS type, a.id,a.orgnsn_name AS organisation, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=" . $vendorid . " AND b.othrhd=2)UNION ALL(SELECT 6 AS type, a.id,a.orgnsn_name AS organisation, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=" . $vendorid . " AND b.othrhd=2)UNION ALL(SELECT 7 AS type, id,'orgnsn' AS organisation,'Opening Balance' AS invoice_no,CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' AND opnbalfor=2 AND seltypname=" . $vendorid . ")");
	$tlvchr = mysqli_num_rows($result1);
	if ($tlvchr > 0) {
		$sl = 1;
		while ($fetchp = mysqli_fetch_object($result1)) {
			setlocale(LC_MONETARY, 'en_IN');
			// $debit = money_format('%i', $fetchp->dr);
			// $credit = money_format('%i', $fetchp->cr);
			$debit = $fetchp->dr;
			$credit =  $fetchp->cr;
			$dr = $dr + $fetchp->dr;
			$cr = $cr + $fetchp->cr;

			// $data='<tr><td align="left">'.$sl.'</td><td align="left">'.$fetchp->createddate.'</td><td align="left">'.$fetchp->invoice_no.'</td><td align="left">'.$fetchp->org.'</td><td align="left">'.$debit.'</td><td align="left">'.$credit.'</td></tr>';
			$orgid = $fetchp->organisation;

			$querYS = mysqli_query($con, "SELECT organisation from prj_organisation where id =" . $orgid);
			$fthsrn = mysqli_fetch_object($querYS);
			$orgname = $fthsrn->organisation;



			$data .= '<tr><td align="left">' . $sl . '</td><td align="left">' . $fetchp->createddate . '</td><td align="left">' . $fetchp->invoice_no . '</td><td align="left">' . $orgname . '</td><td align="left">' . $debit . '</td><td align="left">' . $credit . '</td></tr>'; // Modified by Sreedhar for eror in old code 11-12-2023
			$sl++;
		}
		$result['data'] = $data;
		$opening_balance = $cr - $dr;
	} else {
		$opening_balance = "0.00";
	}
	$result['requester_name'] = $vendorname;
	$result['opening_balance'] = $opening_balance;
	echo json_encode($result);
}
