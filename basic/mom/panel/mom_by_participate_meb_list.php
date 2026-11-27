<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['sbmtenqry'])){

$reporting_id = $_POST['reporting_id'];
$rptby_id = $_POST['rpt_by'];
$report_msg = mysqli_real_escape_string($con, $_POST['report_msg']);

$created_on = date('Y-m-d H:i:s');


if (isset($_FILES['upload_file']['name'])){
			
		  //echo $_FILE['attach_doc']['type']; 

          $fname = pathinfo($_FILES['upload_file']['name'], PATHINFO_FILENAME); // Returns Filename without extention
          $exn = pathinfo($_FILES['upload_file']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
		  $docs = $fname.'-'.date("dmY").'.'.$exn;
          $intd = move_uploaded_file($_FILES["upload_file"]["tmp_name"], $_SERVER['DOCUMENT_ROOT'].'/basic/mom/uploads/attachment/'.$docs);
		 }
		 
$sql = mysqli_query($con, "INSERT INTO `mom_report`(`rept_id`, `rpt_by`, `report`, `rpt_files`, `creation_date`, `status`)
VALUES('$reporting_id','$rptby_id','$report_msg', '$docs', '$created_on','1')");

//if($sql){
  //$insqry = mysqli_query($con, "UPDATE erpdev_request SET request_status='$r_status' WHERE id=".$reporting_id);
//}
if($sql){
$msg="Updated Reporting Added Successfully ";
}
else{ 
$msg = "Reporting Already Added";
}
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Development Request : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
		<!--Clock-->
		<script src="../../js/clock.js" type="text/javascript"></script>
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>
           	
            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					    <h4 class="page-header">MOM by Participate Member</h4>
						
                    </div>
                    <!-- /.col-lg-12 --> <?php if(isset($msg)) { echo $msg; } ?> 
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="mom_add.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Create MOM</button>
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='sname' placeholder='Search by Topic of Discussion' autocomplete='off' style="width:215px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['sname']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mom_by_participate_meb_list.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php } ?>
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>#</th> 
												<th>Topic of Discussion</th>
												<th>Participate Member</th> 
												<th>Assign of Work</th>
												<th>Meeting Date</th>
												<th>Assign Reviewer</th>
												<th colspan='2'>Actions</th>
												<th>&nbsp;</th> 
											</tr> 
										</thead> 
                                        <tbody>

<?php
// Pagination 
    
   $query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `mom_create_mom` x, `mom_participate_member` y where x.`status`='1' AND x.`unique_id` = y.`unique_id` AND y.`participate_member` = ".$_SESSION['ERP_SESS_ID']);
	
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
	
		if(isset($_GET['sname'])) // For Search
                 {
	        
				$sname = mysqli_real_escape_string($con,$_GET['sname']); // Prevent SQL-Injection
			   	$result = mysqli_query($con, "SELECT x.*, DATE(x.creation_date) as cdate FROM `mom_create_mom` x, `mom_participate_member` y where x.`status`='1' AND x.`unique_id` = y.`unique_id` AND y.`participate_member` = ".$_SESSION['ERP_SESS_ID']." AND (x.`discuss_topic` LIKE '%$sname%' OR x.`id` LIKE '%$sname%') ORDER BY x.`id` DESC");
		
                 }
				 else // For Normal
				  {
	            $result = mysqli_query($con,"SELECT x.*, DATE(x.creation_date) as cdate FROM `mom_create_mom` x, `mom_participate_member` y where x.`status`='1' AND x.`unique_id` = y.`unique_id` AND y.`participate_member` = ".$_SESSION['ERP_SESS_ID']."  ORDER BY x.`id` DESC limit $start,$limit");
				  } 
				  
			$total_results = mysqli_num_rows($result);
		
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="No Active Data(s) Found";
		}
	 
$i=$start;
    while($fetch=mysqli_fetch_object($result))
	    {
?>
	                                     <tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo ucfirst($fetch->discuss_topic); ?></td>
												<td>
												<?php 
												$nuq = $fetch->unique_id;
												$qry = mysqli_query($con, "SELECT e.`fullname` FROM `mstr_emp` e, `mom_participate_member` m WHERE m.`participate_member` = e.`id` AND `unique_id` = '$nuq'");
												$j = 1;
													while($fch = mysqli_fetch_object($qry))
														{
															echo $j.") ".$fch->fullname. "</br>";		
													$j++;	}
												?>											
												</td>
												<td><?php echo ucfirst($fetch->work_assign); ?></td>
												<td><?php echo $fetch->cdate; ?></td> 
												<td>
												<?php 
												$nuq = $fetch->unique_id;
												$qry = mysqli_query($con, "SELECT e.`fullname` FROM `mstr_emp` e, `mom_assign_reviewer` m WHERE m.`assign_reviewer` = e.`id` AND `unique_id` = '$nuq'");
												$j = 1;
													while($fch = mysqli_fetch_object($qry))
														{
															echo $j.") ".$fch->fullname. "</br>";		
													$j++;	}
												?></td>
												
												<td><a href="mom_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration
												:none;" class="btn btn-primary 	btn-xs"><b>View</b></a>
													<button id="track_to<?php echo $fetch->id; ?>" class="btn btn-warning btn-xs"><strong>Report</strong></button>
													</td>
												
										</tr> 
										
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#showdetail<?php echo $fetch->id; ?>").hide();
	$("#track_to<?php echo $fetch->id; ?>").click(function(){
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

												<td colspan='6'>

											<form name="reporting" method="post" enctype="multipart/form-data">
											<input type="hidden" name="reporting_id" value="<?php echo $fetch->id; ?>"> 
											<input type="hidden" name="rpt_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 

										    <div class="col-lg-12">

                                            <div class="col-lg-4">

                                              <div class="form-group">

                                              	<label for="follow_msg">Report</label>

												<textarea name="report_msg" id="report_msg" class="form-control" rows="3" required=""></textarea>

											</div>

										    </div>
												<div class="col-lg-4">

				                                <div class="form-group">
												 <label for="e_status">Files</label>

				                                    <input type="file" name="upload_file" id="upload_file" required>
												</div>

				                            </div>
											<div class="col-lg-4">
											&nbsp;
											</div>
				                            

										</div>
											
 <input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">

												</form>
												</td>
												</tr>
												<tr> 
												<th>#</th> 
												<th>Creation Date</th>
												<th>Report</th> 
												<th>Report By</th>
												<th>Uploaded File</th>
                                <th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
												</tr>

<?php		

$qry_chat = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.creation_date) as cdate FROM `mom_report` x, `mstr_emp` y where x.`rpt_by` = y.`id` AND `rept_id` =". $fetch->id." ORDER BY x.`id` DESC");

		 					

$p = 1;

	while($fch_chat = mysqli_fetch_object($qry_chat))

		{

?>	 

												<tr> 
												<td><?php echo $p; ?></td> 
												<td ><?php echo $fch_chat->cdate; ?></td>
												<td ><?php echo $fch_chat->report; ?></td>
												<td ><?php echo $fch_chat->fullname; ?></td>
												<td><a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fch_chat->rpt_files; ?>"><?php echo $fch_chat->rpt_files; ?></a></td>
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
  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
									
<?php 
//Displaying Pagination. 
 if(!isset($_GET['sname']))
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

		
    </body>
</html>
