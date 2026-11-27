<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php
	if(isset($_GET['stgaprvl'])) { // Updation For Approval
		$frmid = $_GET['stgaprvl'];
		$curemp = $_SESSION['ERP_SESS_ID'];	
		$tbdiqr = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `id`='$frmid'");
		
		$fthstg = mysqli_fetch_object($tbdiqr);
		$aprvtbdistg = $fthstg->approval_stage;
		
		$tend_num = $fthstg->tndrnum;//for tend_approve_tenders
		$bid_by_id = $fthstg->bidengg;// for tend_approve_tenders
		$created_on = date('Y-m-d H:i:s');//for tend_approve_tenders
		

		$updtbdistg = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='1' WHERE `fmtype`='Tech Bidding' AND `fmid`='$frmid' AND `empid`='$curemp' AND `aprvlstg`='$aprvtbdistg'");
		
		
		$newstg = $aprvtbdistg + 1;
		
		if ($newstg == 4) {
			
			$updtchbid = mysqli_query($con, "UPDATE `tend_techbid` SET `final_approval`='1' WHERE `id`='$frmid'");
			
			//After 3 stages Approval inserted in tend_approve_tenders
			$tndapprove = mysqli_query($con, "INSERT INTO `tend_approve_tenders` (`tend_num`, `bid_by_id`, `created_on`, `status`) VALUES ('$tend_num', '$bid_by_id', '$created_on', '1')");
			
		}
		
		else {
			$updtchbid = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='$newstg' WHERE `id`='$frmid'");
			
		}
	if($updtchbid){
 		
	$msg = "<p style='color:#15b53d;'><strong>The Tech Bidding Has Been Approved</strong></p>";

	}
  }
 
?>

<?php
	if(isset($_POST['rejection'])) { // Reject An Approval

    $tbdid = mysqli_real_escape_string($con, $_POST['tbdid']);
    $rjctn = mysqli_real_escape_string($con, $_POST['rjctn']);
    $stg_id = mysqli_real_escape_string($con, $_POST['stg_id']);
	 $rjct_on = date('Y-m-d H:i:s');

		$updrjct = mysqli_query($con, "UPDATE `tend_final_approval` SET `rjct_rsn`='$rjctn',`rjct_on`='$rjct_on' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdid' AND `aprvlstg`='$stg_id'");
		

		if ($updrjct) {
			$upd = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='0' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdid'");

			$updtbdistg = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='0', `final_approval`='0' WHERE `id`='$tbdid'");

			$msg = "<p style='color: #e8304af5; font-weight: bold;'>Tech Bidding Has Been Rejected</p>";
		}
		else {
			$msg = "<p style='color: #e8304af5; font-weight: bold;'>Tech Bidding Can not Be Rejected</p>";
		}
  }
?>

<?php
  if(isset($_GET['bidapv'])){ 

   $apvid=$_GET['bidapv'];
  	$apuemp = $_SESSION['ERP_SESS_ID'];	
  	$tbdiapqr = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `id`='$apvid'");
  	$fthapstg = mysqli_fetch_object($tbdiapqr);
		$tbdiapstg = $fthapstg->approval_stage;
	
		$updtbdistg = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='1' WHERE `fmtype`='Tech Bidding' AND `fmid`='$apvid' AND `empid`='$apuemp' AND `aprvlstg`='$tbdiapstg'");
	
		$updtbdistg = mysqli_query($con, "UPDATE `tend_techbid` SET `bid_status`='2' WHERE `id`='$apvid'");
		
		if($updtbdistg){
 		
	$msg = "<p style='color:#15b53d;'><strong>The Tech Bidding Has Been Approved</strong></p>";

	}
  } 

