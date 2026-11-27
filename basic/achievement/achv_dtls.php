<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
include('../workflownotif.php');
$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
$tablename2 = "target_apprv_totals";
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



if (isset($_GET['id'])) {
   $target_id = $_GET['id'];
   $result = mysqli_query($con, "SELECT a.*, b.id as targetdtlid, b.id as target_dtls_id, b.cat,b.work_head,b.descptn, b.amnt, b.tat,b.frequency,b.start_time,b.end_time, b.weight_cent,b.qnty, b.uom,c.fullname,c.designation,d.name as grade,e.name as center,f.name as state,g.position,g.reporting_person, h.name as category,i.name as func,j.name as vertical,k.name as bu,l.name as skill,m.name as zone,n.name as districtname,p.lname,q.dept_name,r.name as uomname,r.id as uomid, s.name as workheadname FROM target a LEFT JOIN target_dtls b ON a.id = b.tar_id LEFT JOIN mstr_emp c ON a.emp_id = c.id LEFT JOIN target_mstr_grade d ON a.grade_id=d.id LEFT JOIN target_mstr_center e ON a.cost_cent=e.id LEFT JOIN target_mstr_state f ON a.state=f.id LEFT JOIN target_mstr_category h ON a.cost_cat=h.id LEFT JOIN target_mstr_function i ON a.func=i.id LEFT JOIN target_mstr_businessunit k ON a.bu=k.id LEFT JOIN target_mstr_vertical j ON a.vert=j.id LEFT JOIN target_mstr_skill l ON a.skill=l.id LEFT JOIN target_mstr_zone m ON a.zone=m.id LEFT JOIN target_mstr_district n ON a.district=n.id LEFT JOIN hr_employee_service_register g ON ((g.ref_id=0 AND g.emp_name=a.emp_id) OR (g.ref_id!=0 AND c.mstr_ref_id = g.ref_id)) LEFT JOIN hr_location p ON p.id=g.location_id LEFT JOIN hr_department q ON q.id=g.department_id LEFT JOIN target_mstr_uom r ON r.id=b.uom LEFT JOIN target_mstr_work_type s ON s.id=b.work_head WHERE a.id =" . $target_id);
   if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
         $tar_no = $row['tar_no'];
         $emp_id = $row['emp_id'];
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
         // echo '<script>alert('.$sessionid.')</script>';
         // $rp_person = $row['reporting_person'];
         $values = json_decode($supervisor);
         foreach ($values as $value) {
            $rp_person = $value;
         }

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
         $target_dtls_id = $row['target_dtls_id'];
         // echo "<script>alert($target_dtls_id)</script>" ;
      }

      $achres = mysqli_query($con, "SELECT * FROM target_achieved WHERE tar_id=$target_id");
      if ($achres->num_rows > 0) {
         while ($achrow = $achres->fetch_assoc()) {
            $tar_dtls_id = $achrow['tar_dtls_id'];
            $achvdtls[$tar_dtls_id][] = $achrow;
         }
         //echo"<pre>";print_r($achvdtls);echo"</pre>";
      }

      $tartotres = mysqli_query($con, "SELECT * FROM target_totals WHERE tar_id=$target_id");
      if ($tartotres->num_rows > 0) {
         while ($tartotrec = $tartotres->fetch_assoc()) {
            $ach_qty = $tartotrec['ach_qty'];
            $ach_tat = $tartotrec['ach_tat'];
            $ach_amnt = $tartotrec['ach_amnt'];
            $phy_ach_cent = $tartotrec['phy_ach_cent'];
            $fin_ach_cent = $tartotrec['fin_ach_cent'];
            $tat_ach_cent = $tartotrec['tat_ach_cent'];
            $phy_wt_ach_cent = $tartotrec['phy_wt_ach_cent'];
            $fin_wt_ach_cent = $tartotrec['fin_wt_ach_cent'];
            $tat_wt_ach_cent = $tartotrec['tat_wt_ach_cent'];
         }
         //echo"<pre>";print_r($achvdtls);echo"</pre>";
      }
   }
}

?>
<?php
// $sql98 = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id = '$rp_person'");
// $result = mysqli_fetch_assoc($sql98);
// if ($result) {
//    $rp_person = $result['id'];
// }

//  echo '<script>alert('.$rp_person.')</script>';
if ($sessionid == $rp_person) {
   $show = 1; // intial approve
} else if ($sessionid == 1) {
   $show = 2; ///final approve
} else {
   $show = 0;
}
?>

