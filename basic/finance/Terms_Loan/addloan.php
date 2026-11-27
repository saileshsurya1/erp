<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include "fin_loan/clsLoan.php";
$created_by = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];
$ip_address = $_SERVER['REMOTE_ADDR'];
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
$objLoan = new clsLoan($con);

/**
 * Group the submitted collateral rows.
 * Index rules (must match the form):
 *  secrytpe[] / savedid[]                     -> one per row            ($i)
 *  doc_no[] / fdamt_usdg[]                    -> one per filled row     ($k)
 *  amtfd_emd[] fdremnamt[] expirybd_date[]
 *  bank_name[] bank_ifsc[] status[]           -> one per FD/BG row      ($g)
 *  $_FILES['attach_file'] / remark_details[]  -> one per CSHD/Others row ($o)
 */
function parseCollateralRows(array $post): array
{
   $rows = [];
   $k = 0;
   $g = 0;
   $o = 0;
   foreach (($post['secrytpe'] ?? []) as $i => $tp) {
      $tp = trim((string) $tp);
      if ($tp === '') {
         continue;
      }
      $row = [
         'type' => $tp,
         'savedid' => (int) ($post['savedid'][$i] ?? 0),
         'doc_no' => trim((string) ($post['doc_no'][$k] ?? '')),
         'used' => $post['fdamt_usdg'][$k] ?? '',
         'g' => null,
         'o' => null
      ];
      $k++;
      if ($tp === 'FD' || $tp === 'BG') {
         $row['g'] = $g++;
      } elseif ($tp === 'CSHD' || $tp === 'Others') {
         $row['o'] = $o++;
      }
      $rows[] = $row;
   }
   return $rows;
}

function checkCollateralFile(array $files, int $o, string $label, bool $required, array &$errors): void
{
   $name = $files['attach_file']['name'][$o] ?? '';
   if ($name === '') {
      if ($required) {
         $errors[] = "$label: Please attach a file.";
      }
      return;
   }
   $err = $files['attach_file']['error'][$o] ?? UPLOAD_ERR_NO_FILE;
   $size = $files['attach_file']['size'][$o] ?? 0;
   $tmp = $files['attach_file']['tmp_name'][$o] ?? '';
   $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
   if ($err !== UPLOAD_ERR_OK) {
      $errors[] = "$label: File upload failed.";
   } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
      $errors[] = "$label: Only JPG, JPEG, PNG or PDF files are allowed.";
   } elseif ($size <= 0 || $size > 2097152) {
      $errors[] = "$label: File size must not exceed 2 MB.";
   } elseif (function_exists('finfo_open')) {
      $fi = finfo_open(FILEINFO_MIME_TYPE);
      $mime = finfo_file($fi, $tmp);
      finfo_close($fi);
      if (!in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'])) {
         $errors[] = "$label: Invalid file content.";
      }
   }
}

/**
 * Add N months to a Y-m-d date. If the target month is shorter, the day is clamped
 * (31-Jan + 1 month = 28/29-Feb). Same rule as calculateTenureEndDate() in the JavaScript below.
 */
function addMonthsClamp(string $date, int $months): string
{
   $parts = explode('-', $date);
   if (count($parts) !== 3) {
      return '';
   }
   $y = (int) $parts[0];
   $m = (int) $parts[1];
   $d = (int) $parts[2];
   $total = ($m - 1) + $months;
   $ty = $y + intdiv($total, 12);
   $tm = ($total % 12) + 1;
   $dim = (int) date('t', mktime(0, 0, 0, $tm, 1, $ty));
   return sprintf('%04d-%02d-%02d', $ty, $tm, min($d, $dim));
}

/**
 * EMI End Date = date of the LAST EMI = Start Date + (Total EMI - 1) x Frequency
 *   Monthly   : Total EMI = tenure months,      step = 1 month
 *   Quarterly : Total EMI = tenure months / 3,  step = 3 months
 * e.g. 17-11-2026, 12 months, Monthly -> 17-10-2027. Returns '' when it cannot be calculated.
 */
function lastEmiDate(string $start, int $tenureMonths, string $emitype): string
{
   $isQuarterly = ($emitype == 'quaterly' || $emitype == 'quarterly');
   $totalEmi = $isQuarterly ? intdiv($tenureMonths, 3) : $tenureMonths;
   if ($start === '' || $totalEmi < 1) {
      return '';
   }
   return addMonthsClamp($start, ($totalEmi - 1) * ($isQuarterly ? 3 : 1));
}

