<?php 
//======================================================================================
# Module Name: Finance Module
# Page Name: finreport.php
# About Page: This page is used for Finance Reports.
# Creation By: *****
# Creation Date: *****
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-04-26
# Linked Page(s): util.php, util2.php, dbFunctions.php, etc
# Database Tables: fin_voucher, fin_voucher_details, etc
//======================================================================================

require_once('../auth.php');
require_once('../config.php');

$firdt = date('d-m-Y');
$firdts = date('01-m-Y', strtotime($firdt));

if(isset($_POST['orgnname'])){
	$orgnname=$_POST['orgnname'];
	$hedtypee=16;
	//echo $orgnname;
	//echo'<script>getcname(1);</script>';
}else{
	$hedtypee='';
}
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

	    <!-- select2 -->
	    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	    <!-- select2 -->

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
    	    
    	    #showledgerstmtdiv{
    	    	max-height:500px;overflow:scroll;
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
					<h4 class="page-header">Finance Reports/ Statements</h4>
				</div>
			</div>
	        <div class="row">
				<div class="col-lg-12">
					<div class="panel panel-default">
						<div class="panel-heading" style="padding-bottom:0px;">
							<div class="row" style="margin-bottom: 10px;">
								<div class="col-lg-6">
									<div class="col-lg-6" style="padding:0px;" id="datediv">
										<div class="col-lg-6" style="padding-left:5px;">
											<div class="form-group">
												<input type="text" name="fdts" id="fdts" value="<?php echo $firdts; ?>" class="form-control dtt" readonly>
											</div>
										</div>
										<div class="col-lg-6" style="padding-left:5px;">
											<div class="form-group">
												<input type="text" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control dtt" readonly>
											</div>
										</div>
									</div>
									<div class="col-lg-6" style="padding:0px;">
										<div class="col-lg-6" style="padding-left:0px;">
											<select name="org" id="org" class="form-control" onchange="getcname(this.value)">
												<option value="">Select organization</option>
												<option value="1000" <?php if($orgnname=="All")echo'selected'; ?>>All</option>
												<?php 
												$sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
												while($rr = mysqli_fetch_object($sqll)){
													$ids = $rr->id;
													$organisation = $rr->organisation;
													if($orgnname==$organisation)$sel='selected';
													else $sel='';
													?><option value="<?php echo $ids; ?>" <?=$sel?>><?php echo $organisation; ?></option><?php	
												} ?>
											</select>
										</div>
										<div class="col-lg-6" style="display:none;padding-left:0px;" id="headdiv">
											<!-- <select name="us_type" id="us_type" class="form-control" onchange="supl()"> -->
											<select name="us_type" id="us_type" class="form-control">
												<option value="">Select Head</option>
												<option value="1000">All</option>
												<option value="1">Supplier</option>
												<option value="2">Vendor</option>
												<option value="3">Transporter</option>
												<option value="4">Employee's</option>
												<option value="11">Manufacture Debtors</option>
												<option value="12">EPC Debtors</option>
												<option value="15">General Ledger</option>
												<option value="16" <?php if($hedtypee==16)echo'selected'; ?>>GST</option>
												<option value="17">TDS Payable</option>
												<option value="18">TDS Receivable</option>
												<option value="19">TDS Salary</option>
												<option value="20">EPF Payable</option>
												<option value="21">Employee EPF</option>
												<option value="22">Employer EPF</option>
												<option value="23">Employer EPS</option>
												<option value="24">ESI Payable</option>
												<option value="25">Employee ESI</option>
												<option value="26">Employer ESI</option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-lg-6" id="downloadiv" style="display:none;padding:0px;">
									<!-- <div class="col-lg-3" style="padding-left: 0px;" id="csttypediv">
										<select name="cstmrtype" id="cstmrtype" class="form-control">
											<option value="">Select Type</option>
											<option value="Individual">Individual</option>
											<option value="Business">Business</option>
										</select>
									</div> -->
									<div class="col-lg-7" id="custoptions" style="padding-left: 0px;">
										<select name="custid" id="custid" class="form-control">
											<option value="">Select Customer</option>
										</select>
									</div>
									<form method="POST" id="excelpdfrm" target="_blank">
										<input type="hidden" name="action" id="axntype" value="supplist4ledgr">
										<input type="hidden" id="organisation_id" name="organisation_id" value="">
										<input type="hidden" id="frm_date" name="frm_date" value="">
										<input type="hidden" id="t_date" name="t_date" value="">
										<input type="hidden" id="c_type" name="c_type" value="">
										<input type="hidden" id="c_id" name="c_id" value="">
									</form>
									<div class="col-lg-5" id="printsection">
										<div class="col-lg-4" align="right">
											<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
										</div>
										<div class="col-lg-4" align="right">
											<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
										</div>
										<div class="col-lg-4" align="right">
											<button onclick="printlist('custlist4ledgerdiv','Manufacture Debtors Finance Report')" class="btn btn-primary" style="font-weight:600">Print</button>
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

      	  	<?php
      	  	if(isset($_POST['orgnname'])){
      	  		include("loadgstlist.php");
      	  	}
      	  	?>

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

				var hedtypee='<?php echo $hedtypee; ?>';
				if(hedtypee==16){
					$("#csttypediv").hide();
					$("#datediv").hide();
					$("#custoptions").hide();
				}

			});

			function excelpdf(optn){
				var us_type=$("#us_type").val();
				//alert(us_type);
				var orgns=$("#orgns").val();
				var custid=$("#custid").val();
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
						

				if(us_type==1000){
					$("#axntype").val("allList4ledgr");
				}else if(us_type==1){
					$("#axntype").val("supplist4ledgr");
				}
				else if(us_type==2){
					$("#axntype").val("vendlist4ledgr");
				}
				else if(us_type==3){
					$("#axntype").val("translist4ledger");
				}
				else if(us_type==4){
					$("#axntype").val("emplist4ledgr");
				}
				else if(us_type==11){
					$("#axntype").val("custlist4ledgr");
				}
				else if(us_type==12){
					$("#axntype").val("epclist4ledgr");
				}
				else if(us_type==15){
					$("#axntype").val("genlist4ledgr");
				}
				else if(us_type==16 || us_type==17 || us_type==18 || us_type==19){
					if(optn==1){
						//$("#axntype").val("gstlist4ledgr");
						$("#organisation_id2").val(orgns);
						$("#c_id2").val(custid);
						$("#frm_date2").val(from_date);
						$("#t_date2").val(to_date);	
						$("#excelpdfrm3").attr('action', 'pdfdownload2.php');
						$("#excelpdfrm3").submit();
					}else if(optn==2){
						$("#organisation_id2").val(orgns);
						$("#c_id2").val(custid);
						$("#frm_date2").val(from_date);
						$("#t_date2").val(to_date);	
						$("#excelpdfrm3").attr('action', 'excelexport.php');
						$("#excelpdfrm3").submit();
					}
						
				}
				else if(us_type==20 || us_type==21 || us_type==22 || us_type==23 || us_type==24 || us_type==25 || us_type==26){
					$("#epfpayable").attr('action', 'mpdfdownld.php');
					$("#epfpayable").submit();
				}

				if(optn==1 && (us_type==1000 || us_type==1 || us_type==2 || us_type==11 || us_type==12)){
					$("#excelpdfrm").attr('action', 'pdfdownload.php');
					$("#excelpdfrm").submit();
				}
				else if(optn==1 && (us_type==3 || us_type==4 || us_type==15)){
					$("#excelpdfrm").attr('action', 'pdfdownload2.php');
					$("#excelpdfrm").submit();
				}
				else if(optn==2 && (us_type==1000 || us_type==1 || us_type==2 || us_type==3 || us_type==4 || us_type==11 || us_type==15)){
					$("#excelpdfrm").attr('action', 'exptocsv.php');
					$("#excelpdfrm").submit();
				}
				else if(optn==2 && (us_type==20 || us_type==21 || us_type==22 || us_type==23 || us_type==24 || us_type==25 || us_type==26)){
					$("#epfpayable").attr('action', 'exptocsv.php');
					$("#epfpayable").submit();
				}
				else if(optn==2 && us_type!=16 && us_type!=17 && us_type!=18 && us_type!=19){
					$("#excelpdfrm").attr('action', 'excelexport.php');
					$("#excelpdfrm").submit();
				}
			}

			function excelpdf2(optn){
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
				if(optn==1){
					if(us_type==1){
						$("#excelpdfrm2").attr('action', 'pdfdownload.php');
						$("#excelpdfrm2").submit();
					}
					else if(us_type==11){
						$("#excelpdfrm2").attr('action', 'pdfdownload.php');
						$("#excelpdfrm2").submit();
					}
					else if(us_type==12){
						$("#excelpdfrm2").attr('action', 'pdfdownload.php');
						$("#excelpdfrm2").submit();
					}
					else if(us_type==17){
						var secid=$("#secid").val();
						$("#section_id").val(secid);
						$("#excelpdfrm3 #action").val("tdsinvlist");
						$("#excelpdfrm3").attr('action', 'pdfdownload2.php');
						$("#excelpdfrm3").submit();
					}
					else if(us_type==18){
						var secid=$("#secid").val();
						$("#section_id").val(secid);
						$("#excelpdfrm3 #action").val("tdsinvlist2");
						$("#excelpdfrm3").attr('action', 'pdfdownload2.php');
						$("#excelpdfrm3").submit();
					}
					else if(us_type==19){
						var secid=$("#secid").val();
						$("#section_id").val(secid);
						$("#excelpdfrm3 #action").val("tdssallist");
						$("#excelpdfrm3").attr('action', 'pdfdownload2.php');
						$("#excelpdfrm3").submit();
					}
				}else if(optn==2){
					if(us_type==17){
						var secid=$("#secid").val();
						$("#section_id").val(secid);
						$("#excelpdfrm3 #action").val("tdsinvlist");
						$("#excelpdfrm3").attr('action', 'excelexport.php');
						$("#excelpdfrm3").submit();
					}
					else if(us_type==18){
						var secid=$("#secid").val();
						$("#section_id").val(secid);
						$("#excelpdfrm3 #action").val("tdsinvlist2");
						$("#excelpdfrm3").attr('action', 'excelexport.php');
						$("#excelpdfrm3").submit();
					}
					else if(us_type==19){
						var secid=$("#secid").val();
						$("#section_id").val(secid);
						$("#excelpdfrm3 #action").val("tdssallist");
						$("#excelpdfrm3").attr('action', 'excelexport.php');
						$("#excelpdfrm3").submit();
					}
					else if(us_type!=17 && us_type!=18 && us_type!=19){
						$("#excelpdfrm2").attr('action', 'excelexport.php');
						$("#excelpdfrm2").submit();
					}
				}
			}

			$('#us_type').on('change', function() {
			  	//alert( this.value );
			  	var custtype='';
			  	var custid='';
			  	var us_type=this.value;
			  	var orgns=$("#org").val();
			  	if(us_type ==1000){ //All	
					$('#custoptions').hide();
					$("#datediv").show();
				}			
			  	else if(us_type ==1){ //New supplier	
					$('#custoptions').load('util.php?action=supplieroptions&orgns='+orgns).fadeIn('fast');
					$("#datediv").show();
					$("#custoptions").show();
				}			
				else if(us_type ==2){ //new vendor	
					$('#custoptions').load('util2.php?action=vendoptions&orgns='+orgns).fadeIn('fast');
					$("#datediv").show();
					$("#custoptions").show();
				}			
				else if(us_type ==3){ //new transporter
					$('#custoptions').load('util2.php?action=trnsprtroptions&orgns='+orgns).fadeIn('fast');
					$("#datediv").show();
					$("#custoptions").show();
				}			
				else if(us_type ==4){ //new employee
					$('#custoptions').load('util2.php?action=empoptions&orgns='+orgns).fadeIn('fast');
					$("#datediv").show();
					$("#custoptions").show();
				}			
				else if(us_type ==11){ //manufacture debtor
					$('#custoptions').load('util.php?action=custoptions&orgns='+orgns).fadeIn('fast');
					$("#datediv").show();
					$("#custoptions").show();
				}			
				else if(us_type ==12){ //EPC debtor
					$('#custoptions').load('util.php?action=epccustoptions&orgns='+orgns).fadeIn('fast');
					$("#datediv").show();
					$("#custoptions").show();
					$("#csttypediv").hide();
				}			
				else if(us_type ==15){ //general Ledger
					$('#custoptions').load('util4.php?action=genoptions&orgns='+orgns).fadeIn('fast');
					$("#datediv").show();
					$("#custoptions").show();
				}			
				else if(us_type ==16){ //gst
					$("#csttypediv").hide();
					$("#datediv").hide();
					$("#custoptions").hide();
					//$('#custoptions').load('util4.php?action=gstoptions&orgns='+orgns).fadeIn('fast');
				}			
				else if(us_type ==17){ //TDS Payable
					$("#datediv").show();
					$("#custoptions").show();
					$("#csttypediv").hide();
					$('#custoptions').load('util4.php?action=tdsvendoptions&orgns='+orgns).fadeIn('fast');
				}			
				else if(us_type ==18){ //TDS Receivable
					$("#datediv").show();
					$("#custoptions").show();
					$("#csttypediv").hide();
					$('#custoptions').load('util4.php?action=tdscolloptions&orgns='+orgns).fadeIn('fast');
				}			
				else if(us_type ==19){ //TDS on Salary
					$("#datediv").show();
					$("#custoptions").show();
					$("#csttypediv").hide();
					$('#custoptions').load('util4.php?action=tdssaloptions&orgns='+orgns).fadeIn('fast');
				}			
				else if(us_type==20 || us_type==21 || us_type==22 || us_type==23 || us_type==24 || us_type==25 || us_type==26){ //EPF & ESI
					$("#datediv").show();
					$("#custoptions").hide();
					$("#csttypediv").hide();
					//$('#custoptions').load('util4.php?action=tdssaloptions&orgns='+orgns).fadeIn('fast');
				}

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
				//alert(custid);
				$("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
				//$("#usertype"+us_type).addClass("active");					
				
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

					//var cstmrtype=$("#cstmrtype").val();
					//var custid=$("#custid").val();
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

					//console.log('us_type='+us_type+'\norgns='+orgns+'\ncstmrtypestmt='+cstmrtypestmt+'\ncustidstmt='+custidstmt+'\nfdts='+fdts+'\ntdts='+tdts);

					$("#frm_date").val(fdts);
					$("#t_date").val(tdts);
					$("#organisation_id").val(orgns);
					$("#c_type").val(cstmrtype);
					$("#c_id").val(custid);

					if(us_type==1000 || us_type==1 || us_type==2 || us_type==3 || us_type==4 || us_type==11 || us_type==12 || us_type==15 || us_type==16 || us_type==17 || us_type==18 || us_type==19 || us_type==20 || us_type==21 || us_type==22 || us_type==23 || us_type==24 || us_type==25 || us_type==26){
						$("#downloadiv").show();
					}else{
						$("#downloadiv").hide();
						$("#cstmrtype").val("");
						$("#custid").val("");
					}

					var orgname=$("#org option:selected").text();
					var headname=$("#us_type option:selected").text();
					var pgheading="Finance Reports/ Statements";
					if(orgns!='')pgheading+=" For "+orgname;
					if(us_type>0){
						pgheading=headname+" "+pgheading;
						//if(us_type == "1")$('#suppdtls').load('suplr.php?orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');//old supplier
						//if(us_type == "2")$('#suppdtls').load('vendor.php?orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');//old vendor	
						//if(us_type == "3")$('#suppdtls').load('transport.php?orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');//old trans
						
						if(us_type ==1){//New supplier							
							$('#suppdtls').load('util.php?action=supplierlist4ledger&orgns='+orgns+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}			
						else if(us_type ==2){ //new vendor							
							$('#suppdtls').load('util2.php?action=vendlist4ledger&orgns='+orgns+custidstmt+'&fdts='+fdts+'&tdts='+tdts+'&us_type='+us_type).fadeIn('fast');
						}			
						else if(us_type ==3){ //new transport							
							$('#suppdtls').load('util2.php?action=translist4ledger&orgns='+orgns+custidstmt+'&fdts='+fdts+'&tdts='+tdts+'&us_type='+us_type).fadeIn('fast');
						}			
						else if(us_type ==4){ //new emp							
							$('#suppdtls').load('util2.php?action=emplist4ledgr&orgns='+orgns+custidstmt+'&fdts='+fdts+'&tdts='+tdts+'&us_type='+us_type).fadeIn('fast');
						}
						//else if(us_type == "4")$('#suppdtls').load('employee.php?orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						else if(us_type ==11){	//						
							$('#suppdtls').load('util.php?action=custlist4ledger&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==12){	//epc debtor						
							$('#suppdtls').load('util4.php?action=epclist4ledger&orgns='+orgns+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==15){	//general ledger						
							$('#suppdtls').load('util4.php?action=genlist4ledger&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==16){	//gst						
							//$('#suppdtls').load('util4.php?action=gstlist4ledger&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts+custidstmt).fadeIn('fast');
							$('#suppdtls').load('util4.php?action=gstlist4ledger&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==17){	//tds payable						
							$('#suppdtls').load('util4.php?action=tdslist4ledger&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts+custidstmt).fadeIn('fast');
						}
						else if(us_type ==18){	//tds Receivable						
							$('#suppdtls').load('util4.php?action=tdsRecLst4Ldgr&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts+custidstmt).fadeIn('fast');
						}
						else if(us_type ==19){	//tds on salary						
							$('#suppdtls').load('util4.php?action=tdsSalLst4Ldgr&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts+custidstmt).fadeIn('fast');
						}
						else if(us_type ==20){	//EPF Payable						
							$('#suppdtls').load('util4.php?action=epfPayLdgr&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==21){	//Employee EPF						
							$('#suppdtls').load('util4.php?action=empEpfLdgr&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==22){	//Employer EPF						
							$('#suppdtls').load('util4.php?action=emprEpfLdgr&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==23){	//Employer EPS						
							$('#suppdtls').load('util4.php?action=emprEpsLdgr&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==24){	//ESI Payable						
							$('#suppdtls').load('util4.php?action=esiPayLdgr&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==25){	//Employee ESI						
							$('#suppdtls').load('util4.php?action=empEsiLdgr&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==26){	//Employer ESI						
							$('#suppdtls').load('util4.php?action=emprEsiLdgr&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						else if(us_type ==1000){	//All
							//alert("working fine");					
							$('#suppdtls').load('util3.php?action=AllLdgr&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
						}
						$("#suppdtls").show();
					}else $("#suppdtls").hide();
					$(".page-header").text(pgheading);			
				}

				// $("#loader").hide();
				// $("#pageoverlay").hide();	
			}

			function getcname(vall){			
	            //$( "#suppdtls" ).load(window.location.href + " #suppdtls" );				
				if(vall != '') {
					var orgname=$("#org option:selected").text();
					var pgheading=$(".page-header").text();
					$(".page-header").text("Finance Reports/ Statements For "+orgname);
					$("#us_type").val("");
					$(".panel-body").show();
					$("#headdiv").show();
					$("#suppdtls").hide();
					$("#downloadiv").hide();
					//$('#cnmdiv').load('orgnm.php?idd='+vall).fadeIn('fast');
					//$("#reportheading").load('orgnm.php?idd='+vall).fadeIn('fast');
				}else{
					document.location="finreport.php";
				}
			}

			function showledger(cust_id){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(cust_id);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util.php",
					type: "POST",
					data: {action : "showledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$("#myModal .modal-title").html("Manufacture Debtor's Finance Report");
					    $(".modal-body").html(res);
					}
				});
			}

			function showepcledger(cust_id){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(cust_id);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util4.php",
					type: "POST",
					data: {action : "showepcledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$("#myModal .modal-title").html("EPC Debtor's Finance Report");
					    $(".modal-body").html(res);
					}
				});
			}

			function showTdsVenDtl(vendid,secid){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(vendid);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util4.php",
					type: "POST",
					data: {action : "showTdsVenDtl",vendid:vendid,secid:secid,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$("#myModal .modal-title").html("TDS Invoice List");
					    $(".modal-body").html(res);
					}
				});
			}

			function showTdsCollDtl(vendid,secid){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(vendid);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util4.php",
					type: "POST",
					data: {action : "showTdsCollDtl",vendid:vendid,secid:secid,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$("#myModal .modal-title").html("TDS Receivable Invoice List");
					    $(".modal-body").html(res);
					}
				});
			}

			function showTdsSalDtl(vendid,secid){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(vendid);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util4.php",
					type: "POST",
					data: {action : "showTdsSalDtl",vendid:vendid,secid:secid,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$("#myModal .modal-title").html("TDS Receivable Invoice List");
					    $(".modal-body").html(res);
					}
				});
			}

			function showsupplierledger(cust_id){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(cust_id);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util.php",
					type: "POST",
					data: {action : "showsupplierledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$(".modal-title").html("Supplier's Ledger Statement");
					    $(".modal-body").html(res);
					}
				});
			}

			function showgeneralledger(cust_id){
				var from_date=$("#from_date").val();
				var to_date=$("#to_date").val();
				var orgns=$("#orgns").val();
				var us_type=$("#us_type").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(cust_id);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "util4.php",
					type: "POST",
					data: {action : "showvgeneralledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,us_type:us_type,orgns:orgns},
					success: function(res){
						$(".modal-title").html("General Ledger Statement");
					    $(".modal-body").html(res);
					}
				});
			}

			function showEsiDtls(type,unique_id){
				//alert(unique_id);
				var esihead='';
				if(type==1){
					esihead="Employee ESI";
				}else if(type==2){
					esihead="Employer ESI";
				}
				$.ajax({
					url: "util3.php",
					type: "POST",
					data: {action : "showesildgdtls",type:type,unique_id:unique_id},
					success: function(res){
						$(".modal-title").html(esihead+" Details");
					    $(".modal-body").html(res);
					}
				});
			}

			function showEpfDtls(type,unique_id){
				var epfhead='';
				if(type==1){
					epfhead="Employee EPF";
				}else if(type==2){
					epfhead="Employer EPF";
				}else if(type==3){
					epfhead="Employer EPS";
				}
				$.ajax({
					url: "util3.php",
					type: "POST",
					data: {action : "showepfldgdtls",type:type,unique_id:unique_id},
					success: function(res){
						$(".modal-title").html(epfhead+" Details");
					    $(".modal-body").html(res);
					}
				});
			}

	    	function epfesipmtdetails(type,pmtid){
				$.ajax({
					url: "util4.php",
					type: "POST",
					data: {action : "epfesipmtdtl",type:type,pmtid:pmtid},
					success: function(res){
					    $(".modal-title").html("Payment Details");
					    $(".modal-body").html(res);
					}
				});
			}

			function showvendorledger(cust_id){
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
					data: {action : "showvendorledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$(".modal-title").html("Vendor Ledger Statement");
					    $(".modal-body").html(res);
					}
				});
			}

			function showtransledger(cust_id){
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
					data: {action : "transledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$(".modal-title").html("Tansporter Ledger Statement");
					    $(".modal-body").html(res);
					}
				});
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

			function showInvDtls(ustype,type,invid,cn_type=''){
				if(ustype==11){
					if(type==2){
						viewcndetails(invid,cn_type);
					}
					else if(type==1){
						viewinvdetails(invid);
					}
				}
				else if(ustype==12){
					if(type==1){
						viewepcinvdetails(invid);
					}
				}

				if(type==3){
					viewexpdtl(ustype,invid);
				}
				else if(type==5){
					viewadjdtl(ustype,invid);
				}
				else if(type==6){
					viewpmtdtl(ustype,invid);
				}
					
			}

			function showSuppInvDtls(type,invid,dn_type=''){
				if(type==1){
					viewsuppinvdetails(invid);
				}
				/*else if(type==2){
					viewsuppdbndetails(invid);
				}*/
				else if(type==2){
					venddbndetails(invid,1,dn_type);
				}
				else if(type==3){
					viewsuppexpdetails(invid);
				}
				else if(type==5){
					viewsuppadjdetails(invid);
				}
				else if(type==6){
					viewsupppmtdetails(invid);
				}
			}

			/*==================Common function for all user type===================*/
				//1:supplier, 2:vendor, 3:transporter, 4: employee
				function showVendInvDtls(type,invid,usrtype,dn_type=''){
					if((type==1 || type==2) && usrtype==4){
						vendexpdetails(type,invid,usrtype);
					}
					else if(type==1 || type==4){
						vendinvdetails(invid,usrtype);
					}
					else if(type==2){
						venddbndetails(invid,usrtype,dn_type);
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

				function showGeneralInvDtls(type,invid,usrtype){
					if(type==3){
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

		    	function venddbndetails(debid,usrtype,dn_type=''){
		    		$("#invdtlmodbdy").html("");
		    		var dbtyp='';
		    		if(dn_type==1)dbtyp="Quantity Return";
		    		else if(dn_type==2)dbtyp="Rate difference";
		    		else if(dn_type==3)dbtyp="Cash Discount";

		    		$("#invdtlmodhead").html("Debit Note ("+dbtyp+") Details");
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

	    	//===========debtors==============
		    	function viewcndetails(credid,cn_type=''){
		    		var cntyp='';
		    		if(cn_type==1)cntyp="Quantity Return";
		    		else if(cn_type==2)cntyp="Rate difference";
		    		else if(cn_type==3)cntyp="Cash Discount";
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Credit Note ("+cntyp+")");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "creditnotedtl",credid:credid},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}
		    	function viewinvdetails(invid){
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
		    	function viewepcinvdetails(invid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Invoice Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "epcinvoicedtl",invid:invid},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}
		    	function viewexpdtl(ustype,expid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Expense Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "expdtl",expid:expid,ustype:ustype},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function viewadjdtl(ustype,adjid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Adjustment Entry Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "adjdtl",adjid:adjid},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function viewpmtdtl(ustype,pmtid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Payment Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "pmtdtl",pmtid:pmtid,ustype:ustype},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}
			//===========debtors==============

			//========supplier=================
		    	function viewsuppdbndetails(debid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Debit Note Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "debitnotedtl",debid:debid},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function viewsuppexpdetails(expid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Expense Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "suppexpdtl",expid:expid},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function viewsuppadjdetails(adjid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Adjustment Entry Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "suppadjdtl",adjid:adjid},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function viewsupppmtdetails(pmtid){
		    		$("#invdtlmodbdy").html("");
		    		$("#invdtlmodhead").html("Payment Details");
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "supppmtdtl",pmtid:pmtid},
						success: function(res){
						    //$(".modal-body").html(res);
						    $("#invdtlmodbdy").html(res);
						}
					});
				}

		    	function viewsuppinvdetails(invid){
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
			//========supplier=================

	    	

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
				else if(us_type==12){
					hdng="EPC Debtors Finance Report";
				}
				else if(us_type==15){
					hdng="General Ledger Finance Report";
				}
				else if(us_type==16){
					hdng="GST Finance Report";
				}
				else if(us_type==17){
					hdng="TDS Payable Report";
				}
				else if(us_type==18){
					hdng="TDS Receivable Report";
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
