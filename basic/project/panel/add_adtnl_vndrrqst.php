<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
include_once('../../workflownotif.php');
?>
<?php error_reporting(0); ?>

<!-- ::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: add_adtnl_vndrrqst.php <self page name>
# About Page: This page is used to raise Vendor rate request.

# Creation By: Snigdha Surachita Tripathy 
# Creation Date: 2022-12-02


# Linked Page(s): getbm.php, getvndr_subprj.php, adtnl_vndrrqst.php
# Database Tables: prj_adtnl_rate_rqst, prj_adtnl_rqst


-->
<?php

if(isset($_POST['ratesbmt'])) // Add query
{
$project_name = $_POST['project_name'];
$sub_prjname=$_POST['sp_name'];
$v_name=$_POST['v_name'];
$pur_meet_no = $_POST['pur_meet_no'];
$pur_meet_sl_no=$_POST['pur_meet_sl_no'];
$pur_meet_date=$_POST['pur_meet_date'];
$gstl = $_POST['ttl_gst_amnt'];
$ttlamt = $_POST['final_amount'];
$unit=$_POST['sum_ttl_amnt'];
$wrk_com_day=$_POST['wrk_com_day'];
$terms = mysqli_real_escape_string($con,$_POST['terms']);
$remark= mysqli_real_escape_string($con,$_POST['remark']);
$created_on = date('Y-m-d H:i:s');
$created_by=$_SESSION['ERP_SESS_ID'];
$random = date("Ymdhis");
//echo "INSERT INTO `prj_adtnl_rate_rqst` (`prj_id`,`subprj_id`, `pur_meet_no`, `pur_meet_sl_no`, `pur_meet_date`, `v_name`, `total_unit_price`,`remark`, `total_gst_value`, `total_amnt`, `terms`, `unique_id`, `created_on`, `status`,`created_by`,`wrk_com_day`) VALUES ('$project_name','$sub_prjname', '$pur_meet_no', '$pur_meet_sl_no', '$pur_meet_date', '$v_name', '$unit','$remark', '$gstl', '$ttlamt', '$terms', '$random' ,'$created_on', '1','$created_by','$wrk_com_day')";exit;
  $prj_qry = mysqli_query($con,"INSERT INTO `prj_adtnl_rate_rqst` (`prj_id`,`subprj_id`, `pur_meet_no`, `pur_meet_sl_no`, `pur_meet_date`, `v_name`, `total_unit_price`,`remark`, `total_gst_value`, `total_amnt`, `terms`, `unique_id`, `created_on`, `status`,`created_by`,`wrk_com_day`) VALUES ('$project_name','$sub_prjname', '$pur_meet_no', '$pur_meet_sl_no', '$pur_meet_date', '$v_name', '$unit','$remark', '$gstl', '$ttlamt', '$terms', '$random' ,'$created_on', '1','$created_by','$wrk_com_day')");

  $last_id = mysqli_insert_id($con);// Getting Last inserted record ID , for Telegram purpose

  $squeryl = mysqli_query($con,"INSERT INTO `prj_adtnlraterqst_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$last_id','$remark','$created_by','$created_on','0')");

  if($prj_qry){
		$pur_wts_atch_num=count($_FILES["pur_wts_atch"]["tmp_name"]);
		for( $i=0;$i<$pur_wts_atch_num;$i++) {
			$file_name=$_FILES["pur_wts_atch"]["name"][$i];
			$file_tmp=$_FILES["pur_wts_atch"]["tmp_name"][$i];
			$ext=pathinfo($file_name,PATHINFO_EXTENSION);
      if($file_name!=""){
				$filename=basename($file_name,$ext);
				$newFileName=$filename.time().".".$ext;
				$pth="whatsapp_attch/".$newFileName;
				move_uploaded_file($_FILES["pur_wts_atch"]["tmp_name"][$i],$pth);
			

			$sql_attach = mysqli_query($con,"INSERT INTO `prj_advendor_rate_req_attachment`(`prjm_id`,`unique_id`,`attachment`) VALUES ('$last_id','$random','$newFileName')");
      }
		}

    
		$pur_atch_num=count($_FILES["pur_atch"]["tmp_name"]);
		for( $i=0;$i<$pur_atch_num;$i++) {
			$file_name=$_FILES["pur_atch"]["name"][$i];
			$file_tmp=$_FILES["pur_atch"]["tmp_name"][$i];
			$ext=pathinfo($file_name,PATHINFO_EXTENSION);
      if($file_name!=""){
				$filename=basename($file_name,$ext);
				$newFileName=$filename.time().".".$ext;
				$pth="whatsapp_attch/".$newFileName;
				move_uploaded_file($_FILES["pur_atch"]["tmp_name"][$i],$pth);
			

			$sql_attach = mysqli_query($con,"INSERT INTO `prj_advendor_rate_req_attachment`(`prjm_id`,`type`,`unique_id`,`attachment`) VALUES ('$last_id','2','$random','$newFileName')");
      }
		}

  $cnt = count($_POST['bms']);

    for($i=0; $i < $cnt; $i++){

      $bms_id = $_POST['bms'][$i];
      $subbms_id = mysqli_real_escape_string($con,$_POST['subbms'][$i]);
      $uom = mysqli_real_escape_string($con,$_POST['uom'][$i]);
      $qty = mysqli_real_escape_string($con,$_POST['qty'][$i]);
      $unit_rate = mysqli_real_escape_string($con,$_POST['rate'][$i]);
      $amnt = mysqli_real_escape_string($con,$_POST['amnt'][$i]);
      $cgst = mysqli_real_escape_string($con,$_POST['gst'][$i]);
      $gst_value = mysqli_real_escape_string($con,$_POST['gst_amnt'][$i]);
      $total_value = mysqli_real_escape_string($con,$_POST['ttl_amnt'][$i]);
      $wrk_desc = mysqli_real_escape_string($con,$_POST['wrk_desc'][$i]);
      $bms_query = mysqli_query($con,"INSERT INTO `prj_adtnl_rqst` (`unique_id`,`qty`,`bms_id`,`subbms_id`,`wrk_desc`,`uom`,`unit_rate`,`cgst`,`amnt`,`gst_value`,`total_value`) VALUES ('$random' ,'$qty','$bms_id','$subbms_id','$wrk_desc','$uom','$unit_rate','$cgst','$amnt','$gst_value','$total_value')");
    }
  }
  if ($prj_qry) {
  $msg="Additional Vendor Rate Request Submitted Successfully.";
  echo "<script>window.location.href = 'vw_adtnlvndr_rqst.php?msg=$msg';</script>";

  // include_once('Telegram/server/RateRqstTlgrm.php'); // Telegram Notification
  //header( "refresh:3;url=view_orders.php" );
  }
  $sqls = mysqli_query($con,"SELECT y.*,z.*,x.*,a.`pname`,b.`spname` FROM `prj_adtnl_rate_rqst` y, `prj_adtnl_rqst` z,`prj_rate_rqst_sp` x ,`prj_subproject` b ,`prj_project` a WHERE y.`unique_id` = x.`unique_id` AND z.`unique_id`=y.`unique_id` AND y.prj_id = a.id AND x.sp_id=b.id");
  $data=mysqli_fetch_object($sqls);
  $prj_name = $data->pname;
  $sprj_name = $data->spname;

  $frstapprvr ="82";
  $status_type = "Added";
  $notmsg = "Additional Vendor Rate Request ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project". $prj_name ." for SubProject". $sprj_name . " is Pending for First Stage Approval ";
  sendWfnotification($con,$notmsg,$last_id,"Vendor Rate Request",$prj_name,"",$frstapprvr,"project/panel/vw_adtnlvndr_rqst.php",$created_by);
}