# Block to Insert Data
if (isset($_POST['savebtn'])) {
   $org = mysqli_real_escape_string($con, $_POST['selorg']);
   $prj = mysqli_real_escape_string($con, $_POST['prj'] ?? '');
   $subprj = mysqli_real_escape_string($con, $_POST['subprj'] ?? '');
   if (empty($prj)) {
      echo "<script>
           alert('Please select Project.');
           history.back();
        </script>";
      exit;
   }
   if (empty($subprj)) {
      echo "<script>
            alert('Please select Sub Project.');
            history.back();
         </script>";
      exit;
   }
   $loancat = mysqli_real_escape_string($con, $_POST['selloancat']);
   $loantype = mysqli_real_escape_string($con, $_POST['selloantype']);
   $inst = mysqli_real_escape_string($con, strtoupper($_POST['selinst']));
   $bankname = mysqli_real_escape_string($con, $_POST['selbank']);
   $bankifsc = mysqli_real_escape_string($con, strtoupper($_POST['ifsc']));
   $banklocation = mysqli_real_escape_string($con, strtoupper($_POST['banklocation']));
   $nbfcname = mysqli_real_escape_string($con, $_POST['selnbfcname']);
   $nbfclocation = mysqli_real_escape_string($con, strtoupper($_POST['nbfclocation']));
   $src_name = mysqli_real_escape_string($con, $_POST['hidsrctype']);
   # Loan Details Datas
   $loanaccno = mysqli_real_escape_string($con, $_POST['loanaccno']);
   $receivedamount = mysqli_real_escape_string($con, $_POST['receivedamount']);
   $sanctiondate = mysqli_real_escape_string($con, $_POST['sanctiondate']);
   $loanamount = mysqli_real_escape_string($con, $_POST['loanamount']);
   $deductionamount = mysqli_real_escape_string($con, $_POST['deductionamount']);
   # Deductions Details Datas
   $processingfee = mysqli_real_escape_string($con, $_POST['processingfee']);
   $insurancefee = mysqli_real_escape_string($con, $_POST['insurancefee']);
   $refundableamount = mysqli_real_escape_string($con, $_POST['refundableamount']);
   $otheramount = mysqli_real_escape_string($con, $_POST['otheramount']);
   $totalamount = mysqli_real_escape_string($con, $_POST['totalamount']);
   # EMI Details Datas  (emitenure = tenure in MONTHS)
   $emitenure = mysqli_real_escape_string($con, $_POST['emitenure']);
   $emitype = mysqli_real_escape_string($con, $_POST['emitype']);
   $emistartdate = mysqli_real_escape_string($con, $_POST['emistartdate']);
   $emienddate = mysqli_real_escape_string($con, $_POST['emienddate']);
   $totemi = mysqli_real_escape_string($con, $_POST['totemi']);
   if (!empty($emistartdate) && !empty($emitenure) && !empty($emienddate)) {
      // EMI End Date must be the date of the last EMI: Start Date + (Total EMI - 1) x Frequency
      $lastEmiDate = lastEmiDate($emistartdate, (int) $emitenure, $emitype);
      if ($lastEmiDate !== '' && $emienddate != $lastEmiDate) {
         echo "<script>
            alert('EMI End Date must be the date of the last EMI ($lastEmiDate).');
            history.back();
         </script>";
         exit;
      }
   }
   if (isset($_POST['emiamount']) && is_array($_POST['emiamount'])) {
      $emiamount = $_POST['emiamount'];
      $emidate = $_POST['emidate'] ?? [];
      $emiinterest = $_POST['emiinterest'] ?? [];
      $totinterest = $_POST['totinterest'] ?? [];
      $emipayaccnt = $_POST['emipayaccnt'] ?? [];
      $paymentmode = $_POST['paymentmode'] ?? [];
   } else {
      $emidate = mysqli_real_escape_string($con, $_POST['emidate'] ?? '');
      $emiinterest = mysqli_real_escape_string($con, $_POST['emiinterest'] ?? '');
      $emiamount = mysqli_real_escape_string($con, $_POST['emiamount'] ?? '');
      $totinterest = mysqli_real_escape_string($con, $_POST['totinterest'] ?? '');
      $emipayaccnt = mysqli_real_escape_string($con, $_POST['emipayaccnt'] ?? '');
      $paymentmode = mysqli_real_escape_string($con, $_POST['paymentmode'] ?? '');
   }
   $row_emidate = $_POST['row_emidate'] ?? [];
   $row_principle = $_POST['row_principle'] ?? [];
   $row_interest = $_POST['row_interest'] ?? [];
   $row_total_emi = $_POST['row_total_emi'] ?? [];

   # ===== Required Field Validation (Server Side) =====
   $errors = [];
   if (trim($org) == '') {
      $errors[] = 'Organization is required.';
   }
   if (trim($loancat) == '') {
      $errors[] = 'Loan Category is required.';
   }
   if (trim($loantype) == '') {
      $errors[] = 'Loan Type is required.';
   }
   if (trim($inst) == '') {
      $errors[] = 'Institution Type is required.';
   }
   if ($inst == 'BANK') {
      if ($bankname == '' || $bankname == 'NA') {
         $errors[] = 'Bank Name is required.';
      }
      if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', trim($bankifsc))) {
         $errors[] = 'Enter a valid IFSC Code (e.g. SBIN0001234).';
      }
      if (trim($banklocation) == '') {
         $errors[] = 'Bank Location is required.';
      }
   }
   if ($inst == 'NBFC') {
      if ($nbfcname == '' || $nbfcname == 'NA') {
         $errors[] = 'NBFC Name is required.';
      }
      if (trim($nbfclocation) == '') {
         $errors[] = 'NBFC Location is required.';
      }
   }
   if (trim($loanaccno) == '') {
      $errors[] = 'Loan A/C No is required.';
   }
   if ($receivedamount === '' || !is_numeric($receivedamount) || $receivedamount < 0) {
      $errors[] = 'Amount Received is required and must be a valid number.';
   }
   if ($sanctiondate === '') {
      $errors[] = 'Sanctioned Date is required.';
   }
   if ($loanamount === '' || !is_numeric($loanamount) || $loanamount <= 0) {
      $errors[] = 'Loan Amount must be greater than 0.';
   }
   if ($processingfee === '' || !is_numeric($processingfee) || $processingfee < 0) {
      $errors[] = 'Processing Fee is required.';
   }
   if ($insurancefee === '' || !is_numeric($insurancefee) || $insurancefee < 0) {
      $errors[] = 'Insurance is required.';
   }
   if ($refundableamount === '' || !is_numeric($refundableamount) || $refundableamount < 0) {
      $errors[] = 'Refundable is required.';
   }
   if ($otheramount === '' || !is_numeric($otheramount) || $otheramount < 0) {
      $errors[] = 'Others amount is required.';
   }
   # Tenure is entered in MONTHS
   if ($emitenure === '' || !ctype_digit((string) $emitenure) || (int) $emitenure < 1) {
      $errors[] = 'Tenure is required (whole number of months, minimum 1).';
   } elseif ((int) $emitenure > 600) {
      $errors[] = 'Tenure cannot be more than 600 months.';
   } elseif (($emitype == 'quaterly' || $emitype == 'quarterly') && (int) $emitenure % 3 != 0) {
      $errors[] = 'For Quarterly EMI the tenure must be a multiple of 3 months.';
   }
   if ($emitype == '') {
      $errors[] = 'EMI Type is required.';
   }
   if ($emistartdate == '') {
      $errors[] = 'EMI Start Date is required.';
   }
   if ($emienddate == '') {
      $errors[] = 'EMI End Date is required.';
   }
   if ($totemi === '' || !is_numeric($totemi) || $totemi <= 0) {
      $errors[] = 'No. of EMI is required.';
   }
   if ($emiinterest === '' || !is_numeric($emiinterest) || $emiinterest <= 0) {
      $errors[] = 'Rate of Interest is required.';
   }
   if ($emiamount === '' || !is_numeric($emiamount)) {
      $errors[] = 'Total EMI Amount is required.';
   }
   if ($totinterest === '' || !is_numeric($totinterest)) {
      $errors[] = 'Total Interest is required.';
   }
   if ($emipayaccnt == '') {
      $errors[] = 'EMI Payment Account is required.';
   }
   if ($paymentmode == '') {
      $errors[] = 'Payment Mode is required.';
   }
   if (is_array($row_emidate)) {
      foreach ($row_emidate as $k => $v) {
         $n = $k + 1;
         if (trim($v) == '') {
            $errors[] = "EMI row $n: EMI Date is required.";
         }
         if (!isset($row_principle[$k]) || !is_numeric($row_principle[$k])) {
            $errors[] = "EMI row $n: Principle Amount is required.";
         }
         if (!isset($row_interest[$k]) || !is_numeric($row_interest[$k])) {
            $errors[] = "EMI row $n: EMI Interest Amount is required.";
         }
      }
   }
   # Collateral + File validation (every index comes from parseCollateralRows)
   $colRows = [];
   if ($loancat == 'SECURED') {
      $colRows = parseCollateralRows($_POST);
      if (count($colRows) == 0) {
         $errors[] = 'Please select at least one Collateral Type.';
      }
      foreach ($colRows as $n0 => $cr) {
         $n = $n0 + 1;
         if ($cr['doc_no'] === '') {
            $errors[] = "Collateral $n: Doc No is required.";
         }
         if (!is_numeric($cr['used']) || $cr['used'] <= 0) {
            $errors[] = "Collateral $n: Used Amount must be greater than 0.";
         }
         if ($cr['o'] !== null) {
            checkCollateralFile($_FILES, $cr['o'], "Collateral $n", true, $errors);
         }
      }
   }
   if (!empty($errors)) {
      echo "<script>alert(" . json_encode(implode("\n", $errors)) . "); history.back();</script>";
      exit;
   }
   # ===== End Validation =====

   # Common Datas
   date_default_timezone_set("Asia/Calcutta");
   $createdon = date('Y-m-d H:i:s');
   $currdate = date('Ymd');
   $approvaldate = "null";
   $approvalstatus = "0";
   $status = "1";
   $stage_no = "0";
   $remark = "Request Raised";
   $userid = $_SESSION['ERP_SESS_ID'];
   # -----------------------------------
   # ===== Transaction Start  =====
   mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // any failed query throws exception
   $uploadedFiles = [];
   $txStarted = false;
   try {
      mysqli_begin_transaction($con);
      $txStarted = true;
      $esc = function ($v) use ($con) {
         return mysqli_real_escape_string($con, (string) $v); };
      # Lock rows so two users cannot get the same reffno at the same time
      mysqli_query($con, "SELECT id FROM fin_loan_master ORDER BY id DESC LIMIT 1 FOR UPDATE");
      $totRows = $objLoan->totalRows();
      if ($totRows == 0) {
         $totRows = 1;
      } else {
         $totRows = $totRows + 1;
      }
      $reffno = "LDLS" . $currdate . $totRows;
      $masterInsert = "INSERT INTO fin_loan_master(reffno,orgid,prj_id,subprj_id,loan_category,loan_type,inst_type,bankname,bankifsc,banklocation,nbfcname,
                   nbfclocation,loan_accntno,rcvamnt,sancdate,loanamnt,deductionamnt,processfee,insrncamnt,refundamnt,otheramnt,
                   totalamnt,createdon,approvaldate,approvalstatus,status,stage_no,userid)
                   VALUES('$reffno','$org','$prj','$subprj','$loancat','$loantype','$inst','$bankname','$bankifsc','$banklocation','$nbfcname','$nbfclocation','$loanaccno',
                   '$receivedamount','$sanctiondate','$loanamount','$deductionamount','$processingfee','$insurancefee','$refundableamount','$otheramount',
                   '$totalamount','$createdon','$approvaldate','$approvalstatus','$status','$stage_no','$userid')";
      if (!is_array($emiamount)) {
         $masterEMI = "INSERT INTO fin_loan_emi_details(flmreffno,tenure,noofemi,emi_type,emi_startdate,emi_enddate,intrst_rate,emi_amount,
                 total_interest,emi_pay_accnt,emi_paymode,createdon,approvaldate,approvalstatus,status,userid)
                 VALUES('$reffno','$emitenure','$totemi','$emitype','$emistartdate','$emienddate','$emiinterest','$emiamount','$totinterest','$emipayaccnt',
                 '$paymentmode','$createdon','$approvaldate','$approvalstatus','$status','$userid')";
      } else {
         $masterEMI = "";
      }
      if ($approvalstatus == 0) {
         $remarks = "Raised";
      }
      $approveStatus = "INSERT INTO fin_loan_approval_details(flmreffno,createdon,approvaldate,approvalstatus,status,remarks,userid)
                 VALUES('$reffno','$createdon','$approvaldate','$approvalstatus','$status','$remarks','$userid')";

      # Master row first, then its children
      $sqlMaster = mysqli_query($con, $masterInsert);
      $inserted_id = mysqli_insert_id($con);

      # Collateral Data Details
      if ($loancat == 'SECURED') {
         $create_on = date('Y-m-d');
         foreach ($colRows as $cr) {
            $ctype = $cr['type'];
            $collat_type = $esc($ctype);
            $doc_no = $esc($cr['doc_no']);
            $used = (float) $cr['used'];
            $rowTime = date('Y-m-d H:i:s');

            if ($ctype == 'FD') {
               // lock the FD and take the amounts from the DB, never from the browser
               $fdRs = mysqli_query($con, "SELECT fd_amt, fdusd_amt, fdexpr_date, fd_banknm, bank_ifsc, fd_attch
                                            FROM fin_fddtls WHERE id='$doc_no' AND orgnist='$org' AND status='1' LIMIT 1 FOR UPDATE");
               $fdRow = $fdRs ? mysqli_fetch_assoc($fdRs) : null;
               if (!$fdRow) {
                  throw new Exception("FD (Doc No $doc_no) not found.");
               }
               $fd_amnt = (float) $fdRow['fd_amt'];
               $usedNow = (float) $fdRow['fdusd_amt'];
               $availFd = $fd_amnt - $usedNow;
               if ($used > $availFd + 0.005) {
                  throw new Exception("FD used amount ($used) is more than the remaining FD amount ($availFd).");
               }
               $remAfter = $availFd - $used;
               mysqli_query($con, "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt,
                  rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$reffno','$collat_type','$doc_no','$fd_amnt','$availFd','$used','$remAfter','" . $esc($fdRow['fdexpr_date']) . "',
                  '" . $esc($fdRow['fd_banknm']) . "','" . $esc($fdRow['bank_ifsc']) . "','Live','" . $esc($fdRow['fd_attch']) . "',
                  '$rowTime','$approvaldate','$approvalstatus','$status','$userid')");
               mysqli_query($con, "UPDATE fin_fddtls SET fdusd_amt='" . ($usedNow + $used) . "', remaingfd_amt='$remAfter' WHERE id='$doc_no'");
               mysqli_query($con, "INSERT INTO fin_fd_useddetail(fd_id, secrettype, security_no, security_amount, fd_amount, fd_usedamt, remaing_fdamt, created_on, status)
                  VALUES('$doc_no','TL','$reffno','$used','$fd_amnt','$used','$remAfter','$create_on','0')");

            } elseif ($ctype == 'BG') {
               $gi = $cr['g'];
               $bg_amnt = (float) ($_POST['amtfd_emd'][$gi] ?? 0);
               $bg_avail = (float) ($_POST['fdremnamt'][$gi] ?? 0);
               $bg_rem = $bg_avail - $used;
               $expiry_date = $esc($_POST['expirybd_date'][$gi] ?? '');
               $bank_name = $esc($_POST['bank_name'][$gi] ?? '');
               $bank_ifsc = $esc($_POST['bank_ifsc'][$gi] ?? '');
               $fd_status = $esc($_POST['status'][$gi] ?? 'Live');
               $bgRs = mysqli_query($con, "SELECT bg_attch FROM fin_bgdtls WHERE id='$doc_no' LIMIT 1");
               $bgSrc = $bgRs ? mysqli_fetch_assoc($bgRs) : [];
               $attach_file = $esc($bgSrc['bg_attch'] ?? '');
               mysqli_query($con, "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt,
                  rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$reffno','$collat_type','$doc_no','$bg_amnt','$bg_avail','$used','$bg_rem','$expiry_date',
                  '$bank_name','$bank_ifsc','$fd_status','$attach_file','$rowTime','$approvaldate','$approvalstatus','$status','$userid')");

            } else { // CSHD or Others
               $oi = $cr['o'];
               $colRemark = $esc($_POST['remark_details'][$oi] ?? '');   // NOT $remark - that one feeds the history row
               $filename = '';
               if (($_FILES['attach_file']['name'][$oi] ?? '') != '') {
                  $image = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['attach_file']['name'][$oi]));
                  $filename = $reffno . $oi . '_' . $image;             // $oi keeps two rows with the same file name apart
                  $uploadPath = "fin_loan/uploads/" . $filename;
                  if (!move_uploaded_file($_FILES['attach_file']['tmp_name'][$oi], $uploadPath)) {
                     throw new Exception('File upload failed (uploads folder permission check karo)');
                  }
                  $uploadedFiles[] = $uploadPath;
               }
               mysqli_query($con, "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$reffno','$collat_type','$doc_no','$used','" . $esc($filename) . "','$colRemark','$rowTime','$approvaldate','$approvalstatus','$status','$userid')");
            }
         }
      }

      //  // History
      $addedhistry = mysqli_query($con, "INSERT INTO fin_loan_history (parent_id,sts_remark,remark,group_id,approved_by,status,message,stage_no,hold_days,created_by,ip_address) VALUES ('$inserted_id','$remark','Raised','1','$userid','0','Term Loan Added Successfully','0','0','$userid','$ip_address')");

      if (!$addedhistry) {
         throw new Exception("Unable to store data into fin_loan_history table");
      }

      $sqlEMI = ($masterEMI != "") ? mysqli_query($con, $masterEMI) : true;
      # EMI installment rows - collected and inserted with ONE query (faster)
      $emiValues = [];
      if (is_array($row_emidate) && count($row_emidate) > 0) {
         $total_emi_rows = count($row_emidate);
         for ($i = 0; $i < $total_emi_rows; $i++) {
            $r_date = mysqli_real_escape_string($con, $row_emidate[$i] ?? '');
            $r_princ = mysqli_real_escape_string($con, $row_principle[$i] ?? '0');
            $r_int = mysqli_real_escape_string($con, $row_interest[$i] ?? '0');
            $r_tot = mysqli_real_escape_string($con, $row_total_emi[$i] ?? '');
            if ($r_tot === '' || $r_tot === '0' || $r_tot === '0.00') {
               $r_tot = (float) $r_princ + (float) $r_int;
            }
            $r_tot = mysqli_real_escape_string($con, (string) $r_tot);
            $emiValues[] = "('$reffno', '$emitype', '$r_date', '$r_princ', '$r_princ', '$r_int', '$r_int', '$emiinterest', '$r_tot', '$r_int', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         }
      } else if (!empty($totemi) && (int) $totemi > 0) {
         $totCount = (int) $totemi;
         $calcPrinc = ($loanamount > 0) ? round($loanamount / $totCount, 2) : 0;
         $calcInt = ($totinterest > 0) ? round($totinterest / $totCount, 2) : 0;
         $calcTot = ($emiamount > 0) ? round($emiamount / $totCount, 2) : ($calcPrinc + $calcInt);
         for ($i = 0; $i < $totCount; $i++) {
            if ($i == 0) {
               $r_date = $emistartdate;
            } else {
               $mToAdd = ($emitype == 'quaterly' || $emitype == 'quarterly') ? ($i * 3) : $i;
               $r_date = date('Y-m-d', strtotime("+$mToAdd months", strtotime($emistartdate)));
            }
            $emiValues[] = "('$reffno', '$emitype', '$r_date', '$calcPrinc', '$calcPrinc', '$calcInt', '$calcInt', '$emiinterest', '$calcTot', '$calcInt', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         }
      }
      if (count($emiValues) > 0) {
         mysqli_query($con, "INSERT INTO fin_loan_emi_entry_details(flmreffno, emi_type, emi_date, principlamount, princple_amnt, interstamount, emi_interest, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode, createdon, userid) VALUES " . implode(',', $emiValues));
      }
      $sqlApprove = mysqli_query($con, $approveStatus);
      if (!($sqlMaster && $sqlEMI && $sqlApprove)) {
         throw new Exception('Loan insert failed');
      }
      //=========Work Flow Notification implemented on 19-09-2022============
      $created_on = date('Y-m-d H:i:s');
      $key_usec = "usec";
      $key_sec = "sec";
      if ($key_usec == "usec") {
         $page_url = "finance/viewloandetails.php?id=$inserted_id&key=$key_usec&s=maprv";
      }
      if ($key_sec == "sec") {
         $page_url = "finance/viewloandetails.php?id=$inserted_id&key=$key_sec&s=maprv";
      }
      $type_name = "Term Loan processing";
      //$msg = $type_name." ".$reffno." is Pending for Approval";
      $msg = "Term Loan A/C No:" . $loanaccno . " of Rs." . $loanamount . " from:" . $src_name . " is pending for approval";
      $apprv_id = "43";
      saveNotice($con, $inserted_id, $type_name, $reffno, $page_url, '', $msg, $apprv_id, $userid, $created_on);
      //=========Work Flow Notification============
      if (!mysqli_commit($con)) {
         throw new Exception('Commit failed: ' . mysqli_error($con));
      }
      $txStarted = false;
      mysqli_report(MYSQLI_REPORT_OFF);
      echo "<script> alert('Record Saved Successfully.') </script>";
      echo "<script> window.location.href='mngloan.php'</script>";
   } catch (Throwable $ex) {
      if ($txStarted) {
         @mysqli_rollback($con);
         $txStarted = false;
      }
      foreach ($uploadedFiles as $uf) {
         if (is_file($uf)) {
            @unlink($uf);
         }
      }
      error_log('Loan insert failed: ' . $ex->getMessage());
      mysqli_report(MYSQLI_REPORT_OFF);

      echo "<script>alert(" . json_encode('Record Not Saved. Reason: ' . $ex->getMessage()) . "); history.back();</script>";
   }
   # ===== Transaction End =====
}
# Block to Update Data
if (isset($_POST['updatebtn'])) {
   date_default_timezone_set("Asia/Calcutta");
   $rowid = mysqli_real_escape_string($con, $_POST['hidrid']);
   $loan_cat = mysqli_real_escape_string($con, $_POST['hidcat']);
   $hidreffno = mysqli_real_escape_string($con, $_POST['hidrefno']);
   $org = mysqli_real_escape_string($con, $_POST['selorg']);
   $prj = mysqli_real_escape_string($con, $_POST['prj'] ?? '');
   $subprj = mysqli_real_escape_string($con, $_POST['subprj'] ?? '');
   if (empty($prj)) {
      echo "<script>
           alert('Please select Project.');
           history.back();
        </script>";
      exit;
   }
   if (empty($subprj)) {
      echo "<script>
            alert('Please select Sub Project.');
            history.back();
         </script>";
      exit;
   }
   $loancat = mysqli_real_escape_string($con, $_POST['selloancat']);
   $loantype = mysqli_real_escape_string($con, $_POST['selloantype']);
   $inst = mysqli_real_escape_string($con, strtoupper($_POST['selinst']));
   $bankname = mysqli_real_escape_string($con, $_POST['selbank']);
   $bankifsc = mysqli_real_escape_string($con, strtoupper($_POST['ifsc']));
   $banklocation = mysqli_real_escape_string($con, strtoupper($_POST['banklocation']));
   $nbfcname = mysqli_real_escape_string($con, $_POST['selnbfcname']);
   $nbfclocation = mysqli_real_escape_string($con, strtoupper($_POST['nbfclocation']));
   # Loan Details Datas
   $loanaccno = mysqli_real_escape_string($con, $_POST['loanaccno']);
   $receivedamount = mysqli_real_escape_string($con, $_POST['receivedamount']);
   $sanctiondate = mysqli_real_escape_string($con, $_POST['sanctiondate']);
   $loanamount = mysqli_real_escape_string($con, $_POST['loanamount']);
   $deductionamount = mysqli_real_escape_string($con, $_POST['deductionamount']);
   # Deductions Details Datas
   $processingfee = mysqli_real_escape_string($con, $_POST['processingfee']);
   $insurancefee = mysqli_real_escape_string($con, $_POST['insurancefee']);
   $refundableamount = mysqli_real_escape_string($con, $_POST['refundableamount']);
   $otheramount = mysqli_real_escape_string($con, $_POST['otheramount']);
   $totalamount = mysqli_real_escape_string($con, $_POST['totalamount']);
   # EMI Details Datas  (emitenure = tenure in MONTHS)
   $emitenure = mysqli_real_escape_string($con, $_POST['emitenure']);
   $emitype = mysqli_real_escape_string($con, $_POST['emitype']);
   $emistartdate = mysqli_real_escape_string($con, $_POST['emistartdate']);
   $emienddate = mysqli_real_escape_string($con, $_POST['emienddate']);
   $totemi = mysqli_real_escape_string($con, $_POST['totemi']);
   if (!empty($emistartdate) && !empty($emitenure) && !empty($emienddate)) {
      // EMI End Date must be the date of the last EMI: Start Date + (Total EMI - 1) x Frequency
      $lastEmiDate = lastEmiDate($emistartdate, (int) $emitenure, $emitype);
      if ($lastEmiDate !== '' && $emienddate != $lastEmiDate) {
         echo "<script>
            alert('EMI End Date must be the date of the last EMI ($lastEmiDate).');
            history.back();
         </script>";
         exit;
      }
   }
   if (isset($_POST['emiamount']) && is_array($_POST['emiamount'])) {
      $emiamount = $_POST['emiamount'];
      $emidate = $_POST['emidate'] ?? [];
      $emiinterest = $_POST['emiinterest'] ?? [];
      $totinterest = $_POST['totinterest'] ?? [];
      $emipayaccnt = $_POST['emipayaccnt'] ?? [];
      $paymentmode = $_POST['paymentmode'] ?? [];
   } else {
      $emidate = mysqli_real_escape_string($con, $_POST['emidate'] ?? '');
      $emiinterest = mysqli_real_escape_string($con, $_POST['emiinterest'] ?? '');
      $emiamount = mysqli_real_escape_string($con, $_POST['emiamount'] ?? '');
      $totinterest = mysqli_real_escape_string($con, $_POST['totinterest'] ?? '');
      $emipayaccnt = mysqli_real_escape_string($con, $_POST['emipayaccnt'] ?? '');
      $paymentmode = mysqli_real_escape_string($con, $_POST['paymentmode'] ?? '');
   }
   $row_emidate = $_POST['row_emidate'] ?? [];
   $row_principle = $_POST['row_principle'] ?? [];
   $row_interest = $_POST['row_interest'] ?? [];
   $row_total_emi = $_POST['row_total_emi'] ?? [];

   # ===== Required Field Validation (Server Side) =====
   $errors = [];
   if (trim($org) == '') {
      $errors[] = 'Organization is required.';
   }
   if (trim($loancat) == '') {
      $errors[] = 'Loan Category is required.';
   }
   if (trim($loantype) == '') {
      $errors[] = 'Loan Type is required.';
   }
   if (trim($inst) == '') {
      $errors[] = 'Institution Type is required.';
   }
   if ($inst == 'BANK') {
      if ($bankname == '' || $bankname == 'NA') {
         $errors[] = 'Bank Name is required.';
      }
      if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', trim($bankifsc))) {
         $errors[] = 'Enter a valid IFSC Code (e.g. SBIN0001234).';
      }
      if (trim($banklocation) == '') {
         $errors[] = 'Bank Location is required.';
      }
   }
   if ($inst == 'NBFC') {
      if ($nbfcname == '' || $nbfcname == 'NA') {
         $errors[] = 'NBFC Name is required.';
      }
      if (trim($nbfclocation) == '') {
         $errors[] = 'NBFC Location is required.';
      }
   }
   if (trim($loanaccno) == '') {
      $errors[] = 'Loan A/C No is required.';
   }
   if ($receivedamount === '' || !is_numeric($receivedamount) || $receivedamount < 0) {
      $errors[] = 'Amount Received is required and must be a valid number.';
   }
   if ($sanctiondate === '') {
      $errors[] = 'Sanctioned Date is required.';
   }
   if ($loanamount === '' || !is_numeric($loanamount) || $loanamount <= 0) {
      $errors[] = 'Loan Amount must be greater than 0.';
   }
   if ($processingfee === '' || !is_numeric($processingfee) || $processingfee < 0) {
      $errors[] = 'Processing Fee is required.';
   }
   if ($insurancefee === '' || !is_numeric($insurancefee) || $insurancefee < 0) {
      $errors[] = 'Insurance is required.';
   }
   if ($refundableamount === '' || !is_numeric($refundableamount) || $refundableamount < 0) {
      $errors[] = 'Refundable is required.';
   }
   if ($otheramount === '' || !is_numeric($otheramount) || $otheramount < 0) {
      $errors[] = 'Others amount is required.';
   }
   # Tenure is entered in MONTHS
   if ($emitenure === '' || !ctype_digit((string) $emitenure) || (int) $emitenure < 1) {
      $errors[] = 'Tenure is required (whole number of months, minimum 1).';
   } elseif ((int) $emitenure > 600) {
      $errors[] = 'Tenure cannot be more than 600 months.';
   } elseif (($emitype == 'quaterly' || $emitype == 'quarterly') && (int) $emitenure % 3 != 0) {
      $errors[] = 'For Quarterly EMI the tenure must be a multiple of 3 months.';
   }
   if ($emitype == '') {
      $errors[] = 'EMI Type is required.';
   }
   if ($emistartdate == '') {
      $errors[] = 'EMI Start Date is required.';
   }
   if ($emienddate == '') {
      $errors[] = 'EMI End Date is required.';
   }
   if ($totemi === '' || !is_numeric($totemi) || $totemi <= 0) {
      $errors[] = 'No. of EMI is required.';
   }
   if ($emiinterest === '' || !is_numeric($emiinterest) || $emiinterest <= 0) {
      $errors[] = 'Rate of Interest is required.';
   }
   if ($emiamount === '' || !is_numeric($emiamount)) {
      $errors[] = 'Total EMI Amount is required.';
   }
   if ($totinterest === '' || !is_numeric($totinterest)) {
      $errors[] = 'Total Interest is required.';
   }
   if ($emipayaccnt == '') {
      $errors[] = 'EMI Payment Account is required.';
   }
   if ($paymentmode == '') {
      $errors[] = 'Payment Mode is required.';
   }
   if (is_array($row_emidate)) {
      foreach ($row_emidate as $k => $v) {
         $n = $k + 1;
         if (trim($v) == '') {
            $errors[] = "EMI row $n: EMI Date is required.";
         }
         if (!isset($row_principle[$k]) || !is_numeric($row_principle[$k])) {
            $errors[] = "EMI row $n: Principle Amount is required.";
         }
         if (!isset($row_interest[$k]) || !is_numeric($row_interest[$k])) {
            $errors[] = "EMI row $n: EMI Interest Amount is required.";
         }
      }
   }
   # Collateral validation (a file is mandatory only for a new row, or a saved row whose type was changed)
   $colRows = [];
   if ($loancat == 'SECURED') {
      $oldTypeById = [];
      $tr = mysqli_query($con, "SELECT id, collateral_type FROM fin_loan_collateral_details WHERE flmreffno='$hidreffno'");
      if ($tr) {
         while ($t = mysqli_fetch_assoc($tr)) {
            $oldTypeById[(int) $t['id']] = $t['collateral_type'];
         }
      }
      $colRows = parseCollateralRows($_POST);
      if (count($colRows) == 0) {
         $errors[] = 'Please select at least one Collateral Type.';
      }
      foreach ($colRows as $n0 => $cr) {
         $n = $n0 + 1;
         if ($cr['doc_no'] === '') {
            $errors[] = "Collateral $n: Doc No is required.";
         }
         if (!is_numeric($cr['used']) || $cr['used'] <= 0) {
            $errors[] = "Collateral $n: Used Amount must be greater than 0.";
         }
         if ($cr['o'] !== null) {
            $isNew = !isset($oldTypeById[$cr['savedid']]) || $oldTypeById[$cr['savedid']] !== $cr['type'];
            checkCollateralFile($_FILES, $cr['o'], "Collateral $n", $isNew, $errors);
         }
      }
   }
   if (!empty($errors)) {
      echo "<script>alert(" . json_encode(implode("\n", $errors)) . "); history.back();</script>";
      exit;
   }
   # ===== End Validation =====

   # Common Datas
   date_default_timezone_set("Asia/Calcutta");
   $createdon = date('Y-m-d H:i:s');
   $approvaldate = "null";
   $approvalstatus = "0";
   $status = "0";
   $stage_no = "0";
   $userid = $_SESSION['ERP_SESS_ID'];
   # -----------------------------------
   # Code to Update fin_loan_master Table
   $UpdateLoanMaster = "UPDATE fin_loan_master SET
                   reffno = '$hidreffno', orgid = '$org', prj_id = '$prj', subprj_id = '$subprj', loan_category = '$loancat', loan_type = '$loantype', inst_type = '$inst', bankname = '$bankname', 
                   bankifsc = '$bankifsc', banklocation = '$banklocation', nbfcname = '$nbfcname', nbfclocation = '$nbfclocation', loan_accntno = '$loanaccno', 
                   rcvamnt = '$receivedamount', sancdate = '$sanctiondate', loanamnt  = '$loanamount', deductionamnt = '$deductionamount',
                   processfee = '$processingfee', insrncamnt = '$insurancefee', refundamnt = '$refundableamount', otheramnt = '$otheramount', 
                   totalamnt = '$totalamount', approvaldate = '$approvaldate', approvalstatus = '$approvalstatus', status = '$status', stage_no = '$stage_no', userid = '$userid'
                   WHERE id='$rowid' AND reffno='$hidreffno'";

   # ===== Transaction Start =====
   mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // any failed query throws exception
   $uploadedFiles = [];
   $keptFiles = [];
   $oldById = [];
   $txStarted = false;
   try {
      mysqli_begin_transaction($con);
      $txStarted = true;
      $esc = function ($v) use ($con) {
         return mysqli_real_escape_string($con, (string) $v); };

      # 1) read the old rows (keyed by id) and release the FD amounts this loan had used
      $oldRs = mysqli_query($con, "SELECT id, collateral_type, doc_no, fd_used_amnt, bank_ifsc, attach_file FROM fin_loan_collateral_details WHERE flmreffno='$hidreffno' ORDER BY id ASC");
      while ($oldRow = mysqli_fetch_assoc($oldRs)) {
         $oldById[(int) $oldRow['id']] = $oldRow;
         if ($oldRow['collateral_type'] == 'FD') {
            $relDoc = $esc($oldRow['doc_no']);
            $relAmt = (float) $oldRow['fd_used_amnt'];
            mysqli_query($con, "UPDATE fin_fddtls SET fdusd_amt = GREATEST(IFNULL(fdusd_amt,0) - $relAmt, 0) WHERE id='$relDoc'");
            mysqli_query($con, "UPDATE fin_fddtls SET remaingfd_amt = IFNULL(fd_amt,0) - IFNULL(fdusd_amt,0) WHERE id='$relDoc'");
         }
      }
      mysqli_query($con, "DELETE FROM fin_fd_useddetail WHERE security_no='$hidreffno' AND secrettype='TL'");
      mysqli_query($con, "DELETE FROM fin_loan_collateral_details WHERE flmreffno='$hidreffno'");

      # 2) re-insert the rows from the form
      if ($loancat == 'SECURED') {
         $create_on = date('Y-m-d');
         foreach ($colRows as $cr) {
            $ctype = $cr['type'];
            $collat_type = $esc($ctype);
            $doc_no = $esc($cr['doc_no']);
            $used = (float) $cr['used'];
            $createdon = date('Y-m-d H:i:s');
            // old DB row this form row replaces (only if its type is unchanged)
            $old = $oldById[$cr['savedid']] ?? null;
            if ($old && $old['collateral_type'] !== $ctype) {
               $old = null;
            }

            if ($ctype == 'FD') {
               $fdRs = mysqli_query($con, "SELECT fd_amt, fdusd_amt, fdexpr_date, fd_banknm, bank_ifsc, fd_attch FROM fin_fddtls WHERE id='$doc_no' LIMIT 1 FOR UPDATE");
               $fdRow = $fdRs ? mysqli_fetch_assoc($fdRs) : null;
               if (!$fdRow) {
                  throw new Exception("FD (Doc No $doc_no) not found.");
               }
               $fd_amnt = (float) $fdRow['fd_amt'];
               $fdUsedNow = (float) $fdRow['fdusd_amt'];
               $availFd = $fd_amnt - $fdUsedNow;
               if ($used > $availFd + 0.005) {
                  throw new Exception("FD used amount ($used) is more than the remaining FD amount ($availFd).");
               }
               $remAfter = $availFd - $used;
               mysqli_query($con, "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt,
                  rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$hidreffno','$collat_type','$doc_no','$fd_amnt','$availFd','$used','$remAfter','" . $esc($fdRow['fdexpr_date']) . "',
                  '" . $esc($fdRow['fd_banknm']) . "','" . $esc($fdRow['bank_ifsc']) . "','Live','" . $esc($fdRow['fd_attch']) . "','$createdon','$approvaldate','$approvalstatus','$status','$userid')");
               mysqli_query($con, "UPDATE fin_fddtls SET fdusd_amt='" . ($fdUsedNow + $used) . "', remaingfd_amt='$remAfter' WHERE id='$doc_no'");
               mysqli_query($con, "INSERT INTO fin_fd_useddetail(fd_id, secrettype, security_no, security_amount, fd_amount, fd_usedamt, remaing_fdamt, created_on, status)
                  VALUES('$doc_no','TL','$hidreffno','$used','$fd_amnt','$used','$remAfter','$create_on','0')");

            } elseif ($ctype == 'BG') {
               $gi = $cr['g'];
               $bg_amnt = (float) ($_POST['amtfd_emd'][$gi] ?? 0);
               $bg_avail = (float) ($_POST['fdremnamt'][$gi] ?? 0);
               $bg_rem = $bg_avail - $used;
               $expiry = $esc($_POST['expirybd_date'][$gi] ?? '');
               $bank_name = $esc($_POST['bank_name'][$gi] ?? '');
               $fd_status = $esc($_POST['status'][$gi] ?? 'Live');
               $bank_ifsc = $esc($old['bank_ifsc'] ?? ($_POST['bank_ifsc'][$gi] ?? ''));
               if ($old) {
                  $attach_file = $esc($old['attach_file']);
               } else {
                  $bgRs = mysqli_query($con, "SELECT bg_attch FROM fin_bgdtls WHERE id='$doc_no' LIMIT 1");
                  $bgSrc = $bgRs ? mysqli_fetch_assoc($bgRs) : [];
                  $attach_file = $esc($bgSrc['bg_attch'] ?? '');
               }
               mysqli_query($con, "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt,
                  rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$hidreffno','$collat_type','$doc_no','$bg_amnt','$bg_avail','$used','$bg_rem','$expiry',
                  '$bank_name','$bank_ifsc','$fd_status','$attach_file','$createdon','$approvaldate','$approvalstatus','$status','$userid')");

            } else { // CSHD / Others
               $oi = $cr['o'];
               $colRemark = $esc($_POST['remark_details'][$oi] ?? '');
               $filename = $old['attach_file'] ?? '';
               if (($_FILES['attach_file']['name'][$oi] ?? '') != '') {
                  $image = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['attach_file']['name'][$oi]));
                  $filename = $hidreffno . date('His') . $oi . '_' . $image;
                  $uploadPath = "fin_loan/uploads/" . $filename;
                  if (!move_uploaded_file($_FILES['attach_file']['tmp_name'][$oi], $uploadPath)) {
                     throw new Exception('File upload failed (uploads folder permission check karo)');
                  }
                  $uploadedFiles[] = $uploadPath;
               }
               if ($filename !== '') {
                  $keptFiles[] = $filename;
               }
               mysqli_query($con, "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$hidreffno','$collat_type','$doc_no','$used','" . $esc($filename) . "','$colRemark','$createdon','$approvaldate','$approvalstatus','$status','$userid')");
            }
         }
      }
      $createdon = date('Y-m-d H:i:s');
      $UpdateMaster = mysqli_query($con, $UpdateLoanMaster);
      $checkEmiDetails = mysqli_query($con, "SELECT id FROM fin_loan_emi_details WHERE flmreffno='$hidreffno' LIMIT 1");
      if (mysqli_num_rows($checkEmiDetails) > 0) {
         $singleUpdEMI = "UPDATE fin_loan_emi_details SET
            tenure='$emitenure', noofemi='$totemi', emi_type='$emitype', emi_startdate='$emistartdate',
            emi_enddate='$emienddate', intrst_rate='$emiinterest', emi_amount='$emiamount', total_interest='$totinterest',
            emi_pay_accnt='$emipayaccnt', emi_paymode='$paymentmode', approvaldate='$approvaldate', approvalstatus='$approvalstatus',
            status='$status', userid='$userid'
            WHERE flmreffno='$hidreffno'";
      } else {
         $singleUpdEMI = "INSERT INTO fin_loan_emi_details(flmreffno, tenure, noofemi, emi_type, emi_startdate, emi_enddate, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode, createdon, approvaldate, approvalstatus, status, userid)
            VALUES('$hidreffno', '$emitenure', '$totemi', '$emitype', '$emistartdate', '$emienddate', '$emiinterest', '$emiamount', '$totinterest', '$emipayaccnt', '$paymentmode', '$createdon', '$approvaldate', '$approvalstatus', '$status', '$userid')";
      }
      $UpdateEMI = mysqli_query($con, $singleUpdEMI);
      // Re-insert installment rows in fin_loan_emi_entry_details (ONE multi-row insert)
      mysqli_query($con, "DELETE FROM fin_loan_emi_entry_details WHERE flmreffno='$hidreffno'");
      $emiValues = [];
      if (is_array($row_emidate) && count($row_emidate) > 0) {
         $total_emi_rows = count($row_emidate);
         for ($i = 0; $i < $total_emi_rows; $i++) {
            $r_date = mysqli_real_escape_string($con, $row_emidate[$i] ?? '');
            $r_princ = mysqli_real_escape_string($con, $row_principle[$i] ?? '0');
            $r_int = mysqli_real_escape_string($con, $row_interest[$i] ?? '0');
            $r_tot = mysqli_real_escape_string($con, $row_total_emi[$i] ?? '');
            if ($r_tot === '' || $r_tot === '0' || $r_tot === '0.00') {
               $r_tot = (float) $r_princ + (float) $r_int;
            }
            $r_tot = mysqli_real_escape_string($con, (string) $r_tot);
            $emiValues[] = "('$hidreffno', '$emitype', '$r_date', '$r_princ', '$r_princ', '$r_int', '$r_int', '$emiinterest', '$r_tot', '$r_int', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         }
      } else if (!empty($totemi) && (int) $totemi > 0) {
         $totCount = (int) $totemi;
         $calcPrinc = ($loanamount > 0) ? round($loanamount / $totCount, 2) : 0;
         $calcInt = ($totinterest > 0) ? round($totinterest / $totCount, 2) : 0;
         $calcTot = ($emiamount > 0) ? round($emiamount / $totCount, 2) : ($calcPrinc + $calcInt);
         for ($i = 0; $i < $totCount; $i++) {
            if ($i == 0) {
               $r_date = $emistartdate;
            } else {
               $mToAdd = ($emitype == 'quaterly' || $emitype == 'quarterly') ? ($i * 3) : $i;
               $r_date = date('Y-m-d', strtotime("+$mToAdd months", strtotime($emistartdate)));
            }
            $emiValues[] = "('$hidreffno', '$emitype', '$r_date', '$calcPrinc', '$calcPrinc', '$calcInt', '$calcInt', '$emiinterest', '$calcTot', '$calcInt', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         }
      }
      if (count($emiValues) > 0) {
         mysqli_query($con, "INSERT INTO fin_loan_emi_entry_details(flmreffno, emi_type, emi_date, principlamount, princple_amnt, interstamount, emi_interest, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode, createdon, userid) VALUES " . implode(',', $emiValues));
      }
      if (!($UpdateMaster && $UpdateEMI)) {
         throw new Exception('Loan update failed');
      }
      if (!mysqli_commit($con)) {
         throw new Exception('Commit failed: ' . mysqli_error($con));
      }
      $txStarted = false;
      mysqli_report(MYSQLI_REPORT_OFF);
      // after commit: delete old attachments that are no longer used (a rollback never loses a file)
      foreach ($oldById as $ro) {
         if (in_array($ro['collateral_type'], ['CSHD', 'Others']) && $ro['attach_file'] !== '' && !in_array($ro['attach_file'], $keptFiles)) {
            @unlink("fin_loan/uploads/" . $ro['attach_file']);
         }
      }
      echo "<script> alert('Record Updated Successfully.') </script>";
      echo "<script> window.location.href='mngloan.php'</script>";
   } catch (Throwable $ex) {
      if ($txStarted) {
         @mysqli_rollback($con);
         $txStarted = false;
      }
      foreach ($uploadedFiles as $uf) {
         if (is_file($uf)) {
            @unlink($uf);
         }
      }
      error_log('Loan update failed: ' . $ex->getMessage());
      mysqli_report(MYSQLI_REPORT_OFF);
      echo "<script>alert(" . json_encode('Record Not Updated. Reason: ' . $ex->getMessage()) . "); history.back();</script>";
   }
   # ===== Transaction End =====
}
if (isset($_GET['id'])) {
   $row_id = (int) $_GET['id'];
   $setsqlmstr = mysqli_query($con, "SELECT id, reffno, orgid, prj_id, subprj_id, loan_category, loan_type, inst_type, bankname, bankifsc, banklocation,
         nbfcname, nbfclocation, loan_accntno, rcvamnt, sancdate, loanamnt, deductionamnt, processfee, insrncamnt, refundamnt, otheramnt, totalamnt
         FROM `fin_loan_master` WHERE `id`='$row_id' LIMIT 1");
   $rowData = mysqli_fetch_object($setsqlmstr);
   if (!$rowData) {
      echo "<script>alert('Loan record not found.'); window.location.href='mngloan.php';</script>";
      exit;
   }
   // Loan category is taken from the saved record (not from the URL)
   $loan_cat = ($rowData->loan_category == 'SECURED') ? 'sec' : 'usec';
   $mastr_reffno = $rowData->reffno;
   $setsqlemi = mysqli_query($con, "SELECT tenure, noofemi, emi_type, emi_startdate, emi_enddate, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode
         FROM `fin_loan_emi_details` WHERE `flmreffno`='$mastr_reffno' LIMIT 1");
   $rowEMIData = ($setsqlemi && mysqli_num_rows($setsqlemi) > 0) ? mysqli_fetch_object($setsqlemi) : (object) ['tenure' => '', 'noofemi' => '', 'emi_type' => '', 'emi_startdate' => '', 'emi_enddate' => '', 'intrst_rate' => '', 'emi_amount' => '', 'total_interest' => '', 'emi_pay_accnt' => '', 'emi_paymode' => ''];
   # Tenure in MONTHS for the edit form. It is derived from the saved No. of EMI, so it is correct for
   # old records (tenure saved in years) and for new records (tenure saved in months).
   $tenureMonths = '';
   $savedNoOfEmi = (int) ($rowEMIData->noofemi ?? 0);
   if ($savedNoOfEmi > 0) {
      $isQuarterlySaved = in_array(strtolower($rowEMIData->emi_type ?? ''), ['quaterly', 'quarterly']);
      $tenureMonths = $isQuarterlySaved ? ($savedNoOfEmi * 3) : $savedNoOfEmi;
   } elseif (($rowEMIData->tenure ?? '') !== '') {
      $tenureMonths = (int) $rowEMIData->tenure;
   }
   $arrEMIRows = array();
   $setsqlentry = mysqli_query($con, "SELECT emi_date, principlamount, princple_amnt, interstamount, emi_interest, emi_amount
         FROM `fin_loan_emi_entry_details` WHERE `flmreffno`='$mastr_reffno' ORDER BY id ASC");
   if ($setsqlentry && mysqli_num_rows($setsqlentry) > 0) {
      while ($entryRo = mysqli_fetch_object($setsqlentry)) {
         $arrEMIRows[] = (object) [
            'emi_date' => $entryRo->emi_date ?? '',
            'principlamount' => $entryRo->principlamount ?: ($entryRo->princple_amnt ?? '0'),
            'interstamount' => $entryRo->interstamount ?: ($entryRo->emi_interest ?? '0'),
            'emi_amount' => $entryRo->emi_amount ?? '0'
         ];
      }
   }

}
?>
<title>Loan : Suryam Group</title>
<style type="text/css">
   .error {
      color: red;
   }

   .req {
      color: red;
      font-weight: bold;
   }

   .field-error {
      color: red;
      font-size: 12px;
      display: block;
      margin-top: 2px;
   }

   .is-invalid-field {
      border: 1px solid red !important;
   }

   .select2-container.is-invalid-field .select2-selection {
      border: 1px solid red !important;
   }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">
               <?php if (isset($_GET['id'])) {
                  echo "Update Loan Details";
               } else {
                  echo "Add Loan Details";
               } ?>
               <span class="float-right list_icon mt-1">
                  <a href="mngloan.php" id="backButton">
                     <i class="fa-duotone fa-square-left fa-xl"></i>
                  </a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="jumbotron p-3">
               <form method="post" id="frmLoanDetails" action="" enctype="multipart/form-data" novalidate>
                  <!--fin_loan/addLoanController.php-->
                  <input type="hidden" name="hidrid" id="hidrid" value="<?php if (isset($_GET['id'])) {
                     echo $row_id;
                  } ?>" readonly />
                  <input type="hidden" name="hidcat" id="hidcat" value="<?php if (isset($_GET['id'])) {
                     echo $loan_cat;
                  } ?>" readonly />
                  <input type="hidden" name="hidrefno" id="hidrefno" value="<?php if (isset($_GET['id'])) {
                     echo $mastr_reffno;
                  } ?>" readonly />
                  <input type="hidden" name="hidsrctype" id="hidsrctype" readonly />
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="text-primary">Basic Info :</h5>
                        <div class="row">
                           <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="Organization">Select Organization <span class="req">*</span></label>
                                 <select name="selorg" id="selorg" class="form-control select2" required>
                                    <option value="">--Select--</option>
                                    <?php
                                    $selOrgId = isset($_GET['id']) ? (int) $rowData->orgid : 0;
                                    $query = "SELECT id, organisation FROM `prj_organisation` WHERE (`status`='1'" . ($selOrgId ? " OR id='$selOrgId'" : "") . ") ORDER BY `organisation` ASC";
                                    $getdata = mysqli_query($con, $query);
                                    if (mysqli_num_rows($getdata) > 0) {
                                       while ($orgData = mysqli_fetch_object($getdata)) {
                                          $selected = ($selOrgId && $orgData->id == $selOrgId) ? 'selected' : '';
                                          echo "<option value='$orgData->id' $selected>$orgData->organisation</option>";
                                       }
                                    } else {
                                       echo "<option value=''>Not Available</option>";
                                    }
                                    ?>
                                 </select>
                              </div>
                           </div>

                           <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="prj">Project Name</label> <span class="req">*</span>
                                 <div class="accunt-wrapper">
                                    <select name="prj" id="prj" class="form-control select2" required>
                                       <?php
                                       if (isset($row_id)) {
                                          $project_data = $objLoan->getProjectRecords($rowData->orgid);
                                          foreach ($project_data as $prj) {
                                             $selected = ($prj['id'] == $rowData->prj_id) ? 'selected' : '';
                                             echo "<option value='{$prj['id']}' $selected>{$prj['name']}</option>";
                                          }
                                       } else {
                                          echo "<option value=''>--Select Project--</option>";
                                       }
                                       ?>
                                    </select>
                                    <small id="prj_error" class="modal_error"></small>
                                 </div>
                              </div>
                           </div>

                           <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="subprj">Sub Project</label> <span class="req">*</span>
                                 <select name="subprj" id="subprj" class="form-control select2" required>
                                    <?php
                                    if (isset($row_id)) {
                                       $subproject_data = $objLoan->getSubprojectRecords($rowData->prj_id);
                                       foreach ($subproject_data as $subprj) {
                                          $selected = ($subprj['id'] == $rowData->subprj_id) ? 'selected' : '';
                                          echo "<option value='{$subprj['id']}' $selected>{$subprj['name']}</option>";
                                       }
                                    } else {
                                       echo "<option value=''>--Select Sub Project--</option>";
                                    }
                                    ?>
                                 </select>
                                 <small id="subprj_error" class="modal_error"></small>
                              </div>
                           </div>

                           <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="loancategory">Loan Category <span class="req">*</span></label>
                                 <select name="selloancat" id="selloancat" class="form-control select2" required>
                                    <option value="">--Select--</option>
                                    <?php
                                    $selCat = isset($_GET['id']) ? $rowData->loan_category : '';
                                    echo "<option value='SECURED'" . ($selCat == 'SECURED' ? ' selected' : '') . ">Secured</option>";
                                    echo "<option value='UNSECURED'" . ($selCat == 'UNSECURED' ? ' selected' : '') . ">Unsecured</option>";
                                    ?>
                                 </select>
                              </div>
                           </div>

                           <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="loantype">Loan Type <span class="req">*</span></label>
                                 <select name="selloantype" id="selloantype" class="form-control select2" required>
                                    <option value="">--Select--</option>
                                    <?php
                                    $selLoanType = isset($_GET['id']) ? $rowData->loan_type : '';
                                    echo "<option value='TL'" . ($selLoanType == 'TL' ? ' selected' : '') . ">Term Loan</option>";
                                    echo "<option value='WC' disabled" . ($selLoanType == 'WC' ? ' selected' : '') . ">Working Capital</option>";
                                    ?>
                                 </select>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <fieldset>
                     <h5 class="text-primary mb-3">
                        Term Loan : <span class="text-warning">[ Basic Information ]</span>
                     </h5>

                     <div class="row">

                        <!-- Institution Type -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="selinst">Institution Type <span class="req">*</span></label>
                              <select name="selinst" id="selinst" class="form-control select2" required>
                                 <option value="">--Select--</option>
                                 <?php
                                 $selInst = isset($_GET['id']) ? strtoupper($rowData->inst_type) : '';
                                 echo "<option value='BANK'" . ($selInst == 'BANK' ? ' selected' : '') . ">Bank</option>";
                                 echo "<option value='NBFC'" . ($selInst == 'NBFC' ? ' selected' : '') . ">NBFC</option>";
                                 ?>
                              </select>
                           </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12" id="bankdiv">
                           <div class="row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="selbank">Bank Name <span class="req">*</span></label>
                                    <select name="selbank" id="selbank" class="form-control select2"
                                       onchange="getSrcName()">
                                       <?php
                                       // One query only - selected bank is marked inside the same list
                                       echo "<option value='NA'>--Select--</option>";
                                       $selBankId = isset($_GET['id']) ? $rowData->bankname : '';
                                       $query = "SELECT id, bankname FROM fin_bankname WHERE status='1' ORDER BY bankname ASC";
                                       $fetchData = mysqli_query($con, $query);
                                       if (mysqli_num_rows($fetchData) > 0) {
                                          while ($bankdata = mysqli_fetch_object($fetchData)) {
                                             $sel = ($selBankId != '' && $selBankId != 'NA' && $bankdata->id == $selBankId) ? 'selected' : '';
                                             echo "<option value='$bankdata->id' $sel>$bankdata->bankname</option>";
                                          }
                                       } else {
                                          echo "<option value=''>Not Available</option>";
                                       }
                                       ?>
                                    </select>
                                 </div>
                              </div>

                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="ifsc">IFSC Code <span class="req">*</span></label>
                                    <input type="text" class="form-control" name="ifsc" id="ifsc"
                                       placeholder="IFSC Code" maxlength="11" autocomplete="off"
                                       value="<?php if (isset($_GET['id']))
                                          echo $rowData->bankifsc; ?>">
                                 </div>
                              </div>

                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="banklocation">Location <span class="req">*</span></label>
                                    <input type="text" class="form-control" name="banklocation" id="banklocation"
                                       placeholder="Branch Location" autocomplete="off"
                                       value="<?php if (isset($_GET['id']))
                                          echo $rowData->banklocation; ?>">
                                 </div>
                              </div>

                           </div>
                        </div>

                        <!-- NBFC Details -->
                        <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12" id="nbfcdiv">
                           <div class="row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="selnbfcname">NBFC Name <span class="req">*</span></label>
                                    <select name="selnbfcname" id="selnbfcname" class="form-control select2"
                                       onchange="getSrcName()">
                                       <?php
                                       echo "<option value='NA'>--Select--</option>";
                                       $selNbfcId = isset($_GET['id']) ? $rowData->nbfcname : '';
                                       $query = "SELECT id, nbfcname FROM fin_nbfc WHERE status='1' ORDER BY nbfcname ASC";
                                       $fetchData = mysqli_query($con, $query);

                                       if (mysqli_num_rows($fetchData) > 0) {
                                          while ($nbfcdata = mysqli_fetch_object($fetchData)) {
                                             $sel = ($selNbfcId != '' && $selNbfcId != 'NA' && $nbfcdata->id == $selNbfcId) ? 'selected' : '';
                                             echo "<option value='$nbfcdata->id' $sel>$nbfcdata->nbfcname</option>";
                                          }
                                       } else {
                                          echo "<option value=''>Not Available</option>";
                                       }
                                       ?>
                                    </select>
                                 </div>
                              </div>

                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="nbfclocation">Location <span class="req">*</span></label>
                                    <input type="text" class="form-control" name="nbfclocation" id="nbfclocation"
                                       placeholder="Location" autocomplete="off"
                                       value="<?php if (isset($_GET['id']))
                                          echo $rowData->nbfclocation; ?>">
                                 </div>
                              </div>

                           </div>
                        </div>

                     </div>
                  </fieldset>
                  <fieldset>
                     <h5 class="text-primary">Loan Details : </h5>
                     <div class="table-responsive">
                        <table class="table table-bordered">
                           <thead>
                              <tr class="bg-primary">
                                 <th class="text-center">Loan A/C No <span class="req">*</span></th>
                                 <th class="text-center">Amount Received <span class="req">*</span></th>
                                 <th class="text-center">Sanctioned Date <span class="req">*</span></th>
                                 <th class="text-center">Loan Amount <span class="req">*</span></th>
                                 <th class="text-center">Deduction</th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td>
                                    <input type="text" class="form-control" name="loanaccno" id="loanaccno"
                                       placeholder="Loan A/C No" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                          echo $rowData->loan_accntno;
                                       } ?>" required />
                                 </td>
                                 <td>
                                    <input type="number" class="form-control" name="receivedamount" id="receivedamount"
                                       placeholder="Received Amount" min="0" pattern="[0-9]*" autocomplete="off"
                                       step=".01" value="<?php if (isset($_GET['id'])) {
                                          echo $rowData->rcvamnt;
                                       } ?>" required />
                                 </td>
                                 <td>
                                    <input type="date" class="form-control" name="sanctiondate" id="sanctiondate"
                                       placeholder="dd-mm-yyyy" autocomplete="off" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                          echo $rowData->sancdate;
                                       } ?>" required />
                                 </td>
                                 <td>
                                    <input type="number" class="form-control" name="loanamount" id="loanamount"
                                       placeholder="Loan Amount" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                          echo $rowData->loanamnt;
                                       } ?>" required />
                                 </td>
                                 <td>
                                    <input type="text" class="form-control" name="deductionamount" id="deductionamount"
                                       placeholder="Deduction Amount" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                          echo $rowData->deductionamnt;
                                       } ?>" readonly />
                                 </td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </fieldset>
                  <fieldset>
                     <legend class="text-primary" style="font-size:14px;">Deductions Details : </legend>
                     <div class="row col-lg-12">
                        <div class="table-responsive">
                           <table class="table table-bordered">
                              <thead>
                                 <tr class="bg-primary">
                                    <th class="text-center">Processing Fee <span class="req">*</span></th>
                                    <th class="text-center">Insurance <span class="req">*</span></th>
                                    <th class="text-center">Refundable <span class="req">*</span></th>
                                    <th class="text-center">Others <span class="req">*</span></th>
                                    <th class="text-center">Total</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>
                                       <input type="number" class="form-control" name="processingfee" id="processingfee"
                                          placeholder="Processing Fee" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                             echo $rowData->processfee;
                                          } ?>" required onkeyup="totDeduction()" />
                                    </td>
                                    <td>
                                       <input type="number" class="form-control" name="insurancefee" id="insurancefee"
                                          placeholder="Insurance Amount" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                             echo $rowData->insrncamnt;
                                          } ?>" required onkeyup="totDeduction()" />
                                    </td>
                                    <td>
                                       <input type="number" class="form-control" name="refundableamount"
                                          id="refundableamount" placeholder="Refundable Amount" min="0"
                                          autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                             echo $rowData->refundamnt;
                                          } ?>" required onkeyup="totDeduction()" />
                                    </td>
                                    <td>
                                       <input type="number" class="form-control" name="otheramount" id="otheramount"
                                          placeholder="Other Amount" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                             echo $rowData->otheramnt;
                                          } ?>" required onkeyup="totDeduction()" />
                                    </td>
                                    <td>
                                       <input type="number" class="form-control" name="totalamount" id="totalamount"
                                          placeholder="Total Amount" min="0" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                             echo $rowData->totalamnt;
                                          } ?>" readonly />
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </fieldset>
                  <fieldset>
                     <h5 class="text-primary fw-bolder">EMI Details : </h5>
                     <div class="table-responsive">
                        <table class="table table-bordered">
                           <tbody>
                              <tr>
                                 <td>Tenure (in months) <span class="req">*</span></td>
                                 <td>
                                    <input type="number" class="form-control" name="emitenure" id="emitenure" min="1"
                                       max="600" step="1" placeholder="No. of months" autocomplete="off"
                                       value="<?php if (isset($_GET['id'])) {
                                          echo $tenureMonths;
                                       } ?>" required />
                                 </td>
                                 <td>EMI Type <span class="req">*</span></td>
                                 <td>
                                    <select name="emitype" id="emitype" class="form-control select2" required>
                                       <?php
                                       $savedEmiType = isset($_GET['id']) ? strtolower($rowEMIData->emi_type ?? '') : '';
                                       if ($savedEmiType == 'quarterly') {
                                          $savedEmiType = 'quaterly';
                                       }
                                       ?>
                                       <option value="">--Select--</option>
                                       <option value='monthly' <?php echo ($savedEmiType == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                                       <option value='quaterly' <?php echo ($savedEmiType == 'quaterly') ? 'selected' : ''; ?>>Quaterly</option>
                                    </select>
                                 </td>
                                 <td>EMI Start Date <span class="req">*</span></td>
                                 <td>
                                    <input type="date" class="form-control" name="emistartdate" id="emistartdate" value="<?php if (isset($_GET['id'])) {
                                       echo $rowEMIData->emi_startdate;
                                    } ?>" required />
                                 </td>
                                 <td>EMI End Date <span class="req">*</span></td>
                                 <td><input type="date" class="form-control" name="emienddate" id="emienddate" value="<?php if (isset($_GET['id'])) {
                                    echo $rowEMIData->emi_enddate;
                                 } ?>" required readonly /></td>
                                 <td>No. of EMI <span class="req">*</span></td>
                                 <td><input type="text" class="form-control" name="totemi" id="totemi" value="<?php if (isset($_GET['id'])) {
                                    echo $rowEMIData->noofemi;
                                 } ?>" readonly required /></td>
                              </tr>
                              <tr>
                                 <td>Rate of Interest <span class="req">*</span></td>
                                 <td>
                                    <input type="number" class="form-control" name="emiinterest" id="emiinterest"
                                       min="1" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                          echo $rowEMIData->intrst_rate;
                                       } ?>" required />
                                 </td>
                                 <td>Total EMI Amount <span class="req">*</span></td>
                                 <td>
                                    <input type="number" class="form-control" name="emiamount" id="emiamount" min="1"
                                       autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                          echo $rowEMIData->emi_amount;
                                       } ?>" readonly required />
                                 </td>
                                 <td>Total Interest <span class="req">*</span></td>
                                 <td>
                                    <input type="number" class="form-control" name="totinterest" id="totinterest"
                                       min="1" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                          echo $rowEMIData->total_interest;
                                       } ?>" readonly required />
                                 </td>
                                 <td>EMI Payment Account <span class="req">*</span></td>
                                 <td>
                                    <select name="emipayaccnt" id="emipayaccnt" class="form-control select2" required>
                                       <option value=''>--Select--</option>
                                       <?php
                                       // One query for the selected account + organisation bank list
                                       $defaultBankOptions = "<option value=''>--Select--</option>";
                                       $targetOrgId = (isset($_GET['id']) && isset($rowData->orgid)) ? $rowData->orgid : '';
                                       $emibankid = isset($_GET['id']) ? ($rowEMIData->emi_pay_accnt ?? '') : '';
                                       if (!empty($targetOrgId) || !empty($emibankid)) {
                                          $sqlqry = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE orgname='$targetOrgId' OR id='$emibankid'";
                                          $rslt = mysqli_query($con, $sqlqry);
                                          if ($rslt && mysqli_num_rows($rslt) > 0) {
                                             while ($bnkdatas = mysqli_fetch_object($rslt)) {
                                                $sel = (!empty($emibankid) && $bnkdatas->id == $emibankid) ? 'selected' : '';
                                                echo "<option value='{$bnkdatas->id}' $sel>{$bnkdatas->bnkname} - {$bnkdatas->branch} ({$bnkdatas->accnum})</option>";
                                                $defaultBankOptions .= "<option value='{$bnkdatas->id}'>{$bnkdatas->bnkname} - {$bnkdatas->branch} ({$bnkdatas->accnum})</option>";
                                             }
                                          }
                                       }
                                       ?>
                                    </select>
                                 </td>
                                 <td>Payment Mode <span class="req">*</span></td>
                                 <td>
                                    <select name="paymentmode" id="paymentmode" class="form-control select2" required>
                                       <?php
                                       $savedPayMode = isset($_GET['id']) ? ($rowEMIData->emi_paymode ?? '') : '';
                                       ?>
                                       <option value="">--Select--</option>
                                       <option value='AutoPay' <?php echo ($savedPayMode == 'AutoPay') ? 'selected' : ''; ?>>Auto Payment</option>
                                       <option value='ManualPay' <?php echo ($savedPayMode == 'ManualPay') ? 'selected' : ''; ?>>Manual Payment</option>
                                       <?php if ($savedPayMode != '' && $savedPayMode != 'AutoPay' && $savedPayMode != 'ManualPay') {
                                          echo "<option value='" . htmlspecialchars($savedPayMode) . "' selected>" . htmlspecialchars($savedPayMode) . "</option>";
                                       } ?>
                                    </select>
                                 </td>
                              </tr>
                              <tr id="emi_column_tr">
                                 <!-- emi column -->
                                 <td colspan="10" style="padding: 12px; background-color: #fbfbfb;">
                                    <div id="emi_details_wrapper" style="display:none;">
                                       <div class="row" style="margin-bottom: 10px;">
                                          <div class="col-sm-6">
                                             <h5 class="text-primary"
                                                style="font-weight: bold; margin: 0; padding-top: 5px;">
                                                <i class="fa fa-list"></i> EMI Schedule / Installment Details
                                             </h5>
                                          </div>
                                          <div class="col-sm-6 text-right">
                                             <button type="button" class="btn btn-sm btn-info" id="btn_copy_first_row"
                                                title="Copy 1st row values to all remaining rows">
                                                <i class="fa fa-copy"></i> Copy Row 1 to All Rows
                                             </button>
                                          </div>
                                       </div>
                                       <div class="table-responsive">
                                          <table class="table table-bordered table-striped" id="table_emi_rows"
                                             style="background-color: #fff; margin-bottom: 0;">
                                             <thead style="background-color: #2e6da4; color: #fff;">
                                                <tr>
                                                   <th class="text-center" style="width: 50px;">#</th>
                                                   <th style="width: 160px;">EMI Date <span class="req">*</span>
                                                   </th>
                                                   <th style="width: 160px;">Principle Amount <span class="req">*</span>
                                                   </th>
                                                   <th style="width: 160px;">EMI Interest Amount <span
                                                         class="req">*</span></th>
                                                   <th style="width: 160px;">Total EMI <span
                                                         class="req">*</span><br><span class="text-dark">Principle
                                                         amount + EMI Interest amount</span>
                                                   </th>
                                                </tr>
                                             </thead>
                                             <tbody id="emi_rows_body">
                                                <!-- Dynamically generated rows based on totemi -->
                                             </tbody>
                                             <tfoot>
                                                <tr style="background-color: #f5f5f5; font-weight: bold;">
                                                   <td colspan="2" class="text-right" style="vertical-align: middle;">
                                                      Total:</td>
                                                   <td>
                                                      <input type="number" step="0.01" class="form-control"
                                                         name="grand_principle" id="grand_principle"
                                                         placeholder="Total Principle" readonly />
                                                   </td>
                                                   <td>
                                                      <input type="number" step="0.01" class="form-control"
                                                         name="grand_interest" id="grand_interest"
                                                         placeholder="Total Interest" readonly />
                                                   </td>
                                                   <td>
                                                      <input type="number" step="0.01" class="form-control"
                                                         name="grand_total_emi" id="grand_total_emi"
                                                         placeholder="Total EMI" readonly />
                                                   </td>
                                                </tr>
                                             </tfoot>
                                          </table>
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </fieldset>

                  <!-- ================= Collateral Details ================= -->
                  <fieldset id="collateralDiv">
                     <legend class="text-primary" style="font-size:14px;">Collateral Details : </legend>
                     <div id="collateralRows">
                        <?php
                        $existingTotal = 0;
                        $rowNo = 0;
                        $typeLabels = ['FD' => 'FD', 'BG' => 'BG', 'CSHD' => 'Cash Deposit', 'Others' => 'Others'];
                        if (isset($_GET['id'])) {
                           # Saved collateral rows (shown first, editable). The first row carries the + button.
                           $getresult = mysqli_query($con, "SELECT * FROM fin_loan_collateral_details WHERE flmreffno='$mastr_reffno' ORDER BY id ASC");
                           while ($getbgapv = mysqli_fetch_array($getresult)) {
                              $ctype = $getbgapv['collateral_type'];
                              $docIdEsc = mysqli_real_escape_string($con, $getbgapv['doc_no']);
                              $rowKey = 100000 + (int) $getbgapv['id'];
                              $isFdBg = ($ctype == 'FD' || $ctype == 'BG');
                              if ($isFdBg) {
                                 if ($ctype == 'FD') {
                                    $srcRs = mysqli_query($con, "SELECT fd_no, fd_amt, fdusd_amt, fdexpr_date, fd_banknm, bank_ifsc, fd_attch FROM `fin_fddtls` WHERE `id`='$docIdEsc' LIMIT 1");
                                    $src = ($srcRs && mysqli_num_rows($srcRs) > 0) ? mysqli_fetch_assoc($srcRs) : [];
                                    $dispDoc = $src['fd_no'] ?? $getbgapv['doc_no'];
                                    $amountVal = isset($src['fd_amt']) ? (float) $src['fd_amt'] : (float) $getbgapv['fd_amnt'];
                                    # Used Amount = used by other loans, Actual Remaining = available for this loan (includes its own use)
                                    $usedOthers = isset($src['fdusd_amt']) ? max((float) $src['fdusd_amt'] - (float) $getbgapv['fd_used_amnt'], 0) : 0;
                                    $availVal = isset($src['fd_amt']) ? ($amountVal - $usedOthers) : (float) $getbgapv['avail_fd_namt'];
                                    $expiryVal = $src['fdexpr_date'] ?? $getbgapv['expiry_date'];
                                    $bankVal = $src['fd_banknm'] ?? $getbgapv['bank_name'];
                                    $ifscVal = $src['bank_ifsc'] ?? $getbgapv['bank_ifsc'];
                                    $attVal = $src['fd_attch'] ?? $getbgapv['attach_file'];
                                 } else {
                                    $srcRs = mysqli_query($con, "SELECT bgdoc_no, bg_attch FROM `fin_bgdtls` WHERE `id`='$docIdEsc' LIMIT 1");
                                    $src = ($srcRs && mysqli_num_rows($srcRs) > 0) ? mysqli_fetch_assoc($srcRs) : [];
                                    $dispDoc = $src['bgdoc_no'] ?? $getbgapv['doc_no'];
                                    $amountVal = $getbgapv['fd_amnt'];
                                    $usedOthers = 0;
                                    $availVal = $getbgapv['avail_fd_namt'];
                                    $expiryVal = $getbgapv['expiry_date'];
                                    $bankVal = $getbgapv['bank_name'];
                                    $ifscVal = $getbgapv['bank_ifsc'];
                                    $attVal = $getbgapv['attach_file'] ?: ($src['bg_attch'] ?? '');
                                 }
                                 $remAfterVal = (float) $availVal - (float) $getbgapv['fd_used_amnt'];
                                 $existingTotal += (float) $getbgapv['fd_used_amnt'];
                              } else {
                                 $existingTotal += (float) $getbgapv['othr_amt'];
                              }
                              ?>
                              <div class="col-row row" data-rowkey="<?php echo $rowKey; ?>">
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label>Collateral Type <span class="req">*</span></label>
                                       <select name="secrytpe[]" class="form-control secrytpe">
                                          <option value="">---Select---</option>
                                          <?php foreach ($typeLabels as $tv => $tl) {
                                             echo "<option value='$tv'" . ($tv == $ctype ? ' selected' : '') . ">$tl</option>";
                                          } ?>
                                       </select>
                                       <input type="hidden" name="savedid[]" value="<?php echo (int) $getbgapv['id']; ?>">
                                    </div>
                                 </div>
                                 <div class="col-lg-1">
                                    <div class="form-group">
                                       <label>&nbsp;</label><br>
                                       <?php if ($rowNo == 0) { ?>
                                          <a href="javascript:void(0)" class="btn btn-primary add_row">+</a>
                                       <?php } else { ?>
                                          <button type="button" class="btn btn-danger remove_row">X</button>
                                       <?php } ?>
                                    </div>
                                 </div>
                                 <div class="col-lg-12 col-details" id="getdetails<?php echo $rowKey; ?>">
                                    <div class="table-responsive" style="clear:both;">
                                       <?php if ($isFdBg) { ?>
                                          <table width="100%" class="table table-bordered" border="1">
                                             <tr>
                                                <th>Doc No <span class="req">*</span></th>
                                                <th>Amount</th>
                                                <th>Used Amount <span class="req">*</span></th>
                                                <th>Actual Remaining Amt</th>
                                                <th>Use Amount</th>
                                                <th>Remaining Amt</th>
                                                <th>Expiry Date</th>
                                                <th>Bank Name</th>
                                                <th>Bank Ifsc</th>
                                                <th>Status</th>
                                                <th>Attach <span class="req">*</span></th>
                                             </tr>
                                             <tr id="loadalldeatils<?php echo $rowKey; ?>">
                                                <td>
                                                   <select name="doc_no[]" class="form-control saved-docno"
                                                      data-type="<?php echo htmlspecialchars($ctype); ?>"
                                                      data-saved="<?php echo htmlspecialchars($getbgapv['doc_no']); ?>"
                                                      onchange="docnochange(this.value,'<?php echo htmlspecialchars($ctype); ?>','<?php echo $rowKey; ?>',$('#selorg').val());">
                                                      <option value="<?php echo htmlspecialchars($getbgapv['doc_no']); ?>"
                                                         selected><?php echo htmlspecialchars($dispDoc); ?></option>
                                                   </select>
                                                </td>
                                                <td><input type="text" readonly name="amtfd_emd[]"
                                                      class="form-control detailsamt" placeholder="Amount"
                                                      value="<?php echo $amountVal; ?>"></td>
                                                <td><input type="text" readonly name="amtfd_used[]" class="form-control"
                                                      placeholder="Used Amount" value="<?php echo $usedOthers; ?>"></td>
                                                <td><input type="text" readonly name="fdremnamt[]" class="form-control"
                                                      placeholder="Actual Remaining" value="<?php echo $availVal; ?>"></td>
                                                <td><input type="text" name="fdamt_usdg[]" class="form-control tolval"
                                                      placeholder="Amount" value="<?php echo $getbgapv['fd_used_amnt']; ?>"
                                                      onkeyup="checkRowUsed(this);"></td>
                                                <td><input type="text" readonly name="ramtfd_emd[]" class="form-control"
                                                      placeholder="Remaining" value="<?php echo $remAfterVal; ?>"></td>
                                                <td><input type="text" name="expirybd_date[]" class="form-control"
                                                      placeholder="Expiry Date" readonly
                                                      value="<?php echo htmlspecialchars($expiryVal); ?>"></td>
                                                <td><input type="text" name="bank_name[]" class="form-control"
                                                      placeholder="Bank Name" readonly
                                                      value="<?php echo htmlspecialchars($bankVal); ?>"></td>
                                                <td><input type="text" name="bank_ifsc[]" class="form-control"
                                                      placeholder="Bank IFSC" readonly
                                                      value="<?php echo htmlspecialchars($ifscVal); ?>"></td>
                                                <td><input type="text" name="status[]" class="form-control" placeholder="Status"
                                                      readonly value="Live"></td>
                                                <td><input type="text" class="form-control" placeholder="Attach File" readonly
                                                      value="<?php echo htmlspecialchars($attVal); ?>"></td>
                                             </tr>
                                          </table>
                                       <?php } else { ?>
                                          <table width="100%" class="table table-bordered" border="1">
                                             <tr>
                                                <th width="25%">Doc No <span class="req">*</span></th>
                                                <th width="22%">Amount <span class="req">*</span></th>
                                                <th width="22%">Remarks</th>
                                                <th width="31%">Attach (JPG, PNG, PDF - max 2 MB)</th>
                                             </tr>
                                             <tr id="loadalldeatils<?php echo $rowKey; ?>">
                                                <td><input type="text" name="doc_no[]" class="form-control detailsamt"
                                                      value="<?php echo htmlspecialchars($getbgapv['doc_no']); ?>" <?php echo ($ctype == 'Others') ? 'readonly' : ''; ?>></td>
                                                <td><input type="text" name="fdamt_usdg[]" class="form-control tolval"
                                                      value="<?php echo $getbgapv['othr_amt']; ?>"></td>
                                                <td><input type="text" name="remark_details[]" class="form-control detailsamt"
                                                      value="<?php echo htmlspecialchars($getbgapv['remark_details']); ?>"></td>
                                                <td>
                                                   <input type="file" name="attach_file[]" class="form-control" data-existing="1"
                                                      accept=".jpg,.jpeg,.png,.pdf" autocomplete="off">
                                                   <?php if (!empty($getbgapv['attach_file'])) { ?>
                                                      <small>Current file: <a
                                                            href="fin_loan/uploads/<?php echo htmlspecialchars($getbgapv['attach_file']); ?>"
                                                            target="_blank"><?php echo htmlspecialchars($getbgapv['attach_file']); ?></a>
                                                         (choose a new file only if you want to replace it)</small>
                                                   <?php } ?>
                                                </td>
                                             </tr>
                                          </table>
                                       <?php } ?>
                                    </div>
                                 </div>
                              </div>
                              <?php
                              $rowNo++;
                           }
                        }
                        if ($rowNo == 0) { // add mode (or a saved loan with no collateral): one blank row with the + button
                           ?>
                           <div class="col-row row" data-rowkey="1">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label>Collateral Type <span class="req">*</span></label>
                                    <select name="secrytpe[]" class="form-control secrytpe">
                                       <option value="">---Select---</option>
                                       <option value="FD">FD</option>
                                       <option value="BG">BG</option>
                                       <option value="CSHD">Cash Deposit</option>
                                       <option value="Others">Others</option>
                                    </select>
                                    <input type="hidden" name="savedid[]" value="0">
                                 </div>
                              </div>
                              <div class="col-lg-1">
                                 <div class="form-group">
                                    <label>&nbsp;</label><br>
                                    <a href="javascript:void(0)" class="btn btn-primary add_row">+</a>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-details" id="getdetails1"></div>
                           </div>
                           <?php
                        }
                        ?>
                     </div>
                     <div class="row col-lg-12">
                        <div class="col-lg-3" style="float: right;">
                           <div class="form-group">
                              <label for="totl_amnt">Total Amount</label>
                              <input type="text" name="totl_amnt" id="totl_amnt"
                                 value="<?php echo $existingTotal ? number_format($existingTotal, 2, '.', '') : ''; ?>"
                                 class="form-control totl_amnt" placeholder="Total Amount" readonly>
                              <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="totlamntmsg"></strong>
                              </div>
                           </div>
                        </div>
                     </div>
                  </fieldset>
                  <div class="row col-lg-12 text-center">
                     <?php
                     if (isset($_GET['id'])) {
                        ?>
                        <button type='submit' class='btn btn-success btn-md' name='updatebtn' id='updatebtn'> Update
                        </button>
                        <?php
                     } else {
                        ?>
                        <button type='submit' class='btn btn-success btn-md' name='savebtn' id='savebtn'> Save </button>
                        <?php
                     } ?>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </section>
