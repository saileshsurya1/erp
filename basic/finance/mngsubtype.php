<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage Sub Type : Suryam Group</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
		
	  <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />

    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <!-- Data tables End-->

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      $(document).ready(function() {
        $('#pro-id').DataTable({
          dom: 'lBfrtip',
          //scrollX: true,
          buttons: [
            {extend: 'copy'},
            {extend: 'csv'},
            {extend: 'excel'},
            {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
            {extend: 'print',
              customize: function(win) {
                $(win.document.body).addClass('white-bg');
                $(win.document.body).css('font-size', '10px');
                $(win.document.body).find('table')
                    .addClass('compact')
                    .css('font-size', 'inherit');
                }
            }
          ]
        });
      });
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
            <div class="col-md-10">
                <h4 class="page-header"><b>Manage Sub Type</b></h4>
            </div>
            <div class="col-md-2" style="padding-top: 35px;" align="right">
                <a class="btn btn-primary" href="addsubtype.php" style="font-weight: 600;">Add Sub Type</a>
            </div>
        </div>

        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
					<div class="col-lg-12">
            <div class="panel panel-default">
              <!-- <div class="panel-heading">
                <span>
                  <button onClick='javascript:location.href="addsubtype.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD A SUB TYPE</button>
		            </span>
								<span style="float:right;">
  								<form name='search' method='get'>
  									<input type='text' name='subtypesrch' placeholder='Search Sub Type' autocomplete='off' style="width:100px;" required>
  									<input type='submit' value='Search' class="btn btn-success btn-xs">
  								</form>
								</span>
							<?php // if(isset($_GET['subtypesrch']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								  <button onClick='javascript:location.href="mngsubtype.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php // } ?>
							</div> -->

              <!-- /.panel-heading -->
              <div class="panel-body">
                <!-- <button onClick='javascript:location.href="addsubtype.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD A SUB TYPE</button><br><br> -->
                <div class="table-responsive">
                  <table class="table table-striped" id='pro-id' style="width:100%" border='1'>
                    <thead style="background-color: #d3e4f3a1;">
											<tr>
                        <th>#</th>
                        <th>Sub Type</th>
                        <th>Under Groupings</th>
                        <th>Indivisual/Link With Master Table</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Operations</th>
											</tr>
										</thead> 
                    <tbody>
<?php
// Pagination
    
  // $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `fin_grouping_subtype` WHERE `status`='1'");

  // $total_pages = mysqli_fetch_array($query);
  // $total_pages = $total_pages['num'];
  
  // $limit = 50;                                 // How many items to show per page
    
  // if(isset($_GET['page'])) { 
  //   $page = $_GET['page'];
  // } else {
  //   $page = 0;
  // }
  
  // if($page) 
  //   $start = ($page - 1) * $limit;          // First item to display on this page
  // else
  //   $start = 0;                             // If no page var is given, set start to 
 
  // /* Setup page vars for display. */
  // if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
  // $prev = $page - 1;                          // Previous page is page - 1
  
  // $first_number = $prev+1;                    // Mid Portion 
  // $showing_limit = $first_number+2;           // Pagination
  
  // $next = $showing_limit + 1;                 // Next page is page + 1
  
  // $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
  // $last_number = $lastpage-2;

  // $pagination = "";

  // if($lastpage > 1)
  // {   
  //   $pagination .= "<div class=\"pagination\">";
   
  //   // Previous button
  //   if ($page > 1) 
  //   {
  //     $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
  //     $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
  //   }
  //   else
  //   {
  //     $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;";
  //     $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
  //   }
    
    
  //   if ($page > $last_number)
  //   {
  //     for($i = $last_number; $i <= $last_number+2; $i++)
  //     {
  //       $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
  //     }
  //   }
    
  //   else
  //   {
  //     for($i = $first_number; $i <= $showing_limit; $i++)
  //     {
  //      $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
  //     }
  //   }
    
  //   // Next button
  //   if ($page < $last_number)
  //   {
  //     $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
  //     $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
  //   }
  //   else
  //   {
  //     $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
  //     $pagination.= "<span class=\"disabled\">Last »|</span>";
  //   }
  
  //   $pagination.= "</div>\n";
  // }

  // if(isset($_GET['subtypesrch'])) // For Search
  // {
  //   $subtypesrch = mysqli_real_escape_string($con,$_GET['subtypesrch']); // Prevent SQL-Injection

  //   $result = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_grouping_subtype` x, `mstr_emp` y WHERE x.`subtypenm` LIKE '%$subtypesrch%' AND x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
  // }
  // else // For Normal
  // {
  //   $result = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_grouping_subtype` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
  // }

  // $total_results = mysqli_num_rows($result);
  // if($total_results == 0) // Set For Record Not Found
  // {
  //   $Error_message="NO RECORDS FOUND";
  // }

  // $i=$start;
  // while($fetch=mysqli_fetch_object($result))
  // {
  $result = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_grouping_subtype` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
  $i=1;
  while($fetch=mysqli_fetch_object($result))
  {
?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->subtypenm; ?></td>
                        <td>
                          <?php
                            $undgr = $fetch->undergrp;
                            $typnmid = $fetch->grptypnm;

                            if ($undgr == "Head") {
                              $hdqr = mysqli_query($con, "SELECT * FROM `fin_grouping_head` WHERE `id`='$typnmid'");
                              $fchhd = mysqli_fetch_object($hdqr);

                              echo $fchhd->headnm." ($undgr)";
                            }

                            else if ($undgr == "Group") {
                              $grpqr = mysqli_query($con, "SELECT x.*, y.headnm FROM `fin_grouping_group` x, `fin_grouping_head` y WHERE x.`headid`=y.`id` AND x.`id`='$typnmid'");
                              $fchgrp = mysqli_fetch_object($grpqr);

                              echo $fchgrp->groupnm." ($undgr)<br/>&#10149; ".$fchgrp->headnm." (Head)";
                            }

                            else if ($undgr == "Sub Group") {
                              $sbgrqr = mysqli_query($con, "SELECT x.*, y.groupnm, z.headnm FROM `fin_grouping_subgroup` x, `fin_grouping_group` y, `fin_grouping_head` z WHERE x.`groupid`=y.`id` AND x.`headid`=z.`id` AND x.`id`='$typnmid'");
                              $fchsbgrp = mysqli_fetch_object($sbgrqr);

                              echo $fchsbgrp->subgrpnm." ($undgr)<br/>&#10149; ".$fchsbgrp->groupnm." (Group)<br/>&nbsp; &#10149; ".$fchsbgrp->headnm." (Head)";
                            }

                            else if ($undgr == "Type") {
                              $typqr = mysqli_query($con, "SELECT x.*, y.subgrpnm, z.groupnm, a.headnm FROM `fin_grouping_type` x, `fin_grouping_subgroup` y, `fin_grouping_group` z, `fin_grouping_head` a WHERE x.`subgrpid`=y.`id` AND x.`groupid`=z.`id` AND x.`headid`=a.`id` AND x.`id`='$typnmid'");
                              $fchtyp = mysqli_fetch_object($typqr);

                              echo $fchtyp->typenm." ($undgr)<br/>&#10149; ".$fchtyp->subgrpnm." (Sub Group)<br/>&nbsp; &#10149; ".$fchtyp->groupnm." (Group)<br/>&nbsp;&nbsp;&nbsp; &#10149; ".$fchtyp->headnm." (Head)";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            $tblnm = $fetch->lnkwith;
                            $mstr_tbl_id = $fetch->mstr_tbl_id;
                            if ($tblnm != '') {
                              if ($tblnm != 'Indivisual') {
                                $prpsqr = mysqli_query($con, "SELECT * FROM `all_master_tables` WHERE `id`='$mstr_tbl_id'");
                                //$prpsqr = mysqli_query($con, "SELECT * FROM `all_master_tables` WHERE `master_tbl_name`='$tblnm'");
                                $fthprps = mysqli_fetch_object($prpsqr);
                                echo $fthprps->purpose_for;
                              }
                              else {
                                echo $tblnm;
                              }
                            }
                          ?>
                        </td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->created_on; ?></td>
                        <td>
                          <!-- <a href="addsubtype.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                        </td>
		                  </tr>
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  // if(isset($Error_message))
  // {
  //   echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
  // }
?>
                    </tbody>
                  </table>
<?php 
//Displaying Pagination. 
  // if(!isset($_GET['subtypesrch']))
  // {
  //   echo $pagination;
  // } 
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
