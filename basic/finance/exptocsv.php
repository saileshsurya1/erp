<?php
require_once('../auth.php');
require_once('../config.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = " SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
function  getRecordsfromDatabase($con, $fields, $table, $where = '', $orderby = '', $limit = '')
{
    if ($where != '') $where = " WHERE $where";
    if ($orderby != '') $orderby = " ORDER BY $orderby";
    if ($limit != '') $limit = " LIMIT $limit";
    $recordSet = $con->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
    if (!$recordSet) return "Record Set Error";
    else return $recordSet;
}
function getSubtypeIds($con, $lnkwith)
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
$Empsubtypes = getSubtypeIds($con, $lnkwith);
$array = explode(',', $Empsubtypes);
$array[] = 38;
$Empsubtypes2 = implode(',', $array);


function getAllemployeedetailsRspDown($con, $employeeid)
{
    if ($employeeid == '0') {
        return [
            'name'    => 'Other',
            'details' => '',
            'status'  => null
        ];
    }

    $employeeid = mysqli_real_escape_string($con, $employeeid);

    $query = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name, d.dept_name, x.employee_id, y.status  
              FROM hr_employee_service_register x  
              JOIN mstr_emp y ON x.emp_name = y.id  
              JOIN hr_department d ON x.department_id = d.id  
              WHERE x.ref_id = 0 AND y.id = '$employeeid' 
              
              UNION 
              
              SELECT x.id AS empID, x.position AS desig, x.emp_name AS name, d.dept_name, x.employee_id, y.status  
              FROM hr_employee_service_register x  
              JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  
              JOIN hr_department d ON x.department_id = d.id  
              WHERE x.ref_id <> 0 AND y.id = '$employeeid'";

    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {

        $fetch = mysqli_fetch_object($result);

        $empName = $fetch->name;
        $details = '(' . $fetch->desig . ', ' . $fetch->dept_name . ', ' . $fetch->employee_id . ')';

        $statusDisplay = ($fetch->status == '1') ? '' : '(Resigned Employee)';

        return [
            'name'    => $empName,
            'details' => $details,
            'status'  => $statusDisplay
        ];
    }

    return null;
}



if (isset($_POST['action'])) {
    if ($_POST['action'] == "allList4ledgr") {
        $orgns = $_REQUEST['organisation_id'];
        $fmdate = $_REQUEST['frm_date'];
        $fdts = date("Y-m-d", strtotime($fmdate));
        $todate = $_REQUEST['t_date'];
        $tdts = date("Y-m-d", strtotime($todate));
        $filename = "all_ldgr_" . time() . ".csv";

        if ($orgns == 1000) {
            $orgnname = "All";
            $orgstmt = "";
            $orgstmt1  = "";
            $orgstmt2  = "";
            $orgstmt3  = "";
            $orgstmt4  = "";
            $orgstmt5  = "";
            $orgstmt6  = "";
            $orgstmt7  = "";
            $orgstmt8  = "";
            $orgstmt9  = "";
            $orgstmt66 = "";
            $orgstmt99 = "";
            $orgstmt88 = "";
            $orgstmt55 = "";
            $orgstmt77 = "";
            $orgstmt87 = "";
        } else {
            $orgstmt    = " AND a.org=$orgns";
            $orgstmt1    = " AND a.org_id=$orgns";
            $orgstmt2    = " AND b.organisation=$orgns";
            $orgstmt3    = " AND b.org_id=$orgns";
            $orgstmt4    = " AND a.orgnsn=$orgns";
            $orgstmt5    = " AND a.orgnsn_name=$orgns";
            $orgstmt6    = " AND a.organisation=$orgns";
            $orgstmt7    = " AND c.organisation=$orgns";
            $orgstmt8    = " AND b.to_org_id=$orgns";
            $orgstmt9    = " AND a.orgn=$orgns";

            $orgstmt66    = " AND b.org_id='$orgns'";
            $orgstmt99    = " AND a.org_id='$orgns'";
            $orgstmt88    = " AND b.organ_id='$orgns'";
            $orgstmt55    = " AND a.orgId='$orgns'";
            $orgstmt77    = " AND a.organization_name='$orgns'";
            $orgstmt87    = " AND a.organization_name='$orgns'";
            $orgstmt75    = " AND a.organization_name='$orgns'";
            $orgstmt99V   = " AND x.orgId= '$orgns'";
            $orgstmt77T   = " AND b.organ_id= '$orgns'";
            $orgstmt1E    = " AND orgn=$orgns";
            $orgstmt6E    = "AND d.organisation=$orgns";
            $orgstmt2E    = "AND c.organisation=$orgns";
            $orgstmt3E    = "AND orgnsn=$orgns";
            $orgstmt4E    = "AND b.org_id=$orgns";
            $orgstmt5E    = "AND f.orgnsn_name=$orgns";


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
    		(SELECT 1 AS usertype, 90 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_supplier` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='1' $orgstmt99)

			UNION ALL
			SELECT 1 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') $orgstmt66

			UNION ALL
			SELECT 1 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') $orgstmt66

            UNION ALL
            (SELECT 1 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' $orgstmt30)

            UNION ALL
            (SELECT 1 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' $orgstmt30)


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

            UNION ALL 
			(SELECT 2 AS usertype, 40 AS type, a.id, a.suplr_id AS userid, d.vendor_name AS username, d.tin_no AS tin_no, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_vendor` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='2' $orgstmt99)

			UNION ALL
			SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') $orgstmt66

			UNION ALL
			SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') $orgstmt66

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

			-- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 $idstmt3  AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1) ) )

			UNION ALL
			SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status='1' $orgstmt1 AND c.dc_typ='2' AND FIND_IN_SET(c.inv_typ , '$Empsubtypes')

			-- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 $idstmt3 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1 ))
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit'
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit'
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt66  AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2')

			UNION ALL
			SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='FNF' AND a.trnsc_type='Credit'
			
			UNION ALL
			SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt66  AND a.trnscto='FNF' AND a.trnsc_type='Debit'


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
			SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id='11'
				
			UNION ALL
			SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id='11'
				
			UNION ALL
			SELECT 11 AS usertype, 35 AS type, a.id, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, a.request_no AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status='1' AND d.cust_status='1' $orgstmt77 AND a.party_name='11'

			UNION ALL
			SELECT 11 AS usertype, 45 AS type, f.`id`, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, f.pnlty_rqst_no AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '11' LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status='1' AND d.cust_status='1' $orgstmt87

			UNION ALL
			SELECT 11 AS usertype, 7 AS type, a.id, a.seltypname, d.companynm AS username, d.gstin AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id=a.seltypname WHERE a.status='1' AND d.cust_status='1' $orgstmt4 AND a.opnbalfor=11 AND a.opnbal_date>='$fdts'
			-- End of Manufacture Debtors Report

			UNION ALL
			SELECT 12 AS usertype, 1 AS type, a.id, a.client_id AS userid, d.companynm AS username, d.gstin AS gstin, a.EI_inv_no AS invoice_no, NULL AS cr, a.tot_EI_amnt AS dr, a.EI_invoice_date AS createddate FROM prj_billprint_ei a LEFT JOIN fin_customers d ON d.id = a.client_id WHERE a.approve_status = '7' $orgstmt99
            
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
			SELECT 12 AS usertype, 6 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' $orgstmt66 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id = '12'
			
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' $orgstmt66  AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id = '12'
				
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

        $lineData1 = array("Period : ", $fmdate, " TO ", $todate, "", "", "Organisation : ", $orgnname);
        $lineData2 = array("S/N", "Name", "Status", "Head", "GSTIN", "PAN", "Bill State/Other", "Opening Balance", "Total Debit", "Total Credit", "Closing Balance");
        //$filename = "epf_pbl_".time().".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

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
                $panNumber    = 'Not Available';
                $panAttach    = '';
                $status_text  = '';
                $state_name   = '';
                
                if ($usrtyp == 1) {
                
                    $utype = $usrtyp;
                    $hdname = "Supplier";
                
                    $custqry = mysqli_query($con, "SELECT x.supplier_name, x.supplier_pan, IFNULL(y.sname,'NA') AS state_name, x.sup_status FROM prj_supplier x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                
                    if ($custrec = mysqli_fetch_assoc($custqry)) {
                
                        $display_text = trim(ucwords(strtolower($custrec['supplier_name'])));
                        $panNumber    = !empty(trim($custrec['supplier_pan'])) ? strtoupper(trim($custrec['supplier_pan'])) : 'Not Available';
                        $state_name   = ucwords(strtolower($custrec['state_name']));
                        $status_text  = ($custrec['sup_status'] == 1) ? "" : "Inactive / Not Verified";
                    }
                
                } elseif ($usrtyp == 2) {
                
                    $utype = $usrtyp;
                    $hdname = "Vendor";
                
                    $custqry = mysqli_query($con, "SELECT x.vendor_name, x.vendor_pan, IFNULL(y.sname,'NA') AS state_name, x.vendor_status FROM prj_vendor x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                
                    if ($custrec = mysqli_fetch_assoc($custqry)) {
                
                        $display_text = trim(ucwords(strtolower($custrec['vendor_name'])));
                        $panNumber    = !empty(trim($custrec['vendor_pan'])) ? strtoupper(trim($custrec['vendor_pan'])) : 'Not Available';
                        $state_name   = ucwords(strtolower($custrec['state_name']));
                        $status_text  = ($custrec['vendor_status'] == 1) ? "" : "Inactive / Not Verified";
                    }
                
                } elseif ($usrtyp == 3) {
                
                    $utype = $usrtyp;
                    $hdname = "Transporter";
                
                    $custqry = mysqli_query($con, "SELECT x.transport_name, x.pan, IFNULL(y.sname,'NA') AS state_name, x.tport_status FROM prj_transport x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                
                    if ($custrec = mysqli_fetch_assoc($custqry)) {
                
                        $display_text = trim(ucwords(strtolower($custrec['transport_name'])));
                        $panNumber    = !empty(trim($custrec['pan'])) ? strtoupper(trim($custrec['pan'])) : 'Not Available';
                        $state_name   = ucwords(strtolower($custrec['state_name']));
                        $status_text  = ($custrec['tport_status'] == 1) ? "" : "Inactive / Not Verified";
                    }
                
                } elseif ($usrtyp == 4) {
                
                    $utype = 78;
                    $hdname = "Employee";
                
                    $data = getAllemployeedetailsRspDown($con, $usrid);
                
                    if (!empty($data)) {
                        $display_text = !empty(trim($data['name'])) ? trim($data['name']) : 'Not Found';
                        $status_text  = $data['status'];
                        $state_name   = $data['details'];
                    }
                
                    $panNumber = '';
                
                } elseif ($usrtyp == 11) {
                
                    $utype = $usrtyp;
                    $hdname = "Manufacture Debtor";
                
                    $custqry2 = mysqli_query($con, "SELECT x.companynm, x.pan, x.tan, x.pan_or_tan_prefer, IFNULL(y.sname,'NA') AS state_name, x.status    FROM fin_customers x    LEFT JOIN prj_state y ON x.bilstate = y.id    WHERE x.id='$usrid'    LIMIT 1") or die(mysqli_error($con));
                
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
                
                } elseif ($usrtyp == 12) {
                
                    $utype = $usrtyp;
                    $hdname = "EPC Debtor";
                
                    $custqry2 = mysqli_query($con, "SELECT x.companynm, x.pan, x.tan, x.pan_or_tan_prefer, IFNULL(y.sname,'NA') AS state_name, x.status FROM fin_customers x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                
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
                if ($orgns == 1000) {
                    $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
                } else {
                    $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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

                    if ($ledg['type'] == 5) {
                        if ($ledg['dr'] != NULL) {
                            $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                            if ($dbcnt > 1) {
                                $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
                            }
                        } else if ($ledg['cr'] != NULL) {
                            $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                            if ($cdcnt > 1) {
                                $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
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
                $lineData3 = array($sl, $display_text, $status_text, $hdname, $gstin, $panNumber, $state_name, $opening_balamnt, $tot_db, $tot_cr, $closing_balance);
                fputcsv($file, $lineData3);
            }
        }
        if ($credcnt > 0) {
            $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
            $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
            $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
            $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
            $lineData4 = array("", "", "", "", "TOTAL", $all_obamnt, $all_dramnt, $all_cramnt, $all_cbamnt);
            fputcsv($file, $lineData4);
        }
        //exit();
        //=========common report==========
    } else if ($_POST['action'] == "supplist4ledgr") {
        $orgns = $_REQUEST['organisation_id'];
        $custid = $_REQUEST['c_id'];
        $fmdate = $_REQUEST['frm_date'];
        $fdts = date("Y-m-d", strtotime($fmdate));
        $todate = $_REQUEST['t_date'];
        $tdts = date("Y-m-d", strtotime($todate));
        $filename = "supp_fin_rep_" . time() . ".csv";

        if (isset($custid) && $custid != "") {
            $idstmt = "AND a.suplr_id=$custid";
            $idstmt2 = "AND b.user_id=$custid";
            $idstmt3 = "AND a.expense_reasons_subgroup=$custid";
            $idstmt4 = "AND c.nm=$custid";
            $idstmt5 = "AND b.suplrnm=$custid";
            $idstmt6 = "AND b.particlr=$custid";
            $idstmt7 = "AND a.seltypname=$custid";
            $idstmt66 = " AND b.payment_creditor = '$custid' ";
            $idstmt99 = " AND a.suplr_id = '$custid' ";
            $idstmt88 = " AND c.invoice_name = '$custid' ";
            $idstmt55 = " AND a.paymentLedgerTo_no = '$custid' ";
            $idstmt77 = " AND a.penalty_hldr_name = '$custid' ";
            $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
            $idstmt33 = " AND b.chqclient = '$custid' ";
        } else {
            $idstmt = "";
            $idstmt2 = "";
            $idstmt3 = "";
            $idstmt4 = "";
            $idstmt5 = "";
            $idstmt6 = "";
            $idstmt7 = "";
            $idstmt66 = "";
            $idstmt99 = "";
            $idstmt88 = "";
            $idstmt55 = "";
            $idstmt77 = "";
            $idstmt87 = "";
            $idstmt33 = "";
        }
        if ($orgns == 1000) {
            $orgnname = "All";
            $orgstmt = "";
            $orgstmt1 = "";
            $orgstmt2 = "";
            $orgstmt3 = "";
            $orgstmt4 = "";
            $orgstmt5 = "";

            $orgstmt66 = "";
            $orgstmt99 = "";
            $orgstmt88 = "";
            $orgstmt55 = "";
            $orgstmt77 = "";
            $orgstmt87 = "";
        } else {
            $orgstmt = "AND a.org=$orgns";
            $orgstmt1 = "AND a.org_id=$orgns";
            $orgstmt2 = "AND b.organisation=$orgns";
            $orgstmt3 = "AND b.org_id=$orgns";
            $orgstmt4 = "AND a.orgnsn=$orgns";
            $orgstmt5 = "AND a.orgnsn_name=$orgns";

            $orgstmt66 = " AND b.org_id= '$orgns'";
            $orgstmt99 = " AND a.org_id= '$orgns'";
            $orgstmt88 = " AND b.organ_id= '$orgns'";
            $orgstmt55 = " AND a.orgId= '$orgns'";
            $orgstmt77 = "AND a.organization_name= '$orgns'";
            $orgstmt87 = "AND a.organization_name= '$orgns'";

            $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
        }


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
            WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Credit' $idstmt5)
        
            UNION ALL
        
            (SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
                NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
            FROM fin_payment_entry a 
            INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
            LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
            WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Debit' $idstmt5)
        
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

            -- Newlyadded belows all

            UNION ALL	
    		(SELECT 1 AS usertype, 90 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_supplier` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='1' $idstmt99 $orgstmt99)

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
        ksort($finreport);

        $lineData1 = array("Period : ", $fmdate, " TO ", $todate, "", "", "Organisation : ", $orgnname);
        $lineData2 = array("S/N", "Name", "Status", "Head", "GSTIN", "PAN", "Bill State/Other", "Opening Balance", "Total Debit", "Total Credit", "Closing Balance");
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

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
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
            } else {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
                        $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
                        }
                    } else if ($ledg['cr'] != NULL) {
                        $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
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

            $display_text = $username;
            // 09-04-2025 #change Sreedhar
            $custqry = mysqli_query($con, "SELECT x.supplier_name, x.supplier_pan, IFNULL(y.sname, 'NA') AS state_name, x.sup_status FROM prj_supplier x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
            if ($custrec = mysqli_fetch_assoc($custqry)) {
                $display_text = ucwords(strtolower($custrec['supplier_name']));
                $panNumber = !empty($custrec['supplier_pan']) ? strtoupper($custrec['supplier_pan']) : 'Not Available';
                $state_name = ucwords(strtolower($custrec['state_name']));
                $status_text = ($custrec['sup_status'] == 1) ? "" : "Inactive / Not Verified";
            }


            $lineData3 = array($sl, $display_text, $status_text, $hdname, $gstin, $panNumber, $state_name, $opening_balamnt, $tot_db, $tot_cr, $closing_balance);
            fputcsv($file, $lineData3);
        }
        if ($credcnt > 0) {
            $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
            $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
            $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
            $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
            $lineData4 = array("", "", "", "", "", "TOTAL", "", $all_obamnt, $all_dramnt, $all_cramnt, $all_cbamnt);
            fputcsv($file, $lineData4);
        }
        //=========supplier report==========
    } else if ($_POST['action'] == "vendlist4ledgr") {
        $orgns = $_REQUEST['organisation_id'];
        $fmdate = $_REQUEST['frm_date'];
        $fdts = date("Y-m-d", strtotime($fmdate));
        $todate = $_REQUEST['t_date'];
        $tdts = date("Y-m-d", strtotime($todate));
        $custid = $_REQUEST['c_id'];
        $filename = "vend_fin_rep_" . time() . ".csv";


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
            $idstmt75 = " AND a.penalty_hldr_name = '$custid' ";
            $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
            $idstmt66 = " AND b.payment_creditor = '$custid' ";
            $idstmt44 = " AND a.suplr_id = '$custid' ";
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
            $idstmt75 = "";
            $idstmt87 = "";
            $idstmt66 = "";
            $idstmt44 = "";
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
        $ledgrres = mysqli_query($con, "SELECT *
            FROM (
              (
                 SELECT 2 AS usertype,
                    1 AS type,
                    a.id,
                    a.vendornm AS userid,
                    c.vendor_name AS username,
                    c.tin_no AS gstin,
                    a.invno AS invoice_no,
                    SUM(b.totl) AS cr,
                    NULL AS dr,
                    a.userdt AS createddate
                 FROM fin_voucher a
                    RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
                    LEFT JOIN prj_vendor c ON c.id = a.vendornm
                 WHERE a.status = '1'
                    AND c.vendor_status = '1' $orgstmt $idstmt
                 GROUP BY a.id
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    2 AS type,
                    b.id,
                    b.user_id AS userid,
                    d.vendor_name AS username,
                    d.tin_no,
                    b.debit_note_no AS invoice_no,
                    NULL AS cr,
                    b.total_amt AS dr,
                    b.return_date AS createddate
                 FROM debit_notes b
                    RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
                    LEFT JOIN prj_vendor d ON d.id = b.user_id
                 WHERE b.user_type = 2
                    AND d.vendor_status = '1' $orgstmt3 $idstmt2
                    AND b.status = 1
                 GROUP BY c.debitnote_id
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    3 AS type,
                    b.id,
                    a.expense_reasons_subgroup AS userid,
                    c.vendor_name AS username,
                    c.tin_no,
                    b.ref_no AS invoice_no,
                    NULL AS cr,
                    a.amount AS dr,
                    a.exp_dt AS createddate
                 FROM exp_journal_expenditure a
                    LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
                    LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup
                 WHERE b.finl_aprvl = '1'
                    AND a.expense_reasons = '2'
                    AND c.vendor_status = '1' $orgstmt2 $idstmt3
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    4 AS type,
                    a.id,
                    a.vendornm AS userid,
                    c.vendor_name AS username,
                    c.tin_no,
                    a.invno AS invoice_no,
                    NULL AS cr,
                    a.trspamnt AS dr,
                    a.userdt AS createddate
                 FROM fin_voucher a
                    RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
                    LEFT JOIN fin_grouping_subtype d ON d.id = a.trs
                    LEFT JOIN prj_vendor c ON c.id = a.vendornm
                 WHERE a.status = '1'
                    AND c.vendor_status = '1' $orgstmt $idstmt
                    AND a.is_tds = 1
                 GROUP BY a.id
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    5 AS type,
                    a.id,
                    c.nm,
                    d.vendor_name,
                    d.tin_no,
                    a.adj_no AS invoice_no,
                    NULL AS cr,
                    c.dbt AS dr,
                    a.entry_date AS createddate
                 FROM adjustment_entry a
                    LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                    LEFT JOIN prj_vendor d ON c.nm = d.id
                 WHERE a.status = 1 $orgstmt1
                    AND c.dc_typ = 1
                    AND c.inv_typ = 2 $idstmt4
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    5 AS type,
                    a.id,
                    c.nm,
                    d.vendor_name,
                    d.tin_no,
                    a.adj_no AS invoice_no,
                    c.crdt AS cr,
                    NULL AS dr,
                    a.entry_date AS createddate
                 FROM adjustment_entry a
                    LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                    LEFT JOIN prj_vendor d ON c.nm = d.id
                 WHERE a.status = 1 $orgstmt1
                    AND c.dc_typ = 2
                    AND c.inv_typ = 2 $idstmt4
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    6 AS type,
                    a.id,
                    b.vndrnm AS userid,
                    d.vendor_name AS username,
                    d.tin_no,
                    a.pmt_no AS invoice_no,
                    c.transac_amt AS cr,
                    NULL AS dr,
                    c.transac_dt AS createddate
                 FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_vendor d ON d.id = b.vndrnm
                 WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt5
                    AND a.trnsc_type = 'Credit'
                    AND d.vendor_status = '1'
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    6 AS type,
                    a.id,
                    b.vndrnm AS userid,
                    d.vendor_name AS username,
                    d.tin_no,
                    a.pmt_no AS invoice_no,
                    NULL AS cr,
                    c.transac_amt AS dr,
                    c.transac_dt AS createddate
                 FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_vendor d ON d.id = b.vndrnm
                 WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt5
                    AND a.trnsc_type = 'Debit'
                    AND d.vendor_status = '1'
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    6 AS type,
                    a.id,
                    b.particlr AS userid,
                    d.vendor_name AS username,
                    d.tin_no,
                    a.pmt_no AS invoice_no,
                    c.transac_amt AS cr,
                    NULL AS dr,
                    c.transac_dt AS createddate
                 FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_vendor d ON d.id = b.particlr
                 WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt6
                    AND a.trnscto = 'Others'
                    AND a.trnsc_type = 'Credit'
                    AND b.othrhd = 2
                    AND d.vendor_status = '1'
              )
              UNION ALL
              (
                 SELECT 2 AS usertype,
                    6 AS type,
                    a.id,
                    b.particlr AS userid,
                    d.vendor_name AS username,
                    d.tin_no,
                    a.pmt_no AS invoice_no,
                    NULL AS cr,
                    c.transac_amt AS dr,
                    c.transac_dt AS createddate
                 FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_vendor d ON d.id = b.particlr
                 WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt6
                    AND a.trnscto = 'Others'
                    AND a.trnsc_type = 'Debit'
                    AND b.othrhd = 2
                    AND d.vendor_status = '1'
              )

              UNION ALL (SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') $orgstmt66 $idstmt66)

              UNION ALL (SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') $orgstmt66 $idstmt66)

              UNION ALL (SELECT 2 AS usertype, 40 AS type, a.id, a.suplr_id AS userid, d.vendor_name AS username, d.tin_no AS tin_no, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_vendor` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='2' $idstmt44 $orgstmt44)
        
              UNION ALL (SELECT 2 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.vendor_name AS username, d.tin_no, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='2' $orgstmt88 $idstmt88 )

              UNION ALL (SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.vendor_name AS username,d.tin_no,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_vendor d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') $orgstmt99 $idstmt99 )
              
              UNION ALL
    	      (SELECT 2 AS usertype, 75 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_vendor d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='2' AND a.status='1' $orgstmt75 $idstmt75 )

		      UNION ALL
		      (SELECT 2 AS usertype, 87 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' INNER JOIN prj_vendor d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87 $idstmt87 )

              UNION ALL
              (
                 SELECT 2 AS usertype,
                    7 AS type,
                    a.id,
                    a.seltypname AS userid,
                    d.vendor_name AS username,
                    d.tin_no,
                    'Opening Balance' AS invoice_no,
                    CASE
                       WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt)
                       ELSE NULL
                    END AS cr,
                    CASE
                       WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt)
                       ELSE NULL
                    END AS dr,
                    opnbal_date AS createddate
                 FROM fin_opening_balance a
                    LEFT JOIN prj_vendor d ON d.id = a.seltypname
                 WHERE a.status = '1' $orgstmt4 $idstmt7
                    AND a.opnbalfor = 2
                    AND a.opnbal_date >= '$fdts'
                    AND d.vendor_status = '1'
              )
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
        ksort($finreport);
        //==========details===============

        $lineData1 = array("Period : ", $fmdate, " TO ", $todate, "", "", "Organisation : ", $orgnname);
        $lineData2 = array("S/N", "Name", "Status", "Head", "GSTIN", "PAN", "Bill State/Other", "Opening Balance", "Total Debit", "Total Credit", "Closing Balance");
        //$filename = "epf_pbl_".time().".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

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
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
            } else {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
                        $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
                        }
                    } else if ($ledg['cr'] != NULL) {
                        $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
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

            // 09-04-2025 #Change Sreedhar
            $custqry = mysqli_query($con, "SELECT x.vendor_name, x.vendor_pan, IFNULL(y.sname, 'NA') AS state_name, x.vendor_status FROM prj_vendor x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
            if ($custrec = mysqli_fetch_assoc($custqry)) {
                $display_text = ucwords(strtolower($custrec['vendor_name']));
                $panNumber = !empty($custrec['vendor_pan']) ? strtoupper($custrec['vendor_pan']) : 'Not Available';
                $state_name = ucwords(strtolower($custrec['state_name']));
                $status_text = ($custrec['vendor_status'] == 1) ? "" : "Inactive / Not Verified";
            }


            $lineData3 = array($sl, $display_text, $status_text, $hdname, $gstin, $panNumber, $state_name, $opening_balamnt, $tot_db, $tot_cr, $closing_balance);
            fputcsv($file, $lineData3);
        }
        if ($credcnt > 0) {
            $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
            $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
            $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
            $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');

            $lineData4 = array("", "", "", "", "", "", "TOTAL", $all_obamnt, $all_dramnt, $all_cramnt, $all_cbamnt);
            fputcsv($file, $lineData4);
        }
        //exit();
        //=========vendor report==========
    } else if ($_POST['action'] == "translist4ledger") {
        $orgns = $_REQUEST['organisation_id'];
        $custid = $_REQUEST['c_id'];
        $fmdate = $_REQUEST['frm_date'];
        $fdts = date("Y-m-d", strtotime($fmdate));
        $todate = $_REQUEST['t_date'];
        $tdts = date("Y-m-d", strtotime($todate));
        $filename = "trns_fin_rep_" . time() . ".csv";

        if (isset($custid) && $custid != "") {
            $idstmt = "AND a.transporter=$custid";
            $idstmt2 = "AND b.user_id=$custid";
            $idstmt3 = "AND a.expense_reasons_subgroup=$custid";
            $idstmt4 = "AND c.nm=$custid";
            $idstmt5 = "AND b.trnsprtrnm=$custid";
            $idstmt6 = "AND b.particlr=$custid";
            $idstmt7 = "AND a.seltypname=$custid";
            $idstmt66 = " AND b.payment_creditor = '$custid' ";
            $idstmt77 = " AND c.invoice_name = '$custid' ";
            $idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
            $idstmt75 = " AND a.penalty_hldr_name = '$custid' ";
            $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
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
            $idstmt99 = "";
            $idstmt75 = "";
            $idstmt87 = "";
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
            $orgstmt99 = "";
            $orgstmt77 = "";
            $orgstmt66 = "";
            $orgstmt99 = "";
            $orgstmt87 = "";
            $orgstmt75 = "";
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
            $orgstmt66 = " AND b.org_id=$orgns";
            $orgstmt77 = " AND b.organ_id= '$orgns'";
            $orgstmt99 = " AND x.orgId= '$orgns'";
            $orgstmt77 = " AND b.organ_id= '$orgns'";
            $orgstmt99 = " AND x.orgId= '$orgns'";
            $orgstmt87 = " AND a.organization_name= '$orgns'";
            $orgstmt75 = " AND a.organization_name= '$orgns'";
            $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
        }


        //==========details===============
        $ledgrres = mysqli_query($con, "SELECT *
                    FROM (
                    SELECT 3 AS usertype, 1 AS type, a.id, a.transporter AS userid, c.transport_name AS username, c.gstin,
                            a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate
                    FROM transport_entry a
                    RIGHT JOIN transport_details b ON a.id = b.trans_inv_id
                    LEFT JOIN prj_transport c ON c.id = a.transporter
                    WHERE a.status = '1' AND c.tport_status = '1' $orgstmt $idstmt
                    GROUP BY a.id

                    UNION ALL
                    SELECT 3 AS usertype, 2 AS type, b.id, b.user_id, d.transport_name AS username, d.gstin,
                            b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate
                    FROM debit_notes b
                    RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
                    LEFT JOIN prj_transport d ON d.id = b.user_id
                    WHERE b.user_type = 3 AND d.tport_status = '1' $orgstmt3 $idstmt2 AND b.status = 1
                    GROUP BY b.user_id

                    UNION ALL

                    SELECT 3 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.transport_name AS username, d.gstin,
                            b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate
                    FROM exp_journal_expenditure a
                    LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
                    LEFT JOIN prj_transport d ON d.id = a.expense_reasons_subgroup
                    WHERE d.tport_status = '1' AND b.finl_aprvl = '1' AND a.expense_reasons = 3 $orgstmt2 $idstmt3

                    UNION ALL

                    SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin,
                            a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate
                    FROM adjustment_entry a
                    LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                    LEFT JOIN prj_transport d ON c.nm = d.id
                    WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 1 AND c.inv_typ = 3 $idstmt4

                    UNION ALL

                    SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin,
                            a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate
                    FROM adjustment_entry a
                    LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                    LEFT JOIN prj_transport d ON c.nm = d.id
                    WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 2 AND c.inv_typ = 3 $idstmt4

                    UNION ALL

                    SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin,
                            a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                    FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
                    WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Credit'

                    UNION ALL

                    SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin,
                            a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                    FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
                    WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Debit'

                    UNION ALL

                    SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin,
                            a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                    FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_transport d ON d.id = b.particlr
                    WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6
                            AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 3

                    UNION ALL

                    SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin,
                            a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                    FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_transport d ON d.id = b.particlr
                    WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6
                            AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 3

                    UNION ALL
                    SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin,
                            a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                    FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_transport d ON d.id = b.payment_creditor
                    WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt66
                            AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3')

                    UNION ALL

                    SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin,
                            a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                    FROM fin_payment_entry a
                    INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                    INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                    LEFT JOIN prj_transport d ON d.id = b.payment_creditor
                    WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt66
                            AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3')

                    UNION ALL

                    SELECT 3 AS usertype, 70 AS type, a.id, c.invoice_name AS userid, d.transport_name AS username, d.gstin,
                            b.discount_req_no AS invoice_no, NULL AS cr, c.amount AS dr, a.created_on AS createddate
                    FROM fin_rxil_bankerupdate a
                    INNER JOIN fin_rxil_discounting b ON a.request_no = b.id
                    INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id
                    INNER JOIN prj_transport d ON d.id = c.invoice_name
                    WHERE a.status = '1' AND c.invoice_type = '3' $orgstmt77 $idstmt77

                    UNION ALL

                    SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.transport_name AS username, d.gstin, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_transport d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='3' AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99 $idstmt99 

                    UNION ALL
                    (SELECT 3 AS usertype, 75 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_transport d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='3' AND a.status='1' $orgstmt75 $idstmt75 )

                    
                    UNION ALL
                    (SELECT 3 AS usertype, 87 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' INNER JOIN prj_transport d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87 $idstmt87 )
                    
                    UNION ALL
                    SELECT 3 AS usertype, 7 AS type, a.id, a.seltypname, d.transport_name AS username, d.gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_transport d ON d.id = a.seltypname WHERE a.status = '1' AND d.tport_status = '1' $orgstmt4 $idstmt7 AND a.opnbalfor = 3 AND a.opnbal_date >= '$fdts'
                    ) results ORDER BY createddate ASC");

        $credcnt = mysqli_num_rows($ledgrres);


        $finreport = array();
        while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
            $usertype = $ledgrrec['usertype'];
            $username = ucwords(strtolower(trim($ledgrrec['username'])));
            if ($username != "") $finreport[$username][] = $ledgrrec;
        }

        ksort($finreport);

        $lineData1 = array("Period : ", $fmdate, " TO ", $todate, "", "", "Organisation : ", $orgnname);
        $lineData2 = array("S/N", "Name", "Status", "Head", "GSTIN", "PAN", "Bill State/Other", "Opening Balance", "Total Debit", "Total Credit", "Closing Balance");
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

        //=========transport report==========
        $sl = 0;
        $all_obamnt = 0;
        $all_dramnt = 0;
        $all_cramnt = 0;
        $all_cbamnt = 0;
        $hdname = "Transport";
        foreach ($finreport as $usrnm => $usrdtl) {
            $usrid = $usrdtl[0]['userid'];
            $sl++;
            $tot_cr = 0;
            $tot_db = 0;
            if ($orgns == 1000) {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'");
            } else {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
            }
            if ($opnbalamt == "") $opnbalamt = 0;
            $opening_balamnt = $opnbalamt;
            foreach ($usrdtl as $usrrec) {
                //echo"<br>usrdtl=".$usrrec['id'];

                //==========conditions============
                $ledg = $usrrec;
                $adjid = $ledg['id'];
                $gstin = $ledg['gstin'];
                //========for Adjustment entry========
                if ($ledg['type'] == 5) {
                    if ($ledg['dr'] != NULL) {
                        $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
                        }
                    } else if ($ledg['cr'] != NULL) {
                        $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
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

            $display_text = $username;
            $custqry = mysqli_query($con, "SELECT x.transport_name, x.pan, IFNULL(y.sname, 'NA') AS state_name, x.tport_status FROM prj_transport x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
            if ($custrec = mysqli_fetch_assoc($custqry)) {
                $display_text = ucwords(strtolower($custrec['transport_name']));
                $panNumber = !empty($custrec['pan']) ? strtoupper($custrec['pan']) : 'Not Available';
                $state_name = ucwords(strtolower($custrec['state_name']));
                $status_text = ($custrec['tport_status'] == 1) ? "" : "Inactive / Not Verified";
            }

            $lineData3 = array($sl, $display_text, $status_text, $hdname, $gstin, $panNumber, $state_name, $opening_balamnt, $tot_db, $tot_cr, $closing_balance);
            fputcsv($file, $lineData3);
        }
        if ($credcnt > 0) {
            $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
            $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
            $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
            $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
            $lineData4 = array("", "", "", "", "", "", "TOTAL", $all_obamnt, $all_dramnt, $all_cramnt, $all_cbamnt);
            fputcsv($file, $lineData4);
        }
        //=========transport report==========
    } else if ($_POST['action'] == "emplist4ledgr") {
        $orgns = $_REQUEST['organisation_id'];
        $custid = $_REQUEST['c_id'];
        $fmdate = $_REQUEST['frm_date'];
        $fdts = date("Y-m-d", strtotime($fmdate));
        $todate = $_REQUEST['t_date'];
        $tdts = date("Y-m-d", strtotime($todate));
        $filename = "emp_fin_rep_" . time() . ".csv";


        if (isset($custid) && $custid != "") {
            $idstmt = "AND a.employee_name=$custid";
            $idstmt2 = "AND a.expense_reasons_subgroup=$custid";
            $idstmt3 = "AND c.nm=$custid"; //2
            $idstmt4 = "AND b.expns_for=$custid"; //2
            $idstmt5 = "AND b.particlr=$custid"; //2
            $idstmt6 = "AND a.seltypname=$custid";
            $idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
            $idstmt66 = " AND b.payment_creditor = '$custid' ";
            $idstmt75 = " AND a.penalty_hldr_name = '$custid' ";
            $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
            $idstmt69 = " AND b.emp_id = '$custid' ";
        } else {
            $idstmt = "";
            $idstmt2 = "";
            $idstmt3 = "";
            $idstmt4 = "";
            $idstmt5 = "";
            $idstmt6 = "";
            $idstmt7 = "";
            $idstmt99 = "";
            $idstmt66 = "";
            $idstmt75 = "";
            $idstmt87 = "";
            $idstmt69 = "";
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
            $orgstmt99 = "";
            $orgstmt66 = "";
            $orgstmt75 = "";
            $orgstmt87 = "";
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
            $orgstmt99 = " AND x.orgId= '$orgns'";
            $orgstmt66 = "AND b.org_id=$orgns";
            $orgstmt75 = " AND a.organization_name= '$orgns'";
            $orgstmt87 = " AND a.organization_name= '$orgns'";
            $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
        }




        $ledgrres = mysqli_query($con, "SELECT * FROM (
                (SELECT 4 AS usertype, 1 AS type, a.id, a.employee_name AS userid, d.fullname AS username, NULL AS gstin, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate  FROM exp_journal_entry a  RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id LEFT JOIN mstr_emp d ON d.id=a.employee_name  WHERE a.finl_aprvl='1' $orgstmt6 $idstmt)
                
                UNION ALL
                (SELECT 4 AS usertype, 2 AS type, b.id, a.expense_reasons_subgroup, d.fullname AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN mstr_emp d ON d.id=a.expense_reasons_subgroup WHERE  b.finl_aprvl='1' AND FIND_IN_SET(a.expense_reasons , '$Empsubtypes') $orgstmt2 $idstmt2)

                UNION ALL (SELECT 4 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.fullname AS username,NULL AS gstin,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN mstr_emp d ON (x.paymentLedgerTo_no= d.id) WHERE FIND_IN_SET(x.paymentLdrHdId , '$Empsubtypes') AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99 $idstmt99 )
                
                UNION ALL (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 $idstmt3  AND FIND_IN_SET(c.inv_typ , '$Empsubtypes') )

                -- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 $idstmt3  AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1) ) )

                UNION ALL
                (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 $idstmt3 AND FIND_IN_SET(c.inv_typ , '$Empsubtypes'))

                -- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 $idstmt3 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1 ))
                
                UNION ALL
                (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 $idstmt4 AND a.trnscto='Expense' AND a.trnsc_type='Credit')
                
                UNION ALL
                (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 $idstmt4 AND a.trnscto='Expense' AND a.trnsc_type='Debit')
                
                UNION ALL
                (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 $idstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2'))
                
                UNION ALL
                (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5  $idstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2'))
                
                UNION ALL
                (SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt66 $idstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2') )
                
                UNION ALL
                (SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt66  $idstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2'))
                
                UNION ALL
                (SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt66 $idstmt69 AND a.trnscto='FNF' AND a.trnsc_type='Credit')
                
                UNION ALL
                (SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt66 $idstmt69 AND a.trnscto='FNF' AND a.trnsc_type='Debit')
                
                
                UNION ALL
                (SELECT 4 AS usertype, 75 AS type, a.id, a.penalty_hldr_name, d.fullname AS username,  NULL AS gstin, a.id AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr,  DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM prj_penalty_dtls a  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE a.status='1' $orgstmt75 $idstmt75  AND a.penalty_for='employee')

                UNION ALL
                (SELECT 4 AS usertype, 87 AS type, f.id, a.penalty_hldr_name, d.fullname AS username,  NULL AS gstin, f.id AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr,  DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate  FROM prj_waveoff f  INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE f.status='1' $orgstmt87 $idstmt87  AND a.penalty_for='employee')

                UNION ALL
                (SELECT 4 AS usertype, 7 AS type, a.id, a.seltypname, d.fullname AS username, NULL AS gstin, 'Opening Balance' AS invoice_no,
                CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
                CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
                a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN mstr_emp d ON d.id=a.seltypname WHERE a.status='1' $orgstmt4 AND FIND_IN_SET(a.opnbalfor, '$Empsubtypes') AND a.opnbal_date>='$fdts' $idstmt6)
            ) results
        ORDER BY createddate ASC");

        $credcnt = mysqli_num_rows($ledgrres);
        $finreport = array();

        while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
            $usertype = $ledgrrec['usertype'];
            // $username = ucwords(strtolower(trim($ledgrrec['username'])));
            $username = ucwords(strtolower(trim($ledgrrec['userid'])));
            if ($username != "") $finreport[$username][] = $ledgrrec;
        }

        //echo"<br><pre>";print_r($finreport);echo"</pre>";
        ksort($finreport);
        //==========details===============

        $lineData1 = array("Period : ", $fmdate, " TO ", $todate, "", "", "Organisation : ", $orgnname);
        $lineData2 = array("S/N", "Name", "Status", "Head", "PAN", "Other Details", "Opening Balance", "Total Debit", "Total Credit", "Closing Balance");
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

        //=========employee report==========
        $sl = 0;
        $all_obamnt = 0;
        $all_dramnt = 0;
        $all_cramnt = 0;
        $all_cbamnt = 0;
        $hdname = "Employee";
        foreach ($finreport as $usrnm => $usrdtl) {
            $usrid = $usrdtl[0]['userid'];
            $sl++;
            $tot_cr = 0;
            $tot_db = 0;
            if ($orgns == 1000) {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'");
            } else {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
                        $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
                        }
                    } else if ($ledg['cr'] != NULL) {
                        $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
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

            // 08-04-2025 for detials view of the name #sree
            $data = getAllemployeedetailsRspDown($con, $usrid);
            if (!empty($data)) {
                $display_text = $data['name'];
                $status_text  = $data['status'];
                $state_name   = $data['details'];
            }
            $panNumber = '';

            $lineData3 = array($sl, $display_text, $status_text, $hdname, $panNumber, $state_name, $opening_balamnt, $tot_db, $tot_cr, $closing_balance);
            fputcsv($file, $lineData3);
        }

        if ($credcnt > 0) {
            $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
            $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
            $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
            $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
            $lineData4 = array("", "", "", "", "", "TOTAL", $all_obamnt, $all_dramnt, $all_cramnt, $all_cbamnt);
            fputcsv($file, $lineData4);
        }
        //=========employee report==========
    } else if ($_POST['action'] == "custlist4ledgr") {
        $orgns = $_REQUEST['organisation_id'];
        $custid = $_REQUEST['c_id'];
        $fmdate = $_REQUEST['frm_date'];
        $fdts = date("Y-m-d", strtotime($fmdate));
        $todate = $_REQUEST['t_date'];
        $tdts = date("Y-m-d", strtotime($todate));
        $filename = "mdeb_fin_rep_" . time() . ".csv";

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

        ksort($finreport);

        $lineData1 = array("Period : ", $fmdate, " TO ", $todate, "", "", "Organisation : ", $orgnname);
        $lineData2 = array("S/N", "Name", "Status", "Head", "GSTIN", "PAN", "Billing State", "Opening Balance", "Total Debit", "Total Credit", "Closing Balance");
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

        //=========manufacture debtor report==========
        $sl = 0;
        $all_obamnt = 0;
        $all_dramnt = 0;
        $all_cramnt = 0;
        $all_cbamnt = 0;
        $hdname = "Manufacture Debtor";
        foreach ($finreport as $usrnm => $usrdtl) {
            $usrid = $usrdtl[0]['userid'];
            $sl++;
            $tot_cr = 0;
            $tot_db = 0;
            if ($orgns == 1000) {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'");
            } else {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
                        $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
                        }
                    } else if ($ledg['cr'] != NULL) {
                        $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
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
            // 12-03-2026 #Change Sreedhar
            $custqry2 = mysqli_query($con, "SELECT x.pan, x.tan, x.pan_or_tan_prefer, IFNULL(y.sname,'NA') AS state_name, x.status FROM `fin_customers` x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
            if ($row2 = mysqli_fetch_assoc($custqry2)) {
                $panNumber = ($row2['pan_or_tan_prefer'] == '0') ? $row2['pan'] : $row2['tan'];
                if (empty($panNumber)) $panNumber = 'Not Available';
                $state_name = ucwords(strtolower($row2['state_name']));
                $status_text = ($row2['status'] == 1) ? "" : "Inactive / Not Verified";
            }

            $lineData3 = array($sl, $usrnm, $status_text, $hdname, $gstin, $panNumber, $state_name, $opening_balamnt, $tot_db, $tot_cr, $closing_balance);
            fputcsv($file, $lineData3);
        }
        if ($credcnt > 0) {
            $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
            $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
            $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
            $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
            $lineData4 = array("", "", "", "", "", "", "TOTAL", $all_obamnt, $all_dramnt, $all_cramnt, $all_cbamnt);
            fputcsv($file, $lineData4);
        }
        //exit();
        //=========manufacture debtor report==========
    } else if ($_POST['action'] == "genlist4ledgr") {
        $orgns = $_REQUEST['organisation_id'];
        $custid = $_REQUEST['c_id'];
        $fmdate = $_REQUEST['frm_date'];
        $fdts = date("Y-m-d", strtotime($fmdate));
        $todate = $_REQUEST['t_date'];
        $tdts = date("Y-m-d", strtotime($todate));
        $filename = "genldgr_fin_rep_" . time() . ".csv";

        if (isset($custid) && $custid != "") {
            $idstmt = "AND a.expense_reasons=$custid";
            $idstmt2 = "AND inv_typ=$custid"; //2
            $idstmt3 = "AND b.othrhd=$custid"; //2
            $idstmt4 = "AND a.opnbalfor=$custid";
            $idstmt5 = "AND a.epf_employee=$custid";
            $idstmt6 = "AND a.esi_employee=$custid";
            $idstmt7 = "AND a.esi_employer=$custid";
            $idstmt66 = "AND b.payment_creditor=$custid";
        } else {
            $idstmt = "";
            $idstmt2 = "";
            $idstmt3 = "";
            $idstmt4 = "";
            $idstmt5 = "";
            $idstmt6 = "";
            $idstmt7 = "";
            $idstmt66 = "";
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
            $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
        }

        //==========details===============
        $ledgrres = mysqli_query($con, "SELECT * FROM (
			(SELECT 15 AS usertype, 3 AS type, b.id, a.expense_reasons AS userid, d.subtypenm AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN fin_grouping_subtype d ON d.id=a.expense_reasons WHERE b.finl_aprvl='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt2 $idstmt)									    	
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 5 AS type, a.id, b.inv_typ AS userid, d.subtypenm AS username, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN fin_grouping_subtype d ON d.id=b.inv_typ WHERE a.status=1 AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE dc_typ=1 $idstmt2))
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 5 AS type, a.id, b.inv_typ AS userid, d.subtypenm AS username, NULL AS gstin, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN fin_grouping_subtype d ON d.id=b.inv_typ WHERE a.status=1 AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE dc_typ=2 $idstmt2))
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.othrhd AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.othrhd WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' $idstmt3)
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.othrhd AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.othrhd WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' $idstmt3)

            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.head_id AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.head_id WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' $idstmt66)
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.head_id AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.head_id WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' $idstmt66)

	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 7 AS type, a.id, a.opnbalfor AS userid, d.subtypenm AS username, NULL AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_grouping_subtype d ON d.id=a.opnbalfor WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt4 $idstmt4 AND a.opnbal_date>='$fdts')
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 10 AS type, a.id, a.epf_employee AS userid, d.subtypenm AS username, NULL AS gstin, 'epf employee' AS invoice_no, NULL AS cr, b.epf AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.epf_employee WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.epf>0 $idstmt5)
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 11 AS type, a.id, a.esi_employee AS userid, d.subtypenm AS username, NULL AS gstin, 'esi employee' AS invoice_no, NULL AS cr, b.esi_emye AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.esi_employee WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.esi_emye>0 $idstmt6)
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 12 AS type, a.id, a.esi_employer AS userid, d.subtypenm AS username, NULL AS gstin, 'esi employer' AS invoice_no, NULL AS cr, b.esi_empr AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.esi_employer WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.esi_empr>0 $idstmt7)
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
        ksort($finreport);

        //==========details===============

        $lineData1 = array("Period : ", $fmdate, " TO ", $todate, "", "Organisation : ", $orgnname);
        $lineData2 = array("S/N", "Name", "Head", "Opening Balance", "Total Debit", "Total Credit", "Closing Balance");
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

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
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "opnbalfor=$usrid AND opnbal_date<'$fdts'");
            } else {
                $opnbalamt = shownamefromidAlt($con, "opnbalamt", "fin_opening_balance", "opnbalfor=$usrid AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
                        $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usrid");
                        }
                    } else if ($ledg['cr'] != NULL) {
                        $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usrid");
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
            $lineData3 = array($sl, $usrnm, $hdname, $opening_balamnt, $tot_db, $tot_cr, $closing_balance);
            fputcsv($file, $lineData3);
        }
        if ($credcnt > 0) {
            $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
            $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
            $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
            $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
            $lineData4 = array("", "", "TOTAL", $all_obamnt, $all_dramnt, $all_cramnt, $all_cbamnt);
            fputcsv($file, $lineData4);
        }
        //exit();
        //=========general ledger report==========
    } else if ($_POST['action'] == "dlepfpayable") {
        $from_date = $_POST['fdts'];
        $to_date = $_POST['tdts'];
        $filename = "epf_pbl_" . time() . ".pdf";

        $uniqueidres = getRecordsfromDatabase($con, "fyear,fmonth,hamd_req_id", "hr_attendance_appr_details", "m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'", "", "");
        $salprocescnt = $uniqueidres->num_rows;
        $epfpay_array = array();
        if ($salprocescnt > 0) {
             while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                            $hamd_req_id = $salpcsdtl['hamd_req_id'];
                            $fyear = (int)$salpcsdtl['fyear'];
                            $fmonth = (int)$salpcsdtl['fmonth'];
                            $tot_days = (int)cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                        
                            $created_on = "$fyear-$fmonth-$tot_days";
                        
                            //=========================
                            // Employee EPF
                            //=========================
                        
                            $temparry = array();
                            $temparry['created_on'] = $created_on;
                        
                            $epf_rate = shownamefromidAlt($con,
                                "value",
                                "hr_mstr_statutory_copy",
                                "segment='EPF EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1"
                            );
                        
                            $epf_rate = (float)preg_replace('/[^0-9.\-]/', '', (string)$epf_rate);
                        
                            $tot_emp_epf = 0;
                        
                            $temparry['type'] = 1;
                            $temparry['particulars'] = "Employee EPF @ ".$epf_rate."%";
                        
                            $gstres = getRecordsfromDatabase($con,
                                "a.mstr_id,a.emp_name,a.pd AS working_days,a.created_on,b.basic,b.total_ctc,b.gross",
                                "hr_attendance_monthly_details a
                                LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id
                                LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id",
                                "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'",
                                "",
                                ""
                            );
                        
                            while($gstdtl = $gstres->fetch_assoc()){
                        
                                $working_days = (float)$gstdtl['working_days'];
                                $basic = (float)preg_replace('/[^0-9.\-]/', '', (string)$gstdtl['basic']);
                        
                                $epf_actual = ($basic * $epf_rate) / 100;
                        
                                $epf_payable = 0;
                                if($tot_days>0){
                                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                                }
                        
                                $tot_emp_epf += $epf_payable;
                            }
                        
                            $temparry['tot_emp_epf'] = number_format($tot_emp_epf,2,'.','');
                            $epfpay_array[$hamd_req_id][] = $temparry;
                        
                            unset($temparry);
                        
                            $gstres->data_seek(0);
                        
                            //=========================
                            // Employer EPF
                            //=========================
                        
                            $temparry = array();
                            $temparry['created_on'] = $created_on;
                        
                            $epf_rate = shownamefromidAlt($con,
                                "value",
                                "hr_mstr_statutory_copy",
                                "segment='EPF EMPLOYER EPF' AND status='1' ORDER BY id DESC LIMIT 1"
                            );
                        
                            $epf_rate = (float)preg_replace('/[^0-9.\-]/', '', (string)$epf_rate);
                        
                            $tot_emp_epf = 0;
                        
                            $temparry['type'] = 2;
                            $temparry['particulars'] = "Employer EPF @ ".$epf_rate."%";
                        
                            $gstres = getRecordsfromDatabase($con,
                                "a.mstr_id,a.emp_name,a.pd AS working_days,a.created_on,b.basic,b.total_ctc,b.gross",
                                "hr_attendance_monthly_details a
                                LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id
                                LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id",
                                "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'",
                                "",
                                ""
                            );
                        
                            while($gstdtl = $gstres->fetch_assoc()){
                        
                                $working_days = (float)$gstdtl['working_days'];
                                $basic = (float)preg_replace('/[^0-9.\-]/', '', (string)$gstdtl['basic']);
                        
                                $epf_actual = ($basic * $epf_rate) / 100;
                        
                                $epf_payable = 0;
                                if($tot_days>0){
                                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                                }
                        
                                $tot_emp_epf += $epf_payable;
                            }
                        
                            $temparry['tot_emp_epf'] = number_format($tot_emp_epf,2,'.','');
                            $epfpay_array[$hamd_req_id][] = $temparry;
                        
                            unset($temparry);
                        
                            $gstres->data_seek(0);
                        
                            //=========================
                            // Employer EPS
                            //=========================
                        
                            $temparry = array();
                            $temparry['created_on'] = $created_on;
                        
                            $epf_rate = shownamefromidAlt($con,
                                "value",
                                "hr_mstr_statutory_copy",
                                "segment='EPF EMPLOYER EPS' AND status='1' ORDER BY id DESC LIMIT 1"
                            );
                        
                            $epf_rate = (float)preg_replace('/[^0-9.\-]/', '', (string)$epf_rate);
                        
                            $tot_emp_epf = 0;
                        
                            $temparry['type'] = 3;
                            $temparry['particulars'] = "Employer EPS @ ".$epf_rate."%";
                        
                            $gstres = getRecordsfromDatabase($con,
                                "a.mstr_id,a.emp_name,a.pd AS working_days,a.created_on,b.basic,b.total_ctc,b.gross",
                                "hr_attendance_monthly_details a
                                LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id
                                LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id",
                                "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'",
                                "",
                                ""
                            );
                        
                            while($gstdtl = $gstres->fetch_assoc()){
                        
                                $working_days = (float)$gstdtl['working_days'];
                                $basic = (float)preg_replace('/[^0-9.\-]/', '', (string)$gstdtl['basic']);
                        
                                $epf_actual = ($basic * $epf_rate) / 100;
                        
                                $epf_payable = 0;
                                if($tot_days>0){
                                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                                }
                        
                                $tot_emp_epf += $epf_payable;
                            }
                        
                            $temparry['tot_emp_epf'] = number_format($tot_emp_epf,2,'.','');
                            $epfpay_array[$hamd_req_id][] = $temparry;
                        
                            unset($temparry);
                        }

            //========csv=======
            $lineData1 = array("", "", "", "EPF Payable", "", "", "");
            $lineData2 = array("S/N", "Date", "Ref. No.", "Particulars", "Dr.", "Cr.", "Balance");
            $filename = "epf_pbl_" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);
            //========csv=======

            $slno = 0;
            //echo"<pre>";print_r($epfpay_array);echo"</pre>";
            $epf_payable_bal = 0;
            foreach ($epfpay_array as $unique_id => $epfval) {
                foreach ($epfval as $epfrec) {
                    $type = $epfrec['type'];
                    $created_on = $epfrec['created_on'];
                    if ($slno == 0) $in_created_on = $created_on;
                    $created_on = date("d-m-Y", strtotime($created_on));
                    //$unique_id=$epfrec['unique_id'];
                    $particulars = $epfrec['particulars'];
                    $tot_emp_epf = $epfrec['tot_emp_epf'];
                    $epf_payable_bal += $tot_emp_epf;
                    $slno++;
                    $lineData3 = array($slno, $created_on, $unique_id, $particulars, "", $tot_emp_epf, $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }

            if (count($epfpay_array) > 0) {
                $epfsalres = getRecordsfromDatabase($con, "a.id, a.pmt_no, b.othrhd, b.paid_othr_amt, a.sec_apprv_date AS createddate, a.bankacc_id, d.bnkname", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_bank d ON a.bankacc_id=d.id", "a.pay_approval_stat='2' AND a.trnscto='Others' AND b.othrhd IN(21) AND a.sec_apprv_date>'$in_created_on'", "", "");
                while ($epfsalrec = $epfsalres->fetch_assoc()) {
                    $pmt_no = $epfsalrec['pmt_no'];
                    $othrhd = $epfsalrec['othrhd'];
                    $createddate = $epfsalrec['createddate'];
                    $createddate = date("d-m-Y", strtotime($createddate));
                    $bnkname = $epfsalrec['bnkname'];
                    $paid_othr_amt = $epfsalrec['paid_othr_amt'];
                    //$ref="EPF Payable";
                    //else if($othrhd==19)$ref="Employer EPF @ 3.67%";
                    //else if($othrhd==18)$ref="Employer EPS @ 8.33%";
                    $slno++;
                    $epf_payable_bal = $epf_payable_bal - $paid_othr_amt;

                    $lineData3 = array($slno, $createddate, $pmt_no, $bnkname, $paid_othr_amt, "", $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }
        } else {
            $lineData3 = array("", "", "No Record Found", "", "", "", "");
            fputcsv($file, $lineData3);
        }
    } else if ($_POST['action'] == "dlempepf") {
        $from_date = $_POST['fdts'];
        $to_date = $_POST['tdts'];

        $uniqueidres = getRecordsfromDatabase($con, "fyear,fmonth,hamd_req_id", "hr_attendance_appr_details", "m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'", "", "");
        $salprocescnt = $uniqueidres->num_rows;
        $epfpay_array = array();
        if ($salprocescnt > 0) {
            while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                $hamd_req_id = $salpcsdtl['hamd_req_id'];
                $fyear = $salpcsdtl['fyear'];
                $fmonth = $salpcsdtl['fmonth'];
                $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                $created_on = "$fyear-$fmonth-$tot_days";
                $temparry['created_on'] = $created_on;
                //=========tot_emp_epf=============

                $epf_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='EPF EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
                $tot_emp_epf = 0;
                $temparry['type'] = 1;
                $temparry['particulars'] = "Employee EPF @ " . $epf_rate . "%";

                $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id", "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'", "", "");
                $gstcnt = $gstres->num_rows;
                while ($gstdtl = $gstres->fetch_assoc()) {
                    $working_days = $gstdtl['working_days'];
                    $basic = $gstdtl['basic'];
                    $total_ctc = $gstdtl['total_ctc'];
                    $gross = $gstdtl['gross'];
                    $epf_actual = $basic * $epf_rate / 100;
                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                    $tot_emp_epf += $epf_payable;
                }

                $temparry['tot_emp_epf'] = number_format((float)$tot_emp_epf, 2, '.', '');
                $epfpay_array[$hamd_req_id][] = $temparry;
                unset($temparry);
                $gstres->data_seek(0);
                //echo"<br>epf_payable_bal=".$epf_payable_bal;
                //=========tot_emp_epf=============
            }

            //========csv=======
            $lineData1 = array("", "", "", "Employee EPF", "", "", "");
            $lineData2 = array("S/N", "Date", "Ref. No.", "Particulars", "Dr.", "Cr.", "Balance");
            $filename = "emp_epf_" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);
            //========csv=======

            $slno = 0;
            //echo"<pre>";print_r($epfpay_array);echo"</pre>";
            $epf_payable_bal = 0;
            foreach ($epfpay_array as $unique_id => $epfval) {
                foreach ($epfval as $epfrec) {
                    $type = $epfrec['type'];
                    $created_on = $epfrec['created_on'];
                    $createdMonth = date("M", strtotime($created_on));
                    $created_on = date("d-m-Y", strtotime($created_on));
                    //$unique_id=$epfrec['unique_id'];
                    $particulars = $epfrec['particulars'];
                    $tot_emp_epf = $epfrec['tot_emp_epf'];
                    $epf_payable_bal += $tot_emp_epf;
                    $slno++;

                    $lineData2 = array($slno, $created_on, $unique_id, $createdMonth, "", $tot_emp_epf, $epf_payable_bal);
                    $slno++;
                    $epf_payable_bal = $epf_payable_bal - $tot_emp_epf;
                    $lineData3 = array($slno, $created_on, $unique_id, "EPF Payable", $tot_emp_epf, "", $epf_payable_bal);
                    fputcsv($file, $lineData2);
                    fputcsv($file, $lineData3);
                }
            }
        } else {
            $lineData3 = array("", "", "No Record Found", "", "", "", "");
            fputcsv($file, $lineData3);
        }
    } else if ($_POST['action'] == "dlemprepf") {
        $from_date = $_POST['fdts'];
        $to_date = $_POST['tdts'];

        $uniqueidres = getRecordsfromDatabase($con, "fyear,fmonth,hamd_req_id", "hr_attendance_appr_details", "m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'", "", "");
        $salprocescnt = $uniqueidres->num_rows;
        $epfpay_array = array();
        if ($salprocescnt > 0) {
            while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                $hamd_req_id = $salpcsdtl['hamd_req_id'];
                $fyear = $salpcsdtl['fyear'];
                $fmonth = $salpcsdtl['fmonth'];
                $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                $created_on = "$fyear-$fmonth-$tot_days";
                $temparry['created_on'] = $created_on;
                //=========tot_empr_epf=============
                $epf_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='EPF EMPLOYER EPF' AND status='1' ORDER BY id DESC LIMIT 1");
                $tot_emp_epf = 0;
                $temparry['created_on'] = $created_on;
                $temparry['type'] = 2;
                $temparry['particulars'] = "Employer EPF @ " . $epf_rate . "%";
                $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id", "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'", "", "");
                while ($gstdtl = $gstres->fetch_assoc()) {
                    $working_days = $gstdtl['working_days'];
                    $basic = $gstdtl['basic'];
                    $total_ctc = $gstdtl['total_ctc'];
                    $gross = $gstdtl['gross'];

                    $epf_actual = $basic * $epf_rate / 100;
                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                    $tot_emp_epf += $epf_payable;
                }
                $temparry['tot_emp_epf'] = number_format((float)$tot_emp_epf, 2, '.', '');
                //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                $epfpay_array[$hamd_req_id][] = $temparry;
                unset($temparry);
                $gstres->data_seek(0);
                //=========tot_empr_epf=============
            }

            //========csv=======
            $lineData1 = array("", "", "", "Employer EPF", "", "", "");
            $lineData2 = array("S/N", "Date", "Ref. No.", "Particulars", "Dr.", "Cr.", "Balance");
            $filename = "empr_epf_" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);
            //========csv=======

            $slno = 0;
            //echo"<pre>";print_r($epfpay_array);echo"</pre>";
            $epf_payable_bal = 0;
            foreach ($epfpay_array as $unique_id => $epfval) {
                foreach ($epfval as $epfrec) {
                    $type = $epfrec['type'];
                    $created_on = $epfrec['created_on'];
                    $createdMonth = date("M", strtotime($created_on));
                    $created_on = date("d-m-Y", strtotime($created_on));
                    $particulars = $epfrec['particulars'];
                    $tot_emp_epf = $epfrec['tot_emp_epf'];
                    $epf_payable_bal += $tot_emp_epf;
                    $slno++;
                    $lineData3 = array($slno, $created_on, $unique_id, $createdMonth, "", $tot_emp_epf, $epf_payable_bal);
                    fputcsv($file, $lineData3);
                    $slno++;
                    $epf_payable_bal = $epf_payable_bal - $tot_emp_epf;

                    $lineData3 = array($slno, $created_on, $unique_id, "EPF Payable", $tot_emp_epf, "", $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }
        } else {
            $lineData3 = array("", "", "No Record Found", "", "", "", "");
            fputcsv($file, $lineData3);
        }
    } else if ($_POST['action'] == "dlempreps") {
        $from_date = $_POST['fdts'];
        $to_date = $_POST['tdts'];
        //$filename="empr_eps_".time().".csv";

        $uniqueidres = getRecordsfromDatabase($con, "fyear,fmonth,hamd_req_id", "hr_attendance_appr_details", "m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'", "", "");
        $salprocescnt = $uniqueidres->num_rows;
        $epfpay_array = array();
        if ($salprocescnt > 0) {
            while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                $hamd_req_id = $salpcsdtl['hamd_req_id'];
                $fyear = $salpcsdtl['fyear'];
                $fmonth = $salpcsdtl['fmonth'];
                $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                $created_on = "$fyear-$fmonth-$tot_days";
                $temparry['created_on'] = $created_on;
                //=========tot_empr_eps=============
                $epf_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='EPF EMPLOYER EPS' AND status='1' ORDER BY id DESC LIMIT 1");
                $tot_emp_epf = 0;
                $temparry['created_on'] = $created_on;
                $temparry['type'] = 3;
                $temparry['particulars'] = "Employer EPS @ " . $epf_rate . "%";

                $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id", "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'", "", "");
                while ($gstdtl = $gstres->fetch_assoc()) {
                    $working_days = $gstdtl['working_days'];
                    $basic = $gstdtl['basic'];
                    $total_ctc = $gstdtl['total_ctc'];
                    $gross = $gstdtl['gross'];

                    $epf_actual = $basic * $epf_rate / 100;
                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                    $tot_emp_epf += $epf_payable;
                }

                $temparry['tot_emp_epf'] = number_format((float)$tot_emp_epf, 2, '.', '');
                //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                $epfpay_array[$hamd_req_id][] = $temparry;
                unset($temparry);
                //=========tot_empr_eps=============
            }

            //========csv=======
            $lineData1 = array("", "", "", "EMPLOYER EPS", "", "", "");
            $lineData2 = array("S/N", "Date", "Ref. No.", "Particulars", "Dr.", "Cr.", "Balance");
            $filename = "emp_eps_" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);
            //========csv=======

            $slno = 0;
            //echo"<pre>";print_r($epfpay_array);echo"</pre>";
            $epf_payable_bal = 0;
            foreach ($epfpay_array as $unique_id => $epfval) {
                foreach ($epfval as $epfrec) {
                    $type = $epfrec['type'];
                    $created_on = $epfrec['created_on'];
                    $createdMonth = date("M", strtotime($created_on));
                    $created_on = date("d-M-Y", strtotime($created_on));
                    $particulars = $epfrec['particulars'];
                    $tot_emp_epf = $epfrec['tot_emp_epf'];
                    $epf_payable_bal += $tot_emp_epf;
                    $slno++;

                    $lineData3 = array($slno, $created_on, $unique_id, $createdMonth, "", $tot_emp_epf, $epf_payable_bal);
                    fputcsv($file, $lineData3);

                    $slno++;
                    $epf_payable_bal = $epf_payable_bal - $tot_emp_epf;
                    $lineData3 = array($slno, $created_on, $unique_id, "EPF Payable", $tot_emp_epf, "", $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }
        } else {
            $lineData3 = array("", "", "No Record Found", "", "", "", "");
            fputcsv($file, $lineData3);
        }
    } else if ($_POST['action'] == "dlesipble") {
        $from_date = $_POST['fdts'];
        $to_date = $_POST['tdts'];
        //$filename="esi_pbl_".time().".pdf";

        $uniqueidres = getRecordsfromDatabase($con, "fyear,fmonth,hamd_req_id", "hr_attendance_appr_details", "m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'", "", "");
        $salprocescnt = $uniqueidres->num_rows;
        $epfpay_array = array();
        if ($salprocescnt > 0) {
            while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                $hamd_req_id = $salpcsdtl['hamd_req_id'];
                $fyear = $salpcsdtl['fyear'];
                $fmonth = $salpcsdtl['fmonth'];
                $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                $created_on = "$fyear-$fmonth-$tot_days";
                $temparry['created_on'] = $created_on;
                //=========tot_esi_emp=============

                $esi_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='ESI EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
                $tot_emp_epf = 0;
                $temparry['type'] = 1;
                $temparry['particulars'] = "Employee ESI @ " . $esi_rate . "%";

                $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id", "b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'", "", "");
                $gstcnt = $gstres->num_rows;
                while ($gstdtl = $gstres->fetch_assoc()) {
                    $working_days = $gstdtl['working_days'];
                    $basic = $gstdtl['basic'];
                    $total_ctc = $gstdtl['total_ctc'];
                    $gross = $gstdtl['gross'];
                    $epf_actual = $gross * $esi_rate / 100;
                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                    $tot_emp_epf += $epf_payable;
                }

                $temparry['tot_emp_epf'] = number_format((float)$tot_emp_epf, 2, '.', '');
                $epfpay_array[$hamd_req_id][] = $temparry;
                unset($temparry);
                $gstres->data_seek(0);
                //echo"<br>epf_payable_bal=".$epf_payable_bal;
                //=========tot_esi_emp=============
                //=========tot_esi_empr=============
                $esi_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='ESI EMPLOYER' AND status='1' ORDER BY id DESC LIMIT 1");
                $tot_emp_epf = 0;
                $temparry['created_on'] = $created_on;
                $temparry['type'] = 2;
                $temparry['particulars'] = "Employer ESI @ " . $esi_rate . "%";
                $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id", "b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'", "", "");
                while ($gstdtl = $gstres->fetch_assoc()) {
                    $working_days = $gstdtl['working_days'];
                    $basic = $gstdtl['basic'];
                    $total_ctc = $gstdtl['total_ctc'];
                    $gross = $gstdtl['gross'];

                    $epf_actual = $gross * $esi_rate / 100;
                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                    $tot_emp_epf += $epf_payable;
                }
                $temparry['tot_emp_epf'] = number_format((float)$tot_emp_epf, 2, '.', '');
                //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                $epfpay_array[$hamd_req_id][] = $temparry;
                unset($temparry);
                $gstres->data_seek(0);
                //=========tot_esi_empr=============
            }

            //========csv=======
            $lineData1 = array("", "", "", "ESI Payable", "", "", "");
            $lineData2 = array("S/N", "Date", "Ref. No.", "Particulars", "Dr.", "Cr.", "Balance");
            $filename = "esi_pbl_" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);
            //========csv=======

            $slno = 0;
            //echo"<pre>";print_r($epfpay_array);echo"</pre>";
            $epf_payable_bal = 0;
            foreach ($epfpay_array as $unique_id => $epfval) {
                foreach ($epfval as $epfrec) {
                    $type = $epfrec['type'];
                    $created_on = $epfrec['created_on'];
                    $created_on = date("d-m-Y", strtotime($created_on));
                    //$unique_id=$epfrec['unique_id'];
                    $particulars = $epfrec['particulars'];
                    $tot_emp_epf = $epfrec['tot_emp_epf'];
                    $epf_payable_bal += $tot_emp_epf;
                    $slno++;
                    $lineData3 = array($slno, $created_on, $unique_id, $particulars, "", $tot_emp_epf, $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }
            if (count($epfpay_array) > 0) {
                $epfsalres = getRecordsfromDatabase($con, "a.id, a.pmt_no, b.othrhd, b.paid_othr_amt, a.sec_apprv_date AS createddate, a.bankacc_id, d.bnkname", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_bank d ON a.bankacc_id=d.id", "a.pay_approval_stat='2' AND a.trnscto='Others' AND b.othrhd IN(26) AND a.sec_apprv_date>'$in_created_on'", "", "");
                while ($epfsalrec = $epfsalres->fetch_assoc()) {
                    $pmt_no = $epfsalrec['pmt_no'];
                    $othrhd = $epfsalrec['othrhd'];
                    $createddate = $epfsalrec['createddate'];
                    $createddate = date("d-m-Y", strtotime($createddate));
                    $bnkname = $epfsalrec['bnkname'];
                    $paid_othr_amt = $epfsalrec['paid_othr_amt'];
                    // if($othrhd==23)$ref="Employee ESI @ 0.75%";
                    // else if($othrhd==22)$ref="Employer ESI @ 3.25%";
                    $slno++;
                    $epf_payable_bal = $epf_payable_bal - $paid_othr_amt;
                    $lineData3 = array($slno, $createddate, $pmt_no, $bnkname, $paid_othr_amt, "", $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }
        } else {
            $lineData3 = array("", "", "No Record Found", "", "", "", "");
            fputcsv($file, $lineData3);
        }
    } else if ($_POST['action'] == "dlempesi") {
        $from_date = $_POST['fdts'];
        $to_date = $_POST['tdts'];
        //$filename="esi_pbl_".time().".pdf";

        $uniqueidres = getRecordsfromDatabase($con, "fyear,fmonth,hamd_req_id", "hr_attendance_appr_details", "m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'", "", "");
        $salprocescnt = $uniqueidres->num_rows;
        $epfpay_array = array();
        if ($salprocescnt > 0) {
            while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                $hamd_req_id = $salpcsdtl['hamd_req_id'];
                $fyear = $salpcsdtl['fyear'];
                $fmonth = $salpcsdtl['fmonth'];
                $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                $created_on = "$fyear-$fmonth-$tot_days";
                $temparry['created_on'] = $created_on;
                //=========tot_esi_emp=============

                $esi_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='ESI EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
                $tot_emp_epf = 0;
                $temparry['type'] = 1;
                $temparry['particulars'] = "Employee ESI @ " . $esi_rate . "%";

                $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id", "b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'", "", "");
                $gstcnt = $gstres->num_rows;
                while ($gstdtl = $gstres->fetch_assoc()) {
                    $working_days = $gstdtl['working_days'];
                    $basic = $gstdtl['basic'];
                    $total_ctc = $gstdtl['total_ctc'];
                    $gross = $gstdtl['gross'];
                    $epf_actual = $gross * $esi_rate / 100;
                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                    $tot_emp_epf += $epf_payable;
                }

                $temparry['tot_emp_epf'] = number_format((float)$tot_emp_epf, 2, '.', '');
                $epfpay_array[$hamd_req_id][] = $temparry;
                unset($temparry);
                $gstres->data_seek(0);
                //echo"<br>epf_payable_bal=".$epf_payable_bal;
                //=========tot_esi_emp=============
            }

            //========csv=======
            $lineData1 = array("", "", "", "Employee ESI", "", "", "");
            $lineData2 = array("S/N", "Date", "Ref. No.", "Particulars", "Dr.", "Cr.", "Balance");
            $filename = "emp_esi_" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);
            //========csv=======

            $slno = 0;
            //echo"<pre>";print_r($epfpay_array);echo"</pre>";
            $epf_payable_bal = 0;
            foreach ($epfpay_array as $unique_id => $epfval) {
                foreach ($epfval as $epfrec) {
                    $type = $epfrec['type'];
                    $created_on = $epfrec['created_on'];
                    $createdMonth = date("M", strtotime($created_on));
                    $created_on = date("d-m-Y", strtotime($created_on));
                    $particulars = $epfrec['particulars'];
                    $tot_emp_epf = $epfrec['tot_emp_epf'];
                    $epf_payable_bal += $tot_emp_epf;
                    $slno++;
                    $lineData3 = array($slno, $created_on, $unique_id, $createdMonth, "", $tot_emp_epf, $epf_payable_bal);
                    fputcsv($file, $lineData3);

                    $slno++;
                    $epf_payable_bal = $epf_payable_bal - $tot_emp_epf;

                    $lineData3 = array($slno, $created_on, $unique_id, "ESI Payable", $tot_emp_epf, "", $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }
        } else {
            $lineData3 = array("", "", "No Record Found", "", "", "", "");
            fputcsv($file, $lineData3);
        }
    } else if ($_POST['action'] == "dlempresi") {
        $from_date = $_POST['fdts'];
        $to_date = $_POST['tdts'];
        //$filename="esi_pbl_".time().".pdf";

        $uniqueidres = getRecordsfromDatabase($con, "fyear,fmonth,hamd_req_id", "hr_attendance_appr_details", "m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'", "", "");
        $salprocescnt = $uniqueidres->num_rows;
        $epfpay_array = array();
        if ($salprocescnt > 0) {
            while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                $hamd_req_id = $salpcsdtl['hamd_req_id'];
                $fyear = $salpcsdtl['fyear'];
                $fmonth = $salpcsdtl['fmonth'];
                $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                $created_on = "$fyear-$fmonth-$tot_days";
                $temparry['created_on'] = $created_on;
                //=========tot_esi_empr=============
                $esi_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='ESI EMPLOYER' AND status='1' ORDER BY id DESC LIMIT 1");
                $tot_emp_epf = 0;
                $temparry['created_on'] = $created_on;
                $temparry['type'] = 2;
                $temparry['particulars'] = "Employer ESI @ " . $esi_rate . "%";
                $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id", "b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'", "", "");
                while ($gstdtl = $gstres->fetch_assoc()) {
                    $working_days = $gstdtl['working_days'];
                    $basic = $gstdtl['basic'];
                    $total_ctc = $gstdtl['total_ctc'];
                    $gross = $gstdtl['gross'];

                    $epf_actual = $gross * $esi_rate / 100;
                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                    $tot_emp_epf += $epf_payable;
                }
                $temparry['tot_emp_epf'] = number_format((float)$tot_emp_epf, 2, '.', '');
                //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                $epfpay_array[$hamd_req_id][] = $temparry;
                unset($temparry);
                $gstres->data_seek(0);
                //=========tot_esi_empr=============
            }

            //========csv=======
            $lineData1 = array("", "", "", "Employer ESI", "", "", "");
            $lineData2 = array("S/N", "Date", "Ref. No.", "Particulars", "Dr.", "Cr.", "Balance");
            $filename = "empr_esi_" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);
            //========csv=======

            $slno = 0;
            //echo"<pre>";print_r($epfpay_array);echo"</pre>";
            $epf_payable_bal = 0;
            foreach ($epfpay_array as $unique_id => $epfval) {
                foreach ($epfval as $epfrec) {
                    $type = $epfrec['type'];
                    $created_on = $epfrec['created_on'];
                    $createdMonth = date("M", strtotime($created_on));
                    $created_on = date("d-m-Y", strtotime($created_on));
                    $particulars = $epfrec['particulars'];
                    $tot_emp_epf = $epfrec['tot_emp_epf'];
                    $epf_payable_bal += $tot_emp_epf;
                    $slno++;
                    $lineData3 = array($slno, $created_on, $unique_id, $createdMonth, "", $tot_emp_epf, $epf_payable_bal);
                    fputcsv($file, $lineData3);

                    $slno++;
                    $epf_payable_bal = $epf_payable_bal - $tot_emp_epf;
                    $lineData3 = array($slno, $created_on, $unique_id, "ESI Payable", $tot_emp_epf, "", $epf_payable_bal);
                    fputcsv($file, $lineData3);
                }
            }
        } else {
            $lineData3 = array("", "", "No Record Found", "", "", "", "");
            fputcsv($file, $lineData3);
        }
    } else if ($_POST['action'] == "epfldrdtl") {
        $filename = "epf_lgr_dtl_" . time() . ".csv";
        $type = $_POST['type'];
        $unique_id = $_POST['unique_id'];
        $fyear = shownamefromidAlt($con, "fyear", "hr_attendance_appr_details", "hamd_req_id='$unique_id' AND m_actn='1'");
        $fmonth = shownamefromidAlt($con, "fmonth", "hr_attendance_appr_details", "hamd_req_id='$unique_id' AND m_actn='1'");
        $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);

        if ($type == 1) {
            $segment = "EPF EMPLOYEE";
            $epfhead = "Employee EPF";
        } else if ($type == 2) {
            $segment = "EPF EMPLOYER EPF";
            $epfhead = "Employer EPF";
        } else if ($type == 3) {
            $segment = "EPF EMPLOYER EPS";
            $epfhead = "Employer EPS";
            //$title="Employer EPS Details";
        }
        $epf_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='$segment' AND status='1' ORDER BY id DESC LIMIT 1");
        //$gstres=getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND b.gross>0 AND a.unique_id='$unique_id' AND a.status='1'","","");

        $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id", "a.unique_id='$unique_id' AND a.status='1'", "a.emp_name", "");
        $gstcnt = $gstres->num_rows;
        //=========total epf=============
        $tot_basic = 0;
        $tot_basic_payable = 0;
        $tot_epf_payable = 0;
        while ($gstdtl = $gstres->fetch_assoc()) {
            //$unique_id=$gstdtl['unique_id'];
            $created_on = $gstdtl['created_on'];
            $working_days = $gstdtl['working_days'];
            $basic = $gstdtl['basic'];
            $total_ctc = $gstdtl['total_ctc'];
            $gross = $gstdtl['gross'];

            $epf_actual = $basic * $epf_rate / 100;
            $epf_payable = ($epf_actual / $tot_days) * $working_days;
            $tot_basic += $basic;
            $tot_basic_payable += ($basic / $tot_days) * $working_days;
            $tot_epf_payable += $epf_payable;
        }
        $tot_basic = number_format((float)$tot_basic, 2, '.', '');
        $tot_basic_payable = number_format((float)$tot_basic_payable, 2, '.', '');
        $tot_epf_payable = number_format((float)$tot_epf_payable, 2, '.', '');
        //=========total epf=============
        $gstres->data_seek(0);

        //========csv=======
        $lineData1 = array("", "", $epfhead . " Details", "", "", "");
        $lineData2 = array("S/N", "Name of the Employee", "Present Days", "Basic", "Basic Pay", $epfhead . " @ " . $epf_rate . "%");
        //$filename = "empr_esi_".time().".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);
        //========csv=======
        if ($gstcnt > 0) {
            $slno = 0;
            while ($gstrec = $gstres->fetch_assoc()) {
                $emp_name = $gstrec['emp_name'];
                $working_days = $gstrec['working_days'];
                $basic = $gstrec['basic'];
                $basic_payable = ($basic / $tot_days) * $working_days;
                $epf_actual = $basic * $epf_rate / 100;
                $epf_payable = ($epf_actual / $tot_days) * $working_days;
                $basic = number_format((float)$basic, 2, '.', '');
                $basic_payable = number_format((float)$basic_payable, 2, '.', '');
                $epf_payable = number_format((float)$epf_payable, 2, '.', '');
                $slno++;
                $lineData1 = array($slno, $emp_name, $working_days, $basic, $basic_payable, $epf_payable);
                fputcsv($file, $lineData1);
            }
            $lineData1 = array("", "", "TOTAL", $tot_basic, $tot_basic_payable, $tot_epf_payable);
            fputcsv($file, $lineData1);
        } else {
            $lineData1 = array("Record Not Found", "", "", "", "", "");
            fputcsv($file, $lineData1);
        }
    } else if ($_POST['action'] == "esildrdtl") {
        //print_r($_POST);exit();
        $filename = "esi_lgr_dtl_" . time() . ".csv";
        $type = $_POST['type'];
        $unique_id = $_POST['unique_id'];
        $fyear = shownamefromidAlt($con, "fyear", "hr_attendance_appr_details", "hamd_req_id='$unique_id' AND m_actn='1'");
        $fmonth = shownamefromidAlt($con, "fmonth", "hr_attendance_appr_details", "hamd_req_id='$unique_id' AND m_actn='1'");
        $tot_days = cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);

        if ($type == 1) {
            $segment = "ESI EMPLOYEE";
            $esihead = "Employee ESI";
        } else if ($type == 2) {
            $segment = "ESI EMPLOYER";
            $esihead = "Employer ESI";
        }
        $esi_rate = shownamefromidAlt($con, "value", "hr_mstr_statutory_copy", "segment='$segment' AND status='1' ORDER BY id DESC LIMIT 1");
        $gstres = getRecordsfromDatabase($con, "a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross", "hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id", "b.gross<21000 AND b.gross>0 AND a.unique_id='$unique_id' AND a.status='1'", "a.emp_name", "");
        $gstcnt = $gstres->num_rows;
        //=========total esi=============
        $tot_gross = 0;
        $tot_gross_payable = 0;
        $tot_esi_payable = 0;
        while ($gstdtl = $gstres->fetch_assoc()) {
            $unique_id = $gstdtl['unique_id'];
            $created_on = $gstdtl['created_on'];
            $working_days = $gstdtl['working_days'];
            //$basic=$gstdtl['basic'];
            $total_ctc = $gstdtl['total_ctc'];
            $gross = $gstdtl['gross'];

            $esi_actual = $gross * $esi_rate / 100;
            $esi_payable = ($esi_actual / $tot_days) * $working_days;
            $tot_gross += $gross;
            $tot_gross_payable += ($gross / $tot_days) * $working_days;
            $tot_esi_payable += $esi_payable;
        }
        $tot_gross = number_format((float)$tot_gross, 2, '.', '');
        $tot_gross_payable = number_format((float)$tot_gross_payable, 2, '.', '');
        $tot_esi_payable = number_format((float)$tot_esi_payable, 2, '.', '');
        //=========total esi=============
        $gstres->data_seek(0);

        //========csv=======
        $lineData1 = array("", "", "", $esihead . " Details", "", "", "");
        $lineData2 = array("S/N", "Name of the Employee", "Present Days", "Gross", "Gross Pay", $esihead . " @ " . $esi_rate . "%");
        //$filename = "empr_esi_".time().".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);
        //========csv=======
        if ($gstcnt > 0) {
            $slno = 0;
            while ($gstrec = $gstres->fetch_assoc()) {
                $emp_name = $gstrec['emp_name'];
                $working_days = $gstrec['working_days'];
                $gross = $gstrec['gross'];
                $gross_payable = ($gross / $tot_days) * $working_days;
                $esi_actual = $gross * $esi_rate / 100;
                $esi_payable = ($esi_actual / $tot_days) * $working_days;
                $gross = number_format((float)$gross, 2, '.', '');
                $gross_payable = number_format((float)$gross_payable, 2, '.', '');
                $esi_payable = number_format((float)$esi_payable, 2, '.', '');
                $slno++;
                $lineData1 = array($slno, $emp_name, $working_days, $gross, $gross_payable, $esi_payable);
                fputcsv($file, $lineData1);
            }
            $lineData1 = array("", "", "TOTAL", $tot_gross, $tot_gross_payable, $tot_esi_payable);
            fputcsv($file, $lineData1);
        } else {
            $lineData1 = array("No Record Found", "", "", "", "", "");
            fputcsv($file, $lineData1);
        }
    } else if ($_POST['action'] == "gstreg_exp2csv") {
        $fromdt = $_POST['fromdt'];
        $todt = $_POST['todt'];
        $srch_org_id = $_POST['srch_org_id'];
        $srch_head = $_POST['srch_head'];
        $srch_prj = $_POST['srch_prj'];
        $srch_subprj = $_POST['srch_subprj'];
        $srch_user = $_POST['srch_user'];
        $srch_orst = $_POST['srch_orst'];

        //echo"<pre>";print_r($_POST);echo"</pre>";exit();

        $edt = date('Y-m-d');
        $edt_b41month = date('Y-m-d', strtotime('-30 day', strtotime($edt)));
        $cy = date('Y');

        if (isset($_POST['fromdt']) && $_POST['fromdt'] != '' && isset($_POST['todt']) && $_POST['todt'] != '') {
            $fromdt = $_POST['fromdt'];
            $todt = $_POST['todt'];
        } else {
            $fromdt = $edt_b41month;
            $todt = $edt;
        }
        $dtstmt = "createddate BETWEEN '$fromdt' AND '$todt'";

        if (isset($_POST['srch_org_id']) && $_POST['srch_org_id'] != '') {
            $srch_org_id = $_POST['srch_org_id'];
            if ($srch_org_id == 1000) {
                $orgstmt = "";
                $organisation = "All";
            } else {
                $orgstmt = "AND org_id=$srch_org_id";
                $organisation = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$srch_org_id");
            }
        } else $orgstmt = "";

        if (isset($_POST['srch_head']) && $_POST['srch_head'] != '') {
            $srch_head = $_POST['srch_head'];
            if ($srch_head == 1000) {
                $typestmt = "";
                $typename = "All";
            } else {
                $typestmt = "AND type=$srch_head";
                if ($srch_head == 1) $typename = "Supplier";
                else if ($srch_head == 2) $typename = "Vendor";
                else if ($srch_head == 3) $typename = "Transport";
                else if ($srch_head == 4) $typename = "Debit Note";
                else if ($srch_head == 5) $typename = "Local Supplier";
            }
        } else $typestmt = "";

        if (isset($_POST['srch_prj']) && $_POST['srch_prj'] != '') {
            $srch_prj = $_POST['srch_prj'];
            if ($srch_prj == 1000) {
                $prjstmt = "";
                $prjname = "All";
            } else {
                $prjstmt = "AND prj_id=$srch_prj";
                $prjname = shownamefromidAlt($con, "pname", "prj_project", "id=$srch_prj");
            }
        } else $prjstmt = "";

        if (isset($_POST['srch_subprj']) && $_POST['srch_subprj'] != '') {
            $srch_subprj = $_POST['srch_subprj'];
            if ($srch_subprj == 1000) {
                $subprjstmt = "";
                $subprjname = "All";
            } else {
                $subprjstmt = "AND sp_id=$srch_subprj";
                $subprjname = shownamefromidAlt($con, "spname", "prj_subproject", "id=$srch_subprj");
            }
        } else $subprjstmt = "";

        if (isset($_POST['srch_user']) && $_POST['srch_user'] != '') {
            $srch_user = $_POST['srch_user'];
            if ($srch_user == 1000) {
                $userstmt = "";
                $username = "All";
            } else {
                $userstmt = "AND username='$srch_user'";
                $username = $srch_user;
            }
        } else $userstmt = "";

        if (isset($_POST['srch_orst']) && $_POST['srch_orst'] != '') {
            $srch_orst = $_POST['srch_orst'];
            if ($srch_orst == 1000) {
                $orststmt = "";
                $orstname = "All";
            } else {
                $orststmt = "AND orgsid=$srch_orst";
                $orstname = shownamefromidAlt($con, "sname", "prj_state", "id=$srch_orst");
            }
        } else $orststmt = "";

        $gstres = $con->query("SELECT * FROM (
             (SELECT 1 AS type, a.id, a.org_id, a.challan_no AS invoice_no, g.mrn_no, g.mrn_dte, d.supplier_name AS username, NULL AS user_type, MAX(c.igst) AS igst, MAX(c.cgst) AS cgst, MAX(c.sgst) AS sgst,
             SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, b.billed_tcs AS tcs, 
             CASE WHEN a.is_tcs=1 THEN b.billed_tot 
             ELSE SUM(c.totl) 
             END AS invamnt, SUM(c.total) AS taxableamnt, SUM(c.gstamnt) AS ipgst, a.challan_dt AS createddate, 'Supplier' AS invtype, a.po_no, NULL AS jobid, e.prj_id, e.sp_id, d.sup_tin_no AS gstno, f.sid AS orgsid 
             FROM fin_inv_proc_supplier a 
             RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
             RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id
             LEFT JOIN prj_supplier d ON a.suplr_id=d.id 
             LEFT JOIN prj_po_order e ON a.po_no=e.po_no
             LEFT JOIN pur_address f ON e.bill_addrss_id=f.id
             LEFT JOIN prj_mrn g ON g.inv_no=a.challan_no 
             WHERE a.status=3 AND a.challan_no!='' AND g.suplr_name_id=a.suplr_id AND g.status='1' AND g.is_cancel='0' AND g.is_supplier_assign='1' AND g.mrn_status='3' GROUP BY type, a.id)

             UNION ALL
             (SELECT 2 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.vendor_name AS username, NULL AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totl) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, a.userdt AS createddate, a.invtype, NUll AS po_no, a.joborder AS jobid, a.projnm AS prj_id, b.subproj AS sp_id, c.tin_no AS gstno, d.sid AS orgsid FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id LEFT JOIN prj_vendor c ON a.vendornm=c.id LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address') WHERE a.status=3 GROUP BY type, a.id)

             UNION ALL
             (SELECT 3 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.transport_name AS username, NULL AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totalamnt) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, a.userdate AS createddate, 'Transporter' AS invtype, NUll AS po_no, NULL AS jobid, a.project, a.subproj, c.gstin AS gstno, d.sid AS orgsid  
             FROM transport_entry a 
             RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
             RIGHT JOIN prj_transport c ON a.transporter=c.id
             LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address')
             WHERE a.status=3 AND a.is_rcm_applicable='0' GROUP BY type, a.id)

             UNION ALL
             (SELECT 7 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.transport_name AS username, c.bilstate AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totalamnt) AS invamnt, SUM(b.amnt) AS taxableamnt, ((5/100)*SUM(b.amnt)) AS ipgst, a.userdate AS createddate, 'Transporter(RCM)' AS invtype, NUll AS po_no, NULL AS jobid, a.project, a.subproj, c.gstin AS gstno, a.billstate AS orgsid  
             FROM transport_entry a 
             RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
             RIGHT JOIN prj_transport c ON a.transporter=c.id
             WHERE a.status=3 AND a.is_rcm_applicable='1' GROUP BY type, a.id)

             UNION ALL
             (SELECT 4 AS type, b.id, b.org_id, b.debit_note_no AS invoice_no, b.inv_id AS mrn_no, NULL AS mrn_dte, b.user_id AS username, b.user_type, MAX(c.igst), MAX(c.cgst), MAX(c.sgst), NULL as totigst, NULL AS totcgst, NULL AS totsgst, NULL AS tcs, (b.total_amt * -1) AS invamnt, (SUM(c.ret_qty_amt) * -1) AS taxableamnt, (SUM(c.ret_qty_amt)-b.total_amt) AS ipgst, b.return_date AS createddate, 'Debit Note' AS invtype, NUll AS po_no, NULL AS jobid, b.prj_id, b.sub_prj_id, NULL AS gstno, NULL AS orgsid FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.status=1 GROUP BY type, b.id)

             UNION ALL
             (SELECT 5 AS type, a.id, a.orgid, a.invc_no, NULL AS mrn_no, NULL AS mrn_dte, b.companynm AS username, NULL AS user_type, MAX(c.igstprcnt) AS igst, MAX(c.cgstprcnt) AS cgst, MAX(c.sgstprcnt) AS sgst, SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, NULL AS tcs, a.total_amount AS invamnt, SUM(c.amount) AS taxableamnt, SUM(c.ttlgstamnt) AS ipgst, a.suplr_dt AS createddate, 'Local Supplier' AS invtype, NUll AS po_no, NULL AS jobid, c.prj, c.prj_sub, b.gstin AS gstno, a.stateid AS orgsid FROM exp_suplr_bill_entry a LEFT JOIN fin_local_supplier b ON a.suplr_comp_nm=b.id RIGHT JOIN exp_splrbill_amount_dtl c ON c.splrbllentryid=a.id WHERE a.invc_no!='' AND a.status='1' GROUP BY type, a.id)
        ) results
        WHERE $dtstmt $orgstmt $typestmt $prjstmt $subprjstmt $userstmt $orststmt AND ipgst!=0 ORDER BY createddate ASC");

        //=========total=============
        $tot_taxableamnt = 0;
        $tot_invamnt = 0;
        $tot_igst18 = 0;
        $tot_igst28 = 0;
        $tot_igst5 = 0;
        $tot_igst12 = 0;
        $tot_cgst14 = 0;
        $tot_cgst25 = 0;
        $tot_cgst9 = 0;
        $tot_cgst6 = 0;
        $tot_cgst15 = 0;
        $tot_sgst14 = 0;
        $tot_sgst25 = 0;
        $tot_sgst9 = 0;
        $tot_sgst6 = 0;
        $tot_sgst15 = 0;
        while ($gstdtl = $gstres->fetch_assoc()) {
            $tot_taxableamnt += $gstdtl['taxableamnt'];
            $tot_invamnt += $gstdtl['invamnt'];

            $type = $gstdtl['type'];
            $user_type = $gstdtl['user_type'];
            $ipgst = $gstdtl['ipgst'];
            $igst = $gstdtl['igst'];
            $cgst = $gstdtl['cgst'];
            $sgst = $gstdtl['sgst'];
            $totigst = $gstdtl['totigst'];
            $totcgst = $gstdtl['totcgst'];
            $totsgst = $gstdtl['totsgst'];
            if ($type == 4) {
                if ($igst > 0) $totigst = $ipgst;
                else if ($cgst > 0) {
                    $totcgst = $totsgst = $ipgst / 2;
                }
            } else if ($type == 7) {
                if ($user_type == $orgsid) $gsttype = 2;
                else $gsttype = 1;
                if ($gsttype == 1) {
                    $totigst = $ipgst;
                    $igst = 5;
                } else if ($gsttype == 2) {
                    $totcgst = $totsgst = $ipgst / 2;
                    $cgst = $sgst = 2.5;
                }
                $tot_invamnt += $ipgst;
            }

            if ($igst == 18) $tot_igst18 += $totigst;
            if ($igst == 28) $tot_igst28 += $totigst;
            if ($igst == 5) $tot_igst5 += $totigst;
            if ($igst == 12) $tot_igst12 += $totigst;
            if ($cgst == 14) $tot_cgst14 += $totcgst;
            if ($cgst == 2.5) $tot_cgst25 += $totcgst;
            if ($cgst == 9) $tot_cgst9 += $totcgst;
            if ($cgst == 6) $tot_cgst6 += $totcgst;
            if ($cgst == 1.5) $tot_cgst15 += $totcgst;

            if ($sgst == 14) $tot_sgst14 += $totsgst;
            if ($sgst == 2.5) $tot_sgst25 += $totsgst;
            if ($sgst == 9) $tot_sgst9 += $totsgst;
            if ($sgst == 6) $tot_sgst6 += $totsgst;
            if ($sgst == 1.5) $tot_sgst15 += $totsgst;
        }
        $tot_taxableamnt = number_format((float)$tot_taxableamnt, 2, '.', '');
        $tot_igst18 = number_format((float)$tot_igst18, 2, '.', '');
        $tot_igst28 = number_format((float)$tot_igst28, 2, '.', '');
        $tot_igst5 = number_format((float)$tot_igst5, 2, '.', '');
        $tot_igst12 = number_format((float)$tot_igst12, 2, '.', '');
        $tot_cgst14 = number_format((float)$tot_cgst14, 2, '.', '');
        $tot_sgst14 = number_format((float)$tot_sgst14, 2, '.', '');
        $tot_cgst25 = number_format((float)$tot_cgst25, 2, '.', '');
        $tot_sgst25 = number_format((float)$tot_sgst25, 2, '.', '');
        $tot_cgst9 = number_format((float)$tot_cgst9, 2, '.', '');
        $tot_sgst9 = number_format((float)$tot_sgst9, 2, '.', '');
        $tot_cgst6 = number_format((float)$tot_cgst6, 2, '.', '');
        $tot_sgst6 = number_format((float)$tot_sgst6, 2, '.', '');
        $tot_cgst15 = number_format((float)$tot_cgst15, 2, '.', '');
        $tot_sgst15 = number_format((float)$tot_sgst15, 2, '.', '');
        $tot_invamnt = number_format((float)$tot_invamnt, 2, '.', '');
        //=========total=============
        $gstres->data_seek(0);

        $lineData1 = array("", "", "", "", "", "", "TOTAL", $tot_taxableamnt, $tot_igst18, $tot_igst28, $tot_igst5, $tot_igst12, $tot_cgst14, $tot_sgst14, $tot_cgst25, $tot_sgst25, $tot_cgst9, $tot_sgst9, $tot_cgst6, $tot_sgst6, $tot_cgst15, $tot_sgst15, "", "", $tot_invamnt, "", "", "", "", "", "", "", "", "", "");
        //fputcsv($file,$lineData);
        $lineData2 = array("S/N", "Organisation", "Invoice Date", "Invoice No", "Party Name", "Party GSTIN", "Voucher Type", "Basic", "IGST 18%", "IGST 28%", "IGST 5%", "IGST 12%", "CGST 14%", "SGST 14%", "CGST 2.5%", "SGST 2.5%", "CGST 9%", "SGST 9%", "CGST 6%", "SGST 6%", "CGST 1.5%", "SGST 1.5%", "TCS 0.1%", "Other Charges", "Total", "State", "Organisation GSTIN", "Project", "Sub Project", "PO/JO No.", "PO/JO Date", "PO/JO Value", "MRN No.", "MRN Date", "GSTR 2B Date");

        $filename = "gst_register_" . time() . ".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

        while ($gstrec = $gstres->fetch_assoc()) {
            $slno++;
            $id = $gstrec['id'];
            $type = $gstrec['type'];
            $org_id = $gstrec['org_id'];
            $createddate = $gstrec['createddate'];
            $invoice_no = $gstrec['invoice_no'];
            $username = $gstrec['username'];
            $user_type = $gstrec['user_type'];
            $gstno = $gstrec['gstno'];
            $ipgst = $gstrec['ipgst'];

            $igst = $gstrec['igst'];
            $cgst = $gstrec['cgst'];
            $sgst = $gstrec['sgst'];
            $totigst = $gstrec['totigst'];
            $totcgst = $gstrec['totcgst'];
            $totsgst = $gstrec['totsgst'];
            $orgsid = $gstrec['orgsid'];
            $invamnt = $gstrec['invamnt'];

            if ($type == 4) {
                $inv_id = $gstrec['mrn_no'];
                //echo"<br>invoice_no=".$invoice_no;
                //echo"<br>ipgst=".$ipgst;
                if ($user_type == 1) {
                    $gstno = shownamefromidAlt($con, "sup_tin_no", "prj_supplier", "id=$username");
                    $username = shownamefromidAlt($con, "supplier_name", "prj_supplier", "id=$username");
                    $po_no = shownamefromidAlt($con, "po_no", "fin_inv_proc_supplier", "id=$inv_id");
                    $bill_addrss_id = shownamefromidAlt($con, "bill_addrss_id", "prj_po_order", "po_no='$po_no'");
                    $orgsid = shownamefromidAlt($con, "sid", "pur_address", "id='$bill_addrss_id'");
                } else if ($user_type == 2) {
                    $gstno = shownamefromidAlt($con, "tin_no", "prj_vendor", "id=$username");
                    $username = shownamefromidAlt($con, "vendor_name", "prj_vendor", "id=$username");
                    $orgsid = shownamefromidAlt($con, "billstate", "fin_voucher", "id=$inv_id");
                } else if ($user_type == 3) {
                    $gstno = shownamefromidAlt($con, "gstin", "prj_transport", "id=$username");
                    $username = shownamefromidAlt($con, "transport_name", "prj_transport", "id=$username");
                    $orgsid = shownamefromidAlt($con, "billstate", "transport_entry", "id=$inv_id");
                }

                if ($igst > 0) $totigst = $ipgst;
                else if ($cgst > 0) {
                    $totcgst = $totsgst = $ipgst / 2;
                }
                //$totcgst=number_format((float)$totcgst, 2, '.', '');
                //$totsgst=number_format((float)$totsgst, 2, '.', '');
            } else if ($type == 7) {
                if ($user_type == $orgsid) $gsttype = 2;
                else $gsttype = 1;
                if ($gsttype == 1) {
                    $totigst = $ipgst;
                    $igst = 5;
                } else if ($gsttype == 2) {
                    $totcgst = $totsgst = $ipgst / 2;
                    $cgst = $sgst = 2.5;
                }
                $invamnt += $ipgst;
            }
            $invtype = $gstrec['invtype'];
            $taxableamnt = $gstrec['taxableamnt'];

            if ($igst == 18) $igst18 = $totigst;
            else $igst18 = '';
            if ($igst == 28) $igst28 = $totigst;
            else $igst28 = '';
            if ($igst == 5) $igst5 = $totigst;
            else $igst5 = '';
            if ($igst == 12) $igst12 = $totigst;
            else $igst12 = '';
            if ($cgst == 14) $cgst14 = $totcgst;
            else $cgst14 = '';
            if ($cgst == 2.5) $cgst25 = $totcgst;
            else $cgst25 = '';
            if ($cgst == 9) $cgst9 = $totcgst;
            else $cgst9 = '';
            if ($cgst == 6) $cgst6 = $totcgst;
            else $cgst6 = '';
            if ($cgst == 1.5) $cgst15 = $totcgst;
            else $cgst15 = '';

            if ($sgst == 14) $sgst14 = $totsgst;
            else $sgst14 = '';
            if ($sgst == 2.5) $sgst25 = $totsgst;
            else $sgst25 = '';
            if ($sgst == 9) $sgst9 = $totsgst;
            else $sgst9 = '';
            if ($sgst == 6) $sgst6 = $totsgst;
            else $sgst6 = '';
            if ($sgst == 1.5) $sgst15 = $totsgst;
            else $sgst15 = '';

            $tcs = $gstrec['tcs'];
            $prj_id = $gstrec['prj_id'];
            $sp_id = $gstrec['sp_id'];
            //$bilstate=$gstrec['bilstate'];
            //$orggst=$gstrec['orggst'];


            if ($type == 1) {
                $pojo_no = $gstrec['po_no']; //type=1
                $pojo_date = shownamefromidAlt($con, "created_on", "prj_po_order", "po_no='$pojo_no'");
                $pojo_val = shownamefromidAlt($con, "total_sum_all", "prj_po_order", "po_no='$pojo_no'");
                $mrn_no = $gstrec['mrn_no']; //type=1
                $mrn_dte = $gstrec['mrn_dte']; //type=1
                $mrn_dte = date("d-m-Y", strtotime($mrn_dte));
                $pojo_date = date("d-m-Y", strtotime($pojo_date));
            } else if ($type == 2) {
                $jobid = $gstrec['jobid']; //type=2
                $pojo_no = shownamefromidAlt($con, "jon", "prj_joborder_req", "id=$jobid");
                $pojo_date = shownamefromidAlt($con, "jondt", "prj_joborder_req", "id=$jobid");
                $pojo_val = shownamefromidAlt($con, "SUM(total)", "prj_joborder_req_dtls", "uniqcode IN(SELECT uniqval FROM prj_joborder_req WHERE id=$jobid)");
                $mrn_no = '';
                $mrn_dte = '';
            } else {
                $pojo_no = '';
                $mrn_no = '';
                $mrn_dte = '';
                $pojo_date = '';
                $pojo_val = '';
            }

            $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
            $invamnt = number_format((float)$invamnt, 2, '.', '');
            $organisation = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$org_id");
            $org_gst = shownamefromidAlt($con, "gst_no", "pur_address", "org_id=$org_id AND addrss_type='Billing Address' AND sid=$orgsid AND status='1'");
            $sname = shownamefromidAlt($con, "sname", "prj_state", "id=$orgsid");
            $pname = shownamefromidAlt($con, "pname", "prj_project", "id=$prj_id");
            $spname = shownamefromidAlt($con, "spname", "prj_subproject", "id=$sp_id");
            $createddate = date("d-m-Y", strtotime($createddate));

            $username = ucwords(strtolower($username));
            $pname = ucwords(strtolower($pname));
            $spname = ucwords(strtolower($spname));

            $lineData = array($slno, $organisation, $createddate, $invoice_no, $username, $gstno, $invtype, $taxableamnt, $igst18, $igst28, $igst5, $igst12, $cgst14, $sgst14, $cgst25, $sgst25, $cgst9, $sgst9, $cgst6, $sgst6, $cgst15, $sgst15, $tcs, '', $invamnt, $sname, $org_gst, $pname, $spname, $pojo_no, $pojo_date, $pojo_val, $mrn_no, $mrn_dte, '');
            fputcsv($file, $lineData);
        }
    } else if ($_POST['action'] == "gstoutreg_exp2csv") {
        $fromdt = $_POST['fromdt'];
        $todt = $_POST['todt'];
        $srch_org_id = $_POST['srch_org_id'];
        $srch_head = $_POST['srch_head'];
        //$srch_prj=$_POST['srch_prj'];
        //$srch_subprj=$_POST['srch_subprj'];
        $srch_user = $_POST['srch_user'];
        //$srch_orst=$_POST['srch_orst'];
        $bilfmid = $_POST['bilfmid'];
        $biltoid = $_POST['biltoid'];

        //echo"<pre>";print_r($_POST);echo"</pre>";exit();

        $edt = date('Y-m-d');
        $edt_b41month = date('Y-m-d', strtotime('-30 day', strtotime($edt)));
        $cy = date('Y');

        if (isset($_POST['fromdt']) && $_POST['fromdt'] != '' && isset($_POST['todt']) && $_POST['todt'] != '') {
            $fromdt = $_POST['fromdt'];
            $todt = $_POST['todt'];
        } else {
            $fromdt = $edt_b41month;
            $todt = $edt;
        }
        $dtstmt = "createddate BETWEEN '$fromdt' AND '$todt'";

        if (isset($_POST['srch_org_id']) && $_POST['srch_org_id'] != '') {
            $srch_org_id = $_POST['srch_org_id'];
            if ($srch_org_id == 1000) {
                $orgstmt = "";
                $organisation = "All";
            } else {
                $orgstmt = "AND org_id=$srch_org_id";
                $organisation = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$srch_org_id");
            }
        } else $orgstmt = "";

        if (isset($_POST['srch_head']) && $_POST['srch_head'] != '') {
            $srch_head = $_POST['srch_head'];
            if ($srch_head == 1000) {
                $typestmt = "";
                $typename = "All";
            } else {
                $typestmt = "AND type=$srch_head";
                if ($srch_head == 11) $typename = "CRM WTP";
                else if ($srch_head == 2) $typename = "Credit Note";
            }
        } else $typestmt = "";

        if (isset($_POST['bilfmid']) && $_POST['bilfmid'] != '') {
            $bilfmid = $_POST['bilfmid'];
            if ($bilfmid == 1000) {
                $bilfmstmt = "";
                //$orstname="All";
            } else {
                $bilfmstmt = "AND bilfmid=$bilfmid";
                //$orstname=shownamefromidAlt($con,"sname","prj_state","id=$srch_orst");
            }
        } else $bilfmstmt = "";

        if (isset($_POST['biltoid']) && $_POST['biltoid'] != '') {
            $biltoid = $_POST['biltoid'];
            if ($biltoid == 1000) {
                $biltostmt = "";
                //$orstname="All";
            } else {
                $biltostmt = "AND biltoid=$biltoid";
                //$orstname=shownamefromidAlt($con,"sname","prj_state","id=$srch_orst");
            }
        } else $biltostmt = "";

        if (isset($_POST['srch_user']) && $_POST['srch_user'] != '') {
            $srch_user = $_POST['srch_user'];
            if ($srch_user == 1000) {
                $userstmt = "";
                $username = "All";
            } else {
                $userstmt = "AND username='$srch_user'";
                $username = $srch_user;
            }
        } else $userstmt = "";

        /*if(isset($_POST['srch_orst']) && $_POST['srch_orst']!=''){
            $srch_orst=$_POST['srch_orst'];    
            if($srch_orst==1000){
               $orststmt="";
               $orstname="All";
            }else{
               $orststmt="AND orgsid=$srch_orst";
               $orstname=shownamefromidAlt($con,"sname","prj_state","id=$srch_orst");
            }
        }else $orststmt="";*/

        $gstres = $con->query("SELECT * FROM (
            (SELECT 2 AS type, b.id, b.to_org_id AS org_id, b.creditnote_no AS invoice_no, b.dispatch_id AS mrn_no, b.cust_id AS userid, d.companynm AS username, d.bilstate AS bilfmid, b.head_id AS user_type, MAX(c.igst) AS igst, MAX(c.cgst) AS cgst, MAX(c.sgst) AS sgst, NULL as totigst, NULL AS totcgst, NULL AS totsgst, (b.total_amt * -1) AS invamnt, (SUM(c.ret_qty_amt) * -1) AS taxableamnt, (SUM(c.ret_qty_amt)-b.total_amt) AS opgst, b.return_date AS createddate, 'Credit Note' AS invtype, NUll AS po_no, d.gstin AS gstno, f.sid AS biltoid, NULL AS po_date, NULL AS po_amount FROM credit_notes b RIGHT JOIN credit_notes_items c ON b.id=c.creditnote_id LEFT JOIN pur_address f ON b.org_add_id=f.id LEFT JOIN fin_customers d ON b.cust_id=d.id WHERE b.status=1 GROUP BY type, b.id)
            UNION ALL
            (SELECT 11 AS type, a.id, c.organisation, a.invoice_no, NULL AS mrn_no, a.customer AS userid, b.companynm AS username, f.sid AS bilfmid, NULL AS user_type, MAX(d.igst) AS igst, MAX(d.cgst) AS cgst, MAX(d.sgst) AS sgst, NULL as totigst, NULL AS totcgst, NULL AS totsgst, a.challan_amount AS invamnt, SUM(d.rate*e.dispatch_qty) AS taxableamnt, 1 AS opgst, a.invoice_date AS createddate, 'CRM WTP' AS invtype, c.po_no, b.gstin AS gstno, b.bilstate AS biltoid, c.po_date, c.po_amount FROM dd_crmwtp_dispatch_details a LEFT JOIN fin_customers b ON a.customer=b.id LEFT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN dd_crmwtp_po_items d ON d.po_id=c.id LEFT JOIN dd_crmwtp_dispatch_items e ON e.dispatch_id=a.id LEFT JOIN pur_address f ON c.company_address=f.id WHERE d.material_id=e.material_id AND a.invoice_no!='' AND a.dispatch_status=3 GROUP BY type, a.id)
        ) results
        WHERE $dtstmt $orgstmt $typestmt $userstmt $bilfmstmt $biltostmt AND opgst!=0 ORDER BY createddate ASC");

        // print_r($_POST);
        // echo"<br>$dtstmt $orgstmt $typestmt $userstmt $bilfmstmt $biltostmt";
        // echo"<br>12333";exit();

        //=========total=============
        $tot_taxableamnt = 0;
        $tot_invamnt = 0;
        $tot_igst5 = 0;
        $tot_igst12 = 0;
        $tot_igst18 = 0;
        $tot_cgst25 = 0;
        $tot_cgst9 = 0;
        $tot_cgst6 = 0;
        $tot_sgst25 = 0;
        $tot_sgst9 = 0;
        $tot_sgst6 = 0;
        while ($gstdtl = $gstres->fetch_assoc()) {
            $tot_taxableamnt += $taxableamnt = $gstdtl['taxableamnt'];
            $tot_invamnt += $invamnt = $gstdtl['invamnt'];

            $type = $gstdtl['type'];
            $user_type = $gstdtl['user_type'];
            $opgst = $gstdtl['opgst'];
            $igst = $gstdtl['igst'];
            $cgst = $gstdtl['cgst'];
            $sgst = $gstdtl['sgst'];
            // $totigst=$gstdtl['totigst'];
            // $totcgst=$gstdtl['totcgst'];
            // $totsgst=$gstdtl['totsgst'];

            if ($type == 2) {
                if ($igst > 0) $totigst = $opgst;
                else if ($cgst > 0) {
                    $totcgst = $totsgst = $opgst / 2;
                }
            } else if ($type == 11) {
                if ($igst > 0) $totigst = $invamnt - $taxableamnt;
                else if ($cgst > 0) {
                    $totcgst = $totsgst = ($invamnt - $taxableamnt) / 2;
                }
            }

            if ($igst == 5) $tot_igst5 += $totigst;
            if ($igst == 12) $tot_igst12 += $totigst;
            if ($igst == 18) $tot_igst18 += $totigst;
            if ($cgst == 2.5) $tot_cgst25 += $totcgst;
            if ($cgst == 9) $tot_cgst9 += $totcgst;
            if ($cgst == 6) $tot_cgst6 += $totcgst;
            if ($sgst == 2.5) $tot_sgst25 += $totsgst;
            if ($sgst == 9) $tot_sgst9 += $totsgst;
            if ($sgst == 6) $tot_sgst6 += $totsgst;
        }
        $tot_taxableamnt = number_format((float)$tot_taxableamnt, 2, '.', '');
        $tot_igst5 = number_format((float)$tot_igst5, 2, '.', '');
        $tot_igst12 = number_format((float)$tot_igst12, 2, '.', '');
        $tot_igst18 = number_format((float)$tot_igst18, 2, '.', '');
        $tot_cgst25 = number_format((float)$tot_cgst25, 2, '.', '');
        $tot_sgst25 = number_format((float)$tot_sgst25, 2, '.', '');
        $tot_cgst9 = number_format((float)$tot_cgst9, 2, '.', '');
        $tot_sgst9 = number_format((float)$tot_sgst9, 2, '.', '');
        $tot_cgst6 = number_format((float)$tot_cgst6, 2, '.', '');
        $tot_sgst6 = number_format((float)$tot_sgst6, 2, '.', '');
        $tot_invamnt = number_format((float)$tot_invamnt, 2, '.', '');
        //=========total=============
        $gstres->data_seek(0);


        $lineData1 = array("", "", "", "", "", "", "TOTAL", $tot_taxableamnt, $tot_igst5, $tot_igst12, $tot_igst18, $tot_cgst25, $tot_sgst25, $tot_cgst9, $tot_sgst9, $tot_cgst6, $tot_sgst6, $tot_invamnt, "", "", "", "", "");
        $lineData2 = array("S/N", "Organisation", "Date", "Client Name", "Voucher Type", "Invoice No.", "Party GSTIN", "Basic", "IGST 5%", "IGST 12%", "IGST 18%", "CGST 2.5%", "SGST 2.5%", "CGST 9%", "SGST 9%", "CGST 6%", "SGST 6%", "Total", "Project", "Sub Project", "Bill From", "Bill To", "Organisation GST");

        $filename = "gst_op_register_" . time() . ".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

        while ($gstrec = $gstres->fetch_assoc()) {
            $slno++;
            $id = $gstrec['id'];
            $type = $gstrec['type'];
            $org_id = $gstrec['org_id'];
            $createddate = $gstrec['createddate'];
            $invoice_no = $gstrec['invoice_no'];
            $userid = $gstrec['userid'];
            $username = $gstrec['username'];
            $user_type = $gstrec['user_type'];
            $gstno = $gstrec['gstno'];
            $opgst = $gstrec['opgst'];

            $invtype = $gstrec['invtype'];
            $invamnt = $gstrec['invamnt'];
            $taxableamnt = $gstrec['taxableamnt'];
            $igst = $gstrec['igst'];
            $cgst = $gstrec['cgst'];
            $sgst = $gstrec['sgst'];
            // $totigst=$gstrec['totigst'];
            // $totcgst=$gstrec['totcgst'];
            // $totsgst=$gstrec['totsgst'];
            $bilfmid = $gstrec['bilfmid'];
            $biltoid = $gstrec['biltoid'];

            if ($type == 2) {
                if ($igst > 0) $totigst = $opgst;
                else if ($cgst > 0) {
                    $totcgst = $totsgst = $opgst / 2;
                }
                $orgsid = $biltoid;
            } else if ($type == 11) {
                if ($igst > 0) $totigst = $invamnt - $taxableamnt;
                else if ($cgst > 0) {
                    $totcgst = $totsgst = ($invamnt - $taxableamnt) / 2;
                }
                $orgsid = $bilfmid;
            }

            if ($igst == 5) $igst5 = $totigst;
            else $igst5 = '';
            if ($igst == 12) $igst12 = $totigst;
            else $igst12 = '';
            if ($igst == 18) $igst18 = $totigst;
            else $igst18 = '';
            if ($cgst == 2.5) $cgst25 = $totcgst;
            else $cgst25 = '';
            if ($cgst == 9) $cgst9 = $totcgst;
            else $cgst9 = '';
            if ($cgst == 6) $cgst6 = $totcgst;
            else $cgst6 = '';
            if ($sgst == 2.5) $sgst25 = $totsgst;
            else $sgst25 = '';
            if ($sgst == 9) $sgst9 = $totsgst;
            else $sgst9 = '';
            if ($sgst == 6) $sgst6 = $totsgst;
            else $sgst6 = '';

            $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
            $invamnt = number_format((float)$invamnt, 2, '.', '');
            $organisation = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$org_id");
            $org_gst = shownamefromidAlt($con, "gst_no", "pur_address", "org_id=$org_id AND addrss_type='Billing Address' AND sid=$orgsid AND status='1'");
            $bilfmname = shownamefromidAlt($con, "sname", "prj_state", "id=$bilfmid");
            $biltoname = shownamefromidAlt($con, "sname", "prj_state", "id=$biltoid");
            //$pname=shownamefromidAlt($con,"pname","prj_project","id=$prj_id");
            //$spname=shownamefromidAlt($con,"spname","prj_subproject","id=$sp_id");
            $createddate = date("d-m-Y", strtotime($createddate));

            $username = ucwords(strtolower($username));
            $bilfmname = ucwords(strtolower($bilfmname));
            $biltoname = ucwords(strtolower($biltoname));

            $lineData = array($slno, $organisation, $createddate, $username, $invtype, $invoice_no, $gstno, $taxableamnt, $igst5, $igst12, $igst18, $cgst25, $sgst25, $cgst9, $sgst9, $cgst6, $sgst6, $invamnt, '', '', $bilfmname, $biltoname, $org_gst);
            fputcsv($file, $lineData);
        }
    }

    //============csv================
    if ($file) {
        fclose($file);
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=" . $filename);
        header("Content-Type: application/csv");
        readfile($filename);
        unlink($filename);
        exit();
    }
    //============csv================
}