</div>
<?php require_once('../../new_footer.php'); ?>

<script language="javascript">
   var existingEmiRows = <?php echo (isset($arrEMIRows) && !empty($arrEMIRows)) ? json_encode($arrEMIRows) : '[]'; ?>;
   var currentBankOptions = <?php echo json_encode($defaultBankOptions ?? '<option value="">--Select--</option>'); ?>;
   function updateGrandTotals() {
      var grandPrinciple = 0;
      var grandInterest = 0;
      var grandTotalEmi = 0;
      $('.row_principle').each(function () {
         var val = parseFloat($(this).val());
         if (!isNaN(val)) grandPrinciple += val;
      });
      $('.row_interest').each(function () {
         var val = parseFloat($(this).val());
         if (!isNaN(val)) grandInterest += val;
      });
      $('.row_total_emi').each(function () {
         var val = parseFloat($(this).val());
         if (!isNaN(val)) grandTotalEmi += val;
      });
      $('#grand_principle').val(grandPrinciple.toFixed(2));
      $('#grand_interest').val(grandInterest.toFixed(2));
      $('#grand_total_emi').val(grandTotalEmi.toFixed(2));
      // Auto fillup Total Interest and Total EMI Amount
      $('#totinterest').val(grandInterest.toFixed(2));
      $('#emiamount').val(grandTotalEmi.toFixed(2));
   }
   // EMI End Date = date of the LAST EMI = Start Date + (Total EMI - 1) x Frequency
   //   Monthly   : (Total EMI - 1) x 1 month   e.g. 17-11-2026, 12 months -> 17-10-2027
   //   Quarterly : (Total EMI - 1) x 3 months
   // (the day is clamped when the target month is shorter, e.g. 31-Jan + 1 month = 28/29-Feb)
   function calculateTenureEndDate(startDateStr, tenureMonths, emiType) {
      var months = parseInt(tenureMonths, 10);
      if (!startDateStr || isNaN(months) || months < 1) return '';
      var totalEmi = calcNoOfEmi(months, emiType);
      if (totalEmi < 1) return '';
      return calculateDefaultEmiDate(startDateStr, totalEmi - 1, emiType);
   }
   // No. of EMI rows: Monthly = one row per month entered, Quarterly = one row per 3 months
   function calcNoOfEmi(months, emitype) {
      if (!months || months < 1) return 0;
      if (emitype == 'quaterly' || emitype == 'quarterly') return Math.floor(months / 3);
      return months;
   }
   // Quarterly EMI: 1 EMI = 3 months, so the tenure has to be a multiple of 3 (shows a small red hint under the field)
   function tenureQuarterHint() {
      var $t = $('#emitenure');
      $t.nextAll('.tenure-hint').remove();
      var months = parseInt($t.val(), 10) || 0;
      var type = $('#emitype').val();
      if ((type == 'quaterly' || type == 'quarterly') && months > 0 && months % 3 !== 0) {
         var low = Math.floor(months / 3) * 3;
         var msg = 'For Quarterly EMI the tenure must be a multiple of 3 months' + (low >= 3 ? ' (' + low + ' or ' + (low + 3) + ')' : ' (3, 6, 9 ...)') + '.';
         $t.after('<small class="tenure-hint" style="color:red;font-size:12px;display:block;margin-top:2px;">' + msg + '</small>');
      }
   }
   // Put every EMI row date back on the schedule: Monthly = +1 month per EMI, Quarterly = +3 months per EMI
   function resetEmiRowDates() {
      var sDate = $('#emistartdate').val();
      var eType = $('#emitype').val();
      $('.row_emidate').each(function (idx) {
         $(this).val(calculateDefaultEmiDate(sDate, idx, eType));
      });
   }
   function syncEmiDatesAndValidation(forceOverwrite) {
      var sDate = $('#emistartdate').val();
      var tenure = parseInt($('#emitenure').val(), 10);
      if (sDate) {
         $('#emienddate').attr('min', sDate);
         if (!isNaN(tenure) && tenure > 0) {
            var maxEndDate = calculateTenureEndDate(sDate, tenure, $('#emitype').val());
            $('#emienddate').attr('max', maxEndDate);
            if (forceOverwrite || !$('#emienddate').val()) {
               $('#emienddate').val(maxEndDate);
            } else if ($('#emienddate').val() > maxEndDate) {
               $('#emienddate').val(maxEndDate);
            }
         }
      }
   }
   function calculateDefaultEmiDate(startDateStr, index, emiType) {
      if (!startDateStr) return '';
      var parts = startDateStr.split('-');
      if (parts.length !== 3) return '';
      var year = parseInt(parts[0], 10);
      var month = parseInt(parts[1], 10) - 1;
      var origDay = parseInt(parts[2], 10);
      var monthsToAdd = (emiType === 'quaterly' || emiType === 'quarterly') ? (index * 3) : index;
      var totalMonths = month + monthsToAdd;
      var targetYear = year + Math.floor(totalMonths / 12);
      var targetMonth = totalMonths % 12;
      if (targetMonth < 0) {
         targetMonth += 12;
         targetYear -= 1;
      }
      var daysInMonth = new Date(targetYear, targetMonth + 1, 0).getDate();
      var targetDay = Math.min(origDay, daysInMonth);
      var mStr = ('0' + (targetMonth + 1)).slice(-2);
      var dStr = ('0' + targetDay).slice(-2);
      return targetYear + '-' + mStr + '-' + dStr;
   }
   function generateEMIRows() {
      var count = parseInt($('#totemi').val()) || 0;
      var $tbody = $('#emi_rows_body');
      var $wrapper = $('#emi_details_wrapper');
      if (count <= 0) {
         $tbody.empty();
         $wrapper.hide();
         updateGrandTotals();
         return;
      }
      $wrapper.show();
      var currentValues = [];
      $tbody.find('tr').each(function () {
         currentValues.push({
            date: $(this).find('.row_emidate').val(),
            principle: $(this).find('.row_principle').val(),
            interest: $(this).find('.row_interest').val(),
            total_emi: $(this).find('.row_total_emi').val()
         });
      });
      var startDateVal = $('#emistartdate').val();
      var emiTypeVal = $('#emitype').val();
      var html = '';
      for (var i = 1; i <= count; i++) {
         var idx = i - 1;
         var saved = (typeof existingEmiRows !== 'undefined' && existingEmiRows[idx]) ? existingEmiRows[idx] : null;
         var prev = currentValues[idx] || null;
         var defaultDate = calculateDefaultEmiDate(startDateVal, idx, emiTypeVal);
         var dateVal = (prev && prev.date) ? prev.date : ((saved && saved.emi_date) ? saved.emi_date : defaultDate);
         var princVal = (prev && prev.principle !== undefined) ? prev.principle : ((saved && (saved.principlamount || saved.princple_amnt)) ? (saved.principlamount || saved.princple_amnt) : '');
         var intVal = (prev && prev.interest !== undefined) ? prev.interest : ((saved && (saved.interstamount || saved.emi_interest)) ? (saved.interstamount || saved.emi_interest) : '');
         var totVal = (prev && prev.total_emi !== undefined) ? prev.total_emi : ((saved && saved.emi_amount) ? saved.emi_amount : '');
         if ((totVal === '' || totVal === null) && princVal !== '' && intVal !== '') {
            totVal = (parseFloat(princVal || 0) + parseFloat(intVal || 0)).toFixed(2);
         }
         html += '<tr>';
         html += '<td class="text-center" style="vertical-align: middle; font-weight: bold;">' + i + '</td>';
         html += '<td><input type="date" name="row_emidate[]" class="form-control row_emidate" value="' + (dateVal || '') + '" required /></td>';
         html += '<td><input type="number" step="0.01" min="0" name="row_principle[]" class="form-control row_principle" value="' + (princVal || '') + '" placeholder="Principle Amount" required /></td>';
         html += '<td><input type="number" step="0.01" min="0" name="row_interest[]" class="form-control row_interest" value="' + (intVal || '') + '" placeholder="EMI Interest Amount" required /></td>';
         html += '<td><input type="number" step="0.01" min="0" name="row_total_emi[]" class="form-control row_total_emi" value="' + (totVal || '') + '" placeholder="Total EMI" readonly required /></td>';
         html += '</tr>';
      }
      $tbody.html(html);
      updateGrandTotals();
   }
   $(document).on('input keyup change', '.row_principle, .row_interest', function () {
      var $row = $(this).closest('tr');
      var p = parseFloat($row.find('.row_principle').val()) || 0;
      var intAmnt = parseFloat($row.find('.row_interest').val()) || 0;
      var tot = p + intAmnt;
      $row.find('.row_total_emi').val(tot.toFixed(2));
      updateGrandTotals();
   });
   $(document).on('click', '#btn_copy_first_row', function (e) {
      e.preventDefault();
      var $firstRow = $('#emi_rows_body tr:first');
      if ($firstRow.length === 0) return;
      var princ = $firstRow.find('.row_principle').val();
      var intrst = $firstRow.find('.row_interest').val();
      var tot = $firstRow.find('.row_total_emi').val();
      $('#emi_rows_body tr:gt(0)').each(function () {
         if (princ !== '') $(this).find('.row_principle').val(princ);
         if (intrst !== '') $(this).find('.row_interest').val(intrst);
         if (tot !== '') $(this).find('.row_total_emi').val(tot);
      });
      updateGrandTotals();
   });
   $(document).ready(function () {
      var hidrid = $('#hidrid').val();   // declared here so the checks below do not depend on the browser's window.hidrid global
      syncEmiDatesAndValidation(true);
      if ($('#totemi').val() && parseInt($('#totemi').val()) > 0) {
         generateEMIRows();
      }
      var initOrgId = $("#selorg").val();
      if (initOrgId != '') {
         $.ajax({
            url: "fin_loan/ajaxorgbankdetails.php",
            data: {
               id: initOrgId
            },
            type: 'POST',
            success: function (resp) {
               currentBankOptions = resp;
               $('.emipayaccnt').each(function () {
                  var prevVal = $(this).val() || $(this).attr('data-selected-val');
                  $(this).html(resp);
                  if (prevVal) {
                     $(this).val(prevVal);
                  }
               });
            }
         });
      }

      $(document).ready(function () {
         $('#bankdiv, #nbfcdiv, #collateralDiv').hide();
         $('#selinst').on('change', function () {
            var insttype = $(this).val();
            if (insttype == 'BANK') {
               $('#bankdiv').show();
               $('#nbfcdiv').hide();
               $('#selnbfcname').prop('selectedIndex', 0).trigger('change');
               $('#nbfclocation').val('');
            } else if (insttype == 'NBFC') {
               $('#bankdiv').hide();
               $('#nbfcdiv').show();
               $('#selbank').prop('selectedIndex', 0).trigger('change');
               $('#ifsc').val('');
               $('#banklocation').val('');
            } else {
               $('#bankdiv, #nbfcdiv').hide();
            }
         });

         // Edit Mode - Show Existing Details
         var hidrid = $('#hidrid').val();
         var hidcat = $('#hidcat').val();
         var insttype = $('#selinst').val();
         if (hidrid != '') {
            if (insttype == 'BANK') {
               $('#bankdiv').show();
               $('#nbfcdiv').hide();
            } else if (insttype == 'NBFC') {
               $('#bankdiv').hide();
               $('#nbfcdiv').show();
            }
            // Edit Mode - this block runs after the hide() above, so the Collateral section must be shown here for a SECURED loan
            if ($('#selloancat').val() == 'SECURED') {
               $('#collateralDiv').show();
            }
         }

      });


      $('#selloancat').on('change', function () {
         var loancat = $('#selloancat').val();
         if (loancat != '') {
            if (loancat == 'SECURED') {
               $('#collateralDiv').show();
            }
            if (loancat == 'UNSECURED') {
               $('#collateralDiv').hide();
            }
         }
      });
      if (hidrid != '') {
         var loancat = $('#selloancat').val();
         if (loancat != '') {
            if (loancat == 'SECURED') {
               $('#collateralDiv').show();
            }
            if (loancat == 'UNSECURED') {
               $('#collateralDiv').hide();
            }
         }
      }
      // Tenure (MONTHS) changed -> No. of EMI, EMI End Date and the EMI rows are recalculated
      $('#emitenure').on("blur change", function () {
         var months = parseInt($('#emitenure').val(), 10) || 0;
         if (months > 600) {
            alert('Tenure cannot be more than 600 months.');
            months = 600;
            $('#emitenure').val(600);
         }
         $('#totemi').val(calcNoOfEmi(months, $('#emitype').val()));
         syncEmiDatesAndValidation(true);
         generateEMIRows();
         tenureQuarterHint();
      });
      // Frequency changed (Monthly <-> Quarterly): Total EMI, End Date AND every EMI date change
      $('#emitype').on('change', function () {
         var months = parseInt($('#emitenure').val(), 10) || 0;
         $('#totemi').val(calcNoOfEmi(months, $('#emitype').val()));
         syncEmiDatesAndValidation(true);
         generateEMIRows();
         resetEmiRowDates();   // the old rows still held the dates of the previous frequency
         tenureQuarterHint();
      });
      $('#totemi').on('change keyup input', function () {
         generateEMIRows();
      });
      $('#emistartdate').on('change', function () {
         var sDate = $(this).val();
         var eType = $('#emitype').val();
         syncEmiDatesAndValidation(true);
         resetEmiRowDates();
      });
      $('#emienddate').on('change blur', function () {
         var eDate = $(this).val();
         var sDate = $('#emistartdate').val();
         var tenure = parseInt($('#emitenure').val(), 10);
         if (!eDate) return;
         if (sDate && eDate < sDate) {
            alert("EMI End Date cannot be before EMI Start Date (" + sDate + ").");
            var validDate = (tenure > 0) ? calculateTenureEndDate(sDate, tenure, $('#emitype').val()) : sDate;
            $(this).val(validDate);
            return;
         }
         if (sDate && !isNaN(tenure) && tenure > 0) {
            var maxEndDate = calculateTenureEndDate(sDate, tenure, $('#emitype').val());
            if (eDate > maxEndDate) {
               alert("EMI End Date cannot be after the last EMI date (" + maxEndDate + ").");
               $(this).val(maxEndDate);
            }
         }
      });
      $('#frmLoanDetails').on('submit', function (e) {
         // prevent double submit
         if (window.loanSubmitting) {
            e.preventDefault();
            return false;
         }
         var sDate = $('#emistartdate').val();
         var eDate = $('#emienddate').val();
         var tenure = parseInt($('#emitenure').val(), 10);
         if (sDate && eDate) {
            if (eDate < sDate) {
               alert("EMI End Date cannot be before EMI Start Date (" + sDate + ").");
               e.preventDefault();
               $('#emienddate').focus();
               return false;
            }
            if (!isNaN(tenure) && tenure > 0) {
               var maxEndDate = calculateTenureEndDate(sDate, tenure, $('#emitype').val());
               if (eDate > maxEndDate) {
                  alert("EMI End Date cannot be after the last EMI date (" + maxEndDate + ").");
                  e.preventDefault();
                  $('#emienddate').focus();
                  return false;
               }
            }
         }

         // ===== Required field validation =====
         $('.field-error').remove();
         $('.is-invalid-field').removeClass('is-invalid-field');
         var errs = [];
         var inst = $('#selinst').val();
         var rules = [
            ['#selorg', 'Please select Organization.', 's'],
            ['#prj', 'Please select Project.', 's'],
            ['#subprj', 'Please select Sub Project.', 's'],
            ['#selloancat', 'Please select Loan Category.', 's'],
            ['#selloantype', 'Please select Loan Type.', 's'],
            ['#selinst', 'Please select Institution Type.', 's']
         ];
         if (inst == 'BANK') {
            rules.push(['#selbank', 'Please select Bank Name.', 's']);
            rules.push(['#ifsc', 'IFSC Code is required.', 't']);
            rules.push(['#banklocation', 'Location is required.', 't']);
         } else if (inst == 'NBFC') {
            rules.push(['#selnbfcname', 'Please select NBFC Name.', 's']);
            rules.push(['#nbfclocation', 'Location is required.', 't']);
         }
         rules.push(['#loanaccno', 'Loan A/C No is required.', 't']);
         rules.push(['#receivedamount', 'Amount Received is required.', 'n']);
         rules.push(['#sanctiondate', 'Sanctioned Date is required.', 't']);
         rules.push(['#loanamount', 'Loan Amount must be greater than 0.', 'p']);
         rules.push(['#processingfee', 'Processing Fee is required.', 'n']);
         rules.push(['#insurancefee', 'Insurance is required.', 'n']);
         rules.push(['#refundableamount', 'Refundable is required.', 'n']);
         rules.push(['#otheramount', 'Others amount is required.', 'n']);
         rules.push(['#emitenure', 'Tenure is required (minimum 1 month).', 'p']);
         rules.push(['#emitype', 'Please select EMI Type.', 's']);
         rules.push(['#emistartdate', 'EMI Start Date is required.', 't']);
         rules.push(['#emienddate', 'EMI End Date is required.', 't']);
         rules.push(['#totemi', 'No. of EMI is required.', 'p']);
         rules.push(['#emiinterest', 'Rate of Interest must be greater than 0.', 'p']);
         rules.push(['#emiamount', 'Total EMI Amount is required.', 'n']);
         rules.push(['#totinterest', 'Total Interest is required.', 'n']);
         rules.push(['#emipayaccnt', 'Please select EMI Payment Account.', 's']);
         rules.push(['#paymentmode', 'Please select Payment Mode.', 's']);
         $.each(rules, function (i, r) {
            var $el = $(r[0]);
            var v = ($el.val() || '').toString().trim();
            var bad = false;
            if (r[2] == 's') bad = (v === '' || v == 'NA');
            else if (r[2] == 't') bad = (v === '');
            else if (r[2] == 'n') bad = (v === '' || isNaN(v) || Number(v) < 0);
            else if (r[2] == 'p') bad = (v === '' || isNaN(v) || Number(v) <= 0);
            if (bad) errs.push([$el, r[1]]);
         });
         // Tenure (months): whole number, max 600, multiple of 3 for Quarterly EMI
         var tenureTxt = ($('#emitenure').val() || '').toString().trim();
         if (tenureTxt !== '' && !isNaN(tenureTxt) && Number(tenureTxt) > 0) {
            if (!/^\d+$/.test(tenureTxt)) {
               errs.push([$('#emitenure'), 'Tenure must be a whole number of months.']);
            } else if (parseInt(tenureTxt, 10) > 600) {
               errs.push([$('#emitenure'), 'Tenure cannot be more than 600 months.']);
            } else if (($('#emitype').val() == 'quaterly' || $('#emitype').val() == 'quarterly') && parseInt(tenureTxt, 10) % 3 !== 0) {
               errs.push([$('#emitenure'), 'For Quarterly EMI the tenure must be a multiple of 3 months.']);
            }
         }
         // IFSC format
         if (inst == 'BANK') {
            $('#ifsc').val(($('#ifsc').val() || '').toUpperCase().trim());
            if ($('#ifsc').val() !== '' && !/^[A-Z]{4}0[A-Z0-9]{6}$/.test($('#ifsc').val())) {
               errs.push([$('#ifsc'), 'Enter a valid IFSC Code (e.g. SBIN0001234).']);
            }
         }
         // EMI schedule rows
         $('#emi_rows_body tr').each(function () {
            var $r = $(this);
            if ($r.find('.row_emidate').val() === '') errs.push([$r.find('.row_emidate'), 'EMI Date is required.']);
            var pv = $r.find('.row_principle').val();
            if (pv === '' || isNaN(pv) || Number(pv) < 0) errs.push([$r.find('.row_principle'), 'Principle Amount is required.']);
            var iv = $r.find('.row_interest').val();
            if (iv === '' || isNaN(iv) || Number(iv) < 0) errs.push([$r.find('.row_interest'), 'EMI Interest Amount is required.']);
         });
         // Collateral validation (only for secured loan)
         if ($('#selloancat').val() == 'SECURED') {
            var filled = 0;
            var fi = 0;
            var $ffiles = $('input[type="file"][name="attach_file[]"]');
            $('[name="secrytpe[]"]').each(function () {
               var ct = ($(this).val() || '').toString().trim();
               if (ct === '') return;
               filled++;
               // doc_no[] / fdamt_usdg[] hold one entry per filled row - same rule as the server
               var ri = filled - 1;
               var $doc = $('[name="doc_no[]"]').eq(ri);
               var $used = $('[name="fdamt_usdg[]"]').eq(ri);
               if (!$doc.length || !$used.length) {
                  errs.push([$(this), 'Collateral details are not loaded. Please re-select the Collateral Type.']);
                  return;
               }
               if (($doc.val() || '').toString().trim() === '') errs.push([$doc, 'Doc No is required.']);
               var uv = ($used.val() || '').toString().trim();
               if (uv === '' || isNaN(uv) || Number(uv) <= 0) {
                  errs.push([$used, 'Used Amount must be greater than 0.']);
               } else if (ct == 'FD') {
                  var $remEl = $used.closest('tr').find('[name="fdremnamt[]"]');
                  if (!$remEl.length) { $remEl = $('[name="fdremnamt[]"]').eq(ri); }
                  var rem = $remEl.length ? parseFloat($remEl.val()) : NaN;
                  if (!isNaN(rem) && Number(uv) > rem) errs.push([$used, 'Used Amount is more than Remaining Amount.']);
               }
               if (ct == 'CSHD' || ct == 'Others') {
                  var $ff = $ffiles.eq(fi++);
                  if ($ff.length && !$ff.data('existing') && $ff.val() === '') errs.push([$ff, 'Please attach a file (JPG, PNG or PDF).']);
               }
            });
            if (filled === 0) errs.push([$('.secrytpe').first(), 'Please select at least one Collateral Type.']);
         }
         // Image / file validation (last)
         $('#frmLoanDetails input[type="file"]').each(function () {
            var file = this.files && this.files[0];
            if (!file) return;
            var ext = (file.name.split('.').pop() || '').toLowerCase();
            if ($.inArray(ext, ['jpg', 'jpeg', 'png', 'pdf']) === -1) {
               errs.push([$(this), 'Only JPG, JPEG, PNG or PDF files are allowed.']);
            } else if (file.type && $.inArray(file.type, ['image/jpeg', 'image/png', 'application/pdf']) === -1) {
               errs.push([$(this), 'Invalid file type. Only JPG, PNG or PDF files are allowed.']);
            } else if (file.size <= 0 || file.size > 2097152) {
               errs.push([$(this), 'File size must not exceed 2 MB.']);
            }
         });
         // Show errors
         if (errs.length > 0) {
            $.each(errs, function (i, er) {
               var $el = er[0];
               var $anchor = ($el.hasClass('select2-hidden-accessible') && $el.next('.select2').length) ? $el.next('.select2') : $el;
               $el.addClass('is-invalid-field');
               $anchor.addClass('is-invalid-field');
               if (!$anchor.nextAll('.field-error').length) {
                  $anchor.after('<small class="field-error">' + er[1] + '</small>');
               }
            });
            var $first = errs[0][0];
            var $scrollTo = ($first.hasClass('select2-hidden-accessible') && $first.next('.select2').length) ? $first.next('.select2') : $first;
            $('html, body').animate({ scrollTop: Math.max($scrollTo.offset().top - 140, 0) }, 300);
            e.preventDefault();
            return false;
         }
         window.loanSubmitting = true;
         return true;
      });
      // remove error as soon as user edits the field
      $(document).on('input change', '#frmLoanDetails input, #frmLoanDetails select', function () {
         $(this).removeClass('is-invalid-field');
         $(this).nextAll('.field-error').remove();
         $(this).next('.select2').removeClass('is-invalid-field');
      });
      // allowed file types + red * for dynamically loaded collateral fields
      $(document).ajaxComplete(function () {
         $('input[type="file"][name="attach_file[]"]').attr('accept', '.jpg,.jpeg,.png,.pdf');
         $('#collateralDiv th, #collateralDiv label').each(function () {
            if ($(this).find('.req').length) return;
            if (/^(Collateral Type|Doc No|Used Amount|Amount Used|Attach)/i.test($(this).text().trim())) {
               $(this).append(' <span class="req">*</span>');
            }
         });
      });
      $('#selorg').change(function () {
         var orgid = $("#selorg").val();
         if (orgid == '') {
            $('#emipayaccnt').html('');
            currentBankOptions = '<option value="">--Select Organization First--</option>';
            $('.emipayaccnt').html(currentBankOptions);
            $('#project').html('<option value="">-- Select Project --</option>');
            return;
         }
         $.ajax({
            url: "fin_loan/ajaxorgbankdetails.php",
            data: {
               id: orgid
            },
            type: 'POST',
            success: function (resp) {
               $('#emipayaccnt').html(resp);
               currentBankOptions = resp;
               $('.emipayaccnt').each(function () {
                  var prevVal = $(this).val() || $(this).attr('data-selected-val');
                  $(this).html(resp);
                  if (prevVal) {
                     $(this).val(prevVal);
                  }
               });
            }
         });
         // Fetch projects based on selected organisation 
         $.ajax({
            type: 'POST',
            url: '<?php echo SITE_URL; ?>/basic/finance/Terms_Loan/fin_loan/ajaxPrjSubprjDtls.php',
            data: {
               org_id: orgid,
               action: 'actionOrganisation'
            },
            dataType: 'json',
            beforeSend: function () {
               $(".erp-loader").html(`
                        <div id="preloader-background">
                           <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                           <svg id="centre-logo" width="0.833in" height="0.931in">
                              <image x="0px"
                                       y="0px"
                                       width="70px"
                                       height="70px"
                                       xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                           </svg>
                        </div>
                  `);
            },
            success: function (data) {
               // Session expired
               if (data.status === 'session_expired') {
                  window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                  return;
               }
               // Reset project dropdown
               $('#prj').empty().append('<option value="">--Select Project--</option>');
               // Projects found
               if (data.status === 'success' && Array.isArray(data.data) && data.data.length > 0) {
                  $.each(data.data, function (index, item) {
                     $('#prj').append(
                        $('<option>', {
                           value: item.id,
                           text: item.name
                        })
                     );
                  });
               }
               $('#prj').trigger('change');
            },
            error: function (xhr) {
               console.log('Organisation AJAX Error:', xhr.responseText);
               $('#prj').empty().append('<option value="">Error Loading Projects</option>').trigger('change');
            },
            complete: function () {
               $('.erp-loader').html('');
            }
         });
      });
      $('#prj').change(function () {
         var prj = $("#prj").val();
         if (prj == '') {
            $('#subprj').html('<option value="">-- Select Sub Project --</option>');
            return;
         }
         // Fetch projects based on selected organisation 
         $.ajax({
            type: 'POST',
            url: '<?php echo SITE_URL; ?>/basic/finance/Terms_Loan/fin_loan/ajaxPrjSubprjDtls.php',
            data: {
               prj_id: prj,
               action: 'actionProject'
            },
            dataType: 'json',
            beforeSend: function () {
               $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
            },
            success: function (data) {
               if (data.status === 'session_expired') {
                  window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                  return;
               }
               $('#subprj').empty().append('<option value="">--Select Sub Project--</option>');
               if (data.status === 'success' && Array.isArray(data.data) && data.data.length > 0) {
                  $.each(data.data, function (index, item) {
                     $('#subprj').append(
                        $('<option>', {
                           value: item.id,
                           text: item.name
                        })
                     );
                  });
               }
               $('#subprj').trigger('change');
            },
            error: function (xhr) {
               console.log('Project AJAX Error:', xhr.responseText);
               $('#subprj').empty().append('<option value="">Error Loading Sub Projects</option>').trigger('change');
            },
            complete: function () {
               $('.erp-loader').html('');
            }
         });
      });
   });
