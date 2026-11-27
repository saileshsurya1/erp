<?php
require_once('../../../auth.php');
require_once('../../../config.php');

include "clsLoan.php";
$objLoan = new clsLoan($con);

if(isset($_POST['savebtn'])){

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
    $totalcolat = count($_POST['secrytpe']);

    if($loancat=='SECURED'){
        for($i = 0; $i < $totalcolat; $i++)
        {
            if($_POST['secrytpe'][$i]!="")
            {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]); 
                $userid = $_SESSION['ERP_SESS_ID'];
                $createdon = date('Y-m-d H:i:s');
                if($_POST['secrytpe'][$i] == "FD" || $_POST['secrytpe'][$i] == "BG")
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

                    $sql1 = "INSERT INTO fin_loan_collateral_details(flmreffno,collateral_type,doc_no,fd_amnt,avail_fd_namt,fd_used_amnt, 
                        rem_fd_namt,expiry_date,bank_name,bank_ifsc,fd_status,attach_file,createdon,approvaldate,approvalstatus,status,userid)
                        VALUES('$reffno','$collat_type','$doc_no','$fd_amnt','$avail_fd_namt','$fd_used_amnt','$rem_fd_namt','$expiry_date',
                        '$bank_name','$bank_ifsc','$fd_status','$attach_file','$createdon','$approvaldate','$approvalstatus','$status','$userid')";
                    
                    $insqry = mysqli_query($con, $sql1);
                }

                if($_POST['secrytpe'][$i] == "Others" || $_POST['secrytpe'][$i] == "CSHD")
                {
                    $collat_type = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $remark = mysqli_real_escape_string($con, $_POST['remark_details'][$i]);

                    if($_FILES['attached_file']['name'][$i]!=''){
                        $image = $_FILES['attached_file']['name'][$i]; 
                        $imageArr = explode('.',$image);
                        $rand = $reffno;
                        $filename = $rand.'.'.$imageArr[1];
                        $uploadPath = "uploads/".$filename;
                        $isUploaded = move_uploaded_file($_FILES["attached_file"]["tmp_name"][$i],$uploadPath);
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
    $sqlEMI = mysqli_query($con, $masterEMI);
    $sqlApprove = mysqli_query($con, $approveStatus);

    if($sqlMaster && $sqlEMI && $sqlApprove){
        echo "<script> alert('Record Saved Successfully.') </script>";
        echo "<script> window.location.href='addloan.php'</script>";
    }
    else{
        echo "<script> alert('Record Not Saved. Try Again.') </script>";
        echo "<script> window.location.href='addloan.php'</script>";
    }
}
?>