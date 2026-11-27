<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<!--
    ::Page Nomenclature::
    # Module Name: Tender Master
    # Page Name: Add Master Type (add_mstr_type.php)
    # About Page: This page is used manage Master types whose are used in different modules.
    # Creation By: Satya
    # Creation Date: 23/03/2023
    # Modification By:    ---/.Not Yet./---
    # Modification Date: ---/.Not Yet./---
    # Linked Page(s): mng_mstr_type.php
    # Database Tables: master_type.sql || master_type_hist.sql
-->

<?php              // INSERT query-conditions
  $history = -1;  // Variable set for History back to just 1 recent page.

  if (isset($_POST['mstr_typesbmt'])) {  
    $mstrtype = mysqli_real_escape_string($con, $_POST['mstr_type']);
    $mstr_type = strtoupper($mstrtype);
    $created_by = (int) $_SESSION['ERP_SESS_ID'];  // Created by

    $dupcheck = mysqli_query($con, "SELECT * FROM `master_type` WHERE mstr_type = '$mstr_type'");      // Prevent Duplicate entry
    if (mysqli_num_rows($dupcheck) > 0) {
      $existmsg = "Master Type Already Exists.";
      echo "<script>";
      echo "document.location='add_mstr_type.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
    } else {
      $sql = mysqli_query($con, "INSERT INTO master_type (mstr_type, created_on, created_by, status) VALUES ('$mstr_type', NOW(), '$created_by', '1')");
      if ($sql) {
        $success = "Master Type Added Successfully.";
        echo "<script>";
        echo "document.location='mng_mstr_type.php?success=" . $success . "'";
        echo "</script>";
      }
    }
  }
?>

<?php                                         // UPDATE query-conditions
  if (isset($_POST['upmstr_typesbmt'])) {    
    $id = (int) $_GET['id'];
    $mstrtype = mysqli_real_escape_string($con, $_POST['mstr_type']);
    $mstr_type = strtoupper($mstrtype);
    $updated_by = (int) $_SESSION['ERP_SESS_ID']; // Updated by

    $dupcheck = mysqli_query($con, "SELECT * FROM `master_type` WHERE BINARY mstr_type LIKE '$mstr_type'");      // Prevent Duplicate entry
    if (mysqli_num_rows($dupcheck) > 0) {
      $existmsg = "Master Type Already Exists.";
    }else{    // Update query
      $up = mysqli_query($con, "UPDATE master_type SET mstr_type = '$mstr_type', updated_by = '$updated_by', updated_on = NOW() WHERE id = $id");
      if ($up) {
        $update_history = mysqli_query($con, "INSERT INTO master_type_hist (mt_id, updated_by, updated_on, status) VALUES ('$id', '$updated_by', NOW(), '1')");
        if ($update_history) {
          $success = "Project Name Updated Successfully.";
          echo "<script>";
          echo "document.location='mng_mstr_type.php?success=" . $success . "'";
          echo "</script>";
        }
      }
    }
  }
?>

<?php
  if(isset($_GET['id'])) { // Fetch query w.r.t id 
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM master_type where id=".$id);
    $row = mysqli_fetch_array($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update Master :"; } else { echo "Add Master :" ;} ?> : Suryam Group</title>
    <!-- Bootstrap Core CSS -->      <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->          <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->          <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->           <link href="../../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->   <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->       <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- swal -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
        <!-- swal end -->
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- jQuery -->                       <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->   <script src="../../js/bootstrap.min.js"></script>
    <!--Clock-->                        <script src="../../js/clock.js" type="text/javascript"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>  $(document).ready(function() { startclock (); })  </script>

    <script>  // Form Validation
      $(document).ready(function(){
        $("#mstr_typesbmt").click(function(){
          var mstr_type = $("#mstr_type").val();
          if(mstr_type ==''){ // Checking for Blank Fields.
            $("#mtmsg").html("* Master Type can not be Blank");
            $("#errormt").show().delay(6000).fadeOut();
            $('#mstr_type').css("border","2px solid #ec1313");
            $('#mstr_type').focus();
            return false;
          }else {
            return true;
          }
        });
      });
    </script>
    <script>
      function goBack() {
        window.location.href = document.referrer;
        // window.history.back();
      }
    </script>
    <?php if (isset($_GET['existmsg'])) { ?>         <!--  Check if a success message should be displayed -->
              <script>
                $(document).ready(function() { 
          alert('<?php echo $_GET['existmsg']?>');
        });
                
              </script>
            <?php } ?>
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #1d4575;">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder" style="color:#900c09;"><?php if(isset($_GET['id'])) { echo "Update Master Type :"; } else { echo "Create Master Type :" ;} ?></h4>
          </div>   <!-- /.col-lg-12 -->
        </div>    <!-- /.row -->
        <div class="row">       <!-- Body Starts Here -->
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
            <button onClick='javascript:location.href="mng_mstr_type.php"' class="btn btn-warning mr-2">Back To List</button>
          </div>
          <!-- SweertAlert -->
          <span>
            <?php if (isset($existmsg)){ ?>
              <script>
                swal.fire({
                  title: "Already Exist...!",
                  text: "Master Type already exists in the database.",
                  icon: "error"
                });
              </script>
            <?php } ?>
          </span>

          <form name="form" method="post" class="forms-sample">
            <div class="form-row">
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">        
                <div class="form-group">
                  <label for="mstr_type">MASTER TYPE :</label>
                  <input type="text" class="form-control" name="mstr_type" id="mstr_type" value="<?php if(isset($_GET['id'])) { echo $row['mstr_type']; } ?>" placeholder="Master Type..." autocomplete='off'>
                  <div class="col-md-12" id="errormt" style="display:none;" align="center">
                    <strong style="color:red;font-size: 11px;" id="mtmsg"></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">  
                <input type="submit" name="<?php if(isset($_GET['id'])) { echo 'upmstr_typesbmt'; } else { echo 'mstr_typesbmt'; } ?>" id="mstr_typesbmt" value="<?php if(isset($_GET['id'])) { echo 'UPDATE'; } else { echo 'CREATE'; } ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
              </div>
            </div>
          </form>
          <!-- //Body Ends Here -->  
        </div>           <!-- /.row -->
      </div>            <!-- /.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>            <!-- /.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->        <script src="../../js/startmin.js"></script>
  </body>
</html>