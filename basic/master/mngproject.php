<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id'])) // Delete query
{
$id = $_GET['id'];
$del="UPDATE `prj_project` SET `status`='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Project Name Deleted Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Project : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
$(document).ready(function() {  
  startclock ();
  $('#proid').DataTable();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Project</h4>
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
                                <span><button onClick='javascript:location.href="addproject.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD PROJECT</button> 
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='pname' placeholder='Search Project' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span> 
							<?php if(isset($_GET['pname']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mngproject.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span> 
							<?php } ?>
								
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="proid">
                                        <thead> 
											<tr> 
												<th>Slno</th>
												<th>Project Name</th>
                                                <th>Project ID</th>
												<th>Type</th>
                                                <th>Organization</th>
												<th>Created On</th>
												<th>Operations</th>  
											</tr> 
										</thead> 
                                        <tbody>


<?php

				if(isset($_GET['pname'])) // For Search
					{
	        	$pname = mysqli_real_escape_string($con,$_GET['pname']); // Prevent SQL-Injection //cr
			   	$result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `pname` LIKE '%$pname%'  AND `status`='1' ORDER BY `pname` ASC"); 
					}
				else // For Normal
					{
				// $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `pname` ASC limit $start,$limit"); // Original one
				$result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `id` DESC "); // Modified later
				
				}
					
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
$i=1; 
    while($fetch=mysqli_fetch_object($result))
	    {
?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo $fetch->pname; ?></td>
                                                <td><?php echo $fetch->id; ?></td>
												<td><?php echo $fetch->ptype; ?></td>
                                                <td>
                                                    <?php
                                                    if($fetch->ptype_org !=''){
                                                      $sorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1' AND id='$fetch->ptype_org' ");
                                                        $ftchorg = mysqli_fetch_object($sorg);
                                                        echo $ftchorg->organisation;  
                                                    }else{
                                                        echo " ";
                                                    } 
                                                     
                                                    ?>
                                                </td>
												<td><?php echo $fetch->created_on; ?></td>
												<td><a href="addproject.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
												   <!--  <a href="mngproject.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
												</td>
										</tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='4'> $Error_message </td></tr>";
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
