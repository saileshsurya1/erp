<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
//======================================================================================
# Module Name: Achievement Module
# Page Name: add_target.php
# About Page: This page is used by management team for Adding Targets.
# Creation By: Sreedhar
# Creation Date: 2023-04-05
# Modification By: Sandeep Kumar Jena
# Modification Date: 2023-04-08
# Linked Page(s): target_list.php
# Database Tables: target, target_dtls
//======================================================================================
if (isset($_POST['submit'])) {
   echo"<pre>";print_r($_POST);echo"</pre>";exit();
   $tar_id = $_POST['tar_id'];
   $codearray = $_POST['code'];
   $categoryarray = $_POST['category'];
   $tar_dtl_idarray = $_POST['tar_dtl_id'];
   $uniquecatarray = array_unique($categoryarray);
   $codearray = array_unique($codearray);
   $tar_dtl_idarray = array_unique($tar_dtl_idarray);

   $tablename = "target_achieved";
   $tablename2 = "target_totals";

   $tt=-1;
   foreach ($codearray as $key => $code) {
      $category = substr($code, -1);
      $tar_dtl_id = $tar_dtl_idarray[$key];
      //echo"<br>cat=".$category;
      $achqntamntarray = $_POST['ach_qntamnt' . $code];
      $allpost = array();
      foreach ($achqntamntarray as $achkey => $ach_qntamnt) {
         $allpost['tar_id'] = $tar_id;
         $allpost['tar_dtls_id'] = $tar_dtl_id;
         if ($category == 1) {
            $allpost['qnty'] = $ach_qntamnt;
            $allpost['uom'] = $_POST['ach_uom' . $code][$achkey];
         } else if ($category == 2) {
            $allpost['amnt'] = $ach_qntamnt;
         }
         $allpost['date'] = $_POST['ach_date' . $code][$achkey];
         $allpost['ach_cent'] = $_POST['ach_cent' . $code][$achkey];
         $allpost['wt_ach_cent'] = $_POST['ach_wt_cent' . $code][$achkey];
         $allpost['created'] = date("Y-m-d H:i:s");
         $allpost['created_by'] = $_SESSION['ERP_SESS_ID'];
         $addrecord = $db->addRecordtoDatabase($allpost, $tablename);
         //$chkarray[]=$allpost;
      }
      $allpost = array();
      if($category==3){
         $tt++;
         $allpost['tar_id'] = $tar_id;
         $allpost['tar_dtls_id'] = $tar_dtl_id;
         $allpost['ageing'] = $_POST['ageing'][$tt];
         $allpost['date'] = $_POST['ach_date' . $code][$achkey];
         $allpost['ach_cent'] = $_POST['ach_cent' . $code][$achkey];
         $allpost['wt_ach_cent'] = $_POST['ach_wt_cent' . $code][$achkey];
         $allpost['created'] = date("Y-m-d H:i:s");
         $allpost['created_by'] = $_SESSION['ERP_SESS_ID'];
         $addrecord = $db->addRecordtoDatabase($allpost, $tablename);
         //$chkarray[]=$allpost;
      }
   }
   //echo"<pre>";print_r($chkarray);echo"</pre>";exit();
   //exit();
   if ($addrecord) {
      $totpost = array();
      foreach ($uniquecatarray as $category) {
         if ($category == 1) {
            $totpost['ach_qty'] = $_POST['totachqntamt' . $category];
            $totpost['phy_ach_cent'] = $_POST['totachcent' . $category];
            $totpost['phy_wt_ach_cent'] = $_POST['totwtachvcent' . $category];
         } else if ($category == 2) {
            $totpost['ach_amnt'] = $_POST['totachqntamt' . $category];
            $totpost['fin_ach_cent'] = $_POST['totachcent' . $category];
            $totpost['fin_wt_ach_cent'] = $_POST['totwtachvcent' . $category];
         }else if ($category == 3) {
            //$totpost['ach_amnt'] = $_POST['totachqntamt' . $category];
            $totpost['tat_ach_cent'] = $_POST['totachcent' . $category];
            $totpost['tat_wt_ach_cent'] = $_POST['totwtachvcent' . $category];
         }
      }
      //$addtotrecord=$db->addRecordtoDatabase($allpost,$tablename2);
      $updaterecord = $db->updaterecord($totpost, $tablename2, "tar_id=$tar_id");
      if ($updaterecord) {
         echo "<script>alert('Achievement Submitted Successfully.');window.location.replace('target_list.php');</script>";
         exit();
      }
   }
}

