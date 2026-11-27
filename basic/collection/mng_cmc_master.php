<?php require_once('../auth.php'); ?>

<?php //require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>

<?php require_once('../config.php'); ?>



<?php

if(isset($_GET['id'])) // Delete query

{

$id = $_GET['id'];

$del="UPDATE `coll_cmc_master` SET `status`='0' WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);

if($delsql) { $delmsg="CMC  Location Flow Name Deleted Successfully."; }

}

?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage CMC Location Flow: Suryam Group</title>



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

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Manage CMC Location Flow</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		

					<div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <span><button onClick='javascript:location.href="add_cmc_flow_master.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD CMC Location FLOW</button>

								</span>

								

								<span style="float:right;">

								<form name='search' method='get'>

									<input type='text' name='pname' placeholder='Search Project' autocomplete='off' style="width:95px;color:#0f3566;" required>

									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form>

								</span>

							<?php if(isset($_GET['pname']))	{ // Show Only if Search Action Performed ?>

								<span style="float:right; padding-right:10px;">

								<button onClick='javascript:location.href="mngcmcmaster.php"' class="btn btn-primary btn-xs">Refresh</button>

								</span>

							<?php } ?>

								

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead> 

											<tr> 

												<th>Slno</th>

												<th>Project Name</th>

												<th>Sub-Project Name</th>

												<th>Project Manager</th>

												<th>CMC Flow Location</th>

												<th>Total Target Days</th>

												<th>Created On</th>

												<th>Operations</th> 

											</tr> 

										</thead> 

                                        <tbody>





<?php

// Pagination

    

    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `coll_cmc_master` where `status`='1'");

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

				if(isset($_GET['pname'])) // For Search

					{

	        	$pname = mysqli_real_escape_string($con,$_GET['pname']); // Prevent SQL-Injection

			   	$result = mysqli_query($con,"SELECT x.*,y.pname FROM coll_cmc_master x,prj_project y WHERE y.pname LIKE '%$pname%'  AND x.status='1' AND x.pid=y.id ORDER BY x.id DESC"); 

			   	

					}

				else // For Normal

					{

				$result = mysqli_query($con,"SELECT * FROM coll_cmc_master WHERE status ='1' ORDER BY id DESC limit $start,$limit"); 

					}

					

		$total_results = mysqli_num_rows($result);

		if($total_results == 0) // Set For Record Not Found 

		{

			$Error_message="NO RECORDS FOUND.";

		}

	 

$i=1; 

    while($fetch=mysqli_fetch_object($result))

	    {

?>

	                                    <tr>  

												<td><?php echo $i; ?></td> 

												<td><?php $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->pid'");

												$fetch_project = mysqli_fetch_object($sql_pr);

												echo $fetch_project->pname;

												

												?></td>

												<td><?php

												$sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->spid'");

												$fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

												echo $fetch_sub_project->spname;



												?></td>

												

												<td><?php 

												$mngr = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->cmcmngrid'");

												$fetch_mngr = mysqli_fetch_object($mngr);

												echo $fetch_mngr->fullname;

												 ?></td>

												<td>

												<?php		

												$qry_cmcflowloc = mysqli_query($con, "SELECT COUNT(trgt_days) AS cnum,SUM(trgt_days) AS trgt_sum FROM `coll_cmcflowloc` WHERE `cmcflow_match_id` = ". $fetch->cmcflow_match_id);

												$fetch_cmcflowloc = mysqli_fetch_object($qry_cmcflowloc);

												echo $fetch_cmcflowloc->cnum;

											

												?>

												</td>

												<td><?php echo $fetch_cmcflowloc->trgt_sum;?></td>

												<td><?php echo $fetch->created_on; ?></td>

												<td nowrap="">

												   <!--  <a href="mngjccflow.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->

												    <a href="add_cmc_flow_master.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

												    <button id="viewflow<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>View</strong></button>

												</td>

										</tr> 





										<script>



// This Script is Dynamic Hide/Show for "Message Box" Table.



$(document).ready(function(){



	$("#showflow<?php echo $fetch->id; ?>").hide();



	



    $("#viewflow<?php echo $fetch->id; ?>").click(function(){



        $("#showflow<?php echo $fetch->id; ?>").show();



    });



    $("#clsefl<?php echo $fetch->id; ?>").click(function(){



        $("#showflow<?php echo $fetch->id; ?>").hide();



    });



});



</script>



 <tr> 



										    <td colspan='12'>



												<table class="table table-striped" id="showflow<?php echo $fetch->id; ?>" border='2' bordercolor="#1BA0A0 ">



												



												



												



												<tr> 



												<th>Sl. No.</th> 

												<th>CMC Flow Location</th>



												<th>Target Days</th> 



											<!--<th>Actual Days</th>

												

												<th>Deviation</th> -->

												<th>Responsible Person</th>

												<th>Remarks</th>

											



				



										



												<th><button id="clsefl<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>



												</th>



												</tr>



<?php		

//echo "SELECT x.*,y.`id`,z.`fullname` FROM `coll_cmcflowloc` x,`coll_cmc_master` y,`mstr_emp` z WHERE x.`cmcflow_match_id`=y.`cmcflow_match_id` AND x.`rspnsble_prsn_id`=z.`id` AND y.`id` =". $fetch->id;

$qry_chat = mysqli_query($con, "SELECT x.*,y.`id`,z.`fullname` FROM `coll_cmcflowloc` x,`coll_cmc_master` y,`mstr_emp` z WHERE x.`cmcflow_match_id`=y.`cmcflow_match_id` AND x.`rspnsble_prsn_id`=z.`id` AND y.`id` =". $fetch->id);



		 					



$p = 1;



	while($fch_chat = mysqli_fetch_object($qry_chat))



		{



?>	 



												  <tr> 



												<td><?php echo $p; ?></td> 

												<td ><?php echo $fch_chat->cmcflowloc; ?></td>



												<td><?php echo $fch_chat->trgt_days; ?></td>

												

												<!-- <td><?php echo $fch_chat->actl_days; ?></td>

												

												<td><?php echo $fch_chat->deviation; ?></td> -->

												<td><?php echo $fch_chat->fullname; ?></td>

												<td><?php echo $fch_chat->remrks_gvn; ?></td>

											



												



												<td>&nbsp;</td>												



												</tr>  



												



 <?php $p++; }	?> 



												</table> 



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

