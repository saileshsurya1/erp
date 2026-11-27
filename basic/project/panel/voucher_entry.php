<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Voucher Entry For Vendor : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
	startclock();
	});
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Voucher Entry For Vendor</h4>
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
                                <span><button onClick='javascript:location.href="voucher_entrys.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Entry</button> 
								</span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
								
								
								
			<table id='proid' class="table table-striped" cellspacing="0" width="100%" style="overflow-x: scroll;max-width:100%;display: block;white-space: nowrap;">
	      <thead> 
	      <tr> 
			<th style="text-align:center;">Sl.no</th>
			<th style="text-align:center;">Entered By</th>
			<th style="text-align:center;">Enter Date</th>
			<th style="text-align:center;">Employee Code</th>
			<th style="text-align:center;">Invoice Type</th>
			<th style="text-align:center;">Invoice No.</th>  
			<th style="text-align:center;">Date</th>  
			<th style="text-align:center;">Vendor Name</th>
			<th style="text-align:center;">Project Name</th>
			<th style="text-align:center;">Job Order</th>
			<th style="text-align:center;">Action</th>
		   </tr> 
	       </thead> 
	       <tbody>


<?php	  
$result = mysqli_query($con,"select * from fin_voucher where status='1'"); 
		
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
	    {
			//`refno`, `enterby`, `cdt`, `empcode`, `invtype`, `userdt`, `vendornm`, `projnm`, `joborder`, `uniqid`, `status`
			
			$refno = $fetchp->refno;
			$enterby = $fetchp->enterby;
			$cdt = $fetchp->cdt;
			$empcode = $fetchp->empcode;
			$invtype = $fetchp->invtype;
			$userdt = $fetchp->userdt;
			$invno = $fetchp->invno;
			$vendornm = $fetchp->vendornm;
			$projnm = $fetchp->projnm;
			$joborder = $fetchp->joborder;
			$uniqid = $fetchp->uniqid;

			
            $cdt = date('d-m-Y',strtotime($cdt));
            $userdt = date('d-m-Y',strtotime($userdt));
			
			$projnm = getDtls($con,'pname','prj_project','id',$projnm);
			$vendor = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
			
?>
	<tr> 
	<td style="text-align:center;"><?php echo $cnt; ?></td> 
	<td style="text-align:center;"><?php echo $enterby; ?></td>
    <td style="text-align:center;"><?php echo $cdt; ?></td>
    <td style="text-align:center;"><?php echo $empcode; ?></td>
    <td style="text-align:center;"><?php echo $invtype; ?></td>
    <td style="text-align:center;"><?php echo $invno; ?></td>
	<td style="text-align:center;"><?php echo $userdt; ?></td>
	<td style="text-align:center;"><?php echo $vendor; ?></td>
	<td style="text-align:center;"><?php echo $projnm; ?></td>
	<td style="text-align:center;"><?php echo $joborder; ?></td>
	<td style="text-align:center;">
	<button data-id='<?php echo $uniqid; ?>' id='detls' class="btn btn-success btn-xs">Details</button>
	<a href="vw_voucher.php?uid=<?php echo $uniqid; ?>" class="btn btn-info btn-xs">View</a>
	
	</td>

	</tr> 
<?php 
	$cnt++;
	}
?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>			
								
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
		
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
    </body>
</html>
