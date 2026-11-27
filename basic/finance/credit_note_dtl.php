<?php 
require_once('../auth.php');
require_once('../config.php'); 
include "dbFunctions.php";
$db = new Dbfunctions($con);

//print_r($_POST);

$credid = $_REQUEST['credid'];
$srch_head = $db->shownamefromidAlt("head_id","credit_notes","id=$credid");
$referrer=basename($_SERVER['HTTP_REFERER']);
//$dispatchid = $_REQUEST['dispatchid'];
$creditqry=$db->getRecordsfromDatabase("*","credit_notes_items","creditnote_id=$credid","id DESC","");
$crednoteqry=$db->getRecordsfromDatabase("*","credit_notes","id=$credid","","");
$credcnt=$creditqry->num_rows;

if($credcnt>0){
	while($crenoterec=$crednoteqry->fetch_assoc()){
		$cn_type=$crenoterec['cn_type'];
		if($cn_type==1)$cntpe="Quantity Return";
		else if($cn_type==2)$cntpe="Rate difference";
		else if($cn_type==3)$cntpe="Cash Discount";
		$dispatchid=$crenoterec['dispatch_id'];
		$cust_id=$crenoterec['cust_id'];
		$creditnote_no=$crenoterec['creditnote_no'];
		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
		else $cnno=$creditnote_no;
		$total_amt=$crenoterec['total_amt'];
		$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
		$narration=$crenoterec['narration'];
		$narr2=$crenoterec['narr2'];
		$narr3=$crenoterec['narr3'];
		$return_date=$crenoterec['return_date'];
		$to_org_id=$crenoterec['to_org_id'];
		$head_id=$crenoterec['head_id'];
		$status=$crenoterec['status'];
		$created_by=$crenoterec['created_by'];
		$ini_app_by=$crenoterec['ini_app_by'];
		$ini_app_dt=$crenoterec['ini_app_dt'];
		$format_ini_app_dt=date("d M Y",strtotime($ini_app_dt));
		$ini_app_byname=$db->shownamefromidAlt("fullname","mstr_emp","id=$ini_app_by");
		$format_return_date=date("d M Y",strtotime($return_date));
		$approved_by=$crenoterec['approved_by'];
		$updated=$crenoterec['updated'];
		$format_updated=date("d M Y",strtotime($updated));
		$approved_byname=$db->shownamefromidAlt("fullname","mstr_emp","id=$approved_by");
		if($status==1){
			$stname="Finally Approved by ".$approved_byname." on ".$format_updated;
			$ststyle="success";
		}else if($status==2){
			$stname="Initially Approved by ".$ini_app_byname." on ".$format_ini_app_dt;
			$ststyle="success";
		}else if($status==-1){
			$stname="! Pending";
			$ststyle="warning";    			
		}else{
			if($approved_by!='')$stname="! Cancelled by ".$approved_byname." on ".$format_updated;
			else $stname="! Cancelled by ".$ini_app_byname." on ".$format_ini_app_dt;
			$ststyle="danger";
		}
		//============

		$do_id=$db->shownamefromidAlt("do_id","crmwtp_dispatch_details","id=$dispatchid");
		$po_id=$db->shownamefromidAlt("po_id","crmwtp_solist","id=$do_id");
		$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
		$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'","","");
		while($compdtlrec=$compdtlqry->fetch_assoc()){
			$sid=$compdtlrec['sid'];
			$addrs_1=$compdtlrec['addrs_1'];
			$addrs_2=$compdtlrec['addrs_2'];
			$addrs_3=$compdtlrec['addrs_3'];
			$gst_no=$compdtlrec['gst_no'];
		}
		$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
		$invoice_no=$db->shownamefromidAlt("invoice_no","crmwtp_dispatch_details","id=$dispatchid");
		$challan_no=$db->shownamefromidAlt("challan_no","crmwtp_dispatch_details","id=$dispatchid");
		$custdtlqry=$db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry","fin_customers","id=$cust_id","","");
		while($custdtlrec=$custdtlqry->fetch_assoc()){
			$companynm=$custdtlrec['companynm'];
			$bilstate=$custdtlrec['bilstate'];
			$gstin=$custdtlrec['gstin'];
			$biladd=$custdtlrec['biladd'];
			$bilcity=$custdtlrec['bilcity'];
			$bilzip=$custdtlrec['bilzip'];
			$bilcntry=$custdtlrec['bilcntry'];
		}
		$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
		$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
	}
} ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Credit Note : Suryam Group</title>
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <link href="../css/timeline.css" rel="stylesheet">
        <link href="../css/startmin.css" rel="stylesheet">
        <link href="../css/morris.css" rel="stylesheet">
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
		<link rel="shortcut icon" href="images/favicon.png" />
		<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
		<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">

        <!-- <script src="../js/jquery.min.js"></script> -->
        <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
        
        <script src="../js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<script type="text/javascript" src="../calendar/datepicker.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
		<script src="../js/clock.js" type="text/javascript"></script>
		<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
		<script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>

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
					<div class="row py-2">
	                    <div class="col-lg-8">
	                        <h4><b>Credit Note (<?=$cntpe?>)</b></h4>
	                    </div>
	                    <div class="col-lg-4">
	                 		<div class="buttons-group float-right">
	                    <?php if(isset($_POST['srcpage']) && $_POST['srcpage']=="pendappr"){ ?>
		                    
		                       <!--  <a class="btn btn-primary" href="#" onclick="history.back()">Back</a> -->
		                        <button type="submit" class="btn btn-primary m-1" onclick="history.back()">Back</button>
		                  
		                <?php }else{ ?>
		                	<a class="btn btn-primary m-1" href="credit_notes.php" role="button">Add Credit Note</a>

		                  	<a class="btn btn-primary m-1" href="credit_note_list.php" role="button">Credit Note List</a>
		                <?php } ?>
		                    </div>
		                </div>
	                </div>
	                <!-- Debit note details -->
	            	   <!--  <style type='text/css'>
	            	        .addrs{width: 30%;word-wrap: break-word;vertical-align: top;}
	            	    </style> -->
	            	    <div class="row">
							<div class="col-md-12">
								<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
								  	<strong><?=$stname?></strong>
								</div> -->
								<div class="float-right mb-2">
								<div class="d-inline-block">
									<form method="POST" action="pdfdownload.php">
										<input type="hidden" name="action" value="cn_detail">
										<input type="hidden" name="credid" value="<?=$credid?>">
                              			<input type="hidden" name="cn_type" value="<?=$cn_type?>">
										<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
										<button type="submit" class="btn btn-default" style="font-weight:600">PDF Download</button>
									</form>
								</div>
								<div class="d-inline-block">
									<form method="POST" action="excelexport.php">
										<input type="hidden" name="action" value="cn_detail">
                              			<input type="hidden" name="cn_type" value="<?=$cn_type?>">
										<input type="hidden" name="credid" value="<?=$credid?>">
										<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
										<button type="submit" class="btn btn-default" style="font-weight:600">Export to Excel</button>
									</form>
								</div>
								<div class="d-inline-block">
									<button onclick="printit()" class="btn btn-default" style="font-weight:600">Print</button>
								</div>
							</div>
							</div>
						</div>
						<div class="row">
		            		<div class="panel panel-success" id="divtoprint">
								<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
								<div class="panel-body p-2">
									<div class="table-responsive">
									<table class="table table-bordered">
										<thead>
											<tr>
												<td colspan="3"><strong>Credit Note (<?=$cntpe?>)</strong></td>
											</tr>
									  </thead>
									  <tbody>
										<tr>
											<td>
												<strong>Credit Note No : </strong><?=$cnno?><br>
												<strong>Head : </strong><?=$subtypenm?><br>
												<strong>Invoice No : </strong><?=$invoice_no?><br>
												<strong>Challan No : </strong><?=$challan_no?><br>
												<strong>Return Date : </strong><?=$format_return_date?><br>
												<strong>Entered By : </strong><?=$fullname?><br>
											</td>
											<td>
												<strong>Organisation</strong><br>
												<?=$organisation?><br><?=$addrs_1?><br>
												<?=$addrs_2?><br><?=$addrs_3?>, <?=$orgstatename?><br>
												<strong>GST No : </strong><?=$gst_no?>
											</td>
											<td>
												<strong>Customer/Company</strong><br>
												<?=$companynm?><br><?=$biladd?><br>
												<?=$bilcity?>-<?=$bilzip?><br>
												<?=$custstname?>, <?=$bilcntry?><br>
												<strong>GST No : </strong><?=$gstin?>
											</td>
											
										</tr>
									  </tbody>
									</table>
									
									<table class="table table-bordered">
										<thead>
											<tr class="success">
												<?php if($cn_type==3){ ?>
												   <th align="center">Particulars</th>
												   <th align="center">HSN</th>
												<?php }else{ ?>
													<th align="center">S/N</th>
													<th align="center">Particulars</th>
													<th align="center">HSN</th>

													<?php if($cn_type==1){ ?>
													   <th class="alright">Qty Return</th>
													   <th align="center">UOM</th>
													   <th class="alright">Rate per Qty</th>
													<?php }else if($cn_type==2){ ?>
													   <th class="alright">Qty</th>
													   <th align="center">UOM</th>
													   <th class="alright">Rate Diff</th>
													<?php }
												} ?>

												<!-- <th class="alright">Quantity Returned</th>
												<th align="center">UOM</th>
												<th class="alright">Rate per Quantity</th> -->
												<th class="alright">Taxable Value</th>
												<th class="alright">IGST</th>
												<th class="alright">CGST</th>
												<th class="alright">SGST</th>
												<th class="alright">Amount</th>
											</tr>
										</thead>
										<tbody>	
											<?php 
											$sl = 0;
											$tot_qnt=0;
											$colsppn=11;
											if($cn_type==3)$colsppn-=4;
											if($credcnt>0){
												$tot_taxable=0;
												$tot_igst=0;
												$tot_cgst=0;
												$tot_sgst=0;
										    	while($creditrec=$creditqry->fetch_assoc()){
										    		$id=$creditrec['id'];
										    		$creditnote_id=$creditrec['creditnote_id'];
										    		$mat_id=$creditrec['mat_id'];
										    		if($cn_type==3){
										    		   //$colsppn-=4;
										    		   $model_name=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$mat_id");
										    		   $hsn=$creditrec['hsn'];
										    		}else{
										    			$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");	
										    			$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
										    			$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
										    			if($cn_type==1){
										    			   $ret_qty=$creditrec['ret_qty'];
										    			   $rate_per_qty=$creditrec['rate_per_qty'];
										    			}else if($cn_type==2){
										    			   $qty=$creditrec['qty'];
										    			   $rt_diff=$creditrec['rt_diff'];
										    			}
										    		}
										    		
										    		//$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");
										    		//$ret_qty=$creditrec['ret_qty'];
										    		//$rate_per_qty=$creditrec['rate_per_qty'];
										    		$tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
										    		$igst=$creditrec['igst'];
										    		if($igst>0){
										    			$igst_amnt=($igst/100)*$ret_qty_amt;
										    			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
										    		}else $igst_amnt='0.00';
										    		$cgst=$creditrec['cgst'];
										    		if($cgst>0){
										    			$cgst_amnt=($cgst/100)*$ret_qty_amt;
										    			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
										    		}else $cgst_amnt='0.00';
										    		$sgst=$creditrec['sgst'];
										    		if($sgst>0){
										    			$sgst_amnt=($sgst/100)*$ret_qty_amt;
										    			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
										    		}else $sgst_amnt='0.00';
										    		$total=$creditrec['total'];
										    		$tot_qnt+=$total;
										    		$sl++;
										    		?>
										    		<tr>
										    			<?php if($cn_type==3){ ?>
										    			   <td><?=$model_name?></td>
										    			   <td><?=$hsn?></td>
										    			<?php }else{ ?>
											    			<td><?=$sl?></td>
											    			<td><?=$model_name?></td>
											    			<td><?=$hsn?></td>
										    				<?php if($cn_type==1){ ?>
										    				   <td class="alright"><?=$ret_qty?></td>
										    				   <td><?=$uom?></td>
										    				   <td class="alright">&#8377;<?=$rate_per_qty?></td>
										    				<?php }else if($cn_type==2){ ?>
										    				   <td class="alright"><?=$qty?></td>
										    				   <td><?=$uom?></td>
										    				   <td class="alright">&#8377;<?=$rt_diff?></td>
										    				<?php }
										    			} ?>
										    			<!-- <td class="alright"><?=$ret_qty?></td>
										    			<td><?=$uom?></td>
										    			<td class="alright">&#8377;<?=$rate_per_qty?></td> -->
										    			<td class="alright">&#8377;<?=$ret_qty_amt?></td>
										    			<td class="alright">
										    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
										    				else echo $igst; ?>
										    			</td>
										    			<td class="alright">
										    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
										    				else echo $cgst; ?>
										    			</td>
										    			<td class="alright">
										    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
										    				else echo $sgst; ?>
										    			</td>
										    			<td class="alright">&#8377;<?=$total?></td>
										    		</tr>
										    		<?php
										    	}
										    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
										    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
										    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
										    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
										    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
										    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
										    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
										    	?>
										    	<tr>
										    		<td colspan="<?=$colsppn-5?>" class="alright"><strong>Total</strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
										    	</tr>
										    	<tr>
										    		<td colspan="<?=$colsppn-1?>" class="alright"><strong>Total Taxable</strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
										    	</tr>
										    	<tr>
										    		<td colspan="<?=$colsppn-1?>" class="alright"><strong>Total GST</strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
										    	</tr>
										    	<tr>
										    		<td colspan="<?=$colsppn-1?>" class="alright"><strong>Total Amount</strong></td>
										    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
										    	</tr>
										    	<tr>
										    		<td colspan="<?=$colsppn?>"><strong>Narration : </strong><?=$narration?></td>
										    	</tr>
										    	<?php if($status==1){ ?>
										    		<tr>
										    			<td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
										    		</tr>
										    		<tr>
										    			<td colspan="<?=$colsppn?>"><strong>Narration 3 : </strong><?=$narr3?></td>
										    		</tr>
										    		<tr>
										    			<td colspan="<?=$colsppn?>">
										    				<div class="alert alert-warning" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
										    				  	<strong>Initially Approved by <?=$ini_app_byname?> on <?=$format_ini_app_dt?></strong>
										    				</div>
										    			</td>
										    		</tr>
										    		<tr>
										    			<td colspan="<?=$colsppn?>">
										    				<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
										    				  	<strong><?=$stname?></strong>
										    				</div>
										    			</td>
										    		</tr>
										    	<?php }else if($status==2){ ?>
										    		<tr>
										    			<td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
										    		</tr>
										    		<tr>
										    			<td colspan="<?=$colsppn?>">
										    				<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
										    				  	<strong><?=$stname?></strong>
										    				</div>
										    			</td>
										    		</tr>
										    	<?php }
		            					    	else if($status==3){ 
		            					    		if($approved_by!=''){ ?>
		            					    			<tr>
		            					    				<td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
		            					    			</tr>
		            					    			<tr>
		            					    				<td colspan="<?=$colsppn?>"><strong>Narration 3 : </strong><?=$narr3?></td>
		            					    			</tr>
		            					    			<tr>
		            					    				<td colspan="<?=$colsppn?>">
		            					    					<div class="alert alert-warning" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
		            					    					  	<strong>Initially Approved by <?=$ini_app_byname?> on <?=$format_ini_app_dt?></strong>
		            					    					</div>
		            					    				</td>
		            					    			</tr>
		            					    			<tr>
		            					    				<td colspan="<?=$colsppn?>">
		            					    					<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
		            					    					  	<strong><?=$stname?></strong>
		            					    					</div>
		            					    				</td>
		            					    			</tr>
		            					    		<?php }else{ ?>
			            					    		<tr>
			            					    			<td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
			            					    		</tr>
			            					    		<tr>
			            					    			<td colspan="<?=$colsppn?>">
			            					    				<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
			            					    				  	<strong><?=$stname?></strong>
			            					    				</div>
			            					    			</td>
			            					    		</tr>
		            					    		<?php }
		        					    		} ?>

								    	    	<?php if($status==-1 && $_SESSION['ERP_SESS_ID']==43){ //Samarendra ?>
								    		    	<tr class="noprint">
								    		    		<td colspan="<?=$colsppn?>">
								    		    			<form name="apprform" method="POST">
								    		    				<div class="form-group">
								    		    					<label for="narr2">Narration 2</label>
								    		    					<textarea name="narr2" id="narr2" class="form-control"></textarea>
								    		    				</div>
								    		    				<div class="form-group" style="padding:0px;">
								    		    					<div class="col-md-8">
								    		    						<div id="errordiv" style="display:none;">
								    			    						<strong style="color:red;font-size: 12px;" id="errormsg"></strong>
								    			    					</div>
								    		    					</div>
								    		    					<div class="col-md-2" align="right" style="padding: 0px;">
								    			    					<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,3)">
								    			    				</div>
								    		    					<div class="col-md-2" align="right" style="padding: 0px;">
								    			    					<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Initial Approve" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,2)">
								    			    				</div>
								    		    				</div>
								    		    			</form>					    			
								    		    		</td>
								    		    	</tr>
								    	    	<?php }
								    	    	else if($status==2 && $_SESSION['ERP_SESS_ID']==18){ //sisirkumar ?>
								    		    	<tr class="noprint">
								    		    		<td colspan="<?=$colsppn?>">
								    		    			<form name="apprform" method="POST">
								    		    				<div class="form-group">
								    		    					<label for="narr2">Narration 3</label>
								    		    					<textarea name="narr3" id="narr3" class="form-control"></textarea>
								    		    				</div>
								    		    				<div class="form-group" style="padding:0px;">
								    		    					<div class="col-md-8">
								    		    						<div id="errordiv" style="display:none;">
								    			    						<strong style="color:red;font-size: 12px;" id="errormsg"></strong>
								    			    					</div>
								    		    					</div>					    					
								    		    					<div class="col-md-2" align="right" style="padding: 0px;">
								    			    					<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,3)">
								    			    				</div>
								    		    					<div class="col-md-2" align="right" style="padding: 0px;">
								    			    					<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Final Approve" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,1)">
								    			    				</div>
								    		    				</div>
								    		    			</form>					    			
								    		    		</td>
								    		    	</tr>
								    	    	<?php }
										    }else{ ?>
										    	<tr>
										    		<td colspan="<?=$colsppn?>" align="center">
										    			<strong style="color:red;">! No Record Found</strong>
										    		</td>
										    	</tr>
										    <?php } ?>
									    </tbody>
									</table>
									</div>
								</div>
							</div>
						</div>          		
	                <!-- Debit note details -->
                </section>
            </div><!-- page-wrapper-->
        	<?php require_once('../footer.php'); ?>
        </div>
        
        <script src="../js/metisMenu.min.js"></script>
        <script src="../js/startmin.js"></script>

        <script type="text/javascript">
			function printit(){
				var divToPrint=document.getElementById('divtoprint');
				var newWin=window.open('','Print-Window');
				newWin.document.open();
				newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
				newWin.document.close();
				setTimeout(function(){newWin.close();},10);
			}

			function approveCreditnote(crdid,srch_head,custs,sts){
				var referrer='<?=$referrer?>';
				var narr='';
				if(custs==-1)narr=$("#narr2").val();
				else if(custs==2)narr=$("#narr3").val();
				var ststxt='';
				if(custs==-1 && narr==""){
					$("#errormsg").html("! Narration 2 Required");
					$("#errordiv").show();
					$("#narr2").focus();
					return false;
				}else if(custs==2 && narr==""){
					$("#errormsg").html("! Narration 3 Required");
					$("#errordiv").show();
					$("#narr3").focus();
					return false;
				}else{
					$("#errormsg").html("");
					$("#errordiv").hide();
					if(sts==2)ststxt="Initially Approve";
					else if(sts==1)ststxt="Finally Approve";
					else if(sts==3)ststxt="Cancel";
					var isconfirm=confirm("Are you sure to "+ststxt+" the Credit Note ?");
					if(isconfirm==true){
						$.ajax({
							url: "util.php",
							type: "POST",
							data: {action : "CdnApproval",crdid:crdid,srch_head:srch_head,narr:narr,custs:custs,sts:sts},
							success: function(res){
							    $('#myModal').modal('toggle');
							    if(referrer=="pendingapprovals.php"){
							    	window.location.replace("../approvals/"+referrer);
							    }else{
							    	location.reload();
							    	document.location = 'credit_note_list.php';
							    }
							}
						});
					}	
				}			
			}
		</script>

    </body>
</html>
