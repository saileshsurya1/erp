<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
   if(isset($_GET['id'])){
   
   $id=$_GET['id'];
   
   $query= mysqli_query($con, "SELECT x.*,y.fullname, l.lname, d.dept_name FROM `hr_outstation_duty` x, `mstr_emp` y, `hr_location` l, `hr_department` d Where x.`p_name`=y.`id` AND x.`location_id`=l.`id` AND x.`dept_id`= d.`id` AND x.`id`='$id'");
   
   $fetch = mysqli_fetch_object($query);
   
   //echo $result
   }
   
   ?>  
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Details: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
          <!-- Social Buttons CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
       <!--------------Clock----------->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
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
                     <div class="float-left">
                        <h5 class="fw-bolder">Basic info:-</h5>
                     </div>
                     <div class="float-right">
                        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs fw-bolder">Back List</button>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                     <div class="form-row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="personname">Name: </label>
                                 <?php echo $fetch->fullname; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="cost_center">Department: </label>
                                 <?php echo $fetch->dept_name; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="Location">Reporting Authority: </label>
                                 <?php
                                    $results = mysqli_query($con,"SELECT y.`fullname` FROM `hr_outstation_duty` x, `mstr_emp` y, `hr_employee_service_register` z WHERE x.emp_srvc_reg_id=z.id AND y.id=z.reporting_person AND x.emp_srvc_reg_id = '$fetch->emp_srvc_reg_id'");
                                    
                                    $fetchs = mysqli_fetch_object($results);
                                    
                                    echo $fetchs->fullname; 
                                    
                                    ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="od_type">OD Type: </label>
                                 <?php echo $fetch->od_type; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="whr_to_visit">Where to Visit: </label>
                                 <?php echo $fetch->whr_to_visit; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="purpose_of_wrk_detail">Purpose/Work Details: </label>
                                 <?php echo $fetch->work_detail; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="instructed_by">Instructed By: </label>
                                 <?php echo $fetch->instructed_by; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="intime">Out Time From Office: </label>
                                 <?php echo $fetch->intime;  ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="after_before_ofc">After/Before Office(Intime): </label>
                                 <?php echo $fetch->ofc_intime;  ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="Outtime">Return Time To Office: </label>
                                 <?php echo $fetch->outtime; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="outtime_status">Out Time Status:</label>
                                 <?php
                                    if($fetch->outtime == '0000-00-00 00:00:00'){
                                    echo "Out time not given";  
                                    }
                                    else if($fetch->outtime != '0000-00-00 00:00:00' && $fetch->outtime_status == '') {
                                    echo "Approved";   
                                    }
                                    else {
                                     echo $fetch->outtime_status;
                                    }      
                                    ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="after_before_ofc">After/Before Office(outtime): </label>
                                 <span id="outtme_stus"></span>
                                 <?php 
                                    $gt_intime = mysqli_query($con,"SELECT out_time FROM hr_timing order by id desc limit 1");
                                    $ftch_intime = mysqli_fetch_object($gt_intime);
                                    
                                    $res_outtime = $ftch_intime->out_time;
                                    ?>
                                 <?php if(isset($_GET['id'])){?>
                                 <script type="text/javascript">
                                    $(document).ready(function(){
                                    
                                    var dataa = <?php echo json_encode($fetch->outtime); ?>.split(" ");
                                    
                                    var odt = dataa[1]; 
                                    
                                    var odt11 = moment(odt, ["h:mm A"]).format("HH:mm");//intime time value in number format
                                    var odt22 = moment('<?php echo $res_outtime;?>', ["h:mm A"]).format("HH:mm");
                                    
                                    var odt1 = convertH2M(odt11);
                                    var odt2 = convertH2M(odt22);
                                    
                                    if(odt1 >= odt2){
                                    
                                    $('#outtme_stus').html('After');
                                    
                                    } else if(odt1 < odt2){
                                    
                                    $('#outtme_stus').html('Before');
                                    
                                    }  });
                                    
                                    function convertH2M(timeInHour){
                                    let [hours, minutes] = timeInHour.split(':');
                                      return (+hours * 60) + (+minutes);  
                                    }
                                 </script>
                                 <?php } ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="duration">Duration: </label>
                                 <?php echo $fetch->duration; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="auth_to_meet">Authority To Meet: </label>
                                 <?php echo $fetch->auth_person; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="additional_cl">Compensatory CL: </label>
                                 <?php
                                    if($fetch->od_type == 'Onduty'){
                                    echo "<i style='color:red;font-weight:600'>" . 'Not Applicable' . "</i>" ; 
                                    } else {
                                    echo "<i style='color:red;font-weight:600'>" . $fetch->additional_cl . "</i>" ;
                                    }
                                    ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="status">Status: </label>
                                 <?php echo $fetch->od_status; ?>
                              </div>
                           </div>
                     </div>
                     <?php 
                        $cnt_qry = mysqli_query($con, "SELECT * FROM `hr_outstation_duty_addnl_cl` Where unique_id='$fetch->unique_id'");
                        $cnt_fch = mysqli_num_rows($cnt_qry);
                        if($cnt_fch>0){
                        ?>  
                     <fieldset>
                        <legend>
                           <h5 class="fw-bolder">Compensatory Leave:-</h5>
                        </legend>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th>Date</th>
                                       <th>Type</th>
                                       <th>RA Approval</th>
                                       <th>HR Approval</th>
                                       <th>1st Approver</th>
                                       <th>2nd Approver</th>
                                       <th>TL Approval/Rejection Date</th>
                                       <th>Hr Approval/Rejection Date</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                           </div>
                        </div>
                        <?php
                           $query1= mysqli_query($con, "SELECT * FROM `hr_outstation_duty_addnl_cl` Where unique_id='$fetch->unique_id'");
                                 $i = 0;
                                 while($row = mysqli_fetch_object($query1)){?>
                        <tr> 
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $row->leave_date;  ?></td>
                        <td>
                        <?php
                           if($row->leave_type == '0.5'){
                              $data = "Halfday";
                              }
                           else if($row->leave_type == '1'){
                              $data = "Fullday";
                              }
                           echo $data;
                           //echo $row->leave_type;  
                           ?>
                        </td>
                        <td><?php echo $row->tl_apprv_cl;?></td>
                        <td><?php echo $row->hr_apprv_cl;?></td>
                        <td><?php 
                           $ftchapprvst = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$row->tl_apprv_person'");
                           $ftchapprvstrs = mysqli_fetch_object($ftchapprvst);
                           
                           echo $ftchapprvstrs->fullname;
                           
                           
                           ?></td>
                        <td><?php
                           $ftchapprvnd = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$row->hr_apprv_person'");
                           $ftchapprvndrs = mysqli_fetch_object($ftchapprvnd);
                           
                           echo $ftchapprvndrs->fullname;
                           
                           
                           ?></td>
                        <td><?php echo $row->cl_tl_apprv_date;?></td>
                        <td><?php echo $row->cl_hr_apprv_date;?></td>
                        </tr> 
                        <?php $i++;}         
                           ?>
                        </tbody>
                        </table>
                     </fieldset>
                     <?php } else if(isset($fetch->additional_cl) == 'No'){ ?>
                     <fieldset>
                        <legend>
                           <h5><b>Compensatory Leave:-</b></h5>
                        </legend>
                     </fieldset>
                     <h4 style="color:red;"><i>No CL has Applied</i></h4>
                     <?php } ?>
                  </div>
               </div>
            </section>
         </div>
         <!-- /# page wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
   </body>
</html>