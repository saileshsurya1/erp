<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Bike Wise Reports: Suryam Group</title>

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
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

</head>
<body>
	<div id="wrapper">
   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
        	<div class="row">
        		
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Bike Wise Reports</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                    <div class="row">

<form name='search' method='get'>
                    	<div class="col-lg-12">
                    		<div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bike_no">Bike Number:</label>
                                    <select name="bike_no" id="bike_no"  class="form-control" required>
                                        
                                        
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT * FROM bike_details WHERE status='1' ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->id .'">'. $restat->bike_number .'</option>';
                                                }
                                            ?>
                                    </select>
                    		    </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">

                                	<input type='submit' value='Search' class="btn btn-success btn-xs" style="margin-top: 24px;">
                                </div>
                            </div>
                    	</div>
                    	</form>
                    	<div class="col-lg-12">
<?php if(isset($_GET['bike_no']))  {  ?>
            		<div class="panel panel-default">
            	
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="enqrybike.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            
            			
							<!-- panel heading ends-->
							<div class="panel-body">
								 <div class="table-responsive">
								 	<table class="table table-striped">
								 		<thead> 
											<tr> 
												<th>Sl. No.</th>
												<th>Employee Name</th>
												<th>Maintenance Type</th>
												
												
												<th>Operations</th> 
											</tr> 
										</thead> 
										 <tbody>
										 	
<?php 

   } if(isset($_GET['bike_no'])) 
                 {
	        
				$bike_no = mysqli_real_escape_string($con,$_GET['bike_no']); 

			  
			   	$result = mysqli_query($con,"SELECT x.*,a.`fullname` FROM `bike_assign_mntc` x,`bike_details` z,`mstr_emp` a WHERE x.`byke_id` LIKE '%$bike_no%' AND x.`emp_by_id`=a.`id`  AND x.`byke_id` = z.`id` AND x.`status`= '1' ");
		             

				  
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
												<td><?php echo $fetch->fullname;  ?></td>
												<td><?php echo $fetch->maint_type; ?></td>
                                                	
											
												<td nowrap="">
													 <a href="viewmntnc.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
												
												</td>
										</tr> 



 


<?php $i++; } } ?>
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
							<!-- panel body ends-->

 

                     </div>

                </div>



                    </div>
            </div>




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