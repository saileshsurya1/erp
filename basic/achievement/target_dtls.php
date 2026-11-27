<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
$referrer = basename($_SERVER['HTTP_REFERER']);
// echo "<script>alert('$referrer');</script>";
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
//======================================================================================

?>


<?php
// $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1'");
// if (mysqli_num_rows($sql) > 0) {
//    while ($ress = mysqli_fetch_assoc($sql)) {
//       $mgmtemp[] = $ress['id'];
//    }
//    $mgmtemp[]=1;
//    $mgmtemp[]=74;
// }
$target_id = $_GET['id'];
$sql = mysqli_query($con, "SELECT a.* FROM target a  LEFT JOIN mstr_emp c ON a.emp_id = c.id  LEFT JOIN hr_employee_service_register g ON ((g.ref_id=0 AND g.emp_name=a.emp_id) OR (g.ref_id!=0 AND c.mstr_ref_id = g.ref_id)) LEFT JOIN hr_location p ON p.id=g.location_id LEFT JOIN hr_department q ON q.id=g.department_id WHERE a.id =" . $target_id);
if (mysqli_num_rows($sql) > 0) {
   while ($ress = mysqli_fetch_assoc($sql)) {
      $rep_p = $ress['supervisor'];
      $de_supervisor = json_decode($rep_p);
      foreach ($de_supervisor as $value) {
         // echo "<script>alert($value);</script>";
         $repoting_p[] = $value;
      }
   }
   $repoting_p[] = 1;
}
if (in_array($sessionid, $repoting_p)) {
   $showadd = 1;
   $showaddach = 0;
}

