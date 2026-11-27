<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
include('../workflownotif.php');
$db = new Dbfun($con);
$empid = $_SESSION['ERP_SESS_ID'];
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
   // echo "<pre>";
   // print_r($_POST);
   // echo "</pre>";
   // exit();

   $tar_id = $_POST['tar_id'];
   $codearray = $_POST['code'];
   $categoryarray = $_POST['category'];
   $tar_dtl_idarray = $_POST['tar_dtl_id'];
   $uniquecatarray = array_unique($categoryarray);
   $codearray = array_unique($codearray);
   $tar_dtl_idarray = array_unique($tar_dtl_idarray);

   $tar_dtl_id = $tar_dtl_idarray[0];
   $category = $uniquecatarray[0];
   $code = $codearray[0];
   $tablename = "target_achieved";
   $tablename2 = "target_totals";
   $tablename3 = "target_dtls";

   //foreach ($codearray as $key => $code) {
   //$category = substr($code, -1);

   //$tar_dtl_id = $tar_dtl_idarray[$key];
   //echo"<br>cat=".$category;
   $ach_date_array = $_POST['ach_date' . $code];
   //$achdt=$ach_date_array[0];

   //echo"<br>achdt=".$achdt;exit();
   //$achqntamntarray = $_POST['ach_qntamnt' . $code];
   $allpost = array();
   $allpost['tar_id'] = $tar_id;
   $allpost['tar_dtls_id'] = $tar_dtl_id;
   $sub_sum_achqntyamnt = 0;

   $phy_ach_cent = 0;
   foreach ($ach_date_array as $achkey => $ach_date) {

      if ($category == 1) {
         //$allpost['qnty'] = $ach_qntamnt;
         $allpost['qnty'] = $_POST['ach_qntamnt' . $code][$achkey];
         $sub_sum_achqntyamnt += $_POST['ach_qntamnt' . $code][$achkey];
         $allpost['uom'] = $_POST['ach_uom' . $code][$achkey];
      } else if ($category == 2) {
         $allpost['amnt'] = $_POST['ach_qntamnt' . $code][$achkey];
         $sub_sum_achqntyamnt += $_POST['ach_qntamnt' . $code][$achkey];
         //$allpost['amnt'] = $ach_qntamnt;
      } else if ($category == 3) {
         $allpost['ageing'] = $_POST['ageing'][$achkey];
         $allpost['tat'] = $_POST['ach'][$achkey];
         $allpost['comment'] = mysqli_real_escape_string($con, $_POST['comment' . $code]);

         $ach_tat = $_POST['ach'][$achkey];
         $ach_cent = $_POST['ach_cent' . $code][$achkey];
         $count = $_POST['count'];
         $ach_cent = $ach_cent / $count;
         $ach_wt_cent = $_POST['ach_wt_cent' . $code][$achkey];
         $ach_ageing = $_POST['ageing'][$achkey];
      }
      $allpost['date'] = date("Y-m-d H:i:s", strtotime($ach_date));
      $allpost['ach_cent'] = $_POST['ach_cent' . $code][$achkey];
      $allpost['wt_ach_cent'] = $_POST['ach_wt_cent' . $code][$achkey];
      $allpost['created'] = date("Y-m-d H:i:s");
      $allpost['created_by'] = $_SESSION['ERP_SESS_ID'];
      $addrecord = $db->addRecordtoDatabase($allpost, $tablename);
   }
   // }
   // echo"<pre>";print_r($allpost);echo"</pre>";
   //    $ach_qty = $db->shownamefromidAlt("sum(ach_qty)", "target_totals", "tar_id=$tar_id");
   //    $qty = $db->shownamefromidAlt("sum(tar_qty)", "target_totals", "tar_id=$tar_id");

   // echo "tar_qty=".   $tar_qty = $db->shownamefromidAlt("sum(qnty)", "target_dtls", "id=$tar_dtl_id"); echo"</br>";

   //       // echo "ach_qty=".   $ach_qty = $sub_sum_achqntyamnt + $ach_qty;  echo"</br>";
   // echo "phy_ach_cent=" .  $phy_ach_cent = $ach_qty/$qty*100; echo"</br>";

   // echo "phy_wt_cent from tr_dtls table=" .  $phy_wt_cent = $db->shownamefromidAlt("sum(weight_cent)", "target_dtls", "id=$tar_dtl_id"); echo"</br>";
   // echo "tar_qty from tr_dtls=".   $tar_qty = $db->shownamefromidAlt("sum(qnty)", "target_dtls", "id=$tar_dtl_id");echo"</br>";
   // echo "ach_qty_sum by submit=".   $ach_qty_sum = $_POST['ach_qty_sum']; echo"</br>";

   // echo "wt_ach_cent to add=".   $wt_ach_cent=$ach_qty/$tar_qty*$phy_wt_cent; echo"</br>";

   //    if($wt_ach_cent>$phy_wt_cent){$wt_ach_cent=$phy_wt_cent; $sum_wt_ach_cent=$phy_wt_cent;}
   //    else{$wt_ach_cent=$ach_qty/$tar_qty*$phy_wt_cent;}


   //    $phy_wt_ach = $db->shownamefromidAlt("sum(phy_wt_ach_cent)", "target_totals", "tar_id=$tar_id");
   // echo "ach_wt_cent from tr_dtls" .  $ach_wt_cent=$db->shownamefromidAlt("sum(ach_wt_cent)", "target_dtls", "id=$tar_dtl_id"); echo "<br>";
   //    if($ach_wt_cent==0){ $ach_wt_cent=$wt_ach_cent;}

   //    if(($phy_wt_ach + $wt_ach_cent)>100){$wt_act=100;}
   //    else{$wt_act=$phy_wt_ach + $wt_ach_cent;}
   //    echo "wt_act=". $wt_act; echo "<br>";
   //    if($wt_ach_cent>$phy_wt_cent){$sum_wt_ach_cent=$phy_wt_cent;}else{ $sum_wt_ach_cent=$wt_ach_cent+$ach_wt_cent;}
   //    echo "at last add wt_cent in tr_dtls".($sum_wt_ach_cent);


   //    $ach_qty = $db->shownamefromidAlt("sum(ach_amnt)", "target_totals", "tar_id=$tar_id");
   //    $qty = $db->shownamefromidAlt("sum(tar_amnt)", "target_totals", "tar_id=$tar_id");

   //    echo "tar_qty=".   $tar_qty = $db->shownamefromidAlt("sum(amnt)", "target_dtls", "id=$tar_dtl_id"); echo "<br/>";

   //    echo "ach_qty=".$ach_qty = $sub_sum_achqntyamnt + $ach_qty;echo "<br/>";
   //    echo "phy_ach_cent=" .$phy_ach_cent = $ach_qty/$qty*100;echo "<br/>";

   //    echo "phy_wt_cent from tr_dtls table=" . $phy_wt_cent = $db->shownamefromidAlt("sum(weight_cent)", "target_dtls", "id=$tar_dtl_id");echo "<br/>";
   //    echo "tar_qty from tr_dtls=". $tar_qty = $db->shownamefromidAlt("sum(amnt)", "target_dtls", "id=$tar_dtl_id");echo "<br/>";
   //    echo "ach_qty_sum by submit=". $ach_qty_sum = $_POST['ach_qty_sum'];echo "<br/>";

   // echo "wt_ach_cent to add=".$wt_ach_cent=$sub_sum_achqntyamnt/$tar_qty*$phy_wt_cent;echo "<br/>";
   //    if($wt_ach_cent>$phy_wt_cent){$wt_ach_cent=$phy_wt_cent;}
   //    else{$wt_ach_cent=$sub_sum_achqntyamnt/$tar_qty*$phy_wt_cent;}


   //    $phy_wt_ach = $db->shownamefromidAlt("sum(fin_ach_cent)", "target_totals", "tar_id=$tar_id");
   // echo "ach_wt_cent from tr_dtls" .$ach_wt_cent=$db->shownamefromidAlt("sum(ach_wt_cent)", "target_dtls", "id=$tar_dtl_id");echo"<br>";
   //    // if($ach_wt_cent==0){ $ach_wt_cent=$wt_ach_cent;}

   //    if(($phy_wt_ach + $wt_ach_cent)>100){$wt_act=100;}
   //    else{$wt_act=$ach_wt_cent + $wt_ach_cent;}
   // echo "wt_act=". $wt_act; echo "<br>";
   //    echo "wt_ach_cent to add ".$wt_ach_cent; echo "</br>";
   //    echo "ach_wt_cent from tr_dtls".$ach_wt_cent;echo "</br>";
   //    if($wt_ach_cent>$phy_wt_cent){$sum_wt_ach_cent=$phy_wt_cent;}else{ $sum_wt_ach_cent=$wt_ach_cent+$ach_wt_cent;}
   //    echo "at last add wt_cent in tr_dtls=".($sum_wt_ach_cent);


   // echo "ach_qty from ttotal $ach_qty=".$ach_qty = $db->shownamefromidAlt("sum(ach_tat)", "target_totals", "tar_id=$tar_id"); echo "<br>";
   // echo "tat ach cent from total table $tat_ach_cent=".$tat_ach_cent = $db->shownamefromidAlt("sum(tat_ach_cent)", "target_totals", "tar_id=$tar_id"); echo "<br>";
   // echo "tar wt ach cent form total table $tat_wt_ach_cent=".$tat_wt_ach_cent = $db->shownamefromidAlt("sum(tat_wt_ach_cent)", "target_totals", "tar_id=$tar_id"); echo "<br>";
   // echo "agin from total table $totalageing=".$totalageing = $db->shownamefromidAlt("sum(totalageing)", "target_totals", "tar_id=$tar_id"); echo "<br>";
   // echo "ach_tat=".$ach_tat; echo "<br>";
   // echo "ach_cent=".$ach_cent; echo "<br>";
   // echo "ach_wt_cent=".$ach_wt_cent; echo "<br>";
   // echo "ach_ageing=".$ach_ageing; echo "<br>";
   // echo $ach_tat+$ach_qty; echo"<br>";
   // echo $ach_cent+ $tat_ach_cent; echo"<br>";
   // echo $ach_wt_cent+$tat_wt_ach_cent; echo"<br>";
   // echo $ach_ageing+ $totalageing; echo"<br>";
   // exit();
   if ($addrecord) {

      $totpost = array();

      if ($category == 1) {
         $ach_qty = $db->shownamefromidAlt("sum(ach_qty)", "target_totals", "tar_id=$tar_id");
         $qty = $db->shownamefromidAlt("sum(tar_qty)", "target_totals", "tar_id=$tar_id");

         $tar_qty = $db->shownamefromidAlt("sum(qnty)", "target_dtls", "id=$tar_dtl_id");

         $ach_qty = $sub_sum_achqntyamnt + $ach_qty;
         $phy_ach_cent = $ach_qty / $qty * 100;

         $phy_wt_cent = $db->shownamefromidAlt("sum(weight_cent)", "target_dtls", "id=$tar_dtl_id");
         $phy_tar_wt_cent = $db->shownamefromidAlt("sum(phy_tar_wt_cent)", "target_totals", "tar_id=$tar_id");
         $tar_qty = $db->shownamefromidAlt("sum(qnty)", "target_dtls", "id=$tar_dtl_id");
         $ach_qty_sum = $_POST['ach_qty_sum'];
         $totalachwtper = $_POST['totalachwtper1'];

         $wt_ach_cent = $sub_sum_achqntyamnt / $tar_qty * $phy_wt_cent;
         if ($wt_ach_cent > $phy_wt_cent) {
            $wt_ach_cent = $phy_wt_cent;
         } else {
            $wt_ach_cent = $sub_sum_achqntyamnt / $tar_qty * $phy_wt_cent;
         }


         $phy_wt_ach_prev = $db->shownamefromidAlt("sum(phy_wt_ach_cent)", "target_totals", "tar_id=$tar_id");
         $ach_wt_cent = $db->shownamefromidAlt("sum(ach_wt_cent)", "target_dtls", "id=$tar_dtl_id");
         if ($ach_wt_cent == 0) {
            $ach_wt_cent = $wt_ach_cent;
         }

         if (($phy_wt_ach_prev + $wt_ach_cent) > $phy_tar_wt_cent) {
            $wt_act = $phy_tar_wt_cent;
         } else {
            $wt_act = $phy_wt_ach_prev + $wt_ach_cent;
         }
         if ($wt_ach_cent > $phy_wt_cent) {
            $sum_wt_ach_cent = $phy_wt_cent;
         } else {
            $sum_wt_ach_cent = $wt_ach_cent + $ach_wt_cent;
         }


         $totpost['ach_qty'] =  $ach_qty;
         $totpost['phy_ach_cent'] = $phy_ach_cent;
         $totpost['phy_wt_ach_cent'] = $totalachwtper;
      } else if ($category == 2) {
         $ach_qty = $db->shownamefromidAlt("sum(ach_amnt)", "target_totals", "tar_id=$tar_id");
         $qty = $db->shownamefromidAlt("sum(tar_amnt)", "target_totals", "tar_id=$tar_id");

         $tar_qty = $db->shownamefromidAlt("sum(amnt)", "target_dtls", "id=$tar_dtl_id");

         $ach_qty = $sub_sum_achqntyamnt + $ach_qty;
         $phy_ach_cent = $ach_qty / $qty * 100;

         $phy_wt_cent = $db->shownamefromidAlt("sum(weight_cent)", "target_dtls", "id=$tar_dtl_id");
         $fin_tar_wt_cent = $db->shownamefromidAlt("sum(fin_tar_wt_cent)", "target_totals", "tar_id=$tar_id");

         $tar_qty = $db->shownamefromidAlt("sum(amnt)", "target_dtls", "id=$tar_dtl_id");
         $ach_qty_sum = $_POST['ach_qty_sum'];
         $totalachwtper = $_POST['totalachwtper2'];

         $wt_ach_cent = $sub_sum_achqntyamnt / $tar_qty * $phy_wt_cent;
         if ($wt_ach_cent > $phy_wt_cent) {
            $wt_ach_cent = $phy_wt_cent;
         } else {
            $wt_ach_cent = $sub_sum_achqntyamnt / $tar_qty * $phy_wt_cent;
         }


         $phy_wt_ach_prev = $db->shownamefromidAlt("sum(fin_ach_cent)", "target_totals", "tar_id=$tar_id");
         $ach_wt_cent = $db->shownamefromidAlt("sum(ach_wt_cent)", "target_dtls", "id=$tar_dtl_id");
         if ($ach_wt_cent == 0) {
            $ach_wt_cent = $wt_ach_cent;
         }

         if (($phy_wt_ach_prev + $wt_ach_cent) > $fin_tar_wt_cent) {
            $wt_act = $fin_tar_wt_cent;
         } else {
            $wt_act = $ach_wt_cent + $wt_ach_cent;
         }
         if ($wt_ach_cent > $phy_wt_cent) {
            $sum_wt_ach_cent = $phy_wt_cent;
         } else {
            $sum_wt_ach_cent = $wt_ach_cent + $ach_wt_cent;
         }

         $totpost['ach_amnt'] = $ach_qty;
         $totpost['fin_ach_cent'] = $phy_ach_cent;
         $totpost['fin_wt_ach_cent'] = $totalachwtper;
      } else if ($category == 3) {

         $ach_qty = $db->shownamefromidAlt("sum(ach_tat)", "target_totals", "tar_id=$tar_id");
         $tat_ach_cent = $db->shownamefromidAlt("sum(tat_ach_cent)", "target_totals", "tar_id=$tar_id");
         $tat_wt_ach_cent = $db->shownamefromidAlt("sum(tat_wt_ach_cent)", "target_totals", "tar_id=$tar_id");
         $totalageing = $db->shownamefromidAlt("sum(totalageing)", "target_totals", "tar_id=$tar_id");

         $totpost['ach_tat'] = $ach_tat + $ach_qty;
         $totpost['tat_ach_cent'] =  $ach_cent + $tat_ach_cent;;
         $totpost['tat_wt_ach_cent'] = $ach_wt_cent + $tat_wt_ach_cent;;
         $totpost['totalageing'] = $ach_ageing + $totalageing;
      }
      $topost['ach_wt_cent'] = $sum_wt_ach_cent;
      $asd = $db->updaterecord($topost, $tablename3, "id=$tar_dtl_id");
      $updaterecord = $db->updaterecord($totpost, $tablename2, "tar_id=$tar_id");
      // if ($updaterecord) {
      //    echo "<script>alert('Achievement Submitted Successfully.');window.location.replace('update_achv.php?id=" . $tar_id . "');</script>";
      //    exit();
      // }
      if ($updaterecord) {
         //=========Work Flow Notification============
         $created_on = date('Y-m-d H:i:s');
         $page_url = "achievement/achv_dtls.php?id=$tar_id";
         $type_name = "Achievement";
         $msg = $type_name . " is Pending for Initial Approval";
         $rp_person = $_POST['reportperson'];
         // echo '<script>alert(" ' . $rp_person . ' ");</script>';
         // exit();
         $sql98 = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id = '$rp_person'");
         $result = mysqli_fetch_assoc($sql98);
         if ($result) {
            $rp_person = $result['id'];
         }
         $apprv_id = $rp_person; //reporting person id
         saveNotice($con, $tar_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
         //=========Work Flow Notification============
         echo "<script>alert('Achievement Submitted Successfully.');window.location.replace('update_achv.php?id=" . $tar_id . "');</script>";
         exit();
      }
   }
}

