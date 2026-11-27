<?php
require_once('../../auth.php');
require_once('../../config.php');
include "../dbFunctions.php";
$db = new Dbfunctions($con);
$action = $_REQUEST['action'];
if ($action == "tabledata") {
	$orgns = $_REQUEST['orgns'];
	$custid = $_REQUEST['genHead'];
	$fmdate = $_REQUEST['fdts'];
	$fdts = date("Y-m-d", strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts = date("Y-m-d", strtotime($todate));
	$p_id = $_REQUEST['p_id'];
	$sp_id = $_REQUEST['sp_id'];

	if (isset($custid) && $custid != "") {
		$idstmt = "AND a.expense_reasons=$custid";
		$idstmt2 = "AND inv_typ=$custid"; //2
		$idstmt3 = "AND b.othrhd=$custid"; //2
		$idstmt4 = "AND a.opnbalfor=$custid";
		$idstmt5 = "AND a.epf_employee=$custid";
		$idstmt6 = "AND a.esi_employee=$custid";
		$idstmt7 = "AND a.esi_employer=$custid";
		$idstmt48 = "AND z.other_crg=$custid";
		$idstmt98 = "AND b.other_reason=$custid";
		$idstmt66 = "AND b.payment_creditor=$custid";
	} else {
		$idstmt = "";
		$idstmt2 = "";
		$idstmt3 = "";
		$idstmt4 = "";
		$idstmt5 = "";
		$idstmt6 = "";
		$idstmt7 = "";
		$idstmt48 = "";
		$idstmt98 = "";
		$idstmt66 = "";
	}
	if ($p_id != '') {
		$pconditoin = " AND b.project ='$p_id'";
		$pconditoin1 = " AND b.prj ='$p_id'";
		$pconditoin2 = " AND b.prj_name = '$p_id'";
		$pconditoin3 = " AND prj_name='$p_id'";
		$pconditoin4 = " AND a.prj_name='$p_id'";

		$pconditoin48 = " AND y.prj_id='$p_id'";
		$pconditoin98 = " AND b.prj_id='$p_id'";
		$pconditoin66 = " AND b.prj_id='$p_id'";
	} else {
		$pconditoin = "";
		$pconditoin1 = "";
		$pconditoin2 = "";
		$pconditoin3 = "";
		$pconditoin4 = "";
		$pconditoin48 = "";
		$pconditoin98 = "";
		$pconditoin66 = "";
	}
	if ($sp_id != '') {
		$spconditoin = " AND b.subproject='$sp_id'";
		$spconditoin1 = " AND b.subprj='$sp_id'";
		$spconditoin2 = " AND b.sprj_name = '$sp_id'";
		$spconditoin3 = " AND sprj_name ='$sp_id'";
		$spconditoin4 = " AND a.sprj_name ='$sp_id'";

		$spconditoin48 = " AND y.subprj_id ='$sp_id'";
		$spconditoin98 = " AND b.subprj_id='$sp_id'";
		$spconditoin66 = " AND b.subprj_id='$sp_id'";
	} else {
		$spconditoin = '';
		$spconditoin1 = '';
		$spconditoin2 = '';
		$spconditoin3 = '';
		$spconditoin4 = '';
		$spconditoin48 = '';
		$spconditoin98 = '';
		$spconditoin66 = '';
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
		$orgstmt10 = "";
		$orgstmt48 = "";
		$orgstmt98 = "";
		$orgstmt66 = "";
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
		$orgstmt10 = "AND b.org_nm=$orgns";
		$orgstmt48 = "AND y.org_id=$orgns";
		$orgstmt98 = "AND b.organ_id =''=$orgns";
		$orgstmt66 = "AND b.org_id=$orgns";

		$orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
	}

	//==========details===============

	$ledgrres = mysqli_query($con, "SELECT *
		FROM (

				(
					SELECT 15 AS usertype, 
						6 AS type, x.id, 
						z.other_crg AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						x.pmt_no AS invoice_no,
						z.other_amt AS cr,
						NULL AS dr, 
						c.transac_dt AS createddate  
					FROM `fin_payment_entry` 
						x INNER JOIN fin_banking_imports c ON x.bnkimprt_id = c.id 
						INNER JOIN fin_payment_entry_lc y ON (x.id =y.payent_id) 
						LEFT JOIN fin_payment_entry_lc_oth_charg z ON(y.id = z.lcp_id)  
						LEFT JOIN fin_grouping_subtype d ON d.id = z.other_crg  
					WHERE x.pay_approval_stat = '2' $pconditoin48 $spconditoin48 AND d.status = '1' AND ( d.lnkwith = 'Indivisual' OR d.lnkwith = '' ) $orgstmt48 AND x.trnscto = 'LC_Processing' AND x.trnsc_type = 'Credit' $idstmt48  
				)
				UNION ALL 
				(
					SELECT 15 AS usertype, 
						6 AS type, x.id, 
						z.other_crg AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						x.pmt_no AS invoice_no,
						NULL AS cr,
						z.other_amt AS dr, 
						c.transac_dt AS createddate  
					FROM `fin_payment_entry` 
						x INNER JOIN fin_banking_imports c ON x.bnkimprt_id = c.id 
						INNER JOIN fin_payment_entry_lc y ON (x.id =y.payent_id) 
						LEFT JOIN fin_payment_entry_lc_oth_charg z ON(y.id = z.lcp_id)  
						LEFT JOIN fin_grouping_subtype d ON d.id = z.other_crg  
					WHERE x.pay_approval_stat = '2' $pconditoin48 $spconditoin48 AND d.status = '1' AND ( d.lnkwith = 'Indivisual' OR d.lnkwith = '' ) $orgstmt48 AND x.trnscto = 'LC_Processing' AND x.trnsc_type = 'Debit' $idstmt48  
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						3 AS type,
						b.id,
						a.expense_reasons AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						b.ref_no AS invoice_no,
						NULL AS cr,
						a.amount AS dr,
						a.exp_dt AS createddate
					FROM exp_journal_expenditure a
						LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
						LEFT JOIN fin_grouping_subtype d ON d.id = a.expense_reasons
					WHERE  b.finl_aprvl = '1'
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt2 $idstmt $pconditoin $spconditoin
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						5 AS type,
						a.id,
						b.inv_typ AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						a.adj_no AS invoice_no,
						NULL AS cr,
						b.crdt AS dr,
						a.entry_date AS createddate
					FROM adjustment_entry a
						RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
						LEFT JOIN fin_grouping_subtype d ON d.id = b.inv_typ
					WHERE a.status = 1
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt1 $pconditoin1 $spconditoin1 
						AND b.dc_typ = 2
						AND a.id IN(
							SELECT adj_id
							FROM adjustment_entry_details
							WHERE dc_typ = 1 $idstmt2
						)
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						5 AS type,
						a.id,
						b.inv_typ AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						a.adj_no AS invoice_no,
						b.dbt AS cr,
						NULL AS dr,
						a.entry_date AS createddate
					FROM adjustment_entry a
						RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
						LEFT JOIN fin_grouping_subtype d ON d.id = b.inv_typ
					WHERE a.status = 1
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt1 $pconditoin1 $spconditoin1
						AND b.dc_typ = 1
						AND a.id IN(
							SELECT adj_id
							FROM adjustment_entry_details
							WHERE dc_typ = 2 $idstmt2
						)
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						6 AS type,
						a.id,
						b.othrhd AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						a.pmt_no AS invoice_no,
						c.transac_amt AS cr,
						NULL AS dr,
						c.transac_dt AS createddate
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
						LEFT JOIN fin_grouping_subtype d ON d.id = b.othrhd
					WHERE a.pay_approval_stat = '2' $pconditoin2 $spconditoin2
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt5
						AND a.trnscto = 'Others'
						AND a.trnsc_type = 'Credit' $idstmt3
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						6 AS type,
						a.id,
						b.othrhd AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						a.pmt_no AS invoice_no,
						NULL AS cr,
						c.transac_amt AS dr,
						c.transac_dt AS createddate
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
						LEFT JOIN fin_grouping_subtype d ON d.id = b.othrhd
					WHERE a.pay_approval_stat = '2' $pconditoin2 $spconditoin2
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt5
						AND a.trnscto = 'Others'
						AND a.trnsc_type = 'Debit' $idstmt3
				)


                UNION ALL
				(
					SELECT 15 AS usertype,
						6 AS type,
						a.id,
						b.head_id AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						a.pmt_no AS invoice_no,
						c.transac_amt AS cr,
						NULL AS dr,
						c.transac_dt AS createddate
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
						LEFT JOIN fin_grouping_subtype d ON d.id = b.head_id
					WHERE a.pay_approval_stat = '2' $pconditoin66 $spconditoin66
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt66
						AND a.trnscto = 'Patty_Cash'
						AND a.trnsc_type = 'Credit' $idstmt66
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						6 AS type,
						a.id,
						b.head_id AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						a.pmt_no AS invoice_no,
						NULL AS cr,
						c.transac_amt AS dr,
						c.transac_dt AS createddate
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
						LEFT JOIN fin_grouping_subtype d ON d.id = b.head_id
					WHERE a.pay_approval_stat = '2' $pconditoin66 $spconditoin66
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt66
						AND a.trnscto = 'Patty_Cash'
						AND a.trnsc_type = 'Debit' $idstmt66
				)

				UNION ALL
				(
					SELECT 15 AS usertype,
							6 AS type,
							a.id,
							b.other_reason AS userid,
							d.subtypenm AS username,
							NULL AS gstin,
							a.pmt_no AS invoice_no,
							NULL AS cr,
							b.other_charge AS dr,
							c.transac_dt AS createddate
						FROM fin_payment_entry a
							INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id
							INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
							LEFT JOIN fin_grouping_subtype d ON d.id = b.other_reason
						WHERE a.pay_approval_stat = '2' $pconditoin98 $spconditoin98 
							AND d.status = '1'
							AND (
								d.lnkwith = 'Indivisual'
								OR d.lnkwith = ''
							) $orgstmt98 
							AND a.trnscto = 'Bill_Discounting'
							AND a.trnsc_type = 'Debit' $idstmt98 
				) 
				UNION ALL
				(
					SELECT 15 AS usertype,
							6 AS type,
							a.id,
							b.other_reason AS userid,
							d.subtypenm AS username,
							NULL AS gstin,
							a.pmt_no AS invoice_no,
							NULL AS cr,
							b.other_charge AS dr,
							c.transac_dt AS createddate
						FROM fin_payment_entry a
							INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id
							INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
							LEFT JOIN fin_grouping_subtype d ON d.id = b.other_reason
						WHERE a.pay_approval_stat = '2' $pconditoin98 $spconditoin98 
							AND d.status = '1'
							AND (
								d.lnkwith = 'Indivisual'
								OR d.lnkwith = ''
							) $orgstmt98 
							AND a.trnscto = 'Bill_Discounting'
							AND a.trnsc_type = 'Credit' $idstmt98 
				)

				UNION ALL
				(
					SELECT 15 AS usertype,
						7 AS type,
						a.id,
						a.opnbalfor AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						'Opening Balance' AS invoice_no,
						CASE
							WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt)
							ELSE NULL
						END AS cr,
						CASE
							WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt)
							ELSE NULL
						END AS dr,
						a.opnbal_date AS createddate
					FROM fin_opening_balance a
						LEFT JOIN fin_grouping_subtype d ON d.id = a.opnbalfor
					WHERE a.status = '1' $pconditoin3 $spconditoin3
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt4 $idstmt4 
						AND a.opnbal_date >= '$fdts'
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						10 AS type,
						a.id,
						a.epf_employee AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						'epf employee' AS invoice_no,
						NULL AS cr,
						b.epf AS dr,
						a.created_on AS createddate
					FROM hr_employee_salary_processing a
						RIGHT JOIN hr_employee_salary_report b ON a.id = b.unique_id
						LEFT JOIN fin_grouping_subtype d ON d.id = a.epf_employee
					WHERE a.status = '1' $pconditoin4 $spconditoin4
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt10
						AND a.f_appr = '3'
						AND b.epf > 0 $idstmt5
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						11 AS type,
						a.id,
						a.esi_employee AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						'esi employee' AS invoice_no,
						NULL AS cr, 
						b.esi_emye AS dr,
						a.created_on AS createddate
					FROM hr_employee_salary_processing a
						RIGHT JOIN hr_employee_salary_report b ON a.id = b.unique_id
						LEFT JOIN fin_grouping_subtype d ON d.id = a.esi_employee
					WHERE a.status = '1' $pconditoin4 $spconditoin4
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt10
						AND a.f_appr = '3'
						AND b.esi_emye > 0 $idstmt6
				)
				UNION ALL
				(
					SELECT 15 AS usertype,
						12 AS type,
						a.id,
						a.esi_employer AS userid,
						d.subtypenm AS username,
						NULL AS gstin,
						'esi employer' AS invoice_no,
						NULL AS cr,
						b.esi_empr AS dr,
						a.created_on AS createddate
					FROM hr_employee_salary_processing a
						RIGHT JOIN hr_employee_salary_report b ON a.id = b.unique_id
						LEFT JOIN fin_grouping_subtype d ON d.id = a.esi_employer
					WHERE a.status = '1' $pconditoin4 $spconditoin4
						AND d.status = '1'
						AND (
							d.lnkwith = 'Indivisual'
							OR d.lnkwith = ''
						) $orgstmt10
						AND a.f_appr = '3'
						AND b.esi_empr > 0 $idstmt7
				)
			) results
		ORDER BY createddate ASC");

	$credcnt = mysqli_num_rows($ledgrres);
	$finreport = array();
	while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
		$usertype = $ledgrrec['usertype'];
		$type = $ledgrrec['type'];
		$username = ucwords(strtolower(trim($ledgrrec['username'])));
		if ($username != "") $finreport[$username][] = $ledgrrec;
	}
	//echo"<br><pre>";print_r($finreport);echo"</pre>";
	ksort($finreport);

	//==========details===============


    ?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?= $fdts ?>">
			<input type="hidden" id="to_date" name="to_date" value="<?= $tdts ?>">
			<input type="hidden" id="orgns" name="orgns" value="<?= $orgns ?>">
			<input type="hidden" id="p_id" name="p_id" value="<?= $p_id ?>">
			<input type="hidden" id="sp_id" name="sp_id" value="<?= $sp_id ?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="genledgstmt">
			<input type="hidden" id="us_type" name="us_type" value="<?= $usertype ?>">
			<input type="hidden" id="us_type" name="us_type" value="<?= $type ?>">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
		</form>

		<script type="text/javascript">
			//$('#mdfr').DataTable();
		</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
			<thead>
				<tr>
					<td colspan="3" align="center">
						<strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
					</td>
					<td colspan="4" align="center">
						<strong>Organisation : </strong><?= $orgnname ?>
					</td>
				</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Sub Type</th>
					<th>Head</th>
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
			</thead>
			<tbody>
				<?php
				//=========general ledger report==========
				$sl = 0;
				$all_obamnt = 0;
				$all_dramnt = 0;
				$all_cramnt = 0;
				$all_cbamnt = 0;
				$hdname = "General Ledger";
				foreach ($finreport as $usrnm => $usrdtl) {
					$usrid = $usrdtl[0]['userid'];
					$sl++;
					$tot_cr = 0;
					$tot_db = 0;
					if ($orgns == 1000) {
						$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "opnbalfor=$usrid AND opnbal_date<'$fdts'");
					} else {
						$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "opnbalfor=$usrid AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
									$ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usrid");
								}
							} else if ($ledg['cr'] != NULL) {
								$cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
								if ($cdcnt > 1) {
									$ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usrid");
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
					//$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
					$opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
					$tot_db = number_format((float)$tot_db, 2, '.', '');
					$tot_cr = number_format((float)$tot_cr, 2, '.', '');
					$closing_balance = number_format((float)$closing_balance, 2, '.', '');
				?>
					<tr>
						<td><?= $sl ?></td>
						<td>
						    <a onclick="showgeneralledger(<?= $usrid ?>)" style="text-decoration: none;cursor: pointer;"><?= $usrnm ?></a>
						    <?php if($usrid==38){?>
							    <button class="btn btn-success btn-sm new-report-btn" onclick="showNewGeneralLedger(<?= $usrid ?>)"> Click to Open New Report</button>
							<?php }?>
						</td>
						<td><?= $hdname ?></td>
						<td align="right">&#8377;<?= $opening_balamnt ?></td>
						<td align="right">&#8377;<?= $tot_db ?></td>
						<td align="right">&#8377;<?= $tot_cr ?></td>
						<td align="right">&#8377;<?= $closing_balance ?></td>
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
						<td colspan="3" align="right"><strong>TOTAL</strong></td>
						<td align="right">&#8377;<strong><?= $all_obamnt ?></strong></td>
						<td align="right">&#8377;<strong><?= $all_dramnt ?></strong></td>
						<td align="right">&#8377;<strong><?= $all_cramnt ?></strong></td>
						<td align="right">&#8377;<strong><?= $all_cbamnt ?></strong></td>
					</tr>
				<?php
				}
				//exit();
				//=========general ledger report==========
				?>
			</tbody>
		</table>
	</div>
	<script type="text/javascript">
		function excelpdf2(optn) {
			//alert("inside fucntion");
			if (optn == 1) {
				$("#excelpdfrm2").attr('action', 'pdfdownload2.php');
				$("#excelpdfrm2").submit();
			} else if (optn == 2) {
				$("#excelpdfrm2").attr('action', 'excelexport.php');
				$("#excelpdfrm2").submit();
			}
		}
	</script>

<?php } else if ($action == "showvgeneralledgerstmt") {
	$from_date = $_POST['from_date'];
	$to_date = $_POST['to_date'];
	$orgns = $_POST['orgns'];
	$cust_id = $_POST['cust_id'];
	$p_id = $_POST['p_id'];
	$sp_id = $_POST['sp_id'];

	$fmfd = date("d-m-Y", strtotime($from_date));
	$fmtd = date("d-m-Y", strtotime($to_date));
	//echo"<br>from_date=".$from_date;
	//==============use function=========
	$en_ledgdtls = $db->getGeneralLedgerstatement($from_date, $to_date, $orgns, $cust_id, $p_id, $sp_id);
	$ledgdtls = json_decode($en_ledgdtls, true);
	$fromdate = $ledgdtls['fromdate'];
	$todate = $ledgdtls['todate'];
	$organisation = $ledgdtls['organisation'];
	$companynm = $ledgdtls['companynm'];
	$ob = $ledgdtls['ob'];
	if (isset($ledgdtls['filter_ledg_array'])) {
		$filter_ledg_array = $ledgdtls['filter_ledg_array'];
	}
	//==============use function========= ?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<div class="col-md-9">
					<strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
				</div>

				<div class="col-md-1" align="right">
					<button onclick="printlist('showledgerstmtdiv','General Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>


		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
				<thead>
					<tr class="warning">
						<td colspan="5">
							<strong>Ledger Name : </strong><?= $companynm ?><br>
							<strong>Organisation : </strong><?= $organisation ?>
						</td>
						<td colspan="4">
							<strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
							<?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
						</td>
					</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Reference</th>
						<th style="text-align: center;">Project</th>
						<th style="text-align: center;">Sub-project</th>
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

							// SREEDHAR FOR PROJECT AND SUBPROJECT
							$crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$id", "", "");
							while ($crenoterec = $crednoteqry->fetch_assoc()) {
								$projectid = $crenoterec['project'];
								$subprojectid = $crenoterec['subproject'];
								$pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
								if ($pname != null) {
									$strtolo = strtolower($pname);
									$pname = ucwords($strtolo);
									if ($pname == '') {
										$pname = 'Something error';
									}
								} else  $pname = 'Something error hear';
								$subpname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subprojectid");
								$strtolo = strtolower($subpname);
								$subpname = ucwords($strtolo);
							}

							if ($type == 6 || $type == 5 || $type == 3 || $type == 10 || $type == 11 || $type == 12) {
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
							if ($type == 7 || $type == 10 || $type == 11 || $type == 12) { ?>
								<tr>
								<?php } else { ?>
								<tr onclick="showGeneralInvDtls(<?= $type ?>,<?= $id ?>,2)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
								<?php } ?>
								<td align="center"><?php echo $sl; ?></td>
								<td align="center"><?php echo $createddate; ?></td>
								<td align="center"><?php echo $reference; ?></td>
								<td align="center"><?php echo $pname; ?></td>
								<td align="center"><?php echo $subpname; ?></td>
								<td align="center"><?php echo $particular_name; ?></td>
								<td align="right">&#8377;<?php echo $dr; ?></td>
								<td align="right">&#8377;<?php echo $cr; ?></td>
								<td align="right">&#8377;<?php echo $bal; ?></td>
								</tr>
							<?php

						}
						$all_dr = number_format((float)$all_dr, 2, '.', '');
						$all_cr = number_format((float)$all_cr, 2, '.', '');
						$all_bal = number_format((float)$all_bal, 2, '.', '');
							?>
							<tr>
								<td colspan="6" align="right"><strong>Total</strong></td>
								<td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
								<td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
								<!-- <td align="right">&#8377;<strong><?= $all_bal ?></strong></td> -->
								<td align="right">&#8377;<strong><?= $bal ?></strong></td>
							</tr>
						<?php } else { ?>
							<tr>
								<td colspan="6" align="center"><strong style="color:red;">! No Transactions</strong></td>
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
} else if ($action == "vendExpDtls") {
	$type = $_REQUEST['type'];
	$expid = $_REQUEST['expid'];
	$usrtype = $_REQUEST['usrtype']; //2:vendor
	if ($usrtype == 1) $user_type_name = "Supplier";
	else if ($usrtype == 2) $user_type_name = "Vendor";
	else if ($usrtype == 3) $user_type_name = "Transporter";
	else if ($usrtype == 4) $user_type_name = "Employee";
	else if ($usrtype == 11) $user_type_name = "Customer";

	if ($usrtype == 4 && $type == 1) $typee = "Invoice";
	else if ($usrtype == 4 && $type == 2) $typee = "Payment";
	else $typee = "Expense";

	//echo"<br>expid=".$expid;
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
			$narration = ucfirst(strtolower($narration));
			//$return_date=$crenoterec['dt'];
			$to_org_id = $crenoterec['organisation'];
			$projectid = $crenoterec['project'];
			//$subproject=$crenoterec['subproject'];
			$status = $crenoterec['finl_aprvl'];
			$created_by = $crenoterec['entered_by'];
			//$format_return_date=date("d M Y",strtotime($return_date));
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
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 df " style="text-align: right;">

			<form method="POST" action="../pdfdownload2.php" style="display:inline">
				<input type="hidden" name="action" value="vendexpdtl">
				<input type="hidden" name="usrtype" value="<?= $usrtype ?>">
				<input type="hidden" name="type" value="<?= $type ?>">
				<input type="hidden" name="expid" value="<?= $expid ?>">
				<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
			</form>

			<form method="POST" action="../excelexport.php" style="display:inline">
				<input type="hidden" name="action" value="vendexpdtl">
				<input type="hidden" name="usrtype" value="<?= $usrtype ?>">
				<input type="hidden" name="type" value="<?= $type ?>">
				<input type="hidden" name="expid" value="<?= $expid ?>">
				<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
			</form>

			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>


		</div>

		<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
			<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
			<div class="panel-body" style="padding:5px;">
				<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
					<tr>
						<td colspan="2"><strong><?= $typee ?> Details</strong></td>
					</tr>
					<tr>
						<td>
							<strong>Reference No : </strong><?= $cnno ?><br>
							<strong>Exp Sheet No : </strong><?= $exp_shtno ?><br>
							<!-- <strong>Expense Date : </strong><?= $format_return_date ?><br> -->
							<strong>Entered By : </strong><?= $fullname ?><br>
						</td>
						<td>
							<strong>Organisation : </strong><?= $organisation ?><br>
							<strong>Project : </strong><?= $pname ?><br>
							<strong>Expense For : </strong><?= $exp_for_empname ?>
						</td>
					</tr>
				</table>
				<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
					<thead>
						<tr class="success">
							<th width="5%" align="center">S/N</th>
							<th width="80%" align="center">Expense Reason</th>
							<th width="15%" class="alright">Expense Date</th>
							<th width="15%" class="alright">Amount</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$sl = 0;
						$tot_qnt = 0;

						if ($credcnt > 0) {
							$tot_amnt = 0;
							while ($creditrec = $creditqry->fetch_assoc()) {
								//print_r($creditrec);
								$id = $creditrec['id'];
								$expense_reasons = $creditrec['expense_reasons'];
								$suppid = $creditrec['expense_reasons_subgroup'];
								$return_date = $creditrec['exp_dt'];
								$format_return_date = date("d M Y", strtotime($return_date));
								//============updated code===========
								$headname = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$expense_reasons");
								$col_nm = $db->shownamefromidAlt("col_nm", "fin_grouping_subtype", "id=$expense_reasons");
								if ($col_nm != "") {
									$lnkwith = $db->shownamefromidAlt("lnkwith", "fin_grouping_subtype", "id=$expense_reasons");
									$user_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$suppid");
								} else {
									$user_name = $headname;
								}
								$user_name = ucwords(strtolower($user_name));
								$headname = ucwords(strtolower($headname));
								//============updated code===========

								// if($expense_reasons==1)$user_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$suppid");
								// else if($expense_reasons==2)$user_name=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$suppid");
								// else if($expense_reasons==3)$user_name=$db->shownamefromidAlt("transport_name","prj_transport","id=$suppid");
								// else if($expense_reasons==4)$user_name=$db->shownamefromidAlt("fullname","mstr_emp","id=$suppid");
								// else if($expense_reasons==11)$user_name=$db->shownamefromidAlt("companynm","fin_customers","id=$suppid");
								// else $user_name=ucwords(strtolower($db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$expense_reasons")));

								$tot_amnt += $amount = $creditrec['amount'];
								$amount = number_format((float)$amount, 2, '.', '');
								$sl++;
						?>
								<tr>
									<td><?= $sl ?></td>
									<td><?= $user_name . " (" . $headname . ")" ?></td>
									<td class="alright"><?= $format_return_date ?></td>
									<td class="alright">&#8377;<?= $amount ?></td>
								</tr>
							<?php
							}
							//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
							$tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
							?>
							<tr>
								<td colspan="3" class="alright"><strong>Total</strong></td>
								<td class="alright"><strong>&#8377;<?= $tot_amnt ?></strong></td>
							</tr>
							<tr>
								<td colspan="4"><strong>Narration : </strong><?= $narration ?></td>
							</tr>
							<tr>
								<td colspan="4">
									<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
										<strong><?= $stname ?></strong>
									</div>
								</td>
							</tr>
						<?php } else { ?>
							<tr>
								<td colspan="4" align="center">
									<strong style="color:red;">! No Record Found</strong>
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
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
} else if ($action == "vendAdjDtls") {    // project and subproject not found in database
	$adjid = $_REQUEST['adjid'];
	$usrtype = $_REQUEST['usrtype']; //2:vendor
	if ($usrtype == 1) $user_type_name = "Supplier";
	else if ($usrtype == 2) $user_type_name = "Vendor";
	else if ($usrtype == 3) $user_type_name = "Transporter";
	else if ($usrtype == 4) $user_type_name = "Employee";
	else if ($usrtype == 11) $user_type_name = "Customer";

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
	} ?>

		<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
			<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
			<div class="panel-body" style="padding:5px;">
				<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
					<tr>
						<td colspan="2"><strong>Adjustment Entry Details</strong></td>
					</tr>
					<tr>
						<td>
							<strong>Ref No : </strong><?= $cnno ?><br>
							<strong>Entry Date : </strong><?= $format_entry_date ?><br>
							<strong>Entered By : </strong><?= $enterby ?><br>
						</td>
						<td>
							<strong>Organisation : </strong><?= $organisation ?><br>
						</td>
					</tr>
				</table>
				<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
					<thead>
						<tr class="success">
							<th width="5%" align="center">S/N</th>
							<th width="45%">Name</th>
							<th width="30%">Head</th>
							<th width="10%" class="alright">Debit</th>
							<th width="10%" class="alright">Credit</th>
						</tr>
					</thead>
					<tbody>
						<?php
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
									$user_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
									$user_name = ucwords(strtolower($user_name));
								} else {
									$user_name = '';
								}
								$dbt = number_format((float)$dbt, 2, '.', '');
								$crdt = number_format((float)$crdt, 2, '.', '');
								$sl++;

						?>
								<tr>
									<td><?= $sl ?></td>
									<td><?= $user_name ?></td>
									<td><?= $subtypenm ?></td>
									<td class="alright">&#8377;<?= $dbt ?></td>
									<td class="alright">&#8377;<?= $crdt ?></td>
								</tr>
							<?php
							}
							//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
							$tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
							$tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
							?>
							<tr>
								<td colspan="3" class="alright"><strong>Total</strong></td>
								<td class="alright"><strong>&#8377;<?= $tot_dbt ?></strong></td>
								<td class="alright"><strong>&#8377;<?= $tot_cdt ?></strong></td>
							</tr>
							<tr class="noprint">
								<td colspan="5"><strong>Description : </strong><?= $descp ?></td>
							</tr>
							<tr class="noprint">
								<td colspan="5">
									<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
										<strong><?= $stname ?></strong>
									</div>
								</td>
							</tr>
						<?php } else { ?>
							<tr>
								<td colspan="5" align="center">
									<strong style="color:red;">! No Record Found</strong>
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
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
} else if ($action == "vendPmtDtls") {     // project and sub project not found in database  (charity donation)
	$pmtid = $_REQUEST['pmtid'];
	$usrtype = $_REQUEST['usrtype'];
	$trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
	if ($usrtype == 1) {
		$user_type_name = "Supplier";
		if ($trnscto == 'Others') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=1", "", "");
		} else if ($trnscto == 'Supplier') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm AS userid,b.ponum AS preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
		}
	} else if ($usrtype == 2) { // as of 10-04-2025 on this day while working only this is used now
		$user_type_name = "Vendor";
		if ($trnscto == 'Others') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=2", "", "");
		} else if ($trnscto == 'Vendor') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
		}
	} else if ($usrtype == 3) {
		$user_type_name = "Transporter";
		if ($trnscto == 'Others') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=3", "", "");
		} else if ($trnscto == 'Transporter') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.trnsprtrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
		}
	} else if ($usrtype == 6) {
		$user_type_name = "GST";
		if ($trnscto == 'GST') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.gstnum AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_gst b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
		}
	} else if ($usrtype == 4) {
		$user_type_name = "Employee";
		if ($trnscto == 'Others') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=78", "", "");
		} else if ($trnscto == 'Expense') {
			$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.expns_for AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
		}
	} else if ($usrtype == 11) {
		$user_type_name = "Customer";
	} else if ($usrtype == 66) { // lc Discouning Other chargers
		$user_type_name = "Other Charges";
		$pdtlqry = mysqli_query($con, "SELECT x.orgnsn_name,x.pmt_no,x.bankacc_id, x.preqnum,z.other_crg AS userid,d.upload_by,d.upload_dt, y.id as lcentId,y.lc_id,z.other_amt AS othrChrgesAmnt,c.pr_num,c.account_num,c.transac_type,c.transac_amt as transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id =y.payent_id) LEFT JOIN fin_payment_entry_lc_oth_charg z ON(y.id = z.lcp_id) INNER JOIN fin_banking_imports c ON x.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON x.statement_id=d.id WHERE x.id='$pmtid'");
	} else if ($usrtype == 98) {
		$user_type_name = 'Bill_Discounting';
		$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.other_reason AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,b.other_charge as othrChrgesAmnt,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
	}



	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt = $pdtlqry->num_rows;
	if ($pdtcnt > 0) {
		while ($pdtlrec = $pdtlqry->fetch_assoc()) {
			//echo"<pre>";print_r($pdtlrec);echo"</pre>";
			$orgnsn_name = $pdtlrec['orgnsn_name'];
			$bankacc_id = $pdtlrec['bankacc_id'];
			$userid = $pdtlrec['userid'];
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
			if ($usrtype == 66 || $usrtype == 98) $otherChrgesAmnt = $pdtlrec['othrChrgesAmnt'];
			else $otherChrgesAmnt = '';

			$accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
			if ($usrtype == 1) $user_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$userid");
			if ($usrtype == 2) $user_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$userid");
			if ($usrtype == 3) $user_name = $db->shownamefromidAlt("transport_name", "prj_transport", "id=$userid");
			if ($usrtype == 4) $user_name = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$userid");
			if ($usrtype == 66 || $usrtype == 98) $user_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$userid");
			if ($usrtype == 6) $user_name = $userid;
			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
		}
	} ?>

		<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
			<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
			<div class="panel-body" style="padding:5px;">
				<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
					<tr>
						<td colspan="2"><strong>Payment Details</strong></td>
					</tr>
					<tr>
						<td>
							<strong>Reference No : </strong><?= $reference ?><br>
							<strong>PR No : </strong><?= $preqnum ?><br>
							<!-- <strong>PR No : </strong><?= $pr_num ?><br> -->
							<strong>Transaction Type : </strong><?= $transac_type ?><br>
							<strong>Transaction Amount : </strong><?= $transac_amt ?><br>
							<?php if ($usrtype == 66 || $usrtype == 98) echo '<strong>Other Charges Transction Amount : ' . $otherChrgesAmnt . '</strong><br>'; ?>
							<strong>Transaction Date : </strong><?= $transac_dt ?><br>
							<strong>Description : </strong><?= $dscrptn ?><br>
						</td>
						<td>
							<strong>Organisation : </strong><?= $organisation ?><br>
							<strong><?= $user_type_name ?> <?php if ($usrtype != 6) { ?>Name<?php } ?> : </strong><?= $user_name ?><br>
							<strong>Payee Name : </strong><?= $payee_name ?><br>
							<strong>Bank Name : </strong><?= $accnm ?><br>
							<!-- <strong>Account No : </strong><?= $account_num ?><br> -->
							<strong>Statement Uploaded On : </strong><?= $upload_dt ?><br>
							<strong>Statement Uploaded By : </strong><?= $fullname ?><br>
						</td>
					</tr>
				</table>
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
}

//======================================================================================
# Module Name: Finance Module
# Page Name: getdatasrGeneledg.php
# About Page: This page is used for all the calculation and popup data for general ledger.
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-01-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-01-2024
# Linked Page(s): gen_ledger_rep.php etc
# Database Tables: 
//======================================================================================
	?>