<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<?php require_once('../workflownotif.php'); ?>
<?php
include "fin_loan/clsLoan.php";

$objLoan = new clsLoan($con);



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



   # EMI Details Datas

   $emitenure = mysqli_real_escape_string($con, $_POST['emitenure']);

   $emitype = mysqli_real_escape_string($con, $_POST['emitype']);

   $emistartdate = mysqli_real_escape_string($con, $_POST['emistartdate']);

   $emienddate = mysqli_real_escape_string($con, $_POST['emienddate']);

   $totemi = mysqli_real_escape_string($con, $_POST['totemi']);

   if (!empty($emistartdate) && !empty($emitenure) && !empty($emienddate)) {
      $maxAllowedEndDate = date('Y-m-d', strtotime("+$emitenure years", strtotime($emistartdate)));
      if ($emienddate > $maxAllowedEndDate) {
         echo "<script>
            alert('EMI End Date cannot be more than tenure ($emitenure year(s)). Maximum allowed date is $maxAllowedEndDate.');
            history.back();
         </script>";
         exit;
      }
      if ($emienddate < $emistartdate) {
         echo "<script>
            alert('EMI End Date cannot be before EMI Start Date ($emistartdate).');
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



   # Common Datas

   date_default_timezone_set("Asia/Calcutta");

   $createdon = date('Y-m-d H:i:s');

   $currdate = date('Ymd');

   $approvaldate = "null";

   $approvalstatus = "0";

   $status = "1";

   $userid = $_SESSION['ERP_SESS_ID'];

   # -----------------------------------



   $totRows = $objLoan->totalRows();

   if ($totRows == 0) {

      $totRows = 1;
   } else {

      $totRows = $totRows + 1;
   }

   $reffno = "LDLS" . $currdate . $totRows;



   $masterInsert = "INSERT INTO fin_loan_master(reffno,orgid,prj_id,subprj_id,loan_category,loan_type,inst_type,bankname,bankifsc,banklocation,nbfcname,
   
                   nbfclocation,loan_accntno,rcvamnt,sancdate,loanamnt,deductionamnt,processfee,insrncamnt,refundamnt,otheramnt,
   
                   totalamnt,createdon,approvaldate,approvalstatus,status,userid)
   
                   VALUES('$reffno','$org','$prj','$subprj','$loancat','$loantype','$inst','$bankname','$bankifsc','$banklocation','$nbfcname','$nbfclocation','$loanaccno',
   
                   '$receivedamount','$sanctiondate','$loanamount','$deductionamount','$processingfee','$insurancefee','$refundableamount','$otheramount',
   
                   '$totalamount','$createdon','$approvaldate','$approvalstatus','$status','$userid')";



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



   # Collateral Data Details



   if ($loancat == 'SECURED') {

      $totalcolat = count($_POST['secrytpe']);



      for ($i = 0; $i < $totalcolat; $i++) {

         if ($_POST['secrytpe'][$i] != "") {

            $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

            $userid = $_SESSION['ERP_SESS_ID'];

            $createdon = date('Y-m-d H:i:s');

            $create_on = date('Y-m-d');



            if ($_POST['secrytpe'][$i] == "FD") {

               $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

               $doc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

               $fd_amnt = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);



               $fdused_amnt = mysqli_real_escape_string($con, $_POST['amtfd_used'][$i]);



               $avail_fd_namt = mysqli_real_escape_string($con, $_POST['fdremnamt'][$i]);

               $fd_used_amnt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

               $rem_fd_namt = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);



               $expiry_date = mysqli_real_escape_string($con, $_POST['expirybd_date'][$i]);

               $bank_name = mysqli_real_escape_string($con, $_POST['bank_name'][$i]);

               $bank_ifsc = mysqli_real_escape_string($con, $_POST['bank_ifsc'][$i]);

               $fd_status = mysqli_real_escape_string($con, $_POST['status'][$i]);

               $attach_file = mysqli_real_escape_string($con, $_POST['attach_file'][$i]);


               $fdused_amnt  = (float)$fdused_amnt;
               $fd_used_amnt  = (float)$fd_used_amnt;
               $avail_fd_namt = (float)$avail_fd_namt;
               $fd_amnt = (float)$fd_amnt;

               $totalUsedAmnt = $fdused_amnt + $fd_used_amnt;

               $finalRemainingAmnt = $avail_fd_namt - $fd_used_amnt;



               $remFDAmount = $fd_amnt - $fd_used_amnt;



               /* $slctfdname = mysqli_query($con, "SELECT fd_no FROM fin_fddtls WHERE id='$doc_no'");
   
             $fetchFDName = mysqli_fetch_object($slctfdname);
   
             $getFDName = $fetchFDName->fd_no; */



               $sql1 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt, 
   
             rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
   
             VALUES('$reffno','$collat_type','$doc_no','$fd_amnt','$avail_fd_namt','$fd_used_amnt','$rem_fd_namt','$expiry_date',
   
             '$bank_name','$bank_ifsc','$fd_status','$attach_file','$createdon','$approvaldate','$approvalstatus','$status','$userid')";



               $sqlfd = "UPDATE fin_fddtls SET
   
                       fdusd_amt='$totalUsedAmnt',
   
                       remaingfd_amt='$finalRemainingAmnt'
   
                       WHERE id='$doc_no' AND orgnist='$org' AND fd_banknm='$bank_name' AND bank_ifsc='$bank_ifsc'AND fd_amt='$fd_amnt' AND status='1'";



               $fdusedqry = "INSERT INTO fin_fd_useddetail(fd_id, secrettype, security_no, security_amount, fd_amount, fd_usedamt, remaing_fdamt, created_on, status)
   
                       VALUES('$doc_no','TL','$reffno','$fd_used_amnt','$fd_amnt','$fd_used_amnt','$remFDAmount','$create_on','0')";



               $insqry = mysqli_query($con, $sql1);

               $updtfdbal = mysqli_query($con, $sqlfd);

               $fdused = mysqli_query($con, $fdusedqry);
            }



            if ($_POST['secrytpe'][$i] == "BG") {

               $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

               $doc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

               $fd_amnt = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);

               $avail_fd_namt = mysqli_real_escape_string($con, $_POST['fdremnamt'][$i]);

               $fd_used_amnt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

               $rem_fd_namt = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);



               $expiry_date = mysqli_real_escape_string($con, $_POST['expirybd_date'][$i]);

               $bank_name = mysqli_real_escape_string($con, $_POST['bank_name'][$i]);

               $bank_ifsc = mysqli_real_escape_string($con, $_POST['bank_ifsc'][$i]);

               $fd_status = mysqli_real_escape_string($con, $_POST['status'][$i]);

               $attach_file = mysqli_real_escape_string($con, $_POST['attach_file'][$i]);



               $sql2 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt, 
   
             rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
   
             VALUES('$reffno','$collat_type','$doc_no','$fd_amnt','$avail_fd_namt','$fd_used_amnt','$rem_fd_namt','$expiry_date',
   
             '$bank_name','$bank_ifsc','$fd_status','$attach_file','$createdon','$approvaldate','$approvalstatus','$status','$userid')";



               $insqry = mysqli_query($con, $sql2);
            }



            if ($_POST['secrytpe'][$i] == "CSHD") {

               $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

               $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

               $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

               $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);



               if ($_FILES['attach_file']['name'][$i] != '') {

                  $image = $_FILES['attach_file']['name'][$i];

                  //$imageArr = explode('.',$image);

                  $rand = $reffno;

                  $filename = $rand . $image;

                  $uploadPath = "fin_loan/uploads/" . $filename;

                  $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $uploadPath);
               } else {

                  $filename = "";
               }

               $sql4 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
   
                 VALUES('$reffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";



               $insqry = mysqli_query($con, $sql4);
            }



            if ($_POST['secrytpe'][$i] == "Others") {

               $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

               $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

               $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

               $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);



               if ($_FILES['attach_file']['name'][$i] != '') {

                  $image = $_FILES['attach_file']['name'][$i];

                  //$imageArr = explode('.',$image);

                  $rand = $reffno;

                  //$filename = $rand.'.'.$imageArr[1];

                  $filename = $rand . $image;

                  $uploadPath = "fin_loan/uploads/" . $filename;

                  $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $uploadPath);
               } else {

                  $filename = "";
               }



               $sql3 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
   
                 VALUES('$reffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";

               $insqry = mysqli_query($con, $sql3);
            }
         }
      }
   }



   $sqlMaster = mysqli_query($con, $masterInsert);

   $inserted_id = mysqli_insert_id($con);

   $sqlEMI = mysqli_query($con, $masterEMI);

   if (is_array($row_emidate) && count($row_emidate) > 0) {
      $total_emi_rows = count($row_emidate);
      for ($i = 0; $i < $total_emi_rows; $i++) {
         $r_date = mysqli_real_escape_string($con, $row_emidate[$i] ?? '');
         $r_princ = mysqli_real_escape_string($con, $row_principle[$i] ?? '0');
         $r_int = mysqli_real_escape_string($con, $row_interest[$i] ?? '0');
         $r_tot = mysqli_real_escape_string($con, $row_total_emi[$i] ?? '');
         if ($r_tot === '' || $r_tot === '0' || $r_tot === '0.00') {
            $r_tot = (float)$r_princ + (float)$r_int;
         }
         $r_tot = mysqli_real_escape_string($con, (string)$r_tot);

         $sqlEntry = "INSERT INTO fin_loan_emi_entry_details(flmreffno, emi_type, emi_date, principlamount, princple_amnt, interstamount, emi_interest, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode, createdon, userid)
            VALUES('$reffno', '$emitype', '$r_date', '$r_princ', '$r_princ', '$r_int', '$r_int', '$emiinterest', '$r_tot', '$r_int', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         if (!mysqli_query($con, $sqlEntry)) {
            $sqlEMI = false;
         }
      }
   } else if (!empty($totemi) && (int)$totemi > 0) {
      $totCount = (int)$totemi;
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

         $sqlEntry = "INSERT INTO fin_loan_emi_entry_details(flmreffno, emi_type, emi_date, principlamount, princple_amnt, interstamount, emi_interest, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode, createdon, userid)
            VALUES('$reffno', '$emitype', '$r_date', '$calcPrinc', '$calcPrinc', '$calcInt', '$calcInt', '$emiinterest', '$calcTot', '$calcInt', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         if (!mysqli_query($con, $sqlEntry)) {
            $sqlEMI = false;
         }
      }
   }

   $sqlApprove = mysqli_query($con, $approveStatus);



   if ($sqlMaster && $sqlEMI && $sqlApprove) {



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



      echo "<script> alert('Record Saved Successfully.') </script>";

      echo "<script> window.location.href='mngloan.php'</script>";
   } else {

      echo "<script> alert('Record Not Saved. Try Again.') </script>";

      echo "<script> window.location.href='mngloan.php'</script>";
   }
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



   # EMI Details Datas

   $emitenure = mysqli_real_escape_string($con, $_POST['emitenure']);

   $emitype = mysqli_real_escape_string($con, $_POST['emitype']);

   $emistartdate = mysqli_real_escape_string($con, $_POST['emistartdate']);

   $emienddate = mysqli_real_escape_string($con, $_POST['emienddate']);

   $totemi = mysqli_real_escape_string($con, $_POST['totemi']);

   if (!empty($emistartdate) && !empty($emitenure) && !empty($emienddate)) {
      $maxAllowedEndDate = date('Y-m-d', strtotime("+$emitenure years", strtotime($emistartdate)));
      if ($emienddate > $maxAllowedEndDate) {
         echo "<script>
            alert('EMI End Date cannot be more than tenure ($emitenure year(s)). Maximum allowed date is $maxAllowedEndDate.');
            history.back();
         </script>";
         exit;
      }
      if ($emienddate < $emistartdate) {
         echo "<script>
            alert('EMI End Date cannot be before EMI Start Date ($emistartdate).');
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

   # Common Datas

   date_default_timezone_set("Asia/Calcutta");

   $createdon = date('Y-m-d H:i:s');

   $approvaldate = "null";

   $approvalstatus = "0";

   $status = "1";

   $userid = $_SESSION['ERP_SESS_ID'];

   # -----------------------------------



   # Code to Update fin_loan_master Table

   $UpdateLoanMaster = "UPDATE fin_loan_master SET
   
                   reffno = '$hidreffno', orgid = '$org', prj_id = '$prj', subprj_id = '$subprj', loan_category = '$loancat', loan_type = '$loantype', inst_type = '$inst', bankname = '$bankname', 
   
                   bankifsc = '$bankifsc', banklocation = '$banklocation', nbfcname = '$nbfcname', nbfclocation = '$nbfclocation', loan_accntno = '$loanaccno', 
   
                   rcvamnt = '$receivedamount', sancdate = '$sanctiondate', loanamnt  = '$loanamount', deductionamnt = '$deductionamount',
   
                   processfee = '$processingfee', insrncamnt = '$insurancefee', refundamnt = '$refundableamount', otheramnt = '$otheramount', 
   
                   totalamnt = '$totalamount', approvaldate = '$approvaldate', approvalstatus = '$approvalstatus', status = '$status', userid = '$userid'
   
                   WHERE id='$rowid' AND reffno='$hidreffno'";



   # Code to Update fin_loan_emi_details Table

   if (!is_array($emiamount)) {
      $UpdateLoanEMI = "UPDATE fin_loan_emi_details SET
                     flmreffno = '$hidreffno', tenure = '$emitenure', noofemi = '$totemi', emi_type = '$emitype', emi_startdate = '$emistartdate',
                     emi_enddate = '$emienddate', intrst_rate = '$emiinterest', emi_amount = '$emiamount', total_interest = '$totinterest', 
                     emi_pay_accnt = '$emipayaccnt', emi_paymode = '$paymentmode', approvaldate = '$approvaldate', approvalstatus = '$approvalstatus', 
                     status = '$status', userid = '$userid'
                     WHERE flmreffno='$hidreffno'";
   } else {
      $UpdateLoanEMI = "";
   }



   if ($loan_cat == 'sec' && $loancat == 'SECURED') {

      //$secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][0]);



      //if($secrytpe!='' || $secrytpe==null)

      //{

      $totalcolat = count($_POST['secrytpe']);



      $delCollatSql = "DELETE FROM fin_loan_collateral_details WHERE flmreffno='$hidreffno'";

      $ifdel = mysqli_query($con, $delCollatSql);



      # Insert Collateral Details Again

      if ($ifdel) {

         for ($i = 0; $i < $totalcolat; $i++) {

            if ($_POST['secrytpe'][$i] != "") {

               $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

               $userid = $_SESSION['ERP_SESS_ID'];

               $createdon = date('Y-m-d H:i:s');



               if ($_POST['secrytpe'][$i] == "FD") {

                  $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

                  $doc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

                  $fd_amnt = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);



                  $fdused_amnt = mysqli_real_escape_string($con, $_POST['amtfd_used'][$i]);



                  $avail_fd_namt = mysqli_real_escape_string($con, $_POST['fdremnamt'][$i]);

                  $fd_used_amnt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                  $rem_fd_namt = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);



                  $expiry_date = mysqli_real_escape_string($con, $_POST['expirybd_date'][$i]);

                  $bank_name = mysqli_real_escape_string($con, $_POST['bank_name'][$i]);

                  $bank_ifsc = mysqli_real_escape_string($con, $_POST['bank_ifsc'][$i]);

                  $fd_status = mysqli_real_escape_string($con, $_POST['status'][$i]);

                  $attach_file = mysqli_real_escape_string($con, $_POST['attach_file'][$i]);



                  $totalUsedAmnt = $fdused_amnt + $fd_used_amnt;

                  $finalRemainingAmnt = $avail_fd_namt - $fd_used_amnt;



                  $sql1 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt, 
   
                 rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
   
                 VALUES('$hidreffno','$collat_type','$doc_no','$fd_amnt','$avail_fd_namt','$fd_used_amnt','$rem_fd_namt','$expiry_date',
   
                 '$bank_name','$bank_ifsc','$fd_status','$attach_file','$createdon','$approvaldate','$approvalstatus','$status','$userid')";



                  $sqlfd = "UPDATE fin_fddtls SET
   
                           fdusd_amt='$totalUsedAmnt',
   
                           remaingfd_amt='$finalRemainingAmnt'
   
                           WHERE id='$doc_no' AND orgnist='$org' AND fd_banknm='$bank_name' AND bank_ifsc='$bank_ifsc'AND fd_amt='$fd_amnt' AND status='1'";



                  $insqry = mysqli_query($con, $sql1);

                  $updtfdbal = mysqli_query($con, $sqlfd);
               }



               if ($_POST['secrytpe'][$i] == "BG") {

                  $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

                  $doc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

                  $fd_amnt = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);

                  $avail_fd_namt = mysqli_real_escape_string($con, $_POST['fdremnamt'][$i]);

                  $fd_used_amnt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                  $rem_fd_namt = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);



                  $expiry_date = mysqli_real_escape_string($con, $_POST['expirybd_date'][$i]);

                  $bank_name = mysqli_real_escape_string($con, $_POST['bank_name'][$i]);

                  $bank_ifsc = mysqli_real_escape_string($con, $_POST['bank_ifsc'][$i]);

                  $fd_status = mysqli_real_escape_string($con, $_POST['status'][$i]);

                  $attach_file = mysqli_real_escape_string($con, $_POST['attach_file'][$i]);



                  $sql2 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt, 
   
                 rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
   
                 VALUES('$hidreffno','$collat_type','$doc_no','$fd_amnt','$avail_fd_namt','$fd_used_amnt','$rem_fd_namt','$expiry_date',
   
                 '$bank_name','$bank_ifsc','$fd_status','$attach_file','$createdon','$approvaldate','$approvalstatus','$status','$userid')";



                  $insqry = mysqli_query($con, $sql2);
               }



               if ($_POST['secrytpe'][$i] == "CSHD") {

                  $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

                  $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

                  $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                  $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);



                  if ($_FILES['attach_file']['name'][$i] != '') {

                     $image = $_FILES['attach_file']['name'][$i];

                     //$imageArr = explode('.',$image);

                     $rand = $hidreffno;

                     $filename = $rand . $image;

                     $uploadPath = "fin_loan/uploads/" . $filename;

                     $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $uploadPath);
                  } else {

                     $filename = "";
                  }

                  $sql4 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
   
                     VALUES('$hidreffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";



                  $insqry = mysqli_query($con, $sql4);
               }



               if ($_POST['secrytpe'][$i] == "Others") {

                  $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);

                  $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

                  $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                  $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);



                  if ($_FILES['attach_file']['name'][$i] != '') {

                     $image = $_FILES['attach_file']['name'][$i];

                     //$imageArr = explode('.',$image);

                     $rand = $hidreffno;

                     //$filename = $rand.'.'.$imageArr[1];

                     $filename = $rand . $image;

                     $uploadPath = "fin_loan/uploads/" . $filename;

                     $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $uploadPath);
                  } else {

                     $filename = "";
                  }



                  $sql3 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
   
                     VALUES('$hidreffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";

                  $insqry = mysqli_query($con, $sql3);
               }
            }
         }
      }

      //}

   }



   $UpdateMaster = mysqli_query($con, $UpdateLoanMaster);

   $checkEmiDetails = mysqli_query($con, "SELECT id FROM fin_loan_emi_details WHERE flmreffno='$hidreffno'");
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

   // Re-insert installment rows in fin_loan_emi_entry_details
   mysqli_query($con, "DELETE FROM fin_loan_emi_entry_details WHERE flmreffno='$hidreffno'");
   if (is_array($row_emidate) && count($row_emidate) > 0) {
      $total_emi_rows = count($row_emidate);
      for ($i = 0; $i < $total_emi_rows; $i++) {
         $r_date = mysqli_real_escape_string($con, $row_emidate[$i] ?? '');
         $r_princ = mysqli_real_escape_string($con, $row_principle[$i] ?? '0');
         $r_int = mysqli_real_escape_string($con, $row_interest[$i] ?? '0');
         $r_tot = mysqli_real_escape_string($con, $row_total_emi[$i] ?? '');
         if ($r_tot === '' || $r_tot === '0' || $r_tot === '0.00') {
            $r_tot = (float)$r_princ + (float)$r_int;
         }
         $r_tot = mysqli_real_escape_string($con, (string)$r_tot);

         $insRow = "INSERT INTO fin_loan_emi_entry_details(flmreffno, emi_type, emi_date, principlamount, princple_amnt, interstamount, emi_interest, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode, createdon, userid)
              VALUES('$hidreffno', '$emitype', '$r_date', '$r_princ', '$r_princ', '$r_int', '$r_int', '$emiinterest', '$r_tot', '$r_int', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         if (!mysqli_query($con, $insRow)) {
            $UpdateEMI = false;
         }
      }
   } else if (!empty($totemi) && (int)$totemi > 0) {
      $totCount = (int)$totemi;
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

         $insRow = "INSERT INTO fin_loan_emi_entry_details(flmreffno, emi_type, emi_date, principlamount, princple_amnt, interstamount, emi_interest, intrst_rate, emi_amount, total_interest, emi_pay_accnt, emi_paymode, createdon, userid)
              VALUES('$hidreffno', '$emitype', '$r_date', '$calcPrinc', '$calcPrinc', '$calcInt', '$calcInt', '$emiinterest', '$calcTot', '$calcInt', '$emipayaccnt', '$paymentmode', '$createdon', '$userid')";
         if (!mysqli_query($con, $insRow)) {
            $UpdateEMI = false;
         }
      }
   }

   if ($UpdateMaster && $UpdateEMI) {

      echo "<script> alert('Record Updated Successfully.') </script>";

      echo "<script> window.location.href='mngloan.php'</script>";
   } else {

      echo "<script> alert('Record Not Updated. Try Again.') </script>";

      echo "<script> window.location.href='mngloan.php'</script>";
   }
}