$table = "mstr_emp";

$id = $_GET['id'];

$result = mysqli_query($con, "SELECT a.*, b.id as tar_dtl_id, b.cat,b.descptn, b.amnt,b.tat, b.frequency,b.start_time,b.end_time,b.uom, b.weight_cent,b.qnty, b.uom,c.fullname,c.designation,d.name as grade,e.name as center,f.name as state,g.position,g.reporting_person,h.name as category,i.name as func,j.name as vertical,k.name as bu,l.name as skill,m.name as zone,n.name as districtname,p.lname,q.dept_name,s.name as uomm,s.id as uommid,t.name as workhdname FROM target a LEFT JOIN target_dtls b ON a.id = b.tar_id LEFT JOIN mstr_emp c ON a.emp_id = c.id LEFT JOIN target_mstr_grade d ON a.grade_id=d.id LEFT JOIN target_mstr_center e ON a.cost_cent=e.id LEFT JOIN target_mstr_state f ON a.state=f.id LEFT JOIN target_mstr_category h ON a.cost_cat=h.id LEFT JOIN target_mstr_function i ON a.func=i.id LEFT JOIN target_mstr_businessunit k ON a.bu=k.id LEFT JOIN target_mstr_uom s on s.id=b.uom LEFT JOIN target_mstr_work_type t ON t.id=b.work_head LEFT JOIN target_mstr_vertical j ON a.vert=j.id LEFT JOIN target_mstr_skill l ON a.skill=l.id LEFT JOIN target_mstr_zone m ON a.zone=m.id LEFT JOIN target_mstr_district n ON a.district=n.id LEFT JOIN hr_employee_service_register g ON ((g.ref_id=0 AND g.emp_name=a.emp_id) OR (g.ref_id!=0 AND c.mstr_ref_id = g.ref_id)) LEFT JOIN hr_location p ON p.id=g.location_id LEFT JOIN hr_department q ON q.id=g.department_id WHERE a.id =" . $id);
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
      $uom = $row['uomm'];
      $uommid = $row['uommid'];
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
      $rp_person = $row['reporting_person'];
   }

   $achres = mysqli_query($con, "SELECT * FROM target_achieved WHERE tar_id=$id");
   if ($achres->num_rows > 0) {
      while ($achrow = $achres->fetch_assoc()) {
         $tar_dtls_id = $achrow['tar_dtls_id'];
         $achvdtls[$tar_dtls_id][] = $achrow;
      }
      //echo"<pre>";print_r($achvdtls);echo"</pre>";
   }

   $tartotres = mysqli_query($con, "SELECT * FROM target_totals WHERE tar_id=$id");
   if ($tartotres->num_rows > 0) {
      while ($tartotrec = $tartotres->fetch_assoc()) {
         $ach_qty = $tartotrec['ach_qty'];
         $ach_amnt = $tartotrec['ach_amnt'];
         $ach_tat = $tartotrec['ach_tat'];
         $phy_ach_cent = $tartotrec['phy_ach_cent'];
         $phy_wt_ach_cent = $tartotrec['phy_wt_ach_cent'];
         $fin_ach_cent = $tartotrec['fin_ach_cent'];
         $fin_wt_ach_cent = $tartotrec['fin_wt_ach_cent'];
         $tat_ach_cent = $tartotrec['tat_ach_cent'];
         $tat_wt_ach_cent = $tartotrec['tat_wt_ach_cent'];
         $totalageing = $tartotrec['totalageing'];
      }
      //echo"<pre>";print_r($achvdtls);echo"</pre>";
   }
}