if (isset($_GET['id'])) {
   $target_id = $_GET['id'];
   $result = mysqli_query($con, "SELECT a.*, b.cat,b.descptn, b.amnt, b.frequency,b.start_time,b.end_time, b.weight_cent,b.qnty, b.uom,b.tat,b.work_head,c.fullname,c.designation,d.name as grade,e.name as center,f.name as state,g.position,h.name as category,i.name as func,j.name as vertical,k.name as bu,l.name as skill,m.name as zone,n.name as districtname,p.lname,q.dept_name FROM target a LEFT JOIN target_dtls b ON a.id = b.tar_id LEFT JOIN mstr_emp c ON a.emp_id = c.id LEFT JOIN target_mstr_grade d ON a.grade_id=d.id LEFT JOIN target_mstr_center e ON a.cost_cent=e.id LEFT JOIN target_mstr_state f ON a.state=f.id LEFT JOIN target_mstr_category h ON a.cost_cat=h.id LEFT JOIN target_mstr_function i ON a.func=i.id LEFT JOIN target_mstr_businessunit k ON a.bu=k.id LEFT JOIN target_mstr_vertical j ON a.vert=j.id LEFT JOIN target_mstr_skill l ON a.skill=l.id LEFT JOIN target_mstr_zone m ON a.zone=m.id LEFT JOIN target_mstr_district n ON a.district=n.id LEFT JOIN hr_employee_service_register g ON ((g.ref_id=0 AND g.emp_name=a.emp_id) OR (g.ref_id!=0 AND c.mstr_ref_id = g.ref_id)) LEFT JOIN hr_location p ON p.id=g.location_id LEFT JOIN hr_department q ON q.id=g.department_id WHERE a.id =" . $target_id);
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
         $supervisor = $row['supervisor'];
         $cost_category = $row['category'];
         $cost_cent = $row['center'];
         $function = $row['func'];
         $dept_name = $row['dept_name'];
         $vertical = $row['vertical'];
         $bu = $row['bu'];
         $work_head = $row['work_head'];
         $tat = $row['tat'];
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
         $status = $row['status'];
         $approved_by_id = $row['approved_by'];
         $approved_date = $row['approved_date'];
         $approved_date = date("h:ia, jS M, Y ", strtotime($approved_date));



         $result5 = mysqli_query($con, "SELECT `fullname` FROM mstr_emp WHERE id='$approved_by_id'");
         $row = mysqli_fetch_assoc($result5);
         $approved_by = $row['fullname'];
      }
   }
}
if (isset($_POST['submit'])) {
   $referrer=base64_decode($_POST['referrer']);
   // echo "<script>alert('$referrer');</script>";
   // exit();
   $status = $_POST['status'];
   if ($status == 1) $stsnm = "Approved";
   else if ($status == 2) $stsnm = "Cancelled";
   $target_id = $_POST['target_id'];
   $approved_by  = $_SESSION['ERP_SESS_ID'];
   $updt = date("Y-m-d H:i:s");
   $sql = mysqli_query($con, "UPDATE `target` SET `status`='$status', `approved_by`='$approved_by',`approved_date`='$updt' WHERE id='$target_id'");
   if ($referrer == "pendingapprovals.php") {
      echo '<script>alert("Target ' . $stsnm . ' Successfully.");window.location.replace("../approvals/' . $referrer . '");</script>';
      exit();
   } else if ($referrer == "target_list.php") {
      echo '<script>alert("Target ' . $stsnm . ' Successfully.");window.location.replace("../achievement/' . $referrer . '");</script>';
      exit();
   }
   // if ($sql) {
   //    //=========Work Flow Notification============
   //    $created_on = date('Y-m-d H:i:s');
   //    $page_url = "achievement/achv_dtls.php?id=$target_id";
   //    $type_name = "Achievement";
   //    $msg = $type_name . " is Pending for Final Approval";
   //    $empid= $sessionid;
   //    $apprv_id = 1; //Md . k.k. sir
   //    saveNotice($con, $target_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
   //    //=========Work Flow Notification============
   //    echo "<script>alert('Achivment Approved Successfully.');window.location.replace('achv_dtls.php?id=" . $target_id . "');</script>";
   //    exit();
   // }
}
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
   <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
   <!-- //Calendar -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
   <!--Clock-->
   <script src="../js/clock.js" type="text/javascript"></script>
   <!--//Clock-->

   <style type="text/css">
      .form-control {
         padding: 5px 5px;
      }
   </style>
   <style type="text/css">
      .form-control {
         padding: 5px 5px;
      }

      .form-control {
         padding: 0px 3px;
      }

      .table>tbody>tr>td {
         padding: 3px;
         vertical-align: middle;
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

      .table-hover tbody td {
         text-align: center;
      }

      .table {
         margin-bottom: 0px;
      }

      .panel-default {
         background-color: #f5ffe8;
         box-shadow: 0px 0px 1.5px 0px black;
      }

      .panel-heading {
         background-color: red;
         padding: 5px 0 5px 15px;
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
         <?php require_once('../menu.php');  ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">

            <div class="row" style="margin-top: 8px;">
               <span style="float:right;">
                  <!-- <a class="btn btn-danger btn-s" href="target_list.php" style="font-weight: bold;">Back </a> -->
                  <button type="button" class="btn btn-danger btn-s" onclick="history.back();">Back</button>

               </span>
               <legend>
                  <h3><b><?php if ($emp_type == 1) {
                              echo 'Office';
                           } else if ($emp_type == 2) {
                              echo 'Site';
                           } else {
                              echo 'Factory';
                           } ?> Target Dtls:-</b></h3>
               </legend>
               <div class="row m-0 p-0">
                  <?php if ($status == 0) { ?>
                     <div class="alert alert-warning">
                        <center><strong>Pending</strong></center> <!-- Target on Pending Stage Hold on for latter. -->
                     </div>
                  <?php } else if ($status == 1) { ?>
                     <div class="alert alert-success">
                        <center><strong> Approved by <?= $approved_by ?> on <?= $approved_date ?> .</strong></center> <!-- Target  Approved.-->
                     </div>
                  <?php } else if ($status == 2) { ?>
                     <div class="alert alert-danger">
                        <center><strong> Cancelled by <?= $approved_by ?> on <?= $approved_date ?> .</strong></center> <!-- Target  Cancelled try another approach. -->
                     </div>
                  <?php } ?>
               </div>
               <div class="panel panel-default">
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
            <?php
            $allcat_totweight_cent = 0;
            foreach ($targetdtls as $emptype => $emptpdtls) {
               if ($emptype == 1) $emptypename = "Office";
               else if ($emptype == 2) $emptypename = "Site";
               else if ($emptype == 3) $emptypename = "Factory";
               foreach ($emptpdtls as $category => $catdtls) {
                  if ($category == 1) {
                     $catname = "Physical";
                     $qntname = "Quantity";
                     $colspan = "4";
                  } else if ($category == 2) {
                     $catname = "Financial";
                     $qntname = "Amount";
                     $colspan = "3";
                  } else if ($category == 3) {
                     $catname = "TAT";
                     $qntname = "Days/Hr/Mins";
                     $colspan = "3";
                  } else if ($category == 4) {
                     $catname = "All";
                     $qntname = "";
                     $colspan = "3";
                  }
            ?>
                  <div class="row">
                     <div class="panel panel-default">
                        <div class="panel-heading mystyle" <?php if ($category == 3) { ?>style="background-color:#cefad7;" <?php }
                                                                                                                        if ($category == 2) { ?>style="background-color:#b3f9ff;" <?php }
                                                                                                                                                                                 if ($category == 1) { ?>style="background-color:#F3E2D7;" <?php } ?>>
                           <h5><strong><?= $catname . " Target for " . $emptypename . " Employee" ?></strong></h5>
                        </div>
                        <div class="panel-body p-0 mystyle" <?php if ($category == 3) { ?>style="background-color:#ecfbf7" <?php }
                                                                                                                        if ($category == 2) { ?>style="background-color:#ecfbf7" <?php }
                                                                                                                                                                              if ($category == 1) { ?>style="background-color:#fff8f8" <?php } ?>>
                           <div class="table-responsive">
                              <table class="table table-hover table-bordered">
                                 <thead>
                                    <tr>
                                       <th width="20%">Target Desc.</th>
                                       <th style="width:100px">Target <?= $qntname ?></th>
                                       <?php if ($category == 3) { ?><th>Work Head</th><?php } ?>
                                       <?php if ($category != 2) { ?><th>Uom</th><?php } ?>
                                       <?php if ($category != 3) { ?><th>Frequency</th><?php } ?>
                                       <th>Target Start Date</th>
                                       <?php if ($category != 3) { ?><th>Target End Date</th><?php } ?>
                                       <th>Weightage%</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $totqntyvalue = 0;
                                    $totweight_cent = 0;

                                    foreach ($catdtls as $dtls) {
                                       $tar_no = $dtls['tar_no'];
                                       $totweight_cent += $weight_cent = $dtls['weight_cent'];

                                       if ($category == 1) {
                                          $qntyvalue = $dtls['qnty'];
                                       } else if ($category == 2) {
                                          $qntyvalue = $dtls['amnt'];
                                       } else if ($category == 3) {
                                          $qntyvalue = $dtls['tat'];
                                       }
                                       $totqntyvalue += $qntyvalue;
                                    ?>
                                       <tr>
                                          <td style="text-align: left;padding-left:5px"><?php echo $dtls['descptn']; ?></td>
                                          <td><?php echo $qntyvalue;  ?></td>
                                          <?php if ($category == 3) { ?><td>
                                                <?= $db->shownamefromidAlt("name", "target_mstr_work_type", "id='" . $dtls['work_head'] . "'") ?>
                                             </td><?php } ?>
                                          <?php if ($category == 1 || $category == 3) { ?><td>
                                                <?= $db->shownamefromidAlt("name", "target_mstr_uom", "id='" . $dtls['uom'] . "'") ?></td><?php } ?>

                                          <?php if ($category == 1 || $category == 2) { ?><td><?php echo $dtls['frequency']; ?></td><?php } ?>

                                          <td><?php echo $dtls['start_time']; ?></td>

                                          <?php if ($category == 1 || $category == 2) { ?><td><?php echo $dtls['end_time']; ?></td><?php } ?>

                                          <td><?php echo $dtls['weight_cent']; ?></td>
                                       </tr>
                                    <?php } ?>
                                    <tr>
                                       <td><strong>Total </strong></td>
                                       <td><strong><?= $totqntyvalue ?></strong></td>
                                       <td colspan="<?= $colspan ?>"></td>
                                       <td><strong><?= $totweight_cent ?></strong></td>
                                       <?php $allcat_totweight_cent += $totweight_cent; ?>
                                    </tr>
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
            <div class="row">
               <div class="panel-body">
                  <div class="col-lg-2" style="float:right">
                     <h6 style="margin:0px;font-weight:bold">Total Weightage = <?= $allcat_totweight_cent . ' %' ?></h6>
                  </div>
               </div>
            </div>
            <?php if ($status == 0 && $showadd == 1) { ?>
               <div class="row">

                  <form action="" method="post">
                     <div class="col pt-2" style="float:right">
                        <input type="hidden" name="target_id" id="target_id" value="<?= $target_id ?>">
                        <input type="hidden" name="status" id="status" value="1">
                        <button type="submit" name="submit" onclick="return updateStatus(1)" class="btn btn-primary">Approve</button>
                     </div>
                     <div class="col pt-2" style="float:left">
                        <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer) ?>">
                        <button type="submit" name="submit" onclick="return updateStatus(2)" class="btn btn-danger">Cancel</button>
                     </div>
                  </form>

               </div>
            <?php } ?>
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
<script>
   function updateStatus(sts) {
      $("#status").val(sts);
      var msg = '';
      if (sts == 1) {
         msg = "Are you sure to Approve the Target ?";
      } else if (sts == 2) {
         msg = "Are you sure to Cancel the Target ?";
      }
      if (confirm(msg) == true) {
         return true;
      } else return false;
   }
</script>

</html>