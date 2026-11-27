<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage Opening Balance : Suryam Group</title>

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
          <!-- <div class="col-lg-12">
            <h4 class="page-header">Manage Opening Balance</h4>
          </div> -->

          <div class="col-md-10">
              <h4 class="page-header"><b>Manage Opening Balance</b></h4>
          </div>
          <div class="col-md-2" style="padding-top: 35px;" align="right">
              <a class="btn btn-success" href="addopenbal.php" style="font-weight: 600;">Add Opening Balance</a>
          </div>
        </div>
			   
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
        <?php // if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="padding-bottom: 30px;">
              <!-- <span>
                <button onClick='javascript:location.href="addopenbal.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD OPENING BALANCE</button>
	            </span> -->
								
							<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='nmtype' placeholder='Search Type' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
  							</form>
							</span>
							<?php if(isset($_GET['nmtype']))	{ // Show Only if Search Action Performed ?>
							<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mngopenbal.php"' class="btn btn-primary btn-xs">Refresh</button>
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
                      <th>Organisation</th>
											<th>Type</th>
											<th>Name of The Type</th>
                      <th>Amount Type</th>
											<th>Opening Balance Amount</th>
                      <th>Balance As On Date</th>
                      <th>Created By</th>
                      <th>Created On</th>
                      <th>Operations</th>
										</tr> 
										</thead> 
                    <tbody>
<?php
// Pagination
    
  $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `fin_opening_balance` where `status`='1'");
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
	
	if(isset($_GET['nmtype'])) // For Search
  {
    $nmtype = mysqli_real_escape_string($con,$_GET['nmtype']); // Prevent SQL-Injection

    $result = mysqli_query($con,"SELECT x.*,y.fullname FROM `fin_opening_balance` x, `mstr_emp` y WHERE x.`opnbalfor` LIKE '%$nmtype%' AND x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
  }
	else // For Normal
	{
    $result = mysqli_query($con,"SELECT x.*,y.fullname FROM `fin_opening_balance` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit"); 
	}
			  
	$total_results = mysqli_num_rows($result);
		
	if($total_results == 0) // Set For Record Not Found 
	{
		$Error_message="NO RECORDS FOUND";
	}
	 
  $i=$start;
    while($fetch=mysqli_fetch_object($result))
    {
      $obid=$fetch->id;
      $hdid=$fetch->opnbalfor;
      $gethd = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE id=$hdid");
      $hdres = mysqli_fetch_object($gethd);
      $hdtype=$hdres->subtypenm; 

      $i++;
      ?>
                      <tr> 
                        <td><?php echo $i; ?></td>
                        <td>
                      <?php
                        $orgid = $fetch->orgnsn;
                        if ($orgid != 0) {
                          $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
                          $fchorg = mysqli_fetch_object($gtorg);
                          echo $fchorg->organisation;
                        }
                        else {
                          echo "";
                        }
                      ?>
                        </td>
                        <td><?=$hdtype?></td>
                        <td>
                          <?php
                            $nmid = $fetch->seltypname;

                            if ($fetch->opnbalfor==1 || $fetch->opnbalfor==73) { //Supplier
                              $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$nmid'");
                              $fchsplr = mysqli_fetch_object($gtsplrqr);
                              echo $fchsplr->supplier_name;
                            }
                            else if ($fetch->opnbalfor ==2) { //Vendor
                              $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$nmid'");
                              $fchvndr = mysqli_fetch_object($gtvndrqr);
                              echo $fchvndr->vendor_name;
                            }
                            else if ($fetch->opnbalfor ==3) { //Transporter
                              $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$nmid'");
                              $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
                              echo $fchtrnsprt->transport_name;
                            }
                            else if ($fetch->opnbalfor == 38 || $fetch->opnbalfor == 65 || $fetch->opnbalfor == 66 || $fetch->opnbalfor == 67 || $fetch->opnbalfor == 78) { //EMployee
                              $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$nmid'");
                              $fchemp = mysqli_fetch_object($gtemp);
                              echo $fchemp->fullname;
                            }
                            else if ($fetch->opnbalfor ==11) { //Manufacture Debtors
                              $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$nmid'");
                              $fchbtr = mysqli_fetch_object($gtdbtr);
                              echo $fchbtr->companynm;
                            }
                            else if ($fetch->opnbalfor ==10) { //GST
                              $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$nmid'");
                              $fchgst = mysqli_fetch_object($gtgst);
                              echo $fchgst->gstslab." ($fchgst->iotyp)";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if ($fetch->amt_type == "Debit") {
                              echo "<span style='color: red;'><strong>".$fetch->amt_type."</strong></span>";
                            }
                            else {
                              echo "<span style='color: green;'><strong>".$fetch->amt_type."</strong></span>";
                            }
                          ?>
                        </td>
                        <td>&#8377; <?php echo $fetch->opnbalamt; ?></td>
                        <td><?php echo $fetch->opnbal_date; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->created_on; ?></td>
                        <td>
                          <a href="addopenbal.php?hdid=<?=$hdid?>&nmid=<?=$nmid?>&obid=<?=$obid?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                        </td>
                      </tr>
<?php //$i++; 
} ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
  {
    echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
  }
?>
                    </tbody>
                  </table>
<?php 
  //Displaying Pagination. 
  if(!isset($_GET['nmtype']))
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
