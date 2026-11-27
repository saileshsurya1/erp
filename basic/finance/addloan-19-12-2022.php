<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
include "fin_loan/clsLoan.php";
$objLoan = new clsLoan($con);

# Block to Insert Data
if(isset($_POST['savebtn']))
{
  $org = mysqli_real_escape_string($con, $_POST['selorg']);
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
  $emiinterest = mysqli_real_escape_string($con, $_POST['emiinterest']);
  $emiamount = mysqli_real_escape_string($con, $_POST['emiamount']);
  $totinterest = mysqli_real_escape_string($con, $_POST['totinterest']);
  $emipayaccnt = mysqli_real_escape_string($con, $_POST['emipayaccnt']);
  $paymentmode = mysqli_real_escape_string($con, $_POST['paymentmode']);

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
  if($totRows==0){
    $totRows = 1;
  }else{
    $totRows = $totRows + 1;
  }
  $reffno = "LDLS".$currdate.$totRows;

  $masterInsert = "INSERT INTO fin_loan_master(reffno,orgid,loan_category,loan_type,inst_type,bankname,bankifsc,banklocation,nbfcname,
                nbfclocation,loan_accntno,rcvamnt,sancdate,loanamnt,deductionamnt,processfee,insrncamnt,refundamnt,otheramnt,
                totalamnt,createdon,approvaldate,approvalstatus,status,userid)
                VALUES('$reffno','$org','$loancat','$loantype','$inst','$bankname','$bankifsc','$banklocation','$nbfcname','$nbfclocation','$loanaccno',
                '$receivedamount','$sanctiondate','$loanamount','$deductionamount','$processingfee','$insurancefee','$refundableamount','$otheramount',
                '$totalamount','$createdon','$approvaldate','$approvalstatus','$status','$userid')";

  $masterEMI = "INSERT INTO fin_loan_emi_details(flmreffno,tenure,noofemi,emi_type,emi_startdate,emi_enddate,intrst_rate,emi_amount,
            total_interest,emi_pay_accnt,emi_paymode,createdon,approvaldate,approvalstatus,status,userid)
            VALUES('$reffno','$emitenure','$totemi','$emitype','$emistartdate','$emienddate','$emiinterest','$emiamount','$totinterest','$emipayaccnt',
            '$paymentmode','$createdon','$approvaldate','$approvalstatus','$status','$userid')";

  if($approvalstatus==0){
    $remarks = "Raised";
  }

  $approveStatus = "INSERT INTO fin_loan_approval_details(flmreffno,createdon,approvaldate,approvalstatus,status,remarks,userid)
              VALUES('$reffno','$createdon','$approvaldate','$approvalstatus','$status','$remarks','$userid')";

  # Collateral Data Details
  
  if($loancat=='SECURED'){
    $totalcolat = count($_POST['secrytpe']);

    for($i = 0; $i < $totalcolat; $i++)
    {
      if($_POST['secrytpe'][$i]!="")
      {
        $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]); 
        $userid = $_SESSION['ERP_SESS_ID'];
        $createdon = date('Y-m-d H:i:s');
        $create_on = date('Y-m-d');

        if($_POST['secrytpe'][$i] == "FD")
        {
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

          $remFDAmount = $fd_amnt-$fd_used_amnt;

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

        if($_POST['secrytpe'][$i] == "BG")
        {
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

        if($_POST['secrytpe'][$i] =="CSHD")
        {
          $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
          $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
          $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
          $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);

          if($_FILES['attach_file']['name'][$i]!=''){
            $image = $_FILES['attach_file']['name'][$i]; 
            //$imageArr = explode('.',$image);
            $rand = $reffno;
            $filename = $rand.$image;
            $uploadPath = "fin_loan/uploads/".$filename;
            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$uploadPath);
          }
          else{
            $filename = "";
          }
          $sql4 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
              VALUES('$reffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";
         
          $insqry = mysqli_query($con,$sql4);
        }

        if($_POST['secrytpe'][$i] =="Others")
        {
          $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
          $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
          $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
          $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);

          if($_FILES['attach_file']['name'][$i]!=''){
            $image = $_FILES['attach_file']['name'][$i];
            //$imageArr = explode('.',$image);
            $rand = $reffno;
            //$filename = $rand.'.'.$imageArr[1];
            $filename = $rand.$image;
            $uploadPath = "fin_loan/uploads/".$filename;
            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$uploadPath);
          }
          else{
            $filename = "";
          }

          $sql3 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
              VALUES('$reffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";
          $insqry = mysqli_query($con,$sql3);
        }
      }
    }
  }

  $sqlMaster = mysqli_query($con, $masterInsert);
  $inserted_id = mysqli_insert_id($con);
  $sqlEMI = mysqli_query($con, $masterEMI);
  $sqlApprove = mysqli_query($con, $approveStatus);

  if($sqlMaster && $sqlEMI && $sqlApprove){
    
    //=========Work Flow Notification implemented on 19-09-2022============
    $created_on = date('Y-m-d H:i:s');

    $key_usec = "usec";
    $key_sec = "sec";

    if($key_usec=="usec"){
      $page_url = "finance/viewloandetails.php?id=$inserted_id&key=$key_usec&s=maprv";
    }
    if($key_sec=="sec"){
      $page_url = "finance/viewloandetails.php?id=$inserted_id&key=$key_sec&s=maprv";
    }

    $type_name = "Term Loan processing"; 
    //$msg = $type_name." ".$reffno." is Pending for Approval";
    $msg = "Term Loan A/C No:".$loanaccno." of Rs.".$loanamount." from:".$src_name." is pending for approval";
    $apprv_id = "43";
    
    saveNotice($con, $inserted_id, $type_name, $reffno, $page_url, '', $msg, $apprv_id, $userid, $created_on);      
    //=========Work Flow Notification============

    echo "<script> alert('Record Saved Successfully.') </script>";
    echo "<script> window.location.href='mngloan.php'</script>";
  }
  else{
    echo "<script> alert('Record Not Saved. Try Again.') </script>";
    echo "<script> window.location.href='mngloan.php'</script>";
  }
}

