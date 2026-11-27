<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['asfltransaction_report']))
{

$filename = "transaction_details_assetfinc.csv";

$file = fopen($filename,"w");


    $lineData = array("Sl No","Date","Refrence","Particular","Debit","Credit","Closing");
    fputcsv($file,$lineData);

    $req_id = $_POST['lid'];
    
    

    $loan_idexist = mysqli_query($con,"SELECT af_req_id FROM fin_payment_entry_asset_fin x, fin_payment_entry y WHERE x.af_req_id='$req_id' AND x.payent_id = y.id AND y.pay_approval_stat='2'");
                    
					if(mysqli_num_rows($loan_idexist)>0)
					{
					
                      $transctndetailqry = mysqli_query($con,"SELECT * FROM ( (SELECT  y.l_amount,z.accnm, x.sec_apprv_date,x.trnsc_type FROM fin_payment_entry x, fin_payment_entry_loan_adv y, fin_bankaccount z WHERE x.id=y.payent_id AND x.bankacc_id=z.id AND x.pay_approval_stat='2' AND y.loan_id='$lid') UNION ALL (SELECT y.req_id,y.months,y.amount_paid,y.update_on FROM hr_advanceloan_request x,hr_advloan_emi_month_details y WHERE x.loan_id=y.loan_id AND y.loan_id='$lid' AND y.pay_status='3') ) results ORDER BY sec_apprv_date ASC");
                        
                        
                        
                        echo "SELECT * FROM ( (SELECT  y.afl_amount,z.accnm, x.sec_apprv_date,x.trnsc_type FROM fin_payment_entry x, fin_payment_entry_asset_fin y, fin_bankaccount z WHERE x.id=y.payent_id AND x.bankacc_id=z.id AND x.pay_approval_stat='2' AND y.loan_id='$lid') UNION ALL (SELECT y.af_req_id,y.months,y.amount_paid,y.update_on FROM hr_assetfinance_request x, hr_assetfinance_emi_month_details y WHERE x.af_req_id=y.af_req_id AND y.af_req_id='$req_id' AND y.pay_status='3') ) results ORDER BY sec_apprv_date ASC";

                      $i=1;
                          
                
                     while($fetchbankdetails = mysqli_fetch_object($transctndetailqry)){
				
						 $i;
                         $date = $fetchbankdetails->sec_apprv_date; 
				         if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit'){ 
                             $ref = $id; }
                            else{ $ref = $fetchbankdetails->months; } 
				         if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit')
                                         {
                                            $particular = $fetchbankdetails->accnm;
                                         }
                                        else
                                        {
                                            $particular = 'EMI';
                                        }
                         if($fetchbankdetails->trnsc_type == 'Debit')
                                        { $debitamt = $fetchbankdetails->l_amount;
                                          $creditamt = 0;
                                        }
                                     else if($fetchbankdetails->months != '')
                                        {
                        
                                           $creditamt = $fetchbankdetails->amount_paid;
                                        }
                                     else{
                                            $creditamt = $fetchbankdetails->amount_paid;
                                         }
                           
				          if($fetchbankdetails->trnsc_type == 'Debit'){ $debitamt = $debitamt; }
                          if($fetchbankdetails->trnsc_type != 'Debit'){ $creditamt = $creditamt; }
                           if($i == 1){
                                           $balance=$debitamt-$creditamt;
                                          
                                                 }
                                      else{
                                            $balance= $balance-$creditamt;
                                            
                                           }
                   
				$lineData = array($i,$date,$ref,$particular,$debitamt,$creditamt,$balance);
                   $i++;} 

	

fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 




?>