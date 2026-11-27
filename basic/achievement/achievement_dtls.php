<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   include "dbFun.php";
   $db = new Dbfun($con);
   //======================================================================================
   # Module Name: Achievement Module
   # Page Name: target_list.php
   # About Page: This page is used by management team and employee for viewing List of Targets.
   # Creation By: Chinmayee Majhi
   # Creation Date: 2023-04-05
   # Modification By: Sandeep Kumar Jena
   # Modification Date: 2023-04-08
   # Linked Page(s): add_target.php
   # Database Tables: target, target_dtls
   //========================================================================================
   ?>
   <?php
if(isset($_GET['id'])){
   $target_achieved_id=$_GET['id'];
   $result = mysqli_query($con, "SELECT a.*, b.cat,b.descptn, b.amnt, b.frequency,b.start_time,b.end_time, b.weight_cent,b.qnty, b.uom,c.fullname,c.designation,d.name as grade,e.name as center,f.name as state,g.position,h.name as category,i.name as function,j.name as vertical,k.name as bu,l.name as skill,m.name as zone,n.date,n.qnty,n.ach_cent,n.wt_ach_cent,o.lname,p.dept_name,q.name as district FROM target a LEFT JOIN target_dtls b ON a.id = b.tar_id LEFT JOIN mstr_emp c ON a.emp_id = c.id LEFT JOIN target_mstr_grade d ON a.grade_id=d.id LEFT JOIN target_mstr_center e ON a.cost_cent=e.id LEFT JOIN target_mstr_state f ON a.state=f.id LEFT JOIN target_mstr_category h ON a.cost_cat=h.id LEFT JOIN target_mstr_function i ON a.func=i.id LEFT JOIN target_mstr_businessunit k ON a.bu=k.id LEFT JOIN target_mstr_vertical j ON a.vert=j.id LEFT JOIN target_mstr_skill l ON a.skill=l.id LEFT JOIN target_mstr_zone m ON a.zone=m.id LEFT JOIN target_achieved n ON a.id=n.tar_id LEFT JOIN  target_mstr_district q ON a.district=q.id LEFT JOIN hr_employee_service_register g ON (g.ref_id=0 AND g.emp_name=a.emp_id) OR (g.ref_id!=0 AND c.mstr_ref_id = g.ref_id) LEFT JOIN hr_location o ON g.location_id=o.id LEFT JOIN hr_department p ON g.department_id=p.id WHERE a.id =".$target_achieved_id ) ;
      if($result->num_rows > 0){
      while ($row = $result->fetch_assoc()){
        
         $emp_name=$row['fullname'];
         $emp_type=$row['emp_type'];
         $tar_cat=$row['tar_cat'];
         $targetdtls[$emp_type][$tar_cat][]=$row;
         $office_name=$row['ofc_id'];
         $designation=$row['designation'];
         $position=$row['position'];
         $grade=$row['grade'];
         $supervisor=$row['supervisor'];
         $cost_category=$row['category'];
         $cost_cent=$row['center'];
         $function=$row['function'];
         $department=$row['dept_name'];
         $vertical=$row['vertical'];
         $bu=$row['bu'];
         $skill=$row['skill'];
         $workshift=$row['wrk_sft'];
         $shift_st_time=$row['sft_st_time'];
         $shift_end_time=$row['sft_end_time'];
         $financial_res=$row['fin_resp'];
         $travel=$row['travel'];
         $current_loc=$row['lname'];
         $zone=$row['zone'];
         $state=$row['state'];
         $district=$row['district'];
      }
   }
}
      //echo"<pre>";print_r($targetdtls);echo"</pre>";
 ?>


