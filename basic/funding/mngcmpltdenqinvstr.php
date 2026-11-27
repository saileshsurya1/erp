<?php require_once('../auth.php'); ?>


<?php require_once('../config.php'); ?>









<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Completed Enquiry: Suryam Group</title>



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

        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css"

         rel = "stylesheet">

      <script src = "https://code.jquery.com/jquery-1.10.2.js"></script>

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>

        <script src="../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="../images/favicon.png" />

        

<!-- Calendar -->

<script type="text/javascript" src="calendar/datepicker.js"></script>

<link rel="stylesheet" type="text/css" href="calendar/datepicker.css"/>

<!-- //Calendar -->

        

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

</head>

<body>

	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	<div class="row">


                    <div class="col-lg-12">

                        <h4 class="page-header">Manage Completed Enquiry</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                    <div class="row">
                    	<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                    	<div class="col-lg-12">

            		<div class="panel panel-default">

            			<div class="panel-heading">

                                <span><button onClick='javascript:location.href="invstrdtls.php"' class="btn btn-success btn-xs" style="font-weight: bold;visibility: hidden;">ADD INVESTOR DETAILS</button>

								</span>

								

								<span style="float:right;">

								<form name='search' method='get'>

									<input type='text' name='inv_nm' placeholder='Search Investor Category' autocomplete='off' style="width:160px;" required>

									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form>

								</span>

							<?php if(isset($_GET['inv_nm']))	{ // Show Only if Search Action Performed ?>

								<span style="float:right; padding-right:10px;">

								<button onClick='javascript:location.href="mngcmpltdenqinvstr.php"' class="btn btn-primary btn-xs">Refresh</button>

								</span>

							<?php } ?>

							</div>

							<!-- panel heading ends-->

							<div class="panel-body">

								 <div class="table-responsive">

								 	<table class="table table-striped">

								 		<thead> 

										<tr> 

												<th>#</th>

												<th>Institution Name</th>

												<th>Contact Person</th>

											

												<th>Contact Number</th>
												<th>Follow Up Date</th>
												<th>Status</th> 
												<th>Operations</th> 

											</tr>  
										</thead> 

										 <tbody>

										 	

<?php 

// pagination

$query = mysqli_query($con , "SELECT COUNT(*) as num FROM `fund_investor_details` x,`fund_investor_category` y,`mstr_status` z  WHERE x.`invstr_ctg_id`=y.`id` AND x.`enqry_status`=z.`id` AND x.`status`='1' AND x.`enqry_status` IN (4,5)");

$pages = mysqli_fetch_array($query);

$pages = $pages['num'];





$limit = 20;



 if (isset($_GET['page']))

  {

  	$page = $_GET['page'];

  } else {

  	$page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

	

	$first_number = $prev+1;                    // Mid Portion 

	$showing_limit = $first_number+2;           // Pagination

	

    $next = $showing_limit + 1;            		// Next page is page + 1

	

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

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

    if(isset($_GET['inv_nm'])) // For Search

                 {

	        

				$inv_nm = mysqli_real_escape_string($con,$_GET['inv_nm']); // Prevent SQL-Injection



			   	$result = mysqli_query($con,"SELECT x.*,y.`invstr_ctg`,z.`sname` FROM `fund_investor_details` x,`fund_investor_category` y,`mstr_status` z WHERE invstr_ctg LIKE '%$inv_nm%' AND x.`invstr_ctg_id`=y.`id` AND x.`enqry_status`=z.`id` AND x.`status`='1' AND x.`enqry_status` IN (4,5)");

		

                 }

				 else // For Normal

				  {





        		$result = mysqli_query($con,"SELECT x.*,y.`invstr_ctg`,z.`sname` FROM `fund_investor_details` x,`fund_investor_category` y,`mstr_status` z  WHERE x.`invstr_ctg_id`=y.`id` AND x.`enqry_status`=z.`id` AND x.`status`='1' AND x.`enqry_status` IN (4,5) ORDER BY x.`id` DESC limit $start,$limit ");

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

												<td><?php echo $fetch->instin_nme;  ?></td>
												<td>
										       	<?php 
                                            $cntctqry=mysqli_query($con, "SELECT * FROM fund_investor_cntct_dtls WHERE unique_id =".$fetch->unique_id);



										while($cntctft=mysqli_fetch_object($cntctqry)) { 	 
											echo "<li>".$cntctft->cntct_prsn."</li>";
 
									
									            } ?>
								              </td>
								               <td>
										       	<?php 
                                            $cntctqr=mysqli_query($con, "SELECT * FROM fund_investor_cntct_dtls WHERE unique_id =".$fetch->unique_id);



										while($cntctf=mysqli_fetch_object($cntctqr)) { 	 
											echo "<li style='padding-right:10px;'>".$cntctf->cntct_nmbr."</li>";
 
									
									            } ?>
								              </td>	
		                                        <td><?php echo $fetch->follw_up_dt;  ?></td>
		                                        <td><?php echo $fetch->sname;  ?></td>

												

												<td nowrap="">

													<a href="viewinvstrdtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>

													<!-- <a href="invstrdtls.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->

													
													<button id="follow_up<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Follow Up</strong></button><br><br>
													<?php

                                                     $s_stg = $fetch->inv_stg;

                                                     if($s_stg == 'DATA BASE'){

                                                      ?>

													<a href="conv_to_propsl.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" ><b>Convert To Proposal</b></a>

												<?php } ?>
												</td>

										</tr>
										<script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

	$("#showdetail<?php echo $fetch->id; ?>").hide();

	

    $("#follow_up<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").show();

    });

    $("#cmessage<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").hide();

    });

});

</script>

                                          <tr> 

										    <td colspan='12'>

												<table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">

												

												

												

												<tr> 

												<th>#</th> 
												<th>Creation Date</th>

												<th>Message</th> 
												<th>Asked Docs</th>

												<th>Follow Up Date</th>
												<th>Reason</th>

				

										

												<th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry_chat = mysqli_query($con, "SELECT * FROM `fund_investor_details_follwup` WHERE `status` = '1' AND `enquiry_id` =". $fetch->id." ORDER BY `id` DESC");

		 					

$p = 1;

	while($fch_chat = mysqli_fetch_object($qry_chat))

		{

?>	 

												 <tr> 

												<td><?php echo $p; ?></td> 
												<td ><?php echo $fch_chat->created_on; ?></td>

												<td ><?php echo $fch_chat->follow_msg; ?></td>
												<td ><?php echo $fch_chat->docs_askd; ?></td>

												<td><?php echo $fch_chat->new_follow_date; ?></td>
												<td><?php echo $fch_chat->reason; ?></td>

												<td>&nbsp;</td>											

												</tr> 

												

 <?php $p++; }	?> 

												</table> 

											</td>			

										</tr> 


<script>



$("#new_follow_date<?php echo $i; ?>").datepicker({



dateFormat:"yy-mm-dd",

});



</script>  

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

 if(!isset($_GET['inv_nm']))

    {

   echo $pagination;

    } 

?>









										 





								 </div>

								<!-- /.table-responsive -->

								

							</div>

							<!-- panel body ends-->



 



                     </div>



                </div>







                    </div>

            </div>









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