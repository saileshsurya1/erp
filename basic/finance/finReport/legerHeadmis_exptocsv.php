<?php
require_once('../../auth.php');
require_once('../../config.php');
// include "funcation_gen_ledg.php";
// $db = new Dbfunctions($con);
//======================================================================================
# Module Name: Finance Module
# Page Name: legerHeadmis_exptocv.php
# About Page: This page is used for Functionalities of tds Ledger,Epf Finance Reports.
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-01-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-01-2024
# Linked Page(s): gen_ledger_rep.php etc
# Database Tables: 
//======================================================================================
ini_set('memory_limit', '256M');
set_time_limit(300);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


function getRecordsfromDatabase($con, $fields, $table, $where = '', $orderby = '', $limit = '')
{
      if ($where != '') $where = " WHERE $where";
      if ($orderby != '') $orderby = " ORDER BY $orderby";
      if ($limit != '') $limit = " LIMIT $limit";
      $qry = "SELECT $fields FROM $table" . $where . $orderby . $limit;
      $recordSet = $con->query($qry);
      if ($recordSet === false) {

            echo "Error in query: " . $con->error;
      }
      return $recordSet;
}


function shownamefromidAlt($con, $fieldname, $table, $where)
{
      $qry = "SELECT $fieldname FROM $table WHERE $where ";
      $result = $con->query($qry);
      if ($result === false) {
            return "Error in query: " . $con->error;
      }
      if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (isset($row[$fieldname])) {
                  return $row[$fieldname];
            } else {
                  return "Index not found: $fieldname";
            }
      } else {
            return "No records found";
      }
}

