<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
 $history="-1"; // Variable set for History back to just 1 recent page.
 ?>

  <?php
           if (isset($_POST['reassign']))
		   {	
           	 $srchid = mysqli_real_escape_string($con, $_POST['srchid']);
			  
	          $bideng = mysqli_real_escape_string($con, $_POST['bideng']);
	          $tnd_numm= mysqli_real_escape_string($con, $_POST['tnd_numm']);
	          $assign_by =$_SESSION['ERP_SESS_ID'];
	          $assign_date  = date('Y-m-d');
	          $create_on  = date('Y-m-d H:i:s');
     $sltbid = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `id` =".$srchid);
     $fetchasign= mysqli_fetch_object($sltbid);
   if(mysqli_num_rows($sltbid) > 0){
	   
         $updtsr = "UPDATE `tend_searching` SET `bideng`='$bideng' WHERE `is_bid_done`= '0' AND `id`=".$srchid; 
		 $updsql = mysqli_query($con, $updtsr);
		 if($updsql) 
		 {
		 	$bengquery= "INSERT INTO `tend_techbid_re_assign`(`srch_id`,`tnd_numm`,`assign_date`, `assign_to`, `assign_by`, `create_on`, `status`) VALUES ('$srchid','$tnd_numm','$assign_date','$bideng','$assign_by','$create_on','1')";
		 	$instbeng= mysqli_query($con,$bengquery);
		 $msg = "Re-Assign Bidding Engineer successfully.";
		 }

        else {
         $msg = "Problem occurs during updation of Bidding Engineer";
         }
     }
		   }
          	   
		  ?>

<!DOCTYPE html>
<html lang="en">
	<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Bidding Re-Assign : Suryam Group</title>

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
            <h4 class="page-header">Bidding Re-assign</h4>
        	</div>
        	<!-- /.col-lg-12 -->
      	</div>
			   
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->
					<div class="col-lg-12">
					<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<?php if(isset($errmsg)) { echo "<center><i style=color:##CE246C;><strong>".$errmsg."</strong></i></center>"; } ?>
					<div class="panel panel-default">
						<div class="panel-heading">
							<span>&nbsp;</span>
							<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='tndrnum' placeholder='Tender Number' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
							</span>
							<?php if(isset($_GET['tndrnum']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
									<button onClick='javascript:location.href="reassignbid.php"' class="btn btn-primary btn-xs">Refresh</button>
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
                                                <th>Pre-Bid Meeting Date & Time</th>
                                                <th>Approval Stage</th>
												<th>Operations</th> 
											</tr> 
										</thead>

                    <tbody>
<?php
// Pagination

  $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*, y.fullname, z.* FROM `tend_searching` x, `mstr_emp` y, `tend_final_approval` z WHERE x.`searchby`=y.`id` AND x.`tndrnum`=z.`tndrnum` AND z.`fmtype`='Searching' AND x.`id`=z.`fmid` AND x.`approval_stage`=z.`aprvlstg` AND x.`final_approval`='1' AND x.`is_bid_done`='0' AND x.`status`='1'");


  
  $total_pages = mysqli_fetch_array($query);
  $total_pages = $total_pages['num'];
  //echo  $total_pages;

  $limit = 50;                                 // How many items to show per page
	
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

   	$result = mysqli_query($con,"SELECT x.*, x.id as srchid, y.* FROM `tend_searching` x, `tend_final_approval` y WHERE x.`tndrnum` LIKE '%$tndrnum%' AND x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='1' AND x.`is_bid_done`='0' AND x.`status`='1' ORDER BY x.`created_on` DESC");
   
  }

	else // For Normal
  {

    $result = mysqli_query($con,"SELECT x.*, x.id as srchid, y.* FROM `tend_searching` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`final_approval`='1' AND x.`is_bid_done`='0' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
   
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
			                <td>&#8377; <?php echo $fetch->inrecost; ?></td>
			                <td><?php echo $fetch->bidmeetdt; ?></td>
			                <td>
			                	<?php
			                		if ($fetch->approval_stage == 1) {
			                			echo "Final Approved";
			                		}

			                		else {
			                			echo "Wating for Approval";
			                		}
			                	?>
			                </td>

											<td nowrap>
											
											<a href="vwtbidreassign.php?id=<?php echo $fetch->srchid; ?>" class="btn btn-primary btn-xs"><b>View</b></a>
											
											<?php if ($fetch->final_approval== '1') {?>
											  <button type="button" class="btn btn-success btn-xs" name="asgntecbid" id="asgntecbid<?php echo $fetch->srchid; ?>">Re-Assign</button>
											<?php } ?>
											</td>
										</tr>

					<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#asgntecbid<?php echo $fetch->srchid; ?>').on('click', function(event) {
                          jQuery('#asigntec<?php echo $fetch->srchid; ?>').toggle('show');
                        });
                      });
                    </script>


  
					<tr>
						<td colspan="7">
				        <div id="asigntec<?php echo $fetch->srchid; ?>" style="display: none;">
					    <form method="post" class="forms-sample">
					    <div class="row">
					    <input type="hidden" name="srchid" id="srchid" value="<?php echo $fetch->srchid; ?>">
					    <input type="hidden" name="tnd_numm" id="tnd_numm" value="<?php echo $fetch->tndrnum; ?>">
					    <input type="hidden" name="assign_by" id="assign_by" value="<?php echo $_SESSION['ERP_SESS_ID'] ?>">
			           <div  class="col-lg-4">
                      <div class="form-group">
                        <label for="bideng">Re-assign Bidding Engineer</label>
				  
                     <select name="bideng" class="form-control" id="bideng" rows="3" style="resize: none;">
                     <?php
                      if($fetch->bideng != '' && $fetch->bideng !=0 ){
                        echo $bidengid = $fetch->bideng;
                      $bidengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$bidengid'");
                      $gtbideng = mysqli_fetch_object($bidengqr);
                      echo "<option value='".$gtbideng->id."'>".$gtbideng->fullname."</option>";
                    } 
                      ?>
                      <option value="">--- Select Re-assign Bidding Engineer ---</option>

                         <?php
                         $bidqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                           while ($getbid = mysqli_fetch_object($bidqry)) {
                           echo "<option value='".$getbid->id."'>".$getbid->fullname."</option>";
                          }
                        ?>
                    </select>
                  </div>
                  </div> 
				  <div class="col-lg-4">
	                <input type="submit" name="reassign" id="reassign" value="Submit & Re-Assign" class="btn btn-danger mr-2" style="margin-top: 21px; font-weight: bolder;">
	              </div>
                 </div>			
				</form>	
                 </div>
				
			 </td>
		</tr>

<?php $i++; }  ?>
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