# Block to Update Data
if(isset($_POST['updatebtn'])){
  date_default_timezone_set("Asia/Calcutta");

  $rowid = mysqli_real_escape_string($con, $_POST['hidrid']);
  $loan_cat = mysqli_real_escape_string($con, $_POST['hidcat']);
  $hidreffno = mysqli_real_escape_string($con, $_POST['hidrefno']);

  $org = mysqli_real_escape_string($con, $_POST['selorg']);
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
  $emiinterest = mysqli_real_escape_string($con, $_POST['emiinterest']);
  $emiamount = mysqli_real_escape_string($con, $_POST['emiamount']);
  $totinterest = mysqli_real_escape_string($con, $_POST['totinterest']);
  $emipayaccnt = mysqli_real_escape_string($con, $_POST['emipayaccnt']);
  $paymentmode = mysqli_real_escape_string($con, $_POST['paymentmode']);

  # Common Datas
  $approvaldate = "null";
  $approvalstatus = "0";
  $status = "1";
  $userid = $_SESSION['ERP_SESS_ID'];
  # -----------------------------------

  # Code to Update fin_loan_master Table
  $UpdateLoanMaster = "UPDATE fin_loan_master SET
                reffno = '$hidreffno', orgid = '$org', loan_category = '$loancat', loan_type = '$loantype', inst_type = '$inst', bankname = '$bankname', 
                bankifsc = '$bankifsc', banklocation = '$banklocation', nbfcname = '$nbfcname', nbfclocation = '$nbfclocation', loan_accntno = '$loanaccno', 
                rcvamnt = '$receivedamount', sancdate = '$sanctiondate', loanamnt  = '$loanamount', deductionamnt = '$deductionamount',
                processfee = '$processingfee', insrncamnt = '$insurancefee', refundamnt = '$refundableamount', otheramnt = '$otheramount', 
                totalamnt = '$totalamount', approvaldate = '$approvaldate', approvalstatus = '$approvalstatus', status = '$status', userid = '$userid'
                WHERE id='$rowid' AND reffno='$hidreffno'";

  # Code to Update fin_loan_emi_details Table
  $UpdateLoanEMI = "UPDATE fin_loan_emi_details SET
                flmreffno = '$hidreffno', tenure = '$emitenure', noofemi = '$totemi', emi_type = '$emitype', emi_startdate = '$emistartdate',
                emi_enddate = '$emienddate', intrst_rate = '$emiinterest', emi_amount = '$emiamount', total_interest = '$totinterest', 
                emi_pay_accnt = '$emipayaccnt', emi_paymode = '$paymentmode', approvaldate = '$approvaldate', approvalstatus = '$approvalstatus', 
                status = '$status', userid = '$userid'
                WHERE flmreffno='$hidreffno'";

  if($loan_cat=='sec' && $loancat=='SECURED')
  {
    //$secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][0]);

    //if($secrytpe!='' || $secrytpe==null)
    //{
      $totalcolat = count($_POST['secrytpe']);

      $delCollatSql = "DELETE FROM fin_loan_collateral_details WHERE flmreffno='$hidreffno'";
      $ifdel = mysqli_query($con, $delCollatSql);
    
      # Insert Collateral Details Again
      if($ifdel)
      {
        for($i = 0; $i < $totalcolat; $i++)
        {
          if($_POST['secrytpe'][$i]!="")
          {
            $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]); 
            $userid = $_SESSION['ERP_SESS_ID'];
            $createdon = date('Y-m-d H:i:s');

            if($_POST['secrytpe'][$i] == "FD")
            {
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

            if($_POST['secrytpe'][$i] == "BG")
            {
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

            if($_POST['secrytpe'][$i] =="CSHD")
            {
              $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
              $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
              $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
              $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);

              if($_FILES['attach_file']['name'][$i]!=''){
                $image = $_FILES['attach_file']['name'][$i]; 
                //$imageArr = explode('.',$image);
                $rand = $hidreffno;
                $filename = $rand.$image;
                $uploadPath = "fin_loan/uploads/".$filename;
                $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$uploadPath);
              }
              else{
                $filename = "";
              }
              $sql4 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$hidreffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";
            
              $insqry = mysqli_query($con,$sql4);
            }

            if($_POST['secrytpe'][$i] =="Others")
            {
              $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
              $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
              $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
              $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);

              if($_FILES['attach_file']['name'][$i]!=''){
                $image = $_FILES['attach_file']['name'][$i];
                //$imageArr = explode('.',$image);
                $rand = $hidreffno;
                //$filename = $rand.'.'.$imageArr[1];
                $filename = $rand.$image;
                $uploadPath = "fin_loan/uploads/".$filename;
                $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$uploadPath);
              }
              else{
                $filename = "";
              }

              $sql3 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,othr_amt,attach_file,remark_details,createdon,approvaldate,approvalstatus,status,userid)
                  VALUES('$hidreffno','$collat_type','$othr_no','$othr_amt','$filename','$remark','$createdon','$approvaldate','$approvalstatus','$status','$userid')";
              $insqry = mysqli_query($con,$sql3);
            }
          }
        }
      }
    //}
  }
  
  $UpdateMaster = mysqli_query($con, $UpdateLoanMaster);
  $UpdateEMI = mysqli_query($con, $UpdateLoanEMI);

  if($UpdateMaster && $UpdateEMI){
    echo "<script> alert('Record Updated Successfully.') </script>";
    echo "<script> window.location.href='mngloan.php'</script>";
  }
  else{
    echo "<script> alert('Record Not Updated. Try Again.') </script>";
    echo "<script> window.location.href='mngloan.php'</script>";
  }
}


