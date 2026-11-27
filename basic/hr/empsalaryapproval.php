<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php
if (isset($_POST['empsalapproval']))
{
    $id = $_GET['id'];
    $createdby_id = $_SESSION['ERP_SESS_ID'];    
    $dte = date('Y-m-d');   
    $penresult = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `id` = '$id'");
    $penfetch=mysqli_fetch_object($penresult);    
    $sal_app_status1 = $penfetch->f_appr;
    $sal_app_status = $sal_app_status1 + 1;
    $up_msg = mysqli_real_escape_string($con, $_POST['remark']);
    
       $up_qry = mysqli_query($con, "UPDATE `hr_employee_salary_processing` SET `f_appr`='$sal_app_status' WHERE `id`=" . $id);
        if ($up_qry)
        {

            
            $ins_up_qry = mysqli_query($con, "INSERT INTO `hr_approv_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$dte', '$id')");
        }
        if($sal_app_status==3){
            $viewquery = mysqli_query($con, "SELECT * FROM `hr_employee_salary_report` WHERE `unique_id` = '$id'");
                          while ($fetchview =mysqli_fetch_object($viewquery)) {   
                          $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id` = '$fetchview->emp_id'");
                          $exp6 = mysqli_fetch_object($query6);
                          if($exp6->mstr_ref_id==0) {
                            $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$fetchview->emp_id'"); 
                          $emp_id = $sql_fetchm->id;                          
                          } else {                          
                          $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `ref_id`='$exp6->mstr_ref_id'"); 
                          $emp_id = $sql_fetchm->id;  
                          } 

            $result = mysqli_query($con,"SELECT z.id, z.emi, x.id as salreq FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = $fetchview->emp_id AND x.`status`='1' AND z.`espay_status` = '1' AND x.`esadv_id` != '' AND z.month= '$penfetch->month'");
                           while($rs =mysqli_fetch_object($result)){                            
                            $up_qry1 = mysqli_query($con, "UPDATE `hr_earlysalary_emi_details` SET `espay_status`='3', `amount_paid` = '$rs->emi' WHERE `id`=" . $rs->id);
                            $up_qry_1 = mysqli_query($con, "UPDATE `hr_earlysalary_request` SET `status`='0' WHERE `id`=" . $rs->salreq);
                           }
                           $result1 = mysqli_query($con,"SELECT z.id, x.loan_id, x.req_id, z.emi_amount FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = $fetchview->emp_id AND x.`status`='1' AND z.`pay_status` = '1'AND z.`my_details`= '$penfetch->month'");
                           while($rs1 =mysqli_fetch_object($result1)){
                             $up_qry2 = mysqli_query($con, "UPDATE `hr_advloan_emi_month_details` SET `pay_status`='3', `amount_paid` = '$rs1->emi_amount' WHERE `id`=" . $rs1->id);

                           $lid = $rs1->loan_id;
                           $req_id = $rs1->req_id;
                             // Fetching sum of total debit amount which is disburse amount.
                            $disbursamt = mysqli_query($con,"SELECT SUM(x.l_amount) as disburseamount FROM fin_payment_entry_loan_adv x, fin_payment_entry y WHERE x.payent_id=y.id AND x.loan_id='$lid' AND y.trnsc_type='Debit' AND y.pay_approval_stat='2'");
                       
                            $disbursamtrw = mysqli_num_rows($disbursamt);
                            if($disbursamtrw > 0){
                            $disbursamtrs = mysqli_fetch_object($disbursamt);
                            $disbursamount = $disbursamtrs->disburseamount;
                        }else{
                            $disbursamount = 0;
                        }
                        
                            // Fetching sum of total credit amount.
                            $creditamt = mysqli_query($con,"SELECT SUM(x.l_amount) as creditamount FROM fin_payment_entry_loan_adv x, fin_payment_entry y WHERE x.payent_id=y.id AND x.loan_id='$lid' AND y.trnsc_type='Credit' AND y.pay_approval_stat='2'");
                            $creditamtrw = mysqli_num_rows($creditamt);
                            if($creditamtrw>0){
                            $creditamtrs = mysqli_fetch_object($creditamt);
                            $creditamount = $creditamtrs->creditamount;
                        }else{
                            $creditamount=0;
                        }
                           
                            // Fetching sum of total paid amount from monthly EMI payment.
                           $emipaidamt = mysqli_query($con,"SELECT SUM(amount_paid) as emipaidamount FROM hr_advloan_emi_month_details WHERE loan_id='$lid' AND pay_status='3'");
                            $emipaidamtrw = mysqli_num_rows($emipaidamt);
                            if($emipaidamtrw>0){
                            $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                            $emipaidamount = $emipaidamtrs->emipaidamount;
                        }else{
                             $emipaidamount=0;
                        }
                                                    
                            $paidmount = $creditamount+$emipaidamount;
                            $pendingamt = $disbursamount-$paidmount;
                            if($disbursamtrw>0 && ($creditamtrw>0 || $emipaidamtrw>0) && $disbursamount == $paidmount)
                            {
                            //--------Update pay status as closed.
                            $updates=mysqli_query($con,"UPDATE hr_advanceloan_request SET status='0' WHERE loan_id = '$lid'");
                            
                            $updates2=mysqli_query($con,"UPDATE  hr_advanceloan_cheque_details SET status='0' WHERE req_id = '$req_id'"); 
                            
                            $updates3=mysqli_query($con,"UPDATE hr_advloan_emi_month_details SET status='0' WHERE loan_id = '$lid'"); 
                            }
                        
                           }
                           $result2 = mysqli_query($con,"SELECT z.id, z.emi_amount FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = $fetchview->emp_id AND x.`status`='1' AND z.`pay_status` = '1'AND z.`my_details`= '$penfetch->month'");
                           while($rs2 =mysqli_fetch_object($result2)){
                            $up_qry2 = mysqli_query($con, "UPDATE `hr_assetfinance_emi_month_details` SET `pay_status`='3', `amount_paid` = '$rs2->emi_amount' WHERE `id`=" . $rs2->id);
                            $aflid = $rs2->astfinl_id;
                            $afreq_id = $rs2->af_req_id;
                            // Fetching sum of total debit amount which is disburse amount.
                                                     $disbursamt = mysqli_query($con,"SELECT SUM(x.`afl_amount`) as disburseamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`astfinl_id`='$aflid' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                       
                                                      $disbursamtrw = mysqli_num_rows($disbursamt);
                                                     if($disbursamtrw>0){
                                                     $disbursamtrs = mysqli_fetch_object($disbursamt);
                                                     $disbursamount = $disbursamtrs->disburseamount;
                                                     }else{
                                                       $disbursamount = 0;  
                                                     }
                        
                                                    // Fetching sum of total credit amount.
                                                     $creditamt = mysqli_query($con,"SELECT SUM(x.`afll_amount`) as creditamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`astfinl_id`='$aflid' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                                     $creditamtrw = mysqli_num_rows($creditamt);
                                                     if($creditamtrw>0){
                                                     $creditamtrs = mysqli_fetch_object($creditamt);
                                                     $creditamount = $creditamtrs->creditamount;
                                                     }else{
                                                       $creditamount=0;   
                                                     }
                                                    // Fetching sum of total paid amount from monthly EMI payment.
                                                     $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_assetfinance_emi_month_details` WHERE `astfinl_id`='$aflid' AND `pay_status`='3'");
                                                     $emipaidamtrw = mysqli_num_rows($emipaidamt);
                                                     if($emipaidamtrw>0){
                                                     $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                                                     $emipaidamount = $emipaidamtrs->emipaidamount;
                                                     }else{
                                                       $emipaidamount=0;   
                                                     }
                                                    
                                                                                                       
                                                     $paidmount = $creditamount+$emipaidamount;
                                                     $pendingamt = $disbursamount-$paidmount;
                                                      if($disbursamtrw>0 && ($creditamtrw>0 || $emipaidamtrw>0) && $disbursamount == $paidmount)
                                                      {
                                                         //--------Update pay status as closed.
                                                          $updates=mysqli_query($con,"UPDATE `hr_assetfinance_request` SET `status`='0' WHERE astfinl_id = '$aflid'");
                                                          if($updates)
                                                          {
                                                          $updates2=mysqli_query($con,"UPDATE ` hr_assetfinance_cheque_details` SET `status`='0' WHERE af_req_id = '$afreq_id'"); 
                                                          $updates3=mysqli_query($con,"UPDATE `hr_assetfinance_emi_month_details` SET `status`='0' WHERE astfinl_id = '$aflid'"); 
                                                          }
                                                          
                                                          
                                                      }
                           }

                           $emidetails = mysqli_query($con , "SELECT id FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.`month` = '$currmont' AND x.`appr_status` = '3' AND x.`deduction_id` = y.`id` AND x.`emp_srvc_reg_id` = '$emp_id'");
                           while($fetchemidetails = mysqli_fetch_object($emidetails)){
                            $up_qry3 = mysqli_query($con, "UPDATE `hr_monthly_deduction` SET `appr_status`='4' WHERE `id`=" . $emidetails->id);
                           }
        }
        }
    if ($up_qry)
    {
?>
<script>
   alert("Salary Approval Status Updated Successfully.");
   window.close();   
    window.opener.location.href = "mngempsalaryreport.php?tab=pending";   
</script>
<?php
       
    }
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Salary Approval Details: Suryam Group</title>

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
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
		<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
		


     
     


    </head>
    <body>

        <div id="wrapper">
<!-----------------------------------------heading------------------------------------------------>
	         
            
		<div id="page-wrapper" style="margin-left: 2px;margin-top:15px;">


                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
               
                    <form name="form" method="post" class="forms-sample">
                     
						 <legend><h4><b>Approval Details:</b></h4></legend>
					<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
						 

       
                            
                         
                        

                           

                        
                        <fieldset>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="message">Remark</label><br>

           <textarea name="remark" id="remark"  class="form-control" rows="3" autocomplete="off" required></textarea>
                                       </div> 
                                    </div>                  
                                   
                                 

                        </div>
                        </fieldset>

                            <div class="col-lg-12">
                                
                                  <input type="submit" name="empsalapproval" id="addapproval" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                 
                            </div>




                        </form>
                        
					
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
  
		<script src="../js/startmin.js"></script>
		
    </body>
</html>
