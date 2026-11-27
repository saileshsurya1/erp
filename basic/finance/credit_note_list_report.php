<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   include "dbFunctions.php";
   $db = new Dbfunctions($con);
   $edt = date('Y-m-d');
   $edt_b41month=date('Y-m-d', strtotime('-30 day', strtotime($edt)));
   $cy = date('Y');
   //$empid = $_SESSION['ERP_SESS_ID'];
   
   if(isset($_POST['fromdt']) && $_POST['fromdt']!='' && isset($_POST['todt']) && $_POST['todt']!=''){
   	$fromdt=$_POST['fromdt'];
   	$todt=$_POST['todt'];
   }else{
   	$fromdt=$edt_b41month;
   	$todt=$edt;	
   }
   $dtstmt="AND return_date BETWEEN '$fromdt' AND '$todt'";
   if(isset($_POST['srch_org_id']) && $_POST['srch_org_id']!=''){
   	$srch_org_id=$_POST['srch_org_id'];
   	$orgstmt="AND to_org_id=$srch_org_id";
   }else $orgstmt="";
   
   if(isset($_POST['srch_head']) && $_POST['srch_head']!=''){
   	$srch_head=$_POST['srch_head'];
   	$headstmt="AND head_id=$srch_head";
   }else $headstmt="";
   
   if(isset($_POST['srch_cust']) && $_POST['srch_cust']!=''){
   	$srch_cust=$_POST['srch_cust'];
   	$custstmt="AND cust_id=$srch_cust";
   }else $custstmt="";
   
   if(isset($_POST['srch_status']) && $_POST['srch_status']!=''){
   	$srch_status=$_POST['srch_status'];
   	$stsstmt="AND status=$srch_status";
   }else $stsstmt="";
   
   $orgres=$db->getRecordsfromDatabase("id,organisation","prj_organisation","id>0","","");
   $headres=$db->getRecordsfromDatabase("id,subtypenm","fin_grouping_subtype","grptypnm=5","","");
   $custres=$db->getRecordsfromDatabase("id,companynm","fin_customers","id IN(SELECT DISTINCT(cust_id) FROM credit_notes)","","");
   
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Credit Note : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">

      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <script src="../js/clock.js" type="text/javascript"></script>
      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!-- date picker -->
      <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
      <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
      <!-- date picker -->
    <style type="text/css">
         td{
         font-weight: normal;
         }
         .alright{text-align: right;}
      </style>
      <script>
         $(document).ready(function() { 
           startclock ();
         });
         if ( window.history.replaceState ) {
             window.history.replaceState( null, null, window.location.href );
         }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3 fw-bolder">Credit Note List</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <form id="filterform" method="POST" action="">
                        <div class="form-row">
                           <div class="form-group col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <label for="pid"><b>Organisation</b></label>
                              <select class="form-control input-sm" name="srch_org_id" id="srch_org_id" onchange="subform()">
                                 <option value="">Select Organisation</option>
                                 <?php while($orgrec=$orgres->fetch_assoc()){
                                    if($srch_org_id==$orgrec['id'])$sell='selected';
                                    else $sell='';
                                    ?>
                                 <option value="<?=$orgrec['id']?>" <?=$sell?>><?=$orgrec['organisation']?></option>
                                 <?php
                                    } ?>
                              </select>
                           </div>
                           <div class="form-group col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <label for="pid"><b>Head</b></label>
                              <select class="form-control input-sm" name="srch_head" id="srch_head" onchange="subform()">
                                 <option value="">Select Head</option>
                                 <?php while($headrec=$headres->fetch_assoc()){
                                    if($srch_head==$headrec['id'])$sell='selected';
                                    else $sell='';
                                    ?>
                                 <option value="<?=$headrec['id']?>" <?=$sell?>><?=$headrec['subtypenm']?></option>
                                 <?php
                                    } ?>
                              </select>
                           </div>
                           <div class="form-group col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <label for="frm_dt">From Date</label>
                              <div id='datetimepicker1'>
                                 <input type="text" name="fromdt" id="fromdt" class="form-control input-sm dtt" value="<?=$fromdt?>" readonly placeholder="Select Date">
                              </div>
                           </div>
                           <div class="form-group col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <label for="to_dt">To Date</label>
                              <div id='datetimepicker2'>
                                 <input type="text" name="todt" id="todt" class="form-control input-sm dtt" value="<?=$todt?>" readonly placeholder="Select Date">
                              </div>
                           </div>
                           <div class="form-group col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <label for="pid"><b>Customer</b></label>
                              <select class="form-control input-sm" name="srch_cust" id="srch_cust" onchange="subform()">
                                 <option value="">Select Customer</option>
                                 <?php while($custrec=$custres->fetch_assoc()){
                                    if($srch_cust==$custrec['id'])$sell='selected';
                                    else $sell='';
                                    ?>
                                 <option value="<?=$custrec['id']?>" <?=$sell?>><?=$custrec['companynm']?></option>
                                 <?php
                                    } ?>
                              </select>
                           </div>
                           <div class="form-group col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <label for="pid"><b>Status</b></label>
                              <select class="form-control input-sm" name="srch_status" id="srch_status" onchange="subform()">
                                 <option value="">Select</option>
                                 <option value="1" <?php if($srch_status==1)echo'selected'; ?>>Finally Approved</option>
                                 <option value="-1" <?php if($srch_status==-1)echo'selected'; ?>>Pending</option>
                                 <option value="2" <?php if($srch_status==2)echo'selected'; ?>>Initially Approved</option>
                                 <option value="3" <?php if($srch_status==3)echo'selected'; ?>>Cancelled</option>
                              </select>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <?php 
                              if(isset($_POST['srch_org_id']) || isset($_POST['srch_head']) || isset($_POST['srch_cust'])|| isset($_POST['srch_status']) || isset($_POST['fromdt']) || isset($_POST['todt'])){
                              
                              		$todt = $_POST['todt'];
                              		$fromdt = $_POST['fromdt'];
                              		$srch_org_id = $_POST['srch_org_id'];
                              		$srch_head = $_POST['srch_head']; 
                              		$srch_cust = $_POST['srch_cust']; 
                              		$srch_status = $_POST['srch_status']; 
                              ?>  
                           <form method="post" class="form-inline" action="downld_credit_note_reprt.php?todt=<?php echo $todt ?>&fromdt=<?php echo $fromdt ?>&srch_org_id=<?php echo $srch_org_id ?>&srch_head=<?php echo $srch_head ?>&srch_cust=<?php echo $srch_cust ?>&srch_status=<?php echo $srch_status ?>"> 
                              <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                           </form>
                           <form method="post" class="form-inline" action="downld_credit_note_reprt_xlxs.php?todt=<?php echo $todt ?>&fromdt=<?php echo $fromdt ?>&srch_org_id=<?php echo $srch_org_id ?>&srch_head=<?php echo $srch_head ?>&srch_cust=<?php echo $srch_cust ?>&srch_status=<?php echo $srch_status ?>">
                              <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                           </form>
                           <!-- <button onclick="printlist()" style="margin-right: 10px;" class="btn btn-xs btn-info pull-right">Print</button> -->
                           <a href="credit_note_list_report.php" type="button" style="margin-right: 10px;" class="btn btn-info btn-xs pull-right"><span class = "glyphicon glyphicon-refresh"><span></a>
                           </br>
                           <?php } ?>
                        </div>

                        <div class="panel-body p-2" id="divtoprint2">
                           <table id="example" class="table table-striped table-hover table-bordered" width="100%">
                              <thead>
                                 <tr class="success">
                                    <th>S/N</th>
                                    <th>Credit Note No</th>
                                    <th>Invoice No</th>
                                    <th>Return Date</th>
                                    <th>Amount</th>
                                    <th>Organisation</th>
                                    <th>Head</th>
                                    <th>Customer/Company</th>
                                    <th>Status</th>
                                    <th class="noprint">Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $creditqry=$db->getRecordsfromDatabase("*","credit_notes","id>0 $dtstmt $orgstmt $headstmt $custstmt $stsstmt","updated DESC","");
                                    $credcnt=$creditqry->num_rows;
                                    //$credcnt=0;//static
                                    
                                      	if($credcnt>0){
                                      		$slno=0;
                                       	while($creditrec=$creditqry->fetch_assoc()){
                                       		$slno++;
                                       		$id=$creditrec['id'];
                                       		$dispatch_id=$creditrec['dispatch_id'];
                                       		$cust_id=$creditrec['cust_id'];
                                       		$creditnote_no=$creditrec['creditnote_no'];
                                       		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
                                       		else $cnno=$creditnote_no;
                                       		$to_org_id=$creditrec['to_org_id'];
                                       		$head_id=$creditrec['head_id'];
                                       		$return_date=$creditrec['return_date'];
                                       		$format_return_date=date("d M Y",strtotime($return_date));
                                       		$status=$creditrec['status'];
                                       		$total_amt=$creditrec['total_amt'];
                                       		$status=$creditrec['status'];
                                    
                                       		if($status==1){
                                       			$stname="Finally Approved";
                                       			$ststyle="style='color:green';";
                                       		}else if($status==-1){
                                       			$stname="Pending";
                                       			$ststyle="style='color:orange';";
                                       		}else if($status==2){
                                       			$stname="Initially Approved";
                                       			$ststyle="style='color:lawngreen';";
                                       		}else if($status==3){
                                       			$stname="Cancelled";
                                       			$ststyle="style='color:red';";									    			
                                       		}
                                    
                                       		$invoice_no=$db->shownamefromidAlt("invoice_no","crmwtp_dispatch_details","id=$dispatch_id");
                                       		$companynm=$db->shownamefromidAlt("companynm","fin_customers","id=$cust_id");
                                       		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
                                       		//$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
                                       		$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
                                        	?>
                                 <tr>
                                    <td align="center"><?=$slno?></td>
                                    <td><?=$cnno?></td>
                                    <td><?=$invoice_no?></td>
                                    <td><?=$format_return_date?></td>
                                    <td align="right"><?=$total_amt?></td>
                                    <td><?=$organisation?></td>
                                    <td><?=$subtypenm?></td>
                                    <td><?=$companynm?></td>
                                    <td><strong <?=$ststyle?>><?=$stname?></strong></td>
                                    <td class="noprint">
                                       <!-- <button class="btn btn-xs btn-success" data-toggle="modal" data-target="#myModal" onclick="viewdetails(11,<?=$id?>)">Detail</button> -->
                                       <form method="POST" action="credit_note_dtl.php">
                                          <input type="hidden" name="srch_head" value="11">
                                          <input type="hidden" name="credid" value="<?=$id?>">
                                          <input type="submit" value="Details" class="btn btn-xs btn-success">
                                       </form>
                                    </td>
                                 </tr>
                                 <?php }
                                    } ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
         </div>
         <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog modal-lg">
               <div class="modal-content">
                  <div class="modal-header">
                     <button type="button" class="close" data-dismiss="modal">&times;</button>
                     <h4 class="modal-title">Credit Note Details</h4>
                  </div>
                  <div class="modal-body" style="padding-top:0px;"></div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
               </div>
            </div>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>

      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
   <script type="text/javascript">
      function printlist(){
      	var divToPrint=document.getElementById('divtoprint2');
      	var newWin=window.open('','Print-Window');
      	newWin.document.open();
      	newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td colspan="9" align="center"><strong>Credit Note List</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
      	newWin.document.close();
      	setTimeout(function(){newWin.close();},10);
      }
      function viewdetails(srch_head,credid){
      $.ajax({
      url: "util.php",
      type: "POST",
      data: {action : "creditnotedtl",srch_head:srch_head,credid:credid},
      success: function(res){
         $(".modal-body").html(res);
      }
      });
      }
      
      $(document).ready(function() {
      $('#example').DataTable({
                 dom: 'lBfrtip',
                 scrollY: 300,
                 scrollX: true,
                 buttons: [
                     'csv', 'excel', 'pdf', 'print'
                 ]
       		});
       $( ".dtt" ).datepicker({
       	dateFormat:"yy-mm-dd",
       	maxDate: 0,
      		onSelect: function(dateText) {
      	        subform();
      	    }
       });
      } );
      
      function subform(){
      $("#filterform").submit();
      }
   </script>
</html>