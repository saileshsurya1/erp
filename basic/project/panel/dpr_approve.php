<?php require_once('../../auth.php'); ?>
 <!-- ../../authadmin.php Set This Page For Only Admin Accessible --> 
<?php 
    require_once('../../config.php'); 
    $report = $_SESSION['ERP_SESS_FULLNAME'];
?>

<?php 
    if (isset($_GET['uid'])) { // This one for Approval 
        
        $uid = $_GET['uid'];
        $appupd = mysqli_query($con,"UPDATE `prj_dpr_work` SET `approve` = '1' WHERE `unique_id` =".$uid);
        $appupd = mysqli_query($con,"UPDATE `prj_dpr_approval` SET `approve` = '1' WHERE `unique_id` =".$uid);
        $msg = "DPR Approved Successfully.";
    }
    //if (isset($_GET['uiid'])) { // This one for Approval
        
       // $uid = $_GET['uiid'];
        
   // }

    if(isset($_POST['cancel_reason'])){

        $unid = $_POST['unq_id'];
        $resn = $_POST['reason'];
        $canceled_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');

        $ins = mysqli_query($con, "INSERT INTO `prj_dpr_cancel` (`canceled_by`,`reason`,`unique_id`,`created_on`) VALUES('$canceled_by','$resn','$unid','$created_on')");
        //echo "INSERT INTO `prj_dpr_cancel` (`canceled_by`,`reason`,`unique_id`,`created_on`) VALUES(`$canceled_by`,`$resn`,`$unid`,`$created_on`)";
        $appupd = mysqli_query($con,"UPDATE `prj_dpr_work` SET `approve` = '2' WHERE `unique_id` =".$unid);
        $appupd = mysqli_query($con,"UPDATE `prj_dpr_approval` SET `approve` = '2' WHERE `unique_id` =".$unid);
        $msg = "DPR Canceled Successfully.";
    }
?>