<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Achievement : Suryam Group</title>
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

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->      
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>          
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
     
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->

      <style type="text/css">
         .form-control { padding: 5px 5px; }
      </style>
    
      <script>
         $(document).ready(function() { 
           startclock ();
         });         
      </script>
      <script>
         if ( window.history.replaceState ) {
               window.history.replaceState( null, null, window.location.href );
           }
      </script>
      
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row pt-2">
                  <div class="col-lg-10">
                  </div>
                  </div>
                  <div class="row" >
                     <span style="float:right;">
                        <a class="btn btn-warning btn-xs" href="achievement_list.php"style="font-weight: bold;">Back </a>
                     </span>
                        <legend><h3 ><b><?php if($emp_type==1){ echo 'Office';}else if($emp_type==2){echo 'Site';} else{echo 'Factory';} ?> Achievement Dtls:-</b></h3></legend>
                        <div class="panel panel-default">
                           <div class="panel-body">
                           <div class="col-lg-12">
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="empname">Employee Name:</label>
                                    <?php echo $emp_name; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="office name">Office Name:</label>
                                    <?php if($office_name==1){ echo 'Bhubneswar';}else if($office_name==2){echo 'Gurgaon';} else{echo 'Berhampur';} ?>
                                    
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="designation">Designation:</label>
                                    <?php echo $designation; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="position">Position:</label>
                                    <?php echo $position; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="grade:">Grade: </label>
                                    <?php echo $grade; ?>
                                 </div>
                              </div>
                              <?php
                           $de_supervisor=json_decode($supervisor);
                           $lvl=0;
                           foreach($de_supervisor as $value){
                              $lvl++; ?>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="Level <?=$lvl?> Supervisor:">L<?=$lvl?> Supervisor: </label>
                                    <?=$db->shownamefromidAlt("fullname","mstr_emp","id=$value")?>
                                 </div>
                              </div>
                           <?php } ?>
                              
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="cost_category">Cost_Category: </label>
                                    <?php echo $cost_category; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="cost_center">Cost_Center: </label>
                                    <?php echo $cost_cent; ?>
                                 </div>
                              </div>
                           </div>
                              <div class="col-lg-12">
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="function">Function: </label>
                                    <?php echo $function; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="Dept.">Department: </label>
                                    <?php echo $department; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="vertical">Vertical: </label>
                                    <?php echo $vertical; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="bu">Business Unit: </label>
                                    <?php echo $bu; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="skill">Skill: </label>
                                    <?php echo $skill; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="work_shift">Work_shift: </label>
                                    <?php if($workshift==1){ echo '1st shift';} else if($workshift==2){echo '2nd shift';} ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="shift st time">Shift st Time: </label>
                                    <?php echo $shift_st_time; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="Shift end Time">Shift End Time: </label>
                                    <?php echo $shift_end_time; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="financial r">Financial Responsibility: </label>
                                    <?php if($financial_res==1){ echo 'High';} else if($financial_res==2){echo 'Mid';} else{echo 'Low';} ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="travel">Travel: </label>
                                    <?php if($travel==1){ echo 'Static';}  else{echo 'Travel';} ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="current location">Current Location: </label>
                                    <?php echo $current_loc; ?>
                                 </div>
                              </div>
                               <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="zone">Zone: </label>
                                    <?php echo $zone; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">                                 
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="state">State: </label>
                                    <?php echo $state; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="district">District: </label>
                                    <?php echo $district; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                           <?php
                           foreach($targetdtls as $emptype => $emptpdtls){
                              if($emptype==1)$emptypename="Office";
                              else if($emptype==2)$emptypename="Site";
                              else if($emptype==3)$emptypename="Factory";
                              foreach($emptpdtls as $category => $catdtls){
                                 if($category==1){
                                    $catname="Physical";
                                    $qntname="Quantity";
                                 }
                                 else if($category==2){
                                    $catname="Financial";
                                    $qntname="Amount";
                                 }
                                 else if($category==3){
                                    $catname="Timeline";
                                    $qntname="Days";
                                 }
                                 else if($category==4){
                                    $catname="All";
                                    $qntname="";
                                 }
                              ?>
                              <div class="row">
                                 <div class="panel panel-default">
                                 <legend><h5><b><?=$catname." Achievement for ".$emptypename." Employee"?></b></h5></legend>
                                       <div class="paanel-body">
                                       <div class="table-responsive">
                                          <table class="table table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Target Desc.</th>
                                                   <th>Target <?=$qntname?></th>
                                                   <?php if($category==1){ ?><th>Uom</th><?php } ?>
                                                   <th>Frequency</th>
                                                   <th>Target Start Date</th>
                                                   <th>Target End Date</th>
                                                   <th>Weightage%</th>
                                                   <?php if($category==1){ ?><th>Achievement Quantity</th><?php } ?>
                                                   <th>Date</th>
                                                   <th>Achievement %</th>
                                                   <th>Weightage Achievement %</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                             <?php
                                             foreach($catdtls as $dtls){
                                                $tar_no=$dtls['tar_no'];
                                                if($category==1){
                                                   $qntyvalue=$dtls['qnty'];
                                                }
                                                else if($category==2){
                                                   $qntyvalue=$dtls['amnt'];
                                                }
                                                else if($category==3){
                                                   $qntyvalue=$dtls['amnt'];
                                                }
                                                else if($category==4){
                                                   $qntyvalue=$dtls['qnty']['amnt'];
                                                }
                                                
                                                // echo"<br>emptypename=".$emptypename;
                                                // echo"<br>catname=".$catname;
                                                // echo"<br>tar_no=".$tar_no;
                                                ?>
                                                <tr>
                                                   <td><?php echo $dtls['descptn']; ?></td>
                                                   <td><?php echo $qntyvalue; ?></td>
                                                   <?php if($category==1){ ?><td><?php echo $dtls['uom']; ?></td><?php } ?>
                                                   <td><?php echo $dtls['frequency']; ?></td>
                                                   <td><?php echo $dtls['start_time']; ?></td>
                                                   <td><?php echo $dtls['end_time']; ?></td>
                                                   <td><?php echo $dtls['weight_cent']; ?></td>
                                                   <?php if($category==1){ ?><td><?php echo $dtls['qnty']; ?></td><?php } ?>
                                                   <td><?php echo $dtls['date']; ?></td>
                                                   <td><?php echo $dtls['ach_cent']; ?></td>
                                                   <td><?php echo $dtls['wt_ach_cent']; ?></td>
                                                </tr>

                                             <?php
                                             }
                                             ?>
                                             </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                        <?php
                     }
                  }
                  ?>

                 </section>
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