?>
<?php 

	if(isset($_POST['rejectiona'])) { // Reject An Approval
    $tbdida = mysqli_real_escape_string($con, $_POST['tbdida']);
    $rjctna = mysqli_real_escape_string($con, $_POST['rjctna']); 
    $stg_ida = mysqli_real_escape_string($con, $_POST['stg_ida']);
	 $rjct_ona = date('Y-m-d H:i:s');

		$updrjcta = mysqli_query($con, "UPDATE `tend_final_approval` SET `rjct_rsn`='$rjctna',`rjct_on`='$rjct_ona' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdida' AND `aprvlstg`='$stg_ida'");
	
		if ($updrjcta) {

			//$upd = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='0' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdida'");
			

			$updtbdistg = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='3', `bid_status`='3' WHERE `id`='$tbdida'");
			

			$msg = "<p style='color: #e8304af5; font-weight: bold;'>Tech Bidding Has Been Rejected</p>";
		}
		else {
			$msg = "<p style='color: #e8304af5; font-weight: bold;'>Tech Bidding Can not Be Rejected</p>";
		}
  }


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Approve Tech Bidding : Suryam Group</title>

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
              <h4 class="page-header">Approve Tech Bidding</h4>
          	</div>
          	<!-- /.col-lg-12 -->
        	</div>
			   
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
						<div class="col-lg-12">
							<?php if(isset($msg)) { echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>"; } ?>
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
										<button onClick='javascript:location.href="aprvtbiding.php"' class="btn btn-primary btn-xs">Refresh</button>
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
    											<th>Bid Eng.</th>
    											<th>JV Required</th>
												<th>Check List Prepared</th>
						                        <th>Approval stages</th>
    											<th>Operations</th> 
    										</tr> 
    									</thead>
                            
                      <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`,x.*,y.* FROM `tend_techbid` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND x.`status`='1'");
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

	   	$result = mysqli_query($con,"SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y WHERE x.`tndrnum` LIKE '%$tndrnum%' AND x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`created_on` DESC");
   
    }

		else // For Normal
	  {

      $result = mysqli_query($con,"SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
	  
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
								<td><?php $bengt =$fetch->bidengg;
                  $bengtqury = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$bengt' AND `status`='1'");
                  $ftchbd = mysqli_fetch_object($bengtqury);
                  echo $ftchbd->fullname;
                ?></td>
								<td><?php echo $fetch->jvrq; ?></td>
								<td><?php echo $fetch->chklst; ?></td>
                
                <td>
			                	<?php
			                		if ($fetch->approval_stage == 1) {
			                			echo "1st Stage";
			                		}
									else if ($fetch->approval_stage == 2) {
			                			echo "2nd Stage";
			                		}
			                		else if($fetch->approval_stage == 3){
			                			echo "3rd Stage";
			                		}
			                		else if($fetch->approval_stage == 4 && $fetch->bid_status == 1){
			                			echo "Bid Pending";
			                		}
			                		
			                	?>
			                </td>
               
								<td nowrap>
								<a href="vwtechbid.php?id=<?php echo $fetch->tbdid; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>
								<?php if ($fetch->empid == $_SESSION['ERP_SESS_ID'] && $fetch->bid_status == 0) { ?>
								<a href="aprvtbiding.php?stgaprvl=<?php echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a>

								<button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $fetch->tbdid; ?>">Recheck</button>
									<?php } ?>
									<?php if($fetch->bid_status == 1) {?>

									<a href="aprvtbiding.php?bidapv=<?php echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="bidapv" id="bidapv" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a>

								<button type="button" class="btn btn-danger btn-xs" name="rjctbidapv" id="rjctbidapv<?php echo $fetch->tbdid; ?>">Recheck</button>
							<?php } ?>
											</td>
							</tr>



					<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctaprvl<?php echo $fetch->tbdid; ?>').on('click', function(event) {
                          jQuery('#reject<?php echo $fetch->tbdid; ?>').toggle('show');
                        });
                      });
                    </script>


					
					<tr>
					            <td colspan="7">
					              <div id="reject<?php echo $fetch->tbdid; ?>" style="display: none;">
					              	<form method="post" class="forms-sample">
				                    <div class="row">
				                    	<input type="hidden" name="tbdid" id="tbdid" value="<?php echo $fetch->tbdid; ?>">
				                    	<input type="hidden" name="stg_id" id="stg_id" value="<?php echo $fetch->approval_stage; ?>">
				                    	<div class="col-lg-8">
	                              <div class="form-group">
	                                <label for="rjctn" style="color: #de140e;">Recheck Reason</label>
	                                <textarea class="form-control" name="rjctn" id="rjctn" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
	                              </div>
	                            </div>
	                            <div class="col-lg-4">
	                              <input type="submit" name="rejection" id="rejection" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
	                            </div>
				                    </div>
				                  </form>
			                  </div>
					            </td>
					          </tr>  
	<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctbidapv<?php echo $fetch->tbdid; ?>').on('click', function(event) {
                          jQuery('#rejecta<?php echo $fetch->tbdid; ?>').toggle('show');
                        });
                      });
                    </script>
					            <td colspan="7">
					              <div id="rejecta<?php echo $fetch->tbdid; ?>" style="display: none;">
					              	<form method="post" class="forms-sample">
				                    <div class="row">
				                    	<input type="hidden" name="tbdida" id="tbdida" value="<?php echo $fetch->tbdid; ?>">
				                    	<input type="hidden" name="stg_ida" id="stg_ida" value="<?php echo $fetch->approval_stage; ?>">
				                    	<div class="col-lg-8">
	                              <div class="form-group">
	                                <label for="rjctna" style="color: #de140e;">Recheck Reason</label>
	                                <textarea class="form-control" name="rjctna" id="rjctna" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
	                              </div>
	                            </div>
	                            <div class="col-lg-4">
	                              <input type="submit" name="rejectiona" id="rejectiona" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
	                            </div>
				                    </div>
				                  </form>
			                  </div>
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
