<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php'); ?>
<?php $empid = $_SESSION['ERP_SESS_ID']; ?>
<?php include_once('../workflownotif.php'); ?>
<?php include_once('../download_right_function.php'); ?>
<?php include_once('../approvalmatrixfunction.php'); ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];

$url= $_SERVER['HTTP_HOST'];   
$url.= $_SERVER['REQUEST_URI'];    
     
$str = $url;
$rmv_bfr = "collection/";
$newString = "collection/monthly_summ_dwnld_right.php";
$menuid=Get_menu_id($con,$newString);

$ses_link= "collection/monthly_summ_dwnld_right.php";



$new_d_String = "collection/collection_summary.php";
$menu_id=Get_menu_id($con,$new_d_String);

$get_data = mysqli_query($con, "SELECT * FROM module_inputter_matrix  WHERE menu_id = '$menu_id'");
  $fetch = mysqli_fetch_object($get_data);
  $inputter_id=$fetch->id;

  $get_data1 = mysqli_query($con, "SELECT * FROM module_download_access  WHERE inputter_id = '$fetch->id'");
  if(mysqli_num_rows($get_data1)>0){
  $all_fetch = mysqli_fetch_object($get_data1);
  $access_id = $all_fetch->id;
  }else{
  $access_id ="";
  }


  $module1 = mysqli_query($con,"SELECT * FROM master_menu WHERE id = '$menu_id' ORDER BY menu_nme");
