<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
	if(isset($_POST['empreply'])) { // Insertion For Cross Check

		$unqcode = $_POST['unqcode'];
		$reply_by = mysqli_real_escape_string($con, $_POST['reply_by']);
		$reply =  mysqli_real_escape_string($con, $_POST['reply']);
		$reply_dt = date('Y-m-d H:i:s');

		$rplyins = mysqli_query($con, "INSERT INTO `nc_replies` (`unq_code`, `reply_by`, `reply`, `reply_dt`, `status`) VALUES ('$unqcode', '$reply_by', '$reply', '$reply_dt', '1')");

		if ($rplyins) {
			$msg = "Suggestion/Reply Submitted Successfully";
		}
		else {
			$msg = "Suggestion/Reply Can Not Be Submitted";
		}
  }
?>

<!DOCTYPE html>
<html lang="en">
	<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage Non-Compliance : Suryam Group</title>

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
            <h4 class="page-header">Manage Non-Compliance</h4>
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
							<span>
								<button onClick='javascript:location.href="addnoncompliance.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD NON-COMPLIANCE</button>
							</span>
							<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='ncsearch' placeholder='NC By Department' autocomplete='off' style="width:100px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
							</span>
							<?php if(isset($_GET['ncsearch']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
									<button onClick='javascript:location.href="mngnoncompliance.php"' class="btn btn-primary btn-xs">Refresh</button>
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
												<th>NC Issued By Dept</th>
												<th>NC Issued By Person</th>
												<th>NC Issued To Dept</th>
												<th>NC Issued To Person</th>
                        <th>Cost Impact</th>
												<th>Operations</th>
											</tr>
										</thead>

                    <tbody>
<?php
// Pagination
    
  $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*, y.fullname FROM `nc_noncompliance` x, `mstr_emp` y WHERE x.`ncbyperson`=y.`id` AND (x.`created_by`='$_SESSION[ERP_SESS_ID]' OR x.`nctoperson`='$_SESSION[ERP_SESS_ID]') AND x.`status`='1'");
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
	
	if(isset($_GET['ncsearch'])) // For Search
  {
        
		$ncsearch = mysqli_real_escape_string($con,$_GET['ncsearch']); // Prevent SQL-Injection

   	$result = mysqli_query($con,"SELECT x.*, y.fullname, z.dept_name FROM `nc_noncompliance` x, `mstr_emp` y, `hr_department` z WHERE (z.`dept_name` LIKE '%$ncsearch%') AND x.`ncbyperson`=y.`id` AND x.`ncbydept`=z.`id` AND (x.`ncbyperson`='$_SESSION[ERP_SESS_ID]' OR x.`nctoperson`='$_SESSION[ERP_SESS_ID]') AND x.`status`='1' ORDER BY x.`created_on` DESC");
  }

	else // For Normal
  {

    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.dept_name FROM `nc_noncompliance` x, `mstr_emp` y, `hr_department` z WHERE x.`ncbyperson`=y.`id` AND x.`ncbydept`=z.`id` AND (x.`ncbyperson`='$_SESSION[ERP_SESS_ID]' OR x.`nctoperson`='$_SESSION[ERP_SESS_ID]') AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit"); 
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
											<td><?php echo $fetch->dept_name; ?></td> 
											<td><?php echo $fetch->fullname; ?></td>
			                <td>
			                	<?php
			                		$deptncto = $fetch->nctodept;
			                		$dptqr = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$deptncto'");
			                		$fthdpt = mysqli_fetch_object($dptqr);
			                		echo $fthdpt->dept_name;
			                	?>
			                </td>
			                <td>
			                	<?php
			                		$prsnncto = $fetch->nctoperson;
			                		$prsnqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$prsnncto'");
			                		$fthprsn = mysqli_fetch_object($prsnqr);
			                		echo $fthprsn->fullname;
			                	?>
			                </td>
			                <td>&#8377; <?php echo $fetch->costimpact; ?></td>
											<td>
												<a href="vwnoncompliance.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
											<?php if ($_SESSION['ERP_SESS_ID'] == $fetch->ncbyperson) { ?>
												<a href="addnoncompliance.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
											<?php } ?>
												<button id="reply<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Reply</strong></button>
											</td>
									</tr>

		              <script type="text/javascript">
		                jQuery(document).ready(function(){
		                  jQuery('#reply<?php echo $fetch->id; ?>').on('click', function(event) {
		                    jQuery('#suggestions<?php echo $fetch->id; ?>').toggle('show');
		                  });
		                });
		              </script>

				          <tr>
				            <td colspan="7">
				              <div id="suggestions<?php echo $fetch->id; ?>" style="display: none; overflow: hidden;">
				                <div class="row">
				                  <div class="col-lg-12" style="margin-bottom: 20px;">
				                    <form class="forms-sample" name="suggestions" method="POST">
				                      <div class="col-lg-12">
				                      	<div class="col-lg-3" style="display: none;">
				                          <div class="form-group">
				                            <label for="unqcode">Unique Code</label>
				                            <input type="text" name="unqcode" id="unqcode" class="form-control" value="<?php echo $fetch->unique_code; ?>">
				                          </div>
				                        </div>
				                        <div class="col-lg-3" style="display: none;">
				                          <div class="form-group">
				                            <label for="reply_by">Reply By</label>
				                            <input type="text" name="reply_by" id="reply_by" class="form-control" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
				                          </div>
				                        </div>
				                        <div class="col-lg-6">
				                          <div class="form-group">
				                            <label for="reply">Suggestions / Reply</label>
				                            <textarea class="form-control" name="reply" id="reply" rows="3" style="resize: none;" required></textarea>
				                          </div>
				                        </div>
				                        <div class="col-lg-3">
				                          <input type="submit" name="empreply" id="empreply" value="Submit" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
				                        </div>
				                      </div>
				                    </form>
				                  </div>
				                </div>
				                <table class="table table-striped table-bordered">
				                	<thead>
				                		<th>#</th>
				                		<th>Reply By</th>
				                		<th>Message</th>
				                		<th>Reply Date</th>
				                	</thead>
				                	<tbody>
			                		<?php
			                			$msgsqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `nc_replies` x, `mstr_emp` y WHERE x.`reply_by`=y.`id` AND x.`unq_code`='$fetch->unique_code'");
			                			$m = 1;
			                			while ($fthmsg = mysqli_fetch_object($msgsqr)) {
			                			
			                		?>
				                		<tr>
				                			<td><?php echo $m; ?></td>
				                			<td><?php echo $fthmsg->fullname; ?></td>
				                			<td><?php echo $fthmsg->reply; ?></td>
				                			<td><?php echo $fthmsg->reply_dt; ?></td>
				                		</tr>
				                	<?php $m++; } ?>
				                	</tbody>
				                </table>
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
 if(!isset($_GET['ncsearch']))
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
