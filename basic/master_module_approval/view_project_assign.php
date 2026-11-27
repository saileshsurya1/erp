<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php');
include('../approvalmatrixfunction.php');
?>
<?php
if (isset($_GET['id'])) {
   $id = $_GET['id'];
   $get_data = mysqli_query($con, "SELECT * FROM module_prj_assignment WHERE `id` = '$id'");
   $fetch = mysqli_fetch_object($get_data);
}
?>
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
   <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
   <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
   <link rel="shortcut icon" href="/basic/images/favicon.png" />
   <script type="text/javascript" charset="utf8" src="//code.jquery.com/jquery-3.5.1.js"></script>
   <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
   <!-- DATETIMEPICKER CDNs -->
   <script src="//cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
   <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
   <!-- DATETIMEPICKER CDNs -->
   <!-- Used For Auto Typing Search -->
   <script src="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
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
         <?php require_once('../header.php'); // include Header Portion 
         ?>
         <?php require_once('../menu.php'); // include Menu Portion 
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 text-center fw-bolder" style="color:#900c09;">ASSIGNED PROJECT DETAILS</h4>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="text-right">
                     <button onClick='javascript:location.href="project_assignment.php"' class="btn btn-primary mr-2">Back to List</button>
                     <a href="edit_project_assign.php?id=<?php echo $fetch->id; ?>" class="btn btn-danger btn-md">Edit</a>
                  </div>
               </div>
            </div>

            <div class="row">

               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h5 class="fw-bolder border-bottom" style="color: #148c98;"> Assignment Info</h5>
                  <div class="form-row">
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pname">Project Name:</label>
                           <?php
                           $prj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id ='$fetch->prj_id'");
                           $fetch_prj = mysqli_fetch_object($prj);
                           echo $fetch_prj->pname;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="spname">Sub-Project Name:</label>
                           <?php
                           $subprj = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE id ='$fetch->subprj_id'");
                           $fetch_subprj = mysqli_fetch_object($subprj);
                           echo $fetch_subprj->spname;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="uname">Unit Name:</label>
                           <?php
                           $unit = mysqli_query($con, "SELECT * FROM `module_bsns_unit` WHERE id ='$fetch->bsnsunit_id'");
                           $fetch_bsns_unit = mysqli_fetch_object($unit);
                           echo $fetch_bsns_unit->unit_name;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="zname">Zone Name:</label>
                           <?php
                           $zone = mysqli_query($con, "SELECT * FROM `module_zone` WHERE id ='$fetch->zone_id'");
                           $fetch_zone = mysqli_fetch_object($zone);
                           echo $fetch_zone->zone_name;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="zname">Segment Name:</label>
                           <?php
                           $segmnt = mysqli_query($con, "SELECT * FROM `module_segment` WHERE id ='$fetch->segment_id'");
                           $fetch_segmnt = mysqli_fetch_object($segmnt);
                           echo $fetch_segmnt->segment_name;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="zname">Factory Name:</label>
                           <?php
                           $factry = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE id ='$fetch->factory_id'");
                           $fetch_factry = mysqli_fetch_object($factry);
                           echo $fetch_factry->factory_name;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="assign_by">Assigned By:</label>
                           <?php
                           $unit_created = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id ='$fetch->assign_by'");
                           $fetch_bsns_unit = mysqli_fetch_object($unit_created);
                           echo $fetch_bsns_unit->fullname;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="subproject">Assigned On:</label>
                           <?php echo $fetch->created_on; ?>
                        </div>
                     </div>
                  </div>
                  <?php if ($fetch->updated_by != '0') { ?>
                     <h5 class="fw-bolder border-bottom" style="color: #148c98;"> History:</h5>

                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <table class="table table-striped">
                           <thead>
                              <tr>
                                 <th>Slno</th>
                                 <th>Action</th>
                                 <th>Updated By</th>
                                 <th>Created On</th>
                                 <th>Ip Address</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                              $edited = mysqli_query($con, "SELECT * FROM `module_prj_assign_records` WHERE  assign_id ='$id' ORDER BY `updated_on` DESC");
                              $k = 0;
                              while ($fetch_edited_info = mysqli_fetch_object($edited)) {
                                 $k++;
                              ?>
                                 <tr>
                                    <td><?php echo $k; ?></td>
                                    <td><?php echo $fetch_edited_info->action_by ? $fetch_edited_info->action_by : 'Not Available'; ?></td>
                                    <td>
                                       <?php
                                       $name = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_edited_info->updated_by'");
                                       $fetch_name = mysqli_fetch_object($name);
                                       echo $fetch_name->fullname;
                                       ?>
                                    </td>
                                    <td>
                                       <?php         
                                          $created_on = $fetch_edited_info->updated_on;
                                          $con_datefomat = getdateformat($con); //D-M-Y
                                          $con_dt = date($con_datefomat, strtotime($created_on));
                                          $your_array = explode(" ", $created_on);
                                       ?>
                                       <?php echo $con_dt." ".$your_array[1]; ?>
                                    </td>
                                    <td><?php echo $fetch_edited_info->ip_address ? $fetch_edited_info->ip_address : 'Not Available'; ?></td>
                                 </tr>
                              <?php } ?>
                           </tbody>
                        </table>
                     </div>

                  <?php } ?>
               </div>
            </div>
         </section>
      </div>
      <?php require_once('../footer.php'); ?>
   </div>
   <script src="../js/metisMenu.min.js"></script>
   <script src="../js/startmin.js"></script>
</body>

</html>