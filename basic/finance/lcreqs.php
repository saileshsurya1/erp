<?php 
require_once('../auth.php');
require_once('../config.php'); 
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>LC Request Entry : Suryam Group</title>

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
        <script src="../js/bootstrap.min.js"></script>

        
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
<!--//Clock-->
<script>
function callLc(vv)
{
	if(vv == null)
	{
		vv = 7;
	}
	else
	{
		vv = vv;
	}
	
	$('#ldtbl').load('get_dtl.php?vl='+vv).fadeIn('fast');
}

function getDl(vl)
{
	$('#ldtbl').load('get_dtl.php?vl='+vl).fadeIn('fast');
}

function showDtls(vlm)
{
	document.location = 'showdtlss.php?vlm='+vlm;
}

function check(vl,kl)
{
	
	if(vl != '')
	{
	  document.location = 'lcstage.php?vl='+vl+'&kl='+kl;
	}
	
	//$('#ldtbl').load('get_dtl.php?vl='+vl).fadeIn('fast');
}

function chk(bb)
{
	document.location = 'lcupdts.php?vll='+bb;
}


$(document).ready(function() { 
startclock();
});
</script>

    </head>
	
    
		<?php
		if($empid=='216')
		{
			?>
			<body onload="">
			<?php
		}
		else if($empid=='215')
		{
			?>
			<body onload="">
			<?php
		}
		else if($empid=='219')
		{
			?>
			<body onload="">
			<?php
		}
		else
		{
			?>
			<body onload="callLc()">
			<?php
		}
		?>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">LC Request &nbsp;&nbsp; <span>
							<?php
					   	   if($empid == '216' or $empid == '215' or $empid == '219')
							{
								?>
                                  	
								  
								<?php
							}
							else
							{
								?>
								<button onClick='javascript:location.href="lcentry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Entry</button> 
								<?php
							}
							
							?>
					
								</span></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
				  
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                           
							
							 <div class="panel-heading">
               
							
						    <div class="row">
							<div class="col-lg-12">
							
							
					   <ul class="nav nav-tabs">
					   <?php
					   	   if($empid=='216')
							{
								?>
						<li><a data-toggle="tab" href="#" onClick="callLc('2')"><h5><b>MY PENDING</b></h5></a></li>
						<li><a data-toggle="tab" href="#" onClick="callLc('3')"><h5><b>APPROVED</b></h5></a></li>
								<?php
							$v = " and status='1' and c_status in (0, 1) and a_status='0'";
							}
							elseif($empid=='215')
							{
							?>
						<li><a data-toggle="tab" href="#" onClick="callLc('2')"><h5><b>MY PENDING</b></h5></a></li>
						<li><a data-toggle="tab" href="#" onClick="callLc('3')"><h5><b>APPROVED</b></h5></a></li>
							<?php
							}
							elseif($empid=='219')
							{
			             ?>
						<li><a data-toggle="tab" href="#" onClick="callLc('2')"><h5><b>MY PENDING</b></h5></a></li>
						<li><a data-toggle="tab" href="#" onClick="callLc('3')"><h5><b>APPROVED</b></h5></a></li>
							<?php
							}
							else
							{
			               ?>
                        <li class="active"><a data-toggle="tab" href="#" onClick="callLc('7')"><h5><b>ALL</b></h5></a></li>
						<li><a data-toggle="tab" href="#" onClick="callLc('1')"><h5><b>RAISE</b></h5></a></li>
						<li><a data-toggle="tab" href="#" onClick="callLc('3')"><h5><b>APPROVED</b></h5></a></li>
						<li><a data-toggle="tab" href="#" onClick="callLc('4')"><h5><b>RE-CHECKED</b></h5></a></li>
							<?php
							}
					   ?>

					  </ul>

							  <div class="tab-content">
								<div id="all" class="tab-pane fade in active">
                              <h4 style="text-decoration: underline double;"><font color="#C70039"><b><u>LC Request List  </u>:</b></font></h4>
								 <div id="ldtbl"></div>	
								</div>
						
								
							  </div>
							  </div>
						
                            </div>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
								
			<!-- style="overflow-x: scroll;max-width:100%;display: block;white-space: nowrap;" -->					



<div id="ldtbl"></div>									
								
  <div class="modal fade" id="empModal" role="dialog">
    <div class="modal-dialog  modal-lg" >							
						    <!-- Modal content-->
     <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Voucher Details</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
 
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
     </div>		
     </div>		
     </div>		
          
									
									
                                </div>
								
								<div id="loadtb"></div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
		
		<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->
<script>
$(document).ready(function() {  
  
  $('#proid').DataTable();
  
  $('#detls').click(function(){
   
   var userid = $(this).data('id');

   // AJAX request
   $.ajax({
    url: 'vw_details.php',
    type: 'post',
    data: {userid: userid},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#empModal').modal('show'); 
    }
  });
 });
 


});

</script>
<script type="text/javascript">
$(function() {
$("#st").chosen();
});
</script>
    </body>
</html>
