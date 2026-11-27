<?php 
//======================================================================================
# Module Name: Expense Module
# Page Name: emp_ledr_lst.php
# About Page: This page is used for showing Employee Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2022-02-01
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-02-02
# Linked Page(s): util.php, util2.php, dbFunctions.php, etc
# Database Tables: fin_voucher, fin_voucher_details, etc
//======================================================================================

require_once('../../auth.php');
require_once('../../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

$emppid = $_SESSION['ERP_SESS_ID'];
$cnnn=$db->shownamefromidAlt("fullname","mstr_emp","id='$emppid'");
$firdt = date('d-m-Y');
$firdts = date('01-m-Y', strtotime($firdt));
?>

<!DOCTYPE html>
<html lang="en">
	<head>
	    <meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1">

	    <title>Finance Report : Suryam Group</title>

	    <!-- Bootstrap Core CSS -->
	    <link href="../../css/bootstrap.min.css" rel="stylesheet">
		<link href="../../css/responsive.css" rel="stylesheet">

	    <!-- MetisMenu CSS -->
	    <link href="../../css/metisMenu.min.css" rel="stylesheet">

	    <!-- Timeline CSS -->
	    <link href="../../css/timeline.css" rel="stylesheet">

	    <!-- Morris Charts CSS -->
	    <link href="../../css/morris.css" rel="stylesheet">

	    <!-- Custom Fonts -->
	    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

	    <!-- jQuery -->
	    <script src="../../js/jquery.min.js"></script>
	    <!-- Bootstrap Core JavaScript -->
	    <script src="../../js/bootstrap.min.js"></script>
			
			<link rel="shortcut icon" href="../../images/favicon.png" />
	    <!--Clock-->
	    <script src="../../js/clock.js" type="text/javascript"></script>
	    <!--//Clock-->
		<!-- jQuery -->
		<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
		<link href="../../css/responsive.css" rel="stylesheet">

	    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		
		<!-- Custom CSS -->
	    <link href="../../css/startmin.css" rel="stylesheet">

	    <!-- date picker -->
	    <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	    <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

    	    input, select {
    	        color: dimgray;
    	    }
	    </style>
	</head>
	<body>
		<?php include("../../includes/loader.php"); ?>
	    <div id="wrapper">
	      <!-- Navigation -->
	      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
				<?php require_once('../../header.php'); // include Header Portion ?>         
				<?php require_once('../../menu.php'); // include Menu Portion ?>
	      </nav>

	      <div id="page-wrapper">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12">
				  <h4 class="page-header  alert-success p-3">Ledger for <?=$cnnn?></h4>
               </div>
			   <div class="col-lg-12 col-md-12">
                  <form name="form" method="get" class="forms-sample">
                     <div class="form-row">
                        <div class="form-group col-lg-3 col-md-6 col-xs-6">
						<label for="frm_dt">From Date</label>
                        <div class="input-group" >
						<input type="text" name="fdts" id="fdts" value="<?php echo $firdts; ?>" class="form-control dtt" readonly>
						</div>
                        </div>
                        <div class="form-group col-lg-3 col-md-6 col-xs-6">
                           <label for="frm_dt">To Date</label>
                           <div class="input-group" >
						   <input type="text" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control dtt" readonly>
                           </div>
                        </div>
                        <div class="form-group col-lg-3 col-md-6 col-xs-6">
                           <label for="to_dt">Select Organization</label>
                           <select name="org" id="org" class="form-control" onchange="getcname(this.value)">
											<option value="">Select Organization</option>
											<?php 
											$sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
											while($rr = mysqli_fetch_object($sqll)){
												$ids = $rr->id;
												$organisation = $rr->organisation;
												?><option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php	
											} ?>
										</select>
										<input type="hidden" name="us_type" id="us_type" value="4">
										<input type="hidden" name="custid" id="custid" value="<?=$emppid?>">
										<input type="hidden" name="custname" id="custname" value="<?=$cnnn?>">
										<input type="hidden" name="cstmrtype" id="cstmrtype" value="">
						</div>
						<div class="form-group col-lg-3 col-md-6 col-xs-6">
						</div>
                        </div>
                        
                     </div>
                  </form>
               </div>
			
	        <div class="row" id="downloadiv" style="display:none;">
				<div class="col-lg-12 col-md-12">
					<div class="panel panel-default">
							<div class="row">
								<div class="col-lg-12 text-right">
									<div class="panel panel-default" style="margin-bottom: 0; padding: 5px;">
												<form method="POST" id="excelpdfrm">
													<input type="hidden" name="action" id="axntype" value="supplist4ledgr">
													<input type="hidden" id="organisation_id" name="organisation_id" value="">
													<input type="hidden" id="frm_date" name="frm_date" value="">
													<input type="hidden" id="t_date" name="t_date" value="">
													<input type="hidden" id="c_type" name="c_type" value="">
													<input type="hidden" id="c_id" name="c_id" value="">
												</form>
												<div class="row">
													<div class="col-lg-6"></div>
													<div class="col-lg-6">
													<div id="printsection">
														<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
														<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
												
														<button onclick="printlist('custlist4ledgerdiv','Manufacture Debtors Finance Report')" class="btn btn-primary" style="font-weight:600">Print</button>
													
													</div>
													</div>
												</div>
												
																							
																			
									</div>
								</div>			
												
							</div>
						
					<div class="panel-body" style="display:none;padding:5px;">
						<div class="panel panel-info" style="display:none;" id="suppdtls"></div>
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

	    <?php require_once('../../footer.php'); ?>
	    </div>
	    <!-- /#wrapper -->

	    <!-- Metis Menu Plugin JavaScript -->
	    <script src="../../js/metisMenu.min.js"></script>

	    <!-- Custom Theme JavaScript -->
	    <script src="../../js/startmin.js"></script>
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
				var us_type=$("#us_type").val();
				$("#axntype").val("emplist4ledgr");
				if(optn==1){
					$("#excelpdfrm").attr('action', 'pdf_mystatement_download2.php');
					$("#excelpdfrm").submit();
				}else if(optn==2){
					$("#excelpdfrm").attr('action', 'excelexport.php');
					$("#excelpdfrm").submit();
				}
			}

			function excelpdf2(optn){
				if(optn==1){
					$("#excelpdfrm2").attr('action', 'pdf_mystatement_download2.php');
					$("#excelpdfrm2").submit();
				}
				else if(optn==2){
					$("#excelpdfrm2").attr('action', 'excelexport.php');
					$("#excelpdfrm2").submit();
				}
			}

			function excelpdf2(optn,us_type){
				if(optn==2){
					$("#excelpdfrm2").attr('action', 'excelexport.php');
					$("#excelpdfrm2").submit();
				}
			}

			$('#org').on('change', function() {
			  	//alert( this.value );
			  	var custtype='';
			  	var custid=$("#custid").val();
			  	var us_type=$("#us_type").val();
			  	//var orgns=$("#org").val();
			  	//$('#custoptions').load('util2.php?action=empoptions&orgns='+orgns).fadeIn('fast');
				supl(custtype,custid);
			});

			$('#cstmrtype').on('change', function() {
			  	var custtype=this.value;
			  	var custid=$("#custid").val();
				supl(custtype,custid);
			});

			function userfilter(){
			  	var custtype=$("#cstmrtype").val();
			  	var custid=$("#custid").val();
				supl(custtype,custid);
			}
			
			function supl(cstmrtype,custid){
				$("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');				
				var orgns=$("#org").val();
				var us_type=$("#us_type").val();				
				if(orgns ==""){
					alert('Please Select Organisation..............');
					$('#org').css("border","2px solid #ec1313");
					$('#org').focus();	 
				}else{
					var fdts = "";
					var tdts = "";					
					var fdts=$("#fdts").val();
					var tdts=$("#tdts").val();
					var cstmrtypestmt="";
					var custidstmt="";				
					if(typeof cstmrtype=="undefined" || cstmrtype==""){
						cstmrtypestmt="";
					}
					else {
						cstmrtypestmt+="&cstmrtype="+cstmrtype;
					}	
					
					if(typeof custid=="undefined" || custid==""){
						custidstmt="";
					}
					else {
						custidstmt+="&custid="+custid;  
					}

					$("#frm_date").val(fdts);
					$("#t_date").val(tdts);
					$("#organisation_id").val(orgns);
					$("#c_type").val(cstmrtype);
					$("#c_id").val(custid);

					$("#downloadiv").show();

					var orgname=$("#org option:selected").text();
					//var headname=$("#us_type option:selected").text();
					var custname=$("#custname").val();
					var pgheading="Ledger for "+custname;
					if(orgns!='')pgheading+=" for "+orgname;
					$('#suppdtls').load('util2.php?action=emplist4ledgr&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts+'&us_type='+us_type).fadeIn('fast');
					$("#suppdtls").show();
					$(".page-header").text(pgheading);			
				}

				// $("#loader").hide();
				// $("#pageoverlay").hide();	
			}

			function getcname(vall){			
				if(vall != '') {
					var orgname=$("#org option:selected").text();
					$(".page-header").text("Employee Finance Report For "+orgname);
					$(".panel-body").show();
					$("#headdiv").show();
				}else{
					document.location="finreport.php";
				}
			}

			function showempledger(cust_id){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(cust_id);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util2.php",
					type: "POST",
					data: {action : "empledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$(".modal-title").html("Employee's Ledger Statement");
					    $(".modal-body").html(res);
					}
				});
			}

			function showInvDtls(type,invid){
				if(type==2){
					viewcndetails(invid);
				}
				else if(type==1){
					viewinvdetails(invid);
				}
				else if(type==3){
					viewexpdtl(invid);
				}
				else if(type==5){
					viewadjdtl(invid);
				}
				else if(type==6){
					viewpmtdtl(invid);
				}
			}

			/*==================Common function for all user type===================*/
				//1:supplier, 2:vendor, 3:transporter, 4: employee
				function showVendInvDtls(type,invid,usrtype){
					if((type==1 || type==2) && usrtype==4){
						vendexpdetails(type,invid,usrtype);
					}
					else if(type==1){
						vendinvdetails(invid,usrtype);
					}
					else if(type==2){
						venddbndetails(invid,usrtype);
					}
					else if(type==3){
						vendexpdetails(type,invid,usrtype);
					}
					else if(type==5){
						vendadjdetails(invid,usrtype);
					}
					else if(type==6){
						vendpmtdetails(invid,usrtype);
					}
				}

		    	function vendinvdetails(invid,usrtype){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Invoice Details");
					$.ajax({
						url: "util2.php",
						type: "POST",
						data: {action : "vendInvDtls",invid:invid,usrtype:usrtype},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function venddbndetails(debid,usrtype){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Debit Note Details");
					$.ajax({
						url: "util2.php",
						type: "POST",
						//data: {action : "vendDbnDtls",debid:debid,usrtype:usrtype},
						data: {action : "debitnotedtl",debid:debid,srch_head:usrtype},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function vendexpdetails(type,expid,usrtype){
		    		$("#invdtlmodbdy").html("");
		    		if(usrtype==4 && type==1)$("#invdtlmodhead").html("Invoice Details");
		    		else if(usrtype==4 && type==2)$("#invdtlmodhead").html("Payment Details");
		    		else $("#invdtlmodhead").html("Expense Details");
					$.ajax({
						url: "util2.php",
						type: "POST",
						data: {action : "vendExpDtls",type:type,expid:expid,usrtype:usrtype},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function vendadjdetails(adjid,usrtype){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Adjustment Entry Details");
					$.ajax({
						url: "util2.php",
						type: "POST",
						data: {action : "vendAdjDtls",adjid:adjid,usrtype:usrtype},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function vendpmtdetails(pmtid,usrtype){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Payment Details");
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
			/*==================Common function for all user type===================*/	    	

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

				var divToPrint=document.getElementById(divname);
				var newWin=window.open('','Print-Window');
				newWin.document.open();
				newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>'+hdng+'</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
				newWin.document.close();
				setTimeout(function(){newWin.close();},10);
			}
	    </script>
		<script>
			$(document).ready(function() {
			$('#org').select2();
			});
		</script>
	</body>
</html>
