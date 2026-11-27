<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); 
function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;
 }
?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: mngtow.php <self page name>
# About Page: This page is used for master BMS list page.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-07-20

# Modification By: jyoti rani panda 
# Modification Date: 2022-04-19

# Linked Page(s): addtow.php
# Database Tables: prj_manpower_tow, prj_bms_supply_mstr, prj_bms_work_mstr
-->

<?php


    if(isset($_GET['did'])) // Delete query
    {
        $id = $_GET['did'];
        $del="UPDATE `prj_manpower_tow` SET `status`='0' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
        if($delsql) { 
            $delmsg="Billing Milestone Deleted Successfully."; 
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage SUB Billing Milestone : Suryam Group</title>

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

        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        
        <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
 $('#bmsa,#bmsm,#bmsall,#bsm').DataTable();
})
</script>

<style>
    @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#5cb85c !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage SUB Billing Milestone</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

                <!-- /.row -->
                <div class="row" style="margin-top:25px;">



    <div class="tabbable-panel">
      <div class="tabbable-line">

        <ul class="nav nav-tabs tabtop">
          <li class="active"><a href="#tab_default1" data-toggle="tab">ALL</a></li>
          <li> <a href="#tab_default2" data-toggle="tab">MY PENDING</a></li>
          <li> <a href="#tab_default3" data-toggle="tab">MY REQUEST</a></li>
          <li> <a href="#tab_default4" data-toggle="tab">APPROVED</a></li>
        </ul>

        <div class="tab-content margin-tops">
            
               <!-- START OF TAB 1 - EPC -->
                <!-- /.row -->
                <div class="tab-pane fade in active" id="tab_default1">
                <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                           
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" >
                                    <table class="table table-striped" style="width: 100%" id="bmsall">
                                        <thead> 
                                            <tr> 
                                                <th style="width: 5%; text-align: left;">Sl.no</th>
                                                <th style="width: 15%; text-align: left;">Project Name</th>
                                                <th style="width: 25%; text-align: left;">Sub Project Name</th>
                                                <th style="width: 10%; text-align: left;">Created On</th>
                                                <th style="width: 15%; text-align: left;">Created By</th>
                                                <th style="width: 5%; text-align: left;">Status</th>
                                                <th style="width: 10%; text-align: left;">Operations</th>
                                            </th>  
                                            </tr> 
                                        </thead> 
      <tbody>


           <?php        
          
             $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' ORDER BY x.`id` DESC");                 
              
           $i=0; 
           while($fetch = mysqli_fetch_object($result))
             {
           ?>
        <tr>
            <td style="text-align: left;"><?php echo $i; ?></td>
            <td style="text-align: left;"><?php echo $fetch->pname;?></td>
            <td style="text-align: left;">
                <?php
                  $spr  = $fetch->sproject_id;
                  $exp = explode(",",$spr);
                  $cn  = count($exp);

                  for($ic=0;$ic<$cn;$ic++){ 
                    $ft = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$exp[$ic]' ");
                    $nf = mysqli_fetch_object($ft);
                    if(isset($nf)){
                      $ss = $nf->spname;
                      if(isset($ss)){
                        echo "<li>".$ss."</li>";
                      }
                    }
                  }
                ?>
            </td>
            <td style="text-align: left;"><?php echo $fetch->created_on; ?></td>
            <td style="text-align: left;"><?php echo empname($con,$fetch->created_by);?></td>
             <td style="text-align: left;">


                   <?php 
                $sql_fetchs = mysqli_query($con,"select * from `prj_sub_bms` where project_id = '$fetch->project_id' AND  sproject_id IN ('$fetch->sproject_id')");

                     $count = mysqli_num_rows($sql_fetchs);

                   if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->sub_first_stage_aprrove == '2' || $fetch->sub_sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '0' && $fetch->sub_sec_stage_approve == '0' && $count!=0){

                            if($fetch->suply_cost=='No')
                              {
                                $sqlsupply = mysqli_query($con,"SELECT count(`main_bms_id`) as tot_supply FROM `prj_sub_bms` WHERE `project_id`='$fetch->project_id' AND  `sproject_id` IN ('$fetch->sproject_id') AND `bms_type`='Supply'");

                                  $get_tot_sup = mysqli_fetch_object($sqlsupply);
                                  $totalsupply = $get_tot_sup->tot_supply;

                                  $sqlwork= mysqli_query($con,"SELECT count(`main_bms_id`) as tot_work FROM `prj_sub_bms` WHERE `project_id`='$fetch->project_id' AND  `sproject_id` IN ('$fetch->sproject_id') AND `bms_type`='Work'");

                                  $get_tot_work = mysqli_fetch_object($sqlwork);
                                  $totalwork = $get_tot_work->tot_work;

                                  if($totalsupply!=$totalwork){

                                    echo "<b style='color:red;'>Incomplete</b>";
                                  }
                                  else{

                                     echo "<b style='color:orange;'>Pending</b>";

                                 }

                              }
                              else{

                                     echo "<b style='color:orange;'>Pending</b>";

                                 }
                    }

                     if($fetch->sub_first_stage_aprrove == '0' && $fetch->sub_sec_stage_approve == '0' && $count==0){
                      echo "<b style='color:blue;'>Not Initiated</b>";
                    }
                     if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '3' || $fetch->sub_sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?>
             </td>
            <td style="text-align: left;">
                <a href="vw_subbms.php?vid=<?php echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
               
            </td>
        </tr>
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
    }
