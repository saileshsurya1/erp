<?php
if (!isset($con)) {
    require_once('../../auth.php');
    require_once('../../config.php');
}

function timeAgoFull($datetime){
    if (empty($datetime)) return '';

    $created = new DateTime($datetime);
    $now     = new DateTime();
    $diff = $created->diff($now);
    $result = [];

    if ($diff->y > 0) {
        $result[] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
    }
    if ($diff->m > 0) {
        $result[] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
    }
    if ($diff->d > 0) {
        $result[] = $diff->d . ' day' . ($diff->d > 1 ? 's' : '');
    }

    if (empty($result)) {
        return 'Today';
    }

    return implode(' ', $result) . ' ago';
}

function getDebtorCreditLimitDetails($con, $cust_id) {
    $today = date('Y-m-d');
    $sql = "SELECT id, cust_amount, fromdt, todt_Expdt FROM ddcrm_credit_lmt_cust WHERE status = '1' AND cust_id = '$cust_id' ORDER BY id DESC LIMIT 1";
    $query = mysqli_query($con, $sql);
    $credit_limit = 0;
    $limit_id = '';

    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_object($query);
        if ($today >= $row->fromdt && $today <= $row->todt_Expdt) {
            $credit_limit = (float)$row->cust_amount;
            $limit_id = $row->id;
        }
        mysqli_free_result($query);
    }

    return [
        'amount' => $credit_limit,
        'id' => $limit_id
    ];
}

function getInprocessAmountValue($con, $customer_id) {
    $customer_id = (int)$customer_id;
    $sql = "SELECT 
                (
                    SELECT SUM(
                        (s.qty_apprv - IFNULL(di.total_dispatch,0)) * (s.tat_amt / s.qty_apprv)
                    )
                    FROM dd_crmwtp_soitems s
                    LEFT JOIN (
                        SELECT di.do_id, di.material_id, SUM(di.dispatch_qty) AS total_dispatch
                        FROM dd_crmwtp_dispatch_items di
                        JOIN dd_crmwtp_dispatch_details d ON di.dispatch_id = d.id
                        WHERE d.dispatch_status = 1
                        GROUP BY di.do_id, di.material_id
                    ) di ON s.so_id = di.do_id AND s.material_id = di.material_id
                    WHERE s.so_id IN (
                        SELECT id FROM dd_crmwtp_solist WHERE customer_id = $customer_id AND so_status IN (1,0)
                    )
                    AND (s.qty_apprv - IFNULL(di.total_dispatch,0)) > 0
                ) AS inprocess_amount";
    $result = mysqli_query($con, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        return (float)($row['inprocess_amount'] ?? 0);
    }
    return 0;
}

