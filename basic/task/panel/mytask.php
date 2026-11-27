<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

		
<?php  // For Chat Box Query
if(isset($_POST['startchat'])) // Add Query
{ 
$chatby = $_POST['chatby'];
$chatby_id = $_POST['chatby_id'];
$task_id = $_POST['task_id'];
$message = mysqli_real_escape_string($con,$_POST['message']);

$created_on = date('Y-m-d H:i:s');

$inqry="INSERT INTO `task_chatbox` (`chatby_id`, `chatby`, `task_id`, `message`, `created_on`, `status`) VALUES 
('$chatby_id', '$chatby', '$task_id', '$message', '$created_on', '1')";

$sql = mysqli_query($con , $inqry);
	            
if($sql) 
{ 
$msg="<p style='color:#1c920a;'><strong>Chat Sent Successfully...</strong></p>";
}
}
?>	


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Task To Me : Suryam Group</title>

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
/*
$(document).ready(function(){
	
$("#startchat").click(function(){
	
var message = $("#message").val();

// Checking for Blank Fields.

if( message ==''){
$('#message').css("border","2px solid #ec1313");
alert("Give Your Work Update");
$('#message').focus();
return false;
}

else {
	return true;
}

});
});
*/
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
					    <h4 class="page-header">Task To Me</h4>
						
                    </div>
                    <!-- /.col-lg-12 --> <?php if(isset($msg)) { echo $msg; } ?>
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="taskassign.php"' class="btn btn-success btn-xs" style="font-weight: bold;">TASK ASSIGN</button>
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='tname' placeholder='Search Task' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['tname']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mytask.php"' class="btn btn-primary btn-xs">Refresh</button>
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
												<th>Task By</th>
												<th>Task To</th>
												<th>Project Name </br>[Sub-Project]</th> 
												<th>Task [ID] Name</th>
												<th>Start Date</th> 
												<th>Complete Date</th> 
												<th>Priority</th> 
												<th>Status</th>
												<th colspan='2'>Reporting</th>
												<th>&nbsp;</th> 
											</tr> 
										</thead> 
                                        <tbody>

<?php
// Pagination
    
   // $query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `task_task_to` x, `task_task` y where y.`status`='1' AND y.`p_status` IN (1,2,3,6) AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id` = ".$_SESSION['ERP_SESS_ID']);
	
	$query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `task_task_to` x, `task_task` y where y.`status`='1' AND y.`p_status` IN (1,2,3,6) AND x.taskto_match_id = y.taskto_match_id AND  x.`taskto_id` !=y.`taskby_id` AND x.`taskto_id` = ".$_SESSION['ERP_SESS_ID']);
	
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
	
		if(isset($_GET['tname'])) // For Search
                 {
	        
				$tname = mysqli_real_escape_string($con,$_GET['tname']); // Prevent SQL-Injection
			   	$result = mysqli_query($con,"SELECT x.*, y.taskto_match_id FROM `vw_task` x, `task_task_to` y WHERE (x.`task` LIKE '%$tname%' OR x.`id` LIKE '%$tname%') and x.taskto_match_id = y.taskto_match_id AND y.`taskto_id` !=x.`taskby_id` AND y.taskto_id = ".$_SESSION['ERP_SESS_ID']." AND x.p_status IN (1,2,3,6) ORDER BY `id` DESC");
		
                 }
				 else // For Normal
				  {
	
        $result = mysqli_query($con,"SELECT x.*, y.taskto_match_id FROM `vw_task` x, `task_task_to` y WHERE x.taskto_match_id = y.taskto_match_id AND y.`taskto_id` !=x.`taskby_id` AND y.taskto_id = ".$_SESSION['ERP_SESS_ID']." AND x.p_status IN (1,2,3,6) ORDER BY `id` DESC limit $start,$limit");
				  } 
				  
			$total_results = mysqli_num_rows($result);
		
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="No Active Task(s) Found";
		}
	 
$i=$start;
    while($fetch=mysqli_fetch_object($result))
	    {
?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo $fetch->fullname; ?></td>
												<td style="width:145px">
												<?php		
												$qry_taskto = mysqli_query($con, "SELECT x.*,y.fullname FROM `task_task_to` x, `mstr_emp` y where x.taskto_id = y.id AND x.taskto_id != ".$fetch->taskby_id." AND x.taskto_match_id = ". $fetch->taskto_match_id);
												
												$j = 1;
													while($fch_taskto = mysqli_fetch_object($qry_taskto))
														{
															echo $j.") ".$fch_taskto->fullname. "</br>";		
													$j++;	}
												?>											
												</td>
												<td><?php echo $fetch->pname; ?> </br>[<?php echo $fetch->spname;?>]</td> 
												<td><?php echo '['.$fetch->id.'] '; ?><?php echo $fetch->task; ?></td>
												<td><?php echo $fetch->sdate; ?></td> 
												<td><?php echo $fetch->cdate; ?></td> 
												<td><?php echo $fetch->priority; ?></td> 
												<td><?php echo $fetch->sname; ?></td> 
												<td><button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>Track</strong></button></td>
												<td><button id="message<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>ChatBox</strong></button></td> 
												<td>
													<button onClick='javascript:window.open("frwdtask.php?id=<?php echo $fetch->id; ?>&matchid=<?php echo $fetch->taskto_match_id; ?>&taskby_id=<?php echo $fetch->taskby_id; ?>", "_self", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-warning btn-xs"><strong>Forward Task</strong></button>
												</td>
										</tr> 
										
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
	$("#showtrack<?php echo $fetch->id; ?>").hide();
	
    $("#track<?php echo $fetch->id; ?>").click(function(){
        $("#showtrack<?php echo $fetch->id; ?>").show();
    });
    $("#ctrack<?php echo $fetch->id; ?>").click(function(){
        $("#showtrack<?php echo $fetch->id; ?>").hide();
    });
});
</script>