<?php
    if(isset($_GET['id'])) // Delete query
    {
        $id = $_GET['id'];
        $del="UPDATE `prj_dpr_work` SET `status`='0' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
        if($delsql) { $delmsg="Report Deleted Successfully."; }
    }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Pending Daily Report : Suryam Group</title>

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
 

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Pending DPR Approvals</h4>
                    </div>
                    <h5><?php 
                    if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
                ?></h5>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="visibility: hidden;"></button> 
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='report_submit_by' placeholder='Search Name' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span> 
							<?php if(isset($_GET['report_submit_by']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="dpr_approve.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span> 
							<?php } ?>
								
                            </div>
                            

                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>Sl.no</th>
                                                <th>Report Submitted By</th>
                                                <th>Cost Center</th>
                                                <th>Sub Project</th>
                                                <th>Having Work</th>
                                                <th>Report Date</th>
                                                <th>Operations</th>  
											</tr> 
										</thead> 
                                        <tbody>


<?php
// Pagination
    $pm = $_SESSION['ERP_SESS_ID'];
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_dpr_approval` where `pmid` = $pm AND `status`='1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
	//echo $total_pages;
    $limit = 50;                                 // How many items to show per page
    
	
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
    
				if(isset($_GET['report_submit_by'])) // For Search
					{
	        	$report_submit_by = mysqli_real_escape_string($con,$_GET['report_submit_by']);
                $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
			   	$result = mysqli_query($con,"SELECT x.id as viewid, x.*,x.created_on as report_date,d.fullname,a.`pname`,c.`spname` FROM `prj_dpr_work` x , `prj_dpr_pm` y, `mstr_emp` d, `prj_dpr_approval` b, `prj_dpr_subwork` z, `prj_project` a, `prj_subproject` c WHERE d.`fullname` LIKE '%$report_submit_by%' AND y.pmid = $pm AND b.pmid = $pm AND x.`unique_id` = z.`unique_id` AND z.`project_name` = a.`id` AND z.`sub_prj_id` = c.`id` AND x.`unique_id` = y.`unique_id` AND x.report_submit_by = d.id AND x.status ='1' AND x.approve = '0' AND x.`unique_id` = b.`unique_id` ORDER BY report_date DESC limit $start,$limit"); 

					}
				else // For Normal
					{
                        $pm = $_SESSION['ERP_SESS_ID'];
                        $test = "SELECT x.`id` as viewid, x.*,x.`created_on` as report_date,d.`fullname`,a.`pname`,c.`spname` FROM `prj_dpr_work` x , `prj_dpr_pm` y, `mstr_emp` d, `prj_dpr_approval` b, `prj_dpr_subwork` z, `prj_project` a, `prj_subproject`c WHERE y.`pmid` = $pm AND b.`pmid` = $pm AND x.`unique_id` = z.`unique_id` AND z.`project_name` = a.`id` AND z.`sub_prj_id` = c.`id` AND x.`unique_id` = y.`unique_id` AND x.`report_submit_by` = d.`id` AND x.`status` ='1' AND x.`approve` = '0' AND x.`unique_id` = b.`unique_id` ORDER BY report_date DESC limit $start,$limit";

                        $result = mysqli_query($con,$test);
				    }
                // else{

                //     $pm = $_SESSION['ERP_SESS_ID'];
                //     $test = "SELECT x.id as viewid, x.*,x.created_on as report_date,d.fullname FROM `prj_store_dpr_work` x , `prj_store_dpr_pm` y, `mstr_emp` d, `prj_dpr_approval` b WHERE y.pmid = $pm AND b.pmid = $pm AND x.`unique_id` = y.`unique_id` AND x.report_submit_by = d.id AND x.status ='1' AND x.approve = '0' AND x.`unique_id` = b.`unique_id` limit $start,$limit";

                //     $result = mysqli_query($con,$test);
                // }

					
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found
		{
			$Error_message="NO RECORDS FOUND.";
		}
                
	 
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
	    {
?>
	        <tr>
				<td><?php echo $i; ?></td> 
                <td><?php echo $fetchp->fullname; ?></td>
                <td><?php echo $fetchp->pname; ?></td>
                <td><?php echo $fetchp->spname; ?></td>
                <td>
                    <?php 
                        $dval = $fetchp->dpr_value;
                        if($dval == 'yes'){
                            echo "<b>Yes</b>";
                        }else{
                            echo "<b>No</b>";
                        } 
                    ?>
                </td>
                <td><?php echo $fetchp->report_date; ?></td>
				<td nowrap>
                    <a href="view_daily_report.php?id=<?php echo $fetchp->viewid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                    <a href="?uid=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>

                    <button class="btn btn-danger btn-xs" id="cancel<?php echo $fetchp->unique_id;?>"><b>Cancel</b></button>
				</td>
			</tr>
            <tr>
                <td colspan="7">
                    <table>
                        <form action="?uiid=<?php echo $fetchp->unique_id;?>" method="POST">
                            <div class="col-lg-12" id="displayreason<?php echo $i; ?>" style="display: none;">
                                <div class="col-lg-8">
                                    <textarea name="reason" id="reason" class="form-control" placeholder="Enter the Reason for Cancel" style="width: 200px;"></textarea>
                                </div>

                                <input type="hidden" name="unq_id" id="unq_id" class="form-control" value="<?php echo $fetchp->unique_id; ?>">
                                <div class="col-lg-4" style="width: 10%;margin-left: -420px;">
                                    <input type="submit" name="cancel_reason" class="form-control btn btn-primary btn-xs" required value="Submit">
                                </div>   
                            </div>
                        </form>
                    </table>
                </td>
            </tr>

<script>
    $("#cancel<?php echo $fetchp->unique_id;?>").click(function(){
        $("#displayreason<?php echo $i; ?>").toggle();
    });
</script>

            
                                        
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
 if(!isset($_GET['report_submit_by']))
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
