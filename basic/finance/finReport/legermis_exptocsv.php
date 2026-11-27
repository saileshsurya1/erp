<?php
require_once('../../auth.php');
require_once('../../config.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: util4.php
# About Page: This page is used for Functionalities of tds Ledger,Epf Finance Reports.
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-01-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-01-2024
# Linked Page(s): gen_ledger_rep.php etc
# Database Tables: 
//======================================================================================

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
if (isset($_POST['action']) && $_POST['action'] == "genlist4ledgr") {
    $orgns = $_REQUEST['organisation_id'];
    $custid = $_REQUEST['c_id']; //genHead general head if selected then filter 
    $p_id = $_REQUEST['pname'];
    $sp_id = $_REQUEST['spname'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));


    if ($p_id != '') {
        $pconditoin = " AND b.project ='$p_id'";
        $pconditoin1 = " AND b.prj ='$p_id'";
        $pconditoin2 = " AND b.prj_name = '$p_id'";
        $pconditoin3 = " AND prj_name='$p_id'";
        $pconditoin4 = " AND a.prj_name='$p_id'";
        $pconditoin66 = " AND b.prj_id='$p_id'";
    } else {
        $pconditoin = "";
        $pconditoin1 = "";
        $pconditoin2 = "";
        $pconditoin3 = "";
        $pconditoin4 = "";
        $pconditoin66 = "";
    }
    if ($sp_id != '') {
        $spconditoin = " AND b.subproject='$sp_id'";
        $spconditoin1 = " AND b.subprj='$sp_id'";
        $spconditoin2 = " AND b.sprj_name = '$sp_id'";
        $spconditoin3 = " AND sprj_name ='$sp_id'";
        $spconditoin4 = " AND a.sprj_name ='$sp_id'";
        $spconditoin66 = " AND b.subprj_id ='$sp_id'";
    } else {
        $spconditoin = '';
        $spconditoin1 = '';
        $spconditoin2 = '';
        $spconditoin3 = '';
        $spconditoin4 = '';
        $spconditoin66 = '';
    }

    if (isset($custid) && $custid != "") {
        $idstmt = "AND a.expense_reasons=$custid";
        $idstmt2 = "AND inv_typ=$custid"; //2
        $idstmt3 = "AND b.othrhd=$custid"; //2
        $idstmt4 = "AND a.opnbalfor=$custid";
        $idstmt5 = "AND a.epf_employee=$custid";
        $idstmt6 = "AND a.esi_employee=$custid";
        $idstmt7 = "AND a.esi_employer=$custid";
        $idstmt66 = "AND b.head_id=$custid";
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
        $orgstmt66 = "AND b.org_id=$orgns";
        $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
    }
    $ledgrres = mysqli_query($con, "SELECT *
      FROM (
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
                        WHERE a.status = 1  $pconditoin1 $spconditoin1
                              AND d.status = '1'
                              AND (
                                    d.lnkwith = 'Indivisual'
                                    OR d.lnkwith = ''
                              ) $orgstmt1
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
                        WHERE a.status = 1 $pconditoin1 $spconditoin1
                              AND d.status = '1'
                              AND (
                                    d.lnkwith = 'Indivisual'
                                    OR d.lnkwith = ''
                              ) $orgstmt1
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
                              AND a.trnscto = 'Patty Cash'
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
                              AND a.trnscto = 'Patty Cash'
                              AND a.trnsc_type = 'Debit' $idstmt66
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
    ksort($finreport);
    $csvContent =  "Period - " . "," . $fmdate . ' to ' . $todate . "," . "," . "," . "," . "," . "Organisation - " . $orgnname . "," . "\n";
    $csvContent .= "S/N,Sub Type,Head,Opening Balance,Total Debit,Total Credit,Closing Balance\n";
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
            $ledg = $usrrec;
            $adjid = $ledg['id'];
            $gstin = $ledg['gstin'];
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
            if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
                $tot_db += $dr;
                $tot_cr += $cr;
            } else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
                $ledg['bal'] = $opening_balamnt + $cr - $dr;
                $opening_balamnt = $ledg['bal'];
            }
            unset($ledg);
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

        $csvContent .= $sl . "," . '"' . $usrnm . '"' . "," . '"' . $hdname . '"' . "," . $opening_balamnt . "," . $tot_db . "," . $tot_cr . "," . $closing_balance . "\n";
    }
    if ($credcnt > 0) {
        $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
        $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
        $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
        $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');

        $csvContent .= "Total" . "," . "," . "," . $all_obamnt . "," . $all_dramnt . "," . $all_cramnt . "," . $all_cbamnt . "," . "\n";
    }
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=general_ledger.csv");
    header("Pragma: no-cache");
    header("Expires: 0");
    echo $csvContent;
    exit();
}
