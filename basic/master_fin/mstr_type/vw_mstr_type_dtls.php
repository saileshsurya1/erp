<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php
   if(isset($_GET['id'])){
     $id = $_GET['id'];
     $get_data = mysqli_query($con,"SELECT * FROM master_type_dtls WHERE `id` = '$id'");
     $vfetch = mysqli_fetch_object($get_data);
   }
   ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master Details : Suryam Group</title>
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
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 text-center fw-bolder" style="color:#900c09;">MASTER TYPE Details</h4>
            </div>
          </div>        <!--// Row1.end -->
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="text-right">
                <button onClick='javascript:location.href="mng_mstr_dtls.php"' class="btn btn-primary mr-2">Back to List</button>
              </div>
            </div>
          </div>        <!--// Row2.end -->

          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="fw-bolder border-bottom" style="color: #148c98;"><strong>MASTER TYPE VALUES :</strong></h4>
              <div class="form-row">
                <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                  <div class="form-group">
                    <label for="pname">Master Type:</label><h5>
                    <?php 
                      $prj = mysqli_query($con,"SELECT * FROM `master_type` WHERE id ='".$vfetch->parent_id."'");
                      $fetch_prj = mysqli_fetch_object($prj);
                      ?><strong><?php echo $fetch_prj->mstr_type; ?></strong><?php
                    ?></h5>
                  </div>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="prepared_by">Prepared By:</label>
                    <?php 
                      $creator = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id ='$vfetch->created_by'");
                      $fetch_creator = mysqli_fetch_object($creator);
                      echo $fetch_creator->fullname;
                    ?>
                  </div>
                  <div class="form-group">
                    <label for="prepared_on">Prepared On:</label>
                    <?php echo $vfetch->created_on;?>
                  </div>
                  <div class="form-group">
                    <label for="code">Code :</label>
                    <?php echo $vfetch->parent_name;?>
                  </div>
                </div>
              </div>      <!--//Form-Row.end -->
            </div>       <!--// Col1.end -->
          </div>        <!--// Row3.end -->
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">      
              <div class="form-row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <div class="table-responsive">
                      <table class="table table-display" role="grid">
                        <thead> 
                          <tr> 
                            <th><h5><strong>VALUES :</strong></h5></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php 
                          $result = mysqli_query($con, "SELECT * FROM master_type_dtls WHERE parent_id = '".$vfetch->parent_id."'");
                          $i=1;                               
                          while($fetch=mysqli_fetch_object($result)) {?>
                            <tr>                        
                              <td>
                                <input type="text" name="mstr_dtls" readonly class="form-control mstr_dtls" value="<?php echo $fetch->mstr_type_value; ?>"/>
                              </td>
                            </tr>
                          <?php $i++; } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>      <!--//Form-Row.end -->
            </div>       <!--// Col2.end -->
          </div>        <!--// Row4.end -->
            <?php /*
          <div class="row">
            <?php if($vfetch->updated_by != '0') {?>
              <h5 class="fw-bolder border-bottom" style="color: #148c98;"> History:</h5>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>Slno</th>
                      <th>Updated By</th>
                      <th>Updated On</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $edited = mysqli_query($con,"SELECT * FROM `master_type_dtls_hist` WHERE mtv_id ='".$vfetch->id."'");
                    $k=0;
                    while($fetch_edited_info = mysqli_fetch_object($edited)) { $k++; ?>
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
          </div>        <!--// Row5.end -->
          */?>
        </section>
      </div>            <!-- //.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/startmin.js"></script>
  </body>     
</html>