</script>
<script type="text/javascript">
   // ===== Collateral rows: add / remove / change type (one unified structure for add + edit mode) =====
   $(document).ready(function () {
      var maxRows = 20;
      var rowSeq = 1;   // new rows get 2,3,4...; saved rows use 100000+id, so keys never clash

      function recalcTotal() {
         var s = 0;
         $('.tolval').each(function () { s += parseFloat($(this).val()) || 0; });
         $('#totl_amnt').val(s.toFixed(2));
      }

      function loadDetails($row) {
         var type = $row.find('.secrytpe').val();
         var org = $('#selorg').val();
         var $box = $row.find('.col-details');
         if (!type || !org) { $box.empty(); recalcTotal(); return; }
         $box.load('fin_loan/getcollateral.php?secrytpe=' + encodeURIComponent(type) +
            '&id=' + $row.data('rowkey') + '&organisation=' + encodeURIComponent(org), recalcTotal);
      }

      function rowHtml(key) {
         return '<div class="col-row row" data-rowkey="' + key + '">' +
            '<div class="col-lg-4"><div class="form-group"><label>Collateral Type <span class="req">*</span></label>' +
            '<select name="secrytpe[]" class="form-control secrytpe"><option value="">---Select---</option>' +
            '<option value="FD">FD</option><option value="BG">BG</option><option value="CSHD">Cash Deposit</option><option value="Others">Others</option></select>' +
            '<input type="hidden" name="savedid[]" value="0"></div></div>' +
            '<div class="col-lg-1"><div class="form-group"><label>&nbsp;</label><br>' +
            '<button type="button" class="btn btn-danger remove_row">X</button></div></div>' +
            '<div class="col-lg-12 col-details" id="getdetails' + key + '"></div></div>';
      }

      // type changed (works for saved rows too)
      $('#collateralRows').on('change', '.secrytpe', function () {
         $(this).css('border', '');
         if ($('#selorg').val() === '') {
            alert('Organization is not selected');
            $(this).val('');
            $('#selorg').css('border', '1px solid #ec1313').focus();
            return;
         }
         loadDetails($(this).closest('.col-row'));
      });

      // + button (only the first row has it)
      $('#collateralRows').on('click', '.add_row', function (e) {
         e.preventDefault();
         if ($('#selorg').val() === '') {
            alert('Organization is not selected');
            $('#selorg').css('border', '1px solid #ec1313').focus();
            return;
         }
         var blank = false;
         $('#collateralRows .secrytpe').each(function () {
            if ($(this).val() === '') {
               blank = true;
               $(this).css('border', '1px solid #ec1313').focus();
               return false;
            }
         });
         if (blank) {
            alert('Please select Collateral Type in the existing row first.');
            return;
         }
         if ($('#collateralRows .col-row').length >= maxRows) {
            alert('Maximum ' + maxRows + ' security are allowed.');
            return;
         }
         rowSeq++;
         $('#collateralRows').append(rowHtml(rowSeq));
      });

      $('#collateralRows').on('click', '.remove_row', function (e) {
         e.preventDefault();
         $(this).closest('.col-row').remove();
         recalcTotal();
      });

      // organisation changed: FD/BG lists depend on it, so reload every row that has a type
      $('#selorg').on('change', function () {
         $('#collateralRows .col-row').each(function () { loadDetails($(this)); });
      });
   });
   // Edit page: Doc No dropdown of saved FD/BG rows gets the same list as the add page (saved doc stays selected)
   $(document).ready(function () {
      var orgId = $('#selorg').val();
      if (!orgId) { return; }
      $('.saved-docno').each(function () {
         var $sel = $(this);
         var type = $sel.data('type');
         var saved = String($sel.data('saved'));
         $.get('fin_loan/getcollateral.php', { secrytpe: type, id: 1, organisation: orgId }, function (html) {
            var $wrap = $($.parseHTML('<div>' + html + '</div>', document, false));
            var $docSel = $wrap.find('select').filter(function () {
               return (this.getAttribute('onchange') || '').indexOf('docnochange') > -1;
            }).first();
            if (!$docSel.length) { $docSel = $wrap.find('select').first(); }
            $docSel.find('option').each(function () {
               var v = String($(this).val());
               if (v === '' || v === saved) { return; }
               if ($sel.find('option').filter(function () { return String(this.value) === v; }).length === 0) {
                  $sel.append($('<option>').val(v).text($(this).text()));
               }
            });
            $sel.val(saved);
         });
      });
   });
   function totDeduction() {
      var processingfee = $("#processingfee").val();
      var insurancefee = $("#insurancefee").val();
      var refundableamount = $("#refundableamount").val();
      var otheramount = $("#otheramount").val();
      if (processingfee == '') {
         processingfee = 0;
      } else {
         processingfee = $("#processingfee").val();
      }
      if (insurancefee == '') {
         insurancefee = 0;
      } else {
         insurancefee = $("#insurancefee").val();
      }
      if (refundableamount == '') {
         refundableamount = 0;
      } else {
         refundableamount = $("#refundableamount").val();
      }
      if (otheramount == '') {
         otheramount = 0;
      } else {
         otheramount = $("#otheramount").val();
      }
      var tempvalue = parseFloat(parseFloat(processingfee) + parseFloat(insurancefee) + parseFloat(refundableamount) + parseFloat(otheramount)).toFixed(2);
      $("#totalamount").val(parseFloat(tempvalue));
      $("#deductionamount").val(parseFloat(tempvalue));
   }
   //For Remaining FD Amount
   function addUsda() {
      var fdamnt = 0;
      var fdusdamt = 0;
      var fdramount = 0;
      var obj = document.getElementsByTagName("*");
      for (var i = 0; i < obj.length; i++) {
         if (obj[i].name == "amtfd_emd[]") {
            var fdamnt = obj[i].value;
         }
         if (obj[i].name == "fdremnamt[]") {
            var fdramount = obj[i].value;
         }
         if (obj[i].name == "fdamt_usdg[]") {
            var fdusdamt = obj[i].value;
         }
         if (obj[i].name == "ramtfd_emd[]") {
            if (fdamnt == fdramount) {
               obj[i].value = (parseFloat(fdamnt) - parseFloat(fdusdamt));
               var rnmamnti = obj[i].value;
            } else {
               obj[i].value = (parseFloat(fdramount) - parseFloat(fdusdamt));
               var rnmamnte = obj[i].value;
            }
         }
      }
   }
   //total value 
   $(document).on("keyup", "input[type='text']", function () {
      var sumtolv = 0;
      $(".tolval").each(function () {
         sumtolv += +$(this).val();
      });
      $(".totl_amnt").val(sumtolv.toFixed(2));
   });
   function docnochange(docid, sectype, rowid, organisation) {
      $('#loadalldeatils' + rowid).load('fin_loan/getcollateraldetails.php?docid=' + docid + '&sectype=' + sectype + '&rowid=' + rowid + '&organisation=' + organisation).fadeIn('fast');
   }
   function checkValidation() {
      var remamount = parseFloat($("#fdremnamt").val());
      var usedamount = parseFloat($("#fdamt_usdg").val());
      var tempAmount = parseFloat($("#temptext").val());
      if (usedamount > remamount) {
         alert("Requested Amount is more than Remaining Amount.");
         $("#fdamt_usdg").val(tempAmount);
      }
   }
   function checkRowUsed(el) {
      var rem = parseFloat($(el).closest('tr').find('[name="fdremnamt[]"]').val());
      var used = parseFloat($(el).val());
      if (!isNaN(rem) && !isNaN(used) && used > rem) {
         alert("Requested Amount is more than Remaining Amount.");
         $(el).val('');
         used = 0;
      }
      if (!isNaN(rem)) {
         $(el).closest('tr').find('[name="ramtfd_emd[]"]').val((rem - (isNaN(used) ? 0 : used)).toFixed(2));
      }
   }
   function getSrcName() {
      var bankname = $("#selbank").val();
      var nbfcname = $("#selnbfcname").val();
      if (bankname == "NA") {
         var srcname = $("#selnbfcname option:selected").text();
      }
      if (nbfcname == "NA") {
         var srcname = $("#selbank option:selected").text();
      }
      $("#hidsrctype").val(srcname);
   }
</script>