<?php
ob_start();
error_reporting(1); //Supress error messages
date_default_timezone_set("Asia/Kolkata");

//==========enc==========
$enc_ciphering = "AES-128-CTR";
$enc_options = 0;
$enc_iv = '36807291011121';
$enc_key = "qTRyshkFighvZodks";
//==========enc==========

class Dbfunctions
{

    public $mysqli;
    public function __construct($con)
    {
        $this->mysqli = $con;
    }

    // ========================================================================
    // FUNCTION 1: Calculates and Returns the Actual Credit/Debit Balances
    // ========================================================================
    public function getSinglePartyBalances($con, $partyJsonArray, $fdts = '1999-12-31')
    {
        $total_cr = 0;
        $total_dr = 0;

        $roles = json_decode($partyJsonArray, true);
        if (empty($roles)) {
            return ['cr' => 0, 'dr' => 0, 'bal' => 0];
        }

        foreach ($roles as $subtype => $custid) {
            $custid = mysqli_real_escape_string($con, $custid);
            $subtype = (int)$subtype;
            $sql = "";

            // MAGIC KEY: Fetch the 'lnkwith' to safely route the logic!
            $lnkwith = "";
            $head_query = mysqli_query($con, "SELECT lnkwith FROM fin_grouping_subtype WHERE id = '$subtype'");
            if ($head_query && $row = mysqli_fetch_assoc($head_query)) {
                $lnkwith = trim($row['lnkwith']);
            }

            if ($subtype == 1) {
                // 1. STRICT SUPPLIER CALCULATIONS
                $sql = "
                    SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (
                        SELECT SUM(y.actl_tot) AS cr, 0 AS dr FROM fin_inv_proc_supplier x INNER JOIN fin_inv_proc_supplier_tcs y ON x.id=y.sup_id WHERE x.apv_status='1' AND x.suplr_id='$custid' GROUP BY x.id
                        UNION ALL SELECT SUM(x.totinvoiceAmnt), 0 FROM fin_inv_proc_supplier_SHMRN x WHERE x.status='1' AND x.suplr_id='$custid'
                        UNION ALL SELECT 0, SUM(x.total_amt) FROM debit_notes x INNER JOIN debit_note_items y ON x.id=y.debitnote_id WHERE x.status='1' AND x.user_type=1 AND x.user_id='$custid' GROUP BY y.debitnote_id
                        UNION ALL SELECT 0, SUM(y.amount) FROM exp_journal_entry x INNER JOIN exp_journal_expenditure y ON x.id=y.journal_id WHERE x.finl_aprvl='1' AND y.expense_reasons=1 AND y.expense_reasons_subgroup='$custid'
                        UNION ALL SELECT 0, SUM(y.dbt) FROM adjustment_entry x INNER JOIN adjustment_entry_details y ON x.id=y.adj_id WHERE x.status='1' AND y.dc_typ=1 AND y.inv_typ=1 AND y.nm='$custid'
                        UNION ALL SELECT SUM(y.crdt), 0 FROM adjustment_entry x INNER JOIN adjustment_entry_details y ON x.id=y.adj_id WHERE x.status='1' AND y.dc_typ=2 AND y.inv_typ=1 AND y.nm='$custid'
                        UNION ALL SELECT 0, SUM(z.amount) FROM fin_rxil_bankerupdate x INNER JOIN fin_rxil_discounting y ON x.request_no=y.id INNER JOIN fin_rxil_discounting_details z ON y.id = z.discounting_id WHERE x.status='1' AND z.invoice_type=1 AND z.invoice_name='$custid'
                        UNION ALL SELECT 0, SUM(x.reqAmount) FROM fin_direct_payments x WHERE x.status='1' AND x.paymentType_code IN ('2','5') AND x.paymentLdrHdId=1 AND x.paymentLedgerTo_no='$custid'
                        UNION ALL SELECT 0, SUM(x.total_pnlty_impse) FROM prj_penalty_dtls x WHERE x.status='1' AND x.party_name=1 AND x.penalty_hldr_name='$custid'
                        UNION ALL SELECT SUM(x.wvoff_rqst_amnt), 0 FROM prj_waveoff x INNER JOIN prj_penalty_dtls y ON x.pnlty_id=y.id WHERE x.status='1' AND y.party_name=1 AND y.penalty_hldr_name='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.suplrnm='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.suplrnm='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 AND b.particlr='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 AND b.particlr='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') AND b.payment_creditor='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') AND b.payment_creditor='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' AND b.chqclient='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' AND b.chqclient='$custid'
                        UNION ALL SELECT SUM(CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status='1' AND a.opnbalfor=1 AND a.opnbal_date>='$fdts' AND a.seltypname='$custid'
                    ) AS sums
                ";
            }
            else if ($subtype == 2) {
                // 2. STRICT VENDOR CALCULATIONS
                $sql = "
                    SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (
                        SELECT SUM(b.totl) AS cr, 0 AS dr FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id WHERE a.status = '1' AND a.vendornm='$custid' GROUP BY a.id
                        UNION ALL SELECT 0, SUM(b.total_amt) FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 2 AND b.status = 1 AND b.user_id='$custid' GROUP BY c.debitnote_id
                        UNION ALL SELECT 0, SUM(a.amount) FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' AND a.expense_reasons_subgroup='$custid'
                        UNION ALL SELECT 0, SUM(a.trspamnt) FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id WHERE a.status = '1' AND a.is_tds = 1 AND a.vendornm='$custid' GROUP BY a.id
                        UNION ALL SELECT 0, SUM(c.dbt) FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 1 AND c.inv_typ = 2 AND c.nm='$custid'
                        UNION ALL SELECT SUM(c.crdt), 0 FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 2 AND c.inv_typ = 2 AND c.nm='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Credit' AND b.vndrnm='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Debit' AND b.vndrnm='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND b.particlr='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND b.particlr='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') AND b.payment_creditor='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') AND b.payment_creditor='$custid'
                        UNION ALL SELECT 0, SUM(c.amount) FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id WHERE a.status = '1' AND c.invoice_type='2' AND c.invoice_name='$custid'
                        UNION ALL SELECT 0, SUM(x.reqAmount) FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') AND x.paymentLedgerTo_no='$custid'
                        UNION ALL SELECT 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.party_name='2' AND a.status='1' AND a.penalty_hldr_name='$custid'
                        UNION ALL SELECT SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' WHERE f.status='1' AND a.penalty_hldr_name='$custid'
                        UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = 2 AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid'
                    ) AS sums
                ";
            }
            else if ($subtype == 3) {
                // 3. STRICT TRANSPORTER CALCULATIONS
                $sql = "
                    SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (
                        SELECT SUM(b.totalamnt) AS cr, 0 AS dr FROM transport_entry a RIGHT JOIN transport_details b ON a.id = b.trans_inv_id WHERE a.status = '1' AND a.transporter='$custid' GROUP BY a.id
                        UNION ALL SELECT 0, SUM(b.total_amt) FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 3 AND b.status = 1 AND b.user_id='$custid' GROUP BY b.user_id
                        UNION ALL SELECT 0, SUM(a.amount) FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = 3 AND a.expense_reasons_subgroup='$custid'
                        UNION ALL SELECT 0, SUM(c.dbt) FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 1 AND c.inv_typ = 3 AND c.nm='$custid'
                        UNION ALL SELECT SUM(c.crdt), 0 FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 2 AND c.inv_typ = 3 AND c.nm='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Credit' AND b.trnsprtrnm='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Debit' AND b.trnsprtrnm='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 3 AND b.particlr='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 3 AND b.particlr='$custid'
                        UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3') AND b.payment_creditor='$custid'
                        UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3') AND b.payment_creditor='$custid'
                        UNION ALL SELECT 0, SUM(c.amount) FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id WHERE a.status = '1' AND c.invoice_type = '3' AND c.invoice_name='$custid'
                        UNION ALL SELECT 0, SUM(x.reqAmount) FROM `fin_direct_payments` x INNER JOIN prj_transport d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='3' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid'
                        UNION ALL SELECT 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.party_name='3' AND a.status='1' AND a.penalty_hldr_name='$custid'
                        UNION ALL SELECT SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' WHERE f.status='1' AND a.penalty_hldr_name='$custid'
                        UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = 3 AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid'
                    ) AS sums
                ";
            }
            else if ($lnkwith == 'fin_customers' || $lnkwith == 'fin_customer') {
                // 4. DYNAMIC DEBTORS CALCULATIONS (EPC, Manufacturing, etc.)
                $sql = "
                    SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (
                        SELECT 0 AS cr, SUM(b.dbt) AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                        UNION ALL SELECT SUM(b.crdt) AS cr, 0 AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                        UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                        UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(x.reqAmount) AS dr FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='$subtype' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id
                        UNION ALL SELECT 0 AS cr, SUM(a.total_pnlty_impse) AS dr FROM prj_penalty_dtls a WHERE a.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY a.id
                        UNION ALL SELECT SUM(f.wvoff_rqst_amnt) AS cr, 0 AS dr FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id WHERE f.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY f.id
                        UNION ALL SELECT 0 AS cr, SUM(b.amount) AS dr FROM exp_journal_entry a INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$subtype' AND b.expense_reasons_subgroup = '$custid' GROUP BY a.id
                        UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.debtor_typ='$subtype' AND b.clientnm='$custid' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.debtor_typ='$subtype' AND b.clientnm='$custid' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(a.challan_amount) AS dr FROM dd_crmwtp_dispatch_details a INNER JOIN fin_customers d ON a.customer = d.id WHERE a.invoice_no!='' AND a.dispatch_status='1' AND a.customer='$custid' AND d.group_subtype='$subtype' GROUP BY a.id
                        UNION ALL SELECT SUM(b.total_amt) AS cr, 0 AS dr FROM credit_notes b INNER JOIN fin_customers d ON b.cust_id = d.id WHERE b.status='1' AND b.cust_id='$custid' AND d.group_subtype='$subtype' GROUP BY b.id
                        UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END) AS cr, SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) AS dr FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = '$subtype' AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid' GROUP BY a.id
                    ) AS sums
                ";
            }
            else {
                // 5. DYNAMIC CREDITORS CALCULATIONS (Rent, Bill Discounting, Other prj_creditors)
                $sql = "
                    SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (
                        SELECT 0 AS cr, SUM(b.dbt) AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                        UNION ALL SELECT SUM(b.crdt) AS cr, 0 AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                        UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                        UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(x.reqAmount) AS dr FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='$subtype' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id
                        UNION ALL SELECT SUM(b.paid_rent_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '73' AND b.client = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(b.paid_rent_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '73' AND b.client = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                        UNION ALL SELECT SUM(a.value) AS cr, 0 AS dr FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details d ON b.id = d.discounting_id WHERE a.status = '1' AND a.financer_id = '$custid' AND d.invoice_type = '$subtype' GROUP BY a.id
                        UNION ALL SELECT SUM(b.amount) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '141' AND b.financer_id = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(b.amount) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '141' AND b.financer_id = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                        UNION ALL SELECT 0 AS cr, SUM(a.total_pnlty_impse) AS dr FROM prj_penalty_dtls a WHERE a.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY a.id
                        UNION ALL SELECT SUM(f.wvoff_rqst_amnt) AS cr, 0 AS dr FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id WHERE f.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY f.id
                        UNION ALL SELECT 0 AS cr, SUM(b.amount) AS dr FROM exp_journal_entry a INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$subtype' AND b.expense_reasons_subgroup = '$custid' GROUP BY a.id
                        UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END) AS cr, SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) AS dr FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = '$subtype' AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid' GROUP BY a.id
                    ) AS sums
                ";
            }

            if (!empty($sql)) {
                $stmt = mysqli_query($con, $sql);
                if ($stmt && $row = mysqli_fetch_assoc($stmt)) {
                    $total_cr += (float)$row['cr'];
                    $total_dr += (float)$row['dr'];
                }
            }
        }

        return [
            'cr' => $total_cr,
            'dr' => $total_dr,
            'bal' => $total_cr - $total_dr
        ];
    }

    // ========================================================================
    // FUNCTION 2: Returns the RAW SQL STRING for Debugging in phpMyAdmin
    // ========================================================================
    public function getSinglePartySQL($con, $partyJsonArray, $fdts = '1999-12-31')
    {
        $roles = json_decode($partyJsonArray, true);
        if (empty($roles)) {
            return "SELECT 0 AS cr, 0 AS dr;";
        }

        $queries = [];
        foreach ($roles as $subtype => $custid) {
            $custid = mysqli_real_escape_string($con, $custid);
            $subtype = (int)$subtype;

            // Fetch the 'lnkwith' to route logic
            $lnkwith = "";
            $head_query = mysqli_query($con, "SELECT lnkwith FROM fin_grouping_subtype WHERE id = '$subtype'");
            if ($head_query && $row = mysqli_fetch_assoc($head_query)) {
                $lnkwith = trim($row['lnkwith']);
            }

            if ($subtype == 1) {
                $queries[] = 
                "SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (\n" .
                "SELECT SUM(y.actl_tot) AS cr, 0 AS dr FROM fin_inv_proc_supplier x INNER JOIN fin_inv_proc_supplier_tcs y ON x.id=y.sup_id WHERE x.apv_status='1' AND x.suplr_id='$custid' GROUP BY x.id\n" .
                "UNION ALL SELECT SUM(x.totinvoiceAmnt), 0 FROM fin_inv_proc_supplier_SHMRN x WHERE x.status='1' AND x.suplr_id='$custid'\n" .
                "UNION ALL SELECT 0, SUM(x.total_amt) FROM debit_notes x INNER JOIN debit_note_items y ON x.id=y.debitnote_id WHERE x.status='1' AND x.user_type=1 AND x.user_id='$custid' GROUP BY y.debitnote_id\n" .
                "UNION ALL SELECT 0, SUM(y.amount) FROM exp_journal_entry x INNER JOIN exp_journal_expenditure y ON x.id=y.journal_id WHERE x.finl_aprvl='1' AND y.expense_reasons=1 AND y.expense_reasons_subgroup='$custid'\n" .
                "UNION ALL SELECT 0, SUM(y.dbt) FROM adjustment_entry x INNER JOIN adjustment_entry_details y ON x.id=y.adj_id WHERE x.status='1' AND y.dc_typ=1 AND y.inv_typ=1 AND y.nm='$custid'\n" .
                "UNION ALL SELECT SUM(y.crdt), 0 FROM adjustment_entry x INNER JOIN adjustment_entry_details y ON x.id=y.adj_id WHERE x.status='1' AND y.dc_typ=2 AND y.inv_typ=1 AND y.nm='$custid'\n" .
                "UNION ALL SELECT 0, SUM(z.amount) FROM fin_rxil_bankerupdate x INNER JOIN fin_rxil_discounting y ON x.request_no=y.id INNER JOIN fin_rxil_discounting_details z ON y.id = z.discounting_id WHERE x.status='1' AND z.invoice_type=1 AND z.invoice_name='$custid'\n" .
                "UNION ALL SELECT 0, SUM(x.reqAmount) FROM fin_direct_payments x WHERE x.status='1' AND x.paymentType_code IN ('2','5') AND x.paymentLdrHdId=1 AND x.paymentLedgerTo_no='$custid'\n" .
                "UNION ALL SELECT 0, SUM(x.total_pnlty_impse) FROM prj_penalty_dtls x WHERE x.status='1' AND x.party_name=1 AND x.penalty_hldr_name='$custid'\n" .
                "UNION ALL SELECT SUM(x.wvoff_rqst_amnt), 0 FROM prj_waveoff x INNER JOIN prj_penalty_dtls y ON x.pnlty_id=y.id WHERE x.status='1' AND y.party_name=1 AND y.penalty_hldr_name='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.suplrnm='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.suplrnm='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 AND b.particlr='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 AND b.particlr='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') AND b.payment_creditor='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') AND b.payment_creditor='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' AND b.chqclient='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' AND b.chqclient='$custid'\n" .
                "UNION ALL SELECT SUM(CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status='1' AND a.opnbalfor=1 AND a.opnbal_date>='$fdts' AND a.seltypname='$custid'\n" .
                ") AS DebugSupplier";
            } else if ($subtype == 2) {
                $queries[] = 
                "SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (\n" .
                "SELECT SUM(b.totl) AS cr, 0 AS dr FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id WHERE a.status = '1' AND a.vendornm='$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT 0, SUM(b.total_amt) FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 2 AND b.status = 1 AND b.user_id='$custid' GROUP BY c.debitnote_id\n" .
                "UNION ALL SELECT 0, SUM(a.amount) FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' AND a.expense_reasons_subgroup='$custid'\n" .
                "UNION ALL SELECT 0, SUM(a.trspamnt) FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id WHERE a.status = '1' AND a.is_tds = 1 AND a.vendornm='$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT 0, SUM(c.dbt) FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 1 AND c.inv_typ = 2 AND c.nm='$custid'\n" .
                "UNION ALL SELECT SUM(c.crdt), 0 FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 2 AND c.inv_typ = 2 AND c.nm='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Credit' AND b.vndrnm='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Debit' AND b.vndrnm='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND b.particlr='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND b.particlr='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') AND b.payment_creditor='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') AND b.payment_creditor='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.amount) FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id WHERE a.status = '1' AND c.invoice_type='2' AND c.invoice_name='$custid'\n" .
                "UNION ALL SELECT 0, SUM(x.reqAmount) FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') AND x.paymentLedgerTo_no='$custid'\n" .
                "UNION ALL SELECT 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.party_name='2' AND a.status='1' AND a.penalty_hldr_name='$custid'\n" .
                "UNION ALL SELECT SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' WHERE f.status='1' AND a.penalty_hldr_name='$custid'\n" .
                "UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = 2 AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid'\n" .
                ") AS DebugVendor";
            } else if ($subtype == 3) {
                $queries[] = 
                "SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (\n" .
                "SELECT SUM(b.totalamnt) AS cr, 0 AS dr FROM transport_entry a RIGHT JOIN transport_details b ON a.id = b.trans_inv_id WHERE a.status = '1' AND a.transporter='$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT 0, SUM(b.total_amt) FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 3 AND b.status = 1 AND b.user_id='$custid' GROUP BY b.user_id\n" .
                "UNION ALL SELECT 0, SUM(a.amount) FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = 3 AND a.expense_reasons_subgroup='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.dbt) FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 1 AND c.inv_typ = 3 AND c.nm='$custid'\n" .
                "UNION ALL SELECT SUM(c.crdt), 0 FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 2 AND c.inv_typ = 3 AND c.nm='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Credit' AND b.trnsprtrnm='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Debit' AND b.trnsprtrnm='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 3 AND b.particlr='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 3 AND b.particlr='$custid'\n" .
                "UNION ALL SELECT SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3') AND b.payment_creditor='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3') AND b.payment_creditor='$custid'\n" .
                "UNION ALL SELECT 0, SUM(c.amount) FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id WHERE a.status = '1' AND c.invoice_type = '3' AND c.invoice_name='$custid'\n" .
                "UNION ALL SELECT 0, SUM(x.reqAmount) FROM `fin_direct_payments` x INNER JOIN prj_transport d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='3' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid'\n" .
                "UNION ALL SELECT 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.party_name='3' AND a.status='1' AND a.penalty_hldr_name='$custid'\n" .
                "UNION ALL SELECT SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' WHERE f.status='1' AND a.penalty_hldr_name='$custid'\n" .
                "UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = 3 AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid'\n" .
                ") AS DebugTransport";
            }
            else if ($lnkwith == 'fin_customers' || $lnkwith == 'fin_customer') {
                $queries[] = 
                "SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (\n" .
                "SELECT 0 AS cr, SUM(b.dbt) AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id\n" .
                "UNION ALL SELECT SUM(b.crdt) AS cr, 0 AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id\n" .
                "UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(x.reqAmount) AS dr FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='$subtype' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(a.total_pnlty_impse) AS dr FROM prj_penalty_dtls a WHERE a.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(f.wvoff_rqst_amnt) AS cr, 0 AS dr FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id WHERE f.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY f.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(b.amount) AS dr FROM exp_journal_entry a INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$subtype' AND b.expense_reasons_subgroup = '$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.debtor_typ='$subtype' AND b.clientnm='$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.debtor_typ='$subtype' AND b.clientnm='$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(a.challan_amount) AS dr FROM dd_crmwtp_dispatch_details a WHERE a.invoice_no!='' AND a.dispatch_status='1' AND a.customer='$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(b.total_amt) AS cr, 0 AS dr FROM credit_notes b WHERE b.status='1' AND b.cust_id='$custid' GROUP BY b.id\n" .
                "UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END) AS cr, SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) AS dr FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = '$subtype' AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid' GROUP BY a.id\n" .
                ") AS DebugDebtor";
            }
            else {
                $queries[] = 
                "SELECT SUM(cr) AS cr, SUM(dr) AS dr FROM (\n" .
                "SELECT 0 AS cr, SUM(b.dbt) AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id\n" .
                "UNION ALL SELECT SUM(b.crdt) AS cr, 0 AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id\n" .
                "UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(c.transac_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(c.transac_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(x.reqAmount) AS dr FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='$subtype' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id\n" .
                "UNION ALL SELECT SUM(b.paid_rent_amt) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '73' AND b.client = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(b.paid_rent_amt) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '73' AND b.client = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(a.value) AS cr, 0 AS dr FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details d ON b.id = d.discounting_id WHERE a.status = '1' AND a.financer_id = '$custid' AND d.invoice_type = '$subtype' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(b.amount) AS cr, 0 AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '141' AND b.financer_id = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(b.amount) AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '141' AND b.financer_id = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(a.total_pnlty_impse) AS dr FROM prj_penalty_dtls a WHERE a.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(f.wvoff_rqst_amnt) AS cr, 0 AS dr FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id WHERE f.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY f.id\n" .
                "UNION ALL SELECT 0 AS cr, SUM(b.amount) AS dr FROM exp_journal_entry a INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$subtype' AND b.expense_reasons_subgroup = '$custid' GROUP BY a.id\n" .
                "UNION ALL SELECT SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END) AS cr, SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) AS dr FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = '$subtype' AND a.opnbal_date >= '$fdts' AND a.seltypname='$custid' GROUP BY a.id\n" .
                ") AS DebugCreditor";
            }
        }

        if (empty($queries)) {
            return "SELECT 0 AS cr, 0 AS dr;";
        }

        return "SELECT SUM(cr) AS Total_Credit, SUM(dr) AS Total_Debit FROM (\n" . implode("\nUNION ALL\n", $queries) . "\n) AS debug_sums;";
    }


    // ========================================================================
    // FUNCTION 3: FETCH INDIVIDUAL TRANSACTION LEDGER ROWS (Chronological)
    // Uses dynamic grouping subtype name from fin_grouping_subtype
    // ========================================================================
    public function getPartyLedgerTransactions($con, $partyJsonArray, $fromDate = '', $toDate = '')
    {
        $roles = json_decode($partyJsonArray, true);
        if (empty($roles)) {
            return ['transactions' => [], 'summary' => []];
        }

        if (empty($fromDate)) $fromDate = '1999-12-31';
        if (empty($toDate)) $toDate = date('Y-m-d');

        $queries = [];
        $head_names = []; 

        foreach ($roles as $subtype => $custid) {
            $custid = mysqli_real_escape_string($con, $custid);
            $subtype = (int)$subtype;

            $head_name = "Unknown";
            $lnkwith = "";

            // Fetch dynamic head name AND 'lnkwith' to route logic
            $head_query = mysqli_query($con, "SELECT subtypenm, lnkwith FROM fin_grouping_subtype WHERE id = '$subtype'");
            if ($head_query && $row = mysqli_fetch_assoc($head_query)) {
                $head_name = $row['subtypenm'];
                $lnkwith = trim($row['lnkwith']);
            }
            $head_name = mysqli_real_escape_string($con, $head_name);
            $head_names[$subtype] = $head_name;

            if ($subtype == 1) {
                // SUPPLIER ROWS
                $queries[] = "
                    SELECT '$head_name' AS from_head, DATE(x.challan_dt) AS tx_date, x.challan_no AS ref_no, 'Supplier Invoice' AS extra_details, SUM(y.actl_tot) AS cr, 0 AS dr FROM fin_inv_proc_supplier x INNER JOIN fin_inv_proc_supplier_tcs y ON x.id=y.sup_id WHERE x.apv_status='1' AND x.suplr_id='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(x.created_dt), x.invNo, 'Short Supplier Invoice', SUM(x.totinvoiceAmnt), 0 FROM fin_inv_proc_supplier_SHMRN x WHERE x.status='1' AND x.suplr_id='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(x.return_date), x.debit_note_no, 'Debit Note', 0, SUM(x.total_amt) FROM debit_notes x INNER JOIN debit_note_items y ON x.id=y.debitnote_id WHERE x.status='1' AND x.user_type=1 AND x.user_id='$custid' GROUP BY y.debitnote_id
                    UNION ALL SELECT '$head_name', DATE(y.exp_dt), x.ref_no, 'Journal Expense', 0, SUM(y.amount) FROM exp_journal_entry x INNER JOIN exp_journal_expenditure y ON x.id=y.journal_id WHERE x.finl_aprvl='1' AND y.expense_reasons=1 AND y.expense_reasons_subgroup='$custid' GROUP BY y.id
                    UNION ALL SELECT '$head_name', DATE(x.entry_date), x.adj_no, 'Adjustment Entry (Dr)', 0, SUM(y.dbt) FROM adjustment_entry x INNER JOIN adjustment_entry_details y ON x.id=y.adj_id WHERE x.status='1' AND y.dc_typ=1 AND y.inv_typ=1 AND y.nm='$custid' GROUP BY y.id
                    UNION ALL SELECT '$head_name', DATE(x.entry_date), x.adj_no, 'Adjustment Entry (Cr)', SUM(y.crdt), 0 FROM adjustment_entry x INNER JOIN adjustment_entry_details y ON x.id=y.adj_id WHERE x.status='1' AND y.dc_typ=2 AND y.inv_typ=1 AND y.nm='$custid' GROUP BY y.id
                    UNION ALL SELECT '$head_name', DATE(x.created_on), y.discount_req_no, 'RXIL Discounting', 0, SUM(z.amount) FROM fin_rxil_bankerupdate x INNER JOIN fin_rxil_discounting y ON x.request_no=y.id INNER JOIN fin_rxil_discounting_details z ON y.id = z.discounting_id WHERE x.status='1' AND z.invoice_type=1 AND z.invoice_name='$custid' GROUP BY z.id
                    UNION ALL SELECT '$head_name', DATE(x.createdDt), x.reqNo, 'Direct Payment', 0, SUM(x.reqAmount) FROM fin_direct_payments x WHERE x.status='1' AND x.paymentType_code IN ('2','5') AND x.paymentLdrHdId=1 AND x.paymentLedgerTo_no='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(x.created_on), x.request_no, 'Penalty Imposed', 0, SUM(x.total_pnlty_impse) FROM prj_penalty_dtls x WHERE x.status='1' AND x.party_name=1 AND x.penalty_hldr_name='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(x.created_on), y.request_no, 'Penalty Waveoff', SUM(x.wvoff_rqst_amnt), 0 FROM prj_waveoff x INNER JOIN prj_penalty_dtls y ON x.pnlty_id=y.id WHERE x.status='1' AND y.party_name=1 AND y.penalty_hldr_name='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.suplrnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.suplrnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment Others (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 AND b.particlr='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment Others (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 AND b.particlr='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') AND b.payment_creditor='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') AND b.payment_creditor='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Cheque (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' AND b.chqclient='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Cheque (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' AND b.chqclient='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.opnbal_date), 'OB', 'Opening Balance', SUM(CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status='1' AND a.opnbalfor=1 AND a.opnbal_date>='1999-12-31' AND a.seltypname='$custid' GROUP BY a.id
                ";
            } else if ($subtype == 2) {
                // VENDOR ROWS
                $queries[] = "
                    SELECT '$head_name' AS from_head, DATE(a.userdt) AS tx_date, a.invno AS ref_no, 'Vendor Voucher' AS extra_details, SUM(b.totl) AS cr, 0 AS dr FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id WHERE a.status = '1' AND a.vendornm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(b.return_date), b.debit_note_no, 'Debit Note', 0, SUM(b.total_amt) FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 2 AND b.status = 1 AND b.user_id='$custid' GROUP BY c.debitnote_id
                    UNION ALL SELECT '$head_name', DATE(a.exp_dt), b.ref_no, 'Journal Expense', 0, SUM(a.amount) FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' AND a.expense_reasons_subgroup='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.userdt), a.invno, 'Vendor Voucher (TDS)', 0, SUM(a.trspamnt) FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id WHERE a.status = '1' AND a.is_tds = 1 AND a.vendornm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.entry_date), a.adj_no, 'Adjustment Entry (Dr)', 0, SUM(c.dbt) FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 1 AND c.inv_typ = 2 AND c.nm='$custid' GROUP BY c.id
                    UNION ALL SELECT '$head_name', DATE(a.entry_date), a.adj_no, 'Adjustment Entry (Cr)', SUM(c.crdt), 0 FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 2 AND c.inv_typ = 2 AND c.nm='$custid' GROUP BY c.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Credit' AND b.vndrnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Debit' AND b.vndrnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment Others (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND b.particlr='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment Others (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND b.particlr='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') AND b.payment_creditor='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') AND b.payment_creditor='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.created_on), b.discount_req_no, 'RXIL Discounting', 0, SUM(c.amount) FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id WHERE a.status = '1' AND c.invoice_type='2' AND c.invoice_name='$custid' GROUP BY c.id
                    UNION ALL SELECT '$head_name', DATE(x.createdDt), x.reqNo, 'Direct Payment', 0, SUM(x.reqAmount) FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(a.created_on), a.request_no, 'Penalty Imposed', 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.party_name='2' AND a.status='1' AND a.penalty_hldr_name='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(f.created_on), f.pnlty_rqst_no, 'Penalty Waveoff', SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' WHERE f.status='1' AND a.penalty_hldr_name='$custid' GROUP BY f.id
                    UNION ALL SELECT '$head_name', DATE(a.opnbal_date), 'OB', 'Opening Balance', SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = 2 AND a.opnbal_date >= '1999-12-31' AND a.seltypname='$custid' GROUP BY a.id
                ";
            } else if ($subtype == 3) {
                // TRANSPORTER ROWS
                $queries[] = "
                    SELECT '$head_name' AS from_head, DATE(a.userdate) AS tx_date, a.invno AS ref_no, 'Transport Entry' AS extra_details, SUM(b.totalamnt) AS cr, 0 AS dr FROM transport_entry a RIGHT JOIN transport_details b ON a.id = b.trans_inv_id WHERE a.status = '1' AND a.transporter='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(b.return_date), b.debit_note_no, 'Debit Note', 0, SUM(b.total_amt) FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 3 AND b.status = 1 AND b.user_id='$custid' GROUP BY b.user_id
                    UNION ALL SELECT '$head_name', DATE(a.exp_dt), b.ref_no, 'Journal Expense', 0, SUM(a.amount) FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = 3 AND a.expense_reasons_subgroup='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.entry_date), a.adj_no, 'Adjustment Entry (Dr)', 0, SUM(c.dbt) FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 1 AND c.inv_typ = 3 AND c.nm='$custid' GROUP BY c.id
                    UNION ALL SELECT '$head_name', DATE(a.entry_date), a.adj_no, 'Adjustment Entry (Cr)', SUM(c.crdt), 0 FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id WHERE a.status = 1 AND c.dc_typ = 2 AND c.inv_typ = 3 AND c.nm='$custid' GROUP BY c.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Credit' AND b.trnsprtrnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnsc_type = 'Debit' AND b.trnsprtrnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment Others (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 3 AND b.particlr='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bank Payment Others (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 3 AND b.particlr='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3') AND b.payment_creditor='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3') AND b.payment_creditor='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.created_on), b.discount_req_no, 'RXIL Discounting', 0, SUM(c.amount) FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id WHERE a.status = '1' AND c.invoice_type = '3' AND c.invoice_name='$custid' GROUP BY c.id
                    UNION ALL SELECT '$head_name', DATE(x.createdDt), x.reqNo, 'Direct Payment', 0, SUM(x.reqAmount) FROM `fin_direct_payments` x INNER JOIN prj_transport d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='3' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(a.created_on), a.request_no, 'Penalty Imposed', 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.party_name='3' AND a.status='1' AND a.penalty_hldr_name='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(f.created_on), f.pnlty_rqst_no, 'Penalty Waveoff', SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' WHERE f.status='1' AND a.penalty_hldr_name='$custid' GROUP BY f.id
                    UNION ALL SELECT '$head_name', DATE(a.opnbal_date), 'OB', 'Opening Balance', SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = 3 AND a.opnbal_date >= '1999-12-31' AND a.seltypname='$custid' GROUP BY a.id
                ";
            }
            else if ($lnkwith == 'fin_customers' || $lnkwith == 'fin_customer') {
                // 4. DYNAMIC DEBTORS CALCULATIONS (EPC, Manufacturing, etc.)
                $queries[] = "
                    SELECT '$head_name' AS from_head, DATE(a.entry_date) AS tx_date, a.adj_no AS ref_no, 'Adjustment Entry (Dr)' AS extra_details, 0 AS cr, SUM(b.dbt) AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                    UNION ALL SELECT '$head_name', DATE(a.entry_date), a.adj_no, 'Adjustment Entry (Cr)', SUM(b.crdt), 0 FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Other Payment (Cr)', SUM(b.paid_othr_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Other Payment (Dr)', 0, SUM(b.paid_othr_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(x.createdDt), x.reqNo, 'Direct Payment', 0, SUM(x.reqAmount) FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='$subtype' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(a.created_on), a.request_no, 'Penalty Imposed', 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(f.created_on), f.pnlty_rqst_no, 'Penalty Waveoff', SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id WHERE f.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY f.id
                    UNION ALL SELECT '$head_name', DATE(a.dt), a.ref_no, 'Journal Expense', 0, SUM(b.amount) FROM exp_journal_entry a INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$subtype' AND b.expense_reasons_subgroup = '$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Collection (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.debtor_typ='$subtype' AND b.clientnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Collection (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.debtor_typ='$subtype' AND b.clientnm='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.invoice_date), a.invoice_no, 'Dispatch Invoice', 0, SUM(a.challan_amount) FROM dd_crmwtp_dispatch_details a WHERE a.invoice_no!='' AND a.dispatch_status='1' AND a.customer='$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(b.return_date), b.creditnote_no, 'Credit Note', SUM(b.total_amt), 0 FROM credit_notes b WHERE b.status='1' AND b.cust_id='$custid' GROUP BY b.id
                    UNION ALL SELECT '$head_name', DATE(a.opnbal_date), 'OB', 'Opening Balance', SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = '$subtype' AND a.opnbal_date >= '1999-12-31' AND a.seltypname='$custid' GROUP BY a.id
                ";
            }
            else {
                // 5. DYNAMIC CREDITORS CALCULATIONS (Rent, Bill Discounting, Other prj_creditors)
                $queries[] = "
                    SELECT '$head_name' AS from_head, DATE(a.entry_date) AS tx_date, a.adj_no AS ref_no, 'Adjustment Entry (Dr)' AS extra_details, 0 AS cr, SUM(b.dbt) AS dr FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                    UNION ALL SELECT '$head_name', DATE(a.entry_date), a.adj_no, 'Adjustment Entry (Cr)', SUM(b.crdt), 0 FROM adjustment_entry a INNER JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = '1' AND b.inv_typ = '$subtype' AND b.nm = '$custid' GROUP BY b.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Other Payment (Cr)', SUM(b.paid_othr_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Other Payment (Dr)', 0, SUM(b.paid_othr_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.othrhd = '$subtype' AND b.particlr = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Cr)', SUM(c.transac_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Petty Cash (Dr)', 0, SUM(c.transac_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND b.head_id = '$subtype' AND b.payment_creditor = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(x.createdDt), x.reqNo, 'Direct Payment', 0, SUM(x.reqAmount) FROM `fin_direct_payments` x WHERE x.paymentLdrHdId='$subtype' AND x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$custid' GROUP BY x.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Rent Payment (Cr)', SUM(b.paid_rent_amt), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '73' AND b.client = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Rent Payment (Dr)', 0, SUM(b.paid_rent_amt) FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '73' AND b.client = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.created_on), b.discount_req_no, 'Banker Update', SUM(a.value), 0 FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details d ON b.id = d.discounting_id WHERE a.status = '1' AND a.financer_id = '$custid' AND d.invoice_type = '$subtype' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bill Discounting (Cr)', SUM(b.amount), 0 FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '141' AND b.financer_id = '$custid' AND a.trnsc_type = 'Credit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(c.transac_dt), a.pmt_no, 'Bill Discounting (Dr)', 0, SUM(b.amount) FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND '$subtype' = '141' AND b.financer_id = '$custid' AND a.trnsc_type = 'Debit' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.created_on), a.request_no, 'Penalty Imposed', 0, SUM(a.total_pnlty_impse) FROM prj_penalty_dtls a WHERE a.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(f.created_on), f.pnlty_rqst_no, 'Penalty Waveoff', SUM(f.wvoff_rqst_amnt), 0 FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id WHERE f.status='1' AND a.penalty_hldr_name = '$custid' AND a.party_name = '$subtype' GROUP BY f.id
                    UNION ALL SELECT '$head_name', DATE(a.dt), a.ref_no, 'Journal Expense', 0, SUM(b.amount) FROM exp_journal_entry a INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$subtype' AND b.expense_reasons_subgroup = '$custid' GROUP BY a.id
                    UNION ALL SELECT '$head_name', DATE(a.opnbal_date), 'OB', 'Opening Balance', SUM(CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE 0 END), SUM(CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE 0 END) FROM fin_opening_balance a WHERE a.status = '1' AND a.opnbalfor = '$subtype' AND a.opnbal_date >= '1999-12-31' AND a.seltypname='$custid' GROUP BY a.id
                ";
            }
        }

        if (empty($queries)) { return ['transactions' => [], 'summary' => []]; }

        $finalSql = "SELECT from_head, tx_date, ref_no, extra_details, cr, dr FROM (" . implode(" UNION ALL ", $queries) . ") AS chronological_ledger ORDER BY tx_date ASC";
        
        $opening_cr = 0;
        $opening_dr = 0;
        $display_rows = [];
        
        $head_summary = [];
        foreach($head_names as $hn) {
            $head_summary[$hn] = ['cr' => 0, 'dr' => 0, 'bal' => 0];
        }

        $stmt = mysqli_query($con, $finalSql);
        if ($stmt) {
            while ($row = mysqli_fetch_assoc($stmt)) {
                $tx_date = $row['tx_date'];
                if (empty($tx_date) || $tx_date == '0000-00-00') {
                    $tx_date = '1999-12-31'; 
                }

                if ($tx_date <= $toDate) {
                    $h = $row['from_head'];
                    if (!isset($head_summary[$h])) {
                        $head_summary[$h] = ['cr'=>0, 'dr'=>0, 'bal'=>0];
                    }
                    $head_summary[$h]['cr'] += (float)$row['cr'];
                    $head_summary[$h]['dr'] += (float)$row['dr'];
                    $head_summary[$h]['bal'] += ((float)$row['cr'] - (float)$row['dr']);
                }

                if ($tx_date < $fromDate) {
                    $opening_cr += (float)$row['cr'];
                    $opening_dr += (float)$row['dr'];
                } 
                else if ($tx_date >= $fromDate && $tx_date <= $toDate) {
                    if ((float)$row['cr'] > 0 || (float)$row['dr'] > 0) {
                        $display_rows[] = $row;
                    }
                }
            }
        }

        $ob_row = [
            'from_head' => '--',
            'tx_date' => $fromDate,
            'ref_no' => '--',
            'extra_details' => 'Opening Balance (Brought Forward)',
            'cr' => $opening_cr,
            'dr' => $opening_dr
        ];
        array_unshift($display_rows, $ob_row);

        return [
            'transactions' => $display_rows,
            'summary' => $head_summary
        ];
    }
}
?>