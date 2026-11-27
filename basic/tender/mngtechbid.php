<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage Bidding : Suryam Group</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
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

    <script>
      $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
      });
    </script>

    <style>
      .tooltip-inner {
        background-color: #0c967c;
      }
    </style>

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
              <h4 class="page-header">Manage Tech Bidding</h4>
          	</div>
          	<!-- /.col-lg-12 -->
        	</div>
			   
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
						<div class="col-lg-12">
							<?php if(isset($_GET['msg'])) {
                $msg = $_GET['msg'];
               echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                } ?>
             
                 
              <div class="panel panel-default">
                <div class="panel-heading">
                  <span>
                 
                    <small style="font-weight: bolder; color: #bb1a30;">*Searching Approval Should Be Done To Add Tech Bidding</small>
									</span>
									<span style="float:right;">
    								<form name='search' method='get'>
    									<input type='text' name='tndrnum' placeholder='Tender Number' autocomplete='off' style="width:95px;" required>
    									<input type='submit' value='Search' class="btn btn-success btn-xs">
    								</form>
									</span>
									<?php if(isset($_GET['tndrnum']))	{ // Show Only if Search Action Performed ?>
									<span style="float:right; padding-right:10px;">
										<button onClick='javascript:location.href="mngtechbid.php"' class="btn btn-primary btn-xs">Refresh</button>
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
    											<th>Tender Number</th> 
    											<th>Segment Type</th>
                          <th>Estimated Cost (INR)</th>
                          <th style="text-align: center;">Tech Bidding</th>
						              <th>Approval Stage</th>
    											<th>Operations</th> 
    										</tr> 
    									</thead>
                            
                      <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*, y.fullname, x.id as srch_id FROM `tend_searching` x, `mstr_emp` y WHERE x.`bideng`=y.`id` AND x.`bideng`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1'");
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
	
		if(isset($_GET['tndrnum'])) // For Search
    {
	        
			$tndrnum = mysqli_real_escape_string($con,$_GET['tndrnum']); // Prevent SQL-Injection

	   	$result = mysqli_query($con,"SELECT x.*, y.fullname FROM `tend_searching` x, `mstr_emp` y WHERE x.`tndrnum` LIKE '%$tndrnum%' AND x.`bideng`=y.`id` AND x.`bideng`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`created_on` DESC");
    }

		else // For Normal
	  {

      $result = mysqli_query($con,"SELECT x.*, y.fullname, x.id as srch_id FROM `tend_searching` x, `mstr_emp` y WHERE x.`bideng`=y.`id` AND x.`bideng`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit"); 
	  }
				  
		$total_results = mysqli_num_rows($result);
		
		if($total_results == 0) // Set For Record Not Found
		{
			$Error_message="NO RECORDS FOUND";
		}
	 
		$i=$start;
    while($fetch=mysqli_fetch_object($result))
	  {
?>
              <tr>
								<td><?php echo $i; ?></td>
								<td><?php echo $fetch->tndrnum; ?></td> 
								<td><?php echo $fetch->segment; ?></td>
                <td><?php echo "₹".$fetch->inrecost; ?></td>
				
                <td style="text-align: center;">
                  <?php
                    $tbqr = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `status`='1'  AND `unique_code`='$fetch->unique_code'");
                    $fthqr = mysqli_fetch_object($tbqr);
                    $cntb = mysqli_num_rows($tbqr);

                    if ($cntb >0) {
                      echo "<p style='text-align:center; font-weight: bold; color: #0ba00b;'>Added</p>";
                    }
                    else {
                      echo "<a href='addtechbid.php?sid=$fetch->srch_id' class='btn btn-danger btn-xs' style='text-decoration:none;'><strong>Add Tech Bid</strong></a>";
                    }
                  ?>
                </td>
				        <td>
                	<?php
                    if ($cntb == 1 and $fthqr->bid_status == 0) {
                  		$apstg = $fthqr->approval_stage;

			                		if ($apstg == 0) {
			                			echo "Recheck";
			                		}
			                		else if ($apstg == 1) {
			                			echo "1st Stage";
			                		}

			                		else if ($apstg == 2) {
			                			echo "2nd Stage";
			                		}
			                		else if ($apstg == 3 && $fthqr->final_approval) {
			                			echo "Final Approved";
			                		}
                          else if($apstg == 6){
                             echo "Drafted";
                          }
			                		else {
			                			echo "3rd Stage";
			                		}
                    }
                    
                	
                 else if($cntb == 1)
                    {
                      $scndapstg = $fthqr->bid_status;
                      if($scndapstg == 1){
                        echo "Bid Pending";
                      }
                      else if ($scndapstg == 2){
                         echo "Bid Approved";
                      }
                      else if ($scndapstg == 3)
                      {
                        echo "Recheck";
                      }
                    }

                  ?>
                </td>
               
								<td nowrap>
									<a href="vwsearching.php?id=<?php echo $fetch->srch_id; ?>" style="text-decoration: none; color: black;" class="btn btn-warning btn-xs"><b>View Searching</b></a>
									<?php if($cntb == 1){ ?>
									<a href="vwtechbid.php?id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>
									<?php } ?>
								<?php if ($cntb == 1 && $fthqr->approval_stage == 0 && $fthqr->bid_status==0) { ?>
									<a href="addtechbid.php?tbl_id=<?php echo $fthqr->id; ?>" class="btn btn-warning btn-xs"><b>Edit & Re-Apply</b></a>
                               
								<?php } elseif ($cntb == 1 && $fthqr->approval_stage == 6 && $fthqr->bid_status==0) { ?>
                    <a href="addtechbid.php?tbl_id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Edit Tech Bid</b></a>
               <?php } elseif ($cntb == 1 && $fthqr->approval_stage == 1 && $fthqr->bid_status==0) { 
                 ?>
                                         
									<a href="addtechbid.php?tbl_id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Edit Tech Bid</b></a>
								<?php }  elseif($cntb ==1 && $fthqr->approval_stage== 3 && $fthqr->bid_status==0 && $fthqr->final_approval==1 ){ ?>
                  <a href="editaddtechbid.php?tbl_id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Edit Tech Bid</b></a>
                  
                <?php } elseif($cntb ==1 && $fthqr->approval_stage== 3 && $fthqr->bid_status== 3){ ?>
                   <a href="editaddtechbid.php?tbl_id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Edit & Re-Apply</b></a>
                 <?php } ?>

								</td>
							</tr>

             

<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
  {
    echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";
  }
?>
                      </tbody>
                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['tndrnum']))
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
