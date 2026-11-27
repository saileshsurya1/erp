<?php 
//======================================================================================
# Module Name: Finance Module
# Page Name: finreport.php
# About Page: This page is used for Finance Reports.
# Creation By: *****
# Creation Date: *****
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-12
# Linked Page(s): util.php, util2.php, dbFunctions.php, etc
# Database Tables: fin_voucher, fin_voucher_details, etc
//======================================================================================

require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
// $firdt = date('d-m-Y');
// $firdts = date('01-m-Y', strtotime($firdt));
$en_je_finv=$_POST['en_je_finv'];
$en_en_ledgdtls=$_POST['en_en_ledgdtls'];
$fcyear=$_POST['fcyear'];
$orgnname=$_POST['orgnname'];
$orggst=$_POST['orggst'];
$userstatename=$_POST['userstatename'];
if($userstatename=="")$userstatename=$_POST['userstname'];
$en_ledgdtls=base64_decode($en_je_finv);
$mothwise_gst_ledger=json_decode($en_ledgdtls,true);
//echo'<pre>';print_r($mothwise_gst_ledger);echo"</pre>";exit();

?>


<!DOCTYPE html>
<html lang="en">
	<head>
	    <meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1">

	    <title>Finance Report : Suryam Group</title>

	    <!-- Bootstrap Core CSS -->
	    <link href="../css/bootstrap.min.css" rel="stylesheet">

	    <!-- MetisMenu CSS -->
	    <link href="../css/metisMenu.min.css" rel="stylesheet">

	    <!-- Timeline CSS -->
	    <link href="../css/timeline.css" rel="stylesheet">

	    <!-- Morris Charts CSS -->
	    <link href="../css/morris.css" rel="stylesheet">

	    <!-- Custom Fonts -->
	    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

	    <!-- jQuery -->
	    <script src="../js/jquery.min.js"></script>
	    <!-- Bootstrap Core JavaScript -->
	    <script src="../js/bootstrap.min.js"></script>
			
			<link rel="shortcut icon" href="../images/favicon.png" />
	    <!--Clock-->
	    <script src="../js/clock.js" type="text/javascript"></script>
	    <!--//Clock-->
		<!-- jQuery -->

	    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

	    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		
		<!-- Custom CSS -->
	    <link href="../css/startmin.css" rel="stylesheet">

	    <!-- date picker -->
	    <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	    <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
	    <!-- date picker -->

	    <style type="text/css">
	    	ul.nav-justified>li{border: 1px solid #a4c1da;border-collapse: collapse;}
	    	ul.nav-justified>li.active{border: 1px solid #a4c1da;border-collapse: collapse;background-color: #c4e4ff;}
	    	ul.nav-justified>li.active>a{border: none !important;background-color: #c4e4ff;}
	    	.nav-tabs.nav-justified>li>a{border: none;}
	    	.nav>li>a:focus, .nav>li>a:hover, .nav>li.active>a:focus, .nav>li.active>a:hover {
	    	    text-decoration: none;
	    	    background-color: #c4e4ff;
	    	}

	    	.nav-tabs.nav-justified>li>a {
	    	    border-radius: 0px 0px 0 0;
	    	}
	    	.alright{text-align: right;}

	    	body{font-size: 12px;}

	    	.dtt2 {
    	      	z-index: 1600 !important; /* has to be larger than 1050 */
    	    }

    	    /*button, input, optgroup, select, textarea {
    	        color: dimgray;
    	    }*/

    	    input, select {
    	        color: dimgray;
    	    }
	    </style>
	</head>
	<body>
		<?php include("../includes/loader.php"); ?>
		<!-- <div id="loader" style="display:none;"></div>
		<div id="pageoverlay" style="display:none;"></div> -->
	    <div id="wrapper">
	      <!-- Navigation -->
	      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
				<?php require_once('../header.php'); // include Header Portion ?>         
				<?php require_once('../menu.php'); // include Menu Portion ?>
	      </nav>

	      <div id="page-wrapper">
			<div class="row">
				<div class="col-lg-12" id="reportheading">
					<h4 class="page-header">GST INVOICE LIST</h4>
				</div>
			</div>
	        <div class="row">
				<div class="col-lg-12">
					<div class="panel panel-default">
						<div class="panel-heading" style="padding-bottom:0px;">
							<div class="row">
								<div class="col-lg-12" id="downloadiv">
									<div class="col-lg-7"></div>
									<div class="col-lg-5" id="printsection" style="margin-bottom: 10px;">										
										<div class="col-lg-3" align="right">
											<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
										</div>
										<div class="col-lg-3" align="right">
											<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
										</div>
										<div class="col-lg-3" align="right">
											<button onclick="printlist('custlist4ledgerdiv','Manufacture Debtors Finance Report')" class="btn btn-primary" style="font-weight:600">Print</button>
										</div>
										<div class="col-lg-3" align="right">
											<form method="POST" action="gstmonthwisereport.php">
						    					<input type="hidden" name="en_en_ledgdtls" value="<?=$en_en_ledgdtls?>">
						    					<input type="hidden" name="userstatename" value="<?=$userstatename?>">
						    					<input type="hidden" name="orgnname" value="<?=$orgnname?>">
						    					<input type="hidden" name="orggst" value="<?=$orggst?>">
						    					<input type="submit" class="btn btn-danger" value="Back">
						    				</form>
										</div>
									</div>
								</div>	
							</div>
						</div>
						<div class="panel-body" style="padding:5px;">
							<div class="panel panel-info">
								<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:460px;overflow:auto;">
									<form method="POST" id="excelpdfrm">
										<input type="hidden" name="action" value="gstinvlst">
										<input type="hidden" id="fcyear" name="fcyear" value="<?=$fcyear?>">
										<input type="hidden" id="orgnname" name="orgnname" value="<?=$orgnname?>">
										<input type="hidden" id="orggst" name="orggst" value="<?=$orggst?>">
										<input type="hidden" id="userstatename" name="userstatename" value="<?=$userstatename?>">
										<input type="hidden" id="en_je_finv" name="en_je_finv" value="<?=$en_je_finv?>">
									</form>

									<script type="text/javascript">//$('#mdfr').DataTable();</script>
									<!-- Input GST -->
									<table class="table table-hover table-bordered" id="mdfr" width="100%">
									    <thead>
									    	<tr class="danger">
									    	    <td colspan="2" align="center">
									    	        <strong>Period : </strong><?=$fcyear?>
									    	    </td>
									    	    <td colspan="4" align="center">
									    	        <strong>Organisation : </strong><?=$orgnname?>
									    	    </td>
									    	    <td colspan="4" align="center">
									    	        <strong>State : </strong><?=$userstatename?>
									    	    </td>
									    	    <td colspan="3" align="center">
									    	        <strong>GST No : </strong><?=$orggst?>
									    	    </td>
									    	</tr>
									    	<tr>
									    	    <td colspan="2">
									    	        <strong>Input GST</strong>
									    	    </td>
									    	    <td colspan="11" align="center">
									    	    </td>
									    	</tr>
											<tr class="success">
												<th>S/N</th>
												<th>Party/ Dept</th>
												<th>Type</th>
												<th>State</th>
												<th>GST</th>
												<th>Invoice No.</th>
												<th>Invoice Date.</th>
												<th style="text-align: right;">Invoice Value</th>
												<th style="text-align: right;">Basic Value</th>
												<th style="text-align: right;">CGST</th>
												<th style="text-align: right;">SGST</th>
												<th style="text-align: right;">IGST</th>
												<th style="text-align: right;">Total GST</th>
											</tr>
									    </thead>
									    <tbody>
											<?php

											//if($credcnt>0){
												$sl=0;
												
												$all_invamnt=0;
												$all_taxableamnt=0;
												$all_totcgst=0;
												$all_totsgst=0;
												$all_totigst=0;
												$all_totgst=0;
										    	foreach ($mothwise_gst_ledger as $key => $dtls) {
										    		$type=$dtls['type'];
										    		if($type==1 || $type==2 || $type==3 || $type==5){
										    			$id=$dtls['id'];
										    			$username=$dtls['username'];
										    			$username=ucwords(strtolower($username));
										    			$bilstate=$dtls['bilstate'];
										    			$billstatename=$db->shownamefromidAlt("sname","prj_state","id=$bilstate");
										    			$gstno=$dtls['gstno'];
										    			$invoice_no=$dtls['invoice_no'];
										    			$all_totgst+=$ipgst=$dtls['ipgst'];
										    			$all_invamnt+=$invamnt=$dtls['invamnt'];
										    			$createddate=$dtls['createddate'];
										    			$invtype=$dtls['invtype'];
										    			$all_taxableamnt+=$taxableamnt=$dtls['taxableamnt'];
										    			$all_totcgst+=$totcgst=$dtls['totcgst'];
										    			$all_totsgst+=$totsgst=$dtls['totsgst'];
										    			$all_totigst+=$totigst=$dtls['totigst'];
										    			//$all_totgst+=$totgst=$dtls['totgst'];

										    			$ipgst=number_format((float)$ipgst, 2, '.', '');
										    			$taxableamnt=number_format((float)$taxableamnt, 2, '.', '');
										    			$totcgst=number_format((float)$totcgst, 2, '.', '');
										    			$totsgst=number_format((float)$totsgst, 2, '.', '');
										    			$totigst=number_format((float)$totigst, 2, '.', '');
										    			$totgst=number_format((float)$totgst, 2, '.', '');

										    			$sl++;
										    			?>
										    			<tr onclick="invdetails(<?=$id?>,<?=$type?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
										    				<td><?=$sl?></td>
										    				<td><?=$username?></td>
										    				<td><?=$invtype?></td>
										    				<td><?=$billstatename?></td>
										    				<td><?=$gstno?></td>
										    				<td><?=$invoice_no?></td>
										    				<td><?=$createddate?></td>
										    				<td align="right">&#8377;<?=$invamnt?></td>
										    				<td align="right">&#8377;<?=$taxableamnt?></td>
										    				<td align="right">&#8377;<?=$totcgst?></td>
										    				<td align="right">&#8377;<?=$totsgst?></td>
										    				<td align="right">&#8377;<?=$totigst?></td>
										    				<td align="right">&#8377;<?=$ipgst?></td>
										    			</tr>
										    			<?php
										    		}
										    	}
										    	if($sl>0){
											    	$all_invamnt=number_format((float)$all_invamnt, 2, '.', '');
											    	$all_taxableamnt=number_format((float)$all_taxableamnt, 2, '.', '');
											    	$all_totcgst=number_format((float)$all_totcgst, 2, '.', '');
											    	$all_totsgst=number_format((float)$all_totsgst, 2, '.', '');
											    	$all_totigst=number_format((float)$all_totigst, 2, '.', '');
											    	$all_totgst=number_format((float)$all_totgst, 2, '.', '');
											    	?>
											    	<tr>
											    		<td colspan="7" align="right"><strong>TOTAL</strong></td>
											    		<td align="right">&#8377;<strong><?=$all_invamnt?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_taxableamnt?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totcgst?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totsgst?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totigst?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totgst?></strong></td>
											    	</tr>
										    	<?php }else{ ?>
										    		<tr><td colspan="13" align="center" style="color: red;">! Record Not Found</td></tr>
										    	<?php } ?>
										</tbody>
									</table>
									<!-- Input GST -->

									<!-- Output GST -->
									<table class="table table-hover table-bordered" id="mdfr2" width="100%">
									    <thead>
									    	<tr>
									    	    <td colspan="2">
									    	        <strong>Output GST</strong>
									    	    </td>
									    	    <td colspan="11" align="center"></td>
									    	</tr>
											<tr class="success">
												<th>S/N</th>
												<th>Party/ Dept</th>
												<th>Type</th>
												<th>State</th>
												<th>GST</th>
												<th>Invoice No.</th>
												<th>Invoice Date.</th>
												<th style="text-align: right;">Invoice Value</th>
												<th style="text-align: right;">Basic Value</th>
												<th style="text-align: right;">CGST</th>
												<th style="text-align: right;">SGST</th>
												<th style="text-align: right;">IGST</th>
												<th style="text-align: right;">Total GST</th>
											</tr>
									    </thead>
									    <tbody>
											<?php

											//if($credcnt>0){
												$sl2=0;
												
												$all_invamnt=0;
												$all_taxableamnt=0;
												$all_totcgst=0;
												$all_totsgst=0;
												$all_totigst=0;
												$all_totgst=0;
										    	foreach ($mothwise_gst_ledger as $key => $dtls) {
										    		$type=$dtls['type'];
										    		if($type==11){
										    			$id=$dtls['id'];
										    			$invoice_no=$dtls['invoice_no'];
										    			$username=$dtls['username'];
										    			$username=ucwords(strtolower($username));
										    			$bilstate=$dtls['bilstate'];
										    			$billstatename=$db->shownamefromidAlt("sname","prj_state","id=$bilstate");
										    			$gstno=$dtls['gstno'];
										    			$all_invamnt+=$invamnt=$dtls['invamnt'];
										    			$createddate=$dtls['createddate'];
										    			$invtype=$dtls['invtype'];
										    			$all_taxableamnt+=$taxableamnt=$dtls['taxableamnt'];
										    			$all_totcgst+=$totcgst=$dtls['totcgst'];
										    			$all_totsgst+=$totsgst=$dtls['totsgst'];
										    			$all_totigst+=$totigst=$dtls['totigst'];
										    			$all_totgst+=$totgst=$dtls['totgst'];

										    			$invamnt=number_format((float)$invamnt, 2, '.', '');
										    			$taxableamnt=number_format((float)$taxableamnt, 2, '.', '');
										    			$totcgst=number_format((float)$totcgst, 2, '.', '');
										    			$totsgst=number_format((float)$totsgst, 2, '.', '');
										    			$totigst=number_format((float)$totigst, 2, '.', '');
										    			$totgst=number_format((float)$totgst, 2, '.', '');

										    			$sl2++;
										    			?>
										    			<tr onclick="invdetails(<?=$id?>,<?=$type?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
										    				<td><?=$sl2?></td>
										    				<td><?=$username?></td>
										    				<td><?=$invtype?></td>
										    				<td><?=$billstatename?></td>
										    				<td><?=$gstno?></td>
										    				<td><?=$invoice_no?></td>
										    				<!-- <td><a onclick="showvendorledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$vendor_name?></a></td> -->
										    				<td><?=$createddate?></td>
										    				<td align="right">&#8377;<?=$invamnt?></td>
										    				<td align="right">&#8377;<?=$taxableamnt?></td>
										    				<td align="right">&#8377;<?=$totcgst?></td>
										    				<td align="right">&#8377;<?=$totsgst?></td>
										    				<td align="right">&#8377;<?=$totigst?></td>
										    				<td align="right">&#8377;<?=$totgst?></td>
										    			</tr>
										    			<?php
										    		}
										    	}

										    	if($sl2>0){
											    	$all_invamnt=number_format((float)$all_invamnt, 2, '.', '');
											    	$all_taxableamnt=number_format((float)$all_taxableamnt, 2, '.', '');
											    	$all_totcgst=number_format((float)$all_totcgst, 2, '.', '');
											    	$all_totsgst=number_format((float)$all_totsgst, 2, '.', '');
											    	$all_totigst=number_format((float)$all_totigst, 2, '.', '');
											    	$all_totgst=number_format((float)$all_totgst, 2, '.', '');								    	
											    	?>
											    	<tr>
											    		<td colspan="7" align="right"><strong>TOTAL</strong></td>
											    		<td align="right">&#8377;<strong><?=$all_invamnt?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_taxableamnt?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totcgst?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totsgst?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totigst?></strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totgst?></strong></td>
											    	</tr>
										    	<?php }else{ ?>
										    		<tr><td colspan="13" align="center" style="color: red;">! Record Not Found</td></tr>
										    	<?php } ?>
										</tbody>
									</table>
									<!-- Output GST -->

									<!-- Payments -->
									<table class="table table-hover table-bordered" id="mdfr2" width="100%">
									    <thead>
									    	<tr>
									    	    <td colspan="2">
									    	        <strong>Payments</strong>
									    	    </td>
									    	    <td colspan="11" align="center"></td>
									    	</tr>
											<tr class="success">
												<th>S/N</th>
												<th>Type</th>
												<th>Reference</th>
												<th>Particulars</th>
												<th>Payment Date</th>
												<th style="text-align: right;">Amount</th>
											</tr>
									    </thead>
									    <tbody>
											<?php

											//if($credcnt>0){
												$sl2=0;
												
												$all_invamnt=0;
												$all_taxableamnt=0;
												$all_totcgst=0;
												$all_totsgst=0;
												$all_totigst=0;
												$all_totgst=0;
										    	foreach ($mothwise_gst_ledger as $key => $dtls) {
										    		$type=$dtls['type'];
										    		if($type==6){
										    			$id=$dtls['id'];
										    			$invoice_no=$dtls['invoice_no'];
										    			$username=$dtls['username'];
										    			$username=ucwords(strtolower($username));
										    			$bilstate=$dtls['bilstate'];
										    			$billstatename=$db->shownamefromidAlt("sname","prj_state","id=$bilstate");
										    			$gstno=$dtls['gstno'];
										    			$all_invamnt+=$invamnt=$dtls['invamnt'];
										    			$createddate=$dtls['createddate'];
										    			$invtype=$dtls['invtype'];
										    			$all_taxableamnt+=$taxableamnt=$dtls['taxableamnt'];
										    			$all_totgst+=$totgst=$dtls['totgst'];

										    			$invamnt=number_format((float)$invamnt, 2, '.', '');
										    			$taxableamnt=number_format((float)$taxableamnt, 2, '.', '');
										    			$totgst=number_format((float)$totgst, 2, '.', '');

										    			$sl2++;
										    			?>
										    			<tr onclick="pmtdetails(<?=$id?>,<?=$type?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
										    				<td><?=$sl2?></td>
										    				<td><?=$invtype?></td>
										    				<td><?=$username?></td>
										    				<td><?=$invoice_no?></td>
										    				<td><?=$createddate?></td>
										    				<td align="right">&#8377;<?=$totgst?></td>
										    			</tr>
										    			<?php
										    		}
										    	}

										    	if($sl2>0){
											    	$all_invamnt=number_format((float)$all_invamnt, 2, '.', '');
											    	$all_taxableamnt=number_format((float)$all_taxableamnt, 2, '.', '');
											    	$all_totgst=number_format((float)$all_totgst, 2, '.', '');								    	
											    	?>
											    	<tr>
											    		<td colspan="5" align="right"><strong>TOTAL</strong></td>
											    		<td align="right">&#8377;<strong><?=$all_totgst?></strong></td>
											    	</tr>
										    	<?php }else{ ?>
										    		<tr><td colspan="6" align="center" style="color: red;">! Record Not Found</td></tr>
										    	<?php } ?>
										</tbody>
									</table>
									<!-- Payment -->

								</div>
							</div>
						</div>
					</div>
				</div>
	        </div>
	      </div>

      	  	<div class="modal fade" id="myModal" role="dialog">
      		    <div class="modal-dialog modal-lg">
      		      <div class="modal-content">
      		        <div class="modal-header">
      		          <button type="button" class="close" data-dismiss="modal">&times;</button>
      		          <h4 class="modal-title">Manufacture Debtors Ledger Statement</h4>
      		        </div>
      		        <div class="modal-body" style="padding-top:0px;"></div>
      		        <div class="modal-footer">
      		          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      		        </div>
      		      </div>
      		    </div>
      	  	</div>
	      
      	  	<div class="modal fade" id="myModal2" role="dialog">
      		    <div class="modal-dialog modal-lg">
      		      <div class="modal-content">
      		        <div class="modal-header">
      		          <button type="button" class="close" data-dismiss="modal">&times;</button>
      		          <h4 class="modal-title" id="invdtlmodhead">Invoice Details</h4>
      		        </div>
      		        <div class="modal-body" style="padding-top:0px;" id="invdtlmodbdy"></div>
      		        <div class="modal-footer">
      		          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      		        </div>
      		      </div>
      		    </div>
      	  	</div>

	    <?php require_once('../footer.php'); ?>
	    </div>
	    <!-- /#wrapper -->

	    <!-- Metis Menu Plugin JavaScript -->
	    <script src="../js/metisMenu.min.js"></script>

	    <!-- Custom Theme JavaScript -->
	    <script src="../js/startmin.js"></script>
	    <script type="text/javascript">
			$(document).ready(function() { 
				startclock ();
				$( ".dtt" ).datepicker({
					dateFormat:"dd-mm-yy",
					maxDate: 0,
		            changeMonth: true,
		            changeYear: true,
					onSelect: function(dateText) {
				        //console.log("Selected date: " + dateText + "; input's current value: " + this.value);
				        userfilter();

				    }
				});

			});

	    	function invdetails(invid,usrtype){
	    		if(usrtype==1){
	    			suppinvdetails(invid);
	    		}else if(usrtype==2 || usrtype==3 || usrtype==5){
	    			vtlsinvdetails(invid,usrtype);
	    		}else if(usrtype==11){
	    			debtorinvdetails(invid);
	    		}
			}

			//vendor,transpporter,local supplier invoice details
	    	function vtlsinvdetails(invid,usrtype){
	    		$("#invdtlmodbdy").html("");
	    		$("#invdtlmodhead").html("Invoice Details");
				$.ajax({
					url: "util2.php",
					type: "POST",
					data: {action : "gstInvDtls",invid:invid,usrtype:usrtype},
					success: function(res){
					    //$(".modal-body").html(res);
					    $("#invdtlmodbdy").html(res);
					}
				});
			}

			//supplier invoice detail
	    	function suppinvdetails(invid){
	    		$("#invdtlmodbdy").html("");
	    		$("#invdtlmodhead").html("Dispatch Details");
				$.ajax({
					url: "util.php",
					type: "POST",
					data: {action : "suppInvDtls",invid:invid},
					success: function(res){
					    //$(".modal-body").html(res);
					    $("#invdtlmodbdy").html(res);
					}
				});
			}

			//manufacture debtors invoice details
			function debtorinvdetails(invid){
	    		$("#invdtlmodbdy").html("");
	    		$("#invdtlmodhead").html("Dispatch Details");
				$.ajax({
					url: "util.php",
					type: "POST",
					data: {action : "invoicedtl",invid:invid},
					success: function(res){
					    //$(".modal-body").html(res);
					    $("#invdtlmodbdy").html(res);
					}
				});
			}

			//Payment
	    	function pmtdetails(pmtid,usrtype){
	    		$("#invdtlmodbdy").html("");
	    		$("#invdtlmodhead").html("GST Payment Details");
				$.ajax({
					url: "util2.php",
					type: "POST",
					data: {action : "vendPmtDtls",pmtid:pmtid,usrtype:usrtype},
					success: function(res){
					    //$(".modal-body").html(res);
					    $("#invdtlmodbdy").html(res);
					}
				});
			}

			function excelpdf(optn){
				if(optn==1){
					$("#excelpdfrm").attr('action', 'pdfdownload2.php');
					$("#excelpdfrm").submit();
				}else if(optn==2){
					$("#excelpdfrm").attr('action', 'excelexport.php');
					$("#excelpdfrm").submit();
				}
			}

			/*function excelpdf2(optn){
				if(optn==1){
					$("#excelpdfrm2").attr('action', 'pdfdownload2.php');
					$("#excelpdfrm2").submit();
				}
				else if(optn==2){
					$("#excelpdfrm2").attr('action', 'excelexport.php');
					$("#excelpdfrm2").submit();
				}
			}

			function excelpdf2(optn,us_type){
				if(optn==1 && us_type==11){
					$("#excelpdfrm2").attr('action', 'pdfdownload.php');
					$("#excelpdfrm2").submit();
				}
				else if(optn==2){
					$("#excelpdfrm2").attr('action', 'excelexport.php');
					$("#excelpdfrm2").submit();
				}
			}*/

			function printlist(divname,heading){
				//var us_type=$("#us_type").val();
				var hdng="";
				hdng="GST Invoice List";
				var divToPrint=document.getElementById(divname);
				var newWin=window.open('','Print-Window');
				newWin.document.open();
				newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>'+hdng+'</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
				newWin.document.close();
				setTimeout(function(){newWin.close();},10);
			}
	    </script>

	</body>
</html>
