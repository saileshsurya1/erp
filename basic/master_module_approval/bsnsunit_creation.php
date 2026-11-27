<?php require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../config.php'); ?>
<?php $empid = $_SESSION['ERP_SESS_ID']; ?>
<!--
   ::Page Nomenclature::
   
   # Module Name: APPROVAL MASTER
   # Page Name: Business Unit Creation (bsnsunit_creation.php)
   # About Page: This page is used for Creating Approval Stage and messages for all modules.
   
   # Creation By: Satya
   # Creation Date: 10/01/2023
   
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   
   # Linked Page(s): view_bsnsunit.php || delete_bsnsunit.php || add_bsnsunit.php || bsnsunit_creation_excel.php || bsnsunit_creation_pdf.php
   # Database Tables: module_bsns_unit.sql || mstr_emp.sql || module_bsnsunit_records.sql
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Business Unit Creation : Suryam Group</title>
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
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- Used For Auto Typing Search-->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
           $('#uname').select2();
         });
         $(document).ready(function() {
           $('#prps').select2();
         });
         $(document).ready(function() {
           $('#cby').select2();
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
   </head>
   <body>
      <div id="wrapper">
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
                     <h4 class="alert-success p-3">Business Unit Creation</h4>
                  </div>
               </div>
                <div class="row mb-1">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                      <?php
                        if(isset($_GET['search'])){     // When Search Action Performed
                          $date1 = $_GET['date1'];
                          $date2 = $_GET['date2'];
                          $uname = $_GET['uname'];
                          $prps = $_GET['prps'];
                          $cby = $_GET['cby'];
                        } 
                        
                        if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
                          $date1=$_GET['date1'];
                          $date2=$_GET['date2'];
                          $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'"; 
                        }
                        else{$dateS = '1=1';}
                        
                        if(isset($_GET['uname']) && $_GET['uname'] !=""){ //c2
                          $uname=$_GET['uname'];
                          $unameS = "unit_name = '$uname'";
                        }else{$unameS = '1=1';}
                        
                        if(isset($_GET['prps']) && $_GET['prps'] !=""){ //c5
                          $prps=$_GET['prps'];
                          $prpsS = "purpose = '$prps'";
                        }else{$prpsS = '1=1';}
                        
                        if(isset($_GET['cby']) && $_GET['cby'] !=""){ //c5
                          $cby=$_GET['cby'];
                          $cbyS = "created_by = '$cby'";
                        }else{$cbyS = '1=1';}
                        
                        $query = "SELECT * FROM `module_bsns_unit` WHERE $dateS AND $unameS AND $prpsS AND $cbyS AND`status` = '1' ORDER BY id DESC"; 
                        $result= mysqli_query($con, $query);
                        ?>
                     <?php
                        if(isset($_GET['date1'])&&isset($_GET['date2'])&&isset($_GET['uname'])&&isset($_GET['prps'])&&isset($_GET['cby'])) {
                          $date1 = $_GET['date1'];
                          $date2 = $_GET['date2'];
                          $uname = $_GET['uname'];
                          $prps = $_GET['prps'];
                          $cby = $_GET['cby'];
                          if($date1 != '' || $date2 != '' || $uname != '' || $prps != '' || $cby != ''){
                            ?>
                     <!--<a href="bsnsunit_creation_excel.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&uname=<?php echo $uname;?>&prps=<?php echo $prps;?>&cby=<?php echo $cby;?>" title="Download Excel">Save as Excel</a>-->
                     <!--<a href="bsnsunit_creation_pdf.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&uname=<?php echo $uname;?>&prps=<?php echo $prps;?>&cby=<?php echo $cby;?>" target="_blank" title="Download PDF">Save as PDF</a>-->
                     <a href="bsnsunit_creation_excel.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&uname=<?php echo $uname;?>&prps=<?php echo $prps;?>&cby=<?php echo $cby;?>" onclick="allActivity('Download File')" title="Download Excel">Save as Excel</a>
                     <a href="bsnsunit_creation_pdf.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&uname=<?php echo $uname;?>&prps=<?php echo $prps;?>&cby=<?php echo $cby;?>" onclick="allActivity('Download File')" target="_blank" title="Download PDF">Save as PDF</a>
                     <?php
                        }else{
                          ?>
                     <?php }
                        } 
                        else {
                          ?>
                     <!--<a href="bsnsunit_creation_pdf.php" class="btn btn-default" target="_blank" title="Download PDF">Download PDF</a>-->
                     <!--<a href="bsnsunit_creation_excel.php" class="btn btn-default" title="Download Excel">Download Excel</a>-->
                     <a href="bsnsunit_creation_pdf.php" onclick="allActivity('Download File')" class="btn btn-default" target="_blank" title="Download PDF">Download PDF</a>
                     <a href="bsnsunit_creation_excel.php" onclick="allActivity('Download File')" class="btn btn-default" title="Download Excel">Download Excel</a>
                     <?php } ?>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                     <a href="add_bsnsunit.php" class="btn btn-primary btn-md float-right" title="Click here to add Business Unit">Create Business Unit</a>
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
                                       <label for="datepicker1">Created From</label>  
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
                                         <label for="uname">Unit Name</label>
                                          <select name="uname" id="uname" class="form-control">
                                          <option value="">--- Select Unit ---</option>
                                          <?php
                                             $qry = "SELECT * FROM `module_bsns_unit` WHERE `status` = '1' ORDER BY unit_name DESC";
                                             $srch_uname=mysqli_query($con,$qry);
                                             while ($uname = mysqli_fetch_object($srch_uname)) {
                                               $selected = ( $uname->unit_name==$_GET['uname'] ? 'selected' : '' );
                                               echo '<option value="'.$uname->unit_name.'" '.$selected.'>'.$uname->unit_name.'</option>';
                                             }
                                             ?>
                                          </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="prps">Purpose </label>
                                          <select name="prps" id="prps" class="form-control">
                                          <option value="">--- Select Purpose ---</option>
                                          <?php 
                                             $qry = "SELECT * FROM `module_bsns_unit` WHERE `status` = '1' ORDER BY purpose DESC";
                                             $srch_prps=mysqli_query($con,$qry);
                                             while ($prps = mysqli_fetch_object($srch_prps)) { 
                                               $selected = ( $prps->purpose==$_GET['prps'] ? ' selected' : '' );
                                               echo '<option value="'.$prps->purpose.'" '.$selected.'>'.$prps->purpose.'</option>';
                                             }
                                             ?>
                                          </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                     <label for="cby">Created By </label>
                                       <select name="cby" id="cby" class="form-control">
                                       <option value="">--- Select Name ---</option>
                                       <?php 
                                          $srch_cby=mysqli_query($con,"SELECT x.*, y.id AS yid, y.fullname FROM module_bsns_unit x, mstr_emp y WHERE y.status ='1' AND x.created_by=y.id GROUP BY y.id asc");
                                          while ($cby = mysqli_fetch_object($srch_cby)) { 
                                            $selected = ( $cby->yid==$_GET['cby'] ? ' selected' : '' );
                                            echo '<option value="'.$cby->yid.'" '.$selected.'>'.$cby->fullname.'</option>';
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div id="livesearch"></div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12 text-right">
                                     <div class="form-group">
                                       <div style="margin-top: 23px;">
                                          <button type="submit" class="btn btn-success btn-md" name="search">Search</button>
                                          <a href="bsnsunit_creation.php" type="submit" class="btn btn-info btn-md">Refresh</a>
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
                                       <th>Unit Name</th>
                                       <th>Purpose</th>
                                       <th>Created On</th>
                                       <th>Created BY</th>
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
                                       <td><?php $get = $fetch->unit_name;
                                          if($get !== ''){
                                            echo $get;
                                          }else{
                                            echo 'Na';}
                                          ?>
                                       </td>
                                       <td>
                                          <?php $get=$fetch->purpose;
                                             if($get !== ''){
                                               echo $get;
                                             }else{
                                               echo 'Na';}
                                             ?>
                                       </td>
                                       <td><?php echo $fetch->created_on;?></td>
                                       <td>
                                          <?php 
                                             $unit_created = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='$fetch->created_by'");
                                             $fetch_bsns_unit = mysqli_fetch_object($unit_created);
                                             echo $fetch_bsns_unit->fullname;
                                             ?>
                                       </td>
                                       <td>
                                          <a href="view_bsnsunit.php?id=<?php echo $fetch->id;?>" class="btn btn-success btn-md mb-1" >View</a>
                                          <a href="edit_bsnsunit.php?id=<?php echo $fetch->id;?>" class="btn btn-warning btn-md mb-1">Edit</a>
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
      <script>
          // Activity Functions Added By Abhilash , 06-07-2026
          var module          = "Master Data";
          var sub_module      = "Module Approval";
          var sub_sub_module  = "Business Unit Creation";
          var sub_sub_module2 = "";
          var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
          var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
          var module_dtls     = "master_module_approval/bsnsunit_creation.php";
          function allActivity(action) {
            $.ajax({
              url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
              method: 'POST',
              data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
              },
              success: function (response) {
                console.log('All Activity logged:', response);
              },
              error: function (xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
              }
            });
        }
      </script>
   </body>
</html>