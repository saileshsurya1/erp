<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1"> 

  <title>Site Reports : Suryam Group</title>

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
            <div class="col-lg-12">
                <h4 class="page-header">Site Reports</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->		
					<div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
                <div class="col-lg-4">
                  <span>
                    &nbsp;
                  </span>
                </div>
                <div class="col-lg-4">
                  <span><center><strong style="color: #900000;"><?php if(isset($_GET['msg']) && $_GET['msg']=='404') { echo "Record Not Found"; } ?></strong></center></span>
                </div>
                <div class="col-lg-4">
                  <span style="float:right;">
                    <form name='search' method='get'>
                      <input type='text' name='tktsearch' placeholder='Name or Ticket Number or Cost Center' autocomplete='off' style="width:190px;" required>
                      <input type='submit' value='Search' class="btn btn-success btn-xs">
                    </form>
                  </span>
                  <?php if(isset($_GET['tktsearch'])) { // Show Only if Search Action Performed ?>
                  <span style="float:right; padding-right:10px;">
                    <button onClick='javascript:location.href="sitereports.php"' class="btn btn-primary btn-xs">Refresh</button>
                  </span>
                  <?php } ?>
                </div>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                      <?php
                        $emplyID = array("1", "2", "16", "26", "68", "83", "215", "216", "219"); // Setting Up the user id's who gonna access this.
                        if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                        {

                        //if ($_SESSION['ERP_SESS_ID'] == 1) { // Another way to add ids
                      ?>
                      <tr>
                        <th colspan="9">
                          <span style="float:right; padding-right:10px;">
                            <form method="post" class="form-inline" action="download_sitereports.php">
                              <select name="emp_id" class="form-control" id="emp_id" style="width: 100px;">
                                <option value="All">All</option>
                                <?php
                                  $empqry = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                                  while ($fthemp = mysqli_fetch_object($empqry)) {
                                    echo '<option value="'. $fthemp->id . '">' . $fthemp->fullname .'</option>';
                                  }
                                ?>
                              </select>
                              <input type="submit" name="smtdown_rpt" value="Download" class="btn btn-warning btn-xs">
                            </form>
                          </span>
                        </th>
                      </tr>
                      <?php } ?>
											<tr>
  											<th>#</th>
                        <th>Report From</th>
                        <th>Ticket Number</th>
  											<th>State</th>
												<!-- <th>District</th>
												<th>Block</th> -->
												<th>Gram Panchayat</th>
                        <th>Village</th>
                        <th>Cost Center</th>
                        <th>Report Date</th>
                        <th>Action</th>
											</tr>
										</thead> 
                    
                    <tbody>

