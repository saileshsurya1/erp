<?php //require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
	    <title>Manage Employee Service: Suryam Group</title>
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
			$(document).ready(function(){ 
			  startclock ();
			});
		</script>
	</head>

	<body>
		<div id="wrapper">
   			<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
			   <?php require_once('../header.php'); // include Header Portion ?>
			   <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>

        	<div id="page-wrapper">
        		<div class="row">
        			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>

                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Document Verification</h4>
                    </div>

                    <div class="row">
                    	<div class="col-lg-12">
            				<div class="panel panel-default">
            					<div class="panel-heading" style="height:60px;">                    
									<div class="col-lg-12" style="margin-left: 55%;">
										<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">

											<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">						
												<form name='search' method='get'>							
													<select name='colname' class="form-control" id="cltrackselect" required>			
														<option value="">--Select--</option>										
														<option value="per_name">Employee Name</option>										
														<option value="jd_no">JD No.</option>
														<option value="dept_name">Dept Name</option>
														<option value="apply_pos">Position</option>
														<option value="lname">Location</option>
													</select>
												</div>

												<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5" id="cltrckfname">
													<input type='text' name='fname' id="fname" class="form-control" placeholder='Search' autocomplete='off' required>
												</div>

												<div>		
													<input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>			
												</div>			

											</form>						

											<?php 
											if(isset($_GET['colname']) || isset($_GET['fname']))
											{ ?>
												<span>
													<button onClick='javascript:location.href="document_verification.php"' class="btn btn-primary btn-xs">Refresh</button>
												</span>
											<?php 
											} ?>
										</div>
									</div>
								</div>	

								<!-- panel heading ends-->

								<div class="panel-body">
									<div class="table-responsive">
								 		<table class="table table-striped">
								 			<thead> 
												<tr>
													<th>#</th>
													<th>Employee Name</th>
													<th>JD No.</th>
													<th>Department Name</th>
													<th>Position</th>
													<th>Location</th>
													<th>Operations</th>
												</tr>
											</thead>
										 	<tbody>
												<?php 
												// pagination
												$query = mysqli_query($con, "SELECT COUNT(*) AS num FROM `hr_onboarding_cvshortlisting_walkin_merge` w, `hr_location` x, `hr_department` z WHERE w.status ='1' AND x.`id`= w.`loctn` AND z.`id`=w.`dept` AND emp_srvc_reg = '1' ");
												$pages = mysqli_fetch_array($query);
												$pages = $pages['num'];

												$limit = 20;

												if (isset($_GET['page'])){
												  	$page = $_GET['page'];
												}
												else {
												  	$page = 0;
												}

												if($page) 
												    $start = ($page - 1) * $limit;
												else
        											$start = 0;

											    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

											    $prev = $page - 1;                          // Previous page is page - 1

												$first_number = $prev+1;                    // Mid Portion 

												$showing_limit = $first_number+2;           // Pagination

											    $next = $showing_limit + 1;            		// Next page is page + 1

											    $lastpage = ceil($pages/$limit);      		// Lastpage is = total pages / items per page, rounded up.

											    $last_number = $lastpage-2;

    											$pagination = "";

    											if($lastpage > 1){
        											$pagination .= "<div class=\"pagination\">";

													// Previous button

											        if ($page > 1) {
														$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
														$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
													}
        											else{
											            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
											            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
													}

		 											if ($page > $last_number){
				  										for($i = $last_number; $i <= $last_number+2; $i++){
										                	$pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
													    }
             										}
													else{
		         										for($i = $first_number; $i <= $showing_limit; $i++){
                 											$pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			    										}
		  											}

        											// Next button

        											if ($page < $last_number){
											            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
													    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
		     										}
											        else{
											            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
													    $pagination.= "<span class=\"disabled\">Last »|</span>";
													}

	   												$pagination.= "</div>\n";
    											}

    											/*if(isset($_GET['p_name'])) // For Search
                 								{
													$p_name = mysqli_real_escape_string($con,$_GET['p_name']); // Prevent SQL-Injection
													$result = mysqli_query($con,"SELECT w.* FROM `hr_onboarding_cvshortlisting_walkin_merge` w WHERE status ='1' AND emp_srvc_reg = '1'");
												}*/

												if(isset($_GET['submitdt'])) // For Search
				  								{	 
													if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection					

								                  	if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection					

								                  	//if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; } 					

								                  	//if(isset($_GET['todate'])) { $todate   = $_GET['todate']; } 	

								                  	$whr="";			  		

									                if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}

									                  //if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){$whr .= "AND `creation_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 

									                //}

									                $result = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_onboarding_cvshortlisting_walkin_merge` w, `hr_location` x, `hr_department` z WHERE w.status ='1' AND x.`id`= w.`loctn` AND z.`id`=w.`dept` AND emp_srvc_reg = '1' ". $whr ." ");
												}
				 								else // For Normal
				  								{
													$result = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_onboarding_cvshortlisting_walkin_merge` w, `hr_location` x, `hr_department` z WHERE w.status ='1' AND x.`id`= w.`loctn` AND z.`id`=w.`dept` AND emp_srvc_reg = '1' ORDER BY id DESC limit $start,$limit");
				  								} 

												$total_results = mysqli_num_rows($result);

												if($total_results == 0) // Set For Record Not Found 
												{
													$Error_message = "NO RECORDS FOUND.";
												}

												$i = $start;
				   								while($fetch = mysqli_fetch_object($result))
				   								{?>
	                                    			<tr>
														<td><?php echo $i; ?></td> 
														<td><?php echo $fetch->per_name;?></td>
														<td><?php echo $fetch->jd_no; ?></td>
														<td><?php echo $fetch->dept_name; ?></td>	
														<td><?php echo $fetch->apply_pos; ?></td>
														<td><?php echo $fetch->lname; ?></td>
														<td>
															<a href="empreg_newemp.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Verify & Edit</b></a>
															<a href="viewempsvc_new.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
														</td>
													</tr> 
												<?php 
												$i++; 
												} ?>

												<?php // Error Message For Record Not Found.
											  	if(isset($Error_message)){
											  		echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
											    }
												?>
                                        	</tbody>
                                    	</table>

										<?php
										//Displaying Pagination. 
 										if(!isset($_GET['fname'])){
									  		echo $pagination;
									    }?>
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