function getDebitCreditBalanceValue($con, $customer_id) {
    $customer_id = (int)$customer_id;
    $sql = "SELECT
                r.userid AS customer_id,
                COALESCE(SUM(COALESCE(r.dr, 0)), 0) AS total_debit,
                COALESCE(SUM(COALESCE(r.cr, 0)), 0) AS total_credit,
                COALESCE(SUM(COALESCE(r.cr, 0)), 0) - COALESCE(SUM(COALESCE(r.dr, 0)), 0) AS closing_balance
            FROM (
                (SELECT a.customer AS userid, NULL AS cr, a.challan_amount AS dr FROM dd_crmwtp_dispatch_details a RIGHT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN fin_customers d ON d.id=a.customer WHERE a.invoice_no!='' AND d.cust_status='1' AND a.dispatch_status='1' AND a.customer = $customer_id)
                UNION ALL
                (SELECT b.cust_id AS userid, b.total_amt AS cr, NULL AS dr FROM credit_notes b LEFT JOIN fin_customers d ON d.id=b.cust_id WHERE b.status='1' AND d.cust_status='1' AND b.cust_id = $customer_id)
                UNION ALL
                (SELECT a.expense_reasons_subgroup AS userid, NULL AS cr, a.amount AS dr FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN fin_customers d ON d.id=a.expense_reasons_subgroup WHERE b.apprvl_stg='6' AND d.cust_status='1' AND b.finl_aprvl='1' AND a.expense_reasons=11 AND a.expense_reasons_subgroup = $customer_id)
                UNION ALL
                (SELECT c.nm AS userid, NULL AS cr, c.dbt AS dr FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN fin_customers d ON c.nm=d.id WHERE a.status=1 AND c.dc_typ=1 AND c.inv_typ=11 AND c.nm = $customer_id)
                UNION ALL
                (SELECT c.nm AS userid, c.crdt AS cr, NULL AS dr FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN fin_customers d ON c.nm=d.id WHERE a.status=1 AND c.dc_typ=2 AND c.inv_typ=11 AND c.nm = $customer_id)
                UNION ALL
                (SELECT b.clientnm AS userid, c.transac_amt AS cr, NULL AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' AND a.trnsc_type='Credit' AND b.debtor_typ='11' AND b.clientnm = $customer_id)
                UNION ALL
                (SELECT b.clientnm AS userid, NULL AS cr, c.transac_amt AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' AND a.trnsc_type='Debit' AND b.debtor_typ='11' AND b.clientnm = $customer_id)
                UNION ALL
                (SELECT b.particlr AS userid, c.transac_amt AS cr, NULL AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=11 AND b.particlr = $customer_id)
                UNION ALL
                (SELECT b.particlr AS userid, NULL AS cr, c.transac_amt AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=11 AND b.particlr = $customer_id)
                UNION ALL
                (SELECT a.penalty_hldr_name AS userid, NULL AS cr, a.total_pnlty_impse AS dr FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status='1' AND d.cust_status='1' AND a.party_name=11 AND a.penalty_hldr_name = '$customer_id')
                UNION ALL
                (SELECT a.penalty_hldr_name AS userid, f.wvoff_rqst_amnt AS cr, NULL AS dr FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = 11 LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status='1' AND d.cust_status='1' AND a.penalty_hldr_name = '$customer_id')
                UNION ALL
                (SELECT a.seltypname AS userid, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id=a.seltypname WHERE a.status='1' AND d.cust_status='1' AND a.opnbalfor=11 AND a.seltypname = $customer_id AND a.opnbal_date >= '2026-01-01')
            ) r
            GROUP BY r.userid";
    $result = mysqli_query($con, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        return (float)($row['closing_balance'] ?? 0);
    }
    return 0;
}

function formatDrCrValue($amount) {
    $amount = (float)$amount;
    if ($amount > 0) {
        return number_format($amount, 2) . ' Cr';
    }
    if ($amount < 0) {
        return number_format(abs($amount), 2) . ' Dr';
    }
    return '0';
}

function formatCustomerBalanceValue($amount) {
    $amount = (float)$amount;
    return ($amount < 0 ? '-' : '') . number_format(abs($amount), 2) . ($amount < 0 ? ' Dr' : ' Cr');
}

if (isset($_POST['batch_debtor_data'])) {
    error_log('batch_debtor_data called with: ' . json_encode($_POST['batch_debtor_data']));
    
    $customerIds = $_POST['batch_debtor_data'];
    $rows = [];
    
    if (empty($customerIds)) {
        error_log('No customer IDs provided');
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'No customer IDs provided']);
        exit();
    }
    
    foreach ($customerIds as $customerId) {
        $customerId = (int)$customerId;
        if ($customerId <= 0) {
            error_log("Invalid customer ID: $customerId");
            continue;
        }
        
        error_log("Processing customer ID: $customerId");
        
        $creditLimitDetails = getDebtorCreditLimitDetails($con, $customerId);
        $creditLimit = (float)($creditLimitDetails['amount'] ?? 0);
        $limitId = $creditLimitDetails['id'] ?? '';
        
        $closingBalance = getDebitCreditBalanceValue($con, $customerId);
        $inprocessAmount = getInprocessAmountValue($con, $customerId);
        
        error_log("Customer $customerId: credit_limit=$creditLimit, closing_balance=$closingBalance, inprocess=$inprocessAmount");
        
        $records = [];
        $inprocessSql = "SELECT 
                          di.do_id,
                          SUM(di.dispatch_qty) AS total_dispatch,
                          s.qty_apprv,
                          s.tat_amt
                        FROM dd_crmwtp_soitems s
                        LEFT JOIN (
                          SELECT di.do_id, di.material_id, SUM(di.dispatch_qty) AS total_dispatch
                          FROM dd_crmwtp_dispatch_items di
                          JOIN dd_crmwtp_dispatch_details d ON di.dispatch_id = d.id
                          WHERE d.dispatch_status = 1
                          GROUP BY di.do_id, di.material_id
                        ) di ON s.so_id = di.do_id AND s.material_id = di.material_id
                        WHERE s.so_id IN (
                          SELECT id FROM dd_crmwtp_solist WHERE customer_id = $customerId AND so_status IN (1,0)
                        )
                        AND (s.qty_apprv - IFNULL(di.total_dispatch,0)) > 0
                        GROUP BY di.do_id";
        $inprocessRes = mysqli_query($con, $inprocessSql);
        if (!$inprocessRes) {
            error_log("Inprocess query failed for customer $customerId: " . mysqli_error($con));
        }
        if ($inprocessRes && mysqli_num_rows($inprocessRes) > 0) {
            while ($rec = mysqli_fetch_assoc($inprocessRes)) {
                $pendingQty = $rec['qty_apprv'] - (float)($rec['total_dispatch'] ?? 0);
                $amount = $pendingQty * ($rec['tat_amt'] / $rec['qty_apprv']);
                $records[] = [
                    'do_id' => $rec['do_id'],
                    'amount' => $amount
                ];
            }
            mysqli_free_result($inprocessRes);
        }
        
        $rows[] = [
            'customer_id' => $customerId,
            'credit_limit' => $creditLimit,
            'limit_id' => $limitId,
            'closing_balance' => $closingBalance,
            'total_inprocessamt' => $inprocessAmount,
            'records' => $records
        ];
    }
    
    error_log('Returning ' . count($rows) . ' rows');
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'rows' => $rows]);
    exit();
}
