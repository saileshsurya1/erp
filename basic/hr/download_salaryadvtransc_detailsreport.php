<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['transaction_report']))
{

$filename = "transaction_details_salaryadv.csv";

$file = fopen($filename,"w");


    $lineData = array("Sl No","Date","Refrence","Particular","Debit","Credit","Closing");
    fputcsv($file,$lineData);

    $lid = $_POST['lid'];
    
    /*$ftchref = mysqli_query($con,"SELECT req_id FROM hr_earlysalary_request WHERE esadv_id='$lid'");
    $ftchrefrs = mysqli_fetch_object($ftchref);
    $id= $ftchrefrs->req_id;
*/
    $loan_idexist = mysqli_query($con,"SELECT esadv_id FROM fin_payment_entry_sal_adv x, fin_payment_entry y WHERE x.esadv_id='$lid' AND x.payent_id = y.id AND y.pay_approval_stat='2'");
                    
					if(mysqli_num_rows($loan_idexist)>0)
					{
					
                      $transctndetailqry = mysqli_query($con,"SELECT * FROM ( (SELECT  y.amount_paid,z.accnm, x.sec_apprv_date,x.trnsc_type FROM fin_payment_entry x, fin_payment_entry_sal_adv y, fin_bankaccount z WHERE x.id=y.payent_id AND x.bankacc_id=z.id AND x.pay_approval_stat='2' AND y.esadv_id='$esemi_fetch->esadv_id') UNION ALL (SELECT y.early_sal_req_id,y.month,y.amount_paid,y.update_on FROM hr_earlysalary_request x,hr_earlysalary_emi_details y WHERE x.early_sal_req_id=y.early_sal_req_id AND y.esadv_id='$esemi_fetch->esadv_id' AND y.espay_status='3') ) results ORDER BY sec_apprv_date ASC");

                      $i=1;
                          
                
                     while($fetchbankdetails = mysqli_fetch_object($transctndetailqry)){
				
						 $i;
                         $date = $fetchbankdetails->sec_apprv_date; 
				         if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit'){ 
                             $ref = $id; }
                            else{ $ref = $fetchbankdetails->month; } 
				         if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit')
                                         {
                                            $particular = $fetchbankdetails->accnm;
                                         }
                                    else
                                        {
                                            $particular = 'EMI';
                                        }
                         if($fetchbankdetails->trnsc_type == 'Debit')
                                        { $debitamt = $fetchbankdetails->amount_paid;
                                          $creditamt = 0;
                                        }
                                     else if($fetchbankdetails->month != '')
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