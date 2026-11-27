<?php 
require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php'); 
?>

<?php 
  // Insert-qry
    if((isset($_POST['unitsbmt']))){
      $abbr = $_POST['abbr'];
      $hname = $_POST['hname'];
      $uname = mysqli_real_escape_string($con, $_POST['uname']);
      $created_by = $_SESSION['ERP_SESS_ID'];// Created by
      $created_on = date('Y-m-d H:i:s');// Created On
      $buh="Business Head";

      $dupcheck = mysqli_query($con, "SELECT * FROM module_set_bsnsunit WHERE head_name LIKE '$hname' AND position LIKE '%".$uname."%'");
      if ((mysqli_num_rows($dupcheck)) > 0) {
        $existmsg = "Business_Head_Already_Exits.";
        echo"<script>";
        echo"document.location='set_bsnsunit_add.php?existmsg=".$existmsg."'";
        echo"</script>";
        exit;
      } else {
        $insert = mysqli_query($con, "INSERT INTO module_set_bsnsunit(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('$buh','$abbr','$uname','$hname','1',NOW(),'$created_by')");
        echo $insert;
        exit;
        // $update_history = mysqli_query($con, "INSERT INTO module_bsnsunit_records(bu_id,updated_by,updated_on,status) VALUES('$id','$updated_by',NOW(),'1')");
        $existmsg = "Business_Head_Added_Successfully";
        echo"<script>";
        echo"document.location='set_bsnsunit.php?existmsg=".$existmsg."'";
        echo"</script>";
      }
    }
  // Get-Id
    if(isset($_GET['id'])){
      $id = $_GET['id'];
      $get_data = mysqli_query($con,"SELECT * FROM module_set_bsnsunit WHERE `id` = '$id'");
      $fetch = mysqli_fetch_object($get_data);
    }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Add BUH : Suryam Group</title>
        <!-- Bootstrap Core CSS -->      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->          <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->          <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->           <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->   <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->       <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- jQuery -->        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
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
        <!-- alert -->  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!--Clock-->
           <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
          <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
        <!-- SELECT 2() -->
          <script>
            $(document).ready(function() {
              $('#hname').select2();
            });
          </script> 

    <!-- JQuery Validation-->
      <script>
        $(document).ready(function () {
          //Input field validaton 
          $("#create").click(function(){ 
            var uname = $("#uname").val();
            var hname = $("#hname").val();
            if(uname ==''){
              $("#unmsg").html("* Business Unit name can not be Blank");
              $("#errorun").show().delay(6000).fadeOut();
              $('#uname').css("border","1px solid #ec1313");
              $('#uname').focus();
              return false;
            }else if(hname ==''){
              $("#hnamemsg").html("* Please Select a Businesss Head");
              $("#errorhname").show().delay(6000).fadeOut();
              $('#hname').css("border","1px solid #ec1313");
              $('#hname').focus();
              return false;
            }else {
              return true;
            }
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

    <!-- style -->
      <style type="text/css">
        .mt-4 { margin-top: 22px !important; }
      </style>
  </head>
  <body onload="firstfocus();">
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php');  // include Menu Portion ?>
      </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <legend style="color: #5c0707;"><h3 class="page-header">CREATE BUSINESS HEAD:</h3></legend>
              <span>
                <button onClick='javascript:location.href="set_bsnsunit.php"' class="btn btn-warning md-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
            </div>            <!-- /.col-lg-12 -->
          </div>  
          
          <div class="row">
            <center><span>
              <?php if (isset($_GET['existmsg'])){ ?>
                <script>
                  swal.fire({
                    title: "Already Exist...!",
                    text: "You clicked the button!",
                    icon: "error"
                  });
                </script>
              <?php } ?>
            </span></center>
            <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
              <div class="input_fields_wrap">
                <div class="row">
                  <div class="col-lg-1">  
                    <div class="form-group"> 
                      <label for="abbr">Abbreviation:</label>
                      <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="BH" disabled>
                    </div>
                  </div>
                  <div class="col-lg-3">  
                    <div class="form-group"> 
                      <label for="abbr">Business Unit:</label>
                      <input type="text" name="uname" id="uname" class= "form-control uname" autocomplete="off" onfocusout="checkName(this)">
                      <div class="col-md-12" id="errorun" style="display:none;" align="center">
                        <strong style="color:red;font-size: 11px;" id="unmsg"></strong>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3">  
                    <div class="form-group"> 
                      <label for="hname">Business Head:</label>
                      <select name="hname" id="hname" class="form-control hname" onfocusout="checkName(this)">
                        <option value="">--- Select Name ---</option>
                        <?php
                          $srch_cby=mysqli_query($con,"SELECT * FROM mstr_emp ORDER BY id DESC");
                          while ($cby = mysqli_fetch_object($srch_cby)) { 
                            $selected = ( $cby->id==$_GET['cby'] ? ' selected' : '' );
                            echo '<option value="'.$cby->id.'" '.$selected.'>'.$cby->fullname.'</option>';
                          }
                        ?>
                      </select>
                      <div class="col-md-12" id="errorhname" style="display:none;" align="center">
                        <strong style="color:red;font-size: 11px;" id="hnamemsg"></strong>
                      </div>                    
                    </div>
                  </div>
                </div>   <!-- /. ROW -->
              </div>    <!-- /. I/P field wrap -->
              <div class="col-lg-12"> <!-- action buttons -->
                <!-- Submit -->
                  <input type="submit" name="unitsbmt" id="create" value="CREATE" class="btn btn-success mr-2" style="float:center;margin-top: 20px;margin-right:20px;margin-bottom: 20px;" >
                <!-- Refresh -->
                  <a href="set_bsnsunit_add.php" type="submit" class="btn btn-info" style="float:center;margin-top: 20px;margin-right:20px;margin-bottom: 20px;">REFRESH<span class = "fa fa-refresh"><span></a>
              </div>
            </form>
          </div>          <!-- //.row -->
        </div>           <!-- //.page-wrapper -->
        <?php require_once('../footer.php'); ?>
      </div>           <!-- //.wrapper -->
      <!-- Metis Menu Plugin JavaScript -->  <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->      <script src="../js/startmin.js"></script>
  </body>
</html>