//exit;
?>
<?php 
if(isset($_GET['f_id'])){
   $f_id=$_GET['f_id'];
   $where_f_id="id = '$f_id'";
}else{
   $where_f_id='1=1';
}
?>
<!--
   ::Page Nomenclature::
   # Module Name: APPROVAL MASTER
   # Page Name:  Approval Matrix (approval_matrix.php)
   # About Page: This page is used for Creating Approval Stage and messages for all modules.
   # Creation By: Satya
   # Creation Date: 25/01/2023
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
   -->
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Download Request : Suryam Group</title>
   <!-- Bootstrap Core CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
   <!-- Custom CSS -->
   <!-- Morris Charts CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script> -->
   <script type="text/javascript" charset="utf8" src="  https://code.jquery.com/jquery-3.5.1.js"></script>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
   <!-- DATETIMEPICKER CDNs -->
   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
   <!-- DATETIMEPICKER CDNs -->
   <!-- Used For Auto Typing Search -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <!-- Used For Auto Typing Search-->
   <link rel="shortcut icon" href="../images/favicon.png" />
   <!-- Swt.Alert-->
   <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <!-- Clock-->
   <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
   <!-- Data tables-->
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
   <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
   <!-- Clock-->
   <script>
      $(document).ready(function() {
         startclock();
         $('.js-example-basic-multiple').select2();
      })
   </script>
   <!-- dtb-datatable -->
   <script>
      $(document).ready(function() {
         $('#mod,#sbmod,#assn_by').select2();
      });
      $(document).ready(function() {
         $('#approval_matrix').DataTable({
            pagingType: "full_numbers",
            stateSave: true
         });
         $("#refresh").click(function(e) {
            location.reload(true);
         });
         $('#module').selectize({
            sortField: 'text'
         });
      });
   </script>
   <!-- Datepicker -->
   <script>
      $(function() {
         $('#datepicker1, #datepicker2').datetimepicker({
            format: 'YYYY-MM-DD',
         });
      });
   </script>
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php
         require_once('../header.php'); // include Header Portion
         require_once('../menu.php');   // include Menu Portion
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <legend>
                  <h3 class="page-header mark alert-success p-3" ><strong>Download Request:</strong></h3>
                  </legend>
               </div>
            </div>
            <?php
            if(isset($_GET['date1'])&&isset($_GET['date2'])&&isset($_GET['mod'])&&isset($_GET['sbmod'])&&isset($_GET['assn_by'])) {
            $date1 = $_GET['date1'];
            $date2 = $_GET['date2'];
            $mod = $_GET['mod'];
            $sbmod = $_GET['sbmod'];
            $assn_by = $_GET['assn_by'];
            if($date1 != '' || $date2 != '' || $assn_by != '' || $mod != ''  || $sbmod != ''){
               ?>
               <!-- <a href="Download_access_excel.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&mod=<?php echo $mod;?>&sbmod=<?php echo $sbmod;?>&assn_by=<?php echo $assn_by;?>" style="float: left;font-weight:bold;" title="Download Excel" class="btn btn-default">Export Selected Record</a> -->
               <?php
            }
            else{
               ?>
               <center><a href="#" class="" style="color:#aa0909; float:center; margin-bottom:5px;"><b>*** Opps...!!! No Record was Selected for Filter ***</b></a></center>
            <?php }
            } ?>
            <div class="row">
               <!--Panel Starts Here -->
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <center>
                        <span>
                           <!-- SweetAlert -->
                           <?php if (isset($_GET['message_submit'])) {
                                 if($_GET['message_submit'] == 'Already exit for this section'){
                              ?>
                                 <script>
                                 swal.fire({
                                    title: "Already exit for this section",
                                    text: "You clicked the button!",
                                    icon: "failure"
                                 });
                              </script>
                              <?php }else{?>
                              <script>
                                 swal.fire({
                                    title: "Saved Successfully",
                                    text: "You clicked the button!",
                                    icon: "success"
                                 });
                              </script>
                           <?php } } ?>
                        </span>
                     </center>
                     <!--  //form> -->
                     <div class="panel-heading">
                        <form name='search' method='GET'>
                           <div class="form-row">
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="mod"><b>Module Name:</b></label>
                                 <div class="form-group">
                                    <select name="mod" id="mod" class="form-control">
                                       <option class="w3-opacity" value="">--- Select Module ---</option>
                                       <?php
                           $qry1 = "SELECT x.*, y.id as yid, y.menu_nme FROM module_inputter_matrix x, master_menu y  WHERE x.main_menu_id = y.id GROUP BY x.main_menu_id";
                           $srch_mod=mysqli_query($con,$qry1);
                           while ($mod = mysqli_fetch_object($srch_mod)) {
                           $selected = ( $mod->yid==$_GET['mod'] ? ' selected' : '' );
                           echo '<option value="'.$mod->yid.'"'.$selected.'>'.$mod->menu_nme.'</option>';
                           }
                        ?>
                                    </select>
                                 </div>
                              </div>
                              <!-- Sub-Module -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="sbmod"><b>Download Menu :</b></label>
                                    <select name="sbmod" id="sbmod" class="form-control ">
                                       <option class="w3-opacity" value="">--- Select Menu ---</option>
                                       <?php
                                       $qry1 = "SELECT x.*, y.id as yid, y.menu_nme FROM module_inputter_matrix x, master_menu y  WHERE x.menu_id = y.id GROUP BY x.menu_id";
                                       $srch_sbmod=mysqli_query($con,$qry1);
                                       while ($sbmod = mysqli_fetch_object($srch_sbmod)) {
                                       $selected = ( $sbmod->yid==$_GET['sbmod'] ? ' selected' : '' );
                                       echo '<option value="'.$sbmod->yid.'"'.$selected.'>'.$sbmod->menu_nme.'</option>';
                                       }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <!-- Created By -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="assn_by"><b>Request By :</b></label>
                                 <select name="assn_by" id="assn_by" class="form-control">
                                    <option value="">--- Select Person Name : ---</option>
                                    <?php 
                                    $srch_assn_by=mysqli_query($con,"SELECT * FROM mstr_emp ORDER BY fullname");
                                    while ($assn_by = mysqli_fetch_object($srch_assn_by)) { 
                                    $selected = ( $assn_by->id==$_GET['assn_by'] ? ' selected' : '' );
                                    echo '<option value="'.$assn_by->id.'" '.$selected.'>'.$assn_by->fullname.'</option>';
                                    }
                                    ?>
                                 </select>
                              </div>
                              <!-- From Date -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="datepicker1"><b>Request From :</b></label>
                                 <div class='input-group date' id='datepicker1'>
                                    <input type="text" name="date1" id="date1" class="form-control" placeholder="From   YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                              <!-- To Date -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="datepicker2"><b>Request To :</b></label>
                                 <div class='input-group date' id='datepicker2'>
                                    <input type="text" name="date2" id="date2" class="form-control" placeholder="To    YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                              <!-- Search  -->
                              <div class="col-lg-1 col-md-3 col-sm-3 col-xs-3">
                                 <button type="submit" class="btn btn-success btn-md mt-2" name="search">Search</button>
                              </div>
                              <!--   //col-2> -->
                              <!-- Refresh -->
                              <div class="col-lg-1 col-md-3 col-sm-3 col-xs-3">
                                 <button onClick='javascript:location.href="unexe_dwnld_right.php"' type="reset" class="btn btn-info btn-md mt-2">Refresh</button>
                              </div>
                           </div>
                        </form>
                        <?php
                        if (isset($_GET['search'])) {     // When Search Action Performed
                           $date1 = $_GET['date1'];
                           $date2 = $_GET['date2'];
                           $mod = $_GET['mod'];
                           $sbmod = $_GET['sbmod'];
                           // $assn_by = $_GET['assn_by'];
                           // $u_by = $_GET['u_by'];
                        }
                        if (isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != "") { //c1
                           $date1 = $_GET['date1'];
                           $date2 = $_GET['date2'];
                           $dateS = "CAST(current_date_time AS date) BETWEEN '$date1' AND '$date2'";
                        } else {
                           $dateS = '1=1';
                        }
                        if (isset($_GET['mod']) && $_GET['mod'] != "") { //c5
                           $mod = $_GET['mod'];
                           $modS = "main_menu_id = '$mod'";
                        } else {
                           $modS = '1=1';
                        }
                        if (isset($_GET['sbmod']) && $_GET['sbmod'] != "") { //c5
                           $sbmod = $_GET['sbmod'];
                           $sbmodS = "menu_id = '$sbmod'";
                        } else {
                           $sbmodS = '1=1';
                        }
                        if (isset($_GET['assn_by']) && $_GET['assn_by'] != "") { //c5
                           $assn_by = $_GET['assn_by'];
                           $assn_byS = "request_by = '$assn_by'";
                        } else {
                           $assn_byS = '1=1';
                        }
                        //query
                        

                        $query1 = "SELECT * FROM module_download_access  WHERE $where_f_id AND inputter_id='$inputter_id' AND $dateS AND $assn_byS ORDER BY id DESC";
                        $result1 = mysqli_query($con, $query1);
                        ?>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        <div class="" style="width:100%; overflow:auto;">
                           <table class="table table-striped alemd" style="width:100%;" border='2' id="approval_matrix">
                              <thead>
                              <tr class="bg-dark"> 
                                 <th>SlNO</th>
                                 <th>Module</th>
                                 <th>Sub-Module</th>
                                 <th>Next Menu</th>
                                 <th>Request On</th>
                                 <th>Request By</th>
                                 <th>Status</th>
                                 <th>Action</th>
                              </tr> 
                              </thead>
                              <tbody>
                                 <?php
                                    $total_results = mysqli_num_rows($result1);
                                    if ($total_results == 0) { // Set For Record Not Found
                                       $Error_message = "NO RECORDS FOUND.";
                                    }
                                    $i = 1;
                                    while ($fetch1 = mysqli_fetch_object($result1)) {

                                    $query = "SELECT * FROM module_inputter_matrix  WHERE id='$fetch1->inputter_id' AND $modS AND $sbmodS";
                                    $result = mysqli_query($con, $query);
                                    if(mysqli_num_rows($result)>0){
                                    $fetch = mysqli_fetch_object($result);

                                    $emp_details_sql=mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE emp_name='$fetch1->request_by'");
                                    if(mysqli_num_rows($emp_details_sql)>0){
                                    $emp_details_res=mysqli_fetch_object($emp_details_sql);
                                    $dept_id=$emp_details_res->department_id;
                                    }else{
                                    $dept_id="";
                                    }
                                    $currentstage =  $fetch1->currentapprovalstage;
                                    $stage_no=$currentstage+1;
                                    $status = $fetch1->approve_status;

                                    if($dept_id!=""){
                                    $emp_ids = checkbutton($con,$menuid,$currentstage,$status,$dept_id);

                                    if($emp_ids!=0){
                                    $emp_id_array=explode(",", $emp_ids);
                                    }else{
                                    $emp_id_array=array();
                                    }
                                    }else{
                                    $emp_ids=0;
                                    $emp_id_array=array();
                                    }
                                    //print_r($emp_id_array);
                                    if($emp_ids!=0 && in_array($sessionid, $emp_id_array)) {

                                     
                                 ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td>
                                          <?php
                                          $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
                                          $ftchmod = mysqli_fetch_object($getmod);
                                          echo $ftchmod->menu_nme;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
                                          $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                                          echo $ftchsubmod->menu_nme;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
                                          $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                                          echo $ftchsubmod->menu_nme;
                                          ?>
                                       </td>
                           
                                       <td><?php 
                                      // $getcreated = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
                                      //  if(mysqli_num_rows($getcreated)>0){
                                      //  $fetch_created = mysqli_fetch_assoc($getcreated);
                                      //  $crted= $fetch_created['created_on'];
                                      //  echo $crted; 
                                      //  }
                                      //  else{
                                      //  echo "Not Available";
                                      //  }
                                       echo $fetch1->current_date_time;
                                       ?>
                                       </td>
                                       <td>
                                       <?php 
                                            $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$fetch1->request_by'");
                                            // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
                                          if(mysqli_num_rows($getcreator)>0){
                                          $fetch_creator = mysqli_fetch_assoc($getcreator);
                                          $crtr= $fetch_creator['fullname'];
                                          echo $crtr; 
                                          }
                                          else{
                                             echo "Not Available";
                                          }
                                       
                                       ?>
                                       
                                       </td>
                                       <td>
                                          <?php 
                                          

                                            

                                          //print_r($emparray);exit;
                                          ?>
                                          <?php if($fetch1->approve_status==1){
                                          $emp_id=$fetch1->act_by;
                                          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                                          $efqcr = mysqli_query($con, $eqcr);
                                          $egqcr = mysqli_fetch_object($efqcr);
                                          $act_by = $egqcr->fullname;
                                          ?>
                                          <span style="color:Green;">Approved</span>
                                          
                                          <?php }elseif($fetch1->approve_status==5){ 
                                          $emp_id=$fetch1->act_by;
                                          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                                          $efqcr = mysqli_query($con, $eqcr);
                                          $egqcr = mysqli_fetch_object($efqcr);
                                          $act_by = $egqcr->fullname;
                                          ?>
                                          <span style="color:Red;">Canceled by <?php echo $act_by;?></span>
                                          <?php }elseif($fetch1->approve_status==2 || $fetch1->approve_status==0){ 
                                          if($dept_id!=""){
                                          $emp_ids = checkbutton($con,$menuid,$currentstage,$status,$dept_id);

                                          if($emp_ids!=0){
                                          $emp_array=explode(",", $emp_ids);

                                          }else{
                                          $emp_array=array();
                                          }
                                          }else{
                                          $emp_ids=0;
                                          $emp_array=array();
                                          }                                                                              
                                          $count_employee=count($emp_array);
                                             
                                          if($count_employee==1){
                                          $emp_id=$emp_array[0];
                                          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                                          $efqcr = mysqli_query($con, $eqcr);
                                          $egqcr = mysqli_fetch_object($efqcr);
                                          $act_by = $egqcr->fullname;
                                          }
                                          if($count_employee>1){
                                          ?>
                                          <span style="color:Red;">Pending at Stage-<?php echo $stage_no;?></span>
                                          
                                          <?php }else{
                                          ?>
                                          <span style="color:Red;">Pending at <?php echo $act_by;?></span>
                                          <?php } }?>
                                       </td>
                        
                                       <td>
                                          <a href="unexe_order_download_access.php?id=<?php echo $fetch->id; ?>&access_id=<?php echo $fetch1->id;?>&menu_link=<?php echo $ses_link;?>" class="btn btn-success btn-md"><b>View </b></a>
                                          <!-- <a href="inputter_matrix_editform.php?id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-md"><b>Edit</b></a> -->
                                       </td>
                                    </tr>
                                 <?php
                                 }else {
                                    if($sessionid==$fetch1->request_by){?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td>
                                          <?php
                                          $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
                                          $ftchmod = mysqli_fetch_object($getmod);
                                          echo $ftchmod->menu_nme;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
                                          $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                                          echo $ftchsubmod->menu_nme;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
                                          $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                                          echo $ftchsubmod->menu_nme;
                                          ?>
                                       </td>
                           
                                       <td><?php 
                                      // $getcreated = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
                                      //  if(mysqli_num_rows($getcreated)>0){
                                      //  $fetch_created = mysqli_fetch_assoc($getcreated);
                                      //  $crted= $fetch_created['created_on'];
                                      //  echo $crted; 
                                      //  }
                                      //  else{
                                      //  echo "Not Available";
                                      //  }
                                       echo $fetch1->current_date_time;
                                       ?>
                                       </td>
                                       <td>
                                       <?php 
                                            $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$fetch1->request_by'");
                                            // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
                                          if(mysqli_num_rows($getcreator)>0){
                                          $fetch_creator = mysqli_fetch_assoc($getcreator);
                                          $crtr= $fetch_creator['fullname'];
                                          echo $crtr; 
                                          }
                                          else{
                                             echo "Not Available";
                                          }
                                       
                                       ?>
                                       
                                       </td>
                                       <td>
                                          <?php 
                                          

                                            

                                          //print_r($emparray);exit;
                                          ?>
                                          <?php if($fetch1->approve_status==1){
                                          $emp_id=$fetch1->act_by;
                                          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                                          $efqcr = mysqli_query($con, $eqcr);
                                          $egqcr = mysqli_fetch_object($efqcr);
                                          $act_by = $egqcr->fullname;
                                          ?>
                                          <span style="color:Green;">Approved</span>
                                          
                                          <?php }elseif($fetch1->approve_status==5){ 
                                          $emp_id=$fetch1->act_by;
                                          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                                          $efqcr = mysqli_query($con, $eqcr);
                                          $egqcr = mysqli_fetch_object($efqcr);
                                          $act_by = $egqcr->fullname;
                                          ?>
                                          <span style="color:Red;">Canceled by <?php echo $act_by;?></span>
                                          <?php }elseif($fetch1->approve_status==2 || $fetch1->approve_status==0){ 
                                          if($dept_id!=""){
                                          $emp_ids = checkbutton($con,$menuid,$currentstage,$status,$dept_id);

                                          if($emp_ids!=0){
                                          $emp_array=explode(",", $emp_ids);

                                          }else{
                                          $emp_array=array();
                                          }
                                          }else{
                                          $emp_ids=0;
                                          $emp_array=array();
                                          }                                                                              
                                          $count_employee=count($emp_array);
                                             
                                          if($count_employee==1){
                                          $emp_id=$emp_array[0];
                                          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                                          $efqcr = mysqli_query($con, $eqcr);
                                          $egqcr = mysqli_fetch_object($efqcr);
                                          $act_by = $egqcr->fullname;
                                          }
                                          if($count_employee>1){
                                          ?>
                                          <span style="color:Red;">Pending at Stage-<?php echo $stage_no;?></span>
                                          
                                          <?php }else{
                                          ?>
                                          <span style="color:Red;">Pending at <?php echo $act_by;?></span>
                                          <?php } }?>
                                       </td>
                        
                                       <td>
                                          <a href="unexe_order_download_access.php?id=<?php echo $fetch->id; ?>&access_id=<?php echo $fetch1->id;?>&menu_link=<?php echo $ses_link;?>" class="btn btn-success btn-md"><b>View </b></a>
                                          <!-- <a href="inputter_matrix_editform.php?id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-md"><b>Edit</b></a> -->
                                       </td>
                                    </tr>
                                 <?php }}$i++; } }?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
                  <!-- //.panel-body -->
               </div>
               <!-- //.panel -->
            </div>
            <!-- //.Body Ends Here -->
      </div>
      <!-- //.row -->
   </div>
   <!-- //.page-wrapper -->
   <!-- modal -->
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-backdrop fade in"></div>
      <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
               <h4 class="modal-title" id="myModalLabel">Employee List</h4>
            </div>
            <div class="modal-body" id="record_details">

            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
         </div>
         <!--// modal-content -->
      </div>
   </div>
   <?php require_once('../footer.php'); ?>
   </div>
   <script src="../js/metisMenu.min.js"></script>
   <script src="../js/startmin.js"></script>
</body>

</html>