function getGeneralLedgerstatement($con, $from_date, $to_date, $orgns, $cust_id, $p_id, $sp_id)
{
      $empid = $_SESSION['ERP_SESS_ID'];
      $fromdate = date("d-m-Y", strtotime($from_date));
      $todate = date("d-m-Y", strtotime($to_date));

      $companynm = shownamefromidAlt($con, "subtypenm", "fin_grouping_subtype", "id=$cust_id");
      if ($p_id != '') {
            $pconditoin = " AND b.project ='$p_id'";
            $pconditoin1 = " AND b.prj ='$p_id'";
            $pconditoin2 = " AND b.prj_name = '$p_id'";
            $pconditoin3 = " AND prj_name='$p_id'";
            $pconditoin4 = " AND a.prj_name='$p_id'";
            $pconditoin48 = " AND y.prj_id='$p_id'";
            $pconditoin66 = " AND b.prj_id='$p_id'";
      } else {
            $pconditoin = "";
            $pconditoin1 = "";
            $pconditoin2 = "";
            $pconditoin3 = "";
            $pconditoin4 = "";
            $pconditoin48 = "";
            $pconditoin66 = "";
      }
      if ($sp_id != '') {
            $spconditoin = " AND b.subproject='$sp_id'";
            $spconditoin1 = " AND b.subprj='$sp_id'";
            $spconditoin2 = " AND b.sprj_name = '$sp_id'";
            $spconditoin3 = " AND sprj_name ='$sp_id'";
            $spconditoin4 = " AND a.sprj_name ='$sp_id'";
            $spconditoin48 = " AND y.subprj_id ='$sp_id'";
            $spconditoin66 = " AND b.subprj_id ='$sp_id'";
      } else {
            $spconditoin = '';
            $spconditoin1 = '';
            $spconditoin2 = '';
            $spconditoin3 = '';
            $spconditoin4 = '';
            $spconditoin48 = '';
            $spconditoin66 = '';
      }

      if ($orgns == 1000) {
            $orgstmt48 = "";
            $orgstmt1 = "";
            $orgstmt2 = "";
            $orgstmt6 = "";
            $orgstmt4 = "";
            $orgstmt5 = "";
            $orgstmt66 = "";
            // $opnbalamt = shownamefromidAlt($con, "SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND opnbal_date<'$from_date'"); commented for error when getting null opening balance
            $opnbalamtResult = shownamefromidAlt($con, "SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND opnbal_date<'$from_date'");
            if (is_numeric($opnbalamtResult)) {
                  $opnbalamt = $opnbalamtResult;
            } else {
                  $opnbalamt = 0;
            }

            $organisation = "All";
      } else {
            $orgstmt66 = "AND b.org_id=$orgns";
            $orgstmt48 = "AND y.org_id=$orgns";
            $orgstmt1 = "AND a.org_id=$orgns";
            $orgstmt2 = "AND b.org_nm=$orgns";
            $orgstmt4 = "AND orgnsn=$orgns";
            $orgstmt5 = "AND a.orgnsn_name=$orgns";
            $orgstmt6 = "AND b.organisation=$orgns";
            // $opnbalamt = shownamefromidAlt($con, "SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND orgnsn=$orgns AND opnbal_date<'$from_date'");commented for error when getting null opening balance
            $opnbalamtResult = shownamefromidAlt($con, "SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND orgnsn=$orgns AND opnbal_date<'$from_date'");
            if (is_numeric($opnbalamtResult)) {
                  $opnbalamt = $opnbalamtResult;
            } else {
                  $opnbalamt = 0;
            }

            $organisation = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
      }

      if ($opnbalamt == "") $opnbalamt = 0;
      $opening_balamnt = $opnbalamt;

      $ledgrres = mysqli_query($con, "SELECT *
      FROM (
                  (
                        SELECT 3 AS type,
                              b.id,
                              b.ref_no AS invoice_no,
                              NULL AS cr,
                              a.amount AS dr,
                              a.exp_dt AS createddate,
                              NULL AS invtype,
                              b.employee_name AS particulars
                        FROM exp_journal_expenditure a
                              LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
                        WHERE  b.finl_aprvl = '1' $orgstmt6 $pconditoin $spconditoin
                              AND a.expense_reasons = $cust_id
                  )
                  UNION ALL
                  (
                        SELECT 5 AS type,
                              a.id,
                              a.adj_no AS invoice_no,
                              NULL AS cr,
                              b.crdt AS dr,
                              a.entry_date AS createddate,
                              b.inv_typ,
                              b.nm AS particulars
                        FROM adjustment_entry a
                              RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
                        WHERE a.status = 1 $orgstmt1 $pconditoin1 $spconditoin1
                              AND b.dc_typ = 2
                              AND a.id IN(
                                    SELECT adj_id
                                    FROM adjustment_entry_details
                                    WHERE inv_typ = $cust_id
                                          AND dc_typ = 1
                              )
                  )
                  UNION ALL
                  (
                        SELECT 5 AS type,
                              a.id,
                              a.adj_no AS invoice_no,
                              b.dbt AS cr,
                              NULL AS dr,
                              a.entry_date AS createddate,
                              b.inv_typ,
                              b.nm AS particulars
                        FROM adjustment_entry a
                              RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
                        WHERE a.status = 1 $orgstmt1 $pconditoin1 $spconditoin1
                              AND b.dc_typ = 1
                              AND a.id IN(
                                    SELECT adj_id
                                    FROM adjustment_entry_details
                                    WHERE inv_typ = $cust_id
                                          AND dc_typ = 2
                              )
                  )
                  UNION ALL
                  (
                        SELECT 6 AS type,
                              a.id,
                              a.pmt_no AS invoice_no,
                              c.transac_amt AS cr,
                              NULL AS dr,
                              c.transac_dt AS createddate,
                              NULL AS invtype,
                              a.bankacc_id AS particulars
                        FROM fin_payment_entry a
                              INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                              INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        WHERE a.pay_approval_stat = '2' $orgstmt5 $pconditoin2 $spconditoin2
                              AND a.trnscto = 'Others'
                              AND a.trnsc_type = 'Credit'
                              AND b.othrhd = $cust_id
                  )
                  UNION ALL
                  (
                        SELECT 6 AS type,
                              a.id,
                              a.pmt_no AS invoice_no,
                              NULL AS cr,
                              c.transac_amt AS dr,
                              c.transac_dt AS createddate,
                              NULL AS invtype,
                              a.bankacc_id AS particulars
                        FROM fin_payment_entry a
                              INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                              INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        WHERE a.pay_approval_stat = '2' $orgstmt5 $pconditoin2 $spconditoin2
                              AND a.trnscto = 'Others'
                              AND a.trnsc_type = 'Debit'
                              AND b.othrhd = $cust_id
                  )

                  UNION ALL
                  (
                        SELECT 6 AS type,
                              a.id,
                              a.pmt_no AS invoice_no,
                              c.transac_amt AS cr,
                              NULL AS dr,
                              c.transac_dt AS createddate,
                              NULL AS invtype,
                              a.bankacc_id AS particulars
                        FROM fin_payment_entry a
                              INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                              INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        WHERE a.pay_approval_stat = '2' $orgstmt66 $pconditoin66 $spconditoin66
                              AND a.trnscto = 'Patty_Cash'
                              AND a.trnsc_type = 'Credit'
                              AND b.head_id = $cust_id
                  )
                  UNION ALL
                  (
                        SELECT 6 AS type,
                              a.id,
                              a.pmt_no AS invoice_no,
                              NULL AS cr,
                              c.transac_amt AS dr,
                              c.transac_dt AS createddate,
                              NULL AS invtype,
                              a.bankacc_id AS particulars
                        FROM fin_payment_entry a
                              INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                              INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        WHERE a.pay_approval_stat = '2' $orgstmt66 $pconditoin66 $spconditoin66
                              AND a.trnscto = 'Patty_Cash'
                              AND a.trnsc_type = 'Debit'
                              AND b.head_id = $cust_id
                  )
                  UNION ALL

                  (SELECT  6 AS type, x.id,x.pmt_no AS invoice_no,z.other_amt AS cr,NULL AS dr, c.transac_dt AS createddate, 'LC_Processing' AS invtype, x.preqnum  AS particulars FROM fin_payment_entry x INNER JOIN fin_banking_imports c ON x.bnkimprt_id = c.id INNER JOIN fin_payment_entry_lc y ON (x.id =y.payent_id) LEFT JOIN fin_payment_entry_lc_oth_charg z ON (y.id = z.lcp_id)  LEFT JOIN fin_grouping_subtype d ON d.id = z.other_crg  WHERE x.pay_approval_stat = '2' $pconditoin48 $spconditoin48 AND d.status = '1' AND ( d.lnkwith = 'Indivisual' OR d.lnkwith = '' ) $orgstmt48 AND x.trnscto = 'LC_Processing' AND x.trnsc_type = 'Credit' AND z.other_crg='$cust_id'  )
                  UNION ALL 

			( SELECT  6 AS type, x.id,x.pmt_no AS invoice_no,NULL AS cr, z.other_amt AS dr, c.transac_dt AS createddate, 'LC_Processing' AS invtype, x.preqnum AS particulars FROM `fin_payment_entry` x INNER JOIN fin_banking_imports c ON x.bnkimprt_id = c.id 	INNER JOIN fin_payment_entry_lc y ON (x.id =y.payent_id) 	LEFT JOIN fin_payment_entry_lc_oth_charg z ON(y.id = z.lcp_id)  	LEFT JOIN fin_grouping_subtype d ON d.id = z.other_crg  WHERE x.pay_approval_stat = '2' $pconditoin48 $spconditoin48 AND d.status = '1' AND ( d.lnkwith = 'Indivisual' OR d.lnkwith = '' ) $orgstmt48 AND x.trnscto = 'LC_Processing' AND x.trnsc_type = 'Debit' AND z.other_crg='$cust_id')
                  
                  UNION ALL
                  (
                        SELECT 7 AS type,
                              id,
                              'Opening Balance' AS invoice_no,
                              CASE
                                    WHEN amt_type = 'Credit' THEN ABS(opnbalamt)
                                    ELSE NULL
                              END AS cr,
                              CASE
                                    WHEN amt_type = 'Debit' THEN ABS(opnbalamt)
                                    ELSE NULL
                              END AS dr,
                              opnbal_date AS createddate,
                              NULL AS invtype,
                              NULL AS particulars
                        FROM fin_opening_balance
                        WHERE status = '1' $orgstmt4 $pconditoin3 $spconditoin3
                              AND opnbalfor = $cust_id
                              AND opnbal_date >= '$from_date'
                  )
                  UNION ALL
                  (
                        SELECT 10 AS type,
                              a.id,
                              'epf employee' AS invoice_no,
                              NULL AS cr,
                              b.epf AS dr,
                              a.created_on AS createddate,
                              b.emp_id,
                              a.epf_employee AS particulars
                        FROM hr_employee_salary_processing a
                              RIGHT JOIN hr_employee_salary_report b ON a.id = b.unique_id
                        WHERE a.status = '1' $orgstmt2 $pconditoin4 $spconditoin4
                              AND a.f_appr = '3'
                              AND b.epf > 0
                              AND a.epf_employee = $cust_id
                  )
                  UNION ALL
                  (
                        SELECT 11 AS type,
                              a.id,
                              'esi employee' AS invoice_no,
                              NULL AS cr,
                              b.esi_emye AS dr,
                              a.created_on AS createddate,
                              b.emp_id,
                              a.esi_employee AS particulars
                        FROM hr_employee_salary_processing a
                              RIGHT JOIN hr_employee_salary_report b ON a.id = b.unique_id
                        WHERE a.status = '1' $orgstmt2 $pconditoin4 $spconditoin4
                              AND a.f_appr = '3'
                              AND b.esi_emye > 0
                              AND a.esi_employee = $cust_id
                  )
                  UNION ALL
                  (
                        SELECT 12 AS type,
                              a.id,
                              'esi employer' AS invoice_no,
                              NULL AS cr,
                              b.esi_empr AS dr,
                              a.created_on AS createddate,
                              b.emp_id,
                              a.esi_employer AS particulars
                        FROM hr_employee_salary_processing a
                              RIGHT JOIN hr_employee_salary_report b ON a.id = b.unique_id
                        WHERE a.status = '1' $orgstmt2 $pconditoin4 $spconditoin4
                              AND a.f_appr = '3'
                              AND b.esi_empr > 0
                              AND a.esi_employer = $cust_id
                  )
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
                        $dbcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                              $ledg['dr'] = shownamefromidAlt($con, "dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$cust_id");
                        }
                  } else if ($ledg['cr'] != NULL) {
                        $cdcnt = shownamefromidAlt($con, "count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                              $ledg['cr'] = shownamefromidAlt($con, "crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$cust_id");
                        }
                  }


                  $subtypeqry = getRecordsfromDatabase($con, "subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
                  if ($subtypeqry !== false) {
                        while ($subtyperec = $subtypeqry->fetch_assoc()) {
                              $subtypenm = $subtyperec['subtypenm'];
                              $subtypenm = ucwords(strtolower($subtypenm));
                              $lnkwith = $subtyperec['lnkwith'];
                              $col_nm = $subtyperec['col_nm'];
                        }
                  } else {

                        echo "Error getting subtype records";
                  }


                  if ($col_nm != '' && $lnkwith != '') {
                        $supplier_name = shownamefromidAlt($con, $col_nm, $lnkwith, "id=$aesupid");
                        $supplier_name = ucwords(strtolower($supplier_name));
                  } else {
                        $supplier_name = '';
                  }
                  $ledg['particular_name'] = $supplier_name;
            }
            //========for Adjustment entry========
            else if ($ledg['type'] == 3) {
                  $supplier_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id=$aesupid");
                  $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 6) {
                  $supplier_name = shownamefromidAlt($con, "accnm", "fin_bankaccount", "id=$aesupid");
                  $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 10 || $ledg['type'] == 11 || $ledg['type'] == 12) {
                  $empname = ucwords(strtolower(shownamefromidAlt($con, "fullname", "mstr_emp", "id=$aeinvtyp")));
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

      if (isset($filter_ledg_array)) {
            $json['filter_ledg_array'] = $filter_ledg_array;
      }

      return json_encode($json);
}

if ((isset($_POST['action']) && $_POST['action'] == "showvgeneralledgerstmt") || (isset($_GET['action']) && $_GET['action'] == "showvgeneralledgerstmt")) {
      $cust_id = isset($_GET['cust_id']) ? $_GET['cust_id'] : '';
      $from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
      $to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';
      $us_type = isset($_GET['us_type']) ? $_GET['us_type'] : '';
      $orgns = isset($_GET['orgns']) ? $_GET['orgns'] : '';
      $p_id = isset($_GET['p_id']) ? $_GET['p_id'] : '';
      $sp_id = isset($_GET['sp_id']) ? $_GET['sp_id'] : '';

      $fmfd = date("d-m-Y", strtotime($from_date));
      $fmtd = date("d-m-Y", strtotime($to_date));
      $en_ledgdtls = getGeneralLedgerstatement($con, $from_date, $to_date, $orgns, $cust_id, $p_id, $sp_id);
      $ledgdtls = json_decode($en_ledgdtls, true);

      header('Content-Type: text/csv');
      header('Content-Disposition: attachment; filename=general_ledger.csv');
      header('Pragma: no-cache');
      header('Expires: 0');
      $output = fopen('php://output', 'w');
      fputcsv($output, array('S/N', 'Date', 'Reference', 'Project', 'Sub-project', 'Particulars', 'Dr.', 'Cr.', 'Balance'));
      $fromdate = $ledgdtls['fromdate'];
      $todate = $ledgdtls['todate'];
      $organisation = $ledgdtls['organisation'];
      $companynm = $ledgdtls['companynm'];
      $ob = $ledgdtls['ob'];
      if (isset($ledgdtls['filter_ledg_array'])) {
            $filter_ledg_array = $ledgdtls['filter_ledg_array'];
      }
      if (isset($ledgdtls['filter_ledg_array'])) {
            $sl = 0;
            $all_dr = 0;
            $all_cr = 0;
            $all_bal = 0;

            foreach ($ledgdtls['filter_ledg_array'] as $custrec) {

                  $type = $custrec['type'];
                  $invtype = $custrec['invtype'];
                  $id = $custrec['id'];
                  $invoice_no = $custrec['invoice_no'];
                  $crednoteqry = getRecordsfromDatabase($con, "*", "exp_journal_entry", "id=$id", "", "");
                  if ($type == '3') {
                        while ($crenoterec = $crednoteqry->fetch_assoc()) {
                              $projectid = $crenoterec['project'];
                              $subprojectid = $crenoterec['subproject'];
                              $pname = shownamefromidAlt($con, "pname", "prj_project", "id=$projectid");
                              if ($pname != null) {
                                    $strtolo = strtolower($pname);
                                    $pname = ucwords($strtolo);
                                    if ($pname == '') {
                                          $pname = 'Something Error';
                                    }
                              } else  $pname = 'Project Not Found';
                              $subpname = shownamefromidAlt($con, "spname", "prj_subproject", "id=$subprojectid");
                              $strtolo = strtolower($subpname);
                              $subpname = ucwords($strtolo);
                        }
                  } else if ($type == '5') {
                        $sql = mysqli_query($con, "SELECT x.prj, x.subprj, IF(x.prj = 0, 'Not Available', p.pname) AS pname, IF(x.subprj = 0, 'Not Available', sp.spname) AS spname FROM adjustment_entry_details x LEFT JOIN prj_project p ON x.prj = p.id LEFT JOIN prj_subproject sp ON x.subprj = sp.id WHERE x.adj_id='$id'");
                        $rows34 = mysqli_fetch_object($sql);
                        $pname = $rows34->pname;
                        $subpname = $rows34->spname;
                  } else if ($type == '6') {
                        if ($invtype == 'Others') {
                              $sql = mysqli_query($con, "SELECT x.proj_id, x.subproj_id, IF(x.proj_id = 0, 'Not Available', p.pname) AS pname, IF(x.subproj_id = 0, 'Not Available', sp.spname) AS spname FROM fin_payment_entry_others x LEFT JOIN prj_project p ON x.proj_id = p.id LEFT JOIN prj_subproject sp ON x.subproj_id = sp.id WHERE x.payent_id='$id'");
                              $rows34 = mysqli_fetch_object($sql);
                              $pname = $rows34->pname;
                              $subpname = $rows34->spname;
                        } else if ($invtype == 'LC_Processing') {
                              $sql = mysqli_query($con, "SELECT x.prj_id, x.subprj_id, IF(x.prj_id = 0, 'Not Available', p.pname) AS pname, IF(x.subprj_id = 0, 'Not Available', sp.spname) AS spname FROM fin_payment_entry_lc x LEFT JOIN prj_project p ON x.prj_id = p.id LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id WHERE x.payent_id='$id'");
                              $rows34 = mysqli_fetch_object($sql);
                              $pname = $rows34->pname;
                              $subpname = $rows34->spname;
                        } else {
                              $pname = 'NA';
                              $subpname = 'NA';
                        }
                  } else {
                        $subpname = 'Not available in database';
                        $pname = "Not available in database";
                  }
                  if ($type == 6 || $type == 5 || $type == 3 || $type == 10 || $type == 11 || $type == 12) {
                        if ($invtype == 'LC_Processing') {
                              $particular_name = $custrec['particulars'];
                        } else {
                              $particular_name = $custrec['particular_name'];
                        }
                        $reference = $invoice_no;
                  } else {
                        $particular_name = $invoice_no;
                        $reference = '';
                  }

                  $all_dr += $dr = $custrec['dr'];
                  if ($dr == "") $dr = '0.00';
                  $all_cr += $cr = $custrec['cr'];
                  if ($cr == "") $cr = '0.00';
                  $all_bal = 0;
                  $all_bal += $bal = $custrec['bal'];
                  $dr = number_format((float)$dr, 2, '.', '');
                  $cr = number_format((float)$cr, 2, '.', '');
                  $bal = number_format((float)$bal, 2, '.', '');
                  $createddate = $custrec['createddate'];
                  $createddate = date("d-m-Y", strtotime($createddate));


                  $sl++;
                  $all_dr += $dr;
                  $all_cr += $cr;
                  $all_bal = $bal;

                  fputcsv($output, array($sl, $createddate, $reference, $pname, $subpname, $particular_name, $dr, $cr, $bal));
            }
            $all_dr = number_format((float)$all_dr, 2, '.', '');
            $all_cr = number_format((float)$all_cr, 2, '.', '');
            $all_bal = number_format((float)$all_bal, 2, '.', '');

            fputcsv($output, array('', '', '', '', '', 'Total', $all_dr, $all_cr, $all_bal));
      } else {
            fputcsv($output, array('! No Transactions', '', '', '', '', '0.00', '0.00', '0.00', '0.00'));
      }
      fclose($output);
      exit();
} else {
      echo 'Something went wrong';
}
