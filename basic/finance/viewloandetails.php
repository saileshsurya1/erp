<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>
<?php
   $apprvby = $_SESSION['ERP_SESS_ID'];
   
   include "fin_loan/clsLoan.php";
   
   $objLoan = new clsLoan($con);
   
   
   
   if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['key']) && $_GET['key'] !="" && isset($_GET['s']) && $_GET['s'] !=""){
   
     $rowid = $_GET['id'];
   
     $loancategory = $_GET['key'];
   
     $source = $_GET['s'];
   
   }
   
   $succmsg =$errmsg =$apprvsts =$remarks ="";
   
   
   
   if(isset($_POST['apprvbtn']))
   
   {
   
     $approveStatus = mysqli_real_escape_string($con, $_POST['aprvsts']);
   
     $approveRemark = mysqli_real_escape_string($con, $_POST['aprvremark']);
   
   
   
     $reffno = mysqli_real_escape_string($con, $_POST['hidreffno']);
   
     $createdon = mysqli_real_escape_string($con, $_POST['hidcreatedon']);
   
     $loancat = mysqli_real_escape_string($con, $_POST['hidloancat']);
   
   
   
     $hidsource = mysqli_real_escape_string($con, $_POST['hidsource']);
   
   
   
     $sql = "SELECT approvalstatus FROM fin_loan_master WHERE reffno='$reffno'";
   
     $result1 = mysqli_query($con, $sql);
   
     $arrdata = mysqli_fetch_object($result1);
   
     $status = $arrdata->approvalstatus;
   
   
   
     if($status!=2){
   
       if($approveStatus=='aprv'){
   
         if($status==0){
   
           $apprvsts = "1";
   
           $remarks = "1st Approved";
   
         }
   
         if($status==1){
   
           $apprvsts = "2";
   
           $remarks = "2nd Approved";
   
         }
   
         if($status==3){
   
           $apprvsts = "1";
   
           $remarks = "1st Approved";
   
         }
   
         if($status==4){
   
           $apprvsts = "1";
   
           $remarks = "1st Approved";
   
         }
   
       }
   
       if($approveStatus=='cncl'){ 
   
         $apprvsts = "3";
   
         $remarks = "Cancel";
   
       }
   
       if($approveStatus=='rchk'){
   
         $apprvsts = "4";
   
         $remarks = "Recheck";
   
       }
   
   
   
       $insertStatus = $objLoan->insertApprvStatus($reffno, $createdon, $apprvsts, $apprvby, $approveRemark);
   
       $updateStatus = $objLoan->updateApprvStatus($reffno, $apprvsts, $remarks, $apprvby, $loancat);
   
   
   
       //=========Work Flow Notification implemented on 19-09-2022============
   
       if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['key']) && $_GET['key'] !="" && isset($_GET['s']) && $_GET['s'] !="")
   
       {
   
         $inserted_id = $_GET['id'];
   
         $key_usec = $_GET['key'];
   
         $source = $_GET['s'];
   
   
   
         if($key_usec=='sec'){
   
           $key = "SECURED";
   
         }
   
         if($key_usec=='usec'){
   
           $key = "UNSECURED";
   
         }
   
   
   
         $fetchdata = mysqli_query($con, "SELECT * FROM `fin_loan_master` WHERE `id`='$inserted_id' AND `loan_category`='$key'");
   
         $arrData = mysqli_fetch_object($fetchdata);
   
         $inserted_by = $arrData->userid;
   
   
   
         $created_on = date('Y-m-d H:i:s');
   
   
   
         if($approveStatus=='cncl' || $approveStatus=='rchk'){
   
           $apprv_id = $inserted_by;
   
         }
   
         else{
   
           $apprv_id = "43";
   
         }
   
   
   
         $page_url = "finance/viewloandetails.php?id=$inserted_id&key=$key_usec&s=maprv";
   
         $type_name = "Term Loan processing"; 
   
         $msg = $type_name." ".$reffno." is ". $remarks;
   
         
   
         saveNotice($con, $inserted_id, $type_name, $reffno, $page_url, '', $msg, $apprv_id, $apprvby, $created_on);      
   
         //=========Work Flow Notification============
   
       }
   
   
   
       if($insertStatus && $updateStatus){
   
         if($hidsource!="" && $hidsource=="paprv"){
   
          echo "<script> window.location.href='../approvals/pendingapprovals.php' </script>";
   
        }else{
   
         $succmsg = "Request raised successfully.";
   
        }
   
       }
   
       else{
   
         $errmsg = "Not Approved. Issue raised during approve.";
   
       }
   
     } 
   
   }?>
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
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>   
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5 class="page-header alert-success p-3 mb-2"><?php if(isset($_GET['id'])){echo "Loan Details";} ?></h5>
                  </div>
               </div>

               <div class="row mb-2">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                     <button class="btn btn-warning fw-bolder"onclick="javascript:history.go(-1)">Back to List</button>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6"> 
                     <button class="btn btn-info pull-right" id="emischedl"> LOAN EMI SCHEDULE </button>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 clearfix">
                     <?php
                        if(isset($succmsg) && $succmsg!=""){
                        
                        echo "<div class='alert alert-success msg'><strong> Success ! </strong> $succmsg </div>";
                        
                        }
                        
                        if(isset($errmsg) && $errmsg!=""){
                        
                        echo "<div class='alert alert-danger msg'><strong> Error ! </strong> $errmsg </div>";
                        
                        }
                        
                        ?>
                     </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="jumbotron p-3">
                        <?php
                           if(isset($rowid) && $rowid!=""){
                           
                           $data = $objLoan->fetchReffNo($rowid);
                           
                           $ReffNo = $data->reffno;
                           
                           $loancat = $data->loan_category;
                           
                           $madeon = $data->createdon; 
                           
                           }?>
                        <label class="text-danger"> Reff No : </label> 
                        <b><input type="text" id="txtreffno" value="<?=$ReffNo;?>" readonly style="border:none; background:#eee" /></b>
                        <input type="hidden" id="txtloancat" value="<?=$loancat;?>" readonly style="border:none; background:#eee" />

                        <fieldset id="loanRequestDetailsDIV">
                           <div id="loandlslink" class="well well-sm text-decoration-underline text-info fw-bolder bg-info" data-toggle="collapse" data-target="#loandlsdiv"> <span style="cursor:pointer;"> Click here to see details </span> </div>
                           <div id="loandlsdiv" class="col-lg-12 collapse"></div>
                        </fieldset>
                        <fieldset id="apprvDetailsDIV">
                           <legend class="text-primary" style="font-size:14px;"> Approval Details : </legend>
                           <?php
                              $userid = $_SESSION['ERP_SESS_ID'];
                              
                              $datas = $objLoan->fetchReffNo($rowid);
                              
                              $ReffNo = $datas->reffno;
                              
                              $prv_status = $objLoan->fetchApprvStatus($ReffNo);
                              
                              $approval_statuss = $prv_status->approvalstatus;
                              
                              if($userid=='43')
                              
                              {
                              
                              if($approval_statuss==0 || $approval_statuss==1 || $approval_statuss==4)
                              
                              {?>
                           <form method="post">
                              <div class="row col-lg-12" id="aprvDiv">
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="secrytpe">Status</label>
                                       <select name="aprvsts" id="aprvsts" class="form-control" required>
                                          <option value="">---Select---</option>
                                          <option value="aprv">Approve</option>
                                          <option value="cncl">Cancel</option>
                                          <option value="rchk">Recheck</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-4">
                                    <label for="secrytpe">Remark</label>
                                    <textarea class="form-control" name="aprvremark" id="aprvremark" required></textarea>
                                 </div>
                                 <div class="col-lg-4">
                                    <button type='submit' class='btn btn-success btn-md' name='apprvbtn' id='apprvbtn'> Approved </button>
                                 </div>
                              </div>
                              <input type="hidden" name="hidreffno" id="hidreffno" value="<?=$ReffNo;?>" readonly />
                              <input type="hidden" name="hidcreatedon" value="<?=$madeon;?>" readonly />
                              <input type="hidden" name="hidloancat" id="hidloancat" value="<?=$loancat;?>" readonly />
                              <input type="hidden" name="hidsource" value="<?=$source;?>" readonly />
                           </form>
                           <?php
                              }
                              
                              }?>
                           <div class="row col-lg-12" style="margin-top:5px">
                              <div class="table-responsive">
                                 <table class="table table-bordered table-condensed">
                                    <thead>
                                       <tr class="bg-primary">
                                          <th class="text-center">Approve Stage</th>
                                          <th class="text-center">Status</th>
                                          <th class="text-center">Remark</th>
                                          <th class="text-center">Approved By</th>
                                          <th class="text-center">Created On</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                          if(isset($rowid) && $rowid!=""){
                                          
                                            $fetchstatus = $objLoan->fetchApproveStatus($ReffNo);
                                          
                                            if($fetchstatus !="" || $fetchstatus !=null){
                                          
                                              $i = 1;
                                          
                                              foreach($fetchstatus as $aprvstatus)
                                          
                                              {?>
                                       <tr>
                                          <td class="text-center"><?php echo "Step : ".$i;?></td>
                                          <td class="text-center">
                                             <?php 
                                                $sts = $aprvstatus->approvalstatus;
                                                
                                                if($sts==1){
                                                
                                                  $aprv_sts = "Passed";
                                                
                                                }
                                                
                                                if($sts==2){
                                                
                                                  $aprv_sts = "Approved";
                                                
                                                }
                                                
                                                if($sts==3){
                                                
                                                  $aprv_sts = "Cancel";
                                                
                                                }
                                                
                                                if($sts==4){
                                                
                                                  $aprv_sts = "Recheck";
                                                
                                                }
                                                
                                                ?>
                                             <?php echo $aprv_sts;?>
                                          </td>
                                          <td><?php echo $aprvstatus->remarks;?></td>
                                          <td class="text-center">
                                             <?php $empdata = $objLoan->fetchEmpNameById($aprvstatus->approvedby);?>
                                             <?php echo $empdata->fullname;?>
                                          </td>
                                          <td class="text-center"><?php echo $aprvstatus->createdon;?></td>
                                       </tr>
                                       <?php
                                          $i++;
                                          
                                          }
                                          
                                          }
                                          
                                          }?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </fieldset>
                     </div>
                  </div>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <!--Modal Data-->
      <div class="modal" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <!-- Modal content-->
               <div class="modal-header bg-primary">
                  <button type="button" class="close" data-dismiss="modal" id="mdlclose"> &times; </button>
                  <h6 class="modal-title text-center">LOAN EMI SCHEDULE</h6>
               </div>
               <div class="modal-body" id="modalbody">
                  <ul class="nav nav-tabs">
                     <li class="active"><a data-toggle="tab" href="#home"> INSTITUTION DETAILS </a></li>
                     <li><a data-toggle="tab" href="#tab1"> DEDUCTIONS </a></li>
                     <li><a data-toggle="tab" href="#tab2"> EMI DETAILS </a></li>
                     <li><a data-toggle="tab" href="#tab3"> LOAN SCHEDULE </a></li>
                     <?php if($apprvby == '802' || $apprvby == '520'){ ?> <li><a data-toggle="tab" href="#tab4"> OLD LOAN SCHEDULE </a></li> <?php } ?>
                  </ul>
                  <?php 
                     $sql = "SELECT * FROM fin_loan_master WHERE reffno='$ReffNo'";
                     
                     $fetchdetails = mysqli_query($con, $sql);
                     
                     while($arrDatas = mysqli_fetch_object($fetchdetails)){
                     
                     $insttype = $arrDatas->inst_type;
                     
                     if($insttype == 'BANK'){
                     
                     $insttype = "BANK";
                     
                     
                     
                     $bankcode = $arrDatas->bankname;
                     
                     $bankdata = $objLoan->getBankName($bankcode);
                     
                     $bankname = $bankdata->bankname;
                     
                     
                     
                     $location = $arrDatas->banklocation;
                     
                     $ifsc = $arrDatas->bankifsc;
                     
                     
                     
                     }else{
                     
                     $insttype = "NBFC";
                     
                     
                     
                     $nbfccode = $arrDatas->nbfcname;
                     
                     $nbfcdata = $objLoan->getNBFCName($nbfccode);
                     
                     $bankname = $nbfcdata->nbfcname;
                     
                     
                     
                     $location = $arrDatas->nbfclocation;
                     
                     $ifsc = "NA";
                     
                     }
                     
                     
                     
                     $loanaccntno = $arrDatas->loan_accntno;
                     
                     $sanctiondate = $arrDatas->sancdate;
                     
                     
                     
                     $processingfee = $arrDatas->processfee;
                     
                     $insurancefee = $arrDatas->insrncamnt;
                     
                     $otheramount = $arrDatas->otheramnt;
                     
                     $totalamount = $arrDatas->totalamnt;
                     
                     
                     
                     $loanamnt = $arrDatas->loanamnt;
                     
                     $receivedamnt = $arrDatas->rcvamnt;
                     
                     }?>
                  <div class="tab-content">
                     <div id="home" class="tab-pane fade in active jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <div class="table-responsive">
                           <table class="table table-bordered table-condensed">
                              <tbody>
                                 <tr style="background-color:#00CC99; color:#FFF">
                                    <td class="text-center" colspan="8"> BANK / NBFC DETAILS </td>
                                 </tr>
                                 <tr class="text-center">
                                    <td>Institution Type </td>
                                    <td> <?php echo $insttype;?> </td>
                                    <td>Institution Name </td>
                                    <td> <?php echo $bankname;?> </td>
                                    <td>Location </td>
                                    <td> <?php echo $location;?> </td>
                                    <td>IFSC </td>
                                    <td> <?php echo $ifsc;?> </td>
                                 </tr>
                                 <tr class="text-center">
                                    <td> Loan Account No. </td>
                                    <td> <?php echo $loanaccntno;?> </td>
                                    <td> Date Of Sanction </td>
                                    <td> <?php echo $sanctiondate;?> </td>
                                    <td> Sanction Amount </td>
                                    <td> <?php echo $loanamnt;?> </td>
                                    <td> Received Amount </td>
                                    <td> <?php echo $receivedamnt;?> </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div id="tab1" class="tab-pane fade jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <div class="table-responsive">
                           <table class="table table-bordered table-condensed">
                              <tbody>
                                 <tr style="background-color:#00CC99; color:#FFF">
                                    <td class="text-center" colspan="8"> DEDUCTION DETAILS </td>
                                 </tr>
                                 <tr class="text-center">
                                    <td> Processing Fee </td>
                                    <td> Rs <?php echo $processingfee;?> </td>
                                    <td> Insurance Fee </td>
                                    <td> Rs <?php echo $insurancefee;?> </td>
                                    <td> Other Fee </td>
                                    <td> Rs <?php echo $otheramount;?> </td>
                                    <td> Total Deduction </td>
                                    <td> Rs <?php echo $totalamount;?> </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div id="tab2" class="tab-pane fade jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <?php 
                           $sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$ReffNo'";
                           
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
                           
                           }?>
                           <div class="table-responsive">
                              <table class="table table-bordered table-condensed">
                                 <tbody>
                                    <tr style="background-color:#00CC99; color:#FFF">
                                       <td class="text-center" colspan="8"> EMI DETAILS </td>
                                    </tr>
                                    <tr class="text-center">
                                       <td> Tenure </td>
                                       <td> <?php echo $tenure;?> Years </td>
                                       <td> Mode </td>
                                       <td> <?php echo ucfirst($emitype);?> </td>
                                       <td> No. of EMI </td>
                                       <td> <?php echo $totemi;?> - Installment </td>
                                       <td> Rate of Interest </td>
                                       <td> <?php echo $intrstrate;?> % </td>
                                    </tr>
                                    <tr class="text-center">
                                       <td> EMI Amount </td>
                                       <td> Rs <?php echo $emiamount;?> </td>
                                       <td> Total Interest </td>
                                       <td> Rs <?php echo $totalinterest;?> </td>
                                       <td> EMI Payment Account </td>
                                       <td> <?php echo $emipaybank;?> </td>
                                       <td> Payment Mode </td>
                                       <td> <?php echo $emipaymode;?> </td>
                                    </tr>
                                    <tr class="text-center">
                                       <td> EMI Start Date </td>
                                       <td> <?php echo $emistartdate;?> </td>
                                       <td> EMI End Date </td>
                                       <td> <?php echo $emienddate;?> </td>
                                    </tr>
                                 </tbody>
                              </table>
                           </div>
                                                 <?php
                            $queryEmiEntries = mysqli_query($con, "SELECT * FROM fin_loan_emi_entry_details WHERE flmreffno='$ReffNo' ORDER BY id ASC");
                            if($queryEmiEntries && mysqli_num_rows($queryEmiEntries) > 0){
                            ?>
                            <div class="table-responsive" style="margin-top: 15px;">
                               <table class="table table-bordered table-striped table-condensed">
                                  <thead>
                                     <tr style="background-color:#00CC99; color:#FFF">
                                        <th class="text-center" colspan="5"> EMI INSTALLMENT SCHEDULE </th>
                                      </tr>
                                      <tr style="background-color:#2e6da4; color:#fff;" class="text-center">
                                         <th class="text-center" style="width: 50px;">#</th>
                                         <th class="text-center">EMI Date</th>
                                         <th class="text-center">Principle Amount</th>
                                         <th class="text-center">EMI Interest Amount</th>
                                         <th class="text-center">Total EMI</th>
                                      </tr>
                                   </thead>
                                   <tbody>
                                      <?php
                                      $emiIdx = 1;
                                      $totSchedulePrinciple = 0;
                                      $totScheduleInterest = 0;
                                      $totScheduleTotalEmi = 0;
                                      while($entryRow = mysqli_fetch_object($queryEmiEntries)){
                                         $rPrinciple = (float)($entryRow->principlamount ?: ($entryRow->princple_amnt ?? 0));
                                         $rInterest = (float)($entryRow->interstamount ?: ($entryRow->emi_interest ?? 0));
                                         $rTotalEmi = (float)$entryRow->emi_amount;
                                         if($rTotalEmi <= 0 && ($rPrinciple > 0 || $rInterest > 0)){
                                            $rTotalEmi = $rPrinciple + $rInterest;
                                         }
                                         $totSchedulePrinciple += $rPrinciple;
                                         $totScheduleInterest += $rInterest;
                                         $totScheduleTotalEmi += $rTotalEmi;
                                         $formattedDate = (!empty($entryRow->emi_date) && $entryRow->emi_date != '0000-00-00') ? date('d-m-Y', strtotime($entryRow->emi_date)) : 'NA';
                                      ?>
                                      <tr class="text-center">
                                         <td><?php echo $emiIdx++; ?></td>
                                         <td><?php echo $formattedDate; ?></td>
                                         <td>Rs <?php echo number_format($rPrinciple, 2); ?></td>
                                         <td>Rs <?php echo number_format($rInterest, 2); ?></td>
                                         <td>Rs <?php echo number_format($rTotalEmi, 2); ?></td>
                                      </tr>
                                      <?php } ?>
                                   </tbody>
                                   <tfoot>
                                      <tr style="background-color: #f5f5f5; font-weight: bold;" class="text-center">
                                         <td colspan="2" class="text-right">Total:</td>
                                         <td>Rs <?php echo number_format($totSchedulePrinciple, 2); ?></td>
                                         <td>Rs <?php echo number_format($totScheduleInterest, 2); ?></td>
                                         <td>Rs <?php echo number_format($totScheduleTotalEmi, 2); ?></td>
                                      </tr>
                                   </tfoot>
                               </table>
                            </div>
                            <?php } ?>
                      </div>
                     <div id="tab3" class="tab-pane fade jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <div class="table-responsive">
                           <table class="table table-bordered table-condensed">
                              <tbody>
                                 <tr style="background-color:#00CC99; color:#FFF">
                                    <td class="text-center" colspan="10"> LOAN SCHEDULE </td>
                                 </tr>
                                 <tr style="background-color:#DDD">
                                    <td class="text-center"> <b>Loan Account No </b></td>
                                    <td class="text-center" colspan="9"> <b><?php echo $loanaccntno;?></b> </td>
                                 </tr>
                                 <?php
                                    $getqry = mysqli_query($con,"SELECT SUM(`emi_amt`) AS sumemi,SUM(`emi_interest`) AS sumint,SUM(`emi_principal`) AS sumprincipal FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                    
                                    $row = mysqli_fetch_object($getqry);
                                    
                                    
                                    
                                    $getqryout = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan`  WHERE `loan_id`='$ReffNo' AND paid_status='1' ORDER BY id DESC LIMIT 1");
                                    
                                    $rowout = mysqli_fetch_object($getqryout);
                                    
                                    
                                    
                                    $getsum = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                    
                                    $total_results = mysqli_num_rows($getsum);
                                    
                                    ?>
                                 <tr class="text-center">
                                    <td> Loan Amount </td>
                                    <td> Rs <?php echo $loanamnt;?> </td>
                                    <td> EMI Amount </td>
                                    <td> Rs <?php echo $emiamount;?> </td>
                                    <td> Rate of Interest </td>
                                    <td> <?php echo $intrstrate;?> % </td>
                                    <td> Total Payable </td>
                                    <td> Rs <?php echo $emiamount*$totemi;?> </td>
                                    <td> Total Principal Paid </td>
                                    <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumprincipal; } ?> </td>
                                 </tr>
                                 <tr class="text-center">
                                    <td> Total Interest Paid </td>
                                    <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumint; } ?> </td>
                                    <td> Principal Outstanding </td>
                                    <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $rowout->emi_outstanding; } ?> 
                                    </td>
                                    <td> No of EMI </td>
                                    <td> <?php echo $totemi;?> </td>
                                    <td> EMI Paid </td>
                                    <td> <?php echo $total_results;?> </td>
                                    <td> Pending EMI </td>
                                    <td> 
                                       <?php
                                          echo $totemi-$total_results;
                                          
                                          ?>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                         </div>
                        <div style="overflow-y:scroll; height:250px;">
                           <div class="table-responsive">
                              <table class="table table-bordered table-condensed table-striped">
                                 <thead>
                                    <tr style="background-color:#00CC99; color:#FFF">
                                       <td class="text-center" colspan="10"> EMI Table </td>
                                    </tr>
                                    <tr>
                                       <th class="text-center">Sl No</th>
                                       <th class="text-center">EMI Date</th>
                                       <th class="text-center">Interest</th>
                                       <th class="text-center">Principal</th>
                                       <th class="text-center">Total</th>
                                       <th class="text-center">Outstanding</th>
                                       <th class="text-center">Paid Amount</th>
                                       <th class="text-center">Status</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                     <tr style="display:none">
                                        <td colspan="5"></td>
                                        <td class="text-right"> <?php echo $loanamnt;?> </td>
                                        <td colspan="2"></td>
                                     </tr>
                                     <?php
                                        $paidPayments = array();
                                        $resultPay = mysqli_query($con, "SELECT `emi_dt`, `emi_amt` FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND `paid_status`='1'");
                                        if ($resultPay) {
                                           while ($pRow = mysqli_fetch_object($resultPay)) {
                                              $paidPayments[$pRow->emi_dt] = $pRow->emi_amt;
                                           }
                                        }

                                        $emiDtlQry = mysqli_query($con, "SELECT * FROM `fin_loan_emi_entry_details` WHERE `flmreffno`='$ReffNo' ORDER BY `id` ASC");
                                        if ($emiDtlQry && mysqli_num_rows($emiDtlQry) > 0) {
                                           $slNo = 1;
                                           $currentOutstanding = floatval($loanamnt);
                                           while ($emiRow = mysqli_fetch_object($emiDtlQry)) {
                                              $emiDt = $emiRow->emi_date;
                                              $princAmnt = floatval($emiRow->principlamount > 0 ? $emiRow->principlamount : $emiRow->princple_amnt);
                                              $intAmnt = floatval($emiRow->interstamount > 0 ? $emiRow->interstamount : $emiRow->emi_interest);
                                              $totalEmiAmnt = floatval($emiRow->emi_amount);
                                              if ($totalEmiAmnt == 0 && ($princAmnt > 0 || $intAmnt > 0)) {
                                                 $totalEmiAmnt = $princAmnt + $intAmnt;
                                              }
                                              $currentOutstanding -= $princAmnt;
                                              $outstandingDisplay = number_format(max(0, $currentOutstanding), 2, '.', '');
                                              $isPaid = isset($paidPayments[$emiDt]);
                                              $paidAmntDisplay = $isPaid ? number_format($paidPayments[$emiDt], 2, '.', '') : '-';
                                              $statusDisplay = $isPaid ? '<span style="color: #5cb85c; font-weight: bold;">Paid</span>' : '<span style="color: #d9534f; font-weight: bold;">Unpaid</span>';
                                              ?>
                                              <tr>
                                                 <td class="text-center"><?php echo $slNo++; ?></td>
                                                 <td class="text-center"><?php echo $emiDt; ?></td>
                                                 <td class="text-center"><?php echo number_format($intAmnt, 2, '.', ''); ?></td>
                                                 <td class="text-center"><?php echo number_format($princAmnt, 2, '.', ''); ?></td>
                                                 <td class="text-center"><?php echo number_format($totalEmiAmnt, 2, '.', ''); ?></td>
                                                 <td class="text-center"><?php echo $outstandingDisplay; ?></td>
                                                 <td class="text-center"><?php echo $paidAmntDisplay; ?></td>
                                                 <td class="text-center"><?php echo $statusDisplay; ?></td>
                                              </tr>
                                              <?php
                                           }
                                        } else {
                                            ?>
                                                 <tr>
                                                    <td colspan="8" class="text-center"> No Records Found </td>
                                                    
                                                 </tr>
                                              <?php
                                        }
                                     ?>
                                  </tbody>
                              </table>
                           </div>
                        </div>

                     </div>
                     <div id="tab4" class="tab-pane fade jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <div class="table-responsive">
                           <table class="table table-bordered table-condensed">
                              <tbody>
                                 <tr style="background-color:#00CC99; color:#FFF">
                                    <td class="text-center" colspan="10"> OLD LOAN SCHEDULE </td>
                                 </tr>
                                 <tr style="background-color:#DDD">
                                    <td class="text-center"> <b>Loan Account No </b></td>
                                    <td class="text-center" colspan="9"> <b><?php echo $loanaccntno;?></b> </td>
                                 </tr>
                                 <?php
                                    $getqry = mysqli_query($con,"SELECT SUM(`emi_amt`) AS sumemi,SUM(`emi_interest`) AS sumint,SUM(`emi_principal`) AS sumprincipal FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                    
                                    $row = mysqli_fetch_object($getqry);
                                    
                                    
                                    
                                    $getqryout = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan`  WHERE `loan_id`='$ReffNo' AND paid_status='1' ORDER BY id DESC LIMIT 1");
                                    
                                    $rowout = mysqli_fetch_object($getqryout);
                                    
                                    
                                    
                                    $getsum = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                    
                                    $total_results = mysqli_num_rows($getsum);
                                    
                                    ?>
                                 <tr class="text-center">
                                    <td> Loan Amount </td>
                                    <td> Rs <?php echo $loanamnt;?> </td>
                                    <td> EMI Amount </td>
                                    <td> Rs <?php echo $emiamount;?> </td>
                                    <td> Rate of Interest </td>
                                    <td> <?php echo $intrstrate;?> % </td>
                                    <td> Total Payable </td>
                                    <td> Rs <?php echo $emiamount*$totemi;?> </td>
                                    <td> Total Principal Paid </td>
                                    <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumprincipal; } ?> </td>
                                 </tr>
                                 <tr class="text-center">
                                    <td> Total Interest Paid </td>
                                    <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumint; } ?> </td>
                                    <td> Principal Outstanding </td>
                                    <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $rowout->emi_outstanding; } ?> 
                                    </td>
                                    <td> No of EMI </td>
                                    <td> <?php echo $totemi;?> </td>
                                    <td> EMI Paid </td>
                                    <td> <?php echo $total_results;?> </td>
                                    <td> Pending EMI </td>
                                    <td> 
                                       <?php
                                          echo $totemi-$total_results;
                                          
                                          ?>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                         </div>
                        <div style="overflow-y:scroll; height:250px;">
                           <div class="table-responsive">
                              <table class="table table-bordered table-condensed table-striped">
                                 <thead>
                                    <tr style="background-color:#00CC99; color:#FFF">
                                       <td class="text-center" colspan="10"> EMI Table </td>
                                    </tr>
                                    <tr>
                                       <th class="text-center">Sl No</th>
                                       <th class="text-center">EMI Date</th>
                                       <th class="text-center">Interest</th>
                                       <th class="text-center">Principal</th>
                                       <th class="text-center">Total</th>
                                       <th class="text-center">Outstanding</th>
                                       <th class="text-center">Paid Amount</th>
                                       <th class="text-center">Status</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                     <tr style="display:none">
                                        <td colspan="5"></td>
                                        <td class="text-right"> <?php echo $loanamnt;?> </td>
                                        <td colspan="2"></td>
                                     </tr>
                                     <?php
                                        $paidPayments = array();
                                        $resultPay = mysqli_query($con, "SELECT `emi_dt`, `emi_amt` FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND `paid_status`='1'");

                                           $emimonth = explode("-", $emistartdate);
                                           $fixedDateEveryMonth = isset($emimonth[2]) ? $emimonth[2] : '01';
                                           $outstanding = $latestoutstanding = "";
                                           $LoanDate = $emistartdate;

                                           for ($i = 1; $i <= $totemi; $i++) {
                                              if ($i == 1) {
                                                 $LoanDate = $emistartdate;
                                                 $P = $loanamnt;
                                              } else {
                                                 if ($emitype == 'quaterly') {
                                                    $LoanDate = date('Y-m-d', strtotime('+3 month', strtotime($LoanDate)));
                                                 } else {
                                                    $LoanDate = date('Y-m-d', strtotime('+1 month', strtotime($LoanDate)));
                                                 }
                                                 $P = ($i == 2) ? $outstanding : $latestoutstanding;
                                              }

                                              $T = $tenure;
                                              $R = $intrstrate;
                                              $instrt = ($P * $R) / 100;
                                              if ($emitype == 'quaterly') {
                                                 $mnthlyintrst = sprintf('%.2f', $instrt / 4);
                                              } else {
                                                 $mnthlyintrst = sprintf('%.2f', $instrt / 12);
                                              }
                                              $prncplamnt = sprintf('%.2f', $emiamount - $mnthlyintrst);
                                              $totalprnclamnt = sprintf('%.2f', $mnthlyintrst + $prncplamnt);

                                              if ($i == 1) {
                                                 $outstandingamnt = $loanamnt - $prncplamnt;
                                                 $outstanding = $outstandingamnt;
                                              } else {
                                                 $outstandingamnt = (($i == 2) ? $outstanding : $latestoutstanding) - $prncplamnt;
                                              }
                                              $latestoutstanding = $outstandingamnt;

                                              $isPaid = isset($paidPayments[$LoanDate]);
                                              $paidAmnt = $isPaid ? number_format($paidPayments[$LoanDate], 2, '.', '') : '-';
                                              $status = $isPaid ? '<span style="color: #5cb85c; font-weight: bold;">Paid</span>' : '<span style="color: #d9534f; font-weight: bold;">Unpaid</span>';
                                              ?>
                                              <tr>
                                                 <td class="text-center"><?php echo $i; ?></td>
                                                 <td class="text-center"><?php echo $LoanDate; ?></td>
                                                 <td class="text-center"><?php echo $mnthlyintrst; ?></td>
                                                 <td class="text-center"><?php echo $prncplamnt; ?></td>
                                                 <td class="text-center"><?php echo $totalprnclamnt; ?></td>
                                                 <td class="text-center"><?php echo sprintf('%.2f', $outstandingamnt); ?></td>
                                                 <td class="text-center"><?php echo $paidAmnt; ?></td>
                                                 <td class="text-center"><?php echo $status; ?></td>
                                              </tr>
                                              <?php
                                           }
                                        
                                     ?>
                                  </tbody>
                              </table>
                           </div>
                        </div>

                     </div>
                  </div>
               </div>
               <div class="modal-footer bg-success"></div>
            </div>
         </div>
      </div>
       
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>

      <script type = "text/javascript" src = "https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.3/jquery-ui.min.js"></script>
      <script type="text/javascript">
         $(document).ready(function(){
         
         //$(".msg").show().delay(3000).fadeOut();
         
         $('#loandlslink').click(function(){
         
         var refno = $("#txtreffno").val();
         
         var loancat = $("#txtloancat").val();
         
         $.ajax({
         
         url:"fin_loan/ajaxloandetails.php",
         
         data:{id:refno,key:loancat},
         
         type:'POST',
         
         success:function(resp){
         
         $('#loandlsdiv').html(resp);
         
         }
         
         });
         
         });
         
         
         
         $('#emischedl').click(function(){
         
         $('#myModal').show('explode', {pieces: 24}, 1000);
         
         $("#myModal").draggable();
         
         });
         
         
         
         $('#mdlclose').click(function(){
         
         $('#myModal').hide('explode', {pieces: 24}, 1000);
         
         });
         
         });
         
      </script>
   </body>
</html>