<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php

$created_on = date('Y-m-d H:i:s');

/*if(isset($_GET['aid'])) 

{

  $aid = $_GET['aid'];

  

   $updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Approved' WHERE `id`=".$aid;

   $updsqlapprv = mysqli_query($con , $updtapprv);

 

  if($updsqlapprv) {

   $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Approved', `creation_date`='$created_on' WHERE `row_id`=".$aid;

   $updsqlapprv = mysqli_query($con , $updtapprv);	  

   $msg="Approval Data Updated Successfully.";

  }

}

if(isset($_GET['hid'])) 

{

  $hid = $_GET['hid'];

   $updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Hold' WHERE `id`=".$hid;

   $updsqlapprv = mysqli_query($con , $updtapprv);

 

  if($updsqlapprv) {

   $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Hold', `creation_date`='$created_on' WHERE `row_id`=".$hid;

   $updsqlapprv = mysqli_query($con , $updtapprv);	  

   $msg="Hold Data Updated Successfully.";

  }

}

if(isset($_GET['rid'])) 

{

  $rid = $_GET['rid'];

   $updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Rejected' WHERE `id`=".$rid;

   $updsqlapprv = mysqli_query($con , $updtapprv);

 

  if($updsqlapprv) {

   $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Rejected', `creation_date`='$created_on' WHERE `row_id`=".$rid;

   $updsqlapprv = mysqli_query($con , $updtapprv);	  

   $msg="Reject Data Updated Successfully.";

  }

}*/



?>

<!DOCTYPE html>

<html lang="en">

<head>	

	<meta charset="utf-8">        

	<meta http-equiv="X-UA-Compatible" content="IE=edge">        

	<meta name="viewport" content="width=device-width, initial-scale=1"> <title>Onboarding Process : Suryam Group</title>        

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

