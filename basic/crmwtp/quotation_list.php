<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['accpt_id'])) // Delete query
{
$id = $_GET['accpt_id'];
$qry=mysqli_query($con,"SELECT * FROM crmwtp_quotation_list where id='$id'");
$res=mysqli_fetch_object($qry);
$approval=$res->approved_no+1;
if($approval==$res->no_approval)
{
	$quote_status='3';
}
else{
	$quote_status='1';
}
$accpt="UPDATE `crmwtp_quotation_list` SET `quote_status`='$quote_status',`approved_no`='$approval' WHERE `id`=".$id;
$accptsql = mysqli_query($con , $accpt);
if($accptsql) { $msg="Quotation Accepted."; }
}
?>


<?php
if(isset($_GET['rejct_id'])) // Delete query
{
$id = $_GET['rejct_id'];
$rejct="UPDATE `crmwtp_quotation_list` SET `quote_status`='2' WHERE `id`=".$id;
$rejctsql = mysqli_query($con , $rejct);
if($rejctsql) { $msg="Quotation Rejected."; }
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Quotation: Suryam Group</title>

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
                        <h4 class="page-header">Manage Quotation</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                    <div class="row">

                    	<?php if(isset($msg)) { echo "<i style=color:#D71313;>".$msg."</i>"; } ?>	
                    	<div class="col-lg-12">
            		<div class="panel panel-default">
            			<div class="panel-heading">
                                <span><button onClick='javascript:location.href="add_quotation.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD QUOTATION</button>
								</span>
								<span><button onClick='javascript:location.href="pending_quotation.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">PENDING</button>
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='c_name' placeholder='Search Quotation Number' autocomplete='off' style="width:160px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['c_name']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="quotation_list.php"' class="btn btn-primary btn-xs">Refresh</button>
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
												<th>Quoted By</th>
												<th>Quotation Number</th>
												<th>Quotation Date</th>
												<th>Quotation Valid Till</th>
												<th>Customer Name</th>
												<th>Location</th>
												<th>Status</th>
												<th>Operations</th> 
											</tr> 
										</thead> 
										 <tbody>
										 	
<?php 
// pagination
$query = mysqli_query($con , "SELECT COUNT(*) as num from crmwtp_quotation_list where status ='1'");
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
    if(isset($_GET['c_name'])) // For Search
                 {
	        
				$c_name = mysqli_real_escape_string($con,$_GET['c_name']); // Prevent SQL-Injection

			   	$result = mysqli_query($con,"SELECT x.*,z.fullname,s.sname FROM `crmwtp_quotation_list` x ,mstr_emp z, crmwtp_state s WHERE x.`quotation_no` LIKE '%$c_name%'  AND x.`status`='1'  AND z.id=x.created_by AND x.state_id=s.id ");
		
                 }
				 else // For Normal
				  {


        		$result = mysqli_query($con,"SELECT x.*,z.fullname,s.sname FROM `crmwtp_quotation_list` x , mstr_emp z, crmwtp_state s WHERE  x.`status`='1'  AND z.id=x.created_by AND x.state_id=s.id ORDER BY x.`id` DESC limit $start,$limit ");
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
						<td><?php echo $fetch->fullname; ?></td>
						<td><?php echo $fetch->quotation_no; ?></td> 
						<td><?php echo $fetch->quotation_date; ?></td>
						<td><?php echo ($fetch->offer_validity)?$fetch->offer_validity.' days':''; ?></td>
						<td><?php  if($fetch->customer_type==1){ echo getCustomerName($con,$fetch->customer_id);}else{ echo $fetch->customer_name; } ?></td>
						<td><?php echo $fetch->sname; ?></td>
						<td><?php echo getStatusName($con,$fetch->quote_status); ?></td>  
						<td nowrap=""> 
							<a href="viewquotation_details.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
							<?php
							$stats = $fetch->quote_status;

							if($stats == '1'){
							  ?>
							<a href="add_quotation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>Edit</b></a>
						<?php } ?>
							<!-- <?php 

							$stats = $fetch->quote_status;

							if($stats == '1'){

							?>
							<a href="quotation_list.php?accpt_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Click Ok To Confirm.');"><b>Accepted</b></a>
							<a href="quotation_list.php?rejct_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Click Ok To Confirm.');"><b>Rejected</b></a>
						<?php }?> -->
						</td>
						
						
				</tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['c_name']))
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
function getStatusName($con='',$status)
{
  if($status=='1')
  {
    return 'Pending';
  } 
  else if($status=='2')
  {
    return 'Canceled';
  }
  else if($status=='3')
  {
    return 'Approved';
  }

} 
 function getCustomerName($con,$id)
    {

        $query = mysqli_query($con,"SELECT companynm  FROM fin_customers WHERE id='$id' order by id DESC limit 1;");

      $row = mysqli_fetch_object($query);
      return $row->companynm;

    }
 ?>

   </div>
<!-- /#wrapper -->


 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>