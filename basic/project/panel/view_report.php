<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['uid'])) // Delete query
{
$id = $_GET['uid'];
$del = "DELETE FROM `prj_dpr_work` WHERE `unique_id`=".$id;
$delsql = mysqli_query($con , $del);

$del1 = mysqli_query($con, "DELETE FROM `prj_dpr_subwork` WHERE `unique_id`=".$id);
$del2 = mysqli_query($con, "DELETE FROM `prj_dpr_site_issue` WHERE `unique_id`=".$id);
$del3 = mysqli_query($con, "DELETE FROM `prj_dpr_sitepic` WHERE `unique_id`=".$id);
$del4 = mysqli_query($con, "DELETE FROM `prj_dpr_pm` WHERE `unique_id`=".$id);
$del5 = mysqli_query($con, "DELETE FROM `prj_dpr_material` WHERE `unique_id`=".$id);
$del6 = mysqli_query($con, "DELETE FROM `prj_dpr_expense` WHERE `unique_id`=".$id);
$del7 = mysqli_query($con, "DELETE FROM `prj_dpr_approval` WHERE `unique_id`=".$id);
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

        

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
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
          $('#proid').DataTable();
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
                                    <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> 
								</span>
								
								
								
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="proid">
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

				


                    $emplyID = array("1","2","16","215","8","74","90","392"); // Setting Up the user id's who gonna access this.

                    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                                { 

                            //$pms = $_SESSION['ERP_SESS_ID'];
                            $test = "SELECT DISTINCT z.pname,x.unique_id, x.id as viewid,x.dpr_value, x.approve,x.created_on as report_date,d.fullname, f.spname FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_project` z, `mstr_emp` d, `prj_subproject` f WHERE x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.sub_prj_id = f.id AND x.status ='1' ORDER BY x.`id` DESC ";
                            $result = mysqli_query($con,$test);
                        }
                        else{
                            $usid = $_SESSION['ERP_SESS_ID'];
                            // $test = "SELECT x.id as viewid, x.approve,x.created_on as report_date,d.fullname FROM `prj_dpr_work` x , `mstr_emp` d WHERE x.report_submit_by = $usid AND x.report_submit_by = d.id AND x.status ='1' limit $start,$limit";

                            $test = "SELECT DISTINCT z.pname,x.unique_id, x.id as viewid,x.*,x.created_on as report_date,d.fullname, e.pmid as approval_id, f.spname FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_project` z, `mstr_emp` d , `prj_dpr_pm` e, `prj_subproject` f, `prj_coordntr_assign` g, `prj_order` h WHERE x.unique_id = e.unique_id AND x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.sub_prj_id = f.id AND x.status ='1' AND g.`project_id` = h.`id` AND h.project_name = z.id AND (x.report_submit_by = $usid OR e.pmid = $usid OR g.coordntr_id=$usid) ORDER BY x.`id` DESC ";

                            

                            $result = mysqli_query($con,$test);
                        }
                    
                 // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
				
				
					
		
	 
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
	    {
?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
                                                <td><?php echo $fetchp->fullname; ?></td>
                                                <td>
                                                    <?php echo $fetchp->pname; ?>
                                                </td>
                                                <td>
                                                    <?php echo $fetchp->spname; ?>
                                                </td>
                                                <td><?php echo $fetchp->report_date; ?></td>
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
                                                <td>
                                                    <?php

                                                    $apv_st = mysqli_query($con,"SELECT approve FROM prj_dpr_approval WHERE unique_id = '$fetchp->unique_id' ");
                                                    $ftch_apv = mysqli_fetch_object($apv_st);

                                                    $approve = $ftch_apv->approve;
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
												<td nowrap>
                                                    <a href="view_daily_report.php?id=<?php echo $fetchp->viewid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                    <?php 
                        $emplyID = array("1","2","16","215","90"); // Setting Up the user id's who gonna access this.

                        if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                                { ?>

							<a href="view_report.php?uid=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a>
                            
                    <?php } ?>
												</td>
										</tr> 
<?php $i++; } ?>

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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