<?php
if (isset($_POST['submit'])) {
   $referrer = base64_decode($_POST['referrer']);
   $action = $_POST['action_type'];
   $msg = mysqli_real_escape_string($con, $_POST['msg']);
   $ach_id = $_POST['ach_id'];

   // echo '<script>alert("' . $action . '")</script>';
   // echo '<script>alert("' . $msg . '")</script>';
   // echo '<script>alert("' . $ach_id . '")</script>';

   // exit();

   if ($action === 'approve') {
      $ach_id = $_POST['ach_id'];
      $approved_by  = $_SESSION['ERP_SESS_ID'];
      $date = date("Y-m-d H:i:s");
      $sql = mysqli_query($con, "UPDATE `target_achieved` SET `status`=2,`1st_stg_apv_by`='$approved_by',`1st_stg_apv_in`='$date',`desc`='$msg' WHERE `id`='$ach_id'");
      if ($sql) {
         //=========Work Flow Notification============
         $created_on = date('Y-m-d H:i:s');
         $page_url = "achievement/achv_dtls.php?id=$target_id";
         $type_name = "Achievement";
         $msg = $type_name . " is Pending for Final Approval";
         $empid = $sessionid;
         $apprv_id = 1; //Md . k.k. sir
         saveNotice($con, $target_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
         //=========Work Flow Notification============
         if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("Achivment Approved Successfully.");window.location.replace("../approvals/' . $referrer . '");</script>';
            exit();
         } else if ($referrer == "achievement_list.php") {
            echo '<script>alert("Achivment Approved Successfully.");window.location.replace("../achievement/' . $referrer . '");</script>';
            exit();
         } else {
            echo '<script>alert("Achivment Approved Successfully.");window.location.replace("../index.php");</script>';
            exit();
         }
      }
   } elseif ($action === 'fapprove') {

      $category = $_POST['category'];
      $achqntyamnt = $_POST['qntyamnt'];
      $tr_dtls_id = $_POST['tr_dtls_id'];

      // echo "<script>alert($target_id)</script>";
      // echo "<script>alert($tr_dtls_id)</script>";
      // exit();
      $totpost = array();

      if ($category == 1) {
         $qty = $db->shownamefromidAlt("sum(tar_qty)", " target_apprv_totals", "tar_id=$target_id");
         $ach_qty = $db->shownamefromidAlt("sum(ach_qty)", " target_apprv_totals", "tar_id=$target_id");
         $ach_qty = $ach_qty + $achqntyamnt;

         $phy_tar_wt_cent = $db->shownamefromidAlt("sum(phy_tar_wt_cent)", " target_apprv_totals", "tar_id=$target_id");
         // $phy_wt_ach_cent = $db->shownamefromidAlt("sum(phy_wt_ach_cent)", " target_apprv_totals", "tar_id=$target_id");
         $tar_dtls_wt_cent = $db->shownamefromidAlt("sum(weight_cent)", "target_dtls", "id=$tr_dtls_id");
         $wt_ach_cent = $ach_qty / $qty * $phy_tar_wt_cent;
         if ($wt_ach_cent > $tar_dtls_wt_cent) {
            $wt_ach_cent = $tar_dtls_wt_cent;
         }
         $phy_wt_ach_cent = $wt_ach_cent;
         if ($phy_wt_ach_cent > $phy_tar_wt_cent) {
            $phy_wt_ach_cent = $phy_tar_wt_cent;
         }

         $phy_ach_cent = $ach_qty / $qty * 100;

         $totpost['ach_qty'] =  $ach_qty;
         $totpost['phy_ach_cent'] = $phy_ach_cent;
         $totpost['phy_wt_ach_cent'] = $phy_wt_ach_cent;
      } else if ($category == 2) {
         $qty = $db->shownamefromidAlt("sum(tar_amnt)", " target_apprv_totals", "tar_id=$target_id");
         $ach_qty = $db->shownamefromidAlt("sum(ach_amnt)", " target_apprv_totals", "tar_id=$target_id");
         $ach_qty = $ach_qty + $achqntyamnt;

         $phy_tar_wt_cent = $db->shownamefromidAlt("sum(fin_tar_wt_cent)", " target_apprv_totals", "tar_id=$target_id");
         // $phy_wt_ach_cent = $db->shownamefromidAlt("sum(fin_wt_ach_cent)", " target_apprv_totals", "tar_id=$target_id");
         $tar_dtls_wt_cent = $db->shownamefromidAlt("sum(weight_cent)", "target_dtls", "id=$tr_dtls_id");
         $wt_ach_cent = $ach_qty / $qty * $phy_tar_wt_cent;
         if ($wt_ach_cent > $tar_dtls_wt_cent) {
            $wt_ach_cent = $tar_dtls_wt_cent;
         }
         $phy_wt_ach_cent = $wt_ach_cent;
         if ($phy_wt_ach_cent > $phy_tar_wt_cent) {
            $phy_wt_ach_cent = $phy_tar_wt_cent;
         }

         $phy_ach_cent = $ach_qty / $qty * 100;

         $totpost['ach_amnt'] =  $ach_qty;
         $totpost['fin_ach_cent'] = $phy_ach_cent;
         $totpost['fin_wt_ach_cent'] = $phy_wt_ach_cent;
      } else if ($category == 3) {

         $tat_sql = mysqli_query($con, "SELECT `tat`,`ach_cent`, `wt_ach_cent`, `ageing` FROM `target_achieved` WHERE (`tar_id`=$target_id AND `tar_dtls_id`=$tr_dtls_id)");
         $tat_row = mysqli_fetch_assoc($tat_sql);
         $tat = $tat_row['tat'];
         $ach_cent = $tat_row['ach_cent'];
         $wt_ach_cent = $tat_row['wt_ach_cent'];
         $ageing = $tat_row['ageing'];

         $ach_qty = $db->shownamefromidAlt("sum(ach_tat)", "target_apprv_totals", "tar_id=$target_id");
         $tat_ach_cent = $db->shownamefromidAlt("sum(tat_ach_cent)", "target_apprv_totals", "tar_id=$target_id");
         $tat_wt_ach_cent = $db->shownamefromidAlt("sum(tat_wt_ach_cent)", "target_apprv_totals", "tar_id=$target_id");
         $totalageing = $db->shownamefromidAlt("sum(totalageing)", "target_apprv_totals", "tar_id=$target_id");
         $is_ach_added = $db->shownamefromidAlt("COUNT(id)", "target_achieved", "tar_id='$target_id' LIMIT 1");
         // echo "<script>alert($is_ach_added);</script>";
         $a = $tat + $ach_qty;
         $b = (($ach_cent / $is_ach_added) + $tat_ach_cent);
         $c = (($wt_ach_cent) + $tat_wt_ach_cent);
         $d = $ageing + $totalageing;

         $totpost['ach_tat'] = $a;
         $totpost['tat_ach_cent'] =  $b;
         $totpost['tat_wt_ach_cent'] = $c;
         $totpost['totalageing'] = $d;
      }
      // print_r($totpost);
      $updaterecord = $db->updaterecord($totpost, $tablename2, "tar_id=$target_id");
      // exit();
      if ($updaterecord) {
         $ach_id = $_POST['ach_id'];
         $approved_by  = $_SESSION['ERP_SESS_ID'];
         $date =  date("Y-m-d H:i:s");
         $sql = mysqli_query($con, "UPDATE `target_achieved` SET `status`=1,`final_stg_apv_by`='$approved_by',`final_stg_apv_in`='$date',`desc_f`='$msg' WHERE `id`='$ach_id'");
      }
      if ($sql) {
         //=========Work Flow Notification============
         $created_on = date('Y-m-d H:i:s');
         $page_url = "achievement/achv_dtls.php?id=$target_id";
         $type_name = "Achievement";
         $msg = $type_name . " is Final Approved";
         $empid = $sessionid;
         $apprv_id = $emp_id; //Md . k.k. sir
         saveNotice($con, $target_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
         //=========Work Flow Notification============

         if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("Achivment Final Approved Successfully..");window.location.replace("../approvals/' . $referrer . '");</script>';
            exit();
         } else if ($referrer == "achievement_list.php") {
            echo '<script>alert("Achivment Final Approved Successfully..");window.location.replace("../achievement/' . $referrer . '");</script>';
            exit();
         } else {
            echo '<script>alert("Achivment Final Approved Successfully..");window.location.replace("../index.php");</script>';
            exit();
         }
      }
   } elseif ($action === 'cancel') {
      $ach_id = $_POST['ach_id'];
      $approved_by  = $_SESSION['ERP_SESS_ID'];
      $date =  date("Y-m-d H:i:s");
      $sql = mysqli_query($con, "UPDATE `target_achieved` SET `status`=3,`1st_stg_apv_by`='$approved_by',`1st_stg_apv_in`='$date',`desc`='$msg' WHERE `id`='$ach_id'");
      if ($sql) {
         //=========Work Flow Notification============
         $created_on = date('Y-m-d H:i:s');
         $page_url = "achievement/achv_dtls.php?id=$target_id";
         $type_name = "Achievement";
         $msg = $type_name . " is Cancelled in initial Approval stage";
         $empid = $sessionid;
         $apprv_id = $emp_id; //Md . k.k. sir
         saveNotice($con, $target_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
         //=========Work Flow Notification============

         if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("Achivment Cancelled Successfully.");window.location.replace("../approvals/' . $referrer . '");</script>';
            exit();
         } else if ($referrer == "achievement_list.php") {
            echo '<script>alert("Achivment Cancelled Successfully.");window.location.replace("../achievement/' . $referrer . '");</script>';
            exit();
         } else {
            echo '<script>alert("Achivment Cancelled Successfully.");window.location.replace("../index.php");</script>';
            exit();
         }
      }
   } elseif ($action === 'fcancel') {
      $ach_id = $_POST['ach_id'];
      $approved_by  = $_SESSION['ERP_SESS_ID'];
      $date =  date("Y-m-d H:i:s");
      $sql = mysqli_query($con, "UPDATE `target_achieved` SET `status`=3,`final_stg_apv_by`='$approved_by',`final_stg_apv_in`='$date',`desc_f`='$msg' WHERE `id`='$ach_id'");
      if ($sql) {
         //=========Work Flow Notification============
         $created_on = date('Y-m-d H:i:s');
         $page_url = "achievement/achv_dtls.php?id=$target_id";
         $type_name = "Achievement";
         $msg = $type_name . " is Cancelled in Final Approval Stage";
         $empid = $sessionid;
         $apprv_id = $emp_id; //Md . k.k. sir
         saveNotice($con, $target_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
         //=========Work Flow Notification============

         if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("Achivment Cancelled Successfully.");window.location.replace("../approvals/' . $referrer . '");</script>';
            exit();
         } else if ($referrer == "achievement_list.php") {
            echo '<script>alert("Achivment Cancelled Successfully.");window.location.replace("../achievement/' . $referrer . '");</script>';
            exit();
         } else {
            echo '<script>alert("Achivment Cancelled Successfully.");window.location.replace("../index.php");</script>';
            exit();
         }
      }
   }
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

   <!-- fa-fa udpate version icons -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <!-- //fa-fa update version icons -->


   <style type="text/css">
      .form-control {
         padding: 5px 5px;
      }

      .form-control {
         padding: 0px 3px;
      }

      .table>tbody>tr>td {
         padding: 3px;
         vertical-align: middle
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
         vertical-align: middle;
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

      abbr[title] {
         text-decoration: none;
      }

      .align {
         text-align: right;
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
                  <form action="target_pdf.php" method="post" target="_blank">
                     <input type="hidden" name="ach_dtls_action_pdf" value="<?php echo $target_id ?>">
                     <button type="submit" class="btn btn-primary btn-s" style="font-weight: bold;">PDF </button>
                     <button type="button" class="btn btn-danger btn-s" onclick="history.back();">Back</button>
                  </form>
               </span>
               <legend>
                  <h3><b><?php if ($emp_type == 1) {
                              echo 'Office';
                           } else if ($emp_type == 2) {
                              echo 'Site';
                           } else {
                              echo 'Factory';
                           } ?> Employee Target Vs Achievement Details</b></h3>
               </legend>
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
                           $mgmtemp[] = $value;
                           $lvl++; ?>
                           <div class="col-lg-3">
                              <div class="form-group">
                                 <label for="Level <?php echo $lvl ?> Supervisor:">L<?php echo $lvl ?> Supervisor: </label>
                                 <?php echo $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?>
                              </div>
                           </div>
                        <?php }
                        // if (in_array($sessionid, $mgmtemp)) {
                        //    $showaprv = 1;
                        // }
                        // else {
                        //    $showaprv = 0;
                        // }
                        ?>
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
                     $qntname = "Days";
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
                           <h5><strong><?php echo $catname . " Target for " . $emptypename . " Employee" ?></strong></h5>
                        </div>
                        <div class="panel-body p-0 mystyle" <?php if ($category == 3) { ?>style="background-color:#ecfbf7" <?php }
                                                                                                                        if ($category == 2) { ?>style="background-color:#ecfbf7" <?php }
                                                                                                                                                                              if ($category == 1) { ?>style="background-color:#fff8f8" <?php } ?>>
                           <div class="table-responsive">
                              <table class="table table-hover table-bordered m-0">
                                 <thead>
                                    <tr>
                                       <?php if ($category == 3) { ?><th style="width:100px;">Work Head</th><?php } ?>
                                       <th style="width:<?php if ($category != 1) echo "200px";
                                                         else echo "100px"; ?>">Target Desc.</th>
                                       <th style="width:<?php if ($category != 1) echo "100px";
                                                         else echo "70px"; ?>">Target <?php echo $qntname ?></th>
                                       <?php if ($category == 1 || $category == 3) { ?><th style="width:40px;">Uom</th><?php } ?>
                                       <?php if ($category == 1 || $category == 2) { ?><th style="width:<?php if ($category == 2) {
                                                                                                            echo "70px";
                                                                                                         } else echo "20px"; ?>">Frequency</th><?php } ?>
                                       <th style="width:90px;">Start Date</th>
                                       <?php if ($category == 1 || $category == 2) { ?><th style="width:90px;">End Date</th><?php } ?>
                                       <th style="width:<?php if ($category != 1) {
                                                            echo "80px";
                                                         } else echo "50px"; ?>">Weight %</th>
                                       <th colspan="7">Achievement</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $manual_tot_achper = 0;
                                    $manual_tot_wtper = 0;
                                    $totqntyvalue = 0;
                                    $totweight_cent = 0;
                                    $tot_ageing = 0;
                                    $count = 0;
                                    $a = 0;
                                    $b = 0;
                                    $tat_wt_ach_cent_a = 0;
                                    foreach ($catdtls as $dtls) {
                                       //print_r($dtls);
                                       $tar_no = $dtls['tar_no'];
                                       $uomname = $dtls['uomname'];
                                       $uomid = $dtls['uomid'];
                                       $workheadname = $dtls['workheadname'];
                                       $targetdtlid = $dtls['targetdtlid'];
                                       $start_time = $dtls['start_time'];
                                       $tstime = $start_time;
                                       $start_time = date("d M Y, h:i a", strtotime($start_time));
                                       $end_time = $dtls['end_time'];
                                       $end_time = date("d M Y, h:i a", strtotime($end_time));

                                       $totweight_cent += $weight_cent = $dtls['weight_cent'];

                                       if ($category == 1) {
                                          $qntyvalue = $dtls['qnty'];
                                       } else if ($category == 2) {
                                          $qntyvalue = $dtls['amnt'];
                                       } else if ($category == 3) {
                                          $qntyvalue = $dtls['tat'];
                                       }
                                       $weight_cent = $dtls['weight_cent'];

                                       $totqntyvalue += $qntyvalue; ?>
                                       <tr>
                                          <?php if ($category == 3) { ?><td style="text-align:left;padding-left:8px"><?php echo $workheadname; ?></td><?php } ?>
                                          <td style="text-align:left;padding-left:8px"><?php echo $dtls['descptn']; ?></td>
                                          <td><?php echo $qntyvalue; ?></td>
                                          <?php if ($category == 1 || $category == 3) { ?><td><?php echo $uomname; ?></td><?php } ?>
                                          <?php if ($category == 1 || $category == 2) { ?><td><?php echo $dtls['frequency']; ?></td><?php } ?>
                                          <td><?php echo $start_time ?></td>
                                          <?php if ($category == 1 || $category == 2) { ?><td><?php echo $end_time; ?></td><?php } ?>
                                          <td><?php echo $dtls['weight_cent']; ?></td>
                                          <td colspan="7" width="10%">
                                             <table class="table table-hover table-bordered" style="margin-bottom: 0px;width:740px;">
                                                <thead>
                                                   <tr>
                                                      <?php if ($category == 1 || $category == 2) { ?>
                                                         <th width="15%">Ach <?php echo $qntname ?></th>
                                                      <?php }
                                                      if ($category == 1) { ?><th width="10%">Uom</th><?php } ?>
                                                      <th width="15%" colspan="<?php if ($category != 1) echo 2; ?>">Date</th>
                                                      <th width="10%">Achieved %</th>
                                                      <th width="10%">Wtg Achieved %</th>
                                                      <?php if ($category == 3) { ?><th width="10%">Ageing in <?php echo $uomname ?></th><?php } ?>
                                                      <th width="7%">Status</th>
                                                      <th style="width:20%">Action</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php

                                                   $sumqntyamnt = 0;
                                                   $sumqntyachper = 0;
                                                   foreach ($achvdtls[$targetdtlid] as $achdtlls) {
                                                      // echo "<script>alert($targetdtlid);</script>";
                                                      $ach_id = $achdtlls['id'];
                                                      $date = $achdtlls['date'];
                                                      $compltndt = $date;
                                                      $status = $achdtlls['status'];
                                                      $comment = $achdtlls['comment'];
                                                      $datee = date("d M Y, h:i a", strtotime($date));
                                                      if ($category == 1) {
                                                         $qntyamnt = $achdtlls['qnty'];
                                                         if ($status == 1) {
                                                            $sumqntyamnt += $qntyamnt;
                                                            $manual_tot_achper += $qntyamnt;
                                                            $manual_tot_wtper = $manual_tot_achper;
                                                         }
                                                      } else if ($category == 2) {
                                                         $qntyamnt = $achdtlls['amnt'];
                                                         if ($status == 1) {
                                                            $sumqntyamnt += $qntyamnt;
                                                            $manual_tot_achper += $qntyamnt;
                                                            $manual_tot_wtper = $manual_tot_achper;
                                                         }
                                                      } else if ($category == 3) {
                                                         //$qntyamnt=$achdtlls['tat'];
                                                         if ($status == 1) {
                                                            $tat_sql = mysqli_query($con, "SELECT `tat`,`ach_cent`, `wt_ach_cent`, `ageing` FROM `target_achieved` WHERE (`tar_id`=$target_id AND `tar_dtls_id`=$targetdtlid)");
                                                            $tat_row = mysqli_fetch_assoc($tat_sql);
                                                            $ach_cent = $tat_row['ach_cent'];
                                                            $wt_ach_cent = $tat_row['wt_ach_cent'];
                                                            $is_ach_added = $db->shownamefromidAlt("COUNT(id)", "target_achieved", "tar_id='$target_id' LIMIT 1");
                                                            $ach_cent = $ach_cent / $is_ach_added;
                                                            $tat_wt_ach_cent_a = $tat_wt_ach_cent_a + $wt_ach_cent;
                                                            $tat_ach_cent_a = round(($tat_ach_cent_a + $ach_cent), 2);
                                                            $tat_wt_ach_cent_a = round($tat_wt_ach_cent_a, 2);
                                                         }
                                                         if ($uomid == 14) {
                                                            $diff = strtotime($date) - strtotime($start_time);
                                                            if ($status == 1) {
                                                               $diffdays = round($diff / (60 * 60 * 24));
                                                            } else {
                                                               $diffdays = 0.00;
                                                            }
                                                            $tot_ageing += $diffdays - $qntyvalue;
                                                         } else if ($uomid == 15) {
                                                            $diff = strtotime($date) - strtotime($start_time);
                                                            if ($status == 1) {
                                                               $diffdays = round($diff / (60 * 60));
                                                            } else {
                                                               $diffdays = 0.00;
                                                            }
                                                            $tot_ageing += $diffdays - $qntyvalue;
                                                         } else if ($uomid == 16) {
                                                            $diff = strtotime($date) - strtotime($start_time);
                                                            if ($status == 1) {
                                                               $diffdays = round($diff / (60));
                                                            } else {
                                                               $diffdays = 0.00;
                                                            }
                                                            $tot_ageing += $diffdays - $qntyvalue;
                                                         }
                                                         $ageing = $achdtlls['ageing'];
                                                         // echo "<script>alert(".$tot_ageing.")</script>";
                                                      }
                                                      $uom = $achdtlls['uom'];
                                                      $ach_cent = $achdtlls['ach_cent'];
                                                      $wt_ach_cent = $achdtlls['wt_ach_cent'];
                                                      $code = $ach_id . $category;
                                                   ?>
                                                      <tr>
                                                         <!-- <form action="" method="post" class="form<?php echo $code ?>"> -->
                                                         <?php if ($category == 1 || $category == 2) { ?>
                                                            <td style="text-align:right" ;>
                                                               <input type="hidden" name="qntyamnt" value="<?php echo $qntyamnt ?>" class="qntyamnt<?php echo $code ?>">
                                                               <input type="hidden" name="category" value="<?php echo $category ?>" class="category<?php echo $code ?>">
                                                               <input type="hidden" name="tr_dtls_id" value="<?php echo $targetdtlid ?>" class="tr_dtls_id<?php echo $code ?>">
                                                               <?php echo $qntyamnt ?>
                                                            </td>
                                                         <?php } ?>
                                                         <?php if ($category == 1) { ?><td align="center"><?php echo $uom ?></td><?php } ?>
                                                         <td colspan="<?php if ($category != 1) echo 2; ?>"><?php echo $datee ?></td>
                                                         <td style="text-align:right" ;><?php echo $ach_cent ?></td>
                                                         <td style="text-align:right" ;><?php echo $wt_ach_cent ?></td>
                                                         <?php if ($category == 3) { ?>
                                                            <td align="center" >
                                                               <input type="hidden" name="tr_dtls_id" value="<?php echo $targetdtlid ?>" class="tr_dtls_id<?php echo $code ?>">
                                                               <input type="hidden" name="category" value="<?php echo $category ?>" class="category<?php echo $code ?>">
                                                               <?php echo $ageing ?>
                                                            </td>
                                                         <?php } ?>

                                                         <td style="text-align: center; vertical-align: middle;" >

                                                            <?php if ($status == 0) { ?>
                                                               <i class="fa-solid fa-spinner fa-spin  fa-2xl" data-toggle="tooltip" data-placement="top" title="Pending"  style="color: #000000;"></i>
                                                            <?php } else if ($status == 1) { ?>
                                                               <i class="fa-solid fa-check-double  fa-2xl" data-toggle="tooltip" data-placement="top" title="Final Approved" style="color: #45ad00;"></i>
                                                            <?php } else if ($status == 2) { ?>
                                                               <i class="fa-solid fa-check  fa-2xl" data-toggle="tooltip" data-placement="top" title="Initial Approved" style="color: #90e091;"></i>
                                                            <?php } else if ($status == 3) { ?>
                                                               <i class="fa-solid fa-xmark  fa-2xl" data-toggle="tooltip" data-placement="top" title="Cancelled" style="color: #fb0909;"></i>
                                                            <?php } ?>
                                                         </td>
                                                         <!-- </form> -->
                                                         <td style="text-align:center; vertical-align:middle">
                                                            <input type="hidden" class="code" name="code[]" value="<?php echo $code ?>">
                                                            <input type="hidden" class="ach_id_id" value="<?php echo $ach_id ?>" name="ach_id">
                                                            <?php if ($show == 1 && $status == 0) {

                                                            ?>
                                                               <button type="button" class="btn btn-primary btn-xs appvbtn" name="action" onclick="appvfun('approve',<?php echo $ach_id ?>)" value="approve" data-target="#exampleModal2" data-toggle="modal">Approve</button>
                                                               <button type="submit" class="btn btn-danger btn-xs" name="action" onclick="appvfun('cancel',<?php echo $ach_id ?>)" value="cancel" data-target="#exampleModal2" data-toggle="modal">Cancel</button>
                                                            <?php }
                                                            if ($show == 2 && $status == 2) { ?>
                                                               <button type="submit" class="btn btn-primary btn-xs sub<?php echo $code ?> dkdk" name="action" onclick="appvfun('fapprove',<?php echo $ach_id ?>, <?php echo $code ?>)" value="fapprove" data-target="#exampleModal2" data-toggle="modal">Approve</button>
                                                               <button type="submit" class="btn btn-danger btn-xs" name="action" onclick="appvfun('fcancel',<?php echo $ach_id ?>)" value="fcancel" data-target="#exampleModal2" data-toggle="modal">Cancel</button>
                                                            <?php } ?>
                                                            <button type="button" class="btn btn-primary btn-xs details" data-toggle="modal" data-target="#exampleModal" value="<?php echo $ach_id ?>" name="details">Details</button>


                                                         </td>

                                                      </tr>
                                                      <?php if ($category == 3) {
                                                         if ($comment != '') { ?>
                                                            <tr>
                                                               <td colspan="7" style="text-align:justify;">
                                                                  <?php echo $comment ?>
                                                               </td>
                                                            </tr>
                                                      <?php }
                                                      } ?>

                                                   <?php } ?>
                                                   <?php
                                                   $sumqntyachper = round((($sumqntyamnt / $qntyvalue) * 100), 2);
                                                   $sumqntyachper = number_format((float)$sumqntyachper, 2, '.', '');
                                                   $sumqntywtachper = (($sumqntyamnt / $qntyvalue) * $weight_cent);

                                                   if ($sumqntywtachper > $weight_cent) {
                                                      $sumqntywtachper = number_format((float)$weight_cent, 2, '.', '');
                                                   } else $sumqntywtachper = number_format((float)$sumqntywtachper, 2, '.', '');


                                                   ?>
                                                   <?php if ($category != 3) { ?>
                                                      <tr>
                                                         <td colspan="7">
                                                            <center><strong>Total</strong></center>
                                                         </td>
                                                      </tr>
                                                      <tr>
                                                         <td><strong><?php echo number_format((float)$sumqntyamnt, 2, '.', '') ?></strong>
                                                         </td>
                                                         <?php if ($category == 1) { ?> <td colspan=""></td>
                                                            <td></td><?php } ?>
                                                         <?php if ($category == 2) { ?> <td colspan="<?php if ($category == 2) echo 2; ?>"></td><?php } ?>
                                                         <td>
                                                            <strong><?php echo $sumqntyachper ?></strong>
                                                         </td>
                                                         <td>
                                                            <strong><?php echo $sumqntywtachper ?></strong>
                                                         </td>
                                                         <td></td>
                                                         <td></td>

                                                      </tr>
                                                   <?php } ?>
                                                </tbody>
                                             </table>
                                          </td>
                                       </tr><?php
                                          } ?>
                                    <tr>

                                       <?php if ($category != 3) { ?>
                                          <td colspan="<?php if ($category == 1) echo 2; ?>"><strong>Grand Total </strong></td>
                                          <?php if ($category == 2) { ?><td><strong><?php echo number_format((float)$totqntyvalue, 2, '.', ''); ?></strong></td> <?php } ?>
                                          <td colspan="<?php echo $colspan ?>"></td><?php } ?>

                                       <?php if ($category == 3) { ?>
                                          <td colspan="3"><strong>Grand Total </strong></td>
                                          <!-- <td><?php echo $totqntyvalue ?></td> -->
                                          <td colspan="2"></td>
                                       <?php } ?>

                                       <td><strong><?php echo number_format((float)$totweight_cent, 2, '.', '') ?></strong></td>
                                       <?php
                                       if ($category == 1) { ?>
                                          <!-- <td width="70px"><?php echo $ach_qty ?></td> -->
                                          <td>
                                             <table class="table table-hover table-bordered" style="width:740px">
                                                <tr>
                                                   <td style="width:15%"></td>
                                                   <td style="width:10%"></td>
                                                   <td style="width:15%"></td>
                                                   <td style="width:10%"><strong>
                                                         <?php // $phy_ach_cent 
                                                         $manual_tot_achper = $manual_tot_achper / $totqntyvalue * 100;
                                                         echo number_format((float)$manual_tot_achper, 2, '.', '');
                                                         ?>
                                                      </strong>
                                                   </td>
                                                   <td style="width:10%"><strong>
                                                         <?php //$phy_wt_ach_cent 
                                                         $manual_tot_wtper = $manual_tot_wtper / $totqntyvalue * $totweight_cent;
                                                         if ($manual_tot_wtper > $totweight_cent) {
                                                            $manual_tot_wtper = $totweight_cent;
                                                         }
                                                         echo number_format((float)$manual_tot_wtper, 2, '.', '');
                                                         ?>
                                                      </strong>
                                                   </td>
                                                   <td style="width:7%"></td>
                                                   <td style="width:20%"></td>
                                                </tr>
                                             </table>
                                          </td>
                                       <?php } else if ($category == 2) { ?>

                                          <td>
                                             <table class="table table-hover table-bordered" style="width:740px">
                                                <tr>
                                                   <td width="15%"><strong><?php echo number_format((float)$manual_tot_achper, 2); ?></strong></td>
                                                   <td width="15%"></td>
                                                   <td width="10%"><strong><?php // $fin_ach_cent 
                                                                           $manual_tot_achper = $manual_tot_achper / $totqntyvalue * 100;
                                                                           echo number_format((float)$manual_tot_achper, 2, '.', '');
                                                                           ?>
                                                      </strong>
                                                   </td>
                                                   <td width="10%"><strong><?php // $fin_wt_ach_cent 
                                                                           $manual_tot_wtper = $manual_tot_wtper / $totqntyvalue * $totweight_cent;
                                                                           if ($manual_tot_wtper > $totweight_cent) {
                                                                              $manual_tot_wtper = $totweight_cent;
                                                                           }
                                                                           echo number_format((float)$manual_tot_wtper, 2, '.', '');
                                                                           ?>
                                                      </strong>
                                                   </td>
                                                   <td width="7%"></td>
                                                   <td width="20%"></td>
                                                </tr>
                                             </table>
                                          </td>
                                       <?php } else if ($category == 3) {
                                       ?>
                                          <td>
                                             <table class="table table-hover table-bordered" style="width:740px">
                                                <tr>
                                                   <td width="15%"></td>
                                                   <td width="10%"><strong><?php
                                                                           echo number_format((float)$tat_ach_cent_a, 2, '.', '');  ?></strong></td>
                                                   <td width="10%"><strong><?php echo $tat_wt_ach_cent_a; ?></strong></td>
                                                   <td width="10%"></td>
                                                   <td width="7%"></td>
                                                   <td width="20%"></td>
                                                </tr>
                                             </table>

                                          </td>
                                       <?php } ?>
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
         </section>

         <!-- Modal -->
         <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">
                  <div class="modal-header" style="background-color: #d2f0ff;">
                     <h5 class="modal-title" style="font-weight: bold;">Status Details</h5>
                  </div>
                  <div class="modal-body " id="dalist">

                  </div>
                  <div class="modal-footer p-1">
                     <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                  </div>
               </div>
            </div>
         </div>
         <!-- modal completed code -->


         <!-- modal for the approve button and cancel button  -->
         <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">
                  <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLabel">New message</h5>
                  </div>
                  <form action="" method="post" name="form">
                     <div class="modal-body">
                        <div class="form-group">
                           <input type="hidden" name="ach_id" class="mod_ach_id" value="">
                           <input type="hidden" name="action_type" class="mod_action" value="">
                           <input type="hidden" name="qntyamnt" class="qntyamnt" value="">
                           <input type="hidden" name="category" class="category" value="">
                           <input type="hidden" name="tr_dtls_id" class="tr_dtls_id" value="">
                           <!-- <input type="hidden" name="tat_ach_cent" class="tat_ach_cent" value="">
                           <input type="hidden" name="tat_wt_ach_cent" class="tat_wt_ach_cent" value="">
                           <input type="hidden" name="tat_ageing" class="tat_ageing" value=""> -->
                           <label for="message-text" class="col-form-label">Message:</label>
                           <textarea class="form-control p-1" id="message-text" name="msg" required></textarea>
                        </div>
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer) ?>">
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                     </div>
                  </form>

               </div>
            </div>
         </div>

         <!-- modal end code for the approve bt -->

      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
   </div>
   <!-- /#wrapper -->

   <!-- Metis Menu Plugin JavaScript -->
   <script src="../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../js/startmin.js"></script>
   <script>
      $(document).ready(function() {
         $('.details').click(function() {
            var val = $(this);
            val = val.val();
            $.ajax({
               url: "target_utility.php",
               type: "POST",
               data: {
                  action: "getDetails",
                  detailsid: val
               },
               success: function(res) {
                  //console.log(res);
                  if (res) {
                     $("#dalist").html(res);
                  }
               }
            });
         });
      });
   </script>

   <script>
      function appvfun(ap, achv, code) {
         // alert(ap);
         // alert(achv)
         // alert(code);
         var qntyamnt = $(".qntyamnt" + code).val();
         var category = $(".category" + code).val();
         var tr_dtls_id = $(".tr_dtls_id" + code).val();
         // var tat_ach_cent = $(".tat_ach_cent" + code).val();
         // var tat_wt_ach_cent = $(".tat_wt_ach_cent" + code).val();
         // var tat_ageing = $(".tat_ageing" + code).val();
         // alert(tr_dtls_id)
         $('.mod_ach_id').val(achv);
         $('.mod_action').val(ap);
         $('.qntyamnt').val(qntyamnt);
         $('.category').val(category);
         $('.tr_dtls_id').val(tr_dtls_id);
         // if (category == 3) {
         //    $('.tat_ach_cent').val(tat_ach_cent);
         //    $('.tat_wt_ach_cent').val(tat_wt_ach_cent);
         //    $('.tat_ageing').val(tat_ageing);
         // }



      }
   </script>

   <!-- abbr or Tooltip scrit for popup the about of icon or details of the icon by sreedhar. -->
   <script>
      $(function() {
         $('[data-toggle="tooltip"]').tooltip()
      })
   </script>



</body>

</html>