$cudate = date("Y-m-d H:i:s");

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
   <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

   <!-- Bootstrap Core JavaScript -->
   <script src="../js/bootstrap.min.js"></script>


   <script src="../js/clock.js" type="text/javascript"></script>
   <!--//Clock-->

   <!-- date time picker -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">
   <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
   <!-- date time picker -->


   <!-- fa-fa udpate version icons -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <!-- //fa-fa update version icons -->

   <style type="text/css">
      .form-control {
         padding: 0px 3px;
      }

      .table>tbody>tr>td {
         padding: 3px;
      }

      /* .table-hover tbody tr:hover td {
         background-color: #f9fff2;
      } */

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

      input[type="text"] {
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
         <?php require_once('../menu.php'); ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row pt-2">
               <div class="col-lg-10">
                  <h4 class="float-left"><b>Update Achievement</b></h4>
               </div>
               <div class="col-lg-2">
                  <a class="btn btn-primary float-right" href="target_list.php">Target List</a>
               </div>
            </div>
            <div class="row">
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
                                 <label for="Level <?php echo $lvl ?> Supervisor:">L<?php echo $lvl ?> Supervisor: </label>
                                 <?php echo $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?>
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
            foreach ($targetdtls as $emptype => $emptpdtls) {
               if ($emptype == 1) $emptypename = "Office";
               else if ($emptype == 2) $emptypename = "Site";
               else if ($emptype == 3) $emptypename = "Factory";
               foreach ($emptpdtls as $category => $catdtls) {
                  if ($category == 1) {
                     $catname = "Physical";
                     $qntname = "Quantity";
                     $colspan = "4";
                     $style_h = 'style="background-color:#F3E2D7;"';
                     $style_b = 'style="background-color:#fff8f8"';
                  } else if ($category == 2) {
                     $catname = "Financial";
                     $qntname = "Amount";
                     $colspan = "3";
                     $style_h = 'style="background-color:#b3f9ff;"';
                     $style_b = 'style="background-color:#ecfbf7"';
                  } else if ($category == 3) {
                     $catname = "Timeline";
                     $qntname = "Duration";
                     $colspan = "2";
                     $style_h = 'style="background-color:#cefad7;"';
                     $style_b = 'style="background-color:#ecfbf7"';
                  } else if ($category == 4) {
                     $catname = "All";
                     $qntname = "";
                     $colspan = "3";
                  }
            ?>
                  <div class="row" style="position: relative;">
                     <div class="panel panel-default">
                        <div class="panel-heading mystyle" <?php echo $style_h; ?>>
                           <h5><strong><?php echo $catname . " Target for " . $emptypename . " Employee" ?></strong></h5>
                        </div>
                        <div class="panel-body p-0 mystyle" <?php echo $style_b; ?>>
                           <div class="table-responsive">
                              <table class="table table-hover table-bordered">
                                 <thead>
                                    <tr>
                                       <?php if ($category == 3) { ?><th style="width:60px">Work Head</th><?php } ?>
                                       <th style="width:120px;">Target Desc.</th>
                                       <th style="width:80px;">Target <?php echo $qntname ?></th>
                                       <?php if ($category != 2) { ?><th style="width:40px;">Uom</th><?php } ?>
                                       <?php if ($category != 3) { ?><th style="width:30px;">Frequency</th><?php } ?>

                                       <?php if ($category != 3) { ?> <th style="width:120px;">Start Date</th><?php } ?>
                                       <?php if ($category == 3) { ?> <th style="width:80px;">Start Date</th><?php } ?>

                                       <?php if ($category != 3) { ?><th style="width:120px;">End Date</th><?php } ?>
                                       <th style="width:58px;">Weight %</th>
                                       <th colspan="7">Achievement</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $totqntyvalue = 0;
                                    $totweight_cent = 0;
                                    $number = 0;
                                    $max_count = count($catdtls);
                                    foreach ($catdtls as $dtls) {
                                       $tar_id = $dtls['id'];
                                       $tar_dtl_id = $dtls['tar_dtl_id'];
                                       $tar_no = $dtls['tar_no'];
                                       $descptn = $dtls['descptn'];
                                       $uom = $dtls['uomm'];
                                       $uommid = $dtls['uommid'];
                                       // $max_count++;
                                       //$ageing = $dtls['ageing'];

                                       $workhdname = $dtls['workhdname'];

                                       $frequency = $dtls['frequency'];

                                       $start_time = $dtls['start_time'];
                                       $fm_start_time = date("d M Y, h:i a", strtotime($start_time));
                                       $end_time = $dtls['end_time'];
                                       $fm_end_time = date("d M Y, h:i a", strtotime($end_time));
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
                                    ?>
                                       <tr>
                                          <?php if ($category == 3) { ?><td><?php echo $workhdname ?></td><?php } ?>
                                          <td style="text-align:justify;padding-left:8px"><?php echo $descptn ?> <input type="hidden" name="" id="" value="<?php echo $tar_dtl_id ?>"></td>
                                          <td><input type="text" readonly class="form-control input-xs" id="tqnty<?php echo $code ?>" value="<?php echo $qntyvalue ?>"></td>
                                          <?php if ($category != 2) { ?>
                                             <td>
                                                <?php echo $uom ?>

                                             </td>
                                          <?php } ?>
                                          <?php if ($category != 3) { ?><td><?php echo $frequency ?></td><?php } ?>
                                          <td><?php echo $fm_start_time ?></td>
                                          <?php if ($category != 3) { ?><td><?php echo $fm_end_time ?></td><?php } ?>
                                          <td><input type="text" readonly class="form-control input-xs twc<?php echo $category ?>" id="twc<?php echo $code ?>" value="<?php echo $weight_cent ?>"></td>
                                          <td colspan="7" width="10%">
                                             <form method="POST" action="">
                                                <table class="table table-hover table-bordered" style="margin-bottom: 0px;width:550px">
                                                   <thead>
                                                      <tr>
                                                         <?php if ($category != 3) { ?><th width="123.33px">Ach <?php echo $qntname ?></th><?php } ?>
                                                         <?php if ($category == 1) { ?>
                                                            <th width="23.33px">Uom</th>
                                                         <?php } ?>
                                                         <?php if ($category == 3) { ?>
                                                            <th width="183.33px">Completion Date</th>
                                                            </th>
                                                         <?php } else { ?>
                                                            <th width="150px">Date</th>
                                                         <?php } ?>
                                                         <th width="83.33px">Ach %</th>
                                                         <th width="83.33px">Wt Ach %</th>
                                                         <?php if ($category == 3) { ?>
                                                            <th style="width:125px;">
                                                               <?php if ($uommid == 14) {
                                                                  echo "Ageing Days";
                                                               } else if ($uommid == 15) {
                                                                  echo "Ageing Hours";
                                                               } else if ($uommid == 16) {
                                                                  echo "Ageing Minutes";
                                                               } ?>
                                                            </th>
                                                         <?php } else { ?>
                                                            <th width="43.33px"></th>
                                                         <?php } ?>
                                                      </tr>
                                                   </thead>
                                                   <tbody>
                                                      <?php
                                                      if ($category == 3) $timelinecnt = count($achvdtls[$tar_dtl_id]);
                                                      $to_ach_cent = 0;

                                                      foreach ($achvdtls[$tar_dtl_id] as $achdtlls) {
                                                         if ($category == 1) $qntyamnt = $achdtlls['qnty'];
                                                         else if ($category == 2) $qntyamnt = $achdtlls['amnt'];
                                                         $a = 0;
                                                         $a += $qntyamnt;

                                                         $uom = $achdtlls['uom'];
                                                         $ageing = $achdtlls['ageing'];
                                                         $achdate = $achdtlls['date'];
                                                         $achdate = date("d M Y, h:i a", strtotime($achdate));
                                                         $ach_cent = $achdtlls['ach_cent'];
                                                         $to_ach_cent += $ach_cent;
                                                         $wt_ach_cent = $achdtlls['wt_ach_cent'];
                                                         $comment = $achdtlls['comment'];
                                                         $status = $achdtlls['status'];

                                                      ?>
                                                         <!-- dffffffdfdfasdfasdfdsf -->

                                                         <!-- <script>alert(<?php echo $to_ach_cent ?>)</script> -->


                                                         <tr>
                                                            <?php if ($category != 3) { ?> <td><input type="text" class="form-control ach_qntamnt<?php echo $category ?> ach_qntamnt<?php echo $code ?>" readonly value="<?php echo $qntyamnt ?>"></td><?php } ?>
                                                            <?php if ($category == 1) { ?><td><input type="text" class="form-control " readonly value="<?php echo $uom ?>" style="text-align: center;"></td><?php } ?>
                                                            <td><input type="text" class="form-control ach_date<?php echo $category ?>" id="" readonly value="<?php echo $achdate ?>" style="text-align: center;"> </td>
                                                            <td><input type="text" class="form-control" readonly value="<?php echo $ach_cent ?>">
                                                            <td><input type="text" class="form-control" readonly value="<?php echo $wt_ach_cent ?>"></td>
                                                            <?php if ($category == 3) { ?> <td><input type="text" class="form-control" readonly value="<?php echo $ageing ?>"></td><?php } ?>
                                                            <td style="text-align: center; vertical-align: middle;">
                                                               <?php if ($status == 0) { ?>
                                                                  <i class="fa-solid fa-spinner fa-spin fa-2xl" data-toggle="tooltip" data-placement="top" title="Pending" style="color: #000000;"></i>
                                                               <?php } else if ($status == 1) { ?>
                                                                  <i class="fa-solid fa-check-double fa-beat-fade fa-2xl" data-toggle="tooltip" data-placement="top" title="Final Approved" style="color: #45ad00;"></i>
                                                               <?php } else if ($status == 2) { ?>
                                                                  <i class="fa-solid fa-check fa-beat-fade fa-2xl" data-toggle="tooltip" data-placement="top" title="Initial Approved" style="color: #90e091;"></i>
                                                               <?php } else if ($status == 3) { ?>
                                                                  <i class="fa-solid fa-xmark fa-beat-fade fa-2xl" data-toggle="tooltip" data-placement="top" title="Cancelled" style="color: #fb0909;"></i>
                                                               <?php } ?>
                                                            </td>
                                                         </tr>
                                                      <?php } ?>

                                                      <?php if ($category == 1 || $category == 2 || ($category == 3 && $timelinecnt == 0)) { ?>
                                                         <tr class="acaclass<?php echo $code ?> row-to-clone-phy">
                                                            <?php if ($category == 1 || $category == 2) { ?>
                                                               <td>
                                                                  <input type="text" class="form-control input-xs ach_qntamnt<?php echo $category ?> ach_qntamnt numeric_input ach_qntamnt<?php echo $code ?>" name="ach_qntamnt<?php echo $code ?>[]">
                                                               </td>
                                                            <?php }
                                                            if ($category == 1) { ?>
                                                               <td><input type="text" class="form-control input-xs ach_uom" name="ach_uom<?php echo $code ?>[]" readonly value="<?php echo $uom ?>" style="text-align: center;"></td>
                                                            <?php }
                                                            if ($category == 3) {
                                                               $mindttat = ($start_time);
                                                               $number++;

                                                            ?>
                                                               <td class="timelinecat timelinecat<?php echo $number ?>">
                                                                  <input type="hidden" name="" class="mindttat" value="<?php echo $mindttat ?>">
                                                                  <input type="hidden" name="" class="codee" value="<?php echo $code ?>">
                                                                  <input type="text" class="form-control  input-xs ach_date<?php echo $category ?> datetimepicker<?php echo $code ?>" name="ach_date<?php echo $code ?>[] " onkeydown=" return false" style="text-align: center;">
                                                                  <input type="hidden" name="" value="<?php echo $uommid ?>" id="uommid<?php echo $code ?>">
                                                               </td>

                                                            <?php } else {
                                                               if (strtotime($end_time) > strtotime($cudate)) {
                                                                  $maxdt = date("Y-m-d", strtotime($cudate)) . "T" . date("H:i", strtotime($cudate));
                                                               } else $maxdt = date("Y-m-d", strtotime($end_time)) . "T" . date("H:i", strtotime($end_time));
                                                               $mindt = date("Y-m-d", strtotime($start_time)) . "T" . date("H:i", strtotime($start_time));

                                                               // $maxdt = ($end_time);
                                                               // $mindt = ($start_time);
                                                            ?>
                                                               <td>
                                                                  <input type="hidden" name="" class="strttime" value="<?php echo $mindt ?>">
                                                                  <input type="hidden" name="" class="endtime" value="<?php echo $maxdt ?>">
                                                                  <input class="form-control datetimepicker0  datetimepicker<?php echo $code ?> input-xs ach_date<?php echo $category ?> " name="ach_date<?php echo $code ?>[]" id="datetimepicker0" onkeydown="return false;" style="text-align: center;">
                                                                  <script>
                                                                     var min = '<?php echo $mindt; ?>';
                                                                     var max = '<?php echo $maxdt; ?>';
                                                                     var code = '<?php echo $code; ?>';
                                                                     $('.datetimepicker' + code).datetimepicker({
                                                                        format: 'DD-MM-YYYY hh:mm A',
                                                                        minDate: min,
                                                                        maxDate: max,
                                                                     });
                                                                     $('.datetimepicker' + code).data("DateTimePicker").clear()
                                                                  </script>
                                                               </td>

                                                            <?php } ?>


                                                            <td>
                                                               <input type="text" class="form-control input-xs ach_cent" name="ach_cent<?php echo $code ?>[]" readonly>
                                                               <input type="hidden" class="form-control input-xs" id="tstime<?php echo $code ?>" value="<?php echo $start_time ?>" style="width:200px;">
                                                               <input type="hidden" class="code" name="code[]" value="<?php echo $code ?>">
                                                               <input type="hidden" class="tar_dtl_id" name="tar_dtl_id[]" value="<?php echo $tar_dtl_id ?>">
                                                               <input type="hidden" class="category" name="category[]" value="<?php echo $category ?>">
                                                            </td>
                                                            <td><input type="text" class="form-control input-xs ach_wt_cent" name="ach_wt_cent<?php echo $code ?>[]" readonly></td>
                                                            <?php if ($category == 3) { ?>
                                                               <td>
                                                                  <input type="text" class="form-control input-xs ageing" name="ageing[]" readonly>
                                                                  <input type="hidden" class="ach" name="ach[]">
                                                               </td>
                                                               <td></td>
                                                            <?php } else { ?>
                                                               <td class="change<?php echo $code ?>">
                                                                  <button type="button" class="btn btn-primary addmore" data-toggle="tooltip" data-placement="top" title="Add More row"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                               </td>
                                                            <?php } ?>
                                                         </tr>

                                                         <?php if ($category != 3) { ?>
                                                            <tr>
                                                               <td colspan="5"><strong>Total</strong></td>
                                                            </tr>
                                                            <tr>
                                                               <td>
                                                                  <input type="text" class="form-control ach_qty_sum<?php echo $code ?>" readonly name="ach_qty_sum" style="font-weight:bold">
                                                               </td>
                                                               <?php if ($category == 1) { ?> <td colspan="2"></td><?php } ?>
                                                               <?php if ($category == 2) { ?> <td></td><?php } ?>
                                                               <td>
                                                                  <input type="text" name="ach_per<?php echo $category ?>" class="form-control ach_per<?php echo $category ?> ach_per<?php echo $code ?>" value="<?php echo $to_ach_cent ?>" style="font-weight:bold" readonly>
                                                               </td>
                                                               <td>
                                                                  <input type="text" name="wt_ach<?php echo $category ?>" class="form-control wt_ach<?php echo $category ?> wt_ach<?php echo $code ?>" id="" style="font-weight:bold" readonly>
                                                               </td>

                                                            </tr>
                                                         <?php } ?>

                                                      <?php } ?>

                                                   </tbody>
                                                </table>
                                                <?php if (($category == 3 && $timelinecnt != 0 && $ageing > 0)) { ?>
                                                   <div class="col-lg-12 p-0 ">
                                                      <textarea class="form-control commentbox" readonly id="commentbox<?php echo $code ?>" style="display: ;" placeholder="Leave a comment here Reason of Delay" id="floatingTextarea" name="comment<?php echo $code ?>" style="color:#ff3636"><?php echo $comment ?></textarea>
                                                   </div> <?php } ?>

                                                <?php if ($category == 1 || $category == 2 || ($category == 3 && $timelinecnt == 0)) { ?>
                                                   <?php if (($category == 3 && $timelinecnt == 0)) { ?>
                                                      <div class="col-lg-12 p-0 ">
                                                         <textarea class="form-control commentbox" id="commentbox<?php echo $code ?>" style="display: none;" placeholder="Leave a comment here Reason of Delay" id="floatingTextarea" name="comment<?php echo $code ?>" style="color:#ff3636"></textarea>
                                                      </div> <?php } ?>
                                                   <div class="col-lg-12 ">
                                                      <div class="col-lg-10">
                                                         <div class="col-md-12 " style="display:block;padding: 18px 0px 0px 0px;" align="right">
                                                            <strong style="color:red;" class="errormsg errordiv"></strong>
                                                         </div>

                                                         <div class="col" style="display:none ;">
                                                            <?php if ($category != 3) { ?><input type="text" class="form-control totalachqntyamnt<?php echo $category ?>" readonly name="totalachqntyamnt<?php echo $category ?>" id="" value="<?php if ($category == 1) {
                                                                                                                                                                                                                                                   echo $ach_qty;
                                                                                                                                                                                                                                                } else if ($category == 2) {
                                                                                                                                                                                                                                                   echo $ach_amnt;
                                                                                                                                                                                                                                                } else if ($category == 3) {
                                                                                                                                                                                                                                                   echo $ach_tat;
                                                                                                                                                                                                                                                } ?>"><?php } ?>
                                                            <input type="text" class="form-control totalachper<?php echo $category ?>" readonly name="totalachper<?php echo $category ?>" id="" value="<?php if ($category == 1) {
                                                                                                                                                                                                            echo $phy_ach_cent;
                                                                                                                                                                                                         } else if ($category == 2) {
                                                                                                                                                                                                            echo $fin_ach_cent;
                                                                                                                                                                                                         } else if ($category == 3) {
                                                                                                                                                                                                            echo $tat_ach_cent;
                                                                                                                                                                                                         } ?>">
                                                            <input type="text" class="form-control totalachwtper<?php echo $category ?>" readonly name="totalachwtper<?php echo $category ?>" id="" value="<?php if ($category == 1) {
                                                                                                                                                                                                               echo $phy_wt_ach_cent;
                                                                                                                                                                                                            } else if ($category == 2) {
                                                                                                                                                                                                               echo $fin_wt_ach_cent;
                                                                                                                                                                                                            } else if ($category == 3) {
                                                                                                                                                                                                               echo $tat_wt_ach_cent;
                                                                                                                                                                                                            } ?>">
                                                            <?php if ($category == 3) { ?><input type="text" class="form-control totalageing<?php echo $category ?>" readonly name="totalageing<?php echo $category ?>" id="" value="<?php if ($category == 3) {
                                                                                                                                                                                                                                          echo $totalageing;
                                                                                                                                                                                                                                       } ?>"><?php } ?>
                                                         </div>

                                                         <!-- this is comment but important for feature referance  -->

                                                         <!-- <?php if ($category != 3) { ?>
                                                            <div class="col-md-3 p-0 m-0 " style="" align="right">
                                                               <input type="hidden" class="form-control ach_qty_sum<?php echo $code ?>" readonly name="ach_qty_sum">
                                                               <input type="hidden" name="ach_per<?php echo $category ?>" class="form-control ach_per<?php echo $category ?> ach_per<?php echo $code ?>" value="<?php echo $to_ach_cent ?>" style="" readonly>
                                                            </div>
                                                            <div class="col-md-3 p-0 m-0  " style="" align="right">
                                                               <input type="hidden" name="wt_ach<?php echo $category ?>" class="form-control wt_ach<?php echo $category ?> wt_ach<?php echo $code ?>" id="" style="" readonly>
                                                            </div>
                                                         <?php } ?> -->


                                                      </div>
                                                      <div class="col-lg-2">
                                                         <div class="col-md-12">
                                                            <input type="hidden" class="tar_id" name="tar_id" value="<?php echo $tar_id ?>">
                                                            <input type="hidden" name="count" value="<?php echo $max_count ?>">;
                                                            <input type="submit" value="Submit" name="submit" id="submit<?php echo $category ?>" class="btn btn-sm btn-primary submit<?php echo $category ?>" style="font-weight:bold;">
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <input type="hidden" name="reportperson" value="<?php echo $rp_person ?>">

                                                <?php } ?>
                                             </form>
                                          </td>
                                       </tr><?php
                                          } ?>
                                    <tr>
                                       <td <?php if ($category == 3) echo 'colspan="2"'; ?>><strong>Grand Total </strong></td>
                                       <?php if ($category != 2) { ?><td><input type="hidden" class="form-control totqntyvalue<?php echo $category ?>" readonly value="<?php echo $totqntyvalue ?>" style="font-weight:bold"></td><?php } ?>
                                       <?php if ($category == 2) { ?><td><input type="text" class="form-control totqntyvalue<?php echo $category ?>" readonly value="<?php echo number_format((float)$totqntyvalue, 2, '.', ''); ?>" style="font-weight:bold"></td><?php } ?>
                                       <td colspan="<?php echo $colspan ?>"></td>
                                       <td><strong><?php echo number_format((float)$totweight_cent, 2, '.', '');  ?></strong></td>

                                       <?php if ($category == 1) { ?>
                                          <td width="">
                                             <table class="table table-hover table-bordered" style="width:550px">
                                                <tr>
                                                   <td style="font-weight:bold;width:123.33px;"><input type="hidden" class="form-control" id="totachqntamt<?php echo $category ?>" name="totachqntamt<?php echo $category ?>" value="<?php echo $ach_qty ?>" readonly></td>
                                                   <td style="width:40.33px;"></td>
                                                   <td style="width:163px;"></td>
                                                   <td style="font-weight:bold;width:83.33px;"><input type="text" class="form-control" id="totachcent<?php echo $category ?>" name="totachcent<?php echo $category ?>" value="<?php echo $phy_ach_cent ?>" readonly></td>
                                                   <td style="font-weight:bold;width:83.33px;"><input type="text" class="form-control" id="totwtachvcent<?php echo $category ?>" name="totwtachvcent<?php echo $category ?>" value="<?php echo $phy_wt_ach_cent ?>" readonly></td>
                                                   <td style="width:43.33px;"></td>

                                                </tr>
                                             </table>
                                          </td>
                                       <?php }
                                       if ($category == 2) { ?>
                                          <td>
                                             <table class="table table-hover table-bordered" style="width:550px">
                                                <tr>
                                                   <td style="font-weight:bold;width:55px;"><input type="text" class="form-control" id="totachqntamt<?php echo $category ?>" name="totachqntamt<?php echo $category ?>" value="<?php echo $ach_amnt ?>" readonly></td>
                                                   <td style="width:70px;"></td>
                                                   <td style="font-weight:bold;width:36px;"><input type="text" class="form-control" id="totachcent<?php echo $category ?>" name="totachcent<?php echo $category ?>" value="<?php echo $fin_ach_cent ?>" readonly></td>
                                                   <td style="font-weight:bold;width:36px;"><input type="text" class="form-control" id="totwtachvcent<?php echo $category ?>" name="totwtachvcent<?php echo $category ?>" value="<?php echo $fin_wt_ach_cent ?>" readonly></td>
                                                   <td style="width:19px;"></td>
                                                </tr>
                                             </table>
                                          </td>
                                          <?php }
                                       if ($category == 3) {
                                          if ($timelinecnt > 0) { ?>
                                             <td>
                                                <table class="table table-hover table-bordered" style="width:550px">
                                                   <tr>
                                                      <td style="width:90px;"></td>
                                                      <td style="font-weight:bold;width:60px;"><input type="text" class="form-control" id="totachcent<?php echo $category ?>" name="totachcent<?php echo $category ?>" value="<?php echo $tat_ach_cent ?>" readonly></td>
                                                      <td style="font-weight:bold;width:60px;"><input type="text" class="form-control" id="totwtachvcent<?php echo $category ?>" name="totwtachvcent<?php echo $category ?>" value="<?php echo $tat_wt_ach_cent ?>" readonly></td>
                                                      <td style="width:60px;"><input type="hidden" class="form-control totalageing<?php echo $category ?>" readonly value="<?php echo $totalageing ?>"></td>
                                                   </tr>
                                                </table>
                                             </td>

                                          <?php } else { ?>
                                             <td>
                                                <table class="table table-hover table-bordered" style="width:550px">
                                                   <tr>
                                                      <td style="width:55px;"></td>
                                                      <td style="font-weight:bold;width:25px;"><input type="text" class="form-control" id="totachcent<?php echo $category ?>" name="totachcent<?php echo $category ?>" value="<?php echo $tat_ach_cent ?>" readonly></td>
                                                      <td style="font-weight:bold;width:25px;"><input type="text" class="form-control" id="totwtachvcent<?php echo $category ?>" name="totwtachvcent<?php echo $category ?>" value="<?php echo $tat_wt_ach_cent ?>" readonly></td>
                                                      <td style="width:60px;"><input type="hidden" class="form-control totalageing<?php echo $category ?>" name="totalageing<?php echo $category ?>" readonly value="<?php echo $totalageing ?>"></td>
                                                   </tr>
                                                </table>
                                             </td>
                                       <?php }
                                       } ?>
                                    </tr>
                                 </tbody>
                              </table>
                           </div>

                        </div>
                     </div>
                  </div>
            <?php
               }
            } ?>
         </section>
      </div>
      <?php require_once('../footer.php'); ?>
   </div>
   <!-- Metis Menu Plugin JavaScript -->
   <script src="../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../js/startmin.js"></script>

   <script>
      //this code for the timeine category datetimepicker intialization
      var co = $('.timelinecat');
      // alert(co.length);
      for (var i = 1; i <= co.length; i++) {
         var th = $('.timelinecat' + i);
         var today = new Date();
         var code = th.closest("tr").find(".code").val();
         // alert(code);
         var mindttat = th.closest("tr").find(".mindttat").val();
         // alert(mindttat);
         $('.datetimepicker' + code).datetimepicker({
            format: 'DD-MM-YYYY hh:mm A',
            minDate: mindttat,
            maxDate: today,
            // sideBySide: true
         });
         $('.datetimepicker' + code).data("DateTimePicker").clear()
      }

      //this code is for the physical and financial category addmore cod and datetimepicker initalisation
      $(document).ready(function() {
         var count = 0;
         $(document).on('click', '.addmore', function() {
            var clkbtn = $(this);
            var code = clkbtn.closest("tr").find(".code").val();
            var category = clkbtn.closest("tr").find(".category").val();
            var $field = $(this).closest('.row-to-clone-phy');
            var $clone = $field.clone();
            var strttime = clkbtn.closest("tr").find(".strttime").val();
            var endtime = clkbtn.closest("tr").find(".endtime").val();
            var datetimepickerID = "datetimepicker" + (count + 1);
            $clone.find('.datetimepicker0').attr("id", datetimepickerID);
            $clone.find(".change" + code).html(`<button type="button" name="remove" class="btn btn-danger remove" data-toggle="tooltip" data-placement="top" title="Remove row"><i class="fa fa-minus" aria-hidden="true"></i></button>`);
            $clone.find('.datetimepicker0').datetimepicker({
               format: 'DD-MM-YYYY hh:mm A',
               minDate: strttime,
               maxDate: endtime,
            });
            $clone.find('.datetimepicker0').data("DateTimePicker").clear()
            $clone.find('.ach_qntamnt, .ach_cent, .ach_wt_cent').val('')
            $field.parent().children('.row-to-clone-phy').last().after($clone); // append the cloned element after the last child row
            count++;

            $(function() {
               $('[data-toggle="tooltip"]').tooltip()
            })
         });


         $("body").on("click", ".remove", function() {
            var clkbtn = $(this);
            var code = clkbtn.closest("tr").find(".code").val();
            // alert(code);
            var category = clkbtn.closest("tr").find(".category").val();
            // alert(category)
            clkbtn.parents(".acaclass" + code).remove();
            Totalcalculate(category);
         });

         $(document).on('input', '.ach_qntamnt', function() { //for dynamic
            var aqntyelmt = $(this);
            var aqnty = aqntyelmt.val();
            var ach_wt_cent = 0;
            if (isNaN(aqnty)) {
               aqnty = 0;
            }
            var code = aqntyelmt.closest("tr").find(".code").val();
            var category = aqntyelmt.closest("tr").find(".category").val();
            //console.log(code);
            var tqnty = parseFloat($("#tqnty" + code).val());
            var twc = parseFloat($("#twc" + code).val());
            var ach_cent = parseFloat((aqnty / tqnty) * 100);

            if (aqnty > tqnty) {
               ach_wt_cent = parseFloat(twc);
            } else ach_wt_cent = parseFloat((aqnty * twc) / tqnty);
            aqntyelmt.closest("tr").find(".ach_cent").val(ach_cent.toFixed(2));
            aqntyelmt.closest("tr").find(".ach_wt_cent").val(ach_wt_cent.toFixed(2));

            // calculation(category);
         });

         $(".ach_date3").on("dp.change", function() {
            // $(".ach_date3").data(function() { //for clicking only once
            //alert(this.value);//tstime

            var aqntyelmt = $(this);
            var compltndt = aqntyelmt.val();
            var code = aqntyelmt.closest("tr").find('.code').val();
            var tar_id = $(".tar_id").val();
            var category = aqntyelmt.closest("tr").find('.category').val();
            // alert(tar_id);
            var tstime = $('#tstime' + code).val();
            var tqnty = $('#tqnty' + code).val();
            var twc = $('#twc' + code).val();
            var uommid = $('#uommid' + code).val();
            // alert(uommid);
            $.ajax({
               url: "target_utility.php",
               data: {
                  action: "gettatdtls",
                  compltndt: compltndt,
                  tstime: tstime,
                  tqnty: tqnty,
                  twc: twc,
                  tar_id: tar_id,
                  uommid: uommid
               },
               type: 'POST',
               success: function(res) {
                  console.log(res);
                  var jsdata = JSON.parse(res);
                  var ageing = jsdata.ageing;
                  var achcent = jsdata.achcent;
                  var wtachcent = jsdata.wtachcent;
                  var ach = jsdata.ach;
                  var diff = jsdata.diff;
                  // alert(diff)

                  // alert(ach)
                  // alert(achcent)
                  // alert(wtachcent)
                  // alert(ageing)

                  aqntyelmt.closest("tr").find(".ach").val(ach);
                  aqntyelmt.closest("tr").find(".ach_cent").val(achcent);
                  aqntyelmt.closest("tr").find(".ach_wt_cent").val(wtachcent);
                  aqntyelmt.closest("tr").find(".ageing").val(ageing);
                  calculation(category);
                  if (ageing >= 1) {

                     $("#commentbox" + code).css("display", "block");
                  } else if (ageing <= 0) {
                     $("#commentbox" + code).css("display", "none");
                  }
               }
            });

         });


         function calculation(category) {
            // ach_qty
            // ach_amnt
            // phy_ach_cent
            // fin_ach_cent
            // phy_wt_ach_cent
            // fin_wt_ach_cent
            var totachqntamt = 0;
            var totachcent = 0;
            var totwtachvcent = 0;
            var totalageing = 0;
            if (category == 1) {
               totachqntamt += parseFloat(<?php echo $ach_qty ?>);
               totachcent += parseFloat(<?php echo $phy_ach_cent ?>);
               totwtachvcent += parseFloat(<?php echo $phy_wt_ach_cent ?>);
            } else if (category == 2) {
               totachqntamt += parseFloat(<?php echo $ach_amnt ?>);
               totachcent += parseFloat(<?php echo $fin_ach_cent ?>);
               totwtachvcent += parseFloat(<?php echo $fin_wt_ach_cent ?>);
            } else if (category == 3) {
               totachqntamt += parseFloat(<?php echo $ach_tat ?>);
               totachcent += parseFloat(<?php echo $tat_ach_cent ?>);
               totwtachvcent += parseFloat(<?php echo $tat_wt_ach_cent ?>);
               totalageing += parseFloat(<?php echo $totalageing ?>);

            }
            var count = 0;
            $('.twc' + category).each(function() {
               count++;
            });

            $('.ach_date' + category).each(function() {
               var elemnt = $(this);

               var ach_qntamnt = parseFloat(elemnt.closest("tr").find(".ach_qntamnt").val());
               var ach_cent = parseFloat(elemnt.closest("tr").find(".ach_cent").val());
               var ach_wt_cent = parseFloat(elemnt.closest("tr").find(".ach_wt_cent").val());
               var aging = parseInt(elemnt.closest("tr").find(".ageing").val());

               if (isNaN(ach_qntamnt)) ach_qntamnt = 0;
               if (isNaN(ach_cent)) ach_cent = 0;
               if (isNaN(ach_wt_cent)) ach_wt_cent = 0;
               if (isNaN(aging)) aging = 0;


               totachqntamt += parseFloat(ach_qntamnt);
               totachcent += parseFloat(ach_cent);
               totwtachvcent += parseFloat(ach_wt_cent);
               totalageing += parseInt(aging);


            });

            totachcent = totachcent / count;

            $("#totachqntamt" + category).val(totachqntamt.toFixed(2));
            $("#totachcent" + category).val(totachcent.toFixed(2));
            $(".totalachper" + category).val(totachcent.toFixed(2));
            $("#totwtachvcent" + category).val(totwtachvcent.toFixed(2));
            $(".totalachwtper" + category).val(totwtachvcent.toFixed(2));
            $(".totalageing" + category).val(totalageing.toFixed(2));

         }



         function resethtml(html, category) {
            $(html).find('.ach_qntamnt').val("");
            $(html).find('.ach_date' + category).val("");
            $(html).find('.ach_cent').val("");
            $(html).find('.ach_wt_cent').val("");
         }



         // from hear new modified code of sreedhar 
         $(document).ready(function() {
            $(document).on('input', '.ach_qntamnt', function() {
               var aqntyelmt = $(this);
               var category = aqntyelmt.closest("tr").find('.category').val();
               var code = aqntyelmt.closest("tr").find(".code").val();
               var inputs = $('.ach_qntamnt' + code);
               var tqnty = parseFloat($("#tqnty" + code).val());
               var twc = parseFloat($("#twc" + code).val());
               var sum = 0;

               var val3 = $('.ach_qntamnt' + category);
               var sum3 = 0;
               val3.each(function() {
                  var value3 = parseFloat($(this).val());
                  if (!isNaN(value3)) {
                     sum3 += value3;
                  }
               });
               $("#totachqntamt" + category).val(sum3.toFixed(2));
               $('.totalachqntyamnt' + category).val(sum3.toFixed(2));

               inputs.each(function() {
                  var value = parseFloat($(this).val());
                  if (!isNaN(value)) {
                     sum += value;
                  }
               });
               var ach_cent = parseFloat((sum / tqnty) * 100);
               $('.ach_per' + code).val(ach_cent.toFixed(2));
               $('.ach_qty_sum' + code).val(sum.toFixed(2));

               var result = (sum * twc) / tqnty;
               if (result > twc) {
                  result = twc;
                  $('.wt_ach' + code).val(result.toFixed(2));
               } else {
                  $('.wt_ach' + code).val(result.toFixed(2));
               }

               Totalcalculate(category);
            });
            var divisionResults = {};
            var twcElements = document.querySelectorAll('input[id^="twc"]');
            var tqntElements = document.querySelectorAll('input[id^="tqnty"]');
            for (var i = 0; i < twcElements.length; i++) {
               var twcElement = twcElements[i];
               var tqntElement = tqntElements[i];
               var twcValue = parseFloat(twcElement.value);

               var tqntValue = parseFloat(tqntElement.value);
               var division = twcValue / tqntValue;

               var code = twcElement.id.replace('twc', '');
               divisionResults[code] = division;
               var divisionForCode = divisionResults[code];

               // alert(divisionForCode);

               var acd = document.querySelectorAll('.ach_qntamnt' + code);
               var tot = 0;
               for (var j = 0; j < acd.length; j++) {
                  var acdelement = acd[j];
                  var acdvalue = parseFloat(acdelement.value);
                  if (!isNaN(acdvalue)) {
                     tot += acdvalue;
                  }
               }
               divisionForCode = divisionForCode * tot;
               if (divisionForCode > twcValue) {
                  divisionForCode = twcValue;
               }
               var achper = tot / tqntValue * 100;
               $('.ach_qty_sum' + code).val(tot.toFixed(2));
               $('.wt_ach' + code).val(divisionForCode.toFixed(2));
               $('.ach_per' + code).val(achper.toFixed(2));
            }

         });

         function Totalcalculate(category) {
            var val1 = $('.wt_ach' + category);
            var val4 = $('.totqntyvalue' + category).val();
            var val2 = $('#totachqntamt' + category).val();


            var sum1 = 0;
            var sum2 = 0;
            var count = 0;

            val1.each(function() {
               var value1 = parseFloat($(this).val());
               if (!isNaN(value1)) {
                  sum1 += value1;
               }
            });
            sum2 = val2 / val4 * 100;

            $('#totachcent' + category).val(sum2.toFixed(2));
            $('.totalachper' + category).val(sum2.toFixed(2));
            $('.totalachwtper' + category).val(sum1.toFixed(2));
            $('#totwtachvcent' + category).val(sum1.toFixed(2));

         }

         // end of new modified code 

         $(".submit1").click(function() { // this line is changed modifed .
            var isach_qntamnt = 0;
            var isachdate = 0;
            var arr1 = [];
            var $submitButton = $(this); // this line newly modified for the validation 
            var $row = $submitButton.closest("tr"); // this line newly modified for the validation

            $row.find('.ach_date1').each(function(item) { // this line newly modified for the validation 
               var ach_date = $(this).val();
               var ach_qntamnt = $(this).closest("tr").find('.ach_qntamnt').val();

               var aqntyelmt = $(this);
               var compltndt = aqntyelmt.val();
               var code = aqntyelmt.closest("tr").find('.code').val();


               var tstime = aqntyelmt.closest("tr").find('#tstime' + code).val();
               var tstimeDate = new Date(tstime);
               var tstimeFormatted = tstimeDate.toLocaleString('en-US', {
                  hour: 'numeric',
                  minute: 'numeric',
                  second: 'numeric',
                  hour12: true
               });

               var achDate = new Date(ach_date);
               var achFormatted = achDate.toLocaleString('en-US', {
                  hour: 'numeric',
                  minute: 'numeric',
                  second: 'numeric',
                  hour12: true
               });


               if (ach_qntamnt == "") {
                  $(this).parents("form").find('.errormsg').html("! Please Enter Quantity");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $(this).closest("tr").find('.ach_qntamnt').focus();
                  isach_qntamnt = Number(isach_qntamnt + 1);
                  return false;
               } else if (ach_date == "") {
                  $(this).parents("form").find('.errormsg').html("! Please Enter Date");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $(this).focus();
                  isachdate = Number(isachdate + 1);
                  return false;
               }
               if (tstimeFormatted === achFormatted) {
                  $(this).parents("form").find('.errormsg').html("! Target st.date & end date cannot be same");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $('#commentbox' + code).focus();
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

         $(".submit2").click(function() { // this line is changed modifed .
            var isach_qntamnt = 0;
            var isachdate = 0;
            var arr1 = [];
            var $submitButton = $(this); // this line newly modified for the validation 
            var $row = $submitButton.closest("tr"); // this line newly modified for the validation 
            $row.find('.ach_date2').each(function(item) { // this line newly modified for the validation 
               var ach_date = $(this).val();
               var aqntyelmt = $(this);
               var ach_qntamnt = aqntyelmt.closest("tr").find('.ach_qntamnt').val();


               var compltndt = aqntyelmt.val();
               var code = aqntyelmt.closest("tr").find('.code').val();


               var tstime = aqntyelmt.closest("tr").find('#tstime' + code).val();
               var tstimeDate = new Date(tstime);
               var tstimeFormatted = tstimeDate.toLocaleString('en-US', {
                  hour: 'numeric',
                  minute: 'numeric',
                  second: 'numeric',
                  hour12: true
               });

               var achDate = new Date(ach_date);
               var achFormatted = achDate.toLocaleString('en-US', {
                  hour: 'numeric',
                  minute: 'numeric',
                  second: 'numeric',
                  hour12: true
               });


               if (ach_qntamnt == "") {
                  $(this).parents("form").find('.errormsg').html("! Please Enter Amount");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $(this).closest("tr").find('.ach_qntamnt').focus();
                  isach_qntamnt = Number(isach_qntamnt + 1);
                  return false;

               } else if (ach_date == "") {
                  $(this).parents("form").find('.errormsg').html("! Please Enter Date");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $(this).focus();
                  isachdate = Number(isachdate + 1);
                  return false;
               }
               if (tstimeFormatted === achFormatted) {
                  $(this).parents("form").find('.errormsg').html("! Target st.date & end date cannot be same");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $('#commentbox' + code).focus();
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

         $(".submit3").click(function() { // this line is changed modifed .

            var isachdate = 0;
            var arr1 = [];
            var $submitButton = $(this); // this line newly modified for the validation 
            var $row = $submitButton.closest("tr"); // this line newly modified for the validation

            $row.find('.ach_date3').each(function(item) { // this line newly modified for the validation 
               var aqntyelmt = $(this);
               var compltndt = aqntyelmt.val();
               var code = aqntyelmt.closest("tr").find('.code').val();

               var tstime = aqntyelmt.closest("tr").find('#tstime' + code).val();
               var ach_date = $(this).val();

               var tstimeDate = new Date(tstime);
               var tstimeFormatted = tstimeDate.toLocaleString('en-US', {
                  hour: 'numeric',
                  minute: 'numeric',
                  second: 'numeric',
                  hour12: true
               });

               var achDate = new Date(ach_date);
               var achFormatted = achDate.toLocaleString('en-US', {
                  hour: 'numeric',
                  minute: 'numeric',
                  second: 'numeric',
                  hour12: true
               });

               var textarea = $('#commentbox' + code).val();


               if (ach_date == "") {
                  $(this).parents("form").find('.errormsg').html("! Please Enter Date");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $(this).focus();
                  isachdate = Number(isachdate + 1);
                  return false;
               }

               if (tstimeFormatted === achFormatted) {
                  $(this).parents("form").find('.errormsg').html("! Target st.date & end date cannot be same");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $('#commentbox' + code).focus();
                  isachdate = Number(isachdate + 1);
                  return false;
               } else if (textarea === '' && $('#commentbox' + code).css('display') == 'block') {
                  $(this).parents("form").find('.errormsg').html("! Provide reason of Delay");
                  $(this).parents("form").find('.errordiv').show().delay(6000).fadeOut();
                  $('#commentbox' + code).focus();
                  isachdate = Number(isachdate + 1);
                  return false;
               }

            });
            if (isachdate > 0) {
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
               alert(" Only Number enter allowed !!");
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
   <!-- abbr or Tooltip scrit for popup the about of icon or details of the icon by sreedhar. -->
   <script>
      $(function() {
         $('[data-toggle="tooltip"]').tooltip()
      })
   </script>

</body>

</html>