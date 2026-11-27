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
       

        <title>Job Order List: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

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
                        <h4 class="page-header">Job Order List</h4>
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
                           
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
								
								
								
			<table id='proid' class="table table-striped" width="100%">
	      <thead> 
	      <tr> 
			<th width="5%" style="text-align:center;">SL</th>
			<th width="10%" style="text-align:center;">J.O. Date</th>
			<th width="10%" style="text-align:center;">J.O. No</th>
			<th width="10%" style="text-align:center;">Jr Dt.</th>
			<th width="10%" style="text-align:center;">Jr No.</th>
			<th width="15%" style="text-align:center;">Vendor Name</th>
			<th width="20%" style="text-align:center;">Project</th>
			<th width="10%" style="text-align:center;">Amount</th>  
			<th width="10%" style="text-align:center;">Action</th>  
			
		   </tr> 
	       </thead> 
	       <tbody>


<?php	  
$result = mysqli_query($con,"select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!=''"); 
		
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
    $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
	    {
			$jobid = $fetchp->id;
			//$apv_dt = $fetchp->apv_dt;
			$first_stage_approve = $fetchp->first_stage_approve;
			$second_stage_approve = $fetchp->second_stage_approve;
			$first_stage_approve_by = $fetchp->first_stage_approve_by;
			$second_stage_approve_by = $fetchp->second_stage_approve_by;
			$jon = $fetchp->jon;
		    $jondt = $fetchp->jondt;
		    $uniqval = $fetchp->uniqval;
			
			$jondts = date('d-m-Y',strtotime($jondt));
			
			// first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by

			$ssq = mysqli_query($con,"select sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);
			while($ro = mysqli_fetch_object($ssq))
			{
				$totval = $ro->tot;
			}
			
			$projnm = getDtls($con,'pname','prj_project','id',$fetchp->proj_id);
			$vendor = getDtls($con,'vendor_name','prj_vendor','id',$fetchp->vendor);
			
?>
	<tr> 
	<td style="text-align:center;"><?php echo $cnt; ?></td> 
	<td style="text-align:center;"><?php echo $jondts; ?></td> 
	<td style="text-align:center;"><?php echo $jon; ?></td> 
	<td style="text-align:center;"><?php echo date('d-m-Y',strtotime($fetchp->dt)); ?></td>
    <td style="text-align:center;"><?php echo $fetchp->job_req_no; ?></td>
    <td style="text-align:center;"><?php echo $vendor; ?></td>
    <td style="text-align:center;"><?php echo $projnm; ?></td>
    <td style="text-align:center;"><?php echo number_format($totval,2); ?></td>
	<td nowrap style="text-align:center;">
	<a href="job_order_form_view.php?id=<?php echo $fetchp->id; ?>" target="_blank" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
	<a href="job_order_form_dwnld.php?jid=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Download</b></a>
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

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<script>
$(document).ready(function() {  
  
  $('#proid').DataTable();
});

</script>
    </body>
</html>
