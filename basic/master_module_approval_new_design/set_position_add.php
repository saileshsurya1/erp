<?php 
   require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../config.php'); 
   ?>
<?php 
   // Business Unit Insert-qry
     if((isset($_POST['unitsbmt']))){
       $buhname = $_POST['buhname'];
       $uname =  $_POST['uname'];
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='BH' AND position LIKE '$uname' ");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "Business_Head_Already_Exits.";
         echo"<script>";
         echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       } else {
       $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('business_head','BH','$uname','$buhname','1',NOW(),'$created_by')");
         $existmsg = "Business_Head_Added_Successfully";
         echo"<script>";
         echo"document.location='set_position.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     }
   // Zonal Insert-qry
     if((isset($_POST['zonesbmt']))){
       $zhname = $_POST['zhname'];
       $zname =  $_POST['zname'];
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='ZH' AND position LIKE '$zname'");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "Zonal_Head_Already_Exits.";
         echo"<script>";
         echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       } else {
       $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('zonal_head','ZH','$zname','$zhname','1',NOW(),'$created_by')");
         $existmsg = "Zonal_Head_Added_Successfully";
         echo"<script>";
         echo"document.location='set_position.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     }
   // Department Insert-qry
     if((isset($_POST['deptsbmt']))){
       $dhname = $_POST['dhname'];
       $dname =  $_POST['dname'];
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='DH' AND position LIKE '$dname'");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "department_Head_Already_Exits.";
         echo"<script>";
         echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       } else {
       $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('department_head','DH','$dname','$dhname','1',NOW(),'$created_by')");
         $existmsg = "department_Head_Added_Successfully";
         echo"<script>";
         echo"document.location='set_position.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     }
   // Vertical Insert-qry
     if((isset($_POST['vertisbmt']))){
       $vhname = $_POST['vhname'];
       $vname =  $_POST['vname'];
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='VH' AND position LIKE '$vname' ");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "vertical_Head_Already_Exits.";
         echo"<script>";
         echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       } else {
       $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('vertical_head','VH','$vname','$vhname','1',NOW(),'$created_by')");
         $existmsg = "vertical_Head_Added_Successfully";
         echo"<script>";
         echo"document.location='set_position.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     }
   // Prj-Manager Insert-qry
     if((isset($_POST['pmsbmt']))){
       $pmname = $_POST['pmname'];
       $pname =  $_POST['pname'];
       $spname =  $_POST['spname'];
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='PM' AND position LIKE '$pname' AND sub_prj LIKE '$spname' ");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "Project manager_Already_Exits.";
         echo"<script>";
         echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       } else {
       $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('project_manager','PM','$pname','$spname','$pmname','1',NOW(),'$created_by')");
         $existmsg = "Project manager_Added_Successfully";
         echo"<script>";
         echo"document.location='set_position.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     }
   // Prj-Incharge Insert-qry
     if((isset($_POST['pisbmt']))){
       $piname = $_POST['piname'];
       $pname2 =  $_POST['pname2'];
       $spname2 =  $_POST['spname2'];
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='PI' AND position LIKE '$pname2' AND sub_prj LIKE '$spname2' ");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "Project incharge Already_Exits.";
         echo"<script>";
         echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       } else {
       $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('project_incharge','PI','$pname2','$spname2','$piname','1',NOW(),'$created_by')");
         $existmsg = "Project incharge Added_Successfully";
         echo"<script>";
         echo"document.location='set_position.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     }
   //segment manager insert query
   if((isset($_POST['smsbmt']))){
      $segname = $_POST['segname'];
      $smname = $_POST['smname'];
      $created_by = $_SESSION['ERP_SESS_ID'];// Created by
      $created_on = date('Y-m-d H:i:s');// Created On
  
      $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='SM' AND position LIKE '$segname' ");
      if ((mysqli_num_rows($dupcheck)) > 0) {
        $existmsg = "Segment Manager_Already_Exits.";
        echo"<script>";
        echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
        echo"</script>";
        exit;
      } else {
      $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('segment_manager','SM','$segname','$smname','1',NOW(),'$created_by')");
      
        $existmsg = "Segment Manager_Added_Successfully";
        echo"<script>";
        echo"document.location='set_position.php?existmsg=".$existmsg."'";
        echo"</script>";
      }
   }
    //factory manager insert query
   if((isset($_POST['fmsbmt']))){
      $pmname = $_POST['pmname'];
      $pname =  $_POST['pname'];
      $spname =  $_POST['spname'];
      $created_by = $_SESSION['ERP_SESS_ID'];// Created by
      $created_on = date('Y-m-d H:i:s');// Created On
  
      $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='FM' AND position LIKE '$pname' AND sub_prj LIKE '$spname' ");
      if ((mysqli_num_rows($dupcheck)) > 0) {
        $existmsg = "Factory_Manage_Already_Exits.";
        echo"<script>";
        echo"document.location='set_position_add.php?existmsg=".$existmsg."'";
        echo"</script>";
        exit;
      } else {
      $insert = mysqli_query($con,"INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('factory_manager','FM','$pname','$spname','$pmname','1',NOW(),'$created_by')");
        $existmsg = "Factory_Manager_Added_Successfully";
        echo"<script>";
        echo"document.location='set_position.php?existmsg=".$existmsg."'";
        echo"</script>";
      }
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Set Position : Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css?v=<?php echo time(); ?>" rel="stylesheet" />
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- SELECT 2 link -->
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <!-- script and css for search select box -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
      <!-- JQuery Validation-->
         <script>
            $(document).ready(function () {
               $('#uname,#buhname,#zname,#zhname,#dname,#dhname,#vname,#vhname,#pname,#spname,#pname2,#spname2,#pmname,#piname').select2();
               $('#auth_dept').select2();
            //Input field validaton 
            $("#buh_id").click(function(){ 
               var uname = $("#uname").val();
               var hname = $("#hname").val();
               if(uname ==''){
                  $("#unmsg").html("* Business Unit name can not be Blank");
                  $("#errorun").show().delay(6000).fadeOut();
                  $('#uname').css("border","1px solid #ec1313");
                  $('#uname').focus();
                  return false;
               }else if(hname ==''){
                  $("#buhnamemsg").html("* Please Select a Businesss Head");
                  $("#errorbuhname").show().delay(6000).fadeOut();
                  $('#buhname').css("border","1px solid #ec1313");
                  $('#buhname').focus();
                  return false;
               }else {
                  return true;
               }
            });
            $("#zh_id").click(function(){ 
               var zname = $("#zname").val();
               var zhname = $("#zhname").val();
               if(zname ==''){
                  $("#znmsg").html("* Zone Name can not be Blank");
                  $("#errorzn").show().delay(6000).fadeOut();
                  $('#zname').css("border","1px solid #ec1313");
                  $('#zname').focus();
                  return false;
               }else if(zhname ==''){
                  $("#zhnamemsg").html("* Please Select a Zonal Head");
                  $("#errorzhname").show().delay(6000).fadeOut();
                  $('#zhname').css("border","1px solid #ec1313");
                  $('#zhname').focus();
                  return false;
               }else {
                  return true;
               }
            });
            $("#dh_id").click(function(){ 
               var dname = $("#dname").val();
               var dhname = $("#dhname").val();
               if(dname ==''){
                  $("#dnmsg").html("* Department Name can not be Blank");
                  $("#errordn").show().delay(6000).fadeOut();
                  $('#dname').css("border","1px solid #ec1313");
                  $('#dname').focus();
                  return false;
               }else if(dhname ==''){
                  $("#dhnamemsg").html("* Please Select a Department Head");
                  $("#errordhname").show().delay(6000).fadeOut();
                  $('#dhname').css("border","1px solid #ec1313");
                  $('#dhname').focus();
                  return false;
               }else {
                  return true;
               }
            });
            $("#vh_id").click(function(){ 
               var vname = $("#vname").val();
               var vhname = $("#vhname").val();
               if(vname ==''){
                  $("#vnmsg").html("* Vertical Name can not be Blank");
                  $("#errorvn").show().delay(6000).fadeOut();
                  $('#vname').css("border","1px solid #ec1313");
                  $('#vname').focus();
                  return false;
               }else if(vhname ==''){
                  $("#vhnamemsg").html("* Please Select a Vertical Head");
                  $("#errorvhname").show().delay(6000).fadeOut();
                  $('#vhname').css("border","1px solid #ec1313");
                  $('#vhname').focus();
                  return false;
               }else {
                  return true;
               }
            });
            $("#pm_id").click(function(){ 
               var pname = $("#pname").val();
               var spname = $("#spname").val();
               var pmname = $("#pmname").val();
               if(pname ==''){
                  $("#pnmsg").html("* Project Name can not be Blank");
                  $("#errorpn").show().delay(6000).fadeOut();
                  $('#pname').css("border","1px solid #ec1313");
                  $('#pname').focus();
                  return false;
               }else if(spname ==''){
                  $("#spnmsg").html("* Sub-Project Name can not be Blank");
                  $("#errorspn").show().delay(6000).fadeOut();
                  $('#spname').css("border","1px solid #ec1313");
                  $('#spname').focus();
                  return false;
               }else if(pmname ==''){
                  $("#pmnamemsg").html("* Please Select a Project Manager");
                  $("#errorpmname").show().delay(6000).fadeOut();
                  $('#pmname').css("border","1px solid #ec1313");
                  $('#pmname').focus();
                  return false;
               }else {
                  return true;
               }
            });
            $("#pi_id").click(function(){ 
               var pname2 = $("#pname2").val();
               var spname2 = $("#spname2").val();
               var piname = $("#piname").val();
               if(pname2 ==''){
                  $("#pn2msg").html("* Project Name can not be Blank");
                  $("#errorpn2").show().delay(6000).fadeOut();
                  $('#pname2').css("border","1px solid #ec1313");
                  $('#pname2').focus();
                  return false;
               }else if(spname2 ==''){
                  $("#spn2msg").html("* Sub-Project Name can not be Blank");
                  $("#errorspn2").show().delay(6000).fadeOut();
                  $('#spname2').css("border","1px solid #ec1313");
                  $('#spname2').focus();
                  return false;
               }else if(piname ==''){
                  $("#pinamemsg").html("* Please Select a Project Incharge");
                  $("#errorpiname").show().delay(6000).fadeOut();
                  $('#piname').css("border","1px solid #ec1313");
                  $('#piname').focus();
                  return false;
               }else {
                  return true;
               }
            });
            $("#pname").change(function(){
               var pname =$(this).val();
               if(pname !=''){
                  $.ajax({
                  url:"<?php echo SITE_URL; ?>/basic/master_module_approval/ajax.php",
                  data:{pname:pname},
                  type:'POST',
                  success:function(data) {
                     $('#spname').html(data);
                  }
                  })
               }else{
                  $("#spname").html("<option value=''>---Select---</option>");
               }
            });
            $("#pname2").change(function(){
               var pname2 =$(this).val();
               if(pname2 !=''){
                  $.ajax({
                  url:"<?php echo SITE_URL; ?>/basic/master_module_approval/ajax.php",
                  data:{pname2:pname2},
                  type:'POST',
                  success:function(data) {
                     $('#spname2').html(data);
                  }
                  })
               }else{
                  $("#spname2").html("<option value=''>---Select---</option>");
               }
            });
            $("#pname3").change(function(){
               var pname3 =$(this).val();
               if(pname3 !=''){
                  $.ajax({ 
                  url:"<?php echo SITE_URL; ?>/basic/master_module_approval/ajax.php",
                  data:{pname3:pname3},
                  type:'POST',
                  success:function(data) {
                     $('#spname3').html(data);
                  }
                  })
               }else{
                  $("#spname3").html("<option value=''>---Select---</option>");
               }
            });
            $("#pname4").change(function(){
               var pname4 =$(this).val();
               if(pname4 !=''){
                  $.ajax({
                  url:"<?php echo SITE_URL; ?>/basic/master_module_approval/ajax.php",
                  data:{pname4:pname4},
                  type:'POST',
                  success:function(data) {
                     $('#spname4').html(data);
                  }
                  })
               }else{
                  $("#spname4").html("<option value=''>---Select---</option>");
               }
            });
            });
         </script>
         <script>
            function goBack() {
               window.history.back();
            }
         </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec animatePageIn" id="pageContent">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder">SET POSITION</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                     <button onClick='javascript:location.href="set_position_add.php"' class="btn btn-default">Refresh</button>
                     <button onclick="goBack()" class="btn btn-default mr-2">Back to List</button>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel tabbed-panel panel-info">
                        <center>
                           <span>
                              <?php if (isset($_GET['existmsg'])){ ?>
                              <script>
                                 swal.fire({
                                    title: "Already Exist...!",
                                    text: "You clicked the button!",
                                    icon: "error"
                                 });
                              </script>
                              <?php } ?>
                           </span>
                        </center>
                        <div class="panel-heading clearfix p-0">
                           <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12 pull-left px-2">
                              <ul class="nav nav-tabs">
                                 <?php 
                                    $select_bh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'BH' AND status = '1'");
                                    $bh = mysqli_num_rows($select_bh);
                                    $select_zh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'ZH' AND status = '1'");
                                    $zh = mysqli_num_rows($select_zh);
                                    $select_dh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'DH' AND status = '1'"); 
                                    $dh = mysqli_num_rows($select_dh);
                                    $select_vh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'VH' AND status = '1'");
                                    $vh = mysqli_num_rows($select_vh);
                                    $select_pm = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'PM' AND status = '1'");
                                    $pm = mysqli_num_rows($select_pm);
                                    $select_pi = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'PI' AND status = '1'");
                                    $pi = mysqli_num_rows($select_pi);
                                 ?>
                                 <h5 class="fw-bolder border-bottom">Select to Assign Authority</h5>
                                 <!-- Business Head -->
                                 <input type="button" onclick="openCity(event, 'buh')" value="Set Business Head" class="tablinks btn btn-default mb-1">
                                 <!-- Zonal Head -->
                                 <input type="button" onclick="openCity(event, 'zh')" value="Set Zonal Head" class="tablinks btn btn-default mb-1">
                                 <!-- Department Head -->
                                 <input type="button" onclick="openCity(event, 'dh')" value="Set Department Head" class="tablinks btn btn-default mb-1">
                                 <!-- Vertival head -->
                                 <input type="button" onclick="openCity(event, 'vh')" value="Set Vertical Head" class="tablinks btn btn-default mb-1">
                                 <!-- Project Manager -->
                                 <input type="button" onclick="openCity(event, 'pm')" value="Set Project Manager" class="tablinks btn btn-default mb-1">
                                 <!-- Project Incharge -->
                                 <input type="button" onclick="openCity(event, 'pi')" value="Set Project Incharge" class="tablinks btn btn-default mb-1">
                                 <!---Sitesh section--->
                                 <input type="button" onclick="openCity(event, 'ra')" value="Set Reporting Authority" class="tablinks btn btn-default mb-1">
                                 <!---Sitesh section/ --->
                                 <input type="button" onclick="openCity(event, 'sm')" value="Set segment manager" class="tablinks btn btn-default mb-1">
                                 <input type="button" onclick="openCity(event, 'fm')" value="Set factory manager" class="tablinks btn btn-default mb-1">
                              </ul>
                           </div>
                        </div>
                        <div class="panel-body p-0">
                        <div class="tab-content">
                           <div class="tab-pane fade active in" id="listing_reqtab">
                              <div class="panel-heading">
                                 <div class="row">
                                 
                                 </div>
                              </div>
                              <!-- Business Unit Head -->
                                 <div id="buh" class="tabcontent">
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="form-row">
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="abbr">Abbreviation:</label>
                                                <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="BH" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="type">Position:</label>
                                                <input type="text" name="type" id="type" class= "form-control type" value="Business Head" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="uname"><b>Business Unit :</b></label>
                                                <select name="uname" id="uname" class="form-control uname">
                                                   <b>Edit </b> .>
                                                   <option value="">--- Select Business Unit ---</option>
                                                   <?php 
                                                      $qry = "SELECT id,unit_name FROM `module_bsns_unit` WHERE `status` = '1' ORDER BY id DESC";
                                                      $srch_uname=mysqli_query($con,$qry);
                                                      while ($uname = mysqli_fetch_object($srch_uname)) { 
                                                         $selected = ( $uname->id==$_GET['uname'] ? ' selected' : '' );
                                                         echo '<option value="'.$uname->id.'" '.$selected.'>'.$uname->unit_name.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errorun" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="unmsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="buhname">Business Head:</label>
                                                <select name="buhname" id="buhname" class="form-control buhname">
                                                   <b>Edit </b> 
                                                   <option value="">--- Select Name ---</option>
                                                   <?php
                                                      $srch_buhname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                      while ($buhname = mysqli_fetch_object($srch_buhname)) { 
                                                         $selected = ( $buhname->id==$_GET['buhname'] ? ' selected' : '' );
                                                         echo '<option value="'.$buhname->id.'" '.$selected.'>'.$buhname->fullname.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errorbuhname" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="buhnamemsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                             <input type="submit" name="unitsbmt" id="buh_id" value="SET POSITION" class="btn btn-success btn-mr-2">
                                          </div>
                                       </div>
                                    </form>
                                 </div>
                              <!-- Zonal Head -->
                                 <div id="zh" class="tabcontent" style="display:none;">                                                                                                    
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="form-row">
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="abbr">Abbreviation:</label>
                                                <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="ZH" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="type">Position:</label>
                                                <input type="text" name="type" id="type" class= "form-control type" value="Zonal Head" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="zname"><b>Zone Name:</b></label>
                                                <select name="zname" id="zname" class="form-control zname">
                                                   <b>Edit </b> .>
                                                   <option value="">--- Select Zone ---</option>
                                                   <?php 
                                                      $qry = "SELECT id,zone_name FROM `module_zone` WHERE `status` = '1' ORDER BY id DESC";
                                                      $srch_zname=mysqli_query($con,$qry);
                                                      while ($zname = mysqli_fetch_object($srch_zname)) { 
                                                         $selected = ( $zname->id==$_GET['zname'] ? ' selected' : '' );
                                                         echo '<option value="'.$zname->id.'" '.$selected.'>'.$zname->zone_name.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errorzn" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="znmsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="zhname">Zonal Head:</label>
                                                <select name="zhname" id="zhname" class="form-control zhname">
                                                   <b>Edit </b> .>
                                                   <option value="">--- Select Name ---</option>
                                                   <?php
                                                      $srch_zhname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                      while ($zhname = mysqli_fetch_object($srch_zhname)) { 
                                                         $selected = ( $zhname->id==$_GET['zhname'] ? ' selected' : '' );
                                                         echo '<option value="'.$zhname->id.'" '.$selected.'>'.$zhname->fullname.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errorzhname" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="zhnamemsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                          <input type="submit" name="zonesbmt" id="zh_id" value="SET POSITION" class="btn btn-success mr-2">
                                       </div>
                                       </div>
                                       
                                    </form>
                                 </div>
                              <!-- Department Head -->
                                 <div id="dh" class="tabcontent" style="display:none;">
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="form-row">
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="abbr">Abbreviation:</label>
                                                <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="DH" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="type">Position:</label>
                                                <input type="text" name="type" id="type" class= "form-control type" value="Department Head" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="dname"><b>Department Name:</b></label>
                                                <select name="dname" id="dname" class="form-control dname">
                                                   <b>Edit </b> .>
                                                   <option value="">--- Select Department ---</option>
                                                   <?php 
                                                      $qry = "SELECT id,dept_name FROM `hr_department` WHERE `status` = '1' ORDER BY id DESC";
                                                      $srch_dname=mysqli_query($con,$qry);
                                                      while ($dname = mysqli_fetch_object($srch_dname)) { 
                                                         $selected = ( $dname->id==$_GET['dname'] ? ' selected' : '' );
                                                         echo '<option value="'.$dname->id.'" '.$selected.'>'.$dname->dept_name.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errordn" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="dnmsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="dhname">Department Head:</label>
                                                <select name="dhname" id="dhname" class="form-control dhname">
                                                   <b>Edit </b> .>
                                                   <option value="">--- Select Name ---</option>
                                                   <?php
                                                      $srch_dhname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                      while ($dhname = mysqli_fetch_object($srch_dhname)) { 
                                                         $selected = ( $dhname->id==$_GET['dhname'] ? ' selected' : '' );
                                                         echo '<option value="'.$dhname->id.'" '.$selected.'>'.$dhname->fullname.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errordhname" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="dhnamemsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                          <input type="submit" name="deptsbmt" id="dh_id" value="SET POSITION" class="btn btn-success mr-2">
                                       </div>
                                       </div>
                                    </form>
                                 </div>
                              <!-- Vertical Head -->
                                 <div id="vh" class="tabcontent" style="display:none;">
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="form-row">
                                          <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="abbr">Abbreviation:</label>
                                                <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="VH" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="type">Position:</label>
                                                <input type="text" name="type" id="type" class= "form-control type" value="Vertical Head" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="vname"><b>Vertical Name:</b></label>
                                                <select name="vname" id="vname" class="form-control vname">
                                                   <b>Edit </b> .>
                                                   <option value="">--- Select Department ---</option>
                                                   <?php 
                                                      $qry = "SELECT id,dept_name FROM `hr_department` WHERE `status` = '1' ORDER BY id DESC";
                                                      $srch_vname=mysqli_query($con,$qry);
                                                      while ($vname = mysqli_fetch_object($srch_vname)) { 
                                                         $selected = ( $vname->id==$_GET['vname'] ? ' selected' : '' );
                                                         echo '<option value="'.$vname->id.'" '.$selected.'>'.$vname->dept_name.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errorvn" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="vnmsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="vhname">Department Head:</label>
                                                <select name="vhname" id="vhname" class="form-control vhname">
                                                   <b>Edit </b> .>
                                                   <option value="">--- Select Name ---</option>
                                                   <?php
                                                      $srch_vhname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                      while ($vhname = mysqli_fetch_object($srch_vhname)) { 
                                                         $selected = ( $vhname->id==$_GET['vhname'] ? ' selected' : '' );
                                                         echo '<option value="'.$vhname->id.'" '.$selected.'>'.$vhname->fullname.'</option>';
                                                      }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errorvhname" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="vhnamemsg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                             <input type="submit" name="vertisbmt" id="vh_id" value="SET POSITION" class="btn btn-success mr-2">
                                             </div>
                                       </div>
                                       
                                    </form>
                                 </div>
                              <!-- Project Manager -->
                                 <div id="pm" class="tabcontent" style="display:none;">
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="input_fields_wrap">
                                          <div class="row">
                                             <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="abbr">Abbreviation:</label>
                                                   <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="PM" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="type">Position:</label>
                                                   <input type="text" name="type" id="type" class= "form-control type" value="Project Manager" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="pname"><b>Project Name:</b></label>
                                                   <select name="pname" id="pname" class="form-control pname">
                                                      <b>Edit </b> 
                                                      <option class="w3-opacity" value="">--- Select Project ---</option>
                                                      <?php
                                                         $qry1 = "SELECT id,pname FROM `prj_project` WHERE `status` = '1' ORDER BY id DESC";
                                                         $srch_pname=mysqli_query($con,$qry1);
                                                         while ($pname = mysqli_fetch_object($srch_pname)) {
                                                            $selected = ( $pname->id==$_GET['pname'] ? ' selected' : '' );
                                                            echo '<option value="'.$pname->id.'"'.$selected.'>'.$pname->pname.'</option>';
                                                         }
                                                         ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorpn" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="pnmsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="spname"><b>Sub-Project :</b></label>
                                                   <select name="spname" id="spname" class="form-control spname">
                                                      <b>Edit </b> 
                                                      <option class="w3-opacity" value="">--- Select Sub-Project ---</option>
                                                      <?php
                                                         $qry1 = "SELECT x.*, x.id AS xid FROM `prj_subproject x`, prj_project y WHERE x.pid=y.id AND `x.status` = '1' ORDER BY x.id DESC";
                                                         $srch_spname=mysqli_query($con,$qry1);
                                                         while ($spname = mysqli_fetch_object($srch_spname)) {
                                                            $selected = ( $spname->xid==$_GET['spname'] ? ' selected' : '' );
                                                            echo '<option value="'.$spname->xid.'"'.$selected.'>'.$spname->spname.'</option>';
                                                         }
                                                         ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorspn" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="spnmsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="pmname">Project Manager:</label>
                                                   <select name="pmname" id="pmname" class="form-control pmname">
                                                      <b>Edit </b> 
                                                      <option value="">--- Select Name ---</option>
                                                      <?php
                                                         $srch_pmname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                         while ($pmname = mysqli_fetch_object($srch_pmname)) { 
                                                            $selected = ( $pmname->id==$_GET['pmname'] ? ' selected' : '' );
                                                            echo '<option value="'.$pmname->id.'" '.$selected.'>'.$pmname->fullname.'</option>';
                                                         }
                                                      ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorpmname" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="pmnamemsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                                <input type="submit" name="pmsbmt" id="pm_id" value="SET POSITION" class="btn btn-success mr-2">
                                             </div>
                                          </div>
                                       </div>
                                    </form>
                                 </div>
                              <!-- Project Incharge -->
                                 <div id="pi" class="tabcontent" style="display:none;">
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="form-row">
                                       
                                             <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="abbr">Abbreviation:</label>
                                                   <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="PI" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="type">Position:</label>
                                                   <input type="text" name="type" id="type" class= "form-control type" value="Project Incharge" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="pname2"><b>Project Name:</b></label>
                                                   <select name="pname2" id="pname2" class="form-control pname2">
                                                      <b>Edit </b> .>
                                                      <option class="w3-opacity" value="">--- Select Project ---</option>
                                                      <?php
                                                         $qry1 = "SELECT id,pname FROM `prj_project` WHERE `status` = '1' ORDER BY id DESC";
                                                         $srch_pname=mysqli_query($con,$qry1);
                                                         while ($pname = mysqli_fetch_object($srch_pname)) {
                                                         $selected = ( $pname->id==$_GET['pname2'] ? ' selected' : '' );
                                                         echo '<option value="'.$pname->id.'"'.$selected.'>'.$pname->pname.'</option>';
                                                         }
                                                         ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorpn2" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="pn2msg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="spname2"><b>Sub-Project :</b></label>
                                                   <select name="spname2" id="spname2" class="form-control spname2">
                                                      <b>Edit </b> .>
                                                      <option class="w3-opacity" value="">--- Select Sub-Project ---</option>
                                                      <?php
                                                         $qry1 = "SELECT x.*, x.id AS xid FROM `prj_subproject x`, prj_project y WHERE x.pid=y.id AND `x.status` = '1' ORDER BY x.id DESC";
                                                         $srch_spname=mysqli_query($con,$qry1);
                                                         while ($spname = mysqli_fetch_object($srch_spname)) {
                                                         $selected = ( $spname->xid==$_GET['spname2'] ? ' selected' : '' );
                                                         echo '<option value="'.$spname->id.'"'.$selected.'>'.$spname->spname.'</option>';
                                                         }
                                                         ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorspn2" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="spn2msg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="piname">Project Incharge:</label>
                                                   <select name="piname" id="piname" class="form-control piname">
                                                      <b>Edit </b> .>
                                                      <option value="">--- Select Name ---</option>
                                                      <?php
                                                         $srch_piname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                         while ($piname = mysqli_fetch_object($srch_piname)) { 
                                                         $selected = ( $piname->id==$_GET['piname'] ? ' selected' : '' );
                                                         echo '<option value="'.$piname->id.'" '.$selected.'>'.$piname->fullname.'</option>';
                                                         }
                                                         ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorpiname" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="pinamemsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                             <input type="submit" name="pisbmt" id="pi_id" value="SET POSITION" class="btn btn-success mr-2">
                                          </div>
                                       </div>
                                       
                                    </form>
                                 </div>
                                 <!---Sitesh section--->
                                 <div id="ra" class="tabcontent" style="display:none;">
                                    <form method="POST" action="submit_reporting_athority.php" class="forms-sample" enctype="multipart/form-data" name="form_auth" id="form_auth">
                                       <div class="form-row">
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="abbr">Abbreviation:</label>
                                                <input type="text" name="auth_abbr" id="auth_abbr" class= "form-control abbr" value="RA" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group"> 
                                                <label for="type">Position:</label>
                                                <input type="text" name="aoth_type" id="aoth_type" class= "form-control type" value="Reporting Authority" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="dept"><b>Department:</b></label>
                                                <select name="auth_dept" id="auth_dept" class="form-control dept" onchange="return getEmployee_auth(this.value);">
                                                   <b>Edit </b>
                                                   <option class="w3-opacity" value="">--- Select Department ---</option>
                                                   <?php
                                                      $qry1 = "SELECT id,dept_name FROM `hr_department` WHERE `status` = '1' ORDER BY id DESC";
                                                      $srch_dname=mysqli_query($con,$qry1);
                                                      while ($dname = mysqli_fetch_object($srch_dname)) {
                                                         $query = "SELECT id FROM `module_set_reporting_auth` WHERE abbreviation = 'RA' AND status = '1' AND auth_dept='$dname->id'"; 
                                                          $result= mysqli_query($con, $query);
                                                          $total_results = mysqli_num_rows($result);
                                                      if($total_results==0){
                                                      ?>
                                                            <option value="<?php echo $dname->id;?>"><?php echo $dname->dept_name;?></option>
                                                      <?php
                                                      } }
                                                      ?>
                                                </select>
                                                <div class="col-md-12" id="errorpn2" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 11px;" id="pn2msg"></strong>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="form-row" id="employee_auth">
                                       <input type="hidden" name="cnt_auth" id="cnt_auth" value="">
                                       </div>
                                       <div class="form-row">
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                             <input type="submit" name="rasbmt" id="rasbmt" value="SET AUTHORITY" class="btn btn-success mr-2" onclick="return auth_validate()">
                                          </div>
                                       </div>
                                    </form>
                                    </div>
                                    <!--- Sitesh section End --->
                              <!-- Segment Manager -->
                                 <div id="sm" class="tabcontent" style="display:none;">
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="input_fields_wrap">
                                          <div class="row">
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="abbr">Abbreviation:</label>
                                                   <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="SM" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="type">Position:</label>
                                                   <input type="text" name="type" id="type" class= "form-control type" value="Segment Manager" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> 
                                                <div class="form-group">
                                                   <label for="pmname">Select Segment Name:</label>
                                                   <select name="segname" id="segname" class="form-control segname">
                                                      <b>Edit </b> 
                                                      <option value="">--- Select Name ---</option>
                                                      <?php
                                                         $srch_segname=mysqli_query($con,"SELECT id,segment_name FROM module_segment ORDER BY id DESC");
                                                         while ($segname = mysqli_fetch_object($srch_segname)) { 
                                                            $selected = ( $segname->id==$_GET['segname'] ? ' selected' : '' );
                                                            echo '<option value="'.$segname->id.'" '.$selected.'>'.$segname->segment_name.'</option>';
                                                         }
                                                      ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorsmname" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="smnamemsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> 
                                                <div class="form-group">
                                                   <label for="pmname">Segment Manager:</label>
                                                   <select name="smname" id="smname" class="form-control smname">
                                                      <b>Edit </b> 
                                                      <option value="">--- Select Name ---</option>
                                                      <?php
                                                         $srch_pmname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                         while ($pmname = mysqli_fetch_object($srch_pmname)) { 
                                                            $selected = ( $pmname->id==$_GET['smname'] ? ' selected' : '' );
                                                            echo '<option value="'.$pmname->id.'" '.$selected.'>'.$pmname->fullname.'</option>';
                                                         }
                                                      ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorsmname" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="smnamemsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                                <input type="submit" name="smsbmt" id="sm_id" value="SET POSITION" class="btn btn-success mr-2">
                                             </div>
                                          </div>
                                       </div>
                                    </form>
                                 </div>

                              <!-- Factory Manager -->
                              <div id="fm" class="tabcontent" style="display:none;">
                                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                                       <div class="input_fields_wrap">
                                          <div class="row">
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="abbr">Abbreviation:</label>
                                                   <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="FM" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group"> 
                                                   <label for="type">Position:</label>
                                                   <input type="text" name="type" id="type" class= "form-control type" value="Factory Manager" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="pname"><b>Project Name:</b></label>
                                                   <select name="pname" id="pname4" class="form-control pname">
                                                      <b>Edit </b> 
                                                      <option class="w3-opacity" value="">--- Select Project ---</option>
                                                      <?php
                                                         $qry1 = "SELECT id,pname FROM `prj_project` WHERE `status` = '1' ORDER BY id DESC";
                                                         $srch_pname=mysqli_query($con,$qry1);
                                                         while ($pname = mysqli_fetch_object($srch_pname)) {
                                                            $selected = ( $pname->id==$_GET['pname'] ? ' selected' : '' );
                                                            echo '<option value="'.$pname->id.'"'.$selected.'>'.$pname->pname.'</option>';
                                                         }
                                                         ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorpn" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="pnmsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="spname"><b>Sub-Project :</b></label>
                                                   <select name="spname" id="spname4" class="form-control spname">
                                                      <b>Edit </b>
                                                      <option class="w3-opacity" value="">--- Select Sub-Project ---</option>
                                                      <?php
                                                         $qry1 = "SELECT x.*, x.id AS xid FROM `prj_subproject x`, prj_project y WHERE x.pid=y.id AND `x.status` = '1' ORDER BY x.id DESC";
                                                         $srch_spname=mysqli_query($con,$qry1);
                                                         while ($spname = mysqli_fetch_object($srch_spname)) {
                                                            $selected = ( $spname->id==$_GET['spname'] ? ' selected' : '' );
                                                            echo '<option value="'.$spname->id.'"'.$selected.'>'.$spname->spname.'</option>';
                                                         }
                                                         ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorspn" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="spnmsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <label for="pmname">Factory Manager:</label>
                                                   <select name="fmname" id="fmname" class="form-control smname">
                                                      <b>Edit </b> 
                                                      <option value="">--- Select Name ---</option>
                                                      <?php
                                                         $srch_pmname=mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                                         while ($pmname = mysqli_fetch_object($srch_pmname)) { 
                                                            $selected = ( $pmname->id==$_GET['fmname'] ? ' selected' : '' );
                                                            echo '<option value="'.$pmname->id.'" '.$selected.'>'.$pmname->fullname.'</option>';
                                                         }
                                                      ?>
                                                   </select>
                                                   <div class="col-md-12" id="errorsmname" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 11px;" id="smnamemsg"></strong>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                                                <input type="submit" name="fmsbmt" id="fm_id" value="SET POSITION" class="btn btn-success mr-2">
                                             </div>
                                          </div>
                                       </div>
                                    </form>
                                 </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>      
      <!-- Metis Menu Plugin JavaScript -->  
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->      
      <script src="../js/startmin.js"></script>
      <script>

         function auth_validate() {
            var auth_dept = $("#auth_dept").val();
            var cnt_auth = $("#cnt_auth").val();
            //alert(auth_dept);
            if(auth_dept==""){
               alert("Please Select Department");
               $('#auth_dept').focus();
               $('#auth_dept').css("border", "2px solid #ec1313");
               return false;
            }
            if(cnt_auth==""){
               return false;
            }else{
               var a=0;
               // for(a=1;a<=cnt_auth;a++){
               //    var authority = $("#authority"+a).val();
               //    //alert(authority);
               //    if(authority==""){
               //       alert("Please Select All authority");
               //       $('#authority'+a).focus();
               //       $('#authority'+a).css("border", "2px solid #ec1313");
               //       return false;
               //    }
               // }
               $("#form_auth").submit();
            }
            //return false;
         }

         function getEmployee_auth(dept_id) {
            $.ajax({
               url: "ajax_employee_authority.php",
               data: {
                  dept_id: dept_id
               },
               type: 'POST',
               success: function(data) {
                  $('#employee_auth').html(data);
               }
            });
         }
      </script>
      <script>
         function openCity(evt, cityName) {
           var i, tabcontent, tablinks;
           tabcontent = document.getElementsByClassName("tabcontent");
           for (i = 0; i < tabcontent.length; i++) {
             tabcontent[i].style.display = "none";
           }
           tablinks = document.getElementsByClassName("tablinks");
           for (i = 0; i < tablinks.length; i++) {
             tablinks[i].className = tablinks[i].className.replace("active", "");
           }
           document.getElementById(cityName).style.display = "block";
           evt.currentTarget.className += "active";
         }
         document.getElementById("defaultOpen").click();
      </script>
   </body>
</html>