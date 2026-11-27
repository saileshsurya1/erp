<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../new_header.php' ;
?>
<?php    
   $id= $_GET['id'];//-----------Fetching Request id from loan advance statement.
    $query = mysqli_query($con, "SELECT x.`req_id`,x.`l_amount`, x.`loan_id`, x.`loan_date`, y.`fullname`, z.`approved_amount`, z.`emi`, z.`tenure`, p.organisation, k.dept_name, l.lname FROM  `hr_advanceloan_request` x, `mstr_emp` y, `hr_advanceloan_cheque_details` z,`prj_organisation` p,`hr_department` k,`hr_location` l WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = y.`id` AND x.org_id=p.id AND x.department_id=k.id AND x.location_id=l.id  AND x.`loan_id` != '' AND x.`req_id` = '$id'");
    $fetch =mysqli_fetch_object($query);
//-------------------------Fetching Loan Detals.
?>

    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">View EMI Details
                 <span class="float-right list_icon mt-1">
                     <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
         <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row">
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group"> 
                            <label>Name : </label>
                            <?php echo $fetch->fullname; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">  
                        <div class="form-group">
                         <label for="Loan Id">Req ID: </label>
                                <?php echo $fetch->req_id; ?>
                                                    
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">  
                        <div class="form-group">
                         <label for="Loan Id">Loan ID: </label>
                                <?php echo $fetch->loan_id; ?>                          
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Department : </label>
                            <?php echo $fetch->dept_name; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Organisation : </label>
                            <?php echo $fetch->organisation; ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Location: </label>
                            <?php echo $fetch->lname; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Requested Amount:  </label>
                            <?php echo $fetch->l_amount; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="Advance Taken">Approved Amount: </label>
                            <?php if($fetch->approved_amount){echo $fetch->approved_amount;}else{echo '0';} ?> 
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="DTD">Loan Date: </label>
                            <?php echo date('d-m-Y H:i:s', strtotime($fetch->loan_date)); ?> 
                         </div>
                      </div>

                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="Disburse Amount">Disburse Amount: </label>
                            <?php  
                                // Fetching sum of total debit amount which is disburse amount.
                                $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                         
                                $disbursamtrw = mysqli_num_rows($disbursamt);
                                $disbursamtrs = mysqli_fetch_object($disbursamt);
                                $disbursamount = $disbursamtrs->disburseamount;
                              
                                    if($disbursamount == NULL){
                                      $debitamt = 0;
                                      echo $debitamt;
                                    }else if($disbursamtrw>0){
                                      $debitamt = $disbursamount;
                                      echo $debitamt;
                                    }else{
                                      $debitamt = 0;
                                      echo $debitamt;
                                    }
                            ?> 
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="Paid">Paid: </label>
                            <?php 
                              $id = $_GET['id'];//-----------Fetching Request id from loan advance statement.
                              // Fetching sum of total credit amount.
                              $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                              $creditamtrw = mysqli_num_rows($creditamt);
                              $creditamtrs = mysqli_fetch_object($creditamt);
                              $creditamount = $creditamtrs->creditamount;
                              // Fetching sum of total paid amount from monthly EMI payment.
                              $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
                              $emipaidamtrw = mysqli_num_rows($emipaidamt);
                              $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                              $emipaidamount = $emipaidamtrs->emipaidamount;
                              if($creditamtrw>0){
                                  $creditamt = $creditamount;
                              }else{
                                  $creditamt = 0;
                              }

                              if($emipaidamtrw>0){
                                $emiamt = $emipaidamount; 
                              }else{
                                $emiamt = 0;
                              }
                             $totalcredit = $creditamt+$emiamt;
                             echo $totalcredit;
                            ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                           <label for="Balance">Balance: </label>
                               <?php $balance=$debitamt-$totalcredit; echo $balance; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="EMI Amount">EMI Amount: </label>
                             <?php echo $fetch->emi; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                             <label for="Tenure">Tenure:</label>
                         <?php echo $fetch->tenure; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="EMI Paid">EMI Paid: </label>
                             <?php 
                                $ftchpemi = mysqli_query($con,"SELECT SUM(`amount_paid`) AS emipaid FROM `hr_advloan_emi_month_details` WHERE pay_status='3' AND req_id='$id'");
                            
                                  $ftchpemirw = mysqli_num_rows($ftchpemi);
                                  $ftchpemirs = mysqli_fetch_object($ftchpemi);
                                  if($ftchpemirw>0 && $ftchpemirs->emipaid != ''){
                                      echo $ftchpemirs->emipaid;
                                  }else{
                                      echo '0';
                                  }
                           ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="Remaining EMI">Remaining EMI:</label>
                            <?php if($balance>0){ $rmngemi = round($balance/$fetch->emi);
                                    echo $rmngemi;
                                  }else{
                                    echo '0';
                                  }
                            ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Status:</label>
                             <?php if($fetch->app_status == '6'){ echo 'Rejected';}elseif($fetch->status == '0'){echo 'Closed';}else{echo 'Active';} ?>
                         </div>
                      </div>
                   <div class="clearfix"></div>
                </form>
             </div>
         </div>
        <div class="row">      
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0">TRANSACTION DETAILS:-</h5>
                  </div>
                  <div class="panel-body">
                     <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              <h4 class="panel-title">
                                 <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>Transaction Details:</a>
                              </h4>
                           </div>
                           <div id="collapseOne" class="panel-collapse collapse in">
                              <div class="panel-body p-0">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>DATE</th>
                                             <th>REFERENCE</th>
                                             <th>PARTICULAR</th>
                                             <th>DEBIT</th>
                                             <th>CREDIT</th>
                                             <th>CLOSING</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                           <?php
                                           $req_id= $_GET['id'];
                                            
                                         $loan_idexist = mysqli_query($con,"SELECT x.loan_id FROM fin_payment_entry_loan_adv x, fin_payment_entry y WHERE x.loan_id='$fetch->loan_id' AND x.payent_id = y.id AND y.pay_approval_stat='2'");
                                        
                                      if(mysqli_num_rows($loan_idexist)>0)
                                      {
                              
                                          $transctndetailqry = mysqli_query($con,"SELECT * FROM ((SELECT x.id,y.l_amount,z.accnm, x.sec_apprv_date, x.trnsc_type FROM fin_payment_entry x, fin_payment_entry_loan_adv y, fin_bankaccount z WHERE x.id=y.payent_id AND x.bankacc_id=z.id AND x.pay_approval_stat='2' AND y.loan_id='$fetch->loan_id') UNION ALL (SELECT x.id,y.req_id, y.my_details ,y.amount_paid, y.update_on FROM hr_advanceloan_request x,hr_advloan_emi_month_details y WHERE x.req_id=y.req_id AND y.loan_id='$fetch->loan_id' AND y.pay_status='3' ORDER BY update_on ASC)) results ORDER BY sec_apprv_date ASC");
                                         
                                           $i=1;
                                            while($fatch=mysqli_fetch_object($transctndetailqry)){
                                      
                                            ?>
                                          <tr>
                                            <td><?php echo $i;  ?></td>
                                            <td>
                                              <?php 
                                                if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit'){ 
                        
                                                 //Fetching bank transaction details..
                                                 $ftchbnkdtl = mysqli_query($con,"SELECT y.transac_dt FROM fin_payment_entry x, fin_banking_imports y, fin_statement_preview z WHERE x.bnkimprt_id=y.id AND x.statement_id=z.id AND x.pay_approval_stat='2' AND z.status='1' AND x.id='$fetchbankdetails->id' ORDER BY y.transac_dt ASC ");
                       
                                                   $ftchbnkdtlrw = mysqli_num_rows($ftchbnkdtl);
                                                   $ftchbnkdtlrs = mysqli_fetch_object($ftchbnkdtl);
                                                   if($ftchbnkdtlrw > 0){
                                                       echo $ftchbnkdtlrs->transac_dt;
                                                   }else{
                                                     echo $fetchbankdetails->sec_apprv_date;
                                                   }
                                                }else{ echo $fetchbankdetails->trnsc_type; } ?>
                                                  
                                            </td> 
                                            <td><?php if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit'){ echo $fetchbankdetails->preqnum; }else{ echo $fetchbankdetails->l_amount; }  ?></td> 

                                            <td><?php 
                                                  if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit')
                                                   {
                                                      echo $fetchbankdetails->accnm;
                                                   }
                                                  else
                                                  {
                                                      echo 'EMI';
                                                  }?>
                                            </td>
                                              <?php    
                                                 if($fetchbankdetails->trnsc_type == 'Debit')
                                                      { $debitamt = $fetchbankdetails->l_amount;
                                                        $creditamt = 0;
                                                      }
                                                  
                                                   else if($fetchbankdetails->trnsc_type == 'Credit'){
                                                          $creditamt = $fetchbankdetails->l_amount;
                                                       }
                                                   else if($fetchbankdetails->trnsc_type != 'Debit' || $fetchbankdetails->trnsc_type != 'Credit')
                                                   {
                                                       $creditamt = $fetchbankdetails->sec_apprv_date;
                                                   }
                                                  else
                                                  {
                                                       $creditamt = 0;
                                                  }
                                              ?>
                                            <td><?php if($fetchbankdetails->trnsc_type == 'Debit'){ echo $debitamt; }?></td>
                                            <td><?php if($fetchbankdetails->trnsc_type != 'Debit'){ echo $creditamt; } ?></td>
                                            <td><?php if($i == 1){
                                                           $balance=$debitamt-$creditamt;
                                                           echo $balance;
                                                                 }
                                                      else{
                                                            $balance= $balance-$creditamt;
                                                             echo $balance;
                                                           }
                                                 ?>
                                            </td>
                                          </tr>
                                          <?php $i++; } ?>
                                       </tbody>
                                       <tfoot>
                                        <tr>
                                          <td colspan="4"><b>Total Amount</b></td>
                                          <td colspan="1" >
                                            <?php
                                             // Fetching sum of total debit amount which is disburse amount.
                                                if($disbursamtrw>0){
                                                  $debitamt = $disbursamount;
                                                  echo $debitamt;
                                                }else{
                                                  $debitamt = 0;
                                                  echo $debitamt;
                                                }
                                            ?>
                                          </td>
                                          <td colspan="1" >
                                              <?php
                                                // Fetching sum of total credit amount.
                                                     $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                                     $creditamtrw = mysqli_num_rows($creditamt);
                                                     $creditamtrs = mysqli_fetch_object($creditamt);
                                                     $creditamount = $creditamtrs->creditamount;
                           
                                                    // Fetching sum of total paid amount from monthly EMI payment.
                                                     $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
                                                     $emipaidamtrw = mysqli_num_rows($emipaidamt);
                                                     $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                                                     $emipaidamount = $emipaidamtrs->emipaidamount;
                                                    if($creditamtrw>0)
                                                    {
                                                        $creditamt = $creditamount;
                                                    }
                                                    else
                                                    {
                                                        $creditamt = 0;
                                                    }
                                                    if($emipaidamtrw>0)
                                                    {
                                                        $emiamt = $emipaidamount; 
                                                    }
                                                    else
                                                    {
                                                        $emiamt = 0;
                                                    }
                                                 $totalcredit = $creditamt+$emiamt;
                                                 echo $totalcredit;      
                                              ?>
                                          </td>
                                          <td colspan="1" >
                                            <?php              
                                               $balance= $debitamt-$totalcredit;
                                               echo $balance;
                                            ?>
                                          </td>
                                        </tr>
                                      </tfoot>
                              <?php }
                                   else{
                                      echo "<tr><td colspan='7' style='text-align: center;'>TRANSACTION NOT STARTED YET.</td></tr>";
                                   }
                                      ?>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
        </div>
        <div class="row">      
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0">EMI DETAILS:-</h5>
                  </div>
                  <div class="panel-body">
                     <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              <h4 class="panel-title">
                                 <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>EMI Details:</a>
                              </h4>
                           </div>
                           <div id="collapseOne" class="panel-collapse collapse in">
                              <div class="panel-body p-0">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Year</th>
                                             <th>Months</th>
                                             <th>EMI Amount</th>
                                             <th>Status</th>
                                             <th>Paid Amount</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                           <?php
                                           $req_id= $_GET['id'];
                                           $req_id= $_GET['id'];
                                            $reqidexist = mysqli_query($con, "SELECT req_id FROM hr_advloan_emi_month_details WHERE req_id = '$req_id' ");
                                            if(mysqli_num_rows($reqidexist)>0)
                                            {
                                            
                                              $bankdetailqry = mysqli_query($con , "SELECT my_details,months , emi_amount,amount_paid, pay_status  FROM `hr_advloan_emi_month_details`  WHERE req_id = '$req_id'");

                                              $i=1;
                                                  
                                        
                                             while($fetchbankdetails = mysqli_fetch_object($bankdetailqry)){
                                      
                                            ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder">
                                               <?php echo $mydtl= date('Y',strtotime($fetchbankdetails->my_details)); ?>
                                            
                                             </td>
                                             <td><?php echo $fetchbankdetails->months;  ?></td> 
                                              <td><?php echo $fetchbankdetails->emi_amount;  ?></td>
                                              <td><?php if($fetchbankdetails->pay_status == '0'){echo 'PENDING';}
                                                  elseif($fetchbankdetails->pay_status == '1'){echo 'PASSED';}
                                                  elseif($fetchbankdetails->pay_status == '2'){echo 'CANCELLED';}
                                                  elseif($fetchbankdetails->pay_status == '3'){echo 'PAID';}
                                                  else{echo 'N/A';}?></td>
                                              <td><?php echo $fetchbankdetails->amount_paid;  ?></td>
                                          </tr>
                                          <?php $i++; } } ?>
                                          <tr>
                                            <td colspan="5"><b>Total Paid</b></td>
                                            <td colspan="2" >
                                              <?php
                                                $req_id3= $_GET['id'];
                                                $totalpaid=mysqli_query($con , "SELECT SUM(amount_paid)as totalpaid  FROM `hr_advloan_emi_month_details`  WHERE req_id = '$req_id3'");
                                                $fetchtotalpaid = mysqli_fetch_object($totalpaid);
                                                    if($fetchtotalpaid->totalpaid == $fetch->approved_amount){
                                                        echo $fetch->approved_amount;
                                                    }else{
                                                        echo $fetchtotalpaid->totalpaid;
                                                    }
                                              ?>
                                            </td> 
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
        </div>
      </section>
   </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

 


