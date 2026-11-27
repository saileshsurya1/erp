<?php require_once('../auth.php'); ?>



<?php require_once('../config.php'); ?>



<?php

if(isset($_POST['sbmtenqry'])){

	$enquiry_id = $_POST['enquiry_id'];

 $follow_msg = mysqli_real_escape_string($con, $_POST['follow_msg']);

 $new_follow_date = $_POST['new_follow_date'];

 $e_status = $_POST['e_status'];

 $created_on = date('Y-m-d H:i:s');



$sql = mysqli_query($con, "INSERT INTO crmretail_enquiry_updates(enquiry_id,follow_msg,new_follow_date,created_on,status)VALUES('$enquiry_id','$follow_msg','$new_follow_date','$created_on','1')");

if($sql){





	$insqry = mysqli_query($con, "UPDATE crmretail_enquiry SET follow_date='$new_follow_date',enqry_status='$e_status',enqry_follwup_dt='$created_on' WHERE id=".$enquiry_id);

}



if($sql){



$msg="Updated Enquiry Added Successfully ";

}
else{ 
$msg = "Follow Up Already Added";
}






}







 ?>

<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Today's Follow Up: Suryam Group</title>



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

<!-- <script>

	$(document).ready(function(){

	$("#sbmtenqry").click(function(){

   

    var follow_msg = $("#follow_msg").val();

    var new_follow_date = $(".new_follow_date").val();

    var e_status = $("#e_status").val();



if (follow_msg == ''){

$('#follow_msg').css("border","2px solid #ec1313");

alert("Enter Message.");

$('#follow_msg').focus();

return false;

}

else if (new_follow_date == '') {

$('#follow_msg').css("border","1px solid #D3D3D3");



$('.new_follow_date').css("border","2px solid #ec1313");

alert("Enter New Follow Up Date.");

$('.new_follow_date').focus();

return false;

}

else if (e_status == '') {

$('#follow_msg,#new_follow_date').css("border","1px solid #D3D3D3");



$('#e_status').css("border","2px solid #ec1313");

alert("Select Status.");

$('#e_status').focus();

return false;

}

else {

	return true;

}



	})

	})



</script> -->

</head>

<body>

	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              
            </nav>

        <div id="page-wrapper">

        	<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Manage Today's Follow Up</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                    <div class="row">

                    	 <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                    	 <?php $emplyID = array("1","2","215","216","219","74","316","272","280","337","19","33","34","35","70","315");  
                           if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ ?>
                           	  <div class="col-lg-12">	
								<span style="float:right;">
									
									<form method="post" class="form-inline" action="downld_tody_enqry.php">                           
                                    <input type="submit" name="dwnld_todyenqry" value="DOWNLOAD TODAY'S ENQUIRY" class="btn btn-info btn-xs"> 
                                
                                </form> 

								</span>
								  </div>
                            <?php } ?>

                    	<div class="col-lg-12" style="margin-top: 25px;">

            		<div class="panel panel-default">

            			<div class="panel-heading">

                                <span><button onClick='javascript:location.href="addenqry.php"' class="btn btn-success btn-xs" style="font-weight:bold;visibility:hidden;">ADD ENQUIRY</button>

								</span>

								

								<span style="float:right;">

								<!-- <form name='search' method='get'>

									<input type='text' name='p_name' placeholder='Search' autocomplete='off' style="width:150px;" required>

									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form> -->
								<form name='search' method='get'>

									<select name='colname' id="colname" required style="width:150px;height: 23.5px;">
										<option value="">--Select--</option>
										<option value="fullname">Created By</option>
										<option value="enqry_follwup_dt">Follow Up Date</option>
										<option value="follow_date">Next Follow Up Date</option>
										<option value="created_on">Creation Date</option>
										<option value="custmr_name">Customer Name</option>
										<option value="mob_no">Mobile Number</option>
										<option value="sname">Enquiry Status</option>
										<option value="locality_id">Locality</option>
									</select>
									<span id="search_list">
										<input type='text' name='p_name' placeholder='Search' autocomplete='off' style="width:150px;" required>
									</span>
									
									
									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form>

								</span>

							<?php if(isset($_GET['p_name']))	{ // Show Only if Search Action Performed ?>

								<span style="float:right; padding-right:10px;">

								<button onClick='javascript:location.href="mngtodynqry.php"' class="btn btn-primary btn-xs">Refresh</button>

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

												<th>By</th>

												<th>Customer Name</th>

												<th>District</th>
												<th>Locality</th>
												<th>Created Date</th>

												<th>Mobile No.</th>

											

										        <th>Follow Up Date</th>

										        	<th>Enquiry Status</th>

												<th>Operations</th> 

											</tr> 

										</thead> 

										 <tbody>

										 	

<?php 

// pagination


if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ 

$query = mysqli_query($con , "SELECT COUNT(*) As `num` FROM `crmretail_enquiry` x, `mstr_emp` y,`mstr_status` z,`crmwtp_district` a  WHERE  x.`createdby_id`=y.`id` AND x.`enqry_status`=z.`id` AND x.`status`= '1' AND x.`follow_date`='".date('Y-m-d')."' AND x.`district_id`=a.`id` AND x.`enqry_status` IN (1,2,3,6) ORDER BY x.`id` DESC");


}

