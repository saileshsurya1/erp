<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include "../dbFunctions.php";
$db = new Dbfunctions($con);
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
          $start = (($_POST['page'] - 1) * $limit);
          $page = $_POST['page'];
    } else {
          $start = 0;
    }
} else if (isset($_SESSION['pgNum'])) {
    if ($_POST['start'] == 0) {
          $start = 0;
    } else {
          $start = (($_SESSION['pgNum'] - 1) * $limit);
          $page = $_SESSION['pgNum'];
    }
} else {
    $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$fdts = $_POST['f_date'];
$tdts = $_POST['l_date'];
$query =  "SELECT *
FROM (
        (
        SELECT 1 AS usertype,
            1 AS type,
            a.id,
            a.suplr_id AS userid,
            CONCAT('ERPSUP', d.id) AS party_code,
            d.supplier_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.supplier_pan WHEN d.pan_or_tan_prefer = 1 THEN d.supplier_tan ELSE d.supplier_pan END AS pan_no,
            d.sup_tin_no AS gstin,
            a.challan_no AS invoice_no,
            b.actl_tot AS cr,
            NULL AS dr,
            a.challan_dt AS createddate
        FROM fin_inv_proc_supplier a
            RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id = b.sup_id
            RIGHT JOIN fin_inv_proc_meterial c ON a.id = c.inv_supplier_id
            LEFT JOIN prj_supplier d ON d.id = a.suplr_id
        WHERE a.apv_status = '1'
            AND a.challan_no != ''
        GROUP BY a.id
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            2 AS type,
            b.id,
            b.user_id AS userid,
            CONCAT('ERPSUP', d.id) AS party_code,
            d.supplier_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.supplier_pan WHEN d.pan_or_tan_prefer = 1 THEN d.supplier_tan ELSE d.supplier_pan END AS pan_no,
            d.sup_tin_no,
            b.debit_note_no AS invoice_no,
            NULL AS cr,
            b.total_amt AS dr,
            b.return_date AS createddate
        FROM debit_notes b
            RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
            LEFT JOIN prj_supplier d ON d.id = b.user_id
        WHERE b.user_type = 1
            AND b.status = 1
        GROUP BY c.debitnote_id
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup AS userid,
            CONCAT('ERPSUP', c.id) AS party_code,
            c.supplier_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.supplier_pan WHEN c.pan_or_tan_prefer = 1 THEN c.supplier_tan ELSE c.supplier_pan END AS pan_no,
            c.sup_tin_no,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN prj_supplier c ON c.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 1
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            5 AS type,
            a.id,
            b.nm AS userid,
            CONCAT('ERPSUP', c.id) AS party_code,
            c.supplier_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.supplier_pan WHEN c.pan_or_tan_prefer = 1 THEN c.supplier_tan ELSE c.supplier_pan END AS pan_no,
            c.sup_tin_no,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_supplier c ON c.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 1
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            5 AS type,
            a.id,
            b.nm AS userid,
            CONCAT('ERPSUP', c.id) AS party_code,
            c.supplier_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.supplier_pan WHEN c.pan_or_tan_prefer = 1 THEN c.supplier_tan ELSE c.supplier_pan END AS pan_no,
            c.sup_tin_no,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_supplier c ON c.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 1
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            6 AS type,
            a.id,
            b.suplrnm AS userid,
            CONCAT('ERPSUP', d.id) AS party_code,
            d.supplier_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.supplier_pan WHEN d.pan_or_tan_prefer = 1 THEN d.supplier_tan ELSE d.supplier_pan END AS pan_no,
            d.sup_tin_no,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_supplier b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_supplier d ON d.id = b.suplrnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Credit'
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            6 AS type,
            a.id,
            b.suplrnm AS userid,
            CONCAT('ERPSUP', d.id) AS party_code,
            d.supplier_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.supplier_pan WHEN d.pan_or_tan_prefer = 1 THEN d.supplier_tan ELSE d.supplier_pan END AS pan_no,
            d.sup_tin_no,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_supplier b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_supplier d ON d.id = b.suplrnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Debit'
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            6 AS type,
            a.id,
            b.particlr AS userid,
            CONCAT('ERPSUP', d.id) AS party_code,
            d.supplier_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.supplier_pan WHEN d.pan_or_tan_prefer = 1 THEN d.supplier_tan ELSE d.supplier_pan END AS pan_no,
            d.sup_tin_no,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_supplier d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 1
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            6 AS type,
            a.id,
            b.particlr AS userid,
            CONCAT('ERPSUP', d.id) AS party_code,
            d.supplier_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.supplier_pan WHEN d.pan_or_tan_prefer = 1 THEN d.supplier_tan ELSE d.supplier_pan END AS pan_no,
            d.sup_tin_no,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_supplier d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 1
        )
        UNION ALL
        (
        SELECT 1 AS usertype,
            7 AS type,
            a.id,
            a.seltypname AS userid,
            CONCAT('ERPSUP', c.id) AS party_code,
            c.supplier_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.supplier_pan WHEN c.pan_or_tan_prefer = 1 THEN c.supplier_tan ELSE c.supplier_pan END AS pan_no,
            c.sup_tin_no,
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
            LEFT JOIN prj_supplier c ON c.id = a.seltypname
        WHERE a.status = '1'
            AND a.opnbalfor = 1
            AND a.opnbal_date >= '$fdts'
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            1 AS type,
            a.id,
            a.vendornm AS userid,
            CONCAT('ERPVEN', c.id) AS party_code,
            c.vendor_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.vendor_pan WHEN c.pan_or_tan_prefer = 1 THEN c.vendor_tan ELSE c.vendor_pan END AS pan_no,
            c.tin_no,
            a.invno AS invoice_no,
            SUM(b.totl) AS cr,
            NULL AS dr,
            a.userdt AS createddate
        FROM fin_voucher a
            RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
            LEFT JOIN prj_vendor c ON c.id = a.vendornm
        WHERE a.status = '1'
        GROUP BY a.id
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            2 AS type,
            b.id,
            b.user_id AS userid,
            CONCAT('ERPVEN', d.id) AS party_code,
            d.vendor_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.vendor_pan WHEN d.pan_or_tan_prefer = 1 THEN d.vendor_tan ELSE d.vendor_pan END AS pan_no,
            d.tin_no,
            b.debit_note_no AS invoice_no,
            NULL AS cr,
            b.total_amt AS dr,
            b.return_date AS createddate
        FROM debit_notes b
            RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
            LEFT JOIN prj_vendor d ON d.id = b.user_id
        WHERE b.user_type = 2
            AND b.status = 1
        GROUP BY c.debitnote_id
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup AS userid,
            CONCAT('ERPVEN', c.id) AS party_code,
            c.vendor_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.vendor_pan WHEN c.pan_or_tan_prefer = 1 THEN c.vendor_tan ELSE c.vendor_pan END AS pan_no,
            c.tin_no,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 2
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            4 AS type,
            a.id,
            a.vendornm AS userid,
            CONCAT('ERPVEN', c.id) AS party_code,
            c.vendor_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.vendor_pan WHEN c.pan_or_tan_prefer = 1 THEN c.vendor_tan ELSE c.vendor_pan END AS pan_no,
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
            AND a.is_tds = 1
        GROUP BY a.id
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            5 AS type,
            a.id,
            b.nm AS userid,
            CONCAT('ERPVEN', c.id) AS party_code,
            c.vendor_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.vendor_pan WHEN c.pan_or_tan_prefer = 1 THEN c.vendor_tan ELSE c.vendor_pan END AS pan_no,
            c.tin_no,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_vendor c ON c.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 2
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            5 AS type,
            a.id,
            b.nm AS userid,
            CONCAT('ERPVEN', c.id) AS party_code,
            c.vendor_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.vendor_pan WHEN c.pan_or_tan_prefer = 1 THEN c.vendor_tan ELSE c.vendor_pan END AS pan_no,
            c.tin_no,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_vendor c ON c.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 2
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            6 AS type,
            a.id,
            b.vndrnm AS userid,
            CONCAT('ERPVEN', d.id) AS party_code,
            d.vendor_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.vendor_pan WHEN d.pan_or_tan_prefer = 1 THEN d.vendor_tan ELSE d.vendor_pan END AS pan_no,
            d.tin_no,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_vendor d ON d.id = b.vndrnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Credit'
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            6 AS type,
            a.id,
            b.vndrnm AS userid,
            CONCAT('ERPVEN', d.id) AS party_code,
            d.vendor_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.vendor_pan WHEN d.pan_or_tan_prefer = 1 THEN d.vendor_tan ELSE d.vendor_pan END AS pan_no,
            d.tin_no,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_vendor d ON d.id = b.vndrnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Debit'
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            6 AS type,
            a.id,
            b.particlr AS userid,
            CONCAT('ERPVEN', d.id) AS party_code,
            d.vendor_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.vendor_pan WHEN d.pan_or_tan_prefer = 1 THEN d.vendor_tan ELSE d.vendor_pan END AS pan_no,
            d.tin_no,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_vendor d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 2
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            6 AS type,
            a.id,
            b.particlr AS userid,
            CONCAT('ERPVEN', d.id) AS party_code,
            d.vendor_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.vendor_pan WHEN d.pan_or_tan_prefer = 1 THEN d.vendor_tan ELSE d.vendor_pan END AS pan_no,
            d.tin_no,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_vendor d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 2
        )
        UNION ALL
        (
        SELECT 2 AS usertype,
            7 AS type,
            a.id,
            a.seltypname AS userid,
            CONCAT('ERPVEN', d.id) AS party_code,
            d.vendor_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.vendor_pan WHEN d.pan_or_tan_prefer = 1 THEN d.vendor_tan ELSE d.vendor_pan END AS pan_no,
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
        WHERE a.status = '1'
            AND a.opnbalfor = 2
            AND a.opnbal_date >= '$fdts'
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            1 AS type,
            a.id,
            a.transporter AS userid,
            CONCAT('ERPTRNPTR', c.id) AS party_code,
            c.transport_name AS username,
            CASE WHEN c.pan_or_tan_prefer = 0 THEN c.pan WHEN c.pan_or_tan_prefer = 1 THEN c.tsnprt_tan ELSE c.pan END AS pan_no,
            c.gstin,
            a.invno AS invoice_no,
            SUM(b.totalamnt) AS cr,
            NULL AS dr,
            a.userdate AS createddate
        FROM transport_entry a
            RIGHT JOIN transport_details b ON a.id = b.trans_inv_id
            LEFT JOIN prj_transport c ON c.id = a.transporter
        WHERE a.status = '1'
        GROUP BY a.id
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            2 AS type,
            b.id,
            b.user_id,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            b.debit_note_no AS invoice_no,
            NULL AS cr,
            b.total_amt AS dr,
            b.return_date AS createddate
        FROM debit_notes b
            RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
            LEFT JOIN prj_transport d ON d.id = b.user_id
        WHERE b.user_type = 3
            AND b.status = 1
        GROUP BY b.user_id
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN prj_transport d ON d.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 3
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_transport d ON d.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 3
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_transport d ON d.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 3
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            6 AS type,
            a.id,
            b.trnsprtrnm,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Credit'
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            6 AS type,
            a.id,
            b.trnsprtrnm,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Debit'
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_transport d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 3
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_transport d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 3
        )
        UNION ALL
        (
        SELECT 3 AS usertype,
            7 AS type,
            a.id,
            a.seltypname,
            CONCAT('ERPTRNPTR', d.id) AS party_code,
            d.transport_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tsnprt_tan ELSE d.pan END AS pan_no,
            d.gstin,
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
            LEFT JOIN prj_transport d ON d.id = a.seltypname
        WHERE a.status = '1'
            AND a.opnbalfor = 3
            AND a.opnbal_date >= '$fdts'
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            1 AS type,
            a.id,
            a.customer AS userid,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.invoice_no,
            NULL AS cr,
            a.challan_amount AS dr,
            a.invoice_date AS createddate
        FROM crmwtp_dispatch_details a
            RIGHT JOIN crmwtp_po_details c ON a.so_no = c.ref_id
            LEFT JOIN fin_customers d ON d.id = a.customer
        WHERE a.invoice_no != ''
            AND a.dispatch_status = 3
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            2 AS type,
            b.id,
            b.cust_id,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.creditnote_no AS invoice_no,
            b.total_amt AS cr,
            NULL AS dr,
            b.return_date AS createddate
        FROM credit_notes b
            LEFT JOIN fin_customers d ON d.id = b.cust_id
        WHERE b.status = '1' AND b.head_id = '11'
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN fin_customers d ON d.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 11
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 11
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 11
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Credit'
            AND b.debtor_typ = '11'
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Debit'
            AND b.debtor_typ = '11'
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 11
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 11
        )
        UNION ALL
        (
        SELECT 11 AS usertype,
            7 AS type,
            a.id,
            a.seltypname,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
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
            LEFT JOIN fin_customers d ON d.id = a.seltypname
        WHERE a.status = '1'
            AND a.opnbalfor = 11
            AND a.opnbal_date >= '$fdts'
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            1 AS type,
            a.id,
            a.client_id AS userid,
            CONCAT('ERPCUST', d.id) AS party_code,
            a.client_name AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.inv_no AS invoice_no,
            NULL AS cr,
            SUM(c.amount) AS dr,
            a.ins_date AS createddate
        FROM prj_billprint a
            LEFT JOIN fin_customers d ON d.id = a.client_id
            RIGHT JOIN prj_amt_details c ON a.unique_id = c.unique_id
        WHERE a.approve_status = '7'
            AND a.inv_no != '' 
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            2 AS type,
            b.id,
            b.cust_id,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.creditnote_no AS invoice_no,
            b.total_amt AS cr,
            NULL AS dr,
            b.return_date AS createddate
        FROM credit_notes b
            LEFT JOIN fin_customers d ON d.id = b.cust_id
        WHERE b.status = '1' AND b.head_id = '12'
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN fin_customers d ON d.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 12 
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 12
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 12
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Credit'
            AND b.debtor_typ = '12'
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Debit'
            AND b.debtor_typ = '12'
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 12
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 12
        )
        UNION ALL
        (
        SELECT 12 AS usertype,
            7 AS type,
            a.id,
            a.seltypname,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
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
            LEFT JOIN fin_customers d ON d.id = a.seltypname
        WHERE a.status = '1' 
            AND a.opnbalfor = 12
            AND a.opnbal_date >= '$fdts'
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            2 AS type,
            b.id,
            b.cust_id,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.creditnote_no AS invoice_no,
            b.total_amt AS cr,
            NULL AS dr,
            b.return_date AS createddate
        FROM credit_notes b
            LEFT JOIN fin_customers d ON d.id = b.cust_id
        WHERE b.status = '1' AND b.head_id = '70'
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN fin_customers d ON d.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 70
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 70
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 70
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Credit'
            AND b.debtor_typ = '70'
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Debit'
            AND b.debtor_typ = '70'
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 70
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 70
        )
        UNION ALL
        (
        SELECT 70 AS usertype,
            7 AS type,
            a.id,
            a.seltypname,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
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
            LEFT JOIN fin_customers d ON d.id = a.seltypname
        WHERE a.status = '1' 
            AND a.opnbalfor = 70
            AND a.opnbal_date >= '$fdts'
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN fin_customers d ON d.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 143
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 143
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN fin_customers d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 143
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Credit'
            AND b.debtor_typ = '143'
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            6 AS type,
            a.id,
            b.clientnm,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.clientnm
        WHERE a.pay_approval_stat = '2'
            AND a.trnsc_type = 'Debit'
            AND b.debtor_typ = '143'
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 143
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN fin_customers d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 143
        )
        UNION ALL
        (
        SELECT 143 AS usertype,
            7 AS type,
            a.id,
            a.seltypname,
            CONCAT('ERPCUST', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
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
            LEFT JOIN fin_customers d ON d.id = a.seltypname
        WHERE a.status = '1' 
            AND a.opnbalfor = 143
            AND a.opnbal_date >= '$fdts'
        )
        UNION ALL
        (
        SELECT 73 AS usertype,
            3 AS type,
            b.id,
            a.expense_reasons_subgroup,
            CONCAT('ERPCRED', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            b.ref_no AS invoice_no,
            NULL AS cr,
            a.amount AS dr,
            a.exp_dt AS createddate
        FROM exp_journal_expenditure a
            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
            LEFT JOIN prj_creditor d ON d.id = a.expense_reasons_subgroup
        WHERE b.finl_aprvl = '1'
            AND a.expense_reasons = 73
        )
        UNION ALL
        (
        SELECT 73 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCRED', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            NULL AS cr,
            b.crdt AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_creditor d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 2
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 73
                AND dc_typ = 1
            )
        )
        UNION ALL
        (
        SELECT 73 AS usertype,
            5 AS type,
            a.id,
            b.nm,
            CONCAT('ERPCRED', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.adj_no AS invoice_no,
            b.dbt AS cr,
            NULL AS dr,
            a.entry_date AS createddate
        FROM adjustment_entry a
            RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
            LEFT JOIN prj_creditor d ON d.id = b.nm
        WHERE a.status = 1 
            AND b.dc_typ = 1
            AND a.id IN(
                SELECT adj_id
                FROM adjustment_entry_details
                WHERE inv_typ = 73
                AND dc_typ = 2
            )
        )
        UNION ALL
        (
        SELECT 73 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCRED', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            c.transac_amt AS cr,
            NULL AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_creditor d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Credit'
            AND b.othrhd = 73
        )
        UNION ALL
        (
        SELECT 73 AS usertype,
            6 AS type,
            a.id,
            b.particlr,
            CONCAT('ERPCRED', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
            a.pmt_no AS invoice_no,
            NULL AS cr,
            c.transac_amt AS dr,
            c.transac_dt AS createddate
        FROM fin_payment_entry a
            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
            LEFT JOIN prj_creditor d ON d.id = b.particlr
        WHERE a.pay_approval_stat = '2'
            AND a.trnscto = 'Others'
            AND a.trnsc_type = 'Debit'
            AND b.othrhd = 73
        )
        UNION ALL
        (
        SELECT 73 AS usertype,
            7 AS type,
            a.id,
            a.seltypname,
            CONCAT('ERPCRED', d.id) AS party_code,
            d.companynm AS username,
            CASE WHEN d.pan_or_tan_prefer = 0 THEN d.pan WHEN d.pan_or_tan_prefer = 1 THEN d.tan ELSE d.pan END AS pan_no,
            d.gstin AS gstin,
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
            LEFT JOIN prj_creditor d ON d.id = a.seltypname
        WHERE a.status = '1' 
            AND a.opnbalfor = 73
            AND a.opnbal_date >= '$fdts'
        )
    ) results
ORDER BY createddate ASC";
// echo $query;
// exit;
if($_POST['extra_query'] !='')
{
    $ext_qry = $_POST['extra_query'];
    $query = "SELECT * FROM (".$query.") $ext_qry";
}
// echo $query;
// die();
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
//echo $filter_query;
$statement = mysqli_query($con, $query);
$statement = mysqli_query($con, $filter_query);
$statement = mysqli_query($con, $query);
// $statement = mysqli_query($con, $filter_query);
$output = "";
$output1 = "";
$finreport=array();
// while($ledgrrec=mysqli_fetch_assoc($statement)){
//     $usertype=$ledgrrec['usertype'];
//     $username=ucwords(strtolower(trim($ledgrrec['username'])));
//     if($username!="")
//     { 
//         $finreport[$username][$usertype][]=$ledgrrec;
//     }
// }
while($ledgrrec=mysqli_fetch_assoc($statement)){
    $usertype=$ledgrrec['usertype'];
    $username=ucwords(strtolower(trim($ledgrrec['username'])));
    if($username!="")$finreport[$username][$usertype][]=$ledgrrec;
    // Collect unique GSTIN values
    if (!empty($ledgrrec['gstin'])) {
        $gstin_list[] = $ledgrrec['gstin'];
    }
}
// Remove duplicate GSTIN values
$gstin_list = array_unique($gstin_list);
//echo"<br><pre>";print_r($finreport);echo"</pre>";
ksort($finreport);
// Count total unique usernames (for correct pagination)
$total_data = count($finreport);

// Slice data correctly to get only the required records
$finreport = array_slice($finreport, (int)$start, (int)$limit, true);
if ($pageName == "all") {
      $url = "finance/debit_aging.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $sl = $start + 1;
            //=========common report==========
            
                $all_obamnt=0;
                $all_dramnt=0;
                $all_cramnt=0;
                $all_cbamnt=0;
                foreach ($finreport as $usrnm => $usrnmdtl) {
                //foreach ($finreport as $usrtyp => $usrtypdtl) {
                    
                    foreach ($usrnmdtl as $usrtyp => $usrdtl) {
                    //foreach ($usrtypdtl as $usrid => $usrdtl) {
                        $usrid=$usrdtl[0]['userid'];
                        if($usrtyp==1){
                            $utype=$usrtyp;
                            $hdname="Supplier";
                        }else if($usrtyp==2){
                            $utype=$usrtyp;
                            $hdname="Vendor";
                        }else if($usrtyp==3){
                            $utype=$usrtyp;
                            $hdname="Transporter";
                        }else if($usrtyp==11){
                            $utype=$usrtyp;
                            $hdname="Customer";
                        }else if($usrtyp==12){
                            $utype=$usrtyp;
                            $hdname="Customer";
                        }
                        else if($usrtyp==70){
                            $utype=$usrtyp;
                            $hdname="Customer";
                        }
                        else if($usrtyp==143){
                            $utype=$usrtyp;
                            $hdname="Customer";
                        }
                        else if($usrtyp==73){
                            $utype=$usrtyp;
                            $hdname="Creditor";
                        }
                        
                        $tot_cr=0;
                        $tot_db=0;

                        $opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
                        
                        if($opnbalamt=="")$opnbalamt=0;
                        $opening_balamnt=$opnbalamt;
                        // Initialize variables for last debit and credit transactions
                        $last_debit_date = null;
                        $last_debit_amount = 0;
                        $last_credit_date = null;
                        $last_credit_amount = 0;
                        // Ensure the data is sorted by date (ascending)
                        usort($usrdtl, function ($a, $b) {
                            return strtotime($a['createddate']) - strtotime($b['createddate']);
                        });
                        foreach ($usrdtl as $usrrec) {
                            //echo"<br>usrdtl=".$usrrec['id'];

                            //==========conditions============
                                $ledg=$usrrec;
                                $adjid=$ledg['id'];
                                $gstin=$ledg['gstin'];
                                $pcode = $ledg['party_code'];
                                $pan = $ledg['pan_no'];
                                
                                if($ledg['type']==5){
                                    if($ledg['dr']!=NULL){
                                        $dbcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
                                        if($dbcnt>1){
                                            $ledg['dr']=$db->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
                                        }
                                    }
                                    else if($ledg['cr']!=NULL){
                                        $cdcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
                                        if($cdcnt>1){
                                            $ledg['cr']=$db->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
                                        }
                                    }
                                }

                                $dr=$ledg['dr'];
                                $cr=$ledg['cr'];
                                $created_date = $ledg['createddate'];  // Get transaction date
                                // Check if transaction falls within the specified date range
                                if (strtotime($created_date) >= strtotime($fdts) && strtotime($created_date) <= strtotime($tdts)) {
                                    // Track Last Debit within date range
                                    if ($dr > 0 && (is_null($last_debit_date) || strtotime($created_date) > strtotime($last_debit_date))) {
                                        $last_debit_date = $created_date;
                                        $last_debit_amount = $dr;
                                    }

                                    // Track Last Credit within date range
                                    if ($cr > 0 && (is_null($last_credit_date) || strtotime($created_date) > strtotime($last_credit_date))) {
                                        $last_credit_date = $created_date;
                                        $last_credit_amount = $cr;
                                    }
                                }
                                //=============from to date specific============
                                    if(strtotime($ledg['createddate'])>=strtotime($fdts) && strtotime($ledg['createddate'])<=strtotime($tdts)){
                                        $tot_db+=$dr;
                                        $tot_cr+=$cr;
                                    }
                                    else if(strtotime($ledg['createddate'])<strtotime($fdts)){
                                        $ledg['bal']=$opening_balamnt+$cr-$dr;
                                        $opening_balamnt=$ledg['bal'];
                                    }
                                //=============from to date specific============
                                unset($ledg);
                            //==========conditions============
                        }
                        // Calculate Debit Ageing
                        if (!is_null($last_debit_date)) {
                            $today_date = date("Y-m-d"); // Get today's date
                            $debit_ageing = (strtotime($today_date) - strtotime($last_debit_date)) / (60 * 60 * 24).' days'; // Convert to days
                        } else {
                            $debit_ageing = "N/A"; // No debit found
                        }
                        $closing_balance=$opening_balamnt+$tot_cr-$tot_db;

                        $finsummary[$usrtyp][$usrid]['username']=$usrnm;
                        $finsummary[$usrtyp][$usrid]['gstin']=$gstin;
                        $finsummary[$usrtyp][$usrid]['party_code']=$pcode;
                        $finsummary[$usrtyp][$usrid]['pan_no']=$pan;
                        $all_obamnt+=$finsummary[$usrtyp][$usrid]['ob']=$opening_balamnt;
                        $all_dramnt+=$finsummary[$usrtyp][$usrid]['dr']=$tot_db;
                        $all_cramnt+=$finsummary[$usrtyp][$usrid]['cr']=$tot_cr;
                        $all_cbamnt+=$finsummary[$usrtyp][$usrid]['cb']=$closing_balance;
                        //$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
                        $opening_balamnt=number_format((float)$opening_balamnt, 2, '.', '');
                        $tot_db=number_format((float)$tot_db, 2, '.', '');
                        $tot_cr=number_format((float)$tot_cr, 2, '.', '');
                        $closing_balance=number_format((float)$closing_balance, 2, '.', '');
                        $closing_balance_label = ($closing_balance >= 0) ? 'CR' : 'DR';
                        $closing_balance_formatted = number_format(abs($closing_balance), 2, '.', '') . ' ' . $closing_balance_label;

                        if($usrtyp==1){ $usrnm; }else if($usrtyp==2){ $usrnm;}else if($usrtyp==3){$usrnm; }
                        $output .= '<tr class="">';
                  $output .= '<td>' . $sl . '</td>';
                  $output .= '<td >' . $hdname . '</td>
            <td>' . $usrnm . '</td>
            <td>' . $pcode . '</td>
            <td>' . $pan . '</td>
            <td>'.$gstin.'</td>
            <td>'.$tot_db.'</td>
            <td>'.$opening_balamnt.'</td>
            <td>'.$tot_cr.'</td>
            <td>'.$closing_balance.'</td>
            <td>'.$closing_balance_label.'</td>
            <td>'.$last_debit_date.'</td>
            <td>'.number_format((float)$last_debit_amount, 2, '.', '').'</td>
            <td>'.$last_credit_date.'</td>
            <td>'.number_format((float)$last_credit_amount, 2, '.', '').'</td>
            <td>'.$debit_ageing.'</td>
            </tr>';
            }
            $sl++; // Increment serial number correctly

        }
    
        
      }else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
}  
$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mt-1">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right mt-1">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
if ($total_links > 4) {
      if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                  $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
      } else {
            $end_limit = $total_links - 5;
            if ($page > $end_limit) {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $end_limit; $count <= $total_links; $count++) {
                        $page_array[] = $count;
                  }
            } else {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $page - 1; $count <= $page + 1; $count++) {
                        $page_array[] = $count;
                  }
                  $page_array[] = '...';
                  $page_array[] = $total_links;
            }
      }
} else {
      for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
      }
}

for ($count = 0; $count < count($page_array); $count++) {
      if ($page == $page_array[$count]) {
            $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';
            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                  $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
            } else {
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
            } else {
                  $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
            }
      }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';
$response["tbl"] = $output;
$response["pgHtml"] = $output1;
$response["gstin_list"] = array_values($gstin_list); // Send GSTIN values as an array


echo json_encode($response);