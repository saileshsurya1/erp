<?php 
    require_once('../auth.php');
    require_once('../authadmin.php'); // Set This Page For Only Admin Accessible 
    require_once('../config.php'); 
    ?>
<!-- 
   ::Page Nomenclature:: 
   # Module Name: Finance Module
   # Page Name: mngpayoverview.php
   # About Page: This page is used for uploaded payment list page with different approval stages and final bank statement as well.
   # Creation By: Gayatri Gochhayat
   # Creation Date: 16/01/2023
   # Linked Page(s): 
   # Database Tables: 
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Payment Overview : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <!-- Custom CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- jQuery -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/basic/images/favicon.png" />
       <!-- Data tables-->
       <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!-- // -->
      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
        $(document).ready(function() {
            startclock ();
            /*$('#assgnPays, #cnfrmPays, #fnlPays').DataTable({
                pagingType: "full_numbers"
            }); */
            $('#assgnPays').DataTable({
               dom: 'lBfrtip',
               //scrollX: true,
               buttons: [
                 {extend: 'copy'},
                 {extend: 'csv'},
                 {extend: 'excel'},
                 {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                 {extend: 'print',
                   customize: function(win) {
                     $(win.document.body).addClass('white-bg');
                     $(win.document.body).css('font-size', '10px');
                     $(win.document.body).find('table')
                         .addClass('compact')
                         .css('font-size', 'inherit');
                     }
                 }
               ]
             });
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
                  <div class="col-lg-12 col-md-12 col-sm-12">
                        <?php
                            if (isset($_GET['accid'])) {
                                $accid = $_GET['accid'];
                                $accqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$accid'");
                                $fthacc = mysqli_fetch_object($accqr);
                            }
                        ?>
                     <h4 class="page-header p-3 mb-2">
                        <span class="text-danger"><?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?></span> Payment Overview
                     </h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                     <div class="text-right">
                        <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning fw-bolder">Back</button>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel tabbed-panel panel-info">
                        <!-- Approvals -->
                        <?php if(isset($msge)) { echo "<b><p style=color:#05b832;>".$msge."</p></b>"; } ?>
                        <div class="panel-heading clearfix">
                           <div class="panel-title pull-left"><strong style="color: #e50808;">Opening Balance of <?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?>: &#8377; <?php if (isset($_GET['accid'])) { echo $fthacc->accamount; } ?></strong>
                           </div>
                           <div class="pull-right">
                              <ul class="nav nav-tabs fw-bolder">
                                 <li class="active">
                                    <a href="mngpayoverview.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Initial Assignment</a>
                                 </li>
                                 <li>
                                    <a href="confirmation.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Confirmation</a>
                                 </li>
                                 <li>
                                    <a href="finalstatement.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Final Statement</a>
                                 </li>
                              </ul>
                           </div>
                        </div>
                        <div class="panel-body">
                           <!-- search section -->
                           <div class="row">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction Form</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction To</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Payee Name</label>
                                    <select name="payee_name" id="payee_name" class="form-control">
                                    <option value="">-- Select Payee Name-- </option>
                                       <?php
                                          $dptqry = "SELECT DISTINCT `payee_name` FROM `fin_banking_imports` ORDER by `payee_name` desc";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->payee_name . '">' . $getdptj->payee_name . '</option>';
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Account Number</label>
                                    <select name="account_num" id="account_num" class="form-control">
                                    <option value="">-- Select Account Number-- </option>
                                       <?php
                                          $dptqry = "SELECT DISTINCT `account_num` FROM `fin_banking_imports` ORDER by `account_num` desc";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->account_num . '">' . $getdptj->account_num . '</option>';
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction Type</label>
                                    <select name="transac_type" id="transac_type" class="form-control">
                                       <option value="">-- Select Transaction Type-- </option>
                                       <option value="Debit">Debit</option>
                                       <option value="Credit">Credit </option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                                 <input type="hidden" name="bankaccid" id="bankaccid" value="<?php echo $_GET['accid'];?>"/>
                                 <input type="hidden" name="parameter" id="parameter" value="initial"/>
                                 <input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" /> 
                                 <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
                              </div>
                           </div>
                           <!-- search end -->
                           <div class="tab-content" id="filterdata">
                              <div class="tab-pane fade in active" id="initial">
                                 <!------------------- Initial Assignment Table ------------------->
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="assgnPays">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>#</th>
                                             <th>Transaction Date</th>
                                             <th>PR No.</th>
                                             <th>Payee Name.</th>
                                             <th>Account No.</th>
                                             <th>Transaction Type</th>
                                             <th>Deposits</th>
                                             <th>Withdrawals</th>
                                             <th>Operations</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $bnkacc = $_GET['accid'];
                                             $result = mysqli_query($con,"SELECT x.*, x.id as paymntid, y.*, y.id as stmntid FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND y.`status`='1' AND y.`bnkacc_id`='$bnkacc' AND x.`is_pay_aprvd`='0' ORDER BY x.`transac_dt` ASC");
                                             $i=1;
                                             while($fetch=mysqli_fetch_object($result))
                                             {
                                             ?>
                                          <tr>
                                             <td><?php echo $i; ?></td>
                                             <td><?php echo $fetch->transac_dt ? $fetch->transac_dt:"Not Given"; ?></td>
                                             <td><?php echo $fetch->pr_num ? $fetch->pr_num:"Not Given"; ?></td>
                                             <td><?php echo $fetch->payee_name ? $fetch->payee_name:"Not Given"; ?></td>
                                             <td><?php echo $fetch->account_num ? $fetch->account_num:"Not Given"; ?></td>
                                             <td><?php echo $fetch->transac_type ? $fetch->transac_type:"Not Given"; ?></td>
                                             <?php if ($fetch->transac_type == "Credit") { ?>
                                             <td>
                                                <?php echo "&#8377; ".$fetch->transac_amt; ?>
                                             </td>
                                             <td>&#8377; 0.00</td>
                                             <?php } else { ?>
                                             <td>&#8377; 0.00</td>
                                             <td>
                                                <?php echo "&#8377; ".$fetch->transac_amt; ?>
                                             </td>
                                             <?php } ?>
                                             <!-- <td>&#8377; <?php // echo $fetch->running_amt; ?></td> -->
                                             <!-- <td nowrap>
                                                <?php
                                                   /*$chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
                                                   $fthpay = mysqli_fetch_object($chckqr);
                                                   if($empid==20 || $empid==87){
                                                     if(mysqli_num_rows($chckqr) == 0) { */?>
                                                <button type="button" name='assigns' id='assigns' class='btn btn-danger btn-xs' onclick='window.open("payassign.php?bimpid=<?php //echo $fetch->paymntid; ?>", "_blank", "width=600, height=500");'><strong>Assign</strong></button>
                                                <?php //} else { ?>
                                                <button type="button" name='assignd' id='assignd' class='btn btn-success btn-xs' onclick='window.open("addpayentry.php?bimpid=<?php //echo $fetch->paymntid; ?>&peid=<?php //echo $fthpay->id; ?>", "_blank", "width=1100, height=800");'><strong>Assigned</strong></button>
                                                <?php //}
                                                   //} ?>
                                                </td> -->
                                             <td nowrap>
                                                <?php
                                                   $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
                                                   $fthpay = mysqli_fetch_object($chckqr);
                                                   $empid = $_SESSION['ERP_SESS_ID'];
                                                   if($empid==20 || $empid==87){
                                                     if(mysqli_num_rows($chckqr) == 0) { ?>
                                                   <button type="button" name='assigns' id='assigns' class='btn btn-danger btn-xs' onclick='window.open("payassign.php?bimpid=<?php echo $fetch->paymntid; ?>", "_blank", "width=600, height=500");'><strong>Assign</strong></button>
                                                  <!--  <button type="button" class="btn btn-danger btn-xs" onclick="openpaymentassignModal(<?php //echo $fetch->paymntid; ?>)">Assign modal</button> -->
                                                <?php } else { ?>
                                                   <button type="button" name='assignd' id='assignd' class='btn btn-success btn-xs' onclick='window.open("addpayentry.php?bimpid=<?php echo $fetch->paymntid; ?>&peid=<?php echo $fthpay->id; ?>", "_blank", "width=1100, height=800");'><strong>Assigned</strong></button>
                                                <?php }
                                                   } ?>
                                             </td> 
                                          </tr>
                                          <?php $i++; } ?>
                                       </tbody>
                                    </table>
                                 </div>
                                 <!------------------- Initial Assignment End ------------------->
                              </div>
                           </div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->
               </div>
            </section>
            <!-- Modal -->
            <div class="modal fade" id="paymentassignModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
               <div class="modal-dialog modal-lg" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Payment Assignment</h5>
                     </div>
                     <div class="modal-body" id="payassign_result">
                        
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                     </div>
                  </div>
               </div>
            </div>
            <!-- modal end -->
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
      <script type="text/javascript">
         $(document).ready(function(){    
            $('#filter').click(function(){//for filter
                var from_date = $('#from_date').val();  
                var to_date = $('#to_date').val(); 
                var payee_name = $('#payee_name').val();  
                var account_num = $('#account_num').val(); 
                var transac_type = $('#transac_type').val(); 
                var bankaccid = $('#bankaccid').val();
                var parameter = $('#parameter').val();
                  $.ajax({  
                     url:"payment_assign/paymentassignfilter.php",  
                     method:"POST",  
                     data:{from_date:from_date,to_date:to_date,payee_name:payee_name,account_num:account_num,transac_type:transac_type,bankaccid:bankaccid,parameter:parameter},  
                     success:function(response)  
                     {  
                        if(response == 5){
                           alert('Please Select At least One option');
                        }else if(from_date !='' && to_date =='' || from_date =='' && to_date !=''){
                           alert('Both The date need for showing result');
                        }else{
                           $("#filterdata").html(response);
                            $('#assgnPays').DataTable({
                               "pagingType": "full_numbers",
                               "searching": false
                           });  
                        }
                     }  
                  });
            });  
         });  
        function openpaymentassignModal(bankimportid){
            $('#paymentassignModal').modal();//to open assign modal
            $.ajax({
                 url:"paymentassignmodal.php",
                 data:{bankimportid:bankimportid},
                 type:'POST',
                 success:function(response) {
                    $("#payassign_result").html(response);
                 },
                error: function(jqXHR, textStatus, errorThrown) {
                   console.log(textStatus, errorThrown);
                }
            });
        }
      </script>
   </body>
</html>