l<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Assign Dept & Sal: Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!-- Data tables-->
        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function () {
                //Pagination numbers
                $('#pro_id').DataTable({
                    "pagingType": "simple_numbers"
                });
            });
        </script>

        <style type="text/css">
            .modal-body {
                overflow-y: auto;
            }
        </style>

        <script type="text/javascript">
            if(window.history.replaceState){
                history.replaceState(null, null, window.location.href);
            }
        </script>

        <script>
            function showMsg(){
            	alert("No action has been taken on your generated request! Further request can be generated after some actions on this pending request from approving authority. Thank you...");
            }
        </script>

        <script>
            $(document).ready(function(){
                startclock ();
                $('[data-toggle="tooltip"]').tooltip();
            });
        </script>
    </head>

    <body>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;">Manage Increment</h4>
                        <?php if(isset($_GET['msg10'])){ echo $_GET['msg10']; } ?>
                         <a href="increment_allrequest.php" class="btn btn-warning btn-md active" style="border-radius:25px 0px;">ALL REQUEST</a> 
						<?php $a = mysqli_query($con, "SELECT COUNT(*) As `count` FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
							$Cftch = mysqli_fetch_object($a);
							if(in_array($_SESSION['ERP_SESS_ID'], array("312","74","24"))){?>						 
                         <a href="increment_hr_pendingreq.php" class="btn btn-info btn-xs" style="border-radius:25px 0px;" data-toggle="tooltip" title="No of Pending Approval-<?php echo $Cftch->count;?>">HR PENDING REQUEST</a>
						 
							<?php } $a = mysqli_query($con, "SELECT COUNT(*) As `count` FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='HR Approved' AND inc_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
							$Cftch = mysqli_fetch_object($a);
							if(in_array($_SESSION['ERP_SESS_ID'], array("312","74","1"))) { ?>						 
                         <a href="increment_sadmin_pendingreq.php" class="btn btn-info btn-xs" style="border-radius:25px 0px;" data-toggle="tooltip" title="No of Pending Approval-<?php echo $Cftch->count;?>">SADMIN PENDING REQUEST</a>
							<?php } ?>     
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
  
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" >
							<p id="msging"><?php if(isset($msg)) { ?>
							  <script>
							$(document).ready(function(){
								$("#msging").fadeOut(3000);
							});
							</script>
							<?php echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }?></p>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped w-100" id='pro_id' style="width:100%">
                                        <thead> 
                                            <tr> 
                                                <th>Sl.No</th>
                                                <th>Emp Name</th>
                                                <!--<th>Grade</th>-->
                                                <th>CTC</th> 
        									    <th>Increment Amount</th>
                                                <th>Position</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Consolidated</th>
                                                <th>PF</th>
            									<th>ESI</th>
            									<th>No. of Increment</th>
            									<th>Last Status</th>
                                                <th>Last Update Date</th>
            									<th>Operation</th>
                                            </tr> 
                                        </thead> 

                                        <tbody>
                                            <?php
                                            $result = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND `addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC");
                        					$i=1;
                                            while($fetchp = mysqli_fetch_object($result))
                                            {?>
                            				  <?php if($fetchp->inc_last_status_sadmin == "Pending" || $fetchp->inc_last_status_hr == "Pending") {?>
                                                <tr style="color:red;"> 
                                				  <?php } else{?>
                                				  <tr>
                                				  <?php } ?>

                                                    <td><?php echo $i; ?></td> 
                                                    <td>
                                						<?php 
                                						if($fetchp->ref_id != 0){
                                						echo $fetchp->emp_name; 
                                						} else{
                                							$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id='$fetchp->emp_name'");
                                							$ftchres = mysqli_fetch_object($ftchqry);
                                							echo $ftchres->fullname;
                                						}?>
                        						    </td>
                                                    <!--<td><?php //echo $fetchp->grade_name; ?> </td>-->
                                                    <td>&#8377; <?php echo $fetchp->total_ctc; ?></td>
                            						<td>&#8377; <?php
                                						if($fetchp->inc_increment == ''){
                                						 echo "0";	
                                						} else {
                                						echo $fetchp->inc_increment; 
                                						}?>
                                                    </td>
                            						<td><?php echo $fetchp->position; ?></td>
                                                    <td><?php echo $fetchp->dept_name; ?></td>
                            						<td><?php echo $fetchp->lname; ?></td>
                                                    <td><?php echo $fetchp->consolidated_or_not; ?></td>
                            						<td><?php echo $fetchp->pf; ?></td>
                            						<td><?php echo $fetchp->esi; ?></td>
                            						<td><?php echo $fetchp->inc_number_of_increment; ?></td>
                            						<td>
                                						<b>
                                						<i style="color:orange;">
                                						<?php 
                                						if($fetchp->inc_final_status == 'Pending'){
                                							echo "Raised";
                                						} else {
                                							echo $fetchp->inc_final_status;
                                						}?>
                                						</i>
                                						</b>
                            						</td>
                                                    <td><?php echo $fetchp->inc_last_updt_dt; ?></td>
                                                    <td nowrap>
                            						    <?php if($fetchp->inc_last_status_hr != 'Pending' && $fetchp->inc_last_status_sadmin != 'Pending'){
                                                        //echo $fetchp->old_or_new;
                                                        //echo $fetchp->emp_name;
                                                        ?>
                            							<button onclick="window.location.href='increment_assign_fields.php?assignid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new=='old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";}?>'" class="btn btn-danger btn-xs">Assign</button>

                            							<?php } else {?>
                            							<button onClick="showMsg();" class="btn btn-success" class="">Assigned</button>
                            							<?php } ?>
                            							
                            							<?php if($fetchp->inc_last_status_hr == 'Pending') { ?>
                            							<button onclick="window.location.href='increment_assign_fields_edit.php?editid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>'" class="btn btn-warning btn-xs mb-1" data-toggle="tooltip" title="Edit Before Approval/Rejection!">Edit</button>
                            						    <?php } ?>
                            							<button onclick="window.location.href='increment_assign_fields_view.php?viewid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>'" class="btn btn-primary btn-xs" data-toggle="tooltip" title="View Details">View</button>
                            						</td>
                                                </tr>
                                            <?php 
                                            $i++; 
                                            } ?>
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>

    </body>
</html>
