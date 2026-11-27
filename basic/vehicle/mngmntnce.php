<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<?php
if(isset($_POST['approve'])){

$id= $_POST['maint_id'];
$apprval = $_POST['apprval'];
$approved_by_id = $_SESSION['ERP_SESS_ID'];
$cancltion_resn = mysqli_real_escape_string($con, $_POST['cancltion_resn']);


if($apprval == 'Approved'){

$apprvqry = mysqli_query($con, "UPDATE bike_assign_mntc SET apprvl_status='$apprval', approved_by_id='$approved_by_id' WHERE id=".$id);


if($apprvqry){
	$msg ="Given Maintenance Status is $apprval.";
}	
}


if($apprval == 'Cancelled'){


	$cnclqry = mysqli_query($con, "UPDATE bike_assign_mntc SET apprvl_status='$apprval', approved_by_id='$approved_by_id' ,cancltion_resn='$cancltion_resn' WHERE id=".$id);

	if($cnclqry){
	$msg ="Given Maintenance Status is $apprval.";
}
}
}

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Maintenance: Suryam Group</title>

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
   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
        	<div class="row">
        		
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Maintenance</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                    <div class="row">
                    	<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    	<div class="col-lg-12">
            		<div class="panel panel-default">
            			<div class="panel-heading">
                                <span>
                                	
                                	<button onClick='javascript:location.href="mantnce.php"' class="btn btn-success btn-xs" style="font-weight: bold;">APPLY MAINTENANCE</button>
                               
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='emp_name' placeholder='Search Employee' autocomplete='off' style="width:150px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['emp_name']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mngmntnce.php"' class="btn btn-primary btn-xs">Refresh</button>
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
												<th>Employee Name</th>
												<th>Vehicle Number</th>
												<th>Maintenance Type</th>
												<th>Status</th>
												
												<th>Operations</th> 
											</tr> 
										</thead> 
										 <tbody>
										 	
<?php 
// pagination
$emplyID = array("1", "2", "18","19", "219","6","42","74","16","175"); 

if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {
$query = mysqli_query($con , "SELECT COUNT(*) as num from bike_assign_mntc where status ='1'");
}
else{
	$id= $_SESSION['ERP_SESS_ID'];
$query = mysqli_query($con , "SELECT COUNT(*) as num from bike_assign_mntc where status ='1' AND emp_by_id=".$id);

}
$pages = mysqli_fetch_array($query);
$pages = $pages['num'];


$limit = 10;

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
    if(isset($_GET['emp_name'])) // For Search
                 {
	        
				$emp_name = mysqli_real_escape_string($con,$_GET['emp_name']); // Prevent SQL-Injection

			   if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) {
								
			   	$result = mysqli_query($con,"SELECT x.*,z.`bike_number`,a.`fullname` FROM `bike_assign_mntc` x,`bike_ownership` y,`bike_details` z,`mstr_emp` a WHERE a.`fullname` LIKE '%$emp_name%' AND x.`emp_by_id`=a.`id` AND x.`emp_by_id`=y.`emp_id` AND x.`byke_id` = z.`id` AND x.`status`= '1' AND y.`status`='1' ");
		             }
		             else {
		             	$id = $_SESSION['ERP_SESS_ID'];

		             	$result = mysqli_query($con,"SELECT x.*,z.`bike_number`,a.`fullname` FROM `bike_assign_mntc` x,`bike_ownership` y,`bike_details` z,`mstr_emp` a WHERE a.`fullname` LIKE '%$emp_name%' AND x.`emp_by_id`=a.`id` AND x.`emp_by_id`=y.`emp_id` AND x.`byke_id` = z.`id` AND x.`status`= '1' AND y.`status`='1' AND x.`emp_by_id`=".$id);


		             }
		
                 }
				 else // For Normal
				  {


        		if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ // For Super Admin

				  		
        		$result = mysqli_query($con,"SELECT x.*,z.`bike_number`,a.`fullname` FROM `bike_assign_mntc` x,`bike_ownership` y,`bike_details` z,`mstr_emp` a WHERE x.`emp_by_id`=a.`id` AND x.`emp_by_id`=y.`emp_id` AND x.`byke_id` = z.`id` AND x.`status`= '1' AND y.`status`='1' ORDER BY x.`id` DESC limit $start,$limit");
				  } 
				  else {
				  	    $id = $_SESSION['ERP_SESS_ID'];
				  	$result = mysqli_query($con," SELECT x.*,z.`bike_number`,a.`fullname` FROM `bike_assign_mntc` x,`bike_ownership` y,`bike_details` z,`mstr_emp` a WHERE x.`emp_by_id`=a.`id` AND x.`emp_by_id`=y.`emp_id` AND x.`byke_id` = z.`id` AND x.`status`= '1' AND y.`status`='1' AND x.`emp_by_id`=".$id." ORDER BY x.`id` DESC limit $start,$limit");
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
												<td><?php echo $fetch->bike_number;  ?></td>
												<td><?php echo $fetch->maint_type; ?></td>
                                                <td><?php echo $fetch->apprvl_status; ?></td>	
											
												<td nowrap="">
													 <a href="viewmntnc.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
												<?php 
												$reststus=$fetch->apprvl_status;
												if($reststus == "Pending"){

												 ?>
													<a href="mantnce.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                   
												    <?php }if(($reststus == "Pending") && in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ ?>
												    	
												    	<button id="apprvl<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Approval</strong></button>
												    <?php } ?>
												</td>
										</tr> 


										<script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

	$("#showdetail<?php echo $fetch->id; ?>").hide();

	

    $("#apprvl<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").show();

    });

    $("#close<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").hide();

    });

});

</script>

<script>

  $(document).ready(function(){
    $(".apprval<?php echo $i; ?>").click(function(){
      if($(this).val()=="Cancelled"){

         $("#cancellation<?php echo $i; ?>").show();

      }
      else {
        $("#cancellation<?php echo $i; ?>").hide();
      }
    });
  });

</script>

        

                                          <tr> 

										    <td colspan='6'>

												<table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='3' bordercolor="darkred">

												

												<tr>

												<td colspan='3'>

												<form name="form" method="post">

			<div class="col-lg-12">
                                     <input type="hidden" name="maint_id" value="<?php echo $fetch->id; ?>">
                    
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="apprval">Approval:</label><br>
                          <input type="radio" name="apprval" id="apprval" class="apprval<?php echo $i; ?>" value="Approved" required> Approved &nbsp; &nbsp;
                          <input type="radio" name="apprval" id="apprval" class="apprval<?php echo $i; ?>" value="Cancelled" required > Cancelled
                          
                        </div>
                      </div>
            
               
                       <div class="col-lg-6" id="cancellation<?php echo $i; ?>" style="display:none;">
                        <div class="form-group">
                          <label for="cancltion_resn">Cancellation Reason</label>
                          <textarea name="cancltion_resn" id="cancltion_resn" class="form-control"  placeholder="Cancellation Reason" ></textarea>
                        </div>
                      </div>

                    </div>


											<input type="submit" name="approve" id="approve" value="Submit" class="btn btn-success mr-2" >	

													</form>
													<button id="close<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs" style="margin-left:900px;"><strong>Close</strong></button>
												</td>
											  </tr>
											 
											</table>
										</td>
									</tr>


 


<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['emp_name']))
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