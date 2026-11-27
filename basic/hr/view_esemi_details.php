        <?php require_once('../auth.php'); ?>
        <?php require_once('../config.php'); ?>


        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1">


                <title>View Early Salary EMI Details: Suryam Group</title>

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

                <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
                <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
                <!--[if lt IE 9]>
                <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
                <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
                <![endif]-->

                 <!-- jQuery -->
                <script src="../js/jquery.min.js"></script>
                <!-- Bootstrap Core JavaScript -->
                <script src="../js/bootstrap.min.js"></script>

                <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
        <script>
        $(document).ready(function() { 
          startclock ();
            })
        </script>

        <script>
        /*    
        var join = '<?php //echo $fetch->date_join;?>'; 
        var today = '<?php// echo date("Y-m-d"); ?>'; 

        let inTime = moment(join, 'YYYY-MM-DD');
        let outTime = moment(today, 'YYYY-MM-DD');
        let duration = moment.duration(outTime.diff(inTime));

        let diff = duration.format("y [years] M [month] d [days]");



        */
        </script>

            </head>
            <body>

                       <div id="wrapper">

                                  <!-- Navigation -->
                                  <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

                                        <?php require_once('../header.php'); // include Header Portion ?>

                                        <?php require_once('../menu.php'); // include Menu Portion ?>

                                  </nav>

                               <div id="page-wrapper">
                                    <div class="row">
                                       <div class="col-lg-12">
                                         <h4 class="page-header">View Early Salary EMI Details</h4>
                                         <span style="float:right; margin-bottom:10px">
                                           <a href="earlysalary_statement.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                                         </span>
                                       </div>
                                       <!-- /.col-lg-12 -->
                                    </div>
        <?php 

            $id= $_GET['id'];//-----------Fetching Request id from loan advance statement.
            $esemi_query = mysqli_query($con, "SELECT x.`fullname`,y.early_sal_req_id, y.`esadv_id`, y.`esadv_date`, y.`status`, z.`esalapproved_amount`, z.`emi`, z.`tenure` FROM `mstr_emp` x, `hr_earlysalary_request` y, `hr_earlysalary_emi_details` z WHERE x.`id`= y.`fullname_id` AND y.`early_sal_req_id`= z.`early_sal_req_id` AND y.`early_sal_req_id` = '$id'");
            $esemi_fetch =mysqli_fetch_object($esemi_query);
        //-------------------------Fetching Loan Detals.
        ?>
                                   <!-- Body Starts Here --> 
                                   <!-- /.row -->
                                   <div class="row">
                                     
                                     <fieldset>
                                        <legend style="background-color:#7B7D7D"><h5 style="margin-left:5px;"><b> EARLY SALARY ADVANCE INFO:-</b></h5></legend>
                                        <div class="col-lg-12">
                                             <div class="col-lg-6">                
                                             <div class="form-group">
                                             <label for="Name">Name: </label>
                                             <?php echo $esemi_fetch->fullname; ?>
                                             </div>
                                         </div>
                                           <div class="col-lg-6">  
                                               <div class="form-group">
                                                   <label for="ESA ID">Req ID: </label>
                                                  <?php echo $esemi_fetch->early_sal_req_id; ?>
                                               </div>
                                           </div>
                                           
                                     </div>
                                     <div class="col-lg-12">
                                         <div class="col-lg-6">  
                                               <div class="form-group">
                                                   <label for="ESA ID">ESA ID: </label>
                                                   <?php echo $esemi_fetch->esadv_id; ?>
                                               </div>
                                           </div>
                                         <div class="col-lg-6">  
                                             <div class="form-group">
                                             <label for="Advance Taken">Approved Amount: </label>
                                             &#8377; <?php if($esemi_fetch->esalapproved_amount){echo $esemi_fetch->esalapproved_amount;}else{echo '0';} ?> 
                                             </div>
                                         </div>

                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-6">  
                                            <div class="form-group">
                                            <label for="ESA Date">ESA Date: </label>
                                            <?php $year1=$esemi_fetch->esadv_date;
                                                            $date=date('Y-m-d', strtotime($year1)); 
                                                              echo $date; ?>


                                          </div>
                                        </div>
                                        <div class="col-lg-6">                
                                            <div class="form-group">
                                            <label for="DisburseAmount">Disburse Amount:</label>
                                            &#8377;<?php 
                                                    // Fetching sum of total debit amount which is disburse amount.
                                                         $disbursamt = mysqli_query($con,"SELECT SUM(x.`amount_paid`) as disburseamount FROM `fin_payment_entry_sal_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`esadv_id`='$esemi_fetch->esadv_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                       
                                                         $disbursamtrw = mysqli_num_rows($disbursamt);
                                                         $disbursamtrs = mysqli_fetch_object($disbursamt);
                                                         $disbursamount = $disbursamtrs->disburseamount;
                                                      if($disbursamount == NULL){
                                                         $debitamt = 0;
										                 echo $debitamt;
									                      }
                                                      else if($disbursamtrw>0){
                                                         $debitamt = $disbursamount;
										                 echo $debitamt;
									                      }
                                                      else{
                                                            $debitamt = 0;
										                    echo $debitamt;
                                                          }
                            
                                                    ?> 
                                
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-lg-12">
                                         <div class="col-lg-6">                
                                            <div class="form-group">
                                            <label for="Paid">Paid: </label>
                                            &#8377;<?php 
							                 $id = $_GET['id'];//-----------Fetching Request id from loan advance statement.
							                // Fetching sum of total credit amount.
                                                     $creditamt = mysqli_query($con,"SELECT SUM(x.`amount_paid`) as creditamount FROM `fin_payment_entry_sal_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`esadv_id`='$esemi_fetch->esadv_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                                     $creditamtrw = mysqli_num_rows($creditamt);
                                                     $creditamtrs = mysqli_fetch_object($creditamt);
                                                     $creditamount = $creditamtrs->creditamount;
                           
                                                    // Fetching sum of total paid amount from monthly EMI payment.
                                                     $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_earlysalary_emi_details` WHERE `esadv_id`='$esemi_fetch->esadv_id' AND `espay_status`='3'");
                                                     //echo "SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_earlysalary_emi_details` WHERE `esadv_id`='$esemi_fetch->esadv_id' AND `pay_status`='3'";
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
                                     

                                            </div>
                                        </div>
                            <div class="col-lg-6">  
                                <div class="form-group">
                                 <label for="Balance">Balance: </label>
                                        &#8377;<?php 
							                 $balance=$debitamt-$totalcredit;
                                                  echo $balance;
							?>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">                
                                <div class="form-group">
                                 <label for="EMI Amount">EMI Amount: </label>
                                     &#8377;<?php echo $esemi_fetch->emi; ?>

                                </div>
                            </div>

                            <div class="col-lg-6">  
                                <div class="form-group">
                                 <label for="Tenure">Tenure:</label>
                                 <?php echo $esemi_fetch->tenure; ?>

                                </div>
                            </div>
                            

                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">                
                                <div class="form-group">
                                 <label for="Emi Paid">EMI Paid: </label>
                                     <?php 
                            $ftchpemi = mysqli_query($con,"SELECT SUM(`amount_paid`) AS emipaid FROM `hr_earlysalary_emi_details` WHERE espay_status='3' AND esadv_id='$esemi_fetch->esadv_id'");
                            //echo "SELECT SUM(`amount_paid`) AS emipaid, emi_amount FROM `hr_advloan_emi_month_details` WHERE pay_status='3' AND req_id='$id'";
                            $ftchpemirw = mysqli_num_rows($ftchpemi);
                            $ftchpemirs = mysqli_fetch_object($ftchpemi);
                            if($ftchpemirw>0 && $ftchpemirs->emipaid != '')
                            {
                                echo $ftchpemirs->emipaid;
                            }
                            else{
                                echo '0';
                            }
							?>

                                </div>
                            </div>
                            <div class="col-lg-6">  
                                <div class="form-group">
                                 <label for="Remaining EMI">Remaining EMI:</label>

                                <?php if($balance>0)
                                { $rmngemi = round($balance/$fetch->emi);
                                
                                   echo $rmngemi;
                                }
                            else{
                                echo '0';
                            }
							?>
                                

                                </div>
                            </div>
                            

                        </div>
                        <div class="col-lg-6">
                            <div class="col-lg-6">                
                                <div class="form-group">
                                 <label for="Status">Status: </label>
                                    <?php if($esemi_fetch->status == '0'){echo 'Closed';}else{echo 'Active';} ?>


                                </div>
                            </div>
                        </div>

                       </fieldset>


                           <fieldset><legend style="background-color:#7B7D7D"><h5 style="margin-left:5px;"><b style="text-color:solid black;">TRANSACTION DETAILS:-</b></h5></legend>


                                 <div class="row" style="margin-right:20px; margin-bottom:20px;">

                                            <span style="float:right;">
                                               <form method="post" class="form-inline" action="download_salaryadvtransc_detailsreport.php"> 
                                               <input type="hidden" name="lid" value="<?php echo $fetch->esadv_id; ?>">
                                               <input type="submit" name="transaction_report" value="Download Statement" class="btn btn-warning btn-xs" style="float:right;margin:5px;"> 

                                               </form> 
                                            </span>
                                 </div>


                           <div class="panel panel-default">
                                         <div class="panel-heading" >
                                             <b> Transaction Details:</b>
                                         </div>

                                           <!-- /.panel-heading -->
                                         <div class="panel-body">

                                         <div class="table-responsive">
                                                <table class="table table-striped table responsive">
                                    <tr><th>Sl no.</th>
                                    <th>DATE</th>
                                    <th>REFERENCE</th>
                                    <th>PARTICULAR</th>
                                    <th>DEBIT</th>
                                    <th>CREDIT</th>
                                    <th>CLOSING</th></tr>
                            <?php 
                            $req_id= $_GET['id'];

                             $loan_idexist = mysqli_query($con,"SELECT x.esadv_id FROM fin_payment_entry_sal_adv x, fin_payment_entry y WHERE x.esadv_id='$esemi_fetch->esadv_id' AND x.payent_id = y.id AND y.pay_approval_stat='2'");

                            if(mysqli_num_rows($loan_idexist)>0)
                            {

                              $transctndetailqry = mysqli_query($con,"SELECT * FROM ( (SELECT  y.amount_paid,z.accnm, x.sec_apprv_date,x.trnsc_type FROM fin_payment_entry x, fin_payment_entry_sal_adv y, fin_bankaccount z WHERE x.id=y.payent_id AND x.bankacc_id=z.id AND x.pay_approval_stat='2' AND y.esadv_id='$esemi_fetch->esadv_id') UNION ALL (SELECT y.early_sal_req_id,y.month,y.amount_paid,y.update_on FROM hr_earlysalary_request x,hr_earlysalary_emi_details y WHERE x.early_sal_req_id=y.early_sal_req_id AND y.esadv_id='$esemi_fetch->esadv_id' AND y.espay_status='3') ) results ORDER BY sec_apprv_date ASC");

                              $i=1;


                             while($fetchbankdetails = mysqli_fetch_object($transctndetailqry)){
                            ?>

                                <tr><td><?php echo $i;  ?></td>
                                    <td><?php echo $fetchbankdetails->sec_apprv_date;  ?></td> 
                                    <td><?php if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit'){ echo $fetchbankdetails->preqnum; }else{ echo $fetchbankdetails->preqnum; }  ?></td> 
                                    <td><?php if($fetchbankdetails->trnsc_type == 'Debit' || $fetchbankdetails->trnsc_type == 'Credit')
                                                 {
                                                    echo $fetchbankdetails->accnm;
                                                 }
                                                else
                                                {
                                                    echo 'EMI';
                                                }?></td>
                                             <?php    
                                           if($fetchbankdetails->trnsc_type == 'Debit')
                                                { $debitamt = $fetchbankdetails->amount_paid;
                                                  $creditamt = 0;
                                                }

                                             else if($fetchbankdetails->trnsc_type == 'Credit'){
                                                    $creditamt = $fetchbankdetails->amount_paid;
                                                 }
                                             else if($fetchbankdetails->trnsc_type !== '')
                                             {
                                                 $creditamt = $fetchbankdetails->amount_paid;
                                             }
                                            else
                                            {
                                                 $creditamt = 0;
                                            }
                                     ?>
                                    <td><?php if($fetchbankdetails->trnsc_type == 'Debit'){ echo $debitamt; }?></td>
                                    <td><?php if($fetchbankdetails->trnsc_type != 'Debit'){ echo $creditamt; }?></td>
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



                           <?php $i++;} ?>
                                                    <tfoot><tr><td colspan="4"><b>Total Amount</b></td>

                                        <td colspan="1" >
                                        <?php
                                         // Fetching sum of total debit amount which is disburse amount.


                                                      if($disbursamtrw>0){
                                                         $debitamt = $disbursamount;
                                                         echo $debitamt;
                                                      }
                                                       else{
                                                           $debitamt = 0;
                                                          echo $debitamt;
                                                           }
                                        ?>



                                        </td>
                                        <td colspan="1" >
                                        <?php
                                        // Fetching sum of total credit amount.
                                                             $creditamt = mysqli_query($con,"SELECT SUM(x.`amount_paid`) as creditamount FROM `fin_payment_entry_sal_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`esadv_id`='$esemi_fetch->esadv_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                                             $creditamtrw = mysqli_num_rows($creditamt);
                                                             $creditamtrs = mysqli_fetch_object($creditamt);
                                                             $creditamount = $creditamtrs->creditamount;

                                                            // Fetching sum of total paid amount from monthly EMI payment.
                                                             $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_earlysalary_emi_details` WHERE `esadv_id`='$esemi_fetch->esadv_id' AND `pay_status`='3'");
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



                                        </td></tr>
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

                            </fieldset>

                              <fieldset><legend style="background-color:#7B7D7D"><h5 style="margin-left:5px;"><b style="text-color:solid black;">EMI DETAILS:-</b></h5></legend>



                                <table class="table table-striped table responsive">
                                <tr>
                                    <th>Year</th>
                                    <th>Months</th>
                                    <th>EMI Amount</th>
                                    <th></th>
                                    <th>Status</th>
                                    <th>Paid Amount</th></tr>
                            <?php 
                            $earlysalreq_id1= $_GET['id'];


                              $esemimonth_detals = mysqli_query($con , "SELECT month , emi,amount_paid, espay_status  FROM `hr_earlysalary_emi_details`  WHERE early_sal_req_id = '$earlysalreq_id1'");

                              $i=1;


                             while($esemimonthdetails_fetch = mysqli_fetch_object($esemimonth_detals)){
                            ?>

                                <tr>
                                <td><?php $monthdtl=$esemimonthdetails_fetch->month;
                                                            $yr=date('Y', strtotime($monthdtl)); 
                                                              echo $yr; ?></td>
                                
                                <td><?php $date1=date('F', strtotime($monthdtl)); 
                                                              echo $date1; ?></td> 
                                    <td><?php echo $esemimonthdetails_fetch->emi;  ?></td> 
                                    <td></td>
                                    <td><?php if($esemimonthdetails_fetch->espay_status == '0'){echo 'PENDING';}
                                        elseif($esemimonthdetails_fetch->espay_status == '1'){echo 'PASSED';}
                                        elseif($esemimonthdetails_fetch->espay_status == '2'){echo 'CANCELLED';}
                                 elseif($esemimonthdetails_fetch->espay_status == '3'){echo 'PAID';}
                                        else{echo 'N/A';}?></td>
                                    <td><?php echo $esemimonthdetails_fetch->amount_paid;  ?></td></tr>



                           <?php $i++;} ?>
                                    <tr><td colspan="4">Total Paid</td>

                                        <td colspan="2" >
                                        <?php
                                        $req_id3= $_GET['id'];
                                        $totalpaid=mysqli_query($con , "SELECT SUM(amount_paid)as totalpaid  FROM `hr_earlysalary_emi_details`  WHERE early_sal_req_id = '$req_id3'");
                                        $fetchtotalpaid = mysqli_fetch_object($totalpaid);
                                            if($fetchtotalpaid->totalpaid == $esemi_fetch->esalapproved_amount){
                                                echo $esemi_fetch->esalapproved_amount;
                                            }else{
                                                echo $fetchtotalpaid->totalpaid;
                                            }
                                        ?>

                                        </td> </tr>
                         </table>
                       </fieldset>

                         <!-- //Body Ends Here -->    	
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /#page-wrapper -->
                <?php require_once('../footer.php'); ?>
                </div>
                <!-- /#wrapper -->



                <!-- Metis Menu Plugin JavaScript -->
                <script src="../js/metisMenu.min.js"></script>

                <!-- Custom Theme JavaScript -->
                <script src="../js/startmin.js"></script>

            </body>
        </html>
