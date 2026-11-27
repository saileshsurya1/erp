<?php 
require_once('../auth.php');
require_once('../config.php');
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
// ini_set('display_errors', 1);
//  ini_set('display_startup_errors', 1);
//  error_reporting(E_ALL);
// $firdt = date('d-m-Y');
// $firdts = date('01-m-Y', strtotime($firdt));
$en_en_ledgdtls=$_POST['en_en_ledgdtls'];
$en_ledgdtls=base64_decode($en_en_ledgdtls);
$ledgdtls=json_decode($en_ledgdtls,true);
$userstatename=$_POST['userstatename'];
$orgnname=$_POST['orgnname'];
$orggst=$_POST['orggst'];


//==========financial year============
if(date("m")>3){
	$curryr=date("Y");
	$nextyr=date("Y")+1;	
}else{
	$curryr=date("Y")-1;
	$nextyr=date("Y");
}

$fcyear=$curryr.'-'.$nextyr;
$yrr2=$nextyr; 
for ($yrr=$curryr; $yrr>2013 ; $yrr--) {
	$fyr_array[]=$yrr.'-'.$yrr2;
	$yrr2--;
}

require_once("fin_year.php");
//==========financial year============


$mothwise_gst_ledger=array();
foreach ($finYearArray as $key => $monarray) {
	$tobeserch=$monarray['year'].'-'.sprintf("%02d", $monarray['month']);
	foreach ($ledgdtls as $fvalue) {
		$digitmonth=sprintf("%02d", $monarray['month']);
		$mname=date("F",strtotime("2022-".$digitmonth.'-01'));		
		if(stripos($fvalue['createddate'], $tobeserch)!==false){
			$mothwise_gst_ledger[$mname."-".$monarray['year']][]=$fvalue;
			//$mothwise_gst_ledger[$monarray['month']."/".$monarray['day']."/".$monarray['year']][]=$fvalue;
		}
	}
	if(!isset($mothwise_gst_ledger[$mname."-".$monarray['year']])){
		$mothwise_gst_ledger[$mname."-".$monarray['year']]='';
	}
}

