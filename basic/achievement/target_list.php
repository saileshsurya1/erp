<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
include_once('../approvalmatrixfunction.php'); /// dynamic approval 
$db = new Dbfun($con);
($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Achievement Module
# Page Name: target_list.php
# About Page: This page is used by management team and employee for viewing List of Targets.
# Creation By: Chinmayee majhi
# Creation Date: 2023-04-05
# Modification By: Sandeep Kumar Jena
# Modification Date: 2023-04-08
# Linked Page(s): add_target.php
# Database Tables: target, target_dtls
//======================================================================================

$menulink_url = str_replace("erp/basic/", "", $_SERVER['REQUEST_URI']); // for live
//$menulink_url = str_replace("/erp/basic/","",$_SERVER['REQUEST_URI']);  /// local
$menuid = getMenuById($con, $menulink_url);

// echo "<script>alert('$menuid');</script>";




$sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1'");
if (mysqli_num_rows($sql) > 0) {
   while ($ress = mysqli_fetch_assoc($sql)) {
      $mgmtemp[] = $ress['id'];
      $temp[] = $ress['id'];
   }
   $mgmtemp[] = 1;
   $mgmtemp[] = 74;
   $temp[] = 1;
   $temp[] = 74;
}
$sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target )");
if (mysqli_num_rows($sql99)) {
   while ($ress = mysqli_fetch_assoc($sql99)) {
      $repemp[] = $ress['reporting_person'];
      $temp[] = $ress['reporting_person'];
   }
}
//echo"<br>sessionid=".$sessionid;
if (in_array($sessionid, $mgmtemp)) {
   $showadd = 1;
   $showaddach = 0;
   $pagetitle = "Target List";
   $sql = "SELECT a.emp_id,a.id,a.tar_no,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_totals e ON e.tar_id=a.id where a.tar_no IS NOT NULL GROUP BY a.tar_no DESC";
} else if (in_array($sessionid, $repemp)) {
   // echo "<script>alert('dkfj')</script>";
   $showadd = 1;
   $showaddach = 0;
   $pagetitle = "Target List";
   $sql = "SELECT a.id,a.tar_no,a.emp_id,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL GROUP BY a.tar_no DESC";
} else {
   $showadd = 0;
   $showaddach = 1;
   $pagetitle = "My Targets";
   $sql = "SELECT a.emp_id,a.id,a.tar_no,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id where a.emp_id=$sessionid AND a.tar_no IS NOT NULL GROUP BY a.tar_no DESC";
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
   <script src="../js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="../js/bootstrap.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <link rel="shortcut icon" href="images/favicon.png" />
   <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
   <!--Clock-->
   <script src="../js/clock.js" type="text/javascript"></script>
   <!--//Clock-->

   <!-- date picker -->
   <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
   <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
   <!-- date picker -->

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

   <!-- pagging  -->
   <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
   <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>

   <style type="text/css">
      .form-control {
         padding: 5px 5px;
      }

      .ui-widget-header {
         color: black;
      }

      .pagination {
         margin: 0px;
      }

      .table>thead:first-child>tr:first-child>th {

         text-align: center;
      }

      .table>thead>tr>th,
      .table>tbody>tr>td {
         
         vertical-align: middle;
      }

      .table>tbody>tr:hover {
         box-shadow: inset 2px 1px 8px 2px wheat;
         /* box-shadow: inset 1px 1px 4px 1px black; */
      }

      .table-responsive {
         overflow-y: auto;
         max-height: 400px;
         border: 1px solid #dcd3d3;
      }

      .sticky-thead {
         position: sticky;
         top: -1px;
         bottom: 10px;
         background-color:wheat;
         z-index: 1;

      }

      /* for firefox and other bowser table border style  */
      table {
         width: 100%;
         border-collapse: separate;
         border-spacing: 0;
      }

      table th {
         /* Apply both top and bottom borders to the <th> */
         border-top: 2px solid;
         border-bottom: 2px solid;
         border-right: 2px solid;
      }

      table td {
         /* For cells, apply the border to one of each side only (right but not left, bottom but not top) */
         border-bottom: 2px solid;
         border-right: 2px solid;
      }

      table th:first-child,
      table td:first-child {

         border-left: 2px solid;
      }

      table thead th {
         position: sticky;
         top: 0;
         background-color:#8a6d3bad;
         color:black !important;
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
            <div class="row pt-1">
               <div class="col-lg-10">
                  <h4 class="float-left"><b id="talisthdng"><?= $pagetitle ?></b></h4>
               </div>
               <div class="col-lg-2">
                  <?php if ($showadd == 1) { ?><a class="btn btn-primary float-right" href="add_target.php">Add Target</a><?php } ?>
               </div>
            </div><!-- /.row -->
            <div class="row">
               <div class="panel-body">
                  <form method="post" action="target_exptocsv.php" id="exportForm" target="_blank">

                     <div class="col-md-12" style="padding: 0px;">
                        <div class="col-md-1" id="custoptions" style="padding-left: 0px;">
                           <label for="cat">Category</label>
                           <select name="tcat" id="tcat" class="form-control" onchange="tlfilter()">
                              <option value="">Select</option>
                              <option value="1">Physical</option>
                              <option value="2">Financial</option>
                              <option value="3">Timeline</option>
                              <option value="4">All</option>
                           </select>
                        </div>

                        <div class="col-md-2">
                           <div class="form-group">
                              <label for="target">Target No.</label>
                              <select name="tar" id="tar" class="form-control select" aria-describedby="basic-addon1" data-toggle="tooltip" onchange="tlfilter()">
                                 <option value="">Select</option>
                                 <?php
                                 if (in_array($sessionid, $mgmtemp)) {
                                    $sql2 = "SELECT a.id,a.tar_no FROM target a  where  a.tar_no IS NOT NULL GROUP BY a.tar_no DESC";
                                 } else if (in_array($sessionid, $repemp)) {
                                    $sql2 = "SELECT a.id,a.tar_no FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id  LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL GROUP BY a.tar_no DESC ";
                                 } else {
                                    $sql2 = "SELECT a.id,a.tar_no FROM target a  where a.emp_id=$sessionid AND a.tar_no IS NOT NULL GROUP BY a.tar_no DESC";
                                 }

                                 $result = mysqli_query($con, $sql2);
                                 while ($row = mysqli_fetch_object($result)) {
                                    echo '<option value="' . $row->tar_no . '">' . $row->tar_no . '</option>';
                                 }
                                 ?>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-2">
                           <div class="form-group">
                              <label for="employee">Employee</label>
                              <select name="emp" id="emp" class="form-control select2 empclass" aria-describedby="basic-addon1" data-toggle="tooltip" onchange="tlfilter()">
                                 <option value="">Select Employee</option>
                                 <?php
                                 if (in_array($sessionid, $mgmtemp)) {
                                    // echo "<script>alert('I am in mgmtemp');</script>";
                                    $sql3 = "SELECT a.id,a.fullname FROM mstr_emp a RIGHT JOIN target b ON a.id=b.emp_id group by a.id ORDER BY a.fullname ASC";
                                 } else if (in_array($sessionid, $repemp)) {
                                    // echo "<script>alert('i am in repemp');</script>";
                                    $sql3 = "SELECT b.id,b.fullname FROM mstr_emp b RIGHT JOIN target a ON b.id=a.emp_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL group by b.id ORDER BY b.fullname ASC";
                                 } else {
                                    $sql3 = "SELECT a.id,a.fullname FROM mstr_emp a LEFT JOIN target b ON a.id=b.emp_id where b.emp_id=$sessionid group by a.id ORDER BY a.fullname ASC";
                                 }
                                 $result = mysqli_query($con, $sql3);

                                 while ($row = mysqli_fetch_object($result)) {
                                    echo '<option value="' . $row->id . '">' . $row->fullname . '</option>';
                                 }
                                 ?>
                              </select>
                           </div>
                        </div>

                        <!-- Wtg. Achievement is commening for the update -->

                        <!-- <div class="col-md-1">
                           <div class="form-group">
                              <label for="target">Wtg Achvmt</label>
                              <select name="wgt_ach" id="wgt_ach" class="form-control" onchange="tlfilter()">
                                 <option value="">Select</option>
                                 <option value="20">0-20</option>
                                 <option value="40">21-40</option>
                                 <option value="60">41-60</option>
                                 <option value="80">61-80</option>
                                 <option value="100">81-100</option>
                              </select>
                           </div>
                        </div> -->

                        <div class="col-md-1">
                           <div class="form-group">
                              <label for="date">From Date</label>
                              <input type="text" name="fdate" id="fdate" class="form-control input-sm dtt" value="<?= $tr_created ?>" readonly placeholder="Select Date">
                           </div>
                        </div>

                        <div class="col-md-1">
                           <div class="form-group">
                              <label for="date">To Date</label>
                              <input type="text" name="tdate" id="tdate" class="form-control input-sm dtt" value="<?= $ach_created ?>" readonly placeholder="Select Date">
                           </div>
                        </div>

                        <div class="col-md-1">
                           <div class="form-group" id="resetdiv" style="display: none;">
                              <input type="button" value="Date Reset" class="btn btn-sm btn-warning" onclick="resetForm()" style="margin-top: 20px;">
                           </div>
                        </div>
                        <div class="col-md-2">
                           <div class="form-group">
                              <label for="status">Status</label>
                              <select name="status" id="status" class="form-control" onchange="tlfilter()">
                                 <option value="">Select</option>
                                 <option value="0">Pending</option>
                                 <option value="1">Approved</option>
                                 <option value="2">Cancelled</option>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-1 m-0 p-0 pt-2 " style="padding-top:15px;">
                           <input type="hidden" name="action" value="targetlist">
                           <button type="button" class="btn btn-primary" style="font-weight:600" id="excelButton">Excel</button>
                           <button type="button" class="btn btn-warning " id="pdfButton">PDF</button>
                        </div>
                     </div>
                  </form>
               </div>
            </div>

            <div class="row">
               <div class="panel panel-default">
                  <div class="panel-body" style="padding:2px">
                     <div class="table-responsive" id="tlist">
                        <table class="table table-bordered table-hover" id="example" style="width:100%">
                           <thead class="sticky-thead">
                              <tr>
                                 <th style="width:5%; ">S/N</th>
                                 <th style="width:2%;">Target No</th>
                                 <th style="width:2%;">Category</th>
                                 <th>Employee</th>
                                 <th>Supervisor</th>
                                 <th>Quantity</th>
                                 <th>Amount</th>
                                 <th>Timeline</th>
                                 <!-- <th>Wtg Achvmt</th> -->
                                 <!-- <th>Department</th> -->
                                 <th>Target Created</th>
                                 <th>Achmt Updated</th>
                                 <th>Status</th>
                                 <th style="width:15%;">Operation</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php

                              //$sql = "SELECT a.id,a.tar_no,a.tar_cat,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id where a.tar_no IS NOT NULL GROUP BY A.tar_no;";
                              $result = $con->query($sql);
                              if ($result->num_rows > 0) {
                                 $sl = 0;
                                 while ($row = $result->fetch_assoc()) {
                                    $total_wt_ach_cent = 0;
                                    $id = $row['id'];
                                    $is_ach_added = $db->shownamefromidAlt("COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
                                    $tar_no = $row['tar_no'];
                                    $tar_cat = $row['tar_cat'];
                                    $tarcatname = $db->getCatName($tar_cat);
                                    $fullname = $row['fullname'];
                                    $supervisor = $row['supervisor'];
                                    $frequency = $row['frequency'];
                                    $amnt = $row['amnt'];
                                    $qnty = $row['qnty'];
                                    $tat = $row['tat'];
                                    $status = $row['status'];
                                    $emp_id = $row['emp_id'];


                                    if ($sessionid == $emp_id) {
                                       $showaddach = 1;
                                    } else {
                                       $showaddach = 0;
                                    }


                                    $tr_created = $row['tr_created'];
                                    $tr_created = date('d M Y, h:i a', strtotime($tr_created));

                                    $ach_created = $row['ach_created'];
                                    if ($ach_created !== null) {
                                       $ach_created = date('d M Y, h:i a', strtotime($ach_created));
                                    } else {
                                       $ach_created = "";
                                    }
                                    $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                                    $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                                    $tat_wt_ach_cent = $row['tat_wt_ach_cent'];
                                    $total_wt_ach_cent = $phy_wt_ach_cent + $fin_wt_ach_cent + $tat_wt_ach_cent;

                                    //=======old color=========
                                    // if ($total_wt_ach_cent == 100) $colcode = 'style="background-color:green;color:white;"';
                                    // else if ($total_wt_ach_cent > 80) $colcode = 'style="background-color:blue;color:white;"';
                                    // else if ($total_wt_ach_cent > 60) $colcode = 'style="background-color:yellow;"';
                                    // else if ($total_wt_ach_cent > 40) $colcode = 'style="background-color:violet;"';
                                    // else if ($total_wt_ach_cent > 20) $colcode = 'style="background-color:red;color:white;"';
                                    // else $colcode = 'style="background-color:gray;color:white;"';
                                    //=======old color=========

                                    //=====new color===============
                                    if ($total_wt_ach_cent == 100) $colcode = 'style="background-color:#70db70d9;"'; //green
                                    else if ($total_wt_ach_cent > 80) $colcode = 'style="background-color:#1919dc54;"'; //blue
                                    else if ($total_wt_ach_cent > 60) $colcode = 'style="background-color:#ffff0052;"'; //yellow
                                    else if ($total_wt_ach_cent > 40) $colcode = 'style="background-color:#e87be880;"'; //violet
                                    else if ($total_wt_ach_cent > 20) $colcode = 'style="background-color:#ff080859;"'; //red
                                    else $colcode = 'style="background-color:#8080807d;"'; //gray
                                    //=====new color===============

                                    $sl++;
                              ?>

                                    <tr>
                                       <td><?= $sl ?></td>
                                       <td><?= $tar_no ?></td>
                                       <td><?= $tarcatname ?></td>
                                       <td><?= $fullname ?></td>
                                       <td>
                                          <p>
                                             <?php $de_supervisor = json_decode($supervisor);
                                             $lvl = 0;
                                             foreach ($de_supervisor as $value) {
                                                $lvl++; ?>
                                                L<?= $lvl ?> :
                                                <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?><br>
                                             <?php } ?>
                                          </p>
                                       </td>
                                       <td><?= $qnty ?></td>
                                       <td><?= $amnt ?></td>
                                       <td><?= $tat ?></td>
                                       <!-- <td><?= $total_wt_ach_cent ?>%</td> -->

                                       <td style="width: 80px;"><?= $tr_created ?></td>
                                       <td style="width: 80px;"><?= $ach_created ?></td>
                                       <td style="color:<?php if ($status == 0) {
                                                            echo "#c89130";
                                                         } else if ($status == 1) {
                                                            echo "#3c761f";
                                                         } else if ($status == 2) {
                                                            echo "red";
                                                         } ?>;font-weight:bold;">
                                          <div class="p-1" style="background-color:white;width:fit-content;height:fit-content; margin:auto;margin-top:10%"><?php if ($status == 0) {
                                                                                                                                                               echo "Pending";
                                                                                                                                                            } else if ($status == 1) {
                                                                                                                                                               echo "Approved";
                                                                                                                                                            } else if ($status == 2) {
                                                                                                                                                               echo "Cancelled";
                                                                                                                                                            } ?></div>
                                       </td>
                                       <td style="text-align: center; vertical-align: middle;">
                                          <a class="btn btn-success btn-xs" style="font-weight: bold;" href="target_dtls.php?id=<?= $id ?>">Details</a>
                                          <?php if ($showaddach == 1 && $status == 1) { ?>
                                             <a class="btn btn-primary btn-xs" style="font-weight: bold;" href="update_achv.php?id=<?= $id ?>">Achievement</a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                              <?php
                                 }
                              }
                              ?>

                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
      <script type="text/javascript">
         $(".dtt").datepicker({
            dateFormat: "yy-mm-dd",
            maxDate: 0,
            changeMonth: true,
            changeYear: true,
            onSelect: function(dateText) {
               //alert("hello");
               tlfilter();
            }
         });

         function tlfilter() {
            var tcat = $("#tcat").val();
            var fdate = $("#fdate").val();
            var tdate = $("#tdate").val();
            var tar = $("#tar").val();
            var emp = $("#emp").val();
            var status = $("#status").val();
            var showaddach = <?php echo $showaddach; ?>;
            // alert(showaddach)
            // var dept=$("#dept").val();
            var wgt_ach = $("#wgt_ach").val();
            if ((fdate != '' && tdate != '') || (fdate == '' && tdate == '')) {
               if (fdate != '' && tdate != '') {
                  $("#resetdiv").show();
               }
               $.ajax({
                  url: "target_utility.php",
                  type: "POST",
                  data: {
                     action: "getFltrTLList",
                     tcat: tcat,
                     tar: tar,
                     emp: emp,
                     fdate: fdate,
                     tdate: tdate,
                     wgt_ach: wgt_ach,
                     status: status,
                     showaddach: showaddach
                  },
                  success: function(res) {
                     //console.log(res);
                     $("#tlist").html(res);
                  }
               });
            } else {
               alert("! Please enter from date and to date");
            }
         }

         function resetForm() {
            if ($("#fdate").val() != "" && $("#tdate").val() != "") {
               $("#fdate").val("");
               $("#tdate").val("");
               $("#resetdiv").hide();
               tlfilter();
            }
         }
      </script>

      <script>
         document.getElementById('pdfButton').addEventListener('click', function() {
            document.getElementById('exportForm').setAttribute('action', 'target_pdf.php');
            document.getElementById('exportForm').submit();
         });
         document.getElementById('excelButton').addEventListener('click', function() {
            document.getElementById('exportForm').setAttribute('action', 'target_exptocsv.php');
            document.getElementById('exportForm').submit();
         });
      </script>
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