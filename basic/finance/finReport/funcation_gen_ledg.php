<?php
require_once('../../auth.php'); 
//======================================================================================
# Module Name: Finance Module
# Page Name: function_gen_ledg.php
# About Page: This page is used for Functionalities of tds Ledger,general ledger report.
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-01-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-01-2024
# Linked Page(s): gen_ledger_rep.php etc
# Database Tables: 
//======================================================================================
ob_start();
error_reporting(0); //Supress error messages
date_default_timezone_set("Asia/Kolkata");
class Dbfunctions
{
	public $mysqli;
	public function __construct($con)
	{
		$this->mysqli = $con;
	}
	public function shownamefromidAlt($fieldname, $table, $where)
	{
		$qry = " SELECT $fieldname FROM $table WHERE $where ";
		$result = $this->mysqli->query($qry);
		if ($result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$fieldname = $row[$fieldname];
			}
			return $fieldname;
		}
	}
	public function  getRecordsfromDatabase($fields, $table, $where = '', $orderby = '', $limit = '')
	{
		if ($where != '') $where = " WHERE $where";
		if ($orderby != '') $orderby = " ORDER BY $orderby";
		if ($limit != '') $limit = " LIMIT $limit";
		$recordSet = $this->mysqli->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
		if (!$recordSet) return "Record Set Error";
		else return $recordSet;
	}

	public function getGeneralLedgerstatement($from_date, $to_date, $orgns, $cust_id, $p_id, $sp_id)
	{
		$empid = $_SESSION['ERP_SESS_ID'];
		$fromdate = date("d-m-Y", strtotime($from_date));
		$todate = date("d-m-Y", strtotime($to_date));
		if ($p_id != '') {
			$pconditoin = " AND b.project ='$p_id'";
			$pconditoin1 = " AND b.prj ='$p_id'";
			$pconditoin2= " AND b.prj_name = '$p_id'";
			$pconditoin3= " AND prj_name='$p_id'";
			$pconditoin4= " AND a.prj_name='$p_id'";

		} else {
			$pconditoin = "";
			$pconditoin1 = "";
			$pconditoin2 = "";
			$pconditoin3="";
			$pconditoin4="";
		}
		if ($sp_id != '') {
			$spconditoin = " AND b.subproject='$sp_id'";
			$spconditoin1 = " AND b.subprj='$sp_id'";
			$spconditoin2= " AND b.sprj_name = '$sp_id'";
			$spconditoin3 = " AND sprj_name ='$sp_id'";
			$spconditoin4 = " AND a.sprj_name ='$sp_id'";

		} else {
			$spconditoin = '';
			$spconditoin1 = '';
			$spconditoin2 = '';
			$spconditoin3 = '';
			$spconditoin4 = '';
		}

		$companynm = $this->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$cust_id");

		if ($orgns == 1000) {
			$orgstmt1 = "";
			$orgstmt2 = "";
			$orgstmt6 = "";
			$orgstmt4 = "";
			$orgstmt5 = "";
			$opnbalamt = $this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND opnbal_date<'$from_date'");
			$organisation = "All";
		} else {
			$orgstmt1 = "AND a.org_id=$orgns";
			$orgstmt2 = "AND b.org_nm=$orgns";
			$orgstmt4 = "AND orgnsn=$orgns";
			$orgstmt5 = "AND a.orgnsn_name=$orgns";
			$orgstmt6 = "AND b.organisation=$orgns";
			$opnbalamt = $this->shownamefromidAlt("opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND orgnsn=$orgns AND opnbal_date<'$from_date'");
			$organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
		}
		if ($opnbalamt == "") $opnbalamt = 0;
		$opening_balamnt = $opnbalamt;
		$ledgrres = $this->mysqli->query("SELECT * FROM (
									    	(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' $orgstmt6  $pconditoin $spconditoin AND a.expense_reasons=$cust_id)									    	
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 $pconditoin1 $spconditoin1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=$cust_id AND dc_typ=1))
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 $pconditoin1 $spconditoin1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=$cust_id AND dc_typ=2))
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5  $pconditoin2 $spconditoin2 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=$cust_id)

									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 $pconditoin2 $spconditoin2 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=$cust_id)
									    	UNION ALL
									    	-- (SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
									    	-- 	CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
									    	-- 	CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
									    	-- 	opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt4   AND opnbalfor=$cust_id AND opnbal_date>='$from_date')

									    	-- UNION ALL
									    	-- (SELECT 10 AS type, a.id, 'epf employee' AS invoice_no, NULL AS cr, b.epf AS dr, a.created_on AS createddate, b.emp_id, a.epf_employee FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2   AND a.f_appr='3' AND b.epf>0 AND a.epf_employee=$cust_id)
									    	-- UNION ALL
									    	-- (SELECT 11 AS type, a.id, 'esi employee' AS invoice_no, NULL AS cr, b.esi_emye AS dr, a.created_on AS createddate, b.emp_id, a.esi_employee FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2   AND a.f_appr='3' AND b.esi_emye>0 AND a.esi_employee=$cust_id)
									    	-- UNION ALL
									    	-- (SELECT 12 AS type, a.id, 'esi employer' AS invoice_no, NULL AS cr, b.esi_empr AS dr, a.created_on AS createddate, b.emp_id, a.esi_employer FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2   AND a.f_appr='3' AND b.esi_empr>0 AND a.esi_employer=$cust_id)
									    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
									    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
									    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
									    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt4 $pconditoin3 $spconditoin3 AND opnbalfor=$cust_id AND opnbal_date>='$from_date')

									    	UNION ALL
									    	(SELECT 10 AS type, a.id, 'epf employee' AS invoice_no, NULL AS cr, b.epf AS dr, a.created_on AS createddate, b.emp_id, a.epf_employee FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 $pconditoin4 $spconditoin4 AND a.f_appr='3' AND b.epf>0 AND a.epf_employee=$cust_id)
									    	UNION ALL
									    	(SELECT 11 AS type, a.id, 'esi employee' AS invoice_no, NULL AS cr, b.esi_emye AS dr, a.created_on AS createddate, b.emp_id, a.esi_employee FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 $pconditoin4 $spconditoin4  AND a.f_appr='3' AND b.esi_emye>0 AND a.esi_employee=$cust_id)
									    	UNION ALL
									    	(SELECT 12 AS type, a.id, 'esi employer' AS invoice_no, NULL AS cr, b.esi_empr AS dr, a.created_on AS createddate, b.emp_id, a.esi_employer FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 $pconditoin4 $spconditoin4  AND a.f_appr='3' AND b.esi_empr>0 AND a.esi_employer=$cust_id)
									) results
									ORDER BY createddate ASC");
		while ($ledgrrec = $ledgrres->fetch_assoc()) {
			$ledg = $ledgrrec;
			$adjid = $ledg['id'];
			$aeinvtyp = $ledg['invtype'];
			$aesupid = $ledg['particulars'];
			//========for Adjustment entry========
			if ($ledg['type'] == 5) {
				if ($ledg['dr'] != NULL) {
					$dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
					if ($dbcnt > 1) {
						$ledg['dr'] = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$cust_id");
					}
				} else if ($ledg['cr'] != NULL) {
					$cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
					if ($cdcnt > 1) {
						$ledg['cr'] = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$cust_id");
					}
				}

				//particulars

				$subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
				while ($subtyperec = $subtypeqry->fetch_assoc()) {
					$subtypenm = $subtyperec['subtypenm'];
					$subtypenm = ucwords(strtolower($subtypenm));
					$lnkwith = $subtyperec['lnkwith'];
					$col_nm = $subtyperec['col_nm'];
				}

				if ($col_nm != '' && $lnkwith != '') {
					$supplier_name = $this->shownamefromidAlt($col_nm, $lnkwith, "id=$aesupid");
					$supplier_name = ucwords(strtolower($supplier_name));
				} else {
					$supplier_name = '';
				}
				$ledg['particular_name'] = $supplier_name;
			}
			//========for Adjustment entry========
			else if ($ledg['type'] == 3) {
				$supplier_name = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
				$ledg['particular_name'] = $supplier_name;
			} else if ($ledg['type'] == 6) {
				$supplier_name = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");
				$ledg['particular_name'] = $supplier_name;
			} else if ($ledg['type'] == 10 || $ledg['type'] == 11 || $ledg['type'] == 12) {
				$empname = ucwords(strtolower($this->shownamefromidAlt("fullname", "mstr_emp", "id=$aeinvtyp")));
				$ledg['particular_name'] = $empname;
			}

			$dr = $ledg['dr'];
			$cr = $ledg['cr'];
			$ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
			$ledg_array[] = $ledg;
			$opening_balamnt = $ledg['bal'];
			unset($ledg);
		}
		$count_ledgarray = count($ledg_array);

		//echo"<br>opening_balamnt=".$opening_balamnt;
		//echo"<br>count_ledgarray=".$count_ledgarray;
		//echo'<pre>';print_r($ledg_array);echo"</pre>";

		if ($count_ledgarray > 0) {
			$filteredkeys = array();
			$obarray = array();
			foreach ($ledg_array as $kk => $la) {
				if (strtotime($la['createddate']) >= strtotime($from_date) && strtotime($la['createddate']) <= strtotime($to_date)) {
					$filteredkeys[] = $kk;
					$filter_ledg_array[] = $la;
				}
				if (strtotime($la['createddate']) < strtotime($from_date)) {
					$obarray[] = $la;
				}
			}

			if (count($obarray) > 0) {
				$end_obarray = end($obarray);
				$ob = $end_obarray['bal'];
			} else {
				$ob = $opnbalamt;
			}
		} else $ob = $opnbalamt;

		$json['fromdate'] = $fromdate;
		$json['todate'] = $todate;
		$json['organisation'] = $organisation;
		$json['companynm'] = $companynm;
		$json['ob'] = number_format((float)$ob, 2, '.', '');
		if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
		$encodeddata = json_encode($json);
		return $encodeddata;
	}

	
	//Added by Alok (03-11-26)
	public function cachedName(&$cache, $col, $table, $id)
	{
		$id = (int)$id;
		if ($id <= 0) {
			return '-';
		}
		if (!isset($cache[$id])) {
			$cache[$id] = $this->shownamefromidAlt($col, $table, "id=$id");
		}
		return $cache[$id];
	}

	// Fetch employee names ---------------------------------------------
	private function loadEmpNames(array $empIds, array &$empNameCache)
	{
		$need = [];
		foreach ($empIds as $eid) {
			$eid = (int)$eid;
			if ($eid > 0 && !isset($empNameCache[$eid])) {
				$need[$eid] = $eid;
			}
		}
		if (empty($need)) {
			return;
		}
		$empQry = $this->getRecordsfromDatabase("id, fullname", "mstr_emp", "id IN (" . implode(',', $need) . ")", "id ASC", "");
		while ($emp = $empQry->fetch_assoc()) {
			$empNameCache[(int)$emp['id']] = $emp['fullname'];
		}
	}

	// Fetch employee codes----------------------------------------------
	private function loadEmpCodes(array $empIds, array &$empCodeCache)
	{
		$need = [];
		foreach ($empIds as $eid) {
			$eid = (int)$eid;
			if ($eid > 0 && !isset($empCodeCache[$eid])) {
				$need[$eid] = $eid;
			}
		}
		if (empty($need)) {
			return;
		}
		$q = $this->getRecordsfromDatabase(
			"y.id AS emp_id, x.employee_id AS emp_code",    
			"hr_employee_service_register x INNER JOIN mstr_emp y ON ((x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id))",
			"y.id IN (" . implode(',', $need) . ")",
			"x.id DESC",        
			""
		);
		while ($r = $q->fetch_assoc()) {
			$k = (int)$r['emp_id'];
			if (!isset($empCodeCache[$k])) {     
				$empCodeCache[$k] = $r['emp_code'];
			}
		}
	}

	// Arrear Function Block Start---------------------------------------------------------------
	private function getArrearLedgerBlocks($from_date, $to_date, $orgns, $p_id, $sp_id, array &$orgCache, array &$empNameCache)
	{
		$blocks = [];

		$where = "created_on >= '$from_date' AND created_on <= '$to_date'";
		if ($orgns != 1000) {
			$where .= " AND org_nm = " . (int)$orgns;
		}
		//filter only if selected
		if ($p_id > 0)  $where .= " AND prj_name = " . (int)$p_id;
		if ($sp_id > 0) $where .= " AND sprj_name = " . (int)$sp_id;

		$apQry = $this->getRecordsfromDatabase("*", "hr_employee_salary_arrear_processing", $where, "id ASC", "");
		while ($ap = $apQry->fetch_assoc()) {
			$aid  = (int)$ap['id'];
			$date = $ap['created_on'];
			$org  = $this->cachedName($orgCache, 'organisation', 'prj_organisation', $ap['org_nm']);
			$ref  = 'ARSPRO/' . $aid;

			$period = date('M-Y', strtotime($ap['frm_mnth'] . '-01')) . ' to ' . date('M-Y', strtotime($ap['to_month'] . '-01'));

			$rows = [];
			$rows[] = [
				'head' => 'Arrear',
				'date' => $date,
				'org'  => $org,
				'prj'  => '-',
				'sprj' => '-',
				'particulars' => "Arrear For Period ($period)",
				'ref'  => $ref,
				'dr'   => 0,
				'cr'   => (float)$ap['total_ctc_arrear_pay']
			];

			// ----- arrear report : employee rows -----
			$repRows = [];
			$reqIds  = [];
			$empIds  = [];
			$repQ = $this->getRecordsfromDatabase("id,req_id,emp_id,employ_id", "hr_employee_salary_arrear_report", "unique_id=$aid", "id ASC", "");
			while ($rr = $repQ->fetch_assoc()) {
				$repRows[] = $rr;
				$empIds[]  = $rr['emp_id'];
				if ($rr['req_id'] != '') {
					$reqIds[$rr['req_id']] = "'" . addslashes($rr['req_id']) . "'";
				}
			}
			$this->loadEmpNames($empIds, $empNameCache);

			
			// only employees with an approved payment -----
			$spByReq = [];
			if (!empty($reqIds)) {
				$spQ = $this->getRecordsfromDatabase(
					"a.payent_id, a.reqst_no, a.net_arr_pay, p.pmt_no,c.transac_dt",
					"fin_payment_entry_arrear a 
					INNER JOIN fin_payment_entry p ON p.id = a.payent_id
					LEFT JOIN fin_banking_imports c ON c.id = p.bnkimprt_id",
					"a.reqst_no IN (" . implode(',', $reqIds) . ") AND p.pay_approval_stat = '2'",
					"a.id ASC", ""
				);
				while ($sr = $spQ->fetch_assoc()) {
					$spByReq[$sr['reqst_no']][] = $sr;
				}
			}

			// ----- employee-wise paid rows (Debit) -----
			foreach ($repRows as $rr) {
				$req = $rr['req_id'];
				if (!isset($spByReq[$req])) {
					continue;
				}
				$empName = $empNameCache[(int)$rr['emp_id']] ?? '';
				$part    = $empName . ' (' . $rr['employ_id'] . ')';

				foreach ($spByReq[$req] as $sr) {
					$rows[] = [
						'head' => 'Arrear',
						'date' => $date,
						'transaction_date' => $sr['transac_dt'],
						'org'  => $org,
						'prj'  => '-',
						'sprj' => '-',
						'particulars' => $part,
						'ref'  => $req,
						'dr'   => (float)$sr['net_arr_pay'],
						'cr'   => 0,
						'dtype' => 'arrear',            
						'did'   => (int)$rr['id']       
					];
				}
			}

			$blocks[] = [
				'date' => substr($date, 0, 10),
				'org'  => (int)$ap['org_nm'],
				'rows' => $rows
			];
		}

		return $blocks;
	}
	// Arrear Function Block End---------------------------------------------------------------

	// Bonus Function Block Start---------------------------------------------------------------
	private function getBonusLedgerBlocks($from_date, $to_date, $orgns, $p_id, $sp_id, array &$orgCache, array &$prjCache, array &$sprjCache, array &$empNameCache, array &$empCodeCache)
	{
		$blocks = [];
		$where = "b_status = 1 AND stage_no = 11 AND created_on >= '$from_date' AND created_on <= '$to_date'";
		if ($orgns != 1000) {
			$where .= " AND org_id = " . (int)$orgns;
		}

		$brQry = $this->getRecordsfromDatabase("*", "hr_bonus_request", $where, "id ASC", "");
		while ($br = $brQry->fetch_assoc()) {
			$bid  = (int)$br['id'];
			$date = $br['created_on'];
			$org  = $this->cachedName($orgCache, 'organisation', 'prj_organisation', $br['org_id']);

			$rows = [];
			$rows[] = [
				'head' => 'Bonus',
				'date' => $date,
				'org'  => $org,
				'prj'  => '-',
				'sprj' => '-',
				'particulars' => ucwords(strtolower($br['b_type'])) . " Bonus (" . $br['salary_date'] . ")",
				'ref'  => $br['req_no'],
				'dr'   => 0,
				'cr'   => (float)$br['bonus_amount']
			];

			// ----- employees of this bonus request -----
			$empRows = [];
			$slIds   = [];
			$empIds  = [];
			$elQ = $this->getRecordsfromDatabase("id,emp_id,emp_sl_id,bns_amt", "hr_bonus_emp_list", "ebr_id=$bid", "id ASC", "");
			while ($el = $elQ->fetch_assoc()) {
				$empRows[] = $el;
				$empIds[]  = $el['emp_id'];
				if ($el['emp_sl_id'] != '') {
					$slIds[$el['emp_sl_id']] = "'" . addslashes($el['emp_sl_id']) . "'";
				}
			}
			$this->loadEmpNames($empIds, $empNameCache);
			$this->loadEmpCodes($empIds, $empCodeCache);

			$payBySl = [];
			$whereBonusCond = '';
			if ($p_id > 0)  $whereBonusCond .= " AND b.prjId = $p_id";
			if ($sp_id > 0) $whereBonusCond .= " AND b.subprjId = $sp_id";
			if (!empty($slIds)) {
				$pQ = $this->getRecordsfromDatabase(
					"b.payent_id, b.bonus_req_id, b.prjId, b.subprjId, p.pmt_no,c.transac_dt",
					"fin_payment_entry_bonus b 
					INNER JOIN fin_payment_entry p ON p.id = b.payent_id
					LEFT JOIN fin_banking_imports c ON c.id = p.bnkimprt_id",
					"b.bonus_req_id IN (" . implode(',', $slIds) . ") AND p.pay_approval_stat = '2' $whereBonusCond",
					"b.id ASC", ""
				);
				while ($pb = $pQ->fetch_assoc()) {
					$payBySl[$pb['bonus_req_id']][] = $pb;
				}
			}

			// ----- employee-wise rows (Debit) : only employees with an approved payment -----
			foreach ($empRows as $el) {
				$sl = $el['emp_sl_id'];
				if (!isset($payBySl[$sl])) {
					continue;
				}
				$empName = $empNameCache[(int)$el['emp_id']] ?? '';
				$empCode = $empCodeCache[(int)$el['emp_id']] ?? '';
				$part    = $empName . ($empCode != '' ? ' (' . $empCode . ')' : '');

				foreach ($payBySl[$sl] as $pb) {
					$rows[] = [
						'head' => 'Bonus',
						'date' => $date,
						'transaction_date' => $pb['transac_dt'],
						'org'  => $org,
						'prj'  => $this->cachedName($prjCache,  'pname',  'prj_project',    $pb['prjId']),
						'sprj' => $this->cachedName($sprjCache, 'spname', 'prj_subproject', $pb['subprjId']),
						'particulars' => $part,
						'ref'  => $sl,
						'dr'   => (float)$el['bns_amt'],
						'cr'   => 0,
						'dtype' => 'bonus',             
						'did'   => (int)$el['id']       
					];
					break;
				}
			}

			$blocks[] = [
				'date' => substr($date, 0, 10),
				'org'  => (int)$br['org_id'],
				'rows' => $rows
			];
		}

		return $blocks;
	}
	// Bonus Function Block End---------------------------------------------------------------

	// FNF Function Block Start-----------------------------------------------------------------------------------------
	private function getFnfLedgerBlocks($from_date, $to_date, $orgns, $p_id, $sp_id, array &$orgCache, array &$prjCache, array &$sprjCache, array &$empNameCache, array &$empCodeCache)
	{
		$blocks = [];
		$where = "status = 1 AND settlement_stage_no = 11 AND settlement_app_status = 1"
			. " AND DATE(created_on) >= '$from_date' AND DATE(created_on) <= '$to_date'";
		if ($orgns != 1000) {
			$where .= " AND organization_id = " . (int)$orgns;
		}
		if ($p_id > 0)  $where .= " AND project_id = " . (int)$p_id;
		if ($sp_id > 0) $where .= " AND subproject_id = " . (int)$sp_id;

		$settlements = [];
		$empIds      = [];
		$sIds        = [];
		$sQ = $this->getRecordsfromDatabase("id,fnf_unique_id,emp_id,organization_id,project_id,subproject_id,final_amount,created_on", "hr_fnf_settlements", $where, "id ASC", "");
		while ($s = $sQ->fetch_assoc()) {
			$settlements[] = $s;
			$empIds[]      = $s['emp_id'];
			$sIds[(int)$s['id']] = (int)$s['id'];
		}
		if (empty($settlements)) {
			return $blocks;
		}
		$this->loadEmpNames($empIds, $empNameCache);
		$this->loadEmpCodes($empIds, $empCodeCache);

		// ----- only employees with an approved payment -----
		$payBySett = [];
		$pQ = $this->getRecordsfromDatabase(
			"f.id, f.fnf_settlement_id, f.pr_num, f.org_id, f.prj_id, f.subprj_id, f.request_amount,c.transac_dt",
			"fin_payment_entry_fnf f 
			INNER JOIN fin_payment_entry p ON p.id = f.parent_id
			LEFT JOIN fin_banking_imports c ON c.id = p.bnkimprt_id",
			"f.fnf_settlement_id IN (" . implode(',', $sIds) . ") AND p.pay_approval_stat = '2'",
			"f.id ASC",
			""
		);
		while ($pf = $pQ->fetch_assoc()) {
			$payBySett[(int)$pf['fnf_settlement_id']][] = $pf;
		}

		foreach ($settlements as $s) {
			$sid     = (int)$s['id'];
			$date    = $s['created_on'];
			$empName = $empNameCache[(int)$s['emp_id']] ?? '';
			$empCode = $empCodeCache[(int)$s['emp_id']] ?? '';
			$part    = $empName . ($empCode != '' ? ' (' . $empCode . ')' : '');

			$rows = [];

			// ----- FNF total (Credit) : final_amount -----
			$rows[] = [
				'head' => 'FNF',
				'date' => $date,
				'org'  => $this->cachedName($orgCache,  'organisation', 'prj_organisation', $s['organization_id']),
				'prj'  => $this->cachedName($prjCache,  'pname',        'prj_project',      $s['project_id']),
				'sprj' => $this->cachedName($sprjCache, 'spname',       'prj_subproject',   $s['subproject_id']),
				'particulars' => $part,
				'ref'  => $s['fnf_unique_id'],
				'dr'   => 0,
				'cr'   => (float)$s['final_amount']
			];

			// ----- approved payments (Debit) : request_amount -----
			if (isset($payBySett[$sid])) {
				foreach ($payBySett[$sid] as $pf) {
					$rows[] = [
						'head' => 'FNF',
						'date' => $date,
						'transaction_date' => $pf['transac_dt'],
						'org'  => $this->cachedName($orgCache,  'organisation', 'prj_organisation', $pf['org_id']),
						'prj'  => $this->cachedName($prjCache,  'pname',        'prj_project',      $pf['prj_id']),
						'sprj' => $this->cachedName($sprjCache, 'spname',       'prj_subproject',   $pf['subprj_id']),
						'particulars' => $empName,
						'ref'  => $pf['pr_num'],
						'dr'   => (float)$pf['request_amount'],
						'cr'   => 0,
						'dtype' => 'fnf',               
						'did'   => $sid                 
					];
				}
			}

			$blocks[] = [
				'date' => substr($date, 0, 10),
				'org'  => (int)$s['organization_id'],
				'rows' => $rows
			];
		}

		return $blocks;
	}
	// FNF Function Block End-----------------------------------------------------------------------------------------

	// Adustment Function Block Start-----------------------------------------------------------------------------------------
	private function getAdjustmentLedgerBlocks($from_date, $to_date, $orgns, $cust_id, $p_id, $sp_id, array &$orgCache, array &$prjCache, array &$sprjCache)
	{
		$blocks  = [];
		$cust_id = (int)$cust_id;
		$p_id    = (int)$p_id;
		$sp_id   = (int)$sp_id;
 
		if ($cust_id <= 0) {
			return $blocks;
		}

 
		// ---- conditions : same variables as getGeneralLedgerstatement ----
		if ($p_id > 0) {
			$pconditoin  = " AND b.project ='$p_id'";
			$pconditoin1 = " AND b.prj ='$p_id'";
			$pconditoin2 = " AND b.prj_name = '$p_id'";
			$pconditoin3 = " AND prj_name='$p_id'";
			$pconditoin4 = " AND a.prj_name='$p_id'";
		} else {
			$pconditoin  = "";
			$pconditoin1 = "";
			$pconditoin2 = "";
			$pconditoin3 = "";
			$pconditoin4 = "";
		}
		if ($sp_id > 0) {
			$spconditoin  = " AND b.subproject='$sp_id'";
			$spconditoin1 = " AND b.subprj='$sp_id'";
			$spconditoin2 = " AND b.sprj_name = '$sp_id'";
			$spconditoin3 = " AND sprj_name ='$sp_id'";
			$spconditoin4 = " AND a.sprj_name ='$sp_id'";
		} else {
			$spconditoin  = '';
			$spconditoin1 = '';
			$spconditoin2 = '';
			$spconditoin3 = '';
			$spconditoin4 = '';
		}
 
		if ($orgns == 1000) {
			$orgstmt1 = "";
			$orgstmt2 = "";
			$orgstmt6 = "";
			$orgstmt4 = "";
			$orgstmt5 = "";
		} else {
			$orgns    = (int)$orgns;
			$orgstmt1 = "AND a.org_id=$orgns";
			$orgstmt2 = "AND b.org_nm=$orgns";
			$orgstmt4 = "AND orgnsn=$orgns";
			$orgstmt5 = "AND a.orgnsn_name=$orgns";
			$orgstmt6 = "AND b.organisation=$orgns";
		}
 
		$ledgrres = $this->mysqli->query("SELECT * FROM (
					(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars, b.organisation AS orgn FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' $orgstmt6  $pconditoin $spconditoin AND a.expense_reasons=$cust_id)									    	
					UNION ALL
					(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm, a.org_id AS orgn FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 $pconditoin1 $spconditoin1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=$cust_id AND dc_typ=1))
					UNION ALL
					(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm, a.org_id AS orgn FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 $pconditoin1 $spconditoin1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=$cust_id AND dc_typ=2))
					UNION ALL
					(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id, a.orgnsn_name AS orgn FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5  $pconditoin2 $spconditoin2 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=$cust_id)

					UNION ALL
					(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id, a.orgnsn_name AS orgn FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 $pconditoin2 $spconditoin2 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=$cust_id)
					UNION ALL
					(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
						CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
						CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
						opnbal_date AS createddate, NULL AS invtype, NULL AS particulars, orgnsn AS orgn FROM fin_opening_balance WHERE status='1' $orgstmt4 $pconditoin3 $spconditoin3 AND opnbalfor=$cust_id AND opnbal_date>='$from_date')

					UNION ALL
					(SELECT 10 AS type, a.id, 'epf employee' AS invoice_no, NULL AS cr, b.epf AS dr, a.created_on AS createddate, b.emp_id, a.epf_employee, a.org_nm AS orgn FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 $pconditoin4 $spconditoin4 AND a.f_appr='3' AND b.epf>0 AND a.epf_employee=$cust_id)
					UNION ALL
					(SELECT 11 AS type, a.id, 'esi employee' AS invoice_no, NULL AS cr, b.esi_emye AS dr, a.created_on AS createddate, b.emp_id, a.esi_employee, a.org_nm AS orgn FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 $pconditoin4 $spconditoin4  AND a.f_appr='3' AND b.esi_emye>0 AND a.esi_employee=$cust_id)
					UNION ALL
					(SELECT 12 AS type, a.id, 'esi employer' AS invoice_no, NULL AS cr, b.esi_empr AS dr, a.created_on AS createddate, b.emp_id, a.esi_employer, a.org_nm AS orgn FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 $pconditoin4 $spconditoin4  AND a.f_appr='3' AND b.esi_empr>0 AND a.esi_employer=$cust_id)
			) results
			ORDER BY createddate ASC");
 
		if (!$ledgrres) {
			return $blocks;
		}
 

		$ledg_array   = [];
		$dbCount      = [];
		$crCount      = [];
		$subtypeCache = [];
		$partyCache   = [];
		$empCache     = [];
		$bankCache    = [];
 
		while ($ledgrrec = $ledgrres->fetch_assoc()) {
			$ledg = $ledgrrec;
 
			$adjid    = $ledg['id'];
			$aeinvtyp = $ledg['invtype'];
			$aesupid  = $ledg['particulars'];
 
			//========for Adjustment entry========
			if ($ledg['type'] == 5) {
				if ($ledg['dr'] != NULL) {
					if (!isset($dbCount[$adjid])) {
						$dbCount[$adjid] = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
					}
					if ($dbCount[$adjid] > 1) {
						$own = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$cust_id");
						if ($own !== null && $own !== '') {
							$ledg['dr'] = $own;
						}
					}
				} else if ($ledg['cr'] != NULL) {
					if (!isset($crCount[$adjid])) {
						$crCount[$adjid] = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
					}
					if ($crCount[$adjid] > 1) {
						$own = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$cust_id");
						if ($own !== null && $own !== '') {
							$ledg['cr'] = $own;
						}
					}
				}
 
				//particulars-------------------
				$pkey = $aeinvtyp . '|' . $aesupid;
				if (!isset($partyCache[$pkey])) {
					if (!isset($subtypeCache[$aeinvtyp])) {
						$subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=" . (int)$aeinvtyp, "", "");
						$subtypeCache[$aeinvtyp] = is_object($subtypeqry) ? ($subtypeqry->fetch_assoc() ?: []) : [];
					}
					$lnkwith = $subtypeCache[$aeinvtyp]['lnkwith'] ?? '';
					$col_nm  = $subtypeCache[$aeinvtyp]['col_nm'] ?? '';
					if ($col_nm != '' && $lnkwith != '') {
						$particulrNM = $this->shownamefromidAlt($col_nm, $lnkwith, "id=" . (int)$aesupid);
						$particulrNM = ucwords(strtolower((string)$particulrNM));
					} else {
						$particulrNM = '';
					}
					$partyCache[$pkey] = $particulrNM;
				}
				$ledg['particular_name'] = $partyCache[$pkey];
			}
			//========for Expense journal========
			else if ($ledg['type'] == 3) {
				$ledg['particular_name'] = $this->cachedName($empCache, 'fullname', 'mstr_emp', $aesupid);
			}
			//========for Bank payment (Others)========
			else if ($ledg['type'] == 6) {
				$ledg['particular_name'] = $this->cachedName($bankCache, 'accnm', 'fin_bankaccount', $aesupid);
			}
			//========for EPF / ESI========
			else if ($ledg['type'] == 10 || $ledg['type'] == 11 || $ledg['type'] == 12) {
				$ledg['particular_name'] = ucwords(strtolower((string)$this->cachedName($empCache, 'fullname', 'mstr_emp', $aeinvtyp)));
			} else {
				$ledg['particular_name'] = '';
			}
 
			// running balance (same as original)
			// $ledg['bal']     = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
			$ledg_array[]    = $ledg;
			// $opening_balamnt = $ledg['bal'];
			unset($ledg);
		}
 
		// ---- filter by date + opening balance (same as original : $filter_ledg_array and $ob) ----
		$filter_ledg_array = [];
		// $obarray           = [];
		foreach ($ledg_array as $la) {
			$d = strtotime(substr($la['createddate'], 0, 10));       // date part only -> last day is included
			if ($d >= strtotime($from_date) && $d <= strtotime($to_date)) {
				$filter_ledg_array[] = $la;
			}
			if ($d < strtotime($from_date)) {
				$obarray[] = $la;
			}
		}
 
		if (empty($filter_ledg_array)) {
			return $blocks;
		}
 


		$expPrjCache  = [];     
		$byKey        = [];
 
		foreach ($filter_ledg_array as $key => $custrec) {
			$type       = $custrec['type'];
			$id         = $custrec['id'];
			$invoice_no = $custrec['invoice_no'];
			$orgn_id = $custrec['orgn'];
			$orgn_Name =  $this->cachedName($orgCache, 'organisation', 'prj_organisation', $orgn_id);
 
			if ($type == '3') {
				if (!isset($expPrjCache[$id])) {
					$pname    = 'Project NotFound';
					$subpname = 'SubProject NotFound';
					$crednoteqry = $this->getRecordsfromDatabase("*", "exp_journal_entry", "id=" . (int)$id, "", "");
					if (is_object($crednoteqry)) {
						while ($crenoterec = $crednoteqry->fetch_assoc()) {
							$projectid    = $crenoterec['project'];
							$subprojectid = $crenoterec['subproject'];
							$pname = $this->shownamefromidAlt("pname", "prj_project", "id=" . (int)$projectid);
							if ($pname != null) {
								$strtolo = strtolower($pname);
								$pname = ucwords($strtolo);
								if ($pname == '') {
									$pname = 'convertError';
								}
							} else $pname = 'Project NotFound';
							$subpname = $this->shownamefromidAlt("spname", "prj_subproject", "id=" . (int)$subprojectid);
							if ($subpname != null) {
								$strtolo = strtolower($subpname);
								$subpname = ucwords($strtolo);
								if ($subpname == '') {
									$subpname = 'convertError';
								}
							} else $subpname = 'SubProject NotFound';
						}
					}
					$expPrjCache[$id] = [$pname, $subpname];
				}
				$pname    = $expPrjCache[$id][0];
				$subpname = $expPrjCache[$id][1];
			} 
			// else if ($type == 5) {
			// 	// adjustment : project / sub-project of the ledger head's own line
			// 	$pname    = $this->cachedName($prjCache,  'pname',  'prj_project',    $prjOf[(int)$id]['prj'] ?? 0);
			// 	$subpname = $this->cachedName($sprjCache, 'spname', 'prj_subproject', $prjOf[(int)$id]['subprj'] ?? 0);
			// }
			 else {
				$subpname = 'Not available in database';
				$pname    = "Not available in database";
			}
 
			// ---- particular / reference----
			if ($type == 6 || $type == 5 || $type == 3 || $type == 10 || $type == 11 || $type == 12) {
				$particular_name = $custrec['particular_name'];
				$reference       = $invoice_no;
			} else {
				$particular_name = $invoice_no;
				$reference       = '';
			}

 
			$bkey = $type . '|' . $id;
			if (!isset($byKey[$bkey])) {
				$byKey[$bkey] = [
					'date' => substr($custrec['createddate'], 0, 10),
					'org'  => $orgn_id,
					'rows' => []
				];
			}
			$byKey[$bkey]['rows'][] = [
				'head' => 'Adjustment',
				'date' => $custrec['createddate'],
				'org'  => $orgn_Name,
				'prj'  => $pname,
				'sprj' => $subpname,
				'particulars' => $particular_name,
				'ref'  => $reference !== '' ? $reference : $invoice_no,
				'dr'   => (float)$custrec['dr'],
				'cr'   => (float)$custrec['cr'],
				'gtype'     => $type,          // showGeneralInvDtls(gtype, gid, 2)
				'gid'       => $id,
			];
		}

 
		foreach ($byKey as $b) {
			$blocks[] = $b;
		}
		return $blocks;
	}
	// Adustment Function Block End-----------------------------------------------------------------------------------------
 
	// Salary Function Block Start (All section merge in this function)-----------------------------------------------------------------------------------------
	public function getSalaryWagesLedger($from_date, $to_date, $orgns, $p_id, $sp_id, $category = '', $cust_id = 0)
	{
		$p_id  = (int)$p_id;
		$sp_id = (int)$sp_id;

		// Category filter 
		$allowedCategories = ['Salary', 'Arrear', 'Bonus', 'Adjustment', 'FNF'];
		if (!in_array($category, $allowedCategories, true)) {
			$category = '';
		}
		$wantSalary = ($category === '' || $category === 'Salary');
		$wantArrear = ($category === '' || $category === 'Arrear');
		$wantBonus = ($category === '' || $category === 'Bonus');            
		$wantAdjustment = ($category === '' || $category === 'Adjustment');  
		$wantFnf = ($category === '' || $category === 'FNF');                

		$orgCache = [];
		$prjCache = [];
		$sprjCache = [];
		$empNameCache = [];
		$empCodeCache = [];

		// Debit heads
		$drHeads = [
			'EPF'          => 'total_epf',
			'ESI Employee' => 'total_esi_emye',
			'ESI Employer' => 'total_esi_empr',
		];

		// Request date wise filter----------------------------------------
		$where = "created_on >= '$from_date' AND created_on <= '$to_date'";
		if ($orgns != 1000) {
			$where .= " AND org_nm = " . (int)$orgns;
		}

		// ---- Arrear blocks 
		$arrearBlocks = $wantArrear ? $this->getArrearLedgerBlocks($from_date, $to_date, $orgns, $p_id, $sp_id, $orgCache, $empNameCache) : [];
		$arrearByKey  = [];
		foreach ($arrearBlocks as $ab) {
			$arrearByKey[$ab['date'] . '|' . $ab['org']][] = $ab;
		}

		// ---- Bonus blocks
		$bonusBlocks = $wantBonus ? $this->getBonusLedgerBlocks($from_date, $to_date, $orgns, $p_id, $sp_id, $orgCache, $prjCache, $sprjCache, $empNameCache, $empCodeCache) : [];
		$bonusByKey  = [];
		foreach ($bonusBlocks as $bb) {
			$bonusByKey[$bb['date'] . '|' . $bb['org']][] = $bb;
		}

		// ---- FNF blocks ----
		$fnfBlocks = $wantFnf ? $this->getFnfLedgerBlocks($from_date, $to_date, $orgns, $p_id, $sp_id, $orgCache, $prjCache, $sprjCache, $empNameCache, $empCodeCache) : [];		

		// ---- Adjustment blocks ----
		$adjBlocks = $wantAdjustment ? $this->getAdjustmentLedgerBlocks($from_date, $to_date, $orgns, $cust_id, $p_id, $sp_id, $orgCache, $prjCache, $sprjCache) : [];
		

		$blocks = [];

		$procQry = $wantSalary ? $this->getRecordsfromDatabase("*", "hr_employee_salary_processing", $where, "id ASC", "") : null;
		while ($procQry && ($pr = $procQry->fetch_assoc())) {
			$pid   = (int)$pr['id'];
			$date  = $pr['created_on'];
			$ref   = 'SALPRO/' . $pid;
			$rows  = [];

			// Organisation, Project and Sub-project
			$org  = $this->cachedName($orgCache,  'organisation', 'prj_organisation', $pr['org_nm']);
			$prj  = $this->cachedName($prjCache,  'pname',        'prj_project',      $pr['prj_name']);
			$sprj = $this->cachedName($sprjCache, 'spname',       'prj_subproject',   $pr['sprj_name']);

			// STEP 1 : Salary (Credit)
			$rows[] = [
				'head' => 'Salary',
				'date' => $date,
				'org'  => $org,
				'prj'  => $prj,
				'sprj' => $sprj,
				'particulars' => "Salary For Month  (" . date('M-Y', strtotime($pr['month'])) . ")",
				'ref'  => $ref,
				'dr'   => 0,
				'cr'   => (float)$pr['total_ctc_pay']
			];

			// STEP 2 : EPF / ESI (Debit)
			foreach ($drHeads as $label => $col) {
				$rows[] = [
					'head' => 'Salary',
					'date' => $date,
					'org'  => $org,
					'prj'  => $prj,
					'sprj' => $sprj,
					'particulars' => $label,
					'ref'  => '--',
					'dr'   => (float)$pr[$col],
					'cr'   => 0
				];
			}

			// STEP 3 : Employee Salary Report
			$empRepRows = [];
			$reqIds = [];
			$empIds = [];

			$whereCond = '';
			if ($p_id > 0)  $whereCond .= " AND prj_id = $p_id";
			if ($sp_id > 0) $whereCond .= " AND subprj_id = $sp_id";
			$repQ = $this->getRecordsfromDatabase("id,req_id,emp_id,employ_id,prj_id,subprj_id", "hr_employee_salary_report", "unique_id=$pid $whereCond", "id ASC", "");
			while ($rr = $repQ->fetch_assoc()) {
				$empRepRows[] = $rr;
				$empIds[]     = $rr['emp_id'];
				if ($rr['req_id'] != '') {
					$reqIds[$rr['req_id']] = "'" . addslashes($rr['req_id']) . "'";
				}
			}
			$this->loadEmpNames($empIds, $empNameCache);

			

			// only employees with an approved payment
			$spByReq = [];
			if (!empty($reqIds)) {
				$spQ = $this->getRecordsfromDatabase(
					"s.payent_id, s.sp_req_id, s.sp_amount, s.project_id, s.sub_projectid, p.pmt_no, c.transac_dt",
					"fin_payment_entry_sal_pro s 
					INNER JOIN fin_payment_entry p ON p.id = s.payent_id 
					LEFT JOIN fin_banking_imports c ON c.id = p.bnkimprt_id",
					"s.sp_req_id IN (" . implode(',', $reqIds) . ") AND p.pay_approval_stat = '2'",
					"s.id ASC", ""
				);
				while ($sr = $spQ->fetch_assoc()) {
					$spByReq[$sr['sp_req_id']][] = $sr;
				}
			}

			// STEP 6 : Employee-wise Payment Records
			foreach ($empRepRows as $rr) {
				$req       = $rr['req_id'];
				$employ_id = $rr['employ_id'];
				$empName   = $empNameCache[(int)$rr['emp_id']] ?? '';
				$part      = $empName . ' (' . $employ_id . ')';

				if (isset($spByReq[$req])) {
					foreach ($spByReq[$req] as $sr) {
						// $peId = (int)$sr['payent_id'];
						$rows[] = [
							'head' => 'Salary',
							'date' => $date,
							'org'  => $org,
							'prj'  => $this->cachedName($prjCache,  'pname',  'prj_project',    $rr['prj_id']),
							'sprj' => $this->cachedName($sprjCache, 'spname', 'prj_subproject', $rr['subprj_id']),
							'particulars' => $part,
							'ref'  => $req,
							'dr'   => (float)$sr['sp_amount'],
							'cr'   => 0,
							'transaction_date' => $sr['transac_dt'],    
							'dtype' => 'salary',            
							'did'   => (int)$rr['id']       
						];
					}
				}
			}

			// ---- same date + same organisation : Arrear block follows the salary block ----
			$key = substr($date, 0, 10) . '|' . (int)$pr['org_nm'];
			if (isset($arrearByKey[$key])) {
				foreach ($arrearByKey[$key] as $ab) {
					$rows = array_merge($rows, $ab['rows']);
				}
				unset($arrearByKey[$key]);      // attached once
			}

			$blocks[] = ['date' => substr($date, 0, 10), 'rows' => $rows];
		}

		// ---- Arrear with no salary on the same date + organisation : separate blocks ----
		foreach ($arrearByKey as $list) {
			foreach ($list as $ab) {
				$blocks[] = ['date' => $ab['date'], 'rows' => $ab['rows']];
			}
		}

		// ---- Bonus with no salary on the same date + organisation : separate blocks ----
		foreach ($bonusByKey as $list) {
			foreach ($list as $bb) {
				$blocks[] = ['date' => $bb['date'], 'rows' => $bb['rows']];
			}
		}

		// ---- FNF : separate blocks ----
		foreach ($fnfBlocks as $fb) {
			$blocks[] = ['date' => $fb['date'], 'rows' => $fb['rows']];
		}

		// ---- Adjustment : separate blocks ----
		foreach ($adjBlocks as $jb) {
			$blocks[] = ['date' => $jb['date'], 'rows' => $jb['rows']];
		}

		// ---- keep the ledger in date order (stable : same date keeps original order) ----
		foreach ($blocks as $i => &$b) {
			$b['idx'] = $i;
		}
		unset($b);
		usort($blocks, function ($a, $b) {
			return strcmp($a['date'], $b['date']) ?: ($a['idx'] - $b['idx']);
		});

		$rows = [];
		foreach ($blocks as $b) {
			foreach ($b['rows'] as $r) {
				$rows[] = $r;
			}
		}

		return $rows;
	}
	// Salary Function Block End-----------------------------------------------------------------------------------------
}

function indianCurrency($amount)
{
      $amount = number_format((float)$amount, 2, '.', '');
      $parts = explode('.', $amount);

      $number = $parts[0];
      $decimal = $parts[1];

      if (strlen($number) > 3) {
            $lastThree = substr($number, -3);
            $remaining = substr($number, 0, -3);

            $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);

            $number = $remaining . ',' . $lastThree;
      }

      return '₹' . $number . '.' . $decimal;
}