$en_mothwise_gst_ledger=json_encode($mothwise_gst_ledger);
$encen_mothwise_gst_ledger=base64_encode($en_mothwise_gst_ledger);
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
					<h4 class="page-header">GST MONTH WISE STATEMENT</h4>
				</div>

				<?php //echo"<pre>";print_r($ledgdtls);echo"</pre>"; ?>
			</div>
	        <div class="row">
				<div class="col-lg-12">
					<div class="panel panel-default">
						<div class="panel-heading" style="padding-bottom:0px;">
							<div class="row" style="margin-bottom: 10px;">
								<div class="col-lg-2">
									<select class="form-control" name="financial_year" id="financial_year" onchange="showmonthwisegstreport()">
										<?php foreach ($fyr_array as $ffyr) {
											if($fcyear==$ffyr)$sel="selected";
											else $sel='';
											?><option value="<?=$ffyr?>" <?=$sel?>><?=$ffyr?></option><?php
										}?>
									</select>
								</div>
								<div class="col-lg-7"></div>
								<div class="col-lg-3" id="downloadiv" style="padding:0px;">
									<!-- <form method="POST" id="excelpdfrm">
										<input type="hidden" name="action" value="gstmonthwiserpt">
										<input type="hidden" id="fcyear" name="fcyear" value="<?=$fcyear?>">
										<input type="hidden" id="orgnname" name="orgnname" value="<?=$orgnname?>">
										<input type="hidden" id="orggst" name="orggst" value="<?=$orggst?>">
										<input type="hidden" id="userstatename" name="userstatename" value="<?=$userstatename?>">
										<input type="hidden" id="encen_mothwise_gst_ledger" name="encen_mothwise_gst_ledger" value="<?=$encen_mothwise_gst_ledger?>">
									</form> -->
										<div class="col-lg-3" align="right">
											<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
										</div>
										<div class="col-lg-3" align="right">
											<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
										</div>
										<div class="col-lg-3" align="right">
											<button onclick="printlist('custlist4ledgerdiv','Manufacture Debtors Finance Report')" class="btn btn-primary" style="font-weight:600">Print</button>
										</div>
										<div class="col-lg-3">
											<form method="POST" action="finreport.php">
						    					<!-- <input type="hidden" name="en_en_ledgdtls" value="<?=$en_en_ledgdtls?>">
						    					<input type="hidden" name="userstatename" value="<?=$userstatename?>"> -->
						    					<input type="hidden" name="orgnname" value="<?=$orgnname?>">
						    					<!-- <input type="hidden" name="orggst" value="<?=$orggst?>"> -->
						    					<input type="submit" class="btn btn-danger" value="Back">
						    				</form>
										</div>
								</div>
							</div>
						</div>
						<div class="panel-body" style="padding:5px;">
							<div class="panel panel-info">
								<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:460px;overflow:auto;">
									<script type="text/javascript">//$('#mdfr').DataTable();</script>
									<table class="table table-hover table-bordered" id="mdfr" width="100%">
									    <thead>
									    	<tr>
									    	    <td colspan="2" align="center">
									    	        <strong>Period : </strong><?=$fcyear?>
									    	    </td>
									    	    <td colspan="2" align="center">
									    	        <strong>Organisation : </strong><?=$orgnname?>
									    	    </td>
									    	    <td colspan="2" align="center">
									    	        <strong>State : </strong><?=$userstatename?>
									    	    </td>
									    	    <td colspan="2" align="center">
									    	        <strong>GST No : </strong><?=$orggst?>
							    	            	<form method="POST" id="excelpdfrm">
							    	        			<input type="hidden" name="action" value="gstmonthwiserpt">
							    	        			<input type="hidden" id="fcyear" name="fcyear" value="<?=$fcyear?>">
							    	        			<input type="hidden" id="orgnname" name="orgnname" value="<?=$orgnname?>">
							    	        			<input type="hidden" id="orggst" name="orggst" value="<?=$orggst?>">
							    	        			<input type="hidden" id="userstatename" name="userstatename" value="<?=$userstatename?>">
							    	        			<input type="hidden" id="encen_mothwise_gst_ledger" name="encen_mothwise_gst_ledger" value="<?=$encen_mothwise_gst_ledger?>">
							    	        		</form>
									    	    </td>
									    	</tr>
											<tr class="info">
												<th width="2%">S/N</th>
												<th width="10%">Month</th>
												<th width="16%" style="text-align: right;">Opening Balance</th>
												<th width="16%" style="text-align: right;">Input GST</th>
												<th width="16%" style="text-align: right;">Output GST</th>
												<th width="16%" style="text-align: right;">Payments</th>
												<th width="16%" style="text-align: right;">Cummulative</th>
												<th class="noprint">Action</th>
											</tr>
									    </thead>
									    <tbody>
									    	
											<?php

											//if($credcnt>0){
												$sl=0;
												$obbb=0;
												$all_ipgst=0;
												$all_opgst=0;
												$all_cumm=0;
												$cumm='0.00';
										    	foreach ($mothwise_gst_ledger as $datekey => $finv) {

										    		if($finv!=''){
										    			$tot_ipgst=0;
										    			$tot_opgst=0;
										    			$tot_pmt=0;
										    			foreach ($finv as $key => $custrec) {
										    				if($custrec['type']==6){
										    					$tot_pmt+=$custrec['ipgst'];
										    				}else if($custrec['type']==11){
										    					$tot_opgst+=$custrec['opgst'];
										    				}else{
										    					$tot_ipgst+=$custrec['ipgst'];
										    				}
											    		}
											    		$all_ipgst+=$tot_ipgst;
											    		$all_opgst+=$tot_opgst;
											    		$all_pmt+=$tot_pmt;
											    		$cnt=count($finv);
											    		$cumm=$finv[$cnt-1]['cumm'];
											    		$all_cumm+=$cumm;
										    		}else{
										    			$tot_ipgst=0;
										    			$tot_opgst=0;
										    			$tot_pmt=0;
										    			//$cumm='';
										    		}

										    		if($sl==0){
										    			$obbb=$cumm+$tot_opgst-$tot_ipgst-$tot_pmt;
										    		}
											    		
										    		if($tot_ipgst!='')$tot_ipgst=number_format((float)$tot_ipgst, 2, '.', '');			    		
										    		if($tot_opgst!='')$tot_opgst=number_format((float)$tot_opgst, 2, '.', '');			    		
										    		if($tot_pmt!='')$tot_pmt=number_format((float)$tot_pmt, 2, '.', '');			    		
										    		if($cumm!='')$cumm=number_format((float)$cumm, 2, '.', '');			    		
										    		$obbb=number_format((float)$obbb, 2, '.', '');			    		
										    		$sl++;
										    		?>
										    		<tr>
										    			<td align="center"><?=$sl?></td>
										    			<!-- <td><a onclick="showvendorledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$vendor_name?></a></td> -->
										    			<td><?=$datekey?></td>
										    			<td align="right"><?php if($sl==1)echo'&#8377;'.$obbb; ?></td>
										    			<td align="right"><?php if($tot_ipgst!='')echo'&#8377;'.$tot_ipgst;else echo'0.00'; ?></td>
										    			<td align="right"><?php if($tot_opgst!='')echo'&#8377;'.$tot_opgst;else echo'0.00'; ?></td>
										    			<td align="right"><?php if($tot_pmt!='')echo'&#8377;'.$tot_pmt;else echo'0.00'; ?></td>
										    			<td align="right"><?php if($cumm!='')echo'&#8377;'.$cumm;else echo'0.00'; ?></td>
										    			<!-- <td align="right">&#8377;<?=$tot_ipgst?></td> -->
										    			<td class="noprint">
										    				<?php if($finv!=''){
										    					$je_finv=json_encode($finv,true);
										    					$en_je_finv=base64_encode($je_finv);
										    					?>
										    					<form method="POST" action="gstinvlist.php">
										    						<input type="hidden" name="en_je_finv" value="<?=$en_je_finv?>">
										    						<input type="hidden" name="en_en_ledgdtls" value="<?=$en_en_ledgdtls?>">
										    						<input type="hidden" name="fcyear" value="<?=$fcyear?>">
										    						<input type="hidden" name="orgnname" value="<?=$orgnname?>">
										    						<input type="hidden" name="orggst" value="<?=$orggst?>">
										    						<input type="hidden" name="userstatename" value="<?=$userstatename?>">
										    						<input type="submit" class="btn btn-success btn-xs" value="Details" style="padding:0px 5px;">
										    					</form>
										    				<?php } ?>
										    			</td>
										    		</tr>
										    		<?php
										    		
										    	} ?>
										    <input type="hidden" name="en_en_ledgdtls" id="en_en_ledgdtls" value="<?=$en_en_ledgdtls?>">
										    <input type="hidden" name="userstname" id="userstname" value="<?=$userstatename?>">
										    <input type="hidden" name="orggst" id="orggst" value="<?=$orggst?>">
										    <input type="hidden" name="orgnname" id="orgnname" value="<?=$orgnname?>">
										</tbody>
									</table>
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
      		          <h4 class="modal-title" id="invdtlmodhead">Invoice/ Credit Note Details</h4>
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

			function excelpdf(optn){
				if(optn==1){
					$("#excelpdfrm").attr('action', 'pdfdownload2.php');
					$("#excelpdfrm").submit();
				}
				else if(optn==2){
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

			function showmonthwisegstreport(){
				var financial_year=$("#financial_year").val();
				var en_en_ledgdtls=$("#en_en_ledgdtls").val();
				var userstname=$("#userstname").val();
				var orgnname=$("#orgnname").val();
				var orggst=$("#orggst").val();

				$("#excelpdfrm #fcyear").val(financial_year);

				$.ajax({
					url: "util4.php",
					type: "POST",
					data: {action : "showmonthwisegstreport",financial_year:financial_year,en_en_ledgdtls:en_en_ledgdtls,userstname:userstname,orgnname:orgnname,orggst:orggst},
					success: function(res){
						$("#custlist4ledgerdiv").html(res);
					}
				});
			}	    	

			function printlist(divname,heading){
				var us_type=$("#us_type").val();
				var hdng="";
				if(us_type==1){
					hdng="Supplier Finance Report";
				}
				else if(us_type==2){
					hdng="Vendor Finance Report";
				}
				else if(us_type==3){
					hdng="Transporter Finance Report";
				}
				else if(us_type==4){
					hdng="Employee's Finance Report";
				}
				else if(us_type==11){
					hdng="Manufacture Debtors Finance Report";
				}
				else if(us_type==15){
					hdng="General Ledger Finance Report";
				}
				else if(us_type==16){
					hdng="GST Finance Report";
				}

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
