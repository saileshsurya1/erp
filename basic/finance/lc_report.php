<?php 
//======================================================================================
# Module Name: Finance Module
# Page Name: finreport.php
# About Page: This page is used for Finance Reports.
# Creation By: Banita
# Creation Date: 28-03-2022
# Modification By: 
# Modification Date: 
# Linked Page(s): get_lc_ajax.php, getmodval.php
//======================================================================================
require_once('../auth.php');
require_once('../config.php');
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
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
		    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
		    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
		    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
		    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
		    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
			<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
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
				input, select {
				color: dimgray;
				}
			</style>
		</head>
		<body>
			<div id="wrapper">
				<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
					<?php require_once('../header.php'); // include Header Portion ?>         
					<?php require_once('../menu.php'); // include Menu Portion ?>
				</nav>
				<div id="page-wrapper">
					<div class="row">
						<div class="col-lg-12" id="reportheading">
                            <h4 class="page-header mark alert-success p-3">Finance Reports/ Statements</h4>
						</div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group col-lg-6 col-md-6 col-xs-6 col-sm-6"style="padding:0px;" id="datediv">
                                    <div class="col-lg-6 col-md-6 col-xs-6 col-sm-6" style="padding-left:5px;">
                                        <div class="form-group">
                                            <input type="date" name="fdts" id="fdts" value="" class="form-control mycng">
                                        </div>
                                    </div>
                                    <div class="col-lg-6  col-md-6 col-xs-6 col-sm-6" style="padding-left:5px;">
                                        <div class="form-group">
                                            <input type="date" name="tdts" id="tdts" value="" class="form-control mycng">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-lg-6 col-md-6 col-xs-6 col-sm-6" style="padding:0px;">
                                    <div class="col-lg-6  col-md-6 col-xs-6 col-sm-6" style="padding-left:0px;">
                                        <select name="org" id="org" class="form-control mycng" onchange="getcname(this.value)">
                                            <option value="">Select organization</option>
                                            <?php 
                                            $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                            while($rr = mysqli_fetch_object($sqll)){
                                            $ids = $rr->id;
                                            $organisation = $rr->organisation;
                                            ?>
                                            <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php	
                                            } ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-6  col-md-6 col-xs-6 col-sm-6" style="display:none;padding-left:0px;" id="headdiv">
                                        <select name="status" id="status" class="form-control mycng"onchange="status()">
                                            <option value="">Select Type</option>
                                            <option value="1">LIVE</option>
                                            <option value="2">EXPIRED</option>
                                            <option value="3">CANCELLED</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
					</div>
					<div class="row">
						
							<div class="panel panel-default">
								<div class="panel-heading" style="padding-bottom:0px;">
									<div class="row" style="margin-bottom: 10px;">
                                    <div class="col-lg-12 text-right">
										<div class="col-lg-4" id="downloadiv" style="display:none;padding:0px;float: right;">
											<form method="POST" id="excelpdfrm">
												<input type="hidden" name="action" id="axntype" value="lcreport">
												<input type="hidden" id="organisation_id" name="organisation_id" value="">
												<input type="hidden" id="from_date" name="from_date" value="">
												<input type="hidden" id="t_date" name="t_date" value="">
												<input type="hidden" id="expstatus" name="expstatus" value="">
											</form>
                                            <div class="col-lg-4"></div>
                                            
											<div class="col-lg-8" id="printsection">
                                            <a href="lc_report.php" type="button"  class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                                                <button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
												<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
										       <button onclick="printlist('suppdtls','LC Report')" class="btn btn-primary" style="font-weight:600">Print</button>
											</div>
										</div>	
                                    </div>
									</div>
								</div>
								<div class="panel-body" style="padding:5px;">
									<div class="panel panel-info" id="suppdtls"></div>
								</div>
							</div>
						
					</div>
				</div>
				<div class="modal fade" id="myModal" role="dialog">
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
				});
				function supl(from_date,to_date,status,org){
					var from_date=$("#fdts").val();
					var to_date=$("#tdts").val();
					var orgns=$("#org").val();
					var status=$("#status").val();
					$.ajax({
						url: "get_lc_ajax.php",
						type: "GET",
						data: {action : "showlcdtls",from_date:from_date,to_date:to_date,orgns:orgns,status:status},
						success: function(res){
							$("#suppdtls").html(res);
						}
					});
				}
				function getcname(vall){
					if(vall != '') {
					var orgname=$("#org option:selected").text();
					var pgheading=$(".page-header").text();
					$(".page-header").text("Finance Reports/ Statements For "+orgname);
					$("#us_type").val("");
					$(".panel-body").show();
					$("#headdiv").show();
					}else{
					}
				}
				function status(vall){
					if(vall != '') {
						$("#downloadiv").show();
					}else{
					}
				}
				$('.mycng').on('change', function() {
					var status=this.value;
					var org=$("#org").val();
					var from_date=$("#fdts").val();
					var to_date=$("#tdts").val();
					$("#from_date").val(from_date);
					$("#t_date").val(to_date);
					$("#organisation_id").val(org);
					$("#expstatus").val(status);
					supl(from_date,to_date,status,org);
				});
				function excelpdf(optn){
					var status=$("#status").val();
					if(status==1){
						$("#axntype").val("1");
					}
					else if(status==2){
						$("#axntype").val("2");
					}
					else if(status==3){
						$("#axntype").val("3");
					}
					if(optn==1){
						$("#excelpdfrm").attr('action', 'lcpdfdownload.php');
						$("#excelpdfrm").submit();
					}
					else if(optn==2){
						$("#excelpdfrm").attr('action', 'lcexcelexport.php');
						$("#excelpdfrm").submit();
					}
				}
				function printlist(divname,heading){
					var hdng="";
					var status=$("#status").val();
					if(status==0){
						hdng="Live";
					}
					else if(status==2){
						hdng="Expired";
					}
					else if(status==3){
						hdng="Cancelled";
					}
					var divToPrint=document.getElementById(divname);
					var newWin=window.open('','Print-Window');
					newWin.document.open();
					newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>'+hdng+'</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
					newWin.document.close();
					setTimeout(function(){newWin.close();},10);
				}
				function getmodal(vall){
					var modid = vall;
					$("#test").val(modid);
					if(modid != '') {
						$.ajax({
							url: "getmodval.php",
							type: "GET",
							data: {action : "showlc",modid:modid},
							success: function(res){
								$("#myModal .modal-title").html("LC Report");
								$(".modal-body").html(res);
							}
						});
					}
				}
			</script>
		</body>
	</html>