$(function () {$('#datepicker1').datetimepicker({format:'YYYY-MM-DD',});});</script>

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

					<h4 class="page-header">Manage Onboarding Approval Process</h4>  

				</div>                 

			<?php if(isset($msg)) { echo $msg; } ?>           

			</div>            

				<div class ="row">            	

					<div class="col-lg-12">            

						<div class="panel panel-default">            	

							<div class="panel-heading" style="height: 70px;">                    

								<div class="col-lg-12">						<div class="col-lg-3">						

								<!--<button onClick='javascript:location.href="manpreq.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD MANPOWER REQUISITION</button>-->	

								</div>							

								<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">						

									<div class="col-lg-12">				

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">						

										<form name='search' method='get'>							

										<select name='colname' class="form-control" id="cltrackselect">			

										<option value="">--Select--</option>										

										<option value="apply_pos">Job Title</option>										

										<option value="per_name">Name</option>										

										<option value="jd_no">JD No.</option>										

										<option value="lname">Location</option>

										<option value="apprv_status">Approve Status</option>										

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

										<button onClick='javascript:location.href="onboarding_process_approve.php"' class="btn btn-primary btn-xs">Refresh</button>	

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

												

												<th>Req Date</th>

												

												<th>Name</th>

												

												<th>JD No.</th>

												

												<th>Job Title</th>

												

												<th>Experience</th>

												

												<th>Location</th>



												<th>Contact</th>



												<th>Email</th>		



												<th>1st Stage Approval</th>

												

												<th>2nd Stage Approval</th>

												

												<th>Operation</th>	



											</tr>

								

										</thead> 										 

											<tbody>										 	

											<?php // pagination
											$query = mysqli_query($con , "SELECT COUNT(*) as num FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND x.`apprv_status`='Pending'");
											$pages = mysqli_fetch_array($query);
											$pages = $pages['num'];		
											$limit = 30;

 											if(isset($_GET['page'])){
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

        if ($page > 1){
			$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
			$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
		}
        else{
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
		}
		if ($page > $last_number){
			for($i = $last_number; $i <= $last_number+2; $i++){
          		$pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
	    	}
     	}
		else{
		    for($i = $first_number; $i <= $showing_limit; $i++){
                $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			}
		}

        // Next button
        if ($page < $last_number){
            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
		    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
		}
        else{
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

        if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "" && $select == 'apprv_status'){$whr .= "AND x.`$select` LIKE '%$field_name%' ";}
        else if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}
		if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
			$whr .= "AND y.`creation_date` BETWEEN '".$frmdate."' AND '".$todate."' ";
        }

	  	if($_SESSION['ERP_SESS_ID'] == '24'){
      		$result = mysqli_query($con,"SELECT x.*, y.creation_date, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Pending' ". $whr ." ");
	  	}
	  	else if($_SESSION['ERP_SESS_ID'] == '1'){
      		$result = mysqli_query($con,"SELECT x.*, y.creation_date, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Approved' AND y.`apprv_status2`='Pending' ". $whr ." "); 
	  	}

		//echo "SELECT x.*, y.creation_date FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y WHERE x.`status`='1' AND y.row_id = x.id AND x.`req_raise`='Completed' AND x.`apprv_status`='Pending' ". $whr ." ";
		}

		else // For Normal				  
        {	
			//$result = mysqli_query($con,"SELECT * FROM `hr_onboarding_cvshortlisting_walkin_merge` OREDR BY `id` DESC limit $start,$limit");

			if($_SESSION['ERP_SESS_ID'] == '24'){
				$result = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Pending' ORDER BY id DESC limit $start,$limit");
			}
			else if($_SESSION['ERP_SESS_ID'] == '1'){
				$result = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Approved' AND y.`apprv_status2`='Pending' ORDER BY id DESC limit $start,$limit");  
			}
			//echo "SELECT * FROM `hr_onboarding_cvshortlisting_walkin_merge` WHERE `status`='1' ORDER BY id DESC  limit  $start,$limit";
        } 

        $total_results = mysqli_num_rows($result);							

        if($total_results == 0) // Set For Record Not Found 						
        {
        	$Error_message = "NO RECORDS FOUND.";	}			
            $i = $start;				    

            while($fetch=mysqli_fetch_object($result))
            {?>
                <tr> 																						
					<td><?php echo $i; ?></td> 
					<td><?php echo $fetch->creation_date; ?></td>
					<td><?php echo $fetch->per_name; ?></td> 
					<td><?php echo $fetch->jd_no; ?></td>
					<td><?php echo $fetch->apply_pos; ?></td>
					<td><?php echo $fetch->total_exp; ?></td>
					<td><?php echo $fetch->lname; ?></td>
					<td><?php echo $fetch->phone_no; ?></td>
					<td><?php echo $fetch->email_id; ?></td>
					<td><?php echo $fetch->aprvl; ?></td>
					<td><?php echo $fetch->apprv_status2; ?></td>
				  	<td><a href ="req_raised_view.php?id=<?php echo $fetch->id;?>&page_id=pending" class="btn btn-success btn-xs">View & Approve</a></td>						
                </tr>

				<?php
				//$qry = mysqli_query($con, "SELECT * FROM hr_onboarding_cvshortlisting_walkin_merge WHERE id = '$fetch->id'");
				//$fetchdata = mysqli_fetch_object($qry);
				?>				 
				<script>
					$(document).ready(function(){
						$("#showdetail<?php echo $fetch->id; ?>").hide();
					    $("#req_raise<?php echo $fetch->id; ?>").click(function(){
					        $("#showdetail<?php echo $fetch->id; ?>").show();
					    });

					    $("#cmessage<?php echo $fetch->id; ?>").click(function(){
					        $("#showdetail<?php echo $fetch->id; ?>").hide();
					    });
					});
				</script>
				<script>
				    $(function () {
				        $('#datepicker3<?php echo $fetch->id; ?>').datetimepicker({
				        	format:'YYYY-MM-DD',
						  	widgetPositioning: { horizontal: 'left', vertical: 'bottom'}
						});
				    });
				</script>	
				<tr> 
								<td colspan='12'>
									<table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">

										<tr> 
											<th>#</th> 
											<th>Creation Date</th>
											<th>Name</th> 
											<th>Post</th>
											<th>Department</th>
											<th>Location</th>
											<th>Expected Salary</th>
											<th>Final Salary</th>
											<th>BASIC</th>
											<th>HRA</th>
											<th>CA</th>
											<th>MA</th>
											<th>Gross</th>
											<th>Joining Date</th>
											<th>Appointed For</th>
											<th>Consolidated or Not</th>
											<th>Status</th>
												<?php if($fetch->apprv_status !== "Approved"){?>
											<th>Operation</th>
											<?php } ?>
											<th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>
											</th>
										</tr>



												<?php		
												$qry_fetch = mysqli_query($con, "SELECT x.* FROM `hr_onboarding_raise_request`x WHERE x.`status` = '1' AND x.`row_id` =". $fetch->id." ORDER BY `id` DESC");
												$p = 1;
												while($fch_req_qry = mysqli_fetch_object($qry_fetch))
												{?>	 

												<tr> 



												<td><?php echo $p; ?></td> 

												

												<td><?php echo $fch_req_qry->creation_date; ?></td>



												<td ><?php echo $fch_req_qry->reqname; ?></td>



												<td><?php echo $fch_req_qry->reqpost; ?></td>



												<td>

												

												<?php

												$deptqry1 = mysqli_query($con , "SELECT x.dept_name, x.id FROM `hr_department` x, `hr_onboarding_raise_request` y WHERE x.id = y.department AND y.id = '$fch_req_qry->id'");

												$deptq1 = mysqli_fetch_object($deptqry1);

												echo $deptq1->dept_name; 

												?>

												

												</td>

												

												<td>

												<?php 

												$locationqry = mysqli_query($con , "SELECT x.lname FROM `hr_location` x, `hr_onboarding_raise_request` y WHERE x.id = y.location AND y.id = '$fch_req_qry->id'");

												$locationexe = mysqli_fetch_object($locationqry);

												

												echo $locationexe->lname;  

												?>

												</td>

												

												<td><?php echo $fch_req_qry->exp_salary; ?></td>

												

												<td><?php echo $fch_req_qry->final_salary; ?></td>

												

												<td><?php echo $fch_req_qry->basic; ?></td>

												

												<td><?php echo $fch_req_qry->hra; ?></td>

												

												<td><?php echo $fch_req_qry->ca; ?></td>

												

												<td><?php echo $fch_req_qry->ma; ?></td>

												

												<td><?php echo $fch_req_qry->gross; ?></td>

												

												<td><?php echo $fch_req_qry->joining_date; ?></td>

												

												<td><?php echo $fch_req_qry->appontd_fr; ?></td>

												

												<td><?php echo $fch_req_qry->consolidated_or_nt; ?></td>

												

												<td><?php echo $fch_req_qry->apprv_status; ?></td>

												

												

												<td style="width:18%">

												<?php if($fetch->apprv_status == 'Pending') { ?>

												 <div><a class="btn btn-success btn-xs" href="onboarding_process_approve.php?aid=<?php echo $fetch->id; ?>" style="text-decoration: none;" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a></div>

												 <div style="padding:2px;"><a class="btn btn-warning btn-xs" href="onboarding_process_approve.php?hid=<?php echo $fetch->id; ?>" style="text-decoration: none;" onClick="return confirm('Are you sure to Hold?');"><b>Hold</b></a></div>

												 <div><a class="btn btn-primary btn-xs" href="onboarding_process_approve.php?rid=<?php echo $fetch->id; ?>" style="text-decoration: none;" onClick="return confirm('Are you sure to Reject?');"><b>Reject</b></a></div>

												<?php } ?>

												</td>

												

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

		</div>							<!-- panel body ends-->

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