<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['sbmtenqry'])){

	$accept_offer = "Pending";

	$accept_offer = $_POST['accpt_offer'];

	$offr_accpt_date = $_POST['offr_accpt_date'];

	$created_on = date('Y-m-d H:i:s');

	$ftchid = $_POST['ftchid'];

	$query = "INSERT INTO hr_offer_letter_acceptance (row_id, accept_offer, accept_date, created_on, status) VALUES ('$ftchid', '$accept_offer', '$offr_accpt_date', '$created_on', '1')";

	//echo "INSERT INTO hr_offer_letter_acceptance (row_id, accept_offer, accept_date, created_on, status) VALUES ('$ftchid', '$accept_offer', '$offr_accpt_date', '$created_on', '1')";

	$sql = mysqli_query($con, $query);

	if($sql){
		$msg = "Data Updated Successfully."; 
		$qryupd3 = "UPDATE `hr_onboarding_raise_offerltr` SET `acceptance_status` = '$accept_offer' WHERE `row_id` = $ftchid";
		$updqry3 = mysqli_query($con,$qryupd3);	
	}
}?>

<!DOCTYPE html>

<html lang="en">

<head>	

	<meta charset="utf-8">        

	<meta http-equiv="X-UA-Compatible" content="IE=edge">        

	<meta name="viewport" content="width=device-width, initial-scale=1"> <title>Offer Letter : Suryam Group</title>        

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

	<!--[if lt IE 9]>        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>        

	<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>        

	<![endif]-->				 

	<!-- jQuery -->        

	<script src="../js/jquery.min.js"></script>        

	<!-- Bootstrap Core JavaScript -->        

	<script src="../js/bootstrap.min.js"></script>				

	<!-- DATETIMEPICKER CDNs -->		

	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>		

	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>		

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">		

	<!-- DATETIMEPICKER CDNs -->				

	<link rel="shortcut icon" href="../images/favicon.png" />

	<!--Clock-->

	<script src="../js/clock.js" type="text/javascript"></script>

	<!--//Clock-->

<script>

	$(document).ready(function() {   startclock ();})

</script>

<script>

  if ( window.history.replaceState ) {

        window.history.replaceState( null, null, window.location.href );

    }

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



<script type="text/javascript">

    $(function () {

        $("#cltrackselect").change(function () {

            if ($(this).val() !== "") {

                $("#cltrckfname").show();

            } else {

                $("#cltrckfname").hide();

            }

        });

    });

</script>

