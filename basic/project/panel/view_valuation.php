<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['del_id'])) // Delete query
{
$id = $_GET['del_id'];
$del="UPDATE `prj_valuation` SET `status`='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Deleted Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Project Valuation : Suryam Group</title>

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

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
  //$('#proid').DataTable();
})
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
                        <h4 class="page-header">Manage Project Valuation</h4>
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
                                <span><button onClick='javascript:location.href="check_valuation.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD PROJECT VALUATION</button> 
								</span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <!-- <span style="float: right;">
                                        From Year: <input type="text" name="frdt" id="frdt" placeholder="From">
                                        To Year: <input type="text" name="todt" id="todt" placeholder="To">
                                    </span><br><br> -->
                                    <table id='proid' class="table table-striped" width="100%">
                                        <thead> 
											<tr> 
												<th>Sl.no</th>
												<th>Project Name</th>
                                                <th>Sub Project Name</th>
												<th>Project Value</th>
                                                <th>Maintenance Cost</th>
                                                <th>DB Cost</th>
                                                <th>Supply Cost</th>
                                                <th>Trial Run Cost</th>
                                                <th>Commissioning Cost</th>
                                                <th style="text-align:center;">Operations</th>  
											</tr> 
										</thead> 
                                        <tbody>


<?php
// Pagination

				if(isset($_GET['project_name'])) // For Search
					{
	        	$project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
			  
			    $result = mysqli_query($con,"SELECT x.* FROM `prj_valuation` x ORDER BY x.`id`"); 
					}
				else // For Normal
					{
				// $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' ORDER BY x.`id` DESC";
				$result = mysqli_query($con,$test); // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
				
				}
					
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
	    {
?>
	<tr> 
	   <td><?php echo $cnt; ?></td> 
	   <td><?php echo $fetchp->pname; ?></td>
        <td><?php echo $fetchp->spname; ?></td>
        <td><?php echo "Rs.". number_format($fetchp->project_value,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->main_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->db_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->supply_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->trial_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->comission_vlu,2); ?></td>
		<td nowrap style="text-align:center;">
            <a href="vw_valuation.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
            <a href="project_valuation.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
			<!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
            <!-- <a href="view_valuation.php?del_id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Delete</b></a> -->    
		</td>
	</tr> 
<?php $cnt++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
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

        <script>
            $(document).ready(function() { 
              //startclock ();
              $('#proid').DataTable();
            })
        </script>

    </body>
</html>
