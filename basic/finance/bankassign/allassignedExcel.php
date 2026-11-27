<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'] ?? null;

function getDtls($con, $scrchfld, $table, $where)
{
    $returnfld = "Not Available";
    // echo "select $scrchfld from $table where $where";
    
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $where") or die(mysqli_error($con));
    if ($sqlqry && mysqli_num_rows($sqlqry) > 0) {
        $fetchs = mysqli_fetch_object($sqlqry);
        if (!empty($fetchs->$scrchfld)) {
            $returnfld = $fetchs->$scrchfld;
        }
    }
    return $returnfld;
}
function showValue($value)
{
    return (!empty($value)) ? $value : "Not Available";
}

function inList($con, array $vals)
{
    $vals = array_unique(array_map('strval', array_filter($vals, function ($v) {
        return $v !== null && $v !== '';
    })));
    if (empty($vals)) {
        return null;
    }
    $parts = [];
    foreach ($vals as $v) {
        $parts[] = "'" . mysqli_real_escape_string($con, $v) . "'";
    }
    return implode(',', $parts);
}

function fetchMap($con, $sql)
{
    $map = [];
    $res = mysqli_query($con, $sql);
    if ($res) {
        while ($row = mysqli_fetch_object($res)) {
            if (!array_key_exists($row->k, $map)) {
                $map[$row->k] = $row;
            }
        }
        mysqli_free_result($res);
    }
    return $map;
}

// Returns [key => count] from a query that selects columns "k" and "cnt"
function countMap($con, $sql)
{
    $map = [];
    $res = mysqli_query($con, $sql);
    if ($res) {
        while ($row = mysqli_fetch_object($res)) {
            $map[$row->k] = (int)$row->cnt;
        }
        mysqli_free_result($res);
    }
    return $map;
}

function keyedLookup($con, array $keys, $template)
{
    $in = inList($con, $keys);
    if ($in === null) {
        return [];
    }
    return fetchMap($con, str_replace('{IN}', $in, $template));
}

function colOf(array $map, $prop)
{
    $out = [];
    foreach ($map as $r) {
        $out[] = $r->$prop ?? null;
    }
    return $out;
}

// Same status logic as the listing page
function calcAssignStatus($unassigned, $finalassigned, $fullyassigned)
{
    if ($unassigned == 0) {
        return 'Unassigned / Initial';
    } elseif ($finalassigned > 0) {
        return 'Partially Assigned';
    } elseif ($fullyassigned > 0) {
        return 'Fully Assigned';
    } 
    return 'Unassigned / Initial';
}


$pageName = $_POST['pageName'] ?? '';
$query    = $_POST['query'] ?? '';
$_SESSION['pgNum'] = $page ?? null;

$filename = 'allpaymentassign.csv';
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

$out = fopen('php://output', 'w');
fputcsv($out, array(
    "SN", "Organization", "Transaction For", "Request Date", "Request No.", "Request By",
    "Payment To", "Request Amount", "Transaction Type", "Payment Mode", "Transaction Amount", "Paid Amount", "Assign Status", "Confirmation Details", "Final Approval Date", "Request Project", "Request Sub Project", "Statement Import Date", "Imported By",
    "Statement Approval Last Date"
));

