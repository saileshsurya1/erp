<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Leave View: Suryam Group</title>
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
      <!-- JS CHECK on submit starts ###### -->
      <!-- JS CHECK on submit ends ##### -->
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
                   <h4 class="alert-success p-3">View Details</h4>
                 </div>
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="text-right">
                       <button onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs fw-bolder">Back to List</button>
                     </div>  
                 </div>
               </div>
               <?php    
                  $id = $_GET['view_id'];
                  $sql = mysqli_query($con,"SELECT * FROM  hr_leave_app x WHERE id='$id'");
                  $fetch = mysqli_fetch_object($sql);
                        //--------------------------Fetching data from emoployee service register.
                    $eid=$fetch->name;// Here eid means employ's mstr_emp table id.
                    
                    $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid'");
                    $res = mysqli_fetch_object($qry);
                    $a = $res->mstr_ref_id;
                    if($a == 0){
                  
                  $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,z.dept_name, k.lname, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid'");
                  $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                      
                    } else {
                      
                  $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,y.dept_head,z.dept_name, k.lname, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a'");
                  $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                  
                  
                    }
                    
                    //query to fetch master data
                  ?>
               <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h5 class="fw-bolder">Basic Info :-</h5>
                   </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel-body">
                    
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Name : </label>
                                 <?php echo $mstrdata->fullname; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Department : </label>
                                 <?php echo $mstrdata->dept_name; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Reporting Person : </label>
                                 <?php 
                                    $dhead = $mstrdata->reporting_person;
                                    $deph_name=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$dhead'");
                                    $deph_namers=mysqli_fetch_object($deph_name);
                                    echo $deph_namers->fullname;
                                     ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Location: </label>
                                 <?php
                                    echo $mstrdata->lname; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Leave Type : </label>
                                 <?php  echo $fetch->lv_type; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>From Date:  </label>
                                 <?php echo $fetch->from_date; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>To Date: </label>
                                 <?php echo $fetch->to_date; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Type: </label>
                                 <?php echo $fetch->type; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Leave Duration: </label>
                                 <?php echo $fetch->lv_duration; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Full Day: </label>
                                 <?php echo $fetch->fullday; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Half Day: </label>
                                 <?php echo $fetch->halfday; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Leave Balance: </label>
                                 <?php echo $fetch->lv_balance; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Total Leave Apply: </label>
                                 <?php echo $fetch->t_lv_apply; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>No. Of Paid Leave: </label>
                                 <?php echo $fetch->no_of_paid; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>No. Of Unpaid Leave: </label>
                                 <?php echo $fetch->no_of_unpaid; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Reason Of Leave: </label>
                                 <?php echo $fetch->res_of_lv; ?>
                              </div>
                           </div>
                        <!-- input here -->
                        <div class="clearfix"></div>
                        <h5 class="fw-bolder">Leave Applied:-</h5>
                        <div class="table-responsive">
                           <table class="table table-striped table-hover table-bordered tbl">
                              <tr>
                              <thead class="bg-primary">
                                 <th>Sl.No</th>
                                 <th>Date</th>
                                 <th>Full Day</th>
                                 <th>1sthalf</th>
                                 <th>2ndhalf</th>
                              </thead>
                              </tr>
                              <tbody>
                                 <?php
                                    $i = 1;
                                    $sql_applied = mysqli_query($con,"SELECT * FROM hr_chk_leave WHERE unique_id='$fetch->unique_id'");
                                    while($fetch_applied = mysqli_fetch_object($sql_applied)){
                                    ?> 
                                 <tr>
                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch_applied->dated;?></td>
                                    <td><?php echo $fetch_applied->fullday; if($fetch_applied->fullday !='' && $fetch_applied->cancel_status == '1'){echo"<b style='color:red;'>&nbsp&nbsp(Canceled)</b>";}?></td>
                                    <td><?php echo $fetch_applied->first_half;if($fetch_applied->first_half !='' && $fetch_applied->cancel_status == '1'){echo"<b style='color:red;'>&nbsp&nbsp(Canceled)</b>";}?></td>
                                    <td><?php echo $fetch_applied->second_half;if($fetch_applied->second_half !='' && $fetch_applied->cancel_status == '1'){echo"<b style='color:red;'>&nbsp&nbsp(Canceled)</b>";}?></td>
                                 </tr>
                                 <?php $i++;} ?>
                              </tbody>
                           </table>
                        </div>
                        <div>
                           <?php if($fetch->reject_msg != ''){ ?>
                           <label style="color:red;">Reason for Rejection : </label>
                           <div style="justify-content: center;"><?php echo $fetch->reject_msg;?></div>
                           <?php
                              }
                                ?>
                        </div>
                     </div>
                  </div>   
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script type="text/javascript"></script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>