else{

	$id= $_SESSION['ERP_SESS_ID'];

$query = mysqli_query($con , "SELECT COUNT(*) As `num` FROM `crmretail_enquiry` x, `mstr_emp` y,`mstr_status` z,`crmwtp_district` a  WHERE  x.`createdby_id`=y.`id` AND x.`enqry_status`=z.`id` AND x.`status`= '1' AND x.`follow_date`='2019-08-21' AND x.`district_id`=a.`id` AND x.`enqry_status` IN (1,2,3,6) AND x.`createdby_id`=".$id);



}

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
    $dte  = date('Y-m-d');


    if(isset($_GET['p_name'])) // For Search

                 {
	        

				$p_name = mysqli_real_escape_string($con,$_GET['p_name']); // Prevent SQL-Injection
				$colname = mysqli_real_escape_string($con,$_GET['colname']); 

				$cond='';
                 	if($colname=='fullname')
                 	{
                 		$cond.=" AND y.`fullname` LIKE '%$p_name%' ";
                 	}
                 	elseif($colname=='follow_date')
                 	{
                 		$cond.=" AND x.`follow_date` LIKE '%$p_name%' ";
                 	}
                 	elseif($colname=='created_on')
                 	{
                 		$cond.=" AND x.`created_on` LIKE '%$p_name%' ";
                 	}

					elseif($colname=='custmr_name')
                 	{
                 		$cond.=" AND x.`custmr_name` LIKE '%$p_name%' ";
                 	}
                 	elseif($colname=='mob_no')
                 	{
                 		$cond.=" AND x.`mob_no` LIKE '%$p_name%' ";
                 	}
                 	elseif($colname=='sname')
                 	{
                 		$cond.=" AND z.`sname` LIKE '%$p_name%' ";
                 	}
                 	elseif($colname=='locality_id')
                 	{
                 		$cond.=" AND x.`locality_id` = '$p_name' ";
                 	}
				if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){

								

			   	$result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`sname`,a.`distname` FROM `crmretail_enquiry` x, `mstr_emp` y,`mstr_status` z,`crmwtp_district` a WHERE  x.`createdby_id`=y.`id` AND x.`enqry_status`=z.`id`  AND x.`status`= '1' AND x.`follow_date`='$dte' AND x.`district_id`=a.`id` AND x.`enqry_status` IN (1,2,3,6)  $cond ");

		             }

		             else {

		             	$id = $_SESSION['ERP_SESS_ID'];

		             	$result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`sname`,a.`distname` FROM `crmretail_enquiry` x, `mstr_emp` y,`mstr_status` z,`crmwtp_district` a WHERE  x.`createdby_id`=y.`id` AND x.`enqry_status`=z.`id` AND x.`status`= '1' AND x.`follow_date`='$dte' AND x.`district_id`=a.`id` AND x.`enqry_status` IN (1,2,3,6) $cond ");





		             }

                 }

				 else // For Normal

				  {

				  	if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){// For Super Admin



				  		

        		$result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`sname`,a.`distname` FROM `crmretail_enquiry` x, `mstr_emp` y,`mstr_status` z,`crmwtp_district` a  WHERE  x.`createdby_id`=y.`id` AND x.`enqry_status`=z.`id` AND x.`status`= '1' AND x.`follow_date`='$dte' AND x.`district_id`=a.`id` AND x.`enqry_status` IN (1,2,3,6) ORDER BY x.`id` DESC limit $start,$limit ");

				  } 

				  else {

				  	    $id = $_SESSION['ERP_SESS_ID'];

				  	$result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`sname`,a.`distname` FROM `crmretail_enquiry` x, `mstr_emp` y,`mstr_status` z,`crmwtp_district` a  WHERE  x.`createdby_id`=y.`id` AND x.`status`= '1' AND x.`enqry_status`=z.`id` AND x.`follow_date`='$dte' AND x.`district_id`=a.`id` AND x.`enqry_status` IN (1,2,3,6) AND x.`createdby_id`=".$id." ORDER BY x.id DESC limit $start,$limit");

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

												<td><?php echo $fetch->fullname;  ?></td>

												<td><?php echo $fetch->custmr_name; ?></td> 

												<td><?php echo $fetch->distname; ?></td>
												<td><?php echo getLocalityName($con,$fetch->locality_id); ?></td>
												<td><?php 
												$dt=new DateTime($fetch->created_on);
												echo $dt->format('Y-m-d'); ?></td>										       <td><?php echo $fetch->mob_no; ?></td>

												<td> <?php echo $fetch->follow_date; ?></td>

												<td> <?php echo $fetch->sname; ?></td>



												<td nowrap="">

													<button id="follow_up<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Follow Up</strong></button>

													<a href="viewenqry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

													

													<a href="addenqry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

												 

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

												<td colspan='5'>

												<form name="enquiryfollow_up" method="post">

												

												

												<input type="hidden" name="enquiry_id" value="<?php echo $fetch->id; ?>"> 

										    <div class="col-lg-12">

                                            <div class="col-lg-4">

                                              <div class="form-group">

                                              	<label for="follow_msg">Message</label>

												<textarea name="follow_msg" id="follow_msg" class="form-control" rows="3" required=""></textarea>

											</div>

										    </div>

										    <div class="col-lg-4">

											    <div class="form-group">

											        <label for="new_follow_date">New Follow Up Date</label>

											         

											        

											          <input type="text" name="new_follow_date"  id="new_follow_date<?php echo $i; ?>" autocomplete="off" value= "" required="" class="form-control new_follow_date"  placeholder="YYYY-MM-DD">

											          

											    </div>

											</div>

															<div class="col-lg-4">

				                                <div class="form-group">

				                                    <label for="e_status">Enquiry Status</label>

				                                    <select name="e_status" id="e_status"  class="form-control" required="">

				                                           

				                                    <option value="">--Select--</option>

				                                     <?php

				                                                $enq = "SELECT * FROM mstr_status WHERE status='1' ";

				                                                $resss = mysqli_query($con,$enq);

				                                                while ($enqstats = mysqli_fetch_object($resss))

				                                                {

				                                                    echo '<option value="'.$enqstats->id.'">'.$enqstats->sname.'</option> ';

				                                                }

				                                            ?>

				                                    </select>

				                                </div>

				                            </div>

										</div>

												<input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">

												</form>

												

												</td>

												</tr>

												

												<tr> 

												<th>#</th>
												<th>Creation Date</th> 

												<th>Message</th> 

												<th>Follow Up Date</th>

				

										

												<th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry_chat = mysqli_query($con, "SELECT * FROM `crmretail_enquiry_updates` WHERE `status` = '1' AND `enquiry_id` =". $fetch->id." ORDER BY `id` DESC");

		 					

$p = $start;

	while($fch_chat = mysqli_fetch_object($qry_chat))

		{

?>	 

												 <tr> 

												<td><?php echo $p; ?></td> 
												<td ><?php echo $fch_chat->created_on; ?></td>

												<td ><?php echo $fch_chat->follow_msg; ?></td>

												<td><?php echo $fch_chat->new_follow_date; ?></td>

												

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

  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 if(!isset($_GET['p_name']))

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



<?php require_once('../footer.php');
function getLocalityName($con,$locality_id)
{
	$qry_soentry = mysqli_query($con, "SELECT x.* FROM `crmretail_locality` x where  x.id = '$locality_id'");
     $fch_soentry = mysqli_fetch_object($qry_soentry);
     return $fch_soentry->localityname;
}
 ?>



   </div>

<!-- /#wrapper -->





 <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>
<script type="text/javascript">
     $("#colname").change(function() { 

        var sub = $(this).val();
        //alert(sub);
        if(sub != "" && sub == 'locality_id') {
          $.ajax({
            url:"get_searchdata.php",
            data:{su_id:sub},
            type:'POST',
            beforeSend: function() {
                 $('#search_list').html('Loading...');
              },
            success:function(response) {
              var resp = $.trim(response);
              $("#search_list").html(resp);
              if(sub=='date'){
              $('#p_name').datetimepicker({format:'YYYY-MM-DD'});
              }
             
            }
          });
        } 
        else{
        	 $("#search_list").html("<input type='text' name='p_name' placeholder='Search' autocomplete='off' style='width:150px;' required>");
        }
    });
</script>
</body>

</html>