if (isset($_GET['id'])) {

   $row_id = $_GET['id'];

   $setsqlmstr = mysqli_query($con, "SELECT * FROM `fin_loan_master` WHERE `id`='$row_id'");

   $rowData = mysqli_fetch_object($setsqlmstr);



   $mastr_reffno = $rowData->reffno;

   $setsqlemi = mysqli_query($con, "SELECT * FROM `fin_loan_emi_details` WHERE `flmreffno`='$mastr_reffno'");
   $rowEMIData = ($setsqlemi && mysqli_num_rows($setsqlemi) > 0) ? mysqli_fetch_object($setsqlemi) : (object)[];

   $arrEMIRows = array();
   $setsqlentry = mysqli_query($con, "SELECT * FROM `fin_loan_emi_entry_details` WHERE `flmreffno`='$mastr_reffno' ORDER BY id ASC");
   if ($setsqlentry && mysqli_num_rows($setsqlentry) > 0) {
      while ($entryRo = mysqli_fetch_object($setsqlentry)) {
         $arrEMIRows[] = (object)[
            'emi_date' => $entryRo->emi_date ?? '',
            'principlamount' => $entryRo->principlamount ?: ($entryRo->princple_amnt ?? '0'),
            'interstamount' => $entryRo->interstamount ?: ($entryRo->emi_interest ?? '0'),
            'emi_amount' => $entryRo->emi_amount ?? '0'
         ];
      }
   }



   /* $loan_cat = $_GET['key'];
   
     if($loan_cat=='sec'){
   
       $setsqlcolat = mysqli_query($con, "SELECT * FROM `fin_loan_collateral_details` WHERE `flmreffno`='$mastr_reffno'");
   
       $rowcount = mysqli_num_rows($setsqlcolat);
   
       if($rowcount > 0){
   
         $rowColatData = array();
   
         while($colatdata = mysqli_fetch_object($setsqlcolat)){
   
           $rowColatData[] = $colatdata;
   
         }
   
       }
   
     } */
}