<script type="text/javascript">
    $(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
</script>

<style>

.form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {

	background-color:#d2d2d2;

}

</style>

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

					<h4 class="page-header">Onboarding Final Selection</h4>  

				</div>                 

					<!-- /.col-lg-12 -->  

					<?php if(isset($msg)) { echo $msg; } ?>	

			</div>            

		<div class ="row">            	

					<div class="col-lg-12">            

						<div class="panel panel-default">            	

							<div class="panel-heading" style="height: 70px;">                    

								<div class="col-lg-12">

								<div class="col-lg-3">						

								<!--<button onClick='javascript:location.href="manpreq.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD MANPOWER REQUISITION</button>-->	

								</div>							

								<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">						

									<div class="col-lg-12">				

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">						

										<form name='search' method='get'>							

										<select name='colname' class="form-control" id="cltrackselect">			

										<option value="">--Select--</option>										

										<option value="per_name">Name</option>										

										<option value="apply_pos">Post</option>										

										<option value="dept_name">Department</option>										

										<option value="acceptance_status">Acceptance Status</option>

										</select>						

										</div>								

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5" id="cltrckfname" style="display:none;">									

										<input type='text' name='fname' id="fname" class="form-control" placeholder='Search' autocomplete='off'>

										</div>																										

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">								

										<div class='input-group date' id='datepicker1'>	

										<input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date">	

										<span class="input-group-addon">												  

										<span class="glyphicon glyphicon-calendar"></span>												

										</span>								

										</div>								

										</div>				

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">								

										<div class='input-group date' id='datepicker2' >						

										<input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >	

										<span class="input-group-addon">												  

										<span class="glyphicon glyphicon-calendar"></span>												

										</span>								

										</div>								

										</div>					

										<div >		

										<input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>			

										</div>			

										</form>						

										<?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))	{ ?>

										<span>							

										<button onClick='javascript:location.href="offer_letter_listing.php"' class="btn btn-primary btn-xs">Refresh</button>	

										</span>

										<?php } ?>					

									</div>			

								</div>				

								</div>		

							</div>			

							<!-- panel heading ends--><div class="panel-body">	

							<div class="table-responsive">
								<table class="table table-striped">								 		
									<thead> 											
										<tr> 
											<th>#</th>
											<th>Date</th>
											<th>Letter No</th>
											<th>Name</th>
											<th>Post</th>
											<th>Department</th>
											<th>Acceptance Status</th>		
											<th>Action</th>	
										</tr>
									</thead> 										 

									<tbody>										 	
										<?php // pagination
										$query = mysqli_query($con, "SELECT COUNT(*) AS num FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_offerltr y, hr_department d WHERE x.`status`='1' AND x.dept = d.id AND y.row_id = x.id");
										$pages = mysqli_fetch_array($query);
										$pages = $pages['num'];

										$limit = 30;

										if (isset($_GET['page'])){
  											$page = $_GET['page'];
  										}
  										else {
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

	if(isset($_GET['submitdt'])) // For Search 

				  {	 

				  if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection					

                  if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection					

                  if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; } 					

                  if(isset($_GET['todate'])) { $todate   = $_GET['todate']; } 	

                  $whr="";			  		

                  if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}

                  if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){$whr .= "AND `created_on` BETWEEN '".$frmdate."' AND '".$todate."' "; 

                  }

                  $result = mysqli_query($con,"SELECT x.id, x.per_name, x.dept, d.dept_name, x.apply_pos, y.fst_qrtr_inc, y.organisation_id, y.status, y.created_on, y.offr_ref_id_auto, y.financial_year, y.acceptance_status FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_offerltr y, hr_department d WHERE x.`status`='1' AND x.dept = d.id AND y.row_id = x.id ". $whr ." ");	

				  //echo "SELECT x.id, x.per_name, x.dept, x.apply_pos, y.* FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_offerltr y WHERE x.`status`='1' AND y.row_id = x.id ". $whr ." ";

				  }

				  else // For Normal				  

                  {	

				  $result = mysqli_query($con,"SELECT x.id, x.per_name, x.dept, d.dept_name, x.apply_pos, y.fst_qrtr_inc, y.organisation_id, y.status, y.created_on, y.offr_ref_id_auto, y.financial_year, y.acceptance_status FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_offerltr y, hr_department d WHERE x.`status`='1' AND x.dept = d.id AND y.row_id = x.id ORDER BY y.id DESC  limit $start,$limit");

				  } 

                  $total_results = mysqli_num_rows($result);							

                  if($total_results == 0) // Set For Record Not Found 						

                  {	$Error_message="NO RECORDS FOUND.";	}			

                  $i=$start;				    

                  while($fetch=mysqli_fetch_object($result)) {?>

                  	<tr> 																						
						<td><?php echo $i; ?></td> 
						<td><?php echo $fetch->created_on; ?></td>
						<td><?php echo $fetch->offr_ref_id_auto; ?></td> 
						<td><?php echo $fetch->per_name; ?></td>
						<td><?php echo $fetch->apply_pos; ?></td>
						<td><?php echo $fetch->dept_name; ?></td>
						<td><?php echo $fetch->acceptance_status; ?></td>
						<td>
							<?php if(($fetch->acceptance_status !== 'Rejected') && ($fetch->acceptance_status !== 'Accepted')){ ?>

						  	<div style="padding-bottom:2px"><button id="req_raise<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>Acceptance</strong></button></div>

						  <?php }?>

						  <div style="padding-top:2px;"><a href="offer_letter_download.php?did=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Download</b></a></div>
		                </td>
					</tr>

				  

			 

<script>



$(document).ready(function(){



	$("#showdetail<?php echo $fetch->id; ?>").hide();



	



    $("#offerltr_raise<?php echo $fetch->id; ?>").click(function(){



        $("#showdetail<?php echo $fetch->id; ?>").show();



    });



    $("#cmessage<?php echo $fetch->id; ?>").click(function(){



        $("#showdetail<?php echo $fetch->id; ?>").hide();



    });



});



</script>

<script>



$(document).ready(function(){



	$("#showdetail2<?php echo $fetch->id; ?>").hide();



	



    $("#req_raise<?php echo $fetch->id; ?>").click(function(){



        $("#showdetail2<?php echo $fetch->id; ?>").show();



    });



    $("#cmessage2<?php echo $fetch->id; ?>").click(function(){



        $("#showdetail2<?php echo $fetch->id; ?>").hide();



    });



});



</script>

<script>

   $(document).ready(function(){

      //$(function () {

        $('#datepicker3<?php echo $fetch->id; ?>').datetimepicker({

          format:'YYYY-MM-DD',

		  widgetPositioning: { horizontal: 'left', vertical: 'bottom'}

		});

      });

</script>



<tr> 



								<td colspan='12'>



									<table class="table table-striped" id="showdetail2<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">



									<tr>



									<td colspan='5'>



									<form name="offerltr_raise" method="post">

									

									    <input type="hidden" name="offerltr_raise_id" value="<?php echo $fetch->id; ?>"> 



										<div class="col-lg-12">



                                            <div class="col-lg-4">

												<div class="form-group">

												<label for="accept_offer">Accept Offer</label>	

												<select name="accpt_offer" id="accpt_offer" class="form-control" required>

											    <option value="">--Select--</option>

												<option value="Accepted">Accept</option>

												<option value="Rejected">Reject</option>

												</select>

											    </div>

											</div>

											

											<div class="col-lg-4">

											<label for="accept_date">Date</label>	

												<div class='input-group date' id='datepicker3<?php echo $fetch->id; ?>' >						

												<input type="text" name="offr_accpt_date" id="offr_accpt_date" placeholder="Accept Date" class="form-control" autocomplete="off"  placeholder="To Date" >	

												<span class="input-group-addon">												  

												<span class="glyphicon glyphicon-calendar"></span>												

												</span>								

												</div>	

											</div>

											

											<div class="col-lg-4">

											<input type="hidden" id="ftchid" name="ftchid" value="<?php echo $fetch->id?>">

											</div>

											



										</div>

										

										<input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">

										



									</form>



									</td>



									</tr>



												<tr> 



												<th>#</th> 

												

												<th>Creation Date</th>



												<th>Offer Acceptance</th>



												<th>Acceptance Date</th>		

												

												<th>

												

												<button id="cmessage2<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												

												</th>



												</tr>



<?php		



$qry_fetch = mysqli_query($con, "SELECT y.* FROM hr_offer_letter_acceptance y WHERE y.status = '1' AND y.row_id =". $fetch->id." ORDER BY `id` DESC");



		 					



$p = 1;



	while($fch_req_qry = mysqli_fetch_object($qry_fetch))



		{



?>	 

												<tr> 



												<td><?php echo $p; ?></td> 

												

												<td><?php echo $fch_req_qry->created_on; ?></td>



												<td><?php echo $fch_req_qry->accept_offer; ?></td>

												

												<td><?php echo $fch_req_qry->accept_date; ?></td>



												<td>&nbsp;</td>												



												</tr> 



												



		<?php $p++; }	?> 



									</table> 



								</td>			



 </tr>

			<?php $i++; 

				  } ?>

				  

				 <?php //Error Message For Record Not Found.  

				if(isset($Error_message))    

				{  

			echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";    

			}?>  

				</tbody>			

			   </table>

			   <?php //Displaying Pagination. 

			 if(!isset($_GET['fname']) && !isset($_GET['frmdate']))    

			 {   

		 echo $pagination;    

		 }?>

		 </tbody>								 										 	

			 

		</table>

		</div><!-- /.table-responsive -->

		</div><!-- panel body ends-->

		</div> 

		</div>            

		</div><!-- /row ends here -->        

		</div>        <!-- /#page-wrapper -->

		<?php require_once('../footer.php'); ?>   

		</div><!-- /#wrapper --> <!-- Metis Menu Plugin JavaScript -->        

		<script src="../js/metisMenu.min.js"></script>        <!-- Custom Theme JavaScript -->        

		<script src="../js/startmin.js"></script>

		</body>

		</html>