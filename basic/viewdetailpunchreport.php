<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Details: Suryam Group</title>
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
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
       <!-- jQuery Data Table CDN -->
        <link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">
        <!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>


		<!--  Data tables end// -->
        <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
        
      <script src="../js/bootstrap.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $('.backbtn').click(function() {
           //alert("hi"); 
         });
      </script>
   </head>
   <body>
<?php 
   $userid =$_GET['emp_id'];
   //$deptid =$_GET['dept'];
   $type =$_GET['type'];
   $pdate =$_GET['datep'];
   //$tabid =$_GET['tab_id'];
   //$pgid = $_GET['pg_id'];
   $ftchdata = mysqli_query($con,"SELECT x.* , y.fullname, z.dept_name, a.reporting_person FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` a WHERE x.`mstr_emp_id`=y.`id` AND x.`dept`=z.`id` AND x.`srvc_reg_id`=a.`id` AND `mstr_emp_id`='$userid' AND `pdate`='$pdate'");
                            
    $datars = mysqli_fetch_object($ftchdata);
     
   ?>  
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion ?>
      <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                  <h4 class="">View Page</h4>
               </div>
               <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                  <!--<h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>-->
               </div>
               <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                  <div class="list_icon text-right mt-1">
                     <a href="hr_manualinout_rpt.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h5 class="fw-bolder border-bottom">Basic:</h5>
                  <form name="form" method="post" class="forms-sample">
                     <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cmpny_nme">Employee Name  : </label>
                              <?php echo $datars->fullname;echo 'x'; ?>                          
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="department">Department: </label>
                              <?php echo $datars->dept_name; ?>                          
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="reporting_person">Reporting Authority: </label>
                              <?php 
                                 $raftch = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->reporting_person'");
                                 $raftchrs = mysqli_fetch_object($raftch);
                                 echo $raftchrs->fullname; ?>                         
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="from_date">Date: </label>
                              <?php echo $datars->pdate; ?>                          
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="last_updated_dt">Type: </label>
                              <?php if($type == 'in') echo 'IN';
                                 else if($type == 'out') echo 'OUT'; ?>                         
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="consolidated">IN/OUT Time: </label>
                              <?php if($type == 'in')echo $datars->m_in_time;
                                 else if($type == 'out') 
                                 echo $otm = date('H:i:s',strtotime($datars->m_out_time));
                                 ?>                      
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pf">Applied Time: </label>
                              <?php if($type == 'in')echo $datars->min_entry_time;
                                 else if($type == 'out')echo $datars->mout_entry_time; 
                                 ?>                          
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="esi">IN/OUT Bio Time: </label>
                              <?php  $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$datars->mstr_emp_id' AND date(`attend_time`)='$datars->pdate'");
                                 $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                                 if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)){
                                 if($type == 'in' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) echo date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                                 else if($type == 'out' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) echo date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                                 else if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)) echo '00:00:00';
                                 }else{
                                     echo '00:00:00';
                                 }
                                 ?>                           
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="dept_head">Status: </label>
                              <?php if($type == 'in'){
                                 if($datars->in_app_status == '0')echo 'Pending at '.$raftchrs->fullname;
                                 else if($datars->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($datars->in_app_status == '3')echo 'Approved';
                                 else if($datars->in_app_status == '4')echo 'Rejected by '.$raftchrs->fullname;
                                 else if($datars->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($datars->out_app_status == '0')echo 'Pending at '.$raftchrs->fullname;
                                 else if($datars->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($datars->out_app_status == '3')echo 'Approved';
                                 else if($datars->out_app_status == '4')echo 'Rejected by '.$raftchrs->fullname;
                                 else if($datars->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>                    
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pf">User Message: </label>
                              <?php if($type == 'in')echo $datars->user_msgi;
                                 else if($type == 'out')echo $datars->user_msgo;
                                 ?>                          
                           </div>
                        </div>
                        
                     </div>
                  </form>
               </div>
               <!-- table Design -->  
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="chat-panel panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                       <th>Device ID</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <tr>
                                       <td>1</td>
                                       <td class="text-warning2 fw-bolder">Raised</td>
                                       <td>Mithilesh kumar shrivas</td>
                                       <td>2023-04-18 11:10:13</td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                    <tr>
                                       <td>2</td>
                                       <td class="text-primary2 fw-bolder">Passed</td>
                                       <td>Paresh</td>
                                       <td>2023-04-18 11:11:41</td>
                                       <td>Ok</td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                    <tr>
                                       <td>3</td>
                                       <td class="fw-bolder text-success">Approved</td>
                                       <td>Debajyoti Gupta</td>
                                       <td>2023-04-18 11:13:05</td>
                                       <td>Ok</td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="row">
                              <div class="col-lg-12 col-md-12 col-sm-12">
                                 <div class="btn-group pull-right">
                                    <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa-duotone fa-filter-list fa-xl" style="--fa-primary-color: #000000; --fa-secondary-color: #1c5fd4;"></i>
                                    </button>
                                    <ul class="dropdown-menu slidedown">
                                       <li>
                                          <a href="#">
                                          <i class="fa-duotone fa-pen-field fa-beat" style="--fa-primary-color: #337ab7; --fa-secondary-color: #5a8bba;"></i> <span class="fw-bolder ml-1 text-primary"> query</span>
                                          </a>
                                       </li>
                                       <li>
                                          <a href="#">
                                          <i class="fa-duotone fa-memo-circle-check fa-beat" style="--fa-primary-color: #0d6efd; --fa-secondary-color: #3572d4;"></i> <span class="fw-bolder ml-1 text-primary2"> Audit</span>
                                          </a>
                                       </li>
                                       <li>
                                          <a href="#">
                                          <i class="fa-duotone fa-object-subtract fa-beat" style="--fa-primary-color: #000333; --fa-secondary-color: #000333;"></i> <span class="fw-bolder ml-1 text-secondary"> Object</span>
                                          </a>
                                       </li>
                                       <li>
                                          <a href="#">
                                          <i class="fa-duotone fa-hand-fist fa-beat" style="--fa-primary-color: #f0ad4e; --fa-secondary-color: #f0ad4e;"></i> <span class="fw-bolder ml-1 text-warning"> Hold</span>
                                          </a>
                                       </li>
                                    </ul>
                                 </div>
                              </div>
                           </div>
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-primary">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                       <th>Device ID</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <tr>
                                       <td>1</td>
                                       <td>Query</td>
                                       <td>Mithilesh kumar shrivas</td>
                                       <td>2023-04-18 11:10:13</td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                    <tr>
                                       <td>2</td>
                                       <td>Audit</td>
                                       <td>Paresh</td>
                                       <td>2023-04-18 11:11:41</td>
                                       <td>Ok</td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                    <tr>
                                       <td>3</td>
                                       <td>Object</td>
                                       <td>Debajyoti Gupta</td>
                                       <td>2023-04-18 11:13:05</td>
                                       <td>Ok</td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               
            </div>
         </section>
      </div>
    </div>
      <?php require_once('../new_footer.php'); ?>

      <!--Script to show Exact Time Input for DH.-->
      <script>
         $(document).ready(function(){
         $(".date").hide();
         $('.edit').on('click', function() {
             if($(".csubmit").is(":visible")){
                 $(".date").hide();
             }
          else if($(".msg").is(":visible") && $(".csubmit").is(":visible")){
            $(".date").hide();
           }
          else if($(".date").is(":hidden")){
             $(".date").show();
           }
          else if($(".date").is(":visible")){
             $(".date").hide();
           }
          });
          });
         
      </script>                                                 
      <!--Script to show Message box for Super Admin.-->
      <script>
         $(document).ready(function(){
         $(".submit").hide();
         $(".hrmsg").hide();
         $(".csubmit").hide();
         $('.hrapprove').on('click', function() {
           if($(".hrmsg").is(":visible") && $(".csubmit").is(":visible")) {
             $(".hrmsg").show();
             $(".submit").show();
             $(".csubmit").hide();
            }
           else if($(".hrmsg").is(":hidden") && $(".submit").is(":hidden")){ 
             $(".hrmsg").show();
             $(".submit").show();
             }
           else if($(".hrmsg").is(":visible") && $(".submit").is(":visible")){
             $(".hrmsg").hide();
             $(".submit").hide();
             }
          });
          });
      </script>
      <!--Script to show Message box for Cancel button.-->
      <script>
         $(document).ready(function(){
         $('.hrcancel').on('click', function() {
          if ($(".hrmsg").is(":visible") && $(".submit").is(":visible")) {
             $(".hrmsg").show();
             $(".csubmit").show();
             $(".submit").hide();
             $(".date").hide();
           }
          else if($(".hrmsg").is(":visible") && $(".csubmit").is(":visible")){
             $(".hrmsg").hide();
             $(".csubmit").hide();
             //$(".submit<?php echo $i;?>").hide();
           }
          else if($(".date").is(":visible") && $(".hrmsg").is(":hidden") && $(".submit").is(":hidden")){
              $(".date").hide();
              $(".hrmsg").show();
              $(".csubmit").show();
            }
          else if($(".hrmsg").is(":hidden") && $(".submit").is(":hidden")){
              $(".hrmsg").show();
              $(".csubmit").show();
              $(".date").hide();
           }
           });
           });
         
      </script>
      <script>//Code for date time picker.
         $(function () {
          $('#datetimepickerahr').datetimepicker({
          format:'H:mm:ss',
          allowInputToggle: true
         }); });
      </script>                                            


<?php 
   //======================================================================================
   # Module Name: HR Module
   # Page Name: viewdetailpunchreport.php
   # About Page: This page is used for manual attendance Reports view page.
   # Creation By: Sradha Suman Behera
   # Creation Date: 09-03-2023
   # Modification By: Sradha Suman Behera
   # Modification Date: 31-03-2023,18-07-2023
   # Linked Page(s): hr_manualinout_rpt.php
   # Used Table(s):hr_attendance_mstr,mstr_emp,hr_employee_service_register
   //======================================================================================
   ?>
</body>
</html>