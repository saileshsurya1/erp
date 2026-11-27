<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PR Tracker : Suryam Group</title>
  <!-- Bootstrap Core CSS -->

    
    <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">


        <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

         <script src="../../js/bootstrap.min.js"></script> 


       
    

        <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>




<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<script>
$(document).ready(function() { 
  startclock ();
  $('#pr_type').on('change', function() {
			  	//var pr_status=this.value;
			  	var pr_type=$("#pr_type").val();
			  	$("#pr_id").val(pr_type);
			  	$("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
			  	$("#downloadiv").show();
							$('#suppdtls').load('util.php?type='+pr_type).fadeIn('fast');
					
						$("#suppdtls").show();
			});
})

function getPage(x){
               
                var pr_type=$("#pr_type").val();
                $("#pr_id").val(pr_type);
                $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
                
                            $('#suppdtls').load('util.php?type='+pr_type+'&page='+x).fadeIn('fast');
                    
                        $("#suppdtls").show();
            }
</script>

             <script>



			
			function excelpdf(optn){
				var pr_type=$("#pr_type").val();
				if(optn==1){
					$("#excelpdfrm").attr('action', 'pdfdownload.php');
					$("#excelpdfrm").submit();
				}
				else if(optn==2){
					$("#excelpdfrm").attr('action', 'excelexport.php');
					$("#excelpdfrm").submit();
				}
			}
			function printlist(divname){
				var pr_type=$("#pr_type").val();
				

				var divToPrint=document.getElementById(divname);
				var newWin=window.open('','Print-Window');
				newWin.document.open();
				newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>PR Status Report</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
				newWin.document.close();
				setTimeout(function(){newWin.close();},10);
			}
</script>
<?php include("../../includes/loader.php"); ?>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;">PR Tracker</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
<div class="row">
   <div class="col-lg-12">
      <div class="panel panel-default">
                            <div class="panel-heading">
                                        <div class="row">
               <div class="col-lg-6">
                  <div class="col-lg-6">
                     <select name="pr_type" id="pr_type" class="form-control">
                        <option value="">Select PR Type</option>
                        <option value="EPC">EPC</option>
                        <option value="CMC">CMC</option>
                        <option value="RESCOCMC">RESCO CMC</option>
                        <option value="ASSETS">ASSETS</option>
                     </select>
                  </div>
               </div>
               <div class="col-lg-6" id="downloadiv" style="display:none;">
                   <form method="POST" id="excelpdfrm">
										<input type="hidden" id="pr_id" name="pr_id" value="">
									</form>
									<div class="col-lg-5" id="printsection">
										<div class="col-lg-4" align="right">
											<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
										</div>
										<div class="col-lg-4" align="right">
											<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
										</div>
										<div class="col-lg-4" align="right">
											<button onclick="printlist('prlistdiv')" class="btn btn-primary" style="font-weight:600">Print</button>
										</div>
									</div>
								</div>
            </div>
                            </div>
                            <!-- /.panel-heading -->
            
          <div class="panel-body">
            <div class="panel panel-info" style="display:none;" id="suppdtls"></div>
         </div>
      </div>
   </div>
</div>            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
    </body>
</html>
