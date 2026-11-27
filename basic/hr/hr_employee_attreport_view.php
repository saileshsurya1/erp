<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
   require_once('attendance_function.php');
   /*
   ::Page Nomenclature::
   
         # Module Name: HR
         # Page Name: hr_employee_attreport_view.php
         # About Page: This page is used to fetch employee' attendance details using data from hr_employee_attendance_report.php.
     
         # Creation By: Sradha Suman Behera
         # Creation Date: 2022-01-08 
   
         # Modification By: Sradha Suman Behera
         # Modification Date: 12-12-2022
   
         # Linked Page(s): hr_employee_attendance_report.php,hr_employee_attreport_viewajax.php
         # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
          hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
          hr_addional_holidays,hr_outstation_duty
   */
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Employee Attendance Report: Suryam Group</title>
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
      <!-- <script src="../js/bootstrap.min.js"></script> -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script src="js/test.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- moment.js CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
      <!-- moment.js CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>//Script code for clock 
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script src="https://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
      <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    
      <script type="text/javascript">//AJAX code for get employee data from database. 
         function loaddata()
            {
              var name = document.getElementById("emp").value;
              //alert(name);
            if(name)
              {
           // alert(name);
              $.ajax({
              type: "post",
              url: "hr_get_empattendance_details.php",
              data: {
                  user_name:name,
              },
              dataType: "json",
              success: function (echo) {
              //We get the element having id of display_info and put the response inside it
              $('#srvc_reg_id').html(echo.srvcreg_id);
              //alert(echo.doj);
              $('#joindt').html(echo.doj);
           $('#dept_id').html(echo.dept_id);
              $('#loc_id').html(echo.loc_id);
           $('#department').html(echo.department);
           $('#location').html(echo.location);
              $('#position').html(echo.position);
              $('#employee_id').html(echo.employee_id);
              }
         
             });
         $.ajax({
              url:"hr_yerly_attreport_view.php",
             
              type:'POST',
              data:{var:name},
              success:function(data) {
             }
            });
              } 
          else
           {
           $( '#display_info' ).html("Please Enter Some Words");
           }    
         }   
      </script>
      <!----Script for Show and Hide side menu bar -->
      <script>
         function myFunction() {
         var x = document.getElementById("myDIV");
         var y = document.getElementById("page-wrapper");
         if (x.style.display === "none") {
         x.style.display = "block";
         y.style.marginLeft = "";
         } else {
           x.style.display = "none";
           y.style.marginLeft = "0";
         }
         }
      </script>
      <script>$(document).ready(function(){
         $('#emp,#session').on('change',function(){
         $('.xyz').hide();
          var emp = $("#emp").val();
          var session = $("#session").val();
         
         $.ajax({
               url:"hr_employee_attreport_viewajax.php",
         
               type:'POST',
               data:{varr:emp,varrd:session},
               success:function(data) {
               var sd = $.trim(data);
               $("#form").html(sd);
                 // $('#unitsbmt').show();
               }
             });
         });
         
         });
      </script>
      <style type="text/css">
      .table-responsive {
         overflow: scroll;
         height: 40em;
       }
      table {
         border-spacing: 0;
         border-collapse: inherit;
      }
      .table-fixed table thead {
         position: sticky !important;
         top: 0;
      }
      </style>
   

   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <div id="myDIV">
               <?php require_once('../menu.php'); // include Menu Portion ?>
            </div>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3">Employee Attendance Report</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 text-right">
                     <button onClick='javascript:location.href="hr_employee_attendance_report.php"' class="btn btn-warning btn-xs fw-bolder">Back</button>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-info">
                        <div class="panel-heading">
                           <div class="form-row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" >
                                 <div class="form-group" >
                                    <label for="approval">Employee Name</label>
                                    <!-- Used For Auto Typing Search -->             
                                    <script type="text/javascript">
                                       $(document).ready(function () {
                                       $('#emp').selectize({
                                        sortField: 'text'
                                       });
                                        });
                                    </script>    
                                    <!-- //Used For Auto Typing Search -->   
                                    <select name="emp" id="emp" class="form-control name" onchange="loaddata();">
                                       <?php 
                                          if(isset($_POST['emp_id']))
                                          {
                                              $eid=$_POST['emp_id'];
                                                // echo $eid;
                                          
                                                $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid'");
                                                $res = mysqli_fetch_object($qry);
                                                $m_ref = $res->mstr_ref_id;
                                                if($m_ref == 0){
                                          
                                                 $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.date_of_joining, y.position,z.dept_name, k.lname, k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid'");
                                              
                                          
                                                  } else {
                                          
                                                  $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.mstr_ref_id, x.fullname, y.date_of_joining,  y.position,z.dept_name, k.lname, k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                  
                                                   }
                                               $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                                          
                                          
                                              echo '<option value='.$afmstrdata->id.'>'.$afmstrdata->fullname.'</option>';
                                              
                                              
                                          }
                                          
                                          
                                          ?>
                                       <option value="">--Select--</option>
                                       <?php 
                                          $ftchnm=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE status='1' order by fullname ASC");
                                          while($ftchnmrs = mysqli_fetch_object($ftchnm)){
                                          
                                          ?> 
                                       <option value="<?php echo $ftchnmrs->id; ?>"><?php echo $ftchnmrs->fullname; ?></option>
                                       <?php }?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <p><span><b>Designation:</b></span>&nbsp;&nbsp;<b><span id="position"><?php if(isset($_POST['emp_id'])){ echo $afmstrdata->position;} ?></span></b></p>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <p><span><b>Departmrent:</b></span>&nbsp;&nbsp;<b><span id="department"><?php if(isset($_POST['emp_id'])){ echo $afmstrdata->dept_name;} ?></span></b></p>
                              </div>
                              <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                 <p><span class="bg-warning fw-bolder"> OD:- </span>&nbsp;<b><span id="department">Out Station Duty.</span></b>&nbsp;&nbsp;
                                    <span class="bg-warning fw-bolder"> FL:- </span>&nbsp;<b><span id="department">Full Leave.</span></b>&nbsp;&nbsp;
                                    <span class="bg-warning fw-bolder"> HL:- </span>&nbsp;<b><span id="department">Half Leave.</span></b>&nbsp;&nbsp;
                                    <span class="bg-warning fw-bolder"> AP:- </span>&nbsp;<b><span id="department">Actual Present.</span></b>&nbsp;&nbsp;
                                    <span class="bg-warning fw-bolder"> AB:- </span>&nbsp;<b><span id="department">Actual Absent.</span></b>&nbsp;&nbsp;
                                 </p>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <p><span class="fw-bolder">Location:</span>&nbsp;&nbsp;<b><span id="location"><?php if(isset($_POST['emp_id'])){ echo $afmstrdata->lname;} ?></span></b></p>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <p><span class="fw-bolder">DOJ:</span>&nbsp;&nbsp;<b><span id="joindt"><?php if(isset($_POST['emp_id'])){ echo $afmstrdata->date_of_joining;} ?></span></b></p>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <span class="fw-bolder">Session:</span> 
                                 <select name="session" id="session">
                                    <?php 
                                       $typ = $afmstrdata->loc_type;
                                        $a1 = mysqli_query($con, "SELECT x.`year`, x.`strated_from` FROM hr_leave_master x WHERE `type`='$typ' ORDER BY `year` DESC");
                                       
                                       while($res1 = mysqli_fetch_object($a1)){
                                       $yr= $res1->year;
                                               $dt = $res1->strated_from;
                                       $gt_year = date('Y', strtotime($dt));
                                       //echo $gt_year;
                                       if(($gt_year)/4==0){
                                       $effectiveDate = strtotime("+365 days", strtotime($dt));//leap year
                                       } else {
                                       $effectiveDate = strtotime("+364 days", strtotime($dt));//not a leap year 
                                       }
                                       //$effectiveDate = strtotime("+364 days", strtotime($dt));
                                          $date_format = date("Y-m-d", $effectiveDate);
                                                $newyr = date('Y', $effectiveDate);
                                                  
                                         ?> 
                                    <option value="<?php  echo $gt_year.'-'.$newyr; ?>"><?php  echo $gt_year.'-'.$newyr;?></option>
                                    <?php } ?>
                                 </select>
                              </div>
                              <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                 <p>
                                    <span class="bg-warning fw-bolder"> AO:- </span>&nbsp;<b><span id="department">Additional Off.</span></b>&nbsp;&nbsp;
                                    <span class="bg-warning fw-bolder"> LA:- </span>&nbsp;<b><span id="department">Leave Adjustment.</span></b>
                                 </p>
                              </div>
                           </div>
                           <!--<span><button onClick='javascript:location.href="applyleave.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD LEAVE APPLICATION</button>
                              </span>
                              
                              
                              
                              <span style="float:right;">
                              
                              <form name='search' method='get'>
                              
                                <input type='text' name='p_name' placeholder='Search Name' autocomplete='off' style="width:100px;" required>
                              
                                <input type='submit' value='Search' class="btn btn-success btn-xs">
                              
                              </form>
                              
                              </span>
                              
                              <?php //if(isset($_GET['p_name']))    { // Show Only if Search Action Performed ?>
                              
                              <span style="float:right; padding-right:10px;">
                              
                              <button onClick='javascript:location.href="mngleave.php"' class="btn btn-primary btn-xs">Refresh</button>
                              
                              </span>
                              
                              <?php //} ?>-->
                        </div>
                        <!-- panel heading ends-->
                        <div class="panel-body">
                           <div id="form"></div>
                           <div class="table-responsive xyz" id="">
                              <?php 
                                 //-----------fetching current session and its starting date.
                               $a2 = mysqli_query($con,"SELECT x.`year` ,x.`strated_from` FROM hr_leave_master x ORDER BY `strated_from` DESC LIMIT 1;");
                  
                                 $res2 = mysqli_fetch_object($a2);
                                   $sessionsyr= $res2->year;
                                    $sessionsd = $res2->strated_from;
                                    $sdate = date('d-m-Y', strtotime($sessionsd));
                                   if(($sessionsyr)/4==0){
                                   $sessionldfrmt = strtotime("+365 days", strtotime($sdate));//leap year
                                   } else {
                                   $sessionldfrmt = strtotime("+364 days", strtotime($sdate));//not a leap year  
                                   }
                                   //$effectiveDate = strtotime("+364 days", strtotime($dt));
                                   $sessionld = date("Y-m-d", $sessionldfrmt);
                                   //echo $sessionld;
                                    $sessionlyr = date("Y", $sessionldfrmt);
                                    ?>
                                    <div class="table-fixed">
                                       <table class="table table-striped table-bordered table-hover">
                                          <caption class="bg-dark border-0 fw-bolder text-center text-info">EMPLOYEE ATTENDANCE DETAILS</caption>
                                          <thead>
                                             <tr class="bg-primary">
                                                <th scope="col" colspan="3">EMPLOYEE DETAILS</th>
                                                <th scope="col" colspan="4">LATE</th>
                                                <th scope="col" colspan="4">EARLY</th>
                                                <th scope="col" colspan="5">REPORT</th>
                                                <th scope="col" colspan="8">ADJUSTMENT</th>
                                                <th scope="col" colspan="3">FINAL RPT</th>
                                             </tr>
                                             <tr class="bg-dark text-primary">
                                                <th scope="col">SL. NO.</th>
                                                <th scope="col">YEAR</th>
                                                <th scope="col">MONTH</th>
                                                <th scope="col">1ST</th>
                                                <th scope="col">2ND</th>
                                                <th scope="col">3RD</th>
                                                <th scope="col">4TH</th>
                                                <th scope="col">1ST</th>
                                                <th scope="col">2ND</th>
                                                <th scope="col">3RD</th>
                                                <th scope="col">4TH</th>
                                                <th scope="col">PRESENT</th>
                                                <th scope="col">ABSENT</th>
                                                <th scope="col">OFF DAYS</th>
                                                <th scope="col">OD</th>
                                                <th scope="col">TOTAL</th>
                                                <th scope="col">FL</th>
                                                <th scope="col">HL</th>
                                                <th scope="col">AP</th>
                                                <th scope="col">AB</th>
                                                <th scope="col">LV BALANCE</th>
                                                <th scope="col">LA</th>
                                                <th scope="col">AO</th>
                                                <th scope="col">LD</th>
                                                <th scope="col">LV CB</th>
                                                <th scope="col">PRESENT DAYS</th>
                                                <th scope="col">DETAILS</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             
                                             <?php 
                                                //here we calculates total month in a period.
                                                $start    = new DateTime($sessionsd);
                                                $start->modify('first day of this month');
                                                $currentdt=date('Y-m-d');
                                                      //$currentdt='2021-05-03';
                                                //If current date is smaller than last date of selected period then the last date of month count should be cirrent date.
                                                if($currentdt <= $sessionld)
                                                {
                                                    $enddt = $currentdt;
                                                }
                                                else
                                                {
                                                     $enddt=$sessionld;
                                                }
                                                      
                                                      
                                                $end      = new DateTime($enddt);
                                                $end->modify('first day of next month');
                                                $interval = DateInterval::createFromDateString('1 month');
                                                $period   = new DatePeriod($start, $interval, $end);
                                                
                                                
                                                ?>
                                             <tr>
                                                <?php 
                                                   $sl =1;
                                                   $len = count($period);
                                                   foreach ($period as $dt) {
                                                       //SERIAL NO.
                                                       echo '<td>'.$sl.'</td>';
                                                       //SESSION.
                                                       echo '<td>'.$sessionsyr.'-'.$sessionlyr.'</td>';
                                                       //MONTHS
                                                       echo '<td>'.$dt->format("F").'</td>';
                                                      
                                                       //here we calculate month start date.
                                                       if($sl == 1)//Month Start date.
                                                       { $msdt = $sessionsd; }
                                                       
                                                       else
                                                       {
                                                           $mnth=$dt->format("Y-m-d");
                                                           $msdt=date('Y-m-01',strtotime($mnth));
                                                       }
                                                       
                                                       //here we calculate month end date.
                                                       if($sl == $len-1)//Month last date.
                                                       {$mldt=$enddt;}
                                                       else
                                                       {
                                                           $mnth=$dt->format("Y-m-d");
                                                           $mldt=date('Y-m-t',strtotime($mnth));
                                                       }
                                                       //Checking current date with last working date...
                                                       $cdate = date('Y-m-d');
                                                       if($cdate<$mldt)
                                                       {
                                                           $mldt = $cdate;
                                                       }
                                                       
                                                       
                                                       
                                                      
                                                        //LOCATION OF EMPLOYEE ON MONTH END DATE.
                                                          $mstr_id = $_POST['emp_id'];
                                                       
                                                        
                                                         $lstwrkdy = $afmstrdata->addnl_lst_wrking_dt;
                                                       
                                                       if($lstwrkdy < $mldt && $lstwrkdy != '0000-00-00')
                                                       {
                                                           $mldt = $lstwrkdy;
                                                       }
                                                       
                                                        //Fetching location details from last date of the month.
                                                        $ftchloc_tp = mysqli_query($con,"SELECT loc_type,loc_id, srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt'");
                                                       // echo "SELECT loc_type,loc_id, srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt''$msdt'";
                                                        $ftchloc_tprs = mysqli_fetch_object($ftchloc_tp);
                                                        $ftchlocnmrws = mysqli_num_rows($ftchloc_tp);
                                                       
                                                       //Fetching attendance exist or not in stating date.
                                                       //Getting start date of an employee.
                                                       $getsdt = mysqli_query($con,"SELECT MIN(pdate) AS sdate FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate BETWEEN '$msdt' AND '$mldt'");
                                                       $getsdtrs = mysqli_fetch_object($getsdt);
                                                       if(!empty($getsdtrs->sdate))
                                                       {
                                                           $msdt = $getsdtrs->sdate;
                                                       }
                                                       /*$joiningdy = $afmstrdata->addnl_lst_wrking_dt;
                                                       if($joiningdy > $msdt && $joiningdy < $mldt)
                                                       {
                                                           $msdt = $joiningdy;
                                                       }*/
                                                       $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$msdt'");
                                                       //echo "SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$msdt'";
                                                       
                                                       //ftchloc_tprs = mysqli_fetch_object($ftchattend_exist);
                                                       $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
                                                       if($ftchattend_existrws>0)
                                                       {
                                                           $l_type = $ftchloc_tprs->loc_type;
                                                           $l_id = $ftchloc_tprs->loc_id;
                                                           $year = date('Y', strtotime($msdt)); 
                                                           $month = date('m',strtotime($msdt));
                                                           $unique_id = $l_id.'-'.$l_type.'-'.$year.'-'.$month;
                                                   
                                                           //Checking for attendance processed record.
                                                            $attdata = checkattendance($con,$unique_id,$mstr_id);
                                                             if($attdata[0] > 0)
                                                             {
                                                               echo '<td>'.$attdata[1].'</td>';
                                                               echo '<td>'.$attdata[2].'</td>';
                                                               echo '<td>'.$attdata[3].'</td>';
                                                               echo '<td>'.$attdata[4].'</td>';
                                                               echo '<td>'.$attdata[5].'</td>';
                                                               echo '<td>'.$attdata[6].'</td>';
                                                               echo '<td>'.$attdata[7].'</td>';
                                                               echo '<td>'.$attdata[8].'</td>';
                                                               echo '<td>'.$attdata[9].'</td>';
                                                               echo '<td>'.$attdata[10].'</td>';
                                                               echo '<td>'.$attdata[11].'</td>';
                                                               echo '<td>'.$attdata[12].'</td>';
                                                               echo '<td>'.$attdata[13].'</td>';
                                                               echo '<td>'.$attdata[14].'</td>';
                                                               echo '<td>'.$attdata[15].'</td>';
                                                               echo '<td>'.$attdata[16].'</td>';
                                                               echo '<td>'.$attdata[17].'</td>';
                                                               echo '<td>'.$attdata[18].'</td>';
                                                               echo '<td>'.$attdata[19].'</td>';
                                                               echo '<td>'.$attdata[20].'</td>';
                                                               echo '<td>'.$attdata[21].'</td>';
                                                               $lcbs = $attdata[18] - $attdata[19];
                                                               
                                                               echo '<td>'.$lcbs.'</td>';
                                                               echo '<td>'.$attdata[22].'</td>';
                                                             }
                                                             else
                                                             {
                                                            $latecome = Totallatecome($con,$l_id,$mstr_id,$msdt,$mldt,$year);
                                                          //-------------------------------------------Late 1st attempt.
                                                          if($l_type=='office')
                                                           {
                                                            if($latecome[0]){
                                                              echo '<td>'.$latecome[1].'</td>';
                                                             }
                                                            else{
                                                              echo '<td>0</td>';
                                                              }
                                                           }
                                                          else//For site employee.
                                                           { echo '<td>0</td>';
                                                           }
                                                         //-------------------------------------------Late 2nd attempt.
                                                         if($l_type=='office')
                                                           {
                                                            if($latecome[2] > '0'){
                                                              echo '<td>'.$latecome[3].'</td>';
                                                              }
                                                            else{
                                                               echo '<td>0</td>';
                                                              }
                                                           }
                                                         else//For site employee.
                                                         {
                                                           echo '<td>0</td>';
                                                         }
                                                         //-------------------------------------------Late 3rd attempt.
                                                          if($l_type=='office')
                                                           {
                                                            if($latecome[4] > '0')
                                                              {
                                                              echo '<td>'.$latecome[5].'</td>';
                                                              }
                                                            else{
                                                              echo '<td>0</td>';
                                                                }
                                                           }
                                                           else//For site employee.
                                                           { echo '<td>0</td>';
                                                           }
                                                         //-------------------------------------------Late 4th attempt.
                                                          if($l_type=='office')
                                                           {
                                                            if($latecome[6] > '0')
                                                              {
                                                               echo '<td>'.$latecome[6].'</td>';
                                                              }
                                                            else{
                                                               echo '<td>0</td>';
                                                              }
                                                           }
                                                          else//For site employee.
                                                           {
                                                            echo '<td>0</td>';
                                                           }
                                                         //Function to get early go count....
                                                         $earlygo = Totalearlygo($con,$l_id,$mstr_id,$msdt,$mldt,$year);
                                                        //-------------------------------------------Early 1st attempt.
                                                         if($l_type=='office')
                                                           {
                                                           if($earlygo[0] > '0')
                                                             {
                                                               $fsteleave = $earlygo[1];
                                                               echo '<td>'.$fsteleave.'</td>';
                                                             }
                                                           else{
                                                               $fsteleave = 0;
                                                               echo '<td>'.$fsteleave.'</td>';
                                                              }
                                                           }
                                                         else//For site employee.
                                                         {
                                                           $fsteleave = 0;
                                                           echo '<td>'.$fsteleave.'</td>';
                                                         }
                                                       //-------------------------------------------Early 2nd attempt.
                                                        if($l_type=='office')
                                                           {
                                                            if($earlygo[2] > '0')
                                                             {
                                                               $scndeleave = $earlygo[3];
                                                               echo '<td>'.$scndeleave.'</td>';
                                                             }
                                                            else{
                                                               $scndeleave = 0;
                                                               echo '<td>'.$scndeleave.'</td>';
                                                             }
                                                           }
                                                         else//For site employee.
                                                         {
                                                             $scndeleave = 0;
                                                             echo '<td>'.$scndeleave.'</td>';
                                                         }
                                                       
                                                       //-------------------------------------------Early 3rd attempt.
                                                       if($l_type=='office')
                                                           {
                                                            if($earlygo[4])
                                                            {
                                                               $trdeleave = $earlygo[5];
                                                               echo '<td>'.$trdeleave.'</td>';
                                                            }
                                                           else{
                                                               $trdeleave = 0;
                                                               echo '<td>'.$trdeleave.'</td>';
                                                              }
                                                           }
                                                         else//For site employee.
                                                         {
                                                            $trdeleave = 0;
                                                           echo '<td>'.$trdeleave.'</td>';
                                                         }
                                                        
                                                       //------------------Early 4th attempt.
                                                      
                                                       if($l_type=='office')
                                                           {
                                                            if($earlygo[6])
                                                            {
                                                              $frtheleave = $earlygo[6];
                                                              echo '<td>'.$frtheleave.'</td>';
                                                            }
                                                            else{
                                                               $frtheleave =0;
                                                               echo '<td>'.$frtheleave.'</td>';
                                                             }
                                                           }
                                                         else//For site employee.
                                                         {
                                                            $frtheleave =0;
                                                           echo '<td>'.$frtheleave.'</td>';
                                                         }
                                                       //Calling Attendance Component Function........
                                                         $present= [];
                                                         $present = attendanceComponents($con,$msdt,$mldt,$mstr_id,$year);
                                                         $onod = Onodpresent($con,$mstr_id,$msdt,$mldt,$l_id);
                                        $x = deduction($con, $mstr_id, $l_id, $year, $msdt, $mldt, $l_type, 1);
                                                       //--------------------Total Present.
                                                         $ttlpresent1 = $present[0];
                                                         $ttlpresent = $ttlpresent1 + ($onod * 0.5);
                                                       
                                                          echo '<td>'.$ttlpresent.'</td>';
                                                   
                                                       //---------------Total Absent.
                                                          $ttlabsent1 = $present[1];
                                                          $ttlabsent = $ttlabsent1 - ($onod * 0.5);
                                                            echo '<td>'.$ttlabsent.'</td>';
                                                       //-------------Total off days.
                                                         
                                                            $offday = $present[2];
                                                            echo '<td>'.$offday.'</td>';
                                                            
                                                       //--------------OD.
                                                            $od = $present[3];
                                                            echo '<td>'.$od.'</td>';
                                                       //-------------TOTAL FOR REPORT.
                                                      if($l_type == 'office'){
                                                           if($offday>0 && ($ttlpresent>0 || $present[4] == $od || ($present[4] != $od && $od > 20))){
                                                           //---------Here we calculate total in repot phase by dding total present,total absent and total off days.
                                                           $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
                                                      
                                                           echo '<td>'.$totalrpt.'</td>';
                                                           }
                                                           else{
                                                           $totalrpt=0;
                                                            echo '<td>'.$totalrpt.'</td>';
                                                            }
                                                      }else{
                                                           $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
                                                      
                                                           echo '<td>'.$totalrpt.'</td>';
                                                      }
                                                         echo '<input type="hidden" name="totalrpt['.$prsn["mstr_emp_id"].']" value="'.$totalrpt.'">';
                                                      
                                                       //-------------Full Leave(FL).
                                                       $ftchflrw = TotalFullLeave($con,$mstr_id,$msdt,$mldt);
                                                           if($ftchflrw > 0)
                                                           {
                                                             $fl = ($ftchflrw * 1);
                                                               echo '<td >'.$fl.'</td>';
                                                           }
                                                           else{
                                                               $fl=0;
                                                               echo '<td >'.$fl.'</td>';
                                                           }
                                                       //-------------Half Leave(HL).
                                                       $ftchhlrw = TotalHalfLeave($con,$mstr_id,$msdt,$mldt);
                                                           if($ftchhlrw > 0)
                                                           {
                                                             $hl = ($ftchhlrw * 0.5);
                                                               echo '<td>'.$hl.'</td>';
                                                           }
                                                           else{
                                                               $hl=0;
                                                               echo '<td>'.$hl.'</td>';
                                                           }
                                                           $ftchhlv = xyz($con, $msdt, $mldt, $mstr_id, $year);
                                                             $hll= ($ftchhlv*0.5);
                                                             $hlddct = $hl-$hll;
                                                        //------------------------------------------Actual Present.
               
                                                        $ap= ($ttlpresent+$offday+$od)-$hlddct;
                                                       
                                                       echo '<td>'.$ap.'</td>';
                                                       //---------------Actual Absent(AB).
                                                       $ab= $totalrpt-$ap;
                                                       echo '<td>'.$ab.'</td>';
                                                       //------------leave Balance(LB).
                                                        //Late Come and early go deduction count......
                                                             if(($latecome[6] - 1) < 0)
                                                             {
                                                                 $lc = 0;
                                                             }
                                                             else{
                                                                 $lc = $latecome[6] - 1;
                                                             }
                                                   
                                                             if(($earlygo[6] - 1) < 0)
                                                             {
                                                                 $rrlygo = 0;
                                                             }
                                                             else{
                                                                 $rrlygo = $earlygo[6] - 1;
                                                             }
                                                             $ldc =($lc + $rrlygo);
                                                             if($ldc > 0)
                                                             {
                                                                 $ld=$ldc * 0.5;
                                                             }
                                                             else{
                                                                 $ld=0;
                                                             }
                                                             //Fetching ao if present in draft..
                                                             
                                                               $ftchdrftao = mysqli_query($con,"SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$unique_id' AND `emp_id`='$mstr_id'");
                                                               $ftchdrftaorw = mysqli_num_rows($ftchdrftao);
                                                               $ftchdrftaors = mysqli_fetch_object($ftchdrftao);
                                                               if($ftchdrftaorw > 0)
                                                               {
                                                                   $ao = $ftchdrftaors->ao;
                                                               }
                                                              else{
                                                                 $ao = 0;
                                                               }
                                                   
                                                             //Fetching ao if present in draft endssss..
                                                   
                                                   
                                                             $srvc_reg = $ftchloc_tprs->srvc_reg_id;
                                                             //Fetch joining date...
                                                             $ftchjoindt = mysqli_query($con,"SELECT `date_of_joining` FROM `hr_employee_service_register` WHERE `id`='$srvc_reg'");
                                                             $doj = mysqli_fetch_object($ftchjoindt);
                                                             $a = date ("Y-m-d", strtotime ($doj->date_of_joining ."+90 days"));
                                                   
                                                               //echo '<td class="ladjustmentc'.$sl.'">'.$srvc_reg.'-'.$mstr_id.'-'.$msdt.'-'.$mldt.'-'.$a.'</td>';
                                                             $lvbldata = lvdetails($con,$srvc_reg,$mstr_id,$msdt,$mldt,$a,$fl,$hl);
                                                              //echo '<td class="lvcb'.$sl.'">'.$lvbldata[0].'</td>';
                                                              //total fst half leave....
                                                              echo '<input type="hidden" class="ttlfsthlflv'.$sl.'" value="'.$lvbldata[1].'">';
                                                             //Leave for rest 2ndhalf days....
                                                              echo '<input type="hidden" class="lvfrrestdy'.$sl.'" value="'.$lvbldata[2].'">';
                                                             //Leave for 3 months....
                                                              echo '<input type="hidden" class="lvfrthermnth'.$sl.'" value="'.$lvbldata[3].'">';
                                                             //Total 2nd half leave....
                                                              echo '<input type="hidden" class="ttllvshhlf'.$sl.'" value="'.$lvbldata[4].'">';
                                                             //Leave for 3 months....
                                                              echo '<input type="hidden" class="msdt'.$sl.'" value="'.$msdt.'">';
                                                             //Total 2nd half leave....
                                                              echo '<input type="hidden" class="mldt'.$sl.'" value="'.$mldt.'">';
                                                             //Leave for 3 months....
                                                              echo '<input type="hidden" class="a'.$sl.'" value="'.$a.'">';
                                                             //actual leave balance...
                                                             if($lvbldata[0]>0)
                                                             {
                                                                 $lvblncactal = $lvbldata[0];
                                                             }
                                                             else{
                                                                 $lvblncactal = 0;
                                                             }
                                                              $leavedatarw = $lvbldata[0];
                                                   
                                                             //Condition for leave start date.....
                                                             if(($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt))
                                                             {
                                                                       $lvopblf = $lvblncactal + $ao - $ld;
                                                                       if($lvopblf <= 0)
                                                                        {
                                                                          $lvopbl = 0;
                                                                        }
                                                                       else
                                                                        {
                                                                          $lvopbl = $lvopblf;
                                                                        }
                                                                       //Leave adjust in fst half....
                                                                        $lvadjustfsthlf = $lvopbl - $lvbldata[1];
                                                                       ///.....................................
                                                   
                                                                       if($lvadjustfsthlf == 0)
                                                                        {
                                                                         $restcl = 0;
                                                                         $lvadjustfsthlf = $lvbldata[1];
                                                                         $lvnotadjust = 0; 
                                                                         }
                                                                        else if($lvadjustfsthlf > 0)
                                                                         {
                                                                          $restcl = $lvadjustfsthlf;
                                                                          $lvadjustfsthlf = $lvbldata[1];
                                                                          $lvnotadjust = 0; 
                                                                         }
                                                                       else if($lvadjustfsthlf < 0)
                                                                         {
                                                                          $restcl = 0;
                                                   
                                                                          $lvadjustfsthlf = ($lvbldata[1] + ($lvadjustfsthlf));
                                                                          $lvnotadjust = ($lvbldata[1] - $lvadjustfsthlf); 
                                                                          }
                                                   
                                                                       //Leave balance on leave start date..
                                                                       $lvblonlvsdt = ($restcl + $lvbldata[3] + $lvbldata[2]);
                                                                       $lb = $lvblonlvsdt;
                                                   
                                                                       //Month closing report for lvbl...              
                                                                       $lvcbrpt = $lvblonlvsdt - $lvbldata[4];  
                                                   
                                                                       //Leave closing.......
                                                                       if($lvcbrpt > 0)
                                                                         {
                                                                           $lvclbl = $lvcbrpt;
                                                                         }
                                                                       else
                                                                         {
                                                                           $lvclbl = 0;
                                                                          }
                                                                       //Opening balance....
                                                                        if($lvblonlvsdt > 0)
                                                                          {
                                                                           $lvbl =$lvblonlvsdt;
                                                                          }
                                                                         else{
                                                                            $lvbl = 0;
                                                                             }
                                                                       //Leave adjust.......
                                                                           $lvadjust = $lvadjustfsthlf + $lvbldata[4];
                                                   
                                                             }
                                                             else
                                                             {
                                                                  $lvopblf = $lvblncactal + $ao - $ld;
                                                                          if($lvopblf < 0)
                                                                            {
                                                                             $lb = 0;
                                                                            }
                                                                          else
                                                                            {
                                                                             $lb = $lvopblf;
                                                                            }
                                                   
                                                   
                                                                       //Leave Adjustment...
                                                                        $lacount = $fl + $hl;
                                                                           if($lacount < $lb)
                                                                             { 
                                                                                $lvadjust = $lacount;
                                                                              }
                                                                           else{ 
                                                                                $lvadjust = $lb;
                                                                               }
                                                   
                                                                       //Leave Closing Balance..........
                                                                          $lvcbrpt = $lb - $lvadjust;
                                                                            if($lvcbrpt > 0)
                                                                              {
                                                                                $lvclbl = $lvcbrpt;
                                                                              }
                                                                            else
                                                                              {
                                                                                 $lvclbl = 0;
                                                                               }
                                                   
                                                             }
                                                   
                                                             echo '<td class="lbalancea'.$sl.'">'.$lvbldata[0].'</td>';
                                                   
                                                       //----------leave Adjustment(LA).
                                                           echo '<td class="ladjustmentc'.$sl.'">'.$lvadjust.'</td>';
                                                       //-----------Additional off(AO).
                                                           //$ao=0;
                                                           echo '<td>'.$ao.'</td>';
                                                       //-----------Late Come & Early Go Deduction.
                                                           echo '<td class="ld'.$sl.'">'.$ld.'</td>';
                                                       //---------Leave Closing Balance.
                                                            $lvcb =$lb-$lvadjust;
                                                           echo '<td class="lvcb'.$sl.'">'.$lvclbl.'</td>';
                                                       //----------Present Days.
                                                           $pds = $ap + $lvadjust;
                                                           if($pds>0)
                                                           {
                                                               $pd=$pds;
                                                           }
                                                           else{
                                                               $pd=0;
                                                           }
                                                           echo '<td class="pdaysc'.$sl.'">'.$pd.'</td>';
                                                       }
                                                       //---------Details.
                                                       ?>
                                                <td>
                                                   <button class="btn btn-warning btn-xs" style="font-weight: bold;"><strong><a onclick="myPopup ('hr_my_attreport_view.php?view_id=<?php echo $mstr_id?>&sdt=<?php echo $msdt?>&edt=<?php echo $mldt?>', 'web', 1050, 550)" style="text-decoration:none; color:white;" class=""><b>Details</b></a>
                                                   </strong></button>
                                                </td>
                                                <?php 
                                                   }
                                                   else{
                                                   echo '<td colspan="22"><center><b>No Records Found</b></center></td>';  
                                                   }
                                                   echo '</tr>';    
                                                   $sl++;
                                                   }
                                                   ?>
                                          </tbody>
                                       </table>
                                    </div>
                           </div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- panel body ends-->
                     </div>
                  </div>
               </div>
               
              
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script>
         function myPopup(myURL, title, myWidth, myHeight) {
            
            var left = (screen.width - myWidth) / 2;
            var top = (screen.height - myHeight) / 4;
            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);
         }
      </script>
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>