?>
      </tbody>
      </table>
<?php 
//Displaying Pagination. 
?>
   </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div> <!-- END OF TAB 1 - EPC -->


                <div class="tab-pane fade in" id="tab_default2">
                <!-- Body Starts Here -->    
            
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                
                         </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="bmsm">
                                        <thead> 
                                            <tr> 
                                                <th style="text-align: left;">Sl.no</th>
                                                <th style="text-align: left;">Project Name</th>
                                                <th style="text-align: left;">Sub Project Name</th>
                                                <th style="text-align: left;">Created On</th>
                                                <th style="text-align: left;">Created By</th>
                                                <th style="text-align: left;">Status</th>
                                                <th style="text-align: left;">Operations</th>
                                            </th>  
                                            </tr> 
                                      </thead> 
                                         <tbody>

        <?php
          $z = 1;        
          if($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '283' ) //For Normal
          {
           
            $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='0' AND x.sub_sec_stage_approve='0' group by  x.unique_id ORDER BY x.`id`");
          }
           if($_SESSION['ERP_SESS_ID'] == '202' || $_SESSION['ERP_SESS_ID'] == '53' ) //For Normal
          {
            
         $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND  x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='1' AND x.sub_sec_stage_approve='0' group by  x.unique_id ORDER BY x.`id`");
          }

         /* if($_SESSION['ERP_SESS_ID'] == '74') //For Normal
          {


            $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate') AND x.status='1' AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' AND ((sub_first_stage_aprrove = '0' AND sub_sec_stage_approve = '0') OR (sub_first_stage_aprrove = '1' AND sub_sec_stage_approve='0')) ORDER BY x.`id`");

           
          }*/
       // $sql_ftch = mysqli_query($con,"SELECT * FROM prj_billprint WHERE first_approve_status='0' AND second_approve_status ='0'  ORDER BY id DESC");
     while($fetch = mysqli_fetch_object($result)){

        if($fetch->suply_cost=='No')
                              {
                                $sqlsupply = mysqli_query($con,"SELECT count(`main_bms_id`) as tot_supply FROM `prj_sub_bms` WHERE `project_id`='$fetch->project_id' AND  `sproject_id` IN ('$fetch->sproject_id') AND `bms_type`='Supply'");

                                  $get_tot_sup = mysqli_fetch_object($sqlsupply);
                                  $totalsupply = $get_tot_sup->tot_supply;

                                  $sqlwork= mysqli_query($con,"SELECT count(`main_bms_id`) as tot_work FROM `prj_sub_bms` WHERE `project_id`='$fetch->project_id' AND  `sproject_id` IN ('$fetch->sproject_id') AND `bms_type`='Work'");

                                  $get_tot_work = mysqli_fetch_object($sqlwork);
                                  $totalwork = $get_tot_work->tot_work;

                                  
     ?>
   <?php if($totalsupply!=$totalwork){

                                   
                                  }else {?>

          <tr>
            <td style="text-align: left;"><?php echo $z; ?></td>
            <td style="text-align: left;"><?php echo $fetch->pname;?></td>
            <td style="text-align: left;">
                <?php
                  $spr  = $fetch->sproject_id;
                  $exp = explode(",",$spr);
                  $cn  = count($exp);

                  for($ic=0;$ic<$cn;$ic++){ 
                    $ft = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$exp[$ic]' ");
                    $nf = mysqli_fetch_object($ft);
                    if(isset($nf)){
                      $ss = $nf->spname;
                      if(isset($ss)){
                        echo "<li>".$ss."</li>";
                      }
                    }
                  }
                ?>
            </td>
            <td style="text-align: left;"><?php echo $fetch->created_on; ?></td>
          <td style="text-align: left;"><?php echo empname($con,$fetch->created_by);?></td>
          <td style="text-align: left;">
                  <?php if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->sub_first_stage_aprrove == '2' || $fetch->sub_sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '0' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '3' || $fetch->sub_sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?>
             </td>
            <td style="text-align: left;">
              <a href="vw_subbmsapp.php?vid=<?php echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
               
                
               <!--  <a href="mngtow.php?did=<?php //echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> --> 
            </td>
        </tr>          
       <?php
          }
      }else{
        ?>
 <tr>
            <td style="text-align: left;"><?php echo $z; ?></td>
            <td style="text-align: left;"><?php echo $fetch->pname;?></td>
            <td style="text-align: left;">
                <?php
                  $spr  = $fetch->sproject_id;
                  $exp = explode(",",$spr);
                  $cn  = count($exp);

                  for($ic=0;$ic<$cn;$ic++){ 
                    $ft = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$exp[$ic]' ");
                    $nf = mysqli_fetch_object($ft);
                    if(isset($nf)){
                      $ss = $nf->spname;
                      if(isset($ss)){
                        echo "<li>".$ss."</li>";
                      }
                    }
                  }
                ?>
            </td>
            <td style="text-align: left;"><?php echo $fetch->created_on; ?></td>
          <td style="text-align: left;"><?php echo empname($con,$fetch->created_by);?></td>
          <td style="text-align: left;">
                  <?php if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->sub_first_stage_aprrove == '2' || $fetch->sub_sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '0' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '3' || $fetch->sub_sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?>
             </td>
            <td style="text-align: left;">
              <a href="vw_subbmsapp.php?vid=<?php echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
               
                
               <!--  <a href="mngtow.php?did=<?php //echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> --> 
            </td>
        </tr>          
        
<?php $z++; } }?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- END OF TAB 2 - -->