$table = "mstr_emp";

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT a.*, b.id as tar_dtl_id, b.cat,b.work_head,b.descptn, b.amnt, b.tat, b.frequency,b.start_time,b.end_time, b.weight_cent,b.qnty, b.uom,c.fullname,c.designation,d.name as grade,e.name as center,f.name as state,g.position,h.name as category,i.name as func,j.name as vertical,k.name as bu,l.name as skill,m.name as zone,n.name as districtname,r.name as uomname, s.name as workhdname, p.lname,q.dept_name FROM target a LEFT JOIN target_dtls b ON a.id = b.tar_id LEFT JOIN mstr_emp c ON a.emp_id = c.id LEFT JOIN target_mstr_grade d ON a.grade_id=d.id LEFT JOIN target_mstr_center e ON a.cost_cent=e.id LEFT JOIN target_mstr_state f ON a.state=f.id LEFT JOIN target_mstr_category h ON a.cost_cat=h.id LEFT JOIN target_mstr_function i ON a.func=i.id LEFT JOIN target_mstr_businessunit k ON a.bu=k.id LEFT JOIN target_mstr_vertical j ON a.vert=j.id LEFT JOIN target_mstr_skill l ON a.skill=l.id LEFT JOIN target_mstr_zone m ON a.zone=m.id LEFT JOIN target_mstr_district n ON a.district=n.id LEFT JOIN hr_employee_service_register g ON ((g.ref_id=0 AND g.emp_name=a.emp_id) OR (g.ref_id!=0 AND c.mstr_ref_id = g.ref_id)) LEFT JOIN hr_location p ON p.id=g.location_id LEFT JOIN hr_department q ON q.id=g.department_id LEFT JOIN target_mstr_uom r ON r.id=b.uom LEFT JOIN target_mstr_work_type s ON s.id=b.work_head WHERE a.id =" . $id);
if ($result->num_rows > 0) {
   while ($row = $result->fetch_assoc()) {
      $tar_no = $row['tar_no'];
      $emp_name = $row['fullname'];
      $emp_type = $row['emp_type'];
      $tar_cat = $row['tar_cat'];
      $cat = $row['cat'];
      $targetdtls[$emp_type][$cat][] = $row;
      $office_name = $row['ofc_id'];
      $designation = $row['designation'];
      $position = $row['position'];
      $grade = $row['grade'];
      //$supervisor=$row['supervisor'];
      $supervisor = $row['supervisor'];
      $cost_category = $row['category'];
      $cost_cent = $row['center'];
      $function = $row['func'];
      $dept_name = $row['dept_name'];
      $vertical = $row['vertical'];
      $bu = $row['bu'];
      $skill = $row['skill'];
      $workshift = $row['wrk_sft'];
      $shift_st_time = $row['sft_st_time'];
      $shift_end_time = $row['sft_end_time'];
      $financial_res = $row['fin_resp'];
      $travel = $row['travel'];
      $current_loc = $row['current_loc'];
      $zone = $row['zone'];
      $state = $row['state'];
      $districtname = $row['districtname'];
      $weightage = $row['weight_cent'];
      $lname = $row['lname'];
   }
}
//echo"<pre>";print_r($targetdtls);echo"</pre>";
$cudate = date("Y-m-d");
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
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js">
   </script>

   <!-- DATETIMEPICKER CDNs -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <link rel="shortcut icon" href="images/favicon.png" />

   <!-- Calendar -->
   <script type="text/javascript" src="../calendar/datepicker.js"></script>
   <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
   <!-- //Calendar -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
   <!--Clock-->
   <script src="../js/clock.js" type="text/javascript"></script>
   <!--//Clock-->

   <style type="text/css">
      .form-control {
         padding: 0px 3px;
      }

      .table-hover tbody tr:hover td {
         background-color: #f9fff2;
      }

      .table-hover tbody th {
         text-align: center;
      }

      .table-hover thead th {
         text-align: center;
      }

      .table>tbody>tr>td {
         padding: 3px;
      }

      .panel-default {
         background-color: #f5ffe8;
         box-shadow: 0px 0px 1.5px 0px black;
      }
   </style>
   <script>
      $(document).ready(function() {
         startclock();
      });
   </script>
   <script>
      if (window.history.replaceState) {
         window.history.replaceState(null, null, window.location.href);
      }
   </script>

