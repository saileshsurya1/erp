<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manage Manpower Requisition : Suryam Group</title>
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



		<!-- DATETIMEPICKER CDNs -->

		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>



		<link rel="stylesheet" href=

		"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

		<!-- DATETIMEPICKER CDNs -->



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

function showMsg(){

	alert("Job Description has already added");

}

</script>

<script>

function showMessage(){

	alert("Request has been Cancelled.");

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
<script>
$(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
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



                        <h4 class="page-header">Manage Manpower Requisition Approval</h4>



                    </div>



                    <!-- /.col-lg-12 -->



            </div>



            <div class ="row">



            	<div class="col-lg-12">



            		<div class="panel panel-default">



            			<div class="panel-heading" style="height:70px;">



                    <div class="col-lg-12">

						<div class="col-lg-3">

						<?php $b = mysqli_query($con, "SELECT COUNT(*) As `count` FROM `hr_manpower_requisition` WHERE is_job_des_added = 'Pending'");

						$Cftch2 = mysqli_fetch_object($b);

						?>

						<span style="color:white;"><button class="btn btn-warning" style="padding: 5px;font-weight:600;box-shadow: 5px 10px 5px #ddd; position: relative;">Pending Job Description-<span style="color:white;"><?php echo $Cftch2->count;?></button></span></span>

						</div>	

					<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">

						

						<div class="col-lg-12">

						<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">

						<form name='search' method='get'>

							

									<select name='colname' class="form-control" id="cltrackselect">

										<option value="">--Select--</option>

										<option value="apprv_status">Status</option>

										<option value="job_title">Job Title</option>

										<option value="indept_prom">Category</option>

										<option value="dept_name">Department</option>

										<option value="jrno">JR No.</option>

										<option value="is_job_des_added">Job Description</option>

										

									</select>

						</div>		

						<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" id="cltrckfname" style="display:none;">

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

								<div class='input-group date' id='datepicker2' >																	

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

								<button onClick='javascript:location.href="mngmpwr_approve.php"' class="btn btn-primary btn-xs">Refresh</button>

								</span>



							<?php } ?>

						</div>

								

								

								

						

					</div>

						

						

						

					</div>



							</div>



							<!-- panel heading ends-->



							<div class="panel-body" style="height: 500px; overflow-y : scroll;">



								 <div class="table-responsive">



								 	<table class="table table-striped">



								 		<thead> 



											<tr> 



												<th>#</th>



												<th>JR No.</th>



												<th>Job Title</th>

												

												<th>Department</th>

												

												<th>Category</th>



												<th>Pay Grade</th>



												<th>Experience<br>(In Months)</th>

												

												<th>Status</th>



												<th>Date</th>



												<th>Operations</th> 



											</tr> 



										</thead> 



										 <tbody>



										 	



<?php 



// pagination



$query = mysqli_query($con , "SELECT COUNT(*) As `num` FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`status` = '1' AND 	x.`is_job_des_added` = 'Pending'");



$pages = mysqli_fetch_array($query);



$pages = $pages['num'];











$limit = 30;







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

						$whr .= "AND x.`created_on` BETWEEN '".$frmdate."' AND '".$todate."' "; 

					}

						

				$result = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`is_job_des_added` = 'Pending' AND x.`dept_id` = y.`id` ". $whr ." ");		

				

				}

	



				 else // For Normal



				  {







        		$result = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`status`='1' AND x.`is_job_des_added` = 'Pending' ORDER BY id DESC limit $start,$limit");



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



												

												<td><?php echo $fetch->jrno; ?></td>

												

												<td><?php echo $fetch->job_title; ?></td>



												<td>

												<?php 

												/*if($fetch->indept_prom == 'New'){*/

												$dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);

												$dept_ftch = mysqli_fetch_object($dept_qry);

                                                echo $dept_ftch->dept_name; 

												/*}else{

												$emp = $fetch->who_promotion;

												$sql = "SELECT x.*,y.dept_name,z.fullname,a.lname FROM `hr_assign_department` x, hr_department y, mstr_emp z, hr_location a WHERE x.`empname_id`= '$emp' AND x.reporting_id=z.id AND x.costcenter_id=a.id AND x.department_id =y.id AND x.status='1' ";

												$res = mysqli_query($con, $sql);

												$row = mysqli_fetch_object($res);

												echo $row->dept_name;

												}*/

												?>

												</td>

												

												<td>

												<?php echo $fetch->indept_prom; ?>

												</td>



												<td><?php echo $fetch->pay_grade; ?></td>



												<td><?php echo $fetch->experience;  ?></td>

												
												<td>
												<?php if($fetch->apprv_status == 'Approved'){?>
												<p style="color:green"><b><?php echo $fetch->apprv_status;?></b></p>
												<?php } else {?>
												<p style="color:red"><b><?php echo $fetch->apprv_status;?></b></p>
												<?php } ?>
												</td>
												
												
												
												<td> <?php echo $fetch->created_on; ?></td>



												<td>

													<a href="viewmanp.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

													

													<!-- <?php if($fetch->apprv_status !== 'Cancelled'){?>

													<a href="manpreq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

													<?php }?> -->

													

													<?php 

													/*$hrID = array("215","1","74","2","312","24","12","449");

													if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 

													if($fetch->apprv_status == 'Pending') { 

													?>

												    <a href="manpreq_approval.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Approval</b></a>

													<?php 

													} 

													}*/

													?>

													

													<?php if($fetch->apprv_status == 'Cancelled'){?>

													<a href="#?id=<?php echo $fetch->id; ?>" style="text-decoration:none;background-color:#70483c;color:white;" class="btn btn-secondary btn-xs" onClick="showMessage();"><b>Cancelled</b></a>	

													<?php }?>

													<br>

													<div style="padding-top:2px;">

													<?php 

													$hrID = array("24","215","1","74","2","312","449","460","577");

													if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 

													if($fetch->apprv_status == 'Approved'){

													$a = mysqli_query($con, "SELECT * FROM `hr_job_description` WHERE mnpwr_req_id =". $fetch->id);

													if(mysqli_num_rows($a) > 0){

													?>

													<button class="btn btn-success" style="text-decoration:none;font-weight:700;" onClick="showMsg();">Job Description Added</button>

													<?php }

													else{?>

													<a href="jobdes.php?idc=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Add Job Description</b></a>

													<?php }}

													}?>

													</div>

												

												</td>



										</tr> 



<?php $i++; } ?>



<?php // Error Message For Record Not Found.



  if(isset($Error_message))



    {



  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";



    }



?>



                                        </tbody>



                                    </table>



<?php 



//Displaying Pagination. 



 if(!isset($_GET['fname']) && !isset($_GET['frmdate']))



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



<!-- /row ends here -->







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