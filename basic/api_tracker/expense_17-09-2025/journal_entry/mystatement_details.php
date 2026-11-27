<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
$data = json_decode(file_get_contents("php://input"));

// Helper function to fetch a field from a table
function shownamefromidAlt($fieldname, $table, $where) {
    global $con;
    $qry = "SELECT $fieldname FROM $table WHERE $where";
    $result = mysqli_query($con, $qry);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row[$fieldname];
    }
    return '';
}

// Helper function to fetch records (used in adjustment entry)
function getRecordsfromDatabase($fields, $table, $where, $order = "", $limit = "") {
    global $con;
    $sql = "SELECT $fields FROM $table WHERE $where";
    if (!empty($order)) $sql .= " ORDER BY $order";
    if (!empty($limit)) $sql .= " LIMIT $limit";
    return mysqli_query($con, $sql);
}

// Main ledger fetch function
function getEmpLedgerstatement($from_date, $to_date, $orgns, $cust_id) {
    global $con;

    $fromdate = date("d-m-Y", strtotime($from_date));
    $todate = date("d-m-Y", strtotime($to_date));
    $companynm = shownamefromidAlt("fullname", "mstr_emp", "id=$cust_id");

    if ($orgns == 1000) {
        $orgstmt1 = $orgstmt2 = $orgstmt4 = $orgstmt5 = $orgstmt6 = "";
        $opnbalamt = shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=78 AND opnbal_date<'$from_date'");
        $organisation = "All";
    } else {
        $orgstmt1 = "AND a.org_id=$orgns";
        $orgstmt2 = "AND a.organisation=$orgns";
        $orgstmt4 = "AND orgnsn=$orgns";
        $orgstmt5 = "AND a.orgnsn_name=$orgns";
        $orgstmt6 = "AND b.organisation=$orgns";
        $opnbalamt = shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=78 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
        $organisation = shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }

    $opening_balamnt = $opnbalamt ?: 0;
    $ledg_array = [];

    $qry = "SELECT * FROM (
									    	(SELECT 1 AS type, a.id, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate, NULL AS invtype, NULL AS particulars 
									    	FROM exp_journal_entry a 
									    	RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id
									    	WHERE a.finl_aprvl='1' $orgstmt2 AND a.employee_name=$cust_id)
									    	UNION ALL
									    	(SELECT 2 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' AND a.expense_reasons=78 $orgstmt6 AND a.expense_reasons_subgroup=$cust_id)
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=1 AND nm=$cust_id))
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=2 AND nm=$cust_id))
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit' AND b.expns_for=$cust_id)
										    UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit' AND b.expns_for=$cust_id)
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=78)
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=78)
									    	UNION ALL
									    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
									    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
									    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
									    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt4 AND opnbalfor=78 AND seltypname=$cust_id AND opnbal_date>='$fromdate')
									) results
									ORDER BY createddate ASC";

    $ledgrres = mysqli_query($con, $qry);
    if (!$ledgrres) return json_encode(["error" => mysqli_error($con)]);

    while ($ledg = mysqli_fetch_assoc($ledgrres)) {
        $adjid = $ledg['id'];
        $aeinvtyp = $ledg['invtype'];
        $aesupid = $ledg['particulars'];

        if ($ledg['type'] == 5) {
            if (!is_null($ledg['dr']) && shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1") > 1) {
                $ledg['dr'] = shownamefromidAlt("SUM(dbt)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=78 AND nm=$cust_id");
            } elseif (!is_null($ledg['cr']) && shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2") > 1) {
                $ledg['cr'] = shownamefromidAlt("SUM(crdt)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=78 AND nm=$cust_id");
            }

            $supplier_name = '';
            $subtypeqry = getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
            if ($subtypeqry && $subtypeqry->num_rows > 0) {
                $row = $subtypeqry->fetch_assoc();
                if ($row['col_nm'] && $row['lnkwith']) {
                    $supplier_name = shownamefromidAlt($row['col_nm'], $row['lnkwith'], "id=$aesupid");
                    $supplier_name = ucwords(strtolower($supplier_name));
                }
            }
            $ledg['particular_name'] = $supplier_name;
        } elseif ($ledg['type'] == 2) {
            $ledg['particular_name'] = shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
        } elseif ($ledg['type'] == 6) {
            $ledg['particular_name'] = shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");
        }

        $dr = floatval($ledg['dr']);
        $cr = floatval($ledg['cr']);
        $ledg['bal'] = $opening_balamnt + $cr - $dr;
        $opening_balamnt = $ledg['bal'];
        $ledg_array[] = $ledg;
    }

    $filter_ledg_array = array_filter($ledg_array, function($entry) use ($from_date, $to_date) {
        $created = strtotime($entry['createddate']);
        return $created >= strtotime($from_date) && $created <= strtotime($to_date);
    });

    $ob = $opening_balamnt;
    foreach ($ledg_array as $entry) {
        if (strtotime($entry['createddate']) < strtotime($from_date)) {
            $ob = $entry['bal'];
        }
    }

    return json_encode([
        "fromdate" => $fromdate,
        "todate" => $todate,
        "organisation" => $organisation,
        "companynm" => $companynm,
        "ob" => number_format((float)$ob, 2, '.', ''),
        "filter_ledg_array" => array_values($filter_ledg_array)
    ]);
}

// Input
$from_date = $data->from_date;
$to_date = $data->to_date;
$orgns = $data->orgns;
$cust_id = $data->cust_id;

// Output response
$response = [];
$response1 = [];

$en_ledgdtls = getEmpLedgerstatement($from_date, $to_date, $orgns, $cust_id);
$ledgdtls = json_decode($en_ledgdtls, true);
$companynm = $ledgdtls['companynm'];
$organisation=$ledgdtls['organisation'];
$fromdate=$ledgdtls['fromdate'];
$todate=$ledgdtls['todate'];
$period = $fromdate.' to '.$todate;
$ob=$ledgdtls['ob'];

if (isset($ledgdtls['filter_ledg_array'])) {
    $all_dr = $all_cr = 0;
    $rows = [];

    foreach ($ledgdtls['filter_ledg_array'] as $custrec) {
        $dr = floatval($custrec['dr']);
        $cr = floatval($custrec['cr']);
        $balance = floatval($custrec['bal']);
        $type = $custrec['type'];
        $id = $custrec['id'];
        $all_dr += $dr;
        $all_cr += $cr;

        $rows[] = [
            "created_date" => date("d-m-Y", strtotime($custrec['createddate'])),
            "reference" => $custrec['invoice_no'],
            "particular_name" => $custrec['particular_name'],
            "dr" => number_format($dr, 2),
            "cr" => number_format($cr, 2),
            "balance" => number_format($balance, 2),
            "type"=>$type,
            "id"=>$id,
            "value"=>"4"
        ];
    }

    $response[] = [
        "employee_name" => $companynm,
        "organisation" => $organisation,
        "period" => $period,
        "opening_balance" => $ob,
        "all_details" => $rows,
        "total_dr" => number_format($all_dr, 2),
        "total_cr" => number_format($all_cr, 2),
        "total_balance" => number_format(end($ledgdtls['filter_ledg_array'])['bal'], 2)
    ];

    $response1['status'] = 'success';
    $response1['my_statement'] = $response;
} else {
    $response1['status'] = 'failed';
    $response1['my_statement'] = [];
}

echo json_encode($response1);
?>