<?php
// Pagination
    $mainID = array("1","2","215","216","219","83","16","26","68","83","174");

    if (in_array($_SESSION['ERP_SESS_ID'], $mainID)) {
      $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `main_sitereports` WHERE `status`='1'");
    }

    else {
      $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,a.`villagename`,b.`gpname`,e.`sname`,f.`pname` FROM `main_sitereports` x, `prj_village` a, `prj_gpanchayat` b, `prj_state` e, `prj_project` f WHERE x.`costcent` = f.`id` AND x.`sid` = e.`id` AND x.`gpid` = b.`id` AND x.`vid` = a.`id` AND x.`status`='1' AND (x.`complaint_by`=".$_SESSION['ERP_SESS_ID']." OR x.`empid`=".$_SESSION['ERP_SESS_ID'].")");
    }

    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 20; // How many items to show per page
    
    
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
    
    $next = $showing_limit + 1;                 // Next page is page + 1
    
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
        if(isset($_GET['tktsearch'])) // For Search
        {
            $tktsearch = mysqli_real_escape_string($con,$_GET['tktsearch']); // Prevent SQL-Injection

            $srchID = array("1","2","215","216","219","83","16","26","68","83","174"); // Setting Up the user id's who gonna access this.

            if (in_array($_SESSION['ERP_SESS_ID'], $srchID)) {

              // $result = mysqli_query($con,"SELECT x.*,a.vname,b.gpname,c.bname,d.dname,e.sname FROM `main_sitereports` x, `main_village` a, `main_gp` b, `main_block` c, `main_district` d, `main_state` e WHERE (x.`ticket_number` LIKE '%$tktsearch%' OR x.`empfname` LIKE '%$tktsearch%')  AND x.`sid` = e.`id` AND x.`did` = d.`id` AND x.`bid` = c.`id` AND x.`gpid` = b.`id` AND x.`vid` = a.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");

              $result = mysqli_query($con,"SELECT x.*,a.`villagename`,b.`gpname`,e.`sname`,f.`pname` FROM `main_sitereports` x, `prj_village` a, `prj_gpanchayat` b, `prj_state` e, `prj_project` f WHERE (x.`ticket_number` LIKE '%$tktsearch%' OR x.`empfname` LIKE '%$tktsearch%' OR f.`pname` LIKE '%$tktsearch%') AND x.`costcent` = f.`id` AND x.`sid` = e.`id` AND x.`gpid` = b.`id` AND x.`vid` = a.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
            }

            else {
                // $result = mysqli_query($con,"SELECT x.*,a.vname,b.gpname,c.bname,d.dname,e.sname FROM `main_sitereports` x, `main_village` a, `main_gp` b, `main_block` c, `main_district` d, `main_state` e WHERE (x.`ticket_number` LIKE '%$tktsearch%' OR x.`empfname` LIKE '%$tktsearch%') AND x.`sid` = e.`id` AND x.`did` = d.`id` AND x.`bid` = c.`id` AND x.`gpid` = b.`id` AND x.`vid` = a.`id` AND x.`status`='1' AND (x.`complaint_by`=".$_SESSION['ERP_SESS_ID']." OR x.`empid`=".$_SESSION['ERP_SESS_ID'].") ORDER BY x.`created_on` DESC");

                $result = mysqli_query($con,"SELECT x.*,a.`villagename`,b.`gpname`,e.`sname`,f.`pname` FROM `main_sitereports` x, `prj_village` a, `prj_gpanchayat` b, `prj_state` e, `prj_project` f WHERE (x.`ticket_number` LIKE '%$tktsearch%' OR x.`empfname` LIKE '%$tktsearch%' OR f.`pname` LIKE '%$tktsearch%') AND x.`costcent` = f.`id` AND x.`sid` = e.`id` AND x.`gpid` = b.`id` AND x.`vid` = a.`id` AND x.`status`='1' AND (x.`complaint_by`=".$_SESSION['ERP_SESS_ID']." OR x.`empid`=".$_SESSION['ERP_SESS_ID'].") ORDER BY x.`created_on` DESC");
            }
            
        }
        else // For Normal
            {
            
            // $mainID = array("1","2","215","216","219","83","16","26","68","83"); // Setting Up the user id's who gonna access this.

            if (in_array($_SESSION['ERP_SESS_ID'], $mainID)) {

              $result = mysqli_query($con,"SELECT x.*,a.`villagename`,b.`gpname`,e.`sname`,f.`pname` FROM `main_sitereports` x, `prj_village` a, `prj_gpanchayat` b, `prj_state` e, `prj_project` f WHERE x.`costcent` = f.`id` AND x.`sid` = e.`id` AND x.`gpid` = b.`id` AND x.`vid` = a.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
            }

            else {

              $result = mysqli_query($con,"SELECT x.*,a.`villagename`,b.`gpname`,e.`sname`,f.`pname` FROM `main_sitereports` x, `prj_village` a, `prj_gpanchayat` b, `prj_state` e, `prj_project` f WHERE x.`costcent` = f.`id` AND x.`sid` = e.`id` AND x.`gpid` = b.`id` AND x.`vid` = a.`id` AND x.`status`='1' AND (x.`complaint_by`=".$_SESSION['ERP_SESS_ID']." OR x.`empid`=".$_SESSION['ERP_SESS_ID'].") ORDER BY x.`created_on` DESC limit $start,$limit");
            }
        }
            
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found
        {
          $Error_message="NO RECORDS FOUND.";
        }

        $i=$start;
        while($fetch=mysqli_fetch_object($result))
        {
?>
        
        <tr>
  				<td><?php echo $i; ?></td>
          <td><?php echo $fetch->empfname; ?></td>
          <td><?php echo $fetch->ticket_number; ?></td>
  				<td><?php echo $fetch->sname; ?></td>
          <!-- <td><?php // echo $fetch->dname; ?></td>
          <td><?php // echo $fetch->bname; ?></td> -->
          <td><?php echo $fetch->gpname; ?></td>
          <td><?php echo $fetch->vname; ?></td>
          <td><?php echo $fetch->pname; ?></td>
          <td><?php echo $fetch->created_on; ?></td>
          <td><a href="vwreport.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Report</b></a></td>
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
 if(!isset($_GET['tktsearch']))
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
