<?php //require_once('../auth.php'); ?>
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
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder">Manage Leave Assignment</h4>
                  </div>
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                     <a href="assign_leave_allrequest.php" style="border-radius:25px 0px;" class="btn btn-warning btn-md active">ALL REQUEST</a> 
                     <?php 
                        $a = mysqli_query($con, "SELECT COUNT(*) As `count` FROM `hr_employee_service_register_demo` WHERE apprv_rcnt_status = 'Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
                        $Cftch = mysqli_fetch_object($a);
                        ?>                       
                     <a href="assign_leave_pendingreq.php" class="btn btn-info btn-xs" style="border-radius:25px 0px;" data-toggle="tooltip" title="No of Pending Approval-<?php echo $Cftch->count;?>">PENDING REQUEST</a> 
                  </div>
              </div>

               <div class="row"> 
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading" >
                           <p id="msging">
                              <?php if(isset($msg)) { ?>
                              <script>
                                 $(document).ready(function(){
                                     $("#msging").fadeOut(3000);
                                 });
                              </script>
                              <?php echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }?>
                           </p>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped w-100" id='pro_id'>
                                 <thead>
                                    <tr>
                                       <th>Sl.No</th>
                                       <th>Emp Name</th>
                                       <!--<th>Grade</th>-->
                                       <th>Joining Date</th>
                                       <th>CTC</th>
                                       <!--<th>Basic</th>
                                       <th>Hra</th>
                                       <th>Ca</th>
                                       <th>Ma</th>-->
                                       <th>Position</th>
                                       <th>Department</th>
                                       <th>Location</th>
                                       <th>Consolidated</th>
                                       <th>Leave Balance</th>
                                       <th>Date</th>
                                       <th>Last Status</th>
                                       <th>Last Update Date</th>
                                       <th>Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $result = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_demo` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND `addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC");
                                    $i=1;
                                    while($fetchp = mysqli_fetch_object($result))
                                    {?>
                                       <?php 
                                       if($fetchp->apprv_rcnt_status == "Pending") {?>
                                       <tr style="color:red;"> 
                                       <?php 
                                       }
                                       else{?>
                                    <tr>
                                       <?php 
                                       } ?>  
                                       <td><?php echo $i; ?></td>
                                       <td>
                                          <?php 
                                          if($fetchp->ref_id != 0){
                                             echo $fetchp->emp_name; 
                                          }
                                          else{
                                             $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id='$fetchp->emp_name'");
                                             $ftchres = mysqli_fetch_object($ftchqry);
                                             echo $ftchres->fullname;
                                          }?>
                                       </td>
                                       <!--<td><?php //echo $fetchp->grade_name; ?></td>-->
                                       <td><?php echo $fetchp->date_of_joining; ?></td>
                                       <td> &#8377;<?php echo $fetchp->total_ctc; ?></td>
                                       <!--<td><?php //echo $fetchp->basic;?> </td>
                                       <td><?php //echo $fetchp->hra;?> </td>
                                       <td><?php //echo $fetchp->ca;?> </td>
                                       <td><?php //echo $fetch->ma;?> </td>-->
                                       <td><?php echo $fetchp->position; ?></td>
                                       <td><?php echo $fetchp->dept_name; ?></td>
                                       <td><?php echo $fetchp->lname; ?></td>
                                       <td><?php echo $fetchp->consolidated_or_not; ?></td>
                                       <td><?php echo $fetchp->lv_blnc; ?></td>
                                       <td><?php echo $fetchp->entrydt; ?></td>
                                       <td>
                                          <?php 
                                          if($fetchp->apprv_rcnt_status == 'Pending'){
                                             echo "Raised";
                                          } else {
                                             echo $fetchp->apprv_rcnt_status;
                                          }?>
                                       </td>
                                       <td><?php echo $fetchp->last_updated_dt; ?></td>
                                       <td>
                                          <?php 
                                          if($fetchp->location_id != '1'){
                                          if($fetchp->apprv_rcnt_status != 'Pending' || $fetchp->apprv_rcnt_status == ''){?>
                                          <button onclick="window.location.href='assign_fields.php?assignid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>'" class="btn btn-danger btn-xs" class="">Assign</button>
                                          <?php } 
                                             else {?>
                                          <button onClick="showMsg();" class="btn btn-success btn-sm" class="">Assigned</button>
                                          <?php }} ?>
                                          <?php if($fetchp->apprv_rcnt_status == 'Pending') { ?>
                                          <button onclick="window.location.href='assign_fields_edit.php?editid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>'" class="btn btn-warning btn-xs mb-1" data-toggle="tooltip" title="Edit Before Approval/Rejection!">Edit</button>
                                          <?php } ?>
                                          <button onclick="window.location.href='assign_fields_view.php?viewid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>'" class="btn btn-primary btn-xs" data-toggle="tooltip" title="View Details" class="">View</button>
                                       </td>
                                    </tr>
                                    <?php 
                                    $i++; 
                                    } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>  
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- jQuery -->

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>