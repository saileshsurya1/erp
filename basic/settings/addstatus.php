<?php 
require_once('../auth.php'); 
require_once('../config.php');


  if (isset($_POST['mstr_dtlssbmt'])) {
    $sname = mysqli_real_escape_string($con,$_POST['sname']);
    $svalue = mysqli_real_escape_string($con,$_POST['svalue']);
    $d_sname = strtolower($sname);
    // Prevent Duplicacy
    $dupcheck = mysqli_query($con, "SELECT * FROM `mstr_status` WHERE `d_sname`='$d_sname'");
    if (mysqli_num_rows($dupcheck) > 0) {
      echo "<script>document.location='addstatus.php?existmsg=Status Value Already Exists.'</script>";
      exit;
    }else{
    $sql = mysqli_query($con, "INSERT INTO `mstr_status` (`sname`, `svalue`, `d_sname`, `created_on`) VALUES ('$sname', '$svalue', '$d_sname', NOW())");
      if ($sql) {
        echo "<script>document.location='mngstatus.php?msg=Status Value Entered.'</script>";
        exit;
      }else{
        echo "<script>document.location='mngstatus.php?msg=Status Value Entered Failed.'</script>";
        exit;
      }
    }
  }
require_once '../new_header.php';
?>
<div id="page-wrapper">
  <section class="top-sec">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success p-3 fw-bolder" style="color:#900c09;">Add Status:</h4>
      </div>   <!-- /.col-lg-12 -->
    </div>    <!-- /.row -->
    <div class="row">       <!-- Body Starts Here -->
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
        <button onClick='javascript:location.href="mngstatus.php"' class="btn btn-warning mr-2">Back To List</button>
      </div>
    </div>
        <!-- SweertAlert -->
        <span>
          <?php if (isset($_GET['existmsg'])){ ?>
            <script>
                  swal.fire({
                    title: "Already Exist...!",
                    text: "Master Type Details already exists in the data.",
                    icon: "error"
                  });
            </script>
          <?php } ?>
        </span>
        <form name="add_name" id="add_name" method="post">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="row">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="mstr_type">Status Name :</label>
                  <input name="sname" id="sname" class="form-control">
                    
                  <div class="col-md-12" id="errorsts" style="display:none;" align="center">
                    <strong style="color:red;font-size: 11px;" id="stsmsg"></strong>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="row">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="mstr_type">Status Value :</label>
                  <input name="svalue" id="svalue" class="form-control">
                    
                  <div class="col-md-12" id="errorvsts" style="display:none;" align="center">
                    <strong style="color:red;font-size: 11px;" id="stsvmsg"></strong>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="dynamic_field">
            <div class="row">
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">  
                <input type="submit" name="mstr_dtlssbmt" value="Submit" class="btn btn-success mr-2" style="margin-top: 24px;">
              </div>
            </div>
          </div>
        </form>
  </section>
</div>
<?php require_once('../new_footer.php'); ?>



   
  




