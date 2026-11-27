<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php 
    require_once('../../config.php'); 
    $report = $_SESSION['ERP_SESS_FULLNAME'];
?>

<?php 
    if (isset($_GET['uid'])) { // This one for Approval 
        
        $uid = $_GET['uid'];
        $apv_id = $_SESSION['ERP_SESS_ID'];
        $approval_date = date('Y-m-d H:i:s');
        $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '1', `approved_by` = $apv_id, `approval_date` = '$approval_date' WHERE `unique_id` =".$uid);
        $msg = "Requisition Approved Successfully.";

        include_once('Telegram/server/ReqApvTlgrm.php'); // Telegram Notification
    }
    if (isset($_GET['uiid'])) { // This one for Cancel 
        
        $uid = $_GET['uiid'];
        $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '2' WHERE `unique_id` =".$uid);
        $delsite = mysqli_query($con,"DELETE FROM `prj_requisition_sites` WHERE `unique_id` = '$uid'");
        $delsite1 = mysqli_query($con,"DELETE FROM `prj_requisition` WHERE `unique_id` = '$uid'");
        $delsite2 = mysqli_query($con,"DELETE FROM `prj_requisition_bom` WHERE `unique_id` = '$uid'");
        $msg = "Requisition Canceled Successfully.";
    }
?>

<?php
    if(isset($_GET['id'])) // Delete query
    {
        $id = $_GET['id'];
        $del="UPDATE `prj_requisition` SET `status`='0' WHERE `id`=".$id;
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
       

        <title>Pending Requisition Approval : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        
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
                        <h4 class="page-header">Pending Requisition Approvals</h4>
                    </div>
                    <h5><?php 
                    if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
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
                                <span> 
                                    <a href="req_approve.php" class="btn btn-info btn-xs "><b>EPC Requisitions</b></a>  
                                    <a href="ofc_req_approve.php" class="btn btn-default btn-md active"><b>Office Requisitions</b></a>
                                </span>
                                <span>
                                    <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="visibility: hidden;"></button> 
                                </span>
                                
                                <span style="float:right;">
                                <!-- <form name='search' method='get'>
                                    <input type='text' name='project_name' placeholder='Search Name' autocomplete='off' style="width:95px;" required>
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">
                                </form> -->
                                </span> 
                            <?php if(isset($_GET['project_name']))  { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="req_approve.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span> 
                            <?php } ?>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="req">
                                        <thead> 
                                            <tr> 
                                                <th>Sl.no</th>
                                                <th>Requisition No</th>
                                                <th>Placed By</th>
                                                <th>Project Name</th>
                                                <th>Sub Project</th>
                                                <th>Billing Milestone</th>
                                                <th>Placed Date</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php

                if(isset($_GET['project_name'])) // For Search
                    {
                $project_name = mysqli_real_escape_string($con,$_GET['project_name']);
                
                $result = mysqli_query($con,"SELECT x.*,y.fullname,z.pname,c.spname,d.sub_bms FROM `prj_requisition` x, `mstr_emp` y, `prj_project` z, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE z.`pname` LIKE '%$project_name%' AND x.unique_id = a.unique_id AND a.approve = '0' AND x.placed_by = y.id AND x.project_name = z.id AND x.sp_id = c.id AND x.sub_work = d.id AND x.`project_type` = 'Office' AND x.status='1'");
                    }
                else // For Normal
                    {
                        
                        $test = "SELECT x.*,y.fullname,z.pname,c.spname,d.sub_bms FROM `prj_requisition` x, `mstr_emp` y, `prj_project` z, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE x.unique_id = a.unique_id AND a.approve = '0' AND x.placed_by = y.id AND x.project_name = z.id AND x.sp_id = c.id AND x.sub_work = d.id AND x.`project_type` = 'Office' AND x.status='1'";

                        $result = mysqli_query($con,$test);
                        
                 // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
                
                }
                    
        
     
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
        {
?>
            <tr>
                <td><?php echo $i; ?></td> 
                <td><?php echo $fetchp->reqno; ?></td>
                <td><?php echo $fetchp->fullname; ?></td>
                <td><?php echo $fetchp->pname; ?></td>
                <td><?php echo $fetchp->spname; ?></td>
                <td><?php echo $fetchp->sub_bms; ?></td>
                
                <td><?php echo $fetchp->created_on; ?></td>
                <td>
                    <a href="view_office_req.php?id=<?php echo $fetchp->id; ?>&uni_id=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
    <?php 
      //$prjID = array("1","2","215","216","219","203","90","16","226","83","74"); // Setting Up the user id's who gonna access this.
    // $prjID = array("1","2","12","42","74");

      // if (in_array($_SESSION['ERP_SESS_ID'], $prjID)) {
    ?>
                    <!-- <a href="?uid=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a> -->
    <?php //} ?>
                    <!-- <a href="?uiid=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Cancel?');"><b>Cancel</b></a> -->
                    <!-- <a href="edit_receipt.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                    <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
                </td>
            </tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>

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
<script>
    $(document).ready(function(){
        $('#req').DataTable();
    });
</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