if(isset($_POST['upratesbmt'])) // Add query
{
$vr_id=$_GET['id'];
$random=$_GET['unique_id'];
$project_name = $_POST['project_name'];
$sub_prjname=$_POST['sp_name'];
$gstl = $_POST['ttl_gst_amnt'];
$ttlamt = $_POST['final_amount'];
$unit=$_POST['sum_ttl_amnt'];
$wrk_com_day=$_POST['wrk_com_day'];
$terms = mysqli_real_escape_string($con,$_POST['terms']);
$remark= mysqli_real_escape_string($con,$_POST['remark']);
$pur_meet_no = $_POST['pur_meet_no'];
$pur_meet_sl_no=$_POST['pur_meet_sl_no'];
$pur_meet_date=$_POST['pur_meet_date'];
$created_on = date('Y-m-d H:i:s');
$created_by=$_SESSION['ERP_SESS_ID'];

//echo "UPDATE `prj_adtnl_rate_rqst` SET `subprj_id`='$sub_prjname', `total_unit_price`='$unit',`total_gst_value`='$gstl',`total_amnt`='$ttlamt',`terms`='$terms',`pur_meet_no`='$pur_meet_no',`pur_meet_sl_no`='$pur_meet_sl_no',`pur_meet_date`='$pur_meet_date',`created_by`='$created_by',`created_on`='$created_on',`wrk_com_day`='$wrk_com_day' WHERE `id` = '$vr_id' ";exit;
  $prj_qrys = mysqli_query($con,"UPDATE `prj_adtnl_rate_rqst` SET `subprj_id`='$sub_prjname', `total_unit_price`='$unit',`total_gst_value`='$gstl',`total_amnt`='$ttlamt',`terms`='$terms',`pur_meet_no`='$pur_meet_no',`pur_meet_sl_no`='$pur_meet_sl_no',`pur_meet_date`='$pur_meet_date',`created_by`='$created_by',`created_on`='$created_on',`wrk_com_day`='$wrk_com_day' WHERE `id` = '$vr_id' ");

  $squeryl = mysqli_query($con,"INSERT INTO `prj_adtnlraterqst_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$vr_id','$remark','$created_by','$created_on','5')");

  if($prj_qrys){

    $random = $_POST['unique_id'];

    $pur_wts_atch_num=count($_FILES["pur_wts_atch"]["tmp_name"]);
    for( $a=0;$a<$pur_wts_atch_num;$a++) {
      $file_name=$_FILES["pur_wts_atch"]["name"][$a];
      $file_tmp=$_FILES["pur_wts_atch"]["tmp_name"][$a];
      $ext=pathinfo($file_name,PATHINFO_EXTENSION);
      if($file_name!=""){
        $filename=basename($file_name,$ext);
        $newFileName=$filename.time().".".$ext;
        $pth="whatsapp_attch/".$newFileName;
        move_uploaded_file($_FILES["pur_wts_atch"]["tmp_name"][$a],$pth);
      

      $sql_attach = mysqli_query($con,"INSERT INTO `prj_advendor_rate_req_attachment`(`prjm_id`,`type`,`unique_id`,`attachment`) VALUES ('$vr_id','1','$random','$newFileName')");
      }
    }

		$pur_atch_num=count($_FILES["pur_atch"]["tmp_name"]);
		for( $i=0;$i<$pur_atch_num;$i++) {
			$file_name=$_FILES["pur_atch"]["name"][$i];
			$file_tmp=$_FILES["pur_atch"]["tmp_name"][$i];
			$ext=pathinfo($file_name,PATHINFO_EXTENSION);
      if($file_name!=""){
				$filename=basename($file_name,$ext);
				$newFileName=$filename.time().".".$ext;
				$pth="whatsapp_attch/".$newFileName;
				move_uploaded_file($_FILES["pur_atch"]["tmp_name"][$i],$pth);
			

			$sql_attach = mysqli_query($con,"INSERT INTO `prj_advendor_rate_req_attachment`(`prjm_id`,`type`,`unique_id`,`attachment`) VALUES ('$vr_id','2','$random','$newFileName')");
      }
		}

    $cnt = count($_POST['bms']);
    for($i=0; $i < $cnt; $i++){
    
    $bms_id = $_POST['bms'][$i];
    $subbms_id = mysqli_real_escape_string($con,$_POST['subbms'][$i]);
    $uom = mysqli_real_escape_string($con,$_POST['uom'][$i]);
    $qty = mysqli_real_escape_string($con,$_POST['qty'][$i]);
    $unit_rate = mysqli_real_escape_string($con,$_POST['rate'][$i]);
    $amnt = mysqli_real_escape_string($con,$_POST['amnt'][$i]);
    $cgst = mysqli_real_escape_string($con,$_POST['gst'][$i]);
    $gst_value = mysqli_real_escape_string($con,$_POST['gst_amnt'][$i]);
    $total_value = mysqli_real_escape_string($con,$_POST['ttl_amnt'][$i]);
    $wrk_desc = mysqli_real_escape_string($con,$_POST['wrk_desc'][$i]);
    $bms_query = mysqli_query($con,"UPDATE `prj_adtnl_rqst` SET `wrk_desc`='$wrk_desc',`uom`='$uom',`qty`='$qty',`unit_rate`='$unit_rate',`cgst`='$cgst',`gst_value`='$gst_value',`total_value`='$total_value',`revise_reason`='$revise_reason' WHERE `unique_id` = '$random' AND `bms_id`='$bms_id' AND `subbms_id`='$subbms_id' ");
    }
  }
  if ($prj_qrys) {
  mysqli_query($con,"UPDATE prj_adtnl_rate_rqst  SET stg1_approve='0',stg2_approve='0' WHERE id='$vr_id'");
  $msg="Additional Vendor Rate Request Updated successfully";
  echo "<script>window.location.href = 'vw_adtnlvndr_rqst.php?msg=$msg';</script>";
  }
  else {
  $msgel="Unsuccessfull in Additional Vendor Rate Request adding...retry again";
  }
  $sqls = mysqli_query($con,"SELECT y.*,z.*,x.*,a.`pname`,b.`spname` FROM `prj_adtnl_rate_rqst` y, `prj_adtnl_rqst` z,`prj_rate_rqst_sp` x ,`prj_subproject` b ,`prj_project` a WHERE y.`unique_id` = x.`unique_id` AND z.`unique_id`=y.`unique_id` AND y.prj_id = a.id AND x.sp_id=b.id");
  $data=mysqli_fetch_object($sqls);
  $prj_name = $data->pname;
  $sprj_name = $data->spname;

  $frstapprvr ="82";
  $status_type = "Updated";
  $notmsg = "Additional Vendor Rate Request ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project". $prj_name ." for SubProject". $sprj_name . " is Pending for First Stage Approval ";
  sendWfnotification($con,$notmsg,$last_id,"Vendor Rate Request",$prj_name,"",$frstapprvr,"project/panel/vw_adtnlvndr_rqst.php",$created_by);
  //include_once('Telegram/server/RateRqstTlgrm.php'); // Telegram Notification
}