<!-- START OF TAB 3 - CORPORATE -->
                <div class="tab-pane fade in" id="tab_default3">
                <!-- Body Starts Here -->    
          
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                            
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="bsm">
                                        <thead> 
                                            <tr> 
                                                <th style="text-align: left;">Sl.no</th>
                                                <th style="text-align: left;">Project Name</th>
                                                <th style="text-align: left;">Sub Project Name</th>
                                                <th style="text-align: left;">Created On</th>
                                                <th style="text-align: left;">Created By</th>
                                                <th style="text-align: left;">Status</th>
                                                <th style="text-align: left;">Operations</th>
                                            </th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>

        <?php
          $z = 1;        
        
            $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y ,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND  x.created_by='$_SESSION[ERP_SESS_ID]' group by  z.sproject_id ORDER BY x.`id`");
       
           
       // $sql_ftch = mysqli_query($con,"SELECT * FROM prj_billprint WHERE first_approve_status='0' AND second_approve_status ='0'  ORDER BY id DESC");
     while($fetch = mysqli_fetch_object($result)){
     ?>
        <tr>
            <td style="text-align: left;"><?php echo $z; ?></td>
            <td style="text-align: left;"><?php echo $fetch->pname;?></td>
            <td style="text-align: left;">
                <?php
                  $spr  = $fetch->sproject_id;
                  $exp = explode(",",$spr);
                  $cn  = count($exp);

                  for($ic=0;$ic<$cn;$ic++){ 
                    $ft = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$exp[$ic]' ");
                    $nf = mysqli_fetch_object($ft);
                    if(isset($nf)){
                      $ss = $nf->spname;
                      if(isset($ss)){
                        echo "<li>".$ss."</li>";
                      }
                    }
                  }
                ?>
            </td>
            <td style="text-align: left;"><?php echo $fetch->created_on; ?></td>
          <td style="text-align: left;"><?php echo empname($con,$fetch->created_by);?></td>
          <td style="text-align: left;">
                  <?php if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->sub_first_stage_aprrove == '2' || $fetch->sub_sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '0' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '3' || $fetch->sub_sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?>
             </td>
            <td style="text-align: left;">
                <a href="vw_subbmsdetails.php?vid=<?php echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                
               <?php
                 if($fetch->sub_first_stage_aprrove == '2' || $fetch->sub_sec_stage_approve == '2'){
                          ?>
                  <a href="vw_subbms.php?vid=<?php echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

                 <?php
                }
                 ?>

               <!--  <a href="mngtow.php?did=<?php //echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> --> 
            </td>
        </tr>
<?php $z++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- END OF TAB 3 - -->

  <!-- START OF TAB 4 - -->

   <div class="tab-pane fade in" id="tab_default4">
                <!-- Body Starts Here -->    
            
                    <div class="col-lg-12">
                         <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <button onClick='javascript:location.href="addtow.php"' class="btn btn-success btn-xs" style="font-weight: bold;visibility: hidden;">ADD BMS</button> 
                                </span>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" style="width: 100%" id="bmsa">
                                        <thead> 
                                            <tr> 
                                                <th style="width: 5%; text-align: left;">Sl.no</th>
                                                <th style="width: 15%; text-align: left;">Project Name</th>
                                                <th style="width: 25%; text-align: left;">Sub Project Name</th>
                                                <th style="width: 10%; text-align: left;">Created On</th>
                                                <th style="width: 15%; text-align: left;">Created By</th>
                                                <th style="width: 5%; text-align:  left;">Status</th>
                                                <th style="width: 10%; text-align: left;">Operations</th>
                                            </th>  
                                            </tr> 
                                        </thead> 
                                  <tbody>


           <?php        
          
             $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='1' AND x.sub_sec_stage_approve='1' ORDER BY x.`id`");                 
              
           $i=0; 
           while($fetch = mysqli_fetch_object($result))
             {
           ?>
        <tr>
            <td style="text-align: left;"><?php echo $i; ?></td>
            <td style="text-align: left;"><?php echo $fetch->pname;?><?php echo $fetch->project_id;?></td>
            <td style="text-align: left;">
                <?php
                  $spr  = $fetch->sproject_id;
                  $exp = explode(",",$spr);
                  $cn  = count($exp);

                  for($ic=0;$ic<$cn;$ic++){ 
                    $ft = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$exp[$ic]' ");
                    $nf = mysqli_fetch_object($ft);
                    if(isset($nf)){
                      $ss = $nf->spname;
                      if(isset($ss)){
                        echo "<li>".$ss."</li>";
                      }
                    }
                  }
                ?>
            </td>
            <td style="text-align: left;"><?php echo $fetch->created_on; ?></td>
            <td style="text-align: left;"><?php echo empname($con,$fetch->created_by);?></td>
             <td style="text-align: left;">


                   <?php if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->sub_first_stage_aprrove == '2' || $fetch->sub_sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '0' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '3' || $fetch->sub_sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?>
             </td>
            <td style="text-align: left;">
                <a href="vw_subbmsdetails.php?vid=<?php echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
               
            </td>
        </tr>
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
    }
?>
      </tbody>
                                    </table>
                         </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>

                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- END OF TAB 3 - -->


            </div>
        </div>
    </div>
     </div>
                <!-- /.row -->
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
