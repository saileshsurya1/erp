<?php require_once('../../auth.php'); ?>
 <!-- ../../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['uid'])) // Delete query
{
$id = $_GET['uid'];
$del = "DELETE FROM `prj_store_dpr_work` WHERE `unique_id`=".$id;
$delsql = mysqli_query($con , $del);

$del1 = mysqli_query($con, "DELETE FROM `prj_store_dpr_remarks` WHERE `unique_id`=".$id);
$del2 = mysqli_query($con, "DELETE FROM `prj_store_dpr_pm` WHERE `unique_id`=".$id);

if($delsql) { $delmsg="Report Deleted Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Daily Report : Suryam Group</title>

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
                        <h4 class="page-header">Manage Daily Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <!-- <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD DAILY REPORT</button> -->
                                    <a href="dpr_check.php" class="btn btn-success btn-xs" style="visibility: hidden;">ADD DAILY REPORT</a> 
                                </span>
                                
                                <span style="float:right;">
                                <form name='search' method='get'>
                                    <input type='text' name='search_by' placeholder='Search Name' autocomplete='off' style="width:95px;" required>
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">
                                </form>
                                </span> 
                            <?php if(isset($_GET['search_by'])) { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="view_store_report.php"' class="btn btn-primary btn-xs">Refresh</button>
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
                                                <th>Report Date</th>
                                                <th>Having Work</th>
                                                <th>Status</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
// Pagination

$emplyID = array("1","2","16","215","90","392"); // Setting Up the user id's who gonna access this.

if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
    { 
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_store_dpr_work` where `status`='1'");
}else{
    $usid = $_SESSION['ERP_SESS_ID'];
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_store_dpr_work` where `report_submit_by` = $usid AND `status`='1'");
}
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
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
    
    $next = $showing_limit + 1;                 // Next page is page + 1
    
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
                if(isset($_GET['search_by'])) // For Search
                    {
                $search_by = mysqli_real_escape_string($con,$_GET['search_by']);
                $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
                $result = mysqli_query($con,"SELECT DISTINCT z.pname, x.id as viewid,x.dpr_value, x.approve,x.created_on as report_date,d.fullname FROM `prj_store_dpr_work` x , `prj_project` z, `mstr_emp` d WHERE x.report_submit_by = d.id AND x.project_id = z.id AND x.status ='1' AND (d.`fullname` LIKE '%$search_by%' OR z.`pname` LIKE '%$search_by%' OR x.`created_on` LIKE '%$search_by%') limit $start,$limit");

                    }
                else // For Normal
                    {


                    $emplyID = array("1","2","16","215","90","392"); // Setting Up the user id's who gonna access this.

                    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                                { 

                            //$pms = $_SESSION['ERP_SESS_ID'];
                            $test = "SELECT DISTINCT z.pname,x.unique_id, x.id as viewid,x.dpr_value, x.approve,x.created_on as report_date,d.fullname,y.`spname` FROM `prj_store_dpr_work` x , `prj_project` z, `mstr_emp` d,`prj_subproject` y WHERE x.report_submit_by = d.id AND x.project_id = z.id AND x.`sub_prj_id` = y.`id` AND x.status ='1' ORDER BY `report_date` DESC limit $start,$limit";
                            $result = mysqli_query($con,$test);
                        }
                        else{
                            $usid = $_SESSION['ERP_SESS_ID'];

                            $test = "SELECT DISTINCT z.`pname`,x.`unique_id`, x.`id` as viewid,x.`dpr_value`, x.`approve`,x.`created_on` as report_date,d.`fullname`, e.`pmid` as approval_id,y.`spname` FROM `prj_store_dpr_work` x , `prj_project` z, `mstr_emp` d , `prj_store_dpr_pm` e,`prj_subproject` y WHERE x.`unique_id` = e.`unique_id` AND x.`report_submit_by` = d.`id` AND x.`project_id` = z.`id` AND x.`sub_prj_id` = y.`id` AND x.`status` ='1' AND (x.`report_submit_by` = $usid OR e.`pmid` = $usid) ORDER BY `report_date` DESC limit $start,$limit";

                            $result = mysqli_query($con,$test);
                        }
                    }
                 // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
                    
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
            <td><?php echo $fetchp->report_date; ?></td>
            <td>
                <?php 
                    $dval = $fetchp->dpr_value;
                    if($dval == 'yes'){
                        echo "<b>Yes</b>";
                    }else if($dval == 'no'){
                        echo "<b>No</b>";
                    }else{
                        echo "<b>Store</b>";
                    } 
                ?>
            </td>
            <td>
                <?php
                    $approve = $fetchp->approve;
                    if($approve == '0'){
                        echo "<b style='color:orange;'>Pending</b>";
                    }
                    if($approve == '1'){
                        echo "<b style='color:green;'>Approved</b>";
                    }
                    if($approve == '2'){
                        echo "<b style='color:red;'>Cancelled</b>";
                    }
                ?>
            </td>
            <td>
                <a href="vw_store_dpr.php?id=<?php echo $fetchp->viewid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                <?php 
                    $emplyID = array("1","2","16","215","90"); // Setting Up the user id's who gonna access this.

                    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                        { ?>

                        <a href="view_store_report.php?uid=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a>
                            
                <?php } ?>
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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
