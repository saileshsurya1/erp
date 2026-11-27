<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

		



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Bill Print View: Suryam Group</title>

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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					    <h4 class="page-header">BILL PRINT VIEW DETAILS</h4>
						
                    </div>
                    <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="billprint_request.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE REQUEST</button>
								</span>
								
								
							
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="proid">
                                        <thead> 
											<tr> 
												<th>SL.NO.</th>
												<th>DATE</th>
												<th>REQ NO</th>
												<!-- <th>INSTRUMENT DATE</th>  -->
												<th>BILL TYPE</th>
												<th>VALUE</th> 
												<th>PROJ</th> 
												<th>SUB PROJ</th> 
												<!-- <th>LOCATION</th> -->
												<!-- <th>AGEING</th> -->
												<!-- <th>COLL EXE</th> -->
												<th>STATUS</th>
												<th>PREPARED BY</th>
												<th>Operation</th>
												
											</tr> 
										</thead> 
                                        <tbody>


<?php

// Pagination
    
   // $query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `task_task_to` x, `task_task` y where y.`status`='1' AND y.`p_status` IN (1,2,3,6) AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id` = ".$_SESSION['ERP_SESS_ID']);
	
	$query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `prj_billprint`");
	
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
	        
				$tname = mysqli_real_escape_string($con,$_GET['tname']); // Prevent SQL-Injection
			   	$result = mysqli_query($con,"SELECT x.*,y.pname FROM `prj_billprint` x, prj_project y WHERE y.`pname` LIKE '%$tname%' AND x.`project_id` = $tname ORDER BY `id` DESC");
		
                 }
				 else // For Normal
					{
	
      //$result = mysqli_query($con,"SELECT x.*, y.taskto_match_id FROM `vw_task` x, `task_task_to` y WHERE x.taskto_match_id = y.taskto_match_id AND y.`taskto_id` !=x.`taskby_id` AND y.taskto_id = ".$_SESSION['ERP_SESS_ID']." AND x.p_status IN (1,2,3,6) ORDER BY `id` DESC limit $start,$limit");
			 
			$result = mysqli_query($con,"SELECT * FROM prj_billprint  ORDER BY `id` DESC ");
					} 
				  
			$total_results = mysqli_num_rows($result);
		
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="No View Details(s) Found";
		}
	 
$i=$start;
    while($fetch=mysqli_fetch_object($result))
	    {
	    	
?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo $fetch->dated; ?></td>
												<td>
												<?php
													echo $fetch->req_no;	
												?>									
												</td>
												<!-- <td><?php echo $fetch->ins_date; ?></td>  -->
												<td><?php  if($fetch->bill_type == '1'){
													echo "Work";
												}
													elseif($fetch->bill_type == '2') {
														echo "Supply";
													}else{
														echo "Trialrun";
													}
												
												?></td>
												<td>
													<?php
	    				if($fetch->bill_type != '3'){

	    				$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
	    			}else{
	    				$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
	    			}
	    				$fetch_total = mysqli_fetch_object($sql_total);
	    				echo $fetch_total->sum_amt;
	    				?>
												</td> 
												<td><?php
												$sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
												$fetch_project = mysqli_fetch_object($sql_pr);
												echo $fetch_project->pname;

												?></td> 
												<td>
													<?php
												$sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
												$fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
												echo $fetch_sub_project->spname;

												?>
												</td> 
												
												<!-- <td>
												</td>  -->
											
												
									<td>
										<?php if($fetch->first_approve_status == '1' && $fetch->second_approve_status == '1'){
											echo "<b style='color:green;'>Approved</b>";
										}
											if($fetch->first_approve_status == '2' || $fetch->second_approve_status == '2'){
											echo "<b style='color:orange;'>Recheck</b>";
										}
										if($fetch->first_approve_status == '0' && $fetch->second_approve_status == '0'){
											echo "<b style='color:orange;'>Pending</b>";
										}
										if($fetch->first_approve_status == '1' && $fetch->second_approve_status == '0'){
                      						echo "<b style='color:blue;'>Passed</b>";
                   								 }
                   								 if($fetch->first_approve_status == '4' || $fetch->second_approve_status == '4'){
                      echo "<b style='color:red;'>Rejected</b>";
                    }

										?>
									</td>
												<td>
												
													<?php
												$sql_prepare = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->prprd_by_id'");
												$fetch_prepare = mysqli_fetch_object($sql_prepare);
												echo $fetch_prepare->fullname;
												?>

												</td>
												<td nowrap>
													<?php
													if($fetch->first_approve_status == '2' || $fetch->second_approve_status == '2'){
													?>
													<a href="billprint_request.php?edit_id=<?php echo $fetch->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">EDIT</button></a>
														<?php } ?>
														<a href="bill_view.php?view_id=<?php echo $fetch->id;?>" target="blank"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
														<?php
													if($fetch->first_approve_status == '1' && $fetch->second_approve_status == '1'){
													?>
														<a href="bill_download.php?view_id=<?php echo $fetch->id;?>" target="blank"><button  class="btn btn-success btn-xs" style="font-weight: bold;">Download</button></a>
													<?php } ?>
												</td>
										</tr> 
										

									
		
										
										
					
										
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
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