</head>

<body>
   <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion 
         ?>
         <?php require_once('../menu.php'); ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row pt-2">
               <div class="col-lg-10">
                  <h4 class="float-left"><b>Add Achievement</b></h4>
               </div>
               <div class="col-lg-2">
                  <a class="btn btn-primary float-right" href="target_list.php">Target List</a>
               </div>
            </div>
            <div class="row">
               <div class="panel panel-default" style=" background-color:#d9f7f6;">
                  <div class="panel-body">
                     <div class="col-lg-12">
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="tarno">Target No:</label>
                              <?php echo $tar_no; ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="empname">Employee Name:</label>
                              <?php echo $emp_name; ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="empname">Employee Type:</label>
                              <?php if ($emp_type == 1) {
                                 echo "Office";
                              } else if ($emp_type == 2) {
                                 echo "Site";
                              } else {
                                 echo "Factory";
                              } ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="empname">Category:</label>
                              <?php if ($tar_cat == 1) {
                                 echo "Physical";
                              } else if ($tar_cat == 2) {
                                 echo "Financial";
                              } else if ($tar_cat == 3) {
                                 echo "Timiline";
                              } else {
                                 echo "All";
                              } ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="office name">Office Name:</label>
                              <?php if ($office_name == 1) {
                                 echo 'Bhubneswar';
                              } else if ($office_name == 2) {
                                 echo 'Gurgaon';
                              } else {
                                 echo 'Berhampur';
                              } ?>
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

                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="grade:">Grade: </label>
                              <?php echo $grade; ?>
                           </div>
                        </div>
                        <?php
                        $de_supervisor = json_decode($supervisor);
                        $lvl = 0;
                        foreach ($de_supervisor as $value) {
                           $lvl++; ?>
                           <div class="col-lg-3">
                              <div class="form-group">
                                 <label for="Level <?= $lvl ?> Supervisor:">L<?= $lvl ?> Supervisor: </label>
                                 <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?>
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
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="function">Function: </label>
                              <?php echo $function; ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="Dept.">Department: </label>
                              <?php echo $dept_name; ?>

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
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="skill">Skill: </label>
                              <?php echo $skill; ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="work_shift">Work_shift: </label>
                              <?php if ($workshift == 1) {
                                 echo 'Day';
                              } else if ($workshift == 2) {
                                 echo 'Both';
                              } ?>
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
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="financial r">Financial Responsibility: </label>
                              <?php if ($financial_res == 1) {
                                 echo 'High';
                              } else if ($financial_res == 2) {
                                 echo 'Mid';
                              } else {
                                 echo 'Low';
                              } ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="travel">Travel: </label>
                              <?php if ($travel == 1) {
                                 echo 'Static';
                              } else {
                                 echo 'Travel';
                              } ?>

                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="current location">Current Location: </label>
                              <?php echo $lname; ?>
                           </div>
                        </div>

                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="zone">Zone: </label>
                              <?php echo $zone; ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="state">State: </label>
                              <?php echo $state; ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="district">District: </label>
                              <?php echo $districtname; ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <form method="POST" action="">
               <?php
               foreach ($targetdtls as $emptype => $emptpdtls) {
                  if ($emptype == 1) $emptypename = "Office";
                  else if ($emptype == 2) $emptypename = "Site";
                  else if ($emptype == 3) $emptypename = "Factory";
                  foreach ($emptpdtls as $category => $catdtls) {
                     //echo"<br>category=".$category;
                     if ($category == 1) {
                        $catname = "Physical";
                        $qntname = "Quantity";
                        $colspan = "4";
                        $datetitle = "";
                     } else if ($category == 2) {
                        $catname = "Financial";
                        $qntname = "Amount";
                        $colspan = "3";
                        $datetitle = "";
                     } else if ($category == 3) {
                        $catname = "TAT";
                        $qntname = "Days";
                        $colspan = "2";
                        $datetitle = "Completion ";
                     }
                     /*else if($category==4){
                            $catname="All";
                            $qntname="";
                            $colspan="3";
                         }*/
               ?>
                     <div class="row">
                        <div class="panel panel-default">
                           <div class="panel-heading" style=" background-color: #f1ffdf;padding: 5px 0 5px 15px;">
                              <h6><strong><?= $catname . " Target for " . $emptypename . " Employee" ?></strong></h6>
                           </div>
                           <div class="panel-body">

                              <div class="table-responsive">

                                 <table class="table table-hover table-bordered">
                                    <thead>
                                       <tr>
                                          <?php if ($category == 3) { ?><th>Work Head</th><?php } ?>
                                          <th>Target Desc.</th>
                                          <th>Target <?= $qntname ?></th>
                                          <?php if ($category == 1 || $category == 3) { ?><th>Uom</th><?php } ?>
                                          <?php if ($category == 1 || $category == 2) { ?><th>Frequency</th><?php } ?>
                                          <th>Target Start Date</th>
                                          <?php if ($category == 1 || $category == 2) { ?><th>Target End Date</th><?php } ?>
                                          <th>Weight %</th>
                                          <th colspan="7">Achievement</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                       $totqntyvalue = 0;
                                       $totweight_cent = 0;
                                       foreach ($catdtls as $dtls) {
                                          $tar_dtl_id = $dtls['tar_dtl_id'];
                                          $tar_no = $dtls['tar_no'];
                                          $descptn = $dtls['descptn'];
                                          $work_head = $dtls['work_head'];
                                          $workhdname = $dtls['workhdname'];
                                          $uomname = $dtls['uomname'];
                                          //echo"<br>work_head=".$work_head;
                                          $uom = $dtls['uom'];
                                          $frequency = $dtls['frequency'];
                                          $start_time = $dtls['start_time'];
                                          $end_time = $dtls['end_time'];
                                          $weight_cent = $dtls['weight_cent'];
                                          $totweight_cent += $weight_cent = $dtls['weight_cent'];
                                          if ($category == 1) { //physical
                                             $qntyvalue = $dtls['qnty'];
                                             $code = $tar_dtl_id . $category;
                                          } else if ($category == 2) { //financial
                                             $qntyvalue = $dtls['amnt'];
                                          } else if ($category == 3) { //timeline
                                             $qntyvalue = $dtls['tat'];
                                          }
                                          $code = $tar_dtl_id . $category;
                                          //echo"<br>code=".$code;
                                          $totqntyvalue += $qntyvalue;

                                          if (strtotime($end_time) > strtotime($cudate)) {
                                             $maxdt = $cudate;
                                          } else $maxdt = date("Y-m-d", strtotime($end_time));
                                          $mindt = date("Y-m-d", strtotime($start_time));
                                          //if($category==3)$maxdt=date("Y-m-d",strtotime($mindt.' + '.(int)$qntyvalue.' Days'));
                                       ?>
                                          <tr>
                                             <?php if ($category == 3) { ?><td><?= $workhdname ?></td><?php } ?>
                                             <td><?= $descptn ?></td>
                                             <td><input type="text" readonly class="form-control input-xs" id="tqnty<?= $code ?>" value="<?= $qntyvalue ?>" style="width:100px;"></td>
                                             <?php if ($category == 1 || $category == 3) { ?><td><?= $uomname ?></td><?php } ?>
                                             <?php if ($category == 1 || $category == 2) { ?><td><?= $frequency ?></td><?php } ?>
                                             <?php if ($category == 3) { ?>
                                                <td><input type="text" readonly class="form-control input-xs" id="tstime<?=$code?>" value="<?= $start_time ?>" style="width:200px;"></td>
                                             <?php }else{ ?>
                                                   <td><?= $start_time ?></td>
                                             <?php } ?>
                                             <?php if ($category == 1 || $category == 2) { ?><td><?= $end_time ?></td><?php } ?>
                                             <td><input type="text" readonly class="form-control input-xs" id="twc<?= $code ?>" value="<?= $weight_cent ?>" style="width:54px;"></td>
                                             <td colspan="7">
                                                <table class="table table-hover table-bordered">
                                                   <thead>
                                                      <tr>
                                                         <?php if ($category == 1 || $category == 2) { ?>
                                                            <th style="width:100px;">Ach <?= $qntname ?></th>
                                                         <?php }
                                                         if ($category == 1) { ?>
                                                            <th style="width:54px;">Uom</th>
                                                         <?php } ?>
                                                         <th style="width:100px;"><?= $datetitle ?>Date</th>
                                                         <th style="width:75px;">Ach %</th>
                                                         <th style="width:75px;">Wt Ach %</th>
                                                         <?php if ($category == 3) { ?>
                                                            <th style="width:30;">Ageing Days</th>
                                                         <?php } else { ?>
                                                            <th style="width:30px;"></th>
                                                         <?php } ?>
                                                      </tr>
                                                   </thead>
                                                   <tbody>
                                                      <tr class="acaclass<?= $code ?>">
                                                         <input type="hidden" class="code" name="code[]" value="<?= $code ?>">
                                                         <input type="hidden" class="code" name="tar_dtl_id[]" value="<?= $tar_dtl_id ?>">
                                                         <input type="hidden" class="category" name="category[]" value="<?= $category ?>">
                                                         <?php if ($category == 1 || $category == 2) { ?>
                                                            <td>
                                                               <input type="text" class="form-control input-xs ach_qntamnt numeric_input" name="ach_qntamnt<?= $code ?>[]">
                                                               
                                                            </td>
                                                         <?php }
                                                         if ($category == 1) { ?>
                                                            <td><input type="text" class="form-control input-xs ach_uom" name="ach_uom<?= $code ?>[]" readonly value="<?= $uomname ?>"></td>
                                                         <?php }
                                                         if ($category == 3) { ?>
                                                            <td><input type="date" class="form-control input-xs ach_date<?= $category ?>" name="ach_date<?= $code ?>[]" min="<?= $mindt ?>"></td>
                                                         <?php } else { ?>
                                                            <td><input type="date" class="form-control input-xs ach_date<?= $category ?>" name="ach_date<?= $code ?>[]" min="<?= $mindt ?>" max="<?= $maxdt ?>"></td>
                                                         <?php } ?>
                                                         <td><input type="text" class="form-control input-xs ach_cent" name="ach_cent<?= $code ?>[]" readonly></td>
                                                         <td><input type="text" class="form-control input-xs ach_wt_cent" name="ach_wt_cent<?= $code ?>[]" readonly></td>
                                                         <?php if ($category == 3) { ?>
                                                            <td>
                                                               <input type="text" class="form-control input-xs ageing" name="ageing[]" readonly>
                                                            </td>
                                                         <?php } else { ?>
                                                            <td class="change<?= $code ?>">
                                                               <button type="button" class="btn btn-primary addmore"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                            </td>
                                                         <?php } ?>
                                                      </tr>
                                                   </tbody>
                                                </table>
                                             </td>
                                          </tr><?php
                                             } ?>
                                       <tr>
                                          <td <?php if ($category == 3) echo 'colspan="2"'; ?>><strong>Total </strong></td>
                                          <td><strong><?= $totqntyvalue ?></strong></td>
                                          <td colspan="<?= $colspan ?>"></td>
                                          <td><strong><?= $totweight_cent ?></strong></td>
                                          <?php if ($category == 1 || $category == 2) { ?>
                                             <td style="font-weight:bold;width:85px;"><input type="text" class="form-control" id="totachqntamt<?= $category ?>" name="totachqntamt<?= $category ?>" readonly></td>
                                          <?php } ?>
                                          <?php if ($category == 1) { ?><td style="width:50px;"></td><?php } ?>
                                          <td style="width:110px;"></td>
                                          <td style="font-weight:bold;width:58px;"><input type="text" class="form-control" id="totachcent<?= $category ?>" name="totachcent<?= $category ?>" readonly></td>
                                          <td style="font-weight:bold;width:57px;"><input type="text" class="form-control totwtachvcent" id="totwtachvcent<?= $category ?>" name="totwtachvcent<?= $category ?>" readonly></td>
                                          <td style="width:42px;"></td>
                                       </tr>
                                    </tbody>
                                 </table>
                              </div>

                           </div>
                        </div>
                     </div>
                     <!-- <div class="row" align="right">
                        <strong>Net Weight Achieved : </strong><strong id="netwtcent">0.00</strong>
                     </div> -->
               <?php
                  }
               }
               ?>
               <div class="row" style="padding-bottom:40px;">
                  <div class="col-lg-10" style="padding: 5px;">
                     <div class="col-md-12" id="errordiv" style="display:none;" align="center">
                        <strong style="color:red;font-size: 14px;" id="errormsg"></strong>
                     </div>
                  </div>
                  <div class="col-lg-2" style="padding-right: 0px;">
                     <div class="col-md-12" align="right" style="padding-right: 0px;">
                        <input type="hidden" value="<?= $id ?>" name="tar_id">
                        <input type="submit" value="SUBMIT" id="submit" name="submit" class="btn btn-primary" style="float: right;width: 100px;font-weight: bold;">
                     </div>
                  </div>

               </div>
            </form>
         </section>
      </div>
      <?php require_once('../footer.php'); ?>
   </div>
   <!-- Metis Menu Plugin JavaScript -->
   <script src="../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../js/startmin.js"></script>

   <script>
      $(document).ready(function() {
         $(".addmore").unbind().click(function() { //for clicking only once
            var clkbtn = $(this);
            var code = clkbtn.closest("tr").find(".code").val();
            var category = clkbtn.closest("tr").find(".category").val();
            //alert(code);
            var html = $(".acaclass" + code).first().clone(true, true);
            $(html).find(".change" + code).html('<button name="remove" class="btn btn-danger remove"><i class="fa fa-times" aria-hidden="true"></i></button>');
            //$(html).find(".bm").html('<option value="">Select B.M</option>');
            resethtml(html, category);
            $(".acaclass" + code).last().after(html);
         });

         $("body").on("click", ".remove", function() {
            var clkbtn = $(this);
            var code = clkbtn.closest("tr").find(".code").val();
            clkbtn.parents(".acaclass" + code).remove();
            //calculation(gsttype);
         });

         $(document).on('input', '.ach_qntamnt', function() { //for dynamic
            var aqntyelmt = $(this);
            var aqnty = aqntyelmt.val();
            if (isNaN(aqnty)) {
               aqnty = 0;                                                                                                
            }
            var code = aqntyelmt.closest("tr").find(".code").val();
            var category = aqntyelmt.closest("tr").find(".category").val();
            var tqnty = parseFloat($("#tqnty" + code).val());
            var twc = parseFloat($("#twc" + code).val());
            var ach_cent = parseFloat((aqnty / tqnty) * 100);
            var ach_wt_cent = parseFloat((aqnty * twc) / tqnty);
            aqntyelmt.closest("tr").find(".ach_cent").val(ach_cent.toFixed(2));
            aqntyelmt.closest("tr").find(".ach_wt_cent").val(ach_wt_cent.toFixed(2));
            calculation(category);
         });

         $(".ach_date3").unbind().change(function() { //for clicking only once
            //alert(this.value);//tstime
            var aqntyelmt=$(this);
            var compltndt=aqntyelmt.val();
            var code = aqntyelmt.closest("tr").find('.code').val();
            var category = aqntyelmt.closest("tr").find('.category').val();
            //alert(code);
            var tstime = $('#tstime'+code).val();
            var tqnty = $('#tqnty'+code).val();
            var twc = $('#twc'+code).val();
            $.ajax({
               url:"target_utility.php",
               data:{action:"gettatdtls",compltndt:compltndt,tstime:tstime,tqnty:tqnty,twc:twc},
               type:'POST',
               success:function(res) {
                  //console.log(res);
                  var jsdata=JSON.parse(res);
                  var ageing=jsdata.ageing;
                  var achcent=jsdata.achcent;
                  var wtachcent=jsdata.wtachcent;
                  //alert(ageing);
                  aqntyelmt.closest("tr").find(".ach_cent").val(achcent);
                  aqntyelmt.closest("tr").find(".ach_wt_cent").val(wtachcent);
                  aqntyelmt.closest("tr").find(".ageing").val(ageing);
                  calculation(category);
               }
            });
               
         });


         function calculation(category) {
            //alert(category);
            var totachqntamt = 0;
            var totachcent = 0;
            var totwtachvcent = 0;
            //var netwtcent = 0;
            $('.ach_date' + category).each(function() {
               var elemnt = $(this);
               var ach_qntamnt = parseFloat(elemnt.closest("tr").find(".ach_qntamnt").val());

               var ach_cent = parseFloat(elemnt.closest("tr").find(".ach_cent").val());
               var ach_wt_cent = parseFloat(elemnt.closest("tr").find(".ach_wt_cent").val());
               if (isNaN(ach_qntamnt)) ach_qntamnt = 0;
               if (isNaN(ach_cent)) ach_cent = 0;
               if (isNaN(ach_wt_cent)) ach_wt_cent = 0;

               totachqntamt += parseFloat(ach_qntamnt);
               totachcent += parseFloat(ach_cent);
               totwtachvcent += parseFloat(ach_wt_cent);

            });

            $("#totachqntamt" + category).val(totachqntamt.toFixed(2));
            $("#totachcent" + category).val(totachcent.toFixed(2));
            $("#totwtachvcent" + category).val(totwtachvcent.toFixed(2));
            //$("#netwtcent").html(netwtcent);
         }

         function resethtml(html, category) {
            $(html).find('.ach_qntamnt').val("");
            $(html).find('.ach_date' + category).val("");
            $(html).find('.ach_cent').val("");
            $(html).find('.ach_wt_cent').val("");
         }

         $("#submit").click(function() {
            var org = $("#org").val();
            var isach_qntamnt = 0;
            var isachuom = 0;
            var isachdate = 0;
            //var regExp = /[a-zA-Z]/g;

            var arr1 = [];
            $(".ach_qntamnt").each(function(item) {
               var category = $(this).closest("tr").find('.category').val();
               var ach_uom = $(this).closest("tr").find('.ach_uom').val();
               var ach_date = $(this).closest("tr").find('.ach_date' + category).val();
               var ach_qntamnt = $(this).val();

               if ((category==1 || category==2) && ach_qntamnt == "") {
                  if (category == 1) $("#errormsg").html("! Please Enter Quantity");
                  else if (category == 2) $("#errormsg").html("! Please Enter Amount");
                  $("#errordiv").show().delay(6000).fadeOut();
                  $(this).focus();
                  isach_qntamnt = Number(isach_qntamnt + 1);
                  return false;
               }
               /*else if(ach_uom==""){
                  $("#errormsg").html("! Please Select UOM");
                  $("#errordiv").show().delay(6000).fadeOut();
                  $(this).closest("tr").find('.ach_uom').focus();
                  isachuom=Number(isachuom+1);
                  return false;
               }*/
               else if (ach_date == "") {
                  $("#errormsg").html("! Please Enter Date");
                  $("#errordiv").show().delay(6000).fadeOut();
                  $(this).closest("tr").find('.ach_date' + category).focus();
                  isachdate = Number(isachdate + 1);
                  return false;
               }
            });

            if (isach_qntamnt > 0 || isachdate > 0) {
               return false;
            } else {
               return true;
            }
         });

         //=====================

         $('.nodrop').bind("cut copy paste drop", function(e) {
            e.preventDefault();
         });
      });
   </script>

   <script>
      window.addEventListener('load', function() {
         function validateNumericInput(input) {
            if (isNaN(input.value)) {
               input.value = '';
               //alert("Only Numeric allowed");
               input.focus();
               $("#errormsg").html("! Only Numeric allowed");
               $("#errordiv").show().delay(6000).fadeOut();
            }
         }
         document.addEventListener('input', function(event) {
            if (event.target.classList.contains('numeric_input')) {
               validateNumericInput(event.target);
            }
         });
         document.querySelectorAll('.numeric_input').forEach(function(input) {
            validateNumericInput(input);
         });
      });
   </script>

</body>

</html>