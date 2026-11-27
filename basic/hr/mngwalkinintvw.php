<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Walk In Interview : Suryam Group</title>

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
        <!--<script src="../js/bootstrap.min.js"></script>-->
        
        <link rel="shortcut icon" href="../images/favicon.png" />
		<!--Clock-->
		<script src="../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->
		<!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">
    $(function () {
        $("#select1").change(function () {
            if ($(this).val() !== "") {
                $("#mngwalkinintrvw").show();
            } else {
                $("#mngwalkinintrvw").hide();
            }
        });
    });
</script>


<script>
$(function () {
        $("#select1").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
</script>

<script>

      $(function () {

        $('#datepicker1').datetimepicker({

          format:'YYYY-MM-DD',

        });

      });

</script>
<script>

      $(function () {

        $('#datepicker2').datetimepicker({

          format:'YYYY-MM-DD',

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
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Walk In Interview</h4>
						<span style="float:right;padding-bottom:4px;">

				<button onClick='javascript:location.href="mngintrvw.php"' class="btn btn-warning btn-xs" style="font-weight:bold;">Back</button>
						</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="height:70px;">
                               <div class="col-lg-12">

						<div class="col-lg-3">

						<button onClick='javascript:location.href="addwalkinintvw.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD WALKIN INTERVIEW</button>

						</div>		

						

					<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">

						<div class="col-lg-12">

						<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">

							<form name='search' method='get'>

							

									<select name='colname' class="form-control" id="select1">

										<option value="">--Select--</option>
										
										<option value="jd_no">JD No.</option>

										<option value="job_title">Job Title</option>

										<option value="cndt_nme">Name</option>

										<option value="phone_no">Contact</option>

										<option value="intvw_stats">Status</option>

									</select>

						</div>		

						<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" id="mngwalkinintrvw" style="display:none;">

						<input type='text' name='fname' id="fname" class="form-control" placeholder='Search' autocomplete='off'>
						
						</div>

									

									

								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">

								<div class='input-group date' id='datepicker1'>																	

												<input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date">

												<span class="input-group-addon">

												  <span class="glyphicon glyphicon-calendar"></span>

												</span>

								</div>

								</div>

								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">

								<div class='input-group date' id='datepicker2'>																	

												<input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >

												<span class="input-group-addon">

												  <span class="glyphicon glyphicon-calendar"></span>

												</span>

								</div>

								</div>

								

								<div>

									<input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>

								</div>

								

						</form>

						<?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))	{ ?>

								<span>
								<button onClick='javascript:location.href="mngwalkinintvw.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
						<?php } ?>

						</div>

					</div>

				</div>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                                            <tr> 
											    <th>#</th>
												<th>Creation Date</th>
												<th>Name</th>
												<th>JD No.</th>
												<th>Job Title</th>
												<th>Experience</th>
												<th>Location</th>
												<th>Contact</th>	
												<th>Email</th>	
												<th>Status</th>	
												<th>Operations</th> 
											</tr> 
                                        </thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` FROM `hr_walk_in_interview` x WHERE x.`status`='1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 30;                                 // How many items to show per page
    
    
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
                 if(isset($_GET['submitdt'])) // For Search

                {

	        

			        if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection

					if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection

					if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; } 

					if(isset($_GET['todate'])) { $todate   = $_GET['todate']; } 

			    

				$whr="";

			  		if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "")

					{

						$whr .= "AND `$select` LIKE '%$field_name%' "; 

					}						

                    /*if(isset($field_name) && $field_name!=="")

					{

						$whr .= "AND `apprv_status` LIKE '%$apprv_status%' "; 

					}*/

					if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== "")

					{

						$whr .= "AND x.`walkin_dte` BETWEEN '".$frmdate."' AND '".$todate."' "; 

					}

						

				$result = mysqli_query($con,"SELECT x.* FROM `hr_walk_in_interview` x WHERE x.`status`='1'". $whr ." ");		

				

				}
                else // For Normal
                    {
                $result = mysqli_query($con,"SELECT x.* FROM `hr_walk_in_interview` x WHERE x.`status`='1' ORDER BY x.`id` DESC limit $start,$limit"); 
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
                                                <td><?php echo $fetch->walkin_dte; ?></td>
                                                <td><?php echo $fetch->cndt_nme; ?></td>
												<td><?php echo $fetch->jd_no; ?></td>
												<td><?php echo $fetch->job_title; ?></td>
												<td><?php echo $fetch->experience; ?></td>
												<td><?php echo $fetch->location; ?></td>
                                                <td><?php echo $fetch->phone_no; ?></td>
                                                <td><?php echo $fetch->email; ?></td>
                                                <td><?php echo $fetch->intvw_stats; ?></td>
                                                <td>
                                                    <a href="viewwalkinintvw.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a> 

                                                    <a href="addwalkinintvw.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                   
                                                </td> 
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
 if(!isset($_GET['pname']))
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
