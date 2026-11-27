<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="Term_Loan_rgstr_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
    
    
   
    
                $lineData = array("#","Reff No","Loan Type","Institution Type","Institution Name","Loan Acc No","Sanction Date","Loan Amount","Interest Rate(%)","No. of EMI","EMI Amount","No. of EMI PAID","Principal Outstanding","Created By","Loan Status","Coming Due");
             

              fputcsv($file,$lineData);
              
              $enteredid=$_SESSION['ERP_SESS_ID'];
              //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
              $srch_org_id = $_GET['srch_org_id'];
              //echo $srch_org_id;exit;
            if(isset($_GET['srch_org_id'])&&$_GET['srch_org_id']!=""){
              //echo "hii";exit;
              $qry = "SELECT flm.*, fled.* FROM fin_loan_master flm, fin_loan_emi_details fled 
                WHERE
                flm.reffno=fled.flmreffno AND
                flm.approvalstatus='2' AND
                flm.status='1' AND
                fled.status='1' AND
                flm.orgid='$srch_org_id'
                ORDER BY flm.id DESC";
              $result = mysqli_query($con, $qry); 
              }
               
                  $i=1;      
                  while($fetchdata=mysqli_fetch_object($result))
                  {    
                    $getqryout = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$fetchdata->reffno' AND paid_status='1' ORDER BY id DESC LIMIT 1");
                $total_results = mysqli_num_rows($getqryout);
                $rowout = mysqli_fetch_object($getqryout);
                $sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$fetchdata->reffno'";
                $fetchemidetails = mysqli_query($con, $sql1);

                while($arrEMIDatas = mysqli_fetch_object($fetchemidetails)){
                    $tenure = $arrEMIDatas->tenure;
                    $emitype = $arrEMIDatas->emi_type;
                    $totemi = $arrEMIDatas->noofemi;
                    $intrstrate = $arrEMIDatas->intrst_rate;

                    $emiamount = $arrEMIDatas->emi_amount;
                    $totalinterest = $arrEMIDatas->total_interest;
                    $emiaccntno = $arrEMIDatas->emi_pay_accnt;
                    $emipaybank = $objLoan->getEMIPayBankName($emiaccntno);
                    $emipaymode = $arrEMIDatas->emi_paymode;
                    $emistartdate = $arrEMIDatas->emi_startdate;
                    $emienddate = $arrEMIDatas->emi_enddate;
                }
                $emimonth = explode("-", $emistartdate);
                $fixedDateEveryMonth = $emimonth[2];
                $start = new DateTime(date('Y-m-') . $fixedDateEveryMonth);
                
                $outstanding = $latestoutstanding = "";
                $rowColatData = array();
                for($i=1; $i<=$totemi; $i++)
                {
                    if($i==1){
                        $LoanDate = $emistartdate;
                        }
                        if($i!=1){
                            if($emitype=='monthly'){
                                $LoanDate = date('Y-m-d', strtotime( '+1 month', strtotime($LoanDate) ));
                            }
                            if($emitype=='quaterly'){
                                $LoanDate = date('Y-m-d', strtotime( '+3 month', strtotime($LoanDate) ));
                            }
                        }
                        $rowColatData[] = $LoanDate;
                    $LoanDate;
                        }
                        
                        if ($total_results==0) {
                        $curdt = "1";
                        $duedt= $rowColatData[0];
                    }else{
                    $curdt = $rowout->emi_dt;
                    } 
                    $key = array_search($duedt, $rowColatData);
                $curdt = $returnValue = $rowColatData[$key + 1];


                              $a = $fetchdata->reffno;
                            
                              $b = $fetchdata->loan_type;
  
                              $c = $fetchdata->inst_type;
                              $insttype = $fetchdata->inst_type;
                              if($insttype=='NBFC'){
                                  $instName = $objLoan->getNBFCName($fetchdata->nbfcname);
                                  $d= $instName->nbfcname;
                              }
                              if($insttype=='BANK'){
                                  $instName = $objLoan->getBankName($fetchdata->bankname);
                                  $d= $instName->bankname;
                              }
                              $e = $fetchdata->loan_accntno;
                              $f=$fetchdata->sancdate;
                              $g=$fetchdata->loanamnt;
                              $h=$fetchdata->intrst_rate;
                              $j=$fetchdata->noofemi;
                              $k=$fetchdata->emi_amount;
                              $getsum = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='fetchdata->reffno' AND paid_status='1'");
                                $total_results = mysqli_num_rows($getsum);
                                $l= $total_results;
                                if ($total_results==0) { 
                                    $m= $fetchdata->loanamnt; }else{
                                         $m= $rowout->emi_outstanding;
                                         }
                            $createdBy = $objLoan->fetchEmpNameById($fetchdata->userid);
                            $n= $createdBy->fullname;
                            $o="LIVE";
                            $p=$curdt;
                            
                           
                             
                                  
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$m,$n,$o,$p);
                                              
                                fputcsv($file,$lineData); 
                                $i++; 
                          }
            
           
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
    $srch_org_id = $_GET['srch_org_id'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");

        if(isset($_GET['srch_org_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {$msg= "Displaying Data Of : ($organisation2)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['srch_org_id']=="" ) 
        {
          $msg= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['srch_org_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          $msg= "Displaying Data Of : ($organisation2) From Date :($date1) To :($date2)";
        }else{
          $msg= "No data to show";
        }
	$contents = "$msg \t \n";
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
	echo $contents;
	readfile($filename); 
	unlink($filename);
	
exit();
?>

