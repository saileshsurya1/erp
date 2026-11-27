<?php require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../config.php'); 
   ?>
<?php
   if(isset($_GET['id'])){
     $id = $_GET['id'];
     $get_data = mysqli_query($con,"SELECT * FROM module_zone WHERE `id` = '$id'");
     $fetch = mysqli_fetch_object($get_data);
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Zone Creation : Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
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
           format:'YYYY-MM-DD',
           });
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 text-center fw-bolder" style="color:#900c09;">Module Approval Zone</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                     <button onClick='javascript:location.href="zone_creation.php"' class="btn btn-default">Back to List</button>
                 
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                     <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                      <a href="edit_zone.php?id=<?php echo $fetch->id;?>" class="btn btn-default">Edit</a>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h5 class="fw-bolder border-bottom" style="color: #148c98;">Zone Details</h5>
                  </div>
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                     <div class="form-row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="project">Zone Name:</label>
                              <?php echo $fetch->zone_name;?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="subproject">Purpose:</label>
                              <?php echo $fetch->purpose;?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="subproject">Created By:</label>
                              <?php 
                                 $unit_created = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='$fetch->created_by'");
                                 $fetch_bsns_unit = mysqli_fetch_object($unit_created);
                                 echo $fetch_bsns_unit->fullname;
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="subproject">Created On:</label>
                              <?php echo $fetch->created_on;?>
                           </div>
                        </div>
                     </div>
                  
                  <?php if($fetch->updated_by != '0') {?>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h5 class="fw-bolder border-bottom" style="color: #148c98;">History:</h5>
                  </div>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <table class="table table-striped w-100">
                           <thead>
                              <tr>
                                 <th>Slno</th>
                                 <th>Updated By</th>
                                 <th>Updated On</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 $edited = mysqli_query($con,"SELECT * FROM `module_zone_records` WHERE  zone_id ='$id'");
                                   $k=0;
                                   while($fetch_edited_info = mysqli_fetch_object($edited))
                                   { $k++;
                                   ?>
                              <tr>
                                 <td><?php echo $k;?></td>
                                 <td>
                                    <?php
                                       $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_edited_info->updated_by'");
                                       $fetch_name = mysqli_fetch_object($name);
                                       echo $fetch_name->fullname;
                                       ?>
                                 </td>
                                 <td><?php echo $fetch_edited_info->updated_on ; ?></td>
                              </tr>
                              <?php } ?>
                           </tbody>
                        </table>
                     </div>
               
                  <?php } ?>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- //.wrapper -->
      <script src="../js/metisMenu.min.js"></script>
      <script src="../js/startmin.js"></script>
   </body>
</html>