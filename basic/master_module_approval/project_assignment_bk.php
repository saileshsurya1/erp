<?php require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../config.php'); ?>
<?php $empid = $_SESSION['ERP_SESS_ID']; ?>
<!--
   ::Page Nomenclature::
   # Module Name: APPROVAL MASTER
   # Page Name:  Business Zone Creation (zone_creation.php)
   # About Page: This page is used for Creating Approval Stage and messages for all modules.
   # Creation By: Satya
   # Creation Date: 14/01/2023
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s): view_prj_assn.php || delete_prj_assn.php || add_prj_assn.php || prj_assn_creation_excel.php || prj_assn_creation_pdf.php
   # Database Tables: module_prj_assn.sql || mstr_emp.sql || module_zone.sql || module_bsns_unit.sql || module_prj_assign_records.sql
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Project Assignment : Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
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
      <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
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
      <script>
         $(document).ready(function() {
             $('#pname').select2();
         });
         $(document).ready(function() {
             $('#spname').select2();
         });
         $(document).ready(function() {
             $('#uname').select2();
         });
         $(document).ready(function() {
             $('#zname').select2();
         });
         $(document).ready(function() {
             $('#segname').select2();
         });
         $(document).ready(function() {
             $('#facname').select2();
         });
         $(document).ready(function() {
             $('#assn_by').select2();
         });
         $(document).ready(function() {
           $('#datatable').DataTable({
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
             format:'YYYY-MM-DD',
           });
         });
      </script>
      <script>
         $(document).ready(function () {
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
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php
               require_once ('../header.php'); // include Header Portion
               require_once('../menu.php');   // include Menu Portion
               ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3">Project Assignment</h4>
                  </div>
               </div>
               <div class="row mb-1">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                      <?php
                        if(isset($_GET['search'])){     // When Search Action Performed
                         $date1 = $_GET['date1'];
                                   $date2 = $_GET['date2'];
                                   $zname = $_GET['zname'];
                                   $segname = $_GET['segname'];
                                   $facname = $_GET['facname'];
                                   $uname = $_GET['uname'];
                                   $pname = $_GET['pname'];
                                   $spname = $_GET['spname'];
                                   // $assn_by = $_GET['assn_by'];
                                   // $u_by = $_GET['u_by'];
                                 } 
                        
                        if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
                                   $date1=$_GET['date1'];
                                   $date2=$_GET['date2'];
                                   $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'"; 
                                 }
                                 else{$dateS = '1=1';}
                        
                        if(isset($_GET['zname']) && $_GET['zname'] !=""){ //c2
                         $zname=$_GET['zname'];
                         $znameS = "zone_id = '$zname'";
                        }else{$znameS = '1=1';}
                                 
                        if(isset($_GET['segname']) && $_GET['segname'] !=""){ //c2
                           $segname=$_GET['segname'];
                           $segnameS = "segment_id = '$segname'";
                          }else{$segnameS = '1=1';}
 
                          if(isset($_GET['facname']) && $_GET['facname'] !=""){ //c2
                           $facname=$_GET['facname'];
                           $facnameS = "factory_id = '$facname'";
                          }else{$facnameS = '1=1';}

                        if(isset($_GET['uname']) && $_GET['uname'] !=""){ //c2
                         $uname=$_GET['uname'];
                         $unameS = "bsnsunit_id = '$uname'";
                        }else{$unameS = '1=1';}
                        
                        if(isset($_GET['pname']) && $_GET['pname'] !=""){ //c5
                         $pname=$_GET['pname'];
                         $pnameS = "prj_id = '$pname'";
                        }else{$pnameS = '1=1';}
                        
                         if(isset($_GET['spname']) && $_GET['spname'] !=""){ //c5
                         $spname=$_GET['spname'];
                         $spnameS = "subprj_id = '$spname'";
                        }else{$spnameS = '1=1';}
                        
                        if(isset($_GET['assn_by']) && $_GET['assn_by'] !=""){ //c5
                         $assn_by=$_GET['assn_by'];
                         $assn_byS = "assign_by = '$assn_by'";
                        }else{$assn_byS = '1=1';}
                        
                                 $query = "SELECT * FROM `module_prj_assignment` WHERE $dateS AND $unameS AND $znameS AND $segnameS AND $facnameS AND $pnameS AND $spnameS AND $assn_byS AND $segnameS AND `status` = '1' ORDER BY id DESC"; 
                        $result= mysqli_query($con, $query);
                                 ?>
                     <?php
                        if(isset($_GET['date1'])&&isset($_GET['date2'])&&isset($_GET['zname'])&&isset($_GET['segname'])&&isset($_GET['uname'])&&isset($_GET['pname'])&&isset($_GET['spname'])&&isset($_GET['assn_by'])) {
                          $date1 = $_GET['date1'];
                          $date2 = $_GET['date2'];
                          $zname = $_GET['zname'];
                          $segname = $_GET['segname'];
                          $facname = $_GET['facname'];
                          $uname = $_GET['uname'];
                          $pname = $_GET['pname'];
                          $spname = $_GET['spname'];
                          $assn_by = $_GET['assn_by'];
                          if($date1 != '' || $date2 != '' || $zname != '' || $segname != '' || $facname != '' || $uname != '' || $assn_by != '' || $pname != ''  || $spname != ''){
                            ?>
                     <a href="project_assign_excel.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&pname=<?php echo $pname;?>&spname=<?php echo $spname;?>&zname=<?php echo $zname;?>&segname=<?php echo $segname;?>&facname=<?php echo $facname;?>&uname=<?php echo $uname;?>&assn_by=<?php echo $assn_by;?>" style="float: left;" title="Download Excel">Save as Excel</a>
                     <a href="project_assign_pdf.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&pname=<?php echo $pname;?>&spname=<?php echo $spname;?>&zname=<?php echo $zname;?>&segname=<?php echo $segname;?>&facname=<?php echo $facname;?>&uname=<?php echo $uname;?>&ssn_by=<?php echo $assn_by;?>" target="_blank" style="float: left;" title="Download PDF">Save as PDF</a>
                     <?php
                        }else{
                          ?>
                     <?php }
                        } 
                        else {
                          ?>
                     <a href="project_assign_pdf.php" class="btn btn-default" target="_blank" title="Download PDF">Download PDF</a>
                     <a href="project_assign_excel.php" class="btn btn-default" title="Download Excel">Download Excel</a>
                     <?php } ?>  
                  </div>
                   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                     <a href="add_project_assign.php" class="btn btn-primary btn-md float-right" title="Click here to add Business Unit">Assign Project</a>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <form name='search' method='GET'>
                              <div class="form-row">
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                         <label for="pname">Project Name</label>
                                          <select name="pname" id="pname" class="form-control">
                                          <option class="w3-opacity" value="">--- Select Project ---</option>
                                          <?php
                                             $qry1 = "SELECT x.*, y.pname, y.id AS yid FROM module_prj_assignment x, prj_project y WHERE x.prj_id=y.id AND x.status = '1' GROUP BY y.id DESC";
                                             $srch_pname=mysqli_query($con,$qry1);
                                             while ($pname = mysqli_fetch_object($srch_pname)) {
                                               $selected = ( $pname->yid==$_GET['pname'] ? ' selected' : '' );
                                               echo '<option value="'.$pname->yid.'"'.$selected.'>'.$pname->pname.'</option>';
                                             }
                                             ?>
                                          </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="spname">Sub-Project </label>
                                          <select name="spname" id="spname" class="form-control ">
                                          <option class="w3-opacity" value="">--- Select Sub-Project ---</option>
                                          <?php
                                             $qry1 = "SELECT x.*, y.spname, y.id AS yid FROM module_prj_assignment x, prj_subproject y WHERE x.subprj_id=y.id AND x.status = '1' GROUP BY y.id DESC";
                                             $srch_spname=mysqli_query($con,$qry1);
                                             while ($spname = mysqli_fetch_object($srch_spname)) {
                                               $selected = ( $spname->yid==$_GET['spname'] ? ' selected' : '' );
                                               echo '<option value="'.$spname->yid.'"'.$selected.'>'.$spname->spname.'</option>';
                                             }
                                             ?>
                                          </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="uname">Business Unit </label>
                                          <select name="uname" id="uname" class="form-control">
                                          <option value="">--- Select Business Unit ---</option>
                                          <?php 
                                             $srch_uname=mysqli_query($con,"SELECT x.*, y.unit_name, y.id AS yid FROM module_prj_assignment x, module_bsns_unit y WHERE x.bsnsunit_id=y.id AND x.status = '1' GROUP BY y.id DESC");
                                             while ($uname = mysqli_fetch_object($srch_uname)) { 
                                               $selected = ( $uname->yid==$_GET['uname'] ? ' selected' : '' );
                                               echo '<option value="'.$uname->yid.'" '.$selected.'>'.$uname->unit_name.'</option>';
                                             }
                                             ?>
                                          </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="zname">Zone Name</label>
                                       <select name="zname" id="zname" class="form-control">
                                          <option value="">--- Select Zone ---</option>
                                          <?php 
                                             $qry = "SELECT * FROM `module_zone` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_zname=mysqli_query($con,"SELECT x.*, y.zone_name, y.id AS yid FROM module_prj_assignment x, module_zone y WHERE x.zone_id=y.id AND x.status = '1' GROUP BY y.id DESC");
                                             while ($zname = mysqli_fetch_object($srch_zname)) { 
                                               $selected = ( $zname->yid==$_GET['zname'] ? ' selected' : '' );
                                               echo '<option value="'.$zname->yid.'" '.$selected.'>'.$zname->zone_name.'</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="segname">Segment Name</label>
                                       <select name="segname" id="segname" class="form-control">
                                          <option value="">--- Select Segement ---</option>
                                          <?php 
                                             $qry = "SELECT * FROM `module_segment` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_segname=mysqli_query($con,"SELECT x.*, y.segment_name, y.id AS yid FROM module_prj_assignment x, module_segment y WHERE x.segment_id=y.id AND x.status = '1' GROUP BY y.id DESC");
                                             while ($segname = mysqli_fetch_object($srch_segname)) { 
                                               $selected = ( $segname->yid==$_GET['segname'] ? ' selected' : '' );
                                               echo '<option value="'.$segname->yid.'" '.$selected.'>'.$segname->segment_name.'</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="segname">Factory Name<?= $_GET['facname']; ?></label>
                                       <select name="facname" id="facname" class="form-control">
                                          <option value="">--- Select Factory ---</option>
                                          <?php 
                                             $qry = "SELECT * FROM `crmwtp_factory` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_facname=mysqli_query($con,"SELECT x.*, y.factory_name, y.id AS yid FROM module_prj_assignment x, crmwtp_factory y WHERE x.factory_id=y.id AND x.status = '1' GROUP BY y.id DESC");
                                             while ($facname = mysqli_fetch_object($srch_facname)) { 
                                               $selected = ( $facname->yid==$_GET['facname'] ? ' selected' : '' );
                                               echo '<option value="'.$facname->yid.'" '.$selected.'>'.$facname->factory_name.'</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="datepicker1">Created From </label>  
                                          <div class='input-group date' id='datepicker1'> 
                                             <input type="text" name="date1" id="date1" class="form-control" placeholder="From   YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                             <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                          </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="datepicker2">Created To </label> 
                                       <div class='input-group date' id='datepicker2'> 
                                          <input type="text" name="date2" id="date2" class="form-control" placeholder="To    YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="assn_by"><b>Assigned By :</b></label>
                                       <select name="assn_by" id="assn_by" class="form-control">
                                          <option value="">--- Assigned By : ---</option>
                                          <?php 
                                             $srch_assn_by=mysqli_query($con,"SELECT x.*, y.fullname, y.id AS yid FROM module_prj_assignment x, mstr_emp y WHERE x.assign_by=y.id AND x.status = '1' GROUP BY y.id DESC");
                                             while ($assn_by = mysqli_fetch_object($srch_assn_by)) { 
                                               $selected = ( $assn_by->yid==$_GET['assn_by'] ? ' selected' : '' );
                                               echo '<option value="'.$assn_by->yid.'" '.$selected.'>'.$assn_by->fullname.'</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12 text-right">
                                     <div class="form-group">
                                       <div style="margin-top: 23px;">
                                       <button type="submit" class="btn btn-success btn-md" name="search">Search <span class="fa fa-search"></span></button>
                                       <a href="project_assignment.php" type="submit" class="btn btn-info btn-md">Refresh <span class = "fa fa-refresh red-color"><span></a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </form>

                           <center>
                              <span>
                                 <!-- SweetAlert -->
                                 <?php if (isset($_GET['existmsg'])){ ?>
                                 <script>
                                    swal.fire({
                                      title: "Saved Successfully",
                                      text: "You clicked the button!",
                                      icon: "success"
                                    });
                                 </script>
                                 <?php } ?>
                              </span>
                           </center>
                        </div>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-bordered w-100 dataTable no-footer" role="grid" id="datatable" border='1'>
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>SlNO</th>
                                       <th>Project</th>
                                       <th>Sub-Project</th>
                                       <th>Business Unit</th>
                                       <th>Zone</th>
                                       <th>Segment</th>
                                       <th>Factory</th>
                                       <th>Assigned By</th>
                                       <th>Assigned On</th>
                                       <th>Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $total_results = mysqli_num_rows($result);
                                       if($total_results == 0) {// Set For Record Not Found 
                                         $Error_message="NO RECORDS FOUND.";
                                       }
                                       $i=1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {
                                         ?>
                                    <tr>
                                       <td><?php echo $i;?></td>
                                       <td>
                                          <?php 
                                             $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->prj_id'");
                                             $fetch_project = mysqli_fetch_object($project);
                                             echo $fetch_project->pname;
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->subprj_id'");
                                             $fetch_sub_project = mysqli_fetch_object($sub_project);
                                             echo $fetch_sub_project->spname;
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $unit_created = mysqli_query($con,"SELECT * FROM `module_bsns_unit` WHERE id ='$fetch->bsnsunit_id'");
                                             $fetch_bsns_unit = mysqli_fetch_object($unit_created);
                                             echo $fetch_bsns_unit->unit_name;
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $zone = mysqli_query($con,"SELECT * FROM `module_zone` WHERE id ='$fetch->zone_id'");
                                             $fetch_zone = mysqli_fetch_object($zone);
                                             echo $fetch_zone->zone_name;
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $segment = mysqli_query($con,"SELECT * FROM `module_segment` WHERE id ='$fetch->segment_id'");
                                             $fetch_segment = mysqli_fetch_object($segment);
                                             if(!empty($fetch_segment->segment_name)){
                                             echo $fetch_segment->segment_name;
                                             }else{
                                                echo 'NA';
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $facment = mysqli_query($con,"SELECT * FROM `crmwtp_factory` WHERE id ='$fetch->factory_id'");
                                             $fetch_facment = mysqli_fetch_object($facment);
                                             if(!empty($fetch_facment->factory_name)){
                                             echo $fetch_facment->factory_name;
                                             }else{
                                                echo 'NA';
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $assign_by = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='$fetch->assign_by'");
                                             $fetch_assign_by = mysqli_fetch_object($assign_by);
                                             echo $fetch_assign_by->fullname;
                                             ?>
                                       </td>
                                       <td><?php echo $fetch->created_on;?></td>
                                       <td>
                                          <a href="view_project_assign.php?id=<?php echo $fetch->id;?>" class="btn btn-success btn-md mb-1" >View</a>
                                          <a href="edit_project_assign.php?id=<?php echo $fetch->id;?>" class="btn btn-warning btn-md mb-1">Edit</a>
                                       </td>
                                    </tr>
                                    <?php $i++; } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
         </div>
           <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
    <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>