<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Salary Slip: Suryam Group</title>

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
   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
        	<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Salary Slip</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                    <div class="row">
                    	<div class="col-lg-12">
            		<div class="panel panel-default">
            			<div class="panel-heading">
            				
<span>
<?php  
$emplyID = array("1", "2", "24", "219","6","42","74"); 

if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) { // This Menu is set for only to Super ADMIN User ?>
	<button onClick= 'javascript:location.href="salslip.php"'  class="btn btn-success btn-xs" style="font-weight: bold;">ADD SALARY SLIP</button>
<?php } else { ?>
&nbsp;
<?php } ?>


								</span>
								

								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='mnthname' placeholder='Search Here' autocomplete='off' style="width:100px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['mnthname']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mngsalslip.php"' class="btn btn-primary btn-xs">Refresh</button>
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
												<th>Name</th>
												<th>Month</th>
												<th>Total Days</th>
												<th>Present Days</th>
												<th>Operations</th> 
											</tr> 
										</thead> 
										 <tbody>
										 	
<?php 
// pagination
if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) {
$query = mysqli_query($con , "SELECT COUNT(*) as num from hr_salary_slip where status ='1'");
}
else{
	$id= $_SESSION['ERP_SESS_ID'];
$query = mysqli_query($con , "SELECT COUNT(*) as num from hr_salary_slip where status ='1' AND 	employee_name_id=".$id);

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
    if(isset($_GET['mnthname'])) // For Search
                 {
	        
				$mnthname = mysqli_real_escape_string($con,$_GET['mnthname']); // Prevent SQL-Injection
				if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) {
								
			   	$result = mysqli_query($con,"SELECT x.*,a.`fullname` FROM `hr_salary_slip` x, `mstr_emp` a WHERE x.`employee_name_id`=a.`id` AND x.`status`= '1' AND (x.month_name LIKE '%$mnthname%' OR a.fullname LIKE '%$mnthname%')");
		             }
		             else {
		             	$id = $_SESSION['ERP_SESS_ID'];

		             	$result = mysqli_query($con,"SELECT x.*,a.`fullname` FROM `hr_salary_slip` x, `mstr_emp` a WHERE x.month_name LIKE '%$mnthname%'  AND a.`id`='$id' AND x.`status`= '1' AND x.`employee_name_id`=".$id);


		             }
                 }
				 else // For Normal
				  {
				  	if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) { // For Super Admin

				  		
        		$result = mysqli_query($con,"SELECT x.*,a.`fullname` FROM `hr_salary_slip` x, `mstr_emp` a WHERE  x.`employee_name_id`=a.`id` AND x.`status`= '1' ORDER BY x.`id` DESC limit $start,$limit ");
				  } 
				  else {
				  	    $id = $_SESSION['ERP_SESS_ID'];
				  	$result = mysqli_query($con," SELECT x.*,a.`fullname` FROM `hr_salary_slip` x, `mstr_emp` a WHERE  x.`employee_name_id`=a.`id` AND x.`status`= '1' AND x.`employee_name_id`=".$id." ORDER BY x.id DESC limit $start,$limit");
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
												<td><?php echo $fetch->month_name; ?></td> 
												<td><?php echo $fetch->total_days; ?></td>
												<td><?php echo $fetch->present_days; ?></td>	

												<td><a href="viewsalslip.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" target="blanck"><b>View</b></a>
													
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
 if(!isset($_GET['mnthname']))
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