if ($pageName == "allpaymentassign") {

    $resultQuery = "SELECT
                    A.*,
                    org.organisation,
                    emp.fullname,
                    prj.pname,
                    sub.spname
                    FROM (
                        SELECT
                            pr_num AS request_no,
                            payreq_dt AS request_date,
                            request_for,
                            project_id AS prj_id,
                            sub_prj AS subprj_id,
                            organisation_id AS org_id,
                            pay_request_id As pay_request_id,
                            payreq_by_id AS payreqby_id,
                            payreq_amt AS req_amount,
                            order_num AS order_number
                        FROM fin_all_pay_request
                        WHERE request_for!='Operator' AND request_for!='Rent'
                        UNION ALL 
                        SELECT 
                            x.rqstno AS request_no, 
                            x.rqst_date AS request_date, 
                            x.rqstfor AS request_for, 
                            x.projectid AS prj_id, 
                            x.subprojectid AS subprj_id,  
                            y.orgid AS org_id, 
                            x.pay_request_id AS pay_request_id, 
                            y.enteredby AS payreqby_id,
                            x.rqst_amount AS req_amount,
                            NULL AS order_number
                        FROM prj_optr_payrqst x
                        LEFT JOIN prj_optr_master y ON x.operatorid = y.operatorid
                        UNION ALL 
                        SELECT 
                            x.rnt_rqst_num AS request_no, 
                            y.payreq_dt AS request_date, 
                            y.request_for AS request_for, 
                            x.p_id AS prj_id, 
                            x.sp_id AS subprj_id,  
                            y.organisation_id AS org_id, 
                            x.payreq_id AS pay_request_id, 
                            y.payreq_by_id AS payreqby_id,
                            x.rate AS req_amount,
                            NULL AS order_number
                        FROM fin_payment_request_rent_details x
                        LEFT JOIN fin_all_pay_request y ON x.payreq_id = y.id 
                        UNION ALL
                        SELECT
                            req_no AS request_no,
                            DATE(req_time) AS request_date,
                            'Expense' AS request_for,
                            project_id AS prj_id,
                            sub_project_id AS subprj_id,
                            prj_org_id AS org_id,
                            id AS pay_request_id,
                            req_by AS payreqby_id,
                            total_amount AS req_amount,
                            NULL AS order_number
                        FROM exp_payment_request
                        UNION ALL
                        SELECT
                            lcd_uniqueId AS request_no,
                            DATE(lc_dt) AS request_date,
                            'LC_Processing' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            lc_amnt AS req_amount,
                            NULL AS order_number
                        FROM fin_lc_discunt
                        UNION ALL
                        SELECT
                            x.req_id AS request_no,
                            y.created_on AS request_date,
                            'Arrear_Assignment' AS request_for,
                            y.prj_name AS prj_id,
                            y.sprj_name AS subprj_id,
                            y.org_nm AS org_id,
                            y.id AS pay_request_id,
                            y.created_by AS payreqby_id,
                            x.net_pay AS req_amount,
                            NULL AS order_number
                        FROM hr_employee_salary_arrear_report x
                        RIGHT JOIN hr_employee_salary_arrear_processing y
                        ON y.id = x.unique_id
                        UNION ALL
                        SELECT
                            af_req_id AS request_no,
                            created_on AS request_date,
                            'Asset Finance' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            NULL AS payreqby_id,
                            afl_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_assetfinance_request
                        UNION ALL
                        SELECT
                            discount_req_no AS request_no,
                            created_on AS request_date,
                            'Bill_Discounting' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            organ_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            request_amount AS req_amount,
                            NULL AS order_number
                        FROM fin_rxil_discounting
                        UNION ALL
                        SELECT
                            x.request_num AS request_no,
                            x.created_at AS request_date,
                            'Bank Transfer' AS request_for,
                            y.prjId AS prj_id,
                            y.subprjId AS subprj_id,
                            y.org_id AS org_id,
                            x.id AS pay_request_id,
                            x.created_by AS payreqby_id,
                            x.transfer_amt  AS req_amount,
                            NULL AS order_number
                        FROM internal_fund_transfer x
                        LEFT JOIN internal_fund_transfer_details y
                        ON x.id = y.parent_id
                        WHERE y.type = 'FROM'
                        UNION ALL
                        SELECT
                            req_no AS request_no,
                            created_on AS request_date,
                            'Bonus' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            bonus_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_bonus_request
                        UNION ALL
                        SELECT
                            CAST(chq_request_number AS CHAR) AS request_no,
                            entrydate AS request_date,
                            'Cheque' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            organisation AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            chqrqamnt AS req_amount,
                            NULL AS order_number
                        FROM chqissueentry
                        UNION ALL
                        SELECT
                            dd_no AS request_no,
                            dd_date AS request_date,
                            'DD' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            orgns_dd AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            dd_amt AS req_amount,
                            NULL AS order_number
                        FROM fin_ddtls
                        UNION ALL
                        SELECT
                            fd_no AS request_no,
                            fd_date AS request_date,
                            'FD' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            orgnist AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            fd_amt AS req_amount,
                            NULL AS order_number
                        FROM fin_fddtls
                        UNION ALL
                        SELECT
                            req_id AS request_no,
                            created_on AS request_date,
                            'Loan Advance' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            NULL AS payreqby_id,
                            l_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_advanceloan_request
                        UNION ALL
                        SELECT
                            reffno AS request_no,
                            createdon AS request_date,
                            'Loan Assignment' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            orgid AS org_id,
                            id AS pay_request_id,
                            userid AS payreqby_id,
                            loanamnt AS req_amount,
                            NULL AS order_number
                        FROM fin_loan_master
                        UNION ALL
                        SELECT
                            CAST(unique_id AS CHAR) AS request_no,
                            created_on AS request_date,
                            'Patty_Cash' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            req_amount AS req_amount,
                            NULL AS order_number
                        FROM fin_patty_cash_request
                        UNION ALL
                        SELECT
                            early_sal_req_id AS request_no,
                            created_on AS request_date,
                            'Salary Advance' AS request_for,
                            prj_id AS prj_id,
                            subj_id AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            NULL AS payreqby_id,
                            esal_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_earlysalary_request
                        UNION ALL
                        SELECT
                            x.req_id AS request_no,
                            y.created_on AS request_date,

                            CASE
                                WHEN fpe.trnscto = 'HR' THEN 'HR'
                                ELSE 'Salary Processing'
                            END AS request_for,

                            x.prj_id AS prj_id,
                            x.subprj_id AS subprj_id,
                            x.org_nm AS org_id,
                            y.id AS pay_request_id,
                            y.created_by AS payreqby_id,
                            x.net_pay AS req_amount,
                            NULL AS order_number

                        FROM hr_employee_salary_report x

                        LEFT JOIN hr_employee_salary_processing y
                            ON y.id = x.unique_id

                        LEFT JOIN fin_payment_entry fpe
                            ON fpe.preqnum = SUBSTRING_INDEX(x.req_id, '_', 1)
                        UNION ALL
                        SELECT
                            settlement_unique_id AS request_no,
                            created_on AS request_date,
                            'FNF' AS request_for,
                            project_id AS prj_id,
                            subproject_id AS subprj_id,
                            organization_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            final_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_fnf_settlements
                        ) AS A
                    LEFT JOIN prj_organisation org ON org.id = A.org_id
                    LEFT JOIN mstr_emp emp ON emp.id = A.payreqby_id
                    LEFT JOIN prj_project prj ON prj.id = A.prj_id
                    LEFT JOIN prj_subproject sub ON sub.id = A.subprj_id
                    WHERE 1=1
                    $query";

    $statement = mysqli_query($con, $resultQuery);
    $rows = [];
    if ($statement) {
        while ($r = mysqli_fetch_object($statement)) {
            $rows[] = $r;
        }
        mysqli_free_result($statement);
    }

    if (!empty($rows)) {
        $cleanOf   = [];
        $cleanList = [];
        $pidList   = [];
        $trnsList  = [];
        foreach ($rows as $idx => $r) {
            $c = preg_replace('/_.+$/', '', $r->request_no);
            $cleanOf[$idx] = $c;
            $cleanList[]   = $c;
            $pidList[]     = $r->pay_request_id;
            $trnsList[]    = $r->request_for;
        }

        // Payment assignment status counts (one grouped query per status, for all request numbers)
        $unassignedMap = [];
        $finalMap      = [];
        $fullyMap      = [];
        $inAll = inList($con, $cleanList);
        if ($inAll !== null) {
            $unassignedMap = countMap($con, "
                SELECT preqnum AS k, COUNT(*) AS cnt
                FROM fin_payment_entry
                WHERE preqnum IN ({$inAll})
                GROUP BY preqnum");

            $finalMap = countMap($con, "
                SELECT preqnum AS k, COUNT(*) AS cnt
                FROM fin_payment_entry
                WHERE pay_approval_stat = '1'
                  AND preqnum IN ({$inAll})
                GROUP BY preqnum");

            $fullyMap = countMap($con, "
                SELECT preqnum AS k, COUNT(*) AS cnt
                FROM fin_payment_entry
                WHERE pay_approval_stat = '2'
                  AND preqnum IN ({$inAll})
                GROUP BY preqnum");
        }

        // Transaction amount
        $tranMap = keyedLookup($con, $cleanList,
            "SELECT pr_num AS k, transac_amt FROM fin_banking_imports WHERE pr_num IN ({IN}) ORDER BY id ASC");

        // Collect cheque request numbers and issue IDs
        $chqReqNos = [];
        $chqIssueIds = [];

        foreach ($rows as $r) {
            if (($r->request_for ?? '') == 'Cheque') {
                $chqReqNos[] = $r->request_no;
                $chqIssueIds[] = $r->pay_request_id;
            }
        }

        // Cheque book number
        $chqIssueMap = keyedLookup($con, $chqIssueIds,
            "SELECT id AS k, chq_book_number FROM chqissueentry WHERE id IN ({IN})");

        $chqBookMap = keyedLookup($con, colOf($chqIssueMap, 'chq_book_number'),
            "SELECT id AS k, no_ofchq FROM chq_bkno_list WHERE id IN ({IN})");

        // Map cheque request + cheque issue ID to actual payment-entry ID
        $chqPayMap = [];
        $inChqReq = inList($con, $chqReqNos);
        $inChqId  = inList($con, $chqIssueIds);

        if ($inChqReq !== null && $inChqId !== null) {
            $chqPayMap = fetchMap($con, "
                SELECT CONCAT(req_no, '|', chqno) AS k, payent_id
                FROM fin_payment_entry_chq
                WHERE req_no IN ({$inChqReq})
                  AND chqno IN ({$inChqId})
            ");
        }

        // Payment entry + statement + approval info
        $fpeMap = [];
        $inC = inList($con, $cleanList);
        $inT = inList($con, $trnsList);
        if ($inC !== null && $inT !== null) {
            $fpeWhere = "(fpe.preqnum IN ({$inC}) AND fpe.trnscto IN ({$inT}))";

            // Cheque payment entries are matched through fin_payment_entry_chq.payent_id
            if ($inChqReq !== null && $inChqId !== null) {
                $fpeWhere = "({$fpeWhere} OR (
                    fpe.trnscto = 'Cheque'
                    AND fpe.id IN (
                        SELECT payent_id
                        FROM fin_payment_entry_chq
                        WHERE req_no IN ({$inChqReq})
                          AND chqno IN ({$inChqId})
                    )
                ))";
            }
            $fpeMap = fetchMap($con, "SELECT
                    -- CONCAT(fpe.preqnum, '|', fpe.trnscto) AS k,
                    CASE
                        WHEN fpe.trnscto = 'Cheque' THEN fpe.id
                        ELSE CONCAT(fpe.preqnum, '|', fpe.trnscto)
                    END AS k,
                    fpe.id,
                    fpe.pmt_no,
                    fpe.payment_mode,
                    fpe.trnsc_type,
                    fpe.statement_id,
                    fpe.pay_approval_stat,
                    fpe.sec_apprv_date,
                    fpe.confirmation_status,
                    fpe.confirmation_stage,
                    fsp.upload_dt,
                    fsp.upload_by,
                    uploademp.fullname AS imported_by,
                    assignemp.fullname AS assigned_by,
                    MAX(bram.created_on) AS last_approved_date
                FROM fin_payment_entry fpe
                LEFT JOIN fin_statement_preview fsp ON fsp.id = fpe.statement_id
                LEFT JOIN mstr_emp uploademp ON uploademp.id = fsp.upload_by
                LEFT JOIN mstr_emp assignemp ON assignemp.id = fpe.frst_apprv
                LEFT JOIN bnkimp_req_aprvl_msg bram
                    ON bram.request_id = fpe.statement_id
                    AND bram.req_status = '1'
                WHERE ({$fpeWhere})
                AND fpe.pay_approval_stat IN ('1','2')
                GROUP BY fpe.id
                ORDER BY fpe.id ASC");
        }

        // Supplier
        $supReqMap  = keyedLookup($con, $pidList,
            "SELECT x.payreq_id AS k, y.supplier_name FROM fin_payment_request_supplier x LEFT JOIN prj_supplier y ON x.splrnm = y.id WHERE x.payreq_id IN ({IN})");
        $supPaidMap = keyedLookup($con, $pidList,
            "SELECT pay_rqst_id AS k, paid_amount, ponum AS assignPonm FROM fin_payment_entry_supplier WHERE pay_rqst_id IN ({IN})");

        // Transporter
        $trnReqMap  = keyedLookup($con, $pidList,
            "SELECT trns.payreq_id AS k, prj.transport_name FROM fin_payment_request_transporter trns LEFT JOIN prj_transport prj ON trns.trnsprtnm = prj.id WHERE trns.payreq_id IN ({IN})");
        $trnPaidMap = keyedLookup($con, $pidList,
            "SELECT x.pay_rqst_id AS k, x.paidamnt, x.ponum AS assignPonm FROM fin_payment_entry_transporter x WHERE x.pay_rqst_id IN ({IN})");

        // Vendor
        $vndReqMap  = keyedLookup($con, $pidList,
            "SELECT x.payreq_id AS k, z.vendor_name FROM fin_payment_request_vendor x LEFT JOIN prj_vendor z ON x.vendornm = z.id WHERE x.payreq_id IN ({IN})");
        $vndPaidMap = keyedLookup($con, $pidList,
            "SELECT pay_rqst_id AS k, paid_amnt, jobodr_num AS assignPonm FROM fin_payment_entry_vendor WHERE pay_rqst_id IN ({IN})");

        // Withdraw
        $wdReqMap   = keyedLookup($con, $pidList,
            "SELECT payreq_id AS k, drwrnm FROM fin_payment_request_withdraw WHERE payreq_id IN ({IN})");
        $wdPaidMap  = keyedLookup($con, $pidList,
            "SELECT pay_rqst_id AS k, paid_wd_amt, NULL AS assignPonm FROM fin_payment_entry_owner_withdraw WHERE pay_rqst_id IN ({IN})");

        // Collection
        $colReqMap  = keyedLookup($con, $pidList,
            "SELECT x.payreq_id AS k, y.companynm FROM fin_payment_request_collection x LEFT JOIN fin_customers y ON x.client_nm = y.id WHERE x.payreq_id IN ({IN})");
        $colPaidMap = keyedLookup($con, $pidList,
            "SELECT x.pay_rqst_id AS k, x.paid_col_amt, NULL AS assignPonm FROM fin_payment_entry_collection x WHERE x.pay_rqst_id IN ({IN})");

        // GST
        $gstReqMap  = keyedLookup($con, $pidList,
            "SELECT payreq_id AS k, gstin FROM fin_payment_request_gst WHERE payreq_id IN ({IN})");
        $gstPaidMap = keyedLookup($con, $pidList,
            "SELECT pay_rqst_id AS k, paid_gst_amt, gstnum AS assignPonm FROM fin_payment_entry_gst WHERE pay_rqst_id IN ({IN})");

        // Others (+ dynamic subtype lookups grouped per table/column)
        $othReqMap  = keyedLookup($con, $pidList,
            "SELECT x.payreq_id AS k, x.prtclr, x.othrhead FROM fin_payment_request_others x WHERE x.payreq_id IN ({IN})");
        $othPaidMap = keyedLookup($con, $pidList,
            "SELECT x.pay_rqst_id AS k, x.paid_othr_amt, NULL AS assignPonm FROM fin_payment_entry_others x WHERE x.pay_rqst_id IN ({IN})");
        $othSubMap  = keyedLookup($con, colOf($othReqMap, 'othrhead'),
            "SELECT id AS k, subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id IN ({IN})");

        $othGroupIds = [];
        foreach ($othReqMap as $o) {
            if (empty($o->prtclr) || $o->prtclr == 0) {
                continue;
            }
            $s = $othSubMap[$o->othrhead] ?? null;
            if ($s && $s->lnkwith != 'Indivisual' && !empty($s->lnkwith) && !empty($s->col_nm)) {
                $othGroupIds[$s->lnkwith . '|' . $s->col_nm][] = $o->prtclr;
            }
        }
        $othValMap = [];
        foreach ($othGroupIds as $grp => $ids) {
            list($tbl, $col) = explode('|', $grp, 2);
            $in = inList($con, $ids);
            if ($in === null) {
                continue;
            }
            foreach (fetchMap($con, "SELECT id AS k, {$col} AS val FROM {$tbl} WHERE id IN ({$in})") as $k => $row) {
                $othValMap[$tbl . '|' . $col . '|' . $k] = $row;
            }
        }

        // Operator
        $oprReqMap  = keyedLookup($con, $pidList,
            "SELECT x.pay_request_id AS k, y.operatorname FROM prj_optr_payrqst x LEFT JOIN prj_optr_master y ON x.operatorid = y.operatorid WHERE x.pay_request_id IN ({IN})");
        $oprPaidMap = keyedLookup($con, $pidList,
            "SELECT pay_request_id AS k, amountpaid, NULL AS assignPonm FROM fin_payment_entry_operator WHERE pay_request_id IN ({IN})");

        // Rent
        $rntReqMap  = keyedLookup($con, $pidList,
            "SELECT x.payreq_id AS k, y.companynm FROM fin_payment_request_rent_details x LEFT JOIN prj_creditor y ON x.client = y.id WHERE x.payreq_id IN ({IN})");
        $rntPaidMap = keyedLookup($con, $pidList,
            "SELECT pay_rqst_id AS k, paid_rent_amt, rnt_code AS assignPonm FROM fin_payment_entry_rent WHERE pay_rqst_id IN ({IN})");

        // LC Processing
        $lcReqMap  = keyedLookup($con, $cleanList,
            "SELECT lcp.lcd_uniqueId AS k, su.supplier_name, su.id FROM fin_lc_discunt lcp LEFT JOIN prj_supplier su ON lcp.suplr_id = su.id WHERE lcp.lcd_uniqueId IN ({IN})");
        $lcPaidMap = keyedLookup($con, colOf($lcReqMap, 'id'),
            "SELECT pay_rqst_id AS k, transc_amt, NULL AS assignPonm FROM fin_payment_entry_lc WHERE pay_rqst_id IN ({IN})");

        // Expense
        $expReqMap  = keyedLookup($con, $cleanList,
            "SELECT x.req_no AS k, m.fullname, x.id FROM exp_payment_request x LEFT JOIN mstr_emp m ON m.id = x.req_for WHERE x.req_no IN ({IN})");
        $expPaidMap = keyedLookup($con, colOf($expReqMap, 'id'),
            "SELECT pay_rqst_id AS k, paid_exp_amt, NULL AS assignPonm FROM fin_payment_entry_expense WHERE pay_rqst_id IN ({IN})");

        // Arrear
        $arrReqMap  = keyedLookup($con, $cleanList,
            "SELECT har.req_id AS k, har.emp_id FROM hr_employee_salary_arrear_report har WHERE har.req_id IN ({IN})");
        $arrEmpMap  = keyedLookup($con, colOf($arrReqMap, 'emp_id'),
            "SELECT id AS k, fullname FROM mstr_emp WHERE id IN ({IN})");
        $arrPaidMap = keyedLookup($con, $cleanList,
            "SELECT reqst_no AS k, net_arr_pay, NULL AS assignPonm FROM fin_payment_entry_arrear WHERE reqst_no IN ({IN})");

        // Asset Finance (match on either astfinl_id or af_req_id)
        $afReqMap = [];
        $inCa = inList($con, $cleanList);
        if ($inCa !== null) {
            $res = mysqli_query($con, "SELECT x.astfinl_id AS k1, x.af_req_id AS k2, y.fullname
                FROM hr_assetfinance_request x
                LEFT JOIN mstr_emp y ON x.name_id = y.id
                WHERE x.astfinl_id IN ({$inCa}) OR x.af_req_id IN ({$inCa})
                ORDER BY x.id ASC");
            if ($res) {
                while ($r = mysqli_fetch_object($res)) {
                    foreach (array('k1', 'k2') as $kf) {
                        $kk = $r->$kf;
                        if ($kk !== null && !array_key_exists($kk, $afReqMap)) {
                            $afReqMap[$kk] = $r;
                        }
                    }
                }
                mysqli_free_result($res);
            }
        }
        $afPaidMap = keyedLookup($con, $cleanList,
            "SELECT af_req_id AS k, afl_amount, NULL AS assignPonm FROM fin_payment_entry_asset_fin WHERE af_req_id IN ({IN})");

        // Bill Discounting
        $bldReqMap = keyedLookup($con, $cleanList,
            "SELECT frd.discount_req_no AS k, frd.id, me.fullname FROM fin_rxil_discounting frd LEFT JOIN mstr_emp me ON me.id = frd.finacer_id WHERE frd.discount_req_no IN ({IN})");
        $bldPaidMap = [];
        $inBldId = inList($con, colOf($bldReqMap, 'id'));
        $inBldC  = inList($con, $cleanList);
        if ($inBldId !== null && $inBldC !== null) {
            $bldPaidMap = fetchMap($con, "SELECT
                    CONCAT(x.pay_rqst_id, '|', x.req_no) AS k,
                    x.total_amount,
                    d.inv_no AS assignPonm
                FROM fin_payment_entry_rxil x
                LEFT JOIN fin_payment_entry_rxil_dtls d ON d.payEntRxil_id = x.id
                WHERE x.pay_rqst_id IN ({$inBldId})
                  AND x.req_no IN ({$inBldC})");
        }

        // Bank Transfer
        // $bnkMap = keyedLookup($con, $pidList,
        //     "SELECT fnbnktr.req_num_id AS k, bnk.accnm, bnk.accntnum, fnbnktr.paid_amnt FROM fin_bankaccount bnk LEFT JOIN fin_payment_entry_bank_trans fnbnktr ON bnk.id = fnbnktr.bnkaccnt WHERE fnbnktr.req_num_id IN ({IN})");
        // Bank Transfer - payee account (TO side), same logic as page 1
        $bnkPayeeMap = keyedLookup($con, $pidList,
            "SELECT d.parent_id AS k, bnk.accnm, bnk.accntnum
            FROM internal_fund_transfer_details d
            INNER JOIN fin_bankaccount bnk ON bnk.id = d.acc_name_id
            WHERE d.parent_id IN ({IN})
            AND d.type = 'TO'");

        // Bank Transfer - paid amount
        $bnkPaidMap = keyedLookup($con, $pidList,
            "SELECT req_num_id AS k, paid_amnt
            FROM fin_payment_entry_bank_trans
            WHERE req_num_id IN ({IN})");

        // Bonus
        $bonReqMap  = keyedLookup($con, $cleanList,
            "SELECT hbr.req_no AS k, hbr.b_id, me.fullname FROM hr_bonus_request hbr LEFT JOIN mstr_emp me ON me.id = hbr.b_id WHERE hbr.req_no IN ({IN})");
        $bonPaidMap = keyedLookup($con, $cleanList,
            "SELECT bonus_req_id AS k, totl_bonus_paid_amount, NULL AS assignPonm FROM fin_payment_entry_bonus WHERE bonus_req_id IN ({IN})");

        // Cheque
        $chqReqMap  = keyedLookup($con, $cleanList,
            "SELECT chq_request_number AS k, prps_typ, party_other_nm, party_rl_nm FROM chqissueentry WHERE chq_request_number IN ({IN})");
        $chqSupIds = [];
        foreach ($chqReqMap as $c) {
            if (($c->prps_typ ?? '') != '0') {
                $chqSupIds[] = $c->party_rl_nm ?? null;
            }
        }
        $chqSupMap  = keyedLookup($con, $chqSupIds,
            "SELECT id AS k, supplier_name FROM prj_supplier WHERE status = '1' AND id IN ({IN})");
        $chqPaidMap = keyedLookup($con, $cleanList,
            "SELECT req_no AS k, paid_amnt, NULL AS assignPonm FROM fin_payment_entry_chq WHERE req_no IN ({IN})");

        // Loan Advance
        $laReqMap  = keyedLookup($con, $cleanList,
            "SELECT halr.req_id AS k, me.fullname FROM hr_advanceloan_request halr LEFT JOIN mstr_emp me ON me.id = halr.fullname_id WHERE halr.req_id IN ({IN})");
        $laPaidMap = keyedLookup($con, $cleanList,
            "SELECT req_id AS k, SUM(l_amount) AS tot_amt FROM fin_payment_entry_loan_adv WHERE req_id IN ({IN}) GROUP BY req_id");

        // Loan Assignment
        $lnaReqMap  = keyedLookup($con, $cleanList,
            "SELECT reffno AS k, loan_accntno, id FROM fin_loan_master WHERE reffno IN ({IN})");
        $lnaPaidMap = keyedLookup($con, $cleanList,
            "SELECT loan_id AS k, SUM(cash_amt) as tot_amt FROM fin_payment_entry_term_loan_oth WHERE loan_id IN ({IN})");

        // Patty Cash
        $pattyMap = keyedLookup($con, $cleanList,
            "SELECT patty_pr_num AS k, total_requested_amount, NULL AS assignPonm FROM fin_payment_entry_patty_cash WHERE patty_pr_num IN ({IN})");

        // Salary Advance
        $salReqMap  = keyedLookup($con, $cleanList,
            "SELECT esr.early_sal_req_id AS k, esr.id, emp.fullname AS payment_to, req.fullname AS req_by_user
             FROM hr_earlysalary_request esr
             LEFT JOIN hr_earlysalary_history esh ON esh.earlysalary_id = esr.id
             LEFT JOIN mstr_emp emp ON emp.id = esr.fullname_id
             LEFT JOIN mstr_emp req ON req.id = esh.created_by
             WHERE esr.early_sal_req_id IN ({IN})
             ORDER BY esr.id ASC");
        $salPaidMap = keyedLookup($con, colOf($salReqMap, 'id'),
            "SELECT early_sal_req_id AS k, SUM(amount_paid) AS tot_amt FROM fin_payment_entry_sal_adv WHERE early_sal_req_id IN ({IN}) GROUP BY early_sal_req_id");

        // Salary Processing
        $salProcMap = keyedLookup($con, $cleanList,
            "SELECT hsr.req_id AS k, hsp.created_on, me.fullname, fps.sp_amount
             FROM hr_employee_salary_report hsr
             LEFT JOIN hr_employee_salary_processing hsp ON hsp.id = hsr.unique_id
             LEFT JOIN mstr_emp me ON me.id = hsr.emp_id
             LEFT JOIN fin_payment_entry_sal_pro fps ON fps.sp_req_id = hsr.req_id
             WHERE hsr.req_id IN ({IN})
             ORDER BY hsr.id ASC");

        // DD / FD / FNF
        $ddMap  = keyedLookup($con, $pidList,
            "SELECT dd.id AS k, dd.benfry_dd, pedd.paid_amnt, NULL AS assignPonm
             FROM fin_ddtls dd
             LEFT JOIN fin_payment_entry_dd pedd ON pedd.ddno = dd.id
             WHERE dd.id IN ({IN})");
        $fdMap  = keyedLookup($con, $pidList,
            "SELECT fd.id AS k, fd.fd_banknm, fd.accntno, pefd.paid_amnt, NULL AS assignPonm
             FROM fin_fddtls fd
             LEFT JOIN fin_payment_entry_fd pefd ON pefd.fdno = fd.id
             WHERE fd.id IN ({IN})");
        $fnfMap = keyedLookup($con, $pidList,
            "SELECT fnf.id AS k, me.fullname, pefnf.total_requested_amount, NULL AS assignPonm
             FROM hr_fnf_settlements fnf
             LEFT JOIN fin_payment_entry_fnf pefnf ON pefnf.fnf_settlement_id = fnf.id
             LEFT JOIN mstr_emp me ON me.id = fnf.emp_id
             WHERE fnf.id IN ({IN})");

        // Variables carried across rows
        $payment_to = null;
        $suplrnm    = null;
        $req_id     = null;
        $lc_id      = null;

        $i = 1;
        foreach ($rows as $idx => $result) {

            $clean_preqnum = $cleanOf[$idx];

            // Payment assignment status from the preloaded counts
            $assign_status = calcAssignStatus(
                (int)($unassignedMap[$clean_preqnum] ?? 0),
                (int)($finalMap[$clean_preqnum] ?? 0),
                (int)($fullyMap[$clean_preqnum] ?? 0)
            );

            $payment_mode    = '';
            $statement_id    = '';
            $upload_dt       = '';
            $imported_by     = '';
            $assigned_by     = '';
            $last_stapp_date = '';
            $transac_amount  = '';
            $paid_amount     = '';
            $assignPonm      = '';
            $ordernumber     = '';
            $trnsc_type      = '';
            $upload_by       = '';
            $status          = '';
            $f_app_date      = '';

            $trnscto        = $result->request_for;
            $request_date   = $result->request_date;
            $request_for    = $result->request_for;
            $request_no     = $result->request_no;
            $pay_request_id = $result->pay_request_id;
            $req_amount     = $result->req_amount;

            $req_by_user   = $result->fullname ?? "Not Available";
            $org_name      = $result->organisation ?? "Not Available";
            $req_pjname    = $result->pname ?? "Not Available";
            $req_sbprjname = $result->spname ?? "Not Available";
            $order_number  = $result->order_number ?? "Not Available";

            $tr = $tranMap[$clean_preqnum] ?? null;
            $transac_amount = (!empty($tr->transac_amt)) ? $tr->transac_amt : "Not Available";


            if($assign_status=='Unassigned / Initial'){
                $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'initial payment assign' AND type = '0'");
                $resultqry = mysqli_fetch_object($qry);

                $initial_approver = $resultqry->employees;
                $str = str_replace(' ', '', $initial_approver);
                $array = explode(',', $str);
                $inAppID = array_map('trim', $array);
                $ids = implode(',', array_map('intval', $inAppID));

                $approverNames = [];
                if (!empty($ids)) {
                    $empQry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id IN ($ids) ORDER BY FIELD(id, $ids)");
                    while ($emp = mysqli_fetch_object($empQry)) {
                        $approverNames[] = $emp->fullname;
                    }
                }
                $assigned_by = implode(',', $approverNames);
            }

            if ($trnscto == "Cheque") {

                $original_request_no = $request_no;

                $chqIssue = $chqIssueMap[$pay_request_id] ?? null;
                $chqBook  = $chqBookMap[$chqIssue->chq_book_number ?? ''] ?? null;
                $chqNumb  = $chqBook->no_ofchq ?? '';

                if ($chqNumb !== '') {
                    $request_no = $original_request_no . " (" . $chqNumb . ")";
                }

                $chqKey     = $original_request_no . '|' . $pay_request_id;
                $chqPayment = $chqPayMap[$chqKey] ?? null;

                // $fp = $fpeMap['Cheque|' . ($chqPayment->payent_id ?? '')] ?? null;
                $fp = $fpeMap[$chqPayment->payent_id ?? ''] ?? null;

            } else {
                $fp = $fpeMap[$clean_preqnum . '|' . $trnscto] ?? null;
            }

            if ($fp) {
                $payment_mode    = $fp->payment_mode;
                $trnsc_type      = $fp->trnsc_type;
                $statement_id    = $fp->statement_id;
                $upload_dt       = (!empty($fp->upload_dt) && ($fp->upload_dt != '0000-00-00 00:00:00'))
                        ? date("d-m-Y", strtotime($fp->upload_dt))
                        : 'Not Available';
                $upload_by       = $fp->upload_by;
                $imported_by     = $fp->imported_by ?? 'Not Available';
                // $assigned_by     = $fp->assigned_by ?? 'Not Available';
                $last_stapp_date = !empty($fp->last_approved_date)
                    ? date("d-m-Y", strtotime($fp->last_approved_date))
                    : 'Not Available';

                if ($fp->pay_approval_stat == '2') {
                    $f_app_date = (!empty($fp->sec_apprv_date) && ($fp->sec_apprv_date != '0000-00-00 00:00:00'))
                        ? date("d-m-Y", strtotime($fp->sec_apprv_date))
                        : 'Not Available';
                } else {
                    $f_app_date = 'Not Approved Yet';
                }

                $stat = $fp->confirmation_status;
                if ($stat == '0') {
                    $status = ($fp->pay_approval_stat == '2') ? 'Approved' : 'Request Raised';
                } elseif ($stat != '1') {
                    $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $fp->id, 'stage_remark', 'status');
                } elseif ($stat == '1') {
                    $status = 'Approved';
                }

                if($assign_status=='Partially Assigned'){
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $url = "finance/bankassign/confirmation_approval.php";
                    $menuid = getMenuById($con, $url);
                    $deptid = getdeptid($con, $empid);
                    $stage_no = $fp->confirmation_stage;
                    $prjid = '';
                    $sprjid = '';
                    $request_amount = '';
                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                    $dtlsrefidcol = "parent_id"; // history table foreign key
                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                    $dtlsstatuscol = "status"; // history table approval status
                    $tblid = "id"; // primary key of main table
                    $refid = $fp->id;
                    $stageColumnHistory = "aprvstg";
                    $org_id = '';
                    if ($stat == 0 || $stat == 2) {
                        $assigned_by =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                    } else {
                        $assigned_by = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fp->id, $stat, 'stat_msg_by');
                    }
                }elseif($assign_status=='Fully Assigned'){
                    // $assigned_by  = $fp->assigned_by ?? 'Not Available';
                    $pmt_no = $fp->pmt_no ? $fp->pmt_no : "Not Given";
                    if (($payment_mode == "Online" || $payment_mode == "online") && ($trnsc_type=='Credit' || $trnsc_type=='credit')){
                        $stmt_map_id = getDtls($con, 'id', 'fin_coll_stmt_map', "txn_id='$pmt_no'");
                        if(!empty($stmt_map_id)){
                            $entry_coll_id = getDtls($con, 'id', 'fin_payment_entry_collection', "payent_id='$fp->id'");
                            if(!empty($entry_coll_id)){
                                $approve_res  = mysqli_fetch_object(mysqli_query($con, "SELECT approve_by FROM fin_coll_stmt_map_hstry WHERE parent_id='$stmt_map_id' AND hstry_status='1' ORDER BY id DESC LIMIT 1"));
                                $approve_by_id = $approve_res->approve_by;
                                $assigned_by = getDtls($con, 'fullname', 'mstr_emp', "id='$approve_by_id'");
                            }
                        }
                    }
                    else if ($payment_mode == "Online" || $payment_mode == "online" || $trnsc_type=='Debit' || $trnsc_type=='debit') {
                    $assigned_by = 'Babita Singh';
                    } else if ($payment_mode == "offline" || $payment_mode == "Offline") {
                    // $approval = 'Babaji Gouda';
                    $assigned_by = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fp->id, $stat, 'stat_msg_by');
                    } else {
                    $assigned_by = 'Not Available';
                    }
                }
            }

            switch ($trnscto) {
                case "Supplier":
                    $fthsplr = $supReqMap[$pay_request_id] ?? null;
                    $payment_to = $fthsplr->supplier_name ?? "Not Available";

                    $get_paid_amount = $supPaidMap[$pay_request_id] ?? null;
                    $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    $paid_amount = number_format($get_paid_amount->paid_amount ?? 0, 2);
                    break;

                case "Transporter":
                    $fthtrns = $trnReqMap[$pay_request_id] ?? null;
                    $payment_to = $fthtrns->transport_name ?? 'Not Available';

                    $get_paid_amount = $trnPaidMap[$pay_request_id] ?? null;
                    if ($get_paid_amount) {
                        $assignPonm  = $get_paid_amount->assignPonm ?? 'Not Available';
                        $paid_amount = $get_paid_amount->paidamnt ?? 'Not Available';
                    }
                    break;

                case "Vendor":
                    $fthvndrs = $vndReqMap[$pay_request_id] ?? null;
                    $payment_to = $fthvndrs->vendor_name ?? 'Not Available';

                    $get_paid_amount = $vndPaidMap[$pay_request_id] ?? null;
                    if ($get_paid_amount) {
                        $assignPonm  = $get_paid_amount->assignPonm ?? $assignPonm;
                        $paid_amount = $get_paid_amount->paid_amnt ?? 'Not Available';
                    }
                    break;

                case "Withdraw":
                    $fthwithDrw = $wdReqMap[$pay_request_id] ?? null;
                    $with_paid_amount = $wdPaidMap[$pay_request_id] ?? null;
                    if ($with_paid_amount) {
                        $paid_amount = $with_paid_amount->paid_wd_amt ?? 'Not Available';
                        $assignPonm  = $with_paid_amount->assignPonm ?? 'Not Available';
                    }
                    $payment_to = $fthwithDrw->drwrnm ?? $payment_to;
                    break;

                case "Collection":
                    $fthcln = $colReqMap[$pay_request_id] ?? null;
                    $Col_paid_amount = $colPaidMap[$pay_request_id] ?? null;
                    if ($Col_paid_amount) {
                        $paid_amount = $Col_paid_amount->paid_col_amt ?? 'Not Available';
                        $assignPonm  = $Col_paid_amount->assignPonm ?? 'Not Available';
                    }
                    $payment_to = $fthcln->companynm ?? $payment_to;
                    break;

                case "GST":
                    $fthgst = $gstReqMap[$pay_request_id] ?? null;
                    $payment_to = $fthgst->gstin ?? 'Not Available';

                    $get_paid_amount = $gstPaidMap[$pay_request_id] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_gst_amt ?? 'Not Available';
                        $assignPonm  = $get_paid_amount->assignPonm ?? 'Not Available';
                    }
                    break;

                case "Others":
                    $fthothr = $othReqMap[$pay_request_id] ?? null;
                    $request_for = 'Others';
                    if (!empty($fthothr) && !empty($fthothr->prtclr) && $fthothr->prtclr != 0) {
                        $res = $othSubMap[$fthothr->othrhead] ?? null;
                        if ($res) {
                            if ($res->lnkwith == 'Indivisual') {
                                $payment_to = $res->subtypenm ?? $payment_to;
                            } else {
                                $gt = $othValMap[$res->lnkwith . '|' . $res->col_nm . '|' . $fthothr->prtclr] ?? null;
                                if ($gt) {
                                    $payment_to = $gt->val ?? 'Not Available';
                                }
                            }
                        }
                    }

                    $with_paid_amount = $othPaidMap[$pay_request_id] ?? null;
                    if ($with_paid_amount) {
                        $paid_amount = $with_paid_amount->paid_othr_amt ?? 'Not Available';
                        $assignPonm  = $with_paid_amount->assignPonm ?? 'Not Available';
                    }
                    break;

                case "Operator":
                    $fthoprqr = $oprReqMap[$pay_request_id] ?? null;
                    $payment_to = $fthoprqr->operatorname ?? 'Not Available';

                    $get_paid_amount = $oprPaidMap[$pay_request_id] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->amountpaid ?? 'Not Available';
                        $assignPonm  = $get_paid_amount->assignPonm ?? 'Not Available';
                    }
                    break;

                case "Rent":
                    $fthrnt = $rntReqMap[$pay_request_id] ?? null;
                    $payment_to = $fthrnt->companynm ?? 'Not Available';

                    $get_paid_amount = $rntPaidMap[$pay_request_id] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_rent_amt ?? 'Not Available';
                        $assignPonm  = $get_paid_amount->assignPonm ?? 'Not Available';
                    }
                    break;

                case "LC_Processing":
                    $fthlcprocess = $lcReqMap[$clean_preqnum] ?? null;
                    $payment_to = $fthlcprocess->supplier_name ?? "Not Available";
                    $lc_id = $fthlcprocess->id ?? null;

                    $get_paid_amount = ($lc_id !== null) ? ($lcPaidMap[$lc_id] ?? null) : null;
                    $paid_amount = isset($get_paid_amount->transc_amt)
                        ? number_format($get_paid_amount->transc_amt, 2)
                        : "Not Available";
                    $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    $ordernumber = "Not Available";
                    break;

                case "Expense":
                    $fthexp = $expReqMap[$clean_preqnum] ?? null;
                    $payment_to = $fthexp->fullname ?? "Not Available";
                    $req_id = $fthexp->id ?? $req_id;

                    $get_paid_amount = $expPaidMap[$req_id] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_exp_amt ?? "Not Available";
                        $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Arrear_Assignment":
                    $ftharrear = $arrReqMap[$clean_preqnum] ?? null;
                    $empRow = $ftharrear ? ($arrEmpMap[$ftharrear->emp_id] ?? null) : null;
                    $payment_to = (!empty($empRow->fullname)) ? $empRow->fullname : "Not Available";

                    $get_paid_amount = $arrPaidMap[$clean_preqnum] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->net_arr_pay ?? "Not Available";
                        $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Asset Finance":
                    $fthassfin = $afReqMap[$clean_preqnum] ?? null;
                    $get_paid_amount = $afPaidMap[$clean_preqnum] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->afl_amount ?? "Not Available";
                        $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $payment_to    = $fthassfin->fullname ?? "Not Available";
                    $ordernumber   = 'Not Available';
                    $req_pjname    = 'Not Available';
                    $req_sbprjname = 'Not Available';
                    break;

                case "Bill_Discounting":
                    $fthbldis = $bldReqMap[$clean_preqnum] ?? null;
                    $get_paid_amount = $bldPaidMap[($fthbldis->id ?? '') . '|' . $clean_preqnum] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->total_amount ?? $paid_amount;
                        $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $payment_to  = $fthbldis->fullname ?? "Not Available";
                    $ordernumber = 'Not Available';
                    break;

               case "Bank Transfer":
                    $payee = $bnkPayeeMap[$pay_request_id] ?? null;
                    if (!empty($payee->accnm) && !empty($payee->accntnum)) {
                        $payment_to = $payee->accnm . '(' . $payee->accntnum . ')';
                    } else {
                        $payment_to = 'Not Available';
                    }

                    $bnkPaid = $bnkPaidMap[$pay_request_id] ?? null;
                    $paid_amount = $bnkPaid->paid_amnt ?? 'Not Available';
                    $ordernumber = 'Not Available';
                    break;

                case "Bonus":
                    $fthbonus = $bonReqMap[$clean_preqnum] ?? null;
                    $req_pjname    = 'Not Available';
                    $req_sbprjname = 'Not Available';
                    $ordernumber   = 'Not Available';
                    $payment_to    = $fthbonus->fullname ?? "Not Available";

                    $get_paid_amount = $bonPaidMap[$clean_preqnum] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->totl_bonus_paid_amount ?? "Not Available";
                        $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    break;

                case "Cheque":
                    $fthchq = $chqReqMap[$clean_preqnum] ?? null;
                    if (!empty($fthchq)) {
                        if (($fthchq->prps_typ ?? '') == '0') {
                            $suplrnm = $fthchq->party_other_nm ?? '';
                        } else {
                            $fthsplr = $chqSupMap[$fthchq->party_rl_nm ?? 0] ?? null;
                            $suplrnm = $fthsplr->supplier_name ?? '';
                        }
                    }
                    $payment_to = $suplrnm ?? "Not Available";

                    $get_paid_amount = $chqPaidMap[$clean_preqnum] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_amnt ?? "Not Available";
                        $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Loan Advance":
                    $fthloadv = $laReqMap[$clean_preqnum] ?? null;
                    $payment_to = $fthloadv->fullname ?? "Not Available";

                    $get_paid_amount = $laPaidMap[$clean_preqnum] ?? null;
                    $assignPonm  = 'Not Available';
                    $paid_amount = $get_paid_amount->tot_amt ?? "Not Available";
                    $ordernumber = 'Not Available';
                    break;

                case "Loan Assignment":
                    $fthloanassn = $lnaReqMap[$clean_preqnum] ?? null;
                    $payment_to = $fthloanassn->loan_accntno ?? 'Not Available';

                    $get_paid_amount = $lnaPaidMap[$fthloanassn->id ?? ''] ?? null;
                    if ($get_paid_amount) {
                        $assignPonm  = 'Not Available';
                        $paid_amount = $get_paid_amount->tot_amt ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Patty_Cash":
                    // $payment_to = 'Not Available';
                    $fthpatty_cash = mysqli_fetch_object(mysqli_query($con, "SELECT x.payment_creditor, x.head
                        FROM fin_patty_cash_request x 
                        WHERE x.unique_id = '$clean_preqnum'"));

                    if (!empty($fthpatty_cash) && !empty($fthpatty_cash->head) && $fthpatty_cash->head != 0) {
                        $res = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '{$fthpatty_cash->head}'"));
                        if ($res) {
                            if ($res->lnkwith == "Indivisual") {
                                $payment_to = $res->subtypenm ?? $payment_to;
                            } else {
                                $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthpatty_cash->payment_creditor}'"));
                                if ($gtprtclr) {
                                    $payment_to = $gtprtclr->{$res->col_nm} ?? 'Not Available';
                                }
                            }
                        }
                    }

                    $get_paid_amount = $pattyMap[$clean_preqnum] ?? null;
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->total_requested_amount ?? "Not Available";
                        $assignPonm  = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Salary Advance":
                    $fthsaladv = $salReqMap[$clean_preqnum] ?? null;
                    $req_by_user = $fthsaladv->req_by_user ?? "Not Available";
                    $payment_to  = $fthsaladv->payment_to ?? "Not Available";

                    $sap = $salPaidMap[$fthsaladv->id ?? ''] ?? null;
                    $paid_amount = $sap->tot_amt ?? $paid_amount;
                    $ordernumber = 'Not Available';
                    break;

                case "Salary Processing":
                case "HR":
                    $spd = $salProcMap[$clean_preqnum] ?? null;
                    $request_date = !empty($spd->created_on)
                        ? date("d-m-Y", strtotime($spd->created_on))
                        : 'Not Available';
                    $payment_to  = $spd->fullname ?? 'Not Available';
                    $paid_amount = $spd->sp_amount ?? 'Not Available';
                    $assignPonm  = 'Not Available';
                    $ordernumber = 'Not Available';
                    break;

                case "DD":
                    $ddresult = $ddMap[$pay_request_id] ?? null;
                    $payment_to  = $ddresult->benfry_dd ?? 'Not Available';
                    $paid_amount = $ddresult->paid_amnt ?? 'Not Available';
                    $assignPonm  = $ddresult->assignPonm ?? 'Not Available';
                    $ordernumber = 'Not Available';
                    break;

                case "FD":
                    $fdresult = $fdMap[$pay_request_id] ?? null;
                    $payment_to = isset($fdresult->fd_banknm)
                        ? $fdresult->fd_banknm . '(' . ($fdresult->accntno ?? '') . ')'
                        : 'Not Available';
                    $paid_amount = $fdresult->paid_amnt ?? $paid_amount;
                    $assignPonm  = $fdresult->assignPonm ?? $assignPonm;
                    $ordernumber = 'Not Available';
                    break;

                case "FNF":
                    $fnfresult = $fnfMap[$pay_request_id] ?? null;
                    $payment_to = isset($fnfresult->fullname) ? $fnfresult->fullname : 'Not Available';
                    $paid_amount = $fnfresult->total_requested_amount ?? $paid_amount;
                    $assignPonm  = $fnfresult->assignPonm ?? $assignPonm;
                    $ordernumber = 'Not Available';
                    break;

                default:
                    $payment_to  = "Not Available";
                    $paid_amount = "Not Available";
                    $ordernumber = "Not Available";
                    break;
            }

            $data = array(
                $i,
                showValue($org_name),
                showValue($request_for),
                showValue($request_date),
                showValue($request_no),
                showValue($req_by_user),
                showValue($payment_to),
                showValue(number_format($req_amount, 2)),
                showValue($trnsc_type),
                showValue($payment_mode),
                showValue($transac_amount),
                showValue($paid_amount),
                showValue($assign_status),
                showValue($assigned_by),
                // showValue($status),
                showValue($f_app_date),
                showValue($req_pjname),
                showValue($req_sbprjname),
                showValue($upload_dt),
                showValue($imported_by),
                showValue($last_stapp_date)
            );
            fputcsv($out, $data);
            $i++;
        }
    }
}

fclose($out);
exit();