<?php
if($fetch->p_status==1 || $fetch->p_status==3 || $fetch->p_status==6)
{
	$color = "#009933";
}
if($fetch->p_status==2)
{
	$color = "#cca300";
}
if($fetch->p_status==4 || $fetch->p_status==5)
{
	$color = "#800000";
}
?> 										
									    <tr> 
										    <td colspan='12'>
												<table class="table table-striped" id="showtrack<?php echo $fetch->id; ?>" border='5' bordercolor="<?php echo $color; ?>">
												<tr> 
												<th>#</th> 
												<th>Report By</th>
												<th>Work Update</th> 
												<th>Remark</th>
												<th>Attachment</th>
												<th>Status</th>
												<th>Reported Date</th>
												<th><button onClick='javascript:window.open("report2task.php?id=<?php echo $fetch->id; ?>&matchid=<?php echo $fetch->taskto_match_id; ?>&taskby_id=<?php echo $fetch->taskby_id; ?>&page=mytask", "_self", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-primary btn-xs"><strong>Add Reporting</strong></button>
												</th>	
												<th><button id="ctrack<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
												</tr>
<?php		
$qry_wkup = mysqli_query($con, "SELECT x.*,y.sname FROM `task_task_updates` x,`mstr_status` y  WHERE x.pstatus = y.id AND x.task_id = ". $fetch->id." ORDER BY x.`id` ASC");
		 					
$k = 1;
	while($fch_wkup = mysqli_fetch_object($qry_wkup))
		{
?>	
												<tr> 
												<td><?php echo $k; ?></td> 
												<td><?php echo $fch_wkup->rptby; ?></td>
												<td><?php echo $fch_wkup->wupdate; ?></td> 
												<td><?php echo $fch_wkup->remarks; ?></td>
												<td><a href="downRattach.php?taskid=<?php echo $fetch->id; ?>&&download_file=<?php echo $fch_wkup->filename; ?>"><?php echo $fch_wkup->filename; ?></a></td>
												<td><?php echo $fch_wkup->sname; ?></td>
												<td><?php echo $fch_wkup->created_on; ?></td> 
												<td>&nbsp;</td>
												<td>&nbsp;</td>												
												</tr>
												
<?php $k++; }	?>
												</table> 
											</td>			
										</tr> 	
										
<script>
// This Script is Dynamic Hide/Show for "Message Box" Table.
$(document).ready(function(){
	$("#showmsg<?php echo $fetch->id; ?>").hide();
	
    $("#message<?php echo $fetch->id; ?>").click(function(){
        $("#showmsg<?php echo $fetch->id; ?>").show();
    });
    $("#cmessage<?php echo $fetch->id; ?>").click(function(){
        $("#showmsg<?php echo $fetch->id; ?>").hide();
    });
});
</script>
										
										
										 <tr> 
										    <td colspan='12'>
												<table class="table table-striped" id="showmsg<?php echo $fetch->id; ?>" border='5' bordercolor="<?php echo $color; ?>">
												
												<tr>
												<td colspan='2'>
												<form name="startchat" method="post">
												
												<input type="hidden" name="chatby" id="chatby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" class="form-control" readonly>
												<input type="hidden" name="chatby_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> <!-- ID For Who give the Task Report -->
												<input type="hidden" name="task_id" value="<?php echo $fetch->id; ?>"> <!-- ID For Who give the Task Report -->
										
												<textarea name="message" id="message" class="form-control" rows="3" required></textarea>
												<input type="submit" name="startchat" id="startchat" value="Start Chat" class="btn btn-success mr-2" style="margin-top:5px;">
												</form>
												
												</td>
												</tr>
												
												<tr> 
												<th>#</th> 
												<th>Message By</th>
												<th>Message</th> 
												<th>Reported Date</th>
										<!--		<th><button onClick='javascript:window.open("startchat.php?id=<?php //echo $fetch->id; ?>", "_blank", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-primary btn-xs"><strong>Start Chat</strong></button>
												</th>	-->
												<th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>
												</th>
												</tr>
<?php		
$qry_chat = mysqli_query($con, "SELECT * FROM `task_chatbox` WHERE `status` = '1' AND `task_id` =". $fetch->id." ORDER BY `id` ASC");
		 					
$p = 1;
	while($fch_chat = mysqli_fetch_object($qry_chat))
		{
?>	
												<tr> 
												<td><?php echo $p; ?></td> 
												<td><?php echo $fch_chat->chatby; ?></td>
												<td><?php echo $fch_chat->message; ?></td> 
												<td><?php echo $fch_chat->created_on; ?></td> 
										<!--		<td>&nbsp;</td> -->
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
 if(!isset($_GET['tname']))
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
