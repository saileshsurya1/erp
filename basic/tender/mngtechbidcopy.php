<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['empcrschk'])) { // Insertion For Cross Check

    $unqcode = $_POST['unqcode'];
    $chkemp =  mysqli_real_escape_string($con, $_POST['chkemp']);
    $tndr_num = mysqli_real_escape_string($con, $_POST['tndr_num']);

    $chkempins = mysqli_query($con, "INSERT INTO `tend_crosscheck` (`unqcode`, `crschk_form`, `tndr_num`, `crosscheck_person`, `is_crosschk`) VALUES ('$unqcode', 'Tech Bidding', '$tndr_num', '$chkemp', '0')");

    if ($chkempins) {
      $msg = "Tech Bidding Details has been sent for cross check";
    }
    else {
      $errmsg = "Tech Bidding Details cen't be sent for cross check";
    }
  }
?>

<?php
  if(isset($_POST['aprvlaply'])) { // Insertion For Approval

    $unq_code = $_POST['unq_code'];
    $emparvl =  mysqli_real_escape_string($con, $_POST['emparvl']);
    $tender_num = mysqli_real_escape_string($con, $_POST['tender_num']);

    $aprvlempins = mysqli_query($con, "INSERT INTO `tend_approval` (`unq_code`, `aprvl_form`, `tender_num`, `aprvl_prsn`, `is_approved`) VALUES ('$unq_code', 'Tech Bidding', '$tender_num', '$emparvl', '0')");

    if ($aprvlempins) {
      $msg = "Tender Tech Bidding Details has been sent for Approval";
    }
    else {
      $errmsg = "Tender Searching Details can't be sent for Approval";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Add Tech Bidding : Suryam Group</title>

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
              <h4 class="page-header">Add Tech Bidding</h4>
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
                  	<!-- <button onClick='javascript:location.href="addsearching.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD SEARCHING</button> -->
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
                          <th style="text-align: center;">Cross Check</th>
                          <th style="text-align: center;">Approval</th>
    											<th>Operations</th> 
    										</tr> 
    									</thead>
                            
                      <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` FROM `tend_searching` WHERE `status`='1'");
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

	   	$result = mysqli_query($con,"SELECT x.*, y.fullname, z.* FROM `tend_searching` x, `mstr_emp` y, `tend_approval` z WHERE x.`tndrnum` LIKE '%$tndrnum%' AND x.`bideng`=y.`id` AND x.`bideng`='$_SESSION[ERP_SESS_ID]' AND x.`unique_code`=z.`unq_code` AND z.`is_approved`='1' AND z.`aprvl_form`='Searching' AND x.`status`='1' ORDER BY x.`created_on` DESC");
    }

		else // For Normal
	  {

      $result = mysqli_query($con,"SELECT x.*, y.fullname, z.*, x.id as srch_id FROM `tend_searching` x, `mstr_emp` y, `tend_approval` z WHERE x.`bideng`=y.`id` AND x.`bideng`='$_SESSION[ERP_SESS_ID]' AND x.`unique_code`=z.`unq_code` AND z.`is_approved`='1' AND z.`aprvl_form`='Searching' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit"); 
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
                <td><?php echo "₹ ".$fetch->inrecost; ?></td>
                <td style="text-align: center;">
                  <?php
                    $tbqr = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `status`='1' AND `tndrnum`='$fetch->tndrnum' AND `unique_code`='$fetch->unique_code'");
                    $fthqr = mysqli_fetch_object($tbqr);
                    $cntb = mysqli_num_rows($tbqr);

                    if ($cntb == 1) {
                      echo "<p style='text-align:center; font-weight: bold; color: #0ba00b;'>Added</p>";
                    }
                    else {
                      echo "<a href='addtechbid.php?sid=$fetch->srch_id' class='btn btn-danger btn-xs' style='text-decoration:none;'><strong>Add Tech Bid</strong></a>";
                    }
                  ?>
                </td>
                <td style="text-align: center;">
                  <?php
                    if ($cntb == 1) {
                      $gtcrschk = mysqli_query($con, "SELECT * FROM `tend_crosscheck` WHERE `crschk_form`='Tech Bidding' AND `tndr_num`='$fetch->tndrnum' AND `unqcode`='$fetch->unique_code'");

                      $cntchk = mysqli_num_rows($gtcrschk);
                      $fthcrschk = mysqli_fetch_object($gtcrschk);
                      
                      if ($cntchk == 0) {

                        echo "<button name='crschk' id='crschk".$fthqr->id."' class='btn btn-danger btn-xs'><strong>Apply For Cross Check</strong></button>";
                      }
                      else if ($cntchk == 1) {
                        $chkval = $fthcrschk->is_crosschk;

                        if ($chkval == 0) {
                          echo "<span style='font-weight: bold; color: #35a78d;'>Applied For Cross Check</span>";
                        }
                        else {
                          echo "<span style='font-weight: bold; color: green;'>Yes</span>";                     
                        }
                      }
                    }
                    else {
                      echo "<span style='font-weight: bold; color: #a78435;'>Tech Bid Not Added</span>";
                    }
                  ?>
                </td>
                <td style="text-align: center;">
                  <?php
                    if ($cntb == 1) {
                      $gtaprvl = mysqli_query($con, "SELECT * FROM `tend_approval` WHERE `aprvl_form`='Tech Bidding' AND `tender_num`='$fetch->tndrnum' AND `unq_code`='$fetch->unique_code'");

                      $cntaprvl = mysqli_num_rows($gtaprvl);
                      $fthaprvl = mysqli_fetch_object($gtaprvl);
                      
                      if ($cntaprvl == 0) {
                        echo "<button name='aprvl' id='aprvl".$fthqr->id."' class='btn btn-danger btn-xs'><strong>Apply For Approval</strong></button>";
                      }
                      else if ($cntaprvl == 1) {
                        $aprval = $fthaprvl->is_approved;

                        if ($aprval == 0) {
                          echo "<span style='font-weight: bold; color: #35a78d;'>Applied For Approval</span>";
                        }
                        else if ($aprval == 2) {
                          echo "<span class='tip-bottom' data-toggle='tooltip' data-placement='bottom' title='Reason: $fthaprvl->rjct_rsn' style='font-weight: bold; color: #da0b74;'>Rejected</span>";
                        }
                        else {
                          echo "<span style='font-weight: bold; color: green;'>Yes</span>";                     
                        }
                      }
                    }
                    else {
                      echo "<span style='font-weight: bold; color: #a78435;'>Tech Bid Not Added</span>";
                    }
                  ?>
                </td>
								<td nowrap>
									<a href="vwsearching.php?id=<?php echo $fetch->srch_id; ?>" style="text-decoration: none; color: black;" class="btn btn-warning btn-xs"><b>View Searching</b></a>

                  <?php if ($cntb == 1) { ?>
                  <a href="vwtechbid.php?id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>

                  <a href="addtechbid.php?sid=<?php echo $fetch->srch_id; ?>&id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Edit Tech Bid</b></a>
                  <?php } ?>                  
								</td>
							</tr>

              <script type="text/javascript">
                jQuery(document).ready(function(){
                  jQuery('#crschk<?php echo $fthqr->id; ?>').on('click', function(event) {
                    jQuery('#crossCheck<?php echo $fthqr->id; ?>').toggle('show');
                  });
                });
              </script>

              <script type="text/javascript">
                jQuery(document).ready(function(){
                  jQuery('#aprvl<?php echo $fthqr->id; ?>').on('click', function(event) {
                    jQuery('#aplyAprvl<?php echo $fthqr->id; ?>').toggle('show');
                  });
                });
              </script>

              <tr>
                <td colspan="8">
                  <div id="crossCheck<?php echo $fthqr->id; ?>" style="display: none;">
                    <div class="row">
                      <div class="col-lg-12" style="margin-bottom: 20px;">
                        <form class="forms-sample" name="crossCheck" method="POST">
                          <div class="col-lg-12">
                            <div class="col-lg-3" style="display: none;">
                              <div class="form-group">
                                <label for="unqcode">Unique Code</label>
                                <input type="text" name="unqcode" id="unqcode" class="form-control" value="<?php echo $fetch->unique_code; ?>">
                              </div>
                            </div>
                            <div class="col-lg-3" style="display: none;">
                              <div class="form-group">
                                <label for="tndr_num">Tender Number</label>
                                <input type="text" name="tndr_num" id="tndr_num" class="form-control" value="<?php echo $fetch->tndrnum; ?>">
                              </div>
                            </div>
                            <div class="col-lg-6">
                              <div class="form-group">
                                <label for="chkemp">Select Employee</label>
                                <select name="chkemp" id="chkemp" class="form-control" required>
                                  <option value="">--- Select Status ---</option>
                                  <?php
                                    $gtemp = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='$_SESSION[ERP_SESS_ID]' ORDER BY `fullname` ASC");
                                    while ($fthemp = mysqli_fetch_object($gtemp)) {
                                      echo '<option value="'. $fthemp->id . '">' . $fthemp->fullname .'</option>';
                                    }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-3">
                              <input type="submit" name="empcrschk" id="empcrschk" value="Apply For Cross Check" class="btn btn-info mr-2" style="margin-top: 20px; font-weight: bolder;">
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

                  <div id="aplyAprvl<?php echo $fthqr->id; ?>" style="display: none;">
                    <div class="row">
                      <div class="col-lg-12" style="margin-bottom: 20px;">
                        <form class="forms-sample" name="aplyAprvl" method="POST">
                          <div class="col-lg-12">
                            <div class="col-lg-3" style="display: none;">
                              <div class="form-group">
                                <label for="unq_code">Unique Code</label>
                                <input type="text" name="unq_code" id="unq_code" class="form-control" value="<?php echo $fetch->unique_code; ?>">
                              </div>
                            </div>
                            <div class="col-lg-3" style="display: none;">
                              <div class="form-group">
                                <label for="tender_num">Tender Number</label>
                                <input type="text" name="tender_num" id="tender_num" class="form-control" value="<?php echo $fetch->tndrnum; ?>">
                              </div>
                            </div>
                            <div class="col-lg-6">
                              <div class="form-group">
                                <label for="emparvl">Select Approver</label>
                                <select name="emparvl" id="emparvl" class="form-control" required>
                                  <option value="">--- Select Status ---</option>
                                  <?php
                                    $gtempl = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='$fetch->bideng' ORDER BY `fullname` ASC");
                                    while ($fthempl = mysqli_fetch_object($gtempl)) {
                                      echo '<option value="'. $fthempl->id . '">' . $fthempl->fullname .'</option>';
                                    }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-3">
                              <input type="submit" name="aprvlaply" id="aprvlaply" value="Apply For Approval" class="btn btn-info mr-2" style="margin-top: 20px; font-weight: bolder;">
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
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
    

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
