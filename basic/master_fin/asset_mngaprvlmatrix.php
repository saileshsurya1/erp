<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> Manage Approval Matrix : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
		<!-- New added css by kalyani 1-9-22-->
		<link href="../css/custom-menu.css" rel="stylesheet" type="text/css">
        <link href="../css/responcive.css" rel="stylesheet" type="text/css">
        <!-- New added css by kalyani 1-9-22-->
        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		<!-- Added by kalyani 1-9-22 -->
		<!-- <script src="../js/custom-menu.js"></script> -->
        <!-- Added by kalyani 1-9-22 -->
		<link rel="shortcut icon" href="images/favicon.png" />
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

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					    <h4 class="page-header">Approval Matrix</h4>
						
                    </div>
                    <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
									&nbsp;&nbsp;
									<button onClick='javascript:location.href="asset_addapproval.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Add Approval</button>
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='tname' placeholder='Search Task' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['tname']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mngaprvlmatrix.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php } ?>
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>#</th>
												<th>Approval Stages</th>
												<th>First Stage </th> 
												<th>Second Stage</th>
												<th>Third Stage</th>
												<th>created_by</th>
												<th>created_on</th>
    											<th>Operations</th>
											</tr> 
										</thead> 
                                        <tbody>

<?php
// Pagination
	$query = mysqli_query($con, "SELECT COUNT(*) as `num` FROM `asset_approval_matrix` WHERE `status`='1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
	
    $limit = 15;                                 // How many items to show per page
    
	
	if(isset($_GET['page'])) {
		$page = $_GET['page'];
	} else {
		$page = 0;
	}
	
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
	
    $first_number = $prev+1;                    // Mid Portion 
	  $showing_limit = $first_number+2;           // Pagination
	
    $next = $showing_limit + 1;            		// Next page is page + 1
	
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
		// Previous button
    if ($page > 1) 
		{
			$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
			$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
		}
    else
 		{
    	$pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
    	$pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
 		}
		
		
		if ($page > $last_number)
		{
		  for($i = $last_number; $i <= $last_number+2; $i++)
    	{
        $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			}
		}
		
		else
		  {
		    for($i = $first_number; $i <= $showing_limit; $i++)
        {
          $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			  }
		  }
		
      // Next button
      if ($page < $last_number)
	     {
          $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
	    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
	     }
      else
			{
      	$pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
	    	$pagination.= "<span class=\"disabled\">Last »|</span>";
	    }
		
      
	   $pagination.= "</div>\n";       
    }
	
		
		if(isset($_GET['tname'])) // For Search
                 {
	        
				$tname = mysqli_real_escape_string($con,$_GET['tname']);				// Prevent SQL-Injection
			  	$result = mysqli_query($con,"SELECT x.*, y.fullname FROM `asset_approval_matrix` x, `mstr_emp` y WHERE x.`aprv_form` LIKE '%$tname%' AND x.`frstgemp`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
		
                 }
				 else  //For Normal
					{

			 
			
			$result = mysqli_query($con,"SELECT x.*, y.fullname FROM `asset_approval_matrix` x, `mstr_emp` y WHERE x.`frstgemp`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
					} 
				  
			$rows = mysqli_num_rows($result);
		
		if($rows == 0) // Set For Record Not Found
		{
			$Error_message="NO RECORDS FOUND";
		}
	 
		$i=$start;
    while($fetch=mysqli_fetch_object($result))
	  {
?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo $fetch->aprv_form; ?></td>
												<td><?php echo $fetch->fullname; ?></td> 
												<td>
													<?php
														$scndid = $fetch->scstgemp;
														if($scndid== 0){
															echo "<span style='color: #e81717;'>NA</span>";
														}
														else
														{
														$eqr = mysqli_query($con,"select * FROM mstr_emp where id='$scndid'");
														$fthnm = mysqli_fetch_object($eqr);
														echo $fthnm->fullname;
														}
													?>
												</td> 
												<td>
												<?php 
												$thrdid =$fetch->thstgemp;
												if($thrdid == 0){
													echo "<span style='color: #e81717;'>NA</span>";
												}else{
												$tqr= mysqli_query($con, "select * FROM mstr_emp where id='$thrdid'");
												$ftht = mysqli_fetch_object($tqr);
												echo $ftht->fullname;
												}
												?>
												</td>
												<td>
												<?php
												$cretby =$fetch->created_by;
												
												$tqr= mysqli_query($con, "select * FROM mstr_emp where id='$cretby'");
												$fthth = mysqli_fetch_object($tqr);
												echo $fthth->fullname;
												
												?>
												</td>
												<td>
												<?php
												echo $fetch->created_on;
												?>
												</td>
												<td>
													<button onClick='javascript:window.open("asset_addapproval.php?id=<?php echo $fetch->id; ?>", "_self", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-warning btn-xs"><strong>Edit</strong></button>
												
													<!-- <button onClick='javascript:window.open("asset_vwapprovalmatrix.php?id=<?php echo $fetch->id; ?>", "_self", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-primary btn-xs"><strong>view</strong></button> -->
												</td>
										</tr> 			
										
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
									
<?php 
//Displaying Pagination. 
 if(!isset($_GET['tname']))
    {
   echo $pagination;
    } 
?>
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
