<?php
include("../../../config.php");
include("../../../auth.php");
include('../../../approvalmatrixfunction.php');
include "../../dbFunctions.php";
$db = new Dbfunctions($con);

$action = $_GET['action'];
$caltype = $_GET['caltype'];
// exit;
if (!$action) {
   die("Invalid parameters provided.");
}

header("Content-type: text/csv");
header("Pragma: no-cache");
header("Expires: 0");
header("Content-Disposition: attachment; filename=$caltype.csv");

$output = fopen("php://output", "w");
if (!$output) {
   die("Unable to open output stream");
}

if ($action == 'ExcelDownlod_getSubdetails') {
   $prjId = $_GET['prjId'];
   $subPrjIdId = $_GET['subPrjId'] ?? '';
   if ($caltype == 'sprjOveralPaidAmount') {
      fputcsv($output, ['Sl.No', 'Request For', 'Request Number', 'PMT Unique No.', 'Payee Name', 'Bank Transaction Ref.', 'Bank Transaction Date', 'Assign Amount']);
      function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
      {
         $sql = "SELECT x.id AS EntId, x.$paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.pmt_no,r.reference ,y.payee_nm FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat ='2'";


         $sqAssignEnt = mysqli_query($con, $sql);

         $assignments = []; // Array to hold assignment data

         if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
               $PayAssignAmnt = $res->PaidAmnt;
               $assignments[] = [
                  'PayAssignAmnt' => $PayAssignAmnt,
                  'PayRequestNum' => $res->PayRequestNum,
                  'BankTranscDate' => $res->BankTranscDate,
                  'pmt_no' => $res->pmt_no,
                  'reference' => $res->reference,
                  'payee_nm' => $res->payee_nm,
               ];
            }
         }
         return $assignments; // Return only assignments
      }
      $categories = [
         ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjId'  "], //AND x.subprjct_nm ='$subPrjIdId'
         ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.proj_id ='$prjId'  "], //AND x.subproj_id ='$subPrjIdId'
         ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjId'  "], //AND x.subprjnm ='$subPrjIdId'
         ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'trns_paid_amnt', 'condition' => " AND x.prj_name ='$prjId'  "], //AND x.subprj_nm ='$subPrjIdId'
         ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjId'  "], //AND x.sub_prj ='$subPrjIdId'
         ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjId'  "], //AND x.sub_prjct ='$subPrjIdId'
      ];
      $sl = 0;
      foreach ($categories as $category) {
         $assignments = calculateAssignedAmounts($category['table'], $category['request_for'], $category['paid_amount_column'], $category['condition'], $con);
         foreach ($assignments as $assignment) {
            $sl++;
            fputcsv($output, [$sl, $category['request_for'], $assignment['PayRequestNum'], $assignment['pmt_no'], $assignment['payee_nm'], $assignment['reference'], $assignment['BankTranscDate'], $assignment['PayAssignAmnt']]);
         }
      }
      $sqLCEnt = mysqli_query($con, "SELECT x.payent_id, x.lc_id, y.preqnum, y.trnscto, y.pay_approval_stat, z.transac_dt,y.pmt_no,z.reference x.total_amt,y.payee_nm  FROM fin_payment_entry y  INNER JOIN fin_payment_entry_lc x ON (y.id = x.payent_id)  INNER JOIN fin_banking_imports z ON (z.id = y.bnkimprt_id)  INNER JOIN fin_lcr a ON (y.preqnum = a.lcrno)  INNER JOIN fin_lcr_po_dtls b ON (a.id = b.lcr_id)  INNER JOIN prj_po_order c ON (b.po_no = c.id)  WHERE a.aprv_status = '3' AND y.pay_approval_stat ='2'  AND c.prj_id = '$prjId' "); //AND c.sp_id = '$subPrjIdId'
      if ($sqLCEnt) {
         while ($res = mysqli_fetch_object($sqLCEnt)) {
            $sl++; // Increment serial number for each LC entry
            $PayAssignAmnt = $res->total_amt;
            $PayRequestNum = $res->preqnum;
            $request_for = $res->trnscto; // Assuming this is set correctly
            $BankTranscDate = $res->transac_dt;
            $pmt_no = $res->pmt_no;
            $reference = $res->reference;
            $payee_nm = $res->payee_nm;
            fputcsv($output, [$sl, $request_for, $PayRequestNum, $pmt_no, $payee_nm, $reference, $BankTranscDate, $PaidAmnt]);
         }
      }
      fclose($output);
      exit;
   } else if ($caltype == 'sprjOveralCollection') {

      // Add CSV headers
      fputcsv($output, ['Sl. No.', 'Organisation', 'EI Invoice No.', 'EI Invoice Date', 'Billing From', 'Collection Amount']);

      $sl = 0;
      $grandTotalCollection = 0;

      $sqlcolldf = mysqli_query($con, " SELECT a.id, a.project_id, a.sp_id, a.client_id, a.org_id, a.billing_from, a.EI_inv_no, a.EI_invoice_date, a.tot_EI_amnt FROM `prj_billprint_ei` a WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.project_id = '$prjId' "); // you can add AND a.sp_id='$subPrj' if needed

      if (!$sqlcolldf) {
         die("Query failed (sprjOveralCollection): " . mysqli_error($con));
      }

      if (mysqli_num_rows($sqlcolldf) > 0) {
         while ($result24 = mysqli_fetch_assoc($sqlcolldf)) {
            $sl++;

            $org_id = $result24['org_id'];
            $orgname = $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$org_id");

            $EI_inv_no = $result24['EI_inv_no'];
            $EI_invoice_date = $result24['EI_invoice_date'];

            $billing_from = $result24['billing_from'];
            $billing_from = $db->shownamefromidAlt('sname', 'prj_state', "id=$billing_from");

            $coll_amount = $result24['tot_EI_amnt'];
            $grandTotalCollection += $coll_amount;

            // Add row to CSV
            fputcsv($output, [$sl, $orgname, $EI_inv_no, $EI_invoice_date, $billing_from, $coll_amount]);
         }
      } else {
         fputcsv($output, ['No Record found']);
      }

      fclose($output);
      exit;
   }
} else if ($action == 'ExcelDownlod_getSubdetails2') {
   $vnd_id = $_GET['vnd_id'];
   $JoId = $_GET['JoId'];
   $prjnm = $_GET['prjnm'];
   $subPrj = $_GET['subPrj'];
   $bmsid = $_GET['bmsid'];
   $vendor_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id='$vnd_id'");
   $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");

   if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
      $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
      $extraCondition  = "  AND z.pay_request_id !='$editpageId'  ";
   } else {
      $extraCondition = '';
   }

   if ($caltype == 'PR0243-V') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename="payment_requests.csv"');
      $output = fopen('php://output', 'w');

      // Add CSV headers
      fputcsv($output, ['Sl. No.', 'Request Type', 'Request Number', 'Request For', 'Request Date', 'Request By', 'Request Amount']);

      $sl = 0;

      // Vendor query (same as view, with extraCondition)
      $sql34Vendor = mysqli_query($con, "SELECT x.payreq_id, z.request_for, y.vreqnum, x.prjnm, y.subprjid, z.payreq_dt, z.payreq_amt, z.payreq_status, m.fullname FROM `fin_payment_request_vendor_subprj` y INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id INNER JOIN mstr_emp m ON (m.id = z.payreq_by_id) WHERE z.payreq_status NOT IN ('1','6') AND z.request_for LIKE 'Vendor' AND x.vendornm = '$vnd_id' $extraCondition");

      if (!$sql34Vendor) {
         die("Query failed (Vendor): " . mysqli_error($con));
      }

      while ($row = mysqli_fetch_object($sql34Vendor)) {
         $sl++;
         fputcsv($output, [
            $sl,
            $row->request_for,
            $row->vreqnum,
            $vendor_name,
            date($dateFormat, strtotime($row->payreq_dt)),
            $row->fullname,
            number_format($row->payreq_amt, 2, '.', '') // Plain number
         ]);
      }

      // Others query
      $sql34Other = mysqli_query($con, "SELECT y.payreq_id, x.request_for, y.oreqnum, y.prjid, y.subprj_id, y.prtclr, x.payreq_dt, x.payreq_amt, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.payreq_status NOT IN ('1','6') AND x.request_for LIKE 'Others' AND y.`othrhead` = '2' AND y.prtclr='$vnd_id'");

      if (!$sql34Other) {
         die("Query failed (Others): " . mysqli_error($con));
      }

      while ($row = mysqli_fetch_object($sql34Other)) {
         $sl++;
         fputcsv($output, [
            $sl,
            $row->request_for,
            $row->oreqnum,
            $vendor_name,
            date($dateFormat, strtotime($row->payreq_dt)),
            $row->fullname,
            number_format($row->payreq_amt, 2, '.', '') // Plain number
         ]);
      }

      fclose($output);
      exit;
   } else if ($caltype == 'JEPR03-V') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename="journal_expense_requests.csv"');
      $output = fopen('php://output', 'w');

      // Add CSV headers
      fputcsv($output, ['Sl. No.', 'Request For', 'Request Number', 'Request Date', 'Request By', 'Expense Total Amt.', 'Work Vendor Request Amount']);

      // Fetch data - make sure this matches view query exactly
      $sql34Adj = mysqli_query($con, "SELECT b.ref_no, b.dt, b.organisation, b.total_amount, m.fullname, a.amount AS sum_for_pendin FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id INNER JOIN mstr_emp m ON (m.id = b.entered_by) WHERE a.expense_reasons = '2' AND a.expense_reasons_subgroup = '$vnd_id' AND b.finl_aprvl IN ('0', '3', '9')");

      if (!$sql34Adj) {
         die("Query failed: " . mysqli_error($con));
      }

      $sl = 0; // Serial number counter

      while ($row = mysqli_fetch_object($sql34Adj)) {
         $sl++;
         $request_for = 'Journal Expense';
         $payreqnum = $row->ref_no;
         $payreq_dt = date($dateFormat, strtotime($row->dt)); // consistent with view
         $total_amount = $row->total_amount;
         $workVendorReqAmt = $row->sum_for_pendin;

         fputcsv($output, [$sl, $request_for, $payreqnum, $payreq_dt, $row->fullname, number_format($total_amount, 2, '.', ''), number_format($workVendorReqAmt, 2, '.', '')]);
      }

      fclose($output);
      exit;
   } else if ($caltype == 'ADI03-V') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename="adjustment_invoice_requests.csv"');
      $output = fopen('php://output', 'w');

      // Add CSV headers
      fputcsv($output, ['Sl. No.', 'Request For', 'Request Number', 'Request Date', 'Request By', 'Work Vendor Request Amount']);

      // ✅ Match the view logic: use NOT IN ('1', '6')
      $sql34Adj = mysqli_query($con, "SELECT b.adj_no, b.entry_date, b.enterby, a.dbt AS sum_for_pendin FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON b.id = a.adj_id WHERE a.inv_typ = '2' AND a.dc_typ = '1' AND a.nm = '$vnd_id' AND b.status NOT IN ('1', '6')");

      if (!$sql34Adj) {
         die("Query failed: " . mysqli_error($con));
      }

      $sl = 0; // Serial number counter

      while ($row = mysqli_fetch_object($sql34Adj)) {
         $sl++;
         $request_for = 'Adjustment Invoice';
         $payreqnum = $row->adj_no;
         $payreq_dt = date($dateFormat, strtotime($row->entry_date));
         $workVendorReqAmt = $row->sum_for_pendin;
         $payreq_by = $row->enterby;

         // Add row to CSV without currency formatting
         fputcsv($output, [$sl, $request_for, $payreqnum, $payreq_dt, $payreq_by, number_format($workVendorReqAmt, 2, '.', '')]);
      }

      fclose($output);
      exit;
   } else if ($caltype == 'PA01-V') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename="assign_payment_request.csv"');
      $output = fopen('php://output', 'w');

      // CSV headers
      fputcsv($output, ['Sl. No.', 'Request Type', 'Request Number', 'Request For', 'Assign Date', 'Status', 'Assign Amount']);

      $sl = 0;

      // Shared helper function for both vendor and others
      function calculateAssignedAmountsToCSV($table, $col_name, $vnd_id, $request_for, $paid_amount_column, $adionlCondition, $con, &$sl, &$output, &$dateFormat)
      {
         $sql = "SELECT x.id AS EntId, x.$paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum,  x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate, y.payee_nm
                    FROM $table x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE x.$col_name = '$vnd_id' AND y.trnscto = '$request_for' $adionlCondition  AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('0', '1')";

         $sqAssignEnt = mysqli_query($con, $sql);

         if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
               $sl++;
               $PaidAmnt = $res->PaidAmnt;
               $PayRequestNum = $res->PayRequestNum;
               $BankTranscDate = date($dateFormat, strtotime($res->BankTranscDate)); // ✅ formatted assign date
               $pay_approval_stat = $res->pay_approval_stat;
               $payee_nm = $res->payee_nm;

               $sts_msg = ($pay_approval_stat == '1')
                  ? 'Pending for Confirm Assign'
                  : 'Pending for Initial Assign';

               // Write row to CSV
               fputcsv($output, [$sl, $request_for, $PayRequestNum, $payee_nm, $BankTranscDate, $sts_msg, number_format($PaidAmnt, 2, '.', '')]);
            }
         }
      }

      // Vendor
      calculateAssignedAmountsToCSV('fin_payment_entry_vendor', 'vndrnm', $vnd_id, 'Vendor', 'paid_amnt', '', $con, $sl, $output, $dateFormat);

      // Others
      calculateAssignedAmountsToCSV('fin_payment_entry_others', 'particlr', $vnd_id, 'Others', 'paid_othr_amt', "AND x.othrhd='2'", $con, $sl, $output, $dateFormat);

      fclose($output);
      exit;
   } else if ($caltype == 'PR0243-JO') {

      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename="job_order_payment_request.csv"');
      $output = fopen('php://output', 'w');

      // CSV Headers
      fputcsv($output, ['Sl. No.', 'Request For', 'Request Number', 'Request Date', 'Request By', 'Request Amount']);

      $sql34Vendor = mysqli_query($con, "SELECT x.payreq_id, z.request_for, y.vreqnum, x.prjnm, y.subprjid,  z.payreq_dt, z.payreq_amt, z.payreq_status, m.fullname  FROM `fin_payment_request_vendor_subprj` y  INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id  INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id  INNER JOIN mstr_emp m ON (m.id = z.payreq_by_id)  WHERE z.payreq_status NOT IN ('1','6')  AND z.request_for LIKE 'Vendor'  AND x.vendornm = '$vnd_id'  AND x.jobodrnum = '$JoId' $extraCondition");

      if (!$sql34Vendor) {
         die("Query failed: " . mysqli_error($con));
      }

      $sl = 0;

      while ($row = mysqli_fetch_object($sql34Vendor)) {
         $sl++;

         $request_for = $row->request_for;
         $payreqnum = isset($row->vreqnum) ? $row->vreqnum : (isset($row->oreqnum) ? $row->oreqnum : $row->pr_num);
         $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
         $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
         $payreq_by = $row->fullname;

         // Push row to CSV
         fputcsv($output, [$sl, $request_for, $payreqnum, $payreq_dt, $payreq_by, number_format($payreq_amt, 2, '.', '')]);
      }

      fclose($output);
      exit;
   } else if ($caltype == 'PA01-JO') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename=Pending_PA01_JO.csv');
      $output = fopen('php://output', 'w');

      fputcsv($output, ['Sl. No.', 'Request For', 'Request Number', 'Assign Date', 'Status', 'Assign Amount']);

      $sl = 0;
      $grandTotalPayReq = 0.00;

      // Vendor Assignments
      $sqlVendor = "SELECT x.id AS EntId, x.paid_amnt AS PaidAmnt, y.preqnum AS PayRequestNum,  x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate   FROM fin_payment_entry_vendor x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.vndrnm = '$vnd_id'  AND x.jobodr_num = '$JoId'  AND y.trnscto = 'Vendor'  AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

      $resultVendor = mysqli_query($con, $sqlVendor);
      if ($resultVendor) {
         while ($row = mysqli_fetch_object($resultVendor)) {
            $sl++;
            $status = ($row->pay_approval_stat == '1') ? 'Pending for Confirm Assign' : 'Pending for Initial Assign';
            $assign_date = date($dateFormat, strtotime($row->BankTranscDate));
            $grandTotalPayReq += $row->PaidAmnt;

            fputcsv($output, [$sl, 'Vendor', $row->PayRequestNum, $assign_date, $status, $row->PaidAmnt]);
         }
      }

      // Others Assignments with Reverse Map
      $sqlOthers = "SELECT x.id AS EntId, x.paid_othr_amt AS PaidAmnt, y.preqnum AS PayRequestNum,  x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate   FROM fin_payment_entry_others x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.particlr = '$vnd_id'  AND y.trnscto = 'Others'  AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

      $resultOthers = mysqli_query($con, $sqlOthers);
      if ($resultOthers) {
         while ($res = mysqli_fetch_object($resultOthers)) {
            // Reverse mapping check
            $PayRequestNum = $res->PayRequestNum;
            $PayRequestId = $res->PayRequestId;

            $checkMap = mysqli_query($con, "SELECT 1 FROM fin_reversMappingsp x  INNER JOIN fin_payment_request_others y ON x.otherPayid = y.id  INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id  WHERE x.status != '6' AND x.othrhead = '2'  AND x.prtclrId = '$vnd_id'  AND x.mapto_no = '$JoId'  AND (x.pr_num = '$PayRequestNum' OR z.pay_request_id = '$PayRequestId')");

            if (mysqli_num_rows($checkMap) > 0) {
               $sl++;
               $assign_date = date($dateFormat, strtotime($res->BankTranscDate));
               $status = ($res->pay_approval_stat == '1') ? 'Pending for Confirm Assign' : 'Pending for Initial Assign';
               $grandTotalPayReq += $res->PaidAmnt;

               fputcsv($output, [$sl, 'Others', $PayRequestNum, $assign_date, $status, $res->PaidAmnt]);
            }
         }
      }

      fclose($output);
      exit;
   } else if ($caltype == 'PR0243-SP') {
      // Array to hold all results
      $combinedResults = [];

      // Define an array of queries and their respective source names
      $queries = [
         "Vendor" => "SELECT x.payreq_id AS pmtRqId, z.request_for, z.pr_num AS ReqNumber, x.prjnm, y.subprjid, z.payreq_dt AS EntryDate, z.payreq_amt AS ReqAmount, z.payreq_status, z.payreq_by_id, m.fullname, vj.vendor_name AS pymmentTo FROM fin_payment_request_vendor_subprj y  INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id  INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id  INNER JOIN mstr_emp m ON (m.id = z.payreq_by_id)  LEFT JOIN prj_vendor vj ON (vj.id = x.vendornm)  WHERE y.subprjid='$subPrj' AND x.prjnm = '$prjnm' AND z.payreq_status NOT IN ('1','6')",

         "Other" => "SELECT y.payreq_id AS pmtRqId, x.request_for, x.pr_num AS ReqNumber, y.prjid, y.subprj_id, y.prtclr, y.othrhead, x.payreq_dt AS EntryDate, x.payreq_amt AS ReqAmount, x.payreq_status, x.payreq_by_id, m.fullname  FROM fin_all_pay_request x  INNER JOIN fin_payment_request_others y ON y.payreq_id = x.pay_request_id  INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id)  WHERE x.request_for LIKE 'Others' AND y.subprj_id = '$subPrj' AND y.prjid='$prjnm' AND x.payreq_status NOT IN ('1','6')",

         "Transporter" => "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS ReqNumber, b.prjid, b.subprj_id,a.payreq_dt AS EntryDate,a.payreq_amt AS ReqAmount,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pymmentTo FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id INNER JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status NOT IN ('1','6') AND b.prjid = '$prjnm' AND b.subprj_id = '$subPrj'",

         "Supplier" => "SELECT a.payreq_id AS pmtRqId, c.request_for,c.pr_num AS ReqNumber,b.prjctnm, a.subprj, a.subprjid,c.payreq_dt AS EntryDate, a.reqamt AS ReqAmount, c.payreq_amt AS totReqAmnt, c.payreq_status,c.payreq_by_id, m.fullname,sj.supplier_name AS pymmentTo FROM fin_payment_request_supplier_pr a INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id INNER JOIN fin_payment_request_supplier b ON a.splr_req_id = b.id INNER JOIN mstr_emp m ON (m.id = c.payreq_by_id) LEFT JOIN prj_supplier sj ON (sj.id = b.splrnm) WHERE c.payreq_status NOT IN ('1','6') AND b.prjctnm = '$prjnm' AND a.subprjid = '$subPrj'",

         "Rent" => "SELECT b.payreq_id AS pmtRqId, c.request_for,c.pr_num AS ReqNumber,b.p_id, b.sp_id,c.payreq_dt AS EntryDate,b.rate AS ReqAmount,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id INNER JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status NOT IN ('1','6') AND b.p_id='$prjnm' AND b.sp_id= '$subPrj'",

         "Expense" => "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS ReqNumber, a.req_for AS pymmentTo,  a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS ReqAmount,a.req_by AS payreq_by_id,a.created_on AS EntryDate, m.fullname FROM exp_payment_request a INNER JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show NOT IN ('1','6') AND a.project_id='$prjnm' AND a.sub_project_id= '$subPrj'",

         "Cheque Request" => "SELECT 'Cheque Entry' AS  request_for,b.id AS pmtRqId,b.chquniqnm AS ReqNumber, a.pono, a.project, c.po_no, c.sp_id , b.entrydate AS EntryDate, b.aprvl_status ,b.amount AS ReqAmount, m.fullname FROM chq_rqentry_apnd a INNER JOIN chq_rqentry b ON a.chq_rqentryid = b.id INNER JOIN prj_po_order c ON a.pono = c.po_no INNER JOIN mstr_emp m ON (m.id = b.enteredby) WHERE a.project = '$prjnm' AND c.sp_id = '$prjnm' AND b.aprvl_status NOT IN ('3', '4')",

         "LCR" => "SELECT 'LC Entry' AS request_for,a.id AS pmtRqId ,a.pr_id,a.lcrno AS ReqNumber,a.enter_by AS payreq_by_id,a.dt AS EntryDate,c.sp_id,a.aprv_status, b.amnt AS ReqAmount, m.fullname FROM `fin_lcr` a INNER JOIN `fin_lcr_po_dtls` b ON (a.id = b.lcr_id) INNER JOIN `prj_po_order` c ON (b.po_no = c.id AND a.pr_id = c.prj_id) INNER JOIN mstr_emp m ON (m.id = a.created_by)  WHERE a.aprv_status NOT IN ('3','10','11','12') AND a.pr_id = '$prjnm' AND c.sp_id = '$subPrj'",

      ];

      // Execute each query and combine results
      foreach ($queries as $sourceName => $query) {
         $result = mysqli_query($con, $query);
         if (!$result) {
            die("Query failed: " . mysqli_error($con));
         }

         while ($row = mysqli_fetch_object($result)) {
            $row->source_name = $sourceName; // Add source name for identification
            $combinedResults[] = $row;
         }
      }

      fputcsv($output, ['Sl. No.', 'Request Type', 'Request Number', 'Request For', 'Request Date', 'Request By', 'Request Amount']);

      // Loop through the combined results and write to Excel
      $sl = 0;
      foreach ($combinedResults as $row) {
         $sl++;
         $pymmentTo = '----';
         $payreq_id = $row->pmtRqId;
         $payreqnum = $row->ReqNumber;
         $EntryDate = $row->EntryDate;
         $payreq_amt = $row->ReqAmount;

         $payreq_by = $row->fullname;
         $request_type = $row->request_for; // The column name might differ, ensure correct mapping
         if (in_array($request_type, ['Vendor', 'Transporter', 'Supplier'])) {
            $pymmentTo = $row->pymmentTo;
         } else if ($request_type == "Others") {
            $prclrid = $row->prtclr;
            if ($prclrid != 0) {
               $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id` = '$row->othrhead'");
               if ($sql && mysqli_num_rows($sql) > 0) {
                  $res = mysqli_fetch_object($sql);
                  $lnkwith = $res->lnkwith;
                  $col_nm = $res->col_nm;

                  $gtprtclr = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE `id` = '$prclrid'");
                  if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                     $fthprtclr = mysqli_fetch_object($gtprtclr);
                     $pymmentTo = $fthprtclr->$col_nm;
                  } else {
                     $pymmentTo = "Details Not Found";
                  }
               } else {
                  $pymmentTo = "Invalid Other Head Details";
               }
            } else {
               $pymmentTo = "Not Available";
            }
         } else if ($request_type == "Expense") {
            $pymmentTo = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pymmentTo");
         }

         // Write data row to Excel
         fputcsv($output, [
            $sl,
            $request_type,
            $payreqnum,
            $pymmentTo,
            $EntryDate,
            $payreq_by,
            number_format($payreq_amt, 2),
         ]);
      }

      fclose($output);
      exit;
   } else if ($caltype == 'PA01-SP') {

      fputcsv($output, ['Sl. No.', 'Request For', 'Request Number', 'Assign to (Payee Name)', 'Assign Date', 'Status', 'Status Details', 'Assign Amount']);

      $categories = [
         ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm' AND x.subprjct_nm ='$subPrj' "],
         ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.proj_id ='$prjnm' AND x.subproj_id ='$subPrj' "],
         ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm' AND x.subprjnm ='$subPrj' "],
         ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'trns_paid_amnt', 'condition' => " AND x.prj_name ='$prjnm' AND x.subprj_nm ='$subPrj' "],
         ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm' AND x.sub_prj ='$subPrj' "],
         ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm' AND x.sub_prjct ='$subPrj' "],
      ];

      $sl = 0;

      foreach ($categories as $category) {
         $sql = "SELECT x.id AS EntId, x.{$category['paid_amount_column']} AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, 
                            r.transac_dt AS BankTranscDate, y.payee_nm
                        FROM {$category['table']} x
                        INNER JOIN fin_payment_entry y ON y.id = x.payent_id
                        INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id
                        WHERE y.trnscto = '{$category['request_for']}' AND y.trnsc_type = 'Debit' {$category['condition']} 
                          AND y.pay_approval_stat NOT IN ('3', '6', '2')";

         $result = mysqli_query($con, $sql);

         if ($result) {
            while ($row = mysqli_fetch_object($result)) {
               $pay_approval_stat = $row->pay_approval_stat;
               $sts_msg = '';
               $sts_Dtls = '';

               if ($pay_approval_stat == '1') {
                  $sts_msg = 'Pending for Final Assign';
                  $sts_Dtls = 'Pending with Babaji Gouda';
               } elseif ($pay_approval_stat == '0') {
                  $sts_msg = 'Pending for Initial Assign';
                  $sts_Dtls = 'Pending with Sasmita Pradhan & Deepak Kumar Jena';
               }

               $sl++;
               fputcsv($output, [
                  $sl,
                  $category['request_for'],
                  $row->PayRequestNum ?: 'Not Available',
                  $row->payee_nm,
                  $row->BankTranscDate,
                  $sts_msg,
                  $sts_Dtls,
                  $row->PaidAmnt
               ]);
            }
         }
      }

      $sqlLC = "SELECT x.payent_id, x.lc_id, y.preqnum, y.trnscto, y.pay_approval_stat, z.transac_dt, a.dt AS requestDt, 
                          x.total_amt, y.payee_nm
                       FROM fin_payment_entry y
                       INNER JOIN fin_payment_entry_lc x ON y.id = x.payent_id
                       INNER JOIN fin_banking_imports z ON z.id = y.bnkimprt_id
                       INNER JOIN fin_lcr a ON y.preqnum = a.lcrno
                       INNER JOIN fin_lcr_po_dtls b ON a.id = b.lcr_id
                       INNER JOIN prj_po_order c ON b.po_no = c.id
                       WHERE a.aprv_status = '3' AND y.pay_approval_stat NOT IN ('2', '6', '3')
                         AND c.prj_id = '$prjnm' AND c.sp_id = '$subPrj'";

      $resultLC = mysqli_query($con, $sqlLC);

      if ($resultLC) {
         while ($row = mysqli_fetch_object($resultLC)) {
            $sl++;
            $pay_approval_stat = $row->pay_approval_stat;
            $sts_msg = '';
            $sts_Dtls = '';

            if ($pay_approval_stat == '1') {
               $sts_msg = 'Pending for Final Assign';
               $sts_Dtls = 'Pending with Babaji Gouda';
            } elseif ($pay_approval_stat == '0') {
               $sts_msg = 'Pending for Initial Assign';
               $sts_Dtls = 'Pending with Sasmita Pradhan & Deepak Kumar Jena';
            }

            fputcsv($output, [
               $sl,
               $row->trnscto,
               $row->preqnum ?: 'Not Available',
               $row->payee_nm,
               $row->transac_dt,
               $sts_msg,
               $sts_Dtls,
               $row->total_amt
            ]);
         }
      }

      fclose($output);
      exit;
   } else if ($caltype == 'PBNK-V') {

      fputcsv($output, ['Sl. No.', 'Request Type', 'Request Number', 'Request For', 'Request Date', 'Request By', 'Request Amount']);

      $queries = [
         [
            'query' => "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname 
                                FROM fin_all_pay_request f 
                                LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id 
                                LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id 
                                WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' 
                                AND x.vendornm = '$vnd_id' 
                                AND NOT EXISTS (SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum) 
                                AND NOT EXISTS (SELECT 1 FROM fin_payment_entry_vendor b WHERE f.pay_request_id = b.pay_rqst_id)",
            'type' => 'Vendor'
         ],
         [
            'query' => "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt AS FromOthReqAmt, m.fullname 
                                FROM fin_all_pay_request a 
                                LEFT JOIN fin_payment_request_others b ON a.pay_request_id = b.payreq_id 
                                LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id 
                                WHERE request_for LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' 
                                AND b.othrhead = '2' AND b.prtclr = '$vnd_id' 
                                AND NOT EXISTS (SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum) 
                                AND NOT EXISTS (SELECT 1 FROM fin_payment_entry_others y WHERE a.pay_request_id = y.pay_rqst_id)",
            'type' => 'Others'
         ]
      ];

      $sl = 0;
      foreach ($queries as $queryData) {
         $result = mysqli_query($con, $queryData['query']);

         if ($result) {
            while ($row = mysqli_fetch_object($result)) {
               $sl++;
               fputcsv($output, [
                  $sl,
                  $queryData['type'],
                  $row->pr_num ?: 'NA',
                  $row->vendornm ?: $row->prtclr ?: 'NA',
                  $row->payreq_dt,
                  $row->fullname ?: 'NA',
                  $row->payreq_amt
               ]);
            }
         }
      }
      fclose($output);
      exit;
   } else if ($caltype == 'PBNK-JO') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename=Pending_PBNK_JO.csv');
      $output = fopen('php://output', 'w');

      // Column headings
      fputcsv($output, ['Sl. No.', 'Request For', 'Request Number', 'Request Date', 'Request By', 'Request Amount']);

      $sl = 0;
      $grandTotalAmount = 0.00;

      // --------------------- Vendor Payment Query ---------------------
      $queryVendor = "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname  FROM fin_all_pay_request f  LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id  LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id  WHERE f.request_for LIKE '%Vendor%'  AND f.payreq_status = '1'  AND f.payreq_dt > '2024-01-01'  AND x.vendornm = '$vnd_id'  AND x.jobodrnum = '$JoId'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a  WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') )  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b  INNER JOIN fin_payment_entry u ON u.id = b.payent_id WHERE f.pay_request_id = b.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') )";

      $resultVendor = mysqli_query($con, $queryVendor);

      if ($resultVendor) {
         while ($row = mysqli_fetch_object($resultVendor)) {
            $sl++;
            $grandTotalAmount += $row->payreq_amt;

            fputcsv($output, [
               $sl,
               $row->request_for ?: 'NA',
               $row->pr_num ?: 'NA',
               date($dateFormat, strtotime($row->payreq_dt)),
               $row->fullname ?: 'NA',
               $row->payreq_amt
            ]);
         }
      } else {
         die("Vendor Query Failed: " . mysqli_error($con));
      }

      // --------------------- Others Payment Query ---------------------
      $queryOthers = "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt,  a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt AS FromOthReqAmt,  m.fullname  FROM fin_all_pay_request a  LEFT JOIN fin_payment_request_others b ON (a.pay_request_id = b.payreq_id)  LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id)  WHERE a.request_for LIKE 'Others'  AND a.payreq_status = '1'  AND a.payreq_dt > '2024-01-01'  AND b.othrhead = '2'  AND b.prtclr = '$vnd_id'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x  WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') )  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y  INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)   WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') )";

      $resultOthers = mysqli_query($con, $queryOthers);

      if ($resultOthers) {
         while ($row = mysqli_fetch_object($resultOthers)) {
            $pay_request_id = $row->pay_request_id;
            $payreqnum = $row->pr_num;

            // Reverse Mapping check
            $checkReverse = mysqli_query($con, "SELECT x.revmap_pr_num  FROM fin_reversMappingsp x  INNER JOIN fin_payment_request_others y ON x.otherPayid = y.id  INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id  WHERE x.status != '6'  AND x.othrhead = '2'  AND x.prtclrId = '$vnd_id'  AND x.mapto_no = '$JoId'  AND (x.pr_num = '$payreqnum' OR z.pay_request_id = '$pay_request_id')");

            if ($row2 = mysqli_fetch_assoc($checkReverse)) {
               $sl++;
               $grandTotalAmount += $row->payreq_amt;

               fputcsv($output, [
                  $sl,
                  'Others (Reverse Mapping)',
                  $row->pr_num ?: 'NA',
                  date($dateFormat, strtotime($row->payreq_dt)),
                  $row->fullname ?: 'NA',
                  $row->payreq_amt
               ]);
            }
         }
      } else {
         die("Others Query Failed: " . mysqli_error($con));
      }

      // --------------------- Grand Total Row ---------------------
      fputcsv($output, []); // Empty row
      fclose($output);
      exit;
   } else if ($caltype == 'PR0243-BMS') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename=Pending_PR0243_BMS.csv');
      $output = fopen('php://output', 'w');

      // Column headings
      fputcsv($output, ['Sl. No.', 'Request For', 'Request Number', 'Request Date', 'Request By', 'Request Amount']);

      $sl = 0;
      $grandTotalAmount = 0.00;

      // Check for pageType to exclude an entry
      if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
         $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
         $extraCondition  = " AND c.pay_request_id != '$editpageId' ";
      } else {
         $extraCondition = '';
      }

      // Query
      $queryBMS = "SELECT a.id as finPayreqSubprjId, a.vreqnum, a.subprjid, a.bmsid, a.work_desc, b.vendornm, b.prjnm, b.jobodrnum,  c.pay_request_id, c.pr_num, c.payreq_dt, c.payreq_amt, c.payreq_status,  em.fullname   FROM fin_payment_request_vendor_subprj a   LEFT JOIN fin_payment_request_vendor b ON (a.payreqid = b.payreq_id)   LEFT JOIN fin_all_pay_request c ON (b.payreq_id = c.pay_request_id)   LEFT JOIN mstr_emp em ON (em.id = c.payreq_by_id)   WHERE a.bmsid = '$bmsid'     AND a.subprjid = '$subPrj'     AND c.payreq_status NOT IN ('1','6')     $extraCondition   ORDER BY a.payreqid ASC";

      $resultBMS = mysqli_query($con, $queryBMS);

      if ($resultBMS) {
         while ($row = mysqli_fetch_object($resultBMS)) {
            $sl++;

            $request_for = $row->work_desc ?: 'NA';
            $payreqnum = $row->vreqnum ?: ($row->pr_num ?: 'NA');
            $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
            $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
            $payreq_by = $row->fullname ?: 'NA';

            $grandTotalAmount += $payreq_amt;

            fputcsv($output, [$sl, $request_for, $payreqnum, $payreq_dt, $payreq_by, $payreq_amt]);
         }
      } else {
         die("Query failed: " . mysqli_error($con));
      }

      // Grand Total row
      fputcsv($output, []); // Empty row
      fputcsv($output, ['', '', '', '', 'Grand Total', $grandTotalAmount]);

      fclose($output);
      exit;
   } else if ($caltype == 'PA01-BMS') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename=Pending_PA01_BMS.csv');
      $output = fopen('php://output', 'w');

      fputcsv($output, ['Sl. No.', 'Request Type', 'Request Number', 'Request For', 'BMS Work Name', 'Assign Date', 'Status', 'Assign Amount']);

      $sl = 0;
      $grandTotalPayReq = 0.00;

      // SQL to fetch assigned entries
      $sql = "SELECT x.id AS EntId, x.paid_amnt AS PaidAmnt, y.preqnum AS PayRequestNum,  x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate,  y.payee_nm, x.wrk_dscrptn  FROM fin_payment_entry_vendor x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE x.subprjct_nm = '$subPrj'  AND x.bmsnm = '$bmsid'  AND y.trnscto = 'Vendor'  AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

      $result = mysqli_query($con, $sql);

      if ($result) {
         while ($row = mysqli_fetch_object($result)) {
            $sl++;
            $request_type = 'Vendor';
            $payreqnum = $row->PayRequestNum ?: 'NA';
            $payee_nm = $row->payee_nm ?: 'NA';
            $work_desc = $row->wrk_dscrptn ?: 'NA';
            $assign_date = date($dateFormat, strtotime($row->BankTranscDate));
            $status = ($row->pay_approval_stat == '1') ? 'Pending for Confirm Assign' : 'Pending for Initial Assign';
            $amount = $row->PaidAmnt;
            $grandTotalPayReq += $amount;

            fputcsv($output, [$sl, $request_type, $payreqnum, $payee_nm, $work_desc, $assign_date, $status, $amount]);
         }
      } else {
         die("Query failed: " . mysqli_error($con));
      }

      fputcsv($output, []); // Empty row
      fputcsv($output, ['', '', '', '', '', '', 'Grand Total', $grandTotalPayReq]);

      fclose($output);
      exit;
   } else if ($caltype == 'PBNK-BMS') {
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename=Pending_PBNK_BMS.csv');
      $output = fopen('php://output', 'w');

      fputcsv($output, ['Sl. No.', 'Request Type', 'Request Number', 'Request For', 'Work Description', 'Request Date', 'Request By', 'Request Amount']);

      $sl = 0;
      $grandTotalPayReq = 0.00;

      $query = "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for,  x.vendornm, m.fullname, fk.work_desc  FROM fin_all_pay_request f  LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id  LEFT JOIN fin_payment_request_vendor_subprj fk ON fk.payreqid = x.payreq_id  LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id  WHERE f.request_for LIKE '%Vendor%'  AND f.payreq_status = '1'  AND f.payreq_dt > '2024-01-01'  AND fk.subprjid = '$subPrj'  AND fk.bmsid = '$bmsid'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a  WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') )  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b  INNER JOIN fin_payment_entry u ON (u.id = b.payent_id)  WHERE f.pay_request_id = b.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') )";

      $result = mysqli_query($con, $query);

      if ($result) {
         while ($row = mysqli_fetch_object($result)) {
            $sl++;
            $request_type = $row->request_for ?: 'NA';
            $payreqnum = $row->pr_num ?: 'NA';
            $vendor_name = $row->vendornm ?: 'NA';
            $work_desc = $row->work_desc ?: 'NA';
            $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
            $payreq_by = $row->fullname ?: 'NA';
            $payreq_amt = $row->payreq_amt;
            $grandTotalPayReq += $payreq_amt;

            fputcsv($output, [$sl, $request_type, $payreqnum, $vendor_name, $work_desc, $payreq_dt, $payreq_by, $payreq_amt]);
         }
      } else {
         die("Query failed: " . mysqli_error($con));
      }

      fputcsv($output, []); // Empty row
      fputcsv($output, ['', '', '', '', '', '', 'Grand Total', $grandTotalPayReq]);

      fclose($output);
      exit;
   }
}