if(isset($_GET['id'])){
  $row_id = $_GET['id'];
  $setsqlmstr = mysqli_query($con, "SELECT * FROM `fin_loan_master` WHERE `id`='$row_id'");
  $rowData = mysqli_fetch_object($setsqlmstr);

  $mastr_reffno = $rowData->reffno;
  $setsqlemi = mysqli_query($con, "SELECT * FROM `fin_loan_emi_details` WHERE `flmreffno`='$mastr_reffno'");
  $rowEMIData = mysqli_fetch_object($setsqlemi);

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

<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
    
      <title>Loan : Suryam Group</title>

      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">

      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">

      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">

      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">

      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!-- <script src="../js/bootstrap.min.js"></script> -->

      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"></script>

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
        $(document).ready(function() { 
          startclock ();
        });
      </script>

      <style type="text/css">
        .error{color:red;}
      </style>
    </head>

    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once('../header.php'); // include Header Portion ?>   
          <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>

        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-11">
              <h5 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Loan Details :"; } else { echo "Add Loan Details" ;} ?></h5>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-1"> <a href="mngloan.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a> </div>
          </div>

          <div class="row jumbotron" style="padding:10px;">
            <form method="post" id="frmLoanDetails" action="" enctype="multipart/form-data"> <!--fin_loan/addLoanController.php-->

            <input type="hidden" name="hidrid" id="hidrid" value="<?php if(isset($_GET['id'])){echo $row_id;}?>" readonly /> 
            <input type="hidden" name="hidcat" id="hidcat" value="<?php if(isset($_GET['id'])){echo $loan_cat;}?>" readonly />
            <input type="hidden" name="hidrefno" id="hidrefno" value="<?php if(isset($_GET['id'])){echo $mastr_reffno;}?>" readonly />

            <input type="hidden" name="hidsrctype" id="hidsrctype" readonly /> 

              <fieldset>
                <legend class="text-primary" style="font-size:14px;">Basic Info : </legend>
                <div class="row col-lg-12">

                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="Organization"> Select Organization </label>
                      <select name="selorg" id="selorg" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php
                        if(isset($_GET['id'])){
                          $query = "SELECT id, organisation FROM `prj_organisation` WHERE `status`='1' AND id='$rowData->orgid'";
                          $selected = "selected";
                        }else{
                          $query = "SELECT id, organisation FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC";
                          $selected = "";
                        }
                        
                        $getdata = mysqli_query($con, $query);
                        $numrows = mysqli_num_rows($getdata);
                        if($numrows > 0){
                          while($orgData = mysqli_fetch_object($getdata)){
                            $orgid = $orgData->id;
                            $orgname = $orgData->organisation;
                            echo "<option value='$orgid' $selected> $orgname </option>";
                          }
                        }else{
                          echo "<option value=''> Not Available </option>";
                        }?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="loancategory"> Loan Category  </label>
                      <select name="selloancat" id="selloancat" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php
                        if(isset($_GET['id'])){
                          echo "<option value='$rowData->loan_category' selected>$rowData->loan_category</option>";
                        }else{
                          echo "<option value='SECURED'>Secured</option>";
                          echo "<option value='UNSECURED'>Unsecured</option>";
                        }?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="loantype"> Loan Type </label>
                      <select name="selloantype" id="selloantype" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php
                        if(isset($_GET['id'])){
                          echo "<option value='$rowData->loan_type' selected>$rowData->loan_type</option>";
                        }else{
                          echo "<option value='TL'>Term Loan</option>";
                          echo "<option value='WC' disabled>Working Capital</option>";
                        }?>
                      </select>
                    </div>
                  </div>

                </div>
              </fieldset>

              <fieldset> 
                <legend class="text-primary" style="font-size:14px;"> Term Loan : <span class="text-warning"> [ Basic Information ] </span> </legend> 
                
                <div class="row col-lg-12">
                  
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="institutiontype"> Institution Type </label>
                      <select name="selinst" id="selinst" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php
                        if(isset($_GET['id'])){
                          echo "<option value='$rowData->inst_type' selected>$rowData->inst_type</option>";
                        }else{
                          echo "<option value='BANK'>Bank</option>";
                          echo "<option value='NBFC'>NBFC</option>";
                        }?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4" id="bankdiv">
                    <div class="form-group">
                      <label for="Bankname"> Bank Name </label>
                      <select name="selbank" id="selbank" class="form-control" onchange="getSrcName()">
                        <?php
                        if(isset($_GET['id'])){
                          $bnk_name = $rowData->bankname;
                          if($bnk_name!="NA"){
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
                        if($numrows > 0){
                          while($bankdata = mysqli_fetch_object($fetchData)){
                            echo "<option value='$bankdata->id'> $bankdata->bankname </option>";
                          }
                        }else{
                          echo "<option value=''> Not Available </option>";
                        }?>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label for="ifsccode">IFSC Code</label>
                      <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC Code" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $rowData->bankifsc; } ?>" />
                    </div>
                    
                    <div class="form-group">
                      <label for="location">Location</label>
                      <input type="text" class="form-control" name="banklocation" id="banklocation" placeholder="Branch Location" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $rowData->banklocation; } ?>" />
                    </div>
                  </div>

                  <div class="col-lg-4" id="nbfcdiv">
                    <div class="form-group">
                      <label for="nbfcname"> NBFC Name </label>
                      <select name="selnbfcname" id="selnbfcname" class="form-control" onchange="getSrcName()">
                        <?php
                        if(isset($_GET['id'])){
                          $nbfc_name = $rowData->nbfcname;
                          if($nbfc_name!="NA"){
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
                        if($numrows > 0){
                          while($nbfcdata = mysqli_fetch_object($fetchData)){
                            echo "<option value='$nbfcdata->id'> $nbfcdata->nbfcname </option>";
                          }
                        }else{
                          echo "<option value=''> Not Available </option>";
                        }?>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label for="location">Location</label>
                      <input type="text" class="form-control" name="nbfclocation" id="nbfclocation" placeholder="Location" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $rowData->nbfclocation; } ?>" />
                    </div>
                  </div>

                </div>
              </fieldset>

              <fieldset>
                <legend class="text-primary" style="font-size:14px;">Loan Details : </legend>
                <div class="row col-lg-12">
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
                            <input type="text" class="form-control" name="loanaccno" id="loanaccno" placeholder="Loan A/C No" autocomplete="off" value="<?php if(isset($_GET['id'])){ echo $rowData->loan_accntno;} ?>" required />
                          </td>

                          <td>
                            <input type="number" class="form-control" name="receivedamount" id="receivedamount" placeholder="Received Amount" min="0" pattern="[0-9]*" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){ echo $rowData->rcvamnt;} ?>" required />
                          </td>

                          <td>
                            <input type="date" class="form-control" name="sanctiondate" id="sanctiondate" placeholder="dd-mm-yyyy" autocomplete="off" autocomplete="off" value="<?php if(isset($_GET['id'])){ echo $rowData->sancdate;} ?>" required />
                          </td>

                          <td>
                            <input type="number" class="form-control" name="loanamount" id="loanamount" placeholder="Loan Amount" min="0" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){ echo $rowData->loanamnt;} ?>" required />
                          </td>

                          <td>
                            <input type="text" class="form-control" name="deductionamount" id="deductionamount" placeholder="Deduction Amount" autocomplete="off" value="<?php if(isset($_GET['id'])){ echo $rowData->deductionamnt;} ?>" readonly />
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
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
                            <input type="number" class="form-control" name="processingfee" id="processingfee" placeholder="Processing Fee" min="0" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){ echo $rowData->processfee;} ?>" required onkeyup="totDeduction()" />
                          </td>

                          <td>
                            <input type="number" class="form-control" name="insurancefee" id="insurancefee" placeholder="Insurance Amount" min="0" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){ echo $rowData->insrncamnt;} ?>" required onkeyup="totDeduction()" />
                          </td>

                          <td>
                            <input type="number" class="form-control" name="refundableamount" id="refundableamount" placeholder="Refundable Amount" min="0" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){ echo $rowData->refundamnt;} ?>" required onkeyup="totDeduction()" />
                          </td>

                          <td>
                            <input type="number" class="form-control" name="otheramount" id="otheramount" placeholder="Other Amount" min="0" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){ echo $rowData->otheramnt;} ?>" required onkeyup="totDeduction()" />
                          </td>

                          <td>
                            <input type="number" class="form-control" name="totalamount" id="totalamount" placeholder="Total Amount" min="0" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $rowData->totalamnt;} ?>" readonly />
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </fieldset>

              <fieldset>
                <legend class="text-primary" style="font-size:14px;">EMI Details : </legend>
                <div class="row col-lg-12">
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <tbody>
                        <tr>
                          <td>Tenure (in years)</td>
                          <td>
                            <input type="number" class="form-control" name="emitenure" id="emitenure" min="1" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $rowEMIData->tenure;}?>" required />
                          </td>

                          <td>EMI Type</td>
                          <td>
                            <select name="emitype" id="emitype" class="form-control" required>
                              <?php
                              if(isset($_GET['id'])){?>
                                <option value='<?php echo $rowEMIData->emi_type;?>'> <?php echo ucfirst($rowEMIData->emi_type);?> </option>
                              <?php }?>
                              <option value="">--Select--</option>
                              <option value='monthly'>Monthly</option>
                              <option value='quaterly'>Quaterly</option>
                            </select>
                          </td>

                          <td>EMI Start Date</td>
                          <td>
                            <input type="date" class="form-control" name="emistartdate" id="emistartdate" value="<?php if(isset($_GET['id'])){echo $rowEMIData->emi_startdate;}?>" required />
                          </td>

                          <td>EMI End Date</td>
                          <td><input type="date" class="form-control" name="emienddate" id="emienddate" value="<?php if(isset($_GET['id'])){echo $rowEMIData->emi_enddate;}?>" required /></td>
                        </tr>

                        <tr>
                          <td>No. of EMI</td>
                          <td><input type="text" class="form-control" name="totemi" id="totemi" value="<?php if(isset($_GET['id'])){echo $rowEMIData->noofemi;}?>" readonly required /></td>

                          <td>Rate of Interest</td>
                          <td>
                            <input type="number" class="form-control" name="emiinterest" id="emiinterest" min="1" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){echo $rowEMIData->intrst_rate;}?>" required />
                          </td>

                          <td>EMI Amount</td>
                          <td>
                            <input type="number" class="form-control" name="emiamount" id="emiamount" min="1" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){echo $rowEMIData->emi_amount;}?>"required />
                          </td>

                          <td>Total Interest</td>
                          <td>
                            <input type="text" class="form-control" name="totinterest" id="totinterest" autocomplete="off" step=".01" value="<?php if(isset($_GET['id'])){echo $rowEMIData->total_interest;}?>" required />
                          </td>
                        </tr>

                        <tr>
                          <td>EMI Payment Account</td>
                          <td>
                            <select name="emipayaccnt" id="emipayaccnt" class="form-control" required>
                              <?php 
                              if(isset($_GET['id'])){
                                $emibankid = $rowEMIData->emi_pay_accnt;
                                $orgzid = $rowData->orgid;

                                $sqll = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE id='$emibankid'";
                                $fetchUpdtemibnk = mysqli_query($con, $sqll);
                                $updtemibankdata = mysqli_fetch_object($fetchUpdtemibnk);
                                echo "<option value='$updtemibankdata->id'>$updtemibankdata->bnkname-$updtemibankdata->branch ($updtemibankdata->accnum)</option>";
                              }?>
                              <option value=''>--Select--</option>
                              <?php
                              $sqlqry = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE orgname='$orgzid'";
                              $rslt = mysqli_query($con, $sqlqry);
                              $num_rows = mysqli_num_rows($rslt);
                              if($num_rows > 0){
                                while($bnkdatas = mysqli_fetch_object($rslt)){
                                  $bankid = $bnkdatas->id;
                                  $bankname = $bnkdatas->bnkname;
                                  $branchname = $bnkdatas->branch;
                                  $accntnum = $bnkdatas->accnum;
                                  echo "<option value='$bankid'>$bankname - $branchname ($accntnum)</option>";
                                }
                              }?>
                            </select>
                          </td>

                          <td>Payment Mode</td>
                          <td>
                            <select name="paymentmode" id="paymentmode" class="form-control" required>
                              <?php
                              if(isset($_GET['id'])){
                                echo "<option value='$rowEMIData->emi_paymode'>$rowEMIData->emi_paymode</option>";
                              }?>
                              <option value="">--Select--</option>
                              <option value='AutoPay'>Auto Payment</option>
                              <option value='ManualPay'>Manual Payment</option>
                            </select>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </fieldset>

              <?php
              if(!isset($_GET['id']))
              {?>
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
                      <div  class="form-group">
                        <label for="totl_amnt">Total Amount</label>
                        <input type="text" name="totl_amnt" id="totl_amnt" value="<?php if(isset($_GET['id']) && isset($_GET['key'])){$loan_cat=$_GET['key'];if($loan_cat=='sec'){}}?>" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                        <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                          <strong style="color:red;font-size: 14px;" id="totlamntmsg"></strong>
                        </div>
                      </div>
                    </div>

                  </div>
                </fieldset>
              <?php
              }

              if(isset($_GET['id']) && isset($_GET['key'])){
                $loan_cat = $_GET['key'];
                if($loan_cat=='sec')
                {
                  $mastr_reffno = $rowData->reffno;
                  $selqry = "SELECT * FROM fin_loan_collateral_details WHERE flmreffno='$mastr_reffno'";
                  $getresult = mysqli_query($con, $selqry);
                  $tot_rows = mysqli_num_rows($getresult);

                  if($tot_rows > 0)
                  {
                    echo "<fieldset id='collateralDiv'>";
                    echo "<legend class='text-primary' style='font-size:14px;'>Collateral Details : </legend>";

                    while($getbgapv = mysqli_fetch_array($getresult))
                    {?>
                      <div class="col-lg-12">
                        <div class="table-responsive">
                          <?php 
                          if($getbgapv['collateral_type'] == 'FD')
                          {
                            $fdno_emd = $getbgapv['doc_no'];
                            $sqs = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                            while($details = mysqli_fetch_array($sqs))
                            {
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

                                <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                  <td>
                                    <div class="loadsub1">
                                      <input name="secrytpe[]" id="secrytpe" class="form-control" value="FD" readonly>
                                    </div>
                                  </td>

                                  <td>
                                    <div>
                                      <!-- <select name="doc_no[]" id="doc_no" class="form-control" onchange="updateCollateral(this.value,'FD','<?php echo $organisation;?>')">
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
                                        } */?>
                                      </select> -->
                                      <input name="doc_no[]" id="doc_no" class="form-control" value="<?php echo $name;?>" readonly>
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd;?>">
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="hidden" name="temptext" id="temptext" value="<?php echo $usedamt;?>" />
                                      <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control" placeholder="Amount Used"  value="<?php echo $usedamt; ?>" onkeyup="checkValidation();">
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="text" name="bank_name[]" id="bank_name" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control"  placeholder="Bank IFSC" readonly value="<?php echo $details['bank_ifsc']; ?>">
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="text" name="status[]" id="status" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                    </div>
                                  </td>
                                  
                                  <td>
                                    <div>
                                      <input type="text" name="attach_file[]" id="attach_file" class="form-control"  placeholder="Attach File" readonly value="<?php echo $details['fd_attch']; ?>">
                                    </div>
                                  </td>
                                  
                                  <!-- <td>
                                    <div>
                                      <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];?>','FD','<?php //echo $getbgapv['fdamt_usdg'];?>');" style="margin-top: 22px;"> X </button>
                                    </div>
                                  </td> -->
                                </tr>
                              </table>
                            <?php
                            }
                          }
                          
                          if($getbgapv['collateral_type'] == 'BG')
                          {
                            //$organisation = $getbgapv['orgnstion'];
                            $bgno_emd = $getbgapv['doc_no'];
                            $sqs = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));
                            while($details = mysqli_fetch_array($sqs))
                            {
                              $name = $details['bgdoc_no'];
                              $amount = $getbgapv['amtbg_emd'];
                              $ramtfd_emd = 0.00;
                              $usedamt = $getbgapv['amtbg_emd'];
                              $id = $details['id'];
                            }?>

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

                              <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                <td>
                                  <div class="loadsub1">
                                    <?php
                                    if($getbgapv['collateral_type'] == 'BG')
                                    {?>
                                      <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                        <option value="">---Select---</option>
                                        <option value="FD">FD</option>
                                        <option value="BG" selected>BG</option>
                                        <option value="CSHD">Cash Deposit</option>
                                        <option value="Others">Others</option>
                                      </select>
                                    <?php
                                    }?>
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
                                    <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd;?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div>
                                    <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div>
                                    <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $getbgapv['expirybd_date']; ?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div>
                                    <input type="text" name="bank_name[]" id="bank_name" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $getbgapv['bg_bnknm']; ?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div>
                                    <input type="text" name="status[]" id="status" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div>
                                    <input type="text" name="bg_attch[]" id="bg_attch" class="form-control"  placeholder="Attach File" readonly value="<?php echo $details['bg_attch']; ?>">
                                  </div>
                                </td>
                                
                                <!-- <td>
                                  <div>
                                    <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];?>','BG','<?php //echo $getbgapv['amtbg_emd'];?>');" style="margin-top: 22px;">X</button>
                                  </div>
                                </td> -->
                              </tr>
                            </table>
                          <?php 
                          }
                          
                          if($getbgapv['collateral_type'] == 'CSHD')
                          {?>
                            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                              <tr>
                                <th width="21%">Collateral Type</th>
                                <th width="21%">Doc No</th>
                                <th width="21%">Amount</th>
                                <th width="21%">Remarks</th>
                                <th width="28%">Attach</th>
                                <!-- <th width="18%">Action</th> -->
                              </tr>

                              <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                
                                <td>
                                  <div class="loadsub1">
                                    <input name="secrytpe[]" id="secrytpe" class="form-control" value="CHSD" readonly>
                                  </div>
                                </td>
                              
                                <td>
                                  <div>
                                    <input type="text"  name="doc_no[]" id="doc_no" class="form-control detailsamt" value="<?php echo $getbgapv['doc_no'];?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div> 
                                    <input type="text"  name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" value="<?php echo $getbgapv['othr_amt'];?>">
                                  </div>
                                </td>

                                <td>
                                  <div> 
                                    <input type="text"  name="remarks[]" id="remarks" class="form-control detailsamt" value="<?php echo $getbgapv['remark_details'];?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div>
                                    <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                                  </div>
                                </td>
                                
                                <!-- <td>
                                  <div>
                                    <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];?>','others','<?php //echo $getbgapv['othr_amt'];?>');" style="margin-top: 22px;">X</button>
                                  </div>
                                </td> -->
                              </tr>
                            </table>
                          <?php 
                          }
                          
                          if($getbgapv['collateral_type'] == 'Others')
                          {?>
                            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                              <tr>
                                <th width="21%">Collateral Type</th>
                                <th width="21%">Doc No</th>
                                <th width="21%">Amount</th>
                                <th width="21%">Remarks</th>
                                <th width="28%">Attach</th>
                                <!-- <th width="18%">Action</th> -->
                              </tr>

                              <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                <td>
                                  <div class="loadsub1">
                                    <input name="secrytpe[]" id="secrytpe" class="form-control" value="Others" readonly>
                                  </div>
                                </td>
                                
                                <td>
                                  <div>
                                    <input type="text" name="doc_no[]" id="doc_no" class="form-control detailsamt" readonly value="<?php echo $getbgapv['doc_no'];?>">
                                  </div>
                                </td>
                                
                                <td>
                                  <div> 
                                    <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" value="<?php echo $getbgapv['othr_amt'];?>">
                                  </div>
                                </td>

                                <td>
                                  <div> 
                                    <input type="text" name="remarks[]" id="remarks" class="form-control detailsamt" value="<?php echo $getbgapv['remark_details'];?>">
                                  </div>
                                </td>

                                <td>
                                  <div>
                                    <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                                  </div>
                                </td>
                                
                                <!-- <td>
                                  <div>
                                    <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id'];?>','others','<?php //echo $getbgapv['othr_amt'];?>');" style="margin-top: 22px;">X</button>
                                  </div>
                                </td> -->
                              </tr>
                            </table>
                          <?php 
                          }?>
                        </div>
										  </div>
                    <?php
                    }
                    echo "</fieldset>";
                  }
                }
              }?>

              <div class="row col-lg-12 text-center">
                <?php
                if(isset($_GET['id'])){
                ?>
                  <button type='submit' class='btn btn-success btn-md' name='updatebtn' id='updatebtn'> Update </button>
                <?php
                }
                else{
                ?>
                  <button type='submit' class='btn btn-success btn-md' name='savebtn' id='savebtn'> Save </button>
                <?php
                }?>
              </div>

            </form>
          </div>

        </div> 
        <?php require_once('../footer.php'); ?>
      </div>

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <!-- <script src="../js/emdsection.js"></script> -->
    </body>

    <script language="javascript">
     
      $(document).ready(function(){

        $('#bankdiv, #nbfcdiv, #collateralDiv').hide();

        $('#selinst').on('change', function(){
          var insttype = $('#selinst').val();
          if(insttype!=''){
            if(insttype=='BANK'){
              $('#bankdiv').show();
              $('#nbfcdiv').hide();

              $('#selnbfcname').prop('selectedIndex',0);
              $('#nbfclocation').val('');
            }
            if(insttype=='NBFC'){
              $('#bankdiv').hide();
              $('#nbfcdiv').show();

              $('#selbank').prop('selectedIndex',0);
              $('#ifsc').val('');
              $('#banklocation').val('');
            }
          }
        });

        var hidrid = $('#hidrid').val();
        var hidcat = $('#hidcat').val();

        if(hidrid!='' && hidcat!=''){
          var insttype = $('#selinst').val();
          if(insttype!=''){
            if(insttype=='BANK'){
              $('#bankdiv').show();
              $('#nbfcdiv').hide();
            }
            if(insttype=='NBFC'){ 
              $('#bankdiv').hide();
              $('#nbfcdiv').show();
            }
          }
        }

        $('#selloancat').on('change', function(){
          var loancat = $('#selloancat').val();
          if(loancat!=''){
            if(loancat=='SECURED'){
              $('#collateralDiv').show();
            }
            if(loancat=='UNSECURED'){ 
              $('#collateralDiv').hide();
            }
          }
        });

        if(hidrid!='' && hidcat!=''){
          var loancat = $('#selloancat').val();
          if(loancat!=''){
            if(loancat=='SECURED'){
              $('#collateralDiv').show();
            }
            if(loancat=='UNSECURED'){
              $('#collateralDiv').hide();
            }
          }
        }
        
        $('#emitenure').on("blur", function(){
          var emitype = $('#emitype').val();
          var noofyear = $('#emitenure').val();

          if(emitype!='NA'){
            if(emitype=='monthly'){
              $('#totemi').val(parseInt(noofyear*12));
            }
            if(emitype=='quaterly'){
              var numofyear = (noofyear * 12)/3;
              $('#totemi').val(parseInt(numofyear)); 
            }
          }else{
            $('#totemi').val(parseInt(noofyear*12));
          }
        });

        $('#emitype').on('change', function(){
          var emitype = $('#emitype').val();
          var noofyear = $('#emitenure').val();

          if(emitype!='NA'){
            if(emitype=='monthly'){
              $('#totemi').val(parseInt(noofyear*12));
            }
            if(emitype=='quaterly'){
              var numofyear = (noofyear * 12)/3;
              $('#totemi').val(parseInt(numofyear)); 
            }
          }
        });

        $('#fdamt_usdg').on('keyup', function(){
        });

        $('#selorg').change(function(){
          var orgid = $("#selorg").val();
          $.ajax({
            url:"fin_loan/ajaxorgbankdetails.php",
            data:{id:orgid},
            type:'POST',
            success:function(resp){
              $('#emipayaccnt').html(resp);
            }
          });
        });
      });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
        var max_fields      = 20; //Maximum input boxes allowed
        var wrapper         = $(".addDetails"); //Fields wrapper
        var add_button      = $(".Addfdtls"); //Add button ID
        var x = 1; //initlal text box count
        var a= 1;
        
        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          var secrytpe = $(".secrytpe").val();
          var selorg = $("#selorg").val();

          if(selorg != '' && secrytpe !=''){
            if(x < max_fields){ //max input box allowed
              x++; //text box increment
              a++;
              
              $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4" id="hdslct"><div class="form-group"><label for="CollateralType">Collateral Type</label><select name="secrytpe[]" id="secrytpe'+x+'" data-id="'+x+'" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="BG">BG</option><option value="CSHD">Cash Deposit</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn" id="'+a+'" >X</button><div id="getdetails'+x+'" ></div></div>');

              $(".secrytpe").change(function(){
                var b = $(this).data('id');
                var secrytpe = $("#secrytpe"+b).val();
                if(secrytpe != "" && selorg != ""){
                  $('#getdetails'+b).load('fin_loan/getcollateral.php?secrytpe='+secrytpe+'&id='+b+'&organisation='+selorg).fadeIn('fast');
                }
              });
            }
            else{
              alert('Maximum '+max_fields+' security are allowed.');
            }
          }

          if(selorg == ''){
            alert('Organization is not selected');
            $('#selorg').css("border","1px solid #ec1313");
            $('#selorg').focus();
            $("#secrytpe").val('');
          }
          else if(secrytpe == '' || secrytpe == 'null'){
            $("#secmsg").html("Please Select Collateral Type");
            $("#errorsec").show().delay(3000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();
            $('#selorg').css("border","1px solid #ccc");
          }
          var a= 1;
          $(wrapper).on("click",".remove_crdgn", function(e){ 
            e.preventDefault(); 
            var id = parseInt($(this).attr('id'));
            $(this).parent('#append').remove(); x--;
            a--;

            var sumtolv = 0;
            $(".tolval").each(function(){
              sumtolv += +$(this).val();
            });
            $(".totl_amnt").val(sumtolv.toFixed(2));
             
          });
        });
        
        $(".secrytpe").change(function(){
          var secrytpe = $("#secrytpe").val();
          var selorg = $("#selorg").val();

          if(secrytpe!="" && selorg!=""){
            $('.getdetails').load('fin_loan/getcollateral.php?secrytpe='+secrytpe+'&id='+1+'&organisation='+selorg).fadeIn('fast');
          }
          if(secrytpe == "" || selorg == ''){
          //if(secrytpe == ""){
            $("#secmsg").html("Please Select Collateral Type");
            $("#errorsec").show().delay(3000).fadeOut();
            $('#secrytpe').css("border","1px solid #ec1313");
            $('#secrytpe').focus();

            $('.getdetails').empty();
            $("#totl_amnt").val(0);
          }
          else{
            $('#secrytpe').css("border","1px solid #ccc");
          }
        });

        $("#selorg").change(function(){
          var secrytpe = $("#secrytpe").val();
          var selorg = $("#selorg").val();

          if(secrytpe!="" && selorg!=""){
            $('.getdetails').load('fin_loan/getcollateral.php?secrytpe='+secrytpe+'&id='+1+'&organisation='+selorg).fadeIn('fast');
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

      function totDeduction(){
        var processingfee = $("#processingfee").val();
        var insurancefee = $("#insurancefee").val();
        var refundableamount = $("#refundableamount").val();
        var otheramount = $("#otheramount").val();

        if(processingfee == ''){
          processingfee = 0;
        }
        else{
          processingfee = $("#processingfee").val();
        }

        if(insurancefee == ''){
          insurancefee = 0;
        }else{
          insurancefee = $("#insurancefee").val();
        }

        if(refundableamount ==''){
          refundableamount = 0;
        }else{
          refundableamount = $("#refundableamount").val();
        }

        if(otheramount == ''){
          otheramount = 0;
        }else{
          otheramount = $("#otheramount").val();
        }
         
        var tempvalue = parseFloat( parseFloat(processingfee) + parseFloat(insurancefee) + parseFloat(refundableamount) + parseFloat(otheramount) ).toFixed(2);
        $("#totalamount").val( parseFloat(tempvalue) );
        $("#deductionamount").val( parseFloat(tempvalue) );
      }

      //For Remaining FD Amount
      function addUsda(){
        var fdamnt= 0;
        var fdusdamt = 0;
        var fdramount = 0;
        var obj = document.getElementsByTagName("*");
        for(var i=0; i < obj.length; i++) {
          if(obj[i].name == "amtfd_emd[]") {
            var fdamnt = obj[i].value;
          }
          if(obj[i].name == "fdremnamt[]"){
            var fdramount = obj[i].value;
          }
          if(obj[i].name == "fdamt_usdg[]") {
            var fdusdamt = obj[i].value;
          }
          if(obj[i].name == "ramtfd_emd[]") {
            if(fdamnt == fdramount){
              obj[i].value =(parseFloat(fdamnt) - parseFloat(fdusdamt));
              var rnmamnti = obj[i].value;
            }else{
              obj[i].value =(parseFloat(fdramount) - parseFloat(fdusdamt));
              var rnmamnte = obj[i].value;
            }
          }
        }
      }

      //total value 
      $(document).on("keyup", "input[type='text']", function(){
        var sumtolv = 0;
        $(".tolval").each(function(){
          sumtolv += +$(this).val();
        });
        $(".totl_amnt").val(sumtolv.toFixed(2));
      });

      function docnochange(docid,sectype,rowid,organisation){
        $('#loadalldeatils'+rowid).load('fin_loan/getcollateraldetails.php?docid='+docid+'&sectype='+sectype+'&rowid='+rowid+'&organisation='+organisation).fadeIn('fast');
      }

      function checkValidation(){
        var remamount = parseFloat($("#fdremnamt").val());
        var usedamount = parseFloat($("#fdamt_usdg").val());
        var tempAmount = parseFloat($("#temptext").val());

        if(usedamount > remamount){
          alert("Requested Amount is more than Remaining Amount.");
          $("#fdamt_usdg").val(tempAmount);
        }
      }

      function getSrcName(){
        var bankname = $("#selbank").val();
        var nbfcname = $("#selnbfcname").val();

        if(bankname=="NA"){
          var srcname = $("#selnbfcname option:selected").text();
        }
        if(nbfcname=="NA"){
          var srcname = $("#selbank option:selected").text();
        }
        $("#hidsrctype").val(srcname);
      }
    </script>
  </html>