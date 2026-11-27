<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php  // For Comment Box Query
if(isset($_POST['startcmnt'])) // Add Query
{ 
$cmntby = $_POST['cmntby'];
$cmntby_id = $_POST['cmntby_id'];
$cmnt_id = $_POST['cmnt_id'];
$comment = mysqli_real_escape_string($con,$_POST['comment']);

$created_on = date('Y-m-d H:i:s');

$inqry="INSERT INTO `task_commentbox` (`cmntby_id`, `cmntby`, `cmnt_id`, `comment`, `created_on`, `status`) VALUES 
('$cmntby_id', '$cmntby', '$cmnt_id', '$comment', '$created_on', '1')";

$sql = mysqli_query($con , $inqry);
	            
if($sql) 
	{ 
$msg="<p style='color:#1c920a;'><strong>Comment Submitted Successfully...</strong></p>";
	}
}
?>	


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Show Innovation : Suryam Group</title>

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
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
// Form Validation For ChatBox.
$(document).ready(function(){
	
$("#startcmnt").click(function(){
	
var comment = $("#comment").val();

// Checking for Blank Fields.

if( comment ==''){
$('#comment').css("border","2px solid #ec1313");
alert("Kindly Give The Comment");
$('#comment').focus();
return false;
}

else {
	return true;
}

});
});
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
                        <h4 class="page-header">Show Innovation</h4>
                    </div>
                    <!-- /.col-lg-12 --> <?php if(isset($msg)) { echo $msg; } ?>
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="innovation.php"' class="btn btn-success btn-xs" style="font-weight: bold;">SHARE INNOVATION</button>
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='iname' placeholder='Search' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['iname']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mnginnovation.php"' class="btn btn-primary btn-xs">Refresh</button>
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

<?php if($_SESSION['ERP_SESS_USERTYPE']=='1' AND ($_SESSION['ERP_SESS_ID']=='1' || $_SESSION['ERP_SESS_ID']=='2' || $_SESSION['ERP_SESS_ID']=='18' || $_SESSION['ERP_SESS_ID']=='83' || $_SESSION['ERP_SESS_ID']=='24' || $_SESSION['ERP_SESS_ID']=='3')) { // This Menu is set for only to Specific Users. ?>
												<th>Name</th> 
<?php } ?>
												<th>Innovation</th>
												<th>Created On</th>
												<th>&nbsp;</th>
											</tr> 
										</thead> 
                                        <tbody>


<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `task_innovation` where `status`='1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
	
    $limit = 20;                                 // How many items to show per page
    
	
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
				if(isset($_GET['iname'])) // For Search
					{
	        	$iname = mysqli_real_escape_string($con,$_GET['iname']); // Prevent SQL-Injection
			   	$result = mysqli_query($con,"SELECT * FROM `task_innovation` WHERE (`ideas` LIKE '%$iname%' )  AND `status`='1' ORDER BY `id` DESC"); 
					}
				else // For Normal
					{
				$result = mysqli_query($con,"SELECT * FROM `task_innovation` WHERE `status`='1' ORDER BY `id` DESC limit $start,$limit"); 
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
<?php if($_SESSION['ERP_SESS_USERTYPE']=='1' AND ($_SESSION['ERP_SESS_ID']=='1' || $_SESSION['ERP_SESS_ID']=='2' || $_SESSION['ERP_SESS_ID']=='18' || $_SESSION['ERP_SESS_ID']=='83' || $_SESSION['ERP_SESS_ID']=='24' || $_SESSION['ERP_SESS_ID']=='3')) { // This Menu is set for only to Specific Users. ?>												
												<td><?php echo $fetch->fullname; ?></td> 
<?php } ?>
												<td><?php echo $fetch->ideas; ?></td>
												<td><?php echo $fetch->created_on; ?></td>
												<td><button id="comment<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Comments</strong></button></td> 
												
										</tr> 
<script>
// This Script is Dynamic Hide/Show for "Comment Box" Table.
$(document).ready(function(){
	$("#showcmnt<?php echo $fetch->id; ?>").hide();
	
    $("#comment<?php echo $fetch->id; ?>").click(function(){
        $("#showcmnt<?php echo $fetch->id; ?>").show();
    });
    $("#ccmnt<?php echo $fetch->id; ?>").click(function(){
        $("#showcmnt<?php echo $fetch->id; ?>").hide();
    });
});
</script>
										
										 <tr> 
										    <td colspan='5'>
												<table class="table table-striped" id="showcmnt<?php echo $fetch->id; ?>" border='5'>
												
												<tr>
												<td colspan='2'>
												<form name="startcmnt" method="post">
												
												<input type="hidden" name="cmntby" id="cmntby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" class="form-control" readonly>
												<input type="hidden" name="cmntby_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> <!-- ID For Who give the Comments -->
												<input type="hidden" name="cmnt_id" value="<?php echo $fetch->id; ?>"> <!-- ID For Who give the Comments -->
										
												<textarea name="comment" id="comment" class="form-control" rows="3"></textarea>
												<input type="submit" name="startcmnt" id="startcmnt" value="Put Comment" class="btn btn-success mr-2" style="margin-top:5px;">
												</form>
												</td>
												</tr>
												
												<tr> 
												<th>#</th> 
												<th>Comment By</th>
												<th>Comment</th> 
												<th>Reported Date</th>
												<th><button id="ccmnt<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>
												</th>
												</tr>
<?php		
$qry_chat = mysqli_query($con, "SELECT * FROM `task_commentbox` WHERE `status` = '1' AND `cmnt_id` =". $fetch->id." ORDER BY `id` ASC");
		 					
$p = 1;
	while($fch_chat = mysqli_fetch_object($qry_chat))
		{
?>	
												<tr> 
												<td><?php echo $p; ?></td> 
												<td><?php echo $fch_chat->cmntby; ?></td>
												<td><?php echo $fch_chat->comment; ?></td> 
												<td><?php echo $fch_chat->created_on; ?></td> 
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
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['iname']))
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