?>
<title>Loan : Suryam Group</title>
<style type="text/css">
   .error {
      color: red;
   }
</style>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h5 class="page-header alert-success p-3 mb-2"><?php if (isset($_GET['id'])) {
                                                                     echo "Update Loan Details :";
                                                                  } else {
                                                                     echo "Add Loan Details";
                                                                  } ?></h5>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                  <a href="mngloan.php">
                     <button class="btn btn-warning fw-bolder">Back to List</button>
                  </a>
               </div>
            </div>

            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="jumbotron p-3">
                     <form method="post" id="frmLoanDetails" action="" enctype="multipart/form-data">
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
                        <fieldset>
                           <h5 class="text-primary">Basic Info : </h5>
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="Organization"> Select Organization </label>
                                    <select name="selorg" id="selorg" class="form-control select2" required>
                                       <option value="">--Select--</option>
                                       <?php
                                       if (isset($_GET['id'])) {

                                          $query = "SELECT id, organisation FROM `prj_organisation` WHERE `status`='1' AND id='$rowData->orgid'";

                                          $selected = "selected";
                                       } else {

                                          $query = "SELECT id, organisation FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC";

                                          $selected = "";
                                       }



                                       $getdata = mysqli_query($con, $query);

                                       $numrows = mysqli_num_rows($getdata);

                                       if ($numrows > 0) {

                                          while ($orgData = mysqli_fetch_object($getdata)) {

                                             $orgid = $orgData->id;

                                             $orgname = $orgData->organisation;

                                             echo "<option value='$orgid' $selected> $orgname </option>";
                                          }
                                       } else {

                                          echo "<option value=''> Not Available </option>";
                                       } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="prj">Project Name</label><span class="span"> *</span>

                                    <div class="accunt-wrapper">

                                       <select name="prj" id="prj" class="form-control select2" required>
                                          <?php
                                          if (isset($row_id)) {
                                             $project_data = $objLoan->getProjectRecords($rowData->orgid);
                                             foreach ($project_data as $prj) {
                                                $selected = ($prj['id'] == $rowData->prj_id) ? 'selected' : '';
                                                echo "<option value='{$prj['id']}' $selected>" . $prj['name'] . "</option>";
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

                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="subprj">Sub Project</label><span class="span"> *</span>
                                    <select name="subprj" id="subprj" class="form-control select2" required>
                                       <?php
                                       if (isset($row_id)) {
                                          $subproject_data = $objLoan->getSubprojectRecords($rowData->prj_id);
                                          foreach ($subproject_data as $subprj) {
                                             $selected = ($subprj['id'] == $rowData->subprj_id) ? 'selected' : '';
                                             echo "<option value='{$subprj['id']}' $selected>" . $subprj['name'] . "</option>";
                                          }
                                       } else {
                                          echo "<option value=''>--Select Sub Project--</option>";
                                       }
                                       ?>
                                    </select>
                                    <small id="subprj_error" class="modal_error"></small>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="loancategory"> Loan Category </label>
                                    <select name="selloancat" id="selloancat" class="form-control select2" required>
                                       <option value="">--Select--</option>
                                       <?php
                                       if (isset($_GET['id'])) {

                                          echo "<option value='$rowData->loan_category' selected>$rowData->loan_category</option>";
                                       } else {

                                          echo "<option value='SECURED'>Secured</option>";

                                          echo "<option value='UNSECURED'>Unsecured</option>";
                                       } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="loantype"> Loan Type </label>
                                    <select name="selloantype" id="selloantype" class="form-control select2" required>
                                       <option value="">--Select--</option>
                                       <?php
                                       if (isset($_GET['id'])) {

                                          echo "<option value='$rowData->loan_type' selected>$rowData->loan_type</option>";
                                       } else {

                                          echo "<option value='TL'>Term Loan</option>";

                                          echo "<option value='WC' disabled>Working Capital</option>";
                                       } ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </fieldset>
                        <fieldset>
                           <h5 class="text-primary"> Term Loan : <span class="text-warning"> [ Basic Information ] </span> </h5>
                           <div class="form-row">
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="institutiontype"> Institution Type </label>
                                    <select name="selinst" id="selinst" class="form-control select2" required>
                                       <option value="">--Select--</option>
                                       <?php
                                       if (isset($_GET['id'])) {

                                          echo "<option value='$rowData->inst_type' selected>$rowData->inst_type</option>";
                                       } else {

                                          echo "<option value='BANK'>Bank</option>";

                                          echo "<option value='NBFC'>NBFC</option>";
                                       } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4" id="bankdiv">
                                 <div class="form-group">
                                    <label for="Bankname"> Bank Name </label>
                                    <select name="selbank" id="selbank" class="form-control select2" onchange="getSrcName()">
                                       <?php
                                       if (isset($_GET['id'])) {

                                          $bnk_name = $rowData->bankname;

                                          if ($bnk_name != "NA") {

                                             $queryy = "SELECT id, bankname FROM `fin_bankname` WHERE `status`='1' AND id='$rowData->bankname'";

                                             $fetchUpdtbnkData = mysqli_query($con, $queryy);

                                             $updtbankdata = mysqli_fetch_object($fetchUpdtbnkData);

                                             echo "<option value='$updtbankdata->id'> $updtbankdata->bankname </option>";
                                          }
                                       }

                                       echo "<option value='NA'>--Select--</option>";

                                       $query = "SELECT id, bankname FROM `fin_bankname` WHERE `status`='1' ORDER BY `bankname` ASC";

                                       $fetchData = mysqli_query($con, $query);

                                       $numrows = mysqli_num_rows($fetchData);

                                       if ($numrows > 0) {

                                          while ($bankdata = mysqli_fetch_object($fetchData)) {

                                             echo "<option value='$bankdata->id'> $bankdata->bankname </option>";
                                          }
                                       } else {

                                          echo "<option value=''> Not Available </option>";
                                       } ?>
                                    </select>
                                 </div>
                                 <div class="form-group">
                                    <label for="ifsccode">IFSC Code</label>
                                    <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC Code" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                         echo $rowData->bankifsc;
                                                                                                                                                      } ?>" />
                                 </div>
                                 <div class="form-group">
                                    <label for="location">Location</label>
                                    <input type="text" class="form-control" name="banklocation" id="banklocation" placeholder="Branch Location" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                              echo $rowData->banklocation;
                                                                                                                                                                           } ?>" />
                                 </div>
                              </div>
                              <div class="col-lg-4" id="nbfcdiv">
                                 <div class="form-group">
                                    <label for="nbfcname"> NBFC Name </label>
                                    <select name="selnbfcname" id="selnbfcname" class="form-control select2" onchange="getSrcName()">
                                       <?php
                                       if (isset($_GET['id'])) {

                                          $nbfc_name = $rowData->nbfcname;

                                          if ($nbfc_name != "NA") {

                                             $queries = "SELECT id, nbfcname FROM `fin_nbfc` WHERE `status`='1' AND id='$rowData->nbfcname'";

                                             $fetchUpdtData = mysqli_query($con, $queries);

                                             $updtnbfcdata = mysqli_fetch_object($fetchUpdtData);

                                             echo "<option value='$updtnbfcdata->id'> $updtnbfcdata->nbfcname </option>";
                                          }
                                       }

                                       echo "<option value='NA'>--Select--</option>";

                                       $query = "SELECT id, nbfcname FROM `fin_nbfc` WHERE `status`='1' ORDER BY `nbfcname` ASC";

                                       $fetchData = mysqli_query($con, $query);

                                       $numrows = mysqli_num_rows($fetchData);

                                       if ($numrows > 0) {

                                          while ($nbfcdata = mysqli_fetch_object($fetchData)) {

                                             echo "<option value='$nbfcdata->id'> $nbfcdata->nbfcname </option>";
                                          }
                                       } else {

                                          echo "<option value=''> Not Available </option>";
                                       } ?>
                                    </select>
                                 </div>
                                 <div class="form-group">
                                    <label for="location">Location</label>
                                    <input type="text" class="form-control" name="nbfclocation" id="nbfclocation" placeholder="Location" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $rowData->nbfclocation;
                                                                                                                                                                     } ?>" />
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
                                       <th class="text-center">Loan A/C No</th>
                                       <th class="text-center">Amount Received</th>
                                       <th class="text-center">Sanctioned Date</th>
                                       <th class="text-center">Loan Amount</th>
                                       <th class="text-center">Deduction</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <tr>
                                       <td>
                                          <input type="text" class="form-control" name="loanaccno" id="loanaccno" placeholder="Loan A/C No" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                           echo $rowData->loan_accntno;
                                                                                                                                                                        } ?>" required />
                                       </td>
                                       <td>
                                          <input type="number" class="form-control" name="receivedamount" id="receivedamount" placeholder="Received Amount" min="0" pattern="[0-9]*" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                              echo $rowData->rcvamnt;
                                                                                                                                                                                                                           } ?>" required />
                                       </td>
                                       <td>
                                          <input type="date" class="form-control" name="sanctiondate" id="sanctiondate" placeholder="dd-mm-yyyy" autocomplete="off" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                   echo $rowData->sancdate;
                                                                                                                                                                                                } ?>" required />
                                       </td>
                                       <td>
                                          <input type="number" class="form-control" name="loanamount" id="loanamount" placeholder="Loan Amount" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                echo $rowData->loanamnt;
                                                                                                                                                                                             } ?>" required />
                                       </td>
                                       <td>
                                          <input type="text" class="form-control" name="deductionamount" id="deductionamount" placeholder="Deduction Amount" autocomplete="off" value="<?php if (isset($_GET['id'])) {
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
                                          <th class="text-center">Processing Fee</th>
                                          <th class="text-center">Insurance</th>
                                          <th class="text-center">Refundable</th>
                                          <th class="text-center">Others</th>
                                          <th class="text-center">Total</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td>
                                             <input type="number" class="form-control" name="processingfee" id="processingfee" placeholder="Processing Fee" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                            echo $rowData->processfee;
                                                                                                                                                                                                         } ?>" required onkeyup="totDeduction()" />
                                          </td>
                                          <td>
                                             <input type="number" class="form-control" name="insurancefee" id="insurancefee" placeholder="Insurance Amount" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                            echo $rowData->insrncamnt;
                                                                                                                                                                                                         } ?>" required onkeyup="totDeduction()" />
                                          </td>
                                          <td>
                                             <input type="number" class="form-control" name="refundableamount" id="refundableamount" placeholder="Refundable Amount" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                     echo $rowData->refundamnt;
                                                                                                                                                                                                                  } ?>" required onkeyup="totDeduction()" />
                                          </td>
                                          <td>
                                             <input type="number" class="form-control" name="otheramount" id="otheramount" placeholder="Other Amount" min="0" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                      echo $rowData->otheramnt;
                                                                                                                                                                                                   } ?>" required onkeyup="totDeduction()" />
                                          </td>
                                          <td>
                                             <input type="number" class="form-control" name="totalamount" id="totalamount" placeholder="Total Amount" min="0" autocomplete="off" value="<?php if (isset($_GET['id'])) {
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
                                       <td>Tenure (in years)</td>
                                       <td>
                                          <input type="number" class="form-control" name="emitenure" id="emitenure" min="1" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                         echo $rowEMIData->tenure;
                                                                                                                                                      } ?>" required />
                                       </td>
                                       <td>EMI Type</td>
                                       <td>
                                          <select name="emitype" id="emitype" class="form-control select2" required>
                                             <?php
                                             if (isset($_GET['id'])) { ?>
                                                <option value='<?php echo $rowEMIData->emi_type; ?>'> <?php echo ucfirst($rowEMIData->emi_type); ?> </option>
                                             <?php } ?>
                                             <option value="">--Select--</option>
                                             <option value='monthly'>Monthly</option>
                                             <option value='quaterly'>Quaterly</option>
                                          </select>
                                       </td>
                                       <td>EMI Start Date</td>
                                       <td>
                                          <input type="date" class="form-control" name="emistartdate" id="emistartdate" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $rowEMIData->emi_startdate;
                                                                                                                                 } ?>" required />
                                       </td>
                                       <td>EMI End Date</td>
                                       <td><input type="date" class="form-control" name="emienddate" id="emienddate" value="<?php if (isset($_GET['id'])) {
                                                                                                                                 echo $rowEMIData->emi_enddate;
                                                                                                                              } ?>" required readonly /></td>
                                       <td>No. of EMI</td>
                                       <td><input type="text" class="form-control" name="totemi" id="totemi" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $rowEMIData->noofemi;
                                                                                                                     } ?>" readonly required /></td>
                                    </tr>
                                    <tr>

                                       <td>Rate of Interest</td>
                                       <td>
                                          <input type="number" class="form-control" name="emiinterest" id="emiinterest" min="1" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $rowEMIData->intrst_rate;
                                                                                                                                                                     } ?>" required />
                                       </td>
                                       <td>Total EMI Amount</td>
                                       <td>
                                          <input type="number" class="form-control" name="emiamount" id="emiamount" min="1" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                     echo $rowEMIData->emi_amount;
                                                                                                                                                                  } ?>" readonly required />
                                       </td>
                                       <td>Total Interest</td>
                                       <td>
                                          <input type="number" class="form-control" name="totinterest" id="totinterest" min="1" autocomplete="off" step=".01" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                               echo $rowEMIData->total_interest;
                                                                                                                                                            } ?>" readonly required />
                                       </td>
                                       <td>EMI Payment Account</td>
                                       <td>
                                          <select name="emipayaccnt" id="emipayaccnt" class="form-control select2" required>
                                             <?php
                                             if (isset($_GET['id'])) {

                                                $emibankid = $rowEMIData->emi_pay_accnt;

                                                $orgzid = $rowData->orgid;



                                                $sqll = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE id='$emibankid'";

                                                $fetchUpdtemibnk = mysqli_query($con, $sqll);

                                                $updtemibankdata = mysqli_fetch_object($fetchUpdtemibnk);

                                                echo "<option value='$updtemibankdata->id'>$updtemibankdata->bnkname-$updtemibankdata->branch ($updtemibankdata->accnum)</option>";
                                             } ?>
                                             <option value=''>--Select--</option>

                                             <?php
                                             $defaultBankOptions = "<option value=''>--Select--</option>";
                                             $targetOrgId = (isset($_GET['id']) && isset($rowData->orgid)) ? $rowData->orgid : '';
                                             if (!empty($targetOrgId)) {
                                                $sqlqry = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE orgname='$targetOrgId'";
                                                $rslt = mysqli_query($con, $sqlqry);
                                                if ($rslt && mysqli_num_rows($rslt) > 0) {
                                                   while ($bnkdatas = mysqli_fetch_object($rslt)) {
                                                      $defaultBankOptions .= "<option value='{$bnkdatas->id}'>{$bnkdatas->bnkname} - {$bnkdatas->branch} ({$bnkdatas->accnum})</option>";
                                                   }
                                                }
                                             }
                                             ?>
                                          </select>
                                       </td>
                                       <td>Payment Mode</td>
                                       <td>
                                          <select name="paymentmode" id="paymentmode" class="form-control select2" required>
                                             <?php
                                             if (isset($_GET['id'])) {

                                                echo "<option value='$rowEMIData->emi_paymode'>$rowEMIData->emi_paymode</option>";
                                             } ?>
                                             <option value="">--Select--</option>
                                             <option value='AutoPay'>Auto Payment</option>
                                             <option value='ManualPay'>Manual Payment</option>
                                          </select>
                                       </td>
                                    </tr>

                                    <tr id="emi_column_tr">
                                       <!-- emi column -->
                                       <td colspan="10" style="padding: 12px; background-color: #fbfbfb;">
                                          <div id="emi_details_wrapper" style="display:none;">
                                             <div class="row" style="margin-bottom: 10px;">
                                                <div class="col-sm-6">
                                                   <h5 class="text-primary" style="font-weight: bold; margin: 0; padding-top: 5px;">
                                                      <i class="fa fa-list"></i> EMI Schedule / Installment Details
                                                   </h5>
                                                </div>
                                                <div class="col-sm-6 text-right">
                                                   <button type="button" class="btn btn-sm btn-info" id="btn_copy_first_row" title="Copy 1st row values to all remaining rows">
                                                      <i class="fa fa-copy"></i> Copy Row 1 to All Rows
                                                   </button>
                                                </div>
                                             </div>
                                             <div class="table-responsive">
                                                <table class="table table-bordered table-striped" id="table_emi_rows" style="background-color: #fff; margin-bottom: 0;">
                                                   <thead style="background-color: #2e6da4; color: #fff;">
                                                      <tr>
                                                         <th class="text-center" style="width: 50px;">#</th>
                                                         <th style="width: 160px;">EMI Date <span class="text-danger">*</span></th>
                                                         <th style="width: 160px;">Principle Amount <span class="text-danger">*</span></th>
                                                         <th style="width: 160px;">EMI Interest Amount <span class="text-danger">*</span></th>
                                                         <th style="width: 160px;">Total EMI <span class="text-danger">*</span><br><span class="text-dark">Principle amount + EMI Interest amount</span></th>
                                                      </tr>
                                                   </thead>
                                                   <tbody id="emi_rows_body">
                                                      <!-- Dynamically generated rows based on totemi -->
                                                   </tbody>
                                                   <tfoot>
                                                      <tr style="background-color: #f5f5f5; font-weight: bold;">
                                                         <td colspan="2" class="text-right" style="vertical-align: middle;">Total:</td>
                                                         <td>
                                                            <input type="number" step="0.01" class="form-control" name="grand_principle" id="grand_principle" placeholder="Total Principle" readonly />
                                                         </td>
                                                         <td>
                                                            <input type="number" step="0.01" class="form-control" name="grand_interest" id="grand_interest" placeholder="Total Interest" readonly />
                                                         </td>
                                                         <td>
                                                            <input type="number" step="0.01" class="form-control" name="grand_total_emi" id="grand_total_emi" placeholder="Total EMI" readonly />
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
                        <?php
                        if (!isset($_GET['id'])) { ?>
                           <fieldset id="collateralDiv">
                              <legend class="text-primary" style="font-size:14px;">Collateral Details : </legend>
                              <div class="row col-lg-12">
                                 <div class="col-lg-4" id="hdslct">
                                    <div class="form-group">
                                       <label for="secrytpe">Collateral Type</label>
                                       <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                          <option value="">---Select---</option>
                                          <option value="FD">FD</option>
                                          <option value="BG">BG</option>
                                          <option value="CSHD">Cash Deposit</option>
                                          <option value="Others">Others</option>
                                       </select>
                                    </div>
                                    <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                       <strong style="color:red" id="secmsg"></strong>
                                    </div>
                                 </div>
                                 <div class="addDetails" id="addDetails">
                                    <div>
                                       <div class="form-group">
                                          <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                                          <div id="Addfdtls">
                                             <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                          </div>
                                       </div>
                                    </div>
                                    <div id="getdetails" class="getdetails"></div>
                                    <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="typemsg"></strong>
                                    </div>
                                 </div>
                                 <div class="col-lg-3" style="float: right;">
                                    <div class="form-group">
                                       <label for="totl_amnt">Total Amount</label>
                                       <input type="text" name="totl_amnt" id="totl_amnt" value="<?php if (isset($_GET['id']) && isset($_GET['key'])) {
                                                                                                      $loan_cat = $_GET['key'];
                                                                                                      if ($loan_cat == 'sec') {
                                                                                                      }
                                                                                                   } ?>" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                                       <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 14px;" id="totlamntmsg"></strong>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </fieldset>
                           <?php
                        }



                        if (isset($_GET['id']) && isset($_GET['key'])) {

                           $loan_cat = $_GET['key'];

                           if ($loan_cat == 'sec') {

                              $mastr_reffno = $rowData->reffno;

                              $selqry = "SELECT * FROM fin_loan_collateral_details WHERE flmreffno='$mastr_reffno'";

                              $getresult = mysqli_query($con, $selqry);

                              $tot_rows = mysqli_num_rows($getresult);



                              if ($tot_rows > 0) {

                                 echo "<fieldset id='collateralDiv'>";

                                 echo "<legend class='text-primary' style='font-size:14px;'>Collateral Details : </legend>";



                                 while ($getbgapv = mysqli_fetch_array($getresult)) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                       <div class="table-responsive">
                                          <?php
                                          if ($getbgapv['collateral_type'] == 'FD') {

                                             $fdno_emd = $getbgapv['doc_no'];

                                             $sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));

                                             while ($details = mysqli_fetch_array($sqs)) {

                                                $organisation = $details['orgnist'];

                                                $name = $details['fd_no'];

                                                $amount = $getbgapv['fd_amnt'];

                                                $ramtfd_emd = $getbgapv['rem_fd_namt'];

                                                $usedamt = $getbgapv['fd_used_amnt'];

                                          ?>
                                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                   <tr>
                                                      <th width="11%">Collateral Type</th>
                                                      <th width="11%">Doc No</th>
                                                      <th width="11%">Amount</th>
                                                      <th width="11%">Actual Remaining Amt</th>
                                                      <th width="5%">Used Amount</th>
                                                      <th width="8%">Expiry Date</th>
                                                      <th width="8%">Bank Name</th>
                                                      <th width="8%">Bank Ifsc</th>
                                                      <th width="9%">Status</th>
                                                      <th width="8%">Attach</th>
                                                      <!-- <th width="8%">Action</th> -->
                                                   </tr>
                                                   <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                      <td>
                                                         <div class="loadsub1">
                                                            <input name="secrytpe[]" id="secrytpe" class="form-control" value="FD" readonly>
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <!-- <select name="doc_no[]" id="doc_no" class="form-control" onchange="updateCollateral(this.value,'FD','<?php echo $organisation; ?>')">
                                             <?php
                                                /* if($getbgapv['collateral_type'] == 'FD')
                                                
                                                {
                                                
                                                  $sqs = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id` IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `scnd_stgapv`='2' AND `status`='1' AND `remaingfd_amt` != '0.00' AND `orgnist`='$organisation' ORDER BY `id` DESC") or die(mysqli_error($con));
                                                
                                                  while($allFDS = mysqli_fetch_object($sqs))
                                                
                                                  {?>
                                             
                                                 <option value="<?php echo $fdno_emd;?>" selected> <?php echo $name;?> </option>
                                             
                                                 <option value="">---Select---</option>
                                             
                                                 <option value="<?php echo $allFDS->id;?>"> <?php echo $allFDS->fd_no;?> </option>
                                             
                                                 <option value="2"> FDDEMO002 </option>
                                             
                                               <?php
                                                }
                                                
                                                } */ ?>
                                             
                                             </select> -->
                                                            <input name="doc_no[]" id="doc_no" class="form-control" value="<?php echo $name; ?>" readonly>
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="hidden" name="temptext" id="temptext" value="<?php echo $usedamt; ?>" />
                                                            <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control" placeholder="Amount Used" value="<?php echo $usedamt; ?>" onkeyup="checkValidation();">
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" readonly value="<?php echo $details['bank_ifsc']; ?>">
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                         </div>
                                                      </td>
                                                      <td>
                                                         <div>
                                                            <input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['fd_attch']; ?>">
                                                         </div>
                                                      </td>
                                                      <!-- <td>
                                       <div>
                                       
                                         <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];
                                                                                             ?>','FD','<?php //echo $getbgapv['fdamt_usdg'];
                                                                                                                                    ?>');" style="margin-top: 22px;"> X </button>
                                       
                                       </div>
                                       
                                       </td> -->
                                                   </tr>
                                                </table>
                                             <?php
                                             }
                                          }



                                          if ($getbgapv['collateral_type'] == 'BG') {

                                             //$organisation = $getbgapv['orgnstion'];

                                             $bgno_emd = $getbgapv['doc_no'];

                                             $sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));

                                             while ($details = mysqli_fetch_array($sqs)) {

                                                $name = $details['bgdoc_no'];

                                                $amount = $getbgapv['amtbg_emd'];

                                                $ramtfd_emd = 0.00;

                                                $usedamt = $getbgapv['amtbg_emd'];

                                                $id = $details['id'];
                                             } ?>
                                             <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                <tr>
                                                   <th width="11%">Collateral Type</th>
                                                   <th width="11%">Doc No</th>
                                                   <th width="11%">Amount</th>
                                                   <th width="11%">Actual Remaining Amt</th>
                                                   <th width="5%">Used Amount</th>
                                                   <th width="8%">Expiry Date</th>
                                                   <th width="8%">Bank Name</th>
                                                   <th width="9%">Status</th>
                                                   <th width="8%">Attach</th>
                                                   <!-- <th width="8%">Action</th> -->
                                                </tr>
                                                <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                   <td>
                                                      <div class="loadsub1">
                                                         <?php
                                                         if ($getbgapv['collateral_type'] == 'BG') { ?>
                                                            <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                                               <option value="">---Select---</option>
                                                               <option value="FD">FD</option>
                                                               <option value="BG" selected>BG</option>
                                                               <option value="CSHD">Cash Deposit</option>
                                                               <option value="Others">Others</option>
                                                            </select>
                                                         <?php
                                                         } ?>
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input name="doc_no[]" id="doc_no" class="form-control" value="<?php echo $name; ?>" readonly>
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $getbgapv['expirybd_date']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" readonly value="<?php echo $getbgapv['bg_bnknm']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="bg_attch[]" id="bg_attch" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['bg_attch']; ?>">
                                                      </div>
                                                   </td>
                                                   <!-- <td>
                                       <div>
                                       
                                         <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];
                                                                                             ?>','BG','<?php //echo $getbgapv['amtbg_emd'];
                                                                                                                                    ?>');" style="margin-top: 22px;">X</button>
                                       
                                       </div>
                                       
                                       </td> -->
                                                </tr>
                                             </table>
                                          <?php
                                          }



                                          if ($getbgapv['collateral_type'] == 'CSHD') { ?>
                                             <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                <tr>
                                                   <th width="21%">Collateral Type</th>
                                                   <th width="21%">Doc No</th>
                                                   <th width="21%">Amount</th>
                                                   <th width="21%">Remarks</th>
                                                   <th width="28%">Attach</th>
                                                   <!-- <th width="18%">Action</th> -->
                                                </tr>
                                                <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                   <td>
                                                      <div class="loadsub1">
                                                         <input name="secrytpe[]" id="secrytpe" class="form-control" value="CHSD" readonly>
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="doc_no[]" id="doc_no" class="form-control detailsamt" value="<?php echo $getbgapv['doc_no']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" value="<?php echo $getbgapv['othr_amt']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="remarks[]" id="remarks" class="form-control detailsamt" value="<?php echo $getbgapv['remark_details']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                                                      </div>
                                                   </td>
                                                   <!-- <td>
                                       <div>
                                       
                                         <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];
                                                                                             ?>','others','<?php //echo $getbgapv['othr_amt'];
                                                                                                                                          ?>');" style="margin-top: 22px;">X</button>
                                       
                                       </div>
                                       
                                       </td> -->
                                                </tr>
                                             </table>
                                          <?php
                                          }



                                          if ($getbgapv['collateral_type'] == 'Others') { ?>
                                             <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                <tr>
                                                   <th width="21%">Collateral Type</th>
                                                   <th width="21%">Doc No</th>
                                                   <th width="21%">Amount</th>
                                                   <th width="21%">Remarks</th>
                                                   <th width="28%">Attach</th>
                                                   <!-- <th width="18%">Action</th> -->
                                                </tr>
                                                <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                   <td>
                                                      <div class="loadsub1">
                                                         <input name="secrytpe[]" id="secrytpe" class="form-control" value="Others" readonly>
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="doc_no[]" id="doc_no" class="form-control detailsamt" readonly value="<?php echo $getbgapv['doc_no']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" value="<?php echo $getbgapv['othr_amt']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="text" name="remarks[]" id="remarks" class="form-control detailsamt" value="<?php echo $getbgapv['remark_details']; ?>">
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <div>
                                                         <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                                                      </div>
                                                   </td>
                                                   <!-- <td>
                                       <div>
                                       
                                         <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];
                                                                                             ?>','others','<?php //echo $getbgapv['othr_amt'];
                                                                                                                                          ?>');" style="margin-top: 22px;">X</button>
                                       
                                       </div>
                                       
                                       </td> -->
                                                </tr>
                                             </table>
                                          <?php
                                          } ?>
                                       </div>
                                    </div>
                        <?php
                                 }

                                 echo "</fieldset>";
                              }
                           }
                        } ?>
                        <div class="row col-lg-12 text-center">
                           <?php
                           if (isset($_GET['id'])) {

                           ?>
                              <button type='submit' class='btn btn-success btn-md' name='updatebtn' id='updatebtn'> Update </button>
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
<?php include('../new_footer.php'); ?>
<script language="javascript">
   var existingEmiRows = <?php echo (isset($arrEMIRows) && !empty($arrEMIRows)) ? json_encode($arrEMIRows) : '[]'; ?>;
   var currentBankOptions = <?php echo json_encode($defaultBankOptions ?? '<option value="">--Select--</option>'); ?>;

   function updateGrandTotals() {
      var grandPrinciple = 0;
      var grandInterest = 0;
      var grandTotalEmi = 0;

      $('.row_principle').each(function() {
         var val = parseFloat($(this).val());
         if (!isNaN(val)) grandPrinciple += val;
      });

      $('.row_interest').each(function() {
         var val = parseFloat($(this).val());
         if (!isNaN(val)) grandInterest += val;
      });

      $('.row_total_emi').each(function() {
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

   function calculateTenureEndDate(startDateStr, tenureYears) {
      if (!startDateStr || !tenureYears || isNaN(tenureYears)) return '';
      var parts = startDateStr.split('-');
      if (parts.length !== 3) return '';
      var year = parseInt(parts[0], 10);
      var month = parseInt(parts[1], 10);
      var day = parseInt(parts[2], 10);
      var targetYear = year + parseInt(tenureYears, 10);
      var daysInMonth = new Date(targetYear, month, 0).getDate();
      var targetDay = Math.min(day, daysInMonth);
      var mStr = ('0' + month).slice(-2);
      var dStr = ('0' + targetDay).slice(-2);
      return targetYear + '-' + mStr + '-' + dStr;
   }

   function syncEmiDatesAndValidation(forceOverwrite) {
      var sDate = $('#emistartdate').val();
      var tenure = parseInt($('#emitenure').val(), 10);
      if (sDate) {
         $('#emienddate').attr('min', sDate);
         if (!isNaN(tenure) && tenure > 0) {
            var maxEndDate = calculateTenureEndDate(sDate, tenure);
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
      $tbody.find('tr').each(function() {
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

   $(document).on('input keyup change', '.row_principle, .row_interest', function() {
      var $row = $(this).closest('tr');
      var p = parseFloat($row.find('.row_principle').val()) || 0;
      var intAmnt = parseFloat($row.find('.row_interest').val()) || 0;
      var tot = p + intAmnt;
      $row.find('.row_total_emi').val(tot.toFixed(2));
      updateGrandTotals();
   });

   $(document).on('click', '#btn_copy_first_row', function(e) {
      e.preventDefault();
      var $firstRow = $('#emi_rows_body tr:first');
      if ($firstRow.length === 0) return;

      var princ = $firstRow.find('.row_principle').val();
      var intrst = $firstRow.find('.row_interest').val();
      var tot = $firstRow.find('.row_total_emi').val();

      $('#emi_rows_body tr:gt(0)').each(function() {
         if (princ !== '') $(this).find('.row_principle').val(princ);
         if (intrst !== '') $(this).find('.row_interest').val(intrst);
         if (tot !== '') $(this).find('.row_total_emi').val(tot);
      });

      updateGrandTotals();
   });

   $(document).ready(function() {

      syncEmiDatesAndValidation(false);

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
            success: function(resp) {
               currentBankOptions = resp;
               $('.emipayaccnt').each(function() {
                  var prevVal = $(this).val() || $(this).attr('data-selected-val');
                  $(this).html(resp);
                  if (prevVal) {
                     $(this).val(prevVal);
                  }
               });
            }
         });
      }



      $('#bankdiv, #nbfcdiv, #collateralDiv').hide();



      $('#selinst').on('change', function() {

         var insttype = $('#selinst').val();

         if (insttype != '') {

            if (insttype == 'BANK') {

               $('#bankdiv').show();

               $('#nbfcdiv').hide();



               $('#selnbfcname').prop('selectedIndex', 0);

               $('#nbfclocation').val('');

            }

            if (insttype == 'NBFC') {

               $('#bankdiv').hide();

               $('#nbfcdiv').show();



               $('#selbank').prop('selectedIndex', 0);

               $('#ifsc').val('');

               $('#banklocation').val('');

            }

         }

      });



      var hidrid = $('#hidrid').val();

      var hidcat = $('#hidcat').val();



      if (hidrid != '' && hidcat != '') {

         var insttype = $('#selinst').val();

         if (insttype != '') {

            if (insttype == 'BANK') {

               $('#bankdiv').show();

               $('#nbfcdiv').hide();

            }

            if (insttype == 'NBFC') {

               $('#bankdiv').hide();

               $('#nbfcdiv').show();

            }

         }

      }



      $('#selloancat').on('change', function() {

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



      if (hidrid != '' && hidcat != '') {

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



      $('#emitenure').on("blur change", function() {

         var emitype = $('#emitype').val();

         var noofyear = parseInt($('#emitenure').val(), 10) || 0;



         if (emitype != 'NA' && emitype != '') {

            if (emitype == 'monthly') {

               $('#totemi').val(parseInt(noofyear * 12));

            }

            if (emitype == 'quaterly' || emitype == 'quarterly') {

               var numofyear = (noofyear * 12) / 3;

               $('#totemi').val(parseInt(numofyear));

            }

         } else {

            $('#totemi').val(parseInt(noofyear * 12));

         }

         syncEmiDatesAndValidation(true);
         generateEMIRows();

      });



      $('#emitype').on('change', function() {

         var emitype = $('#emitype').val();

         var noofyear = parseInt($('#emitenure').val(), 10) || 0;



         if (emitype != 'NA' && emitype != '') {

            if (emitype == 'monthly') {

               $('#totemi').val(parseInt(noofyear * 12));

            }

            if (emitype == 'quaterly' || emitype == 'quarterly') {

               var numofyear = (noofyear * 12) / 3;

               $('#totemi').val(parseInt(numofyear));

            }

         }

         syncEmiDatesAndValidation(false);
         generateEMIRows();

      });

      $('#totemi').on('change keyup input', function() {
         generateEMIRows();
      });

      $('#emistartdate').on('change', function() {
         var sDate = $(this).val();
         var eType = $('#emitype').val();

         syncEmiDatesAndValidation(true);

         $('.row_emidate, .emidate').each(function(idx) {
            var newDate = calculateDefaultEmiDate(sDate, idx, eType);
            $(this).val(newDate);
         });
      });

      $('#emienddate').on('change blur', function() {
         var eDate = $(this).val();
         var sDate = $('#emistartdate').val();
         var tenure = parseInt($('#emitenure').val(), 10);
         if (!eDate) return;

         if (sDate && eDate < sDate) {
            alert("EMI End Date cannot be before EMI Start Date (" + sDate + ").");
            var validDate = (tenure > 0) ? calculateTenureEndDate(sDate, tenure) : sDate;
            $(this).val(validDate);
            return;
         }

         if (sDate && !isNaN(tenure) && tenure > 0) {
            var maxEndDate = calculateTenureEndDate(sDate, tenure);
            if (eDate > maxEndDate) {
               alert("EMI End Date cannot be more than tenure (" + tenure + " year(s)). Maximum allowed date is " + maxEndDate + ".");
               $(this).val(maxEndDate);
            }
         }
      });

      $('#frmLoanDetails').on('submit', function(e) {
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
               var maxEndDate = calculateTenureEndDate(sDate, tenure);
               if (eDate > maxEndDate) {
                  alert("EMI End Date cannot be more than tenure (" + tenure + " year(s)). Maximum allowed date is " + maxEndDate + ".");
                  e.preventDefault();
                  $('#emienddate').focus();
                  return false;
               }
            }
         }
      });



      $('#fdamt_usdg').on('keyup', function() {

      });



      $('#selorg').change(function() {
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

            success: function(resp) {

               $('#emipayaccnt').html(resp);
               currentBankOptions = resp;
               $('.emipayaccnt').each(function() {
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
            url: '<?php echo SITE_URL; ?>/basic/finance/fin_loan/ajaxPrjSubprjDtls.php',
            data: {
               org_id: orgid,
               action: 'actionOrganisation'
            },
            dataType: 'json',

            beforeSend: function() {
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

            success: function(data) {
               // Session expired
               if (data.status === 'session_expired') {
                  window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                  return;
               }
               // Reset project dropdown
               $('#prj').empty().append('<option value="">--Select Project--</option>');
               // Projects found
               if (data.status === 'success' && Array.isArray(data.data) && data.data.length > 0) {
                  $.each(data.data, function(index, item) {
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

            error: function(xhr) {
               console.log('Organisation AJAX Error:', xhr.responseText);
               $('#prj').empty().append('<option value="">Error Loading Projects</option>').trigger('change');
            },

            complete: function() {
               $('.erp-loader').html('');
            }
         });
      });

      $('#prj').change(function() {
         var prj = $("#prj").val();
         if (prj == '') {
            $('#subprj').html('<option value="">-- Select Sub Project --</option>');
            return;
         }
         // Fetch projects based on selected organisation 
         $.ajax({
            type: 'POST',
            url: '<?php echo SITE_URL; ?>/basic/finance/fin_loan/ajaxPrjSubprjDtls.php',
            data: {
               prj_id: prj,
               action: 'actionProject'
            },
            dataType: 'json',
            beforeSend: function() {
               $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
            },
            success: function(data) {
               if (data.status === 'session_expired') {
                  window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                  return;
               }
               $('#subprj').empty().append('<option value="">--Select Sub Project--</option>');
               if (data.status === 'success' && Array.isArray(data.data) && data.data.length > 0) {
                  $.each(data.data, function(index, item) {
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
            error: function(xhr) {
               console.log('Project AJAX Error:', xhr.responseText);
               $('#subprj').empty().append('<option value="">Error Loading Sub Projects</option>').trigger('change');
            },
            complete: function() {
               $('.erp-loader').html('');
            }
         });
      });
   });
</script>
<script type="text/javascript">
   $(document).ready(function() {

      var max_fields = 20; //Maximum input boxes allowed

      var wrapper = $(".addDetails"); //Fields wrapper

      var add_button = $(".Addfdtls"); //Add button ID

      var x = 1; //initlal text box count

      var a = 1;



      $(add_button).click(function(e) { //on add input button click

         e.preventDefault();

         var secrytpe = $(".secrytpe").val();

         var selorg = $("#selorg").val();



         if (selorg != '' && secrytpe != '') {

            if (x < max_fields) { //max input box allowed

               x++; //text box increment

               a++;



               $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4" id="hdslct"><div class="form-group"><label for="CollateralType">Collateral Type</label><select name="secrytpe[]" id="secrytpe' + x + '" data-id="' + x + '" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="BG">BG</option><option value="CSHD">Cash Deposit</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn" id="' + a + '" >X</button><div id="getdetails' + x + '" ></div></div>');



               $(".secrytpe").change(function() {

                  var b = $(this).data('id');

                  var secrytpe = $("#secrytpe" + b).val();

                  if (secrytpe != "" && selorg != "") {

                     $('#getdetails' + b).load('fin_loan/getcollateral.php?secrytpe=' + secrytpe + '&id=' + b + '&organisation=' + selorg).fadeIn('fast');

                  }

               });

            } else {

               alert('Maximum ' + max_fields + ' security are allowed.');

            }

         }



         if (selorg == '') {

            alert('Organization is not selected');

            $('#selorg').css("border", "1px solid #ec1313");

            $('#selorg').focus();

            $("#secrytpe").val('');

         } else if (secrytpe == '' || secrytpe == 'null') {

            $("#secmsg").html("Please Select Collateral Type");

            $("#errorsec").show().delay(3000).fadeOut();

            $('#secrytpe').css("border", "1px solid #ec1313");

            $('#secrytpe').focus();

            $('#selorg').css("border", "1px solid #ccc");

         }

         var a = 1;

         $(wrapper).on("click", ".remove_crdgn", function(e) {

            e.preventDefault();

            var id = parseInt($(this).attr('id'));

            $(this).parent('#append').remove();
            x--;

            a--;



            var sumtolv = 0;

            $(".tolval").each(function() {

               sumtolv += +$(this).val();

            });

            $(".totl_amnt").val(sumtolv.toFixed(2));



         });

      });



      $(".secrytpe").change(function() {

         var secrytpe = $("#secrytpe").val();

         var selorg = $("#selorg").val();



         if (secrytpe != "" && selorg != "") {

            $('.getdetails').load('fin_loan/getcollateral.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + selorg).fadeIn('fast');

         }

         if (secrytpe == "" || selorg == '') {

            //if(secrytpe == ""){

            $("#secmsg").html("Please Select Collateral Type");

            $("#errorsec").show().delay(3000).fadeOut();

            $('#secrytpe').css("border", "1px solid #ec1313");

            $('#secrytpe').focus();



            $('.getdetails').empty();

            $("#totl_amnt").val(0);

         } else {

            $('#secrytpe').css("border", "1px solid #ccc");

         }

      });



      $("#selorg").change(function() {

         var secrytpe = $("#secrytpe").val();

         var selorg = $("#selorg").val();



         if (secrytpe != "" && selorg != "") {

            $('.getdetails').load('fin_loan/getcollateral.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + selorg).fadeIn('fast');

         }

      });

   });



   /* function setmatvalue(){
   
     $('select[name="doc_no[]"]').change(function(){
   
       alert('hi');
   
       var used = new Set;
   
       $('.doc_no').each(function (){
   
         var reset = false;
   
         $('option', this).each(function (){
   
           var hide = used.has($(this).text());
   
           if (hide && $(this).is(':selected')) reset = true;
   
           $(this).prop('hidden', hide);
   
         });
   
         if (reset) $('option:not([hidden]):first', this).prop('selected', true);  
   
         if($('option:selected', this).text()!='--select--'){
   
           used.add($('option:selected', this).text());
   
         }
   
       });
   
     }).trigger('change'); // run at load
   
   } */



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

   $(document).on("keyup", "input[type='text']", function() {

      var sumtolv = 0;

      $(".tolval").each(function() {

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