?>



<!DOCTYPE html>
<html lang="en">
  <head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?php if(isset($_GET['id'])) { echo "Update Additional Vendor Rate Request :"; } else { echo "Additional Vendor Rate Request :" ;} ?>  Suryam Group</title>

  <!-- Bootstrap Core CSS -->
  <link href="../../css/bootstrap.min.css" rel="stylesheet">

  <!-- MetisMenu CSS -->
  <link href="../../css/metisMenu.min.css" rel="stylesheet">

  <!-- Timeline CSS -->
  <link href="../../css/timeline.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="../../css/startmin.css" rel="stylesheet">

  <!-- Morris Charts CSS -->
  <link href="../../css/morris.css" rel="stylesheet">

  <!-- Custom Fonts -->
  <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
  <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- jQuery -->
  <script src="../../js/jquery-3.2.1.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../../js/bootstrap.min.js"></script>

  <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <!-- DATETIMEPICKER CDNs -->

  <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

  <link rel="shortcut icon" href="images/favicon.png" />


  <style>
  label{
  text-align: center;
  }
  </style>



  <!--Clock-->
  <script src="../../js/clock.js" type="text/javascript"></script>
  <!--//Clock-->
  <script>
  $(document).ready(function() { 
  startclock ();
  })
  </script>

  <script>
  // Form Validation
  $(document).ready(function(){

  $("#ratesbmt").click(function(){

  var project_name = $("#project_name").val();
  var v_name = $("#v_name").val();
  var sp_id = $("#sp_name").val();
  // Checking for Blank Fields.

  if( project_name ==''){
  $("#project_name").css("border","2px solid #ec1313");
  alert("Enter Project Name");
  $("#project_name").focus();
  return false;
  }
  else if( sp_id ==''){
  $('#project_name').css("border","1px solid #D3D3D3");

  $("#sp_name").css("border","2px solid #ec1313");
  alert("Select Sub Project");
  $("#sp_name").focus();
  return false;
  }
  else if( v_name ==''){
  $('#project_name,#sp_name').css("border","1px solid #D3D3D3");

  $("#v_name").css("border","2px solid #ec1313");
  alert("Select Vendor Name");
  $("#v_name").focus();
  return false;
  }
  else {
  return true;
  }

  });
  });

  </script>

  <script>
  $(document).ready(function () {
  $('#matid,#project_name,#v_name,#subbms').selectize({
  sortField: 'text'
  });
  });
  </script>

  <script>
  $(function () {
  $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
  });
  </script>

  <script>
  $(document).ready(function() {
  $("#project_name").change(function() { 
  var p_id = $(this).val();
  if(p_id != "") {
  $.ajax({
  url:"getvndr_subprj.php",
  data:{prid:p_id},
  type:'POST',
  success:function(response) {
  var resp = $.trim(response);
  $("#sp_name").html(resp);
  }
  });
  }
  });
  });
  </script>
  <script>
    $(document).ready(function() {
      $("#v_name").change(function() { 
        var p_id = $("#project_name").val();
        var spi = $("#sp_name").val();

        //alert(p_id);
        if(p_id != "") {
          $.ajax({
          url:"adtnl_vndrrqst.php",
          data:{prid:p_id,spr_id:spi},
          type:'POST',
          success:function(response) {
          var resp = $.trim(response);
          $("#vw_all").html(resp);
          }
          });
        }
      });
    });
  </script>
  <script>
  $(document).ready(function() {
  $("#bms").change(function() { 
  var bms = $(this).val();
  //var project = $("#project").val();

  if(bms != "") {
  $.ajax({
  url:"vndr_subms.php",
  data:{bms:bms},
  type:'POST',
  success:function(response) {
  var resp = $.trim(response);
  $("#subbms").html(resp);
  }
  });
  } else {
  $("#subbms").html("<option value=''>Select A BMS First</option>");
  }
  });
  });
  </script>
  <script>
  $(document).ready(function() {              
  $("#subbms<?php echo $i; ?>").change(function() { //alert("HELLO");
  var subbms = $(this).val();
  var bms = $("#bms").val();
  if(subbms != "") {
  $.ajax({
  url:"adtnl_vndr_dtls.php",
  data:{bms:bms,p_id:subbms},
  type:'POST',
  success:function(response) {
  var resp = $.trim(response);
  $("#uom<?php echo $i; ?>").val(resp);
  }
  });
  }
  });
  });
  </script>
  <script>
  $(document).ready(function() {

  $("#subbms<?php echo $i; ?>").change(function() { //alert("HELLO");
  var subbms = $(this).val();
  var bms = $("#bms").val();
  if(subbms != "") {
  $.ajax({
  url:"adtnl_vndr_desc.php",
  data:{bms:bms,p_id:subbms},
  type:'POST',
  success:function(response) {
  var resp = $.trim(response);
  $("#wrk_desc<?php echo $i; ?>").val(resp);

  }
  });
  }
  });
  });
  </script>
  <script>
  $(document).ready(function() {
  var x = 2;
  var y= 2;
  var z= 2;
  $("#add_mtrl").click(function(e){     
  $('#nw_tbl > tbody:last-child').append(
  '<tr>'// need to change closing tag to an opening `<tr>` tag.
  +'<td><select name="bms[]" id="bms'+x+'"  class="form-control bms"><option value="">SELECT BMS</option> <?php $qry = "SELECT x.`unique_id`,y.*,z.* ,y.`id` as yid,z.`id` as zid FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z WHERE x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND z.`bms_type`='Work' GROUP BY y.`bms_work`";$fqry = mysqli_query($con, $qry);while ($getqry = mysqli_fetch_object($fqry)) {echo '<option value="'. $getqry->yid . '">' . $getqry->bms_work .'</option>';} ?></select></td>'
  +' <td><select name="subbms[]" id="subbms'+x+'" data-id="'+x+'" class="form-control"><option value="">--Select--</option></select></td>'
  +'<td> <textarea name="wrk_desc[]" id="wrk_desc'+x+'" data-id="'+x+'" class="form-control" readonly value="" ></textarea></td>'
  +'<td> <input type="text" name="uom[]" id="uom'+x+'" data-id="'+x+'" class="form-control" readonly value="" ></td>'
  +'<td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" required="" class="form-control" value="" onkeyup="return getValues();"></td>'
  +'<td> <input type="text" name="rate[]" id="rate" placeholder="Rate" autocomplete="off" required="" class="form-control" value="" onkeyup="return getValues();"></td>'
  +'<td> <input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" readonly class="form-control amnt" value="" onkeyup="return getValues();"></td>'
  +'<td> <select name="gst[]" id="gst" class="form-control" onchange="return getValues();" style="width: 75px;" required=""><option value="">--Select--</option><option value="0">0</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
  +'<td> <input type="text" name="gst_amnt[]" id="gst_amnt" placeholder="GST Amount" autocomplete="off" readonly class="form-control gst_amnt" value=""></td>'
  +'<td> <input type="text" name="ttl_amnt[]" id="ttl_amnt" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value=""></td>'
  +'<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
  +'</tr>');

  x++;  

  $("#bms"+z).change(function() { 
  var bms = $(this).val();
  if(bms != "") {

  $.ajax({
  url:"vndr_subms.php",
  data:{bms:bms},
  type:'POST',
  success:function(response) {
  var resp = $.trim(response);
  $("#subbms"+y).html(resp);
  y++;
  }
  });
  }
  else {
  $("#subbms"+y).html("<option value=''>Select A Godown First</option>");
  }
  });
  $("#subbms"+z).change(function() { 

  var dataId = $(this).attr("data-id");

  var subbms = $("#subbms"+dataId).val();
  var bms = $("#bms").val();
  $.ajax({
  url:"adtnl_vndr_dtls.php",
  data:{bms:bms,p_id:subbms},
  type:'POST',
  success:function(response) {
  var resp = $.trim(response);
  $("#uom"+dataId).val(resp);

  }
  });
  }); 

  $("#subbms"+z).change(function() { 

  var data_Id = $(this).attr("data-id");

  var subbms = $("#subbms"+data_Id).val();
  var bms = $("#bms").val();
  $.ajax({
  url:"adtnl_vndr_desc.php",
  data:{bms:bms,p_id:subbms},
  type:'POST',
  success:function(response) {
  var resp = $.trim(response);
  $("#wrk_desc"+data_Id).val(resp);

  }
  });
  }); 
  z++;
  });



  $("#nw_tbl").on("click", "#rmv", function() {
  $(this).closest("tr").remove();
  // for calculation removal part
  var cal_sum = 0;
  var cal_gst = 0;
  var cal_grss = 0;


  $(".amnt").each(function(){

  cal_sum += +$(this).val();

  });
  $(".gst_amnt").each(function(){

  cal_gst += +$(this).val();

  });
  $(".ttl_amnt").each(function(){

  cal_grss += +$(this).val();

  });


  $(".sum_ttl_amnt").val(cal_sum.toFixed(2));
  $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
  $(".final_amount").val(cal_grss.toFixed(2));
  // end
  });

  });
  </script>
  <style>
  .glyphicon{
  line-height: 0 !important;
  }
  </style>


  </head>
  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

      <?php require_once('../../header.php'); // include Header Portion ?>

      <?php require_once('../../menu.php'); // include Menu Portion ?>

      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
          <h4 class="page-header"><b><?php if(isset($_GET['id'])) { echo "Update Additional Vendor Rate Request :"; } else { echo "Additional Vendor Rate Request :" ;} ?></b></h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <br>

        <?php 
        if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
        ?>

        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->  
          <!-- <span style="float:right;">
          <button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
          </span> --> 

          <span style="float:right;">
          <button onClick='javascript:location.href="vw_adtnlvndr_rqst.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

          <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button> -->
          </span><br><br>


          <form name="form" method="post" class="forms-sample" enctype='multipart/form-data'>
            <?php
            if(isset($_GET['id'])){
            $prid = $_GET['id'];

            $mix = mysqli_query($con, "SELECT SUM(y.`qty`) as mix FROM `prj_order` x, `prj_order_add` y WHERE x.`id`=$prid AND x.`unique_id`=y.`unique_id` ");
            $fetchmix = mysqli_fetch_object($mix);
            }
            ?>

            <script>
              $(document).on("keyup", ".totalqty", function() {
                var sum = 0;
                $(".totalqty").each(function(){
                sum += +$(this).val();
                });
                $("#cntqty").val(sum);
                });
                </script>
                <script type="text/javascript">
                $(document).ready(function(){
                $("[id='dpr']").click(function(){
                //alert(this.value);
                if($(this).val()=="regular"){
                window.location.href = "regular_vndrrqst.php";
                }
                else if($(this).val()=="adtnl") {
                window.location.href = "adtnl_vndrrqst.php";
                }
                });
              });
            </script>

            <div class="fieldVendor">
              <?php if(!isset($_GET['id'])){ ?>
              <div class="col-lg-12">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="project_name">Project Name</label>
                    <?php
                    $mat = "SELECT * FROM `prj_project` WHERE `status`= '1'";
                    $ftchmat = mysqli_query($con,$mat); 
                    ?>
                    <select name="project_name" id="project_name"  class="form-control">
                      <option value="">Select Project</option>
                      <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
                      <?php echo "<option value='" . $rowm->id ."'>" . $rowm->pname."</option>";
                      } ?>
                    </select>
                  </div>
                </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <div id="spnm">
                  <label for="sp_name">Sub Project Name</label>
                  <select name="sp_name" id="sp_name" data-placeholder="Choose a Sub Project..." class="form-control">
                    <option value="">--------------------</option>
                  </select>
                  </div>
                </div>
              </div>

              <div class="col-lg-3">
                <div class="form-group">
                  <div id="spnm">
                    <label for="v_name">Vendor Name</label>
                    <?php  $mat = "SELECT * FROM `prj_vendor` WHERE `vendor_status`= '1'";
                    $ftchmat = mysqli_query($con,$mat); 
                    ?>
                    <select name="v_name" id="v_name" class="form-control">
                      <option value="">Select Vendor</option>
                      <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
                      <?php echo "<option value='" . $rowm->id ."'>" . $rowm->vendor_name."</option>";
                      } ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="wrk_com_day">Work Completion Days</label>
                  <input type="text" name="wrk_com_day" id="wrk_com_day" placeholder="Work Completion Days" autocomplete="off" class="form-control wrk_com_day"  onKeyPress="return validateNumber(event)" value="<?php if(isset($_GET['id'])){ echo $result->wrk_com_day;} ?>">
                </div>
              </div>
            </div>
            <div class="col-lg-12" id="vw_all" style="margin-top: 20px;">
            </div>
            <?php } ?>

            <?php if(isset($_GET['id'])){ ?>
            <div class="col-lg-12">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="project_name">Project Name</label>
                  <?php
                  $ed_id = $_GET['id'];
                  // echo "SELECT y.* FROM `prj_adtnl_rate_rqst` x, `prj_project` y WHERE x.`id` = $ed_id AND x.`prj_id` = y.`id`";
                  $prjqry = mysqli_query($con,"SELECT y.* FROM `prj_adtnl_rate_rqst` x, `prj_project` y WHERE x.`id` = $ed_id AND x.`prj_id` = y.`id` ");
                  $ftchprj = mysqli_fetch_object($prjqry);
                  $pid=$ftchprj->id;

                  ?>
                  <select name="project_name" id="project_name" class="form-control" <?php if(isset($_GET['id'])){echo 'readonly';} ?>>
                    <?php echo "<option value='" . $ftchprj->id ."'>" . $ftchprj->pname."</option>";
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="sp_name">Sub Project Name</label>
                  <div id="spnm">
                    <?php 
                    $idnew = $_GET['id'];
                    // echo "SELECT z.* FROM `prj_adtnl_rate_rqst` x, `prj_rate_rqst_sp` y, `prj_subproject` z WHERE x.`id` = $idnew AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = z.`id`";exit();
                    $subqry = mysqli_query($con,"SELECT z.* FROM `prj_adtnl_rate_rqst` x, `prj_subproject` z WHERE x.`id` = $idnew AND x.`subprj_id` = z.`id`");

                    while($ftchsb = mysqli_fetch_object($subqry)) {
                    ?>

                    <select name="sp_name" id="sp_name" data-placeholder="Choose a Sub Project..." class="form-control">
                      <?php 
                      $spide=$ftchsb->id;
                      echo "<option value='".$ftchsb->id."'>".$ftchsb->spname."</option>";
                      echo "<option value=''>------- Select --------</option>";

                      $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchprj->id";
                      $res = mysqli_query($con, $sql);
                      while($row = mysqli_fetch_object($res)) {
                      echo "<option value='".$row->id."'>".$row->spname."</option>";
                      }
                      ?>
                    </select>
                    <br>
                    <?php } ?>
                  </div>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                <label for="project_name">Vendor Name</label>
                  <?php
                  $ed_id = $_GET['id'];
                  // echo "SELECT y.* FROM `prj_adtnl_rate_rqst` x, `prj_project` y WHERE x.`id` = $ed_id AND x.`prj_id` = y.`id`";
                  $prjqryv = mysqli_query($con,"SELECT x.*,y.* FROM `prj_adtnl_rate_rqst` x,`prj_vendor` y WHERE  x.`id` = $ed_id ANd x.`v_name`=y.`id`AND y.`vendor_status`= '1' ");
                  $ftchprjv = mysqli_fetch_object($prjqryv);


                  ?>
                  <select name="v_name" id="v_name" class="form-control" <?php if(isset($_GET['id'])){echo 'readonly';} ?>>
                    <?php echo "<option value='" . $ftchprjv->id ."'>" . $ftchprjv->vendor_name."</option>";
                  ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="wrk_com_day">Work Completion Days</label>
                  <input type="text" name="wrk_com_day" id="wrk_com_day" placeholder="Work Completion Days" autocomplete="off" class="form-control wrk_com_day"  onKeyPress="return validateNumber(event)" value="<?php if(isset($_GET['id'])){ echo $ftchprjv->wrk_com_day;} ?>">
                </div>
              </div>
            </div>

            <div class="col-lg-12" id="vw_all" style="margin-top: 20px;">
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>Sl. No</th>
                    <th>BMS Name</th>
                    <th>SUBBMS Name</th>
                    <th style="width: 150px;">Work Desc</th>                            
                    <th>UOM</th>
                    <th>Quantity</th>
                    <th>Unit Rate</th>
                    <th>Amount</th>
                    <th style="width: 100px;">GST(IN %)</th>
                    <th>GST Value</th>
                    <th>Total Value</th>
                  </tr>
                </thead>

                <?php
                $new_id = $_GET['id']; 
                $unique_id = $_GET['unique_id'];
                // echo " SELECT x.`unique_id`,y.`bms_work`, z.`sub_bms`,y.`id` as yid, z.`id` as zid ,b.* , a.`unique_id` FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z,`prj_adtnl_rate_rqst` a, `prj_adtnl_rqst` b WHERE  a.`unique_id` ='$unique_id' AND x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND y.`id`=b.`bms_id` AND z.`id`=b.`subbms_id` AND a.`id` = $new_id  AND a.`unique_id` = b.`unique_id` AND z.`bms_type`='Work'";exit();
                $sql_fetchs = mysqli_query($con," SELECT x.`unique_id`,y.`bms_work`, z.`sub_bms`,y.`id` as yid, z.`id` as zid ,b.* , a.`unique_id` FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z,`prj_adtnl_rate_rqst` a, `prj_adtnl_rqst` b WHERE  a.`unique_id` ='$unique_id' AND x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND y.`id`=b.`bms_id` AND z.`id`=b.`subbms_id` AND a.`id` = $new_id  AND a.`unique_id` = b.`unique_id` AND z.`bms_type`='Work' ");

                $i=1;

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

                ?>

                <tbody>
                  <tr>
                    <td><?php echo $i; ?> 
                    <input type="hidden" name="sino[]" id="sino" class="form-control" value="<?php echo $i; ?>"></td>
                    <td>
                    <input type="hidden" name="vr_id[]" id="vr_id" class="form-control" value="<?php echo $fetchs->id; ?>">
                    <input type="hidden" name="unique_id" id="unique_id" class="form-control" value="<?php echo $fetchs->unique_id; ?>">

                    <input type="hidden" name="bms[]" id="bms<?php echo $i; ?>" class="form-control" value="<?php echo $bms=$fetchs->yid; ?>" readonly required>
                    <?php echo $fetchs->bms_work; ?>
                    </td>
                    <td>
                    <input type="hidden" name="subbms[]" id="subbms<?php echo $i; ?>" class="form-control" value="<?php echo $subbms=$fetchs->zid; ?>" readonly required>
                    <?php echo $fetchs->sub_bms; ?>
                    </td>
                    <td> <textarea name="wrk_desc[]" id="wrk_desc"  placeholder="Description" class="form-control" readonly value="" ><?php echo $fetchs->wrk_desc; ?></textarea></td>
                    <td> <input type="text" name="uom[]" id="uom" placeholder="UOM" autocomplete="off" readonly class="form-control"  value="<?php echo $fetchs->uom; ?>"></td>
                    <td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" required="" class="form-control" value="<?php echo $fetchs->qty; ?>" onKeyPress="return validateNumber(event)" onkeyup="return getValues();"></td>
                    <td> <input type="text" name="rate[]" id="rate" placeholder="Rate" autocomplete="off" required="" onKeyPress="return validateNumber(event)" class="form-control" value="<?php echo $fetchs->unit_rate; ?>" onkeyup="return getValues();"></td>
                    <td> <input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" readonly class="form-control amnt" value="<?php echo $fetchs->amnt; ?>" onkeyup="return getValues();"></td>
                    <td > 
                      <select name="gst[]" id="gst" class="form-control" onchange="return getValues();" style="width: 75px;" required="">
                        <?php  echo "<option value='" . $fetchs->cgst."'>" . $fetchs->cgst."</option>";?>
                        <option value="">--Select--</option>
                        <option value="0">0</option>
                        <option value="5">5</option>
                        <option value="12">12</option>
                        <option value="18">18</option>
                        <option value="28">28</option>
                      </select>
                    </td>
                    <td> 
                      <input type="text" name="gst_amnt[]" id="gst_amnt" placeholder="GST Amount" autocomplete="off" value="<?php echo $fetchs->gst_value; ?>" readonly class="form-control gst_amnt" ></td>
                    <td> 
                    <input type="text" name="ttl_amnt[]" id="ttl_amnt" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value="<?php echo $fetchs->total_value; ?>"></td>
                  </tr>
                </tbody>
                <?php
                $i++; 
                } 
                ?>

                <script type="text/javascript">
                  function validateNumber(event) {
                    var key = window.event ? event.keyCode : event.which;
                    if (event.keyCode === 8 || event.keyCode === 46) {
                    return true;
                    } else if ( key < 48 || key > 57 ) {
                    return false;
                    } else {
                    return true;
                    }
                  };
                </script>

                <script>

                  function getValues() {
                    var gst = 0;

                    var obj = document.getElementsByTagName("*");

                    for(var i=0; i<obj.length; i++) {



                    if(obj[i].name == "qty[]"){ 
                    var qty = obj[i].value;

                    }
                    if(obj[i].name == "rate[]"){
                    var rate = obj[i].value;
                    }
                    if(obj[i].name == "gst[]"){
                    var gst = obj[i].value;
                    }

                    if(obj[i].name == "amnt[]") {
                    if(qty > 0 && rate > 0){
                    obj[i].value = (qty * rate).toFixed(2);
                    var amount = obj[i].value;


                    }
                    else{
                    obj[i].value =0 ;
                    }
                    }
                    if(obj[i].name == "gst_amnt[]") {
                    if(amount > 0 && gst >= 0){
                    obj[i].value = (amount * gst/100).toFixed(2);
                    var amount_g = obj[i].value;

                    }
                    else{
                    obj[i].value =0 ;
                    }
                    }

                    if(obj[i].name == "ttl_amnt[]") {
                    if(rate > 0 && amount_g >= 0 && gst >= 0){
                    obj[i].value =(parseFloat(amount) + parseFloat(amount_g));
                    // var amount_g = obj[i].value;

                    }
                    else{
                    obj[i].value =0 ;
                    }
                    }


                    }
                  }
                </script> 
                <tr>
                  <?php
                  $ftch_id = $_GET['id'];
                  $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_adtnl_rate_rqst` WHERE id = $ftch_id ");
                  $qry1 = mysqli_fetch_object($sql_fetch); 
                  ?>
                </tr>
              </table>
              <div class="col-lg-12" style="margin-top: 50px;">
                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="sum_ttl_amnt">Sum Total Amount</label>
                      <input type="text" name="sum_ttl_amnt" id="sum_ttl_amnt" placeholder="Sum Total Amount" readonly="" autocomplete="off" class="form-control sum_ttl_amnt" value="<?php if(isset($_GET['id'])){ echo $qry1->total_unit_price;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-4" >
                    <div class="form-group">
                      <label for="ttl_gst_amnt">Total GST Amount</label>
                      <input type="text" name="ttl_gst_amnt" id="ttl_gst_amnt" placeholder="Total GST Amount" readonly="" autocomplete="off" class="form-control ttl_gst_amnt" value="<?php if(isset($_GET['id'])){ echo $qry1->total_gst_value;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="final_amount">Final Amount</label>
                      <input type="text" name="final_amount" id="final_amount" placeholder="Final Amount" readonly="" autocomplete="off" class="form-control final_amount" value="<?php if(isset($_GET['id'])){ echo $qry1->total_amnt;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="final_amount">STANDARD TERMS AND CONDITIONS</label>
                      <textarea name="terms" id="terms" placeholder="Enter Terms and Conditions" class="form-control"><?php echo $qry1->terms; ?></textarea>                              
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="final_amount">MESSAGE</label>
                      <textarea name="remark" id="remark" placeholder="Enter Message" class="form-control"></textarea>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="project_name"><b>Purchase Meet No</b></label>
                        <input type="text" name="pur_meet_no" id="pur_meet_no" placeholder="Purchase Meet No." class="form-control" value="<?php echo $qry1->pur_meet_no;?>" required="">
                    </div>
                  </div>
                  <div class="col-lg-4">
                      <div class="form-group">
                          <label for="project_name"><b>Purchase Meet Serial No</b></label>
                          <input type="text" name="pur_meet_sl_no" id="pur_meet_sl_no" placeholder="Purchase Meet Serial No" class="form-control" value="<?php echo $qry1->pur_meet_sl_no;?>" required="">
                      </div>
                  </div>
                  <div class="col-lg-4">
                      <div class="form-group">
                          <label for="project_name"><b>Purchase Meet Date</b></label>
                          <input type="date" name="pur_meet_date" id="pur_meet_date" placeholder="Purchase Meet Date" class="form-control" value="<?php echo $qry1->pur_meet_date;?>" required="">
                      </div>
                  </div>
                  <div class="col-lg-4">
                      <div class="form-group">
                          <label for="project_name">
                          <?php 
                          $whtsapp_sql=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_advendor_rate_req_attachment WHERE prjm_id='".$ftch_id."' AND type='1'");
                          if(mysqli_num_rows($whtsapp_sql)>0){?>
                          <b> Add more WhatsApp Attachment</b>
                          <?php }else{?>
                          <b>WhatsApp Attachment</b>
                          <?php }?>
                          </label>
                          <input type="file" name="pur_wts_atch[]" id="pur_wts_atch" class="form-control" multiple="multiple">
                      </div>
                  </div>
                  <div class="col-lg-4">
                      <div class="form-group">
                          <label for="project_name">
                          <?php 
                          $whtsapp_sql1=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_advendor_rate_req_attachment WHERE prjm_id='".$ftch_id."' AND type='2'");
                          if(mysqli_num_rows($whtsapp_sql1)>0){?>
                          <b> Add more Attachment</b>
                          <?php }else{?>
                          <b>Attachment</b>
                          <?php }?>
                          </label>
                          <input type="file" name="pur_atch[]" id="pur_atch" class="form-control" multiple="multiple">
                      </div>
                  </div>
                </div>
                <?php 
                $whtsapp_sql=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_advendor_rate_req_attachment WHERE prjm_id='".$ftch_id."' AND type='1'");
                if(mysqli_num_rows($whtsapp_sql)>0){
                ?>
                <div class="row" id="atch_img">
                  <h6><b>WhatsApp Attachment:</b></h6>
                  <?php 
                  $whtsapp_sql=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_advendor_rate_req_attachment WHERE prjm_id='".$ftch_id."' AND type='1'");
                  
                  while($whtsapp_fecth=mysqli_fetch_object($whtsapp_sql)){
                  ?>
                  <div class="col-lg-2">
                    <?php 
                    $file_name=$whtsapp_fecth->attachment;
                    $ext=pathinfo($file_name,PATHINFO_EXTENSION);
                    if($ext == "gif" || $ext == "jpeg" || $ext == "jpg" || $ext== "png"){
                    ?>
                      <a href="whatsapp_attch/<?php echo $whtsapp_fecth->attachment;?>" target="_blank"><img src="whatsapp_attch/<?php echo $whtsapp_fecth->attachment;?>" style="width:150px;"></a> <button type="button" class="fa fa-remove" style="font-size:24px;color:red" onclick="dlt_atch_img(<?php echo $whtsapp_fecth->id;?>,<?php echo $ftch_id;?>,'1')"></button>
                    <?php }else{?>
                      <a href="whatsapp_attch/<?php echo $whtsapp_fecth->attachment;?>" target="_blank"><?php echo $whtsapp_fecth->attachment;?></a><button type="button" class="fa fa-remove" style="font-size:24px;color:red" onclick="dlt_atch_img(<?php echo $whtsapp_fecth->id;?>,<?php echo $ftch_id;?>,'1')"></button>
                    <?php }?>
                  </div>
                  <?php }?>
                </div>
                <?php }?>

                <?php 
                $attach_sql=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_advendor_rate_req_attachment WHERE prjm_id='".$ftch_id."' AND type='2'");
                if(mysqli_num_rows($attach_sql)>0){
                ?>
                <div class="row" id="atch_img1">
                  <h6><b>Attachment:</b></h6>
                  <?php 
                  $attach_sql=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_advendor_rate_req_attachment WHERE prjm_id='".$ftch_id."' AND type='2'");
                  
                  while($attach_fetch=mysqli_fetch_object($attach_sql)){
                  ?>
                  <div class="col-lg-2">
                    <?php 
                    $file_name1=$attach_fetch->attachment;
                    $ext1=pathinfo($file_name1,PATHINFO_EXTENSION);
                    if($ext1 == "gif" || $ext1 == "jpeg" || $ext1 == "jpg" || $ext1== "png"){
                    ?>
                      <a href="whatsapp_attch/<?php echo $attach_fetch->attachment;?>" target="_blank"><img src="whatsapp_attch/<?php echo $attach_fetch->attachment;?>" style="width:150px;"></a> <button type="button" class="fa fa-remove" style="font-size:24px;color:red" onclick="dlt_atch_img(<?php echo $attach_fetch->id;?>,<?php echo $ftch_id;?>,'2')"></button>
                    <?php }else{?>
                      <a href="whatsapp_attch/<?php echo $attach_fetch->attachment;?>" target="_blank"><?php echo $attach_fetch->attachment;?></a><button type="button" class="fa fa-remove" style="font-size:24px;color:red" onclick="dlt_atch_img(<?php echo $attach_fetch->id;?>,<?php echo $ftch_id;?>,'2')"></button>
                    <?php }?>
                  </div>
                  <?php }?>
                </div>
                <?php }?>
              </div> 
            </div>

            <script>
              function dlt_atch_img(val,val1,val2){ 
              if(val != "") {
                $.ajax({
                url:"dlt_atch_image.php",
                data:{type:2,val:val,val1:val1,val2:val2},
                type:'POST',
                success:function(response) {
                  if(val2==1){
                  $("#atch_img").html(response);
                  }else{
                  $("#atch_img1").html(response);
                  }
                }
                });
              }
            }

              $(document).on("keyup", "input[type='text']", function() { //input type added due to multiple field key up......

                var cal_sum = 0;
                var cal_gst = 0;
                var cal_grss = 0;


                $(".amnt").each(function(){

                cal_sum += +$(this).val();

                });
                $(".gst_amnt").each(function(){

                cal_gst += +$(this).val();

                });
                $(".ttl_amnt").each(function(){

                cal_grss += +$(this).val();

                });


                $(".sum_ttl_amnt").val(cal_sum.toFixed(2));
                $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
                $(".final_amount").val(cal_grss.toFixed(2));


              });

            </script>
            <script>

              $(document).on("change", "select", function() {


                var cal_gst = 0;
                var cal_grss = 0;



                $(".gst_amnt").each(function(){

                cal_gst += +$(this).val();

                });
                $(".ttl_amnt").each(function(){

                cal_grss += +$(this).val();

                });

                $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
                $(".final_amount").val(cal_grss.toFixed(2));



              });

            </script>
            <?php } ?>

            <?php if(isset($_GET['id'])){ ?>



            <?php 

            $ide = $_GET['id'];
            $fetch = mysqli_query($con,"SELECT * FROM `prj_adtnl_rate_rqst` WHERE id =$ide AND `status` = '1'");

            $fetchall = mysqli_fetch_object($fetch);
            ?>
            <div class="col-lg-12 append">
              <input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchall-> unique_id;  ?>">
            </div>

            <?php } ?>
            </div>

            <div class="col-lg-12"><br>
              <input type="submit" name="<?php if((isset($_GET['id']))){echo "upratesbmt";} else{echo "ratesbmt";}?>" id="ratesbmt"
              value="<?php if((isset($_GET['id']))) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
            </div>                              
          </form>
          <p style="padding-top:20px;">&nbsp;</p>

          <!-- //Body Ends Here -->      
        </div>
      <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>

  </body>
</html>
