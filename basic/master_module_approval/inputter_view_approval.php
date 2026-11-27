<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php');
?>
<?php include_once('../workflownotif.php'); ?>
<?php include_once('../download_right_function.php'); ?>
<?php include_once('../approvalmatrixfunction.php'); ?>
<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $access_id = $_GET['access_id'];
  $menu_link = $_GET['menu_link'];

  $menu_id=Get_menu_id($con,$menu_link);

  $get_data1 = mysqli_query($con, "SELECT * FROM download_access  WHERE id = '$access_id'");
  $all_fetch = mysqli_fetch_object($get_data1);

  $get_data = mysqli_query($con, "SELECT * FROM module_inputter_matrix  WHERE id = '$id'");
  $fetch = mysqli_fetch_object($get_data);

  //$menu_id=$fetch->menu_id;

  $module1 = mysqli_query($con,"SELECT * FROM master_menu WHERE id = '$menu_id' ORDER BY menu_nme");


} else {
  echo "No data found";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Position : Suryam Group</title>
  <!-- Bootstrap Core CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
  <!-- MetisMenu CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
  <!-- Timeline CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
  <!-- Morris Charts CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
  <!-- Custom menu responcive -->
  <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
  <!-- Custom menu toggle -->
  <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css?v=<?php echo time(); ?>" rel="stylesheet" />
  <!-- Custom Fonts -->
  <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

  <!--Clock-->
  <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
  <!-- Bootstrap Core -->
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
  <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
  <!-- Used For Auto Typing Search -->
  <script src="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
  <script>
          $(document).ready(function() {
            //startclock ();
            $('.approve').on('click', function(event) {
             var aprform = $('#approveformdata');
             $.ajax({
                 url: "ajax_dld_access_status_updt.php",
                  //   data: {
                  //     'msg': msg,'apprdate': apprdate,'foodid' : foodid,'menu_id':menu_id,'action': 'approve'
                  //   },
                 data:aprform.serialize()+"&action=approve",
                 type: 'POST',
                 success: function(data) {
                //alert(data);
                   if (data == 1) {
                     swal({
                       title: 'Download Right',
                       text: 'Successfully Approved !',
                       type: 'success',
                       confirmButtonColor: '#27934b'
                      },function(){ 
                        location.reload();
                     });
                   }
                 }
               });
           });

           $('#cancelratesubmit').click(function(){
            var msg = $('#canmessage').val();
            var f_id = $('#f_id').val();
            var menu_id = $('#menu_id2').val();
            if (msg == '') {
                 $('#canmessage').css("border", "2px solid #ec1313");
                 $('#canmessage').focus();
                 $('#ecanmessage').html(" Enter Message !");
                  $('#errorcanmessage').show().delay(6000).fadeOut();
                 return false;
             } else {
            $.ajax({
                 url: "ajax_dld_access_status_updt.php",
                 data: {
                   'msg': msg,'f_id' : f_id,'menu_id':menu_id,'action': 'cancel'
                 },
                 type: 'POST',
                 success: function(data) {
                   if (data == 1) {
                     swal.fire({
                       title: 'Field Attachment!',
                       text: 'Successfully cancelled !',
                       type: 'success',
                       confirmButtonColor: '#27934b',
                       confirmButtonText: 'Ok'
                     }).then((result) => {
                        if (result.value == true) {
                           $('#cancelrateform').hide();
                            window.location.reload();
                        }
                     });
                   }
                 }
               });
            }
           });
           $('#cancelcancelrate').on('click', function(event) {
             $('#cancelrateform').hide();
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
      <div class="row">
        <div class="col-lg-12">
          <legend>
            <h3 class="page-header mark alert-success p-3"><strong>APPROVAL DETAILS</strong></h3>
          </legend>
        </div><br>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
          <button onClick='javascript:location.href="download_access.php"' class="btn btn-warning btn-xs">Back</button>
        </div>
        <!-- /.col-lg-12 -->
      </div>
      <div class="row">
        <fieldset>
          <legend style="color: #5bc0de;">Primary Details</legend>
          <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Module</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
              $ftchmod = mysqli_fetch_object($getmod);
              echo $ftchmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Sub-Module</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
              $ftchsubmod = mysqli_fetch_object($getsubmod);
              echo $ftchsubmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Next Menu</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
              $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
              echo $ftchsubsubmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Category</b></h6>
              </label>
              <?php
              $getcat = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
              if (mysqli_num_rows($getcat) > 0) {
                $ftchcat = mysqli_fetch_assoc($getcat);
                $cat = $ftchcat['category'];
                echo $cat;
              } else {
                echo "Not Available";
              }
              ?>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Category Type</b></h6>
              </label>
              <?php
              $getcattpe = mysqli_query($con, "SELECT category_type FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
              $fetchdept = mysqli_fetch_assoc($getcattpe);
              $dept = $fetchdept['category_type'];
              if ($dept == 0) {
                $getdept = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id = '$fetch->id'");
                $ftchcattpe = mysqli_fetch_assoc($getdept);
                $cattpe = $ftchcattpe['dept_name'];
                echo $cattpe;
              } elseif ($dept == 1) {

                echo "OFFICE";
              } elseif ($dept == 2) {

                echo "SITE";
              } else {
                echo "Not Available";
              }
              ?>

            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Created On</b></h6>
              </label>
              <?php
              $getcreated = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
              if (mysqli_num_rows($getcreated) > 0) {
                $fetch_created = mysqli_fetch_assoc($getcreated);
                $crted = $fetch_created['created_on'];
                echo $crted;
              } else {
                echo "Not Available";
              }
              ?>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Request By</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'");
              // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
              if (mysqli_num_rows($getcreator) > 0) {
                $fetch_creator = mysqli_fetch_assoc($getcreator);
                $crtr = $fetch_creator['fullname'];
                echo $crtr;
              } else {
                echo "Not Available";
              }
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Status</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              if($all_fetch->currentapprovalstage!=0){
              echo 'Stage-'.$all_fetch->currentapprovalstage.'(Approved)';
              }else{
              echo "Pending";
              }
              ?>
            </div>
          </div>
        </fieldset>
        <br>
        <hr>
        <br>
        <?php
           $sessionid =  $_SESSION['ERP_SESS_ID'];
           $menuid = $menu_id;
           $emptype =  '';
           $totalstage =  $all_fetch->totalapprovalstage;
           $currentstage =  $all_fetch->currentapprovalstage;
           $nextstage =  $all_fetch->nextapprovalstage;
           $status = $all_fetch->approve_status;
           $access_time = $all_fetch->access_time;
           $access_time_type = $all_fetch->access_time_type;
           $access_id=$_GET['access_id'];

           $str = showapproverdetails($con, $totalstage, $currentstage, $nextstage,$menuid,$emptype,$sessionid,$status);

           $sql_query=mysqli_query($con,"SELECT * FROM download_right_appr WHERE approved_by='$sessionid' AND da_id='$access_id'");

           if ($str == 1 && mysqli_num_rows($sql_query)==0 && $status!=9){
              
        ?>

       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
           <div class="pull-right">
              <input type="submit" name="approve" value="Approve"
              class="btn btn-primary mr-2 approve">
              <input type="submit" name="cancelrate" value="Cancel"
              class="btn btn-danger mr-2 cancelrate">
           </div>
       </div>
       <?php }?>


        <div class="row" id="approveform" style="display:none;">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="approveformdata">
                    
                    <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 mt-4">
                       <div class="form-group">
                          <input type="hidden" name="f_id" value="<?= $_GET['access_id']; ?>" id="f_id">
                          <input type="hidden" name="menu_id" value="<?= $menu_id; ?>" id="menu_id">
                          <input type="hidden" name="totalstage" value="<?= $all_fetch->totalapprovalstage; ?>" id="totalstage">
                          <input type="hidden" name="custage" value="<?= $all_fetch->currentapprovalstage; ?>" id="custage">
                          <input type="hidden" name="nxtstage" value="<?= $all_fetch->nextapprovalstage; ?>" id="nxtstage">
                          <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                          <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                          <input type="hidden" name="access_time" value="<?= $access_time ?>" id="access_time">
                          <input type="hidden" name="access_time_type" value="<?= $access_time_type ?>" id="access_time_type">
                       </div>
                    </div>
              </form>
           </div>
        </div>
        
        <div class="row" id="cancelrateform" style="display:none;">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <form method="post" enctype="multipart/form-data" id="">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                       <div class="form-group">
                          <label for="Review">Reason </label>
                          <textarea class="form-control" name="canmessage" id="canmessage" style="resize: none;" required placeholder="Mention Reason Of  Here"></textarea>
                          <div class="col-md-12  mt-2" id="errorcanmessage" style="display:none;" align="center">
                           <strong style="color:red;font-size: 14px;" id="ecanmessage"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 mt-4">
                       <div class="form-group">
                          <button type="button" name="cancelratesubmit" id="cancelratesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >SUBMIT</button>
                          <input type="hidden" name="f_id" value="<?= $_GET['access_id']; ?>" id="f_id">
                          <input type="hidden" name="menu_id" value="<?= $menu_id; ?>" id="menu_id2">
                          <button type="button" name="cancelcancelrate" id="cancelcancelrate" value="CANCEL " class="btn btn-danger mr-2 fw-bolder">CLOSE</button>
                       </div>
                    </div>
              </form>
           </div>
        </div>
      </div>
    </div>
    <?php require_once('../footer.php'); ?>
  </div> <!-- //.wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
</body>

</html>